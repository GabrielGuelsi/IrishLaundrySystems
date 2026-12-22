<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\EquipmentController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\Admin;

// Fixed pages. Their titles and descriptions are in config/seo.php.
Route::view('/', 'pages.home')->name('home');
Route::view('/services', 'pages.services')->name('services');
Route::redirect('/solutions', '/services', 301);
Route::view('/preventive-maintenance', 'pages.service-contracts')->name('service-contracts');
Route::redirect('/service-contracts', '/preventive-maintenance', 301);
Route::view('/equipment-rental', 'pages.rental')->name('rental');
Route::redirect('/rental', '/equipment-rental', 301);
Route::view('/repairs-call-outs', 'pages.repairs')->name('repairs');
Route::view('/support-aftercare', 'pages.parts-aftercare')->name('parts-aftercare');
Route::redirect('/parts-aftercare', '/support-aftercare', 301);
Route::view('/sectors', 'pages.sectors')->name('sectors');
Route::view('/sectors/healthcare', 'pages.sector-healthcare')->name('sectors.healthcare');
Route::view('/sectors/hospitality', 'pages.sector-hospitality')->name('sectors.hospitality');
Route::view('/sectors/care-facilities', 'pages.sector-care')->name('sectors.care');
Route::view('/sectors/commercial-industrial', 'pages.sector-commercial')->name('sectors.commercial');
Route::view('/equipment', 'pages.equipment')->name('equipment');
Route::get('/equipment/{category}', [EquipmentController::class, 'category'])->name('equipment.category');
Route::get('/equipment/{category}/{product}', [EquipmentController::class, 'product'])->name('equipment.product');
Route::view('/electrolux-partnership', 'pages.electrolux')->name('electrolux');
Route::view('/about', 'pages.about')->name('about');
Route::view('/contact', 'pages.contact')->name('contact');
Route::post('/contact', [ContactController::class, 'submit'])->middleware('throttle:20,1')->name('contact.submit');
Route::view('/resources', 'pages.resources')->name('resources');
Route::get('/resources/topics/{slug?}', [PostController::class, 'topics'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')->name('resources.topics');
Route::get('/resources/{slug}/download', [PostController::class, 'download'])->middleware('signed:relative')->name('resources.download');
Route::post('/resources/{slug}/download', [LeadController::class, 'download'])->middleware('throttle:20,1')->name('leads.download');
Route::post('/newsletter', [LeadController::class, 'newsletter'])->middleware('throttle:20,1')->name('leads.newsletter');
Route::get('/resources/{slug}', [PostController::class, 'show'])
    ->where('slug', '[a-z0-9]+(?:-[a-z0-9]+)*')->name('resources.show');
Route::redirect('/brand-protection', '/', 301);
Route::view('/request-assessment', 'pages.request-assessment')->name('request-assessment');
Route::view('/privacy-policy', 'pages.privacy')->name('privacy');
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');

// Pages of the old site (2011–2016, seen in the Web Archive) that still have an equivalent today.
foreach ([
    '/about.html' => '/about', '/about.aspx' => '/about', '/aboutus' => '/about',
    '/contact.html' => '/contact', '/contact.aspx' => '/contact',
    '/services.html' => '/services', '/services.aspx' => '/services',
    '/products.html' => '/equipment',
    '/default.htm' => '/', '/FlashIntro/FlashIntro.aspx' => '/',
] as $old => $new) {
    Route::redirect($old, $new, 301);
}

// Admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('login',  [Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:5,1')->name('login.post');

    Route::middleware('admin.auth')->group(function () {
        Route::get('/', fn () => redirect()->route('admin.equipment.index'));
        Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');
        Route::patch('equipment/{equipment}/toggle', [Admin\EquipmentController::class, 'toggleActive'])->name('equipment.toggle');
        Route::resource('equipment', Admin\EquipmentController::class);
        Route::patch('posts/{post}/toggle', [Admin\PostController::class, 'togglePublished'])->name('posts.toggle');
        Route::post('posts/images', [Admin\PostController::class, 'uploadImage'])->name('posts.images');
        Route::resource('posts', Admin\PostController::class);
        Route::resource('categories', Admin\PostCategoryController::class)->only(['index', 'store', 'update', 'destroy']);
        Route::get('leads', [Admin\LeadController::class, 'index'])->name('leads.index');
        Route::get('leads/export', [Admin\LeadController::class, 'export'])->name('leads.export');
        Route::delete('leads/{lead}', [Admin\LeadController::class, 'destroy'])->name('leads.destroy');
        Route::get('integrations', [Admin\IntegrationController::class, 'edit'])->name('integrations.edit');
        Route::put('integrations', [Admin\IntegrationController::class, 'update'])->name('integrations.update');
        Route::get('submissions',       [Admin\SubmissionController::class, 'index'])->name('submissions.index');
        Route::get('submissions/{sub}', [Admin\SubmissionController::class, 'show'])->name('submissions.show');
        Route::delete('submissions/{sub}', [Admin\SubmissionController::class, 'destroy'])->name('submissions.destroy');
    });
});
