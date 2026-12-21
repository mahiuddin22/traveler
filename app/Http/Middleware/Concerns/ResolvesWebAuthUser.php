<?php

namespace App\Http\Middleware\Concerns;

use App\Models\ApiToken;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

trait ResolvesWebAuthUser
{
    /**
     * Resolve the authenticated user, preferring the active traveler_auth_token
     * cookie over any stale Laravel session user.
     */
    protected function resolveWebUser(Request $request): ?User
    {
        $cookieToken = $request->cookie('traveler_auth_token');

        if (is_string($cookieToken) && $cookieToken !== '') {
            $token = ApiToken::findValidToken($cookieToken);

            if ($token && $token->user) {
                $token->touchActivity();
                Auth::setUser($token->user);
                $request->setUserResolver(fn () => $token->user);

                return $token->user;
            }

            return null;
        }

        return $request->user();
    }
}
