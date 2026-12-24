<form class="pt-0" id="categoryForm">
    @csrf
    <input type="hidden" name="edit_id" id="edit_id" value="{{isset($form_id)?$form_id:''}}">
    <!-- Title -->
    <div class="mb-3">
        <label class="form-label" for="ecommerce-category-title">Category Name</label>
        <input type="text" value="{{isset($form_id)?$editData->title:''}}"  class="form-control" id="ecommerce-category-title"
            placeholder="Enter category name" name="title" aria-label="category title">
            <div id="ecommerce-category-title-error" style="color: red;"></div>
        </div>

    <!-- Image -->
    <div class="mb-3">
        <label class="form-label" for="document">Icon</label>
        <input class="form-control" type="file"  id="document" name="document">
        @if (isset($form_id))
        {{--<img src="{{$editData->icon}}" alt="icon" style="width: 100px;">--}}
        <img src="{{media_url('upload/category/'.$editData->icon)}}" alt="category" style="width: 100px;">
        @endif
        <div class="mt-2">
            <small>Image size should be 100 X 100px</small>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="thumbnail">Thumbnail</label>
        <input class="form-control" type="file"  id="thumbnail" name="thumbnail">
        @if (isset($form_id))
        {{--<img src="{{$editData->thumbnail}}" alt="banner" style="width: 100px;">--}}
        <img src="{{media_url('upload/category/'.$editData->thumbnail)}}" alt="category" style="width: 100px;">
        @endif
        <div class="mt-2">
            <small>Image size should be 450 X 600px</small>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="cover">Cover</label>
        <input class="form-control" type="file"  id="cover" name="cover">
        @if (isset($form_id))
        <img src="{{media_url('upload/category/'.$editData->cover)}}" alt="category" style="width: 100px;">
        @endif
        <div class="mt-2">
            <small>Image size should be 1290 X 600px</small>
        </div>
    </div>
    <div class="mb-4 ecommerce-select2-dropdown">
        <label class="form-label">Show Home</label>
        <select name="show_home" id="ecommerce-status" class="select2 form-select"
                data-placeholder="Select status">
            <option value="1" @if(isset($form_id)) @if($editData->show_home == '1') selected @endif @endif>Yes</option>
            <option value="0" @if(isset($form_id)) @if($editData->show_home != '0') selected @endif @endif>No</option>
        </select>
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
     <!-- Status -->
    <div class="mb-4 ecommerce-select2-dropdown">
        <label class="form-label">Select Home Page Position</label>
        <select name="home_positions" id="ecommerce-home-positions" class="select2 form-select"
            data-placeholder="Select Home Page Position">
            <option value="">Select Home Page Position</option>
            <option value="last_chance" @if(isset($form_id)) @if($editData->home_positions == 'last_chance') selected @endif @endif>LAST CHANCE TO BUY </option>
            <option value="cmust_have" @if(isset($form_id)) @if($editData->home_positions == 'cmust_have') selected @endif @endif>CELEBRATORY MUST-HAVES</option>
        </select>
    </div>
     <!-- Status -->
    <div class="mb-4 ecommerce-select2-dropdown">
        <label class="form-label">Select Home CELEBRATORY MUST-HAVES Position</label>
        <select name="image_positions" id="ecommerce-image-positions" class="select2 form-select"
            data-placeholder="Select Home Image Position">
            <option value="">Select status</option>
            @for($i=1; $i<=10; $i++)
            <option value="{{$i}}"  @if(isset($form_id)) @if($editData->image_positions == $i) selected @endif @endif>{{$i}}</option>
            @endfor
        </select>
    </div>
    <!-- Submit and reset -->
    <div class="mb-3">
        <button type="button" onclick="submit_form()" class="btn btn-primary me-sm-3 me-1 data-submit">Add</button>
        <button type="reset" class="btn bg-label-danger"
            data-bs-dismiss="offcanvas">Discard</button>
    </div>
</form>

