<form class="pt-0" id="categoryForm">
    @csrf
    <input type="hidden" name="edit_id" id="edit_id" value="{{isset($form_id)?$form_id:''}}">
    <!-- Title -->
    <div class="mb-3">
        <label class="form-label" for="ecommerce-size-title">Title</label>
        <input type="text" value="{{isset($form_id)?$editData->title:''}}"  class="form-control" id="ecommerce-size-title"
            placeholder="Enter title" name="title" aria-label="size title">
            <div id="ecommerce-occasion-title-error" style="color: red;"></div>
        </div>

    <!-- Image -->
    <div class="mb-3">
        <label class="form-label" for="document">Thumbnail</label>
        <input class="form-control" type="file"  id="document" name="document">
        @if (isset($form_id))
        <img src="{{media_url('upload/occasion/'.$editData->thumbnail)}}" alt="occasion" style="width: 100px;">

        @endif
        <div class="mt-2">
            <small>For  SHOP BY OCCASION : <br> Image size should be 320 X 450px</small>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="occasion_cover">Cover</label>
        <input class="form-control" type="file"  id="occasion_cover" name="occasion_cover">
        @if (isset($form_id))
        <img src="{{media_url('upload/occasion/'.$editData->cover)}}" alt="occasion" style="width: 100px;">
        @endif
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

    <!-- Status -->
    <div class="mb-4 ecommerce-select2-dropdown">
        <label class="form-label">Select status</label>
        <select name="status" id="ecommerce-status" class="select2 form-select"
            data-placeholder="Select status">
            {{--<option value="">Select status</option>--}}
            <option value="publish" @if(isset($form_id)) @if($editData->status == 'publish') selected @endif @endif>Publish</option>
            <option value="inactive" @if(isset($form_id)) @if($editData->status == 'inactive') selected @endif @endif>Inactive</option>
        </select>
    </div>
    <div class="mb-4 ecommerce-select2-dropdown">
        <label class="form-label">Select Home Page Position</label>
        <select name="home_positions" id="ecommerce-home-positions" class="select2 form-select"
            data-placeholder="Select Home Page Position">
            <option value="">Select Home Page Position</option>
            <option value="shop_byocc" @if(isset($form_id)) @if($editData->home_positions == 'shop_byocc') selected @endif @endif> SHOP BY OCCASION </option>
            <option value="eid_picks" @if(isset($form_id)) @if($editData->home_positions == 'eid_picks') selected @endif @endif>EID PICKS PRODUCTS</option>
            
        </select>
    </div>
    <!-- Submit and reset -->
    <div class="mb-3">
        <button type="button" onclick="submit_form()" class="btn btn-primary me-sm-3 me-1 data-submit">Add</button>
        <button type="reset" class="btn bg-label-danger"
            data-bs-dismiss="offcanvas">Discard</button>
    </div>
</form>