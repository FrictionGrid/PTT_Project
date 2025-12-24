<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProcurementController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AboutAboutController;
use App\Http\Controllers\AboutbenefitController;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\AdminServiceController;
use App\Http\Controllers\AdminHomeController;
use App\Http\Controllers\AdminWelcomeController;
use App\Http\Controllers\AdminHomeServiceController;
use App\Http\Controllers\AdminCompanyController;
use App\Http\Controllers\AdminProcureController;
use App\Http\Controllers\AdminAboutTimelineController;
use App\Http\Controllers\AdminAboutBannerController;
use App\Http\Controllers\AdminAboutVisionController;
use App\Http\Controllers\AdminAboutBannertwoController;
use App\Http\Controllers\AdminhomeaboutController;
use App\Http\Controllers\AdminAboutlngController;
use App\Http\Controllers\AdminAboutBannerinformController;
use App\Http\Controllers\AdminAboutbenefitController;
use App\Http\Controllers\AdminBoardcontroller;
use App\Http\Controllers\AdminBoarddetailController;
use App\Http\Controllers\AdminaboutBannerboardController;
use App\Http\Controllers\AdminbenefitcontentController;
use App\Http\Controllers\AdminstructuteController;
use App\Http\Controllers\AdminCentralPriceTypeController; 
use App\Http\Controllers\AnnouncementController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyprofileController;


// ระบบเเปลภาษา java script  * //
Route::get('/set-locale/{lang}', function ($lang) {
    if (in_array($lang, ['en', 'th'])) {
        Session::put('locale', $lang);
    }
    return redirect()->back(); // สำคัญ!
})->name('set-locale');

// ระบบ REGISTER //
Route::get('/registerone', [RegisterController::class, 'showForm'])->name('register.form');
Route::post('/store-regiter', [RegisterController::class, 'register'])->name('register.post');

// ระบบ LOGIN 1 //
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');  // ทำให้เปิดหน้าเว็บด้วย adddress // 
Route::post('/login', [LoginController::class, 'login']); // ส่งข้อมูลไป controller เเละ ประมวลผลเพื่อส่งไป data base //
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout'); // ทำให้ logout //
//Route::get('admin/dashboard', fn() => view('admin.dashboard'))->middleware(middleware: 'auth'); //

// หน้า HOME PTT //
Route::get('/home', [HomeController::class, 'home'])->name('home');

//หน้า company
Route::get('/company', [CompanyprofileController::class, 'company'])->name('company');


// หน้า board //
Route::get('/boardd', [BoardController::class, 'home'])
    ->name('board.index');
Route::get('/{board}', [BoardController::class, 'show'])
    ->whereNumber('board')
    ->name('board.show');


//หน้า about LNG
Route::get('/AboutAbout', [AboutAboutController::class, 'company'])->name('company');

//หน้า about benefit
Route::get('/Aboutbenefit', [AboutbenefitController::class, 'show'])->name('Aboutbenefit');


//sevice admin //
Route::get('/admin/service', [AdminServiceController::class, 'show'])->name('admin.service');
Route::post('/admin/service', [AdminServiceController::class, 'service'])->name('admin.service');

//service show//
Route::get('/service', [ServiceController::class, 'create'])->name('service');

//contact//
Route::get('/contract', [ContractController::class, 'contract'])->name('contract');

//admin
// หน้าแสดงข้อมูล Home Banner (Read)
Route::get('/admin/home', [AdminHomeController::class, 'show'])
    ->name('admin.home');
// เพิ่มข้อมูล Banner (Create)
Route::post('/admin/home', [AdminHomeController::class, 'home'])
    ->name('admin.homepost');
// อัปเดตข้อความ Header + Vision (Text Banner)
Route::put('/admin/home/{id}', [AdminHomeController::class, 'text'])
    ->name('text');
// แก้ไข Banner (Update – View)
Route::get('/admin/homebanner/{id}/edit', [AdminHomeController::class, 'edit'])
    ->name('admin.homebanner.edit');
// บันทึกอัปเดต Banner (Update – Action)
Route::put('/admin/homebannertwo/{id}', [AdminHomeController::class, 'update'])
    ->name('admin.homebanner.update');
// ลบ Banner (Destroy)
Route::delete('/admin/homebanner/{id}', [AdminHomeController::class, 'destroy'])
    ->name('admin.homebanner.destroy');
//home welcome//
// หน้าแสดงข้อมูล Home Welcome (Read)
Route::get('/admin/homewelcome', [AdminWelcomeController::class, 'show'])
    ->name('admin.homewelcome.show');
// หน้าแก้ไข Home Welcome (Edit – View)
Route::get('/admin/homewelcome/{id}/edit', [AdminWelcomeController::class, 'edit'])
    ->name('admin.homewelcome.edit');
// บันทึกอัปเดตข้อมูล Home Welcome (Update)
Route::put('/admin/homewelcome/{id}', [AdminWelcomeController::class, 'update'])
    ->name('admin.homewelcome.update');
// หน้าแสดงข้อมูล Home lng //
Route::get('/admin/homelng', [AdminhomeaboutController::class, 'show'])
    ->name('admin.homelng');
// อัปเดตข้อความ Header + Vision (Text Banner)
Route::put('/admin/homelng/{id}', [AdminhomeaboutController::class, 'text'])
    ->name('admin.homelng.text');
// แก้ไข Banner (Update – View)
Route::get('/admin/homelng/{id}/edit', [AdminhomeaboutController::class, 'edit'])
    ->name('admin.homelng.edit');
// บันทึกอัปเดต Banner (Update – Action)
Route::put('/admin/homelng/{id}/update', [AdminhomeaboutController::class, 'update'])
    ->name('admin.homelng.update');
//home service//
// หน้ารายการ HomeService (Read)
Route::get('/admin/homeservice', [AdminHomeServiceController::class, 'show'])
    ->name('admin.homeservice.show');
// หน้าแก้ไข HomeService (Edit – View)
Route::get('/admin/homeservice/{id}/edit', [AdminHomeServiceController::class, 'edit'])
    ->name('admin.homeservice.edit');
// บันทึกอัปเดตข้อมูล HomeService (Update)
Route::put('/admin/homeservice/{id}', [AdminHomeServiceController::class, 'update'])
    ->name('admin.homeservice.update');
// Home Procurement (Admin)
// แสดงหน้าข้อมูล Home Procurement (Read)
Route::get('/admin/homepro', [AdminProcureController::class, 'show'])
    ->name('admin.homepro.show');
// แสดงฟอร์มแก้ไข Home Procurement (Edit – View)
Route::get('/admin/homepro/{id}/edit', [AdminProcureController::class, 'edit'])
    ->name('admin.homepro.edit');
// บันทึกอัปเดตข้อมูล Home Procurement (Update)
Route::put('/admin/homepro/{id}', [AdminProcureController::class, 'update'])
    ->name('admin.homepro.update');
//ADIMN ABOUT //
// BANNER COMPANY //
Route::get('/admin/aboutbanner', [AdminAboutBannerController::class, 'show'])
    ->name('admin.aboutbanner');
// เพิ่มข้อมูล Banner (Create)
Route::post('/admin/aboutbanner', [AdminAboutBannerController::class, 'home'])
    ->name('admin.aboutbannerpost');
// แก้ไข Banner (Update – View)
Route::get('/admin/aboutbanner/{id}/edit', [AdminAboutBannerController::class, 'edit'])
    ->name('admin.aboutbanner.edit');
// บันทึกอัปเดต Banner (Update – Action)
Route::put('/admin/aboutbannertwo/{id}', [AdminAboutBannerController::class, 'update'])
    ->name('admin.aboutbanner.update');
// ลบ Banner (Destroy)
Route::delete('/admin/aboutbanner/{id}', [AdminAboutBannerController::class, 'destroy'])
    ->name('admin.aboutbanner.destroy');
//ABOUT COMPANY//
Route::get('/admin/company', [AdminCompanyController::class, 'edit'])
    ->name('admin.aboutcompany.edit');
Route::put('/admin/company', [AdminCompanyController::class, 'update'])
    ->name('admin.aboutcompany.update');
//ABOUT VISION//
Route::get('/admin/Vision', [AdminAboutVisionController::class, 'edit'])
    ->name('admin.aboutVision.edit');
Route::put('/admin/Vision', [AdminAboutVisionController::class, 'update'])
    ->name('admin.aboutVision.update');
// อัปเดตข้อความ Header + Vision (Text Banner)
Route::put('/admin/Vision/{id}', [AdminAboutVisionController::class, 'text'])
    ->name('admin.aboutVision.text');
//ABOUT TIMELINE//
// หน้าแสดงรายการ timeline ทั้งหมด
Route::get('/admin/abouttimeline', [AdminAboutTimelineController::class, 'show'])
    ->name('admin.abouttimeline.show');
// หน้าฟอร์มแก้ไข timeline (edit)
Route::get('/admin/abouttimeline/{id}/edit', [AdminAboutTimelineController::class, 'edit'])
    ->name('admin.abouttimeline.edit');
// บันทึกสร้าง (Create)
Route::post('/admin/abouttimeline/create', [AdminAboutTimelineController::class, 'increase'])
    ->name('admin.abouttimeline.increase');
// บันทึกอัปเดต (Update)
Route::put('/admin/abouttimeline/{id}/update', [AdminAboutTimelineController::class, 'update'])
    ->name('admin.abouttimeline.update');
// ลบ (Delete)
Route::delete('/admin/abouttimeline/{id}', [AdminAboutTimelineController::class, 'destroy'])
    ->name('admin.abouttimeline.destroy');
// เเก้ text //
Route::put('/admin/abouttimeline/{id}', [AdminAboutTimelineController::class, 'text'])
    ->name('abouttimelinetext');
//about banner2//
Route::get('/admin/banner2', [AdminAboutBannertwoController::class, 'show'])
    ->name('admin.banner2.show');
Route::get('/admin/banner2/{id}/edit', [AdminAboutBannertwoController::class, 'edit'])
    ->name('admin.banner2.edit');
Route::put('/admin/banner2/{id}', [AdminAboutBannertwoController::class, 'update'])
    ->name('admin.banner2.update');
//aboutLNG//

// BANNER //
Route::get('/admin/aboutLNGbanner', [AdminAboutBannerinformController::class, 'show'])
    ->name('admin.aboutLNGbanner');
// แก้ไข Banner (Update – View)
Route::get('/admin/aboutLNGbanner/{id}/edit', [AdminAboutBannerinformController::class, 'edit'])
    ->name('admin.aboutLNGbanner.edit');
// บันทึกอัปเดต Banner (Update – Action)
Route::put('/admin/aboutLNGbannertwo/{id}', [AdminAboutBannerinformController::class, 'update'])
    ->name('admin.aboutLNGbanner.update');


//inform//
// แสดงฟอร์มแก้ไขข้อมูล About Inform (single record) 
Route::get('/admin/aboutinform', [AdminAboutlngController::class, 'edit'])
    ->name('admin.aboutinform.edit');

// บันทึกอัปเดตข้อมูลหลัก (Update)
Route::put('/admin/aboutinform/update/{id}', [AdminAboutlngController::class, 'update'])
    ->name('admin.aboutinform.update');

// บันทึกอัปเดตข้อความย่อย (Text Banner)
Route::put('/admin/aboutinform/text/{id}', [AdminAboutlngController::class, 'text'])
    ->name('admin.aboutinform.text');

// Borad //
//boad banner//
Route::get('/admin/bannerborad', [AdminaboutBannerboardController::class, 'show'])
    ->name('admin.bannerborad.show');
Route::get('/admin/bannerborad/{id}/edit', [AdminaboutBannerboardController::class, 'edit'])
    ->name('admin.bannerborad.edit');
Route::put('/admin/bannerborad/update/{id}', [AdminaboutBannerboardController::class, 'update'])
    ->name('admin.bannerborad.update');
//structure//
Route::get('/admin/structure', [AdminstructuteController::class, 'show'])
    ->name('admin.structure.show');
Route::get('/admin/structure/{id}/edit', [AdminstructuteController::class, 'edit'])
    ->name('admin.structure.edit');
Route::put('/admin/structure/update/{id}', [AdminstructuteController::class, 'update'])
    ->name('admin.structure.update');

// หน้าแสดงรายการ
Route::get('admin/board', [AdminBoardController::class, 'index'])
    ->name('admin.board.index');
// หน้าเพิ่มกรรมการ (GET)
Route::get('admin/board/create', [AdminBoardController::class, 'create'])
    ->name('admin.board.create');
// บันทึกกรรมการใหม่ (POST)
Route::post('admin/board/store', [AdminBoardController::class, 'store'])
    ->name('admin.board.store');
// หน้าแก้ไขกรรมการ (GET)
Route::get('admin/board/{id}/edit', [AdminBoardController::class, 'edit'])
    ->name('admin.board.edit');
// อัปเดตกรรมการ (PUT)
Route::put('admin/board/{id}/update', [AdminBoardController::class, 'update'])
    ->name('admin.board.update');
// ลบกรรมการ (DELETE)
Route::delete('admin/board/{id}/delete', [AdminBoardController::class, 'destroy'])
    ->name('admin.board.destroy');

// ไปหน้าตาราง

Route::get('admin/boarddetail/table/{id}', [AdminBoardController::class, 'table'])
    ->name('admin.boarddetail.table');
//detail

// หน้าเพิ่มกรรมการ (GET)
Route::get('admin/boarddetail/create', [AdminBoardController::class, 'createdetail'])
    ->name('admin.boarddetail.create');
// บันทึกกรรมการใหม่ (POST)
Route::post('admin/boarddetail/store', [AdminBoardController::class, 'storedetail'])
    ->name('admin.boarddetail.store');
// หน้าแก้ไขกรรมการ (GET)
Route::get('admin/boarddetail/{id}/edit', [AdminBoardController::class, 'editdetail'])
    ->name('admin.boarddetail.edit');
// อัปเดตกรรมการ (PUT)
Route::put('admin/boarddetail/{id}/update', [AdminBoardController::class, 'updatedetail'])
    ->name('admin.boarddetail.update');
// ลบกรรมการ (DELETE)
Route::delete('admin/boarddetail/{id}/delete', [AdminBoardController::class, 'destroydetail'])
    ->name('admin.boarddetail.destroy');

//aboutbenefit//
Route::get('/admin/aboutbenefit', [AdminAboutbenefitController::class, 'show'])
    ->name('admin.aboutbenefit.show');
Route::get('/admin/aboutbenefit/{id}/edit', [AdminAboutbenefitController::class, 'edit'])
    ->name('admin.aboutbenefit.edit');
Route::put('/admin/aboutbenefit/update/{id}', [AdminAboutbenefitController::class, 'update'])
    ->name('admin.aboutbenefit.update');
//contentbenefit//
Route::get('/admin/contentbenefit', [AdminbenefitcontentController::class, 'edit'])
    ->name('admin.contentbenefit.edit');
Route::put('/admin/contentbenefit', [AdminbenefitcontentController::class, 'update'])
    ->name('admin.contentbenefit.update');


//procurement//
// แสดงรายการทั้งหมด (index)
Route::get('/admin/announcements', [AnnouncementController::class, 'index'])
     ->name('admin.announcements.index');

// หน้าแสดงฟอร์มสร้าง (GET)
Route::get('/admin/announcements/create', [AnnouncementController::class, 'create'])
     ->name('admin.announcements.create');

// บันทึกประกาศใหม่ (POST)
Route::post('/admin/announcements', [AnnouncementController::class, 'store'])
     ->name('admin.announcements.store');

// หน้าแสดงฟอร์มแก้ไข (GET)
Route::get('/admin/announcements/{announcement}/edit', [AnnouncementController::class, 'edit'])
     ->name('admin.announcements.edit');

// อัปเดตประกาศ (PUT)
Route::put('/admin/announcements/{announcement}', [AnnouncementController::class, 'update'])
     ->name('admin.announcements.update');

// ลบประกาศ (DELETE)
Route::delete('/admin/announcements/{announcement}', [AnnouncementController::class, 'destroy'])
     ->name('admin.announcements.destroy');









Route::get('/pro', [ProcurementController::class, 'index'])->name('procurement.index');
// หน้า HOME PTT //
Route::get('/test', function () {
    return view('admin.service');
});
//Route::post('/register', [AuthController::class, 'register']);
//Route::post('/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    // เพิ่ม route อื่นๆ ที่ต้องการ auth ได้ที่นี่
});

// about us admin//
//company admin // อันนี้บังคับ log in
//Route::middleware(['web', 'auth', 'isAdmin'])
     //->group(function () {
         // GET /admin/company → แสดงฟอร์ม
        // Route::get('/admin/company', [AdminCompanyController::class, 'edit'])
             // ->name('admin.aboutcompany.edit');

         // PUT /admin/company → อัปเดตข้อมูล (ต้องมี @method('PUT') ในฟอร์มด้วย)
         //Route::put('/admin/company', [AdminCompanyController::class, 'update'])
              //->name('admin.aboutcompany.update');
    // });