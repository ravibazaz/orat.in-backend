@extends('admin.layouts.main')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">



    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">eCommerce /</span><span>Edit Fabrication Expense</span>
    </h4>

    <div class="app-ecommerce">
        <form action="{{ URL::To('admin/exhibition/expense/update_fabrication',$fabrication[0]['id']) }}"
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
                                        <option value="{{$ex->id}}" {{(isset($fabrication[0]['exhibition_id']) &&
                                            $fabrication[0]['exhibition_id']==$ex->id ? 'selected' : '' )}}>{{ $ex->name
                                            }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{--<div class="col">
                                    <label class="form-label" for="ecommerce-product-name">Fabrication Type</label>
                                    <select name="fabrication_type" id="fabrication_type" class="select2 form-select"
                                        required>
                                        <option value=""></option>
                                        <option value="Light" {{(isset($fabrication[0]['type']) &&
                                            $fabrication[0]['type']=='Light' ? 'selected' : '' )}}>Light</option>
                                        <option value="Stand" {{(isset($fabrication[0]['type']) &&
                                            $fabrication[0]['type']=='Stand' ? 'selected' : '' )}}>Stand</option>
                                        <option value="Table" {{(isset($fabrication[0]['type']) &&
                                            $fabrication[0]['type']=='Table' ? 'selected' : '' )}}>Table</option>
                                    </select>
                                </div>--}}

                            </div>
                            {{--<div class="row mb-3">
                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Price(₹)</label>
                                    <input type="number" min="0" step="0.01" class="form-control" id="price" placeholder=""
                                        name="price" aria-label="Product SKU" value={{ $fabrication[0]['price'] ?? '' }}
                                        required>
                                </div>

                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-sku">Quantity</label>
                                    <input type="number" min="0" class="form-control" id="quantity" placeholder=""
                                        name="quantity" aria-label="Product SKU" value={{$fabrication[0]['quantity']
                                        ?? '' }} required>
                                </div>

                            </div>--}}

                            <button type="button" class="btn btn-primary" onclick="addRowtype()">Fabrication
                                Type+</button>
                            <div id="fabricationtyperow">

                                @if($fabrication[0]['type'])
                                @php
                                $fab_type=json_decode($fabrication[0]['type'], true);
                                $fab_quantity=json_decode($fabrication[0]['quantity'], true);
                                $fab_price=json_decode($fabrication[0]['price'], true);
                                @endphp
                                @foreach($fab_type as $key=>$value)
                                <div class="row mb-3" id="row1_{{ $key }}">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="fabrication">Fabrication Type</label>
                                            <select name="fabrication_type[{{ $key }}]" id="fabrication_type"
                                                class="select2 form-select" required>
                                                <option value=""></option>
                                                <option value="Light" {{(isset($fab_type[$key]) &&
                                                    $fab_type[$key]=='Light' ? 'selected' : '' )}}>Light</option>
                                                <option value="Stand" {{(isset($fab_type[$key]) &&
                                                    $fab_type[$key]=='Stand' ? 'selected' : '' )}}>Stand</option>
                                                <option value="Table" {{(isset($fab_type[$key]) &&
                                                    $fab_type[$key]=='Table' ? 'selected' : '' )}}>Table</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="paymentAmount">Price(₹)</label>
                                            <input type="number" min="0" step="0.01" class="form-control" id="price"
                                                placeholder="" name="price[{{ $key }}]" aria-label="Product SKU"
                                                value={{$fab_price[$key] ?? '' }} required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="paymentAmount">Quantity</label>
                                            <input type="number" min="0" class="form-control" id="quantity" placeholder=""
                                                name="quantity[{{ $key }}]" aria-label="Product SKU"
                                                value={{$fab_quantity[$key] ?? '' }} required>
                                        </div>
                                    </div>
                                    <div class="col-md-2 d-flex align-items-center">Remove
                                        <i class="fa fa-trash" style="color:red;" onclick="removeRowtype(this)"
                                            aria-hidden="true"></i>
                                    </div>
                                </div>
                                @endforeach
                                @endif
                            </div><br>

                            <button type="button" class="btn btn-primary" onclick="addRow()">Fabrication
                                Charges+</button>
                            <div id="fabricationrow">
                                @if($fabrication[0]->fabricationcharge)

                                @foreach($fabrication[0]->fabricationcharge as $key=>$value)
                                <div class="row mb-3" id="row_{{ $value->id }}">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="fabrication">fabrication Details</label>
                                            <textarea id="fabrication_details" name="fabrication_details[]"
                                                class="form-control"
                                                required>{{ $value->fabrication_details }}</textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="paymentAmount">Amount(₹)</label>
                                            <input type="number" min="0" id="amount" step="0.01" class="form-control"
                                                placeholder="" name="amount[]" value="{{ $value->amount }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-group">
                                            <label for="paymentAmount">Date</label>
                                            <input type="date" id="date" class="form-control" placeholder=""
                                                name="date[]" value="{{ $value->fabrication_date }}" required>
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
    function addRow(){
        var html = `
                <div class="row mb-3">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="fabrication">fabrication Details</label>
                    <textarea id="fabrication_details" name="fabrication_details[]" class="form-control"></textarea>                 
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="paymentAmount">Amount(₹)</label>
                    <input type="number" min="0" step="0.01" id="amount" class="form-control" placeholder="" name="amount[]" required>
                </div>
            </div>
            <div class="col-md-3">
                <div class="form-group">
                    <label for="paymentAmount">Date</label>
                    <input type="date" id="date" class="form-control" placeholder="" name="date[]" required>
                </div>
            </div>
            <div class="col-md-2 d-flex align-items-center">Remove
                <i class="fa fa-trash" style="color:red;" onclick="removeRow(this)" aria-hidden="true"></i>
            </div>
        </div>
        `;
        $('#fabricationrow').append(html);
        $('.select22').select2();
    }

    function removeRow(element) {
    element.closest('.row').remove();
}

</script>
<script>
    var y=1;
    function addRowtype(){
        var html = `
                <div class="row mb-3" id="row1_0`+y+`">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="fabrication">Fabrication Type</label>
                                                <select name="fabrication_type[0`+y+`]" id="fabrication_type" class="select2 form-select" required>
                                                <option value=""></option>
                                                <option value="Light">Light</option>
                                                <option value="Stand">Stand</option>
                                                <option value="Table">Table</option> 
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="paymentAmount">Price(₹)</label>
                                                <input type="number" min="0" step="0.01" class="form-control" id="price"
                                                placeholder="" name="price[0`+y+`]" aria-label="Product SKU" value='' required>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group">
                                                <label for="paymentAmount">Quantity</label>
                                                <input type="number" min="0" class="form-control" id="quantity"
                                                placeholder="" name="quantity[0`+y+`]" aria-label="Product SKU" value='' required>
                                            </div>
                                        </div>
                                        <div class="col-md-2 d-flex align-items-center">Remove
                                            <i class="fa fa-trash" style="color:red;" onclick="removeRowtype(this)" aria-hidden="true"></i>
                                        </div>
                </div>
                                    
        `;
        y++;
        $('#fabricationtyperow').append(html);
        $('.select22').select2();
    }

    function removeRowtype(element) {
    element.closest('.row').remove();
}
</script>

@endsection