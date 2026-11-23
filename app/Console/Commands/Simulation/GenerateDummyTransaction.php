<?php

namespace App\Console\Commands\Simulation;

use App\Services\Simulation\TransactionSimulatorService;
use Illuminate\Console\Command;

/**
 * FR-09-FR-13, ALUR §3: dipicu Laravel Scheduler (routes/console.php).
 */
class GenerateDummyTransaction extends Command
{
    protected $signature = 'simulation:generate-transaction';

    protected $description = 'Menghasilkan satu transaksi dummy jika simulasi sedang aktif.';

    public function handle(TransactionSimulatorService $simulator): int
    {
        if (! config('simulation.enabled')) {
            $this->info('Simulasi transaksi dummy sedang nonaktif (SIMULATION_ENABLED=false).');

            return self::SUCCESS;
        }

        $log = $simulator->run();

        match ($log->status) {
            'success' => $this->info("Berhasil: {$log->message}"),
            'skipped' => $this->warn("Dilewati: {$log->message}"),
            default => $this->error("Gagal: {$log->message}"),
        };

        return self::SUCCESS;
    }
}