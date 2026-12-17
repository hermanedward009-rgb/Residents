<?php

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AnnouncementAdminController;
use App\Http\Controllers\Admin\CleaningAdminController;
use App\Http\Controllers\Admin\ElectricityAdminController;
use App\Http\Controllers\Admin\InternetAdminController;
use App\Http\Controllers\Admin\RegistrationController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\AdviceController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\AvatarController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\CleaningController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ElectricityController;
use App\Http\Controllers\ElectricityReceiptController;
use App\Http\Controllers\InternetController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PushSubscriptionController;
use App\Http\Controllers\PwaAssetController;
use App\Http\Controllers\ResidentDirectoryController;
use App\Http\Controllers\ResidentReportController;
use Illuminate\Support\Facades\Route;

Route::get('/manifest.webmanifest', [PwaAssetController::class, 'manifest']);
Route::get('/sw.js', [PwaAssetController::class, 'serviceWorker']);
Route::get('/offline.html', [PwaAssetController::class, 'offline']);
Route::get('/icons/{icon}', [PwaAssetController::class, 'icon'])
    ->where('icon', 'icon-(192|512)\.png');
Route::get('/images/{icon}', [PwaAssetController::class, 'icon'])
    ->where('icon', 'icon-(192|512)\.png');

Route::redirect('/', '/login');

Route::get('/avatars/{user}', [AvatarController::class, 'show'])->name('users.avatar');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.forgot');
    Route::post('/forgot-password', [AuthController::class, 'sendForgotPassword'])->name('password.forgot.send');
});

Route::middleware('auth')->get('/pending-approval', [AuthController::class, 'pendingApproval'])->name('pending-approval');

Route::middleware('auth')->group(function () {
    Route::get('/password/change-required', [PasswordResetController::class, 'showForce'])->name('password.force.show');
    Route::post('/password/change-required', [PasswordResetController::class, 'updateForce'])->name('password.force.update');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/push/vapid-public-key', [PushSubscriptionController::class, 'vapidPublicKey']);
    Route::post('/push/subscribe', [PushSubscriptionController::class, 'store'])->name('push.subscribe');
    Route::delete('/push/subscribe', [PushSubscriptionController::class, 'destroy'])->name('push.unsubscribe');
});

Route::middleware(['auth', 'approved', 'password.changed'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    Route::get('/electricity', [ElectricityController::class, 'index'])->name('electricity.index');
    Route::get('/electricity/submit', [ElectricityController::class, 'create'])->name('electricity.create');
    Route::post('/electricity', [ElectricityController::class, 'store'])->name('electricity.store');
    Route::get('/electricity/{payment}/receipt', [ElectricityReceiptController::class, 'show'])->name('electricity.receipt');

    Route::get('/internet', [InternetController::class, 'index'])->name('internet.index');
    Route::get('/internet/submit', [InternetController::class, 'create'])->name('internet.create');
    Route::post('/internet', [InternetController::class, 'store'])->name('internet.store');

    Route::get('/advice', [AdviceController::class, 'index'])->name('advice.index');
    Route::post('/advice', [AdviceController::class, 'store'])->name('advice.store');
    Route::post('/advice/{post}/comment', [AdviceController::class, 'comment'])->name('advice.comment');
    Route::post('/advice/{post}/like', [AdviceController::class, 'like'])->name('advice.like');
    Route::delete('/advice/{post}', [AdviceController::class, 'destroy'])->name('advice.destroy');

    Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
    Route::get('/reports', [ResidentReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/rounds/{archive}/view', [ResidentReportController::class, 'viewRoundArchive'])->name('reports.round.view');
    Route::get('/reports/rounds/{archive}/download', [ResidentReportController::class, 'downloadRoundArchive'])->name('reports.round.download');
    Route::get('/cleaning', [CleaningController::class, 'index'])->name('cleaning.index');

    Route::get('/residents', [ResidentDirectoryController::class, 'index'])->name('residents.index');

    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/with/{resident}', [ChatController::class, 'openDirect'])->name('chat.direct');
    Route::get('/chat/rooms/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/rooms/{conversation}', [ChatController::class, 'send'])->name('chat.send');
    Route::get('/chat/rooms/{conversation}/poll', [ChatController::class, 'poll'])->name('chat.poll');
    Route::post('/chat/rooms/{conversation}/typing', [ChatController::class, 'typing'])->name('chat.typing');

    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.count');
    Route::get('/notifications/feed', [NotificationController::class, 'feed'])->name('notifications.feed');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');
});

Route::middleware(['auth', 'approved', 'password.changed', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::delete('/activity', [AdminDashboardController::class, 'clearActivity'])->name('activity.clear');
    Route::delete('/notifications', [AdminDashboardController::class, 'clearNotifications'])->name('notifications.clear');

    Route::get('/registrations', [RegistrationController::class, 'index'])->name('registrations');
    Route::get('/registrations/{user}/edit', [RegistrationController::class, 'edit'])->name('registrations.edit');
    Route::put('/registrations/{user}', [RegistrationController::class, 'update'])->name('registrations.update');
    Route::put('/registrations/{user}/password', [RegistrationController::class, 'updatePassword'])->name('registrations.password');
    Route::post('/registrations/{user}/approve', [RegistrationController::class, 'approve'])->name('registrations.approve');
    Route::post('/registrations/{user}/reject', [RegistrationController::class, 'reject'])->name('registrations.reject');
    Route::post('/registrations/{user}/deactivate', [RegistrationController::class, 'deactivate'])->name('registrations.deactivate');
    Route::post('/registrations/{user}/reactivate', [RegistrationController::class, 'reactivate'])->name('registrations.reactivate');
    Route::post('/registrations/{user}/room', [RegistrationController::class, 'updateRoom'])->name('registrations.room');
    Route::delete('/registrations/{user}', [RegistrationController::class, 'destroy'])->name('registrations.destroy');

    Route::get('/electricity', [ElectricityAdminController::class, 'index'])->name('electricity');
    Route::get('/electricity/create', [ElectricityAdminController::class, 'create'])->name('electricity.create');
    Route::post('/electricity', [ElectricityAdminController::class, 'store'])->name('electricity.store');
    Route::post('/electricity/{payment}/verify', [ElectricityAdminController::class, 'verify'])->name('electricity.verify');
    Route::post('/electricity/{payment}/reject', [ElectricityAdminController::class, 'reject'])->name('electricity.reject');
    Route::delete('/electricity/{payment}', [ElectricityAdminController::class, 'destroy'])->name('electricity.destroy');
    Route::post('/electricity/settings', [ElectricityAdminController::class, 'updateSettings'])->name('electricity.settings');

    Route::get('/internet', [InternetAdminController::class, 'index'])->name('internet');
    Route::post('/internet/{payment}/verify', [InternetAdminController::class, 'verify'])->name('internet.verify');
    Route::post('/internet/{payment}/reject', [InternetAdminController::class, 'reject'])->name('internet.reject');
    Route::delete('/internet/{payment}', [InternetAdminController::class, 'destroy'])->name('internet.destroy');

    Route::get('/cleaning', [CleaningAdminController::class, 'index'])->name('cleaning');
    Route::get('/cleaning/toilets', [CleaningAdminController::class, 'toiletTimetable'])->name('cleaning.toilets');
    Route::post('/cleaning/toilets', [CleaningAdminController::class, 'syncToiletTimetable'])->name('cleaning.toilets.sync');
    Route::post('/cleaning/toilets/members', [CleaningAdminController::class, 'syncMemberToiletDuty'])->name('cleaning.toilets.members');
    Route::post('/cleaning/toilets/reorder', [CleaningAdminController::class, 'reorderToiletDay'])->name('cleaning.toilets.reorder');
    Route::post('/cleaning', [CleaningAdminController::class, 'store'])->name('cleaning.store');
    Route::put('/cleaning/{schedule}', [CleaningAdminController::class, 'update'])->name('cleaning.update');
    Route::delete('/cleaning/{schedule}', [CleaningAdminController::class, 'destroy'])->name('cleaning.destroy');
    Route::post('/cleaning/complete', [CleaningAdminController::class, 'complete'])->name('cleaning.complete');

    Route::get('/announcements/create', [AnnouncementAdminController::class, 'create'])->name('announcements.create');
    Route::post('/announcements', [AnnouncementAdminController::class, 'store'])->name('announcements.store');
    Route::delete('/announcements/{announcement}', [AnnouncementAdminController::class, 'destroy'])->name('announcements.destroy');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports');
    Route::get('/reports/electricity/preview', [ReportController::class, 'electricityRoundPreview'])->name('reports.electricity.preview');
    Route::get('/reports/electricity/document', [ReportController::class, 'electricityRoundDocument'])->name('reports.electricity.document');
    Route::get('/reports/electricity/download', [ReportController::class, 'electricityRoundDownload'])->name('reports.electricity.download');
    Route::post('/reports/electricity/archive', [ReportController::class, 'electricityRoundArchive'])->name('reports.electricity.archive');
    Route::get('/reports/archive/{archive}/download', [ReportController::class, 'electricityRoundArchivedDownload'])->name('reports.archive.download');
    Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
    Route::get('/reports/export/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');
});
