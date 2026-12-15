<?php

namespace App\Http\Controllers\Auth\PortalPassword;

use App\Http\Controllers\Controller;
use App\Support\Auth\SecurityQuestionCatalog;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class ShowPortalPasswordSetupController extends Controller
{
    public function __invoke(Request $request): View
    {
        abort_unless($request->user()?->requiresPasswordSetup() === true, 403);

        return view('auth.password.setup', [
            'questionCatalog' => SecurityQuestionCatalog::labels(),
        ]);
    }
}
