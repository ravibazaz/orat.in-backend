<form action="{{ URL::to('admin/product/book_appointment_image/add_or_update') }}" class="pt-0" id="bookAppointmentImageForm" enctype="multipart/form-data" method="POST">
    @csrf
    <input type="hidden" name="form_id" id="form_id" value="{{ isset($bookAppointmentImage) ? $bookAppointmentImage->id : '' }}">
    
    <div class="mb-3">
        <label class="form-label" for="document">Book Appointment Image</label>
        <input class="form-control" type="file" accept="image/png, image/gif, image/jpeg, image/jpg" id="document" name="document" @if (!isset($bookAppointmentImage) || empty($bookAppointmentImage->image_name)) required @endif>
        <div id="ecommerce-book-appointment-image-error" style="color: red;"></div>

        @if (isset($bookAppointmentImage) && !empty($bookAppointmentImage->image_name))
            <input type="hidden" name="pre_document" id="pre_document" value="{{ $bookAppointmentImage->image_name }}">
            <div class="mt-3">
                <img src="{{ media_url('upload/book_appointment/' . $bookAppointmentImage->image_name) }}" 
                     alt="Book Appointment Image" 
                     style="width: 200px; height: auto; border: 1px solid #ddd; padding: 5px; border-radius: 5px;">
            </div>
        @endif
        <div class="mt-2">
            <small>Upload a single image for Book Appointment page. Supported formats: JPG, PNG, GIF. Max size: 2MB</small>
        </div>
    </div>

    <div class="mb-3">
        <button type="button" onclick="submit_form()" class="btn btn-primary me-sm-3 me-1 data-submit">
            {{ isset($bookAppointmentImage) && !empty($bookAppointmentImage->image_name) ? 'Update' : 'Add' }}
        </button>
        <button type="reset" class="btn bg-label-danger" data-bs-dismiss="offcanvas">Discard</button>
    </div>
</form>

