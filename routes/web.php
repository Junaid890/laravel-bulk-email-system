<?php

use App\Http\Controllers\CampaignController;
use App\Http\Controllers\SubscriberController;
use Illuminate\Support\Facades\Route;

// Dashboard
Route::get('/', [CampaignController::class, 'dashboard'])->name('dashboard');

// Subscribers
Route::resource('subscribers', SubscriberController::class)->except(['show']);
Route::patch('subscribers/{subscriber}/toggle', [SubscriberController::class, 'toggleStatus'])->name('subscribers.toggle');
Route::post('subscribers/import', [SubscriberController::class, 'import'])->name('subscribers.import');

// Campaigns
Route::resource('campaigns', CampaignController::class);
Route::post('campaigns/{campaign}/send', [CampaignController::class, 'send'])->name('campaigns.send');
