@extends('admin.layouts.main')

@section('content')
<style>
.buttons-excel{
    margin: 5px;
}

</style>
<div class="container-xxl flex-grow-1 container-p-y">
    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">Sales Report</span>
    </h4>
    <div class="row my-4">
        <div class="col-md-2"></div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">Form Date</label>
                <input type="date" name="form_date" id="min-date" class="form-control date-range-filter">
            </div>
        </div>
        <div class="col-md-3">
            <div class="form-group">
                <label for="">To Date</label>
                <input type="date" name="to_date" id="max-date" class="form-control date-range-filter" >
            </div>
        </div>
        <div class="col-md-2" style="margin-top: 21px !important;">
            <button class="btn btn-info " id="secrchData">Search</button>
        </div>
        <div class="col-md-2"></div>
    </div>
    <div class="app-ecommerce-category">
        <!-- Sales Report Table -->
        <div class="card">
            <div class="card-datatable table-responsive">
                <table class="table border-top" id="salesreport">
                     <thead>
          <tr>
            <th>SL.No.</th>
            <th>Order No</th>
            <th>Date</th>
            <th>Customer</th>
            <th>Customer Email</th>
            <th>Customer Phone</th>
            <th>Status</th>
            <th>Total</th>
            <th>Product</th>
            <th>SKU</th>
            <!-- <th>actions</th> -->
          </tr>
        </thead>
        <tbody>
          @if(!empty($Order))
                        @foreach ($Order as $key=> $item)
          <tr>
            <td>{{$key+1}}</td>
            <td>{{ $item->order_number }}</td>
            <td>{{ date('Y-m-d',strtotime($item->created_at)) }}</td>
            <td>{{$item->user_name}}</td>
            <td>{{$item->email}}</td>
            <td>{{$item->phone_no}}</td>
            <td>{{ $item->status }}</td>
            <td>{{ $item->total_amount }}</td>
            <td>{{ $item->product_title }}</td>
            <td>{{ $item->sku }}</td>
            <!-- <td class="text-end">
              <div class="dropdown pe-3">
                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="bx bx-dots-vertical-rounded"></i></button>
                <div class="dropdown-menu" style="">
                  <a class="dropdown-item" href="{{URL::to('admin/order/details', $item->orderiD)}}"><i class="bx bx-edit-alt me-1"></i> View</a>
                  {{-- <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-edit-alt me-1"></i> Edit</a> --}}
                  <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-trash me-1"></i> Delete</a> 
                </div>
              </div>
            </td> -->
          </tr>
          @endforeach
                        @endif
        </tbody>
                </table>

            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
  <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
  <!-- buttons -->
  <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/1.6.1/css/buttons.dataTables.min.css">
  <script src="https://code.jquery.com/jquery-3.3.1.js"></script>
  <script src="https://cdn.datatables.net/1.10.20/js/jquery.dataTables.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/1.6.1/js/dataTables.buttons.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.flash.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
  <script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.html5.min.js"></script>
  <script src="https://cdn.datatables.net/buttons/1.6.1/js/buttons.print.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.18.1/moment.min.js"></script>
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.10.20/css/jquery.dataTables.min.css">
<script type="text/javascript">

  
   var table= $('#salesreport').DataTable({

      dom: 'Bfrtip',
      "buttons": [
        { 
        extend: 'excel', 
        text: 'Download Excel' ,
        exportOptions: { columns: [1, 2, 3, 4,5,6,7,8,9] 
        }}
    ]
    });
// Extend dataTables search
$.fn.dataTable.ext.search.push(
  function(settings, data, dataIndex) {
    var min = $('#min-date').val();
    var max = $('#max-date').val();
    var createdAt = data[2] || 0; // Our date column in the table

    if (
      (min == "" || max == "") ||
      (moment(createdAt).isSameOrAfter(min) && moment(createdAt).isSameOrBefore(max))
    ) {
      return true;
    }
    return false;
  }
);

// Re-draw the table when the a date range filter changes
 $("#secrchData").click(function () {
  table.draw();
});

</script>
@endsection


