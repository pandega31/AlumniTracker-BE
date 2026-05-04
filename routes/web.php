<?php

use App\Http\Controllers\Admin\ReportController as AdminReportController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\Alumni\ScheduleController as AlumniScheduleController;
use App\Http\Controllers\Alumni\StatisticsController as AlumniStatisticsController;
use App\Http\Controllers\Alumni\WebinarController as AlumniWebinarController;
use App\Http\Controllers\AlumniProfileController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CareerPathController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ForumCommentController;
use App\Http\Controllers\ForumThreadController;
use App\Http\Controllers\GamificationController;
use App\Http\Controllers\JobApplicationController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\MahasiswaProfileController;
use App\Http\Controllers\MentorController;
use App\Http\Controllers\MentoringSessionController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\SessionController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\WebinarController;
use App\Http\Controllers\WebinarRegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/mahasiswa', [DashboardController::class, 'index'])->middleware('role:mahasiswa')->name('mahasiswa.dashboard');
    Route::get('/dashboard/alumni', [DashboardController::class, 'index'])->middleware('role:alumni');
    Route::get('/alumni/dashboard', [DashboardController::class, 'index'])->middleware('role:alumni')->name('alumni.dashboard');
    Route::get('/dashboard/admin', [DashboardController::class, 'index'])->middleware('role:admin')->name('admin.dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/mahasiswa/profile', [MahasiswaProfileController::class, 'edit'])->middleware('role:mahasiswa')->name('mahasiswa.profile.edit');
    Route::put('/mahasiswa/profile', [MahasiswaProfileController::class, 'update'])->middleware('role:mahasiswa')->name('mahasiswa.profile.update');

    Route::get('/alumni/profile', [AlumniProfileController::class, 'edit'])->middleware('role:alumni')->name('alumni.profile.edit');
    Route::put('/alumni/profile', [AlumniProfileController::class, 'update'])->middleware('role:alumni')->name('alumni.profile.update');

    Route::middleware('role:mahasiswa,alumni,admin')->group(function () {
        Route::resource('mentors', MentorController::class)->only(['index', 'show']);
        Route::get('mentors/{mentor}/booking', [BookingController::class, 'create'])->middleware('role:mahasiswa')->name('mentors.booking.create');
        Route::post('mentors/{mentor}/booking', [BookingController::class, 'storeFromMentor'])->middleware('role:mahasiswa')->name('mentors.booking.store');
        Route::resource('forum-threads', ForumThreadController::class)->only(['index', 'show', 'store', 'update', 'destroy']);
        Route::post('forum-threads/{forumThread}/pin', [ForumThreadController::class, 'togglePin'])->name('forum-threads.pin');
        Route::patch('forum-threads/{forumThread}/best-answer/{forumComment}', [ForumThreadController::class, 'markBestAnswer'])->name('forum-threads.best-answer');
        Route::post('forum-threads/{forumThread}/comments', [ForumCommentController::class, 'store'])->name('forum-comments.store');
        Route::post('forum-comments/{forumComment}/vote', [ForumCommentController::class, 'toggleVote'])->name('forum-comments.vote');
        Route::delete('forum-comments/{forumComment}', [ForumCommentController::class, 'destroy'])->name('forum-comments.destroy');
        Route::resource('webinars', WebinarController::class)->only(['index', 'show']);
        Route::post('webinars/{webinar}/registrations', [WebinarRegistrationController::class, 'store'])->name('webinar-registrations.store');
        Route::delete('webinar-registrations/{webinarRegistration}', [WebinarRegistrationController::class, 'destroy'])->name('webinar-registrations.destroy');
        Route::resource('jobs', JobController::class)->only(['index', 'show']);
        Route::resource('career-paths', CareerPathController::class)->only(['index', 'show']);
        Route::get('chats', [ChatController::class, 'index'])->name('chats.index');
        Route::get('chats/{user}', [ChatController::class, 'show'])->name('chats.show');
        Route::post('chats', [ChatController::class, 'store'])->name('chats.store');
        Route::patch('chats/{user}/read', [ChatController::class, 'markAsRead'])->name('chats.read');
        Route::resource('bookings', BookingController::class)->only(['index']);
    });

    Route::middleware('role:mahasiswa')->group(function () {
        Route::get('sessions', [SessionController::class, 'index'])->name('sessions.index');
        Route::get('sessions/history', [SessionController::class, 'history'])->name('sessions.history');
        Route::get('sessions/{booking}', [SessionController::class, 'show'])->name('sessions.show');
        Route::patch('sessions/{booking}/cancel', [SessionController::class, 'cancel'])->name('sessions.cancel');
        Route::get('gamification', [GamificationController::class, 'index'])->name('gamification.index');
        Route::get('settings', [SettingController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingController::class, 'update'])->name('settings.update');
        Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::patch('notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
        Route::post('bookings', [BookingController::class, 'store'])->name('bookings.store');
        Route::delete('bookings/{booking}', [BookingController::class, 'destroy'])->name('bookings.destroy');
        Route::post('jobs/{job}/applications', [JobApplicationController::class, 'store'])->name('job-applications.store');
        Route::delete('job-applications/{jobApplication}', [JobApplicationController::class, 'destroy'])->name('job-applications.destroy');
        Route::post('bookings/{booking}/ratings', [RatingController::class, 'store'])->name('ratings.store');
    });

    Route::middleware('role:alumni')->group(function () {
        Route::get('alumni/schedule', [AlumniScheduleController::class, 'index'])->name('alumni.schedule.index');
        Route::post('alumni/schedule', [AlumniScheduleController::class, 'store'])->name('alumni.schedule.store');
        Route::get('alumni/statistics', [AlumniStatisticsController::class, 'index'])->name('alumni.statistics.index');
        Route::get('alumni/webinars/create', [AlumniWebinarController::class, 'create'])->name('alumni.webinars.create');
        Route::post('alumni/webinars', [AlumniWebinarController::class, 'store'])->name('alumni.webinars.store');
        Route::get('jobs/{job}/edit', [JobController::class, 'edit'])->name('jobs.edit');
        Route::resource('mentoring-sessions', MentoringSessionController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::put('bookings/{booking}', [BookingController::class, 'update'])->name('bookings.update');
        Route::post('jobs', [JobController::class, 'store'])->name('jobs.store');
        Route::put('jobs/{job}', [JobController::class, 'update'])->name('jobs.update');
        Route::delete('jobs/{job}', [JobController::class, 'destroy'])->name('jobs.destroy');
        Route::post('career-paths', [CareerPathController::class, 'store'])->name('career-paths.store');
        Route::put('career-paths/{careerPath}', [CareerPathController::class, 'update'])->name('career-paths.update');
        Route::delete('career-paths/{careerPath}', [CareerPathController::class, 'destroy'])->name('career-paths.destroy');
    });

    Route::middleware('role:admin')->group(function () {
        Route::post('webinars', [WebinarController::class, 'store'])->name('webinars.store');
        Route::put('webinars/{webinar}', [WebinarController::class, 'update'])->name('webinars.update');
        Route::delete('webinars/{webinar}', [WebinarController::class, 'destroy'])->name('webinars.destroy');
        Route::get('admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
        Route::put('admin/users/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
        Route::delete('admin/users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
        Route::get('admin/reports', [AdminReportController::class, 'index'])->name('admin.reports.index');
    });
});

require __DIR__.'/auth.php';
