<?php

use App\Console\Commands\Simulation\GenerateDummyTransaction;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// FR-11, ALUR §3: scheduler memicu simulasi setiap menit.
// withoutOverlapping() memenuhi "proses berikutnya tidak boleh menumpuk" (ALUR §3).
Schedule::command(GenerateDummyTransaction::class)
    ->everyMinute()
    ->withoutOverlapping();