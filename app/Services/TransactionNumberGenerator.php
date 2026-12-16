<?php

namespace App\Services;

class TransactionNumberGenerator
{
    public function incoming(): string
    {
        return 'IN-'.now()->format('Ymd').'-'.strtoupper(bin2hex(random_bytes(8)));
    }

    public function outgoing(): string
    {
        return 'OUT-'.now()->format('Ymd').'-'.strtoupper(bin2hex(random_bytes(8)));
    }
}
