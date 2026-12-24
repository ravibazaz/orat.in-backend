@extends('admin.layouts.main')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">eCommerce /</span><span>Edit Stall Rent Expense</span>
    </h4>

    <div class="app-ecommerce">
        <form action="{{ URL::To('admin/exhibition/expense/update_stall_rent',$stall_rent[0]['id']) }}"
            id="product_form_submit" method="post" enctype="multipart/form-data">
            @csrf
            <!-- Add Product -->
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
                                    <label class="form-label" for="ecommerce-product-name">Exhibition Name</label>
                                    <select name="exhibition_id" id="exhibition_id" class="select2 form-select" required
                                        disabled>
                                        <option value=""></option>
                                        @foreach($exhibition as $ex)
                                        <option value="{{$ex->id}}" {{(isset($stall_rent[0]['exhibition_id']) &&
                                            $stall_rent[0]['exhibition_id']==$ex->id ? 'selected' : '' )}}>{{ $ex->name
                                            }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Date</label>
                                    <input type="date" class="form-control" id="stall_date" placeholder=""
                                        name="stall_date" aria-label="Product SKU"
                                        value="{{ $stall_rent[0]['date'] ?? '' }}" required>
                                </div>

                            </div>
                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Payment By</label>
                                    <select id="payment_mode" class="select2 form-select" name="payment_mode" required>
                                        <option value=""></option>
                                        <option value="Online" {{(isset($stall_rent[0]['payment_mode']) &&
                                            $stall_rent[0]['payment_mode']=='Online' ? 'selected' : '' )}}>Online
                                        </option>
                                        <option value="Cash" {{(isset($stall_rent[0]['payment_mode']) &&
                                            $stall_rent[0]['payment_mode']=='Cash' ? 'selected' : '' )}}>Cash</option>
                                    </select>
                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Payment Amount(₹)</label>
                                    <input type="number" min="0" class="form-control" id="payment_amount" placeholder=""
                                        value="{{ $stall_rent[0]['payment_amount'] ?? '' }}" name="payment_amount"
                                        aria-label="Product SKU" required>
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