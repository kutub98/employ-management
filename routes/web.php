<?php

use App\Http\Controllers\{
    ChangePasswordController,
    HomeController,
    InfoUserController,
    RegisterController,
    ResetController,
    SessionsController,
    TaskController
};
use Illuminate\Support\Facades\Route;

// Guest Routes
Route::group(['middleware' => 'guest'], function () {
    Route::get('/login', [SessionsController::class, 'create'])->name('login');
    Route::post('/session', [SessionsController::class, 'store']);

    Route::get('/register', [RegisterController::class, 'create']);
    Route::post('/register', [RegisterController::class, 'store']);

    Route::get('/login/forgot-password', [ResetController::class, 'create']);
    Route::post('/forgot-password', [ResetController::class, 'sendEmail']);
    Route::get('/reset-password/{token}', [ResetController::class, 'resetPass'])->name('password.reset');
    Route::post('/reset-password', [ChangePasswordController::class, 'changePassword'])->name('password.update');
});

//Auth Routes
Route::group(['middleware' => 'auth'], function () {

    Route::get('/', [HomeController::class, 'home']);

    Route::get('billing', fn() => view('billing'))->name('billing');
    Route::get('profile', fn() => view('profile'))->name('profile');
    Route::get('rtl', fn() => view('rtl'))->name('rtl');
    Route::get('tables', fn() => view('tables'))->name('tables');
    Route::get('virtual-reality', fn() => view('virtual-reality'))->name('virtual-reality');
    Route::get('static-sign-in', fn() => view('static-sign-in'))->name('sign-in');
    Route::get('static-sign-up', fn() => view('static-sign-up'))->name('sign-up');

    Route::get('/user-profile', [InfoUserController::class, 'create']);
    Route::post('/user-profile', [InfoUserController::class, 'store']);

    Route::get('/logout', [SessionsController::class, 'destroy'])->name('logout');
});

//Admin Routes
Route::group(['middleware' => ['auth', 'role:admin']], function () {

    Route::get('dashboard', [TaskController::class, 'dashboard'])->name('dashboard');

    Route::resource('tasks', TaskController::class)
        ->except(['create', 'edit']); // Because you're using modals

    // ✅ FIX: Admin update route added
    Route::patch('/tasks/{task}', [TaskController::class, 'update'])->name('tasks.update');

    Route::get('task-assign', [TaskController::class, 'index'])->name('task.assign');
});

// staff route
Route::group(['middleware' => ['auth', 'role:staff']], function () {

    Route::get('/my-task', [TaskController::class, 'getMyTasks'])->name('tasks.my');
    Route::patch('/tasks/{task}/update-status', [TaskController::class, 'updateStatus']);
    Route::post('/tasks/{task}/feedback', [TaskController::class, 'storeFeedback']);
    // Route::get('/tasks/{task}', [TaskController::class, 'show'])->name('tasks.show');
    Route::get('/staff/tasks/{task}', [TaskController::class, 'show'])->name('staff.tasks.show');
    Route::get('/user_dashboard', [TaskController::class, 'userDashboard'])->name('user_dashboard');
});
