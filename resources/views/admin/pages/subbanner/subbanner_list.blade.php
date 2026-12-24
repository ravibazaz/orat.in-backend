@extends('admin.layouts.main')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">eCommerce /</span> Sub Banner List
    </h4>
    <div class="app-ecommerce-category">
        <!-- Category List Table -->
        <div class="card">
            {{--<div class="row my-4">
                <div class="col-md-12 float-right text-right" style="text-align: right">
                    <button onclick="showModalForm()" class="btn btn-secondary add-new btn-primary ms-2" tabindex="0"
                        aria-controls="DataTables_Table_0" type="button">
                        <span><i class="bx bx-plus me-0 me-sm-1"></i>Add Sub Banner</span>
                    </button>
                </div>
            </div>--}}

            <div class="card-datatable table-responsive">
                <table class="datatables-table table border-top">
                    <thead>
                        <tr>
                            <th>SL.No.</th>
                            <th>Sub Banner</th>
                            <th>Position</th>
                            <th>URL</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                        @if(!empty($SubBanner))
                        @foreach ($SubBanner as $key=> $item)
                        <tr>
                            <td>{{$key+1}}</td>
                            <td>
                                <img src="{{media_url('upload/subbanner/'.$item->img_file)}}" alt="banner"
                                    style="width: 100px;">
                            </td>
                            <td>{{$item->position}}</td>
                            <td>{{$item->url}}</td>
                            <td class="text-end">
                                <div class="dropdown pe-3">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown" aria-expanded="false"><i
                                            class="bx bx-dots-vertical-rounded"></i></button>
                                    <div class="dropdown-menu" style="">
                                        <a onclick="editForm('{{$item->id}}')" class="dropdown-item"
                                            href="javascript:void(0);"><i class="bx bx-edit-alt me-1"></i> Edit</a>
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
        <div class="offcanvas offcanvas-end" tabindex="-1" id="subbannerAddModal" aria-labelledby="bannerAddModalLabel">
            <!-- Offcanvas Header -->
            <div class="offcanvas-header py-4">
                <h5 id="subbannerAddModalLabel" class="offcanvas-title">Add Sub Banner</h5>
                <button type="button" onclick="closeModal('subbannerAddModal')"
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
                url: "{{URL::to('admin/banner/add_banner_form_html')}}", // Replace with your listing URL
                type: 'GET',
                data:{form_id:''},
                success: function(response) {
                    // Update your listing element with the new data
                    $('#modal_form_box').html(response); // Assuming you have an element with ID listingElement
                    $('#subbannerAddModal').addClass('show'); // Assuming you have an element with ID listingElement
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
           // document.getElementById("fileError").innerText = "";
            var subbannerForm = $('#subbannerForm')[0];
            var formData = new FormData(subbannerForm);
            var csrfToken = $('input[name="_token"]').val();

            $.ajax({
                url: "{{ URL::to('admin/banner/update_subbanner') }}",
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': csrfToken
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
                    console.error('Error:', error);
                }
            });

    }

    function editForm(form_id) {
            $.ajax({
                url: "{{URL::to('admin/banner/edit_subbanner')}}",
                type: 'GET',
                data:{form_id:form_id},
                success: function(response) {
                    $('#modal_form_box').html(response);
                    $('#subbannerAddModal').addClass('show');
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
    }


    $(document).on('click', '.close', function() {
        $('#subbannerAddModal').removeClass('show');
    });
</script>

@endsection
