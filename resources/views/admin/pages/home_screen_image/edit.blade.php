@extends('admin.layouts.main')

@section('title', 'Edit Home Screen Image')

@section('content')
<div class="content-wrapper">
  <div class="content-header">
    <div class="container-fluid">
      <div class="row mb-2">
        <div class="col-sm-6"><h1 class="m-0">Edit Home Screen Image</h1></div>
        <div class="col-sm-6">
          <ol class="breadcrumb float-sm-right">
            <li class="breadcrumb-item"><a href="{{ URL::to('admin/dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ URL::to('admin/setting/home-screen-image') }}">Home Screen Image</a></li>
            <li class="breadcrumb-item active">Edit</li>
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
            <div class="card-body">
              <form method="post" action="{{ URL::to('admin/setting/home-screen-image/update/'.$homeScreenImage->id) }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="edit_image">Image</label>
                      <input type="file" class="form-control" id="edit_image" name="image" accept="image/*">
                      <small class="form-text text-muted">Leave empty to keep current image. Allowed formats: JPEG, PNG, JPG, GIF (Max: 5MB)</small>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="form-group">
                      <label for="edit_status">Status <span class="text-danger">*</span></label>
                      <select class="form-control" id="edit_status" name="status" required>
                        <option value="active" {{ $homeScreenImage->status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ $homeScreenImage->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                      </select>
                    </div>
                  </div>
                </div>

                @if($homeScreenImage->image_path || $homeScreenImage->image_url)
                <div class="row">
                  <div class="col-12">
                    <div class="form-group">
                      <label>Current Image</label>
                      <div>
                        <img src="{{ !empty($homeScreenImage->image_url) ? $homeScreenImage->image_url : url('/public/' . ltrim($homeScreenImage->image_path, '/')) }}" alt="Current Image" style="max-width: 220px; max-height: 160px; object-fit: cover; border: 1px solid #ddd; padding: 5px;">
                      </div>
                    </div>
                  </div>
                </div>
                @endif

                <div class="row">
                  <div class="col-12">
                    <a href="{{ URL::to('admin/setting/home-screen-image') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update</button>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
