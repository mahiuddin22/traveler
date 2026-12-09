<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class ResolveApiToken
{
    public function handle(Request $request, Closure $next, string $mode = 'required'): Response
    {
        $bearer = $request->bearerToken();

        if ($bearer) {
            $token = ApiToken::findValidToken($bearer);

            if ($token && $token->user) {
                $token->forceFill(['last_used_at' => now()])->saveQuietly();
                Auth::setUser($token->user);
                $request->setUserResolver(fn () => $token->user);
            }
        }

        if ($mode === 'required' && ! $request->user()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
                'data' => null,
            ], 401);
        }

        return $next($request);
    }
}
