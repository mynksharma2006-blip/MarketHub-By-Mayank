<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('marketplace:about', function (): void {
    $this->info('MarketHub multi-vendor marketplace');
})->purpose('Display marketplace information');
