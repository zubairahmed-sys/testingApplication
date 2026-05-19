<?php

use App\Http\Controllers\Auth\AdminAuthController;
use App\Http\Controllers\Auth\AdminPasswordResetController;
use App\Http\Controllers\Auth\ClientPasswordResetController;
use App\Http\Controllers\Auth\ClientAuthController;
use App\Http\Controllers\Auth\EmployeeAuthController;
use App\Http\Controllers\Auth\EmployeePasswordResetController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\ClientController;
use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\Admin\ClientPlanAssignmentController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\ExportController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\BenefitCategoryController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\CoverageTierController;
use App\Http\Controllers\Client\ClientProfileController;
use App\Http\Controllers\Client\EmployeeController as ClientEmployeeController;
use App\Http\Controllers\Client\FormStatusController as ClientFormStatusController;
use App\Http\Controllers\Client\PlanController as ClientPlanController;
use App\Http\Controllers\Employee\EnrollmentController as EmployeeEnrollmentController;
use App\Http\Controllers\Employee\EmployeeProfileController;
use App\Http\Controllers\Employee\PlanComparisonController;
use Illuminate\Support\Facades\Route;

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

Route::view('/', 'portal.index')->name('portal.home');
Route::redirect('/login', '/')->name('login');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->name('login.submit');
        Route::get('/forgot-password', [AdminPasswordResetController::class, 'showLinkRequestForm'])
            ->name('password.request');
        Route::post('/forgot-password', [AdminPasswordResetController::class, 'sendResetLink'])
            ->name('password.email');
        Route::get('/reset-password/{token}', [AdminPasswordResetController::class, 'showResetForm'])
            ->name('password.reset');
        Route::post('/reset-password', [AdminPasswordResetController::class, 'reset'])->name('password.update');
    });

    Route::middleware(['auth:admin', 'role:admin'])->group(function () {
        Route::get('/dashboard', [AdminAuthController::class, 'dashboard'])->name('dashboard');
        Route::resource('clients', ClientController::class);
        Route::get('clients/{client}/assign-plans', [ClientPlanAssignmentController::class, 'edit'])
            ->name('clients.assign-plans.edit');
        Route::put('clients/{client}/assign-plans', [ClientPlanAssignmentController::class, 'update'])
            ->name('clients.assign-plans.update');
        Route::resource('plans', PlanController::class);
        Route::post('plans/{plan}/coverages', [PlanController::class, 'storeCoverage'])
            ->name('plans.coverages.store');
        Route::put('plans/{plan}/coverages/{plan_coverage}', [PlanController::class, 'updateCoverage'])
            ->name('plans.coverages.update');
        Route::delete('plans/{plan}/coverages/{plan_coverage}', [PlanController::class, 'destroyCoverage'])
            ->name('plans.coverages.destroy');
        Route::resource('benefit-categories', BenefitCategoryController::class);
        Route::resource('coverage-tiers', CoverageTierController::class);
        Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index');
        Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create');
        Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store');
        Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit');
        Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update');
        Route::patch('/employees/{employee}/active', [EmployeeController::class, 'toggleActive'])
            ->name('employees.toggle-active');
        Route::post('/employees/{employee}/resend-invite', [EmployeeController::class, 'resendInvite'])
            ->name('employees.resend-invite');
        Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show');
        Route::get('/enrollments/status', [EnrollmentController::class, 'index'])->name('enrollments.status');
        Route::get('/enrollments/{employee}/edit', [EnrollmentController::class, 'edit'])->name('enrollments.edit');
        Route::put('/enrollments/{employee}', [EnrollmentController::class, 'update'])->name('enrollments.update');
        Route::get('/exports', [ExportController::class, 'index'])->name('exports.index');
        Route::get('/exports/download', [ExportController::class, 'download'])->name('exports.download');
        Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('audit.index');
        Route::resource('admins', AdminUserController::class)->except(['show']);
        Route::post('admins/{admin}/resend-credentials', [AdminUserController::class, 'resendCredentials'])
            ->name('admins.resend-credentials');
        Route::get('/profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [AdminProfileController::class, 'update'])->name('profile.update');
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
    });
});

Route::prefix('client')->name('client.')->group(function () {
    Route::middleware('guest:client')->group(function () {
        Route::get('/login', [ClientAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [ClientAuthController::class, 'login'])->name('login.submit');
        Route::get('/forgot-password', [ClientPasswordResetController::class, 'showLinkRequestForm'])
            ->name('password.request');
        Route::post('/forgot-password', [ClientPasswordResetController::class, 'sendResetLink'])
            ->name('password.email');
        Route::get('/reset-password/{token}', [ClientPasswordResetController::class, 'showResetForm'])
            ->name('password.reset');
        Route::post('/reset-password', [ClientPasswordResetController::class, 'reset'])->name('password.update');
        Route::get('/otp', [ClientAuthController::class, 'showOtpForm'])->name('otp.form');
        Route::post('/otp/verify', [ClientAuthController::class, 'verifyOtp'])->name('otp.verify');
        Route::post('/otp/resend', [ClientAuthController::class, 'resendOtp'])->name('otp.resend');
    });

    Route::middleware(['auth:client', 'role:client'])->group(function () {
        Route::get('/dashboard', [ClientAuthController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [ClientProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ClientProfileController::class, 'update'])->name('profile.update');
        Route::get('/employees', [ClientEmployeeController::class, 'index'])->name('employees.index');
        // TODO: Uncomment these routes when the employee management is assigned to the client
        // Route::get('/employees/create', [ClientEmployeeController::class, 'create'])->name('employees.create');
        // Route::post('/employees', [ClientEmployeeController::class, 'store'])->name('employees.store');
        // Route::get('/employees/{employee}/edit', [ClientEmployeeController::class, 'edit'])->name('employees.edit');
        // Route::put('/employees/{employee}', [ClientEmployeeController::class, 'update'])->name('employees.update');
        // Route::patch('/employees/{employee}/active', [ClientEmployeeController::class, 'toggleActive'])->name('employees.toggle-active');
        // Route::post('/employees/{employee}/resend-invite', [ClientEmployeeController::class, 'resendInvite'])->name('employees.resend-invite');
        Route::get('/plans', [ClientPlanController::class, 'index'])->name('plans.index');
        Route::get('/forms/status', [ClientFormStatusController::class, 'index'])->name('forms.status');
        Route::get('/forms/{employee}', [ClientFormStatusController::class, 'show'])->name('forms.show');
        Route::post('/logout', [ClientAuthController::class, 'logout'])->name('logout');
    });
});

Route::prefix('employee')->name('employee.')->group(function () {
    Route::middleware('guest:employee')->group(function () {
        Route::get('/login', [EmployeeAuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [EmployeeAuthController::class, 'login'])->name('login.submit');
        Route::get('/forgot-password', [EmployeePasswordResetController::class, 'showLinkRequestForm'])
            ->name('password.request');
        Route::post('/forgot-password', [EmployeePasswordResetController::class, 'sendResetLink'])
            ->name('password.email');
        Route::get('/reset-password/{token}', [EmployeePasswordResetController::class, 'showResetForm'])
            ->name('password.reset');
        Route::post('/reset-password', [EmployeePasswordResetController::class, 'reset'])->name('password.update');
        Route::get('/otp', [EmployeeAuthController::class, 'showOtpForm'])->name('otp.form');
        Route::post('/otp/verify', [EmployeeAuthController::class, 'verifyOtp'])->name('otp.verify');
        Route::post('/otp/resend', [EmployeeAuthController::class, 'resendOtp'])->name('otp.resend');
    });

    Route::middleware(['auth:employee', 'role:employee'])->group(function () {
        Route::get('/dashboard', [EmployeeAuthController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [EmployeeProfileController::class, 'index'])->name('profile.index');
        Route::put('/profile', [EmployeeProfileController::class, 'update'])->name('profile.update');
        Route::get('/enrollment/form', [EmployeeEnrollmentController::class, 'form'])->name('enrollment.form');
        Route::post('/enrollment/form', [EmployeeEnrollmentController::class, 'submit'])->name('enrollment.submit');
        Route::get('/enrollment/confirmation', [EmployeeEnrollmentController::class, 'confirmation'])->name('enrollment.confirmation');
        Route::get('/enrollment/view', [EmployeeEnrollmentController::class, 'view'])->name('enrollment.view');
        Route::get('/plans/compare', [PlanComparisonController::class, 'show'])->name('plans.compare');
        Route::post('/logout', [EmployeeAuthController::class, 'logout'])->name('logout');
    });
});
