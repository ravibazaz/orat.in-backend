@extends('admin.layouts.main')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">



    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">eCommerce /</span><span>Custom Tailor Details</span>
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
                        @if($custom_tailor->type==='know_my_size')
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-name">Unit type</label>
                                    <select name="product_id" id="product_id" class="select2 form-select" required disabled>
                                        <option value="Cms"  @if($custom_tailor->unit_type == 'cms')
                                            selected @endif >Cms</option>
                                        <option value="inches" @if($custom_tailor->unit_type ==
                                            'inches') selected @endif>Inches</option>
                                    </select>
                                </div>


                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">shoulder</label>
                                    <input type="text" class="form-control" id="shoulder"  name="shoulder"
                                        value="{{ $custom_tailor->shoulder }}" readonly>
                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Top Length</label>
                                    <input type="text" class="form-control" id="top_length"  name="top_length"
                                        value="{{ $custom_tailor->top_length }}" readonly>
                                </div>
                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Bust</label>
                                    <input type="text" class="form-control" id="bust" name="bust"
                                        value="{{ $custom_tailor->bust }}" readonly>
                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Bottom Length</label>
                                    <input type="text" class="form-control" id="bottom_lenth" name="bottom_lenth"
                                        value="{{ $custom_tailor->bottom_length }}" readonly>
                                </div>
                            </div>

                            <div class="row mb-3">


                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Under Bust</label>
                                    <input type="text" class="form-control" id="under_bust" name="under_bust"
                                        value="{{ $custom_tailor->under_bust }}" readonly>
                                </div>
                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Kurta Length</label>
                                    <input type="text" class="form-control" id="kurta_length" name="kurta_length"
                                        value="{{ $custom_tailor->kurta_length }}" readonly>
                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Armhole</label>
                                    <input type="text" class="form-control" id="armhole" name="armhole"
                                        value="{{ $custom_tailor->armhole }}" readonly>
                                </div>
                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Front length Depth</label>
                                    <input type="text" class="form-control" id="front_length_depth" name="front_length_depth"
                                        value="{{ $custom_tailor->front_length_depth }}" readonly>
                                </div>

                            </div>

                            <div class="row mb-3">


                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Sleeve Length</label>
                                    <input type="text" class="form-control" id="sleeve_length" name="sleeve_length"
                                        value="{{ $custom_tailor->sleeve_length }}" readonly>
                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Crotch Length</label>
                                    <input type="text" class="form-control" id="crotch_length" name="crotch_length"
                                        value="{{ $custom_tailor->crotch_length }}" readonly>
                                </div>
                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Bicep</label>
                                    <input type="text" class="form-control" id="bicep" name="bicep"
                                        value="{{ $custom_tailor->bicep }}" readonly>
                                </div>

                            </div>

                            <div class="row mb-3">


                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Back Neck Depth</label>
                                    <input type="text" class="form-control" id="back_neck_depth" name="back_neck_depth"
                                        value="{{ $custom_tailor->back_neck_depth }}" readonly>
                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">eibow</label>
                                    <input type="text" class="form-control" id="eibow" name="eibow"
                                        value="{{ $custom_tailor->eibow }}" readonly>
                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Thigh Circumferences</label>
                                    <input type="text" class="form-control" id="thigh_circumferences" name="thigh_circumferences"
                                        value="{{ $custom_tailor->thigh_circumferences }}" readonly>
                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">waist</label>
                                    <input type="text" class="form-control" id="waist" name="waist"
                                        value="{{ $custom_tailor->waist }}" readonly>
                                </div>

                            </div>

                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Knee Circumferences</label>
                                    <input type="text" class="form-control" id="knee_circumferences" name="knee_circumferences"
                                        value="{{ $custom_tailor->knee_circumferences }}" readonly>
                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Calf Circumferences</label>
                                    <input type="text" class="form-control" id="calf_circumferences" name="calf_circumferences"
                                        value="{{ $custom_tailor->calf_circumferences }}" readonly>
                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Lower Waist</label>
                                    <input type="text" class="form-control" id="lower_waist" name="lower_waist"
                                        value="{{ $custom_tailor->lower_waist }}" readonly>
                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Ankle Circumferences</label>
                                    <input type="text" class="form-control" id="ankle_circumferences" name="ankle_circumferences"
                                        value="{{ $custom_tailor->ankle_circumferences }}" readonly>
                                </div>
                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">hip</label>
                                    <input type="text" class="form-control" id="hip" name="hip"
                                        value="{{ $custom_tailor->hip }}" readonly>
                                </div>


                            </div>

                        </div>
                        @endif

                        @if($custom_tailor->type==='dont_know_my_size')

                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col">
                                   <label class="form-label" for="ecommerce-product-sku">Special Request</label> 
                                   <p>{{$custom_tailor->special_request}}</p>
                                </div>

                            
                            </div>   

                        </div>        


                        @endif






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
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>


