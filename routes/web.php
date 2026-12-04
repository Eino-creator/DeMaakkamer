<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ContractorController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\RequesterController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::inertia('/', 'Welcome')->name('home');

Route::middleware(['auth', 'redirect.role'])->group(function () {
    Route::get('/dashboard', function () {
        // Dit gaat niks doen omdat de middleware redirect.role de gebruiker al naar de juiste dashboard route stuurt.
    })->name('dashboard');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin')->middleware(['admin']);
    Route::get('/contractor', [ContractorController::class, 'index'])->name('contractor')->middleware(['contractor']);
    Route::get('/contractor/projects', [ContractorController::class, 'projects'])->name('contractorProjects')->middleware(['contractor']);
    Route::get('/requester', [RequesterController::class, 'index'])->name('requester')->middleware(['requester']);
});

Route::middleware(['auth', 'requester'])->post('/projects', [ProjectController::class, 'store'])->name('projects.store');
Route::middleware(['auth', 'contractor'])->patch('/projects/{project}/accept', [ProjectController::class, 'accept'])->name('projects.accept');
Route::middleware(['auth', 'admin'])->post('/materials', [MaterialController::class, 'store'])->name('materials.store');

Route::middleware(['auth'])->get('/projects/{project}/chat', [ProjectController::class, 'chat'])->name('projects.chat');

Route::middleware(['auth'])->post('/projects/{project}/send-message', [ProjectController::class, 'sendMessage'])->name('projects.sendMessage');
Route::middleware(['auth', 'contractor'])->post('/projects/{project}/send-cost', [ProjectController::class, 'sendCost'])->name('projects.sendCost');
Route::middleware(['auth', 'requester'])->post('/projects/{project}/accept-cost', [ProjectController::class, 'acceptCost'])->name('projects.acceptCost');

Route::middleware(['auth', 'requester'])->post('/projects/{project}/upload-file', [ProjectController::class, 'uploadFile'])->name('projects.uploadFile');
Route::middleware(['auth', 'contractor'])->get('/projects/{project}/download-file/{file}', [ProjectController::class, 'downloadFile'])->name('projects.downloadFile');
Route::middleware(['auth'])->get('/projects/{project}/invoice', [InvoiceController::class, 'generateInvoice'])->name('projects.invoice');

Route::middleware(['auth'])->get('/users/{user}/profile', [UserController::class, 'profile'])->name('users.profile');
Route::middleware(['auth', 'contractor'])->post('/users/{user}/upload-picture', [UserController::class, 'uploadPicture'])->name('users.upload-picture');


require __DIR__.'/settings.php';
