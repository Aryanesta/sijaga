<?php

namespace App\Http\Controllers\Integration;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

final class NurseManagementController extends Controller
{
    public function __invoke(): View
    {
        return view('integration.nurses.index', [
            'nurses' => [],
            'api' => [
                'list' => route('integration.nurses.data.index'),
                'store' => route('integration.nurses.store'),
                'update' => url('/integration/nurses'),
                'destroy' => url('/integration/nurses'),
                'mainIndex' => route('integration.nurses.index'),
                'forcePasswordResetBase' => url('/integration/nurses'),
                'resolveTicketBase' => url('/integration/nurses'),
                'isSuperAdmin' => auth()->user()?->isSuperAdmin() ?? false,
            ],
        ]);
    }
}
