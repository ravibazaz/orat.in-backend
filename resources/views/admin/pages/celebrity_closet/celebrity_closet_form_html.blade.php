<form action="{{ URL::to('admin/celebrity-closet/add_celebrity_closet') }}" class="pt-0" id="celebrityClosetForm" enctype="multipart/form-data" method="POST">
    @csrf
    <input type="hidden" name="celebrity_closet_id" id="celebrity_closet_id" value="{{ isset($form_id) ? $form_id : '' }}">
    <div class="mb-3">
        <label class="form-label" for="document">Image</label>
        <input class="form-control" type="file" accept="image/png, image/gif, image/jpeg" id="document" name="document" @if (empty($form_id)) required @endif>
        <div class="error" id="fileError"></div>

        @if (isset($form_id))
            <input type="hidden" name="pre_document" id="pre_document" value="{{ isset($CelebrityCloset->banner_image) ? $CelebrityCloset->banner_image : '' }}">
            <img src="{{ media_url('upload/celebrity_closet/' . $CelebrityCloset->banner_image) }}" alt="celebrity closet" style="width: 100px;">
        @endif
        <div class="mt-2">
            <small>Image size should be 1290 X 600px</small>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="title">Title</label>
        <input class="form-control" type="text" id="title" name="title" value="{{ isset($CelebrityCloset->title) ? $CelebrityCloset->title : '' }}">
    </div>
    <div class="mb-3">
        <label class="form-label" for="first_content">First Content</label>
        <textarea class="form-control" id="first_content" name="first_content" rows="3" maxlength="255">{{ isset($CelebrityCloset->first_content) ? $CelebrityCloset->first_content : '' }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label" for="second_content">Second Content</label>
        <textarea class="form-control" id="second_content" name="second_content" rows="3" maxlength="255">{{ isset($CelebrityCloset->second_content) ? $CelebrityCloset->second_content : '' }}</textarea>
    </div>
    <div class="mb-3">
        <label class="form-label" for="url">Url</label>
        <input class="form-control" type="text" id="url" name="url" value="{{ isset($CelebrityCloset->url) ? $CelebrityCloset->url : '' }}">
    </div>
    <div class="mb-3">
        <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit">{{ isset($form_id) ? 'Update' : 'Add' }}</button>
        <button type="reset" class="btn bg-label-danger" data-bs-dismiss="offcanvas">Discard</button>
    </div>
</form>
