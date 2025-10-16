<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductReviewController;
use App\Http\Controllers\PostCommentController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\PayPalController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;
use UniSharp\LaravelFilemanager\Lfm;

/*
|--------------------------------------------------------------------------
| Tiện ích hệ thống
|--------------------------------------------------------------------------
*/

// Xóa cache
Route::get('cache-clear', function () {
    Artisan::call('optimize:clear');
    session()->flash('success', 'Đã xóa bộ nhớ đệm thành công.');
    return redirect()->back();
})->name('cache.clear');

// Tạo liên kết storage
Route::get('storage-link', [AdminController::class, 'storageLink'])->name('storage.link');

/*
|--------------------------------------------------------------------------
| Xác thực người dùng (Auth)
|--------------------------------------------------------------------------
*/

Auth::routes(['register' => false]);

// Đăng nhập & đăng ký người dùng
Route::get('user/login', [FrontendController::class, 'login'])->name('login.form');
Route::post('user/login', [FrontendController::class, 'loginSubmit'])->name('login.submit');
Route::get('user/logout', [FrontendController::class, 'logout'])->name('user.logout');

Route::get('user/register', [FrontendController::class, 'register'])->name('register.form');
Route::post('user/register', [FrontendController::class, 'registerSubmit'])->name('register.submit');

// Reset mật khẩu
Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');

// Đăng nhập bằng mạng xã hội
Route::get('login/{provider}', [LoginController::class, 'redirect'])->name('login.redirect');
Route::get('auth/{provider}/callback', [LoginController::class, 'Callback'])->name('login.callback');

/*
|--------------------------------------------------------------------------
| Giao diện người dùng (Frontend)
|--------------------------------------------------------------------------
*/

// Trang chính
Route::get('/', [FrontendController::class, 'home'])->name('home');
Route::get('/home', [FrontendController::class, 'index'])->name('frontend.home');

// Trang giới thiệu, liên hệ
Route::get('/about-us', [FrontendController::class, 'aboutUs'])->name('about-us');
Route::get('/contact', [FrontendController::class, 'contact'])->name('contact');
Route::post('/contact/message', [MessageController::class, 'store'])->name('contact.store');

// Sản phẩm
Route::get('product-detail/{slug}', [FrontendController::class, 'productDetail'])->name('product-detail');
Route::post('product/search', [FrontendController::class, 'productSearch'])->name('product.search');
Route::get('product-cat/{slug}', [FrontendController::class, 'productCat'])->name('product-cat');
Route::get('product-sub-cat/{slug}/{sub_slug}', [FrontendController::class, 'productSubCat'])->name('product-sub-cat');
Route::get('product-brand/{slug}', [FrontendController::class, 'productBrand'])->name('product-brand');

// Danh sách sản phẩm
Route::get('product-grids', [FrontendController::class, 'productGrids'])->name('product-grids');
Route::get('product-lists', [FrontendController::class, 'productLists'])->name('product-lists');
Route::match(['get', 'post'], 'filter', [FrontendController::class, 'productFilter'])->name('shop.filter');

/*
|--------------------------------------------------------------------------
| Giỏ hàng và Thanh toán
|--------------------------------------------------------------------------
*/

Route::middleware(['user'])->group(function () {
    Route::get('/add-to-cart/{slug}', [CartController::class, 'addToCart'])->name('add-to-cart');
    Route::post('/add-to-cart', [CartController::class, 'singleAddToCart'])->name('single-add-to-cart');
    Route::get('/checkout', [CartController::class, 'checkout'])->name('checkout');
});

Route::get('cart', fn() => view('frontend.pages.cart'))->name('cart');
Route::get('cart-delete/{id}', [CartController::class, 'cartDelete'])->name('cart-delete');
Route::post('cart-update', [CartController::class, 'cartUpdate'])->name('cart.update');
Route::post('cart/order', [OrderController::class, 'store'])->name('cart.order');

/*
|--------------------------------------------------------------------------
| Yêu thích & Đơn hàng
|--------------------------------------------------------------------------
*/

Route::get('wishlist', fn() => view('frontend.pages.wishlist'))->name('wishlist');
Route::middleware(['user'])->group(function () {
    Route::get('wishlist/{slug}', [WishlistController::class, 'wishlist'])->name('add-to-wishlist');
});
Route::get('wishlist-delete/{id}', [WishlistController::class, 'wishlistDelete'])->name('wishlist-delete');

Route::get('order/pdf/{id}', [OrderController::class, 'pdf'])->name('order.pdf');
Route::get('income', [OrderController::class, 'incomeChart'])->name('product.order.income');
Route::get('product/track', [OrderController::class, 'orderTrack'])->name('order.track');
Route::post('product/track/order', [OrderController::class, 'productTrackOrder'])->name('product.track.order');

/*
|--------------------------------------------------------------------------
| Blog & Bình luận
|--------------------------------------------------------------------------
*/

Route::get('blog', [FrontendController::class, 'blog'])->name('blog');
Route::get('blog-detail/{slug}', [FrontendController::class, 'blogDetail'])->name('blog.detail');
Route::get('blog/search', [FrontendController::class, 'blogSearch'])->name('blog.search');
Route::post('blog/filter', [FrontendController::class, 'blogFilter'])->name('blog.filter');
Route::get('blog-cat/{slug}', [FrontendController::class, 'blogByCategory'])->name('blog.category');
Route::get('blog-tag/{slug}', [FrontendController::class, 'blogByTag'])->name('blog.tag');

Route::post('post/{slug}/comment', [PostCommentController::class, 'store'])->name('post-comment.store');
Route::resource('comment', PostCommentController::class);
Route::post('product/{slug}/review', [ProductReviewController::class, 'store'])->name('review.store');
Route::resource('review', ProductReviewController::class);

/*
|--------------------------------------------------------------------------
| Coupon & Thanh toán PayPal
|--------------------------------------------------------------------------
*/

Route::post('coupon-store', [CouponController::class, 'couponStore'])->name('coupon-store');
Route::get('payment', [PayPalController::class, 'payment'])->name('payment');
Route::get('cancel', [PayPalController::class, 'cancel'])->name('payment.cancel');
Route::get('payment/success', [PayPalController::class, 'success'])->name('payment.success');

/*
|--------------------------------------------------------------------------
| Khu vực quản trị (Admin)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminController::class, 'index'])->name('admin');

    Route::get('/file-manager', fn() => view('backend.layouts.file-manager'))->name('file-manager');

    Route::resources([
        'users' => 'UsersController',
        'banner' => 'BannerController',
        'brand' => 'BrandController',
        'category' => 'CategoryController',
        'post-category' => 'PostCategoryController',
        'post-tag' => 'PostTagController',
        'post' => 'PostController',
        'message' => 'MessageController',
        'order' => 'OrderController',
        'shipping' => 'ShippingController',
        'coupon' => 'CouponController',
    ]);

    // Ajax danh mục con
    Route::post('category/{id}/child', 'CategoryController@getChildByParent');

    // Hồ sơ admin
    Route::get('/profile', [AdminController::class, 'profile'])->name('admin-profile');
    Route::post('/profile/{id}', [AdminController::class, 'profileUpdate'])->name('profile-update');

    // Cài đặt
    Route::get('settings', [AdminController::class, 'settings'])->name('settings');
    Route::post('setting/update', [AdminController::class, 'settingsUpdate'])->name('settings.update');

    // Thông báo
    Route::get('notifications', [NotificationController::class, 'index'])->name('all.notification');
    Route::get('notification/{id}', [NotificationController::class, 'show'])->name('admin.notification');
    Route::delete('notification/{id}', [NotificationController::class, 'delete'])->name('notification.delete');

    // Đổi mật khẩu
    Route::get('change-password', [AdminController::class, 'changePassword'])->name('change.password.form');
    Route::post('change-password', [AdminController::class, 'changPasswordStore'])->name('change.password');
});

/*
|--------------------------------------------------------------------------
| Khu vực người dùng (User)
|--------------------------------------------------------------------------
*/

Route::prefix('user')->middleware(['user'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('user');

    // Hồ sơ
    Route::get('/profile', [HomeController::class, 'profile'])->name('user-profile');
    Route::post('/profile/{id}', [HomeController::class, 'profileUpdate'])->name('user-profile-update');

    // Đơn hàng
    Route::get('/order', [HomeController::class, 'orderIndex'])->name('user.order.index');
    Route::get('/order/show/{id}', [HomeController::class, 'orderShow'])->name('user.order.show');
    Route::delete('/order/delete/{id}', [HomeController::class, 'userOrderDelete'])->name('user.order.delete');

    // Đánh giá sản phẩm
    Route::get('/user-review', [HomeController::class, 'productReviewIndex'])->name('user.productreview.index');
    Route::get('/user-review/edit/{id}', [HomeController::class, 'productReviewEdit'])->name('user.productreview.edit');
    Route::patch('/user-review/update/{id}', [HomeController::class, 'productReviewUpdate'])->name('user.productreview.update');
    Route::delete('/user-review/delete/{id}', [HomeController::class, 'productReviewDelete'])->name('user.productreview.delete');

    // Bình luận bài viết
    Route::get('user-post/comment', [HomeController::class, 'userComment'])->name('user.post-comment.index');
    Route::get('user-post/comment/edit/{id}', [HomeController::class, 'userCommentEdit'])->name('user.post-comment.edit');
    Route::patch('user-post/comment/update/{id}', [HomeController::class, 'userCommentUpdate'])->name('user.post-comment.update');
    Route::delete('user-post/comment/delete/{id}', [HomeController::class, 'userCommentDelete'])->name('user.post-comment.delete');

    // Đổi mật khẩu
    Route::get('change-password', [HomeController::class, 'changePassword'])->name('user.change.password.form');
    Route::post('change-password', [HomeController::class, 'changPasswordStore'])->name('change.password');
});

/*
|--------------------------------------------------------------------------
| File Manager
|--------------------------------------------------------------------------
*/

Route::group(['prefix' => 'laravel-filemanager', 'middleware' => ['web', 'auth']], function () {
    Lfm::routes();
});
