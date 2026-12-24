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
            <span class="text-muted fw-light">eCommerce /</span>Product Price Slab
        </h4>

        <div class="app-ecommerce-category">
            <!-- Category List Table -->
            <div class="card">
                <div class="card-header">
              
                    <div class="d-flex justify-content-between align-items-center row py-3 gap-3 gap-md-0">
                        <div class="col-md-4 product_status"></div>
                        <div class="col-md-4 product_category"></div>
                        <div class="col-md-4 product_stock text-end">
                            <a href="{{ URL::to('admin/setting/product_price_slab_create') }}"><button class="btn btn-info">Create</button></a>
                        </div>
                    </div>
                </div>
                {{--<div class="row my-4">
                    <div class="col-md-12 float-right text-right" style="text-align: right">
                        <button class="btn btn-secondary add-new btn-primary ms-2" tabindex="0"
                            aria-controls="DataTables_Table_0" type="button" data-bs-toggle="offcanvas"
                            data-bs-target="#offcanvasEcommerceCategoryList">
                            <span><i class="bx bx-plus me-0 me-sm-1"></i>Add Exhibition User</span>
                        </button>
                    </div>
                </div>--}}

                <div class="card-datatable table-responsive">
                    <table class="datatables-table table border-top">
                        <thead>
                            <tr>
                                <th>Price Range(₹)</th>
                                <th>Discount Type</th>
                                <th>Discount Amount(₹)</th>
                                <th>Status</th>
                                <th class="text-lg-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(!empty($price_slab_list))
                            @foreach($price_slab_list as $key=>$value)
                            <tr>
                                <td>{{ $value->min_price }}-{{ $value->max_price }}</td>
                                <td>{{ $value->discount_type }}</td>
                                <td>{{ $value->discount_amount }}</td>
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
                                        {{--<a class="dropdown-item" href="{{ URL::to('admin/exhibition/expense_view', $value->id) }}"><i
                                                class="bx bx-edit-alt me-1"></i> details</a>
                                        <a class="dropdown-item" href="{{ URL::to('admin/exhibition/view', $value->id) }}"><i
                                                class="bx bx-edit-alt me-1"></i> View</a>--}}
                                        <a class="dropdown-item" href="{{ URL::to('admin/setting/product_price_slab_edit',$value->id) }}"><i
                                                class="bx bx-edit-alt me-1"></i> Edit</a>
                                                <a class="dropdown-item" href="{{ URL::to('admin/setting/delete_product_price_slab', $value->id) }}" onclick="deleteConfirmationGet(event)"><i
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


