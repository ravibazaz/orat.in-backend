@extends('admin.layouts.main')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">
        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">eCommerce /</span> Best Seller Banner
        </h4>

        <div class="app-ecommerce-category">
            <div class="card">
                <div class="row my-4">
                    <div class="col-md-12 text-end">
                        <button onclick="showModalForm()" class="btn btn-primary">
                            <span><i class="bx bx-edit-alt me-0 me-sm-1"></i>{{ isset($banner) ? 'Edit Banner' : 'Add Banner' }}</span>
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

                    <table class="table border-top" id="bestSellerBannerTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Subtitle</th>
                                <th>Image</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if ($banner)
                                <tr>
                                    <td>1</td>
                                    <td>{{ $banner->title ?? '-' }}</td>
                                    <td>{{ $banner->subtitle ?? '-' }}</td>
                                    <td>
                                        @if ($banner->image_name)
                                            <img src="{{ media_url('upload/best_seller_banner/' . $banner->image_name) }}"
                                                alt="Best Seller Banner" style="width: 120px; height: auto;">
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        <span
                                            class="badge bg-label-{{ $banner->status === 'published' ? 'success' : 'secondary' }}">
                                            {{ ucfirst($banner->status) }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <button onclick="showModalForm()" class="btn btn-sm btn-outline-primary">
                                            <i class="bx bx-edit-alt me-1"></i>Edit
                                        </button>
                                        <a class="btn btn-sm btn-outline-danger"
                                            href="{{ URL::to('admin/product/best-seller-banner/delete', $banner->id) }}"
                                            onclick="return confirm('Are you sure you want to delete this banner?')">
                                            <i class="bx bx-trash me-1"></i>Delete
                                        </a>
                                    </td>
                                </tr>
                            @else
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <div class="text-muted">
                                            <i class="bx bx-image-alt" style="font-size: 48px; opacity: 0.3;"></i>
                                            <p class="mt-2 mb-0">No banner added yet. Click "Add Banner" to create one.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="offcanvas offcanvas-end" tabindex="-1" id="bestSellerBannerModal"
                aria-labelledby="bestSellerBannerModalLabel">
                <div class="offcanvas-header py-4">
                    <h5 id="best_seller_banner_header" class="offcanvas-title">{{ isset($banner) ? 'Edit Banner' : 'Add Banner' }}</h5>
                    <button onclick="closeModal('bestSellerBannerModal')" type="button"
                        class="btn-close bg-label-secondary text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <div class="offcanvas-body border-top" id="modal_form_box"></div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script>
        function showModalForm() {
            $.ajax({
                url: "{{ URL::to('admin/product/best-seller-banner/form') }}",
                type: 'GET',
                data: {},
                success: function(response) {
                    $('#modal_form_box').html(response);
                    $('#bestSellerBannerModal').addClass('show');
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }

        function closeModal(modalId) {
            $('#' + modalId).removeClass('show');
        }

        $(document).ready(function() {
            if ($.fn.DataTable.isDataTable('#bestSellerBannerTable')) {
                $('#bestSellerBannerTable').DataTable().destroy();
            }
        });
    </script>
@endsection

