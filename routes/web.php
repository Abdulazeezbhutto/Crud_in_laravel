<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;


Route::get('/', function () {
    return view('welcome');
});


//____________________________________________________________________________________________________________

Route::get("addStudent",function(){
    return view("addStudent");
});

//____________________________________________________________________________________________________________


Route::post("addstudent",[UserController::class, "addstudent"]);

//----------------------------------------------------------------------------------------------------------------


Route::get("studentslist",[UserController::class, "studentslist"]);

//--------------------------------------------------------------------------------------------------------------

Route::post("editstudent",[UserController::class, "editstudent"]);

//-------------------------------------------------------------------------------------------------------------

// Route::post("updatestudent",[UserController::class , "updatestudent"]);
Route::put("updatestudent/{id}",[UserController::class,"updatestudent"]);

//---------------------------------------------------------------------------------------------------------------

Route::post("deletestudent",[UserController::class,"deletestudent"]);