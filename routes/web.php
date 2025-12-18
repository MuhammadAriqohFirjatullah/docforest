<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\PermissionRequestController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\NotificationController;

// Auth
Route::get('login', [AuthController::class, 'showLogin'])->name('login');
Route::post('login', [AuthController::class, 'login']);
Route::get('register', [AuthController::class, 'showRegister'])->name('register');
Route::post('register', [AuthController::class, 'register']);
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Protected routes
Route::middleware('auth')->group(function () {
    Route::get('/home', function () { return view('home'); })->name('home');

    // Documents
    Route::get('documents', [DocumentController::class, 'index'])->name('documents.index');
    Route::get('documents/personal', [DocumentController::class, 'personal'])->name('documents.personal');
    Route::get('documents/{document}/edit', [DocumentController::class, 'edit'])->name('documents.edit');
    Route::put('documents/{document}', [DocumentController::class, 'update'])->name('documents.update');
    Route::get('documents/create', [DocumentController::class, 'create'])->name('documents.create');
    Route::post('documents', [DocumentController::class, 'store'])->name('documents.store');
    Route::get('documents/{document}', [DocumentController::class, 'show'])->name('documents.show');
    Route::get('documents/{document}/inline', [DocumentController::class, 'inline'])->name('documents.inline');
    Route::get('documents/{document}/download', [DocumentController::class, 'download'])->name('documents.download');
    Route::delete('documents/{document}/delete', [DocumentController::class, 'destroy'])->name('documents.destroy');

    // Permission requests
    Route::post('permission-requests', [PermissionRequestController::class, 'store'])->name('permission_requests.store');
    Route::post('permission-requests/{request}/approve', [PermissionRequestController::class, 'approve'])->name('permission_requests.approve');
    Route::post('permission-requests/{request}/reject', [PermissionRequestController::class, 'reject'])->name('permission_requests.reject');

    // Notifications
    Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.mark_all_read');
    Route::post('notifications/{notification}/mark-read', [NotificationController::class, 'markRead'])->name('notifications.mark_read');

    // Admin (controller will check role)
    Route::get('admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::post('admin/users/{user}/approve', [AdminController::class, 'approveUser'])->name('admin.users.approve');
    Route::post('admin/users/{user}/delete', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    // Approvals management
    Route::get('admin/approvals', [AdminController::class, 'approvals'])->name('admin.approvals');
    Route::get('admin/documents', [AdminController::class, 'documents'])->name('admin.documents');
    Route::post('admin/documents/{document}/delete', [AdminController::class, 'deleteDocument'])->name('admin.documents.delete');

    // Profile
    Route::get('profile/edit', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
});
