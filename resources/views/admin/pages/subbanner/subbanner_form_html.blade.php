<form class="pt-0" id="subbannerForm" enctype="multipart/form-data" method="POST">
    @csrf
    <input type="hidden" name="banner_id" id="banner_id" value="{{isset($form_id)?$form_id:''}}">
    <div class="mb-3">
        <label class="form-label" for="document">Sub Banner</label>
        <input class="form-control" type="file" accept="image/png, image/gif, image/jpeg" id="document" name="document">
        <div class="error" id="fileError"></div>
        @if (isset($form_id))
        {{--<img src="{{$Banner->banner_image}}" alt="banner" style="width: 100px;">--}}
        <input type="hidden" name="pre_document" id="pre_document" value="{{isset($SubBanner->img_file)?$SubBanner->img_file:''}}">
        <img src="{{media_url('upload/subbanner/'.$SubBanner->img_file)}}" alt="banner" style="width: 100px;">
        @endif
        <div><small>Top Subbanner image size should be 1700 X 430px</small></div>
    </div>
     <div class="mb-3">
            <label class="form-label " for="form-repeater-1-2">Position</label>
            <select id="position" name="position"
                class="select2 form-select" data-placeholder="Position" >
                <option value="">Plese Select</option>
                <option value="top" {{($SubBanner->position=='top' ? 'selected' : '')}}>Top</option>
                <option value="bottom" {{($SubBanner->position=='bottom' ? 'selected' : '')}}>Bottom</option>
            </select>
    </div>
    <div class="mb-3">
        <label class="form-label" for="document">Url</label>
        <input class="form-control" type="text"  id="url" name="url" value="{{isset($SubBanner->url)?$SubBanner->url:''}}">
    </div>
    <div class="mb-3">
        <button type="button" onclick="submit_form()" class="btn btn-primary me-sm-3 me-1 data-submit">Add</button>
        <button type="reset" class="btn bg-label-danger close"
            data-bs-dismiss="offcanvas">Discard</button>
    </div>
</form>
