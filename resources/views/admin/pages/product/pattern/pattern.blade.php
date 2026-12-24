@extends('admin.layouts.main')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">



        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">eCommerce /</span> Pattern List
        </h4>

        <div class="app-ecommerce-pattern">
            <!-- pattern List Table -->
            <div class="card">
                <div class="row my-4">
                    <div class="col-md-12 float-right text-right" style="text-align: right">
                        <button   onclick="showModalForm()" class="btn btn-secondary add-new btn-primary ms-2" tabindex="0"
                            aria-controls="DataTables_Table_0" type="button">
                            <span><i class="bx bx-plus me-0 me-sm-1"></i>Add Pattern</span>
                        </button>
                    </div>
                </div>

                <div class="card-datatable table-responsive">
                    <table class="datatables-table table border-top">
                        <thead>
                            <tr>
                                <th></th>
                                <th>Campaign</th>
                                <th>Pattern</th>
                                <th class="text-nowrap">Icon</th>
                                <th class="text-nowrap">Thumbnail</th>
                                <th class="text-nowrap">Cover</th>
                                <th>Status</th>
                                <th class="text-lg-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pattern as $key=> $item)
                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td>{{$item->campaign->campaign_title ?? ''}}</td>
                                    <td>{{$item->title}}</td>
                                    <td>
                                        @if($item->icon)
                                        <img src="{{media_url('upload/pattern/'.$item->icon)}}" alt="pattern" style="width: 100px;">
                                        @endif
                                    </td>
                                    <td>
                                      @if($item->thumbnail)
                                        <img src="{{media_url('upload/pattern/'.$item->thumbnail)}}" alt="pattern" style="width: 100px;">
                                       @endif
                                    </td>
                                    <td>
                                    @if($item->cover)
                                        <img src="{{media_url('upload/pattern/'.$item->cover)}}" alt="pattern" style="width: 100px;">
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
                                                <a class="dropdown-item" href="{{ URL::to('admin/product/delete_pattern', $item->id) }}" onclick="deleteConfirmationGet(event)">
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
            <div class="offcanvas offcanvas-end" tabindex="-1" id="patternAddModal"
                aria-labelledby="patternAddModalLabel">
                <!-- Offcanvas Header -->
                <div class="offcanvas-header py-4">
                    <h5 id="patternAddModalLabel1" class="offcanvas-title">Add Pattern</h5>
                    <button onclick="closeModal('patternAddModal')" type="button" class="btn-close bg-label-secondary text-reset" data-bs-dismiss="offcanvas"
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
                url: "{{URL::to('admin/product/add_pattern_form_html')}}", // Replace with your listing URL
                type: 'GET',
                data:{form_id:''},
                success: function(response) {
                    // Update your listing element with the new data
                    $('#modal_form_box').html(response); // Assuming you have an element with ID listingElement
                    $('#patternAddModal').addClass('show'); // Assuming you have an element with ID listingElement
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
            var patternForm = $('#patternForm')[0];
            // Create a FormData object to hold the form data
            var cat_name=$('#ecommerce-pattern-title').val();
            if (cat_name == '') {
            $('#ecommerce-pattern-title-error').text('Please enter a pattern name.');
            }else{
            var formData = new FormData(patternForm);
            
            // Get the CSRF token from the meta tag or hidden input field
            var csrfToken = $('input[name="_token"]').val();

            $.ajax({
                url: "{{ URL::to('admin/product/add_pattern') }}", // Replace with your submit URL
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
                url: "{{URL::to('admin/product/edit_pattern')}}", // Replace with your listing URL
                type: 'GET',
                data:{form_id:form_id},
                success: function(response) {
                    console.log(form_id);
                    // Update your listing element with the new data
                    $('#modal_form_box').html(response); // Assuming you have an element with ID listingElement
                    document.getElementById("patternAddModalLabel1").innerText ='Edit pattern';
                    $('#patternAddModal').addClass('show'); // Assuming you have an element with ID listingElement      
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }

    </script>
    
@endsection

