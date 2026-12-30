<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfileSetupController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KycController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\KycManagementController;
use App\Http\Controllers\SalaryAccountController;
use App\Http\Controllers\WalletController;
use App\Http\Controllers\BeneficiaryController;
use App\Http\Controllers\SplitRuleController;
use App\Http\Controllers\SalaryPaymentController;
use App\Http\Controllers\SplitExecutionController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\ManualSplitController;
use App\Http\Controllers\Admin\AuditLogController;

// Public homepage
Route::get('/', function () {
    return view('welcome');
});

// Profile setup
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/profile/setup', [ProfileSetupController::class, 'edit'])
        ->name('profile.setup');

    Route::post('/profile/setup', [ProfileSetupController::class, 'update'])
        ->name('profile.setup.update');

});

// Breeze user profile management
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');

});

// Protected PaySplit dashboard
Route::middleware(['auth', 'verified', 'profile.complete'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

    Route::get('/kyc', [KycController::class, 'create'])
    ->name('kyc.create');

    Route::post('/kyc', [KycController::class, 'store'])
    ->name('kyc.store');

});





/*
|--------------------------------------------------------------------------
| KYC-Approved Financial Features
|--------------------------------------------------------------------------
*/

Route::middleware([
    'auth',
    'verified',
    'profile.complete',
    'kyc.approved'
])->group(function () {

    // Salary account routes will go here.

    // Wallet routes will go here.

    // Beneficiary routes will go here.

    // Split rule routes will go here.

    // Salary splitting routes will go here.
    Route::get('/salary-account', [SalaryAccountController::class, 'index'])
        ->name('salary-account.index');

    Route::post('/salary-account', [SalaryAccountController::class, 'store'])
        ->name('salary-account.store');

    Route::get('/wallets', [WalletController::class, 'index'])
        ->name('wallets.index');

    Route::post('/wallets', [WalletController::class, 'store'])
        ->name('wallets.store');

    Route::get('/beneficiaries', [BeneficiaryController::class, 'index'])
        ->name('beneficiaries.index');

    Route::post('/beneficiaries', [BeneficiaryController::class, 'store'])
        ->name('beneficiaries.store');

    Route::get('/split-rules', [SplitRuleController::class, 'index'])
        ->name('split-rules.index');

    Route::post('/split-rules', [SplitRuleController::class, 'store'])
        ->name('split-rules.store');




    Route::get('/split-rules/{splitRule}/edit', [SplitRuleController::class, 'edit'])
        ->name('split-rules.edit');

    Route::put('/split-rules/{splitRule}', [SplitRuleController::class, 'update'])
        ->name('split-rules.update');

    Route::patch('/split-rules/{splitRule}/status', [SplitRuleController::class, 'toggleStatus'])
        ->name('split-rules.status');

    Route::delete('/split-rules/{splitRule}', [SplitRuleController::class, 'destroy'])
        ->name('split-rules.destroy');
        
    Route::get('/salary-payments', [SalaryPaymentController::class, 'index'])
        ->name('salary-payments.index');

    Route::post('/salary-payments', [SalaryPaymentController::class, 'store'])
        ->name('salary-payments.store');

    Route::get('/split-executions', [SplitExecutionController::class, 'index'])
        ->name('split-executions.index');

    Route::get('/split-executions/{id}', [SplitExecutionController::class, 'show'])
        ->name('split-executions.show');

    Route::get('/transactions', [TransactionController::class, 'index'])
        ->name('transactions.index');

    Route::get('/manual-split', [ManualSplitController::class, 'index'])
        ->name('manual-splits.index');

    Route::post('/manual-split', [ManualSplitController::class, 'store'])
        ->name('manual-splits.store');
});






Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/kyc', [KycManagementController::class, 'index'])
        ->name('kyc.index');
        
    Route::get('/kyc/{kycRecord}', [KycManagementController::class, 'show'])
        ->name('kyc.show');
    
    Route::post('/kyc/{kycRecord}/approve', [KycManagementController::class, 'approve'])
        ->name('kyc.approve');
    
    Route::post('/kyc/{kycRecord}/reject', [KycManagementController::class, 'reject'])
        ->name('kyc.reject');

    Route::post('/kyc/{kycRecord}/reopen', [KycManagementController::class, 'reopen'])
        ->name('kyc.reopen');
    
    Route::get('/audit-logs', [AuditLogController::class, 'index'])
        ->name('audit-logs.index');
});

// Breeze authentication routes
require __DIR__.'/auth.php';
