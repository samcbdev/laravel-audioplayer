<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\Common\TrackRequestController;
use App\Http\Controllers\API\Player\AudioTrackController;
use App\Http\Controllers\API\Player\PlaylistController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('v1')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);
});

Route::prefix('v1')->middleware('auth:api')->group(function () {
    Route::post('verifyOtp', [AuthController::class, 'verifyOtp']);
    Route::post('setPswdPin', [AuthController::class, 'setPswdPin']);
    Route::post('fillUserForm', [AuthController::class, 'fillUserForm']);

    Route::post('addAudio', [AudioTrackController::class, 'addAudio']);
    Route::post('listAudio', [AudioTrackController::class, 'listAudio']);
    Route::post('editAudio/{id}', [AudioTrackController::class, 'editAudio']);

    Route::post('listPlaylist', [PlaylistController::class, 'listPlaylist']);
    Route::post('createPlaylist', [PlaylistController::class, 'createPlaylist']);
    Route::post('editPlaylist/{id}', [PlaylistController::class, 'editPlaylist']);
    Route::post('playlist/addTrack/{id}', [PlaylistController::class, 'addTrackToPlaylist']);

    Route::post('listTrackRequests', [TrackRequestController::class, 'listTrackRequests']);
    Route::post('requestTrack', [TrackRequestController::class, 'requestTrack']);
    Route::post('updateRequestedTrack/{id}', [TrackRequestController::class, 'updateRequestedTrack']);

    Route::post('logout', [AuthController::class, 'logout']);
});
