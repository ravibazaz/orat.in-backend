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
        <span class="text-muted fw-light">eCommerce /</span><span>Edit Hotel Expense</span>
    </h4>

    <div class="app-ecommerce">
        <form action="{{ URL::To('admin/exhibition/expense/expense_update',$ExhibitionHotel[0]['id']) }}"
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
                            <input type="hidden" name="ex_type" value="hotel">
                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Hotel Name</label>
                                    <input type="text" class="form-control" id="hotel_name"
                                        value="{{ $ExhibitionHotel[0]['hotel_name'] ?? ''  }}" name="hotel_name">
                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">City</label>
                                    <input type="text" class="form-control" id="city"
                                        value="{{ $ExhibitionHotel[0]['city'] ?? ''  }}" name="city">
                                </div>
                                <input type="hidden" name="hotel_id" value="{{$ExhibitionHotel[0]['id'] ?? ''  }}">

                            </div>
                            <div class="row mb-3">

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Checkin Date</label>
                                    <input type="date" class="form-control" id="checkin"
                                        value="{{ $ExhibitionHotel[0]['checkin'] ?? ''  }}" name="checkin">

                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Checkout Date</label>
                                    <input type="date" class="form-control" id="checkout"
                                        value="{{ $ExhibitionHotel[0]['checkout'] ?? ''  }}" name="checkout">

                                </div>



                            </div>
                            <div class="row">
                                <div class="container mt-5">
                                    <button type="button" class="btn btn-primary" onclick="addRow()">Add
                                        Payment+</button>
                                    <div id="paymentRows">
                                        <!-- Initial Row -->
                                        @if(!empty($ExhibitionHotel[0]->exhibition_hotel_payment))
                                        @foreach($ExhibitionHotel[0]->exhibition_hotel_payment as $key=>$value)
                                        <div class="row mb-3" id="row_{{ $value->id }}">
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label for="paymentMode1">Payment Mode</label>
                                                    <select id="payment_mode_hotel" class="select2 form-select"
                                                        name="payment_mode_hotel[]" required>
                                                        <option value="">Select Value</option>
                                                        <option value="Online" {{($value->payment_mode=="Online" ?
                                                            'selected' : '' )}}>Online</option>
                                                        <option value="Upi" {{($value->payment_mode=="Upi" ? 'selected'
                                                            : '' )}}>Upi</option>
                                                        <option value="Cash" {{($value->payment_mode=="Cash" ?
                                                            'selected' : '' )}}>Cash</option>
                                                        <option value="Cheque" {{($value->payment_mode=="Cheque" ?
                                                            'selected' : '' )}}>Cheque</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-5">
                                                <div class="form-group">
                                                    <label for="paymentAmount">Payment Amount</label>
                                                    <input type="text" id="hotel_pay_amount" class="form-control"
                                                        placeholder="Enter amount" name="hotel_pay_amount[]"
                                                        value="{{$value->payment_amount}}" required>
                                                </div>
                                            </div>
                                            <div class="col-md-2 d-flex align-items-center">Remove
                                                <i class="fa fa-trash" style="color:red;" onclick="removeRow(this)"
                                                    aria-hidden="true"></i>
                                            </div>
                                        </div>
                                        @endforeach
                                        @endif
                                    </div>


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
@endsection