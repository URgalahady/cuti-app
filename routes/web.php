<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LeaveApplicationController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Auth;
use App\Models\LeaveApplication;
use App\Models\User;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    if (Auth::check()) {
        if (Auth::user()->role == 'admin') {
            return redirect('/admin/dashboard');
        } elseif (Auth::user()->role == 'karyawan') {
            return redirect('/karyawan/dashboard');
        } elseif (Auth::user()->role == 'manager') {
            return redirect('/manager/dashboard');
        } elseif (Auth::user()->role == 'hrd') {
            return redirect('/hrd/dashboard');
        }
    }
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:karyawan'])->group(function () {
    Route::get('/karyawan/dashboard', function () {
        $user = Auth::user();
        $leaveCount = LeaveApplication::where('user_id', Auth::id())->count();
        return view('karyawan.dashboard', [
            'user' => $user,
            'leaveCount' => $leaveCount
        ]);
    });

    Route::get('/karyawan/ajukan-cuti', [LeaveApplicationController::class, 'create']);
    Route::post('/karyawan/ajukan-cuti', [LeaveApplicationController::class, 'store']);
});

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        $user = Auth::user();
        $userCount = User::count();
        $pendingCount = LeaveApplication::where('status', 'pending')->count();
        $approvedCount = LeaveApplication::where('status', 'approved')->count();
        $rejectedCount = LeaveApplication::where('status', 'rejected')->count();

        return view('admin.dashboard', [
            'user' => $user,
            'userCount' => $userCount,
            'pendingCount' => $pendingCount,
            'approvedCount' => $approvedCount,
            'rejectedCount' => $rejectedCount,
        ]);
    });

    Route::get('/admin/daftar-pengajuan', [LeaveApplicationController::class, 'index']);
    Route::post('/admin/pengajuan/{id}/approve', [LeaveApplicationController::class, 'approve']);
    Route::post('/admin/pengajuan/{id}/reject', [LeaveApplicationController::class, 'reject']);

    Route::resource('/admin/users', UserController::class);
});

Route::middleware(['auth', 'role:manager'])->group(function () {
    Route::get('/manager/dashboard', function () {
        $user = Auth::user();
        $pendingCount = LeaveApplication::where('status', 'pending')->count();

        return view('admin.dashboard', [
            'user' => $user,
            'pendingCount' => $pendingCount,
        ]);
    });

    Route::get('/manager/daftar-pengajuan', [LeaveApplicationController::class, 'index']);
    Route::post('/manager/pengajuan/{id}/approve', [LeaveApplicationController::class, 'approve']);
    Route::post('/manager/pengajuan/{id}/reject', [LeaveApplicationController::class, 'reject']);
});

Route::middleware(['auth', 'role:hrd'])->group(function () {
    Route::get('/hrd/dashboard', function () {
        $user = Auth::user();
        $pendingCount = LeaveApplication::where('status', 'pending')->count();

        return view('admin.dashboard', [
            'user' => $user,
            'pendingCount' => $pendingCount,
        ]);
    });

    Route::get('/hrd/daftar-pengajuan', [LeaveApplicationController::class, 'index']);
    Route::post('/hrd/pengajuan/{id}/approve', [LeaveApplicationController::class, 'approve']);
    Route::post('/hrd/pengajuan/{id}/reject', [LeaveApplicationController::class, 'reject']);
});
