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
            <span class="text-muted fw-light">eCommerce /</span><span> Product Stock Transfer</span>
        </h4>

        <div class="app-ecommerce">
            <form action="{{ URL::To('admin/product/store_main_stock_transfer',$product[0]['id']) }}" id="product_form_submit" method="post" enctype="multipart/form-data">
                @csrf <!-- Add Product -->
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">

                    <div class="d-flex flex-column justify-content-center">
                        <h4 class="mb-1 mt-3">Product Stock Transfer</h4>
                       
                    </div>
                   

                </div>

                <div class="row">

                    <!-- First column-->
                    <div class="col-12 col-lg-8">
                        <!-- Product Information -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5 class="card-tile mb-0">stock information</h5>
                            </div>
                            <div class="card-body">
                                <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-name">Product Name</label>
                                    <input type="text" class="form-control" id="product_name"
                                     name="product_name"  aria-label="Product SKU" value="{{isset($product)?$product[0]['product_title']:''}}({{isset($product)?$product[0]['sku']:''}})" readonly>
                                </div>
                                
                                <div class="col">
                                    <label class="form-label"
                                            for="ecommerce-product-sku">Stock</label>
                                    <input type="number" class="form-control" id="total_stock"
                                         name="total_stock" aria-label="Product SKU"  value="{{isset($product)?$product[0]['quantity']:''}}" readonly>
                                </div>
                            </div>

                            <div class=" mb-3">
                               
                                
                               
                                    <label class="form-label"
                                            for="ecommerce-product-sku">Transfer stock To Exhibition</label>
                                    <input type="text" class="form-control" id="transfer_stock"
                                         name="transfer_stock" aria-label="Product SKU" min="1" required>
                                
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
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    /*$(document).ready(function() {
      $('#transfer_stock').on('input', function() {
        var value = $(this).val();
        var total_stock = $('#total_stock').val();
        var web_stock=$('#web_stock').val();
        var ex_stock=$('#ex_stock').val();
       // alert(value);
       if($.isNumeric(value)){
        if(parseFloat(value) > parseFloat(total_stock)){
        alert("please enter a currect value");
        var value = $(this).val('');
        }
       }else{
        alert("please enter a number");
        var value = $(this).val('');
       }
      
      })
    }) */
</script>
<script>
    $(document).ready(function() {
      $('#transfer_stock').on('input', function() {
        var value = $(this).val();
        var total_stock = $('#total_stock').val();
       // alert(value);
       if($.isNumeric(value)){
        if(parseFloat(value) > parseFloat(total_stock) || parseFloat(value)==0){
        alert("please enter a currect value");
        var value = $(this).val('');
        }
       }else{
        alert("please enter a number");
        var value = $(this).val('');
       }
      
      })
    })
</script>

