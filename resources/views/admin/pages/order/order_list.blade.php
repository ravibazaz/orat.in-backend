@extends('admin.layouts.main')

@section('content')
<style>
  #orderListTable th:first-child,
  #orderListTable td:first-child {
    width: 42px !important;
    max-width: 42px !important;
    padding-left: 8px !important;
    padding-right: 4px !important;
    white-space: nowrap;
  }
</style>

<div class="container-xxl flex-grow-1 container-p-y">

  <h4 class="py-3 mb-4">
    <span class="text-muted fw-light">eCommerce /</span> Order List
  </h4>

  <div class="card">
    <div class="card-datatable table-responsive">
      @if (Session::has('success'))
        <div class="alert alert-success m-4" id="orderStatusSuccessMsg">
          {{ Session::get('success') }}
        </div>
      @endif
      @if ($errors->any())
        <div class="alert alert-danger m-4">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif
      <table id="orderListTable" class="datatables-table table border-top">
        <thead>
          <tr>
            <th style="width: 48px;">SL</th>
            <th>Order No</th>
            <th>Date</th>
            <th>Customer</th>
            <th>Payment ID</th>
            <th>Status</th>
            <th>Total</th>
            <th>actions</th>
          </tr>
        </thead>
        <tbody>
          @if(!empty($Order))
            @foreach ($Order as $key=> $item)
            @php
              $rawStatus = trim((string) ($item->status ?? ''));
              $statusKey = strtolower($rawStatus);
              $statusLabelMap = [
                'placed' => 'Placed',
                'order confirmed' => 'Order Confirmed',
                'packed' => 'Packed',
                'dispatched' => 'Dispatched',
                'delivered' => 'Delivered',
                'cancelled' => 'Cancelled',
                'canceled' => 'Cancelled',
              ];
              $statusClassMap = [
                'placed' => 'bg-label-secondary',
                'order confirmed' => 'bg-label-info',
                'packed' => 'bg-label-primary',
                'dispatched' => 'bg-label-warning',
                'delivered' => 'bg-label-success',
                'cancelled' => 'bg-label-danger',
                'canceled' => 'bg-label-danger',
              ];
              $statusLabel = $statusLabelMap[$statusKey] ?? ($rawStatus !== '' ? $rawStatus : 'Set Status');
              $statusClass = $statusClassMap[$statusKey] ?? 'bg-label-secondary';
            @endphp
          <tr>
            <td style="width: 48px; white-space: nowrap;">{{$key+1}}</td>
            <td>{{ $item->order_number }}</td>
            <td>{{ !empty($item->created_at) ? date('d/m/Y', strtotime($item->created_at)) : '' }}</td>
            <td>{{$item->user_name}}</td>
            <td>{{ !empty($item->payment_id) ? $item->payment_id : '—' }}</td>
            <td>
              <button type="button"
                class="btn btn-sm {{ $statusClass }} change-order-status-btn"
                data-order-id="{{ $item->id }}"
                data-order-number="{{ $item->order_number }}"
                data-status="{{ $item->status }}">
                {{ $statusLabel }}
              </button>
            </td>
            <td>{{ $item->total_amount }}</td>
            <td class="text-end">
              <div class="dropdown pe-3">
                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="bx bx-dots-vertical-rounded"></i></button>
                <div class="dropdown-menu">
                  <a class="dropdown-item" href="{{URL::to('admin/order/details', $item->id)}}"><i class="bx bx-show me-1"></i> View</a>
                  <a class="dropdown-item change-order-status-btn" href="javascript:void(0);"
                    data-order-id="{{ $item->id }}"
                    data-order-number="{{ $item->order_number }}"
                    data-status="{{ $item->status }}">
                    <i class="bx bx-edit-alt me-1"></i> Change Status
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

</div>

<div class="modal fade" id="orderStatusModal" tabindex="-1" aria-labelledby="orderStatusModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form action="{{ URL::to('admin/order/change_status') }}" method="POST" id="orderStatusForm">
        @csrf
        <input type="hidden" name="order_id" id="status_order_id" value="">
        <div class="modal-header">
          <h5 class="modal-title" id="orderStatusModalLabel">Change Order Status</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <p class="mb-3">Order: <strong id="status_order_number"></strong></p>
          <label class="form-label" for="order_status">Select Status</label>
          <select class="form-select" name="status" id="order_status" required>
            <option value="">Select Status</option>
            <option value="placed">Placed</option>
            <option value="Order Confirmed">Order Confirmed</option>
            <option value="Packed">Packed</option>
            <option value="Dispatched">Dispatched</option>
            <option value="Delivered">Delivered</option>
            <option value="Cancelled">Cancelled</option>
          </select>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-label-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Update Status</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@section('js')
<script>
  (function () {
    var modalEl = document.getElementById('orderStatusModal');
    if (!modalEl) return;

    var statusMap = {
      'placed': 'placed',
      'order confirmed': 'Order Confirmed',
      'packed': 'Packed',
      'dispatched': 'Dispatched',
      'delivered': 'Delivered',
      'cancelled': 'Cancelled',
      'canceled': 'Cancelled'
    };

    function normalizeStatus(status) {
      if (!status) return '';
      var key = String(status).trim().toLowerCase();
      return statusMap[key] || '';
    }

    function fillStatusForm(trigger) {
      var orderId = trigger.getAttribute('data-order-id') || '';
      var orderNumber = trigger.getAttribute('data-order-number') || '';
      var currentStatus = normalizeStatus(trigger.getAttribute('data-status'));

      document.getElementById('status_order_id').value = orderId;
      document.getElementById('status_order_number').innerText = orderNumber;
      document.getElementById('order_status').value = currentStatus;
    }

    function openStatusModal(trigger) {
      fillStatusForm(trigger);

      if (window.bootstrap && bootstrap.Modal) {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
      } else if (window.jQuery) {
        $(modalEl).modal('show');
      } else {
        modalEl.classList.add('show');
        modalEl.style.display = 'block';
      }
    }

    document.addEventListener('click', function (event) {
      var trigger = event.target.closest('.change-order-status-btn');
      if (!trigger) return;

      event.preventDefault();
      openStatusModal(trigger);
    });

    @if (Session::has('success'))
      if (typeof Swal !== 'undefined') {
        Swal.fire({
          icon: 'success',
          title: 'Success',
          text: @json(Session::get('success')),
          timer: 2500,
          showConfirmButton: false
        });
      }
    @endif
  })();
</script>
@endsection
