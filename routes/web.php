<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\MacrameproductsController;
use App\Http\Controllers\PlantsController;
use App\Http\Controllers\GiftboxhampersController;
use App\Http\Controllers\CustomizedproductsController;
use App\Http\Controllers\BeautyandgroomingController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PopularproductsController;
use App\Http\Controllers\CourierController;

Route::get('/', function () {
    return view('welcome');
});

//user register form
Route::get('registration_form',[RegisterController::class,'create'])->name('registration_form');
Route::post('users_register_store',[RegisterController::class,'usersregister_store']);

////user login form
Route::get('login_form',[LoginController::class,'create'])->name('login_form');
Route::post('user_login_show',[LoginController::class,'user_login_show'])->name('user_login_show');
Route::get('userprofile',[LoginController::class,'userprofile'])->name('userprofile');
Route::get('userprofile_edit',[LoginController::class,'userprofile_edit'])->name('userprofile_edit');
Route::post('userprofile_update',[LoginController::class,'userprofile_update'])->name('userprofile_update');


//Users logout
Route::post('users_logout', [LoginController::class, 'users_logout'])->name('users_logout');

//user home page
Route::get('home',[HomeController::class,'create'])->name('home');

//user contact us page
Route::get('contact_us',[ContactController::class,'create'])->name('contact_us');
Route::post('contact_store',[ContactController::class,'contact_store'])->name('contact_store');

//user blog page
Route::get('blogs',[BlogController::class,'create'])->name('blogs');
Route::get('blogdetailpage/{id}',[BlogController::class,'blogdetailpage_create']);

//user about us page
Route::get('about_us',[AboutController::class,'create'])->name('about_us');

//user collection page
Route::get('collections',[CollectionController::class,'collection_create'])->name('collections');

//Macrame products page
Route::get('macrameproducts',[MacrameproductsController::class,'macrameproducts_create'])->name('macrameproducts');
Route::get('macrame_details/{id}',[MacrameproductsController::class,'macrame_details']);

//Plants page
Route::get('plants',[PlantsController::class,'plants_create'])->name('plants');
Route::get('plant_details/{id}',[PlantsController::class,'plant_details']);

//Customized products page
Route::get('customizedproducts',[CustomizedproductsController::class,'customizedproducts_create'])->name('customizedproducts');
Route::get('customizedproduct_details/{id}',[CustomizedproductsController::class,'customizedproduct_details']);

//Gift box hampers page
Route::get('giftboxhampers',[GiftboxhampersController::class,'giftboxhampers_create'])->name('giftboxhampers');
Route::get('giftboxhampers_details/{id}',[GiftboxhampersController::class,'giftboxhampers_details']);

//Beauty and grooming page
Route::get('beautyandgrooming',[BeautyandgroomingController::class,'beautyandgrooming_create'])->name('beautyandgrooming');
Route::get('beautyandgrooming_details/{id}',[BeautyandgroomingController::class,'beautyandgrooming_details']);

//cart page
Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
Route::get('/cart', [CartController::class, 'cartPage'])->name('cart');
Route::get('/cart/remove/{id}', [CartController::class, 'removeFromCart'])->name('cart.remove');
Route::post('/cart/increase/{id}', [CartController::class, 'increaseQuantity'])->name('cart.increase');
Route::post('/cart/decrease/{id}', [CartController::class, 'decreaseQuantity'])->name('cart.decrease');
Route::post('user_phone_address_update', [CartController::class, 'userPhoneAddressUpdate'])->name('user_phone_address_update');

//comments
Route::post('comment_store',[CommentController::class,'comment_store'])->name('comment.store');
Route::get('/comments/{product_id}/{product_type}', [CommentController::class, 'showProductComments'])->name('comments.show');

//Orders
Route::post('/generate-qrcode', [OrderController::class, 'generateQRCode'])->name('payment.qrcode');
Route::post('store-order', [OrderController::class, 'payment_process'])->name('order.store');
Route::post('upi-order-store', [OrderController::class, 'upi_payment_process'])->name('upi.order.store');
Route::get('orders', [OrderController::class, 'orders_show'])->name('orders');

Route::post('/order/cancel/{id}', [OrderController::class, 'cancelOrderReason'])->name('order.cancelStatus');
//return orders page
Route::get('return_orders', [OrderController::class, 'showReturnedOrders'])->name('return_orders');
Route::post('/order/return/{order_id}', [OrderController::class, 'CourierReturnMethod'])->name('return.order.method');


//Couriers
Route::post('/update-tracking/{courierId}', [CourierController::class, 'updateTrackingStatus'])->name('courier.updateTracking');
Route::get('/courier/form/{orderId}', [CourierController::class, 'showCourierForm'])->name('courier.form');
Route::get('/assign/form/{orderId}', [CourierController::class, 'AssignCourierForm'])->name('assign.courier.form');
Route::post('/courier/assign/{orderId}', [CourierController::class, 'assignCourier'])->name('assign.courier');
Route::post('/courier/update/{orderId}', [CourierController::class, 'updateCourier'])->name('update.courier');
Route::post('/courier/assign-delivery-boy/{courierId}', [CourierController::class, 'assignDeliveryBoy'])->name('courier.assignDeliveryBoy');
Route::post('/send-email-boy/{order_id}',[CourierController::class, 'sendotp'])->name('send.otp.both');
Route::get('/confirm-delivery/{order_id}/{otp}',[CourierController::class, 'confirmdelivery'])->name('confirm.delivery');
Route::get('/order/{order_id}/unavailable', [CourierController::class, 'markUserUnavailable'])
    ->name('order.unavailable');




// ************** admin panel ****************

//Admin registration form
Route::get('admin_registration',[RegisterController::class,'admin_register_create'])->name('admin_registration');
Route::post('admin_register_store',[RegisterController::class,'adminregister_store']);
Route::get('admin_edit/{id}',[RegisterController::class,'admin_edit'])->name('admin.edit');
Route::post('admin_update',[RegisterController::class,'admin_update']);
Route::get('admin_delete/{id}',[RegisterController::class,'admin_delete']);

//Admin login form
Route::get('admin_login',[LoginController::class,'admin_login_create'])->name('admin_login');
Route::post('admin_login_show',[LoginController::class,'admin_login_show']);

//Users logout
Route::post('admin_logout', [LoginController::class, 'admin_logout'])->name('admin_logout');

//Admin home page
Route::middleware(['adminsmiddleware'])->group(function () {
Route::get('dashboard',[AdminController::class,'create'])->name('dashboard');
Route::get('adminprofile/{id}',[AdminController::class,'adminprofile'])->name('adminprofile');

//contact us crud
Route::get('contact_crud',[ContactController::class,'contact_crud'])->name('contact_crud');
Route::get('contact_delete/{id}',[ContactController::class,'contact_delete']);

//Blog crud
Route::get('blog_crud',[BlogController::class,'blog_crud'])->name('blog_crud');
Route::get('blog_addnew_form',[BlogController::class,'blog_addnew_form'])->name('blog_addnew_form');
Route::post('blog_store',[BlogController::class,'blog_store']);
Route::get('blog_edit/{id}',[BlogController::class,'blog_edit'])->name('blog.edit');
Route::post('blog_update',[BlogController::class,'blog_update']);
Route::get('blog_delete/{id}',[BlogController::class,'blog_delete']);

//Macrame products crud
Route::get('macrameproducts_crud',[MacrameproductsController::class,'macrameproducts_crud'])->name('macrameproducts_crud');
Route::get('macrameproducts_addnew_form',[MacrameproductsController::class,'macrameproducts_addnew_form'])->name('macrameproducts_addnew_form');
Route::post('macrame_store',[MacrameproductsController::class,'macrame_store']);
Route::get('macrame_edit/{id}',[MacrameproductsController::class,'macrame_edit'])->name('macrame.edit');
Route::post('macrame_update',[MacrameproductsController::class,'macrame_update']);
Route::get('macrame_delete/{id}',[MacrameproductsController::class,'macrame_delete']);

//Plants crud
Route::get('plants_crud',[PlantsController::class,'plants_crud'])->name('plants_crud');
Route::get('plants_addnew_form',[PlantsController::class,'plants_addnew_form'])->name('plants_addnew_form');
Route::post('plants_store',[PlantsController::class,'plants_store']);
Route::get('plants_edit/{id}',[PlantsController::class,'plants_edit'])->name('plants.edit');
Route::post('plants_update',[PlantsController::class,'plants_update']);
Route::get('plants_delete/{id}',[PlantsController::class,'plants_delete']);

//Customized products crud
Route::get('customizedproducts_crud',[CustomizedproductsController::class,'customizedproducts_crud'])->name('customizedproducts_crud');
Route::get('customizedproducts_addnew_form',[CustomizedproductsController::class,'customizedproducts_addnew_form'])->name('customizedproducts_addnew_form');
Route::post('custom_store',[CustomizedproductsController::class,'custom_store']);
Route::get('customizedproducts_edit/{id}',[CustomizedproductsController::class,'customizedproducts_edit'])->name('customizedproducts.edit');
Route::post('customizedproducts_update',[CustomizedproductsController::class,'customizedproducts_update']);
Route::get('customizedproducts_delete/{id}',[CustomizedproductsController::class,'customizedproducts_delete']);

//Gift box hampers crud
Route::get('giftboxhampers_crud',[GiftboxhampersController::class,'giftboxhampers_crud'])->name('giftboxhampers_crud');
Route::get('giftboxhampers_addnew_form',[GiftboxhampersController::class,'giftboxhampers_addnew_form'])->name('giftboxhampers_addnew_form');
Route::post('giftbox_store',[GiftboxhampersController::class,'giftbox_store']);
Route::get('giftboxhampers_edit/{id}',[GiftboxhampersController::class,'giftboxhampers_edit'])->name('giftboxhampers.edit');
Route::post('giftboxhampers_update',[GiftboxhampersController::class,'giftboxhampers_update']);
Route::get('giftboxhampers_delete/{id}',[GiftboxhampersController::class,'giftboxhampers_delete']);

//Beauty and grooming crud
Route::get('beautyandgrooming_crud',[BeautyandgroomingController::class,'beautyandgrooming_crud'])->name('beautyandgrooming_crud');
Route::get('beautyandgrooming_addnew_form',[BeautyandgroomingController::class,'beautyandgrooming_addnew_form'])->name('beautyandgrooming_addnew_form');
Route::post('beauty_store',[BeautyandgroomingController::class,'beauty_store']);
Route::get('beautyandgrooming_edit/{id}',[BeautyandgroomingController::class,'beautyandgrooming_edit'])->name('beautyandgrooming.edit');
Route::post('beautyandgrooming_update',[BeautyandgroomingController::class,'beautyandgrooming_update']);
Route::get('beautyandgrooming_delete/{id}',[BeautyandgroomingController::class,'beautyandgrooming_delete']);

//Popular products crud
Route::get('popularproduct_crud',[PopularproductsController::class,'popularproduct_crud'])->name('popularproduct_crud');
Route::post('popularproducts_add',[PopularproductsController::class,'addToPopularProducts'])->name('popularproducts.add');
Route::get('popularproduct_delete/{id}',[PopularproductsController::class,'popularproduct_delete']);

//orders crud
Route::get('orders_crud',[OrderController::class,'orders_crud'])->name('orders_crud');
Route::post('/update-payment-status/{id}', [OrderController::class, 'updatePaymentStatus'])->name('update_payment_status');
Route::get('orders_delete/{id}',[OrderController::class,'orders_delete'])->name('remove.order');
Route::get('assign_couriers',[OrderController::class,'assign_couriers'])->name('assign_couriers');
Route::get('updatetracking',[OrderController::class,'updatetracking'])->name('updatetracking');
Route::get('userunavailable',[OrderController::class,'UserUnavailable'])->name('userunavailable');
Route::get('/backto/assigncourier/{order_id}', [OrderController::class, 'BackToAssignCourier'])->name('backto.assigncourier');
Route::get('pendingupipayment',[OrderController::class,'UPIPaymentPending'])->name('pendingupipayment');
Route::get('receivedcouriers',[OrderController::class,'ReceivedCouriers'])->name('receivedcouriers');
Route::get('canceledcouriers',[OrderController::class,'CanceledCouriers'])->name('canceledcouriers');
Route::post('/report', [OrderController::class, 'filter'])->name('report.filter');

});

