<?php

use Botble\VoiceSearch\Http\Controllers\Settings\VoiceSearchSettingController;
use Botble\VoiceSearch\Http\Controllers\UserChatGPTController; 
use Botble\Base\Facades\BaseHelper;
use Illuminate\Support\Facades\Route;

Route::prefix(BaseHelper::getAdminPrefix() . '/voice-search')
    ->name('voice-search.settings')
    ->middleware(['core', 'web', 'auth'])
    ->group(function () {
        Route::group(['permission' => 'voice-search.settings'], function () {
            Route::get('/', [VoiceSearchSettingController::class, 'edit']);
            Route::put('/', [VoiceSearchSettingController::class, 'update'])->name('.update');
        });
    });
    

// New route for ChatGPT voice search
Route::prefix('voice-search') // user-level prefix
    ->middleware(['web']) // optional: 'auth' if you want only logged-in users
    ->group(function () {
        Route::post('/get-answer', [UserChatGPTController::class, 'getChatGPTAnswer'])
            ->name('voice-search.user.get-answer');
    });