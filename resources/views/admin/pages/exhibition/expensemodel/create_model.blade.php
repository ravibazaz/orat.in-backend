@extends('admin.layouts.main')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">



    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">eCommerce /</span>Exhibition Model
    </h4>

    <div class="app-ecommerce-category">
        <!-- Category List Table -->
        <div class="card">

            <div class="card-body">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="Travel-tab" data-bs-toggle="tab" data-bs-target="#Travel"
                            type="button" role="tab" aria-controls="Travel" aria-selected="true">Travel</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="Hotel-tab" data-bs-toggle="tab" data-bs-target="#Hotel"
                            type="button" role="tab" aria-controls="Hotel" aria-selected="false">Hotel</button>
                    </li>
                    {{--<li class="nav-item" role="presentation">
                        <button class="nav-link" id="Food-tab" data-bs-toggle="tab" data-bs-target="#Food" type="button"
                            role="tab" aria-controls="Food" aria-selected="false">Food</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="Fees-tab" data-bs-toggle="tab" data-bs-target="#Fees" type="button"
                            role="tab" aria-controls="Fees" aria-selected="false">Fees</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="Commission-tab" data-bs-toggle="tab" data-bs-target="#Commission"
                            type="button" role="tab" aria-controls="Commission"
                            aria-selected="false">Commission</button>
                    </li>--}}
                </ul>

                <form action="{{ URL::To('admin/exhibition/expense/store_expense_model') }}" method="post"
                    enctype="multipart/form-data">
                    @csrf
                    <div class="card-body">
                        <div class="row mb-3">
                            <div class="col">
                                <label class="form-label" for="ecommerce-product-sku">Model Name</label>
                                <input type="text" class="form-control" id="model_name" name="model_name"
                                    aria-label="Product SKU" required>
                            </div>


                            <div class="col">
                                <label class="form-label" for="ecommerce-product-name">Exhibition Name</label>
                                <select name="exhibition_id" id="exhibition_id" class="select2 form-select" required>
                                    <option value=""></option>
                                    @foreach($exhibition as $ex)
                                    <option value="{{$ex->id}}">{{ $ex->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <input type="hidden" name="exhibition_type" value="model">
                        </div>

                        {{--<div class="col">
                            <label class="form-label" for="ecommerce-product-name">Organized Exhibition User</label>
                            <select name="organize_user" id="organize_user" class="select2 form-select" required>
                                <option value=""></option>
                                @foreach($exhibition_user as $exu)
                                <option value="{{$exu->id}}">{{ $exu->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <input type="hidden" name="exhibition_type" value="model">
                    </div>--}}


                    <div class="d-flex justify-content-between align-items-center border-top pt-3">
                    </div>

                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="Travel" role="tabpanel" aria-labelledby="Travel-tab">
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Travel Mode</label>
                                        <select id="travel_mode" class="select2 form-select" name="travel_mode">
                                            <option value=""></option>
                                            <option value="Flight">Flight</option>
                                            <option value="Train">Train</option>
                                            <option value="Bus">Bus</option>
                                            <option value="Car">Car</option>
                                            <option value="Auto">Auto</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>

                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Notes</label>

                                        <textarea class="form-control" id="note" name="note"
                                            aria-label="Product SKU"></textarea>
                                    </div>

                                </div>
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Travel Date</label>
                                        <input type="date" class="form-control" id="date" name="date">

                                    </div>

                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Expense Cost</label>
                                        <input type="number" min="0" class="form-control" id="expenses_cost"
                                            name="expenses_cost">
                                    </div>

                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Payment Mode</label>
                                        <select id="payment_mode" class="select2 form-select" name="payment_mode">
                                            <option value=""></option>
                                            <option value="Online">Online</option>
                                            <option value="Upi">Upi</option>
                                            <option value="Cash">Cash</option>
                                            <option value="Cheque">Cheque</option>
                                        </select>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="Hotel" role="tabpanel" aria-labelledby="Hotel-tab">
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Hotel Name</label>
                                        <input type="text" class="form-control" id="hotel_name" name="hotel_name">
                                    </div>

                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">City</label>
                                        <input type="text" class="form-control" id="city" name="city">
                                    </div>

                                </div>
                                <div class="row mb-3">
                                    {{--<div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Room Type</label>
                                        <input type="text" class="form-control" id="room_type" name="room_type">

                                    </div>--}}

                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Checkin Date</label>
                                        <input type="date" class="form-control" id="checkin" name="checkin">

                                    </div>

                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Checkout Date</label>
                                        <input type="date" class="form-control" id="checkout" name="checkout">

                                    </div>



                                </div>
                                <div class="row mb-3">

                                    {{--<div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Expense Cost</label>
                                        <input type="number" min="0" class="form-control" id="expenses_cost_hotel"
                                            name="expenses_cost_hotel">

                                    </div>

                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Payment Mode</label>
                                        <select id="payment_mode_hotel" class="select2 form-select"
                                            name="payment_mode_hotel">
                                            <option value=""></option>
                                            <option value="Online">Online</option>
                                            <option value="Upi">Upi</option>
                                            <option value="Cash">Cash</option>
                                            <option value="Cheque">Cheque</option>
                                        </select>
                                    </div>--}}

                                </div>

                                <div class="row mb-3">
                                    <div class="container mt-5">
                                        <button type="button" class="btn btn-primary" onclick="addRow()">Add
                                            Payment+</button>
                                        <div id="paymentRows">
                                            <!-- Initial Row -->
                                            {{--<div class="row mb-3">
                                                <div class="col-md-5">
                                                    <div class="form-group">
                                                        <label for="paymentMode1">Payment Mode</label>
                                                        <select id="paymentMode1" class="form-control">
                                                            <option value="credit_card">Credit Card</option>
                                                            <option value="paypal">PayPal</option>
                                                            <option value="bank_transfer">Bank Transfer</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-5">
                                                    <div class="form-group">
                                                        <label for="paymentAmount1">Payment Amount</label>
                                                        <input type="text" id="paymentAmount1" class="form-control"
                                                            placeholder="Enter amount">
                                                    </div>
                                                </div>
                                                <div class="col-md-2 d-flex align-items-center">
                                                    <span class="remove-row" onclick="removeRow(this)">Remove</span>
                                                </div>
                                            </div>--}}
                                        </div>


                                    </div>
                                </div>


                            </div>
                            <!--submit-->

                            <div class="d-flex align-content-left flex-wrap gap-3">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="Food" role="tabpanel" aria-labelledby="Food-tab">
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Date</label>
                                        <input type="date" class="form-control" id="date_food" name="date_food">

                                    </div>

                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Food Name</label>
                                        <input type="text" class="form-control" id="food_name" name="food_name">
                                    </div>

                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Food Type</label>
                                        <select id="food_type" class="select2 form-select" name="food_type">
                                            <option value=""></option>
                                            <option value="Breakfast">Breakfast</option>
                                            <option value="Lunch">Lunch</option>
                                            <option value="Snacks">Snacks</option>
                                            <option value="Dinner">Dinner</option>
                                            <option value="Others">Others</option>
                                        </select>
                                    </div>

                                </div>

                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Expense Cost</label>
                                        <input type="number" min="0" class="form-control" id="expenses_cost_hotel"
                                            name="expenses_cost_hotel">
                                    </div>
                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Payment Mode</label>
                                        <select id="payment_mode_hotel" class="select2 form-select"
                                            name="payment_mode_hotel">
                                            <option value=""></option>
                                            <option value="Online">Online</option>
                                            <option value="Upi">Upi</option>
                                            <option value="Cash">Cash</option>
                                            <option value="Cheque">Cheque</option>
                                        </select>
                                    </div>
                                </div>




                            </div>
                        </div>
                        <div class="tab-pane fade" id="Fees" role="tabpanel" aria-labelledby="Fees-tab">
                            <div class="card-body">
                                {{--<div class="row mb-3">


                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Payment Date</label>
                                        <input type="date" class="form-control" id="date_fees" name="date_fees">

                                    </div>
                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Payment Mode</label>
                                        <select id="payment_mode_fees" class="select2 form-select"
                                            name="payment_mode_fees">
                                            <option value=""></option>
                                            <option value="Online">Online</option>
                                            <option value="Upi">Upi</option>
                                            <option value="Cash">Cash</option>
                                            <option value="Cheque">Cheque</option>
                                        </select>
                                    </div>

                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="ecommerce-product-sku">Payment Amount</label>
                                    <input type="number" min="0" class="form-control" id="payment_amount_fees"
                                        name="payment_amount_fees">

                                </div>--}}

                                <button type="button" class="btn btn-primary" onclick="addRowfees()">Add
                                    Payment+</button>
                                <div id="paymentRows_fees">
                                </div>





                            </div>
                        </div>
                        <div class="tab-pane fade" id="Commission" role="tabpanel" aria-labelledby="Commission-tab">
                            <div class="card-body">
                                <div class="row mb-3">


                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Payment Date</label>
                                        <input type="date" class="form-control" id="date_commission"
                                            name="date_commission">

                                    </div>
                                    <div class="col">
                                        <label class="form-label" for="ecommerce-product-sku">Payment Mode</label>
                                        <select id="payment_mode_commission" class="select2 form-select"
                                            name="payment_mode_commission">
                                            <option value=""></option>
                                            <option value="Online">Online</option>
                                            <option value="Upi">Upi</option>
                                            <option value="Cash">Cash</option>
                                            <option value="Cheque">Cheque</option>
                                        </select>
                                    </div>

                                </div>

                                <div class="mb-3">
                                    <label class="form-label" for="ecommerce-product-sku">Payment Amount</label>
                                    <input type="number" min="0" class="form-control" id="payment_amount_commission"
                                        name="payment_amount_commission">

                                </div>




                            </div>

                            <!--submit-->
                            <div class="d-flex align-content-center flex-wrap gap-3">
                                <button type="submit" class="btn btn-primary">Submit</button>
                            </div>


                        </div>


                    </div>
            </div>
            </form>
        </div>


    </div>

</div>

</div>

<script>
    $(document).ready(function() {
            $("#datepicker").datepicker({
                dateFormat: "d-m-yy"
            }).val()
    
        });
</script>
@endsection
@section('js')
<script>
    function addRow(){
        var html = `
                <div class="row mb-3">
            <div class="col-md-5">
                <div class="form-group">
                    <label for="paymentMode">Payment Mode</label>
                    <select id="payment_mode_hotel" class="select21 form-select" name="payment_mode_hotel[]" required>
                    <option value="">Select Value</option>
                    <option value="Online">Online</option>
                    <option value="Upi">Upi</option>
                    <option value="Cash">Cash</option>
                    <option value="Cheque">Cheque</option>
                    </select>                   
                </div>
            </div>
            <div class="col-md-5">
                <div class="form-group">
                    <label for="paymentAmount">Payment Amount</label>
                    <input type="text" id="paymentAmount" class="form-control" placeholder="Enter amount" name="hotel_pay_amount[]" required>
                </div>
            </div>
            <div class="col-md-2 d-flex align-items-center">Remove
                <i class="fa fa-trash" style="color:red;" onclick="removeRow(this)" aria-hidden="true"></i>
            </div>
        </div>
        `;
        $('#paymentRows').append(html);
       // document.getElementById('paymentRows').insertAdjacentHTML('beforeend', newRow);
        $('.select21').select2();
    }

    function removeRow(element) {
    element.closest('.row').remove();
}
</script>
<script>
    function addRowfees(){
        var html = `
                <div class="row mb-3">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="paymentMode">Payment Mode</label>
                    <select id="payment_mode_fees" class="select22 form-select" name="payment_mode_fees[]" required>
                    <option value="">Select Value</option>
                    <option value="Online">Online</option>
                    <option value="Upi">Upi</option>
                    <option value="Cash">Cash</option>
                    <option value="Cheque">Cheque</option>
                    </select>                   
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="paymentAmount">Payment Amount</label>
                    <input type="text" id="payment_amount_fees" class="form-control" placeholder="Enter amount" name="payment_amount_fees[]" required>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="paymentAmount">Payment Date</label>
                    <input type="date" id="date_fees" class="form-control" placeholder="Enter amount" name="date_fees[]" required>
                </div>
            </div>
            <div class="col-md-2 d-flex align-items-center">Remove
                <i class="fa fa-trash" style="color:red;" onclick="removeRowfees(this)" aria-hidden="true"></i>
            </div>
        </div>
        `;
        $('#paymentRows_fees').append(html);
       // document.getElementById('paymentRows').insertAdjacentHTML('beforeend', newRow);
        $('.select22').select2();
    }

    function removeRowfees(element) {
    element.closest('.row').remove();
}

</script>
@endsection