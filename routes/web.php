<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\YoutubeController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\EngagementController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // YouTube routes
    Route::get('/auth/google', [YouTubeController::class, 'redirect'])->name('youtube.redirect');
    Route::get('/auth/google/callback', [YouTubeController::class, 'callback'])->name('youtube.callback');
    Route::get('/youtube/videos', [YouTubeController::class, 'videos'])->name('youtube.videos');

    // Campaign routes
    Route::get('/campaigns', [CampaignController::class, 'index'])->name('campaigns.index');
    Route::get('/campaigns/create', [CampaignController::class, 'create'])->name('campaigns.create');
    Route::post('/campaigns/store', [CampaignController::class, 'store'])->name('campaigns.store');
    Route::post('/campaigns/{campaign}/refresh', [CampaignController::class, 'refreshEngagement'])->name('campaigns.refresh');
        Route::post('/campaigns/{campaign}/engage', [EngagementController::class, 'store'])->name('campaigns.engage');

});

require __DIR__.'/auth.php';
