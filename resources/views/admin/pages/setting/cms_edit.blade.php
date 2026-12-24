@extends('admin.layouts.main')

@section('content')

<div class="container-xxl flex-grow-1 container-p-y">

    <h4 class="py-3 mb-4">
      <span class="text-muted fw-light">Account Settings / CMS /</span> Edit
    </h4>

    <div class="row">
      <div class="col-md-12">
        <div class="card mb-4">
          <h5 class="card-header">Edit CMS Item</h5>

          <div class="card-body">
            @if(Session::has('success'))
              <div class="alert alert-success">
                  {{ Session::get('success') }}
              </div>
            @endif

            <form action="{{ url('admin/setting/cms-edit', $record->id) }}" method="post">
              @csrf
              <div class="row">
                <div class="mb-3 col-md-6">
                  <label class="form-label">Type Name</label>
                  <input class="form-control" type="text" name="name" value="{{ old('name', $record->name) }}" required />
                </div>
                <div class="mb-3 col-md-6">
                  <label class="form-label">Show / Hide</label>
                  <select name="status" class="form-select">
                    <option value="1" {{ $record->status == 1 ? 'selected' : '' }}>Show</option>
                    <option value="0" {{ $record->status == 0 ? 'selected' : '' }}>Hide</option>
                  </select>
                </div>
              </div>

              <div class="mt-2">
                <button type="submit" class="btn btn-primary me-2">Save changes</button>
                <a href="{{ url('admin/setting/cms') }}" class="btn btn-label-secondary">Cancel</a>
              </div>
            </form>
          </div>
        </div>

      </div>
    </div>

</div>

@endsection



