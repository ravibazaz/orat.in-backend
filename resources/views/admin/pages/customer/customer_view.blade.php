@extends('admin.layouts.main')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">



    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">eCommerce /</span><span>Customer Details</span>
    </h4>

    <div class="app-ecommerce">
        <form action="" id="product_form_submit" method="post" enctype="multipart/form-data">
            @csrf
            <!-- Add Product -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">

                <div class="d-flex flex-column justify-content-center">
                    <h4 class="mb-1 mt-3">Details</h4>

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
                                    <label class="form-label" for="ecommerce-product-sku">Customer Name</label>
                                    <input type="text" class="form-control" id="stock" placeholder="0" name="stock"
                                        value="{{ $customers->name }}" readonly>
                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Email</label>
                                    <input type="text" class="form-control" id="email" placeholder="0" name="email"
                                        value="{{ $customers->email }}" readonly>
                                </div>
                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Phoneno</label>
                                    <input type="number" class="form-control" id="phoneno" name="phoneno"
                                        value="{{ $customers->phone_no }}" readonly>
                                </div>
                            </div>

                            <div class="row mb-3">


                                <div class="col">

                                    <label class="form-label" for="ecommerce-product-sku">Address1</label>
                                    <textarea type="text" class="form-control" id="address1" name="address1" value=""
                                        readonly>{{ $cus_address->address ?? '' }}</textarea>
                                </div>
                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Address2</label>
                                    <textarea type="text" class="form-control" id="address" name="address" value=""
                                        readonly>{{ $cus_address->address ?? '' }}</textarea>
                                </div>

                            </div>

                            <div class="row mb-3">


                                <!-- <div class="col">

                                    <label class="form-label" for="ecommerce-product-sku">Country</label>
                                    <input type="text" class="form-control" id="country" name="country"
                                        value="{{ $cus_address->country_name->name ?? '' }}" readonly>
                                </div>

                                <div class="col">

                                    <label class="form-label" for="ecommerce-product-sku">State</label>
                                    <input type="text" class="form-control" id="state" name="state"
                                        value="{{ $cus_address->state_name->name ?? '' }}" readonly>
                                </div>
                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">City</label>
                                    <input type="text" class="form-control" id="city" name="city"
                                        value="{{ $cus_address->city_name->name ?? '' }}" readonly>
                                </div> -->

                            </div>

                            <div class="row mb-3">


                                <div class="col">

                                    <label class="form-label" for="ecommerce-product-sku">Zip Code</label>
                                    <input type="text" class="form-control" id="zip_code" name="zip_code"
                                        value="{{ $cus_address->zip_code ?? '' }}" readonly>
                                </div>

                               <!--  <div class="col">

                                    <label class="form-label" for="ecommerce-product-sku">Po Box</label>
                                    <input type="text" class="form-control" id="po_box" name="po_box"
                                        value="{{ $cus_address->po_box ?? '' }}" readonly>
                                </div>
 -->
                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-name">status</label>
                                    <select name="status" id="ecommerce-status" class="select2 form-select"
                                        data-placeholder="Select status" disabled>
                                        {{--<option value="">Select status</option> --}}
                                        <option value="1" @if($customers->status == '1')
                                            selected @endif >Active</option>
                                        <option value="0" @if($customers->status ==
                                            '0') selected @endif>Inactive</option>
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
    {{--<div class="d-flex align-content-center flex-wrap gap-3">
        <button type="submit" class="btn btn-primary">Submit</button>
    </div>--}}


    </form>
</div>
</div>


@endsection

@section('js')

@endsection