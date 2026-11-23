<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['run_at', 'status', 'transactions_generated', 'message'])]
class SimulationLog extends Model
{
    protected function casts(): array
    {
        return [
            'run_at' => 'datetime',
        ];
    }
}
