<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/status', function () {
    $databaseStatus = 'connected';
    $databaseMessage = 'Database connection successful.';

    try {
        DB::connection()->getPdo();
    } catch (\Throwable $exception) {
        $databaseStatus = 'disconnected';
        $databaseMessage = $exception->getMessage();
    }

    return response()->json([
        'database' => [
            'connection' => config('database.default'),
            'status' => $databaseStatus,
            'message' => $databaseMessage,
        ],
        'server_time' => now()->toDateTimeString(),
    ]);
})->name('status');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('tasks', TaskController::class);
});

require __DIR__.'/auth.php';
