@extends('admin.layouts.main')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">



        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">eCommerce /</span> Category List
        </h4>

        <div class="app-ecommerce-category">
            <!-- Category List Table -->
            <div class="card">
                <div class="row my-4">
                    <div class="col-md-12 float-right text-right" style="text-align: right">
                        <button   onclick="showModalForm()" class="btn btn-secondary add-new btn-primary ms-2" tabindex="0"
                            aria-controls="DataTables_Table_0" type="button">
                            <span><i class="bx bx-plus me-0 me-sm-1"></i>Add Category</span>
                        </button>
                    </div>
                </div>

                <div class="card-datatable table-responsive">
                    <table class="datatables-table table border-top">
                        <thead>
                            <tr>
                                <th></th>
                                 <th>Campaign</th>
                                <th>Categories</th>
                                <th class="text-nowrap">Icon</th>
                                <th class="text-nowrap">Thumbnail</th>
                                <th class="text-nowrap">Cover</th>
                                <th class="text-nowrap">Show Home</th>
                                <th>Status</th>
                                <th class="text-lg-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($category as $key=> $item)
                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td>@if($item->campaign_id && $item->campaign) {{$item->campaign->campaign_title}}@else <span class="text-muted">N/A</span>@endif</td>
                                    <td>{{$item->title}}</td>
                                    <td>
                                        <img src="{{media_url('upload/category/'.$item->icon)}}" alt="category" style="width: 100px;">
                                        {{--<img src="{{URL::to($item->icon)}}" alt="category" style="width: 100px;">--}}
                                    </td>
                                    <td>
                                        <img src="{{media_url('upload/category/'.$item->thumbnail)}}" alt="category" style="width: 100px;">
                                        {{--<img src="{{URL::to($item->thumbnail)}}" alt="category" style="width: 100px;">--}}
                                    </td>
                                    <td>
                                        <img src="{{media_url('upload/category/'.$item->cover)}}" alt="category" style="width: 100px;">
                                        {{--<img src="{{URL::to($item->cover)}}" alt="category" style="width: 100px;">--}}
                                    </td>
                                    <td>@if($item->show_home=='1')
                                            <a class="btn btn-success btn-sm" href="javascript:void(0);">Yes</a>
                                        @else
                                            <a class="btn btn-danger btn-sm" href="javascript:void(0);">No</a>
                                        @endif
                                    </td>
                                    <td>@if($item->status=='publish')
                                        <a class="btn btn-success btn-sm" href="javascript:void(0);">Publish</a>
                                    @elseif($item->status=='inactive')
                                    <a class="btn btn-danger btn-sm" href="javascript:void(0);">Inactive</a>
                                    @else
                                    @endif
                                </td>
                                    {{-- <td>02/02/2024</td> --}}
                                    <td class="text-end">
                                        <div class="dropdown pe-3">
                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                data-bs-toggle="dropdown" aria-expanded="false"><i
                                                    class="bx bx-dots-vertical-rounded"></i></button>
                                            <div class="dropdown-menu" style="">
                                                {{-- <a class="dropdown-item" href="http://localhost/orat_backend/admin/order/details"><i class="bx bx-edit-alt me-1"></i> View</a> --}}
                                                <a onclick="editForm('{{$item->id}}')" class="dropdown-item" href="javascript:void(0);"><i
                                                        class="bx bx-edit-alt me-1"></i> Edit</a>
                                                <a class="dropdown-item" href="{{ URL::to('admin/product/delete_category', $item->id) }}" onclick="deleteConfirmationGet(event)">
                                                    <i class="bx bx-trash me-1"></i> Delete
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- Offcanvas to add new customer -->
            <div class="offcanvas offcanvas-end" tabindex="-1" id="categoryAddModal"
                aria-labelledby="categoryAddModalLabel">
                <!-- Offcanvas Header -->
                <div class="offcanvas-header py-4">
                    <h5 id="categoryAddModalLabel1" class="offcanvas-title">Add Category</h5>
                    <button onclick="closeModal('categoryAddModal')" type="button" class="btn-close bg-label-secondary text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <!-- Offcanvas Body -->
                <div class="offcanvas-body border-top"  id="modal_form_box">
                   
                </div>
            </div>
        </div>

    </div>
@endsection



@section('js')

    <script>
        function showModalForm() {
            $.ajax({
                url: "{{URL::to('admin/product/add_category_form_html')}}", // Replace with your listing URL
                type: 'GET',
                data:{form_id:''},
                success: function(response) {
                    // Update your listing element with the new data
                    $('#modal_form_box').html(response); // Assuming you have an element with ID listingElement
                    $('#categoryAddModal').addClass('show'); // Assuming you have an element with ID listingElement
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }

        function closeModal(modalId) {
            $('#'+modalId).removeClass('show');
        }

        function submit_form() {
            var categoryForm = $('#categoryForm')[0];
            // Create a FormData object to hold the form data
            var cat_name=$('#ecommerce-category-title').val();
            if (cat_name == '') {
            $('#ecommerce-category-title-error').text('Please enter a category name.');
            }else{
            var formData = new FormData(categoryForm);
            
            // Get the CSRF token from the meta tag or hidden input field
            var csrfToken = $('input[name="_token"]').val();

            $.ajax({
                url: "{{ URL::to('admin/product/add_category') }}", // Replace with your submit URL
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': csrfToken // Set the CSRF token header
                },
                success: function(response) {
                    if (response.success) {
                        alert(response.message);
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
        }

    
        function editForm(form_id) {
            $.ajax({
                url: "{{URL::to('admin/product/edit_category')}}", // Replace with your listing URL
                type: 'GET',
                data:{form_id:form_id},
                success: function(response) {
                    console.log(form_id);
                    // Update your listing element with the new data
                    $('#modal_form_box').html(response); // Assuming you have an element with ID listingElement
                    document.getElementById("categoryAddModalLabel1").innerText ='Edit Category';
                    $('#categoryAddModal').addClass('show'); // Assuming you have an element with ID listingElement      
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }

    </script>
    
@endsection

