<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\Recruitment\CandidatureController;
use App\Http\Controllers\Api\Recruitment\OffreEmploiController;
use App\Http\Controllers\Api\EmployeeController;
use App\Http\Controllers\Api\DepartementController;
use App\Http\Controllers\Api\Performance\EvaluationController;
use App\Http\Controllers\Api\Performance\TaskController;
use App\Http\Controllers\Api\TimeManagement\AttendanceController;
use App\Http\Controllers\Api\TimeManagement\AbsenceController;
use App\Http\Controllers\Api\TimeManagement\CongeController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->group(function () {
    
    // ==========================================
    // PUBLIC ROUTES
    // ==========================================
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/offres', [OffreEmploiController::class, 'index']); // Public read-only job offers

    // ==========================================
    // AUTHENTICATED ROUTES
    // ==========================================
    Route::middleware('auth:sanctum')->group(function () {
        
        // ------------------------------------------
        // Shared Profile Actions
        // ------------------------------------------
        Route::get('/profile', [AuthController::class, 'profile']);
        Route::post('/logout', [AuthController::class, 'logout']);

        // ------------------------------------------
        // ADMIN & RH ROUTES
        // ------------------------------------------
        Route::middleware(['role:admin|rh'])->group(function () {
            
            // Core HR
            Route::apiResource('employees', EmployeeController::class);
            Route::apiResource('departements', DepartementController::class);
            
            // Recruitment Module (Protected by precise permissions)
            Route::middleware(['permission:manage_recruitment'])->group(function () {
                Route::post('/offres', [OffreEmploiController::class, 'store']);
                Route::put('/offres/{offre}', [OffreEmploiController::class, 'update']);
                Route::delete('/offres/{offre}', [OffreEmploiController::class, 'destroy']);
                
                // Explicit Candidature Workflow
                Route::prefix('candidatures/{candidature}')->group(function () {
                    Route::post('/preselect', [CandidatureController::class, 'preselect']);
                    Route::post('/technical-review', [CandidatureController::class, 'technicalReview']);
                    Route::post('/final-decision', [CandidatureController::class, 'finalDecision']);
                });
            });
        });

        // ------------------------------------------
        // MANAGER ROUTES
        // ------------------------------------------
        Route::middleware(['role:manager|admin'])->group(function () {
            
            Route::middleware(['permission:manage_evaluations'])->group(function () {
                Route::apiResource('evaluations', EvaluationController::class)->only(['index', 'store', 'show']);
            });

            Route::middleware(['permission:manage_tasks'])->group(function () {
                Route::apiResource('tasks', TaskController::class);
            });
        });

        // ------------------------------------------
        // EMPLOYEE ROUTES
        // ------------------------------------------
        Route::middleware(['role:employee|manager|admin'])->group(function () {
            
            // Time Management
            Route::prefix('attendances')->group(function () {
                Route::post('/clock-in', [AttendanceController::class, 'clockIn']);
                Route::post('/clock-out', [AttendanceController::class, 'clockOut']);
                Route::get('/my-records', [AttendanceController::class, 'myRecords']);
            });
            
            Route::apiResource('absences', AbsenceController::class)->only(['index', 'store', 'show']);
            Route::apiResource('conges', CongeController::class)->only(['index', 'store', 'show']);
            
            // Personal Work
            Route::prefix('my-tasks')->group(function () {
                Route::get('/', [TaskController::class, 'myTasks']);
                Route::put('/{task}/progress', [TaskController::class, 'updateProgress']);
            });
        });
        
    });
});
