@extends('admin.layouts.main')

@section('content')

<div class="container-xxl flex-grow-1 container-p-y">



    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">eCommerce /</span>User Order List
    </h4>

    <!-- Order List Widget -->
    <!-- Order List Table -->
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
                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->status }}</td>
                        <td>{{ $item->total_amount }}</td>
                        <td class="text-end">
                            <div class="dropdown pe-3">
                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                    data-bs-toggle="dropdown" aria-expanded="false"><i
                                        class="bx bx-dots-vertical-rounded"></i></button>
                                <div class="dropdown-menu" style="">
                                    <a class="dropdown-item" href="{{URL::to('admin/order/details', $item->id)}}"><i
                                            class="bx bx-edit-alt me-1"></i> View</a>
                                    {{-- <a class="dropdown-item" href="javascript:void(0);"><i
                                            class="bx bx-edit-alt me-1"></i> Edit</a> --}}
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