<?php

namespace Tests\Feature\Simulation;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * FR-11, ALUR §3: command yang dipicu scheduler, bisa dinonaktifkan via konfigurasi.
 */
class GenerateDummyTransactionCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_command_creates_transaction_when_simulation_enabled(): void
    {
        config(['simulation.enabled' => true]);
        Product::factory()->count(3)->create(['is_active' => true]);

        $this->artisan('simulation:generate-transaction')->assertExitCode(0);

        $this->assertDatabaseCount('transactions', 1);
        $this->assertDatabaseCount('simulation_logs', 1);
    }

    public function test_command_does_nothing_when_simulation_disabled(): void
    {
        config(['simulation.enabled' => false]);
        Product::factory()->count(3)->create(['is_active' => true]);

        $this->artisan('simulation:generate-transaction')->assertExitCode(0);

        $this->assertDatabaseCount('transactions', 0);
        $this->assertDatabaseCount('simulation_logs', 0);
    }
}