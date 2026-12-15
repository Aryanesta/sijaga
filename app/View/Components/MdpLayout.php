<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class MdpLayout extends Component
{
    public function __construct(
        public ?string $pageTitle = null,
        public string $module = 'patients',
    ) {}

    public function render(): View
    {
        return view('layouts.mdp');
    }
}
