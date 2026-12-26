<?php

use App\Http\Controllers\Admin\ActivityVerificationController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Community\ActivityCompletionController;
use App\Http\Controllers\Community\ActivityController as CommunityActivityController;
use App\Http\Controllers\Community\ActivityDocumentationController;
use App\Http\Controllers\Community\CommunityApplicantController as CommunityApplicationController;
use App\Http\Controllers\Community\CommunityGalleryController;
use App\Http\Controllers\Community\DonationController as CommunityDonationController;
use App\Http\Controllers\CommunityProfileController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicCommunityController;
use App\Http\Controllers\User\ActivityExplorationController;
use App\Http\Controllers\User\ApplicationController as UserApplicationController;
use App\Http\Controllers\User\DonationController as UserDonationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ActivityExplorationController::class, 'index'])->name('home');
Route::get('/activities', [ActivityExplorationController::class, 'index'])->name('activities.index');
Route::get('/activities/{id}', [ActivityExplorationController::class, 'show'])->whereNumber('id')->name('activities.show');
Route::get('/activities/{id}/completion/document', [ActivityExplorationController::class, 'completionDocument'])->whereNumber('id')->name('activities.completion.document');
Route::get('/communities/{id}', [PublicCommunityController::class, 'show'])->whereNumber('id')->name('communities.show');

// Fitur Autentikasi & Registrasi Peran (FR-01: Relawan & Komunitas)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.perform');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.perform');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/avatar', [ProfileController::class, 'destroyAvatar'])->name('profile.avatar.destroy');
    Route::post('/activities/{id}/apply', [UserApplicationController::class, 'store'])->whereNumber('id')->name('activities.apply');
    Route::get('/activities/{id}/donate', [UserDonationController::class, 'create'])->whereNumber('id')->name('activities.donations.create');
    Route::post('/activities/{id}/donate', [UserDonationController::class, 'store'])->whereNumber('id')->name('activities.donate.store');
    Route::post('/activities/{id}/donations', [UserDonationController::class, 'store'])->whereNumber('id')->name('activities.donations.store');
    Route::get('/my-donations/{donation}/proof', [UserDonationController::class, 'proof'])->name('user.donations.proof');
    Route::get('/my-activities', [UserApplicationController::class, 'myActivities'])->name('user.my-activities');
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::redirect('/admin', '/admin/dashboard');
    Route::get('/admin/verifications', [ActivityVerificationController::class, 'index'])->name('admin.verifications.index');
    Route::get('/admin/verifications/{id}', [ActivityVerificationController::class, 'show'])->whereNumber('id')->name('admin.verifications.show');
    Route::post('/admin/verifications/{id}/approve', [ActivityVerificationController::class, 'approve'])->whereNumber('id')->name('admin.verifications.approve');
    Route::post('/admin/verifications/{id}/reject', [ActivityVerificationController::class, 'reject'])->whereNumber('id')->name('admin.verifications.reject');
});

Route::middleware(['auth', 'role:community'])->group(function () {
    Route::get('/community/gallery', [CommunityGalleryController::class, 'index'])->name('community.gallery.index');
    Route::post('/community/gallery', [CommunityGalleryController::class, 'store'])->name('community.gallery.store');
    Route::delete('/community/gallery/{id}', [CommunityGalleryController::class, 'destroy'])->whereNumber('id')->name('community.gallery.destroy');
    Route::get('/community/profile', [CommunityProfileController::class, 'edit'])->name('community.profile.edit');
    Route::put('/community/profile', [CommunityProfileController::class, 'update'])->name('community.profile.update');
    Route::get('/community/my-activities', [CommunityActivityController::class, 'myActivities'])->name('community.my-activities');
    Route::get('/community/activities', fn () => redirect()->route('community.my-activities'))
        ->name('community.activities.index');
    Route::get('/community/activities/create', [CommunityActivityController::class, 'create'])->name('community.activities.create');
    Route::post('/community/activities', [CommunityActivityController::class, 'store'])->name('community.activities.store');
    Route::get('/community/activities/{id}/edit', [CommunityActivityController::class, 'edit'])->whereNumber('id')->name('community.activities.edit');
    Route::put('/community/activities/{id}', [CommunityActivityController::class, 'update'])->whereNumber('id')->name('community.activities.update');
    Route::get('/community/activities/{id}/applicants', [CommunityApplicationController::class, 'index'])->whereNumber('id')->name('community.activities.applicants.index');
    Route::get('/community/activities/{activityId}/donations', [CommunityDonationController::class, 'index'])->whereNumber('activityId')->name('community.donations.index');
    Route::get('/community/activities/{activityId}/documentations', [ActivityDocumentationController::class, 'index'])->whereNumber('activityId')->name('community.activities.documentations.index');
    Route::post('/community/activities/{activityId}/documentations', [ActivityDocumentationController::class, 'store'])->whereNumber('activityId')->name('community.activities.documentations.store');
    Route::put('/community/documentations/{id}', [ActivityDocumentationController::class, 'update'])->whereNumber('id')->name('community.documentations.update');
    Route::delete('/community/documentations/{id}', [ActivityDocumentationController::class, 'destroy'])->whereNumber('id')->name('community.documentations.destroy');
    Route::patch('/community/donations/{donationId}', [CommunityDonationController::class, 'decide'])->whereNumber('donationId')->name('community.donations.decide');
    Route::post('/community/donations/{donationId}/verify', [CommunityDonationController::class, 'verify'])->whereNumber('donationId')->name('community.donations.verify');
    Route::get('/community/donations/{donationId}/proof', [CommunityDonationController::class, 'proof'])->whereNumber('donationId')->name('community.donations.proof');
    Route::get('/community/activities/{activityId}/completion', [ActivityCompletionController::class, 'create'])->whereNumber('activityId')->name('community.activities.completion.create');
    Route::get('/community/activities/{activityId}/complete', [ActivityCompletionController::class, 'create'])->whereNumber('activityId')->name('community.activities.complete');
    Route::post('/community/activities/{activityId}/completion', [ActivityCompletionController::class, 'store'])->whereNumber('activityId')->name('community.activities.completion.store');
    Route::get('/community/activities/{activityId}/completion/document', [ActivityCompletionController::class, 'document'])->whereNumber('activityId')->name('community.activities.completion.document');
    Route::post('/community/applications/{id}/accept', [CommunityApplicationController::class, 'accept'])->whereNumber('id')->name('community.applications.accept');
    Route::post('/community/applications/{id}/reject', [CommunityApplicationController::class, 'reject'])->whereNumber('id')->name('community.applications.reject');
});

Route::get('/community/applicants', fn () => redirect()->route('community.my-activities'))
    ->middleware(['auth', 'role:community'])
    ->name('community.applicants.index');
