<?php

namespace App\Enums;

enum TransactionSource: string
{
    case Simulation = 'simulation';
    case Actual = 'actual';
}
