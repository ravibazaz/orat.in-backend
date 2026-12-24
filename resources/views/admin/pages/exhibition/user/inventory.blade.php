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
            <span class="text-muted fw-light">eCommerce /</span>Exhibition Product Inventory List
        </h4>

        <!-- Product List Widget -->

        <!-- Product List Table -->
        <div class="card">
            <div class="card-header">
              
                <div class="d-flex justify-content-between align-items-center row py-3 gap-3 gap-md-0">
                    <div class="col-md-4 product_status"></div>
                    <div class="col-md-4 product_category"></div>
                    <div class="col-md-4 product_stock text-end">
                        <a href="{{ URL::to('admin/exhibition/create_inventory') }}"><button class="btn btn-info">Create</button></a>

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
                        <tr>
                            <td>{{ $in->product_name->product_title }}({{ $in->product_name->sku }})</td>
                            <td>{{ $in->quantity }}</td>
                            <td>{{ $in->adjustment_type	 }}</td>
                            <td>@php
                                $in_date=$in->created_at;
                                $data=date('d-m-Y', strtotime($in_date) );
                                echo $data;
                                @endphp</td>
                            
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

                        <!-- Offcanvas to add new customer -->
                        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEcommerceCategoryList"
                        aria-labelledby="offcanvasEcommerceCategoryListLabel">
                        <!-- Offcanvas Header -->
                        <div class="offcanvas-header py-4">
                            <h5 id="offcanvasEcommerceCategoryListLabel" class="offcanvas-title">Prodct Price edit</h5>
                            <button type="button" class="btn-close bg-label-secondary text-reset" data-bs-dismiss="offcanvas"
                                aria-label="Close"></button>
                        </div>
                        <!-- Offcanvas Body -->
                        <div class="offcanvas-body border-top">
                            <form class="pt-0" id="eCommerceCategoryListForm" onsubmit="return true">
                                <!-- Title -->

                                <div class="mb-4 ecommerce-select2-dropdown">
                                  <label class="form-label">Select Product </label>
                                  <select id="ecommerce-category-status" class="select2 form-select"
                                      data-placeholder="Select Product ">
                                      <option value="">Select Product </option>
                                      <option value="Publish">Salwar</option>
                                      <option value="Inactive">Pajama</option>
                                  </select>
                              </div>
                                <div class="mb-3">
                                    <label class="form-label" for="ecommerce-category-title"> Product Quantity</label>
                                    <input type="text" class="form-control" id="ecommerce-category-title"
                                        placeholder="Enter Product name" value="salwar" name="categoryTitle"
                                        aria-label="category title">
                                </div>
                                <div class="mb-3">
                                    <label class="form-label" for="ecommerce-category-title">Product Price</label>
                                    <input type="text" class="form-control" id="ecommerce-category-title"
                                        placeholder="Enter Product name" value="1000" name="categoryTitle"
                                        aria-label="category title">
                                </div>
                               
        
        
        
                                <!-- Status -->
        
                                <!-- Submit and reset -->
                                <div class="mb-3">
                                    <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit">Add</button>
                                    <button type="reset" class="btn bg-label-danger" data-bs-dismiss="offcanvas">Discard</button>
                                </div>
                            </form>
                        </div>
                    </div>
        </div>


    </div>
@endsection
