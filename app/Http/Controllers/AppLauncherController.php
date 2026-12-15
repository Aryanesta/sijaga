<?php

namespace App\Http\Controllers;

use App\Support\ApplicationLauncher;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

final class AppLauncherController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'applications' => ApplicationLauncher::applicationsForUser(Auth::user()),
        ]);
    }
}
