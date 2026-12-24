@extends('admin.layouts.main')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">



        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">eCommerce /</span> Edit List
        </h4>

        <div class="app-ecommerce-edit">
            <!-- edit List Table -->
            <div class="card">
                <div class="row my-4">
                    <div class="col-md-12 float-right text-right" style="text-align: right">
                        <button   onclick="showModalForm()" class="btn btn-secondary add-new btn-primary ms-2" tabindex="0"
                            aria-controls="DataTables_Table_0" type="button">
                            <span><i class="bx bx-plus me-0 me-sm-1"></i>Add Edit</span>
                        </button>
                    </div>
                </div>

                <div class="card-datatable table-responsive">
                    <table class="datatables-table table border-top">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Campaign</th>
                                <th>Edit</th>
                                <th class="text-nowrap">Icon</th>
                                <th class="text-nowrap">Thumbnail</th>
                                <th class="text-nowrap">Cover</th>
                                <th>Status</th>
                                <th class="text-lg-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($edit as $key=> $item)
                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td>@if($item->campaign_id && $item->campaign) {{$item->campaign->campaign_title}}@else <span class="text-muted">N/A</span>@endif</td>
                                    <td>{{$item->title}}</td>
                                    <td>
                                        @if($item->icon)
                                        <img src="{{media_url('upload/edit/'.$item->icon)}}" alt="edit" style="width: 100px;">
                                        @endif
                                    </td>
                                    <td>
                                      @if($item->thumbnail)
                                        <img src="{{media_url('upload/edit/'.$item->thumbnail)}}" alt="edit" style="width: 100px;">
                                       @endif
                                    </td>
                                    <td>
                                    @if($item->cover)
                                        <img src="{{media_url('upload/edit/'.$item->cover)}}" alt="edit" style="width: 100px;">
                                       @endif
                                    </td>
                                   
                                    <td>@if($item->status=='publish')
                                        <a class="btn btn-success btn-sm" href="javascript:void(0);">Publish</a>
                                    @elseif($item->status=='inactive')
                                    <a class="btn btn-danger btn-sm" href="javascript:void(0);">Inactive</a>
                                    @else
                                    @endif
                                </td>
                    
                                    <td class="text-end">
                                        <div class="dropdown pe-3">
                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                data-bs-toggle="dropdown" aria-expanded="false"><i
                                                    class="bx bx-dots-vertical-rounded"></i></button>
                                            <div class="dropdown-menu" style="">
                                                {{-- <a class="dropdown-item" href="http://localhost/orat_backend/admin/order/details"><i class="bx bx-edit-alt me-1"></i> View</a> --}}
                                                <a onclick="editForm('{{$item->id}}')" class="dropdown-item" href="javascript:void(0);"><i
                                                        class="bx bx-edit-alt me-1"></i> Edit</a>
                                                <a class="dropdown-item" href="{{ URL::to('admin/product/delete_edit', $item->id) }}" onclick="deleteConfirmationGet(event)">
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
            <div class="offcanvas offcanvas-end" tabindex="-1" id="editAddModal"
                aria-labelledby="editAddModalLabel">
                <!-- Offcanvas Header -->
                <div class="offcanvas-header py-4">
                    <h5 id="editAddModalLabel1" class="offcanvas-title">Add Edit</h5>
                    <button onclick="closeModal('editAddModal')" type="button" class="btn-close bg-label-secondary text-reset" data-bs-dismiss="offcanvas"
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
                url: "{{URL::to('admin/product/add_edit_form_html')}}", // Replace with your listing URL
                type: 'GET',
                data:{form_id:''},
                success: function(response) {
                    // Update your listing element with the new data
                    $('#modal_form_box').html(response); // Assuming you have an element with ID listingElement
                    $('#editAddModal').addClass('show'); // Assuming you have an element with ID listingElement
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
            var editForm = $('#editForm')[0];
            // Create a FormData object to hold the form data
            var cat_name=$('#ecommerce-edit-title').val();
            if (cat_name == '') {
            $('#ecommerce-edit-title-error').text('Please enter a edit name.');
            }else{
            var formData = new FormData(editForm);
            
            // Get the CSRF token from the meta tag or hidden input field
            var csrfToken = $('input[name="_token"]').val();

            $.ajax({
                url: "{{ URL::to('admin/product/add_edit') }}", // Replace with your submit URL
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
                url: "{{URL::to('admin/product/edit_edit')}}", // Replace with your listing URL
                type: 'GET',
                data:{form_id:form_id},
                success: function(response) {
                    console.log(form_id);
                    // Update your listing element with the new data
                    $('#modal_form_box').html(response); // Assuming you have an element with ID listingElement
                    document.getElementById("editAddModalLabel1").innerText ='Edit edit';
                    $('#editAddModal').addClass('show'); // Assuming you have an element with ID listingElement      
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }

    </script>
    
@endsection

