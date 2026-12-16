<?php
use App\Http\Controllers\SiteController;
use App\Http\Controllers\MarketController;
use App\Http\Controllers\CountryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\StatsController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\TrackVisit;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\FilterController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ProfileController;


Route::resource('product', ProductController::class);
Route::resource('order', OrderController::class);


Route::middleware('auth')->group(function () {
    Route::get('/blog/admin', [BlogController::class, 'admin'])
        ->name('blog.admin');
    Route::get('/blog/{blog}/tags', [
        BlogController::class, 'tags'
    ])->name('blog.tags');
    Route::post('/blog/{blog}/tags', [
        BlogController::class, 'tagsStore'
    ])->name('blog.tags.store');
    Route::resource('filters', FilterController::class);
    Route::resource('blog', BlogController::class)
        ->except(['index', 'show']);
    Route::resource('filters', FilterController::class)
        ->except(['show']);
    Route::get('/users', [
        UserController::class, 'index'
    ])->name('users.index');
    Route::get('/users', [
        UserController::class, 'index'
    ])->name('users.index');
    Route::get('/profile', [
        ProfileController::class, 'edit'
    ])->name('profile.edit');
    Route::patch('/profile', [
        ProfileController::class, 'update'
    ])->name('profile.update');
    Route::delete('/profile', [
        ProfileController::class, 'destroy'
    ])->name('profile.destroy');
    Route::post(
        '/product/{product}/translate',
        [ProductController::class, 'translate']
    )->name('product.translate');
    Route::get(
        '/product/{product}/edit',
        [ProductController::class, 'edit']
    )->name('product.edit');
    Route::put(
        '/product/{product}/edit',
        [ProductController::class, 'edit']
    )->name('product.update');
    Route::put(
        '/order/{order}/edit',
        [OrderController::class, 'edit']
    )->name('order.update');
    Route::get(
        '/order/{order}/edit',
        [OrderController::class, 'edit']
    )->name('order.edit');
    Route::get(
        '/order/{order}/',
        [OrderController::class, 'show']
    )->name('order.show');
    Route::get(
        '/order/',
        [OrderController::class, 'index']
    )->name('order.index');

});

Route::resource('filter', FilterController::class)
->except(['show']);

// Публічні маршрути
Route::get('/blog', [
    BlogController::class, 'index'
])->name('blog.index');

Route::get('/blog/{blog}', [
    BlogController::class, 'show'
])->name('blog.show');

Route::get(
    '/product/search',
    [ProductController::class, 'search']
)->name('product.search');

Route::resource(
    'country',
    CountryController::class
);

Route::get(
    '/stats/detail',
    [StatsController::class, 'detail']
)->name('stats.detail');

Route::get(
    '/stats/devices',
    [StatsController::class, 'deviceStatics']
)->name('stats.devices');

Route::get(
    '/stats/searches',
    [StatsController::class, 'searchStatics']
)->name('stats.searches');

Route::get(
    '/stats/redirects',
    [StatsController::class, 'redirectStatics']
)->name('stats.redirects');

Route::get(
    '/say/{message?}',
    [SiteController::class, 'say']
)->name('site.say');

Route::view(
    '/about',
    'site.about'
)->name('site.about');

Route::view(
    '/contact',
    'site.contact'
)->name('site.contact');

Route::get('/', function () {
    return view('welcome');
});



Route::get(
    '/entry',
    [SiteController::class, 'entry']
)->name('entry.form');

Route::post(
    '/entry',
    [SiteController::class, 'entryStore']
)->name('entry.store');


Route::get('/stats',[StatsController::class, 'pages'])->name('stats.pages');

Route::view('/dashboard', 'dashboard')
->middleware('auth')
->name('dashboard');

require __DIR__ . '/auth.php';
