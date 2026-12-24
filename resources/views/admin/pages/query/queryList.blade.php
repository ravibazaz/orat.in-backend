@extends('admin.layouts.main')

@section('content')
    <div class="container-xxl flex-grow-1 container-p-y">



        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">eCommerce / </span>Book Appointments
        </h4>


        <!-- review List Table -->
        <div class="card">
            <div class="card-datatable table-responsive">
                <table class="datatables-table table">
                    <thead>
                    <tr>
                        <th>Sl.No</th>
                        <th>Name</th>
                        <th>Email Id</th>
                        <th>Mobile</th>                        
                        <th>Booked Date</th>
                        <th>Booked Time</th>
                        <th>Booked Message</th>
                        <th>Created Date</th>
                    </tr>
                    </thead>
                    <tbody>
                    @if(!empty($queries))
                        @foreach ($queries as $key=> $item)
                            <tr>
                                <td>{{$key+1}}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->email }}</td>
                                <td>{{ $item->mobile }}</td>
                                
                                <td>{{ $item->book_date }}</td>
                                <td>{{ date('H:i:s a', strtotime($item->book_time)) }}</td>
                                <td>{{ $item->book_message }}</td>
                                <td>{{ date('Y-m-d', strtotime($item->created_at)) }}</td>

                            </tr>
                        @endforeach
                    @endif
                    </tbody>
                </table>
            </div>
        </div>


    </div>
@endsection
