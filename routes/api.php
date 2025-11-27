<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BrandController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProductDetialController;
use App\Http\Controllers\Api\PurchaseController;
use App\Http\Controllers\Api\SupplierController;
use App\Models\Customer;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

Route::prefix('auth')->middleware('auth:sanctum')->group(function () {
    Route::get("/search",[AuthController::class, "search"]);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);
    Route::put('/me', [AuthController::class, 'updateProfile']);
    Route::get('/all', [AuthController::class, 'index']);
    Route::put('update/{id}', [AuthController::class, 'update']);
    Route::delete('delete/{id}', [AuthController::class, 'destroy']);
});

Route::prefix("categories")->middleware('auth:sanctum',"admin")->group(function(){
    Route::get("/search",[CategoryController::class, "search"]);
    Route::get("/" , [CategoryController::class, "index"]);
    Route::post("/",[CategoryController::class, "store"]);
    Route::post('/bulk', [CategoryController::class, 'bulkStore']);
    Route::put("/{id}",[CategoryController::class, "update"]);
    Route::delete("/{id}",[CategoryController::class, "destroy"]);
});
Route::prefix("brands")->middleware('auth:sanctum',"admin")->group(function(){
    Route::get("/search",[BrandController::class, "search"]);
    Route::get("/" , [BrandController::class, "index"]);
    Route::post("/",[BrandController::class, "store"]);
    Route::put("/{id}",[BrandController::class, "update"]);
    Route::delete("/{id}",[BrandController::class, "destroy"]);
    Route::post('/bulk', [BrandController::class, 'bulkStore']);
});

Route::prefix("products")->middleware('auth:sanctum',"admin")->group(function(){
    Route::get("search",[ProductController::class, "search"]);
    Route::get("/" , [ProductController::class, "index"]);
    Route::post("/",[ProductController::class, "store"]);
    Route::put("/{id}",[ProductController::class, "update"]);
    Route::delete("/{id}",[ProductController::class, "destroy"]);
});
Route::prefix("product_detail")->middleware('auth:sanctum',"admin")->group(function(){
    Route::get("/" , [ProductDetialController::class, "index"]);
    Route::post("/",[ProductDetialController::class, "store"]);
    Route::get("/{id}",[ProductDetialController::class, "show"]);
    Route::put("/{id}",[ProductDetialController::class, "update"]);
    Route::delete("/{id}",[ProductDetialController::class, "destroy"]);
});
Route::prefix("customers")->middleware('auth:sanctum',"admin")->group(function(){
    Route::get("search",[CustomerController::class, "search"]);
    Route::get("/" , [CustomerController::class, "index"]);
    Route::post("/",[CustomerController::class, "store"]);
    Route::put("/{id}",[CustomerController::class, "update"]);
    Route::delete("/{id}",[CustomerController::class, "destroy"]);
    Route::post('/bulk', [CustomerController::class, 'bulkStore']);
});
Route::get('orders/getsale', [OrderController::class,"getSale"]);
Route::prefix("orders")->middleware('auth:sanctum',"admin")->group(function(){
     Route::get("search",[OrderController::class, "search"]);
    Route::get("/" , [OrderController::class, "index"]);
    Route::post("/",[OrderController::class, "store"]);
    Route::get("/{id}",[OrderController::class, "show"]);
    Route::put("/{id}",[OrderController::class, "update"]);
    Route::delete("/{id}",[OrderController::class, "destroy"]);
   
});

Route::get('/orders/{id}/invoice', [OrderController::class, 'viewInvoice']);

Route::prefix("suppliers")->middleware('auth:sanctum',"admin")->group(function(){
    Route::get("/search",[SupplierController::class, "search"]);
    Route::get("/" , [SupplierController::class, "index"]);
    Route::post("/",[SupplierController::class, "store"]);
    Route::get("/{id}",[SupplierController::class, "show"]);
    Route::put("/{id}",[SupplierController::class, "update"]);
    Route::delete("/{id}",[SupplierController::class, "destroy"]);
    Route::post('/bulk', [SupplierController::class, 'bulkStore']);
});

Route::get('purchases/summary_purchase', [PurchaseController::class,"summaryPurchase"]);
Route::prefix("purchases")->middleware('auth:sanctum',"admin")->group(function(){
    Route::get("/" , [PurchaseController::class, "index"]);
    Route::get("/search",[PurchaseController::class, "search"]);
    Route::post("/",[PurchaseController::class, "store"]);
    Route::get("/{id}",[PurchaseController::class, "show"]);
    Route::put("/{id}",[PurchaseController::class, "update"]);
    Route::delete("/{id}",[PurchaseController::class, "destroy"]);
    
});
