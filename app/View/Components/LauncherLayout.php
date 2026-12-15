<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class LauncherLayout extends Component
{
    public function __construct(
        public bool $portal = false,
    ) {}

    public function render(): View
    {
        return view('layouts.launcher');
    }
}
