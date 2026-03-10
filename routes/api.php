<?php

use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InOrderController;
use App\Http\Controllers\OutOrderController;
use App\Http\Controllers\OutsideProductController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\VisitController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
{ // settings
    Route::get('/settings',[SettingController::class,'index']);
    Route::post('/settings/update',[SettingController::class,'update']);
}

{ // visitors
    Route::get('/visitors',[VisitController::class,'index']);
    Route::post('/visitors/search',[VisitController::class,'search']);
    Route::post('/visitors/add',[VisitController::class,'store']);
    Route::get('/visitors/{visit}',[VisitController::class,'show']);
    Route::put('/visitors/{visit}/update-count',[VisitController::class,'updateCount']);
    Route::post('/visitors/{visit}/close',[VisitController::class,'closeVisit']);
    Route::delete('/visitors/{visit}/delete',[VisitController::class,'destroy']);
    // visitors orders
    Route::post('/visitors/{visit}/add-in-order',[InOrderController::class,'store']);
    Route::post('/visitors/{visit}/add-out-order',[OutOrderController::class,'store']);
}

{ // removing orders
    Route::delete('/in-order/{inOrder}/remove',[InOrderController::class,'destroy']);
    Route::delete('/out-order/{outOrder}/remove',[OutOrderController::class,'destroy']);
}
{ // products
    // in products
    Route::get('/products',[ProductController::class,'index']);
    Route::get('/products/{product}',[ProductController::class,'show']);
    Route::post('/products/add',[ProductController::class,'store']);
    Route::put('/products/{product}/update',[ProductController::class,'update']);
    Route::delete('/products/{product}/delete',[ProductController::class,'destroy']);
    // out products
    Route::get('/outside-products',[OutsideProductController::class,'index']);
    Route::get('/outside-products/{outsideProduct}',[OutsideProductController::class,'show']);
    Route::post('/outside-products/add',[OutsideProductController::class,'store']);
    Route::put('/outside-products/{outsideProduct}/update',[OutsideProductController::class,'update']);
    Route::delete('/outside-products/{outsideProduct}/delete',[OutsideProductController::class,'destroy']);
}

{ // expenses
    Route::post('/expenses/search',[ExpenseController::class,'search']);
    Route::post('/expenses/add',[ExpenseController::class,'store']);
    Route::delete('/expenses/{expense}/delete',[ExpenseController::class,'destroy']);
    Route::get('/expenses/{expense}',[ExpenseController::class,'show']);
    Route::put('/expenses/{expense}/update',[ExpenseController::class,'update']);
}

{ // statistics
    Route::post('/all-statistics/',[VisitController::class,'statistics']);
    Route::post('/item-statistics/',[VisitController::class,'ItemStatistics']);
}

{ // options
    Route::get('/options',[VisitController::class,'options']);
}


