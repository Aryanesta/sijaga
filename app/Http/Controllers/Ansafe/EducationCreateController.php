<?php

namespace App\Http\Controllers\Ansafe;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

final class EducationCreateController extends Controller
{
    public function __invoke(): RedirectResponse
    {
        return redirect()->route('apps.ansafe.education.index', ['create' => 1]);
    }
}
