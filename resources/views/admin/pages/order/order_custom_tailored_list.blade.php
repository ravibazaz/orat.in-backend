@extends('admin.layouts.main')

@section('content')

<div class="container-xxl flex-grow-1 container-p-y">
            
            

  <h4 class="py-3 mb-4">
    <span class="text-muted fw-light">eCommerce /</span> Order List
  </h4>
  
  <!-- Order List Widget -->
  
 
  
  <!-- Order List Table -->
  <div class="card">
    <div class="card-datatable table-responsive">
      <table class="datatables-table table border-top">
        <thead>
          <tr>
            <th>SL.No.</th>
            <th>Product Name</th>
            <th>Date</th>
            <th>Customer</th>
            <th>Name</th>
            <th>Email</th>
            <th>Mobile</th>
            <th>Type</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody>
          @if(!empty($Order))
                        @foreach ($Order as $key=> $item)
          <tr>
            <td>{{$key+1}}</td>
            <td>@if(!empty($item->product_id)) {{ $item->product->product_title }} @endif</td>
            <td>{{ $item->created_at }}</td>
            <td>@if(!empty($item->user_id)) {{ $item->user->name }} @endif</td>
            <td>@if($item->type=='know_my_size') {{ $item->user->name }} @else {{ $item->name }} @endif</td>
            <td>{{ $item->email }}</td>
            <td>{{ $item->phone }}</td>
            <td>
              @if($item->type=='know_my_size') 
                  <button class="btn btn-sm btn-info">Know My Size</button> 
              @endif
              @if($item->type=='dont_know_my_size') 
                  <button class="btn btn-sm btn-info">Don't Know My Size</button> 
              @endif
            </td>
            <td class="text-end">
              <div class="dropdown pe-3">
                <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="bx bx-dots-vertical-rounded"></i></button>
                <div class="dropdown-menu" style="">
                  <a class="dropdown-item" href="{{URL::to('admin/order/order_product_customer_details', $item->id)}}"><i class="bx bx-edit-alt me-1"></i> View</a>
                  {{-- <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-edit-alt me-1"></i> Edit</a> --}}
                  <!-- <a class="dropdown-item" href="javascript:void(0);"><i class="bx bx-trash me-1"></i> Delete</a> -->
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
@endsection