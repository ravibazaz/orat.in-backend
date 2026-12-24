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
            <span class="text-muted fw-light">eCommerce /</span><span>Edit Commission Expense</span>
        </h4>

        <div class="app-ecommerce">
            <form action="{{ URL::To('admin/exhibition/expense/expense_update',$ExhibitionCommission[0]['id']) }}"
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
                                <input type="hidden" name="ex_type" value="commission">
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
                                        <input type="number" class="form-control" id="payment_amount_commission" value="{{ $ExhibitionCommission[0]['payment_amount']  ?? ''  }}"
                                             name="payment_amount_commission">
                                            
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