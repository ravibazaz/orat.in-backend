@extends('admin.layouts.main')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        @if ($message = Session::get('success'))
        <div class="card-header">
            <div class="alert alert-success" role="alert">
                {{ $message }}
            </div>
        </div>
        @endif
        @if ($message = Session::get('error'))
        <div class="card-header">
            <div class="alert alert-danger" role="alert">
                {{ $message }}
            </div>
            
        @endif


        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">eCommerce /</span>Roles Management
        </h4>

        <div class="app-ecommerce-category">
            <!-- Category List Table -->
            <div class="card">
                <div class="card-header">
              
                    <div class="d-flex justify-content-between align-items-center row py-3 gap-3 gap-md-0">
                        <div class="col-md-4 product_status"></div>
                        <div class="col-md-4 product_category"></div>
                        <div class="col-md-4 product_stock text-end">
                            <a href="{{ URL::to('admin/setting/add_roles') }}"><button class="btn btn-info">Add Role</button></a>
                        </div>
                    </div>
                </div>

                <div class="card-datatable table-responsive">
                    <table class="datatables-table table border-top">
                        <thead>
                            <tr>
                                <th>User Name</th>
                                <th>Email</th>
                                <th>Roles Assigned</th>
                                <th>Status</th>
                                <th class="text-lg-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(!empty($roles))
                            @foreach($roles as $key=>$value)
                            <tr>
                                <td>@php if($value->user_id){ @endphp {{ $value->user->name }} @php } @endphp</td> 
                                <td>@php if($value->user_id){ @endphp {{ $value->user->email }} @php } @endphp</td>
                                <td>
                                     @if($value->dashboards==1) 
                                    <a class="btn btn-info btn-sm mb-2" href="javascript:void(0);">Dashboards</a>
                                    @endif
                                    @if($value->banner==1)
                                    <a class="btn btn-info btn-sm mb-2" href="javascript:void(0);">Banner</a>
                                    @endif
                                    @if($value->master_details==1)
                                    <a class="btn btn-info btn-sm mb-2" href="javascript:void(0);">Master Details</a>
                                    @endif
                                    @if($value->products==1)
                                    <a class="btn btn-info btn-sm mb-2" href="javascript:void(0);">Products</a>
                                    @endif
                                    @if($value->discount_on_cart==1)
                                    <a class="btn btn-info btn-sm mb-2" href="javascript:void(0);">Discount On Cart</a>
                                    @endif
                                    @if($value->user_management==1)
                                    <a class="btn btn-info btn-sm mb-2" href="javascript:void(0);">User Management</a>
                                    @endif
                                    @if($value->orders==1)
                                    <a class="btn btn-info btn-sm mb-2" href="javascript:void(0);">Orders</a>
                                    @endif
                                    @if($value->gift_cards_managements==1)
                                    <a class="btn btn-info btn-sm mb-2" href="javascript:void(0);">Gift Cards Managements</a>
                                    @endif
                                    @if($value->coupons==1)
                                    <a class="btn btn-info btn-sm mb-2" href="javascript:void(0);">Coupons</a>
                                    @endif
                                    @if($value->book_appointments==1)
                                    <a class="btn btn-info btn-sm mb-2" href="javascript:void(0);">Book Appointments</a>
                                    @endif
                                    @if($value->reports==1)
                                    <a class="btn btn-info btn-sm mb-2" href="javascript:void(0);">Reports</a>
                                    @endif
                                    @if($value->exihibitions==1)
                                    <a class="btn btn-info btn-sm mb-2" href="javascript:void(0);">Exihibitions</a>
                                    @endif 
                                    @if($value->blog==1)
                                    <a class="btn btn-info btn-sm mb-2" href="javascript:void(0);">Blog</a>
                                    @endif
                                    @if($value->role_managements==1)
                                    <a class="btn btn-info btn-sm mb-2" href="javascript:void(0);">Role Managements</a>
                                    @endif
                                    @if($value->settings==1)
                                    <a class="btn btn-info btn-sm mb-2" href="javascript:void(0);">Settings</a>
                                    @endif

                                </td>
                                <td>@if($value->status=='1')
                                    <a class="btn btn-success btn-sm" href="javascript:void(0);">Active</a>
                                @else
                                <a class="btn btn-danger btn-sm" href="javascript:void(0);">Inactive</a>
                                @endif</td>
                                <td><div class="dropdown pe-3">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown" aria-expanded="false"><i
                                            class="bx bx-dots-vertical-rounded"></i></button>
                                    <div class="dropdown-menu" style="">
                                       
                                        <a class="dropdown-item" href="{{ URL::to('admin/setting/edit_roles',$value->id) }}"><i
                                                class="bx bx-edit-alt me-1"></i> Edit</a>
                                                <a class="dropdown-item" href="{{ URL::to('admin/setting/delete_role', $value->id) }}" onclick="deleteConfirmationGet(event)"><i
                                                    class="bx bx-trash me-1"></i> Delete</a>
                                        
                                    </div>
                                    
                                </div></td>
                            </tr>
                            @endforeach
                            @endif
                           
                        </tbody>
                    </table>
                </div>
            </div>
            
        </div>

    </div>
@endsection


