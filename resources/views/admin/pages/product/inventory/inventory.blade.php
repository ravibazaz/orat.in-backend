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
            <span class="text-muted fw-light">eCommerce /</span>Website Product Inventory List
        </h4>

        <!-- Product List Widget -->

        <!-- Product List Table -->
        <div class="card">
            <div class="card-header">
              
                <div class="d-flex justify-content-between align-items-center row py-3 gap-3 gap-md-0">
                    <div class="col-md-4 product_status"></div>
                    <div class="col-md-4 product_category"></div>
                    <div class="col-md-4 product_stock text-end">
                        <a href="{{ URL::to('admin/product/create_inventory') }}"><button class="btn btn-info">Create</button></a>

                    </div>
                </div>
            </div>
            {{--<div class="row my-4">
                <div class="col-md-12 float-right text-right" style="text-align: right">
                    <button class="btn btn-secondary add-new btn-primary ms-2" tabindex="0"
                        aria-controls="DataTables_Table_0" type="button" data-bs-toggle="offcanvas"
                        data-bs-target="#offcanvasEcommerceCategoryList">
                        <span><a href="{{ URL::to('admin/blog/create') }}">Add Inventory<i class="bx bx-plus me-0 me-sm-1"></i></a></span>
                    </button>
                </div>
            </div>--}}

            <div class="card-datatable table-responsive">
                <table class="datatables-table table border-top">
                    <thead>
                        <tr>
                            
                            <th>Product Name</th>
                            <th>Adjust Quantity</th>
                            <th>Type</th>
                            <th>Date</th>
                           
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($inventory as $in)
                        @php
                            $product = $in->product_details;
                        @endphp
                        <tr>
                            <td>
                                @if($product)
                                    {{ $product->product_title }} ({{ $product->sku }})
                                @else
                                    <span class="text-muted">Product removed</span>
                                @endif
                            </td>
                            <td>{{ $in->quantity }}</td>
                            <td> <a class="btn btn-success btn-sm" href="javascript:void(0);">{{ $in->adjustment_type}}</a></td>
                            <td>{{ \App\Helpers\Helper::changedate($in->created_at) }}</td>
                            
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

                       
        </div>


    </div>
@endsection
