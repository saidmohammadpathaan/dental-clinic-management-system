<?php

use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AppointmentReminderController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\Auth\FirstAdministratorController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DentalChartController;
use App\Http\Controllers\GlobalSearchController;
use App\Http\Controllers\IncomeExpenseController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\InventoryPurchaseController;
use App\Http\Controllers\LicenseActivationController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SystemBackupController;
use App\Http\Controllers\TreatmentController;
use App\Http\Controllers\UserController;
use App\Models\Appointment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

Route::get('/', fn () => view('welcome'));

Route::get('/license/activate', [LicenseActivationController::class, 'show'])->name('license.activate');
Route::post('/license/activate/request', [LicenseActivationController::class, 'request'])->name('license.activate.request');
Route::post('/license/activate/poll', [LicenseActivationController::class, 'poll'])->name('license.activate.poll');

Route::get('/_smilecare/health', function () {
    try {
        DB::connection()->select('SELECT 1');

        if (! Schema::hasTable('migrations') || ! Schema::hasTable('users')) {
            return response()->json(['status' => 'starting'], 503);
        }

        return response()->json(['status' => 'ok'], 200);
    } catch (Throwable) {
        return response()->json(['status' => 'starting'], 503);
    }
})->name('health');

Route::get('/setup', [FirstAdministratorController::class, 'create'])->middleware('guest')->name('setup');
Route::post('/setup', [FirstAdministratorController::class, 'store'])->middleware('guest')->name('setup.store');

Route::get('/login', [LoginController::class, 'create'])->middleware('guest')->name('login');
Route::post('/login', [LoginController::class, 'store'])->middleware('guest')->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'active'])->group(function (): void {
    Route::middleware('role:administrator,doctor,nurse,receptionist')
        ->get('/global-search', GlobalSearchController::class)
        ->name('global-search');

    Route::put('/settings/account/email', [SettingController::class, 'updateEmail'])->name('settings.account.email');
    Route::put('/settings/account/password', [SettingController::class, 'updatePassword'])->name('settings.account.password');

    Route::middleware('admin')->group(function (): void {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/dashboard/appointments-chart', [DashboardController::class, 'appointmentChartData'])->name('dashboard.appointments-chart');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::post('/reports', [ReportController::class, 'store'])->name('reports.store');
        Route::get('/reports/charts/{chart}', [ReportController::class, 'chartData'])->name('reports.charts.data');
        Route::get('/reports/quick-stats', [ReportController::class, 'quickStatsData'])->name('reports.quick-stats');
        Route::get('/reports/{report}/download', [ReportController::class, 'download'])->name('reports.download')->whereUlid('report');
        Route::get('/reports/{report}', [ReportController::class, 'show'])->name('reports.show')->whereUlid('report');
        Route::delete('/reports/{report}', [ReportController::class, 'destroy'])->name('reports.destroy')->whereUlid('report');

        Route::get('/income-expenses', [IncomeExpenseController::class, 'index'])->name('income-expenses.index');
        Route::get('/income-expenses/transactions', [IncomeExpenseController::class, 'transactions'])->name('income-expenses.transactions');
        Route::get('/income-expenses/export', [IncomeExpenseController::class, 'export'])->name('income-expenses.export');
        Route::get('/income-expenses/create', [IncomeExpenseController::class, 'create'])->name('income-expenses.create');
        Route::post('/income-expenses', [IncomeExpenseController::class, 'store'])->name('income-expenses.store');
        Route::get('/income-expenses/{transaction}', [IncomeExpenseController::class, 'show'])->name('income-expenses.show');
        Route::get('/income-expenses/{transaction}/edit', [IncomeExpenseController::class, 'edit'])->name('income-expenses.edit');
        Route::put('/income-expenses/{transaction}', [IncomeExpenseController::class, 'update'])->name('income-expenses.update');
        Route::delete('/income-expenses/{transaction}', [IncomeExpenseController::class, 'destroy'])->name('income-expenses.destroy');
        Route::post('/income-expenses/{transaction}/restore', [IncomeExpenseController::class, 'restore'])->name('income-expenses.restore');

        Route::get('/inventory-purchases', [InventoryPurchaseController::class, 'index'])->name('purchases.index');
        Route::get('/inventory-purchases/create', [InventoryPurchaseController::class, 'create'])->name('purchases.create');
        Route::post('/inventory-purchases', [InventoryPurchaseController::class, 'store'])->name('purchases.store');
        Route::get('/inventory-purchases/{purchase}', [InventoryPurchaseController::class, 'show'])->name('purchases.show');
        Route::get('/inventory-purchases/{purchase}/edit', [InventoryPurchaseController::class, 'edit'])->name('purchases.edit');
        Route::put('/inventory-purchases/{purchase}', [InventoryPurchaseController::class, 'update'])->name('purchases.update');
        Route::post('/inventory-purchases/{purchase}/receive', [InventoryPurchaseController::class, 'receive'])->name('purchases.receive');
        Route::patch('/inventory-purchases/{purchase}/cancel', [InventoryPurchaseController::class, 'cancel'])->name('purchases.cancel');
        Route::post('/inventory-purchases/{purchase}/corrections', [InventoryPurchaseController::class, 'correct'])->name('purchases.correct');

        Route::get('/assets', [AssetController::class, 'index'])->name('assets.index');
        Route::get('/assets/create', [AssetController::class, 'create'])->name('assets.create');
        Route::post('/assets', [AssetController::class, 'store'])->name('assets.store');
        Route::get('/assets/{asset}', [AssetController::class, 'show'])->name('assets.show');
        Route::get('/assets/{asset}/edit', [AssetController::class, 'edit'])->name('assets.edit');
        Route::put('/assets/{asset}', [AssetController::class, 'update'])->name('assets.update');
        Route::post('/assets/{asset}/maintenance', [AssetController::class, 'maintenance'])->name('assets.maintenance');
        Route::delete('/assets/{asset}', [AssetController::class, 'destroy'])->name('assets.destroy');

        Route::get('/inventory/duplicate-check', [InventoryController::class, 'duplicateCheck'])->name('inventory.duplicate-check');
        Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
        Route::get('/inventory/export', [InventoryController::class, 'export'])->name('inventory.export');
        Route::post('/inventory/import', [InventoryController::class, 'import'])->name('inventory.import');
        Route::get('/inventory/create', [InventoryController::class, 'create'])->name('inventory.create');
        Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
        Route::get('/inventory/{inventoryItem}', [InventoryController::class, 'show'])->name('inventory.show');
        Route::get('/inventory/{inventoryItem}/edit', [InventoryController::class, 'edit'])->name('inventory.edit');
        Route::put('/inventory/{inventoryItem}', [InventoryController::class, 'update'])->name('inventory.update');
        Route::post('/inventory/{inventoryItem}/usage', [InventoryController::class, 'usage'])->name('inventory.usage');
        Route::delete('/inventory/{inventoryItem}', [InventoryController::class, 'destroy'])->name('inventory.destroy');

        Route::get('/users', [UserController::class, 'index'])->name('users.index');
        Route::post('/users', [UserController::class, 'store'])->name('users.store');
        Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
        Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

        Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
        Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
        Route::put('/staff/{staff}', [StaffController::class, 'update'])->name('staff.update');
        Route::delete('/staff/{staff}', [StaffController::class, 'destroy'])->name('staff.destroy');

        Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
        Route::post('/settings/backups', [SystemBackupController::class, 'store'])->name('settings.backups.store');
        Route::post('/settings/backups/restore/preview', [SystemBackupController::class, 'restorePreview'])->name('settings.backups.restore.preview');
        Route::post('/settings/backups/restore/apply', [SystemBackupController::class, 'restoreApply'])->name('settings.backups.restore.apply');
        Route::post('/settings/backups/schedule', [SystemBackupController::class, 'updateSchedule'])->name('settings.backups.schedule');
        Route::get('/settings/backups/all', [SystemBackupController::class, 'index'])->name('settings.backups.index');
        Route::get('/settings/backups/{systemBackup}/download', [SystemBackupController::class, 'download'])->name('settings.backups.download');
        Route::post('/settings/backups/{systemBackup}/retry', [SystemBackupController::class, 'retry'])->name('settings.backups.retry');
        Route::post('/settings/{group}', [SettingController::class, 'save'])->name('settings.save');
    });

    Route::middleware('role:administrator,doctor,receptionist')->get('/patients/create', [PatientController::class, 'create'])->name('patients.create');

    Route::middleware('role:administrator,doctor,nurse,receptionist')->group(function (): void {
        Route::get('/patients', [PatientController::class, 'index'])->name('patients.index');
        Route::get('/patients/{patient}', [PatientController::class, 'show'])->name('patients.show');
    });

    Route::middleware('role:administrator,doctor,receptionist')->group(function (): void {
        Route::post('/patients', [PatientController::class, 'store'])->name('patients.store');
        Route::get('/patients/{patient}/edit', [PatientController::class, 'edit'])->name('patients.edit');
        Route::put('/patients/{patient}', [PatientController::class, 'update'])->name('patients.update');
    });

    Route::delete('/patients/{patient}', [PatientController::class, 'destroy'])
        ->middleware('admin')
        ->name('patients.destroy');

    Route::middleware('role:administrator,doctor,receptionist')->get('/appointments/create', fn () => redirect()->route('appointments.index', ['modal' => 'create']))->name('appointments.create');

    Route::middleware('role:administrator,doctor,nurse,receptionist')->group(function (): void {
        Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
        Route::get('/appointments/{appointment}', [AppointmentController::class, 'show'])->name('appointments.show');
        Route::get('/appointment-reminders', [AppointmentReminderController::class, 'index'])->name('appointment-reminders.index');
        Route::post('/appointment-reminders/{appointmentReminder}/read', [AppointmentReminderController::class, 'markRead'])->name('appointment-reminders.read');
    });

    Route::middleware('role:administrator,doctor,receptionist')->group(function (): void {
        Route::get('/appointments/{appointment}/edit', fn (Appointment $appointment) => redirect()->route('appointments.index', ['modal' => 'edit', 'appointment' => $appointment->id]))->name('appointments.edit');
        Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
        Route::put('/appointments/{appointment}', [AppointmentController::class, 'update'])->name('appointments.update');
    });

    Route::delete('/appointments/{appointment}', [AppointmentController::class, 'destroy'])
        ->middleware('role:administrator,receptionist')
        ->name('appointments.destroy');

    Route::middleware('role:administrator,doctor,nurse')->group(function (): void {
        Route::get('/dental-chart', [DentalChartController::class, 'index'])->name('dental-chart.index');
        Route::get('/treatments/export', [TreatmentController::class, 'export'])->name('treatments.export');
        Route::get('/treatments', [TreatmentController::class, 'index'])->name('treatments.index');
        Route::delete('/treatments/{treatment}', [TreatmentController::class, 'destroy'])
            ->middleware('role:administrator')
            ->name('treatments.destroy');
    });

    Route::middleware('role:administrator,doctor,nurse')->group(function (): void {
        Route::get('/prescriptions', [PrescriptionController::class, 'index'])->name('prescriptions.index');
        Route::get('/prescriptions/live-search', [PrescriptionController::class, 'liveSearch'])->name('prescriptions.live-search');
        Route::get('/prescriptions/patients/{patient}/treatments', [PrescriptionController::class, 'patientTreatments'])
            ->name('prescriptions.patient-treatments');
        Route::get('/prescriptions/patient-search', [PrescriptionController::class, 'searchPatients'])
            ->middleware('role:administrator,doctor')->name('prescriptions.patient-search');
        Route::get('/prescriptions/create', [PrescriptionController::class, 'create'])->middleware('role:administrator,doctor')->name('prescriptions.create');
        Route::get('/prescriptions/{prescription}', [PrescriptionController::class, 'show'])->name('prescriptions.show');
        Route::get('/prescriptions/{prescription}/print', [PrescriptionController::class, 'print'])->name('prescriptions.print');
        Route::get('/prescriptions/{prescription}/edit', [PrescriptionController::class, 'edit'])->middleware('role:administrator,doctor')->name('prescriptions.edit');
        Route::post('/prescriptions', [PrescriptionController::class, 'store'])->middleware('role:administrator,doctor')->name('prescriptions.store');
        Route::put('/prescriptions/{prescription}', [PrescriptionController::class, 'update'])->middleware('role:administrator,doctor')->name('prescriptions.update');
        Route::post('/prescriptions/{prescription}/finalize', [PrescriptionController::class, 'finalize'])->middleware('role:administrator,doctor')->name('prescriptions.finalize');
        Route::post('/prescriptions/{prescription}/revise', [PrescriptionController::class, 'revise'])->middleware('role:administrator,doctor')->name('prescriptions.revise');
    });

    Route::middleware('role:administrator,doctor')->group(function (): void {
        Route::put('/dental-chart/{patient}/tooth', [DentalChartController::class, 'updateTooth'])->name('dental-chart.tooth.update');
        Route::post('/dental-chart/{patient}/treatments', [DentalChartController::class, 'storeTreatment'])->name('dental-chart.treatments.store');
        Route::post('/treatments', [TreatmentController::class, 'store'])->name('treatments.store');
        Route::put('/treatments/{treatment}', [TreatmentController::class, 'update'])->name('treatments.update');
    });

    Route::middleware('role:administrator,receptionist')->group(function (): void {
        Route::get('/billing/export', [BillingController::class, 'export'])->name('billing.export');
        Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
        Route::post('/billing/invoices', [BillingController::class, 'store'])->name('billing.invoices.store');
        Route::put('/billing/invoices/{invoice}', [BillingController::class, 'update'])->name('billing.invoices.update');
        Route::get('/payments', [PaymentController::class, 'index'])->name('payments.index');
        Route::post('/payments', [PaymentController::class, 'store'])->name('payments.store');
    });

    Route::middleware('admin')->group(function (): void {
        Route::put('/payments/{payment}', [PaymentController::class, 'update'])->name('payments.update');
        Route::delete('/payments/{payment}', [PaymentController::class, 'destroy'])->name('payments.destroy');
    });
});
