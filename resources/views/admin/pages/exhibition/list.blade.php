@extends('admin.layouts.main')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">



        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">eCommerce /</span> {{$title}}
        </h4>

        <div class="app-ecommerce-category">
            <!-- Category List Table -->
            <div class="card">
                <div class="row my-4">
                    <div class="col-md-12 float-right text-right" style="text-align: right">
                        <button  onclick="showModalForm()" class="btn btn-secondary add-new btn-primary ms-2" tabindex="0"
                            aria-controls="DataTables_Table_0" type="button"
                            >
                            <span><i class="bx bx-plus me-0 me-sm-1"></i>Add Exhibition</span>
                        </button>
                    </div>
                </div>

                <div class="card-datatable table-responsive">
                    <table class="datatables-table table border-top">
                        <thead>
                            <tr>
                                <th>SL.No.</th>
                                <th>Name</th> 
                                <th >Location</th>
                                <th >Exhibition Date</th>
                                <th >Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if(!empty($exhibitionlist))  
                            @foreach ($exhibitionlist as $key=> $item)
                                <tr>
                                    <td>{{$key+1}}</td>
                                    <td>{{ $item->name }}</td>
                                    <td>{{ $item->location }}</td>
                                    <td>@php
                                        if($item->exhibition_date){
                                        $ex_date=$item->exhibition_date;
                                        $data=date('d-m-Y', strtotime($ex_date) );
                                        echo $data;
                                        }
                                        @endphp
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
                                                <a class="dropdown-item" href="{{ URL::to('admin/exhibition/delete', $item->id) }}" onclick="deleteConfirmationGet(event)">
                                                    <i class="bx bx-trash me-1"></i> Delete
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            @endif
                            

                        </tbody>
                    </table>
                </div>
            </div>
            <!-- Offcanvas to add new customer -->
            <div class="offcanvas offcanvas-end" tabindex="-1" id="exhibitionAddModal"
                aria-labelledby="exhibitionAddModalLabel">
                <!-- Offcanvas Header -->
                <div class="offcanvas-header py-4">
                    <h5 id="exhibition_header" class="offcanvas-title">Add Exhibition</h5>
                    <button type="button" id="close" class="btn-close bg-label-secondary text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <!-- Offcanvas Body -->
                <div class="offcanvas-body border-top" id="modal_form_box">
                    
                </div>
            </div>
        </div>

    </div>
@endsection


@section('js')

    <script>
        function showModalForm() {
            $.ajax({
                url: "{{URL::to('admin/exhibition/add_exhibition_form_html')}}", // Replace with your listing URL
                type: 'GET',
                data:{form_id:''},
                success: function(response) {
                    // Update your listing element with the new data
                    $('#modal_form_box').html(response); // Assuming you have an element with ID listingElement
                    $('#exhibitionAddModal').addClass('show'); // Assuming you have an element with ID listingElement
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
            $('#close').click(function(){
                $('#exhibitionAddModal').removeClass('show');
            });
        }

        function submit_exhiform() {
           // document.getElementById("fileError").innerText = "";
            var exhibitionForm = $('#exhibitionForm')[0];
            var exhibition_name=$('#name').val();
            if (exhibition_name == '') {
            //$('#exhibition-title-error').text('Please enter a Exhibition name.');
            document.getElementById("exhibition-title-error").innerText = "Please enter a Exhibition name";
            }else{
            var formData = new FormData(exhibitionForm);
            // Get the CSRF token from the meta tag or hidden input field
            var csrfToken = $('input[name="_token"]').val();

            $.ajax({
                url: "{{ URL::to('admin/exhibition/add_exhibition') }}", // Replace with your submit URL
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
                url: "{{URL::to('admin/exhibition/edit_exhibition')}}", // Replace with your listing URL
                type: 'GET',
                data:{form_id:form_id},
                success: function(response) {
                    // Update your listing element with the new data
                    $('#modal_form_box').html(response); // Assuming you have an element with ID listingElement
                    document.getElementById("exhibition_header").innerText ='Edit Exhibition';
                    $('#exhibitionAddModal').addClass('show'); // Assuming you have an element with ID listingElement
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
            $('#close').click(function(){
                $('#exhibitionAddModal').removeClass('show');
            });
        }
    
        function refreshListing() {
            $.ajax({
                url: '/your-listing-url', // Replace with your listing URL
                type: 'GET',
                success: function(response) {
                    // Update your listing element with the new data
                    $('#listingElement').html(response); // Assuming you have an element with ID listingElement
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    </script>

<script>
    $(document).ready(function() {
        $('#modal_form_box #exhibitionForm').on('submit', function(event) {
            event.preventDefault(); // Prevent the default form submission
    
            
        });
    
       
    });

    
    </script>
    
@endsection
