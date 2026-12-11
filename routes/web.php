<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DiagnosisHistoryController;
use App\Http\Controllers\Admin\KnowledgeCatalogController;
use App\Http\Controllers\Admin\ForwardChainingRuleController;
use App\Http\Controllers\Admin\SolutionController;
use App\Http\Controllers\Admin\UserManagementController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:6,1')->name('login.store');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->middleware('throttle:6,1')->name('register.store');
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->middleware('throttle:3,1')->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])->middleware('throttle:3,1')->name('password.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'user'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->middleware('throttle:5,1')->name('profile.password.update');
    Route::get('/history', [DiagnosisHistoryController::class, 'index'])->name('history.index');
    Route::post('/consultations', [ConsultationController::class, 'start'])->middleware('throttle:10,1')->name('consultations.start');
    Route::get('/consultations/{session}', [ConsultationController::class, 'show'])->name('consultations.show');
    Route::post('/consultations/{session}/submit', [ConsultationController::class, 'submit'])->middleware('throttle:10,1')->name('consultations.submit');
    Route::get('/consultations/{session}/result', [ConsultationController::class, 'result'])->name('consultations.result');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function (): void {
    Route::get('/', [DashboardController::class, 'admin'])->name('dashboard');
    Route::get('/catalog', [KnowledgeCatalogController::class, 'index'])->name('catalog.index');
    Route::get('/components', [KnowledgeCatalogController::class, 'components'])->name('components.index');
    Route::get('/damages', [KnowledgeCatalogController::class, 'damages'])->name('damages.index');
    Route::get('/symptoms', [KnowledgeCatalogController::class, 'symptoms'])->name('symptoms.index');
    Route::get('/forward-rules', [ForwardChainingRuleController::class, 'index'])->name('forward-rules.index');
    Route::post('/forward-rules', [ForwardChainingRuleController::class, 'store'])->name('forward-rules.store');
    Route::put('/forward-rules/{rule}', [ForwardChainingRuleController::class, 'update'])->name('forward-rules.update');
    Route::delete('/forward-rules/{rule}', [ForwardChainingRuleController::class, 'destroy'])->name('forward-rules.destroy');
    Route::get('/solutions', [SolutionController::class, 'index'])->name('solutions.index');
    Route::post('/solutions', [SolutionController::class, 'store'])->name('solutions.store');
    Route::put('/solutions/{solution}', [SolutionController::class, 'update'])->name('solutions.update');
    Route::delete('/solutions/{solution}', [SolutionController::class, 'destroy'])->name('solutions.destroy');
    Route::post('/catalog/components', [KnowledgeCatalogController::class, 'storeComponent'])->name('catalog.components.store');
    Route::put('/catalog/components/{component}', [KnowledgeCatalogController::class, 'updateComponent'])->name('catalog.components.update');
    Route::delete('/catalog/components/{component}', [KnowledgeCatalogController::class, 'destroyComponent'])->name('catalog.components.destroy');
    Route::post('/catalog/damages', [KnowledgeCatalogController::class, 'storeDamage'])->name('catalog.damages.store');
    Route::put('/catalog/damages/{damage}', [KnowledgeCatalogController::class, 'updateDamage'])->name('catalog.damages.update');
    Route::delete('/catalog/damages/{damage}', [KnowledgeCatalogController::class, 'destroyDamage'])->name('catalog.damages.destroy');
    Route::post('/catalog/symptoms', [KnowledgeCatalogController::class, 'storeSymptom'])->name('catalog.symptoms.store');
    Route::put('/catalog/symptoms/{symptom}', [KnowledgeCatalogController::class, 'updateSymptom'])->name('catalog.symptoms.update');
    Route::delete('/catalog/symptoms/{symptom}', [KnowledgeCatalogController::class, 'destroySymptom'])->name('catalog.symptoms.destroy');
    Route::post('/catalog/damages/{damage}/symptoms', [KnowledgeCatalogController::class, 'storeDamageSymptom'])->name('catalog.damages.symptoms.store');
    Route::put('/catalog/damages/{damage}/symptoms/{rule}', [KnowledgeCatalogController::class, 'updateDamageSymptom'])->name('catalog.damages.symptoms.update');
    Route::delete('/catalog/damages/{damage}/symptoms/{rule}', [KnowledgeCatalogController::class, 'destroyDamageSymptom'])->name('catalog.damages.symptoms.destroy');
    Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
    Route::put('/users/{user}/role', [UserManagementController::class, 'updateRole'])->name('users.role.update');
});
