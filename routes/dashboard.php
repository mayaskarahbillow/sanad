<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\EnsureAdminTwoFactor;
use App\Http\Controllers\Dashboard\AdminController;
use App\Http\Controllers\Dashboard\ActivityLogController;
use App\Http\Controllers\RolePermession\RoleController;
use App\Http\Controllers\RolePermession\UserRoleController;
use App\Http\Controllers\Dashboard\ProjectCategoryController;
use App\Http\Controllers\Dashboard\ProjectController;
use App\Http\Controllers\Dashboard\ProjectAssignmentController;
use App\Http\Controllers\Dashboard\BeneficiaryController;
use App\Http\Controllers\Dashboard\FamilyMemberController;
use App\Http\Controllers\Dashboard\BeneficiaryDocumentController;
use App\Http\Controllers\Dashboard\AidRequestController;
use App\Http\Controllers\Dashboard\DonorController;
use App\Http\Controllers\Dashboard\DonationController;
use App\Http\Controllers\Dashboard\WarehouseController;
use App\Http\Controllers\Dashboard\InventoryItemController;
use App\Http\Controllers\Dashboard\WarehouseStockController;
use App\Http\Controllers\Dashboard\StockMovementController;
use App\Http\Controllers\Dashboard\DistributionController;
use App\Http\Controllers\Dashboard\ReportController;

Route::group([
    'prefix' => 'admin/dashboard',
    'as' => 'dashboard.',
    'middleware' => ['auth:admin'],
], function () {

    Route::get('/two-factor-auth', function () {
        return response()
            ->view('admin.two-factor-auth')
            ->header('Cache-Control', 'no-store');
    })->middleware('password.confirm')
      ->name('two-factor-auth');

    Route::middleware([EnsureAdminTwoFactor::class])
        ->group(function () {

            // Dashboard
            Route::get('/', function () {
                return view('admin.dashboard');
            })->name('index');

            // Roles and Permissions
            Route::get('/roles/assignments',
                [UserRoleController::class, 'index'])
                ->name('roles.users.index');

            Route::put('/roles/assignments/{admin}',
                [UserRoleController::class, 'update'])
                ->name('roles.users.update');

            Route::resource('roles', RoleController::class)
                ->except(['show']);

            // Activity Logs
            Route::get('activity-logs',
                [ActivityLogController::class, 'index'])
                ->name('logs.index');

            // Admins
            Route::patch('admins/{admin}/status',
                [AdminController::class, 'updateStatus'])
                ->name('admins.status');

            Route::resource('admins', AdminController::class)
                ->except(['show', 'destroy']);

            // Project Categories
            Route::patch(
                'project-categories/{projectCategory}/status',
                [ProjectCategoryController::class, 'updateStatus']
            )->name('project-categories.status');

            Route::resource(
                'project-categories',
                ProjectCategoryController::class
            )->parameters([
                'project-categories' => 'projectCategory',
            ])->except(['show', 'destroy']);

            // Projects
            Route::patch(
                'projects/{project}/status',
                [ProjectController::class, 'updateStatus']
            )->name('projects.status');

            Route::resource('projects', ProjectController::class)
                ->only([
                    'index',
                    'create',
                    'store',
                    'edit',
                    'update',
                ]);

            // Project Assignments
            Route::get(
                'projects/{project}/assignments',
                [ProjectAssignmentController::class, 'index']
            )->name('projects.assignments.index');

            Route::post(
                'projects/{project}/assignments',
                [ProjectAssignmentController::class, 'store']
            )->name('projects.assignments.store');

            Route::delete(
                'projects/{project}/assignments/{admin}',
                [ProjectAssignmentController::class, 'destroy']
            )->name('projects.assignments.destroy');

            // Beneficiaries
            Route::patch(
                'beneficiaries/{beneficiary}/status',
                [BeneficiaryController::class, 'updateStatus']
            )->name('beneficiaries.status');

            Route::resource(
                'beneficiaries',
                BeneficiaryController::class
            )->only([
                'index',
                'create',
                'store',
                'show',
                'edit',
                'update',
            ]);

            // Family Members
            Route::resource(
                'beneficiaries.family-members',
                FamilyMemberController::class
            )->parameters([
                'family-members' => 'familyMember',
            ])->only([
                'index',
                'create',
                'store',
                'edit',
                'update',
                'destroy',
            ]);

            // Beneficiary Documents
            Route::get(
                'beneficiaries/{beneficiary}/documents/{document}/download',
                [BeneficiaryDocumentController::class, 'download']
            )->name('beneficiaries.documents.download');

            Route::resource(
                'beneficiaries.documents',
                BeneficiaryDocumentController::class
            )->only([
                'index',
                'create',
                'store',
                'edit',
                'update',
                'destroy',
            ]);

            // Aid Requests
            Route::patch(
                'aid-requests/{aidRequest}/approve',
                [AidRequestController::class, 'approve']
            )->name('aid-requests.approve');

            Route::patch(
                'aid-requests/{aidRequest}/reject',
                [AidRequestController::class, 'reject']
            )->name('aid-requests.reject');

            Route::resource(
                'aid-requests',
                AidRequestController::class
            )->parameters([
                'aid-requests' => 'aidRequest',
            ])->only([
                'index',
                'create',
                'store',
                'show',
                'edit',
                'update',
            ]);

            // Donors
            Route::patch(
                'donors/{donor}/status',
                [DonorController::class, 'updateStatus']
            )->name('donors.status');

            Route::resource(
                'donors',
                DonorController::class
            )->only([
                'index',
                'create',
                'store',
                'show',
                'edit',
                'update',
            ]);
            // Donations
Route::resource('donations', DonationController::class)
    ->only([
        'index',
        'create',
        'store',
        'show',
        'edit',
        'update',
    ]);
    // Warehouses
                        Route::patch(
                            'warehouses/{warehouse}/status',
                            [WarehouseController::class, 'updateStatus']
                        )->name('warehouses.status');

                        Route::resource(
                            'warehouses',
                            WarehouseController::class
                        )->only([
                            'index',
                            'create',
                            'store',
                            'show',
                            'edit',
                            'update',
                        ]);
    // Inventory Items
Route::patch(
    'inventory-items/{inventoryItem}/status',
    [InventoryItemController::class, 'updateStatus']
)->name('inventory-items.status');

Route::resource(
    'inventory-items',
    InventoryItemController::class
)->parameters([
    'inventory-items' => 'inventoryItem',
])->only([
    'index',
    'create',
    'store',
    'show',
    'edit',
    'update',
]);

// Warehouse Stocks
Route::get(
    'warehouse-stocks',
    [WarehouseStockController::class, 'index']
)->name('warehouse-stocks.index');

// Stock Movements
Route::resource(
    'stock-movements',
    StockMovementController::class
)->only([
    'index',
    'create',
    'store',
]);

// Aid Distributions
Route::resource(
    'distributions',
    DistributionController::class
)->only([
    'index',
    'create',
    'store',
    'show',
    'edit',
    'update',
]);

// Reports
Route::get('reports', [ReportController::class, 'index'])
    ->name('reports.index');

Route::get('reports/export', [ReportController::class, 'export'])
    ->name('reports.export');

Route::post(
    'beneficiaries/{beneficiary}/link-user',
    [BeneficiaryController::class, 'linkUser']
)->name('beneficiaries.link-user');
        });

});