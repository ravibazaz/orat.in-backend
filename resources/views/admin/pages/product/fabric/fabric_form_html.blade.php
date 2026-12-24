<form class="pt-0" id="fabricForm">
    @csrf
    <input type="hidden" name="edit_id" id="edit_id" value="{{isset($form_id)?$form_id:''}}">
    <!-- Title -->
    <div class="mb-3">
        <label class="form-label" for="ecommerce-fabric-title">Fabric Name</label>
        <input type="text" value="{{isset($form_id)?$editData->title:''}}"  class="form-control" id="ecommerce-fabric-title"
            placeholder="Enter Fabric Name" name="title" aria-label="fabric title">
            <div id="ecommerce-fabric-title-error" style="color: red;"></div>
        </div>

    <!-- Image -->
    <div class="mb-3">
        <label class="form-label" for="document">Icon</label>
        <input class="form-control" type="file"  id="document" name="document">
        @if (isset($form_id))
        {{--<img src="{{$editData->icon}}" alt="icon" style="width: 100px;">--}}
        <img src="{{media_url('upload/fabric/'.$editData->icon)}}" alt="fabric" style="width: 100px;">
        @endif
    </div>
    <div class="mb-3">
        <label class="form-label" for="thumbnail">Thumbnail</label>
        <input class="form-control" type="file"  id="thumbnail" name="thumbnail">
        @if (isset($form_id))
        {{--<img src="{{$editData->thumbnail}}" alt="banner" style="width: 100px;">--}}
        <img src="{{media_url('upload/fabric/'.$editData->thumbnail)}}" alt="fabric" style="width: 100px;">
        @endif
    </div>
    <div class="mb-3">
        <label class="form-label" for="cover">Cover</label>
        <input class="form-control" type="file"  id="cover" name="cover">
        @if (isset($form_id))
        <img src="{{media_url('upload/fabric/'.$editData->cover)}}" alt="fabric" style="width: 100px;">
        @endif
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
        <button type="reset" class="btn bg-label-danger close"
            data-bs-dismiss="offcanvas">Discard</button>
    </div>
</form>

