<?php
require __DIR__ . '/app_api.php';
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\app_api\UserController;
use App\Http\Controllers\app_api\ExhibitionController;

use App\Http\Controllers\web_api\UserController as WebUserController;
use App\Http\Controllers\web_api\GeneralController;
use App\Http\Controllers\web_api\ProductApiController;
use App\Http\Controllers\web_api\SizeChartApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });


/*Route::group(['prefix' => 'app', 'as' => 'app.'], function () {
    Route::post('login', [UserController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::get('logout', [UserController::class, 'logout']);
        Route::post('data', [UserController::class, 'data']);
        Route::post('exhibition_travel', [ExhibitionController::class, 'exhibition_travel']);
        Route::post('exhibition_hotel', [ExhibitionController::class, 'exhibition_hotel']);
        Route::post('exhibition_food', [ExhibitionController::class, 'exhibition_food']);
        Route::post('exhibition_fees', [ExhibitionController::class, 'exhibition_fees']);
        Route::post('exhibition_commission', [ExhibitionController::class, 'exhibition_commission']);

        Route::post('others_expenses', [ExhibitionController::class, 'others_expenses']);
    });
});*/



Route::group(['prefix' => 'web', 'as' => 'web.'], function () {

    //For frontend
    Route::post('banner_list', [GeneralController::class, 'banner_list']);
    Route::post('top_subbanner_list', [GeneralController::class, 'top_subbanner_list']);
    Route::post('bottom_subbanner_list', [GeneralController::class, 'bottom_subbanner_list']);
    Route::post('product-color', [GeneralController::class, 'productColor']);
    Route::get('product-colors-with-image', [GeneralController::class, 'productColorsWithImage']);
    Route::post('product-size', [GeneralController::class, 'productSize']);
    Route::post('category_list', [GeneralController::class, 'category_list']);
    Route::post('home_last_chance_list', [GeneralController::class, 'home_last_chance_list']);
    Route::post('home_celeb_musthave_list', [GeneralController::class, 'home_celeb_musthave_list']);
    Route::post('designer_list', [GeneralController::class, 'designer_list']);
    Route::post('occassion_list', [GeneralController::class, 'ProductOccutionList']);
    Route::get('home_showhide_list', [GeneralController::class, 'HomeShowhideList']);
    Route::get('shop_online_text', [GeneralController::class, 'shop_online_text']);
    Route::get('country_list', [GeneralController::class, 'country_list']);
    Route::get('state_list', [GeneralController::class, 'state_list']);
    Route::post('blog_list', [GeneralController::class, 'blog_list']);
    Route::post('blog_details', [GeneralController::class, 'blog_details']);
    Route::get('book_appointment_image', [GeneralController::class, 'book_appointment_image']);
    Route::get('edit_list', [GeneralController::class, 'edit_list']);
    Route::get('product-page-banner', [ProductApiController::class, 'productPageBanner']);
    Route::get('media-alts', [App\Http\Controllers\web_api\MediaApiController::class, 'alts']); // alt text from admin → Media Library
    Route::get('best-seller-banner', [ProductApiController::class, 'bestSellerBanner']);


    Route::get('menu_list', [ProductApiController::class, 'getAllCampaignDetails']);
    Route::get('home_products', [ProductApiController::class, 'home_products']);
    Route::post('home_recent_products', [ProductApiController::class, 'home_recent_products']);
    Route::post('home_wedding_tale', [ProductApiController::class, 'home_wedding_tale']);
    Route::post('home_designer_discount', [ProductApiController::class, 'home_designer_discount']);
    Route::post('home_highlight_designer', [ProductApiController::class, 'home_highlight_designer']);
    Route::post('home_highlight_designer_spot', [ProductApiController::class, 'home_highlight_designer_spot']);
    Route::post('home_pearl_glory', [ProductApiController::class, 'home_pearl_glory']);
    Route::post('home_events', [ProductApiController::class, 'home_events']);
    Route::post('home_celebrity_closet', [ProductApiController::class, 'home_celebrity_closet']);
    Route::post('home_designer_saree', [ProductApiController::class, 'home_designer_saree']);
    Route::post('home_eid_picks', [ProductApiController::class, 'home_eid_picks']);
    Route::post('home_handpicked_designer', [ProductApiController::class, 'home_handpicked_designer']);
    Route::get('giftcards_list', [ProductApiController::class, 'giftcards_list']);
    Route::get('giftdetails/{id}', [ProductApiController::class, 'giftdetails']);
    Route::get('products', [ProductApiController::class, 'products']);
    Route::get('products-filter-counts', [ProductApiController::class, 'productFilterCounts']);
    Route::get('single-product/{id}', [ProductApiController::class, 'singleProduct']);
    Route::post('product_card_prices', [ProductApiController::class, 'product_card_prices']); // batch: prices for many product cards
    Route::get('product-size-chart/{id}', [SizeChartApiController::class, 'byProduct']);
    Route::post('search_products', [ProductApiController::class, 'search_products']);
    Route::get('best-sellers', [ProductApiController::class, 'bestSellers']);
    Route::get('best-selling-products', [ProductApiController::class, 'bestSellingProducts']);
    Route::post('readytoship_products', [ProductApiController::class, 'readytoship_products']);
    Route::post('get_productcolor_images', [ProductApiController::class, 'get_productcolor_images']);




    Route::post('send_abandoned_carts', [WebUserController::class, 'send_abandoned_carts']);
    Route::post('addnewsletter', [WebUserController::class, 'addnewsletter']);
    Route::post('generate_pdf_test', [ProductApiController::class, 'generate_pdf_test']);

    // Login-protected customer endpoints: user_id / user.id are taken from the bearer token (see BindAuthenticatedUser).
    Route::middleware('bind.user')->group(function () {
        Route::post('create_payment_order', [ProductApiController::class, 'create_payment_order']);
        Route::post('payment_attempt_status', [ProductApiController::class, 'payment_attempt_status']); // dashboard: failed / abandoned payments
        Route::post('place_order', [ProductApiController::class, 'place_order']);
        Route::post('profile_update', [WebUserController::class, 'profile_update']);
        Route::post('change_password', [WebUserController::class, 'change_password']);
        Route::post('reset_password', [WebUserController::class, 'reset_password']);
        Route::post('order_history', [WebUserController::class, 'order_history']);
        Route::post('order_details', [WebUserController::class, 'order_details']);
        Route::post('expected_delivery_date', [WebUserController::class, 'expected_delivery_date']);
        Route::post('order_tracking', [WebUserController::class, 'order_tracking']);
        Route::post('cancel_order', [WebUserController::class, 'cancel_order']);
        Route::post('have_an_issue', [WebUserController::class, 'have_an_issue']);
        Route::post('exchange_order', [WebUserController::class, 'exchange_order']);
        Route::post('address_list', [WebUserController::class, 'address_list']);
        Route::post('add_address', [WebUserController::class, 'add_address']);
        Route::post('delete_address', [WebUserController::class, 'delete_address']);
        Route::post('get_address', [WebUserController::class, 'get_address']);
        Route::post('add_wishlist', [WebUserController::class, 'add_wishlist']);
        Route::post('get_wishlist', [WebUserController::class, 'get_wishlist']);
        Route::post('remove_wishlist', [WebUserController::class, 'remove_wishlist']);
        Route::post('get_wishlist_list', [WebUserController::class, 'get_wishlist_list']);
        Route::post('get_total_discount', [WebUserController::class, 'get_total_discount']);
        Route::post('add_cart', [WebUserController::class, 'add_cart']);
        Route::post('remove_cart', [WebUserController::class, 'remove_cart']);
        Route::post('get_allcarts', [WebUserController::class, 'get_allcarts']);
        Route::post('get_cart_wishlist_count', [WebUserController::class, 'get_cart_wishlist_count']);
        Route::post('change_product_size', [WebUserController::class, 'change_product_size']);
    });

    // Guests allowed; if a valid token is sent, user_id is the token owner, otherwise null.
    Route::middleware('bind.user:optional')->group(function () {
        Route::post('add_custom_tailored', [ProductApiController::class, 'add_custom_tailored']);
        Route::post('add_custom_tailored_dontknow', [ProductApiController::class, 'add_custom_tailored_dontknow']);
        Route::post('add_query_management', [ProductApiController::class, 'add_query_management']);
        Route::post('recently_viewed_store', [ProductApiController::class, 'recently_viewed_store']);
        Route::post('recently_viewed_list', [ProductApiController::class, 'recently_viewed_list']);
    });

    // Brute-force protection on authentication endpoints.
    Route::middleware('throttle:10,1')->group(function () {
        Route::post('login', [WebUserController::class, 'login']);
        Route::post('register', [WebUserController::class, 'register']);
        Route::post('forgotpassword', [WebUserController::class, 'forgotpassword']);
        Route::post('guest_checkout', [WebUserController::class, 'guest_checkout']);
    });

    Route::middleware('auth:api')->group(function () {
        Route::get('logout', [WebUserController::class, 'logout']);
        Route::post('data', [WebUserController::class, 'data']);
    });
});
