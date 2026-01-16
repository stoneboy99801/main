<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;
    
use App\Http\Controllers\admincontrollers\AdminController;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
//admin header

//files routes
Route::get('/index',[IndexController::class,'indexfun']);
Route::get('/index2',[IndexController::class,'index2']);
Route::get('/index3',[IndexController::class,'index3']);
Route::get('/catalog',[IndexController::class,'catalogfun']);
Route::get('/category',[IndexController::class,'categoryfun']);
Route::get('/category2',[IndexController::class,'category2fun']);
Route::get('/details',[IndexController::class,'detailsfun']);
Route::get('/details2',[IndexController::class,'details2fun']);
Route::get('/details3',[IndexController::class,'details3fun']);
Route::get('/pricing',[IndexController::class,'pricingfun']);
Route::get('/live',[IndexController::class,'livefun']);
Route::get('/about',[IndexController::class,'aboutfun']);
Route::get('/profile',[IndexController::class,'profilefun']);
Route::get('/contacts',[IndexController::class,'contactfun']);
Route::get('/interview',[IndexController::class,'interviewfun']);
//Admin routes
Route::get('admin/dashboard',[AdminController::class, 'dashfun']);
Route::get('admin/catalog',[AdminController::class, 'catalogfun']);
Route::get('admin/add-item',[AdminController::class, 'addfun']);
Route::get('admin/edit-user',[AdminController::class, 'editfun']);
Route::get('admin/signin',[AdminController::class, 'signinfun']);
Route::get('admin/signup',[AdminController::class, 'signupfun']);
Route::get('admin/users',[AdminController::class, 'usersfun']);
Route::get('admin/comments',[AdminController::class, 'commentfun']);
Route::get('admin/reviews',[AdminController::class, 'reviewfun']);
