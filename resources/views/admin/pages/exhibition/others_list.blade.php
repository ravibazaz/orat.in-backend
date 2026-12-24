@extends('admin.layouts.main')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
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


        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">eCommerce /</span>Exhibition Other Expenses
        </h4>

        <div class="app-ecommerce-category">
            <!-- Category List Table -->
            <div class="card">
                <div class="card-header">

                    <div class="d-flex justify-content-between align-items-center row py-3 gap-3 gap-md-0">
                        <div class="col-md-4 product_status">
                        </div>
                        <div class="col-md-4 product_category"></div>
                        <div class="col-md-4 product_stock text-end">
                            <div class="container mt-5">
                                <!-- Dropdown Button -->
                                {{--<div class="btn-group">
                                    <button type="button" class="btn btn-info dropdown-toggle" data-bs-toggle="dropdown"
                                        aria-expanded="false">
                                        Create
                                    </button>
                                    <ul class="dropdown-menu">
                                        <li><a class="dropdown-item"
                                                href="{{ URL::to('admin/exhibition/expense/create_stall_expenses') }}">Stall
                                                Rent</a></li>
                                        <li><a class="dropdown-item"
                                                href="{{ URL::to('admin/exhibition/expense/create_courier_expenses') }}">Courier</a>
                                        </li>
                                        <li><a class="dropdown-item"
                                                href="{{ URL::to('admin/exhibition/expense/create_fabrication_expenses') }}">Fabrication</a>
                                        </li>
                                        <li><a class="dropdown-item"
                                                href="{{ URL::to('admin/exhibition/expense/create_mise_expenses') }}">Misc
                                                Expenses</a></li>
                                        <li><a class="dropdown-item"
                                                href="{{ URL::to('admin/exhibition/expense/create_packaging_material') }}">Packaging
                                                Materials</a></li>
                                    </ul>
                                </div>--}}
                            </div>

                        </div>
                    </div>
                </div>

                <div class="card-body">

                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="Stall-tab" data-bs-toggle="tab" data-bs-target="#Stall"
                                type="button" role="tab" aria-controls="Stall" aria-selected="true">Stall Rent</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="Currier-tab" data-bs-toggle="tab" data-bs-target="#Currier"
                                type="button" role="tab" aria-controls="Currier" aria-selected="false">Courier</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="Fabrication-tab" data-bs-toggle="tab"
                                data-bs-target="#Fabrication" type="button" role="tab" aria-controls="Fabrication"
                                aria-selected="false">Fabrication</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="Misc-tab" data-bs-toggle="tab" data-bs-target="#Misc"
                                type="button" role="tab" aria-controls="Misc" aria-selected="false">Misc
                                Expenses</button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="Packaging-tab" data-bs-toggle="tab" data-bs-target="#Packaging"
                                type="button" role="tab" aria-controls="Misc" aria-selected="false">Packaging
                                Materials</button>
                        </li>

                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="Stall" role="tabpanel" aria-labelledby="Stall-tab">
                            <div class="card-datatable table-responsive">
                                <table class="datatables-table table border-top">
                                    <thead>
                                        <tr>
                                            <th>Exhibition Name</th>
                                            <th>Date</th>
                                            <th>Payment Mode</th>
                                            <th>Payment Amount(₹)</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(!empty($stall_rent))
                                        @foreach($stall_rent as $key=>$value)
                                        <tr>
                                            <td>@if(!empty($value->exhibition_name))
                                                {{ $value->exhibition_name['name'] }}
                                                @endif</td>
                                            <td>{{ \App\Helpers\Helper::changedate($value->date) }}</td>
                                            <td>{{ $value->payment_mode }}</td>
                                            <td>{{ $value->payment_amount }}</td>
                                            <td>
                                                <div class="dropdown pe-3">
                                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                        data-bs-toggle="dropdown" aria-expanded="false"><i
                                                            class="bx bx-dots-vertical-rounded"></i></button>
                                                    <div class="dropdown-menu" style="">
                                                        <a class="dropdown-item"
                                                            href="{{ URL::to('admin/exhibition/expense/stall_rent_edit', $value->id) }}"><i
                                                                class="bx bx-edit-alt me-1"></i> Edit</a>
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
                        <div class="tab-pane fade" id="Currier" role="tabpanel" aria-labelledby="Currier-tab">
                            <div class="card-datatable table-responsive">
                                <table class="datatables-table table border-top">
                                    <thead>
                                        <tr>
                                            <th>exhibition name</th>
                                            <th>Date</th>
                                            {{--<th>Company name</th>
                                            <th>piece</th>--}}
                                            {{--<th>from city</th>
                                            <th>To city</th>--}}
                                            {{--<th>Tracking No</th>--}}
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(!empty($courier))
                                        @foreach($courier as $key=>$value)
                                        <tr>
                                            <td>@if(!empty($value->exhibition_name))
                                                {{ $value->exhibition_name['name'] }} @endif</td>
                                            <td>{{ \App\Helpers\Helper::changedate($value->date) }}</td>
                                            {{--<td>{{ $value->courier_company }}</td>
                                            <td>{{ $value->piece }}</td>
                                            <td>{{ $value->from_city }}</td>
                                            <td>{{ $value->to_city }}</td>
                                            <td>{{ $value->tracking_no }}</td>--}}
                                            <td>
                                                <div class="dropdown pe-3">
                                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                        data-bs-toggle="dropdown" aria-expanded="false"><i
                                                            class="bx bx-dots-vertical-rounded"></i></button>
                                                    <div class="dropdown-menu" style="">
                                                        <a class="dropdown-item"
                                                            href="{{ URL::to('admin/exhibition/expense/courier_edit', $value->id) }}"><i
                                                                class="bx bx-edit-alt me-1"></i> Edit</a>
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
                        <div class="tab-pane fade" id="Fabrication" role="tabpanel" aria-labelledby="Fabrication-tab">
                            <div class="card-datatable table-responsive">
                                <table class="datatables-table table border-top">
                                    <thead>
                                        <tr>
                                            <th>Exhibition Name</th>
                                            <th>Created Date</th>
                                            {{--<th>Type</th>
                                            <th>Price(₹)</th>
                                            <th>Qunatity</th>--}}
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(!empty($fabrication))
                                        @foreach($fabrication as $key=>$value)
                                        <tr>
                                            <td>@if(!empty($value->exhibition_name))
                                                {{ $value->exhibition_name['name'] }} @endif</td>
                                            <td>{{ \App\Helpers\Helper::changedate($value->created_at) }}</td>
                                            {{--<td>{{ $value->type }}</td>
                                            <td>{{ $value->price }}</td>
                                            <td>{{ $value->quantity }}</td>--}}
                                            <td>
                                                <div class="dropdown pe-3">
                                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                        data-bs-toggle="dropdown" aria-expanded="false"><i
                                                            class="bx bx-dots-vertical-rounded"></i></button>
                                                    <div class="dropdown-menu" style="">
                                                        <a class="dropdown-item"
                                                            href="{{ URL::to('admin/exhibition/expense/fabrication_edit', $value->id) }}"><i
                                                                class="bx bx-edit-alt me-1"></i> Edit</a>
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
                        <div class="tab-pane fade" id="Misc" role="tabpanel" aria-labelledby="Misc-tab">
                            <div class="card-datatable table-responsive">
                                <table class="datatables-table table border-top">
                                    <thead>
                                        <tr>
                                            <th>Exhibition name</th>
                                            <th>Misc Amount(₹)</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(!empty($miscexpenses))
                                        @foreach($miscexpenses as $key=>$value)
                                        <tr>
                                            <td>@if(!empty($value->exhibition_name))
                                                {{ $value->exhibition_name['name'] }}
                                                @endif</td>
                                            <td>{{ $value->misc_amount }}</td>
                                            <td>{{ \App\Helpers\Helper::changedate($value->date) }}</td>
                                            <td>
                                                <div class="dropdown pe-3">
                                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                        data-bs-toggle="dropdown" aria-expanded="false"><i
                                                            class="bx bx-dots-vertical-rounded"></i></button>
                                                    <div class="dropdown-menu" style="">
                                                        <a class="dropdown-item"
                                                            href="{{ URL::to('admin/exhibition/expense/misc_expense_edit', $value->id) }}"><i
                                                                class="bx bx-edit-alt me-1"></i> Edit</a>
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

                        <div class="tab-pane fade" id="Packaging" role="tabpanel" aria-labelledby="Currier-tab">
                            <div class="card-datatable table-responsive">
                                <table class="datatables-table table border-top">
                                    <thead>
                                        <tr>
                                            <th>Exhibition Name</th>
                                            <th>PP Amount(₹)</th>
                                            <th>Totbags Amount(₹)</th>
                                            <th>Cartoon Amount(₹)</th>
                                            <th>Tag Amount(₹)</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @if(!empty($packagingmaterial))
                                        @foreach($packagingmaterial as $key=>$value)
                                        <tr>
                                            <td>@if(!empty($value->exhibition_name))
                                                {{ $value->exhibition_name['name'] }} @endif</td>
                                            <td>{{ $value->pp_amount }}</td>
                                            <td>{{ $value->totbags_amount }}</td>
                                            <td>{{ $value->cartoon_amount }}</td>
                                            <td>{{ $value->tags_amount }}</td>
                                            <td>
                                                <div class="dropdown pe-3">
                                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                        data-bs-toggle="dropdown" aria-expanded="false"><i
                                                            class="bx bx-dots-vertical-rounded"></i></button>
                                                    <div class="dropdown-menu" style="">
                                                        <a class="dropdown-item"
                                                            href="{{ URL::to('admin/exhibition/expense/packagematerial_edit', $value->id) }}"><i
                                                                class="bx bx-edit-alt me-1"></i> Edit</a>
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
                </div>


            </div>

        </div>

    </div>

    <script>
        $(document).ready(function() {
            $("#datepicker").datepicker({
                dateFormat: "d-m-yy"
            }).val()
    
        });
    </script>
    @endsection