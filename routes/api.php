<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
//Create Product
Route::post("/products", [ProductController::class, "createProduct"]);

//get all products
Route::get("/products", [ProductController::class, "getProducts"]);


Route::get("/products/id/{product_id}", [ProductController::class, "getProductById"]);

Route::delete("/products/id/{product_id}", [ProductController::class, "deleteProduct"]);

Route::put("/products", [ProductController::class, "updateProduct"]);
//get
//post
//put 
//delete