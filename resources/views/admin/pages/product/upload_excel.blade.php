@extends('admin.layouts.main')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">eCommerce /</span><span> Import Product from Excel</span>
        </h4>

        <div class="app-ecommerce">
            <form action="{{ URL::To('admin/product/upload-excel') }}" id="product_form_submit" method="post"
                enctype="multipart/form-data">
                @csrf
                <!-- Add Product -->
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="d-flex flex-column justify-content-center">
                        <h4 class="mb-1 mt-3">Upload Product Excel</h4>
                        <p class="text-muted">
                            <a href="{{ asset('sample_product_upload.csv') }}" download class="btn btn-sm btn-outline-primary">
                                <i class="bx bx-download"></i> Download Sample CSV Template
                            </a>
                        </p>
                    </div>
                    {{-- <div class="d-flex align-content-center flex-wrap gap-3">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div> --}}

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
                                <label class="form-label" for="ecommerce-product-thumb-image">Upload CSV File</label>
                                
                                <div class="alert alert-info mb-3" role="alert">
                                    <strong>Important:</strong>
                                    <ul class="mb-0 mt-2">
                                        <li>Download the sample template above</li>
                                        <li>File must be in <strong>CSV UTF-8 (Comma delimited)</strong> format</li>
                                        <li>First row must be headers (SKU, Name, etc.)</li>
                                        <li>SKU is required and must be unique (letters, numbers, dash, underscore only)</li>
                                        <li>Name is required</li>
                                        <li><strong>Campaign must be single value only - NO COMMA allowed</strong> (e.g., "READY TO SHIP" ✓, "READY TO SHIP,FESTIVE" ✗)</li>
                                        <li><strong>Color must be single value only - NO COMMA allowed</strong> (e.g., "Light Peach" ✓, "Light Peach,White" ✗). Only existing colors from Color List page are allowed.</li>
                                        <li>Total 20 columns required</li>
                                    </ul>
                                </div>
                                
                                <input type="file" class="form-control" id="upload_excel_file" accept=".csv"
                                    placeholder="Select CSV file" name="upload_excel_file" aria-label="Upload CSV file" required>
                            </div>
                        </div>
                        <!-- /Product Information -->
                        <!-- Media -->
                        <!--<div class="card mb-4">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0 card-title">Media</h5>

                                    </div>
                                    <div class="card-body">
                                        <div class="dropzone needsclick" id="dropzone-basic">
                                            {{-- <div class="dz-message needsclick my-5">
                                    <p class="fs-4 note needsclick my-2">Drag and drop your image here</p>
                                    <small class="text-muted d-block fs-6 my-2">or</small>
                                    <span class="note needsclick btn bg-label-primary d-inline" id="btnBrowse">Browse
                                        image</span>
                                </div> --}}
                                            <div class="fallback">
                                                <input name="prouct_multiple_image[]" id="prouct_multiple_image" multiple type="file" />
                                            </div>
                                        </div>
                                    </div>
                                </div>-->



                        <!-- /Media -->

                        <!-- Inventory -->

                        <!-- /Inventory -->
                    </div>
                    <!-- /Second column -->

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
        // Suppress console errors on this page
        window.addEventListener('error', function(e) {
            if (e.message && (e.message.includes('toastr') || e.message.includes('tagify') || e.message.includes('CKEditor'))) {
                e.preventDefault();
                return true;
            }
        });
    </script>
    <script>
        $(document).ready(function() {
            if ($('.select2').length > 0) {
                $('.select2').select2({
                    allowClear: true,
                    placeholder: "Please select"
                });
            }
            // $('#product_form_submit').on('submit', function(e) {
            //     e.preventDefault(); // Prevent the form from submitting via the browser
            //     var formData = new FormData(this);

            //     $.ajax({
            //         url: $(this).attr('action'),
            //         method: $(this).attr('method'),
            //         data: formData,
            //         processData: false,
            //         contentType: false,
            //         success: function(response) {
            //             // Handle success
            //             console.log('Success:', response);
            //             alert('Product added successfully!');
            //             // You can redirect or update the page content as needed
            //         },
            //         error: function(jqXHR, textStatus, errorThrown) {
            //             // Handle error
            //             console.log('Error:', textStatus, errorThrown);
            //             alert('There was an error adding the product. Please try again.');
            //         }
            //     });
            // });
        });

        function get_sku(value) {
            //alert(value);
            $.ajax({
                url: "{{ URL::to('admin/product/get-productskucode') }}/" + value,
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    //console.log(data);
                    // if(Array.isArray(data) && data.length === 0){
                    //$('#productSku').val();
                    // }else{
                    // alert("alery exits this sku code");
                    // $('#productSku').val('');
                    // }
                }
            });
        }
    </script>

    <script>
        var i = 1;

        function add_more_media() {
            var html = `
                            <div class="row" id="row_` + i +
                `">
                                        <div class="mb-3 col-6 col-md-6">
                                                <label class="form-label" for="document">File</label>
                                                <input class="form-control" type="file" accept="image/png, image/gif, image/jpeg" id="prouct_multiple_image" name="prouct_multiple_image[` +
                i + `]">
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
@endsection
@section('scripts')
    <script>
        $(document).ready(function() {
            $('.select2').select2({
                allowClear: true,
                placeholder: "Please select"
            });
        });
    </script>
@endsection
