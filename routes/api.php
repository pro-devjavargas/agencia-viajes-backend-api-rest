<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Visitor\VisitorController;
use App\Http\Controllers\Backend\Visitor\VisitorBackendController;
use App\Http\Controllers\Backend\Agent\AgentBackendController;
use App\Http\Controllers\Api\Auth\AuthController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');
Broadcast::routes(['middleware' => ['cors', 'auth:api']]);
require base_path('routes/channels.php');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::group(['middleware' => ['cors', 'auth:api'], 'prefix' => 'admin',], function ()
{
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/visitantes', [VisitorBackendController::class, 'index']);
    Route::get('/agentes', [AgentBackendController::class, 'index']);
});

// Permite máximo 15 peticiones por minuto desde la misma IP
Route::middleware('throttle:15,1')->group(function () {
    Route::get('/visitor/landing-page', [VisitorController::class, 'index']);
    Route::post('/visitor/register', [VisitorController::class, 'store']);
});
