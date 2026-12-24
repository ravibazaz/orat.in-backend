@extends('admin.layouts.main')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">



        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">eCommerce /</span><span>Create Fabrication Expense</span>
        </h4>

        <div class="app-ecommerce">
            <form action="{{ URL::To('admin/exhibition/expense/store_fabrication') }}" id="product_form_submit" method="post" enctype="multipart/form-data">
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
                                            <label class="form-label" for="ecommerce-product-name">Fabrication Type</label>
                                            <select name="fabrication_type" id="fabrication_type" class="select2 form-select" required>
                                                <option value=""></option>
                                                <option value="Light">Light</option>
                                                <option value="Stand">Stand</option>
                                                <option value="Table">Table</option>
                                            </select>
                                            </div>
                                    
                                </div>
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Price(₹)</label>
                                                <input type="number" min="0" step="0.01" class="form-control" id="price"
                                        placeholder="" name="price" aria-label="Product SKU" required>
                                    </div>

                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Quantity</label>
                                                <input type="number" min="0" class="form-control" id="quantity"
                                        placeholder="" name="quantity" aria-label="Product SKU" required>
                                    </div>
                                    
                                </div>


                                <button type="button" class="btn btn-primary" onclick="addRow()">Fabrication Charges+</button>
                                <div id="fabricationrow"> </div>
                                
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
    function addRow(){
        var html = `
                <div class="row mb-3">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="fabrication">fabrication Details</label>
                    <textarea id="fabrication_details" name="fabrication_details[]" class="form-control"></textarea>                 
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="paymentAmount">Amount(₹)</label>
                    <input type="number" min="0" step="0.01" id="amount" class="form-control" placeholder="" name="amount[]" required>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="paymentAmount">Date</label>
                    <input type="date" id="date" class="form-control" placeholder="" name="date[]" required>
                </div>
            </div>
            <div class="col-md-2 d-flex align-items-center">Remove
                <i class="fa fa-trash" style="color:red;" onclick="removeRow(this)" aria-hidden="true"></i>
            </div>
        </div>
        `;
        $('#fabricationrow').append(html);
        $('.select22').select2();
    }

    function removeRow(element) {
    element.closest('.row').remove();
}

</script>

@endsection


