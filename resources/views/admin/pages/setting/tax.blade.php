@extends('admin.layouts.main')

@section('content')


<div class="container-xxl flex-grow-1 container-p-y">


    <h4 class="py-3 mb-4">
      <span class="text-muted fw-light">Tax Settings /</span> Tax
    </h4>

    <div class="row">
      <div class="col-md-12">
        <ul class="nav nav-pills flex-column flex-md-row mb-3">
          {{-- <li class="nav-item"><a class="nav-link active" href="javascript:void(0);"><i class="bx bx-user me-1"></i> Account</a></li>
          <li class="nav-item"><a class="nav-link" href="pages-account-settings-security.html"><i class="bx bx-lock-alt me-1"></i> Security</a></li>
          <li class="nav-item"><a class="nav-link" href="pages-account-settings-billing.html"><i class="bx bx-detail me-1"></i> Billing & Plans</a></li>
          <li class="nav-item"><a class="nav-link" href="pages-account-settings-notifications.html"><i class="bx bx-bell me-1"></i> Notifications</a></li>
          <li class="nav-item"><a class="nav-link" href="pages-account-settings-connections.html"><i class="bx bx-link-alt me-1"></i> Connections</a></li>
         --}}

        </ul>
        <div class="card mb-4">
          <h5 class="card-header">Tax Details</h5>
          <!-- Account -->

          <div class="card-body">
            @if(Session::has('success'))
            <div class="alert alert-success">
                {{ Session::get('success') }}
            </div>
            @endif
            <form action="{{ URL::To('admin/setting/add_tax') }}" method="post">
              @csrf
              <div class="row">
                <div class="mb-3 col-md-6">
                  <label for="tax_amount" class="form-label">First Name</label>
                  <input class="form-control" type="text" id="tax_amount" name="tax_amount" value="{{@$tax->tax_amount}}" autofocus required />
                </div>
                <div class="mb-3 col-md-6">
                  <label class="form-label">Show Home</label>
                  <select name="show_home" id="ecommerce-status" class="select2 form-select"
                          data-placeholder="Select status" required>
                    <option value="active" @if(isset($tax)) @if($tax->status == 'active') selected @endif @endif>Active for all product</option>
                    <option value="inactive" @if(isset($tax)) @if($tax->status == 'inactive') selected @endif @endif>Inactive</option>
                  </select>
                </div>

              </div>
              <div class="mt-2">
                <button type="submit" class="btn btn-primary me-2">Save changes</button>
                <button type="reset" class="btn btn-label-secondary">Cancel</button>
              </div>
            </form>
          </div>
          <!-- /Account -->
        </div>

      </div>
    </div>


              </div>

@endsection
