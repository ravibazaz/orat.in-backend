@extends('admin.layouts.main')

@section('content')




<div class="container-xxl flex-grow-1 container-p-y">
            
            

    <h4 class="py-3 mb-4">
      <span class="text-muted fw-light">eCommerce /</span> Ordered Gift List
    </h4>
    
    <div class="app-ecommerce-category">
      <!-- Category List Table -->
      <div class="card">
       
        <div class="card-datatable table-responsive">
         <table class="datatables-table table border-top">
        <thead>
          <tr>
            <th>SL.No.</th>
            <th>Order No</th>
            <th>Date</th>
            <th>Customer</th>
            <th>Status</th>
            <th>Total</th>
            <th>actions</th>
          </tr>
        </thead>
        <tbody>
          @if(!empty($Order))
                        @foreach ($Order as $key=> $item)
          <tr>
            <td>{{$key+1}}</td>
            <td>{{ $item->order_number }}</td>
            <td>{{ $item->created_at }}</td>
            <td>{{$item->user_name}}</td>
            <td>{{ $item->status }}</td>
            <td>{{ $item->total_amount }}</td>
            <td class="text-end">
              <div class="dropdown pe-3">
                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="bx bx-dots-vertical-rounded"></i></button>
                <div class="dropdown-menu" style="">
                  <a class="dropdown-item" href="{{URL::to('admin/gift/details', $item->id)}}"><i class="bx bx-edit-alt me-1"></i> View</a>
                  {{-- <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-edit-alt me-1"></i> Edit</a> --}}
                  <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-trash me-1"></i> Delete</a>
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
      {{-- <div class="offcanvas offcanvas-end" tabindex="-1" id="addModal" aria-labelledby="addModalLabel">
        <!-- Offcanvas Header -->
        <div class="offcanvas-header py-4">
          <h5 id="addModalLabel" class="offcanvas-title">Add Gift Card</h5>
          <button  onclick="closeModal('addModal')"  type="button" class="btn-close bg-label-secondary text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <!-- Offcanvas Body -->
        <div class="offcanvas-body border-top" id="">
          <td>Mario Loence</td>
                <td>Casey Friesen</td>
                <td>casey@outlook.com</td>
                <td>Enjoy your gift!</td>
                <td>3000</td>
                <td>GFT00104</td>
                <td>21.08.2024</td>
        </div>
      </div> --}}
    </div>
    
</div>

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <h2>modal </h2>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>
<div class="modal fade" id="exampleModal1" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Modal title</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <h2>modal 1</h2>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>
              
@endsection

@section('js')

    <script>
        // function showModalForm() {
        //     $.ajax({
        //         url: "{{URL::to('admin/gift/add_gift_form_html')}}", // Replace with your listing URL
        //         type: 'GET',
        //         data:{form_id:''},
        //         success: function(response) {
        //             // Update your listing element with the new data
        //             $('#modal_form_box').html(response); // Assuming you have an element with ID listingElement
        //             $('#addModal').addClass('show'); // Assuming you have an element with ID listingElement
        //         },
        //         error: function(xhr, status, error) {
        //             console.error('Error:', error);
        //         }
        //     });
        // }

        // function showModal(id) {
        //   alert(id);
        //   $('#addModal'+id).addClass('show');
        // }

        // function closeModal(modalId) {
        //     $('#'+modalId).removeClass('show');
        // }


    </script>
    
@endsection