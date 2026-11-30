<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\EcoMapController;
use App\Http\Controllers\ConservationController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\EcoCommerceController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// 1. General Page Routes
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/resorts', [PageController::class, 'resorts'])->name('resorts');
Route::get('/diving', [PageController::class, 'diving'])->name('diving');
Route::get('/activities', [PageController::class, 'activities'])->name('activities');

// 2. Interactive GIS Eco Map Routes
Route::get('/map', [EcoMapController::class, 'index'])->name('map');
Route::get('/api/spots', [EcoMapController::class, 'getSpots'])->name('api.spots');
Route::post('/api/route', [EcoMapController::class, 'calculateRoute'])->name('api.route');

// 3. Map-Based Conservation Area Routes
Route::get('/conservation', [ConservationController::class, 'index'])->name('conservation');
Route::get('/api/conservation/areas', [ConservationController::class, 'getAreas'])->name('api.conservation.areas');

// 4. Activity Experiences & Booking Routes
Route::get('/experiences', [BookingController::class, 'index'])->name('experiences');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');

// 5. Eco Commerce (UMKM) Marketplace
Route::get('/commerce', [EcoCommerceController::class, 'index'])->name('commerce');

// 6. Impact Dashboard & Certificates
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/dashboard/login', [DashboardController::class, 'login'])->name('traveler.login');
Route::post('/dashboard/register', [DashboardController::class, 'register'])->name('traveler.register');
Route::get('/dashboard/logout', [DashboardController::class, 'logout'])->name('traveler.logout');
Route::match(['get', 'post'], '/certificate', [DashboardController::class, 'generateCertificate'])->name('certificate.generate');

// 7. Education Hub & Article details
Route::get('/education', [PageController::class, 'education'])->name('education');
Route::get('/education/{slug}', [PageController::class, 'articleDetail'])->name('article.detail');

// 8. Language Switcher Route
Route::get('/lang/{locale}', function ($locale) {
    if (in_array($locale, ['id', 'en'])) {
        session(['locale' => $locale]);
    }
    return redirect()->back();
})->name('lang.switch');

// 9. Photo Gallery Route
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');

// 10. Admin Panel Routing
Route::get('/admin', [\App\Http\Controllers\AdminController::class, 'index'])->name('admin');
Route::post('/admin/login', [\App\Http\Controllers\AdminController::class, 'login'])->name('admin.login');
Route::get('/admin/logout', [\App\Http\Controllers\AdminController::class, 'logout'])->name('admin.logout');

Route::post('/admin/settings/update', [\App\Http\Controllers\AdminController::class, 'updateSettings'])->name('admin.settings.update');
Route::post('/admin/bookings/approve-certificate/{id}', [\App\Http\Controllers\AdminController::class, 'approveCertificate'])->name('admin.bookings.approve-certificate');


Route::post('/admin/spot/add', [\App\Http\Controllers\AdminController::class, 'addSpot'])->name('admin.spot.add');
Route::post('/admin/spot/update/{id}', [\App\Http\Controllers\AdminController::class, 'updateSpot'])->name('admin.spot.update');
Route::post('/admin/spot/delete/{id}', [\App\Http\Controllers\AdminController::class, 'deleteSpot'])->name('admin.spot.delete');

// CRUD endpoints for Admin operations
Route::post('/admin/team/add', [\App\Http\Controllers\AdminController::class, 'addTeam'])->name('admin.team.add');
Route::post('/admin/team/update/{id}', [\App\Http\Controllers\AdminController::class, 'updateTeam'])->name('admin.team.update');
Route::post('/admin/team/delete/{id}', [\App\Http\Controllers\AdminController::class, 'deleteTeam'])->name('admin.team.delete');

Route::post('/admin/area/add', [\App\Http\Controllers\AdminController::class, 'addArea'])->name('admin.area.add');
Route::post('/admin/area/update/{id}', [\App\Http\Controllers\AdminController::class, 'updateArea'])->name('admin.area.update');
Route::post('/admin/area/delete/{id}', [\App\Http\Controllers\AdminController::class, 'deleteArea'])->name('admin.area.delete');

Route::post('/admin/package/add', [\App\Http\Controllers\AdminController::class, 'addPackage'])->name('admin.package.add');
Route::post('/admin/package/update/{id}', [\App\Http\Controllers\AdminController::class, 'updatePackage'])->name('admin.package.update');
Route::post('/admin/package/delete/{id}', [\App\Http\Controllers\AdminController::class, 'deletePackage'])->name('admin.package.delete');

Route::post('/admin/article/add', [\App\Http\Controllers\AdminController::class, 'addArticle'])->name('admin.article.add');
Route::post('/admin/article/update/{id}', [\App\Http\Controllers\AdminController::class, 'updateArticle'])->name('admin.article.update');
Route::post('/admin/article/delete/{id}', [\App\Http\Controllers\AdminController::class, 'deleteArticle'])->name('admin.article.delete');

Route::post('/admin/gallery/add', [\App\Http\Controllers\AdminController::class, 'addGalleryItem'])->name('admin.gallery.add');
Route::post('/admin/gallery/update/{id}', [\App\Http\Controllers\AdminController::class, 'updateGalleryItem'])->name('admin.gallery.update');
Route::post('/admin/gallery/delete/{id}', [\App\Http\Controllers\AdminController::class, 'deleteGalleryItem'])->name('admin.gallery.delete');

Route::post('/admin/product/add', [\App\Http\Controllers\AdminController::class, 'addProduct'])->name('admin.product.add');
Route::post('/admin/product/update/{id}', [\App\Http\Controllers\AdminController::class, 'updateProduct'])->name('admin.product.update');
Route::post('/admin/product/delete/{id}', [\App\Http\Controllers\AdminController::class, 'deleteProduct'])->name('admin.product.delete');


