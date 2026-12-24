@extends('admin.layouts.main')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">



    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">eCommerce /</span><span>Edit Courier Expense</span>
    </h4>

    <div class="app-ecommerce">
        <form action="{{ URL::To('admin/exhibition/expense/update_courier',$courier[0]['id']) }}"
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
                                        <option value="{{$ex->id}}" {{(isset($courier[0]['exhibition_id']) &&
                                            $courier[0]['exhibition_id']==$ex->id ? 'selected' : '' )}}>{{ $ex->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Date</label>
                                    <input type="date" class="form-control" id="date" placeholder="" name="date"
                                        aria-label="Product SKU" value="{{ $courier[0]['date'] ?? '' }}" required>
                                </div>

                            </div>
                            {{--<div class="row mb-3">
                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">From City</label>
                                    <input type="text" class="form-control" id="from_city" placeholder=""
                                        name="from_city" aria-label="Product SKU"
                                        value="{{ $courier[0]['from_city'] ?? '' }}">
                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">To City</label>
                                    <input type="text" class="form-control" id="to_city" placeholder="" name="to_city"
                                        aria-label="Product SKU" value="{{ $courier[0]['to_city'] ?? '' }}">
                                </div>

                            </div>
                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Travel Mode</label>
                                    <select id="travel_mode" class="select2 form-select" name="travel_mode">
                                        <option value=""></option>
                                        <option value="Rail" {{(isset($courier[0]['travel_mode']) &&
                                            $courier[0]['travel_mode']=='Rail' ? 'selected' : '' )}}>Rail</option>
                                        <option value="Flight" {{(isset($courier[0]['travel_mode']) &&
                                            $courier[0]['travel_mode']=='Flight' ? 'selected' : '' )}}>Flight</option>
                                        <option value="Others" {{(isset($courier[0]['travel_mode']) &&
                                            $courier[0]['travel_mode']=='Others' ? 'selected' : '' )}}>Others</option>
                                    </select>
                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Piece</label>
                                    <input type="number" min="0" class="form-control" id="piece" placeholder="" name="piece"
                                        aria-label="Product SKU" value="{{ $courier[0]['piece'] ?? '' }}">
                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Weight</label>
                                    <input type="number" min="0" class="form-control" id="weight" step="0.01" placeholder=""
                                        name="weight" aria-label="Product SKU"
                                        value="{{ $courier[0]['weight'] ?? '' }}">
                                </div>

                            </div>
                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Tracking No</label>
                                    <input type="text" class="form-control" id="tracking_no" placeholder=""
                                        name="tracking_no" aria-label="Product SKU"
                                        value="{{ $courier[0]['tracking_no'] ?? '' }}">
                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Courier Charges(₹)</label>
                                    <input type="number" min="0" step="0.01" class="form-control" id="courier_charges"
                                        placeholder="" name="courier_charges" aria-label="Product SKU"
                                        value="{{ $courier[0]['courier_charges'] ?? '' }}">
                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Courier Company</label>
                                    <input type="text" class="form-control" id="courier_company" placeholder=""
                                        name="courier_company" aria-label="Product SKU"
                                        value="{{ $courier[0]['courier_company'] ?? '' }}">
                                </div>--}}



                                <button type="button" class="btn btn-primary" onclick="addRow()">Courier
                                    Details+</button>
                                <div id="courierrow">
                                    @if($courier[0]->couriercharge)

                                    @foreach($courier[0]->couriercharge as $key=>$value)
                                    <div class="row mb-3" id="row_{{ $value->id }}">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="fabrication">From City</label>
                                                <input type="text" class="form-control" id="from_city" placeholder=""
                                                    name="from_city[{{ $value->id }}]" aria-label="Product SKU"
                                                    value="{{ $value->from_city ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="paymentAmount">To City</label>
                                                <input type="text" class="form-control" id="to_city" placeholder=""
                                                    name="to_city[{{ $value->id }}]" aria-label="Product SKU"
                                                    value="{{ $value->to_city ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="paymentAmount">Travel Mode</label>
                                                <select id="travel_mode" class="select2 form-select"
                                                    name="travel_mode[{{ $value->id }}]">
                                                    <option value=""></option>
                                                    <option value="Rail" {{(isset($value->travel_mode) &&
                                                        $value->travel_mode=='Rail' ? 'selected' : '' )}}>Rail</option>
                                                    <option value="Flight" {{(isset($value->travel_mode) &&
                                                        $value->travel_mode=='Flight' ? 'selected' : '' )}}>Flight
                                                    </option>
                                                    <option value="Others" {{(isset($value->travel_mode) &&
                                                        $value->travel_mode=='Others' ? 'selected' : '' )}}>Others
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="paymentAmount">Piece</label>
                                                <input type="number" min="0" class="form-control" id="piece" placeholder=""
                                                    name="piece[{{ $value->id }}]" aria-label="Product SKU"
                                                    value="{{ $value->piece ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="paymentAmount">Weight</label>
                                                <input type="number" min="0" class="form-control" id="weight" step="0.01"
                                                    placeholder="" name="weight[{{ $value->id }}]"
                                                    aria-label="Product SKU" value="{{ $value->weight ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="paymentAmount">Tracking No</label>
                                                <input type="text" class="form-control" id="tracking_no" placeholder=""
                                                    name="tracking_no[{{ $value->id }}]" aria-label="Product SKU"
                                                    value="{{ $value->tracking_no ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="paymentAmount">Courier Charges(₹)</label>
                                                <input type="number" min="0" step="0.01" class="form-control"
                                                    id="courier_charges" placeholder=""
                                                    name="courier_charges[{{ $value->id }}]" aria-label="Product SKU"
                                                    value="{{ $value->courier_charges ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="paymentAmount">Courier Company</label>
                                                <input type="text" class="form-control" id="courier_company"
                                                    placeholder="" name="courier_company[{{ $value->id }}]"
                                                    aria-label="Product SKU"
                                                    value="{{ $value->courier_company ?? '' }}">
                                            </div>
                                        </div>
                                        <div class="col-md-2 d-flex align-items-center">Remove
                                            <i class="fa fa-trash" style="color:red;" onclick="removeRow(this)"
                                                aria-hidden="true"></i>
                                        </div>
                                    </div>
                                    <hr>
                                    </hr>
                                    @endforeach
                                    @endif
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

<script>
    var i=1;
    function addRow(){
        var html = `
                <div class="row mb-3" id="row_0`+i+`">
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="fabrication">From City</label>
                                                <input type="text" class="form-control" id="from_city"
                                                placeholder="" name="from_city[0`+i+`]" aria-label="Product SKU"  value="">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="paymentAmount">To City</label>
                                                <input type="text" class="form-control" id="to_city"
                                                placeholder="" name="to_city[0`+i+`]" aria-label="Product SKU"  value="">
                                            </div>
                                        </div>    
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="paymentAmount">Travel Mode</label>
                                                <select id="travel_mode" class="select2 form-select" name="travel_mode[0`+i+`]">
                                                    <option value=""></option>
                                                    <option value="Rail" >Rail</option>
                                                    <option value="Flight">Flight</option>
                                                    <option value="Others">Others</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="paymentAmount">Piece</label>
                                                <input type="number" min="0" class="form-control" id="piece" placeholder=""
                                                name="piece[0`+i+`]" aria-label="Product SKU"  value="">
                                            </div>
                                        </div>  
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="paymentAmount">Weight</label>
                                                <input type="number" min="0" class="form-control" id="weight" step="0.01" placeholder=""
                                                 name="weight[0`+i+`]" aria-label="Product SKU"  value="">
                                            </div>
                                        </div> 
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="paymentAmount">Tracking No</label>
                                                <input type="text" class="form-control" id="tracking_no" placeholder=""
                                                 name="tracking_no[0`+i+`]" aria-label="Product SKU" value="">
                                            </div>
                                        </div> 
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="paymentAmount">Courier Charges(₹)</label>
                                                <input type="number" min="0" step="0.01" class="form-control" id="courier_charges" placeholder=""
                                                    name="courier_charges[0`+i+`]" aria-label="Product SKU" value="">
                                            </div>
                                        </div>  
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="paymentAmount">Courier Company</label>
                                                <input type="text" class="form-control" id="courier_company" placeholder=""
                                                 name="courier_company[0`+i+`]" aria-label="Product SKU" value="">
                                            </div>
                                        </div>            
                                        <div class="col-md-2 d-flex align-items-center">Remove
                                            <i class="fa fa-trash" style="color:red;" onclick="removeRow(this)" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                    <hr></hr>
        `;
       i++;
        $('#courierrow').append(html);
        $('.select22').select2();
    }

    function removeRow(element) {
    element.closest('.row').remove();
}

</script>

@endsection