@extends('admin.layouts.main')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">eCommerce /</span> Product Details Banner List
        </h4>

        <div class="app-ecommerce-category">
            <div class="card">
                <div class="row my-4">
                    <div class="col-md-12 float-right text-right" style="text-align: right">
                        <button onclick="showModalForm()" class="btn btn-secondary add-new btn-primary ms-2" tabindex="0"
                            aria-controls="DataTables_Table_0" type="button">
                            <span><i class="bx bx-plus me-0 me-sm-1"></i>Add Banner</span>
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
                                <th>Banner</th>
                                <th>Url</th>
                                <th>Timer</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if (!empty($Banner))
                                @foreach ($Banner as $key => $item)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $item->title }}</td>
                                        <td>
                                            <img src="{{ media_url('upload/product_details_banner/' . $item->banner_image) }}"
                                                alt="banner" style="width: 100px;">
                                        </td>
                                        <td>{{ $item->url }}</td>
                                        <td>
                                            @if ($item->timer_enabled)
                                                <span class="badge bg-label-success">On</span>
                                                <div class="small text-muted mt-1">
                                                    {{ (int) $item->timer_duration }}s
                                                    @if ($item->timer_ends_at)
                                                        <br>Ends: {{ \Carbon\Carbon::parse($item->timer_ends_at)->format('d M Y H:i') }}
                                                    @endif
                                                </div>
                                            @else
                                                <span class="badge bg-label-secondary">Off</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if (($item->status ?? 'active') === 'active')
                                                <span class="badge bg-label-success">Active</span>
                                            @else
                                                <span class="badge bg-label-secondary">Inactive</span>
                                            @endif
                                        </td>
                                        <td class="text-end">
                                            <div class="dropdown pe-3">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown" aria-expanded="false"><i
                                                        class="bx bx-dots-vertical-rounded"></i></button>
                                                <div class="dropdown-menu">
                                                    <a onclick="editForm('{{ $item->id }}')" class="dropdown-item"
                                                        href="javascript:void(0);"><i class="bx bx-edit-alt me-1"></i>
                                                        Edit</a>
                                                    <a class="dropdown-item"
                                                        href="{{ URL::to('admin/product-details-banner/delete', $item->id) }}"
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

            <div class="offcanvas offcanvas-end" tabindex="-1" id="bannerAddModal" aria-labelledby="bannerAddModalLabel">
                <div class="offcanvas-header py-4">
                    <h5 id="banner_header" class="offcanvas-title">Add Product Details Banner</h5>
                    <button onclick="closeModal('bannerAddModal')" type="button"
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
                url: "{{ URL::to('admin/product-details-banner/add_form_html') }}",
                type: 'GET',
                data: {
                    form_id: ''
                },
                success: function(response) {
                    $('#modal_form_box').html(response);
                    document.getElementById("banner_header").innerText = 'Add Product Details Banner';
                    $('#bannerAddModal').addClass('show');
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
                url: "{{ URL::to('admin/product-details-banner/edit') }}",
                type: 'GET',
                data: {
                    form_id: form_id
                },
                success: function(response) {
                    $('#modal_form_box').html(response);
                    document.getElementById("banner_header").innerText = 'Edit Product Details Banner';
                    $('#bannerAddModal').addClass('show');
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    </script>
@endsection
