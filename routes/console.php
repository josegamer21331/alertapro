<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Modules\Eventos\Console\Commands\NotificarEventosCommand;

// Programar el comando para correr automáticamente
Schedule::command('alertapro:notificar')->dailyAt('08:00');

// Comando de ejemplo (opcional)
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
