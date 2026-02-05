<?php

use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule; 
use Illuminate\Support\Facades\Redis; 
//MIDDLEWARES
use App\Http\Middleware\UserAuthenticated;
use App\Http\Middleware\RedirectIfAuthenticated;
use App\Http\Middleware\AdminAuthenticated;  
use App\Http\Middleware\RedirectAdminIfAuthenticated; 
// IMPORTING WEBSITE CONTROLLERS
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GeneralController; 
use App\Http\Controllers\BlogController; 
// IMPORTING USER CONTROLLERS
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\UserDocumentController;
use App\Http\Controllers\UserBookingController;
use App\Http\Controllers\UserCouponController;
use App\Http\Controllers\UserProfileController; 
use App\Http\Controllers\BookingSearchController; 


// IMPORTING ADMIN CONTROLLERS 
use App\Http\Controllers\UsersController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CouponController;
use App\Http\Controllers\WebsiteController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ReportController; 
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
 
 
 
 
 
/*========================================================== 
                      WEBSITE ROUTES
============================================================ */
Route::get('booking/gap', [GeneralController::class, 'getBookingGap'])->name('booking.gap'); 
Route::get('/', [GeneralController::class, 'showHomePage'])->name('index'); 
Route::post('/searchprocess', [GeneralController::class, 'processSearch'])->name('process.search'); 
Route::post('/vehicle/filter', [GeneralController::class, 'filterVehicles'])->name('vehicles.filter'); 


Route::get('/search/{location}/{start}/{end}', [GeneralController::class, 'showSearchResults'])
    ->name('searchresults')
    ->where([
      'start' => '\d{2}-\d{2}-\d{4}-\d{2}-\d{2}-[AP]M',
      'end' => '\d{2}-\d{2}-\d{4}-\d{2}-\d{2}-[AP]M'
  ]);




Route::get('/checkout', [GeneralController::class, 'showCheckout'])->name('checkout');
Route::post('/checkout/session', [GeneralController::class, 'createCheckoutSession'])->name('create.checkout.session');
Route::post('/payment', [PaymentController::class, 'createPayment'])->name('payment');
Route::post('/apply-coupon', [GeneralController::class, 'applyCoupon'])->name('apply-coupon');
Route::post('/payment/callback', [PaymentController::class, 'handleCallback'])
    ->name('payment.callback');
Route::get('/payment-success', [PaymentController::class, 'paymentSuccess'])
     ->name('payment.success');
 
Route::middleware([RedirectIfAuthenticated::class])->group(function () { 
Route::get('/login', [AuthController::class, 'showLogin'])->name('login'); 
Route::get('/register', [AuthController::class, 'showRegister'])->name('register'); 
}); 

Route::post('/verifyotp', [AuthController::class, 'verifyOtp'])->name('verifyotp'); 
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']); 
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');




Route::get('/contact-us', [GeneralController::class, 'showContactus'])->name('contactus'); 
Route::post('/contact', [WebsiteController::class, 'savecontact'])->name('contact.submit');
Route::get('/about-us', [GeneralController::class, 'showAboutus'])->name('aboutus'); 

Route::get('/tariff', [GeneralController::class, 'showTariff'])->name('tariff'); 
Route::post('/tariff/data', [GeneralController::class, 'getTariffData'])->name('get.tariff.data'); 

Route::get('/bike-scooty-rent-guwahati', [GeneralController::class, 'showTwoWheelerTariff'])->name('twowheelertariff');  
Route::get('/car-rental-with-driver-service-guwahati', [GeneralController::class, 'showRentWithDriver'])->name('rentwithdriver');  
Route::get('/tempo-traveller-rental-service-guwahati', [GeneralController::class, 'showTempoTraveller'])->name('tempotraveller');  
Route::get('/privacy-policy', [GeneralController::class, 'showPrivacyPolicy'])->name('privacy'); 
Route::get('/terms-and-conditions', [GeneralController::class, 'showTerms'])->name('terms'); 
Route::get('/refunds', [GeneralController::class, 'showRefunds'])->name('refunds');  
Route::get('/faqs', [GeneralController::class, 'showFaqs'])->name('faqs'); 
Route::get('/force-urbania-rental-service-guwahati', [GeneralController::class, 'showUrbania'])->name('urbania');  

Route::get('/blogs', [BlogController::class, 'showBlogList'])->name('blogs'); 



Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])
    ->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])
    ->name('password.email');

Route::get('/reset-password/{code}', [AuthController::class, 'showResetForm'])
    ->name('password.reset');

Route::post('/resetpassword', [AuthController::class, 'reset'])
    ->name('password.update');


    // routes/web.php
Route::post('/newsletter/subscribe', [WebsiteController::class, 'subscribe'])->name('newsletter.subscribe');


/*========================================================== 
                      USER ROUTES
============================================================ */


Route::get('auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('google/login/callback', [AuthController::class, 'handleGoogleCallback']);

 
Route::middleware([UserAuthenticated::class])->group(function () {
    Route::get('dashboard',[UserDashboardController::class, 'showDashboard'])->name('dashboard');

    
    Route::get('dashboard/documents', [UserDocumentController::class, 'showDocumentPage'])->name('user.docs'); 
    Route::get('dashboard/coupons', [UserCouponController::class, 'showCouponPage'])->name('user.coupons'); 
    Route::get('profile', [UserProfileController::class, 'showProfilePage'])->name('user.profile'); 

    Route::get('dashboard/live', [UserBookingController::class, 'showLiveBooking'])->name('user.livebooking'); 

    Route::get('dashboard/upcoming', [UserBookingController::class, 'showUpcomingBooking'])->name('user.upcomingbooking'); 

    Route::get('dashboard/completed', [UserBookingController::class, 'showCompletedBooking'])->name('user.completedbooking'); 

    Route::get('dashboard/cancelled', [UserBookingController::class, 'showCancelledBooking'])->name('user.cancelledbooking'); 

 
});
 
Route::post('store/documents', [UserDocumentController::class, 'storeUserDoc'])->name('usersdoc.store'); 
Route::post('profile/update', [UserProfileController::class, 'update'])->name('profile.update'); 
Route::post('profile/upload-image', [UserProfileController::class, 'uploadImage'])->name('profile.upload-image');
Route::post('coupon/update', [UserCouponController::class, 'updateCoupon'])->name('usercoupon.update'); 

/*------------------------
  USER BOOKINGS     
-------------------------- */

Route::get('user/bookings/live', [UserBookingController::class, 'getLiveBookings'])->name('user.live.bookings.data');
Route::get('user/bookings/upcoming', [UserBookingController::class, 'getUpcomingBookings'])->name('user.upcoming.bookings.data');
Route::get('user/bookings/completed', [UserBookingController::class, 'getCompletedBookings'])->name('user.completed.bookings.data');
Route::get('user/bookings/cancelled', [UserBookingController::class, 'getCancelledBookings'])->name('user.cancelled.bookings.data');


Route::post('user/booking/cancel', [UserBookingController::class, 'cancelBooking'])->name('user.cancel.booking');

/*========================================================== 
                      ADMIN ROUTES
============================================================ */

/*------------------------
  ANALYTICS     
-------------------------- */

Route::post('bookings/stats', [AnalyticsController::class, 'getBookingStats'])->name('booking.stats');
Route::post('bookings/most/booked/vehicles', [AnalyticsController::class, 'getMostBookedVehicles'])->name('most.booked.vehicle');
Route::get('bookings/locations/stats', [AnalyticsController::class, 'getLocationBookingStats'])->name('location.booked.vehicle');

 

 

// Route::get('/send-slack-notification', [GeneralController::class, 'sendSlackNotification']);

Route::get('admin/login', function () {
    return view('admin.login');
})->middleware([RedirectAdminIfAuthenticated::class])->name('adminlogin');


Route::post('/storevehicle', [VehicleController::class, 'storeVehicle'])->name('storevehicle');


/*-----------------------------------------
 Login Required [ADMIN] WITH PREFIX admin           
-------------------------------------------- */

Route::prefix('admin')->middleware(AdminAuthenticated::class)->name('admin.')->group(function () {
 Route::redirect('/', '/admin/dashboard');
 
 Route::get('/dashboard', [AnalyticsController::class, 'viewDashboard'])->name('dashboard');
Route::post('/admin/notifications/mark-all-read', function() {
    $user = Sentinel::getUser();
    $user->unreadNotifications->markAsRead();
    
    return response()->json(['success' => true]);
})->name('notifications.mark-all-read');



 Route::get('/users', fn() => view('admin.users'))->name('users');
 Route::get('/admins', fn() => view('admin.admins'))->name('admins');
 Route::get('/vendors', fn() => view('admin.vendors'))->name('vendors');
 Route::get('/vehicle/list', fn() => view('admin.vehiclelist'))->name('vehiclelist');
 Route::get('/locations', fn() => view('admin.locations'))->name('locations');
Route::get('/bookings', function () {
    $locations = DB::table('location')->select('id', 'name')->get();
    return view('admin.bookings', compact('locations'));
})->name('bookings');
 

    Route::get('/addvehicle', [VehicleController::class, 'addVehicle'])->name('addvehicle');  
    Route::get('/viewvehicle', [VehicleController::class, 'viewVehicle'])->name('viewvehicle'); 
    Route::get('/vehicle/assign/{id}', [VehicleController::class, 'viewAssignVehicle'])
    ->where('id', '[0-9]+')
    ->name('assignvehicle'); 
    Route::get('/add/variant', [VehicleController::class, 'viewAddVariant'])->name('variant.view');  
    Route::get('/booking/{bookingpnr}', [BookingController::class, 'viewSingleBooking'])
    ->where('bookingpnr', '[A-Za-z0-9\-]+') 
    ->name('singlebooking'); 
    Route::get('/instant/booking', [BookingController::class, 'showInstantBooking'])->name('instantbooking');   
    Route::get('coupons', [CouponController::class, 'show'])->name('coupons.show');  
     Route::get('newsletters', [WebsiteController::class, 'showNewsLetter'])->name('newsletter.show');
     Route::get('contacts', [WebsiteController::class, 'showContact'])->name('contact.show'); 
    Route::get('profile', [AdminController::class, 'showProfilePage'])->name('profile'); 
    Route::post('profile/update', [AdminController::class, 'update'])->name('profile.update');  
    Route::get('settings', [SettingsController::class, 'showSettings'])->name('settings'); 


     
    Route::get('/export/download',[BookingController::class, 'exportbookings'])->name('export.bookings');

    Route::get('/create/blog', fn() => view('admin.createblog'))->name('create.blog');

    Route::get('/reports', fn() => view('admin.report'))->name('report');


 Route::get('/booking/deposit/payment', [BookingController::class, 'depositPaymentShow'])->name('deposit.payment'); 


  Route::get('/blog/list', [BlogController::class, 'showBlogLists'])->name('bloglist.show');

  Route::get('/blog/edit/{id}', [BlogController::class, 'editBLogShow'])->name('blogpost.edit');
  Route::post('/blog/edit', [BlogController::class, 'updateBLog'])->name('blog.edit');
  Route::delete('/blog/{id}', [BlogController::class, 'deleteBlog'])->name('blog.delete');


});


/*------------------------
  Manage Admins              
-------------------------- */


Route::get('admin/create', [AdminController::class, 'createAdmin'])->name('admin.create');
Route::get('admin/data', [AdminController::class, 'getAdmins'])->name('admins.data');
Route::post('admin/admin/store', [AdminController::class, 'storeAdmin'])->name('admin.store');

/*------------------------
  Manage Users              
-------------------------- */ 
Route::get('admin/users/create', [UsersController::class, 'createUser'])->name('users.create');
Route::get('admin/usersdata', [UsersController::class, 'getUsers'])->name('users.data');
Route::post('admin/users/store', [UsersController::class, 'storeUser'])->name('users.store');
Route::post('admin/users/fetch/docs', [UsersController::class, 'fetchUserDocuments'])->name('users.fetch.docs');
Route::post('admin/users/doc/approve', [UsersController::class, 'approveDoc'])->name('user.doc.approve');
Route::post('admin/users/doc/reject', [UsersController::class, 'rejectDoc'])->name('user.doc.reject');
Route::post('/users/docs/crop', [UsersController::class, 'cropUserDocument'])->name('users.docs.crop');

Route::get('admin/fetch/singel/user', [UsersController::class, 'fetchSingleUserDetails'])->name('fetch.single.user');
Route::post('admin/edit/user', [UsersController::class, 'edit'])->name('edit.user');
Route::delete('admin/user/delete/{id}', [UsersController::class, 'delete'])
    ->name('delete.user');
 
/*------------------------
  Vendors              
-------------------------- */
Route::get('admin/vendor/create', [VendorController::class, 'createVendor'])->name('vendor.create');
Route::post('admin/vendor/store', [VendorController::class, 'storeVendor'])->name('vendor.store');
Route::get('admin/vendors/data', [VendorController::class, 'getVendors'])->name('vendors.data');


Route::get('admin/fetch/single/vendor', [VendorController::class, 'fetchSingleVendor'])->name('fetch.single.vendor');
Route::post('admin/edit/vendor', [VendorController::class, 'edit'])->name('edit.vendor');
Route::delete('admin/vendor/delete/{id}', [VendorController::class, 'delete'])
    ->name('delete.vendor');

/*------------------------
 Vehicle Management             
-------------------------- */

Route::post('/car-manufacturers', [VehicleController::class, 'addCarManufacturer'])->name('addmanufacturer'); 
Route::delete('/deletemanufacturer/{id}', [VehicleController::class, 'deleteCarManufacturer'])
    ->name('deletemanufacturer');
Route::post('/addcarmodel', [VehicleController::class, 'addCarModel'])->name('carmodel.store'); 
Route::delete('/deletecarmodel/{id}', [VehicleController::class, 'deleteCarModel'])->name('carmodel.delete'); 
Route::post('/acarcategory', [VehicleController::class, 'addCarCategory'])->name('carcategory.store'); 
Route::delete('/deletecarcategory/{id}', [VehicleController::class, 'deleteCarcategory'])
    ->name('carcategory.delete');
Route::post('/vehiclename/data', [VehicleController::class, 'getVehicleNames'])->name('vehiclenames.data'); 
Route::get('/vehiclename/edit/{id}', [VehicleController::class, 'editVehicleShow'])->name('vehiclename.edit.show'); 
Route::post('vechiel/edit', [VehicleController::class, 'editVehicle'])->name('vehicle.edit');
Route::delete('/vehicle/delete/{id}', [VehicleController::class, 'deleteVehicle'])
    ->name('vehicle.delete');

Route::post('/vehicle/assign', [VehicleController::class, 'assignVehicle'])->name('vehicle.assgin'); 
Route::post('add/color', [VehicleController::class, 'addCarColor'])->name('color.store'); 
Route::delete('delete/color/{id}', [VehicleController::class, 'deleteCarColor'])
    ->name('color.delete');
Route::post('/variants/data', [VehicleController::class, 'getVariantNames'])->name('variants.data'); 
Route::post('admin/variants/store', [VehicleController::class, 'storeVariant'])->name('variants.store'); 

Route::get('/vehicle/details', [VehicleController::class, 'vehicledetailsShow'])->name('vehicle.details'); 
Route::post('/vehicle/details/data', [VehicleController::class, 'getVehicleDetails'])->name('vehicledetails.data'); 
Route::get('vechiel/sigle/edit/{id}', [VehicleController::class, 'editSingleVehicle'])->name('singlevehicle.edit.show');
Route::post('/single/vehicle/edit', [VehicleController::class, 'editSingleVehicleDetails'])->name('singlevehicle.edit');
Route::delete('/single/vehicle/delete/{id}', [VehicleController::class, 'deleteSingleVehicle'])
    ->name('singlevehicle.delete');


Route::get('admin/fetch/single/variant', [VehicleController::class, 'fetchSingleVariant'])->name('fetch.single.variant');
Route::post('admin/edit/variant', [VehicleController::class, 'editVariant'])->name('edit.variant');
Route::delete('admin/variant/delete/{id}', [VehicleController::class, 'deleteVariant'])
    ->name('delete.variant');

/*------------------------
  Locations              
-------------------------- */
Route::get('admin/locations/data', [LocationController::class, 'getLocations'])->name('location.data');
Route::post('admin/locations/store', [LocationController::class, 'addLocation'])->name('location.store');
Route::post('admin/locations/pickdrop/store', [LocationController::class, 'addPickDropLocation'])->name('pickdroplocation.store');
Route::post('admin/locations/pickdrop/data', [LocationController::class, 'getPickDropData'])->name('pickdrop.data');
Route::delete('/deletelocation/{id}', [LocationController::class, 'deleteLocation'])->name('location.delete');
Route::delete('/deletepickdrop/{id}', [LocationController::class, 'deletePickdrop'])->name('pickdrop.delete');
Route::post('admin/locations/destination/data', [LocationController::class, 'getDestinationData'])->name('destination.data');
Route::post('admin/locations/destination/store', [LocationController::class, 'addDestination'])->name('destination.store');
Route::delete('/deletedestination/{id}', [LocationController::class, 'deleteDestination'])->name('destination.delete');
/*------------------------
  Bookings              
-------------------------- */

Route::get('/bookings/live', [BookingController::class, 'getLiveBookings'])->name('live-bookings.data');
Route::get('/bookings/upcoming', [BookingController::class, 'getUpcomingBookings'])->name('upcoming-bookings.data');
Route::get('/bookings/completed', [BookingController::class, 'getCompletedBookings'])->name('completed-bookings.data');
Route::get('/bookings/cancelled', [BookingController::class, 'getCancelledBookings'])->name('cancelled-bookings.data');
Route::post('/bookings/cardrop', [BookingController::class, 'cardrop'])->name('booking.cardrop');
Route::post('/bookings/endtrip', [BookingController::class, 'endTrip'])->name('booking.endtrip');


Route::post('/booking/refund', [BookingController::class, 'issueRefund'])->name('issue.refund');
Route::post('/booking/refund/status', [BookingController::class, 'fetchRefundStatus'])->name('refund.status');

Route::post('/booking/cancel', [BookingController::class, 'cancelBooking'])->name('cancel.booking');


Route::post('/booking/due/payment', [BookingController::class, 'getPaymentDetails'])->name('booking.duepayment');
Route::post('/booking/process/due/payment', [BookingController::class, 'processPayment'])->name('process.booking.duepayment');

Route::post('/booking/extendtrip/amount', [BookingController::class, 'calculateExtendTripAmount'])
    ->name('booking.extendtrip.amount');



/*------------------------
  Instant Bookings              
-------------------------- */
Route::post('/fetch/vehicles', [BookingController::class, 'getAvailableVehicles'])->name('fetchVehicles');
Route::post('/fetch/variants', [BookingController::class, 'getVehicleVariants'])->name('fetchVariants');
Route::post('/fetch/pickdrop', [BookingController::class, 'fetchPickDrop'])->name('fetchPickDrop');
Route::post('/create/instantbooking', [BookingController::class, 'instantBooking'])->name('instantbooking.create');


/*------------------------
  Coupon              
-------------------------- */
 
Route::post('add/coupon', [CouponController::class, 'store'])->name('coupons.store');
Route::post('view/coupon/all', [CouponController::class, 'fetchAllCoupons'])->name('coupons.data.all');
Route::post('view/coupon/specific', [CouponController::class, 'fetchSpecificCoupons'])->name('coupons.data.specific');
Route::delete('/delete/coupon/{id}', [CouponController::class, 'deleteCoupon'])->name('coupon.delete');
  
/*------------------------
  Website              
-------------------------- */

Route::post('newsletter/data', [WebsiteController::class, 'fetchNewsLetter'])->name('newsletter.data');
Route::post('contact/data', [WebsiteController::class, 'fetchContact'])->name('contact.data');
Route::post('/markread', [WebsiteController::class, 'markAsRead'])->name('contact.read');



/*------------------------
  Blog              
-------------------------- */
 Route::post('/upload/image', [BlogController::class, 'upload'])->name('upload.blog.image');
 Route::post('/save/post', [BlogController::class, 'store'])->name('posts.store');

 
Route::get('/blog/{post}', [BlogController::class, 'show'])->name('blogpost.show');

Route::post('bloglist/data', [BlogController::class, 'fetchBlogList'])->name('bloglist.data');


/*------------------------
  MEILISEARCH BOOKINGS      
-------------------------- */

Route::post('/bookings/search', [BookingSearchController::class, 'search'])->name('bookings.search');

/*------------------------
  SETTINGS     
-------------------------- */

 Route::post('save/bookkng/settings', [SettingsController::class, 'saveBookingSettings'])->name('save.booking.settings'); 
  
 Route::post('/upload/sitemap', [SettingsController::class, 'sitemapUpload'])->name('upload.sitemap.settings');
 Route::post('/update/payment/type', [SettingsController::class, 'updatePaymentType'])->name('update.paymenttype.settings');

/*------------------------
  MANAGE DRIVE     
-------------------------- */
 




/*------------------------
  REPORTS     
-------------------------- */
Route::post('report/payment',[ReportController::class, 'fetchPaymentsAndGeneratePdf'])->name('report.payment');
Route::post('export/user/details/pdf',[ReportController::class, 'exportUserPDF'])->name('export.user.pdf');
Route::post('export/vehicle/details/pdf',[ReportController::class, 'exportVehiclePDF'])->name('export.vehicle.pdf');
Route::post('export/booking/bill/pdf',[ReportController::class, 'generateInvoice'])->name('export.completebill.pdf');



/*========================================================== 
                     WEBHOOKS
============================================================ */
Route::post('/razorpay/webhook/paymentlink/captured', [PaymentController::class, 'handlePaymentCapture']);
Route::post('/razorpay/webhook/refund', [PaymentController::class, 'handleRefund']);


 

// Route::get('/test-redis', function () {
//   Redis::setex('greeting', 120, 'Hello from Redis (expires in 2 minutes!)');
//   return 'Data stored in Redis for 2 minutes!';
// });

// Route::get('/get-redis', function () {
//   $value = Redis::get('greeting');
//   return $value;
// });