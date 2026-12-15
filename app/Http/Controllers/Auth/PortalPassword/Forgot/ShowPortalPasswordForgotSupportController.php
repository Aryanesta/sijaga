<?php

namespace App\Http\Controllers\Auth\PortalPassword\Forgot;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

final class ShowPortalPasswordForgotSupportController extends Controller
{
    public function __invoke(): View
    {
        return view('auth.password.forgot.support');
    }
}
