<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class SurgicareLayout extends Component
{
    public function __construct(
        public ?string $pageTitle = null,
        public ?string $breadcrumb = null,
    ) {}

    public function render(): View
    {
        return view('layouts.surgicare');
    }
}
