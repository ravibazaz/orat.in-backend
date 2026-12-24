<form action="{{ URL::to('admin/events/add_event') }}" class="pt-0" id="eventForm" enctype="multipart/form-data" method="POST">
    @csrf
    <input type="hidden" name="event_id" id="event_id" value="{{ isset($form_id) ? $form_id : '' }}">
    <div class="mb-3">
        <label class="form-label" for="document">Event Image</label>
        <input class="form-control" type="file" accept="image/png, image/gif, image/jpeg" id="document" name="document" @if (empty($form_id)) required @endif>
        <div class="error" id="fileError"></div>
        <div id="ecommerce-event-error" style="color: red;"></div>

        @if (isset($form_id))
            <input type="hidden" name="pre_document" id="pre_document" value="{{ isset($Event->banner_image) ? $Event->banner_image : '' }}">
            <img src="{{ media_url('upload/events/' . $Event->banner_image) }}" alt="event" style="width: 100px;">
        @endif
        <div class="mt-2">
            <small>Image size should be 1290 X 600px</small>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="title">Title</label>
        <input class="form-control" type="text" id="title" name="title" value="{{ isset($Event->title) ? $Event->title : '' }}">
    </div>
    <div class="mb-3">
        <label class="form-label" for="event_date">Event Date</label>
        <input class="form-control" type="date" id="event_date" name="event_date"
            value="{{ isset($Event->event_date) ? \Carbon\Carbon::parse($Event->event_date)->format('Y-m-d') : '' }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label" for="url">Url</label>
        <input class="form-control" type="text" id="url" name="url" value="{{ isset($Event->url) ? $Event->url : '' }}">
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit">{{ isset($form_id) ? 'Update' : 'Add' }}</button>
        <button type="reset" class="btn bg-label-danger" data-bs-dismiss="offcanvas">Discard</button>
    </div>
</form>
