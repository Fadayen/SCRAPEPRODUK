<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScrapeWebhookController;

Route::post('/scrape/import', [App\Http\Controllers\Api\ScrapeController::class, 'import']);

