<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\app_api\UserController;
use App\Http\Controllers\app_api\ExhibitionController;

use App\Http\Controllers\app_api\GeneralController;

Route::group(['prefix' => 'app', 'as' => 'app.'], function () {

    //login api.......................
    Route::post('login', [UserController::class, 'login']);
    Route::post('categorylist', [GeneralController::class, 'category_list']);
    Route::post('sizelist', [GeneralController::class, 'sizelist']);
    Route::post('colorlist', [GeneralController::class, 'colorlist']);
    Route::post('productlist', [GeneralController::class, 'productlist']); 
    Route::post('singleProduct', [GeneralController::class, 'singleProduct']);
    Route::post('checkProduct', [GeneralController::class, 'checkProduct']);
    Route::post('home_image', [GeneralController::class, 'home_image']);
   

    Route::middleware('auth:api')->group(function () {

        //login user details.......................
        Route::post('loginuserdetails', [UserController::class, 'data']);

        //exhibition expense model,staff,owner create api not using now..................... 
        Route::post('expense_typename', [ExhibitionController::class, 'expense_typename']);
        Route::post('exhibition_expenses_store', [ExhibitionController::class, 'exhibition_expenses_store']);
        
        //exhibition expense model,staff,owner list api
        Route::post('expense_userlist', [ExhibitionController::class, 'expense_userlist']);
        
        //expense apis for staff, model, owner
        Route::post('expense_travel', [ExhibitionController::class, 'expense_travel']);
        Route::post('expense_hotel', [ExhibitionController::class, 'expense_hotel']);
        Route::post('expense_food', [ExhibitionController::class, 'expense_food']);
        Route::post('expense_fees', [ExhibitionController::class, 'expense_fees']);
        Route::post('expense_commission', [ExhibitionController::class, 'expense_commission']);

        // others expense api
        Route::post('others_expenses_staff', [ExhibitionController::class, 'others_expenses_staff']);
        Route::post('others_expenses_courier', [ExhibitionController::class, 'others_expenses_courier']);
        Route::post('others_expenses_fabrication', [ExhibitionController::class, 'others_expenses_fabrication']);
        Route::post('others_expenses_mise_expenses', [ExhibitionController::class, 'others_expenses_mise_expenses']);
        Route::post('others_expenses_packaging_material', [ExhibitionController::class, 'others_expenses_packaging_material']);

        //exhibition other expense api not using now.....................
        Route::post('others_expenses', [ExhibitionController::class, 'others_expenses']);

        Route::post('addcart', [GeneralController::class, 'addcart']);
        Route::post('addaddress', [GeneralController::class, 'addaddress']);
        Route::post('cartlist', [GeneralController::class, 'cartlist']);
        Route::post('cartitemquantityupdate', [GeneralController::class, 'cartitemquantityupdate']);
        Route::post('changesize', [GeneralController::class, 'changesize']);
        Route::post('cartitemremove', [GeneralController::class, 'cartitemremove']);
        Route::post('applycoupon', [GeneralController::class, 'applycoupon']);
        Route::post('removecoupon', [GeneralController::class, 'removecoupon']);
        Route::post('remove_cart', [GeneralController::class, 'remove_cart']);
        Route::post('placeorder', [GeneralController::class, 'placeorder']);
        Route::post('placetailororder', [GeneralController::class, 'placeTailorOrder']);
        Route::post('availablesizelist', [GeneralController::class, 'availablesizelist']);
        Route::post('update_size', [GeneralController::class, 'update_size']);
        Route::post('product_available_quatity', [GeneralController::class, 'product_available_quatity']);
        Route::post('updatecart', [GeneralController::class, 'updatecart']);
        //logout api...........................  
        Route::get('logout', [UserController::class, 'logout']);

    });
});