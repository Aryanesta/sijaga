<?php

namespace App\Http\Controllers\Integration\Nurse;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\Integration\IntegrationNurseListRepository;
use Illuminate\View\View;

final class NursePasswordAttentionPageController extends Controller
{
    public function __invoke(IntegrationNurseListRepository $repository): View
    {
        $this->authorize('viewAny', User::class);

        return view('integration.nurses.password-attention', [
            'rows' => $repository->passwordAttentionForFrontend(auth()->user()),
            'api' => [
                'list' => route('integration.nurses.data.password-attention'),
                'mainIndex' => route('integration.nurses.index'),
                'forcePasswordResetBase' => url('/integration/nurses'),
                'resolveTicketBase' => url('/integration/nurses'),
            ],
        ]);
    }
}
