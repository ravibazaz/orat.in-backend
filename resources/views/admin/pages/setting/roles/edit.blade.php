@extends('admin.layouts.main')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">



        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">eCommerce /</span><span>Edit Role</span>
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
            <form action="{{ URL::To('admin/setting/update_roles',$role->id) }}" id="product_form_submit" method="post" enctype="multipart/form-data">
                @csrf <!-- Add Product -->
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">

                    <div class="d-flex flex-column justify-content-center">
                        <h4 class="mb-1 mt-3">Edit Role</h4>
                       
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
                                        placeholder="" name="name" aria-label="User Name" value="{{$user->name}}" required>
                                    </div>

                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Email</label>
                                                <input type="email" class="form-control" id="email"
                                        placeholder="" name="email" aria-label="Email" value="{{$user->email}}" required>
                                    </div>
                                    
                                    
                                </div>
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Password</label>
                                                <input type="password" class="form-control" id="password"
                                        placeholder="" name="password" aria-label="Password" >
                                    </div>
                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Status</label>
                                                <select id="status" class="select2 form-select" name="status">
                                                    <option value="1" @if($user->status==1) selected @endif>Active</option>
                                                    <option value="0" @if($user->status==0) selected @endif>Inactive</option>
                                                </select> 
                                    </div>
                                </div>
                                <div class="row mb-3"> 
                                    <label class="form-check-label mb-4"  for="basic-default-checkbox">Select Options</label>
                                     <div class="col">
                                        <div class="form-check">
                                          <input type="checkbox" @if($role->dashboards==1) checked @endif name="dashboards"  class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox" >Dashboards</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" @if($role->banner==1) checked @endif name="banner"  class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox" >Banner</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" @if($role->master_details==1) checked @endif name="master_details" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Master Details</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" @if($role->products==1) checked @endif name="products" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Products</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" @if($role->discount_on_cart==1) checked @endif name="discount_on_cart" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Discount on Cart</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" @if($role->user_management==1) checked @endif name="user_management" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">User Management</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" @if($role->orders==1) checked @endif name="orders" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Orders</label>
                                        </div>
                                        
                                        
                                        
                                    </div>
                                    <div class="col">
                                        <div class="form-check">
                                          <input type="checkbox" @if($role->gift_cards_managements==1) checked @endif name="gift_cards_managements" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Gift Cards Manage</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" @if($role->coupons==1) checked @endif name="coupons" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Coupon</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" @if($role->book_appointments==1) checked @endif name="book_appointments" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Book Appointments</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" @if($role->reports==1) checked @endif name="reports" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Reports</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" @if($role->exihibitions==1) checked @endif name="exihibitions" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Exhibition</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" @if(isset($role->pearl_glory) && $role->pearl_glory==1) checked @endif name="pearl_glory" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Pearl Glory</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" @if(isset($role->events) && $role->events==1) checked @endif name="events" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Events</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" @if(isset($role->celebrity_closet) && $role->celebrity_closet==1) checked @endif name="celebrity_closet" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Celebrity Closet</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" @if($role->blog==1) checked @endif name="blog" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">
                                          Blog</label> 
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" @if($role->role_managements==1) checked @endif name="role_managements" class="form-check-input" id="basic-default-checkbox" >
                                          <label class="form-check-label" for="basic-default-checkbox">Roles Management</label>
                                        </div>
                                        <div class="form-check">
                                          <input type="checkbox" @if($role->settings==1) checked @endif name="settings" class="form-check-input" id="basic-default-checkbox" >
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


