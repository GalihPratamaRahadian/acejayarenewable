<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WebController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\PacketController;
use App\Http\Controllers\Customer\FaqController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\PaymentController;
use App\Http\Controllers\Customer\UserController;
use App\Http\Controllers\Resume\ResumeController;
use App\Http\Controllers\Admin\SolarLogController;
use App\Http\Controllers\Admin\PromotionController;
use App\Http\Controllers\Customer\ProfileController;
use App\Http\Controllers\Teknisi\TecnicianController;
use App\Http\Controllers\Customer\CallCenterController;
use App\Http\Controllers\Teknisi\InfoInstallController;
use App\Http\Controllers\Teknisi\NotificationController;
use App\Http\Controllers\Customer\RequireStatusController;
use App\Http\Controllers\Customer\PaymentCustomerController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirect root ke halaman utama
Route::redirect('/', '/home');

// Halaman utama (public)
Route::get('/home', [WebController::class, 'mainIndex'])->name('home');

// Halaman paket
Route::get('/paket', [WebController::class, 'packetIndex'])->name('packet');

//Halaman tentang
Route::get('/tentang-kami', [WebController::class, 'profileIndex'])->name('profile');

// Halaman persyaratan
Route::prefix('agreement')->group(function () {
    Route::get('/', [WebController::class, 'agreementIndex'])->name('agreement');
});

// Form registrasi
Route::prefix('access-register')->group(function () {
    Route::get('/', [RegisterController::class, 'accessRegisterIndex'])->name('access_register');
    Route::post('save', [RegisterController::class, 'saveRegister'])->name('access_register.save');
});

/*
|--------------------------------------------------------------------------
| Authentication Routes (Custom Login & Logout)
|--------------------------------------------------------------------------
*/

// Menonaktifkan route default login/logout dari Auth::routes
Auth::routes([
    'login' => false,
    'logout' => false,
]);

// Login custom (POST)
Route::post('/login', [LoginController::class, 'login'])->name('login');
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login.form');


// Logout custom (POST)
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware('isAdmin')->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin');

    Route::prefix('user')->group(function () {
        Route::get('/', [AdminController::class, 'userIndex'])->name('admin.user');
        Route::get('{user}/get', [AdminController::class, 'userGet'])->name('admin.user.get');
        Route::post('store', [AdminController::class, 'userStore'])->name('admin.user.store');
        Route::put('{user}/update', [AdminController::class, 'userUpdate'])->name('admin.user.update');
        Route::delete('{user}/destroy', [AdminController::class, 'userDestroy'])->name('admin.user.destroy');
    });

    Route::prefix('access-control-device')->group(function () {
        Route::get('/', [AdminController::class, 'AccessControlDeviceIndex'])->name('admin.access-control-device');
        Route::get('{AccessControlDevice}/get', [AdminController::class, 'AccessControlDeviceGet'])->name('admin.access-control-device.get');
        Route::post('store', [AdminController::class, 'AccessControlDeviceStore'])->name('admin.access-control-device.store');
        Route::put('{AccessControlDevice}/update', [AdminController::class, 'AccessControlDeviceUpdate'])->name('admin.access-control-device.update');
        Route::delete('{AccessControlDevice}/destroy', [AdminController::class, 'AccessControlDeviceDestroy'])->name('admin.access-control-device.destroy');
    });

    Route::prefix('people')->group(function () {
        Route::get('/', [AdminController::class, 'peopleIndex'])->name('admin.people');
        Route::get('{customer}/get', [AdminController::class, 'peopleGet'])->name('admin.people.get');
        Route::post('store', [AdminController::class, 'peopleStore'])->name('admin.people.store');
        Route::put('{people}/update', [AdminController::class, 'peopleUpdate'])->name('admin.people.update');
        Route::delete('{people}/destroy', [AdminController::class, 'peopleDestroy'])->name('admin.people.destroy');
        Route::post('{customer}/approve', [AdminController::class, 'approve'])->name('admin.people.approve');
        Route::post('{customer}/reject', [AdminController::class, 'reject'])->name('admin.people.reject');
    });

    Route::prefix('packet')->group(function () {
        Route::get('/', [PacketController::class, 'packetIndex'])->name('admin.packet');
        Route::get('{packet}/get', [PacketController::class, 'getPacket'])->name('admin.packet.get');
        Route::post('store', [PacketController::class, 'packetStore'])->name('admin.packet.store');
        Route::put('{packet}/update', [PacketController::class, 'packetUpdate'])->name('admin.packet.update');
        Route::delete('{packet}/destroy', [PacketController::class, 'packetDestroy'])->name('admin.packet.destroy');
    });

    Route::prefix('gallery')->group(function () {
       Route::get('/', [GalleryController::class, 'galleryIndex'])->name('admin.gallery');
       Route::post('store', [GalleryController::class, 'galleryStore'])->name('admin.gallery.store');
       Route::delete('{gallery}/destroy', [GalleryController::class, 'galleryDestroy'])->name('admin.gallery.destroy');
       Route::put('{gallery}/update', [GalleryController::class, 'galleryUpdate'])->name('admin.gallery.update');
       Route::get('{gallery}/get', [GalleryController::class, 'galleryGet'])->name('admin.gallery.get');
    });

    Route::prefix('promotion')->group(function () {
        Route::get('/', [PromotionController::class, 'promotionIndex'])->name('admin.promotion');
        Route::get('{promotion}/get', [PromotionController::class, 'getPromotion'])->name('admin.promotion.get');
        Route::post('store', [PromotionController::class, 'promotionStore'])->name('admin.promotion.store');
        Route::put('{promotion}/update', [PromotionController::class, 'promotionUpdate'])->name('admin.promotion.update');
        Route::delete('{promotion}/destroy', [PromotionController::class, 'promotionDestroy'])->name('admin.promotion.destroy');
    });

    Route::prefix('payment')->group(function () {
        Route::get('/', [PaymentController::class, 'paymentIndex'])->name('admin.payment');
        Route::get('{payment}/get', [PaymentController::class, 'getPayment'])->name('admin.payment.get');
        Route::post('store', [PaymentController::class, 'paymentStore'])->name('admin.payment.store');
        Route::put('{payment}/update', [PaymentController::class, 'paymentUpdate'])->name('admin.payment.update');
        Route::delete('{payment}/destroy', [PaymentController::class, 'paymentDestroy'])->name('admin.payment.destroy');
    });

    Route::prefix('resume')->group(function () {
        Route::get('/', [ResumeController::class, 'resumeIndex'])->name('admin.resume');
    });
    Route::prefix('solar')->group(function () {
        Route::get('/', [SolarLogController::class, 'solarLogIndex'])->name('admin.solar_log');
        Route::post('/store', [SolarLogController::class, 'solarLogStore'])->name('admin.solar_log.store');
        Route::post('/update/{solarLog}', [SolarLogController::class, 'solarLogUpdate'])->name('admin.solar_log.update');
        Route::delete('/destroy/{solarLog}', [SolarLogController::class, 'solarLogDestroy'])->name('admin.solar_log.destroy');
        Route::get('/get/{solarLog}', [SolarLogController::class, 'solarLogGet'])->name('admin.solar_log.get');
        Route::get('solar-logs/data', [SolarLogController::class, 'getData'])->name('admin.solar_logs.data');
    });
});

/*
|--------------------------------------------------------------------------
| User Routes
|--------------------------------------------------------------------------
*/

Route::prefix('customer')->middleware('isCustomer')->group(function () {
    Route::get('/', [UserController::class, 'userIndex'])->name('customer');

    Route::prefix('change-profile')->group(function () {
        Route::get('/', [ProfileController::class, 'profileIndex'])->name('customer.change_profile');
        Route::post('store', [UserController::class, 'changeProfileStore'])->name('customer.change_profile.store');
    });

    Route::prefix('call-center')->group(function () {
        Route::get('/', [CallCenterController::class, 'callCenterIndex'])->name('customer.call_center');
    });

    Route::prefix('faq')->group(function () {
        Route::get('/', [FaqController::class, 'faqIndex'])->name('customer.faq');
    });

    Route::prefix('payment')->group(function () {
        Route::get('/', [PaymentCustomerController::class, 'paymentIndex'])->name('customer.payment');
        Route::post('store', [PaymentCustomerController::class, 'paymentStore'])->name('customer.payment.store');
    });

    Route::prefix('require-status')->group(function () {
        Route::get('/', [RequireStatusController::class, 'requireStatusIndex'])->name('customer.require_status');
    });
});

/*
|--------------------------------------------------------------------------
| Tecnician Routes
|--------------------------------------------------------------------------
*/

Route::prefix('teknisi')->middleware('isTechnician')->group(function () {
    Route::get('/', [TecnicianController::class, 'index'])->name('teknisi');

    Route::prefix('info-install')->group(function () {
        Route::get('/', [InfoInstallController::class, 'infoInstallIndex'])->name('teknisi.info_install');
        Route::post('store', [InfoInstallController::class, 'infoInstallStore'])->name('teknisi.info_install.store');
    });

    Route::prefix('info-uninstall')->group(function () {
        Route::get('/', [NotificationController::class, 'uninstallIndex'])->name('teknisi.info_uninstall');
    });
});
