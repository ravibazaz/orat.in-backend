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
        <span class="text-muted fw-light">eCommerce /</span><span>Edit Travel Expense</span>
    </h4>

    <div class="app-ecommerce">
        <form action="{{ URL::To('admin/exhibition/expense/expense_update',$ExhibitionTravel[0]['id']) }}"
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
                            <input type="hidden" name="ex_type" value="travel">
                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Travel Mode</label>
                                    <select id="travel_mode" class="select2 form-select" name="travel_mode">
                                        <option value=""></option>
                                        <option value="Flight" {{ (isset($ExhibitionTravel[0]['travel_mode']) &&
                                            $ExhibitionTravel[0]['travel_mode']=="Flight" ? 'selected' : '' ) }}>Flight
                                        </option>
                                        <option value="Train" {{(isset($ExhibitionTravel[0]['travel_mode']) &&
                                            $ExhibitionTravel[0]['travel_mode']=="Train" ? 'selected' : '' )}}>Train
                                        </option>
                                        <option value="Bus" {{(isset($ExhibitionTravel[0]['travel_mode']) &&
                                            $ExhibitionTravel[0]['travel_mode']=="Bus" ? 'selected' : '' )}}>Bus
                                        </option>
                                        <option value="Car" {{(isset($ExhibitionTravel[0]['travel_mode']) &&
                                            $ExhibitionTravel[0]['travel_mode']=="Car" ? 'selected' : '' )}}>Car
                                        </option>
                                        <option value="Auto" {{(isset($ExhibitionTravel[0]['travel_mode']) &&
                                            $ExhibitionTravel[0]['travel_mode']=="Auto" ? 'selected' : '' )}}>Auto
                                        </option>
                                        <option value="Other" {{(isset($ExhibitionTravel[0]['travel_mode']) &&
                                            $ExhibitionTravel[0]['travel_mode']=="Other" ? 'selected' : '' )}}>Other
                                        </option>
                                    </select>
                                </div>
                                <input type="hidden" name="travel_id" value="{{$ExhibitionTravel[0]['id'] ?? ''}}">

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Notes</label>

                                    <textarea class="form-control" id="note" name="note"
                                        aria-label="Product SKU">{{ $ExhibitionTravel[0]['note'] ?? '' }}</textarea>
                                </div>

                            </div>
                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Travel Date</label>
                                    <input type="date" class="form-control" id="date"
                                        value="{{ $ExhibitionTravel[0]['date'] ?? '' }}" name="date">

                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Expense Cost</label>
                                    <input type="number" class="form-control" id="expenses_cost"
                                        value="{{ $ExhibitionTravel[0]['expenses_cost'] ?? '' }}" name="expenses_cost">
                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Payment Mode</label>
                                    <select id="payment_mode" class="select2 form-select" name="payment_mode">
                                        <option value=""></option>
                                        <option value="Online" {{(isset($ExhibitionTravel[0]['payment_mode']) &&
                                            $ExhibitionTravel[0]['payment_mode']=="Online" ? 'selected' : '' )}}>Online
                                        </option>
                                        <option value="Upi" {{(isset($ExhibitionTravel[0]['payment_mode']) &&
                                            $ExhibitionTravel[0]['payment_mode']=="Upi" ? 'selected' : '' )}}>Upi
                                        </option>
                                        <option value="Cash" {{(isset($ExhibitionTravel[0]['payment_mode']) &&
                                            $ExhibitionTravel[0]['payment_mode']=="Cash" ? 'selected' : '' )}}>Cash
                                        </option>
                                        <option value="Cheque" {{(isset($ExhibitionTravel[0]['payment_mode']) &&
                                            $ExhibitionTravel[0]['payment_mode']=="Cheque" ? 'selected' : '' )}}>Cheque
                                        </option>
                                    </select>
                                </div>

                            </div>

                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label" for="current_place">Current Place</label>
                                    <input type="text" class="form-control" id="current_place"
                                        value="{{ $ExhibitionTravel[0]['current_place'] ?? '' }}" name="current_place">
                                </div>
                                <div class="col">
                                    <label class="form-label" for="destination">Destination</label>
                                    <input type="text" class="form-control" id="destination"
                                        value="{{ $ExhibitionTravel[0]['destination'] ?? '' }}" name="destination">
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