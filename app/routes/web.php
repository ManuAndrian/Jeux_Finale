<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FirestoreTestController;
use App\Services\FirebaseService;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\PanneController;
use App\Services\Firestore\PanneService;
use Google\Cloud\Firestore\FirestoreClient;
use App\Http\Controllers\TestFirestoreController;


Route::get('/', function () {
    return view('welcome');
});

Route::post('/voitures/insert', [PanneController::class, 'insert']);

Route::get('/voitures/insert', [PanneController::class, 'insert']);
