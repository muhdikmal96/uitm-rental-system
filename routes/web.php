<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\LifestyleProfileController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoomManagementController;
use App\Http\Controllers\RentalApplicationController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // UPNR Admin Verification Pipeline Routes
    Route::get('/upnr/verification', [PropertyController::class, 'adminIndex'])->name('admin.properties');
    Route::post('/upnr/properties/{id}/approve', [PropertyController::class, 'approve'])->name('admin.properties.approve');
    Route::post('/upnr/properties/{id}/reject', [PropertyController::class, 'reject'])->name('admin.properties.reject');
    // Landlord Resubmit Rejected Property
    Route::post('/landlord/properties/{id}/resubmit', [PropertyController::class, 'resubmit'])->name('landlord.properties.resubmit');
    // Room & Tenant Management Routes
    Route::post('/properties/{property}/rooms/auto-generate', [RoomManagementController::class, 'autoGenerateRooms'])->name('rooms.auto_generate');
    Route::post('/properties/{property}/rooms', [RoomManagementController::class, 'storeRoom'])->name('rooms.store');
    Route::post('/rooms/{room}/assign', [RoomManagementController::class, 'assignTenant'])->name('rooms.assign_tenant');
    Route::delete('/tenants/{tenant}', [RoomManagementController::class, 'removeTenant'])->name('rooms.remove_tenant');
    // Rental Applications
    Route::post('/rental-applications', [RentalApplicationController::class, 'store'])->name('rental.applications.store');
    Route::post('/rental-applications/{id}/approve', [RentalApplicationController::class, 'approve'])->name('rental.applications.approve');
    Route::post('/rental-applications/{id}/reject', [RentalApplicationController::class, 'reject'])->name('rental.applications.reject');
});

Route::get('/landlord/properties', [PropertyController::class, 'index'])->name('landlord.properties');
Route::post('/landlord/properties', [PropertyController::class, 'store'])->name('landlord.properties.store');


// Public / Student Rental Directory
Route::get('/directory', [PropertyController::class, 'directory'])->name('properties.directory');
Route::middleware(['auth'])->group(function () {
    Route::get('/my-accommodation', [\App\Http\Controllers\StudentAccommodationController::class, 'index'])->name('student.accommodation');
});
require __DIR__ . '/auth.php';

// Housemate Matching Board Routes
Route::get('/housemates', [LifestyleProfileController::class, 'index'])->name('housemates.index');
Route::post('/housemates/preference', [LifestyleProfileController::class, 'storeOrUpdate'])->name('housemates.store');

// In-App Chat Routes
Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
Route::get('/chat/start/{receiverId}', [ChatController::class, 'startOrOpen'])->name('chat.start');
Route::get('/chat/{conversationId}', [ChatController::class, 'index'])->name('chat.show');
Route::post('/chat/{conversationId}/send', [ChatController::class, 'sendMessage'])->name('chat.send');

Route::get('/upnr/all-properties', [PropertyController::class, 'adminAllProperties'])->name('admin.properties.all');
Route::get('/upnr/landlords', [PropertyController::class, 'adminLandlords'])->name('admin.landlords');
