<?php

namespace App\View\Components;

use Illuminate\View\Component;
use Illuminate\View\View;

class GuestSplitLayout extends Component
{
    public function __construct(
        public string $heroTitle = 'Giggle Bali: Coffee Shop Management dalam Satu Platform',
        public string $heroSubtitle = 'Satu platform untuk penjualan, produksi, dan persediaan - rapi, akurat, dan selalu sinkron.',
    ) {
    }

    /**
     * Get the view / contents that represents the component.
     */
    public function render(): View
    {
        return view('layouts.guest-split');
    }
}