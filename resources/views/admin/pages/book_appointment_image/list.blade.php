@extends('admin.layouts.main')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">eCommerce /</span> Book Appointment Image
        </h4>

        <div class="app-ecommerce-category">
            <!-- Image List Table -->
            <div class="card">
                <div class="row my-4">
                    <div class="col-md-12 float-right text-right" style="text-align: right">
                        <button onclick="showModalForm()" class="btn btn-secondary add-new btn-primary ms-2" tabindex="0"
                            aria-controls="DataTables_Table_0" type="button">
                            <span><i class="bx bx-plus me-0 me-sm-1"></i>{{ isset($bookAppointmentImage) && !empty($bookAppointmentImage->image_name) ? 'Edit Image' : 'Add Image' }}</span>
                        </button>
                    </div>
                </div>

                <div class="card-datatable table-responsive">
                    @if (Session::has('success'))
                        <div class="alert alert-success m-4">
                            {{ Session::get('success') }}
                        </div>
                    @endif
                    @if (Session::has('error'))
                        <div class="alert alert-danger m-4">
                            {{ Session::get('error') }}
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <table class="table border-top" id="bookAppointmentImageTable">
                        <thead>
                            <tr>
                                <th>SL.No.</th>
                                <th>Image</th>
                                <th>Image Name</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (isset($bookAppointmentImage) && !empty($bookAppointmentImage->image_name))
                                <tr>
                                    <td>1</td>
                                    <td>
                                        <img src="{{ media_url('upload/book_appointment/' . $bookAppointmentImage->image_name) }}"
                                            alt="Book Appointment Image" style="width: 150px; height: auto;">
                                    </td>
                                    <td>{{ $bookAppointmentImage->image_name }}</td>
                                    <td>{{ date('d M Y', strtotime($bookAppointmentImage->created_at)) }}</td>
                                    <td class="text-end">
                                        <div class="dropdown pe-3">
                                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                data-bs-toggle="dropdown" aria-expanded="false"><i
                                                    class="bx bx-dots-vertical-rounded"></i></button>
                                            <div class="dropdown-menu" style="">
                                                <a onclick="editForm('{{ $bookAppointmentImage->id }}')" class="dropdown-item"
                                                    href="javascript:void(0);"><i class="bx bx-edit-alt me-1"></i>
                                                    Edit</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            @else
                                <tr>
                                    <td colspan="5" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="bx bx-image-alt" style="font-size: 48px; opacity: 0.3;"></i>
                                            <p class="mt-2 mb-0">No image uploaded yet. Click "Add Image" to upload.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- Offcanvas to add/edit image -->
            <div class="offcanvas offcanvas-end" tabindex="-1" id="bookAppointmentImageAddModal" aria-labelledby="bookAppointmentImageAddModalLabel">
                <!-- Offcanvas Header -->
                <div class="offcanvas-header py-4">
                    <h5 id="book_appointment_image_header" class="offcanvas-title">{{ isset($bookAppointmentImage) && !empty($bookAppointmentImage->image_name) ? 'Edit Image' : 'Add Image' }}</h5>
                    <button onclick="closeModal('bookAppointmentImageAddModal')" type="button"
                        class="btn-close bg-label-secondary text-reset" data-bs-dismiss="offcanvas"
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
                url: "{{ URL::to('admin/product/book_appointment_image/add_form_html') }}",
                type: 'GET',
                data: {
                    form_id: ''
                },
                success: function(response) {
                    $('#modal_form_box').html(response);
                    $('#bookAppointmentImageAddModal').addClass('show');
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }

        function closeModal(modalId) {
            $('#' + modalId).removeClass('show');
        }

        function submit_form() {
            var form = $('#bookAppointmentImageForm')[0];
            var formData = new FormData(form);
            var csrfToken = $('input[name="_token"]').val();
            
            // Check if file is selected for new upload
            var fileInput = $('#document')[0];
            var isUpdate = $('#form_id').val() != '';
            
            if (!isUpdate && (!fileInput || !fileInput.files || fileInput.files.length === 0)) {
                alert('Please select an image to upload.');
                return;
            }

            $.ajax({
                url: "{{ URL::to('admin/product/book_appointment_image/add_or_update') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                success: function(response) {
                    // Close modal and reload
                    $('#bookAppointmentImageAddModal').removeClass('show');
                    window.location.reload();
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                    console.error('Response:', xhr.responseText);
                    
                    if (xhr.status === 422) {
                        // Validation errors
                        var errors = xhr.responseJSON.errors || {};
                        var errorMessages = [];
                        for (var key in errors) {
                            if (errors.hasOwnProperty(key)) {
                                errorMessages.push(errors[key][0]);
                            }
                        }
                        alert('Validation Error:\n' + errorMessages.join('\n'));
                    } else if (xhr.responseText) {
                        // Try to parse HTML response for validation errors
                        var parser = new DOMParser();
                        var doc = parser.parseFromString(xhr.responseText, 'text/html');
                        var errorList = doc.querySelector('.alert-danger ul');
                        if (errorList) {
                            var errors = Array.from(errorList.querySelectorAll('li')).map(li => li.textContent);
                            alert('Validation Error:\n' + errors.join('\n'));
                        } else {
                            alert('An error occurred. Please check the console for details.');
                        }
                    } else {
                        alert('An error occurred. Please try again.');
                    }
                }
            });
        }

        function editForm(form_id) {
            $.ajax({
                url: "{{ URL::to('admin/product/book_appointment_image/edit') }}",
                type: 'GET',
                data: {
                    form_id: form_id
                },
                success: function(response) {
                    $('#modal_form_box').html(response);
                    document.getElementById("book_appointment_image_header").innerText = 'Edit Image';
                    $('#bookAppointmentImageAddModal').addClass('show');
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    </script>

    <script>
        $(document).ready(function() {
            $('#modal_form_box #bookAppointmentImageForm').on('submit', function(event) {
                event.preventDefault();
            });
            
            // Prevent DataTables from auto-initializing on this table
            if ($.fn.DataTable.isDataTable('#bookAppointmentImageTable')) {
                $('#bookAppointmentImageTable').DataTable().destroy();
            }
        });
    </script>
@endsection

