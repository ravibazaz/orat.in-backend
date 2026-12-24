@extends('admin.layouts.main')

@section('content')



<div class="container-xxl flex-grow-1 container-p-y">
            
            
    <h4 class="py-3 mb-4">
      <span class="text-muted fw-light">Account Settings /</span> CMS
    </h4>
    @if ($message = Session::get('success'))
        <div class="card-header">
            <div class="alert alert-success" role="alert">
                {{ $message }}
            </div>
        </div>
        @endif
        @if ($message = Session::get('error'))
        <div class="card-header">
            <div class="alert alert-danger" role="alert">
                {{ $message }}
            </div>
            
        @endif
    
    <div class="row">
      <div class="col-md-12">
        {{-- <ul class="nav nav-pills flex-column flex-md-row mb-3">
          <li class="nav-item"><a class="nav-link" href="pages-account-settings-account.html"><i class="bx bx-user me-1"></i> Account</a></li>
          <li class="nav-item"><a class="nav-link" href="pages-account-settings-security.html"><i class="bx bx-lock-alt me-1"></i> Security</a></li>
          <li class="nav-item"><a class="nav-link" href="pages-account-settings-billing.html"><i class="bx bx-detail me-1"></i> Billing & Plans</a></li>
          <li class="nav-item"><a class="nav-link active" href="javascript:void(0);"><i class="bx bx-bell me-1"></i> Notifications</a></li>
          <li class="nav-item"><a class="nav-link" href="pages-account-settings-connections.html"><i class="bx bx-link-alt me-1"></i> Connections</a></li>
        </ul> --}}
        <div class="card">
          <!-- Notifications -->
          <h5 class="card-header">Home Page Access</h5>

          <div class="card-datatable table-responsive">
              <table class="datatables-table table border-top">
              <thead>
                <tr>
                  <th class="text-nowrap">Type</th>
                  <th class="text-nowrap text-center">Show/Hide</th>
                  <th class="text-nowrap text-center">Action</th>
                </tr>
             
              </thead>
              <tbody>
                @if(!empty($cms))
                @foreach($cms as $cs)
                <tr>
                  <td class="text-nowrap">{{ $cs->name }}</td>
                  <td>
                    <div class="form-check d-flex justify-content-center">
                      @if($cs->status==1)
                      <a class="btn btn-success btn-sm" href="{{ URL::to('admin/setting/update_cms_status', $cs->id) }}">Show</a>
                      @else
                      <a class="btn btn-danger btn-sm" href="{{ URL::to('admin/setting/update_cms_status', $cs->id) }}">Hide</a>
                      @endif
                    </div>
                  </td>
                  <td class="text-center">
                    <a href="{{ url('admin/setting/cms-edit', $cs->id) }}" class="btn btn-outline-primary btn-sm">Edit</a>
                  </td>
                  
                </tr>
                @endforeach
                @endif
                
              </tbody>
              </table>
          </div>
          {{--<div class="card-body">
            <form action="javascript:void(0);">
              <div class="row">
                
                <div class="mt-4">
                  <button type="submit" class="btn btn-primary me-2">Save changes</button>
                  <button type="reset" class="btn btn-label-secondary">Discard</button>
                </div>
              </div>
            </form>
          </div>--}}
          <!-- /Notifications -->
        </div>
      </div>
    </div>
    
    
              </div>

@endsection
<script>
   function deleteConfirmationGets(ev) {

ev.preventDefault();
var urlToRedirect = ev.currentTarget.getAttribute(
    'href'
);

Swal.fire({
    title: "Submit Form?",
    text: "Please ensure and then confirm!",
    icon: "warning",
    showCancelButton: true,
    confirmButtonText: "Yes, submit it!",
    cancelButtonText: "No, cancel!",
    reverseButtons: true
}).then(function(result) {

    if (result.isConfirmed) {
        window.location.href = urlToRedirect;

    } else {
        e.dismiss;
    }

}, function(dismiss) {
    return false;
})
}
</script>