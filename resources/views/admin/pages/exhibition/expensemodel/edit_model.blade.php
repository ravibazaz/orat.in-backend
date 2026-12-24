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
                          <button class="nav-link active" id="Travel-tab" data-bs-toggle="tab" data-bs-target="#Travel" type="button" role="tab" aria-controls="Travel" aria-selected="true">Travel</button>
                        </li>
                        <li class="nav-item" role="presentation">
                          <button class="nav-link" id="Hotel-tab" data-bs-toggle="tab" data-bs-target="#Hotel" type="button" role="tab" aria-controls="Hotel" aria-selected="false">Hotel</button>
                        </li>
                        <li class="nav-item" role="presentation">
                          <button class="nav-link" id="Food-tab" data-bs-toggle="tab" data-bs-target="#Food" type="button" role="tab" aria-controls="Food" aria-selected="false">Food</button>
                        </li>
                        <li class="nav-item" role="presentation">
                          <button class="nav-link" id="Fees-tab" data-bs-toggle="tab" data-bs-target="#Fees" type="button" role="tab" aria-controls="Fees" aria-selected="false">Fees</button>
                        </li>
                        <li class="nav-item" role="presentation">
                          <button class="nav-link" id="Commission-tab" data-bs-toggle="tab" data-bs-target="#Commission" type="button" role="tab" aria-controls="Commission" aria-selected="false">Commission</button>
                        </li>
                      </ul>

                    <form action="{{ URL::To('admin/exhibition/expense/update_expense_model',$expense_details['id']) }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body"> 
                       <div class="row mb-3">
                        <div class="col">
                        <label class="form-label"
                                for="ecommerce-product-sku">Model Name</label>
                             <input type="text" class="form-control"  id="model_name" value="{{ $expense_details['expenser_name'] }}" 
                             name="model_name" aria-label="Product SKU" required>
                       </div>

                       
                        <div class="col">
                        <label class="form-label" for="ecommerce-product-name">Exhibition Name</label>
                        <select name="exhibition_id" id="exhibition_id" class="select2 form-select" required>
                            <option value=""></option>
                            @foreach($exhibition as $ex)
                            <option value="{{$ex->id}}" {{($expense_details['exhibition_id']==$ex->id ? 'selected' : '' )}}>{{ $ex->name }}</option>
                            @endforeach
                        </select>
                        </div>

                        {{--<div class="col">
                            <label class="form-label" for="ecommerce-product-name">Organized Exhibition User</label>
                            <select name="organize_user" id="organize_user" class="select2 form-select" required>
                                <option value=""></option>
                                @foreach($exhibition_user as $exu)
                                <option value="{{$exu->id}}" {{($expense_details['organize_user']==$exu->id ? 'selected' : '' )}}>{{ $exu->name }}</option>
                                @endforeach
                            </select>
                            </div>
                            <input type="hidden" name="exhibition_type" value="model">
                        </div>--}} 

                    </div>
                    <div class="d-flex justify-content-between align-items-center border-top pt-3">
                                    
                                    
                    </div>

                      <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="Travel" role="tabpanel" aria-labelledby="Travel-tab">
                            <div class="card-body">
                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label"
                                            for="ecommerce-product-sku">Travel Mode</label>
                                        <select id="travel_mode" class="select2 form-select"  name="travel_mode">
                                            <option value=""></option>
                                            <option value="Flight"  {{ (isset($ExhibitionTravel[0]['travel_mode']) && $ExhibitionTravel[0]['travel_mode'] == "Flight" ? 'selected' : '') }}>Flight</option>
                                            <option value="Train"  {{(isset($ExhibitionTravel[0]['travel_mode']) && $ExhibitionTravel[0]['travel_mode']=="Train" ? 'selected' : '' )}}>Train</option>
                                            <option value="Bus"  {{(isset($ExhibitionTravel[0]['travel_mode']) && $ExhibitionTravel[0]['travel_mode']=="Bus" ? 'selected' : '' )}}>Bus</option>
                                            <option value="Car"  {{(isset($ExhibitionTravel[0]['travel_mode']) && $ExhibitionTravel[0]['travel_mode']=="Car" ? 'selected' : '' )}}>Car</option>
                                            <option value="Auto"  {{(isset($ExhibitionTravel[0]['travel_mode']) && $ExhibitionTravel[0]['travel_mode']=="Auto" ? 'selected' : '' )}}>Auto</option>
                                            <option value="Other"  {{(isset($ExhibitionTravel[0]['travel_mode']) && $ExhibitionTravel[0]['travel_mode']=="Other" ? 'selected' : '' )}}>Other</option>
                                        </select>
                                </div>
                                <input type="hidden" name="travel_id" value="{{$ExhibitionTravel[0]['id'] ?? ''}}">

                                <div class="col">
                                <label class="form-label"
                                        for="ecommerce-product-sku">Notes</label>
                                    
                                     <textarea class="form-control" id="note" 
                                     name="note" aria-label="Product SKU">{{ $ExhibitionTravel[0]['note'] ?? '' }}</textarea>
                                </div>
                                
                            </div>
                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label"
                                            for="ecommerce-product-sku">Travel Date</label>
                                        <input type="date" class="form-control" id="date"  value="{{ $ExhibitionTravel[0]['date'] ?? '' }}"
                                             name="date">
                                            
                                </div>

                                <div class="col">
                                    <label class="form-label"
                                            for="ecommerce-product-sku">Expense Cost</label>
                                        <input type="number" min="0" class="form-control" id="expenses_cost"  value="{{ $ExhibitionTravel[0]['expenses_cost'] ?? '' }}"
                                             name="expenses_cost">       
                                </div>

                                <div class="col">
                                    <label class="form-label"
                                            for="ecommerce-product-sku">Payment Mode</label>
                                            <select id="payment_mode" class="select2 form-select" name="payment_mode">
                                                <option value=""></option>
                                                <option value="Online"  {{(isset($ExhibitionTravel[0]['payment_mode']) && $ExhibitionTravel[0]['payment_mode']=="Online" ? 'selected' : '' )}}>Online</option>
                                                    <option value="Upi"  {{(isset($ExhibitionTravel[0]['payment_mode']) && $ExhibitionTravel[0]['payment_mode']=="Upi" ? 'selected' : '' )}}>Upi</option>
                                                    <option value="Cash"  {{(isset($ExhibitionTravel[0]['payment_mode']) && $ExhibitionTravel[0]['payment_mode']=="Cash" ? 'selected' : '' )}}>Cash</option>
                                                    <option value="Cheque"  {{(isset($ExhibitionTravel[0]['payment_mode']) && $ExhibitionTravel[0]['payment_mode']=="Cheque" ? 'selected' : '' )}}>Cheque</option>
                                            </select>
                                </div>
                                
                            </div>

                            </div>
                        </div>
                        <div class="tab-pane fade" id="Hotel" role="tabpanel" aria-labelledby="Hotel-tab">
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Hotel Name</label>
                                            <input type="text" class="form-control" id="hotel_name" value="{{ $ExhibitionHotel[0]['hotel_name'] ?? ''  }}"
                                                 name="hotel_name">
                                    </div>

                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">City</label>
                                            <input type="text" class="form-control" id="city" value="{{ $ExhibitionHotel[0]['city'] ?? ''  }}"
                                                 name="city" >
                                    </div>
                                    <input type="hidden" name="hotel_id" value="{{$ExhibitionHotel[0]['id'] ?? ''  }}">
                                    
                                </div>
                                <div class="row mb-3">
                                    {{--<div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Room Type</label>
                                            <input type="text" class="form-control" id="room_type"  value="{{ $ExhibitionHotel[0]['room_type'] ?? ''  }}"
                                                 name="room_type">
                                                
                                    </div>--}}
                                    
                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Checkin Date</label>
                                            <input type="date" class="form-control" id="checkin" value="{{ $ExhibitionHotel[0]['checkin'] ?? ''  }}"
                                                 name="checkin" >
                                                
                                    </div>

                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Checkout Date</label>
                                            <input type="date" class="form-control" id="checkout" value="{{ $ExhibitionHotel[0]['checkout'] ?? ''  }}"
                                                 name="checkout">
                                                
                                    </div>

                                    
                                    
                                </div>
                                {{--<div class="row mb-3">
                                
                                <div class="col">
                                    <label class="form-label"
                                            for="ecommerce-product-sku">Expense Cost</label>
                                        <input type="number" min="0" class="form-control" id="expenses_cost_hotel" value="{{ $ExhibitionHotel[0]['expenses_cost'] }}"
                                             name="expenses_cost_hotel">
                                            
                                </div>

                                <div class="col">
                                    <label class="form-label"
                                            for="ecommerce-product-sku">Payment Mode</label>
                                            <select id="payment_mode_hotel" class="select2 form-select" name="payment_mode_hotel">
                                                <option value=""></option>
                                                <option value="Online"  {{($ExhibitionHotel[0]['payment_mode']=="Online" ? 'selected' : '' )}}>Online</option>
                                                <option value="Upi"  {{($ExhibitionHotel[0]['payment_mode']=="Upi" ? 'selected' : '' )}}>Upi</option>
                                                <option value="Cash"  {{($ExhibitionHotel[0]['payment_mode']=="Cash" ? 'selected' : '' )}}>Cash</option>
                                                <option value="Cheque"  {{($ExhibitionHotel[0]['payment_mode']=="Cheque" ? 'selected' : '' )}}>Cheque</option>
                                            </select>
                                </div>

                            </div>--}}

                            <div class="row">
                            <div class="container mt-5">
                                <button type="button" class="btn btn-primary" onclick="addRow()">Add Payment+</button>
                                    <div id="paymentRows">
                                        <!-- Initial Row -->
                                        @if(!empty($ExhibitionHotel[0]->exhibition_hotel_payment))
                                        @foreach($ExhibitionHotel[0]->exhibition_hotel_payment as $key=>$value)
                                        <div class="row mb-3" id="row_{{ $value->id }}">
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label for="paymentMode1">Payment Mode</label>
                                                    <select id="payment_mode_hotel" class="select2 form-select" name="payment_mode_hotel[]" required>
                                                        <option value="">Select Value</option>
                                                        <option value="Online" {{($value->payment_mode=="Online" ? 'selected' : '' )}}>Online</option>
                                                        <option value="Upi" {{($value->payment_mode=="Upi" ? 'selected' : '' )}}>Upi</option>
                                                        <option value="Cash" {{($value->payment_mode=="Cash" ? 'selected' : '' )}}>Cash</option>
                                                        <option value="Cheque" {{($value->payment_mode=="Cheque" ? 'selected' : '' )}}>Cheque</option>
                                                        </select>  
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label for="paymentAmount">Payment Amount</label>
                                                    <input type="text" id="hotel_pay_amount" class="form-control" placeholder="Enter amount" name="hotel_pay_amount[]" value="{{$value->payment_amount}}" required>
                                                </div>
                                            </div>
                                            <div class="col-md-2 d-flex align-items-center">Remove
                                                <i class="fa fa-trash" style="color:red;" onclick="removeRow(this)" aria-hidden="true"></i>
                                            </div>
                                        </div>
                                        @endforeach
                                        @endif
                                    </div>
                                    
                                    
                            </div>
                        </div>

                               
                              
                                
                            </div>
                        </div>
                        <div class="tab-pane fade" id="Food" role="tabpanel" aria-labelledby="Food-tab">
                            <div class="card-body">
                                <div class="row mb-3">
                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Date</label>
                                            <input type="date" class="form-control" id="date_food" value="{{ $ExhibitionFood[0]['date'] ?? ''  }}"
                                                 name="date_food">
                                                
                                    </div>

                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Food Name</label>
                                            <input type="text" class="form-control" id="food_name" value="{{ $ExhibitionFood[0]['food_name'] ?? ''  }}"
                                                 name="food_name">
                                    </div>
                                    <input type="hidden" name="food_id" value="{{$ExhibitionFood[0]['id'] ?? '' }}">  
                                    
                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Food Type</label>
                                            <select id="food_type" class="select2 form-select"  name="food_type">
                                                <option value=""></option>
                                                <option value="Breakfast"  {{(isset($ExhibitionFood[0]['food_type']) && $ExhibitionFood[0]['food_type']=="Breakfast" ? 'selected' : '' )}}>Breakfast</option>
                                                <option value="Lunch"  {{(isset($ExhibitionFood[0]['food_type']) && $ExhibitionFood[0]['food_type']=="Lunch" ? 'selected' : '' )}}>Lunch</option>
                                                <option value="Snacks"  {{(isset($ExhibitionFood[0]['food_type']) && $ExhibitionFood[0]['food_type']=="Snacks" ? 'selected' : '' )}}>Snacks</option>
                                                <option value="Dinner"  {{(isset($ExhibitionFood[0]['food_type']) && $ExhibitionFood[0]['food_type']=="Dinner" ? 'selected' : '' )}}>Dinner</option>
                                                <option value="Others"  {{(isset($ExhibitionFood[0]['food_type']) && $ExhibitionFood[0]['food_type']=="Others" ? 'selected' : '' )}}>Others</option>
                                            </select>
                                    </div>
                                    
                                </div>
                             
                                <div class="row mb-3">
                                    <div class="col">
                                    <label class="form-label"
                                            for="ecommerce-product-sku">Expense Cost</label>
                                        <input type="number" min="0" class="form-control" id="expenses_cost_hotel" value="{{ $ExhibitionFood[0]['expenses_cost'] ?? ''  }}"
                                             name="expenses_cost_hotel">
                                    </div>
                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Payment Mode</label>
                                                <select id="payment_mode_hotel" class="select2 form-select" name="payment_mode_hotel">
                                                    <option value=""></option>
                                                    <option value="Online"  {{(isset($ExhibitionFood[0]['payment_mode']) && $ExhibitionFood[0]['payment_mode']=="Online" ? 'selected' : '' )}}>Online</option>
                                                    <option value="Upi"  {{(isset($ExhibitionFood[0]['payment_mode']) && $ExhibitionFood[0]['payment_mode']=="Upi" ? 'selected' : '' )}}>Upi</option>
                                                    <option value="Cash"  {{(isset($ExhibitionFood[0]['payment_mode']) && $ExhibitionFood[0]['payment_mode']=="Cash" ? 'selected' : '' )}}>Cash</option>
                                                    <option value="Cheque"  {{(isset($ExhibitionFood[0]['payment_mode']) && $ExhibitionFood[0]['payment_mode']=="Cheque" ? 'selected' : '' )}}>Cheque</option>
                                                </select>
                                    </div>      
                                </div>

                               
                              
                                
                            </div>
                        </div>
                        <div class="tab-pane fade" id="Fees" role="tabpanel" aria-labelledby="Fees-tab">
                            <div class="card-body">
                                {{--<div class="row mb-3">
                                    

                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Payment Date</label>
                                            <input type="date" class="form-control" id="date_fees" value="{{ $ExhibitionFee[0]['payment_date'] }}"
                                                 name="date_fees">
                                                
                                    </div>
                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Payment Mode</label>
                                                <select id="payment_mode_fees" class="select2 form-select"  name="payment_mode_fees">
                                                    <option value=""></option>
                                                    <option value="Online"  {{($ExhibitionFee[0]['payment_mode']=="Online" ? 'selected' : '' )}}>Online</option>
                                                    <option value="Upi"  {{($ExhibitionFee[0]['payment_mode']=="Upi" ? 'selected' : '' )}}>Upi</option>
                                                    <option value="Cash"  {{($ExhibitionFee[0]['payment_mode']=="Cash" ? 'selected' : '' )}}>Cash</option>
                                                    <option value="Cheque"  {{($ExhibitionFee[0]['payment_mode']=="Cheque" ? 'selected' : '' )}}>Cheque</option>
                                                </select>
                                    </div>
                                    <input type="hidden" name="fee_id" value="{{($ExhibitionFee[0]['id']) }}"> 
                                </div>
                             
                                <div class="mb-3">
                                    <label class="form-label"
                                            for="ecommerce-product-sku">Payment Amount</label>
                                        <input type="number" min="0" class="form-control" id="payment_amount_fees" value="{{ $ExhibitionFee[0]['payment_amount'] }}"
                                             name="payment_amount_fees">
                                            
                                </div>--}}

                                <button type="button" class="btn btn-primary" onclick="addRowfees()">Add Payment+</button>
                                <div id="paymentRows_fees">
                                    @if($ExhibitionFee)
                                    @foreach($ExhibitionFee as $key=>$value)
                                    <div class="row mb-3" id="row_{{ $value->id }}">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="paymentMode">Payment Mode</label>
                                                <select id="payment_mode_fees" class="select22 form-select" name="payment_mode_fees[]" required>
                                                <option value="">Select Value</option>
                                                <option value="Online" {{($value->payment_mode=="Online" ? 'selected' : '' )}}>Online</option>
                                                <option value="Upi" {{($value->payment_mode=="Upi" ? 'selected' : '' )}}>Upi</option>
                                                <option value="Cash" {{($value->payment_mode=="Cash" ? 'selected' : '' )}}>Cash</option>
                                                <option value="Cheque" {{($value->payment_mode=="Cheque" ? 'selected' : '' )}}>Cheque</option>
                                                </select>                   
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="paymentAmount">Payment Amount</label>
                                                <input type="text" id="payment_amount_fees" class="form-control" placeholder="Enter amount" name="payment_amount_fees[]" value="{{ $value->payment_amount }}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="paymentAmount">Payment Date</label>
                                                <input type="date" id="date_fees" class="form-control"  value="{{ $value->payment_date }}" name="date_fees[]" required>
                                            </div>
                                        </div>
                                        <div class="col-md-2 d-flex align-items-center">Remove
                                            <i class="fa fa-trash" style="color:red;" onclick="removeRowfees(this)" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                    @endforeach
                                    @endif  
                                </div>
                                <input type="hidden" name="fee_id" value="{{ $ExhibitionFee[0]['id'] ?? '' }}"> 


                               
                              
                                
                            </div>
                        </div>
                        <div class="tab-pane fade" id="Commission" role="tabpanel" aria-labelledby="Commission-tab">
                            <div class="card-body">
                                <div class="row mb-3">
                                    

                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Payment Date</label>
                                            <input type="date" class="form-control" id="date_commission" value="{{ $ExhibitionCommission[0]['payment_date'] ?? '' }}"
                                                 name="date_commission">
                                                
                                    </div>
                                    <div class="col">
                                        <label class="form-label"
                                                for="ecommerce-product-sku">Payment Mode</label>
                                                <select id="payment_mode_commission" class="select2 form-select"  name="payment_mode_commission">
                                                    <option value="" ></option>
                                                    <option value="Online"  {{(isset($ExhibitionCommission[0]['payment_mode']) && $ExhibitionCommission[0]['payment_mode']=="Online" ? 'selected' : '' )}}>Online</option>
                                                    <option value="Upi"  {{(isset($ExhibitionCommission[0]['payment_mode']) && $ExhibitionCommission[0]['payment_mode']=="Upi" ? 'selected' : '' )}}>Upi</option>
                                                    <option value="Cash"  {{(isset($ExhibitionCommission[0]['payment_mode']) && $ExhibitionCommission[0]['payment_mode']=="Cash" ? 'selected' : '' )}}>Cash</option>
                                                    <option value="Cheque"  {{(isset($ExhibitionCommission[0]['payment_mode']) && $ExhibitionCommission[0]['payment_mode']=="Cheque" ? 'selected' : '' )}}>Cheque</option>
                                                </select>
                                    </div>
                                    <input type="hidden" name="commission_id" value="{{ $ExhibitionCommission[0]['id']  ?? '' }}">
                                </div>
                             
                                <div class="mb-3">
                                    <label class="form-label"
                                            for="ecommerce-product-sku">Payment Amount</label>
                                        <input type="number" min="0" class="form-control" id="payment_amount_commission" value="{{ $ExhibitionCommission[0]['payment_amount']  ?? ''  }}"
                                             name="payment_amount_commission">
                                            
                                </div>

                               
                              
                                
                            </div>

                            <!--submit-->
                         <div class="d-flex align-content-center flex-wrap gap-3">
                            <button type="submit" class="btn btn-primary">Submit</button>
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
     var i=1;
    function addRow(){
        var html = `
                <div class="row mb-3" id="row_`+i+`">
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
        i++;
        $('#paymentRows').append(html);
       // document.getElementById('paymentRows').insertAdjacentHTML('beforeend', newRow);
        $('.select21').select2();
    }

    function removeRow(element) {
    element.closest('.row').remove();
}
</script>
<script>
      var y=1;
    function addRowfees(){
        var html = `
                <div class="row mb-3" id="row_`+y+`">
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
        y++;
        $('#paymentRows_fees').append(html);
       // document.getElementById('paymentRows').insertAdjacentHTML('beforeend', newRow);
        $('.select22').select2();
    }

    function removeRowfees(element) {
    element.closest('.row').remove();
}

</script>


@endsection
