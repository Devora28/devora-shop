<?php
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/',[HomeController::class,'index'])->name('home');
Route::get('product/ahp-{id}/{slug?}',[ProductController::class,'productDetails'])->name('product-details');
Route::post('submit-comment',[ProductController::class,'submitComment'])->middleware('auth:web')->name('submit-comment');
Route::get('auth',[AuthController::class,'authPage'])->name('auth-page');
Route::get('auth/otp',[AuthController::class,'otpPage'])->name('otp-page');
Route::post('auth',[AuthController::class,'handleIdentifier'])->name('handle-identifier');
Route::post('auth/otp',[AuthController::class,'verifyOtp'])->name('verify-otp');
Route::post('auth/resend-otp',[AuthController::class,'resendOtp'])->name('resend-otp');
Route::get('auth/login-password',[AuthController::class,'loginPasswordPage'])->name('login-password-page');
Route::post('auth/password',[AuthController::class,'verifyPassword'])->middleware('guest:web')->name('verify-password');
Route::post('/forgot-password',[AuthController::class,'forgotPassword'])->middleware('guest:web')->name('forgot-password');
Route::get('/reset-password/{token}',[AuthController::class,'showResetPassword'])->middleware('guest:web')->name('password.reset');
Route::post('/reset-password',[AuthController::class,'resetPassword'])->middleware('guest:web')->name('password.update');
Route::post('auth/logout',[AuthController::class,'logout'])->name('logout');
Route::get('shop/{section?}',[ProductController::class,'shopPage'])->name('shop-page');
Route::prefix('cart')->controller(CartController::class)->group(function(){
    Route::get('/','getCart')->name('get-cart');
    Route::post('merge','mergeCart')->name('merge-cart');
    Route::post('add','addCart')->name('add-cart');
    Route::post('delete-once','deleteOnce')->name('delete-once-cart');
    Route::post('clear-cart','clearCart')->name('clear-cart');
    Route::post('update-cart-item-quantity','updateCartItemQuantity')->name('update-cart-item-quantity');
});
Route::get('checkout/cart',[CartController::class,'checkoutCart'])->name('checkout-cart');
Route::get('checkout/checkout-shipping',[CartController::class,'checkoutShippingPage'])->middleware('auth:web')->name('checkout-shipping');
Route::post('checkout/select-address',[CartController::class,'selectAddress'])->middleware('auth:web')->name('select-address');
Route::get('checkout/checkout-payment',[CartController::class,'checkoutPaymentPage'])->middleware('auth:web')->name('checkout-payment');
Route::post('checkout/store-order',[CartController::class,'storeOrder'])->middleware('auth:web')->name('store-order');
Route::get('payment/verify',[CartController::class,'verify'])->middleware('auth:web')->name('payment-verify');
Route::prefix('profile')
    ->controller(ProfileController::class)
    ->middleware('auth:web')
    ->group(function(){
        Route::get('/','dashboard')->name('profile');
        Route::get('/orders','profileOrders')->name('profile-orders');
        Route::get('/edit','profileEditPage')->name('profile-edit-page');
        Route::patch('/edit-full-name','editFullName')->name('edit-full-name');
        Route::patch('/edit-national-code','editNationalCode')->name('edit-national-code');
        Route::patch('/edit-mobile','editMobile')->name('edit-mobile');
        Route::patch('/edit-password','editPassword')->name('edit-password');
});
Route::get('orders/ahp-{id}',[ProfileController::class,'orderDetails'])->middleware('auth:web')->name('order-details');
Route::put('user/address/update/{id}',[ProfileController::class,'editUserAddress'])->middleware('auth:web')->name('edit-user-address');
Route::delete('user/address/delete/{id}',[ProfileController::class,'deleteUserAddress'])->middleware('auth:web')->name('delete-user-address');
Route::post('user/address/create',[ProfileController::class,'createUserAddress'])->middleware('auth:web')->name('create-user-address');

Route::get('posts/{id}/{slug?}',[PostController::class,'postDetails'])->name('post-details');
Route::get('search',[HomeController::class,'globalSearch'])->name('global-search');
