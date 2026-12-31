<?php

use App\Http\Controllers\Admin\AdminReviewController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinationController;
use App\Http\Controllers\Admin\OfferController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SupplierController;
use App\Http\Controllers\Admin\TravelPackageController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Public\UserReviewController;
use App\Http\Controllers\Public\PublicOfferController;
use App\Http\Controllers\Public\PublicBlogController;
use Illuminate\Support\Facades\Route;
use App\Models\BlogPost;
use App\Models\Offer;

// ======= Pagina Web ====== //
// Inicio
Route::get('/', function () {
    return view('public.home');
})->name('home');

// Nosotros
Route::get('/nosotros', function (){
    return view('public.about');
})->name('about');

// Reviews
Route::get('/reviews', [UserReviewController::class, 'index'])->name('review');
Route::post('/reviews', [UserReviewController::class, 'addReview'])->name('addreview');

// Blog
Route::get('/articulos', [PublicBlogController::class, 'index'])->name('blog');
Route::get('/articulos/{id}', [PublicBlogController::class, 'show'])->whereNumber('id')->name('blog.show');

// Destinos
Route::get('/nacional', function () {
    return view('public.national');
})->name('national');

Route::get('/internacional', function (){
    return view('public.international');
})->name('international');

Route::get('/hoteleria', function (){
    return view('public.hospitality');
})->name('hospitality');

// Ofertas
Route::get('/ofertas', [PublicOfferController::class, 'index'])->name('offers.index');
Route::get('/ofertas/{offer}/imagen', [PublicOfferController::class, 'image'])->whereNumber('offer')->name('offers.image');
Route::get('/ofertas/{offer}', [PublicOfferController::class, 'show'])->whereNumber('offer')->name('offers.show');

// Contacto
Route::get('/contacto', function () {
    return view('public.contact');
})->name('contact');

// Inicio y cierre de sesion
Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');
Route::put('/login/{email}', [LoginController::class, 'update'])->name('login.update');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function(){
    // Dashboard
    Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Ofertas
    Route::get('ofertas/crear', [OfferController::class, 'create'])->name('ofertas.create');
    Route::get('ofertas/{offer}/editar', [OfferController::class, 'edit'])->name('ofertas.edit');
    Route::get('ofertas/{offer}/imagen', [OfferController::class, 'image'])->name('ofertas.image');
    Route::resource('ofertas', OfferController::class)->parameters([
        'ofertas' => 'offer'
    ])->only(['index', 'store', 'update', 'destroy']);

    // Blog
    Route::get('/articulos', [BlogPostController::class, 'index'])->name('blog.index');
    Route::get('/articulos/crear', [BlogPostController::class, 'create'])->name('blog.create');
    Route::post('/articulos', [BlogPostController::class, 'store'])->name('blog.store');
    Route::get('/articulos/{post}/editar', [BlogPostController::class, 'edit'])->name('blog.edit');
    Route::patch('/articulos/{post}', [BlogPostController::class, 'update'])->name('blog.update');
    Route::delete('/articulos/{post}', [BlogPostController::class, 'destroy'])->name('blog.destroy');

    // Suppliers
    Route::resource('proveedores', SupplierController::class)->parameters([
        'proveedores' => 'supplier',
    ])->only(['index', 'store', 'update', 'destroy']);

    // Users
    Route::resource('usuarios', UserController::class)->parameters([
        'usuarios' => 'user',
    ])->names('users')->only(['index', 'store', 'update', 'destroy']);

    // Settings
    Route::get('/configuracion', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/configuracion/general', [SettingController::class, 'updateGeneral'])->name('settings.general.update');
    Route::put('/configuracion/redes-sociales', [SettingController::class, 'updateSocialMedia'])->name('settings.social.update');
    Route::put('/configuracion/logotipo', [SettingController::class, 'updateLogo'])->name('settings.logo.update');

    Route::get('/reseñas', [AdminReviewController::class, 'index'])->name('reviews');
    Route::put('/reseñas/{id}', [AdminReviewController::class, 'changeStatus'])->name('change.status.review');
    Route::delete('/reseñas/{id}', [AdminReviewController::class, 'destroy'])->name('review.destroy');

    // =============== ELIMINAR INICIO =============== //
    // Destination
    Route::resource('destinos', DestinationController::class)->parameters([
        'destinos' => 'destination',
    ])->only(['index', 'create', 'store']);

    Route::resource('paquetes', TravelPackageController::class)->parameters([
        'paquetes' => 'travelPackage',
    ])->only(['index','create','store','destroy',]);

    Route::get('/blog', [BlogPostController::class, 'indexEntry'])->name('blog.entry');
    // =============== ELIMINAR FIN =============== //
});

Route::get('/sitemap.xml', function () {
    $baseUrl = rtrim(config('app.url'), '/');

    $paginas = collect([
        'home',
        'about',
        'review',
        'blog',
        'national',
        'international',
        'hospitality',
        'offers.index',
        'contact',
    ])->map(fn (string $nombre) => route($nombre, [], false));

    $articulos = BlogPost::query()
        ->where('status', 'published')
        ->where('published_at', '<=', now())
        ->pluck('id')
        ->map(fn ($id) => route('blog.show', ['id' => $id], false));

    $ofertas = Offer::query()
        ->visible()
        ->pluck('id')
        ->map(fn ($id) => route('offers.show', ['offer' => $id], false));

    $urls = $paginas
        ->concat($articulos)
        ->concat($ofertas)
        ->map(fn (string $ruta) => $baseUrl . '/' . ltrim($ruta, '/'))
        ->unique()
        ->values();

    return response()->view('sitemap', ['urls' => $urls], 200, [
        'Content-Type' => 'application/xml; charset=UTF-8',
    ]);
})->name('sitemap');