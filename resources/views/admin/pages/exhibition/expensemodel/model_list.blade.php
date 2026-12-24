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
        </div>    
        @endif


        <h4 class="py-3 mb-4">
            <span class="text-muted fw-light">eCommerce /</span>Exhibition Expense Model
        </h4>

        <div class="app-ecommerce-category">
            <!-- Category List Table -->
            <div class="card">
                <div class="card-header">
              
                    <div class="d-flex justify-content-between align-items-center row py-3 gap-3 gap-md-0">
                        <div class="col-md-4 product_status"></div>
                        <div class="col-md-4 product_category"></div>
                        <div class="col-md-4 product_stock text-end">
                            <a href="{{ URL::to('admin/exhibition/expense/models_create') }}"><button class="btn btn-info">Create</button></a>
                        </div>
                    </div>
                </div>
                {{--<div class="row my-4">
                    <div class="col-md-12 float-right text-right" style="text-align: right">
                        <button class="btn btn-secondary add-new btn-primary ms-2" tabindex="0"
                            aria-controls="DataTables_Table_0" type="button" data-bs-toggle="offcanvas"
                            data-bs-target="#offcanvasEcommerceCategoryList">
                            <span><i class="bx bx-plus me-0 me-sm-1"></i>Add Exhibition User</span>
                        </button>
                    </div>
                </div>--}}

                <div class="card-datatable table-responsive">
                    <table class="datatables-table table border-top">
                        <thead>
                            <tr>
                                <th>Model Name</th>
                                {{--<th>Exhibition Organized User</th>--}}
                                <th>Exhibition Name</th>
                                <th class="text-lg-center">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($expensedetails as $key=>$value)
                            <tr>
                                <td>{{ $value->expenser_name }}</td>
                                <td>{{ $value->exhibitions->name  }}</td>
                                {{--<td>@php
                                    $ex_name = \App\Models\admin\Exhibition::where('id',$value->organized_user->exhibition_id)->first()->toArray();
                                    echo $ex_name['name'];
                                    @endphp
                                    </td>  --}}
                                <td><div class="dropdown pe-3">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                        data-bs-toggle="dropdown" aria-expanded="false"><i
                                            class="bx bx-dots-vertical-rounded"></i></button>
                                    <div class="dropdown-menu" style="">
                                        <a class="dropdown-item" href="{{ URL::to('admin/exhibition/expense/expense_view', $value->id) }}"><i
                                                class="bx bx-edit-alt me-1"></i> details</a>
                                        {{--<a class="dropdown-item" href="{{ URL::to('admin/exhibition/view', $value->id) }}"><i
                                                class="bx bx-edit-alt me-1"></i> View</a>--}}
                                        {{--<a class="dropdown-item" href="{{ URL::to('admin/exhibition/expense/models_edit', $value->id) }}"><i
                                                class="bx bx-edit-alt me-1"></i> Edit</a>--}}
                                        
                                    </div>
                                    
                                </div></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <!-- Offcanvas to add new customer -->
            <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasEcommerceCategoryList"
                aria-labelledby="offcanvasEcommerceCategoryListLabel">
                <!-- Offcanvas Header -->
                <div class="offcanvas-header py-4">
                    <h5 id="offcanvasEcommerceCategoryListLabel" class="offcanvas-title">Add Exhibition User</h5>
                    <button type="button" class="btn-close bg-label-secondary text-reset" data-bs-dismiss="offcanvas"
                        aria-label="Close"></button>
                </div>
                <!-- Offcanvas Body -->
                <div class="offcanvas-body border-top">
                    <form class="pt-0" id="eCommerceCategoryListForm" onsubmit="return true">
                        <!-- Title -->
                        <div class="mb-3">
                            <label class="form-label" for="ecommerce-category-title">Name</label>
                            <input type="text" class="form-control" id="ecommerce-category-title"
                                placeholder="Enter category title" name="categoryTitle" aria-label="category title">
                        </div>
                        <!-- Slug -->
                        <div class="mb-3">
                            <label class="form-label" for="ecommerce-category-slug">Phone</label>
                            <input type="text" id="ecommerce-category-slug" class="form-control" placeholder="Enter slug"
                                aria-label="slug" name="slug">
                        </div>
                        <!-- Image -->
                        <div class="mb-3">
                            <label class="form-label" for="ecommerce-category-image">Id</label>
                            <input class="form-control" type="text" id="ecommerce-category-image">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="ecommerce-category-image">Username</label>
                            <input class="form-control" type="text" id="ecommerce-category-image">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="ecommerce-category-image">Select </label>
                            <select name=""class="form-control" id="">
                                <option value="" >Exhibition1</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="ecommerce-category-image">Password</label>
                            <input class="form-control" type="date" id="ecommerce-category-image">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="ecommerce-category-image">Status </label>
                            <select name=""class="form-control" id="">
                                <option value="" >Active</option>
                                <option value="" >In Active</option>
                            </select>
                        </div>
                        <!-- Submit and reset -->
                        <div class="mb-3">
                            <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit">Add</button>
                            <button type="reset" class="btn bg-label-danger" data-bs-dismiss="offcanvas">Discard</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection
