<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

/**
 * Dashboard redirect based on role
 */
Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user && $user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }

    // ✅ Explicitly render the client dashboard component
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/**
 * Admin dashboard
 */
Route::get('/admin/dashboard', function () {
    return Inertia::render('Admin/Dashboard');
})->middleware(['auth', 'admin'])->name('admin.dashboard');

/**
 * Admin extra pages (for navbar links)
 */
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/clients', fn () => Inertia::render('Clients/Index'))->name('clients.index');
    Route::get('/users', fn () => Inertia::render('Users/Index'))->name('users.index');
    Route::get('/reports', fn () => Inertia::render('Reports/Index'))->name('reports.index');
    Route::get('/stock', fn () => Inertia::render('Stock/Index'))->name('stock.index');
    Route::get('/gantt', fn () => Inertia::render('Gantt/Index'))->name('gantt.index');
    Route::get('/settings', fn () => Inertia::render('Settings/Index'))->name('settings.index');
});

/**
 * Client extra pages (for navbar links)
 */
Route::middleware(['auth', 'client'])->group(function () {
    Route::get('/tasks', fn () => Inertia::render('Client/Tasks'))->name('client.tasks');
    Route::get('/tickets', fn () => Inertia::render('Client/Tickets'))->name('client.tickets');
    Route::get('/schedule', fn () => Inertia::render('Client/Schedule'))->name('client.schedule');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::get('/logout', function () {
    Auth::logout();
    session()->invalidate();
    session()->regenerateToken();
    return redirect('/login');
});

require __DIR__.'/auth.php';
