<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Promo;
use App\Models\User;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminPromoController extends Controller
{
    use ApiResponse;

    public function index(): JsonResponse
    {
        $promos = Promo::query()
            ->with([
                'targetUser:id,name,username,email,phone',
                'package:id,title,slug',
            ])
            ->latest()
            ->get();

        return $this->success($promos, 'Promos fetched successfully.');
    }

    public function options(): JsonResponse
    {
        $users = User::query()
            ->select(['id', 'name', 'username', 'email', 'phone', 'role'])
            ->orderBy('name')
            ->get();

        $packages = Package::query()
            ->select(['id', 'title', 'slug'])
            ->where('is_active', true)
            ->orderBy('title')
            ->get();

        return $this->success([
            'users' => $users,
            'packages' => $packages,
        ], 'Promo options fetched successfully.');
    }

    public function store(Request $request): JsonResponse
    {
        $request->merge([
            'code' => strtoupper(trim((string) $request->input('code'))),
        ]);

        $validated = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:promos,code'],
            'discount_type' => ['required', 'string', Rule::in([Promo::TYPE_PERCENT, Promo::TYPE_FIXED_BDT])],
            'discount_value' => ['required', 'numeric', 'min:0'],
            'target_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'package_id' => ['nullable', 'integer', 'exists:packages,id'],
            'expires_at' => ['nullable', 'date'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $promo = Promo::create([
            'code' => $validated['code'],
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'target_user_id' => $validated['target_user_id'] ?? null,
            'package_id' => $validated['package_id'] ?? null,
            'expires_at' => $validated['expires_at'] ?? null,
            'is_active' => $validated['is_active'] ?? true,
        ]);

        $promo->load(['targetUser:id,name,username,email,phone', 'package:id,title,slug']);

        return $this->success($promo, 'Promo created successfully.', 201);
    }

    public function update(Request $request, Promo $promo): JsonResponse
    {
        if ($request->has('code')) {
            $request->merge([
                'code' => strtoupper(trim((string) $request->input('code'))),
            ]);
        }

        $validated = $request->validate([
            'code' => ['sometimes', 'required', 'string', 'max:50', Rule::unique('promos', 'code')->ignore($promo->id)],
            'discount_type' => ['sometimes', 'required', 'string', Rule::in([Promo::TYPE_PERCENT, Promo::TYPE_FIXED_BDT])],
            'discount_value' => ['sometimes', 'required', 'numeric', 'min:0'],
            'target_user_id' => ['nullable', 'integer', 'exists:users,id'],
            'package_id' => ['nullable', 'integer', 'exists:packages,id'],
            'expires_at' => ['nullable', 'date'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $promo->fill($validated);
        $promo->save();

        $promo->load(['targetUser:id,name,username,email,phone', 'package:id,title,slug']);

        return $this->success($promo, 'Promo updated successfully.');
    }

    public function destroy(Promo $promo): JsonResponse
    {
        $promo->delete();

        return $this->success(null, 'Promo deleted successfully.');
    }
}
