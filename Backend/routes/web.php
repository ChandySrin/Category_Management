<?php

use App\Http\Controllers\CatagoryController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\MovieController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StudentController;

use App\Http\Controllers\UserController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/users', function() {
//     return view("user");
// });

// Route::get("/product", function(){
//     return view("product");
// });

Route::get("/user",[UserController::class,'index'])
->name("user.index");
Route::get('/product',[ProductController::class,'index'])
->name("product.index");

Route::get("/user/{id}",[UserController::class,'show'])
->name("user.show")
->where('id', '[0-9]+');

Route::get("/user/{username}/{email}",[UserController::class,"getUsername"])
->name("username.getUsername");

// Categories routes:
Route::get("/catagories",[CatagoryController::class,"index"])
->name("catagories.index");
Route::get('/categories/create', [CatagoryController::class, 'create'])
    ->name('catagories.create');
Route::post('/catagories/store', [CatagoryController::class, 'store'])
    ->name('catagories.store');

Route::get('/catagories/edit/{id}', [CatagoryController::class, 'edit'])
    ->name('catagories.edit');
Route::put('/catagories/update/{id}', [CatagoryController::class, 'update'])
    ->name('catagories.update');

Route::delete('/catagories/delete/{id}', [CatagoryController::class, 'delete'])
    ->name('catagories.delete');


// Product

Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');
Route::get('/products/create', [ProductController::class, 'create'])
    ->name('products.create');
Route::post('/products/store', [ProductController::class, 'store'])
    ->name('products.store');
Route::get('/products/edit/{id}', [ProductController::class, 'edit'])
    ->name('products.edit');
Route::put('/products/update/{id}', [ProductController::class, 'update'])
    ->name('products.update');
Route::delete('/prodcuts/delete/{id}', [CatagoryController::class, 'delete'])
    ->name('produdcts.delete');



// Student

Route::get('/students', [StudentController::class, 'index'])
    ->name('students.index');
Route::get('/students/create', [StudentController::class, 'create'])
    ->name('students.create');
Route::post('/students/store', [StudentController::class, 'store'])
    ->name('students.store');
Route::get('/students/edit/{id}', [StudentController::class, 'edit'])
    ->name('students.edit');
Route::put('/students/update/{id}', [StudentController::class, 'update'])
    ->name('students.update');
Route::delete('/students/delete/{id}', [StudentController::class, 'delete'])
    ->name('students.delete');
