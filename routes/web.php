<?php

use App\Http\Controllers\Admin\UserAccessController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\SsoCallbackController;
use App\Http\Controllers\Data\JoContractController;
use App\Http\Controllers\Data\JoContractItemController;
use App\Http\Controllers\Data\LpjContractController;
use App\Http\Controllers\Master\AreaController;
use App\Http\Controllers\Master\ContractController;
use App\Http\Controllers\Master\CustomerController;
use App\Http\Controllers\Master\InvoiceController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Data\JoOtherController;
use App\Http\Controllers\Data\JoTramperController;
use App\Http\Controllers\Data\KasbonContractController;
use App\Http\Controllers\Data\KasbonGenController;
use App\Http\Controllers\Data\KasbonOtherController;
use App\Http\Controllers\Data\KasbonTramperController;
use App\Http\Controllers\Data\LpjGenController;
use App\Http\Controllers\Data\LpjOtherController;
use App\Http\Controllers\Data\LpjTramperController;
use App\Http\Controllers\Data\MutasiPembayaranController;
use App\Http\Controllers\Data\MutasiPenerimaanController;
use App\Http\Controllers\Master\BranchController;
use App\Http\Controllers\Master\ChartOfAccountController;
use App\Http\Controllers\Master\CompanyProfileController;
use App\Http\Controllers\Master\CostTypeController;
use App\Http\Controllers\Master\DepartemenController;
use App\Http\Controllers\Master\OtherController;
use App\Http\Controllers\Master\ParentChartOfAccountController;
use App\Http\Controllers\Master\PortController;
use App\Http\Controllers\Master\ReleaseToController;
use App\Http\Controllers\Rekap\RekapPiutangContractController;
use App\Http\Controllers\Rekap\RekapPiutangTramperController;
use App\Http\Controllers\Rekap\RekapPiutangOtherController;
use App\Http\Controllers\Rekap\InvoicePembayaranContractController;
use App\Http\Controllers\Rekap\InvoicePembayaranTramperController;
use App\Http\Controllers\Rekap\InvoicePembayaranOtherController;
use App\Http\Controllers\Rekap\StatementOfAccountController;
use App\Http\Controllers\Master\PajakController;
use App\Http\Controllers\Master\VesselController;
use App\Http\Controllers\Master\PortEpdaTemplateController;
use App\Http\Controllers\Data\EpdaController;
use App\Http\Controllers\Master\EpdaFormulaTemplateController;
use App\Http\Controllers\ThemeController;
use App\Http\Controllers\Tracking\TrackingJoController;
use App\Http\Controllers\Settings\ActivityLogController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

// Login lokal, registrasi, dan reset password dinonaktifkan: aplikasi ini full SSO
Route::get('login', [LoginController::class, 'redirectToPortal'])->name('login');
Route::post('login', [LoginController::class, 'redirectToPortal']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Callback dari Portal SSO (Oremus SSO) — publik, tanpa middleware guest/auth,
// karena user belum tentu dalam kondisi login saat tiba di sini.
Route::get('sso/callback', [SsoCallbackController::class, 'callback'])->name('sso.callback');

Route::middleware('auth')->patch('/user/theme', [ThemeController::class, 'update'])
    ->name('user.theme.update');

Route::middleware(['auth'])->group(function () {

    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('/home/chart-data', [App\Http\Controllers\HomeController::class, 'chartData'])->name('home.chart-data');

    // ── Admin ─────────────────────────────────────────────────
    Route::prefix('admin')->middleware(['auth'])->group(function () {
        Route::resource('user', UserController::class);
        Route::get('user/api/select', [UserController::class, 'getForSelect'])->name('user.api.select');
        Route::get('user/api/statistics', [UserController::class, 'statistics'])->name('user.api.statistics');
        Route::get('user/{user}/access/edit', [UserAccessController::class, 'edit'])->name('user-access.edit');
        Route::put('user/{user}/access', [UserAccessController::class, 'update'])->name('user-access.update');
        Route::post('user/{user}/access/grant-full', [UserAccessController::class, 'grantFullAccess'])->name('user-access.grant-full');
        Route::delete('user/{user}/access/revoke-all', [UserAccessController::class, 'revokeAllAccess'])->name('user-access.revoke-all');
        Route::post('user/{user}/access/copy', [UserAccessController::class, 'copyAccess'])->name('user-access.copy');
    });

    // ── Master routes ─────────────────────────────────────────
    Route::prefix('master/customer')->name('customer.')->group(function () {
        Route::get('/export', [CustomerController::class, 'export'])->name('export');
        Route::get('/', [CustomerController::class, 'index'])->name('index');
        Route::get('/create', [CustomerController::class, 'create'])->name('create');
        Route::post('/', [CustomerController::class, 'store'])->name('store');
        Route::get('/{id}', [CustomerController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [CustomerController::class, 'edit'])->name('edit');
        Route::put('/{id}', [CustomerController::class, 'update'])->name('update');
        Route::delete('/{id}', [CustomerController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/restore', [CustomerController::class, 'restore'])->name('restore');
    });

    Route::prefix('master/contract')->name('contract.')->group(function () {
        Route::get('/export', [ContractController::class, 'export'])->name('export');
        Route::get('/', [ContractController::class, 'index'])->name('index');
        Route::get('/create', [ContractController::class, 'create'])->name('create');
        Route::post('/', [ContractController::class, 'store'])->name('store');
        Route::get('/{id}', [ContractController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [ContractController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ContractController::class, 'update'])->name('update');
        Route::delete('/{id}', [ContractController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('master/area')->name('area.')->group(function () {
        Route::get('/export', [AreaController::class, 'export'])->name('export');
        Route::get('/', [AreaController::class, 'index'])->name('index');
        Route::get('/create', [AreaController::class, 'create'])->name('create');
        Route::post('/', [AreaController::class, 'store'])->name('store');
        Route::get('/{id}', [AreaController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [AreaController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AreaController::class, 'update'])->name('update');
        Route::delete('/{id}', [AreaController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('master/item')->name('invoice.')->group(function () {
        Route::get('/export', [InvoiceController::class, 'export'])->name('export');
        Route::get('/', [InvoiceController::class, 'index'])->name('index');
        Route::get('/create', [InvoiceController::class, 'create'])->name('create');
        Route::post('/', [InvoiceController::class, 'store'])->name('store');
        Route::get('/{id}', [InvoiceController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [InvoiceController::class, 'edit'])->name('edit');
        Route::put('/{id}', [InvoiceController::class, 'update'])->name('update');
        Route::delete('/{id}', [InvoiceController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('master/vessel')->name('vessel.')->group(function () {
        Route::get('/', [VesselController::class, 'index'])->name('index');
        Route::get('/create', [VesselController::class, 'create'])->name('create');
        Route::post('/', [VesselController::class, 'store'])->name('store');
        Route::get('/{id}', [VesselController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [VesselController::class, 'edit'])->name('edit');
        Route::put('/{id}', [VesselController::class, 'update'])->name('update');
        Route::delete('/{id}', [VesselController::class, 'destroy'])->name('destroy');
        Route::get('/api/select', [VesselController::class, 'getForSelect'])->name('api.select');
        Route::get('/api/vessel-types', [VesselController::class, 'getVesselTypes'])->name('api.vessel-types');
        Route::get('/api/flags', [VesselController::class, 'getFlags'])->name('api.flags');
        Route::get('/api/statistics', [VesselController::class, 'statistics'])->name('api.statistics');
        Route::post('/api/bulk-delete', [VesselController::class, 'bulkDelete'])->name('api.bulk-delete');
    });

    Route::prefix('master/port')->name('port.')->group(function () {
        Route::get('/', [PortController::class, 'index'])->name('index');
        Route::get('/create', [PortController::class, 'create'])->name('create');
        Route::post('/', [PortController::class, 'store'])->name('store');
        Route::get('/{id}', [PortController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [PortController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PortController::class, 'update'])->name('update');
        Route::delete('/{id}', [PortController::class, 'destroy'])->name('destroy');
        Route::get('/api/select', [PortController::class, 'getForSelect'])->name('api.select');
        Route::get('/api/countries', [PortController::class, 'getCountries'])->name('api.countries');
        Route::get('/api/provinces', [PortController::class, 'getProvinces'])->name('api.provinces');
        Route::get('/api/statistics', [PortController::class, 'statistics'])->name('api.statistics');
        Route::post('/api/bulk-delete', [PortController::class, 'bulkDelete'])->name('api.bulk-delete');
    });


    // ── Master Port EPDA Template & Item ───────────────────────────
    Route::prefix('master/port-epda')->name('port-epda.')->group(function () {
        Route::get('/',                                     [PortEpdaTemplateController::class, 'index'])->name('index');
        Route::get('/create',                               [PortEpdaTemplateController::class, 'create'])->name('create');
        Route::post('/',                                    [PortEpdaTemplateController::class, 'store'])->name('store');
        Route::get('/invoice-options',                      [PortEpdaTemplateController::class, 'invoiceOptions'])->name('invoice-options');
        Route::get('/{id}',                                 [PortEpdaTemplateController::class, 'show'])->name('show');
        Route::get('/{id}/edit',                            [PortEpdaTemplateController::class, 'edit'])->name('edit');
        Route::put('/{id}',                                 [PortEpdaTemplateController::class, 'update'])->name('update');
        Route::delete('/{id}',                              [PortEpdaTemplateController::class, 'destroy'])->name('destroy');
        // Item routes (nested)
        Route::post('/{id}/items',                          [PortEpdaTemplateController::class, 'storeItem'])->name('items.store');
        Route::get('/{id}/items/{itemId}',                  [PortEpdaTemplateController::class, 'showItem'])->name('items.get');
        Route::put('/{id}/items/{itemId}',                  [PortEpdaTemplateController::class, 'updateItem'])->name('items.update');
        Route::delete('/{id}/items/{itemId}',               [PortEpdaTemplateController::class, 'destroyItem'])->name('items.destroy');
    });

    // ── Master Formula Template EPDA ───────────────────────────────
    Route::prefix('master/epda-formula')->name('epda-formula.')->group(function () {
        Route::get('/',           [EpdaFormulaTemplateController::class, 'index'])->name('index');
        Route::get('/create',     [EpdaFormulaTemplateController::class, 'create'])->name('create');
        Route::get('/options',    [EpdaFormulaTemplateController::class, 'options'])->name('options');
        Route::post('/',          [EpdaFormulaTemplateController::class, 'store'])->name('store');
        Route::get('/{id}/edit',  [EpdaFormulaTemplateController::class, 'edit'])->name('edit');
        Route::get('/{id}',       [EpdaFormulaTemplateController::class, 'show'])->name('show');
        Route::put('/{id}',       [EpdaFormulaTemplateController::class, 'update'])->name('update');
        Route::delete('/{id}',    [EpdaFormulaTemplateController::class, 'destroy'])->name('destroy');
    });

    // ── EPDA Transaction ───────────────────────────────────────
    Route::prefix('epda')->name('epda.')->group(function () {
        Route::get('/',                [EpdaController::class, 'index'])->name('index');
        Route::get('/create',          [EpdaController::class, 'create'])->name('create');
        Route::post('/variables',      [EpdaController::class, 'variables'])->name('variables');
        Route::post('/calculate',      [EpdaController::class, 'calculate'])->name('calculate');
        Route::post('/',               [EpdaController::class, 'store'])->name('store');
        Route::get('/{id}',            [EpdaController::class, 'show'])->name('show');
        Route::post('/{id}/finalize',  [EpdaController::class, 'finalize'])->name('finalize');
        Route::delete('/{id}',         [EpdaController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('master/other')->name('other.')->group(function () {
        Route::get('/', [OtherController::class, 'index'])->name('index');
        Route::get('/create', [OtherController::class, 'create'])->name('create');
        Route::post('/', [OtherController::class, 'store'])->name('store');
        Route::get('/{id}', [OtherController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [OtherController::class, 'edit'])->name('edit');
        Route::put('/{id}', [OtherController::class, 'update'])->name('update');
        Route::delete('/{id}', [OtherController::class, 'destroy'])->name('destroy');
        Route::get('/api/select', [OtherController::class, 'getForSelect'])->name('api.select');
        Route::get('/api/codes', [OtherController::class, 'getCodes'])->name('api.codes');
        Route::get('/api/statistics', [OtherController::class, 'statistics'])->name('api.statistics');
        Route::post('/api/bulk-delete', [OtherController::class, 'bulkDelete'])->name('api.bulk-delete');
    });

    Route::prefix('master/departemen')->name('departemen.')->group(function () {
        Route::get('/export', [DepartemenController::class, 'export'])->name('export');
        Route::get('/', [DepartemenController::class, 'index'])->name('index');
        Route::get('/create', [DepartemenController::class, 'create'])->name('create');
        Route::post('/', [DepartemenController::class, 'store'])->name('store');
        Route::get('/{id}', [DepartemenController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [DepartemenController::class, 'edit'])->name('edit');
        Route::put('/{id}', [DepartemenController::class, 'update'])->name('update');
        Route::delete('/{id}', [DepartemenController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/restore', [DepartemenController::class, 'restore'])->name('restore');
    });

    Route::prefix('master/branch')->name('branch.')->group(function () {
        Route::get('/export', [BranchController::class, 'export'])->name('export');
        Route::get('/', [BranchController::class, 'index'])->name('index');
        Route::get('/create', [BranchController::class, 'create'])->name('create');
        Route::post('/', [BranchController::class, 'store'])->name('store');
        Route::get('/{id}', [BranchController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [BranchController::class, 'edit'])->name('edit');
        Route::put('/{id}', [BranchController::class, 'update'])->name('update');
        Route::delete('/{id}', [BranchController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/restore', [BranchController::class, 'restore'])->name('restore');
    });

    Route::prefix('master/release_to')->name('release_to.')->group(function () {
        Route::get('/export', [ReleaseToController::class, 'export'])->name('export');
        Route::get('/', [ReleaseToController::class, 'index'])->name('index');
        Route::get('/create', [ReleaseToController::class, 'create'])->name('create');
        Route::post('/', [ReleaseToController::class, 'store'])->name('store');
        Route::get('/{id}', [ReleaseToController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [ReleaseToController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ReleaseToController::class, 'update'])->name('update');
        Route::delete('/{id}', [ReleaseToController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/restore', [ReleaseToController::class, 'restore'])->name('restore');
    });

    // Cost Type Routes
    Route::prefix('master/cost-type')->name('cost-type.')->group(function () {
        Route::get('/', [CostTypeController::class, 'index'])->name('index');
        Route::get('/create', [CostTypeController::class, 'create'])->name('create');
        Route::post('/', [CostTypeController::class, 'store'])->name('store');
        Route::get('/{id}', [CostTypeController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [CostTypeController::class, 'edit'])->name('edit');
        Route::put('/{id}', [CostTypeController::class, 'update'])->name('update');
        Route::delete('/{id}', [CostTypeController::class, 'destroy'])->name('destroy');

        // API endpoints
        Route::get('/cost-type-select', [CostTypeController::class, 'getForSelect'])->name('select');
        Route::delete('/cost-type-bulk', [CostTypeController::class, 'bulkDelete'])->name('bulk-delete');
    });

    Route::prefix('master/parent-coa')->name('parent-coa.')->group(function () {
        Route::get('/', [ParentChartOfAccountController::class, 'index'])->name('index');
        Route::get('/create', [ParentChartOfAccountController::class, 'create'])->name('create');
        Route::post('/', [ParentChartOfAccountController::class, 'store'])->name('store');
        Route::get('/{id}', [ParentChartOfAccountController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [ParentChartOfAccountController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ParentChartOfAccountController::class, 'update'])->name('update');
        Route::delete('/{id}', [ParentChartOfAccountController::class, 'destroy'])->name('destroy');

        // API endpoints
        Route::get('/parent-coa-select', [ParentChartOfAccountController::class, 'getForSelect'])->name('select');
        Route::delete('/parent-coa-bulk', [ParentChartOfAccountController::class, 'bulkDelete'])->name('bulk-delete');
    });

    // Chart of Account Routes
    Route::prefix('master/chart-of-account')->name('chart-of-account.')->group(function () {
        Route::get('/export', [ChartOfAccountController::class, 'export'])->name('export');
        Route::get('/', [ChartOfAccountController::class, 'index'])->name('index');
        Route::get('/create', [ChartOfAccountController::class, 'create'])->name('create');
        Route::post('/', [ChartOfAccountController::class, 'store'])->name('store');
        Route::get('/{id}', [ChartOfAccountController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [ChartOfAccountController::class, 'edit'])->name('edit');
        Route::put('/{id}', [ChartOfAccountController::class, 'update'])->name('update');
        Route::delete('/{id}', [ChartOfAccountController::class, 'destroy'])->name('destroy');

        // API endpoints
        Route::get('/chart-of-account-select', [ChartOfAccountController::class, 'getForSelect'])->name('select');
        Route::delete('/chart-of-account-bulk', [ChartOfAccountController::class, 'bulkDelete'])->name('bulk-delete');
    });

    // ── Data routes ───────────────────────────────────────────
    Route::prefix('data')->group(function () {

        //================= JO TRAMPER ROUTE GROUP =================//
        Route::post('jo-tramper/pajak/store', [JoTramperController::class, 'storePajak'])->name('jo-tramper.pajak.store');
        Route::delete('jo-tramper/pajak/destroy/{id}', [JoTramperController::class, 'destroyPajak'])->name('jo-tramper.pajak.destroy');
        Route::put('jo-tramper/pajak/update/{id}', [JoTramperController::class, 'updatePajak'])->name('jo-tramper.pajak.update');
        Route::post('jo-tramper/pajak/recalc/{joTramId}', [JoTramperController::class, 'recalcPajak'])->name('jo-tramper.pajak.recalc');
        Route::post('jo-tramper/items/update-kurs-all/{joTramId}', [JoTramperController::class, 'updateAllItemKurs'])->name('jo-tramper.items.update-kurs-all');
        Route::post('jo-other/pajak/store', [JoOtherController::class, 'storePajak'])->name('jo-other.pajak.store');
        Route::delete('jo-other/pajak/destroy/{id}', [JoOtherController::class, 'destroyPajak'])->name('jo-other.pajak.destroy');
        Route::put('jo-other/pajak/update/{id}', [JoOtherController::class, 'updatePajak'])->name('jo-other.pajak.update');
        Route::post('jo-other/pajak/recalc/{joOtherId}', [JoOtherController::class, 'recalcPajak'])->name('jo-other.pajak.recalc');
        Route::post('jo-other/items/update-kurs-all/{joOtherId}', [JoOtherController::class, 'updateAllItemKurs'])->name('jo-other.items.update-kurs-all');
        Route::get(
            'jo-tramper/item/check-relations/{id}',
            [JoTramperController::class, 'checkRelations']
        )->name('jo-tramper.item.check-relations');
        Route::post('jo-tramper/header/store', [JoTramperController::class, 'storeHeader'])
            ->name('jo-tramper.header.store');
        Route::post('jo-tramper/header/update/{id}', [JoTramperController::class, 'updateHeader'])
            ->name('jo-tramper.header.update');
        Route::get('jo-tramper/item/show/{id}', [JoTramperController::class, 'showItem'])
            ->name('jo-tramper.item.show');
        Route::post('jo-tramper/item/store', [JoTramperController::class, 'storeItem'])
            ->name('jo-tramper.item.store');
        Route::put('jo-tramper/item/update/{id}',        [JoTramperController::class, 'updateItem'])
            ->name('jo-tramper.item.update');
        Route::patch('jo-tramper/item/update-kurs/{id}', [JoTramperController::class, 'updateItemKurs'])
            ->name('jo-tramper.item.update-kurs');
        Route::get('jo-tramper/item/show/{id}',          [JoTramperController::class, 'showItem'])
            ->name('jo-tramper.item.show');
        Route::put('jo-tramper/item/update/{id}', [JoTramperController::class, 'updateItem'])
            ->name('jo-tramper.item.update');
        Route::delete('jo-tramper/item/destroy/{id}', [JoTramperController::class, 'destroyItem'])
            ->name('jo-tramper.item.destroy');
        Route::get('jo-tramper/{id}/items', [JoTramperController::class, 'getItems'])
            ->name('jo-tramper.items.get');
        Route::post('jo-tramper/save-all/{id}', [JoTramperController::class, 'saveAllChanges'])
            ->name('jo-tramper.save-all');
        Route::get('jo-tramper-select', [JoTramperController::class, 'getForSelect']);
        Route::post('jo-tramper-bulk-delete', [JoTramperController::class, 'bulkDelete']);
        Route::get('jo-tramper/{id}/export-pdf', [JoTramperController::class, 'exportPdf'])
            ->name('jo-tramper.export-pdf');
        Route::get('/jo-tramper/export', [JoTramperController::class, 'export'])
            ->name('jo-tramper.export');
        Route::resource('jo-tramper', JoTramperController::class);
        //================= END JO TRAMPER ROUTE GROUP =================//

        //================= JO OTHER ROUTE GROUP =================//
        Route::get(
            'jo-other/item/check-relations/{id}',
            [JoOtherController::class, 'checkRelations']
        )->name('jo-other.item.check-relations');
        Route::post('jo-other/header/store', [JoOtherController::class, 'storeHeader'])
            ->name('jo-other.header.store');
        Route::post('jo-other/header/update/{id}', [JoOtherController::class, 'updateHeader'])
            ->name('jo-other.header.update');
        Route::get('jo-other/item/show/{id}', [JoOtherController::class, 'showItem'])
            ->name('jo-other.item.show');
        Route::post('jo-other/item/store', [JoOtherController::class, 'storeItem'])
            ->name('jo-other.item.store');
        Route::put('jo-other/item/update/{id}', [JoOtherController::class, 'updateItem'])
            ->name('jo-other.item.update');
        Route::delete('jo-other/item/destroy/{id}', [JoOtherController::class, 'destroyItem'])
            ->name('jo-other.item.destroy');
        Route::get('jo-other/{id}/items', [JoOtherController::class, 'getItems'])
            ->name('jo-other.items.get');
        Route::post('jo-other/save-all/{id}', [JoOtherController::class, 'saveAllChanges'])
            ->name('jo-other.save-all');
        Route::get('jo-other/{id}/export-pdf', [JoOtherController::class, 'exportPdf'])
            ->name('jo-other.export-pdf');
        Route::get('/jo-other/export', [JoOtherController::class, 'export'])
            ->name('jo-other.export');
        Route::resource('jo-other', JoOtherController::class);
        Route::get('jo-other-select', [JoOtherController::class, 'getForSelect']);
        Route::post('jo-other-bulk-delete', [JoOtherController::class, 'bulkDelete']);
        //================= END JO OTHER ROUTE GROUP =================//

        //================= JO CONTRACT ROUTE GROUP =================//
        Route::get('/jo-contract/item/check-relations/{id}', [JoContractController::class, 'checkItemRelations'])
            ->name('jo-contract.item.check-relations');
        Route::get('/jo-contract/export', [JoContractController::class, 'export'])
            ->name('jo-contract.export');
        Route::get('jo-contract/item/check-relations/{id}', [JoContractController::class, 'checkItemRelations'])
            ->name('jo-contract.item.check-relations');
        Route::resource('jo-contract', JoContractController::class);
        Route::get('jo-contract/{id}/export-pdf', [JoContractController::class, 'exportPdf'])
            ->name('jo-contract.export-pdf');
        Route::resource('jo-contract-item', JoContractItemController::class);
        Route::post('jo-contract-item/{id}/restore', [JoContractItemController::class, 'restore']);
        Route::delete('jo-contract-item/{id}/force-delete', [JoContractItemController::class, 'forceDelete']);
        Route::post('jo-contract-item-bulk-delete', [JoContractItemController::class, 'bulkDelete']);
        Route::post('jo-contract-item-bulk-restore', [JoContractItemController::class, 'bulkRestore']);
        Route::post('jo-contract/items/sync-kurs/{id}', [JoContractController::class, 'syncItemsKurs'])
            ->name('jo-contract.sync-kurs');
        //================= END JO CONTRACT ROUTE GROUP =================//

    });

    // ── JO Contract realtime routes ───────────────────────────
    Route::middleware(['auth'])->prefix('jo-contract')->name('jo-contract.')->group(function () {
        Route::post('/header/store', [JoContractController::class, 'storeHeader'])->name('header.store');
        Route::post('/header/update/{id}', [JoContractController::class, 'updateHeader'])->name('header.update');
        Route::get('/item/show/{id}', [JoContractController::class, 'showItem'])->name('item.show');
        Route::post('/item/store', [JoContractController::class, 'storeItem'])->name('item.store');
        Route::put('/item/update/{id}', [JoContractController::class, 'updateItem'])->name('item.update');
        Route::delete('/item/destroy/{id}', [JoContractController::class, 'destroyItem'])->name('item.destroy');
        Route::patch('/item/update-kurs/{id}', [JoContractController::class, 'updateItemKurs'])->name('item.update-kurs');
        Route::get('/{id}/items', [JoContractController::class, 'getItems'])->name('items.get');
        Route::post('/save-all/{id}', [JoContractController::class, 'saveAllChanges'])->name('save-all');
        Route::get('/for-select', [JoContractController::class, 'getForSelect'])->name('for-select');
        Route::post('/bulk-delete', [JoContractController::class, 'bulkDelete'])->name('bulk-delete');
        // Pajak routes
        Route::post('/pajak/store', [JoContractController::class, 'storePajak'])->name('pajak.store');
        Route::get('/pajak/get/{id}', [JoContractController::class, 'getPajak'])->name('pajak.get');
        Route::put('/pajak/update/{id}', [JoContractController::class, 'updatePajak'])->name('pajak.update');
        Route::delete('/pajak/destroy/{id}', [JoContractController::class, 'destroyPajak'])->name('pajak.destroy');
        Route::post('/pajak/recalc/{joContId}', [JoContractController::class, 'recalcPajak'])->name('pajak.recalc');
    });

    //================= KASBON CONTRACT ROUTE GROUP =================//
    Route::get('/data/kasbon-contract/{id}/export-pdf', [KasbonContractController::class, 'exportPdf'])
        ->name('kasbon-contract.export-pdf');
    Route::get('/data/kasbon-contract/export', [KasbonContractController::class, 'export'])
        ->name('kasbon-contract.export');
    Route::patch('kasbon-contract/{id}/ca-release-status', [KasbonContractController::class, 'updateCaReleaseStatus'])->name('kasbon-contract.ca-release-status.update');
    // Di dalam grup kasbon-contract routes
    Route::get('kasbon-contract/item/check-conflict',  [KasbonContractController::class, 'checkItemConflict'])->name('kasbon-contract.item.check-conflict');
    Route::post('kasbon-contract/item/clear-conflict', [KasbonContractController::class, 'clearConflictItem'])->name('kasbon-contract.item.clear-conflict');
    Route::post('kasbon-contract/header/store', [KasbonContractController::class, 'storeHeader'])
        ->name('kasbon-contract.header.store');
    Route::post('kasbon-contract/header/update/{id}', [KasbonContractController::class, 'updateHeader'])
        ->name('kasbon-contract.header.update');
    Route::get('kasbon-contract/item/show/{id}', [KasbonContractController::class, 'showItem'])
        ->name('kasbon-contract.item.show');
    Route::post('kasbon-contract/item/store', [KasbonContractController::class, 'storeItem'])
        ->name('kasbon-contract.item.store');
    Route::post('/kasbon-contract/items/bulk-save/{id}', [KasbonContractController::class, 'bulkSaveItems'])
        ->name('kasbon-contract.items.bulk-save');
    Route::put('kasbon-contract/item/update/{id}', [KasbonContractController::class, 'updateItem'])
        ->name('kasbon-contract.item.update');
    Route::delete('kasbon-contract/item/destroy/{id}', [KasbonContractController::class, 'destroyItem'])
        ->name('kasbon-contract.item.destroy');
    Route::get('kasbon-contract/{id}/items', [KasbonContractController::class, 'getItems'])
        ->name('kasbon-contract.items.get');
    Route::get('kasbon-contract/jo-items', [KasbonContractController::class, 'getJoContractItems'])
        ->name('kasbon-contract.jo-items.get');
    Route::get('kasbon-contract/jo-pajak', [KasbonContractController::class, 'getJoPajakItems'])
        ->name('kasbon-contract.jo-pajak.get');
    Route::post('kasbon-contract/pajak/bulk-save', [KasbonContractController::class, 'bulkSavePajakItems'])
        ->name('kasbon-contract.pajak.bulk-save');
    Route::resource('kasbon-contract', KasbonContractController::class);
    Route::get('kasbon-contract-select', [KasbonContractController::class, 'getForSelect'])
        ->name('kasbon-contract.select');
    Route::post('kasbon-contract-bulk-delete', [KasbonContractController::class, 'bulkDelete'])
        ->name('kasbon-contract.bulk-delete');
    //================= END KASBON CONTRACT ROUTE GROUP =================//

    //================= KASBON TRAMPER ROUTE GROUP =================//
    Route::get('/data/kasbon-tramper/{id}/export-pdf', [KasbonTramperController::class, 'exportPdf'])
        ->name('kasbon-tramper.export-pdf');
    Route::get('/data/kasbon-tramper/export', [KasbonTramperController::class, 'export'])
        ->name('kasbon-tramper.export');
    Route::get('kasbon-tramper/item/check-conflict',  [KasbonTramperController::class, 'checkItemConflict'])->name('kasbon-tramper.item.check-conflict');
    Route::post('kasbon-tramper/item/clear-conflict', [KasbonTramperController::class, 'clearConflictItem'])->name('kasbon-tramper.item.clear-conflict');
    Route::post('kasbon-tramper/header/store', [KasbonTramperController::class, 'storeHeader'])
        ->name('kasbon-tramper.header.store');
    Route::post('kasbon-tramper/header/update/{id}', [KasbonTramperController::class, 'updateHeader'])
        ->name('kasbon-tramper.header.update');
    Route::get('kasbon-tramper/item/show/{id}', [KasbonTramperController::class, 'showItem'])
        ->name('kasbon-tramper.item.show');
    Route::post('kasbon-tramper/item/store', [KasbonTramperController::class, 'storeItem'])
        ->name('kasbon-tramper.item.store');
    Route::post('/kasbon-tramper/items/bulk-save/{id}', [KasbonTramperController::class, 'bulkSaveItems'])
        ->name('kasbon-tramper.items.bulk-save');
    Route::put('kasbon-tramper/item/update/{id}', [KasbonTramperController::class, 'updateItem'])
        ->name('kasbon-tramper.item.update');
    Route::delete('kasbon-tramper/item/destroy/{id}', [KasbonTramperController::class, 'destroyItem'])
        ->name('kasbon-tramper.item.destroy');
    Route::get('kasbon-tramper/{id}/items', [KasbonTramperController::class, 'getItems'])
        ->name('kasbon-tramper.items.get');
    Route::get('kasbon-tramper/jo-items', [KasbonTramperController::class, 'getJoTramperItems'])
        ->name('kasbon-tramper.jo-items.get');
    Route::get('kasbon-tramper/jo-pajak', [KasbonTramperController::class, 'getJoPajakItems'])
        ->name('kasbon-tramper.jo-pajak.get');
    Route::get('kasbon-tramper/item/check-conflict', [KasbonTramperController::class, 'checkItemConflict'])
        ->name('kasbon-tramper.item.check-conflict');
    Route::post('kasbon-tramper/item/clear-conflict', [KasbonTramperController::class, 'clearConflictItem'])
        ->name('kasbon-tramper.item.clear-conflict');
    Route::resource('kasbon-tramper', KasbonTramperController::class);
    Route::get('kasbon-tramper-select', [KasbonTramperController::class, 'getForSelect'])
        ->name('kasbon-tramper.select');
    Route::post('kasbon-tramper-bulk-delete', [KasbonTramperController::class, 'bulkDelete'])
        ->name('kasbon-tramper.bulk-delete');
    //================= END KASBON TRAMPER ROUTE GROUP =================//

    //================= KASBON OTHER ROUTE GROUP =================//
    Route::get('/data/kasbon-other/{id}/export-pdf', [KasbonOtherController::class, 'exportPdf'])
        ->name('kasbon-other.export-pdf');
    Route::get('/data/kasbon-other/export', [KasbonOtherController::class, 'export'])
        ->name('kasbon-other.export');
    Route::post('kasbon-other/header/store', [KasbonOtherController::class, 'storeHeader'])
        ->name('kasbon-other.header.store');
    Route::post('kasbon-other/header/update/{id}', [KasbonOtherController::class, 'updateHeader'])
        ->name('kasbon-other.header.update');
    Route::get('kasbon-other/item/show/{id}', [KasbonOtherController::class, 'showItem'])
        ->name('kasbon-other.item.show');
    Route::post('kasbon-other/item/store', [KasbonOtherController::class, 'storeItem'])
        ->name('kasbon-other.item.store');
    Route::post('/kasbon-other/items/bulk-save/{id}', [KasbonOtherController::class, 'bulkSaveItems'])
        ->name('kasbon-other.items.bulk-save');
    Route::put('kasbon-other/item/update/{id}', [KasbonOtherController::class, 'updateItem'])
        ->name('kasbon-other.item.update');
    Route::delete('kasbon-other/item/destroy/{id}', [KasbonOtherController::class, 'destroyItem'])
        ->name('kasbon-other.item.destroy');
    Route::get('kasbon-other/{id}/items', [KasbonOtherController::class, 'getItems'])
        ->name('kasbon-other.items.get');
    Route::get('kasbon-other/jo-items', [KasbonOtherController::class, 'getJoOtherItems'])
        ->name('kasbon-other.jo-items.get');
    Route::get('kasbon-other/item/check-conflict', [KasbonOtherController::class, 'checkItemConflict'])
        ->name('kasbon-other.item.check-conflict');
    Route::post('kasbon-other/item/clear-conflict', [KasbonOtherController::class, 'clearConflictItem'])
        ->name('kasbon-other.item.clear-conflict');
    Route::resource('kasbon-other', KasbonOtherController::class);
    Route::get('kasbon-other-select', [KasbonOtherController::class, 'getForSelect'])
        ->name('kasbon-other.select');
    Route::post('kasbon-other-bulk-delete', [KasbonOtherController::class, 'bulkDelete'])
        ->name('kasbon-other.bulk-delete');
    //================= END KASBON OTHER ROUTE GROUP =================//

    //================= KASBON GENERAL ROUTE GROUP =================//
    Route::delete('kasbon-gen/item/destroy-from-lpj/{id}', [KasbonGenController::class, 'destroyItemFromLpj'])
        ->name('kasbon-gen.item.destroy-from-lpj');

    Route::post('kasbon-gen/items/bulk-destroy', [KasbonGenController::class, 'bulkDestroyItems'])
        ->name('kasbon-gen.items.bulk-destroy');
    Route::get('/data/kasbon-gen/{id}/export-pdf', [KasbonGenController::class, 'exportPdf'])
        ->name('kasbon-gen.export-pdf');
    Route::get('/data/kasbon-gen/export', [KasbonGenController::class, 'export'])
        ->name('kasbon-gen.export');
    Route::post('kasbon-gen/header/store', [KasbonGenController::class, 'storeHeader'])
        ->name('kasbon-gen.header.store');
    Route::post('kasbon-gen/header/update/{id}', [KasbonGenController::class, 'updateHeader'])
        ->name('kasbon-gen.header.update');
    Route::get('kasbon-gen/item/show/{id}', [KasbonGenController::class, 'showItem'])
        ->name('kasbon-gen.item.show');
    Route::post('kasbon-gen/item/store', [KasbonGenController::class, 'storeItem'])
        ->name('kasbon-gen.item.store');
    Route::put('kasbon-gen/item/update/{id}', [KasbonGenController::class, 'updateItem'])
        ->name('kasbon-gen.item.update');
    Route::delete('kasbon-gen/item/destroy/{id}', [KasbonGenController::class, 'destroyItem'])
        ->name('kasbon-gen.item.destroy');
    Route::get('kasbon-gen/{id}/items', [KasbonGenController::class, 'getItems'])
        ->name('kasbon-gen.items.get');
    Route::post('kasbon-gen/pajak/store', [KasbonGenController::class, 'storePajak'])
        ->name('kasbon-gen.pajak.store');
    Route::put('kasbon-gen/pajak/update/{id}', [KasbonGenController::class, 'updatePajak'])
        ->name('kasbon-gen.pajak.update');
    Route::delete('kasbon-gen/pajak/destroy/{id}', [KasbonGenController::class, 'destroyPajak'])
        ->name('kasbon-gen.pajak.destroy');
    Route::resource('kasbon-gen', KasbonGenController::class);
    Route::get('kasbon-gen-select', [KasbonGenController::class, 'getForSelect'])
        ->name('kasbon-gen.select');
    Route::post('kasbon-gen-bulk-delete', [KasbonGenController::class, 'bulkDelete'])
        ->name('kasbon-gen.bulk-delete');
    //================= END KASBON GENERAL ROUTE GROUP =================//

    //================= LPJ CONTRACT ROUTE GROUP =================//
    Route::delete('/lpj-contract/kasbon-item/{kasbonContItemId}/orphan', [LpjContractController::class, 'destroyOrphanedKasbonItem'])
        ->name('lpj-contract.kasbon-item.destroy-orphan');
    Route::get('lpj-contract/{id}/export-pdf', [LpjContractController::class, 'exportPdf'])
        ->name('lpj-contract.export-pdf');
    Route::get('lpj-contract/{id}/refresh-kasbons', [LpjContractController::class, 'refreshKasbons'])
        ->name('lpj-contract.refresh-kasbons');
    Route::post('lpj-contract/{id}/add-kasbons',    [LpjContractController::class, 'addKasbons'])
        ->name('lpj-contract.add-kasbons');
    Route::post('lpj-contract/header/store', [LpjContractController::class, 'storeHeader'])
        ->name('lpj-contract.header.store');
    Route::post('lpj-contract/header/update/{id}', [LpjContractController::class, 'updateHeader'])
        ->name('lpj-contract.header.update');
    Route::post('lpj-contract/{id}/items/bulk-save', [LpjContractController::class, 'bulkSaveItems'])
        ->name('lpj-contract.items.bulk-save');
    Route::post('lpj-contract/{id}/item/store-new', [LpjContractController::class, 'storeNewItem'])
        ->name('lpj-contract.item.store-new');
    Route::get('lpj-contract/api/kasbons-by-jo', [LpjContractController::class, 'getKasbonsByJo'])
        ->name('lpj-contract.kasbons-by-jo');
    Route::get('lpj-contract/api/jo-kurs', [LpjContractController::class, 'getJoKurs'])
        ->name('lpj-contract.jo-kurs');
    Route::get('lpj-contract/export', [LpjContractController::class, 'export'])
        ->name('lpj-contract.export');
    Route::resource('lpj-contract', LpjContractController::class)
        ->only(['index', 'create', 'show', 'edit', 'destroy']);
    //================= END LPJ CONTRACT ROUTE GROUP =================//

    //================= LPJ TRAMPER ROUTE GROUP =================//
    Route::get('lpj-tramper/{id}/export-pdf', [LpjTramperController::class, 'exportPdf'])
        ->name('lpj-tramper.export-pdf');
    Route::get('lpj-tramper/{id}/refresh-kasbons', [LpjTramperController::class, 'refreshKasbons'])
        ->name('lpj-tramper.refresh-kasbons');
    Route::post('lpj-tramper/{id}/add-kasbons', [LpjTramperController::class, 'addKasbons'])
        ->name('lpj-tramper.add-kasbons');
    Route::post('lpj-tramper/header/store', [LpjTramperController::class, 'storeHeader'])
        ->name('lpj-tramper.header.store');
    Route::post('lpj-tramper/header/update/{id}', [LpjTramperController::class, 'updateHeader'])
        ->name('lpj-tramper.header.update');
    Route::post('lpj-tramper/{id}/items/bulk-save', [LpjTramperController::class, 'bulkSaveItems'])
        ->name('lpj-tramper.items.bulk-save');
    Route::post('lpj-tramper/{id}/item/store-new', [LpjTramperController::class, 'storeNewItem'])
        ->name('lpj-tramper.item.store-new');
    Route::get('lpj-tramper/api/kasbons-by-jo', [LpjTramperController::class, 'getKasbonsByJo'])
        ->name('lpj-tramper.kasbons-by-jo');
    Route::get('lpj-tramper/api/jo-kurs', [LpjTramperController::class, 'getJoKurs'])
        ->name('lpj-tramper.jo-kurs');
    Route::get('lpj-tramper/export', [LpjTramperController::class, 'export'])
        ->name('lpj-tramper.export');
    Route::resource('lpj-tramper', LpjTramperController::class)
        ->only(['index', 'create', 'show', 'edit', 'destroy']);
    //================= END LPJ TRAMPER ROUTE GROUP =================//


    //================= LPJ OTHER ROUTE GROUP =================//
    Route::get('lpj-other/{id}/export-pdf',      [LpjOtherController::class, 'exportPdf'])
        ->name('lpj-other.export-pdf');
    Route::get('lpj-other/{id}/refresh-kasbons', [LpjOtherController::class, 'refreshKasbons'])
        ->name('lpj-other.refresh-kasbons');
    Route::post('lpj-other/{id}/add-kasbons',    [LpjOtherController::class, 'addKasbons'])
        ->name('lpj-other.add-kasbons');
    Route::post('lpj-other/header/store',        [LpjOtherController::class, 'storeHeader'])
        ->name('lpj-other.header.store');
    Route::post('lpj-other/header/update/{id}',  [LpjOtherController::class, 'updateHeader'])
        ->name('lpj-other.header.update');
    Route::post('lpj-other/{id}/items/bulk-save', [LpjOtherController::class, 'bulkSaveItems'])
        ->name('lpj-other.items.bulk-save');
    Route::post('lpj-other/{id}/item/store-new', [LpjOtherController::class, 'storeNewItem'])
        ->name('lpj-other.item.store-new');
    Route::get('lpj-other/api/kasbons-by-jo',    [LpjOtherController::class, 'getKasbonsByJo'])
        ->name('lpj-other.kasbons-by-jo');
    Route::get('lpj-other/api/jo-kurs',          [LpjOtherController::class, 'getJoKurs'])
        ->name('lpj-other.jo-kurs');
    Route::get('lpj-other/export', [LpjOtherController::class, 'export'])
        ->name('lpj-other.export');
    Route::resource('lpj-other', LpjOtherController::class)
        ->only(['index', 'create', 'show', 'edit', 'destroy']);
    //================= END LPJ OTHER ROUTE GROUP =================//

    // ================= LPJ GENERAL ROUTE GROUP =================
    // Tambahkan di dalam Route::middleware(['auth'])->group(function () { ... })

    Route::get('lpj-gen/{id}/export-pdf',       [LpjGenController::class, 'exportPdf'])
        ->name('lpj-gen.export-pdf');

    Route::get('lpj-gen/{id}/refresh-kasbons',  [LpjGenController::class, 'refreshKasbons'])
        ->name('lpj-gen.refresh-kasbons');

    Route::post('lpj-gen/{id}/add-kasbons',     [LpjGenController::class, 'addKasbons'])
        ->name('lpj-gen.add-kasbons');

    Route::post('lpj-gen/header/store',         [LpjGenController::class, 'storeHeader'])
        ->name('lpj-gen.header.store');

    Route::post('lpj-gen/header/update/{id}',   [LpjGenController::class, 'updateHeader'])
        ->name('lpj-gen.header.update');

    Route::post('lpj-gen/{id}/items/bulk-save', [LpjGenController::class, 'bulkSaveItems'])
        ->name('lpj-gen.items.bulk-save');

    Route::post('lpj-gen/{id}/item/store-new',  [LpjGenController::class, 'storeNewItem'])
        ->name('lpj-gen.item.store-new');

    Route::get('lpj-gen/api/kasbons',           [LpjGenController::class, 'getKasbons'])
        ->name('lpj-gen.kasbons');

    Route::get('lpj-gen/export', [LpjGenController::class, 'export'])
        ->name('lpj-gen.export');

    Route::resource('lpj-gen', LpjGenController::class)
        ->only(['index', 'create', 'show', 'edit', 'destroy']);

    // ================= END LPJ GENERAL ROUTE GROUP =================

    Route::prefix('data')->name('mutasi-pembayaran.')->middleware(['auth'])->group(function () {

        // ---- DROPDOWN OPTIONS (harus di atas route {id}) ----

        Route::get('mutasi-pembayaran/jo-options',      [MutasiPembayaranController::class, 'joOptions'])->name('jo.options');
        Route::get('mutasi-pembayaran/kasbon-options',  [MutasiPembayaranController::class, 'kasbonOptions'])->name('kasbon.options');
        Route::get('mutasi-pembayaran/kasbon-info',     [MutasiPembayaranController::class, 'kasbonInfo'])->name('kasbon.info');
        Route::get('/mutasi-pembayaran/jo-kasbon-summary', [MutasiPembayaranController::class, 'joKasbonSummary'])
            ->name('mutasi-pembayaran.jo-kasbon-summary');
        Route::get('mutasi-pembayaran/next-voucher-no', [MutasiPembayaranController::class, 'nextVoucherNo'])->name('next-voucher-no');

        // ---- VOUCHER (harus di atas route {id}) ----
        Route::get(
            'mutasi-pembayaran/voucher/{voucherId}/details',
            [MutasiPembayaranController::class, 'voucherDetails']
        )
            ->name('mutasi-pembayaran.voucher.details');

        Route::get(
            'mutasi-pembayaran/jo-kasbon-summary',
            [MutasiPembayaranController::class, 'joKasbonSummary']
        )
            ->name('mutasi-pembayaran.jo-kasbon-summary');
        Route::post('mutasi-pembayaran/voucher/store',        [MutasiPembayaranController::class, 'storeVoucher'])->name('voucher.store');
        Route::put('mutasi-pembayaran/voucher/update/{id}',  [MutasiPembayaranController::class, 'updateVoucher'])->name('voucher.update');
        Route::delete('mutasi-pembayaran/voucher/destroy/{id}', [MutasiPembayaranController::class, 'destroyVoucher'])->name('voucher.destroy');
        Route::get('mutasi-pembayaran/voucher/{id}/pdf', [MutasiPembayaranController::class, 'exportVoucherPdf'])->name('voucher.pdf');

        // ---- DETAIL (harus di atas route {id}) ----
        Route::post('mutasi-pembayaran/detail/store',          [MutasiPembayaranController::class, 'storeDetail'])->name('detail.store');
        Route::get('mutasi-pembayaran/detail/show/{id}',      [MutasiPembayaranController::class, 'showDetail'])->name('detail.show');
        Route::put('mutasi-pembayaran/detail/update/{id}',    [MutasiPembayaranController::class, 'updateDetail'])->name('detail.update');
        Route::delete('mutasi-pembayaran/detail/destroy/{id}',   [MutasiPembayaranController::class, 'destroyDetail'])->name('detail.destroy');

        // ---- HEADER UPDATE (harus di atas route {id}) ----
        Route::put('mutasi-pembayaran/header/update/{id}', [MutasiPembayaranController::class, 'update'])->name('header.update');

        // ---- CRUD Standard (parameterized routes paling bawah) ----
        Route::get('mutasi-pembayaran',          [MutasiPembayaranController::class, 'index'])->name('index');
        Route::get('mutasi-pembayaran/create',   [MutasiPembayaranController::class, 'create'])->name('create');
        Route::post('mutasi-pembayaran',          [MutasiPembayaranController::class, 'store'])->name('store');
        Route::get('mutasi-pembayaran/{id}/edit', [MutasiPembayaranController::class, 'edit'])->name('edit');
        Route::put('mutasi-pembayaran/{id}',     [MutasiPembayaranController::class, 'update'])->name('update');
        Route::delete('mutasi-pembayaran/{id}',     [MutasiPembayaranController::class, 'destroy'])->name('destroy');
        Route::get('mutasi-pembayaran/{id}/pdf',  [MutasiPembayaranController::class, 'exportMutasiPdf'])->name('pdf');
        Route::get('mutasi-pembayaran/{id}',     [MutasiPembayaranController::class, 'show'])->name('show');
    });

    Route::prefix('data')->name('mutasi-penerimaan.')->middleware(['auth'])->group(function () {

    // ---- DROPDOWN OPTIONS (harus di atas route {id}) ----
    Route::get('mutasi-penerimaan/jo-options',     [MutasiPenerimaanController::class, 'joOptions'])->name('jo.options');
    Route::get('mutasi-penerimaan/jo-info',        [MutasiPenerimaanController::class, 'joInfo'])->name('jo.info');
    Route::get('mutasi-penerimaan/kasbon-options', [MutasiPenerimaanController::class, 'kasbonOptions'])->name('kasbon.options');
    Route::get('mutasi-penerimaan/kasbon-info',    [MutasiPenerimaanController::class, 'kasbonInfo'])->name('kasbon.info');
    Route::get('mutasi-penerimaan/next-voucher-no',[MutasiPenerimaanController::class, 'nextVoucherNo'])->name('next-voucher-no');

    // ---- VOUCHER (harus di atas route {id}) ----
    Route::get(
        'mutasi-penerimaan/voucher/{voucherId}/details',
        [MutasiPenerimaanController::class, 'voucherDetails']
    )->name('voucher.details');

    Route::post('mutasi-penerimaan/voucher/store',           [MutasiPenerimaanController::class, 'storeVoucher'])->name('voucher.store');
    Route::put('mutasi-penerimaan/voucher/update/{id}',      [MutasiPenerimaanController::class, 'updateVoucher'])->name('voucher.update');
    Route::delete('mutasi-penerimaan/voucher/destroy/{id}',  [MutasiPenerimaanController::class, 'destroyVoucher'])->name('voucher.destroy');

    // ---- DETAIL (harus di atas route {id}) ----
    Route::post('mutasi-penerimaan/detail/store',           [MutasiPenerimaanController::class, 'storeDetail'])->name('detail.store');
    Route::get('mutasi-penerimaan/detail/show/{id}',        [MutasiPenerimaanController::class, 'showDetail'])->name('detail.show');
    Route::put('mutasi-penerimaan/detail/update/{id}',      [MutasiPenerimaanController::class, 'updateDetail'])->name('detail.update');
    Route::delete('mutasi-penerimaan/detail/destroy/{id}',  [MutasiPenerimaanController::class, 'destroyDetail'])->name('detail.destroy');

    // ---- HEADER UPDATE (harus di atas route {id}) ----
    Route::put('mutasi-penerimaan/header/update/{id}', [MutasiPenerimaanController::class, 'update'])->name('header.update');

    // ---- CRUD Standard (parameterized routes paling bawah) ----
    Route::get('mutasi-penerimaan',           [MutasiPenerimaanController::class, 'index'])->name('index');
    Route::get('mutasi-penerimaan/create',    [MutasiPenerimaanController::class, 'create'])->name('create');
    Route::post('mutasi-penerimaan',          [MutasiPenerimaanController::class, 'store'])->name('store');
    Route::get('mutasi-penerimaan/{id}/edit', [MutasiPenerimaanController::class, 'edit'])->name('edit');
    Route::put('mutasi-penerimaan/{id}',      [MutasiPenerimaanController::class, 'update'])->name('update');
    Route::delete('mutasi-penerimaan/{id}',   [MutasiPenerimaanController::class, 'destroy'])->name('destroy');
    Route::get('mutasi-penerimaan/{id}',      [MutasiPenerimaanController::class, 'show'])->name('show');

    });

    //================= MASTER PAJAK =================//
    // Company Profile
    Route::get('master/company-profile', [CompanyProfileController::class, 'edit'])->name('company-profile.edit');
    Route::put('master/company-profile', [CompanyProfileController::class, 'update'])->name('company-profile.update');

    Route::prefix('master/pajak')->name('pajak.')->group(function () {
        Route::get('/', [PajakController::class, 'index'])->name('index');
        Route::get('/create', [PajakController::class, 'create'])->name('create');
        Route::get('/api/select', [PajakController::class, 'getForSelect'])->name('select');
        Route::post('/', [PajakController::class, 'store'])->name('store');
        Route::delete('/', [PajakController::class, 'bulkDelete'])->name('bulk-delete');
        Route::get('/{id}', [PajakController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [PajakController::class, 'edit'])->name('edit');
        Route::put('/{id}', [PajakController::class, 'update'])->name('update');
        Route::delete('/{id}', [PajakController::class, 'destroy'])->name('destroy');
    });
    //================= END MASTER PAJAK =================//

    //================= REKAP PIUTANG CUSTOMER =================//
    Route::prefix('rekap')->group(function () {
        Route::get('piutang-contract', [RekapPiutangContractController::class, 'index'])->name('rekap-piutang-contract.index');
        Route::get('piutang-tramper',  [RekapPiutangTramperController::class,  'index'])->name('rekap-piutang-tramper.index');
        Route::get('piutang-other',    [RekapPiutangOtherController::class,    'index'])->name('rekap-piutang-other.index');
        Route::get('proforma-invoice-contract/create/{id_jo_cont}', [InvoicePembayaranContractController::class, 'create'])->name('proforma-invoice-contract.create');
        Route::post('proforma-invoice-contract', [InvoicePembayaranContractController::class, 'store'])->name('proforma-invoice-contract.store');

        // Invoice Contract List (full CRUD)
        Route::prefix('invoice-contract')->name('invoice-contract.')->group(function () {
            Route::get('/',           [InvoicePembayaranContractController::class, 'index'])->name('index');
            Route::get('/create',     [InvoicePembayaranContractController::class, 'create'])->name('create');
            Route::post('/',          [InvoicePembayaranContractController::class, 'store'])->name('store');
            Route::get('/jo-info',           [InvoicePembayaranContractController::class, 'getJoInfoCreate'])->name('jo.info.create');
            Route::get('/{id}',      [InvoicePembayaranContractController::class, 'show'])->name('show');
            Route::get('/{id}/edit',  [InvoicePembayaranContractController::class, 'edit'])->name('edit');
            Route::put('/{id}',       [InvoicePembayaranContractController::class, 'update'])->name('update');
            Route::delete('/{id}',    [InvoicePembayaranContractController::class, 'destroy'])->name('destroy');
            Route::post('/{id}/header',      [InvoicePembayaranContractController::class, 'updateHeader'])->name('header.update');
            Route::post('/{id}/items/bulk',  [InvoicePembayaranContractController::class, 'bulkSaveItems'])->name('items.bulk-save');
            Route::get('/{id}/jo-info',      [InvoicePembayaranContractController::class, 'getJoInfo'])->name('jo.info');
            Route::post('/{id}/change-jo',   [InvoicePembayaranContractController::class, 'changeJo'])->name('jo.change');
            Route::post('/{id}/sync-items',   [InvoicePembayaranContractController::class, 'syncItems'])->name('items.sync');
            Route::get('/{id}/export-vda',     [InvoicePembayaranContractController::class, 'exportVda'])->name('export.vda');
            Route::get('/{id}/export-invoice',       [InvoicePembayaranContractController::class, 'exportInvoice'])->name('export.invoice');
            Route::get('/{id}/export-reimbursement', [InvoicePembayaranContractController::class, 'exportReimbursement'])->name('export.reimbursement');
            Route::get('/{id}/export-kwitansi',         [InvoicePembayaranContractController::class, 'exportKwitansi'])->name('export.kwitansi');
            Route::get('/{id}/export-all',           [InvoicePembayaranContractController::class, 'exportAll'])->name('export.all');
        });

        Route::prefix('invoice-tramper')->name('invoice-tramper.')->group(function () {
            Route::get('/',           [InvoicePembayaranTramperController::class, 'index'])->name('index');
            Route::get('/create',     [InvoicePembayaranTramperController::class, 'create'])->name('create');
            Route::post('/',          [InvoicePembayaranTramperController::class, 'store'])->name('store');
            Route::get('/jo-info',           [InvoicePembayaranTramperController::class, 'getJoInfoCreate'])->name('jo.info.create');
            Route::get('/{id}',      [InvoicePembayaranTramperController::class, 'show'])->name('show');
            Route::get('/{id}/edit',  [InvoicePembayaranTramperController::class, 'edit'])->name('edit');
            Route::put('/{id}',       [InvoicePembayaranTramperController::class, 'update'])->name('update');
            Route::delete('/{id}',    [InvoicePembayaranTramperController::class, 'destroy'])->name('destroy');
            Route::post('/{id}/header',      [InvoicePembayaranTramperController::class, 'updateHeader'])->name('header.update');
            Route::post('/{id}/items/bulk',  [InvoicePembayaranTramperController::class, 'bulkSaveItems'])->name('items.bulk-save');
            Route::get('/{id}/jo-info',      [InvoicePembayaranTramperController::class, 'getJoInfo'])->name('jo.info');
            Route::post('/{id}/change-jo',   [InvoicePembayaranTramperController::class, 'changeJo'])->name('jo.change');
            Route::post('/{id}/sync-items',   [InvoicePembayaranTramperController::class, 'syncItems'])->name('items.sync');
            Route::get('/{id}/export-vda',          [InvoicePembayaranTramperController::class, 'exportVda'])->name('export.vda');
            Route::get('/{id}/export-invoice',      [InvoicePembayaranTramperController::class, 'exportInvoice'])->name('export.invoice');
            Route::get('/{id}/export-reimbursement',[InvoicePembayaranTramperController::class, 'exportReimbursement'])->name('export.reimbursement');
            Route::get('/{id}/export-kwitansi',     [InvoicePembayaranTramperController::class, 'exportKwitansi'])->name('export.kwitansi');
            Route::get('/{id}/export-all',          [InvoicePembayaranTramperController::class, 'exportAll'])->name('export.all');
        });

        Route::prefix('invoice-other')->name('invoice-other.')->group(function () {
            Route::get('/',           [InvoicePembayaranOtherController::class, 'index'])->name('index');
            Route::get('/create',     [InvoicePembayaranOtherController::class, 'create'])->name('create');
            Route::post('/',          [InvoicePembayaranOtherController::class, 'store'])->name('store');
            Route::get('/jo-info',           [InvoicePembayaranOtherController::class, 'getJoInfoCreate'])->name('jo.info.create');
            Route::get('/{id}',      [InvoicePembayaranOtherController::class, 'show'])->name('show');
            Route::get('/{id}/edit',  [InvoicePembayaranOtherController::class, 'edit'])->name('edit');
            Route::put('/{id}',       [InvoicePembayaranOtherController::class, 'update'])->name('update');
            Route::delete('/{id}',    [InvoicePembayaranOtherController::class, 'destroy'])->name('destroy');
            Route::post('/{id}/header',      [InvoicePembayaranOtherController::class, 'updateHeader'])->name('header.update');
            Route::post('/{id}/items/bulk',  [InvoicePembayaranOtherController::class, 'bulkSaveItems'])->name('items.bulk-save');
            Route::get('/{id}/jo-info',      [InvoicePembayaranOtherController::class, 'getJoInfo'])->name('jo.info');
            Route::post('/{id}/change-jo',   [InvoicePembayaranOtherController::class, 'changeJo'])->name('jo.change');
            Route::get('/{id}/export-vda',          [InvoicePembayaranOtherController::class, 'exportVda'])->name('export.vda');
            Route::get('/{id}/export-invoice',      [InvoicePembayaranOtherController::class, 'exportInvoice'])->name('export.invoice');
            Route::get('/{id}/export-reimbursement',[InvoicePembayaranOtherController::class, 'exportReimbursement'])->name('export.reimbursement');
            Route::get('/{id}/export-kwitansi',     [InvoicePembayaranOtherController::class, 'exportKwitansi'])->name('export.kwitansi');
            Route::get('/{id}/export-all',          [InvoicePembayaranOtherController::class, 'exportAll'])->name('export.all');
        });
    });
    //================= STATEMENT OF ACCOUNT =================//
    Route::prefix('statement-of-account')->name('soa.')->group(function () {
        Route::get('/',      [StatementOfAccountController::class, 'index'])->name('index');
        Route::get('/{id}',      [StatementOfAccountController::class, 'show'])->name('show');
            Route::get('/{id}/pdf', [StatementOfAccountController::class, 'exportPdf'])->name('pdf');
    });
    //================= END STATEMENT OF ACCOUNT =================//

    //================= END REKAP PIUTANG CUSTOMER =================//

    //================= TRACKING ROUTES =================//
    Route::prefix("tracking")->name("tracking-")->group(function () {
        Route::get("jo",         [\App\Http\Controllers\Tracking\TrackingJoController::class, "index"])->name("jo.index");
        Route::get("jo/data",    [\App\Http\Controllers\Tracking\TrackingJoController::class, "getData"])->name("jo.data");
        Route::get("jo/jo-list", [\App\Http\Controllers\Tracking\TrackingJoController::class, "getJoList"])->name("jo.jo-list");
    });
    //================= END TRACKING ROUTES =================//


    //================= SETTINGS ROUTES =================//
    Route::prefix('settings')->middleware(['auth'])->group(function () {
        // Activity Log
        Route::get('activity-log', [ActivityLogController::class, 'index'])->name('activity-log.index');
        Route::get('activity-log/{activityLog}', [ActivityLogController::class, 'show'])->name('activity-log.show');
        Route::delete('activity-log/{activityLog}', [ActivityLogController::class, 'destroy'])->name('activity-log.destroy');
        Route::delete('activity-log', [ActivityLogController::class, 'destroyAll'])->name('activity-log.destroy-all');
    });
    //================= END SETTINGS ROUTES =================//
    //================= TRIAL BALANCE =================//
    Route::prefix('trial-balance')->name('trial-balance.')->group(function () {
        Route::get('/',       [App\Http\Controllers\Finance\TrialBalanceController::class, 'index'])->name('index');
        Route::get('/export', [App\Http\Controllers\Finance\TrialBalanceController::class, 'export'])->name('export');
        Route::get('/{coaId}',  [App\Http\Controllers\Finance\TrialBalanceController::class, 'show'])->name('show');
        Route::post('/sync',  [App\Http\Controllers\Finance\TrialBalanceController::class, 'syncBalance'])->name('sync');
    });
    //================= END TRIAL BALANCE =================//



});

