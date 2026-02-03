<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\PanneController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PanneTypeController;
use App\Http\Controllers\PanneTypeControllerOperation;
use App\Http\Controllers\FirebaseUserController;

use App\Http\Controllers\ReparationController;

/* FROM  FIRE BASE */ 
Route::get('/firebase/users', [FirebaseUserController::class, 'index']);


/* GETTER SETTER DATABASE */ 


Route::post('/login', [AdminAuthController::class, 'login']);
Route::get('/voitures-en-panne', [PanneController::class, 'voituresEnPanne']);
Route::get('/panne-types', [PanneTypeController::class, 'index']);
Route::post('/panne-types', [PanneTypeController::class, 'store']);
Route::delete('/panne-types/{id}', [PanneTypeController::class, 'destroy']);
Route::post('/panne-types/sync-firebase', [PanneTypeController::class, 'CREATE_FromFirebase']);



/* OPERATION */ 
Route::get('/panne-types/montantTotal', [PanneTypeControllerOperation::class, 'montantTotal']);

Route::get(
    '/voitures/{voitureId}/reparations',
    [ReparationController::class, 'byVoiture']
);