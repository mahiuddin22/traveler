<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Mail\VerifyEmailMail;
use App\Models\ActivityLog;
use App\Models\ApiToken;
use App\Models\User;
use App\Rules\ValidRealEmail;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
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

        if ($user->role === User::ROLE_USER && empty($user->google_id) && $user->email_verified_at === null) {
            return response()->json([
                'success' => false,
                'message' => 'Please verify your email address before signing in.',
                'data' => [
                    'requires_verification' => true,
                    'email' => $user->email,
                ],
            ], 403);
        }

        if ($request->hasSession()) {
            Auth::login($user);
        }

        $token = ApiToken::issueFor($user, 'login');

        ActivityLog::record(
            'user.login',
            "{$user->name} ({$user->email}) logged in at " . now()->format('Y-m-d H:i:s') . '.',
            $user,
            'User',
            $user->id,
            $request->ip()
        );

        return $this->success([
            'user' => $this->formatUser($user),
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Logged in successfully.')->withCookie(cookie('traveler_auth_token', $token, 60 * 24 * 30, '/', null, false, false));
    }

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email:rfc', 'max:150', 'unique:users,email', new ValidRealEmail()],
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

        $this->sendVerificationEmail($user);

        return $this->success([
            'user' => $this->formatUser($user),
            'requires_verification' => true,
        ], 'Account created! Please check your email to verify your account before signing in.', 201);
    }

    public function verifyEmail(Request $request, int $id, string $hash)
    {
        $user = User::findOrFail($id);

        if (! hash_equals(sha1(strtolower($user->email)), $hash)) {
            return redirect('/login?google_error=' . urlencode('Invalid email verification link.'));
        }

        if ($user->email_verified_at === null) {
            $user->forceFill(['email_verified_at' => now()])->save();
            ActivityLog::record(
                'user.email_verified',
                "{$user->name} ({$user->email}) verified their email address.",
                $user,
                'User',
                $user->id,
                $request->ip()
            );
        }

        return redirect('/login?verified=1');
    }

    public function resendVerification(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'max:150'],
        ]);

        $user = User::query()->where('email', strtolower(trim($validated['email'])))->first();

        if (! $user) {
            return $this->error('No account found with that email address.', 404);
        }

        if ($user->email_verified_at !== null) {
            return $this->success(null, 'This email address is already verified. You can sign in now.');
        }

        $this->sendVerificationEmail($user);

        return $this->success(null, 'Verification link sent! Please check your email inbox.');
    }

    private function sendVerificationEmail(User $user): void
    {
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            now()->addHours(24),
            [
                'id' => $user->id,
                'hash' => sha1(strtolower($user->email)),
            ]
        );

        try {
            Mail::to($user->email)->send(new VerifyEmailMail($user, $verificationUrl));
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public function google(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_token' => ['nullable', 'string'],
            'credential' => ['nullable', 'string'],
            'token' => ['nullable', 'string'],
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
            if ($user->isAdmin()) {
                return $this->error('Google sign-in is only available for tourist accounts.', 403);
            }

            $user->forceFill([
                'google_id' => $user->google_id ?? $profile['google_id'],
                'avatar_url' => $user->avatar_url ?? $profile['avatar_url'],
                'email_verified_at' => $user->email_verified_at ?? now(),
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
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        $token = ApiToken::issueFor($user, 'google');

        return $this->success([
            'user' => $this->formatUser($user),
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Google sign-in successful.')->withCookie(cookie('traveler_auth_token', $token, 60 * 24 * 30, '/', null, false, false));
    }

    public function me(Request $request): JsonResponse
    {
        return $this->success([
            'user' => $this->formatUser($request->user()),
        ], 'Profile fetched successfully.');
    }

    public function logout(Request $request): JsonResponse
    {
        ApiToken::revokePlainTextToken($request->bearerToken());
        $cookieToken = $request->cookie('traveler_auth_token');
        if (is_string($cookieToken) && $cookieToken !== '') {
            ApiToken::revokePlainTextToken($cookieToken);
        }

        $user = $request->user();
        if ($user) {
            ActivityLog::record(
                'user.logout',
                "{$user->name} ({$user->email}) logged out at " . now()->format('Y-m-d H:i:s') . '.',
                $user,
                'User',
                $user->id,
                $request->ip()
            );
        }

        return $this->success(null, 'Logged out successfully.')->withoutCookie('traveler_auth_token');
    }

    public function updateMe(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:120'],
            'phone' => ['nullable', 'string', 'max:30'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'avatar_url' => ['nullable', 'string', 'max:500'],
        ]);

        $user = $request->user();
        $user->fill($validated);
        $user->save();

        return $this->success([
            'user' => $this->formatUser($user->fresh()),
        ], 'Profile updated successfully.');
    }

    public function uploadAvatar(Request $request): JsonResponse
    {
        $request->validate([
            'avatar' => ['required', 'image', 'max:3072'],
        ]);

        $file = $request->file('avatar');
        $dir = public_path('uploads/avatars');
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $user = $request->user();
        $ext = $file->getClientOriginalExtension() ?: 'png';
        $filename = 'avatar_' . $user->id . '_' . time() . '.' . $ext;
        $file->move($dir, $filename);

        $user->avatar_url = '/uploads/avatars/' . $filename;
        $user->save();

        return $this->success([
            'user' => $this->formatUser($user->fresh()),
        ], 'Profile photo uploaded successfully.');
    }

    public function redirectToGoogle(Request $request)
    {
        $clientId = config('services.google.client_id');
        $redirectUri = config('services.google.redirect') ?: url('/auth/google/callback');

        if (! $clientId || ! config('services.google.client_secret')) {
            return redirect()->route('login')->with('google_error', 'Google sign-in is not configured.');
        }

        $target = (string) $request->query('redirect', '/');
        if (! str_starts_with($target, '/') || str_starts_with($target, '//')) {
            $target = '/';
        }

        $appRedirect = $this->sanitizeMobileAppRedirect((string) $request->query('app_redirect', ''));
        $isMobile = $appRedirect !== null
            || $request->query('platform') === 'android'
            || $request->boolean('mobile');

        if ($isMobile && $appRedirect === null) {
            $appRedirect = 'traveler://auth/google/callback';
        }

        $nonce = Str::random(32);
        $state = $this->buildSignedGoogleState($nonce, $appRedirect);

        session([
            'google_oauth_state' => $state,
            'google_oauth_redirect' => $target,
            'google_oauth_app_redirect' => $appRedirect,
        ]);

        $query = http_build_query([
            'client_id' => $clientId,
            'redirect_uri' => $redirectUri,
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'access_type' => 'online',
            'prompt' => 'select_account',
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?' . $query);
    }

    public function handleGoogleCallback(Request $request)
    {
        $state = (string) $request->query('state', '');
        $expectedState = (string) session()->pull('google_oauth_state', '');
        $redirectTarget = (string) session()->pull('google_oauth_redirect', '/');
        $sessionAppRedirect = $this->sanitizeMobileAppRedirect((string) session()->pull('google_oauth_app_redirect', ''));

        $signedPayload = $this->verifySignedGoogleState($state);
        $stateMatchesSession = $expectedState !== '' && hash_equals($expectedState, $state);
        $appRedirect = $sessionAppRedirect ?? $this->sanitizeMobileAppRedirect((string) ($signedPayload['app_redirect'] ?? ''));

        $errorRedirect = function (string $message) use ($appRedirect) {
            if ($appRedirect !== null) {
                $separator = str_contains($appRedirect, '?') ? '&' : '?';
                return redirect()->away($appRedirect . $separator . 'error=' . urlencode($message));
            }

            return redirect('/login?google_error=' . urlencode($message));
        };

        if ($request->filled('error') || $state === '' || (! $stateMatchesSession && $signedPayload === null)) {
            return $errorRedirect('Google sign-in was cancelled or could not be verified.');
        }

        $code = (string) $request->query('code', '');
        if ($code === '') {
            return $errorRedirect('Missing Google authorization code.');
        }

        $redirectUri = config('services.google.redirect') ?: url('/auth/google/callback');

        $tokenRes = Http::asForm()->timeout(12)->post('https://oauth2.googleapis.com/token', [
            'client_id' => config('services.google.client_id'),
            'client_secret' => config('services.google.client_secret'),
            'redirect_uri' => $redirectUri,
            'grant_type' => 'authorization_code',
            'code' => $code,
        ]);

        if (! $tokenRes->successful() || empty($tokenRes->json('access_token'))) {
            return $errorRedirect('Could not verify Google sign-in token.');
        }

        $userRes = Http::withToken($tokenRes->json('access_token'))
            ->timeout(10)
            ->get('https://www.googleapis.com/oauth2/v3/userinfo');

        if (! $userRes->successful()) {
            return $errorRedirect('Failed to fetch Google account profile.');
        }

        $profile = $userRes->json();
        $googleId = (string) ($profile['sub'] ?? '');
        $email = strtolower(trim((string) ($profile['email'] ?? '')));
        $name = (string) ($profile['name'] ?? Str::before($email, '@'));
        $avatar = $profile['picture'] ?? null;

        if ($googleId === '' || $email === '') {
            return $errorRedirect('Google account email is required.');
        }

        $user = User::query()
            ->where('google_id', $googleId)
            ->orWhere('email', $email)
            ->first();

        if ($user) {
            if ($user->isAdmin()) {
                return $errorRedirect('Google sign-in is only available for tourist accounts.');
            }

            $user->forceFill([
                'google_id' => $user->google_id ?? $googleId,
                'avatar_url' => $user->avatar_url ?: $avatar,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ])->save();
        } else {
            $user = User::create([
                'name' => $name,
                'username' => $this->generateUniqueUsername($email, $name),
                'email' => $email,
                'password_hash' => null,
                'google_id' => $googleId,
                'avatar_url' => $avatar,
                'role' => User::ROLE_USER,
            ]);
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        $token = ApiToken::issueFor($user, 'google');
        $formattedUser = $this->formatUser($user);

        ActivityLog::record(
            'user.google_login',
            "{$user->name} ({$user->email}) signed in with Google.",
            $user,
            'User',
            $user->id,
            $request->ip()
        );

        if ($appRedirect !== null) {
            $separator = str_contains($appRedirect, '?') ? '&' : '?';
            return redirect()->away($appRedirect . $separator . 'token=' . urlencode($token));
        }

        return response()
            ->view('auth.google-callback', [
                'token' => $token,
                'user' => $formattedUser,
                'redirect' => $redirectTarget,
            ])
            ->withCookie(cookie('traveler_auth_token', $token, 60 * 24 * 30, '/', null, false, false));
    }

    private function sanitizeMobileAppRedirect(string $raw): ?string
    {
        $trimmed = trim($raw);
        if ($trimmed === '') {
            return null;
        }

        // Restrict custom scheme redirects strictly to the Traveler mobile app callback
        if (preg_match('#^traveler://auth(?:/[A-Za-z0-9._~/-]*)?$#', $trimmed) === 1) {
            return $trimmed;
        }

        return null;
    }

    private function buildSignedGoogleState(string $nonce, ?string $appRedirect): string
    {
        $payload = base64_encode(json_encode([
            'nonce' => $nonce,
            'exp' => now()->addMinutes(15)->timestamp,
            'app_redirect' => $appRedirect,
        ], JSON_UNESCAPED_SLASHES));
        $sig = hash_hmac('sha256', $payload, (string) config('app.key'));

        return rtrim(strtr($payload, '+/', '-_'), '=') . '.' . $sig;
    }

    private function verifySignedGoogleState(string $state): ?array
    {
        if (! str_contains($state, '.')) {
            return null;
        }

        [$encoded, $sig] = explode('.', $state, 2);
        if ($encoded === '' || $sig === '') {
            return null;
        }

        $b64 = strtr($encoded, '-_', '+/');
        $pad = strlen($b64) % 4;
        if ($pad > 0) {
            $b64 .= str_repeat('=', 4 - $pad);
        }

        $expectedSig = hash_hmac('sha256', $b64, (string) config('app.key'));
        if (! hash_equals($expectedSig, $sig)) {
            return null;
        }

        $decoded = json_decode((string) base64_decode($b64, true), true);
        if (! is_array($decoded)) {
            return null;
        }

        if ((int) ($decoded['exp'] ?? 0) < now()->timestamp) {
            return null;
        }

        return $decoded;
    }

    private function resolveGoogleProfile(array $validated): ?array
    {
        $idToken = $validated['id_token'] ?? $validated['credential'] ?? $validated['token'] ?? null;
        if (! empty($idToken)) {
            $response = Http::timeout(8)->get('https://oauth2.googleapis.com/tokeninfo', [
                'id_token' => $idToken,
            ]);

            if (! $response->successful()) {
                return null;
            }

            $payload = $response->json();

            if (empty($payload['sub']) || empty($payload['email'])) {
                return null;
            }

            $expectedClientId = (string) config('services.google.client_id', '');
            if ($expectedClientId !== '') {
                $aud = (string) ($payload['aud'] ?? '');
                $azp = (string) ($payload['azp'] ?? '');
                if ($aud !== $expectedClientId && $azp !== $expectedClientId) {
                    return null;
                }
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
        $gravatarUrl = $user->email
            ? 'https://www.gravatar.com/avatar/' . md5(strtolower(trim($user->email))) . '?d=404&s=200'
            : null;

        return [
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'email' => $user->email,
            'google_id' => $user->google_id,
            'phone' => $user->phone,
            'whatsapp_number' => $user->whatsapp_number,
            'avatar_url' => $user->avatar_url,
            'effective_avatar_url' => $user->avatar_url ?: $gravatarUrl ?: '/images/default-avatar.svg',
            'role' => $user->role,
            'created_at' => $user->created_at?->toISOString(),
        ];
    }
}
