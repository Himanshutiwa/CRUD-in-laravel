<?php

use App\Http\Controllers\formController;
use Illuminate\Support\Facades\Route;

Route::controller(formController::class)->group(function (){
  Route::match(['GET','POST'],'/form-validation','welcome')->name('welcome');
   Route::get('/get-data','getData')->name('getData');
    Route::match(['GET','POST'],'/update-data/{id}','dataEdit')->name('update');
  Route::get('/delete-data/{id}','Delete')->name('delete');

});
