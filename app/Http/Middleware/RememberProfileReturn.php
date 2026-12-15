<?php

namespace App\Http\Middleware;

use App\Support\Auth\ProfileReturn;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class RememberProfileReturn
{
    /**
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        ProfileReturn::beginRequest();

        if (ProfileReturn::isRememberable($request) && ! ProfileReturn::rememberedThisRequest()) {
            ProfileReturn::remember(
                $request->fullUrl(),
                ProfileReturn::labelForRoute($request->route()?->getName()),
            );
        }

        return $next($request);
    }
}
