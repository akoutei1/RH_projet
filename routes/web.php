<?php

use Illuminate\Support\Facades\Route;

// ----------------------------------------------------
// GUEST ROUTES (Authentication)
// ----------------------------------------------------
Route::middleware('guest')->group(function () {
    Route::get('/login', [\App\Http\Controllers\AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login']);
    Route::get('/register', [\App\Http\Controllers\AuthController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register']);

    // Forgot Password System (Assuming standard Laravel controller names if created later)
    Route::get('/forgot-password', [\App\Http\Controllers\PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [\App\Http\Controllers\PasswordResetLinkController::class, 'store'])->name('password.email');
    Route::get('/reset-password/{token}', [\App\Http\Controllers\NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('/reset-password', [\App\Http\Controllers\NewPasswordController::class, 'store'])->name('password.store');
});

// ----------------------------------------------------
// AUTHENTICATED SYSTEM
// ----------------------------------------------------
Route::middleware('auth')->group(function () {
    Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout'])->name('logout');
    Route::get('/profile', [\App\Http\Controllers\AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [\App\Http\Controllers\AuthController::class, 'updateProfile'])->name('profile.update');

    // Default entry redirects securely
    Route::get('/', function () {
        return redirect()->route('dashboard.index');
    });

    // Intelligent Role-Based Redirector
    Route::get('/dashboard', function () {
        $user = auth()->user();
        $role = $user->role?->name; // null-safe: won't crash if role_id is null

        switch ($role) {
            case 'admin':     return redirect()->route('admin.dashboard');
            case 'manager':   return redirect()->route('manager.dashboard');
            case 'employee':  return redirect()->route('employee.dashboard');
            case 'candidate': return redirect()->route('candidate.dashboard');
            default:
                // User authenticated but has no role assigned
                auth()->logout();
                return redirect()->route('login')
                    ->withErrors(['email' => 'Your account has no role assigned. Please contact the administrator.']);
        }
    })->name('dashboard.index');

    // ----------------------------------------------------
    // ROLE-SPECIFIC DASHBOARDS
    // ----------------------------------------------------
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', function () { return view('admin.dashboard'); })->name('admin.dashboard');
        // Admin system wide settings...
    });

    Route::middleware('role:manager')->prefix('manager')->group(function () {
        Route::get('/dashboard', function () { return view('manager.dashboard'); })->name('manager.dashboard');
    });

    Route::middleware('role:employee')->prefix('employee')->group(function () {
        Route::get('/dashboard', function () { return view('employee.dashboard'); })->name('employee.dashboard');
    });

    Route::middleware('role:candidate')->prefix('candidate')->group(function () {
        Route::get('/dashboard', function () { return view('candidate.dashboard'); })->name('candidate.dashboard');
    });

    // ----------------------------------------------------
    // BUSINESS LOGIC & MODULES
    // ----------------------------------------------------
    
    // Core Admin/Manager Logic
    Route::middleware('role:admin,manager')->group(function () {
        Route::resource('employees', \App\Http\Controllers\EmployeeController::class);
        Route::get('employees/{employee}/evaluate', [\App\Http\Controllers\EvaluationController::class, 'create'])->name('evaluations.create');
        Route::post('employees/{employee}/benefits', [\App\Http\Controllers\EmployeeController::class, 'addBenefit'])->name('employees.benefits.add');
        Route::post('employees/{employee}/promote', [\App\Http\Controllers\EmployeeController::class, 'promote'])->name('employees.promote');
        Route::resource('departements', \App\Http\Controllers\DepartementController::class);
        Route::resource('evaluations', \App\Http\Controllers\EvaluationController::class)->except(['create']);
        Route::resource('performance', \App\Http\Controllers\PerformanceController::class)->only(['index', 'show']);
    });

    // Recruitment (Admin configures)
    Route::middleware('role:admin')->group(function () {
        Route::resource('offres', \App\Http\Controllers\OffreEmploiController::class)->except(['index', 'show']);
    });

    // Recruitment accessible logic (Candidate, Manager, Admin)
    Route::middleware('role:admin,manager,candidate')->group(function () {
        Route::resource('offres', \App\Http\Controllers\OffreEmploiController::class)->only(['index', 'show']);
        Route::resource('candidatures', \App\Http\Controllers\CandidatureController::class);
    });

    // Daily Operations (All staff except candidates)
    Route::middleware('role:admin,manager,employee')->group(function () {
        Route::resource('attendances', \App\Http\Controllers\AttendanceController::class);
        Route::post('attendance/clock-in', [\App\Http\Controllers\AttendanceController::class, 'clockIn'])->name('attendance.clock_in');
        Route::post('attendance/clock-out', [\App\Http\Controllers\AttendanceController::class, 'clockOut'])->name('attendance.clock_out');
        Route::get('attendance/retards', [\App\Http\Controllers\AttendanceController::class, 'retards'])->name('attendance.retards');
        
        Route::resource('absences', \App\Http\Controllers\AbsenceController::class);
        Route::patch('absences/{absence}/validate', [\App\Http\Controllers\AbsenceController::class, 'validateAbsence'])->name('absences.validate');

        Route::resource('conges', \App\Http\Controllers\CongeController::class);
        Route::patch('conges/{conge}/status', [\App\Http\Controllers\CongeController::class, 'updateStatus'])->name('conges.status');

        Route::resource('tasks', \App\Http\Controllers\TaskController::class);
        Route::patch('tasks/{task}/progress', [\App\Http\Controllers\TaskController::class, 'updateProgress'])->name('tasks.progress');

        // Notifications
        Route::get('/notifications', function() { return view('notifications.index'); })->name('notifications.index');
        Route::post('/notifications/mark-all-read', function() { 
            auth()->user()->unreadNotifications->each->update(['is_read' => true]);
            return back()->with('success', 'All notifications marked as read.');
        })->name('notifications.markAllRead');
    });
});
