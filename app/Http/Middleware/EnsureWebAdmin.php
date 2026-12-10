<?php

namespace App\Http\Middleware;

use App\Models\ApiToken;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureWebAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            $cookieToken = $request->cookie('traveler_auth_token');
            if (is_string($cookieToken) && $cookieToken !== '') {
                $token = ApiToken::findValidToken($cookieToken);
                if ($token && $token->user) {
                    $user = $token->user;
                    Auth::setUser($user);
                    $request->setUserResolver(fn () => $user);
                }
            }
        }

        if (! $user) {
            return redirect()->route('login', ['redirect' => '/admin']);
        }

        if (! $user->isAdmin()) {
            abort(403, 'Administrator access is required to open the Admin Console.');
        }

        return $next($request);
    }
}
