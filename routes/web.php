<?php

use App\Http\Controllers\CustomAuthController;
use App\Http\Controllers\ProjectCostController;
use App\Http\Controllers\ProjectWorkController;
use App\Http\Controllers\QueryBuilderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/learn-query', [QueryBuilderController::class, 'list']);
Route::get('/login', [CustomAuthController::class, 'login'])->name('login');
Route::post('/login', [CustomAuthController::class, 'loginSubmit'])->name('login.submit');
Route::get('/dashboard', [CustomAuthController::class, 'dashboard'])->middleware('custom.auth')->name('custom_auth.dashboard');
Route::get('/project/work/create', [ProjectWorkController::class, 'create'])->name('project_works.create');
Route::post('/project/work/store', [ProjectWorkController::class, 'store'])->name('project_works.store');
Route::get('/project/work/{id}/edit', [ProjectWorkController::class, 'edit'])->name('project_works.edit');
// Update project work
Route::put('/project/work/{id}/update', [ProjectWorkController::class, 'update'])->name('project_works.update');

Route::delete('/project/work/{id}/delete', [ProjectWorkController::class, 'destroy'])->name('project_works.destroy');

Route::get('project-costs/create', [ProjectCostController::class, 'create'])->name('project_costs.create');
Route::post('project-costs/store', [ProjectCostController::class, 'store'])->name('project_costs.store');
Route::get('/project-costs/{id}/edit', [ProjectCostController::class, 'edit'])->name('project_costs.edit');
Route::put('/project-costs/{id}/update', [ProjectCostController::class, 'update'])->name('project_costs.update');
Route::delete('/project-costs/{id}/delete', [ProjectCostController::class, 'destroy'])->name('project_costs.destroy');
