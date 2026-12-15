<?php

namespace App\Http\Controllers\Auth\PortalPassword\Forgot;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class ShowPortalPasswordForgotResetController extends Controller
{
    public function __invoke(Request $request): View|RedirectResponse
    {
        if (! $request->session()->has('portal_forgot_verified_user_id')) {
            return redirect()->route('portal.password.forgot');
        }

        return view('auth.password.forgot.reset');
    }
}
