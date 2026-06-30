<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\DakController;
use App\Http\Controllers\Admin\LoginController;
use App\Http\Controllers\BackendIndexController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Admin\DepartmentController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

// login Routes
//LoginPage===========--------------===========>>>>
Route::get('/', [LoginController::class, 'login'])->name('login');
Route::post('/admin', [LoginController::class, 'loginPost'])->name('login.post');
Route::get('admin/logout', [LoginController::class, 'logout'])->name('adminLogout');

Route::get('/dashboard', [BackendIndexController::class, 'index'])->name('dashboard')->middleware('auth');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [BackendIndexController::class, 'profile'])->name('profile.view');
    Route::patch('/profile', [BackendIndexController::class, 'profileUpdate'])->name('profile.update');
});

// For Logs
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/logs', [LogController::class, 'index']);
    Route::get('/admin/logs/data', [LogController::class, 'getLogs']);
});

Route::middleware(['auth'])->group(function () {
    Route::get('/my-login-activity', [LogController::class, 'myLoginActivity'])
        ->name('my.login.activity');

    Route::get('/my-login-activity/data', [LogController::class, 'myLoginActivityData'])
        ->name('my.login.activity.data');
});
// Admin
Route::group(['middleware' => ['auth', 'role:1'], 'as' => 'admin.'], function () {

    Route::get('/admin/index', [BackendIndexController::class, 'index'])->name('dashboard');

    // Route::get('/admin/profile', [BackendIndexController::class, 'profile'])->name('profile');
    // Route::patch('/admin/profile/{id}', [BackendIndexController::class, 'profileUpdate'])->name('profile.update');

    //Add User ===================================>>-===============>>
    Route::get('/admin/user', [AdminController::class, 'index'])->name('user.index');
    Route::get('/admin/user/create', [AdminController::class, 'create'])->name('user.create');
    Route::post('/admin/user', [AdminController::class, 'store'])->name('user.store');
    Route::get('/admin/user/{id}/edit', [AdminController::class, 'edit'])->name('user.edit');
    Route::patch('/admin/user/{id}', [AdminController::class, 'update'])->name('user.update');
    Route::get('/admin/user/delete/{id}', [AdminController::class, 'delete'])->name('user.delete');
    Route::get('/admin/daks/all', [DakController::class, 'all'])->name('daks.all');
    Route::get('/admin/daks/overdue', [DakController::class, 'overdue'])->name('daks.overdue');
    Route::get('/admin/daks/completed', [DakController::class, 'completed'])->name('daks.completed');

    //Dak ===================================>>-===============>>
    Route::get('/admin/daks', [DakController::class, 'index'])->name('daks');
    Route::get('/admin/daks/create', [DakController::class, 'create'])->name('daks.create');
    Route::post('/admin/daks/store', [DakController::class, 'store'])->name('daks.store');
    Route::get('/admin/daks/{dak}/edit', [DakController::class, 'edit'])->name('daks.edit');
    Route::patch('/admin/daks/{dak}', [DakController::class, 'update'])->name('daks.update');
    Route::get('/admin/daks/delete/{dak}', [DakController::class, 'destroy']);
    Route::post('/admin/daks/{id}/restore', [DakController::class, 'restore'])->name('daks.restore');
    Route::get('/admin/daks/{id}/download', [DakController::class, 'downloadDocuments'])->name('daks.download');
    Route::get('/admin/daks/export-excel', [DakController::class, 'exportExcel'])->name('daks.export.excel');
    Route::get('/admin/daks/export-pdf', [DakController::class, 'exportPdf'])->name('daks.export.pdf');

    Route::patch('admin/daks/{dak}/update-user', [DakController::class, 'updateUser'])->name('daks.updateUser');
    Route::patch('admin/daks/{dak}/priority', [DakController::class, 'updatePriority'])->name('daks.updatePriority');
    Route::patch('admin/daks/{dak}/update-status', [DakController::class, 'updateStatus'])->name('daks.updateStatus');
    Route::patch('admin/daks/{dak}/update-remark', [DakController::class, 'updateRemark'])->name('daks.updateRemark');

    //Department===================================>>-===============>>
    Route::get('/admin/department', [DepartmentController::class, 'index'])->name('department');
    Route::get('/admin/department/create', [DepartmentController::class, 'create'])->name('department.create');
    Route::post('/admin/department/store', [DepartmentController::class, 'store'])->name('department.store');
    Route::get('/admin/department/{id}/edit', [DepartmentController::class, 'edit'])->name('department.edit');
    Route::patch('/admin/department/{id}', [DepartmentController::class, 'update'])->name('department.update');
    Route::get('/admin/department/delete/{id}', [DepartmentController::class, 'delete']);

});


// User
Route::group(['middleware' => ['auth', 'role:2'], 'as' => 'user.'], function () {

    Route::get('/user/index', [BackendIndexController::class, 'index'])->name('dashboard');

    Route::get('/user/daks', [UserController::class, 'index'])->name('daks');
    Route::get('/user/daks/create', [UserController::class, 'create'])->name('daks.create');
    Route::post('/user/daks/store', [UserController::class, 'store'])->name('daks.store');
    Route::get('/user/daks/{dak}/edit', [UserController::class, 'edit'])->name('daks.edit');
    Route::get('user/daks/{dak}/view', [UserController::class, 'view'])->name('daks.view');
    Route::patch('/user/daks/{dak}', [UserController::class, 'update'])->name('daks.update');
    Route::get('/user/daks/delete/{dak}', [UserController::class, 'destroy']);
    Route::post('/user/daks/{id}/restore', [UserController::class, 'restore'])->name('daks.restore');
    Route::get('/user/daks/{id}/download', [UserController::class, 'downloadDocuments'])->name('daks.download');
    Route::get('/user/daks/export-excel', [UserController::class, 'exportExcel'])->name('daks.export.excel');
    Route::get('/user/daks/export-pdf', [UserController::class, 'exportPdf'])->name('daks.export.pdf');
    Route::get('/user/daks/all', [UserController::class, 'all'])->name('daks.all');
    Route::get('/user/daks/overdue', [UserController::class, 'overdue'])->name('daks.overdue');
    Route::get('/user/daks/completed', [UserController::class, 'completed'])->name('daks.completed');

    Route::patch('user/daks/{dak}/update-user', [UserController::class, 'updateUser'])->name('daks.updateUser');
    Route::patch('user/daks/{dak}/priority', [UserController::class, 'updatePriority'])->name('daks.updatePriority');
    Route::patch('user/daks/{dak}/update-status', [UserController::class, 'updateStatus'])->name('daks.updateStatus');
    Route::patch('user/daks/{dak}/update-remark', [UserController::class, 'updateRemark'])->name('daks.updateRemark');

    Route::patch('/user/daks/pullback/{dak}', [UserController::class, 'pullBack'])->name('daks.pullback');
});
