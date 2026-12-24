@extends('admin.layouts.main')

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    <h4 class="py-3 mb-4">
        <span class="text-muted fw-light">eCommerce /</span> Size Charts
    </h4>

    <div class="app-ecommerce-category">
        <div class="card">
            <div class="row my-4">
                <div class="col-md-12 float-right text-right" style="text-align: right">
                    <button onclick="showModalForm()" class="btn btn-secondary add-new btn-primary ms-2" tabindex="0" type="button">
                        <span><i class="bx bx-plus me-0 me-sm-1"></i>Add Size Chart</span>
                    </button>
                </div>
            </div>

            <div class="card-datatable table-responsive">
                <table class="datatables-table table border-top">
                    <thead>
                        <tr>
                            <th>Sl No</th>
                            <th>Title</th>
                            <th>Unit</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @if(!empty($charts))
                        @foreach ($charts as $key=> $item)
                        <tr>
                            <td>{{$key+1}}</td>
                            <td>{{$item->title}}</td>
                            <td>{{$item->unit}}</td>
                            <td>
                                <div class="dropdown pe-3">
                                    <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="bx bx-dots-vertical-rounded"></i></button>
                                    <div class="dropdown-menu" style="">
                                        <a onclick="editForm('{{$item->id}}')" class="dropdown-item" href="javascript:void(0);"><i class="bx bx-edit-alt me-1"></i> Edit</a>
                                        <a class="dropdown-item" href="javascript:void(0);" onclick="deleteSizeChart('{{$item->id}}')">
                                            <i class="bx bx-trash me-1"></i> Delete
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

        <div class="offcanvas offcanvas-end" tabindex="-1" id="categoryAddModal" aria-labelledby="categoryAddModalLabel">
            <div class="offcanvas-header py-4">
                <h5 id="header_size_chart" class="offcanvas-title">Add Size Chart</h5>
                <button onclick="closeModal('categoryAddModal')" type="button" class="btn-close bg-label-secondary text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>
            <div class="offcanvas-body border-top" id="modal_form_box"></div>
        </div>
    </div>

</div>
@endsection

@section('js')
<script>
    function executeInlineScripts(containerSelector) {
        try {
            $(containerSelector).find('script').each(function() {
                const code = this.text || this.textContent || this.innerHTML || '';
                if (code.trim().length) {
                    $.globalEval(code);
                }
            });
        } catch (e) {
            console.error('Error executing inline scripts:', e);
        }
    }

    function showModalForm() {
        $.ajax({
            url: "{{URL::to('admin/product/size-charts/form_html')}}",
            type: 'GET',
            data:{form_id:''},
            success: function(response) {
                $('#modal_form_box').html(response);
                executeInlineScripts('#modal_form_box');
                document.getElementById("header_size_chart").innerText ='Add Size Chart';
                $('#categoryAddModal').addClass('show');
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    }

    function editForm(form_id) {
        $.ajax({
            url: "{{URL::to('admin/product/size-charts/form_html')}}",
            type: 'GET',
            data:{form_id:form_id},
            success: function(response) {
                $('#modal_form_box').html(response);
                executeInlineScripts('#modal_form_box');
                document.getElementById("header_size_chart").innerText ='Edit Size Chart';
                $('#categoryAddModal').addClass('show');
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    }

    function closeModal(modalId) {
        $('#'+modalId).removeClass('show');
        $('#modal_form_box').html('');
        window.location.reload();
    }

    function deleteSizeChart(id) {
        Swal.fire({
            title: "Delete?",
            text: "Please ensure and then confirm!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonText: "Yes, delete it!",
            cancelButtonText: "No, cancel!",
            reverseButtons: true
        }).then(function(result) {
            if (!result.isConfirmed) {
                return;
            }

            $.ajax({
                url: "{{ URL::to('admin/product/size-charts/delete') }}/" + id,
                type: 'GET',
                success: function(response) {
                    if (response && response.success) {
                        window.location.reload();
                    } else {
                        alert('Delete failed');
                    }
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        });
    }
</script>
@endsection
