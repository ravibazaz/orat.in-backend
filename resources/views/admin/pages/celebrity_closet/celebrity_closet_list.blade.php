@extends('admin.layouts.main')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">eCommerce /</span> Celebrity Closet List
        </h4>

        <div class="app-ecommerce-category">
            <div class="card">
                <div class="row my-4">
                    <div class="col-md-12 float-right text-right" style="text-align: right">
                        <button onclick="showModalForm()" class="btn btn-secondary add-new btn-primary ms-2" tabindex="0"
                            aria-controls="DataTables_Table_0" type="button">
                            <span><i class="bx bx-plus me-0 me-sm-1"></i>Add Celebrity Closet</span>
                        </button>
                    </div>
                </div>

                <div class="card-datatable table-responsive">
                    @if (Session::has('success'))
                        <div class="alert alert-success m-4">
                            {{ Session::get('success') }}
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
                    @if ($message = Session::get('error'))
                        <div class="card-header">
                            <div class="alert alert-danger" role="alert">
                                {{ $message }}
                            </div>
                        </div>
                    @endif

                    <table class="datatables-table table border-top">
                        <thead>
                            <tr>
                                <th>SL.No.</th>
                                <th>Title</th>
                                <th>Image</th>
                                <th>First Content</th>
                                <th>Second Content</th>
                                <th>Url</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (!empty($CelebrityCloset))
                                @foreach ($CelebrityCloset as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $item->title }}</td>
                                        <td>
                                            <img src="{{ media_url('upload/celebrity_closet/' . $item->banner_image) }}"
                                                alt="celebrity closet" style="width: 100px;">
                                        </td>
                                        <td>{{ \Illuminate\Support\Str::limit($item->first_content, 40) }}</td>
                                        <td>{{ \Illuminate\Support\Str::limit($item->second_content, 40) }}</td>
                                        <td>{{ $item->url }}</td>
                                        <td class="text-end">
                                            <div class="dropdown pe-3">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown" aria-expanded="false"><i
                                                        class="bx bx-dots-vertical-rounded"></i></button>
                                                <div class="dropdown-menu" style="">
                                                    <a onclick="editForm('{{ $item->id }}')" class="dropdown-item"
                                                        href="javascript:void(0);"><i class="bx bx-edit-alt me-1"></i>
                                                        Edit</a>
                                                    <a class="dropdown-item"
                                                        href="{{ URL::to('admin/celebrity-closet/delete', $item->id) }}"
                                                        onclick="deleteConfirmationGet(event)">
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

            <div class="offcanvas offcanvas-end" tabindex="-1" id="celebrityClosetAddModal" aria-labelledby="celebrityClosetAddModalLabel">
                <div class="offcanvas-header py-4">
                    <h5 id="celebrity_closet_header" class="offcanvas-title">Add Celebrity Closet</h5>
                    <button onclick="closeModal('celebrityClosetAddModal')" type="button"
                        class="btn-close bg-label-secondary text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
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
                url: "{{ URL::to('admin/celebrity-closet/add_celebrity_closet_form_html') }}",
                type: 'GET',
                data: {
                    form_id: ''
                },
                success: function(response) {
                    $('#modal_form_box').html(response);
                    document.getElementById("celebrity_closet_header").innerText = 'Add Celebrity Closet';
                    $('#celebrityClosetAddModal').addClass('show');
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }

        function closeModal(modalId) {
            $('#' + modalId).removeClass('show');
        }

        function editForm(form_id) {
            $.ajax({
                url: "{{ URL::to('admin/celebrity-closet/edit_celebrity_closet') }}",
                type: 'GET',
                data: {
                    form_id: form_id
                },
                success: function(response) {
                    $('#modal_form_box').html(response);
                    document.getElementById("celebrity_closet_header").innerText = 'Edit Celebrity Closet';
                    $('#celebrityClosetAddModal').addClass('show');
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    </script>
@endsection
