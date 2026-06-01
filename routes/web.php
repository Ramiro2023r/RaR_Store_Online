<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\BannerController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Web\Blog\PostController as BlogPostController;
use App\Http\Controllers\Web\CartController;
use App\Http\Controllers\Web\CatalogController;
use App\Http\Controllers\Web\CheckoutController;
use App\Http\Controllers\Web\ContactController;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\SearchController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

// WEB PÚBLICA
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalogo/{categoria?}', [CatalogController::class, 'index'])->name('catalog.index');
Route::get('/producto/{producto:slug}', [CatalogController::class, 'show'])->name('catalog.show');
Route::get('/contacto', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contacto', [ContactController::class, 'send'])->name('contact.send');
Route::get('/api/buscar', [SearchController::class, 'suggest'])->name('api.search');

Route::post('/api/producto/{producto}/whatsapp-click', function (Product $producto) {
    $producto->increment('whatsapp_clicks');
    return response()->json(['ok' => true]);
})->name('api.whatsapp.click');

Route::get('/blog', [BlogPostController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogPostController::class, 'show'])->name('blog.show');

// CARRITO
Route::get('/carrito', [CartController::class, 'index'])->name('cart.index');
Route::post('/carrito/agregar', [CartController::class, 'add'])->name('cart.add');
Route::post('/carrito/actualizar', [CartController::class, 'update'])->name('cart.update');
Route::delete('/carrito/eliminar/{productId}', [CartController::class, 'remove'])->name('cart.remove');
Route::get('/api/carrito/contar', [CartController::class, 'count'])->name('cart.count');

// CHECKOUT
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
Route::post('/checkout/cupon', [CheckoutController::class, 'applyCoupon'])->name('checkout.coupon.apply');
Route::get('/checkout/cupon/eliminar', [CheckoutController::class, 'removeCoupon'])->name('checkout.coupon.remove');
Route::get('/checkout/gracias/{order}', [CheckoutController::class, 'thankyou'])->name('checkout.thankyou');
Route::get('/checkout/pago/{order}', [CheckoutController::class, 'payment'])->name('checkout.payment');
Route::post('/checkout/pago/{order}', [CheckoutController::class, 'storePayment'])->name('checkout.payment.store');

// LOGIN ADMIN
Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login']);
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

// PANEL ADMIN (protegido)
Route::prefix('admin')->middleware('admin')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::resource('categorias', CategoryController::class)->names('admin.categorias');
    Route::resource('productos', ProductController::class)->names('admin.productos');
    Route::delete('productos/imagen/{id}', [ProductController::class, 'destroyImage'])->name('admin.productos.imagen.destroy');

    // Rutas solo para admin (no editor)
    Route::middleware('admin:admin')->group(function () {
        Route::resource('banners', BannerController::class)->names('admin.banners');
        Route::resource('posts', AdminPostController::class)->names('admin.posts');
        Route::resource('testimonials', TestimonialController::class)->names('admin.testimonials');
        Route::resource('coupons', CouponController::class)->names('admin.coupons');
        Route::get('configuracion', [SettingController::class, 'index'])->name('admin.settings.index');
        Route::post('configuracion', [SettingController::class, 'update'])->name('admin.settings.update');
        Route::resource('usuarios', UserController::class)->names('admin.usuarios');

        // Pedidos
        Route::get('pedidos', [OrderController::class, 'index'])->name('admin.pedidos.index');
        Route::get('pedidos/{order}', [OrderController::class, 'show'])->name('admin.pedidos.show');
        Route::post('pedidos/{order}/estado', [OrderController::class, 'updateStatus'])->name('admin.pedidos.status');
        Route::post('pedidos/{order}/pago/verificar', [OrderController::class, 'verifyPayment'])->name('admin.pedidos.pago.verificar');
    });
});
