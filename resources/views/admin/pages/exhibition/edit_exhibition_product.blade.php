@extends('admin.layouts.main')
@section('content')
<div class="container-xxl flex-grow-1 container-p-y">



    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">eCommerce /</span><span> Edit Exhibition Product</span>
    </h4>

    <div class="app-ecommerce">
        <form action="{{ URL::To('admin/exhibition/update_exhibition_product_action',$form_id) }}"
            id="product_form_submit" method="post" enctype="multipart/form-data">
            @csrf
            <!-- Add Product -->
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">

                <div class="d-flex flex-column justify-content-center">
                    <h4 class="mb-1 mt-3">Edit Product</h4>
                    {{--<p class="text-muted">Orders placed across your store</p>--}}
                </div>
                {{--<div class="d-flex align-content-center flex-wrap gap-3">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>--}}

            </div>

            <div class="row">

                <!-- First column-->
                <div class="col-12 col-lg-8">
                    <!-- Product Information -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-tile mb-0">Product information</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label" for="ecommerce-product-name">Name</label>
                                <input type="text" name="product_title" class="form-control" id="ecommerce-product-name"
                                    placeholder="Product name" aria-label="Product title"
                                    value="{{ $editData->product_title }}" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="ecommerce-product-name">Short Description</label>
                                <input type="text" name="product_short_description" class="form-control"
                                    id="ecommerce-product-name" placeholder="Short Description"
                                    aria-label="Short Description" value="{{ $editData->product_short_description }}">
                            </div>
                            <div class="row mb-3">
                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-thumb-image">Thumbnail
                                        Image</label>
                                    <input type="file" class="form-control" id="ecommerce-thumb-image"
                                        placeholder="Product title" name="thumbail_image" aria-label="Product title">
                                    <input type="hidden" name="thumbail_image_pre" value="{{ $editData->product_thumbail
                                    }}">
                                    @if($editData->product_thumbail)
                                    <img src="{{media_url('uploads/'.$editData->product_thumbail)}}" alt="product"
                                        style="width: 100px;">

                                    @endif
                                </div>
                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-back-thumb-image">Back Thumbnail
                                        Image</label>
                                    <input type="file" class="form-control" id="ecommerce-product-back-thumb-image"
                                        placeholder="Product title" name="product_back_image"
                                        aria-label="Product title">
                                    <input type="hidden" name="product_back_image_pre" value="{{
                                        $editData->product_back_image }}">
                                    <img src="{{media_url('uploads/'.$editData->product_back_image)}}" alt="product"
                                        style="width: 100px;">

                                </div>
                                <div class="col">
                                    <label class="form-label" for="ecommerce-product-thumb-image">Cover Image</label>
                                    <input type="file" class="form-control" id="ecommerce-cover-image"
                                        placeholder="Cover Image" name="cover_image" aria-label="Cover Image">
                                    <input type="hidden" name="cover_image_pre" value="{{ $editData->cover_image }}">
                                    <img src="{{media_url('uploads/'.$editData->cover_image)}}" alt="product"
                                        style="width: 100px;">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <div class="col"><label class="form-label" for="ecommerce-product-sku">SKU</label>
                                    <input type="number" min="0" class="form-control" id="ecommerce-product-sku"
                                        placeholder="SKU" name="productSku" aria-label="Product SKU"
                                        value="{{ $editData->sku }}" required readonly>
                                </div>

                            </div>
                            <div class="row mb-3">
                                <div class="col"><label class="form-label" for="ecommerce-product-sku">Discount</label>
                                    <input type="number" min="0" class="form-control" id="ecommerce-product-sku" placeholder="0"
                                        name="discount" aria-label="Product SKU" value="{{ $editData->discount }}">
                                </div>
                                <div class="col"><label class="form-label" for="ecommerce-product-barcode">Discount
                                        Type</label>
                                    <select name="discount_type" id="" class="select2 form-select">
                                        <option value="please Select">please Select</option>
                                        <option value="flat" {{($editData->discount_type=='flat' ? 'selected' : ''
                                            )}}>Flat</option>
                                        <option value="percentage" {{($editData->discount_type=='percentage' ?
                                            'selected' : '' )}}>Percentage</option>
                                    </select>
                                </div>
                            </div>
                            <!-- Description -->
                            <div>
                                <label class="form-label">Description</label>
                                <textarea class="form-control" id="body" placeholder="Enter the Description"
                                    name="product_description">{{ $editData->description }}</textarea>
                            </div>
                        </div>
                    </div>
                    <!-- /Product Information -->

                    <!--media-->
                    <div class="card mb-4">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 card-title">Media</h5>
                        </div>
                        <div class="card-body">

                            <div data-repeater-list="group-a">
                                <div class="col-md-2">
                                    <a class="extra-fields" href="javascript:void(0);" onclick="add_more_media()">Add
                                        <i class="fa-solid fa fa-plus" style="color: rgb(0, 245, 53)"></i>
                                    </a>
                                </div><br>
                                <div class="dynamic_media">
                                </div>
                                @if(count($images) > 0)
                                @foreach($images as $image)

                                @if(isset($image->image_name))
                                <img src="{{media_url('uploads/'.$image->image_name)}}" alt="image path"
                                    height="100px" width="100px">
                                <span id="{{$image->id}}" onclick="remove_image(this.id)">Remove<i class="fa fa-trash"
                                        style="color:red;" onclick="" aria-hidden="true"></i>
                                </span>
                                &nbsp;&nbsp;

                                @else
                                <img src="" alt="no image" height="100px" width="100px">
                                @endif
                                @endforeach
                                @endif
                            </div>


                        </div>
                    </div>
                    <!--media-->

                    <!-- Inventory -->

                    <!-- /Inventory -->
                </div>
                <!-- /Second column -->

                <!-- Second column -->
                <div class="col-12 col-lg-4">
                    <!-- Pricing Card -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Status</h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3 col ecommerce-select2-dropdown">

                                <label class="form-label mb-1" for="status-org">Status
                                </label>
                                <select id="status-org" class="select2 form-select" data-placeholder="Published"
                                    name="prod_status">
                                    {{--<option value="">Published</option>--}}
                                    <option value="Published" {{($editData->prod_status=="Published" ? 'selected' : ''
                                        )}}>Published</option>
                                    <option value="Inactive" {{($editData->prod_status=="Inactive" ? 'selected' : ''
                                        )}}>Inactive</option>
                                </select>
                            </div>
                            <!-- Charge tax check box -->


                            {{--<div class="form-check mb-2">
                                <input class="form-check-input" type="checkbox" name="tax_enable" value="1"
                                    id="price-charge-tax" {{($editData->tax_enable ? 'checked' : '' )}}>
                                <label class="form-label" for="price-charge-tax">
                                    Charge tax on this product
                                </label>
                            </div>--}}


                            <!-- Instock switch -->
                            <div class="d-flex justify-content-between align-items-center border-top pt-3">
                                {{--<span class="mb-0 h6">In stock</span>
                                <div class="w-25 d-flex justify-content-end">
                                    <label class="switch switch-primary switch-sm me-4 pe-2">
                                        <input type="checkbox" name="in_stock" class="switch-input" value="1"
                                            {{($editData->in_stock ? 'checked' : '' )}}>
                                        <span class="switch-toggle-slider">
                                            <span class="switch-on">
                                                <span class="switch-off"></span>
                                            </span>
                                        </span>
                                    </label>
                                </div>--}}

                                <div class="col"><label class="form-label" for="ecommerce-product-sku">Total Stock
                                        Quantity</label>
                                    <input type="number" min="0" class="form-control" id="ecommerce-product-sku" placeholder="0"
                                        name="stock_quantity" aria-label="Product SKU" value={{$editData->quantity}}
                                    required readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Pricing Card -->
                    <!-- Organize Card -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Organize</h5>
                        </div>
                        <div class="card-body">

                            <!-- Category -->
                            <div class="mb-3 col ecommerce-select2-dropdown">
                                <label class="form-label mb-1 d-flex justify-content-between align-items-center"
                                    for="category-org">
                                    <span>Category</span>

                                </label>
                                <select id="category-org" name="category_id" class="select2 form-select"
                                    data-placeholder="Select Category">
                                    <option value="">Select Category</option>
                                    @foreach ($categories as $categorie)
                                    <option value="{{ $categorie->id }}" {{($editData->category_id==$categorie->id ?
                                        'selected' : '' )}}>{{ $categorie->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            {{--<div class="mb-3 col ecommerce-select2-dropdown">
                                <label class="form-label mb-1 d-flex justify-content-between align-items-center"
                                    for="subcategory-org">
                                    <span>Sub Category</span>
                                </label>
                                <select id="subcategory-org" name="sub_category_id" class="select2 form-select"
                                    data-placeholder="Select Sub Category">
                                    <option value="">Select Sub Category</option>
                                </select>
                            </div>--}}

                            <div class="mb-3 col ecommerce-select2-dropdown">
                                <label class="form-label mb-1 d-flex justify-content-between align-items-center"
                                    for="category-org">
                                    <span>Occasion</span>

                                </label>
                                <select id="occution-org" name="occasion_id" class="select2 form-select"
                                    data-placeholder="Select Occasion">
                                    <option value="">Select Occasion</option>
                                    @foreach ($occutions as $occution)
                                    <option value="{{ $occution->id }}" {{($editData->occasion_id==$occution->id ?
                                        'selected' : '' )}}>{{ $occution->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            {{--<div class="mb-3 col ecommerce-select2-dropdown">
                                <label class="form-label mb-1 d-flex justify-content-between align-items-center"
                                    for="suboccution-org">
                                    <span>Sub Occution</span>
                                </label>
                                <select id="suboccution-org" name="sub_occution_id" class="select2 form-select"
                                    data-placeholder="Select Sub Occution">
                                    <option value="">Select Sub Occution</option>
                                </select>
                            </div>--}}

                            <div class="mb-3 col ecommerce-select2-dropdown">
                                <label class="form-label mb-1 d-flex justify-content-between align-items-center"
                                    for="style-org">
                                    <span>Style</span>

                                </label>
                                <select id="style-org" name="style_id" class="select2 form-select"
                                    data-placeholder="Select Style">
                                    <option value="">Select Style</option>
                                    @foreach ($styles as $style)
                                    <option value="{{ $style->id }}" {{($editData->style_id==$style->id ?
                                        'selected' : '' )}}>{{ $style->title }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mb-3 col ecommerce-select2-dropdown">
                                <label class="form-label mb-1 d-flex justify-content-between align-items-center"
                                    for="pattern-org">
                                    <span>Pattern</span>

                                </label>
                                <select id="pattern-org" name="pattern_id" class="select2 form-select"
                                    data-placeholder="Select Pattern">
                                    <option value="">Select Pattern</option>
                                    @foreach ($patterns as $pattern)
                                    <option value="{{ $pattern->id }}" {{($editData->pattern_id==$pattern->id ?
                                        'selected' : '' )}}>{{ $pattern->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3 col ecommerce-select2-dropdown">
                                <label class="form-label mb-1 d-flex justify-content-between align-items-center"
                                    for="edit-org">
                                    <span>Edit</span>

                                </label>
                                <select id="edit-org" name="edit_id" class="select2 form-select"
                                    data-placeholder="Select Edit">
                                    <option value="">Select Edit</option>
                                    @foreach ($edits as $edit)
                                    <option value="{{ $edit->id }}" {{($editData->edit_id==$edit->id ?
                                        'selected' : '' )}}>{{ $edit->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3 col ecommerce-select2-dropdown">
                                <label class="form-label mb-1 d-flex justify-content-between align-items-center"
                                    for="fabric-org">
                                    <span>Fabric</span>

                                </label>
                                <select id="fabric-org" name="fabric_id" class="select2 form-select"
                                    data-placeholder="Select Fabric">
                                    <option value="">Select Fabric</option>
                                    @foreach ($fabrics as $fabric)
                                    <option value="{{ $fabric->id }}" {{($editData->fabric_id==$fabric->id ?
                                        'selected' : '' )}}>{{ $fabric->title }}</option>
                                    @endforeach
                                </select>
                            </div>


                            <!-- Status -->

                            <div class="mb-3 col ecommerce-select2-dropdown">
                                <label class="form-label mb-1" for="status-org">Select Designer
                                </label>
                                <select id="desiner" name="designer_id" class="select2 form-select"
                                    data-placeholder="Select Designer">
                                    <option value="">Select Designer</option>
                                    @foreach ($designers as $designer)
                                    <option value="{{$designer->id}}" {{($editData->designer_id==$designer->id ?
                                        'selected' : '' )}}>{{$designer->designer_name}}</option>

                                    @endforeach

                                </select>
                            </div>
                            <!-- Tags -->
                            {{--<div class="mb-3">
                                <label for="ecommerce-product-tags" class="form-label mb-1">Tags</label>
                                <input id="ecommerce-product-tags" class="form-control" name="ecommerce-product-tags[]"
                                    value="{{ $editData->tags }}" aria-label="Product Tags" required />
                            </div>--}}
                            {{--<div class="card mt-4">
                                <h5 class="card-header">Product Type</h5>
                                <div class="card-body">
                                    <div class="row">
                                        @foreach ($product_types as $product_type)
                                        <div class="col-2">
                                            <div class="mb-3">
                                                <div class="form-check">
                                                    <input type="checkbox" name="product_type_id[]"
                                                        class="form-check-input" id="basic-default-checkbox"
                                                        value="{{ $product_type->id }}">
                                                    <label class="form-check-label" for="basic-default-checkbox">{{
                                                        $product_type->name }}</label>
                                                </div>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>--}}
                        </div>
                    </div>
                    <!-- /Organize Card -->
                </div>
                <!-- /Second column -->
            </div>
            <div class="row">
                <div class="col-md-12">
                    <!-- Variants -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="card-title mb-0">Variants</h5>
                        </div>
                        <div class="card-body">

                            <div data-repeater-list="group-a">
                                <div class="dynamic_product_varient" id="custom_div">
                                    <div class="col-md-2">
                                        <a class="extra-fields" href="javascript:void(0);"
                                            onclick="add_more_product_varient()">Add
                                            <i class="fa-solid fa fa-plus" style="color: rgb(0, 245, 53)"></i>
                                        </a>
                                    </div><br>


                                    @foreach($product_varient as $key=>$value)

                                    <div class="row" id="row_{{ $value->id }}">
                                        <div class="mb-3 col-6 col-md-1">
                                            <label class="form-label" for="form-repeater-1-1">select check</label>
                                            <input class="form-check-input" type="checkbox"
                                                name="product_price_enable[{{ $value->id }}]" value="1"
                                                id="price-charge-tax" {{($value->product_price_enable ? 'checked' : ''
                                            )}}>
                                        </div>
                                        <div class="mb-3 col-6 col-md-2">
                                            <label class="form-label" for="form-repeater-1-1">Choose Size</label>
                                            <select id="form-repeater-1-1" name="product_size_id[{{ $value->id }}]"
                                                class="select2 form-select" data-placeholder="Size" required>
                                                <option value="">Plese Select</option>
                                                @foreach ($sizes as $size)
                                                <option value="{{$size->id}}" {{($value->product_size_id==$size->id ?
                                                    'selected' : '' )}}>{{$size->size}}</option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="mb-3 col-6 col-md-2">
                                            <label class="form-label " for="form-repeater-1-2">Choose Color</label>
                                            <select id="form-repeater-1-2" name="product_color_id[{{ $value->id }}]"
                                                class="select2 form-select" data-placeholder="Size" required>
                                                <option value="">Plese Select</option>
                                                @foreach ($colors as $color)
                                                <option value="{{$color->id}}" {{($value->product_color_id==$color->id ?
                                                    'selected' : '' )}}>{{$color->title}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3 col-6 col-md-2">
                                            <label class="form-label " for="form-repeater-1-2">Price</label>
                                            <input type="number" min="0" name="product_varient_price[{{ $value->id }}]"
                                                id="form-repeater-1-2" class="form-control" placeholder="Enter Price"
                                                value="{{ $value->product_varient_price }}" required />
                                        </div>
                                        <div class="mb-3 col-12 col-md-2">
                                            <label class="form-label " for="form-repeater-1-2"> To Fit Info</label>
                                            <textarea name="product_fit_info[{{ $value->id }}]" id=""
                                                class="form-control" cols="10" rows="5"
                                                >{{ $value->product_fit_info }}</textarea>
                                        </div>
                                        <div class="mb-3 col-6 col-md-2">
                                            <label class="form-label " for="form-repeater-1-2">Discount Type</label>
                                            <select id="product_varient_discount_type"
                                                name="product_varient_discount_type[{{ $value->id }}]"
                                                class="select2 form-select" data-placeholder="Discount Type">
                                                <option value="">Plese Select</option>
                                                <option value="flat" {{($value->discount_type=='flat' ? 'selected' : ''
                                                    )}}>Flat</option>
                                                <option value="percentage" {{($value->discount_type=='percentage' ?
                                                    'selected' : '' )}}>Percentage</option>
                                            </select>
                                        </div>
                                        <div class="mb-3 col-6 col-md-2">
                                            <label class="form-label " for="form-repeater-1-2">Discount Amount</label>
                                            <input type="number" min="0"
                                                name="product_varient_discount_amount[{{ $value->id }}]"
                                                id="form-repeater-1-2" class="form-control"
                                                placeholder="Enter Discount amount"
                                                value="{{ $value->discount_amount }}" />
                                        </div>
                                        @if($key>0)
                                        <div class="col-12 col-md-1">
                                            Remove <i class="fa fa-trash" style="color:red;"
                                                onclick="remove_product_varient(this)" aria-hidden="true"></i>
                                        </div>
                                        @endif
                                        {{--<div class="col-md-2">
                                            <a class="extra-fields" href="javascript:void(0);"
                                                onclick="add_more_product_varient()">Add
                                                <i class="fa-solid fa fa-plus" style="color: rgb(0, 245, 53)"></i>
                                            </a>
                                        </div>--}}

                                    </div>
                                    <hr>
                                    </hr>
                                    @endforeach
                                </div>
                            </div>


                        </div>
                    </div>
                    <!-- /Variants -->
                </div>
            </div>

            <!-- /submit button add -->
            <div class="d-flex align-content-center flex-wrap gap-3">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
            <!-- /submit button add end -->
        </form>
    </div>
</div>





@endsection

@section('js')
<script>
    var i=1;
  function add_more_product_varient() {
   
      var html = `
                <div class="row" id="row_`+i+`">
                                <div class="mb-3 col-6 col-md-1">
                                                <label class="form-label" for="form-repeater-1-1">select check</label>
                                                <input class="form-check-input" type="checkbox" name="product_price_enable[`+i+`]"
                                                value="1" id="price-charge-tax" >
                                </div>
                                <div class="mb-3 col-6 col-md-2">
                                      <label class="form-label" for="form-repeater-1-1">Choose Size</label>
                                       <select id="form-repeater-1-1" name="product_size_id[`+i+`]" class="select2 form-select"
                                          data-placeholder="Size" required>
                                          <option value="">Plese Select</option>
                                          @foreach ($sizes as $size)
                                              <option value="{{$size->id}}">{{$size->size}}</option>
                                              @endforeach 
                                        </select>
                                </div>

                                <div class="mb-3 col-6 col-md-2">
                                      <label class="form-label " for="form-repeater-1-2">Choose Color</label>
                                        <select id="form-repeater-1-2" name="product_color_id[`+i+`]" class="select2 form-select"
                                          data-placeholder="Color" required>
                                          <option value="">Plese Select</option>
                                          @foreach ($colors as $color)
                                              <option value="{{$color->id}}">{{$color->title}}</option>
                                              @endforeach
                                        </select>
                                </div>
                                <div class="mb-3 col-6 col-md-2">
                                      <label class="form-label " for="form-repeater-1-2">Price</label>
                                      <input type="number" min="0" name="product_varient_price[`+i+`]" id="form-repeater-1-2" class="form-control"
                                          placeholder="Enter Price" required/>
                                </div>
                                <div class="mb-3 col-12 col-md-2">
                                      <label class="form-label " for="form-repeater-1-2"> To Fit Info</label>
                                      <textarea name="product_fit_info[`+i+`]" id="" class="form-control" cols="10" rows="5" ></textarea>
                                </div>
                                <div class="mb-3 col-6 col-md-2">
                                                <label class="form-label " for="form-repeater-1-2">Discount Type</label>
                                                <select id="product_varient_discount_type" name="product_varient_discount_type[`+i+`]"
                                                    class="select2 form-select" data-placeholder="Discount Type" >
                                                    <option value="">Plese Select</option>
                                                    <option value="flat">Flat</option>
                                                    <option value="percentage">Percentage</option>
                                                </select>
                                </div>
                                <div class="mb-3 col-6 col-md-2">
                                                <label class="form-label " for="form-repeater-1-2">Discount Amount</label>
                                                <input type="number" min="0" name="product_varient_discount_amount[`+i+`]"
                                                    id="form-repeater-1-2" class="form-control"
                                                    placeholder="Enter Discount amount"  />
                                </div>
                                <div class="col-6 col-md-1">
                                      Remove <i class="fa fa-trash" style="color:red;" onclick="remove_product_varient(this)" aria-hidden="true"></i>
                                </div>

                              </div>
                              <hr></hr>
      `;
      i++;
      $('.dynamic_product_varient').append(html);
      $('.select2').select2();
  }

  function remove_product_varient(element) {
      // Find the closest parent row and remove it
      var ss=$(element).length;
      var rowCount = $('#custom_div .row').length;
      //alert(rowCount);
      if(rowCount > 1){
      $(element).closest('.row').remove();
      }else{
          alert("please select atleast one variant");
      }
  }
</script>
<script>
    /* function get_sku(value){
     var sd={{ $editData->sku }};
     $.ajax({
             url: "{{ URL::to('admin/exhibition/get-productskucode') }}/" + value,
             type: 'GET',
             dataType: 'json',
             success: function(data) {
             //console.log(data);
             if(Array.isArray(data) && data.length === 0){
             $('#ecommerce-product-sku').val();
             }else{
                $('#ecommerce-product-sku').val(); 
             }
            }
             });
    }*/
</script>

<script>
    var i=1;
        function add_more_media() {
            var html = `
                            <div class="row" id="row_`+i+`">
                                        <div class="mb-3 col-6 col-md-6">
                                                <label class="form-label" for="document">File</label>
                                                <input class="form-control" type="file" accept="image/png, image/gif, image/jpeg" id="prouct_multiple_image" name="prouct_multiple_image[`+i+`]">
                                        </div>
                                        <div class="mb-3 col-6 col-md-6 d-flex align-items-center">
                                            <i class="fa fa-trash" style="color:red;" onclick="remove_media(this)" aria-hidden="true"></i>
                                        </div>
                            </div>
            `;
            i++;
            $('.dynamic_media').append(html);
        }

        function remove_media(element) {
            $(element).closest('.row').remove();
        }
</script>

<script>
    function remove_image(id) {
       // alert("The ID of the clicked span is: " + id);
        
        $.ajax({
            url: "{{ URL::to('admin/exhibition/image_delete') }}", // Replace with your submit URL
            type: 'POST',
            data: {
                    "_token": "{{ csrf_token() }}",
                    "id": id
                  },
            
            success: function(response) {
                if (response) {
                    console.log(response);
                    alert("Image deleted successfully !");
                    window.location.reload();
                } else {
                    alert("There was an issue with the submission.");
                }
            },
            error: function(xhr, status, error) {
                // Handle the error response here
                console.error('Error:', error);
            }
        });
    }
</script>


@endsection