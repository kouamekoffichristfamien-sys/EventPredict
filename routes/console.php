<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Libère chaque minute les réservations de billets expirées (15 minutes).
Schedule::command('commandes:expirer')->everyMinute()->withoutOverlapping();
