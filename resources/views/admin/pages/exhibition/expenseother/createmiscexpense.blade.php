@extends('admin.layouts.main')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">



        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">eCommerce /</span><span>Create Misc Expense</span>
        </h4>

        <div class="app-ecommerce">
            <form action="{{ URL::To('admin/exhibition/expense/store_misc_expense') }}" id="product_form_submit" method="post" enctype="multipart/form-data">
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
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-name">Exhibition Name</label>
                                        <select name="exhibition_id" id="exhibition_id" class="select2 form-select" required>
                                            <option value=""></option>
                                            @foreach($exhibition as $ex)
                                            <option value="{{$ex->id}}">{{ $ex->name }}</option>
                                            @endforeach
                                        </select>
                                        </div>

                                    <div class="col">
                                    <label class="form-label"
                                            for="ecommerce-product-sku">Date</label>
                                        <input type="date" class="form-control" id="date"
                                        placeholder="" name="date" aria-label="Product SKU" required>
                                    </div>
                                    
                                </div>
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Misc Expense details</label>
                                                <textarea name="misc_expence_details"  class="form-control" id="misc_expence_details"></textarea>
                                    </div>

                                    <div class="col">
                                    <label class="form-label"
                                            for="ecommerce-product-sku">Payment Amount(₹)</label>
                                        <input type="number" min="0" step="0.01" class="form-control" id="misc_amount" placeholder=""
                                             name="misc_amount" aria-label="Product SKU"  required>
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
<script>
    /*flatpickr("#date", {
        // Options here
    });*/
</script>

@endsection


