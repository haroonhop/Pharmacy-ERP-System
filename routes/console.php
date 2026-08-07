<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment('Pharmacy ERP application ready.');
})->purpose('Display an inspiring quote');
