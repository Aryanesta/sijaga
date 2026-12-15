<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class EnsurePortalPasswordCredentialIsCurrent
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user === null || ! $user->hasIncompletePortalPasswordCredential()) {
            return $next($request);
        }

        if ($user->requiresPasswordSetup()) {
            return redirect()->route('account.password.setup');
        }

        if ($user->requiresPasswordReset()) {
            return redirect()->route('account.password.required');
        }

        return $next($request);
    }
}
