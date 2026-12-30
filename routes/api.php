<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\AuthController;
use App\Models\Media;

// ==========================================
// PUBLIC ROUTES
// ==========================================

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

// Media dapat dilihat oleh semua pengguna
Route::get('/media', [MediaController::class, 'index']);
Route::get('/media/{media}', [MediaController::class, 'show']);


// ==========================================
// PROTECTED ROUTES - JWT AUTHENTICATION
// ==========================================

Route::middleware('auth:api')->group(function () {

    // Authentication
    Route::prefix('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });

    // ======================================
    // USER COLLECTION
    // ======================================

    // Menambahkan media ke koleksi
    Route::post('/media/{id}/collection', function (Request $request, $id) {
        $media = Media::findOrFail($id);

        $request->user()->media()
            ->syncWithoutDetaching([$media->id]);

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil ditambahkan ke koleksi'
        ]);
    });

    // Menampilkan koleksi
    Route::get('/collection', function (Request $request) {
        return response()->json([
            'success' => true,
            'data' => $request->user()->media
        ]);
    });

    // Menghapus media dari koleksi
    Route::delete('/media/{id}/collection', function (Request $request, $id) {
        $media = Media::findOrFail($id);

        $request->user()->media()->detach($media->id);

        return response()->json([
            'success' => true,
            'message' => 'Media berhasil dihapus dari koleksi'
        ]);
    });


    // ======================================
    // CREATOR STUDIO
    // ======================================

    Route::middleware('creator')
        ->prefix('creator')
        ->group(function () {

            // Menampilkan media milik Creator yang login
            Route::get('/media', [MediaController::class, 'creatorIndex']);

            // Menambahkan, mengedit, dan menghapus media
            Route::apiResource('media', MediaController::class)
                ->only(['store', 'update', 'destroy']);

        });

});
