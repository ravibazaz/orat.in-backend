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
            <span class="text-muted fw-light">eCommerce /</span> Product List
        </h4>

        <!-- Product List Widget -->



        <!-- Product List Table -->
        <div class="card">
            <div class="card-header">

                <div class="d-flex justify-content-between align-items-center row py-3 gap-3 gap-md-0">
                    <div class="col-md-4 product_status">
                    <a href="{{ URL::to('admin/product/create_inventory') }}"><button class="btn btn-info">Create Inventory</button></a>
                    </div>
                    <div class="col-md-4 product_category"></div>
                    <div class="col-md-4 product_stock text-end">
                        <a href="{{ URL::to('admin/product/upload-excel') }}"><button class="btn btn-primary"><i class="fa fa-file-excel"></i> Import Product Excel</button></a>
                        <a href="{{ URL::to('admin/product/add') }}"><button class="btn btn-info">Add Product</button></a>

                    </div>
                </div>
            </div>
            <div class="card-datatable table-responsive">
                <table class="datatables-table table border-top">
                    <thead>
                        <tr>
                            <th>SL.No.</th>
                            <th>Product</th>
                            <th>Sku Code</th>
                            <th>Category</th>
                            <th>In Stock</th>
                            <th>Image</th>
                            <th>Status</th>
                            <th>actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if($product)
                        @foreach($product as $key=> $value)
                        <tr>
                             <td>{{$key+1}}</td>
                        <td>{{ $value->product_title }}<br>{{--<span style="color: red; font-size: small;">after transfer remaining stock:
                            @php if($value->product_stock){echo $value->product_stock->remaining_stock;} @endphp</span>--}}</td>
                        <td>{{ $value->sku }}</td>

                        <td>
                            @php
                                $categoryLabels = $value->categories_list->pluck('title')->filter()->implode(', ');
                                if ($categoryLabels === '' && !empty($value->category)) {
                                    $categoryLabels = $value->category->category_slug ?? $value->category->title ?? '';
                                }
                            @endphp
                            {{ $categoryLabels }}
                        </td>
                        <td>{{ $value->quantity }}</td>
                        <td>
                            <img src="{{media_url('uploads/'.$value->product_thumbail)}}" alt="product" style="width: 100px;height:80px;">
                        </td>
                        <td>@if($value->prod_status=='Published')
                            <a class="btn btn-success btn-sm" href="javascript:void(0);">Publish</a>
                        @elseif($value->prod_status=='Inactive')
                        <a class="btn btn-danger btn-sm" href="javascript:void(0);">Inactive</a>
                        @else
                        @endif
                    </td>

                            <td class="text-end">
                                <div class="dropdown pe-3">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown" aria-expanded="false"><i
                                            class="bx bx-dots-vertical-rounded"></i></button>
                                    <div class="dropdown-menu" style="">
                                        {{-- <a class="dropdown-item" href="http://localhost/orat_backend/admin/order/details"><i class="bx bx-edit-alt me-1"></i> View</a> --}}
                                        <a class="dropdown-item" href="{{ URL::to('admin/product/edit', $value->id) }}"><i
                                                class="bx bx-edit-alt me-1"></i> Edit</a>
                                        {{--<a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-trash me-1"></i>
                                            Delete</a>--}}
                                        {{--<a class="dropdown-item" href="{{ URL::to('admin/product/stock_transfer', $value->id) }}"><i class="bx bx-edit-alt me-1"></i>
                                                Stock transfer to exhibition</a>--}}
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        @endif
                    </tbody>
                </table>
            </div>
        </div>


    </div>
@endsection


