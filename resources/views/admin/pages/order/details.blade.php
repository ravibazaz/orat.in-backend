@extends('admin.layouts.main')

@section('content')


<div class="container-xxl flex-grow-1 container-p-y">



  <h4 class="py-3 mb-4">
    <span class="text-muted fw-light">eCommerce /</span> Order Details
  </h4>

  <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-3">

    <div class="d-flex flex-column justify-content-center">
      <h5 class="mb-1 mt-3">Order {{$Order->order_number}} <span class="badge bg-label-info">{{$Order->status}}</span>
      </h5>
      <p class="text-body">{{date('F j, Y H:i:s A',strtotime($Order->created_at))}}</p>
    </div>
    <div class="d-flex align-content-center flex-wrap gap-2">
      <a href="{{media_url('upload/pdf/' . $Order->invoice_file)}}" target="_blank" class="btn btn-label-info delete-order" download>
        <i class="fa-solid fa-cloud-arrow-down me-2"></i> Download Invoice</a> 
    </div>
  </div>

  <!-- Order Details Table -->

  <div class="row">
    <div class="col-12 col-lg-8">
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="card-title m-0">Order details</h5>
          <!-- <h6 class="m-0"><a href=" javascript:void(0)">Edit</a></h6> -->
        </div>
        <div class="card-datatable table-responsive">
          @if (Session::has('success'))
            <div class="alert alert-success m-3">{{ Session::get('success') }}</div>
          @endif
          @if ($errors->any())
            <div class="alert alert-danger m-3">
              <ul class="mb-0">
                @foreach ($errors->all() as $error)
                  <li>{{ $error }}</li>
                @endforeach
              </ul>
            </div>
          @endif
          <table class="table order-details-products-table">
            <thead>
              <tr>
                <th>SL.No.</th>
                <th class="w-50">Products</th>
                <th class="w-25">SKU</th>
                <th class="w-25">Color</th>
                <th class="w-25">Size</th>
                <th class="w-25">Price</th>
                <th class="w-25">Qty</th>
                <th>Total</th>
                <th>Status</th>
              </tr>
            </thead> 
            <tbody>
              @if(!empty($Order->orderproduct))
              @foreach ($Order->orderproduct as $key=> $item)
              @if($item->product_id)
              @php
                $rawStatus = trim((string) ($item->status ?? 'Placed'));
                $statusKey = strtolower($rawStatus);
                $statusLabelMap = [
                  'placed' => 'Placed',
                  'issue reported' => 'Issue Reported',
                  'resolved' => 'Resolved',
                  'cancelled' => 'Cancelled',
                  'canceled' => 'Cancelled',
                ];
                $statusClassMap = [
                  'placed' => 'bg-label-secondary',
                  'issue reported' => 'bg-label-warning',
                  'resolved' => 'bg-label-success',
                  'cancelled' => 'bg-label-danger',
                  'canceled' => 'bg-label-danger',
                ];
                $statusLabel = $statusLabelMap[$statusKey] ?? ($rawStatus !== '' ? $rawStatus : 'Placed');
                $statusClass = $statusClassMap[$statusKey] ?? 'bg-label-secondary';
                $productTitle = $item->product && $item->product->product_title ? $item->product->product_title : 'N/A';
                $issueReason = trim((string) ($item->have_an_Issue ?? ''));
                $isIssueReported = ($statusKey === 'issue reported');
              @endphp
              <tr>
                <td>{{$key+1}}</td>
                <td>{{ $productTitle }}</td>
                <td>{{ $item->product && $item->product->sku ? $item->product->sku : 'N/A' }}</td>
                <td>{{ $item->varient_id && $item->variants && $item->variants->color && $item->variants->color->title ? $item->variants->color->title : 'N/A' }}</td>
                <td>{{ $item->varient_id && $item->variants && $item->variants->size && $item->variants->size->size ? $item->variants->size->size : 'N/A' }}</td>                
                <td>{{ $item->amount }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ $item->amount }}</td>
                <td>
                  <div class="d-inline-flex align-items-center gap-1">
                    <button type="button"
                      class="btn btn-sm {{ $statusClass }} change-order-product-status-btn"
                      data-order-product-id="{{ $item->id }}"
                      data-product-title="{{ $productTitle }}"
                      data-status="{{ $statusLabel }}">
                      {{ $statusLabel }}
                    </button>
                    @if ($isIssueReported && $issueReason !== '')
                      <span
                        class="text-warning cursor-pointer"
                        data-bs-toggle="tooltip"
                        data-bs-placement="top"
                        data-bs-title="{{ $issueReason }}"
                        title="{{ $issueReason }}"
                        role="button"
                        aria-label="Issue reason">
                        <i class="bx bx-help-circle bx-sm"></i>
                      </span>
                    @endif
                  </div>
                </td>
              </tr>
              @endif
              @endforeach
              @endif
            </tbody>
          </table>
          <div class="d-flex justify-content-end align-items-center m-3 mb-2 p-1">
            <div class="order-calculations">
              <div class="d-flex justify-content-between mb-2">
                <span class="w-px-100">Subtotal:</span>
                <span class="text-heading">₹{{$Order->subtotal}}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <span class="w-px-100">Discount:</span>
                <span class="text-heading mb-0">₹{{$Order->discount}}</span>
              </div>
              <div class="d-flex justify-content-between mb-2">
                <span class="w-px-100">Shipping:</span>
                <span class="text-heading">₹0</span>
              </div>
              <div class="d-flex justify-content-between">
                <h6 class="w-px-100 mb-0">Total:</h6>
                <h6 class="mb-0">₹{{$Order->total_amount}}</h6>
              </div>
            </div>
          </div>
        </div>
      </div>
     <!-- <div class="card mb-4">
        <div class="card-header">
          <h5 class="card-title m-0">Shipping activity</h5>
        </div>
        <div class="card-body">
          <ul class="timeline pb-0 mb-0">
            <li class="timeline-item timeline-item-transparent border-primary">
              <span class="timeline-point-wrapper"><span class="timeline-point timeline-point-primary"></span></span>
              <div class="timeline-event">
                <div class="timeline-header">
                  <h6 class="mb-0">Order was placed (Order ID: {{$Order->order_number}})</h6>
                  <span class="text-muted">{{date('F j, Y H:i:s A',strtotime($Order->created_at))}}</span>
                </div>
                <p class="mt-2">Your order has been placed successfully</p>
              </div>
            </li>
            <li class="timeline-item timeline-item-transparent border-primary">
              <span class="timeline-point-wrapper"><span class="timeline-point timeline-point-primary"></span></span>
              <div class="timeline-event">
                <div class="timeline-header">
                  <h6 class="mb-0">Pick-up</h6>
                  <span class="text-muted"></span>
                </div>
                <p class="mt-2">Pick-up scheduled with courier</p>
              </div>
            </li>
            <li class="timeline-item timeline-item-transparent border-primary">
              <span class="timeline-point-wrapper"><span class="timeline-point timeline-point-primary"></span></span>
              <div class="timeline-event">
                <div class="timeline-header">
                  <h6 class="mb-0">Dispatched</h6>
                  <span class="text-muted"></span>
                </div>
                <p class="mt-2">Item has been picked up by courier</p>
              </div>
            </li>
            <li class="timeline-item timeline-item-transparent border-primary">
              <span class="timeline-point-wrapper"><span class="timeline-point timeline-point-primary"></span></span>
              <div class="timeline-event">
                <div class="timeline-header">
                  <h6 class="mb-0">Package arrived</h6>
                  <span class="text-muted"></span>
                </div>
                <p class="mt-2">Package arrived at an Amazon facility, NY</p>
              </div>
            </li>
            <li class="timeline-item timeline-item-transparent border-left-dashed">
              <span class="timeline-point-wrapper"><span class="timeline-point timeline-point-primary"></span></span>
              <div class="timeline-event">
                <div class="timeline-header">
                  <h6 class="mb-0">Dispatched for delivery</h6>
                  <span class="text-muted"></span>
                </div>
                <p class="mt-2">Package has left an Amazon facility, NY</p>
              </div>
            </li>
            <li class="timeline-item timeline-item-transparent border-transparent pb-0">
              <span class="timeline-point-wrapper"><span class="timeline-point timeline-point-secondary"></span></span>
              <div class="timeline-event pb-0">
                <div class="timeline-header">
                  <h6 class="mb-0">Delivery</h6>
                </div>
                <p class="mt-2 mb-0">Package will be delivered by tomorrow</p>
              </div>
            </li>
          </ul>
        </div>
      </div>-->
    </div>
    <div class="col-12 col-lg-4">
      <div class="card mb-4">
        <div class="card-header">
          <h6 class="card-title m-0">Customer details</h6>
        </div>
        <div class="card-body">
          <div class="d-flex justify-content-start align-items-center mb-4">
            <div class="avatar me-2">
              <img src="{{URL::to('public/assets/admin/img/avatars/1.png')}}" alt="Avatar" class="rounded-circle">
            </div>
            <div class="d-flex flex-column">
              <a href="app-user-view-account.html" class="text-body text-nowrap">
                <h6 class="mb-0">@if(!empty($Order->user_id) && $Order->user) {{$Order->user->name}} @if($Order->user->is_guest)<span class="badge bg-label-secondary ms-1">Guest</span>@endif @endif</h6>
              </a>
              <small class="text-muted">Customer ID: #@if(!empty($Order->user_id) && $Order->user) {{$Order->user->id}} @endif</small>
            </div>
          </div>
          <!--    <div class="d-flex justify-content-start align-items-center mb-4">
            <span class="avatar rounded-circle bg-label-success me-2 d-flex align-items-center justify-content-center"><i class="bx bx-cart-alt bx-sm lh-sm"></i></span>
            <h6 class="text-body text-nowrap mb-0">12 Orders</h6> 
          </div> -->
          <div class="d-flex justify-content-between">
            <h6>Contact info</h6>
            <!-- <h6><a href=" javascript:void(0)" data-bs-toggle="modal" data-bs-target="#editUser">Edit</a></h6> -->
          </div>
          <p class=" mb-1">Email: @if(!empty($Order->user_id) && $Order->user){{$Order->user->contact_email}} @endif</p>
          <p class=" mb-0">Mobile: @if(!empty($Order->user_id) && $Order->user) {{$Order->user->phone_no}} @endif</p>
        </div>
      </div>

      <div class="card mb-4">
        @if($Order->useraddress)
        <div class="card-header d-flex justify-content-between">
          <h6 class="card-title m-0">Shipping address</h6>
          <!-- <h6 class="m-0"><a href=" javascript:void(0)" data-bs-toggle="modal" data-bs-target="#addNewAddress">Edit</a></h6> -->
        </div>
        <div class="card-body">
          <p class="mb-0">
            {{$Order->useraddress->first_name}}{{$Order->useraddress->last_name}}<br>{{$Order->useraddress->address}}
            <br>{{$Order->useraddress->city}},{{$Order->useraddress->state}} <br>{{$Order->useraddress->zip_code}}
          </p>
        </div>
        @endif

        <!-- </div>
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between">
          <h6 class="card-title m-0">Billing address</h6>
          <h6 class="m-0"><a href=" javascript:void(0)" data-bs-toggle="modal" data-bs-target="#addNewAddress">Edit</a></h6>
        </div>
        <div class="card-body">
          <p class="mb-4">45 Roker Terrace <br>Latheronwheel <br>KW5 8NW,London <br>UK</p>
          <h6 class="mb-0 pb-2">Mastercard</h6>
          <p class="mb-0">Card Number: ******4291</p>
        </div>
  
      </div> -->
      </div>

      <div class="card mb-4">
        @if($Order->is_gift)
        <div class="card-header d-flex justify-content-between">
          <h6 class="card-title m-0">This is a gift item</h6>
          <!-- <h6 class="m-0"><a href=" javascript:void(0)" data-bs-toggle="modal" data-bs-target="#addNewAddress">Edit</a></h6> -->
        </div>
        <div class="card-body">
          <p class="mb-0">
            <p class=" mb-1">Recipient's Name: @if(!empty($Order->giftorder) && $Order->giftorder->recipients_name){{$Order->giftorder->recipients_name}} @endif</p>
          <p class=" mb-0">Message: @if(!empty($Order->giftorder) && $Order->giftorder->message){{$Order->giftorder->message}} @endif</p>
          <p class=" mb-0">Sender's Name: @if(!empty($Order->giftorder) && $Order->giftorder->name){{$Order->giftorder->name}} @endif</p>
          </p>
        </div>
        @endif
      </div>

    </div>

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUser" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-simple modal-edit-user">
        <div class="modal-content p-3 p-md-5">
          <div class="modal-body">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="text-center mb-4">
              <h3>Edit User Information</h3>
              <p>Updating user details will receive a privacy audit.</p>
            </div>
            <form id="editUserForm" class="row g-3" onsubmit="return false">
              <div class="col-12 col-md-6">
                <label class="form-label" for="modalEditUserFirstName">First Name</label>
                <input type="text" id="modalEditUserFirstName" name="modalEditUserFirstName" class="form-control"
                  placeholder="John" />
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label" for="modalEditUserLastName">Last Name</label>
                <input type="text" id="modalEditUserLastName" name="modalEditUserLastName" class="form-control"
                  placeholder="Doe" />
              </div>
              <div class="col-12">
                <label class="form-label" for="modalEditUserName">Username</label>
                <input type="text" id="modalEditUserName" name="modalEditUserName" class="form-control"
                  placeholder="john.doe.007" />
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label" for="modalEditUserEmail">Email</label>
                <input type="text" id="modalEditUserEmail" name="modalEditUserEmail" class="form-control"
                  placeholder="example@domain.com" />
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label" for="modalEditUserStatus">Status</label>
                <select id="modalEditUserStatus" name="modalEditUserStatus" class="form-select"
                  aria-label="Default select example">
                  <option selected>Status</option>
                  <option value="1">Active</option>
                  <option value="2">Inactive</option>
                  <option value="3">Suspended</option>
                </select>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label" for="modalEditTaxID">Tax ID</label>
                <input type="text" id="modalEditTaxID" name="modalEditTaxID" class="form-control modal-edit-tax-id"
                  placeholder="123 456 7890" />
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label" for="modalEditUserPhone">Phone Number</label>
                <div class="input-group input-group-merge">
                  <span class="input-group-text">+1</span>
                  <input type="text" id="modalEditUserPhone" name="modalEditUserPhone"
                    class="form-control phone-number-mask" placeholder="202 555 0111" />
                </div>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label" for="modalEditUserLanguage">Language</label>
                <select id="modalEditUserLanguage" name="modalEditUserLanguage" class="select2 form-select" multiple>
                  <option value="">Select</option>
                  <option value="english" selected>English</option>
                  <option value="spanish">Spanish</option>
                  <option value="french">French</option>
                  <option value="german">German</option>
                  <option value="dutch">Dutch</option>
                  <option value="hebrew">Hebrew</option>
                  <option value="sanskrit">Sanskrit</option>
                  <option value="hindi">Hindi</option>
                </select>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label" for="modalEditUserCountry">Country</label>
                <select id="modalEditUserCountry" name="modalEditUserCountry" class="select2 form-select"
                  data-allow-clear="true">
                  <option value="">Select</option>
                  <option value="Australia">Australia</option>
                  <option value="Bangladesh">Bangladesh</option>
                  <option value="Belarus">Belarus</option>
                  <option value="Brazil">Brazil</option>
                  <option value="Canada">Canada</option>
                  <option value="China">China</option>
                  <option value="France">France</option>
                  <option value="Germany">Germany</option>
                  <option value="India">India</option>
                  <option value="Indonesia">Indonesia</option>
                  <option value="Israel">Israel</option>
                  <option value="Italy">Italy</option>
                  <option value="Japan">Japan</option>
                  <option value="Korea">Korea, Republic of</option>
                  <option value="Mexico">Mexico</option>
                  <option value="Philippines">Philippines</option>
                  <option value="Russia">Russian Federation</option>
                  <option value="South Africa">South Africa</option>
                  <option value="Thailand">Thailand</option>
                  <option value="Turkey">Turkey</option>
                  <option value="Ukraine">Ukraine</option>
                  <option value="United Arab Emirates">United Arab Emirates</option>
                  <option value="United Kingdom">United Kingdom</option>
                  <option value="United States">United States</option>
                </select>
              </div>
              <div class="col-12">
                <label class="switch">
                  <input type="checkbox" class="switch-input">
                  <span class="switch-toggle-slider">
                    <span class="switch-on"></span>
                    <span class="switch-off"></span>
                  </span>
                  <span class="switch-label">Use as a billing address?</span>
                </label>
              </div>
              <div class="col-12 text-center">
                <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
                <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal"
                  aria-label="Close">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <!--/ Edit User Modal -->

    <!-- Add New Address Modal -->
    <div class="modal fade" id="addNewAddress" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-lg modal-simple modal-add-new-address">
        <div class="modal-content p-3 p-md-5">
          <div class="modal-body">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            <div class="text-center mb-4">
              <h3 class="address-title">Add New Address</h3>
              <p class="address-subtitle">Add new address for express delivery</p>
            </div>
            <form id="addNewAddressForm" class="row g-3" onsubmit="return false">

              <div class="col-12">
                <div class="row">
                  <div class="col-md mb-md-0 mb-3">
                    <div class="form-check custom-option custom-option-icon">
                      <label class="form-check-label custom-option-content" for="customRadioHome">
                        <span class="custom-option-body">
                          <i class="bx bx-home"></i>
                          <span class="custom-option-title">Home</span>
                          <small> Delivery time (9am – 9pm) </small>
                        </span>
                        <input name="customRadioIcon" class="form-check-input" type="radio" value=""
                          id="customRadioHome" checked />
                      </label>
                    </div>
                  </div>
                  <div class="col-md mb-md-0 mb-3">
                    <div class="form-check custom-option custom-option-icon">
                      <label class="form-check-label custom-option-content" for="customRadioOffice">
                        <span class="custom-option-body">
                          <i class='bx bx-briefcase'></i>
                          <span class="custom-option-title"> Office </span>
                          <small> Delivery time (9am – 5pm) </small>
                        </span>
                        <input name="customRadioIcon" class="form-check-input" type="radio" value=""
                          id="customRadioOffice" />
                      </label>
                    </div>
                  </div>
                </div>
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label" for="modalAddressFirstName">First Name</label>
                <input type="text" id="modalAddressFirstName" name="modalAddressFirstName" class="form-control"
                  placeholder="John" />
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label" for="modalAddressLastName">Last Name</label>
                <input type="text" id="modalAddressLastName" name="modalAddressLastName" class="form-control"
                  placeholder="Doe" />
              </div>
              <div class="col-12">
                <label class="form-label" for="modalAddressCountry">Country</label>
                <select id="modalAddressCountry" name="modalAddressCountry" class="select2 form-select"
                  data-allow-clear="true">
                  <option value="">Select</option>
                  <option value="Australia">Australia</option>
                  <option value="Bangladesh">Bangladesh</option>
                  <option value="Belarus">Belarus</option>
                  <option value="Brazil">Brazil</option>
                  <option value="Canada">Canada</option>
                  <option value="China">China</option>
                  <option value="France">France</option>
                  <option value="Germany">Germany</option>
                  <option value="India">India</option>
                  <option value="Indonesia">Indonesia</option>
                  <option value="Israel">Israel</option>
                  <option value="Italy">Italy</option>
                  <option value="Japan">Japan</option>
                  <option value="Korea">Korea, Republic of</option>
                  <option value="Mexico">Mexico</option>
                  <option value="Philippines">Philippines</option>
                  <option value="Russia">Russian Federation</option>
                  <option value="South Africa">South Africa</option>
                  <option value="Thailand">Thailand</option>
                  <option value="Turkey">Turkey</option>
                  <option value="Ukraine">Ukraine</option>
                  <option value="United Arab Emirates">United Arab Emirates</option>
                  <option value="United Kingdom">United Kingdom</option>
                  <option value="United States">United States</option>
                </select>
              </div>
              <div class="col-12 ">
                <label class="form-label" for="modalAddressAddress1">Address Line 1</label>
                <input type="text" id="modalAddressAddress1" name="modalAddressAddress1" class="form-control"
                  placeholder="12, Business Park" />
              </div>
              <div class="col-12">
                <label class="form-label" for="modalAddressAddress2">Address Line 2</label>
                <input type="text" id="modalAddressAddress2" name="modalAddressAddress2" class="form-control"
                  placeholder="Mall Road" />
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label" for="modalAddressLandmark">Landmark</label>
                <input type="text" id="modalAddressLandmark" name="modalAddressLandmark" class="form-control"
                  placeholder="Nr. Hard Rock Cafe" />
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label" for="modalAddressCity">City</label>
                <input type="text" id="modalAddressCity" name="modalAddressCity" class="form-control"
                  placeholder="Los Angeles" />
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label" for="modalAddressLandmark">State</label>
                <input type="text" id="modalAddressState" name="modalAddressState" class="form-control"
                  placeholder="California" />
              </div>
              <div class="col-12 col-md-6">
                <label class="form-label" for="modalAddressZipCode">Zip Code</label>
                <input type="text" id="modalAddressZipCode" name="modalAddressZipCode" class="form-control"
                  placeholder="99950" />
              </div>
              <div class="col-12">
                <label class="switch">
                  <input type="checkbox" class="switch-input">
                  <span class="switch-toggle-slider">
                    <span class="switch-on"></span>
                    <span class="switch-off"></span>
                  </span>
                  <span class="switch-label">Use as a billing address?</span>
                </label>
              </div>
              <div class="col-12 text-center">
                <button type="submit" class="btn btn-primary me-sm-3 me-1">Submit</button>
                <button type="reset" class="btn btn-label-secondary" data-bs-dismiss="modal"
                  aria-label="Close">Cancel</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <!--/ Add New Address Modal -->

    <div class="modal fade" id="orderProductStatusModal" tabindex="-1" aria-labelledby="orderProductStatusModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
          <form action="{{ URL::to('admin/order/change_product_status') }}" method="POST" id="orderProductStatusForm">
            @csrf
            <input type="hidden" name="order_product_id" id="status_order_product_id" value="">
            <input type="hidden" name="order_id" value="{{ $Order->id }}">
            <div class="modal-header">
              <h5 class="modal-title" id="orderProductStatusModalLabel">Change Product Status</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <p class="mb-3">Product: <strong id="status_product_title"></strong></p>
              <label class="form-label" for="order_product_status">Select Status</label>
              <select class="form-select" name="status" id="order_product_status" required>
                <option value="">Select Status</option>
                <option value="Placed">Placed</option>
                <option value="Issue Reported">Issue Reported</option>
                <option value="Resolved">Resolved</option>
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

  </div>

  @endsection

@section('js')
<script>
  (function () {
    var modalEl = document.getElementById('orderProductStatusModal');
    if (!modalEl) return;

    var statusMap = {
      'placed': 'Placed',
      'issue reported': 'Issue Reported',
      'resolved': 'Resolved',
      'cancelled': 'Cancelled',
      'canceled': 'Cancelled'
    };

    function normalizeStatus(status) {
      if (!status) return 'Placed';
      var key = String(status).trim().toLowerCase();
      return statusMap[key] || 'Placed';
    }

    function openProductStatusModal(trigger) {
      document.getElementById('status_order_product_id').value = trigger.getAttribute('data-order-product-id') || '';
      document.getElementById('status_product_title').innerText = trigger.getAttribute('data-product-title') || '';
      document.getElementById('order_product_status').value = normalizeStatus(trigger.getAttribute('data-status'));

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
      var trigger = event.target.closest('.change-order-product-status-btn');
      if (!trigger) return;
      event.preventDefault();
      openProductStatusModal(trigger);
    });

    if (window.bootstrap && bootstrap.Tooltip) {
      document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
        bootstrap.Tooltip.getOrCreateInstance(el);
      });
    } else if (window.jQuery && $.fn.tooltip) {
      $('[data-bs-toggle="tooltip"]').tooltip();
    }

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