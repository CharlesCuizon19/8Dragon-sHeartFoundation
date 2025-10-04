<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\BannersController;
use App\Http\Controllers\BlogsController;
use App\Http\Controllers\ContactsController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CampaignGalleriesController;
use App\Http\Controllers\DonationsController;
use App\Http\Controllers\NewslettersController;
use App\Http\Controllers\GalleriesController;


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

// Authentication Routes
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    // CMS Page routes (just return Blade views)
    Route::get('/admin/homepageBanner/createbanner', [PageController::class, 'cms_createBanner'])->name('cms.homepagebanner');
    Route::get('/admin/homepageBanner/updatebanner/{id}', [PageController::class, 'cms_updateBanner'])->name('cms.homepagebannerUpdate');

    Route::get('/admin/blogs/createblog', [PageController::class, 'cms_createBlog'])->name('cms.createBlog');
    Route::get('/admin/blogs/updateblog/{id}', [PageController::class, 'cms_updateBlog'])->name('cms.updateBlog');

    Route::get('/admin/gallery/creategallery', [PageController::class, 'cms_createGallery'])->name('cms.createGallery');
    Route::get('/admin/gallery/updategallery/{id}', [PageController::class, 'cms_updateGallery'])->name('cms.updateGallery');

    Route::get('/admin/user-management/createuser', [PageController::class, 'cms_createUser'])->name('cms.createUser');
    Route::get('/admin/user-management/updateuser/{id}', [PageController::class, 'cms_updateUser'])->name('cms.updateUser');

    Route::get('/admin/campaign-gallery/create-campaign-gallery', [PageController::class, 'cms_createCampaignGallery'])->name('cms.createCampaignGallery');
    Route::get('/admin/campaign-gallery/update-campaign-gallery/{id}', [PageController::class, 'cms_updateCampaignGallery'])->name('cms.updateCampaignGallery');

    // Banner CRUD routes
    Route::get('/admin/homepageBanner', [BannersController::class, 'index'])->name('homepageBanner.show');
    Route::post('/admin/homepageBanner', [BannersController::class, 'store'])->name('store.homepageBanner');
    Route::put('/admin/homepageBanner/{id}', [BannersController::class, 'update'])->name('update.homepageBanner');
    Route::delete('/admin/homepageBanner/{id}', [BannersController::class, 'destroy'])->name('delete.homepageBanner');

    // Blog CRUD routes
    Route::get('/admin/blogs', [BlogsController::class, 'index'])->name('show.blogs');
    Route::post('/admin/blogs/createBlog', [BlogsController::class, 'store'])->name('store.blog');
    Route::put('/admin/blogs/updateBlog/{id}', [BlogsController::class, 'update'])->name('update.blog');
    Route::delete('/admin/blogs/{id}', [BlogsController::class, 'destroy'])->name('delete.blog');

    // Gallery CRUD routes
    Route::get('/admin/gallery', [GalleriesController::class, 'index'])->name('show.gallery');
    Route::post('/admin/gallery/create', [GalleriesController::class, 'store'])->name('store.gallery');
    Route::put('/admin/gallery/update/{id}', [GalleriesController::class, 'update'])->name('update.gallery');
    Route::delete('/admin/gallery/{id}', [GalleriesController::class, 'destroy'])->name('delete.gallery');

    // Campaign Gallery CRUD routes
    Route::get('/admin/campaign-gallery', [CampaignGalleriesController::class, 'index'])->name('show.campaign-gallery');
    Route::post('/admin/campaign-gallery/create', [CampaignGalleriesController::class, 'store'])->name('store.campaign-gallery');
    Route::put('/admin/campaign-gallery/update/{id}', [CampaignGalleriesController::class, 'update'])->name('update.campaign-gallery');
    Route::delete('/admin/campaign-gallery/{id}', [CampaignGalleriesController::class, 'destroy'])->name('delete.campaign-gallery');

    // Contact Us
    Route::get('/admin/messages', [ContactsController::class, 'index'])->name('show.messages');
    Route::post('/admin/messages', [ContactsController::class, 'store'])->name('store.message');
    Route::delete('/admin/messages/{id}', [ContactsController::class, 'destroy'])->name('delete.message');

    // Dontations
    Route::get('/admin/donations', [DonationsController::class, 'index'])->name('show.donations');
    Route::delete('/admin/donations/{id}', [DonationsController::class, 'destroy'])->name('delete.donations');

    // User Management
    // Route::get('/admin/users', [UsersController::class, 'index'])->name('show.users');
    // Route::post('/admin/users', [UsersController::class, 'store'])->name('store.user');
    // Route::post('/admin/users/{id}', [UsersController::class, 'update'])->name('update.user');
    // Route::delete('/admin/users/{id}', [UsersController::class, 'destroy'])->name('delete.user');

    // User Management
    Route::get('/admin/users', [UsersController::class, 'index'])->name('show.users');
    Route::post('/admin/users', [UsersController::class, 'store'])->name('store.user');
    Route::post('/admin/users/{id}', [UsersController::class, 'update'])->name('update.user');
    Route::delete('/admin/users/{id}', [UsersController::class, 'destroy'])->name('delete.user');

    // Newsletter
    Route::get('/admin/newsletters', [NewslettersController::class, 'index'])->name('show.newsletters');
    Route::delete('/admin/newsletters/{id}', [NewslettersController::class, 'destroy'])->name('delete.newsletter');
});

Route::post('/admin/donations', [DonationsController::class, 'store'])->name('store.donations');
Route::post('/admin/newsletters', [NewslettersController::class, 'store'])->name('store.newsletter');

// HOME
Route::get('/', [PageController::class, 'home'])->name('home');

// ABOUT US
Route::get('/about-us', [PageController::class, 'about_us'])->name('about-us');

// GET INVOLVE - DONATIONS
Route::get('/get-involve/donation', [PageController::class, 'donation'])->name('donation.show');
Route::get('/get-involve/donation/scholar-donation', [PageController::class, 'scholar_donation'])->name('scholar-donation.show');
Route::get('/get-involve/donation/school-supplies-donation', [PageController::class, 'school_supplies_donation'])->name('school-supplies-donation.show');
// Route::get('/get-involve/donation/scholar-donation/payment-details', [PageController::class, 'payment_details'])->name('payment-details.show');
// Route::get('/get-involve/donation/scholar-donation/donation-summary', [PageController::class, 'donation_summary'])->name('donation-summary.show');

// GET INVOLVE - CAMPAIGN GALLERY
Route::get('/get-involve/campaign-gallery', [PageController::class, 'campaign_gallery'])->name('campaign-gallery.show');
Route::get('/get-involve/campaign-gallery/campaign/{id}', [PageController::class, 'campaign'])->name('campaign.show');

// NEWS
Route::get('/news', [PageController::class, 'news'])->name('news.show');
Route::get('/news/{id}', [PageController::class, 'news_details'])->name('news.details');

// GALLERY
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery.show');

// CONTACT US
Route::get('/contact-us', [PageController::class, 'contact_us'])->name('contact-us.show');
