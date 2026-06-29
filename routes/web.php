<?php

use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\BlacklistController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ManagerDashboardController;
use App\Http\Controllers\PatientDashboardController;
use App\Http\Controllers\admin\AdminProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\admin\SupportController as AdminSupportController;
use App\Http\Controllers\BlockController;

Route::get('/lang/{locale}', function ($locale) {
    if (!in_array($locale, ['en', 'ru'])) {
        abort(400);
    }
    session(['locale' => $locale]);
    return redirect()->back();
})->name('lang.switch');

/* Главная */
Route::get('/', [HomeController::class, 'index'])
    ->name('home');
/* Анкеты */
Route::get('/questionnaires', [HomeController::class, 'questionnaires'])
    ->name('questionnaires');


// Группа для авторизованных и подтверждённых пользователей
Route::middleware(['auth', 'verified'])->group(function () {
    // Единая точка входа (dispatcher)
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    // Админ
    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])
        ->middleware('role:admin')
        ->name('admin.dashboard');
    // Доктор
    Route::get('/manager/dashboard', [ManagerDashboardController::class, 'index'])
        ->middleware('role:manager')
        ->name('manager.dashboard');
    // Пациент
    Route::get('/patient/dashboard', [PatientDashboardController::class, 'index'])
        ->middleware('role:patient')
        ->name('patient.dashboard');
});

Route::post('photos', [PhotoController::class, 'store'])
    ->name('photos.store');
Route::delete('photos/{photo}', [PhotoController::class, 'destroy'])
    ->name('photos.destroy');
Route::patch('/photos/{photo}/set-main', [PhotoController::class, 'setMain'])
    ->name('photos.setMain');


Route::get('/profile/show/{id}', [ProfileController::class, 'show'])
    ->name('profile.show');

Route::middleware('auth')->group(function () {
    Route::get('/profile/{id}', [ProfileController::class, 'edit'])
        ->name('profile.edit');
    Route::get('/profile/hide/{id}', [ProfileController::class, 'hide'])
        ->name('profile.hide');
    Route::get('/profile/publish/{id}', [ProfileController::class, 'publish'])
        ->name('profile.publish');

    Route::post('/profile/{id}', [ProfileController::class, 'update'])
        ->name('profile.update');
    Route::post('/profile/{profile}/resubmit', [ProfileController::class, 'resubmit'])
        ->name('profile.resubmit');
    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
    Route::post('/profiles/create/{user}', [ProfileController::class, 'createForUser'])
        ->name('profiles.createForUser');
});

Route::middleware('auth')->group(function () {
    Route::post('/users/{user}/block', [BlockController::class, 'store'])
        ->name('users.block');

    Route::delete('/users/{user}/unblock', [BlockController::class, 'destroy'])
        ->name('users.unblock');
});

Route::middleware('auth')->group(function () {
    Route::post('/favorites/{profile}', [FavoriteController::class, 'toggle'])->name('favorites.toggle');
    Route::get('/favorites', [FavoriteController::class, 'index'])->name('favorites.index');
});

Route::middleware('auth')->group(function () {

    Route::get('/messages/start/{user}', [MessageController::class, 'start'])
        ->name('messages.start');

    Route::get('/messages/{conversation}', [MessageController::class, 'show'])
        ->name('messages.show');

    Route::post('/messages/{conversation}', [MessageController::class, 'send'])
        ->name('messages.send');
});

Route::post('/reports/store/{profile}', [ReportController::class, 'store'])
    ->name('reports.store')
    ->middleware('auth');
Route::get('/admin/reports', [AdminReportController::class, 'index'])
    ->name('admin.reports')
    ->middleware('auth');
Route::post('/admin/reports/{report}/review', [AdminReportController::class, 'review'])
    ->name('admin.reports.review');
Route::post('/admin/reports/{report}/reject', [AdminReportController::class, 'reject'])
    ->name('admin.reports.reject');

Route::patch('/admin/profiles/{profile}/block', [AdminProfileController::class, 'block'])
    ->name('admin.profiles.block');
Route::patch('/admin/profiles/{profile}/unblock', [AdminProfileController::class, 'unblock'])
    ->name('admin.profiles.unblock');

/* Account User */
Route::middleware('auth')->group(function () {
    Route::get('/account/edit', [AccountController::class, 'edit'])->name('account.edit');
    Route::patch('/account/update', [AccountController::class, 'update'])->name('account.update');
    Route::delete('/account/delete', [AccountController::class, 'destroy'])->name('account.destroy');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/support', [SupportController::class, 'index'])->name('support.index');
    Route::post('/support/message', [SupportController::class, 'sendMessage'])->name('support.sendMessage');
});

/* Admin */
Route::middleware(['auth', 'verified', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/profiles', [AdminProfileController::class, 'index'])
            ->name('profiles.index');
        Route::get('/profiles/{profile}', [AdminProfileController::class, 'show'])
            ->name('profiles.show');
        Route::patch('/profiles/{profile}/approve', [AdminProfileController::class, 'approve'])->name('profiles.approve');
        Route::get('/profiles/{profile}/reject', [AdminProfileController::class, 'showRejectForm'])
            ->name('profiles.reject');
        Route::post('/profiles/{profile}/reject', [AdminProfileController::class, 'reject'])
            ->name('profiles.reject');

        Route::get('/users', [AdminDashboardController::class, 'users'])->name('users.index');
        Route::get('/admins', [AdminDashboardController::class, 'admins'])->name('admins.index');

        Route::post('/profiles/create/{user}', [AdminProfileController::class, 'createForUser'])
            ->name('profiles.createForUser');

        Route::get('/edit/{id}', [AdminDashboardController::class, 'edit'])->name('admin.edit');

        Route::patch('/update/{id}', [AdminDashboardController::class, 'update'])->name('admin.update');

        Route::post('/delete/{id}', [AdminDashboardController::class, 'destroy'])->name('admin.destroy');

        Route::get('/create', [AdminDashboardController::class, 'create'])->name('admin.create');
        Route::post('/store', [AdminDashboardController::class, 'store'])->name('admin.store');
    });

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/support', [AdminSupportController::class, 'index'])->name('support.index');
    Route::get('/support/{user}', [AdminSupportController::class, 'chat'])->name('support.chat');
    Route::post('/support/message', [AdminSupportController::class, 'sendMessage'])->name('support.sendMessage');
});

Route::middleware('auth')->group(function () {
    Route::get('/blacklist', [BlacklistController::class, 'index'])
        ->name('blacklist.index');
});

require __DIR__.'/auth.php';
