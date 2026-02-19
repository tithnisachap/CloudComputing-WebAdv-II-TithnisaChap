<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetRequestController;
use App\Http\Controllers\AssetReturnController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\OfficerDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| This file defines all the routes for your application.
|
| IMPORTANT: The order of routes can matter. More specific routes should
| often come before more general ones.
|
*/

// =========================================================================
// 1. PUBLIC & AUTHENTICATION ROUTES
// =========================================================================

// Publicly Accessible Pages
Route::get('/', fn() => view('main'))->name('main');

// SIGNUP ROUTES: Displays form and handles submission
Route::get('/signup', fn() => view('auth.signup'))->name('signup');
Route::post('/signup', [AuthController::class, 'register']); // This route already points to the register method

// --- Authentication Logic ---

// Admin specific login route
Route::get('/admin/login', [AuthController::class, 'showAdminLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin']);

// Regular user login route
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Logout route for both officers and admins
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// =========================================================================
// 2. OFFICER ROUTES (MUST BE LOGGED IN)
// =========================================================================

Route::middleware(['auth'])->prefix('officer')->name('officer.')->group(function () {

    // Officer Dashboard
    Route::get('/dashboard', [OfficerDashboardController::class, 'index'])->name('dashboard');

    // Asset Request Workflow
    Route::get('/assets', [AssetController::class, 'index'])->name('assets'); // Page to see available assets
    Route::post('/request', [AssetRequestController::class, 'store'])->name('request.store'); // Form submission for a request

    // History & Assigned Assets
    Route::get('/request-history', [AssetRequestController::class, 'history'])->name('request-history'); // Page with user's request history
    Route::get('/assigned-assets', [AssetController::class, 'assignedAssets'])->name('assigned-assets'); // Page with user's current assigned assets

    // Asset Return Workflow
    Route::get('/return', [AssetReturnController::class, 'create'])->name('return'); // Page with the return form
    Route::post('/return', [AssetReturnController::class, 'store'])->name('return.store'); // Form submission for a return

    // User Profile Management
    Route::get('/profile', [UserController::class, 'showProfile'])->name('profile'); // Page to view profile
    Route::patch('/profile', [UserController::class, 'updateProfile'])->name('profile.update'); // Form submission to update profile

});


// =========================================================================
// 3. ADMIN ROUTES (MUST BE LOGGED IN)
// =========================================================================

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Admin Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Asset Requests Management
    Route::get('/requests', [AssetRequestController::class, 'index'])->name('requests'); // View all requests
    Route::post('/requests/{assetRequest}/update', [AssetRequestController::class, 'updateStatus'])->name('requests.update'); // Approve/Deny a request

    // Asset Management (CRUD) - EXPLICITLY DEFINED ROUTES
    Route::get('/assets', [AssetController::class, 'adminIndex'])->name('assets.index'); // List all assets
    Route::get('/assets/create', [AssetController::class, 'create'])->name('assets.create'); // Show create form
    Route::post('/assets', [AssetController::class, 'store'])->name('assets.store'); // Store new asset
    Route::get('/assets/{asset}/edit', [AssetController::class, 'edit'])->name('assets.edit'); // Show edit form
    Route::patch('/assets/{asset}', [AssetController::class, 'update'])->name('assets.update'); // Update asset
    Route::delete('/assets/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy'); // Delete asset


    // Admin Profile Management
    Route::get('/profile', [UserController::class, 'showProfile'])->name('profile');
    Route::patch('/profile', [UserController::class, 'updateProfile'])->name('profile.update');

    // User Invitation Management
    Route::get('/invite', [UserController::class, 'indexInvite'])->name('invite'); // Show invite form and list invitations
    Route::post('/invite', [UserController::class, 'storeInvite'])->name('invite.store'); // Store new invitation

    // Asset Inventory Summary
    Route::get('/inventory', [AssetController::class, 'inventorySummary'])->name('inventory'); // Show inventory summary

    // Maintenance History (Placeholder)
    Route::get('/maintenance', fn() => view('admin.maintenance'))->name('maintenance');

});
