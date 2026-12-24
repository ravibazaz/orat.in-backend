<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\admin\AdminAuthController;
use App\Http\Controllers\admin\BannerController;
use App\Http\Controllers\admin\ProductDetailsBannerController;
use App\Http\Controllers\admin\EventController;
use App\Http\Controllers\admin\CelebrityClosetController;
use App\Http\Controllers\admin\PearlGloryController;
use App\Http\Controllers\admin\BlogController;
use App\Http\Controllers\admin\CategoryController;
use App\Http\Controllers\admin\CampaignController;
use App\Http\Controllers\admin\ProductController;
use App\Http\Controllers\admin\CustomerController;
use App\Http\Controllers\admin\OrderController;
use App\Http\Controllers\admin\ReferralController;
use App\Http\Controllers\admin\ReviewController;
use App\Http\Controllers\admin\SettingController;
use App\Http\Controllers\admin\PaymentController;
use App\Http\Controllers\admin\InvoiceController;
use App\Http\Controllers\admin\DiscountController;
use App\Http\Controllers\admin\ExhibitionController;
use App\Http\Controllers\admin\ExhibitionExpenseController;
use App\Http\Controllers\admin\GiftController;
use App\Http\Controllers\admin\ReportsController;
use App\Http\Controllers\admin\DesignerController;
use App\Http\Controllers\admin\ProductGeneralController;
use App\Http\Controllers\admin\StyleController;
use App\Http\Controllers\admin\PatternController;
use App\Http\Controllers\admin\FabricController;
use App\Http\Controllers\admin\EditController;
use App\Http\Controllers\admin\ProductPageBannerController;
use App\Http\Controllers\admin\BestSellerBannerController;
use App\Http\Controllers\admin\BookAppointmentImageController;
use App\Http\Controllers\admin\SizeChartController;
use App\Http\Controllers\admin\HomeScreenImageController;

Route::get('login', [AdminAuthController::class, 'login'])->name('login');
Route::post('admin-login-action', [AdminAuthController::class, 'adminLoginAction'])->middleware('throttle:5,1');

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['App\Http\Middleware\AdminAuth', 'auth', 'App\Http\Middleware\UseLibraryMedia']], function () {
    // Media library: every uploaded file in one place, used/unused, alt text; picker for all upload fields
    Route::get('media', [App\Http\Controllers\admin\MediaController::class, 'index'])->name('media.index');
    Route::get('media/picker', [App\Http\Controllers\admin\MediaController::class, 'picker'])->name('media.picker');
    Route::post('media/upload', [App\Http\Controllers\admin\MediaController::class, 'upload'])->name('media.upload');
    Route::post('media/rescan', [App\Http\Controllers\admin\MediaController::class, 'rescan'])->name('media.rescan');
    Route::post('media/{media}/alt', [App\Http\Controllers\admin\MediaController::class, 'updateAlt'])->name('media.alt');
    Route::post('media/delete', [App\Http\Controllers\admin\MediaController::class, 'destroy'])->name('media.delete');

    Route::get('dashboard', [AdminAuthController::class, 'dashboard'])->name('dashboard');
    Route::get('enquiry', [AdminAuthController::class, 'enquiry']);
    Route::get('logout', [AdminAuthController::class, 'logout']);

    Route::group(['prefix' => 'product', 'as' => 'product.'], function () {
        Route::get('list', [ProductController::class, 'productList']);
        Route::get('/get-subcategories/{category_id}', [ProductController::class, 'getSubCategories']);
        Route::get('/get-suboccution/{occution_id}', [ProductController::class, 'getSuboccution']);
        Route::get('add', [ProductController::class, 'addProduct']);
        Route::post('add_product_action', [ProductController::class, 'add_product_action']);
        Route::get('edit/{id}', [ProductController::class, 'editProduct']);
        Route::post('update_product_action/{id}', [ProductController::class, 'update_product_action']);
        Route::post('image_delete', [ProductController::class, 'image_delete']);
        Route::get('stock_transfer/{id}', [ProductController::class, 'main_stock_transfer']);
        Route::post('store_main_stock_transfer/{id}', [ProductController::class, 'store_main_stock_transfer']);

        Route::get('size-charts-ui', [SizeChartController::class, 'index']);
        Route::get('size-charts/form_html', [SizeChartController::class, 'form_html']);
        Route::get('size-charts', [SizeChartController::class, 'list']);
        Route::post('size-charts/details', [SizeChartController::class, 'details']);
        Route::post('size-charts/save', [SizeChartController::class, 'upsert']);
        Route::get('size-charts/delete/{id}', [SizeChartController::class, 'delete']);

        Route::get('upload-excel', [ProductController::class, 'uploadExcel']);
        Route::post('upload-excel', [ProductController::class, 'uploadExcelAction']);
        //-----------------product type---------------------------

        Route::get('type', [ProductController::class, 'productTypeList']);
        Route::get('add_product_type_form_html', [ProductController::class, 'add_product_type_form_html']);
        Route::post('add_product_type', [ProductController::class, 'add_product_type']);
        Route::get('edit_product_type', [ProductController::class, 'edit_product_type']);
        Route::get('delete_product_type/{id}', [ProductController::class, 'delete_product_type']);

        //--------------------- Designer -----------------------
        Route::get('designer', [DesignerController::class, 'designer']);
        Route::get('add_designer_form_html', [DesignerController::class, 'add_designer_form_html']);
        Route::post('add_designer', [DesignerController::class, 'add_designer']);
        Route::get('edit_designer', [DesignerController::class, 'edit_designer']);
        Route::get('delete_designer/{id}', [DesignerController::class, 'delete_designer']);
        //--------------------- Designer End -----------------------

        //--------------------- Campaign -----------------------
        Route::get('campaign', [CampaignController::class, 'campaign']);
        Route::get('add_campaign_form_html', [CampaignController::class, 'add_campaign_form_html']);
        Route::post('add_campaign', [CampaignController::class, 'add_campaign']);
        Route::get('edit_campaign', [CampaignController::class, 'edit_campaign']);
        //--------------------- Campaign End -----------------------

        //--------------------- Category -----------------------
        Route::get('category', [CategoryController::class, 'category']);
        Route::get('add_category_form_html', [CategoryController::class, 'add_category_form_html']);
        Route::post('add_category', [CategoryController::class, 'add_category']);
        Route::get('edit_category', [CategoryController::class, 'edit_category']);
        Route::get('delete_category/{id}', [CategoryController::class, 'delete_category']);
        //--------------------- Category End -----------------------
        //--------------------- size -----------------------
        Route::get('size', [ProductGeneralController::class, 'size']);
        Route::get('add_size_form_html', [ProductGeneralController::class, 'add_size_form_html']);
        Route::post('add_size', [ProductGeneralController::class, 'add_size']);
        Route::get('edit_size', [ProductGeneralController::class, 'edit_size']);
        Route::get('delete_size/{id}', [ProductGeneralController::class, 'delete_size']);
        //--------------------- size End -----------------------
        //--------------------- color -----------------------
        Route::get('color', [ProductGeneralController::class, 'color']);
        Route::get('add_color_form_html', [ProductGeneralController::class, 'add_color_form_html']);
        Route::post('add_color', [ProductGeneralController::class, 'add_color']);
        Route::get('edit_color', [ProductGeneralController::class, 'edit_color']);
        Route::get('delete_color/{id}', [ProductGeneralController::class, 'delete_color']);
        //--------------------- color End -----------------------
        //--------------------- occution -----------------------
        Route::get('occution', [ProductGeneralController::class, 'occution']);
        Route::get('add_occution_form_html', [ProductGeneralController::class, 'add_occution_form_html']);
        Route::post('add_occution', [ProductGeneralController::class, 'add_occution']);
        Route::get('edit_occution', [ProductGeneralController::class, 'edit_occution']);
        Route::get('delete_occution/{id}', [ProductGeneralController::class, 'delete_occution']);
        //--------------------- occution End -----------------------
        //--------------------- suboccution -----------------------
        Route::get('suboccution', [ProductGeneralController::class, 'suboccution']);
        Route::get('add_suboccution_form_html', [ProductGeneralController::class, 'add_suboccution_form_html']);
        Route::post('add_suboccution', [ProductGeneralController::class, 'add_suboccution']);
        Route::get('edit_suboccution', [ProductGeneralController::class, 'edit_suboccution']);
        Route::get('delete_suboccution/{id}', [ProductGeneralController::class, 'delete_suboccution']);
        //--------------------- suboccution End -----------------------

        //--------------------- Sub Category -----------------------
        Route::get('sub_category', [CategoryController::class, 'sub_category']);
        Route::get('add_sub_category_form_html', [CategoryController::class, 'add_sub_category_form_html']);
        Route::post('add_sub_category', [CategoryController::class, 'add_sub_category']);
        Route::get('edit_sub_category', [CategoryController::class, 'edit_sub_category']);
        Route::get('delete_sub_category/{id}', [CategoryController::class, 'delete_sub_category']);
        //--------------------- Sub Category End -----------------------

        //--------------------- Style -----------------------
        Route::get('style', [StyleController::class, 'style']);
        Route::get('add_style_form_html', [StyleController::class, 'add_style_form_html']);
        Route::post('add_style', [StyleController::class, 'add_style']);
        Route::get('edit_style', [StyleController::class, 'edit_style']);
        Route::get('delete_style/{id}', [StyleController::class, 'delete_style']);
        //--------------------- Style End -----------------------

        //--------------------- Fabric -----------------------
        Route::get('fabric', [FabricController::class, 'fabric']);
        Route::get('add_fabric_form_html', [FabricController::class, 'add_fabric_form_html']);
        Route::post('add_fabric', [FabricController::class, 'add_fabric']);
        Route::get('edit_fabric', [FabricController::class, 'edit_fabric']);
        Route::get('delete_fabric/{id}', [FabricController::class, 'delete_fabric']);
        //--------------------- Fabric End -----------------------

        //--------------------- Pattern -----------------------
        Route::get('pattern', [PatternController::class, 'pattern']);
        Route::get('add_pattern_form_html', [PatternController::class, 'add_pattern_form_html']);
        Route::post('add_pattern', [PatternController::class, 'add_pattern']);
        Route::get('edit_pattern', [PatternController::class, 'edit_pattern']);
        Route::get('delete_pattern/{id}', [PatternController::class, 'delete_pattern']);
        //--------------------- Pattern End -----------------------

        //--------------------- Edit -----------------------
        Route::get('edit', [EditController::class, 'edit']);
        Route::get('add_edit_form_html', [EditController::class, 'add_edit_form_html']);
        Route::post('add_edit', [EditController::class, 'add_edit']);
        Route::get('edit_edit', [EditController::class, 'edit_edit']);
        Route::get('delete_edit/{id}', [EditController::class, 'delete_edit']);
        //--------------------- Edit End -----------------------

        //--------------------- Book Appointment Image -----------------------
        Route::get('book_appointment_image', [BookAppointmentImageController::class, 'list']);
        Route::get('book_appointment_image/add_form_html', [BookAppointmentImageController::class, 'add_form_html']);
        Route::post('book_appointment_image/add_or_update', [BookAppointmentImageController::class, 'add_or_update']);
        Route::get('book_appointment_image/edit', [BookAppointmentImageController::class, 'edit']);
        //--------------------- Book Appointment Image End -----------------------

        //--------------------- Product Page Banner -----------------------
        Route::get('page-banner', [ProductPageBannerController::class, 'list']);
        Route::get('page-banner/add_form_html', [ProductPageBannerController::class, 'add_form_html']);
        Route::post('page-banner/add_or_update', [ProductPageBannerController::class, 'add_or_update']);
        Route::get('page-banner/delete/{id}', [ProductPageBannerController::class, 'delete']);
        //--------------------- Product Page Banner End -----------------------

        //--------------------- Best Seller Banner -----------------------
        Route::get('best-seller-banner', [BestSellerBannerController::class, 'index']);
        Route::get('best-seller-banner/form', [BestSellerBannerController::class, 'form']);
        Route::post('best-seller-banner/save', [BestSellerBannerController::class, 'save']);
        Route::get('best-seller-banner/delete/{id}', [BestSellerBannerController::class, 'delete']);
        //--------------------- Best Seller Banner End -----------------------

        Route::get('attributes', [ProductController::class, 'attributes']);
        Route::get('inventory', [ProductController::class, 'inventory']);
        Route::get('create_inventory', [ProductController::class, 'create_inventory']);
        Route::post('store_inventory', [ProductController::class, 'store_inventory']);
        Route::get('product_price', [ProductController::class, 'product_price']);
        Route::get('/get-productquantity/{product_id}', [ProductController::class, 'getproductquantity']);
        Route::get('/get-productskucode/{sku}', [ProductController::class, 'getproductskucode']);
    });

    Route::group(['prefix' => 'customer', 'as' => 'customer.'], function () {
        Route::get('list', [CustomerController::class, 'customerList']);
        Route::get('customerview/{id}', [CustomerController::class, 'customerview']);
        Route::get('overview', [CustomerController::class, 'overview']);
        Route::get('security', [CustomerController::class, 'security']);
        Route::get('address_and_billing', [CustomerController::class, 'address_and_billing']);
        Route::get('notification', [CustomerController::class, 'notification']);
        Route::get('delete_customer/{id}', [CustomerController::class, 'delete_customer']);
    });

    Route::group(['prefix' => 'order', 'as' => 'order.'], function () {
        Route::get('list', [OrderController::class, 'orderList']);
        Route::get('details/{order_id}', [OrderController::class, 'details']);
        Route::get('status', [OrderController::class, 'status']);
        Route::get('update_status', [OrderController::class, 'update_status']);
        Route::post('change_status', [OrderController::class, 'change_status']);
        Route::post('change_product_status', [OrderController::class, 'change_product_status']);
        Route::get('user_order_list/{cus_id}', [OrderController::class, 'user_order_list']);
        Route::get('order_product_customer_details/{cus_tailor_id}', [OrderController::class, 'order_product_customer_details']);
        Route::get('customtailoreds', [OrderController::class, 'customtailoreds']);
    });

    Route::group(['prefix' => 'referral', 'as' => 'referral.'], function () {
        Route::get('list', [ReferralController::class, 'referralList']);
        Route::get('add', [ReferralController::class, 'addreferral']);
    });

    Route::group(['prefix' => 'review', 'as' => 'review.'], function () {
        Route::get('list', [ReviewController::class, 'reviewList']);
        Route::get('add', [ReviewController::class, 'addreview']);
    });
    Route::group(['prefix' => 'query', 'as' => 'query.'], function () {
        Route::get('list', [ReviewController::class, 'queryList']);
        Route::get('add', [ReviewController::class, 'addreview']);
    });
    Route::group(['prefix' => 'banner', 'as' => 'banner.'], function () {
        Route::get('list', [BannerController::class, 'bannerList']);
        Route::get('add_banner_form_html', [BannerController::class, 'add_banner_form_html']);
        Route::post('add_banner', [BannerController::class, 'add_banner']);
        Route::get('edit_banner', [BannerController::class, 'edit_banner']);
        Route::get('delete/{id}', [BannerController::class, 'delete']);
        Route::get('subbannerlist', [BannerController::class, 'subbannerlist']);
        Route::get('edit_subbanner', [BannerController::class, 'edit_subbanner']);
        Route::post('update_subbanner', [BannerController::class, 'update_subbanner']);
    });

    Route::group(['prefix' => 'product-details-banner', 'as' => 'product-details-banner.'], function () {
        Route::get('list', [ProductDetailsBannerController::class, 'list']);
        Route::get('add_form_html', [ProductDetailsBannerController::class, 'add_form_html']);
        Route::post('add_or_update', [ProductDetailsBannerController::class, 'add_or_update']);
        Route::get('edit', [ProductDetailsBannerController::class, 'edit']);
        Route::get('delete/{id}', [ProductDetailsBannerController::class, 'delete']);
    });

    /*--------pearl glory route---------------*/
    Route::group(['prefix' => 'pearl-glory', 'as' => 'pearl-glory.'], function () {
        Route::get('list', [PearlGloryController::class, 'pearlGloryList']);
        Route::get('add_pearl_glory_form_html', [PearlGloryController::class, 'add_pearl_glory_form_html']);
        Route::post('add_pearl_glory', [PearlGloryController::class, 'add_pearl_glory']);
        Route::get('edit_pearl_glory', [PearlGloryController::class, 'edit_pearl_glory']);
        Route::get('delete/{id}', [PearlGloryController::class, 'delete_pearl_glory']);
    });
    /*--------events route---------------*/
    Route::group(['prefix' => 'events', 'as' => 'events.'], function () {
        Route::get('list', [EventController::class, 'eventList']);
        Route::get('add_event_form_html', [EventController::class, 'add_event_form_html']);
        Route::post('add_event', [EventController::class, 'add_event']);
        Route::get('edit_event', [EventController::class, 'edit_event']);
        Route::get('delete/{id}', [EventController::class, 'delete']);
    });
    /*--------celebrity closet route---------------*/
    Route::group(['prefix' => 'celebrity-closet', 'as' => 'celebrity-closet.'], function () {
        Route::get('list', [CelebrityClosetController::class, 'celebrityClosetList']);
        Route::get('add_celebrity_closet_form_html', [CelebrityClosetController::class, 'add_celebrity_closet_form_html']);
        Route::post('add_celebrity_closet', [CelebrityClosetController::class, 'add_celebrity_closet']);
        Route::get('edit_celebrity_closet', [CelebrityClosetController::class, 'edit_celebrity_closet']);
        Route::get('delete/{id}', [CelebrityClosetController::class, 'delete']);
    });
    /*--------blog route---------------*/
    Route::group(['prefix' => 'blog', 'as' => 'blog.'], function () {
        Route::get('list', [BlogController::class, 'blogList']);
        Route::get('add_blog_form_html', [BlogController::class, 'add_blog_form_html']);
        Route::post('add_blog', [BlogController::class, 'add_blog']);
        Route::get('edit_blog', [BlogController::class, 'edit_blog']);
        Route::get('delete/{id}', [BlogController::class, 'delete_blog']);
        /*Route::get('subbannerlist', [BlogController::class, 'subbannerlist']);
        Route::get('edit_subbanner', [BlogController::class, 'edit_subbanner']);
        Route::post('update_subbanner', [BlogController::class, 'update_subbanner']);*/
    });
    Route::group(['prefix' => 'reports', 'as' => 'reports.'], function () {
        Route::get('sales', [ReportsController::class, 'salesReport']);
        Route::get('product', [ReportsController::class, 'productReport']);
        Route::get('payment', [ReportsController::class, 'paymentReport']);
    });
    Route::group(['prefix' => 'exhibition', 'as' => 'exhibition.'], function () {

        //exhibition list
        Route::get('list', [ExhibitionController::class, 'list']);
        Route::get('add_exhibition_form_html', [ExhibitionController::class, 'add_exhibition_form_html']);
        Route::post('add_exhibition', [ExhibitionController::class, 'add_exhibition']);
        Route::get('edit_exhibition', [ExhibitionController::class, 'edit_exhibition']);
        Route::get('delete/{id}', [ExhibitionController::class, 'delete']);

        //exhibition query
        Route::get('query', [ExhibitionController::class, 'query']);
        Route::get('inventory', [ExhibitionController::class, 'inventory']);

        //exhibition user
        Route::get('/user/list', [ExhibitionController::class, 'ExhibitionUserlist']);
        Route::get('user/create_exhibition_user', [ExhibitionController::class, 'create_exhibition_user']);
        Route::post('user/store_exhibition_user', [ExhibitionController::class, 'store_exhibition_user']);
        Route::get('user/edit_exhibition_user/{id}', [ExhibitionController::class, 'edit_exhibition_user']);
        Route::post('user/update_exhibition_user/{id}', [ExhibitionController::class, 'update_exhibition_user']);


        Route::get('sales/list', [ExhibitionController::class, 'sales_list']);
        Route::get('sales/create', [ExhibitionController::class, 'sales_create']);
        Route::get('expense', [ExhibitionController::class, 'expense']);
        Route::get('product', [ReportsController::class, 'productReport']);
        Route::get('payment', [ReportsController::class, 'paymentReport']);

        //expense model................
        // Route::get('model', [ExhibitionController::class, 'model_list']);
        Route::get('expense/models', [ExhibitionExpenseController::class, 'models_list']);
        Route::get('expense/models_create', [ExhibitionExpenseController::class, 'models_create']);
        Route::post('expense/store_expense_model', [ExhibitionExpenseController::class, 'store_expense_model']);
        Route::get('expense/models_edit/{id}', [ExhibitionExpenseController::class, 'models_edit']);
        Route::post('expense/update_expense_model/{id}', [ExhibitionExpenseController::class, 'update_expense_model']);
        Route::get('expense/expense_view/{id}', [ExhibitionExpenseController::class, 'expense_view']);
        Route::get('expense/expense_travel_edit/{id}', [ExhibitionExpenseController::class, 'expense_travel_edit']);
        Route::post('expense/expense_update/{id}', [ExhibitionExpenseController::class, 'expense_update']);
        Route::get('expense/expense_hotel_edit/{id}', [ExhibitionExpenseController::class, 'expense_hotel_edit']);
        Route::get('expense/expense_food_edit/{id}', [ExhibitionExpenseController::class, 'expense_food_edit']);
        Route::get('expense/expense_fees_edit/{id}', [ExhibitionExpenseController::class, 'expense_fees_edit']);
        Route::get('expense/expense_commission_edit/{id}', [ExhibitionExpenseController::class, 'expense_commission_edit']);


        //expense staff.............
        Route::get('expense/staff', [ExhibitionExpenseController::class, 'staff_list']);
        Route::get('expense/staff_create', [ExhibitionExpenseController::class, 'staff_create']);
        Route::get('expense/staff_edit/{id}', [ExhibitionExpenseController::class, 'staff_edit']);

        //expense staff.............
        Route::get('expense/owner', [ExhibitionExpenseController::class, 'owner_list']);
        Route::get('expense/owner_create', [ExhibitionExpenseController::class, 'owner_create']);
        Route::get('expense/owner_edit/{id}', [ExhibitionExpenseController::class, 'owner_edit']);


        //expense for other............
        Route::get('expense/others', [ExhibitionExpenseController::class, 'others_list']);

        Route::get('expense/create_stall_expenses', [ExhibitionExpenseController::class, 'create_stall_expenses'])->name('create_stall_expenses');
        Route::post('expense/store_exhibition_stall_rent', [ExhibitionExpenseController::class, 'store_exhibition_stall_rent']);
        Route::get('expense/stall_rent_edit/{id}', [ExhibitionExpenseController::class, 'stall_rent_edit']);
        Route::post('expense/update_stall_rent/{id}', [ExhibitionExpenseController::class, 'update_stall_rent']);

        Route::get('expense/create_courier_expenses', [ExhibitionExpenseController::class, 'create_courier_expenses'])->name('create_courier_expenses');
        Route::post('expense/store_exhibition_courier', [ExhibitionExpenseController::class, 'store_exhibition_courier']);
        Route::get('expense/courier_edit/{id}', [ExhibitionExpenseController::class, 'courier_edit']);
        Route::post('expense/update_courier/{id}', [ExhibitionExpenseController::class, 'update_courier']);

        Route::get('expense/create_mise_expenses', [ExhibitionExpenseController::class, 'create_mise_expenses'])->name('create_mise_expensess');
        Route::post('expense/store_misc_expense', [ExhibitionExpenseController::class, 'store_misc_expense']);
        Route::get('expense/misc_expense_edit/{id}', [ExhibitionExpenseController::class, 'misc_expense_edit']);
        Route::post('expense/update_misc_expense/{id}', [ExhibitionExpenseController::class, 'update_misc_expense']);

        Route::get('expense/create_fabrication_expenses', [ExhibitionExpenseController::class, 'create_fabrication_expenses'])->name('create_fabrication_expenses');
        Route::post('expense/store_fabrication', [ExhibitionExpenseController::class, 'store_fabrication']);
        Route::get('expense/fabrication_edit/{id}', [ExhibitionExpenseController::class, 'fabrication_edit']);
        Route::post('expense/update_fabrication/{id}', [ExhibitionExpenseController::class, 'update_fabrication']);

        Route::get('expense/create_packaging_material', [ExhibitionExpenseController::class, 'create_packaging_material'])->name('create_packaging_material');
        Route::post('expense/store_packaging_material', [ExhibitionExpenseController::class, 'store_packaging_material']);
        Route::get('expense/packagematerial_edit/{id}', [ExhibitionExpenseController::class, 'packagematerial_edit']);
        Route::post('expense/update_package_material/{id}', [ExhibitionExpenseController::class, 'update_package_material']);


        //exhibition product..........
        Route::get('exhibition_product_list', [ExhibitionController::class, 'exhibition_product_list']);
        Route::get('add_exhibition_product', [ExhibitionController::class, 'add_exhibition_product']);
        Route::post('store_exhibition_product', [ExhibitionController::class, 'store_exhibition_product']);
        Route::get('edit_exhibition_product/{id}', [ExhibitionController::class, 'edit_exhibition_product']);
        Route::post('update_exhibition_product_action/{id}', [ExhibitionController::class, 'update_exhibition_product_action']);
        Route::get('create_inventory', [ExhibitionController::class, 'create_inventory']);
        Route::post('store_inventory', [ExhibitionController::class, 'store_inventory']);
        Route::get('/get-productquantity/{product_id}', [ExhibitionController::class, 'getproductquantity']);
        Route::get('stock_transfer/{id}', [ExhibitionController::class, 'main_stock_transfer']);
        Route::post('store_main_stock_transfer/{id}', [ExhibitionController::class, 'store_main_stock_transfer']);
        Route::get('/get-productskucode/{sku}', [ExhibitionController::class, 'getproductskucode']);
        Route::post('image_delete', [ExhibitionController::class, 'image_delete']);

        //orders
        Route::get('order_list', [ExhibitionController::class, 'order_list']);
        Route::get('order_customtailoreds', [ExhibitionController::class, 'order_customtailoreds']);
        Route::get('order_details/{order_id}', [ExhibitionController::class, 'order_details']);
        Route::get('order_product_customer_details/{cus_tailor_id}', [ExhibitionController::class, 'order_product_customer_details']);
    });

    Route::group(['prefix' => 'payment', 'as' => 'payment.'], function () {
        Route::get('list', [PaymentController::class, 'paymentList']);
    });

    Route::group(['prefix' => 'invoice', 'as' => 'invoice.'], function () {
        Route::get('list', [InvoiceController::class, 'invoiceList']);
        Route::get('details', [InvoiceController::class, 'invoicedetails']);
    });

    Route::group(['prefix' => 'discount', 'as' => 'discount.'], function () {
        Route::get('list', [DiscountController::class, 'discountList']);
        Route::get('add_discount_form_html', [DiscountController::class, 'add_discount_form_html']);
        Route::post('add_discount', [DiscountController::class, 'add_discount']);
        Route::get('edit_discount', [DiscountController::class, 'edit_discount']);
        Route::get('delete_discount/{id}', [DiscountController::class, 'delete_discount']);
    });

    Route::group(['prefix' => 'gift', 'as' => 'gift.'], function () {
        Route::get('list', [GiftController::class, 'giftList']);
        Route::get('add_gift_form_html', [GiftController::class, 'add_gift_form_html']);
        Route::post('add_gift', [GiftController::class, 'add_gift']);
        Route::get('edit_gift', [GiftController::class, 'edit_gift']);
        Route::get('delete_gift/{id}', [GiftController::class, 'delete_gift']);
        Route::get('details/{gift_id}', [GiftController::class, 'details']);
        Route::get('orderedList', [GiftController::class, 'orderedGiftList']);
    });

    Route::group(['prefix' => 'setting', 'as' => 'setting.'], function () {
        Route::get('roles', [SettingController::class, 'roles']);
        Route::get('newsletters', [SettingController::class, 'newsletters']);
        Route::get('delete_newsletter/{id}', [SettingController::class, 'delete_newsletter']);
        Route::get('add_roles', [SettingController::class, 'add_roles']);
        Route::post('store_roles', [SettingController::class, 'store_roles']);
        Route::get('edit_roles/{id}', [SettingController::class, 'edit_roles']);
        Route::post('update_roles/{id}', [SettingController::class, 'update_roles']);
        Route::get('delete_role/{id}', [SettingController::class, 'delete_role']);
        Route::get('profile', [SettingController::class, 'profile']);
        Route::get('cms', [SettingController::class, 'cms']);
        Route::get('cms-edit/{id}', [SettingController::class, 'cms_edit']);
        Route::post('cms-edit/{id}', [SettingController::class, 'cms_edit_update']);
        Route::get('shop-online-text', [SettingController::class, 'shop_online_text']);
        Route::post('shop-online-text', [SettingController::class, 'shop_online_text_save']);
        Route::get('store', [SettingController::class, 'store']);
        Route::get('update_cms_status/{id}', [SettingController::class, 'update_cms_status']);

        //product price slab.........
        Route::get('product_price_manage', [SettingController::class, 'product_price_manage']);
        Route::get('product_price_slab_create', [SettingController::class, 'product_price_slab_create']);
        Route::post('store_product_price_slab', [SettingController::class, 'store_product_price_slab']);
        Route::get('product_price_slab_edit/{id}', [SettingController::class, 'product_price_slab_edit']);
        Route::post('update_product_price_slab/{id}', [SettingController::class, 'update_product_price_slab']);
        Route::get('delete_product_price_slab/{id}', [SettingController::class, 'delete_product_price_slab']);


        Route::get('pyments', [SettingController::class, 'pyments']);
        Route::get('checkout', [SettingController::class, 'checkout']);
        Route::get('shipping_and_delivery', [SettingController::class, 'shipping_and_delivery']);
        Route::get('location', [SettingController::class, 'location']);
        Route::get('notification', [SettingController::class, 'notification']);
        Route::post('notification', [SettingController::class, 'notification_update']);
        Route::get('tax', [SettingController::class, 'tax']);
        Route::post('add_tax', [SettingController::class, 'add_tax']);

        // Home Screen Image Management
        Route::get('home-screen-image', [HomeScreenImageController::class, 'list'])->name('setting.home-screen-image');
        Route::get('home-screen-image/add_form_html', [HomeScreenImageController::class, 'add_form_html'])->name('setting.home-screen-image.add_form_html');
        Route::post('home-screen-image/save', [HomeScreenImageController::class, 'save'])->name('setting.home-screen-image.save');
        Route::get('home-screen-image/edit/{id}', [HomeScreenImageController::class, 'edit'])->name('setting.home-screen-image.edit');
        Route::post('home-screen-image/update/{id}', [HomeScreenImageController::class, 'update'])->name('setting.home-screen-image.update');
        Route::get('home-screen-image/delete/{id}', [HomeScreenImageController::class, 'delete'])->name('setting.home-screen-image.delete');
    });
});
