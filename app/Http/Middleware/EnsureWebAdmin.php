<?php

namespace App\Http\Middleware;

use App\Http\Middleware\Concerns\ResolvesWebAuthUser;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureWebAdmin
{
    use ResolvesWebAuthUser;

    public function handle(Request $request, Closure $next): Response
    {
        $user = $this->resolveWebUser($request);

        if (! $user) {
            return redirect()->route('login', ['redirect' => '/admin']);
        }

        if (! $user->isAdmin()) {
            abort(403, 'Administrator access is required to open the Admin Console.');
        }

        return $next($request);
    }
}
