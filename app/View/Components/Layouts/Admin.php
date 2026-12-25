<?php

namespace App\View\Components\Layouts;

use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * Komponen Blade untuk layout panel Super Admin (<x-layouts.admin>).
 */
class Admin extends Component
{
    /**
     * Render view layout admin utama.
     */
    public function render(): View
    {
        return view('layouts.admin');
    }
}
