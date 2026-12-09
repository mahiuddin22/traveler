<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApiToken;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    use ApiResponse;

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'identifier' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string'],
        ]);

        $identifier = trim($validated['identifier']);
        $isEmail = filter_var($identifier, FILTER_VALIDATE_EMAIL) !== false;

        $user = $isEmail
            ? User::query()->where('email', strtolower($identifier))->first()
            : User::query()->where('username', $identifier)->first();

        if (! $user) {
            return $this->error('Invalid credentials.', 401);
        }

        if (! $isEmail && ! $user->isAdmin()) {
            return $this->error('Users must sign in with their email address.', 403);
        }

        if (! $user->password_hash || ! Hash::check($validated['password'], $user->password_hash)) {
            return $this->error('Invalid credentials.', 401);
        }

        if ($request->hasSession()) {
            Auth::login($user);
        }

        $token = ApiToken::issueFor($user, 'login');

        return $this->success([
            'user' => $this->formatUser($user),
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Logged in successfully.');
    }

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'max:100'],
            'phone' => ['nullable', 'string', 'max:30'],
            'username' => ['nullable', 'string', 'alpha_dash', 'max:60', 'unique:users,username'],
        ]);

        $username = $validated['username'] ?? $this->generateUniqueUsername($validated['email'], $validated['name']);

        $user = User::create([
            'name' => $validated['name'],
            'username' => $username,
            'email' => strtolower($validated['email']),
            'password_hash' => $validated['password'],
            'phone' => $validated['phone'] ?? null,
            'role' => User::ROLE_USER,
        ]);

        if ($request->hasSession()) {
            Auth::login($user);
        }

        $token = ApiToken::issueFor($user, 'register');

        return $this->success([
            'user' => $this->formatUser($user),
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Account registered successfully.', 201);
    }

    public function google(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_token' => ['nullable', 'string'],
            'google_id' => ['nullable', 'string', 'max:150'],
            'email' => ['nullable', 'email', 'max:150'],
            'name' => ['nullable', 'string', 'max:120'],
            'avatar_url' => ['nullable', 'url', 'max:500'],
        ]);

        $profile = $this->resolveGoogleProfile($validated);

        if (! $profile) {
            return $this->error('Unable to verify Google profile or token.', 422);
        }

        $user = User::query()
            ->where('google_id', $profile['google_id'])
            ->orWhere('email', $profile['email'])
            ->first();

        if ($user) {
            $user->forceFill([
                'google_id' => $user->google_id ?? $profile['google_id'],
                'avatar_url' => $user->avatar_url ?? $profile['avatar_url'],
            ])->save();
        } else {
            $user = User::create([
                'name' => $profile['name'],
                'username' => $this->generateUniqueUsername($profile['email'], $profile['name']),
                'email' => $profile['email'],
                'password_hash' => null,
                'google_id' => $profile['google_id'],
                'avatar_url' => $profile['avatar_url'],
                'role' => User::ROLE_USER,
            ]);
        }

        if ($request->hasSession()) {
            Auth::login($user);
        }

        $token = ApiToken::issueFor($user, 'google');

        return $this->success([
            'user' => $this->formatUser($user),
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Google sign-in successful.');
    }

    public function me(Request $request): JsonResponse
    {
        return $this->success([
            'user' => $this->formatUser($request->user()),
        ], 'Profile fetched successfully.');
    }

    public function updateMe(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'avatar_url' => ['nullable', 'url', 'max:500'],
        ]);

        $user = $request->user();
        $user->fill($validated);
        $user->save();

        return $this->success([
            'user' => $this->formatUser($user->fresh()),
        ], 'Profile updated successfully.');
    }

    private function resolveGoogleProfile(array $validated): ?array
    {
        if (! empty($validated['id_token'])) {
            $response = Http::timeout(8)->get('https://oauth2.googleapis.com/tokeninfo', [
                'id_token' => $validated['id_token'],
            ]);

            if (! $response->successful()) {
                return null;
            }

            $payload = $response->json();

            if (empty($payload['sub']) || empty($payload['email'])) {
                return null;
            }

            return [
                'google_id' => (string) $payload['sub'],
                'email' => strtolower((string) $payload['email']),
                'name' => (string) ($payload['name'] ?? Str::before($payload['email'], '@')),
                'avatar_url' => $payload['picture'] ?? null,
            ];
        }

        if (! empty($validated['google_id']) && ! empty($validated['email'])) {
            return [
                'google_id' => (string) $validated['google_id'],
                'email' => strtolower((string) $validated['email']),
                'name' => (string) ($validated['name'] ?? Str::before($validated['email'], '@')),
                'avatar_url' => $validated['avatar_url'] ?? null,
            ];
        }

        return null;
    }

    private function generateUniqueUsername(string $email, string $name): string
    {
        $base = Str::slug(Str::before($email, '@') ?: $name, '_');
        $base = $base !== '' ? substr($base, 0, 40) : 'traveler';
        $candidate = $base;
        $suffix = 1;

        while (User::query()->where('username', $candidate)->exists()) {
            $candidate = $base . '_' . $suffix;
            $suffix++;
        }

        return $candidate;
    }

    private function formatUser(User $user): array
    {
        return [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'google_id' => $user->google_id,
            'phone' => $user->phone,
            'avatar_url' => $user->avatar_url,
            'role' => $user->role,
            'created_at' => $user->created_at?->toISOString(),
        ];
    }
}
