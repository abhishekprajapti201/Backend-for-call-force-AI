
<?php

use App\Http\Controllers\Api\Admin\AgentController;
use App\Http\Controllers\Api\Admin\CampaignController;
use App\Http\Controllers\Api\Admin\CreditPackageController;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\DemoPaymentController;
use App\Http\Controllers\Api\Admin\FinanceController;
use App\Http\Controllers\Api\Admin\PackagePurchaseController;
use App\Http\Controllers\Api\AdminAuthController;
use App\Http\Controllers\Api\OrganizationController;
use Illuminate\Support\Facades\Route;

Route::post('/admin/login', [AdminAuthController::class, 'login']);

Route::middleware('auth:sanctum')
    ->prefix('admin')
    ->group(function () {

        Route::get('/me', [AdminAuthController::class, 'me']);
        Route::post('/logout', [AdminAuthController::class, 'logout']);

        Route::middleware('admin.role:super_admin,finance,support')
            ->get('/dashboard', [
                DashboardController::class,
                'index'
            ]);

        
        Route::middleware('admin.role:super_admin,support')
            ->group(function () {

                Route::get('/organizations', [
                    OrganizationController::class,
                    'index'
                ]);

                Route::get('/organizations/{organization}', [
                    OrganizationController::class,
                    'show'
                ]);

                Route::get('/agents', [
                    AgentController::class,
                    'index'
                ]);

                Route::get('/agents/{agent}', [
                    AgentController::class,
                    'show'
                ]);

                Route::get('/campaigns', [
                    CampaignController::class,
                    'index'
                ]);

                Route::post('/campaigns', [
                    CampaignController::class,
                    'store'
                ]);

                Route::get('/campaigns/{campaign}', [
                    CampaignController::class,
                    'show'
                ]);

                Route::post('/campaigns/{campaign}/contacts/upload', [
                    CampaignController::class,
                    'uploadContacts'
                ]);

                Route::post('/campaigns/{campaign}/start', [
                    CampaignController::class,
                    'start'
                ]);

                Route::post('/campaigns/{campaign}/pause', [
                    CampaignController::class,
                    'pause'
                ]);

                Route::post('/campaigns/{campaign}/resume', [
                    CampaignController::class,
                    'resume'
                ]);

                Route::post('/campaigns/{campaign}/stop', [
                    CampaignController::class,
                    'stop'
                ]);

                Route::post('/campaigns/{campaign}/process-demo', [
                    CampaignController::class,
                    'processDemoBatch'
                ]);

                Route::get('/campaigns/{campaign}/contacts/export', [
                    CampaignController::class,
                    'exportContacts'
                ]);
            });

        Route::middleware('admin.role:super_admin,finance')
            ->group(function () {

                Route::get('/finance/call-logs', [
                    FinanceController::class,
                    'index'
                ]);

                Route::get('/package-purchases', [
                    PackagePurchaseController::class,
                    'index'
                ]);
            });

        Route::middleware('admin.role:super_admin')
            ->group(function () {

                Route::post('/organizations', [
                    OrganizationController::class,
                    'store'
                ]);

                Route::put('/organizations/{organization}', [
                    OrganizationController::class,
                    'update'
                ]);

                Route::patch('/organizations/{organization}/status', [
                    OrganizationController::class,
                    'toggleStatus'
                ]);

                Route::delete('/organizations/{organization}', [
                    OrganizationController::class,
                    'destroy'
                ]);

                Route::post('/agents', [
                    AgentController::class,
                    'store'
                ]);

                Route::put('/agents/{agent}', [
                    AgentController::class,
                    'update'
                ]);

                Route::patch('/agents/{agent}/status', [
                    AgentController::class,
                    'toggleStatus'
                ]);

                Route::delete('/agents/{agent}', [
                    AgentController::class,
                    'destroy'
                ]);

                Route::get('/packages', [
                    CreditPackageController::class,
                    'index'
                ]);

                Route::post('/packages', [
                    CreditPackageController::class,
                    'store'
                ]);

                Route::get('/packages/{creditPackage}', [
                    CreditPackageController::class,
                    'show'
                ]);

                Route::put('/packages/{creditPackage}', [
                    CreditPackageController::class,
                    'update'
                ]);

                Route::patch('/packages/{creditPackage}/status', [
                    CreditPackageController::class,
                    'toggleStatus'
                ]);

                Route::delete('/packages/{creditPackage}', [
                    CreditPackageController::class,
                    'destroy'
                ]);

                Route::post('/demo-payments', [
                    DemoPaymentController::class,
                    'store'
                ]);
            });
    });
