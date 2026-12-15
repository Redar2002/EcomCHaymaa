<?php

use Illuminate\Support\Facades\Schedule;

// Relance automatique des e-mails de confirmation non envoyés (échec SMTP, etc.).
Schedule::command('orders:send-confirmations')
    ->everyFifteenMinutes()
    ->withoutOverlapping();
