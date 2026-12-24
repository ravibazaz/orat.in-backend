<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
    <div class="app-brand demo ">
        <a href="{{ URL::to('admin/dashboard') }}" class="app-brand-link">
            <span class="app-brand-logo demo">
                <img src="{{ asset('assets/admin/img/logo_1.png') }}" width="50" alt="">
            </span>
        </a>
        <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto" title="Collapse / expand menu">
            <i class="bx bx-chevron-left bx-sm align-middle"></i>
        </a>
    </div>
    <?php

    $role = App\Models\admin\RoleManagements::where('user_id', Auth()->user()->id)->first();

    /*
     * Active menu: every menu item lists the admin pages it covers (list, add, edit, details ...).
     * The first match wins, so specific patterns come before general ones.
     * The matching item gets "active"; its group(s) get "active open" so they are expanded on load.
     */
    $menuPages = [
        'dashboard' => ['admin/dashboard'],
        'media' => ['admin/media', 'admin/media/*'],

        // Banner
        'banner.list' => ['admin/banner/list', 'admin/banner/add_banner_form_html', 'admin/banner/edit_banner'],
        'banner.details' => ['admin/product-details-banner', 'admin/product-details-banner/*'],
        'banner.sub' => ['admin/banner/subbannerlist', 'admin/banner/edit_subbanner'],

        // Products (before master details: admin/product/edit/{id} is the product edit page)
        'product.list' => ['admin/product/list', 'admin/product/edit/*', 'admin/product/upload-excel', 'admin/product/attributes', 'admin/product/product_price', 'admin/product/type', 'admin/product/*product_type*'],
        'product.add' => ['admin/product/add'],
        'product.inventory' => ['admin/product/inventory', 'admin/product/create_inventory', 'admin/product/stock_transfer/*'],
        'product.page-banner' => ['admin/product/page-banner', 'admin/product/page-banner/*'],
        'product.best-seller' => ['admin/product/best-seller-banner', 'admin/product/best-seller-banner/*'],

        // Master details
        'master.campaign' => ['admin/product/campaign', 'admin/product/*_campaign*'],
        'master.category' => ['admin/product/category', 'admin/product/*category*'],
        'master.style' => ['admin/product/style', 'admin/product/*_style*'],
        'master.fabric' => ['admin/product/fabric', 'admin/product/*_fabric*'],
        'master.pattern' => ['admin/product/pattern', 'admin/product/*_pattern*'],
        'master.edits' => ['admin/product/edit', 'admin/product/add_edit_form_html', 'admin/product/edit_edit', 'admin/product/delete_edit/*'],
        'master.designer' => ['admin/product/designer', 'admin/product/*_designer*'],
        'master.size-charts' => ['admin/product/size-charts', 'admin/product/size-charts-ui', 'admin/product/size-charts/*'],
        'master.size' => ['admin/product/size', 'admin/product/*_size*'],
        'master.color' => ['admin/product/color', 'admin/product/*_color*'],
        'master.occasion' => ['admin/product/occution', 'admin/product/suboccution', 'admin/product/*occution*'],
        'master.book-appointment-image' => ['admin/product/book_appointment_image', 'admin/product/book_appointment_image/*'],

        'discount-on-cart' => ['admin/setting/product_price_manage', 'admin/setting/product_price_slab*', 'admin/setting/delete_product_price_slab/*'],
        'customers' => ['admin/customer', 'admin/customer/*'],

        // Orders
        'orders.list' => ['admin/order/list', 'admin/order/details/*', 'admin/order/user_order_list/*', 'admin/order/status', 'admin/order/update_status'],
        'orders.custom-tailored' => ['admin/order/customtailoreds', 'admin/order/order_product_customer_details/*'],

        // Gift cards
        'gift.ordered' => ['admin/gift/orderedList', 'admin/gift/details/*'],
        'gift.list' => ['admin/gift/list', 'admin/gift/*'],

        'coupon' => ['admin/discount', 'admin/discount/*'],
        'book-appointments' => ['admin/query', 'admin/query/*'],

        // Reports
        'reports.sales' => ['admin/reports/sales'],
        'reports.shipping' => ['admin/reports/product'],

        // Exhibition
        'exhibition.product' => ['admin/exhibition/exhibition_product_list', 'admin/exhibition/add_exhibition_product', 'admin/exhibition/edit_exhibition_product/*', 'admin/exhibition/product'],
        'exhibition.inventory' => ['admin/exhibition/inventory', 'admin/exhibition/create_inventory', 'admin/exhibition/stock_transfer/*'],
        'exhibition.orders.list' => ['admin/exhibition/order_list', 'admin/exhibition/order_details/*'],
        'exhibition.orders.custom-tailored' => ['admin/exhibition/order_customtailoreds', 'admin/exhibition/order_product_customer_details/*'],
        'exhibition.users' => ['admin/exhibition/user/*'],
        'exhibition.expense.models' => ['admin/exhibition/expense/models*'],
        'exhibition.expense.staff' => ['admin/exhibition/expense/staff*'],
        'exhibition.expense.owner' => ['admin/exhibition/expense/owner*'],
        'exhibition.expense.others' => ['admin/exhibition/expense/others', 'admin/exhibition/expense/create_*', 'admin/exhibition/expense/courier_edit/*', 'admin/exhibition/expense/fabrication_edit/*', 'admin/exhibition/expense/misc_expense_edit/*', 'admin/exhibition/expense/packagematerial_edit/*', 'admin/exhibition/expense/stall_rent_edit/*'],
        'exhibition.query' => ['admin/exhibition/query'],
        'exhibition.home-screen-image' => ['admin/setting/home-screen-image', 'admin/setting/home-screen-image/*'],
        'exhibition.list' => ['admin/exhibition/list', 'admin/exhibition/add_exhibition_form_html', 'admin/exhibition/edit_exhibition', 'admin/exhibition/expense', 'admin/exhibition/expense/*'],
        'exhibition.other' => ['admin/exhibition/*'], // e.g. payment, sales: opens the Exhibition group

        'pearl-glory' => ['admin/pearl-glory', 'admin/pearl-glory/*'],
        'events' => ['admin/events', 'admin/events/*'],
        'celebrity-closet' => ['admin/celebrity-closet', 'admin/celebrity-closet/*'],
        'blog' => ['admin/blog', 'admin/blog/*'],
        'roles' => ['admin/setting/roles', 'admin/setting/add_roles', 'admin/setting/edit_roles/*', 'admin/setting/delete_role/*'],
        'newsletter' => ['admin/setting/newsletters', 'admin/setting/delete_newsletter/*'],

        // Settings
        'settings.tax' => ['admin/setting/tax'],
        'settings.cms' => ['admin/setting/cms', 'admin/setting/cms-edit/*', 'admin/setting/update_cms_status/*'],
        'settings.shop-online-text' => ['admin/setting/shop-online-text'],

        // Anything else under these sections still opens the right group
        'product.other' => ['admin/product/*'],
    ];

    $activeMenu = null;
    foreach ($menuPages as $menuKey => $patterns) {
        if (request()->is(...$patterns)) {
            $activeMenu = $menuKey;
            break;
        }
    }
    // Item class: "active" for the current page.
    $menuItem = fn (string $key) => $activeMenu === $key ? 'active' : '';
    // Group class: "active open" when the current page is one of its items (key prefix, e.g. "exhibition.").
    $menuGroup = fn (string ...$prefixes) => $activeMenu !== null && collect($prefixes)->contains(fn ($p) => str_starts_with($activeMenu, $p)) ? 'active open' : '';

    ?>
    <div class="menu-inner-shadow"></div>
    <ul class="menu-inner py-1">
        @if ($role->dashboards == 1)
            <li class="menu-item {{ $menuItem('dashboard') }}">
                <a href="{{ URL::to('admin/dashboard') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-home-circle"></i>
                    <div class="text-truncate" data-i18n="Dashboards">Dashboards</div>
                </a>
            </li>
        @endif
        {{-- All uploaded files in one place (every admin role that can open the panel) --}}
        <li class="menu-item {{ $menuItem('media') }}">
            <a href="{{ URL::to('admin/media') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-images"></i>
                <div class="text-truncate" data-i18n="Media Library">Media Library</div>
            </a>
        </li>
        @if ($role->banner == 1)
            <li class="menu-item {{ $menuGroup('banner.') }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class='menu-icon bx bxs-copy-alt'></i>
                    <div class="text-truncate" data-i18n="Banner">Banner</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ $menuItem('banner.list') }}">
                        <a href="{{ URL::to('admin/banner/list') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Banner List">Banner List</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $menuItem('banner.details') }}">
                        <a href="{{ URL::to('admin/product-details-banner/list') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Product Details Banner">Product Details Banner</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $menuItem('banner.sub') }}">
                        <a href="{{ URL::to('admin/banner/subbannerlist') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Banner List">Sub Banner List</div>
                        </a>
                    </li>

                </ul>
            </li>
        @endif


        @if ($role->master_details == 1)
            <li class="menu-item {{ $menuGroup('master.') }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class='menu-icon bx bxs-copy-alt'></i>
                    <div class="text-truncate" data-i18n="Category">Master Details</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ $menuItem('master.campaign') }}">
                        <a href="{{ URL::to('admin/product/campaign') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Campaign List">Campaign List</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $menuItem('master.category') }}">
                        <a href="{{ URL::to('admin/product/category') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Category List">Category List</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $menuItem('master.style') }}">
                        <a href="{{ URL::to('admin/product/style') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Style List">Style List</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $menuItem('master.fabric') }}">
                        <a href="{{ URL::to('admin/product/fabric') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Fabric List">Fabric List</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $menuItem('master.pattern') }}">
                        <a href="{{ URL::to('admin/product/pattern') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Pattern List">Pattern List</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $menuItem('master.edits') }}">
                        <a href="{{ URL::to('admin/product/edit') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Edits List">Edits List</div>
                        </a>
                    </li>
                    {{-- <li class="menu-item">
                    <a href="{{ URL::to('admin/product/sub_category') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Sub Category Lists">Sub Category List</div>
                    </a>
                </li> --}}

                    <li class="menu-item {{ $menuItem('master.designer') }}">
                        <a href="{{ URL::to('admin/product/designer') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Product List">Designer</div>
                        </a>
                    </li>
                    {{-- <li class="menu-item">
                    <a href="{{ URL::to('admin/product/type') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Product List">Product Type</div>
                    </a>
                </li> --}}
                    <li class="menu-item {{ $menuItem('master.size') }}">
                        <a href="{{ URL::to('admin/product/size') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Add Product">Size</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $menuItem('master.size-charts') }}">
                        <a href="{{ URL::to('admin/product/size-charts-ui') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Add Product">Size Charts</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $menuItem('master.color') }}">
                        <a href="{{ URL::to('admin/product/color') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Add Product">Color</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $menuItem('master.occasion') }}">
                        <a href="{{ URL::to('admin/product/occution') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Add Product">Occasion</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $menuItem('master.book-appointment-image') }}">
                        <a href="{{ URL::to('admin/product/book_appointment_image') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Add Product">Book Appointment Image</div>
                        </a>
                    </li>
                    {{-- <li class="menu-item">
                    <a href="{{ URL::to('admin/product/suboccution') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Add Product">Sub occution</div>
                    </a>
                </li> --}}

                </ul>
            </li>
        @endif
        @if ($role->products == 1)
            <li class="menu-item {{ $menuGroup('product.') }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">

                    <i class="menu-icon tf-icons bx bx-cart-alt"></i>
                    <div class="text-truncate" data-i18n="Products">Products</div>
                </a>
                <ul class="menu-sub">

                    <li class="menu-item {{ $menuItem('product.list') }}">
                        <a href="{{ URL::to('admin/product/list') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Product List">Product List</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $menuItem('product.add') }}">
                        <a href="{{ URL::to('admin/product/add') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Add Product">Add Product</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $menuItem('product.inventory') }}">
                        <a href="{{ URL::to('admin/product/inventory') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Add Product">Product Inventory</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $menuItem('product.page-banner') }}">
                        <a href="{{ URL::to('admin/product/page-banner') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Product Banner">Product Page Banner</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $menuItem('product.best-seller') }}">
                        <a href="{{ URL::to('admin/product/best-seller-banner') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Best Seller Banner">Best Seller Banner</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endif
        {{-- <li class="menu-item">
            <a href="{{ URL::to('admin/product/product_price') }}" class="menu-link">
                <i class='menu-icon bx bx-rupee'></i>
                <div class="text-truncate" data-i18n="Price Management">Price Management</div>
            </a>
        </li> --}}
        @if ($role->discount_on_cart == 1)
            <li class="menu-item {{ $menuItem('discount-on-cart') }}">
                <a href="{{ URL::to('admin/setting/product_price_manage') }}" class="menu-link">
                    <i class='menu-icon bx bx-rupee'></i>
                    <div class="text-truncate" data-i18n="Price Management">Discount On Cart</div>
                </a>
            </li>
        @endif
        @if ($role->user_management == 1)
            <li class="menu-item {{ $menuGroup('customers') }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-user"></i>
                    <div class="text-truncate" data-i18n="User Management">User Management</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ $menuItem('customers') }}">
                        <a href="{{ URL::to('admin/customer/list') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="All Customers">All Customers</div>
                        </a>
                    </li>

                </ul>
            </li>
        @endif
        @if ($role->orders == 1)
            <li class="menu-item {{ $menuGroup('orders.') }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-food-menu"></i>
                    <div class="text-truncate" data-i18n="Orders">Orders</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ $menuItem('orders.list') }}">
                        <a href="{{ URL::to('admin/order/list') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Order List">Order List</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $menuItem('orders.custom-tailored') }}">
                        <a href="{{ URL::to('admin/order/customtailoreds') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Order List">Custom Tailored List</div>
                        </a>
                    </li>
                    <!-- <li class="menu-item">
                    <a href="{{ URL::to('admin/order/status') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Order Status">Order Status</div>
                    </a>
                </li> -->
                </ul>
            </li>
        @endif



        <!--  <li class="menu-item">
            <a href="{{ URL::to('admin/payment/list') }}" class="menu-link">
                <i class='menu-icon bx bx-stopwatch'></i>
                <div class="text-truncate" data-i18n="Payment histories">Payment histories</div>
            </a>
        </li> -->

        {{-- <li class="menu-item">
            <a href="{{ URL::to('admin/gift/list') }}" class="menu-link">
                <i class='menu-icon bx bx-gift'></i>
                <div class="text-truncate" data-i18n="Gift Card">Gift Cards</div>
            </a>
        </li> --}}
        @if ($role->gift_cards_managements == 1)
            <li class="menu-item {{ $menuGroup('gift.') }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-gift"></i>
                    <div class="text-truncate" data-i18n="Gift Cards Manage">Gift Cards Manage</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ $menuItem('gift.list') }}">
                        <a href="{{ URL::to('admin/gift/list') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Order List">Gift Cards</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $menuItem('gift.ordered') }}">
                        <a href="{{ URL::to('admin/gift/orderedList') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Ordered Gift Cards">Ordered Gift Cards</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        {{-- <li class="menu-item">
            <a href="{{ URL::to('admin/product/inventory') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-spreadsheet"></i>
                <div class="text-truncate" data-i18n="Inventory Management">Inventory Management</div>
            </a>
        </li> --}}
        <!--  <li class="menu-item">
            <a href="{{ URL::to('admin/invoice/list') }}" class="menu-link">
                <i class='menu-icon bx bx-receipt'></i>
                <div class="text-truncate" data-i18n="Invoice">Invoice</div>
            </a>
        </li> -->
        @if ($role->coupons == 1)
            <li class="menu-item {{ $menuItem('coupon') }}">
                <a href="{{ URL::to('admin/discount/list') }}" class="menu-link">
                    <i class='menu-icon bx bxs-shopping-bags'></i>
                    <div class="text-truncate" data-i18n="Coupon">Coupon</div>
                </a>
            </li>
        @endif
        @if ($role->book_appointments == 1)
            <li class="menu-item {{ $menuItem('book-appointments') }}">
                <a href="{{ URL::to('admin/query/list') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-spreadsheet"></i>
                    <div class="text-truncate" data-i18n="Book Appointments">Book Appointments</div>
                </a>
            </li>
        @endif
        <!-- <li class="menu-item">
            <a href="{{ URL::to('admin/review/list') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-spreadsheet"></i>
                <div class="text-truncate" data-i18n="Review Management">Review Management</div>
            </a>
        </li> -->
        @if ($role->reports == 1)
            <li class="menu-item {{ $menuGroup('reports.') }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-food-menu"></i>
                    <div class="text-truncate" data-i18n="Reports">Reports</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ $menuItem('reports.sales') }}">
                        <a href="{{ URL::to('admin/reports/sales') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Sales Report">Sales Report</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $menuItem('reports.shipping') }}">
                        <a href="{{ URL::to('admin/reports/product') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Shipping reports">Shipping reports</div>
                        </a>
                    </li>
                    <!--  <li class="menu-item">
                    <a href="{{ URL::to('admin/reports/payment') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Payment report ">Payment report</div>
                    </a>
                </li> -->

                </ul>
            </li>
        @endif
        @if ($role->exihibitions == 1)
            <li class="menu-item {{ $menuGroup('exhibition.') }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-food-menu"></i>
                    <div class="text-truncate" data-i18n="Exhibition">Exhibition</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ $menuItem('exhibition.product') }}">
                        <a href="{{ URL::to('admin/exhibition/exhibition_product_list') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Inventory Management">Exhibition Product</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $menuItem('exhibition.inventory') }}">
                        <a href="{{ URL::to('admin/exhibition/inventory') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Inventory Management">Inventory Management</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $menuGroup('exhibition.orders.') }}">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">

                            <div class="text-truncate" data-i18n="Orders">Orders</div>
                        </a>
                        <ul class="menu-sub">
                            <li class="menu-item {{ $menuItem('exhibition.orders.list') }}">
                                <a href="{{ URL::to('admin/exhibition/order_list') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Order List">Order List</div>
                                </a>
                            </li>
                            <li class="menu-item {{ $menuItem('exhibition.orders.custom-tailored') }}">
                                <a href="{{ URL::to('admin/exhibition/order_customtailoreds') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Order List">Custom Tailored List</div>
                                </a>
                            </li>
                        </ul>
                    </li>
                    <li class="menu-item {{ $menuItem('exhibition.list') }}">
                        <a href="{{ URL::to('admin/exhibition/list') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Exhibition">Exhibition</div>
                        </a>
                    </li>

                    <li class="menu-item {{ $menuItem('exhibition.users') }}">
                        <a href="{{ URL::to('admin/exhibition/user/list') }}" class="menu-link">
                            <div class="text-truncate" data-i18n=" Exhibition User List"> Exhibition User List</div>
                        </a>
                    </li>

                    <li class="menu-item {{ $menuGroup('exhibition.expense.') }}" style="">
                        <a href="javascript:void(0);" class="menu-link menu-toggle">
                            <div class="text-truncate" data-i18n="Exhibition Expense">Exhibition Expense</div>
                        </a>
                        <ul class="menu-sub">
                            {{-- <li class="menu-item">
                            <a href="{{ URL::to('admin/exhibition/model') }}" class="menu-link">
                                <div class="text-truncate" data-i18n="Model">Model</div>
                            </a>
                        </li> --}}
                            <li class="menu-item {{ $menuItem('exhibition.expense.models') }}">
                                <a href="{{ URL::to('admin/exhibition/expense/models') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Model">Model</div>
                                </a>
                            </li>
                            <li class="menu-item {{ $menuItem('exhibition.expense.staff') }}">
                                <a href="{{ URL::to('admin/exhibition/expense/staff') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Staff">Staff</div>
                                </a>
                            </li>
                            <li class="menu-item {{ $menuItem('exhibition.expense.owner') }}">
                                <a href="{{ URL::to('admin/exhibition/expense/owner') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Owner">Owner</div>
                                </a>
                            </li>
                            <li class="menu-item {{ $menuItem('exhibition.expense.others') }}">
                                <a href="{{ URL::to('admin/exhibition/expense/others') }}" class="menu-link">
                                    <div class="text-truncate" data-i18n="Others">Others</div>
                                </a>
                            </li>

                        </ul>
                    </li>
                    <li class="menu-item {{ $menuItem('exhibition.query') }}">
                        <a href="{{ URL::to('admin/exhibition/query') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Exhibition Query">Exhibition Query </div>
                        </a>
                    </li>
                    <li class="menu-item {{ $menuItem('exhibition.home-screen-image') }}">
                        <a href="{{ URL::to('admin/setting/home-screen-image') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Home Screen Image">Home Screen Image</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endif

        @if (isset($role->pearl_glory) && $role->pearl_glory == 1)
        <li class="menu-item {{ $menuGroup('pearl-glory') }}">
            <a href="javascript:void(0);" class="menu-link menu-toggle">
                <i class='menu-icon bx bx-calendar-event'></i>
                <div class="text-truncate" data-i18n="Pearl Glory">Pearl Glory</div>
            </a>
            <ul class="menu-sub">
                <li class="menu-item {{ $menuItem('pearl-glory') }}">
                    <a href="{{ URL::to('admin/pearl-glory/list') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Pearl Glory List">Pearl Glory List</div>
                    </a>
                </li>
            </ul>
        </li>
    @endif

        @if (isset($role->events) && $role->events == 1)
            <li class="menu-item {{ $menuGroup('events') }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class='menu-icon bx bx-calendar-event'></i>
                    <div class="text-truncate" data-i18n="Events">Events</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ $menuItem('events') }}">
                        <a href="{{ URL::to('admin/events/list') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Event List">Event List</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endif
        @if (isset($role->celebrity_closet) && $role->celebrity_closet == 1)
            <li class="menu-item {{ $menuGroup('celebrity-closet') }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class='menu-icon bx bx-closet'></i>
                    <div class="text-truncate" data-i18n="Celebrity Closet">Celebrity Closet</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ $menuItem('celebrity-closet') }}">
                        <a href="{{ URL::to('admin/celebrity-closet/list') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Celebrity Closet List">Celebrity Closet List</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endif
        @if ($role->blog == 1)
            <li class="menu-item {{ $menuGroup('blog') }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class='menu-icon bx bxs-copy-alt'></i>
                    <div class="text-truncate" data-i18n="Banner">Blog</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ $menuItem('blog') }}">
                        <a href="{{ URL::to('admin/blog/list') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Banner List">Blog List</div>
                        </a>
                    </li>
                </ul>
            </li>
        @endif
        @if ($role->role_managements == 1)
            <li class="menu-item {{ $menuItem('roles') }}">
                <a href="{{ URL::to('admin/setting/roles') }}" class="menu-link">
                    <i class="menu-icon tf-icons bx bx-food-menu"></i>
                    <div class="text-truncate" data-i18n="Roles management ">Roles management </div>
                </a>
            </li>
        @endif
        <li class="menu-item {{ $menuItem('newsletter') }}">
            <a href="{{ URL::to('admin/setting/newsletters') }}" class="menu-link">
                <i class="menu-icon tf-icons bx bx-envelope"></i>
                <div class="text-truncate" data-i18n="Newsletter">Newsletter</div>
            </a>
        </li>
        @if ($role->settings == 1)
            <li class="menu-item {{ $menuGroup('settings.') }}">
                <a href="javascript:void(0);" class="menu-link menu-toggle">
                    <i class="menu-icon tf-icons bx bx-food-menu"></i>
                    <div class="text-truncate" data-i18n="Settings">Settings</div>
                </a>
                <ul class="menu-sub">
                    <li class="menu-item {{ $menuItem('settings.tax') }}">
                        <a href="{{ URL::to('admin/setting/tax') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Admin Tax">Tax</div>
                        </a>
                    </li>
                    {{-- <li class="menu-item">
                    <a href="{{ URL::to('admin/setting/profile') }}" class="menu-link">
                        <div class="text-truncate" data-i18n="Admin profile">Profile</div>
                    </a>
                </li> --}}

                    <li class="menu-item {{ $menuItem('settings.cms') }}">
                        <a href="{{ URL::to('admin/setting/cms') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="CMS ">CMS</div>
                        </a>
                    </li>
                    <li class="menu-item {{ $menuItem('settings.shop-online-text') }}">
                        <a href="{{ URL::to('admin/setting/shop-online-text') }}" class="menu-link">
                            <div class="text-truncate" data-i18n="Shop Online Text">Shop Online Text</div>
                        </a>
                    </li>


                </ul>
            </li>
        @endif

        {{-- <li class="menu-item">
        <a href="{{URL::to('admin/review/list')}}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-spreadsheet"></i>
          <div class="text-truncate" data-i18n="Manage Reviews">Manage Reviews</div>
        </a>
      </li>

      <li class="menu-item">
        <a href="{{URL::to('admin/referral/list')}}" class="menu-link">
            <i class='menu-icon tf-icons bx bx-book-open'></i>
          <div class="text-truncate" data-i18n="Referrals">Referrals</div>
        </a>
      </li>

      <li class="menu-item">
        <a href="{{URL::to('admin/setting/store')}}" class="menu-link">
            <i class="menu-icon tf-icons bx bx-cart-alt"></i>
          <div class="text-truncate" data-i18n="Store Details">Store Details</div>
        </a>
      </li>

      <li class="menu-item">
        <a href="{{URL::to('admin/setting/pyments')}}" class="menu-link">
            <i class='menu-icon bx bxs-credit-card-alt'></i>
          <div class="text-truncate" data-i18n="Payments">Payments</div>
        </a>
      </li>

      <li class="menu-item">
        <a href="{{URL::to('admin/setting/checkout')}}" class="menu-link">
            <i class='menu-icon bx bx-hotel'></i>
          <div class="text-truncate" data-i18n="Checkout">Checkout</div>
        </a>
      </li>

      <li class="menu-item">
        <a href="{{URL::to('admin/setting/shipping_and_delivery')}}" class="menu-link">
            <i class='menu-icon bx bx-store'></i>
          <div class="text-truncate" data-i18n="Shipping & Delivery">Shipping & Delivery</div>
        </a>
      </li>

      <li class="menu-item">
        <a href="{{URL::to('admin/setting/location')}}" class="menu-link">
            <i class='menu-icon  bx bx-current-location'></i>
          <div class="text-truncate" data-i18n="Locations">Locations</div>
        </a>
      </li> --}}

        {{-- <li class="menu-item">
        <a href="app-email.html" class="menu-link">
            <i class='menu-icon bx bx-bell-plus'></i>
          <div class="text-truncate" data-i18n="Notifications">Notifications</div>
        </a>
      </li> --}}


    </ul>



</aside>
