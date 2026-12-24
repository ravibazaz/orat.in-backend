@extends('admin.layouts.main')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">



        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">eCommerce /</span><span>Exhibition Edit User</span>
        </h4>
        <div class="app-ecommerce">
            <form action="{{ URL::To('admin/exhibition/user/update_exhibition_user',$user[0]['id']) }}" id="product_form_submit" method="post" enctype="multipart/form-data">
                @csrf <!-- Add Product -->
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">

                    <div class="d-flex flex-column justify-content-center">
                        <h4 class="mb-1 mt-3">Edit User</h4>
                       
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
                                                for="ecommerce-product-sku">Name</label>
                                            <input type="text" class="form-control" id="user_name" value="{{ $user[0]['name'] }}"
                                                placeholder="Enter Name" name="user_name" required>
                                    </div>

                                    <div class="col">
                                    <label class="form-label"
                                            for="ecommerce-product-sku">Phoneno</label>
                                        <input type="number" min="0" class="form-control" id="phoneno" value="{{ $user[0]['phone_no'] }}"
                                        placeholder="Enter Phone No" name="phoneno" aria-label="Product SKU">
                                    </div>
                                    
                                </div>
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Email</label>
                                            <input type="email" class="form-control" id="email" value="{{ $user[0]['email'] }}"
                                                placeholder="Enter Email" name="email" readonly>
                                                @error('email')
                                    <span class="messages">
                                        <p class="text-danger error">{{ $message }}</p>
                                    </span>
                                    @enderror
                                    </div>
                                    <div class="col">
                                        <label class="form-label" for="password">Password</label>
                                        <input type="password" class="form-control" id="password"
                                            name="password" placeholder="Enter new password (leave blank to keep current)">
                                        @error('password')
                                        <span class="messages">
                                            <p class="text-danger error">{{ $message }}</p>
                                        </span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="col">
                                    <label class="form-label" for="ecommerce-product-name">Exhibition Name</label>
                                    <select name="exhibition_id" id="exhibition_id" class="select2 form-select" required>
                                        <option value=""></option>
                                        @foreach($exhibition as $ex)
                                        <option value="{{$ex->id}}" {{($user[0]['exhibition_id']==$ex->id ? 'selected' : '' )}}>{{ $ex->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-name">Status</label>
                                    <select name="status" id="status" class="select2 form-select" required>
                                        <option value="1"{{($user[0]['status']==1 ? 'selected' : '' )}}>Active</option>
                                        <option value="0" {{($user[0]['status']==0 ? 'selected' : '' )}}>Inactive</option>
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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<script>
    $(document).ready(function() {
        $('#adjustment').on('change', function() {
            var adjust_type = $(this).val();
            if(adjust_type=='Transfer To Website'){
            $('#quantity').val('');
            }
        })

        $('#product_id').on('change', function() {
            var product_id = $(this).val();
            if (product_id) {
                $.ajax({
                    url: "{{ URL::to('admin/exhibition/get-productquantity') }}/" + product_id,
                    type: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        //console.log(data[0].quantity);
                        //$('#stock').empty();
                        $('#stock').val(data[0].quantity);
                       
                    }
                });
            } else {
                $('#stock').empty();
            }
        });
    });
</script>

<script>
    $(document).ready(function() {
      $('#quantity').on('input', function() {
        var value = $(this).val();
        //alert(value);
        var total_stock = $('#stock').val();
        var adjust_type=$('#adjustment').val();
       // alert(adjust_type);
        if(adjust_type=='Transfer To Website'){
       if($.isNumeric(value)){
        if(parseFloat(value) > parseFloat(total_stock) || parseFloat(value)==0){
        
        var value = $(this).val('');
        alert("please enter a currect value");
        }
       }else{
        alert("please enter a number");
        var value = $(this).val('');
       }
    }
      
      })
    })
</script>

