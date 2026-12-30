<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Superadm\StateLeaderController;
use App\Http\Controllers\Superadm\LoginController;
use App\Http\Controllers\Superadm\DashboardController;
use App\Http\Controllers\Superadm\ChangePasswordController;
use App\Http\Controllers\Superadm\DhakhalaController; 
use App\Http\Controllers\Superadm\ContactusController; 
use App\Http\Controllers\Superadm\PDFUploadController;  

use App\Http\Controllers\Superadm\OfficerController;
use App\Http\Controllers\Superadm\NavbarController; 
use App\Http\Controllers\Superadm\FamousLocationController; 
use App\Http\Controllers\Superadm\YojnaController; 
use App\Http\Controllers\Superadm\AbhiyansController; 
use App\Http\Controllers\Superadm\SliderController;  
use App\Http\Controllers\Superadm\GallaryController;  
use App\Http\Controllers\Superadm\MarqueeController;  
use App\Http\Controllers\Superadm\WelcomeNoteController;  
use App\Http\Controllers\WebSiteController;
use App\Http\Controllers\FrontwebsitecontactController;


use Illuminate\Support\Facades\Artisan;

// Maintenance route — logged-in admin only
Route::get('/storage-link', function () {
    Artisan::call('storage:link');
    return 'Storage link created successfully!';
})->middleware('SuperAdmin');


Route::post('/frontwebsitecontact', [FrontwebsitecontactController::class, 'store'])->name('frontwebsitecontact.store');
Route::post('/dakhala-store', [WebSiteController::class, 'dakhalaStore'])->name('dakhala.store');
Route::get('/', [WebSiteController::class, 'index'])->name('/');
// full photo / video gallery (the home page shows only the latest few)
Route::get('/gallery/{type}', [WebSiteController::class, 'gallery'])->where('type', 'photos|videos')->name('website.gallery');

Route::get('login', [LoginController::class, 'loginsuper'])->name('login');
Route::post('superlogin', [LoginController::class, 'validateSuperLogin'])->middleware('throttle:5,1')->name('superlogin');

Route::group(['middleware' => ['SuperAdmin']], function () {        

    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/change-password', [ChangePasswordController::class, 'index'])->name('change-password');
    Route::post('/update-password', [ChangePasswordController::class, 'updatePassword'])->name('update-password');

        
    Route::get('/yojna/list', [YojnaController::class, 'list'])->name('yojna.list');
    Route::get('/yojna/add', [YojnaController::class, 'add'])->name('yojna.add');
    Route::post('/yojna/add', [YojnaController::class, 'save'])->name('yojna.save');
    Route::get('/yojna/edit/{encodedId}', [YojnaController::class, 'edit'])->name('yojna.edit');
    Route::post('/yojna/update/', [YojnaController::class, 'update'])->name('yojna.update');
    Route::post('/yojna/delete', [YojnaController::class, 'delete'])->name('yojna.delete');

    Route::get('/abhiyan/list', [AbhiyansController::class, 'index'])->name('abhiyan.list');
    Route::get('/abhiyan/add', [AbhiyansController::class, 'create'])->name('abhiyan.create');
    Route::post('/abhiyan/add', [AbhiyansController::class, 'save'])->name('abhiyan.save');
    Route::get('/abhiyan/edit/{encodedId}', [AbhiyansController::class, 'edit'])->name('abhiyan.edit');
    Route::post('/abhiyan/update/{encodedId}', [AbhiyansController::class, 'update'])->name('abhiyan.update');
    Route::post('/abhiyan/delete', [AbhiyansController::class, 'delete'])->name('abhiyan.delete');
    Route::post('/abhiyan/update-status', [AbhiyansController::class, 'updateStatus'])->name('abhiyan.updatestatus');

    // राज्य: shown on every site of this project
    Route::get('/state-leaders', [StateLeaderController::class, 'list'])->name('state-leaders.list');
    Route::get('/state-leaders/add', [StateLeaderController::class, 'add'])->name('state-leaders.add');
    Route::post('/state-leaders/add', [StateLeaderController::class, 'save'])->name('state-leaders.save');
    Route::get('/state-leaders/{id}/edit', [StateLeaderController::class, 'edit'])->whereNumber('id')->name('state-leaders.edit');
    Route::post('/state-leaders/{id}/update', [StateLeaderController::class, 'update'])->whereNumber('id')->name('state-leaders.update');
    Route::post('/state-leaders/{id}/status', [StateLeaderController::class, 'updateStatus'])->whereNumber('id')->name('state-leaders.status');
    Route::post('/state-leaders/{id}/delete', [StateLeaderController::class, 'delete'])->whereNumber('id')->name('state-leaders.delete');

    Route::get('/officers/list', [OfficerController::class, 'list'])->name('officers.list');
    Route::get('/officers/add', [OfficerController::class, 'add'])->name('officers.add');
    Route::post('/officers/add', [OfficerController::class, 'save'])->name('officers.save');
    Route::get('/officers/edit/{encodedId}', [OfficerController::class, 'edit'])->name('officers.edit');
    Route::post('/officers/update/', [OfficerController::class, 'update'])->name('officers.update');
    Route::post('/officers/delete', [OfficerController::class, 'delete'])->name('officers.delete');

    Route::get('/navbar/list', [NavbarController::class, 'list'])->name('navbar.list');
    Route::get('/navbar/add', [NavbarController::class, 'add'])->name('navbar.add');
    Route::post('/navbar/add', [NavbarController::class, 'save'])->name('navbar.save');
    Route::get('/navbar/edit/{encodedId}', [NavbarController::class, 'edit'])->name('navbar.edit');
    Route::post('/navbar/update/', [NavbarController::class, 'update'])->name('navbar.update');
    Route::post('/navbar/delete', [NavbarController::class, 'delete'])->name('navbar.delete');


    Route::get('/famous-locations/list', [FamousLocationController::class, 'list'])->name('famous-locations.list');
    Route::get('/famous-locations/add', [FamousLocationController::class, 'add'])->name('famous-locations.add');
    Route::post('/famous-locations/add', [FamousLocationController::class, 'save'])->name('famous-locations.save');
    Route::get('/famous-locations/edit/{encodedId}', [FamousLocationController::class, 'edit'])->name('famous-locations.edit');
    Route::post('/famous-locations/update/', [FamousLocationController::class, 'update'])->name('famous-locations.update');
    Route::post('/famous-locations/delete', [FamousLocationController::class, 'delete'])->name('famous-locations.delete');

    Route::get('/slider/list', [SliderController::class, 'list'])->name('slider.list');
    Route::get('/slider/add', [SliderController::class, 'add'])->name('slider.add');
    Route::post('/slider/add', [SliderController::class, 'save'])->name('slider.save');
    Route::get('/slider/edit/{encodedId}', [SliderController::class, 'edit'])->name('slider.edit');
    Route::post('/slider/update/', [SliderController::class, 'update'])->name('slider.update');
    Route::post('/slider/delete', [SliderController::class, 'delete'])->name('slider.delete');

    Route::get('/gallary/list', [GallaryController::class, 'list'])->name('gallary.list');
    Route::get('/gallary/add', [GallaryController::class, 'add'])->name('gallary.add');
    Route::post('/gallary/add', [GallaryController::class, 'save'])->name('gallary.save');
    Route::get('/gallary/edit/{encodedId}', [GallaryController::class, 'edit'])->name('gallary.edit');
    Route::post('/gallary/update/', [GallaryController::class, 'update'])->name('gallary.update');
    Route::post('/gallary/delete', [GallaryController::class, 'delete'])->name('gallary.delete');

    Route::get('/marquee/list', [MarqueeController::class, 'index'])->name('marquee.list');
    Route::get('/marquee/add', [MarqueeController::class, 'create'])->name('marquee.create');
    Route::post('/marquee/add', [MarqueeController::class, 'save'])->name('marquee.save');
    Route::get('/marquee/edit/{encodedId}', [MarqueeController::class, 'edit'])->name('marquee.edit');
    Route::post('/marquee/update/{encodedId}', [MarqueeController::class, 'update'])->name('marquee.update');
    Route::post('/marquee/delete', [MarqueeController::class, 'delete'])->name('marquee.delete');
    Route::post('/marquee/update-status', [MarqueeController::class, 'updateStatus'])->name('marquee.updatestatus');

    

    Route::get('/welcome-note/list', [WelcomeNoteController::class, 'index'])->name('welcome-note.list');
    Route::get('/welcome-note/add', [WelcomeNoteController::class, 'create'])->name('welcome-note.create');
    Route::post('/welcome-note/add', [WelcomeNoteController::class, 'save'])->name('welcome-note.save');
    Route::get('/welcome-note/edit/{encodedId}', [WelcomeNoteController::class, 'edit'])->name('welcome-note.edit');
    Route::post('/welcome-note/update/{encodedId}', [WelcomeNoteController::class, 'update'])->name('welcome-note.update');
    Route::post('/welcome-note/delete', [WelcomeNoteController::class, 'delete'])->name('welcome-note.delete');
    Route::post('/welcome-note/update-status', [WelcomeNoteController::class, 'updateStatus'])->name('welcome-note.updatestatus');



    

    Route::get('/dakhala/list', [DhakhalaController::class, 'index'])->name('dakhala.list');
    // Route::get('/dakhala/add', [DhakhalaController::class, 'create'])->name('dakhala.create');
    // Route::post('/dakhala/add', [DhakhalaController::class, 'save'])->name('dakhala.save');
    // Route::get('/dakhala/edit/{encodedId}', [DhakhalaController::class, 'edit'])->name('dakhala.edit');
    // Route::post('/dakhala/update/{encodedId}', [DhakhalaController::class, 'update'])->name('dakhala.update');
    // Route::post('/dakhala/delete', [DhakhalaController::class, 'delete'])->name('dakhala.delete');
    Route::post('/dakhala/update-status', [DhakhalaController::class, 'updateStatus'])->name('dakhala.updatestatus');

    Route::get('/contact/list', [ContactusController::class, 'index'])->name('contact.list');
    // Route::get('/contact/add', [ContactusController::class, 'create'])->name('contact.create');
    // Route::post('/contact/add', [ContactusController::class, 'save'])->name('contact.save');
    // Route::get('/contact/edit/{encodedId}', [ContactusController::class, 'edit'])->name('contact.edit');
    // Route::post('/contact/update/{encodedId}', [ContactusController::class, 'update'])->name('contact.update');
    // Route::post('/contact/delete', [ContactusController::class, 'delete'])->name('contact.delete');
    Route::post('/contact/update-status', [ContactusController::class, 'updateStatus'])->name('contact.updatestatus');



    Route::get('/pdfupload/list', [PDFUploadController::class, 'list'])->name('pdfupload.list');
    Route::get('/pdfupload/add', [PDFUploadController::class, 'add'])->name('pdfupload.add');
    Route::post('/pdfupload/add', [PDFUploadController::class, 'save'])->name('pdfupload.save');
    Route::get('/pdfupload/edit/{encodedId}', [PDFUploadController::class, 'edit'])->name('pdfupload.edit');
    Route::post('/pdfupload/update/', [PDFUploadController::class, 'update'])->name('pdfupload.update');
    Route::post('/pdfupload/delete', [PDFUploadController::class, 'delete'])->name('pdfupload.delete');




    Route::get('logout', [LoginController::class, 'logout'])->name('logout');

});
