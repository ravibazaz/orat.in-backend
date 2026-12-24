@extends('admin.layouts.main')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">eCommerce /</span> Pearl Glory List
        </h4>

        <div class="app-ecommerce-category">
            <div class="card">
                <div class="row my-4">
                    <div class="col-md-12 float-right text-right" style="text-align: right">
                        <button onclick="showModalForm()" class="btn btn-secondary add-new btn-primary ms-2" tabindex="0"
                            aria-controls="DataTables_Table_0" type="button">
                            <span><i class="bx bx-plus me-0 me-sm-1"></i>Add Pearl Glory</span>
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
                                <th>Pearl Glory Image</th>
                                <th>Pearl Glory Date</th>
                                <th>Url</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (!empty($PearlGlory))
                                @foreach ($PearlGlory as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $item->title }}</td>
                                        <td>
                                            <img src="{{ media_url('upload/pearl_glory/' . $item->banner_image) }}"
                                                alt="event" style="width: 100px;">
                                        </td>
                                        <td>
                                            {{ $item->event_date ? \Carbon\Carbon::parse($item->event_date)->format('d/m/Y') : '' }}
                                        </td>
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
                                                        href="{{ URL::to('admin/pearl-glory/delete', $item->id) }}"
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

            <div class="offcanvas offcanvas-end" tabindex="-1" id="eventAddModal" aria-labelledby="eventAddModalLabel">
                <div class="offcanvas-header py-4">
                    <h5 id="event_header" class="offcanvas-title">Add Pearl Glory</h5>
                    <button onclick="closeModal('eventAddModal')" type="button"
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
                url: "{{ URL::to('admin/pearl-glory/add_pearl_glory_form_html') }}",
                type: 'GET',
                data: {
                    form_id: ''
                },
                success: function(response) {
                    $('#modal_form_box').html(response);
                    document.getElementById("event_header").innerText = 'Add Pearl Glory';
                    $('#eventAddModal').addClass('show');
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
                url: "{{ URL::to('admin/pearl-glory/edit_pearl_glory') }}",
                type: 'GET',
                data: {
                    form_id: form_id
                },
                success: function(response) {
                    $('#modal_form_box').html(response);
                    document.getElementById("event_header").innerText = 'Edit Pearl Glory';
                    $('#eventAddModal').addClass('show');
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    </script>
@endsection
