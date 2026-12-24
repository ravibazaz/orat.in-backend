@extends('admin.layouts.main')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">



        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">eCommerce /</span><span>Create Roles</span>
        </h4>

        <div class="app-ecommerce">
            @if (count($errors) > 0)
            <div class="alert alert-danger">
              <ul>
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
              @endif
            <form action="{{ URL::To('admin/setting/store_roles') }}" id="product_form_submit" method="post" enctype="multipart/form-data">
                @csrf <!-- Add Product -->
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">

                    <div class="d-flex flex-column justify-content-center">
                        <h4 class="mb-1 mt-3">Create</h4>
                       
                    </div>
                   

                </div>

                <div class="row">


                    <!-- First column-->
                    <div class="col-12 col-lg-8">
                        <!-- Product Information -->
                        <div class="card mb-4">
                            
                            <div class="card-body">
                                
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">User Name</label>
                                                <input type="text" class="form-control" id="user_name"
                                        placeholder="" name="name" aria-label="User Name" required>
                                    </div>

                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Email</label>
                                                <input type="email" class="form-control" id="email"
                                        placeholder="" name="email" aria-label="Email" required>
                                    </div>
                                    
                                    
                                </div>
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Password</label>
                                                <input type="password" class="form-control" id="password"
                                        placeholder="" name="password" aria-label="Password" required>
                                    </div>
                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Status</label>
                                                <select id="status" class="select2 form-select" name="status">
                                                    <option value="1">Active</option>
                                                    <option value="0">Inactive</option>
                                                </select>
                                    </div>
                                </div> 
                                <div class="row mb-3">
                                    <label class="form-check-label mb-4"  for="basic-default-checkbox">Select Options</label>
                                     <div class="col">
                                         <div class="form-check">
                                          <input type="checkbox" name="dashboards" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Dashboards</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" name="banner" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Banner</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" name="master_details" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Master Details</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" name="products" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Products</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" name="discount_on_cart" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Discount on Cart</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" name="user_management" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">User Management</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" name="orders" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Orders</label>
                                        </div>
                                        
                                        
                                        
                                    </div>
                                    <div class="col">
                                        <div class="form-check">
                                          <input type="checkbox" name="gift_cards_managements" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Gift Cards Manage</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" name="coupons" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Coupon</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" name="book_appointments" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Book Appointments</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" name="reports" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Reports</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" name="exihibitions" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Exhibition</label>
                                        </div>
       
                                        <div class="form-check">
                                          <input type="checkbox" name="pearl_glory" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Pearl Glory</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" name="events" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Events</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" name="celebrity_closet" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Celebrity Closet</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" name="blog" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Blog</label>
                                        </div> 
                                        <div class="form-check">
                                          <input type="checkbox" name="role_managements" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Roles Management</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" name="settings" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Settings</label>
                                        </div>
                                        
                                    </div>

                                    
                                    
                                </div>

                                
                            </div>
                        </div>
                        <!-- /Product Information -->
                        

                        <!-- Inventory -->

                        <!-- /Inventory -->
                    </div>
                    <!-- /Second column -->

                    <!-- Second column -->
                    
                        <!-- /Pricing Card -->
                       
                    </div>
                    <!-- /Second column -->
                </div>
                <div class="d-flex align-content-center flex-wrap gap-3">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
               
            </form>
        </div>
    </div>

    
@endsection

@section('js')

@endsection


