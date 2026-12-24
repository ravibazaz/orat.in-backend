<form class="pt-0" id="StyleForm">
    @csrf
    <input type="hidden" name="edit_id" id="edit_id" value="{{isset($form_id)?$form_id:''}}">
    <!-- Title -->
    <div class="mb-3">
        <label class="form-label" for="ecommerce-Style-title">Style Name</label>
        <input type="text" value="{{isset($form_id)?$editData->title:''}}"  class="form-control" id="ecommerce-Style-title"
            placeholder="Enter Style name" name="title" aria-label="Style title">
            <div id="ecommerce-Style-title-error" style="color: red;"></div>
        </div>

    <!-- Image -->
    <div class="mb-3">
        <label class="form-label" for="document">Icon</label>
        <input class="form-control" type="file"  id="document" name="document">
        @if (isset($form_id))
        {{--<img src="{{$editData->icon}}" alt="icon" style="width: 100px;">--}}
        <img src="{{media_url('upload/style/'.$editData->icon)}}" alt="Style" style="width: 100px;">
        @endif
        <div><small>Top Subbanner image size should be 100 X 100px</small></div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="thumbnail">Thumbnail</label>
        <input class="form-control" type="file"  id="thumbnail" name="thumbnail">
        @if (isset($form_id))
        {{--<img src="{{$editData->thumbnail}}" alt="banner" style="width: 100px;">--}}
        <img src="{{media_url('upload/style/'.$editData->thumbnail)}}" alt="Style" style="width: 100px;">
        @endif
        <div><small>Top Subbanner image size should be 450 X 600px</small></div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="cover">Cover</label>
        <input class="form-control" type="file"  id="cover" name="cover">
        @if (isset($form_id))
        <img src="{{media_url('upload/style/'.$editData->cover)}}" alt="Style" style="width: 100px;">
        @endif
        <div><small>Top Subbanner image size should be 1290 X 600px</small></div>
    </div>


    <!-- Status -->
    <div class="mb-4 ecommerce-select2-dropdown">
        <label class="form-label">Select status</label>
        <select name="status" id="ecommerce-status" class="select2 form-select"
            data-placeholder="Select status">
            {{--<option value="">Select status</option> --}}
            <option value="publish" @if(isset($form_id)) @if($editData->status == 'publish') selected @endif @endif>Publish</option>
            <option value="inactive" @if(isset($form_id)) @if($editData->status == 'inactive') selected @endif @endif>Inactive</option>
        </select>
    </div>
     <!-- campaign -->
    <div class="mb-4 ecommerce-select2-dropdown">
        <label class="form-label">Select Campaign</label>
        <select name="campaign" id="ecommerce-campaign" class="select2 form-select"
            data-placeholder="Select Campaign">
            <option value="">Select Campaign</option>
            @foreach($campaign as $cm)
            <option value="{{$cm->id}}"  @if(isset($form_id)) @if($editData->campaign_id == $cm->id) selected @endif @endif>{{$cm->campaign_title}}</option>
            @endforeach
        </select>
    </div>
    <!-- Submit and reset -->
    <div class="mb-3">
        <button type="button" onclick="submit_form()" class="btn btn-primary me-sm-3 me-1 data-submit">Add</button>
        <button type="reset" class="btn bg-label-danger"
            data-bs-dismiss="offcanvas">Discard</button>
    </div>
</form>

