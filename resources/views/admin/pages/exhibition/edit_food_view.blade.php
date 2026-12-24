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
        </div>
        @endif


        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">eCommerce /</span><span>Edit Food Expense</span>
        </h4>

        <div class="app-ecommerce">
            <form action="{{ URL::To('admin/exhibition/expense/expense_update',$ExhibitionFood[0]['id']) }}"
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

                            <div class="card-body">
                                <input type="hidden" name="ex_type" value="food">
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Date</label>
                                        <input type="date" class="form-control" id="date_food"
                                            value="{{ $ExhibitionFood[0]['date'] ?? ''  }}" name="date_food">

                                    </div>

                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Food Name</label>
                                        <input type="text" class="form-control" id="food_name"
                                            value="{{ $ExhibitionFood[0]['food_name'] ?? ''  }}" name="food_name">
                                    </div>
                                    <input type="hidden" name="food_id" value="{{$ExhibitionFood[0]['id'] ?? '' }}">

                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Food Type</label>
                                        <select id="food_type" class="select2 form-select" name="food_type">
                                            <option value=""></option>
                                            <option value="Breakfast" {{(isset($ExhibitionFood[0]['food_type']) &&
                                                $ExhibitionFood[0]['food_type']=="Breakfast" ? 'selected' : '' )}}>
                                                Breakfast
                                            </option>
                                            <option value="Lunch" {{(isset($ExhibitionFood[0]['food_type']) &&
                                                $ExhibitionFood[0]['food_type']=="Lunch" ? 'selected' : '' )}}>Lunch
                                            </option>
                                            <option value="Snacks" {{(isset($ExhibitionFood[0]['food_type']) &&
                                                $ExhibitionFood[0]['food_type']=="Snacks" ? 'selected' : '' )}}>Snacks
                                            </option>
                                            <option value="Dinner" {{(isset($ExhibitionFood[0]['food_type']) &&
                                                $ExhibitionFood[0]['food_type']=="Dinner" ? 'selected' : '' )}}>Dinner
                                            </option>
                                            <option value="Others" {{(isset($ExhibitionFood[0]['food_type']) &&
                                                $ExhibitionFood[0]['food_type']=="Others" ? 'selected' : '' )}}>Others
                                            </option>
                                        </select>
                                    </div>

                                </div>

                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Expense Cost</label>
                                        <input type="number" class="form-control" id="expenses_cost_food"
                                            value="{{ $ExhibitionFood[0]['expenses_cost'] ?? ''  }}"
                                            name="expenses_cost_food">
                                    </div>
                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Payment Mode</label>
                                        <select id="payment_mode_food" class="select2 form-select"
                                            name="payment_mode_food">
                                            <option value=""></option>
                                            <option value="Online" {{(isset($ExhibitionFood[0]['payment_mode']) &&
                                                $ExhibitionFood[0]['payment_mode']=="Online" ? 'selected' : '' )}}>
                                                Online
                                            </option>
                                            <option value="Upi" {{(isset($ExhibitionFood[0]['payment_mode']) &&
                                                $ExhibitionFood[0]['payment_mode']=="Upi" ? 'selected' : '' )}}>Upi
                                            </option>
                                            <option value="Cash" {{(isset($ExhibitionFood[0]['payment_mode']) &&
                                                $ExhibitionFood[0]['payment_mode']=="Cash" ? 'selected' : '' )}}>Cash
                                            </option>
                                            <option value="Cheque" {{(isset($ExhibitionFood[0]['payment_mode']) &&
                                                $ExhibitionFood[0]['payment_mode']=="Cheque" ? 'selected' : '' )}}>
                                                Cheque
                                            </option>
                                        </select>
                                    </div>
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


                <div class="d-flex align-content-center flex-wrap gap-3">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>

            </form>
        </div>
    </div>


    @endsection
    @section('js')
    @endsection