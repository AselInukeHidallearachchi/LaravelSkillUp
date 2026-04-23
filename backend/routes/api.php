<?php

use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::get('/health', fn () => response()->json([
        'status' => 'ok',
        'service' => 'asset-request-backend',
        'version' => 'v1',
    ]));

    Route::prefix('auth')->group(function (): void {
        Route::get('/_placeholder', fn () => response()->json([
            'message' => 'Auth service endpoints will be implemented on Days 4-6.',
        ]));
    });

    Route::prefix('requests')->group(function (): void {
        Route::get('/_placeholder', fn () => response()->json([
            'message' => 'Asset request service endpoints will be implemented from Day 7.',
        ]));
    });
});
