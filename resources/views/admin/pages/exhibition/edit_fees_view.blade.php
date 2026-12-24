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
            <span class="text-muted fw-light">eCommerce /</span><span>Edit Fees Expense</span>
        </h4>

        <div class="app-ecommerce">
            <form action="{{ URL::To('admin/exhibition/expense/expense_update',$ExhibitionFee[0]['id']) }}"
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
                                <input type="hidden" name="ex_type" value="fees">
                                <input type="hidden" name="expense_id" value="{{ $ExhibitionFee[0]['expense_id'] }}">
                                <button type="button" class="btn btn-primary" onclick="addRowfees()">Add Payment+</button>
                                <div id="paymentRows_fees">
                                    @if($ExhibitionFee[0]['payment_amount'])
                                    @php 
                                    $fee_mode=json_decode($ExhibitionFee[0]['payment_mode'],true);
                                    $fee_amount=json_decode($ExhibitionFee[0]['payment_amount'], true);
                                    $fee_date=json_decode($ExhibitionFee[0]['payment_date'], true);
                                    @endphp
                                    @foreach($fee_amount as $key=>$value)
            
                                    <div class="row mb-3" id="row_{{ $key }}">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="paymentMode">Payment Mode</label>
                                                <select id="payment_mode_fees" class="select22 form-select" name="payment_mode_fees[{{ $key }}]" required>
                                                <option value="">Select Value</option>
                                                <option value="Online" {{($fee_mode[$key]=="Online" ? 'selected' : '' )}}>Online</option>
                                                <option value="Upi" {{($fee_mode[$key]=="Upi" ? 'selected' : '' )}}>Upi</option>
                                                <option value="Cash" {{($fee_mode[$key]=="Cash" ? 'selected' : '' )}}>Cash</option>
                                                <option value="Cheque" {{($fee_mode[$key]=="Cheque" ? 'selected' : '' )}}>Cheque</option>
                                                </select>                   
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="paymentAmount">Payment Amount</label>
                                                <input type="text" id="payment_amount_fees" class="form-control" placeholder="Enter amount" name="payment_amount_fees[{{ $key }}]" value="{{ $fee_amount[$key] ?? ''}}" required>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="paymentAmount">Payment Date</label>
                                                <input type="date" id="date_fees" class="form-control"  value="{{ $fee_date[$key] ?? '' }}" name="date_fees[{{ $key }}]" required>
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
        var y=1;
      function addRowfees(){
          var html = `
                  <div class="row mb-3" id="row_0`+y+`">
              <div class="col-md-4">
                  <div class="form-group">
                      <label for="paymentMode">Payment Mode</label>
                      <select id="payment_mode_fees" class="select22 form-select" name="payment_mode_fees[0`+y+`]" required>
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
                      <input type="text" id="payment_amount_fees" class="form-control" placeholder="Enter amount" name="payment_amount_fees[0`+y+`]" required>
                  </div>
              </div>
              <div class="col-md-3">
                  <div class="form-group">
                      <label for="paymentAmount">Payment Date</label>
                      <input type="date" id="date_fees" class="form-control" placeholder="Enter amount" name="date_fees[0`+y+`]" required>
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