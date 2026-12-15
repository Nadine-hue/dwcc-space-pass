<?php

use App\Http\Controllers\AccountController;
use App\Http\Controllers\AdminAuditController;
use App\Http\Controllers\AdminDeactivationController;
use App\Http\Controllers\AdminDirectoryController;
use App\Http\Controllers\AdminOfficeController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AppealController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AvailabilityMonthController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ConditionLogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EquipmentAccountabilityController;
use App\Http\Controllers\EquipmentSetController;
use App\Http\Controllers\InventoryCatalogController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\RequestAttendanceController;
use App\Http\Controllers\RequestAvailabilityPreviewController;
use App\Http\Controllers\RequestController;
use App\Http\Controllers\RequesterDecisionController;
use App\Http\Controllers\RequestFormDocumentController;
use App\Http\Controllers\ReservationReportController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\RevocationController;
use App\Http\Controllers\SignatureImageController;
use App\Http\Controllers\SystemReportController;
use App\Http\Middleware\RequirePasswordChange;
use Illuminate\Foundation\Auth\EmailVerificationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::view('/', 'landing')->name('landing');
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/forgot-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'send'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->middleware('throttle:5,1')->name('password.update');
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware(['auth', 'active'])->name('logout');
Route::middleware(['auth', 'active'])->group(function () {
    Route::get('/email/verify', fn () => view('auth.verify'))->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', function (EmailVerificationRequest $request) {
        $request->fulfill();

        return redirect()->route('dashboard')->with('status', 'Email verified.');
    })->middleware(['signed', 'throttle:6,1'])->name('verification.verify');
    Route::post('/email/verification-notification', function (Request $request) {
        $request->user()->sendEmailVerificationNotification();

        return back()->with('status', 'Verification link sent.');
    })->middleware('throttle:6,1')->name('verification.send');
    Route::get('/account/password', [AccountController::class, 'passwordForm'])->name('account.password.edit');
    Route::put('/account/password', [AccountController::class, 'password'])->name('account.password');
    Route::middleware([RequirePasswordChange::class, 'verified'])->group(function () {
        Route::get('/dashboard', DashboardController::class)->name('dashboard');
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::get('/notifications/poll', [NotificationController::class, 'poll'])->name('notifications.poll');
        Route::get('/reports', [ReservationReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/export', [ReservationReportController::class, 'export'])->name('reports.export');
        Route::get('/reports/print', [ReservationReportController::class, 'print'])->name('reports.print');
        Route::middleware('role:system_administrator')->prefix('admin/reports')->name('admin.reports.')->group(function () {
            Route::get('/', [SystemReportController::class, 'index'])->name('system');
            Route::get('/export', [SystemReportController::class, 'export'])->name('system.export');
            Route::get('/print', [SystemReportController::class, 'print'])->name('system.print');
            Route::get('/reservations', [ReservationReportController::class, 'index'])->name('reservations');
            Route::get('/reservations/export', [ReservationReportController::class, 'export'])->name('reservations.export');
            Route::get('/reservations/print', [ReservationReportController::class, 'print'])->name('reservations.print');
        });
        Route::post('/notifications/read-all', [NotificationController::class, 'readAll'])->name('notifications.read-all');
        Route::post('/notifications/{notification}/read', [NotificationController::class, 'read'])->name('notifications.read');
        Route::middleware('role:student,adviser,dean')->prefix('requests')->name('requests.')->group(function () {
            Route::get('/', [RequestController::class, 'index'])->name('index');
            Route::get('/drafts', [RequestController::class, 'drafts'])->name('drafts');
            Route::get('/reservations/create', [RequestController::class, 'createReservation'])->name('reservations.create');
            Route::post('/reservations', [RequestController::class, 'storeReservation'])->middleware('throttle:30,1')->name('reservations.store');
            Route::get('/facilities/create', [RequestController::class, 'createFacility'])->name('facilities.create');
            Route::post('/facilities', [RequestController::class, 'storeFacility'])->middleware('throttle:30,1')->name('facilities.store');
            Route::get('/equipment/create', [RequestController::class, 'createEquipment'])->name('equipment.create');
            Route::post('/equipment', [RequestController::class, 'storeEquipment'])->middleware('throttle:30,1')->name('equipment.store');
            Route::get('/services/create', [RequestController::class, 'createService'])->name('services.create');
            Route::post('/services', [RequestController::class, 'storeService'])->middleware('throttle:30,1')->name('services.store');
            Route::get('/availability/preview', RequestAvailabilityPreviewController::class)->middleware('throttle:30,1')->name('availability.preview');
            Route::get('/availability/month', AvailabilityMonthController::class)->middleware('throttle:60,1')->name('availability.month');
            Route::get('/{request}/edit', [RequestController::class, 'edit'])->name('edit');
            Route::patch('/{request}', [RequestController::class, 'update'])->middleware('throttle:30,1')->name('update');
            Route::delete('/{request}', [RequestController::class, 'destroy'])->name('destroy');
        });
        Route::get('/requests/{request}', [RequestController::class, 'show'])->name('requests.show');
        Route::post('/requests/{spaceRequest}/condition-logs', [ConditionLogController::class, 'storeFacility'])
            ->middleware('throttle:10,1')->name('requests.condition-logs.store');
        Route::post('/requests/{spaceRequest}/attendance-notice', [RequestAttendanceController::class, 'notifyAbsence'])
            ->middleware('throttle:10,1')->name('requests.attendance-notice');
        Route::post('/requests/{spaceRequest}/attendance', [RequestAttendanceController::class, 'recordAttendance'])
            ->middleware('throttle:10,1')->name('requests.attendance');
        Route::post('/requests/{spaceRequest}/attendance-no-show', [RequestAttendanceController::class, 'recordNoShow'])
            ->middleware('throttle:10,1')->name('requests.attendance-no-show');
        Route::post('/condition-logs/{conditionLog}/resolve', [ConditionLogController::class, 'resolve'])
            ->middleware('throttle:10,1')->name('condition-logs.resolve');
        Route::get('/requests/{request}/forms/{document}/versions/{version}', [RequestFormDocumentController::class, 'show'])->name('requests.forms.show');
        Route::post('/requests/{request}/cancel', [RevocationController::class, 'cancel'])->middleware('throttle:10,1')->name('requests.cancel');
        Route::post('/requests/{request}/revoke', [RevocationController::class, 'revoke'])->middleware('throttle:10,1')->name('requests.revoke');
        Route::get('/appeals', [AppealController::class, 'index'])->name('appeals.index');
        Route::get('/appeals/{request}', [AppealController::class, 'show'])->name('appeals.show');
        Route::post('/appeals/{request}', [AppealController::class, 'store'])->middleware('throttle:10,1')->name('appeals.store');
        Route::post('/appeals/{request}/endorse', [AppealController::class, 'endorse'])->middleware('throttle:10,1')->name('appeals.endorse');
        Route::post('/appeals/{request}/authorize', [AppealController::class, 'authorize'])->middleware('throttle:10,1')->name('appeals.authorize');
        Route::post('/appeals/{request}/deny', [AppealController::class, 'deny'])->middleware('throttle:10,1')->name('appeals.deny');
        Route::get('/requests/{spaceRequest}/requester-decision', [RequesterDecisionController::class, 'show'])->name('requester-decisions.show');
        Route::post('/requests/{spaceRequest}/requester-decision/{decision}', [RequesterDecisionController::class, 'resolve'])->middleware('throttle:10,1')->name('requester-decisions.resolve');
        Route::prefix('approvals')->name('approvals.')->group(function () {
            Route::get('/', [ApprovalController::class, 'index'])->name('index');
            Route::get('/history', [ApprovalController::class, 'history'])->name('history');
            Route::get('/{request}', [ApprovalController::class, 'show'])->name('show');
            Route::post('/{request}/approve', [ApprovalController::class, 'approve'])->middleware('throttle:10,1')->name('approve');
            Route::post('/{request}/reject', [ApprovalController::class, 'reject'])->middleware('throttle:10,1')->name('reject');
            Route::post('/{request}/revise', [ApprovalController::class, 'revise'])->middleware('throttle:10,1')->name('revise');
        });
        Route::get('/requests/{request}/documents/{document}/view', [RequestController::class, 'viewDocument'])->name('requests.documents.view');
        Route::get('/requests/{request}/documents/{document}', [RequestController::class, 'download'])->name('requests.documents.download');
        Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');
        Route::prefix('equipment-accountability')->name('equipment-accountability.')->group(function () {
            Route::get('/', [EquipmentAccountabilityController::class, 'index'])->name('index');
            Route::get('/items/{item}', [EquipmentAccountabilityController::class, 'show'])->name('show');
            Route::post('/items/{item}/release', [EquipmentAccountabilityController::class, 'release'])->middleware('throttle:20,1')->name('release');
            Route::post('/items/{item}/return', [EquipmentAccountabilityController::class, 'receive'])->middleware('throttle:20,1')->name('return');
            Route::post('/items/{item}/never-collected', [EquipmentAccountabilityController::class, 'reconcileNeverCollected'])->middleware('throttle:20,1')->name('never-collected');
            Route::post('/items/{item}/mark-all-good', [EquipmentAccountabilityController::class, 'markAllGood'])->middleware('throttle:20,1')->name('mark-all-good');
            Route::post('/incidents/{incident}/recover', [EquipmentAccountabilityController::class, 'recover'])->middleware('throttle:20,1')->name('recover');
        });
        Route::middleware('role:comlab,isso,properties_personnel,gs_supervisor,isso_lights_sounds')->group(function () {
            Route::get('/schedule', [CalendarController::class, 'schedule'])->name('schedule');
            Route::get('/schedule/availability/month', AvailabilityMonthController::class)->middleware('throttle:60,1')->name('schedule.availability.month');
            Route::get('/schedule/availability/preview', RequestAvailabilityPreviewController::class)->middleware('throttle:60,1')->name('schedule.availability.preview');
            Route::post('/schedule/blocks', [CalendarController::class, 'store'])->name('schedule.blocks.store');
        });
        Route::get('/account/profile', [AccountController::class, 'edit'])->name('account.profile');
        Route::get('/account/signature', [AccountController::class, 'signature'])->name('account.signature');
        Route::put('/account/profile', [AccountController::class, 'update'])->name('account.profile.update');
        Route::post('/account/signature-image', [SignatureImageController::class, 'store'])->middleware('throttle:5,1')->name('account.signature.store');
        Route::post('/account/deactivation-requests', [AccountController::class, 'requestDeactivation'])
            ->middleware('throttle:3,60')->name('account.deactivation-requests.store');
        Route::get('/account/signature-image/{signatureVersion}', [SignatureImageController::class, 'show'])->name('account.signature.image');
        Route::middleware('role:system_administrator')->prefix('admin')->name('admin.')->group(function () {
            Route::get('/deactivation-requests', [AdminDeactivationController::class, 'index'])->name('deactivation-requests.index');
            Route::get('/deactivation-requests/{deactivationRequest}/proof', [AdminDeactivationController::class, 'proof'])->name('deactivation-requests.proof');
            Route::post('/deactivation-requests/{deactivationRequest}/approve', [AdminDeactivationController::class, 'approve'])->middleware('throttle:10,1')->name('deactivation-requests.approve');
            Route::post('/deactivation-requests/{deactivationRequest}/reject', [AdminDeactivationController::class, 'reject'])->middleware('throttle:10,1')->name('deactivation-requests.reject');
            Route::get('/departments', [AdminDirectoryController::class, 'departments'])->name('departments.index');
            Route::get('/departments/create', [AdminDirectoryController::class, 'createDepartment'])->name('departments.create');
            Route::post('/departments', [AdminDirectoryController::class, 'storeDepartment'])->name('departments.store');
            Route::get('/departments/{department}/edit', [AdminDirectoryController::class, 'editDepartment'])->name('departments.edit');
            Route::put('/departments/{department}', [AdminDirectoryController::class, 'updateDepartment'])->name('departments.update');
            Route::patch('/departments/{department}/toggle', [AdminDirectoryController::class, 'toggleDepartment'])->name('departments.toggle');
            Route::get('/offices', [AdminOfficeController::class, 'index'])->name('offices.index');
            Route::get('/offices/create', [AdminOfficeController::class, 'create'])->name('offices.create');
            Route::post('/offices', [AdminOfficeController::class, 'store'])->name('offices.store');
            Route::get('/offices/{office}/edit', [AdminOfficeController::class, 'edit'])->name('offices.edit');
            Route::put('/offices/{office}', [AdminOfficeController::class, 'update'])->name('offices.update');
            Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
            Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
            Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
            Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit');
            Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update');
            Route::patch('/users/{user}/toggle', [AdminUserController::class, 'toggle'])->name('users.toggle');
            Route::get('/management', [AdminUserController::class, 'management'])->name('management.index');
        });
        Route::middleware('role:system_administrator,vpa')->prefix('admin')->name('admin.')->group(function () {
            Route::get('/audit', [AdminAuditController::class, 'index'])->name('audit.index');
        });
        Route::middleware('role:system_administrator,comlab,isso,properties_personnel,gs_supervisor,isso_lights_sounds')->prefix('resources')->name('resources.')->group(function () {
            Route::get('/', [ResourceController::class, 'index'])->name('index');
            Route::get('/create', [ResourceController::class, 'create'])->name('create');
            Route::post('/', [ResourceController::class, 'store'])->name('store');
            Route::get('/collections', [InventoryCatalogController::class, 'index'])->name('collections.index');
            Route::post('/collections', [InventoryCatalogController::class, 'storeCollection'])->name('collections.store');
            Route::put('/collections/{collection}', [InventoryCatalogController::class, 'updateCollection'])->name('collections.update');
            Route::delete('/collections/{collection}', [InventoryCatalogController::class, 'destroyCollection'])->name('collections.destroy');
            Route::post('/categories', [InventoryCatalogController::class, 'storeCategory'])->name('categories.store');
            Route::put('/categories/{category}', [InventoryCatalogController::class, 'updateCategory'])->name('categories.update');
            Route::patch('/categories/{category}/toggle', [InventoryCatalogController::class, 'toggleCategory'])->name('categories.toggle');
            Route::delete('/categories/{category}', [InventoryCatalogController::class, 'destroyCategory'])->name('categories.destroy');
            Route::get('/{resource}/sets', [EquipmentSetController::class, 'index'])->name('sets.index');
            Route::get('/{resource}/sets/{set}/edit', [EquipmentSetController::class, 'edit'])->name('sets.edit');
            Route::put('/{resource}/sets/{set}', [EquipmentSetController::class, 'update'])->name('sets.update');
            Route::patch('/{resource}/sets/{set}/toggle', [EquipmentSetController::class, 'toggle'])->name('sets.toggle');
            Route::patch('/{resource}/sets/{set}/temporary-availability', [EquipmentSetController::class, 'temporaryAvailability'])->name('sets.temporary-availability');
            Route::get('/{resource}/sets/{set}/components', [EquipmentSetController::class, 'components'])->name('sets.components');
            Route::post('/{resource}/sets/{set}/components', [EquipmentSetController::class, 'storeComponent'])->name('sets.components.store');
            Route::get('/{resource}/sets/{set}/components/{component}/edit', [EquipmentSetController::class, 'editComponent'])->name('sets.components.edit');
            Route::put('/{resource}/sets/{set}/components/{component}', [EquipmentSetController::class, 'updateComponent'])->name('sets.components.update');
            Route::get('/{resource}', [ResourceController::class, 'show'])->name('show');
            Route::get('/{resource}/edit', [ResourceController::class, 'edit'])->name('edit');
            Route::put('/{resource}', [ResourceController::class, 'update'])->name('update');
            Route::patch('/{resource}/toggle', [ResourceController::class, 'toggle'])->name('toggle');
            Route::post('/{resource}/replace-serial', [ResourceController::class, 'replaceSerial'])->name('replace-serial');
            Route::post('/{resource}/unavailability', [ResourceController::class, 'storeUnavailability'])->name('unavailability.store');
            Route::get('/unavailability/{unavailability}/edit', [ResourceController::class, 'editUnavailability'])->name('unavailability.edit');
            Route::put('/unavailability/{unavailability}', [ResourceController::class, 'updateUnavailability'])->name('unavailability.update');
            Route::patch('/unavailability/{unavailability}/toggle', [ResourceController::class, 'toggleUnavailability'])->name('unavailability.toggle');
        });
    });
});
