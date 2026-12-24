@extends('admin.layouts.main')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">



        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">eCommerce /</span><span>Edit Product Price Slab</span>
        </h4>

        <div class="app-ecommerce">
            <form action="{{ URL::To('admin/setting/update_product_price_slab',$price_slab[0]['id']) }}" id="product_form_submit" method="post" enctype="multipart/form-data">
                @csrf <!-- Add Product -->
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">

                    <div class="d-flex flex-column justify-content-center">
                        <h4 class="mb-1 mt-3">Edit</h4>
                       
                    </div>
                   

                </div>

                <div class="row">

                    <!-- First column-->
                    <div class="col-12 col-lg-8">
                        <!-- Product Information -->
                        <div class="card mb-4">
                            {{--<div class="card-header">
                                <h5 class="card-tile mb-0">Inventory information</h5>
                            </div>--}}
                            <div class="card-body">
                                
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Minimum Price(₹)</label>
                                                <input type="number" class="form-control" id="min_price"
                                        placeholder="" name="min_price" value="{{ $price_slab[0]['min_price'] ?? '' }}" aria-label="Product SKU" required>
                                    </div>

                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Maximum Price(₹)</label>
                                                <input type="number" class="form-control" id="max_price"
                                        placeholder="" name="max_price" value="{{ $price_slab[0]['max_price'] ?? '' }}"  aria-label="Product SKU" required>
                                    </div>
                                    
                                </div>
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Discount Type</label>
                                                <select id="discount_type" class="select2 form-select" name="discount_type" required>
                                                    <option value=""></option>
                                                    <option value="Flat"  {{($price_slab[0]['discount_type']=='Flat' ? 'selected' : '' )}}>Flat</option>
                                                    <option value="Percentage" {{($price_slab[0]['discount_type']=='Percentage' ? 'selected' : '' )}}>Percentage</option>
                                                </select>
                                    </div>

                                    <div class="col">
                                    <label class="form-label"
                                            for="ecommerce-product-sku">Discount Amount(₹)</label>
                                        <input type="number" class="form-control" id="discount_amount" placeholder=""
                                             name="discount_amount" value="{{ $price_slab[0]['discount_amount'] ?? '' }}" aria-label="Product SKU" required>
                                    </div>

                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Status</label>
                                                <select id="status" class="select2 form-select" name="status">
                                                    <option value="1" {{($price_slab[0]['status']=='1' ? 'selected' : '' )}} >Active</option>
                                                    <option value="0" {{($price_slab[0]['status']=='0' ? 'selected' : '' )}}>Inactive</option>
                                                </select>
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


