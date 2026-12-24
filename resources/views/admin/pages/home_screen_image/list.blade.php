@extends('admin.layouts.main')

@section('title', 'Home Screen Image Management')

@section('content')
<div class="content-wrapper">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Home Screen Image Management</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">Home Screen Image</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title">Home Screen Images</h3>
                            <button type="button" class="btn btn-primary btn-sm float-right" data-bs-toggle="modal" data-bs-target="#addHomeScreenImageModal">
                                <i class="fas fa-plus"></i> Add New Image
                            </button>
                        </div>
                        <div class="card-body">
                            @if(session('success'))
                                <div class="alert alert-success">
                                    {{ session('success') }}
                                </div>
                            @endif
                            
                            @if(session('error'))
                                <div class="alert alert-danger">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <div class="table-responsive">
                                <table class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Image</th>
                                            <th>Status</th>
                                            <th>Created At</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if($homeScreenImages->count() > 0)
                                            @foreach($homeScreenImages as $image)
                                                <tr>
                                                    <td>{{ $image->id }}</td>
                                                    <td>
                                                        @if($image->image_path || $image->image_url)
                                                            <img src="{{ !empty($image->image_url) ? $image->image_url : url('/public/' . ltrim($image->image_path, '/')) }}" alt="Home Screen Image" style="max-width: 100px; max-height: 60px; object-fit: cover;">
                                                        @else
                                                            <span class="text-muted">No Image</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <span class="badge {{ $image->status == 'active' ? 'bg-success' : 'bg-secondary' }}">
                                                            {{ strtoupper($image->status) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $image->created_at->format('d M Y, h:i A') }}</td>
                                                    <td>
                                                        <div class="btn-group">
                                                            <a href="{{ URL::to('admin/setting/home-screen-image/edit/'.$image->id) }}" class="btn btn-sm btn-info">
                                                                <i class="fas fa-edit"></i> Edit
                                                            </a>
                                                            <button type="button" class="btn btn-sm btn-danger delete-image" data-id="{{ $image->id }}">
                                                                <i class="fas fa-trash"></i> Delete
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        @else
                                            <tr>
                                                <td colspan="5" class="text-center">No home screen images found</td>
                                            </tr>
                                        @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Add Image Modal -->
<div class="modal fade" id="addHomeScreenImageModal" tabindex="-1" aria-hidden="true" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add Home Screen Image</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="addHomeScreenImageForm" method="post" action="{{ URL::to('admin/setting/home-screen-image/save') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="form-group">
                        <label for="image">Image <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="image" name="image" accept="image/*" required>
                        <small class="form-text text-muted">Allowed formats: JPEG, PNG, JPG, GIF (Max: 2MB)</small>
                    </div>
                    <div class="form-group">
                        <label for="status">Status <span class="text-danger">*</span></label>
                        <select class="form-control" id="status" name="status" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('js')
<script>
$(document).ready(function() {
    // Fallback: ensure modal opens even if data attributes are ignored
    if (typeof bootstrap !== 'undefined') {
        document.querySelectorAll('[data-bs-target="#addHomeScreenImageModal"]').forEach(function(btn){
            btn.addEventListener('click', function(){
                var m = new bootstrap.Modal(document.getElementById('addHomeScreenImageModal'));
                m.show();
            });
        });
    }

    // AJAX submit to ensure multipart POST goes correctly
    $('#addHomeScreenImageForm').on('submit', function(e) {
        e.preventDefault();
        try {
            var form = this;
            var formData = new FormData(form);
            var actionUrl = form.getAttribute('action');

            $.ajax({
                url: actionUrl,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('input[name="_token"]').val()
                },
                success: function(resp){
                    if (resp && resp.success) {
                        // close modal and reload list
                        if (typeof bootstrap !== 'undefined') {
                            var m = bootstrap.Modal.getInstance(document.getElementById('addHomeScreenImageModal')) || new bootstrap.Modal(document.getElementById('addHomeScreenImageModal'));
                            m.hide();
                        }
                        location.reload();
                    } else {
                        alert((resp && (resp.message || JSON.stringify(resp.errors))) || 'Failed to save image');
                    }
                },
                error: function(xhr){
                    console.error('Save error', xhr.status, xhr.responseText);
                    // Fallback: submit normally if AJAX blocked
                    form.submit();
                }
            });
        } catch(err) {
            console.error('JS error', err);
            this.submit();
        }
    });

    // Delete Image
    $('.delete-image').on('click', function() {
        if (confirm('Are you sure you want to delete this image?')) {
            var imageId = $(this).data('id');
            
            $.ajax({
                url: '{{ URL::to("admin/setting/home-screen-image/delete") }}/' + imageId,
                type: 'GET',
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        console.error('Delete failed', response);
                        alert(response.message || 'Error occurred while deleting image.');
                    }
                },
                error: function(xhr) {
                    var errorMsg = 'Error occurred while deleting image.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    console.error('Delete XHR error', xhr.status, xhr.responseText);
                    alert(errorMsg);
                }
            });
        }
    });
});
</script>
@endsection
