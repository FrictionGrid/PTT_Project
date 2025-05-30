<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProcurementController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AdminServiceController;
use App\Http\Controllers\AdminHomeController;
use App\Http\Controllers\AdminWelcomeController;
use App\Http\Controllers\AdminHomeServiceController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyprofileController;

// สำหรับไปดึง class มาใช้ * get ใช้คลาสเดียวกันทั้งหน้า * //
Route::get('/home', [HomeController::class, 'home'])->name('home');  // งงตรง นี้ ทำไมลบerro //
 
// ระบบเเปลภาษา java script  * //
Route::get('/set-locale/{lang}', function ($lang) {
    if (in_array($lang, ['en', 'th'])) {
        Session::put('locale', $lang);
    }
    return redirect()->back(); // สำคัญ!
})->name('set-locale');

// หน้า HOME PTT //
Route::get('/admin', function () {
    return view('admin.admin');
});




// ระบบ REGISTER //
Route::get('/registerone', [RegisterController::class, 'showForm'])->name('register.form'); 
Route::post('/store-regiter', [RegisterController::class, 'register'])->name('register.post'); 

// ระบบ LOGIN 1 //
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');  // ทำให้เปิดหน้าเว็บด้วย adddress // 
Route::post('/login', [LoginController::class, 'login']); // ส่งข้อมูลไป controller เเละ ประมวลผลเพื่อส่งไป data base //
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout'); // ทำให้ logout //
//Route::get('admin/dashboard', fn() => view('admin.dashboard'))->middleware(middleware: 'auth'); //




Route::get('/company', [CompanyprofileController::class, 'company'])->name('company');

Route::get('/contract', [ContractController::class, 'contract'])->name('contract');

//sevice admin //
Route::get('/admin/service', [AdminServiceController::class, 'show']) ->name('admin.service');
Route::post('/admin/service', [AdminServiceController::class, 'service'])->name('admin.service');

//service show//
Route::get('/service', [ServiceController::class, 'create'])->name('service');

//home admin//
Route::get('/admin/home', [AdminHomeController::class, 'show']) ->name('admin.home');
Route::post('/admin/home', [AdminHomeController::class, 'home'])->name('admin.homepost');
// แก้ไข
Route::get('/admin/homebanner/{id}/edit',  
     [AdminHomeController::class, 'edit'])
     ->name('admin.homebanner.edit');
Route::put('/admin/homebanner/{id}',  
     [AdminHomeController::class, 'update'])
     ->name('admin.homebanner.update');
// ลบ
Route::delete('/admin/homebanner/{id}', 
     [AdminHomeController::class, 'destroy'])
     ->name('admin.homebanner.destroy');    


//home welcome//
Route::get('/admin/welcome', [AdminWelcomeController::class, 'show']) ->name('admin.welcome');
//home service//
Route::get('/admin/homeservice', [AdminHomeServiceController::class, 'show']) ->name('admin.HomeService');


Route::get('/pro', [ProcurementController::class, 'index'])->name('procurement.index');



//Route::post('/register', [AuthController::class, 'register']);
//Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    // เพิ่ม route อื่นๆ ที่ต้องการ auth ได้ที่นี่
});