@extends('admin.layouts.main')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">



        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">eCommerce /</span><span>Create Packaging Material Expense</span>
        </h4>

        <div class="app-ecommerce">
            <form action="{{ URL::To('admin/exhibition/expense/store_packaging_material') }}" id="product_form_submit" method="post" enctype="multipart/form-data">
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
                            {{--<div class="card-header">
                                <h5 class="card-tile mb-0">Inventory information</h5>
                            </div>--}}
                            <div class="card-body">

                                <div class="mb-3">
                                    <label class="form-label" for="ecommerce-product-name">Exhibition Name</label>
                                    <select name="exhibition_id" id="exhibition_id" class="select2 form-select" required>
                                        <option value=""></option>
                                        @foreach($exhibition as $ex)
                                        <option value="{{$ex->id}}">{{ $ex->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <h6 class="mb-1 mt-3 text-primary">PP</h6>
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Payment Amount(₹)</label>
                                            <input type="number" min="0" step="0.01" class="form-control" id="pp_amount"
                                            placeholder="" name="pp_amount" aria-label="Product SKU">
                                    </div>

                                    <div class="col">
                                    <label class="form-label"
                                            for="ecommerce-product-sku">Date</label>
                                        <input type="date" class="form-control" id="pp_date"
                                        placeholder="" name="pp_date" aria-label="Product SKU">
                                    </div>
                                    
                                </div>
                                <h6 class="mb-1 mt-3 text-primary">Tot Bags</h6>
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Amount(₹)</label>
                                            <input type="number" min="0" step="0.01" class="form-control" id="tot_amount"
                                            placeholder="" name="tot_amount" aria-label="Product SKU">
                                    </div>

                                    <div class="col">
                                    <label class="form-label"
                                            for="ecommerce-product-sku">Date</label>
                                        <input type="date" class="form-control" id="tot_date"
                                        placeholder="" name="tot_date" aria-label="Product SKU">
                                    </div>
                                    
                                </div>

                                <h6 class="mb-1 mt-3 text-primary">Paper Bags</h6>
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Amount(₹)</label>
                                            <input type="number" min="0" step="0.01" class="form-control" id="paperbag_amount"
                                            placeholder="" name="paperbag_amount" aria-label="Product SKU">
                                    </div>

                                    <div class="col">
                                    <label class="form-label"
                                            for="ecommerce-product-sku">Date</label>
                                        <input type="date" class="form-control" id="paperbag_date"
                                        placeholder="" name="paperbag_date" aria-label="Product SKU">
                                    </div>
                                    
                                </div>
                                
                                <h6 class="mb-1 mt-3 text-primary">Tags</h6>
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Amount(₹)</label>
                                            <input type="number" min="0" step="0.01" class="form-control" id="tag_amount"
                                            placeholder="" name="tag_amount" aria-label="Product SKU">
                                    </div>

                                    <div class="col">
                                    <label class="form-label"
                                            for="ecommerce-product-sku">Date</label>
                                        <input type="date" class="form-control" id="tag_date"
                                        placeholder="" name="tag_date" aria-label="Product SKU">
                                    </div>
                                    
                                </div>

                                <h6 class="mb-1 mt-3 text-primary">Cartoon</h6>
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Amount(₹)</label>
                                            <input type="number" min="0" step="0.01" class="form-control" id="cartoon_amount"
                                            placeholder="" name="cartoon_amount" aria-label="Product SKU">
                                    </div>

                                    <div class="col">
                                    <label class="form-label"
                                            for="ecommerce-product-sku">Date</label>
                                        <input type="date" class="form-control" id="cartoon_date"
                                        placeholder="" name="cartoon_date" aria-label="Product SKU">
                                    </div>
                                    
                                </div>
                                <h6 class="mb-1 mt-3 text-primary">Others</h6>
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label"
                                            for="ecommerce-product-sku">Other Details</label>
                                            <textarea class="form-control" id="other_details"
                                            placeholder="" name="other_details"></textarea>
                                    </div>
                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Amount(₹)</label>
                                            <input type="number" min="0" step="0.01" class="form-control" id="other_amount"
                                            placeholder="" name="other_amount" aria-label="Product SKU">
                                    </div>

                                    <div class="col">
                                    <label class="form-label"
                                            for="ecommerce-product-sku">Date</label>
                                        <input type="date" class="form-control" id="other_date"
                                        placeholder="" name="other_date" aria-label="Product SKU">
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


