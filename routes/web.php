<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductImportController;
use App\Http\Controllers\ConformityDetailsController;
use App\Models\DefaultEntry;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\DefaultEntryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\AnomalyController;
use App\Http\Controllers\FabOrderController;
use App\Http\Controllers\Role;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\ChaineController;
use App\Http\Controllers\QualityController;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\FabricationController;
use App\Http\Controllers\UnifiedRebutController;
use App\Http\Controllers\PlanningController;
use App\Http\Controllers\OfplanningController;
use App\Http\Controllers\SerigraphieController;
use App\Models\SerigraphieDeclaration;
use App\Http\Controllers\ComponentChangeController;
use App\Http\Controllers\ProformaController;
use App\Http\Controllers\PackingListController;
use App\Http\Controllers\PackingProgressionController;
use App\Http\Controllers\PackingReceptionController;
use App\Http\Controllers\PackingLogistiqueController;
use App\Http\Controllers\ProductionSheetController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\LaquageController;
use App\Http\Controllers\DeclarationLaquageController;
use App\Http\Controllers\RebutLaquageController;
use App\Http\Controllers\TransfertFabricationController;
use App\Http\Controllers\BackupController;
use App\Http\Controllers\RebutHorsProdController;


Route::get('/', function () {
    return Auth::check() ? redirect('/home') : redirect('/login');
    });
Route::middleware(['auth'])->group(function () {
    //Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/pir', [HomeController::class, 'pir'])->name('pir');
    Route::get('/home', [FabOrderController::class, 'fabChain'])->name('fab_chain.index');
});
Auth::routes();
//Route::get('/{page}', [AdminController::class, 'index']);
Route::middleware(['auth'])->group(function () {
    //Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/home', [FabOrderController::class, 'fabChain'])->name('fab_chain.index');
    Route::get('/fabricationn', [HomeController::class, 'fabricationn'])->name('fabricationn');
    //Route::get('/{page}', [AdminController::class, 'index']);
    //user Routes
    Route::get('/list-users', [UserController::class, 'listUsers'])->name('list-users');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    //roles routes
    Route::get('/roles', [RoleController::class, 'ListRoles'])->name('roles');
    Route::post('/roles-create', [RoleController::class, 'store'])->name('roles.store');
    Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit');
    Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update');
    // chaine Routes
    Route::get('/chaine-management', [ChaineController::class, 'index'])->name('chaine.index');
    Route::post('/chaine-management', [ChaineController::class, 'store'])->name('chaine.store');
    Route::put('/chaine-management/{chaine}', [ChaineController::class, 'update'])->name('chaine.update');
    Route::delete('/chaine-management/{chaine}', [ChaineController::class, 'destroy'])->name('chaine.destroy');
    // Products Route
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    // Comformity details
    Route::get('/fetch-conformity-details', [ConformityDetailsController::class, 'fetchConformityDetails'])->name('fetch-conformity-details');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
    // Anomalies Route
    Route::get('/anomalies', [AnomalyController::class, 'index'])->name('anomalies.index');
    Route::post('/anomalies/', [AnomalyController::class, 'store'])->name('anomalies.store');
    Route::put('/anomalies/{anomaly}', [AnomalyController::class, 'update'])->name('anomalies.update');
    Route::delete('/anomalies/{anomaly}', [AnomalyController::class, 'destroy'])->name('anomalies.destroy');
        // Data route for fab_orders (using different path to avoid conflicts)
    Route::get('/api/fab-orders-data', [FabOrderController::class, 'getData'])->name('fab_orders.data')->middleware(['auth', 'role:Administrateur,"Chef de Chaine"']);

    // Ordre de fabrication route - admin
    Route::middleware(['auth', 'role:Administrateur,"Chef de Chaine"'])->group(function () {
        Route::resource('fab_orders', FabOrderController::class);
        Route::post('/fab_orders/{fabOrder}/update-field', [FabOrderController::class, 'updateField'])->name('fab_orders.updateField');
        Route::get('/fab_chain', [FabOrderController::class, 'fabChain'])->name('fab_chain.index');
        Route::get('/data-import', [ProductImportController::class, 'showImportForm'])->name('data_import.index');
        Route::post('/import-products', [ProductImportController::class, 'import'])->name('products.import');
    });
    Route::get('/fab_chain', [FabOrderController::class, 'fabChain'])->name('fab_chain.index');
    // Ordre de fabrication route - Chaine
    Route::get('/get-product-components/{productId}', [ProductController::class, 'getProductComponents']);
    Route::get('/fab_chain/{fabOrder}/edit', [FabOrderController::class, 'editFabChain'])->name('fab_chain.edit');
    Route::put('/fab_chain/{fabOrder}', [FabOrderController::class, 'updateFabChain'])->name('fab_chain.update');
    Route::get('/fabrication/history/{OFID}', [FabricationController::class, 'getHistory'])
        ->where('OFID', '.*');
    Route::get('/fabrication/history', [FabricationController::class, 'history'])->name('fabrication.history');
       Route::get('/fabrication/report', [FabricationController::class, 'report'])->name('fabrication.report');
    Route::get('/fabrication/data', [FabricationController::class, 'getFabricationData'])->name('fabrication.data');
    Route::delete('/fabrication/delete/{id}', [FabricationController::class, 'deleteById'])->name('fabrication.deleteById');

    Route::put('/fabrication/update', [FabricationController::class, 'update'])->name('fabrication.update');
    Route::post('/faborder/update-status/{OFID}', [FabOrderController::class, 'updateStatus'])->name('faborder.updateStatus');
    Route::get('/Suiver-fabrication', [App\Http\Controllers\FabricationController::class, 'index'])->name('suiver-fabrication');

    Route::get('/api/fab-orders-clients', [FabOrderController::class, 'getClients'])->name('fab_orders.clients')->middleware(['auth', 'role:Administrateur,"Chef de Chaine"']);


    // Quality  routes
    Route::get('/quality/fetch-all-default-entries', [ConformityDetailsController::class, 'fetchAllDefaultEntries'])->name('quality.fetch-all-default-entries');
    Route::resource('quality', QualityController::class);
    Route::post('/quality/storeOrUpdate', [QualityController::class, 'storeOrUpdate'])->name('quality.storeOrUpdate');
    Route::get('/quality-data', [QualityController::class, 'getQualityData'])->name('quality.data');
    Route::get('/quality/create/{OFID}/{fk_OFID}/{ref_id}', [QualityController::class, 'create'])
        ->where('OFID', '.*')
        ->name('quality.create-details');
    Route::post('/quality/store-details', [QualityController::class, 'storeDetails'])->name('quality.store-details');
    Route::get('/default-entries/{anomalie}', function ($anomalie) {
        return response()->json(DefaultEntry::where('anoid', $anomalie)->get());
    });
    // default entries routes
    Route::get('/default-entries/create/{Anoid}', [DefaultEntryController::class, 'create'])->name('default_entries.create'); // GET route
    Route::post('/default-entries/store/{Anoid}', [DefaultEntryController::class, 'store'])->name('default_entries.store'); // ✅ POST route
    Route::get('/default-entries/get/{AnoID}', [DefaultEntryController::class, 'getByAnomaly']);
    Route::put('/default-entries/update/{id}', [DefaultEntryController::class, 'update']);
    Route::get('/get-components', [ConformityDetailsController::class, 'getComponents'])->name('get.components');

    Route::put('/default-entries/update/{id}', [DefaultEntryController::class, 'update'])->name('default_entries.update');


    // Bom Route
    Route::get('/products/bom', [ProductController::class, 'getBOM'])->name('products.bom');
// conformity routes
    //Route::post('/conformity/store/{qualityId}', [ConformityDetailsController::class, 'store'])->name('conformity.store');
    Route::get('/conformity/show/{qualityId}', [ConformityDetailsController::class, 'show']);
    Route::delete('/conformity/delete/{id}', [ConformityDetailsController::class, 'destroy'])->name('conformity.destroy');

// default ressources
    Route::apiResource('default-entries', DefaultEntryController::class);
    Route::post('/defaults/{Anoid}', [DefaultEntryController::class, 'store'])->name('defaults.store');

    Route::post('/conformity-details/store', [ConformityDetailsController::class, 'store'])
        ->name('conformity-details.store');
    // Fabrication order chaine
    Route::get('/fabrication/comparison', [FabricationController::class, 'comparison'])->name('fabrication.comparison');
    Route::post('/fabrication/updateToCloture/{OFID}', [FabricationController::class, 'updateToCloture'])
        ->where('OFID', '.*')
        ->name('fabrication.updateToCloture');
    Route::get('/fabrication/comparison-sale-order', [FabricationController::class, 'comparison_sale_order'])->name('fabrication.comparison-sale-order');
    Route::post('/fabrication/store', [FabricationController::class, 'store'])->name('fabrication.store');
    // Clients
    Route::get('/clients/search', [ProductionSheetController::class, 'getClients'])->name('clients.search');
    Route::resource('clients', ClientController::class);
    Route::get('/chart', [FabricationController::class, 'generateAnomalyCharts'])->name('reportigQuality');
    Route::get('/fetch-label-anomaly-data', [FabricationController::class, 'fetchLabelAnomalyData'])->name('fetchLabelAnomalyData');
    Route::get('/fetch-resp-defaut-data', [FabricationController::class, 'fetchRespDefautData'])->name('fetchRespDefautData');
    //Route::get('/fetch-anomaly-data', [FabricationController::class, 'generateAnomalyChart'])->name('fetchAnomalyData');
    Route::get('/fetch-conformity-chart', [FabricationController::class, 'fetchConformityCharts'])->name('fetchConformityChart');
    Route::get('/fetch-anomaly-summary', [FabricationController::class, 'generateAnomalyChartSummary'])->name('fetchAnomalySummary');
    Route::put('/fabrication/update/{id}', [FabricationController::class, 'updateHistory'])->name('fabrication.updateHistory');
    // Route for updating conformity detail
    Route::put('/conformity-details/update/{id}', [ConformityDetailsController::class, 'update'])->name('conformity-details.update');
    Route::delete('/conformity-details/delete/{id}', [ConformityDetailsController::class, 'destroy'])->name('conformity-details.destroy');
    Route::get('/dropdown/components', [ConformityDetailsController::class, 'fetchComponentsByRefId'])->name('dropdown.components');
    Route::get('/dropdown/anomalies', [ConformityDetailsController::class, 'fetchAnomalies'])->name('dropdown.anomalies');
    Route::get('/dropdown/default-entries/{anomalyId}', [ConformityDetailsController::class, 'fetchDefaultEntriesByAnomaly'])->name('dropdown.default-entries');
    Route::get('/fetch-all-default-entries', [ConformityDetailsController::class, 'fetchAllDefaultEntries'])->name('conformity-details.fetch-all-default-entries');
    Route::post('/fab-orders/import', [FabOrderController::class, 'importExcel'])->name('fab_orders.import');
    // Planning
    Route::get('/planning/add', [PlanningController::class, 'addplanning'])->name('planning.addplanning');
    Route::get('/planning/', [PlanningController::class, 'index'])->name('planning.index');
    Route::put('/planning/{id}', [PlanningController::class, 'update'])->name('planning.update');
    Route::delete('/planning/{id}', [PlanningController::class, 'destroy'])->name('planning.destroy');
    Route::get('/get-sale-orders', [PlanningController::class, 'getSaleOrders'])->name('getSaleOrders');
    Route::post('/planning/store', [PlanningController::class, 'store'])->name('planning.store');
   // Gantt Chart Routes
    Route::get('/gantt/data', [PlanningController::class, 'ganttData'])->name('gantt.data');
    Route::get('/planning/gantt', function () {
        return view('planning.gantt'); // assuming your blade file is resources/views/planning/gantt.blade.php
    })->name('planning.gantt');
    Route::get('/gantt/fab-orders', [PlanningController::class, 'ganttFabOrders'])->name('gantt.fab.orders');

//cerigraphie 

    Route::get('/ofplanning', [OfplanningController::class, 'index'])->name('ofplanning.index');
    Route::post('/ofplanning/store', [OfplanningController::class, 'store'])->name('ofplanning.store');
    Route::delete('/ofplanning/{id}', [OfplanningController::class, 'destroy'])->name('ofplanning.destroy');
    Route::get('/ofplanning/{id}', [OfplanningController::class, 'show']);
    Route::post('/ofplanning/import', [OfPlanningController::class, 'import'])->name('ofplanning.import');

    Route::get('/supchain', [OfplanningController::class, 'supchainView'])->name('ofplanning.supchain');
    Route::get('/cerigmp', [OfplanningController::class, 'cerigmpView'])->name('ofplanning.cerigmp');
    Route::get('/serigraphie', [SerigraphieController::class, 'index'])->name('serigraphie.index');
    //Route::get('/serigraphie/{OFID}/create', [SerigraphieController::class, 'create'])->where('OFID', '.*')->name('serigraphie.create');
    //Route::get('/serigraphie/{ofid}/create', [SerigraphieController::class, 'create'])->name('serigraphie.create');
    Route::get('/serigraphie/{encodedOFID}/create', [SerigraphieController::class, 'create'])
    ->name('serigraphie.create');

    Route::post('/serigraphie', [SerigraphieController::class, 'store'])->name('serigraphie.store');
    // Route::post('/serigraphie/quality', [SeriQualityController::class, 'store'])->name('serigraphie.quality.store');
    Route::get('/api/serigraphie-declarations-by-commande/{commande}', function ($commande) {
        return SerigraphieDeclaration::where('OFID', urldecode($commande))
            ->orderBy('created_at', 'desc')
            ->get();
    })->where('commande', '.*');
    Route::post('/serigraphie/declarations/{id}/update', [SerigraphieController::class, 'updateDeclaration'])
    ->name('serigraphie.declarations.update');
    Route::post('/serigraphie/declarations/{id}/delete', [SerigraphieController::class, 'deleteDeclaration'])
    ->name('serigraphie.declarations.delete');
    Route::get('/conformity-details', [ConformityDetailsController::class, 'index'])->name('conformity-details.index');
    Route::get('/conformity-details/data', [ConformityDetailsController::class, 'getData'])->name('conformity-details.data');
    Route::get('/conformity-details/export-all', [ConformityDetailsController::class, 'exportAll'])->name('conformity-details.export-all');
    
    
    // Routes pour les rebuts
    Route::post('/serigraphie/rebut/store', [SerigraphieController::class, 'storeRebut'])->name('serigraphie.rebut.store');
    Route::get('/api/serigraphie/components', [SerigraphieController::class, 'getComponents'])->name('serigraphie.get.components');
    Route::get('/api/serigraphie/defauts', [SerigraphieController::class, 'getDefauts'])->name('serigraphie.get.defauts');
    Route::get('/serigraphie/rebuts/{ofid}', [SerigraphieController::class, 'getRebutsByOFID'])->name('serigraphie.rebuts.by-ofid');
    Route::delete('/serigraphie/rebut/{id}', [SerigraphieController::class, 'deleteRebut'])->name('serigraphie.rebut.delete');
    
    // Routes pour le changement de composants
    Route::get('/component-changes', [ComponentChangeController::class, 'index'])->name('component-changes.index');
    Route::post('/component-changes', [ComponentChangeController::class, 'store'])->name('component-changes.store');
    Route::put('/component-changes/{id}', [ComponentChangeController::class, 'update'])->name('component-changes.update');
    Route::delete('/component-changes/{componentChange}', [ComponentChangeController::class, 'destroy'])->name('component-changes.destroy');
    Route::get('/component-changes/products/autocomplete', [ComponentChangeController::class, 'autocompleteComponent']);
    Route::get('/component-changes/of-info', [ComponentChangeController::class, 'searchOF']);
    
     // Proforma routes
    Route::get('/proforma', [ProformaController::class, 'index'])->name('proforma.index');
    Route::post('/proforma', [ProformaController::class, 'store'])->name('proforma.store');
    Route::delete('/proforma/{id}', [ProformaController::class, 'destroy'])->name('proforma.destroy');
    Route::get('/proforma/{id}/download', [ProformaController::class, 'download'])->name('proforma.download');
    Route::get('/proforma/{id}/instructions', [ProformaController::class, 'downloadInstructions'])->name('proforma.download.instructions');

    // Packing List routes
    Route::get('/packing/designations', [PackingListController::class, 'getDesignations'])->name('clients.designations');  
    Route::get('/packing-lists', [\App\Http\Controllers\PackingListController::class, 'index'])->name('packing-lists.index');
    Route::post('/packing-lists', [\App\Http\Controllers\PackingListController::class, 'store'])->name('packing-lists.store');
    Route::get('/packing-lists/{id}/export', [\App\Http\Controllers\PackingListController::class, 'exportExcel'])->name('packing-lists.export');
    Route::get('/packing-lists/{id}/print', [\App\Http\Controllers\PackingListController::class, 'print'])->name('packing-lists.print');
    Route::get('/packing-lists/{id}/export-simple', [\App\Http\Controllers\PackingListController::class, 'exportExcelSimple'])->name('packing-lists.export-simple');
    
    Route::get('/packing-lists/{id}/edit', [PackingListController::class, 'edit'])->name('packing-lists.edit');
    Route::put('/packing-lists/{id}', [PackingListController::class, 'update'])->name('packing-lists.update');
    Route::post('/packing-lists/{id}', [PackingListController::class, 'update']); // pour AJAX si tu n’utilises pas PUT natif
    Route::post('/packing-lists/{id}/duplicate', [PackingListController::class, 'duplicate'])->name('packing-lists.duplicate');

    Route::get('/packing-lists/search-products', [PackingListController::class, 'searchProducts'])->name('packing-lists.search-products');
    Route::get('/packing-lists/{id}', [PackingListController::class, 'show'])->name('packing-lists.show');
    Route::delete('/packing-lists/{id}', [PackingListController::class, 'destroy'])->name('packing-lists.destroy');
    Route::get('/box-quantities/contained', [App\Http\Controllers\PackingListController::class, 'getContainedQuantity']);
    
    // Packing List progression routes 
    Route::get('/packing-progression', [PackingProgressionController::class, 'index'])->name('packing-progression.index');
    // Route pour packing List Reception
    Route::get('/packing-reception/{id}', [PackingReceptionController::class, 'show'])
     ->name('packing-reception.show');
     Route::post('/reception-declaration',
            [PackingReceptionController::class, 'store'])
      ->name('reception-declaration.store');
    Route::post('/reception/update-personnes', [PackingReceptionController::class, 'updatePersonnes'])->name('reception.update-personnes');
    Route::post('/packing-reception/{id}/save-kgs', [PackingReceptionController::class, 'saveKgs'])->name('packing-reception.save-kgs');
    Route::get('/packing-reception/historique/{item}', [PackingReceptionController::class, 'historique']);
    Route::get('/packing-reception/{id}/manquants', [PackingReceptionController::class, 'manquants'])
    ->name('packing-reception.manquants');
    // Route pour mettre à jour la déclaration

    Route::get('/packing-reception/receptions/{item}', [PackingReceptionController::class, 'getReceptions'])->name('packing-reception.receptions');
    Route::put('/reception-declaration/{reception}', [PackingReceptionController::class, 'update'])->name('reception-declaration.update');
    
    
       //Route pour fiche logistique 
          // Liste
        Route::get('/packing-logistique', [PackingLogistiqueController::class, 'index'])->name('packing-logistique.index');
        
        // Affichage
        Route::get('/packing-logistique/{id}', [PackingLogistiqueController::class, 'show'])->name('packing-logistique.show');
        
        // Création
        Route::get('/packing-logistique/create/{packingList}', [PackingLogistiqueController::class, 'create'])->name('packing-logistique.create');
        
        // Édition
        Route::get('/packing-logistique/edit/{id}', [PackingLogistiqueController::class, 'edit'])->name('packing-logistique.edit');
        
        // Enregistrement (création)
        Route::post('/packing-logistique', [PackingLogistiqueController::class, 'store'])->name('packing-logistique.store');
        
        // Enregistrement (mise à jour)
        Route::put('/packing-logistique/{id}', [PackingLogistiqueController::class, 'update'])->name('packing-logistique.update');
        
        // Suppression
        Route::delete('/packing-logistique/{id}', [PackingLogistiqueController::class, 'destroy'])->name('packing-logistique.destroy');
        
        
        //Route pour flux de production
    Route::get('/fiche-production', [ProductionSheetController::class, 'index'])->name('production-sheet.index');
    Route::post('/fiche-production', [ProductionSheetController::class, 'store'])->name('production-sheet.store');
    Route::delete('/fiche-production/{id}', [ProductionSheetController::class, 'destroy'])->name('production-sheet.destroy');
    Route::put('/fiche-production/{id}', [ProductionSheetController::class, 'update'])->name('production-sheet.update');
    Route::get('/production-sheets/export', [ProductionSheetController::class, 'exportAll'])->name('production-sheet.export');
    Route::get('/products/search', [ProductionSheetController::class, 'getProducts'])->name('products.search');
    //la route pour faire l'autocomplition de client et se trouve en haut 
    Route::get('/chefs/search', [ProductionSheetController::class, 'getChefs']);

    // Routes pour la gestion des tâches
    Route::resource('tasks', TaskController::class);
    // Route pour les rapports
    Route::get('tasks-reports', [TaskController::class, 'reports'])->name('tasks.reports');
      // Suppression d'une mesure individuelle
        Route::delete('/packing-logistique/mesure/{id}', [PackingLogistiqueController::class, 'deleteMesure'])->name('packing-logistique.mesure.delete');
        
    
  //Route pour la partie laquage
    Route::get('/laquage/search-products', [LaquageController::class, 'searchProducts']);
    Route::get('/laquage/search-clients', [LaquageController::class, 'searchClients']);
    Route::get('/laquage/search-orders', [LaquageController::class, 'searchOrders']);
    Route::get('/laquage/commande-details', [LaquageController::class, 'getCommandeDetails']);
    Route::resource('laquage', LaquageController::class);
    Route::post('/laquage/{laquage}/update-ordre', [LaquageController::class, 'updateOrdre'])->name('laquage.updateOrdre');

   //Route pour declaration laquage 
    Route::get('/declaration-laquage', [DeclarationLaquageController::class, 'index'])->name('declaration-laquage.index');
    Route::post('/declaration-laquage', [DeclarationLaquageController::class, 'store'])->name('declaration-laquage.store');
    Route::put('declaration-laquage/{declaration}', [DeclarationLaquageController::class, 'update'])->name('declaration-laquage.update');
    Route::get('/declaration-laquage/history/{laquageId}', [DeclarationLaquageController::class, 'getHistory'])->name('declaration-laquage.history');
    Route::delete('/declaration-laquage/delete-declaration/{declarationId}', [DeclarationLaquageController::class, 'destroyDeclaration'])->name('declaration-laquage.delete-declaration');

    
     //Route pour la partie rebut de déclaration 
    Route::prefix('laquage-rebut')->name('laquage-rebut.')->group(function () {
    
    // Page principale - liste des ordres
    Route::get('/', [RebutLaquageController::class, 'index'])->name('index');
    
    // Enregistrer une nouvelle déclaration de rebut
    Route::post('/store', [RebutLaquageController::class, 'store'])->name('store');
    
    // Modifier une déclaration de rebut
    Route::put('/{id}', [RebutLaquageController::class, 'update'])->name('update');
    
    // Supprimer une déclaration de rebut
    Route::delete('/{id}', [RebutLaquageController::class, 'destroy'])->name('destroy');
    
    // Historique des rebuts pour un OFID
    Route::get('/history/{ofid}', [RebutLaquageController::class, 'history'])->name('history');
    });
       // Routes pour Transfert Fabrication (outside laquage-rebut group)
    Route::get('/transfert-fabrication/get-sale-orders', [TransfertFabricationController::class, 'getSaleOrders'])->name('transfert-fabrication.get-sale-orders');
    Route::get('/transfert-fabrication/get-products', [TransfertFabricationController::class, 'getProductsBySaleOrder'])->name('transfert-fabrication.get-products');
    Route::get('/transfert-fabrication/get-all-products', [TransfertFabricationController::class, 'getAllProducts'])->name('transfert-fabrication.get-all-products');
    Route::get('/transfert-fabrication/status-check', [TransfertFabricationController::class, 'statusCheck'])->name('transfert-fabrication.status-check');
    Route::get('/transfert-fabrication/rapport', [TransfertFabricationController::class, 'rapport'])->name('transfert-fabrication.rapport');
    Route::get('/test-sale-orders', [TransfertFabricationController::class, 'getSaleOrders'])->name('test-sale-orders');
    Route::resource('transfert-fabrication', TransfertFabricationController::class);
    Route::post('/transfert-fabrication/process-excel', [TransfertFabricationController::class, 'processExcelData'])->name('transfert-fabrication.process-excel');
    Route::get('/transfert-fabrication/export-processed-excel', [TransfertFabricationController::class, 'exportProcessedExcel'])->name('transfert-fabrication.export-processed-excel');
 // Weight Set routes
    Route::get('/packing-lists/weight-set/item-data', [PackingListController::class, 'getItemData'])->name('packing-lists.weight-set.item-data');
    Route::post('/packing-lists/{id}/weight-set', [PackingListController::class, 'storeWeightSet'])->name('packing-lists.weight-set.store');
    Route::delete('/packing-lists/{id}/weight-set', [PackingListController::class, 'clearWeightSets'])->name('packing-lists.weight-set.clear');
    Route::delete('/packing-lists/{packingListId}/weight-set/{weightSetId}', [PackingListController::class, 'deleteWeightSet'])->name('packing-lists.weight-set.delete');

    // Backup Management Routes (Admin only)
    Route::middleware(['auth', 'role:Administrateur'])->group(function () {
        Route::resource('backups', BackupController::class);
        Route::get('/backups/{backup}/download', [BackupController::class, 'download'])->name('backups.download');
    });

// Rebut Hors Production Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/rebut-hors-prod/get-components', [RebutHorsProdController::class, 'getComponents'])->name('rebut-hors-prod.get-components');
    Route::get('/rebut-hors-prod/data', [RebutHorsProdController::class, 'data'])->name('rebut-hors-prod.data');
    Route::get('/rebut-hors-prod/export-all', [RebutHorsProdController::class, 'exportAll'])->name('rebut-hors-prod.export-all');
    Route::post('/rebut-hors-prod/bulk-validate', [RebutHorsProdController::class, 'bulkValidate'])->name('rebut-hors-prod.bulk-validate');
    Route::post('/rebut-hors-prod/{rebutHorsProd}/validate', [RebutHorsProdController::class, 'validateEntry'])->name('rebut-hors-prod.validate');
    Route::resource('rebut-hors-prod', RebutHorsProdController::class);
});

// Unified Rebut Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/unified-rebut/data', [UnifiedRebutController::class, 'data'])->name('unified-rebut.data');
    Route::get('/unified-rebut/export-all', [UnifiedRebutController::class, 'exportAll'])->name('unified-rebut.export-all');
    Route::get('/unified-rebut/types', [UnifiedRebutController::class, 'getRebutTypes'])->name('unified-rebut.types');
    Route::post('/unified-rebut/validate-single', [UnifiedRebutController::class, 'validateSingle'])->name('unified-rebut.validate-single');
    Route::post('/unified-rebut/bulk-validate', [UnifiedRebutController::class, 'bulkValidate'])->name('unified-rebut.bulk-validate');
    Route::resource('unified-rebut', UnifiedRebutController::class);
});

});
