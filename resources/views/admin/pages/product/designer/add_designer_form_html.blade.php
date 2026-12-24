<form class="pt-0" id="designerForm">
    @csrf
    <input type="hidden" name="edit_id" id="edit_id" value="{{isset($form_id)?$form_id:''}}">
    <!-- Title -->
    <div class="mb-3">
        <label class="form-label" for="ecommerce-designer-title">Title</label>
        <input type="text" value="{{isset($form_id)?$editData->designer_name:''}}"  class="form-control" id="ecommerce-designer-title"
            placeholder="Enter designer title" name="designer_name" aria-label="designer title">
            <div id="ecommerce-Designer-title-error" style="color: red;"></div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="ecommerce-designer-title">Description</label>
        <input type="text" value="{{isset($form_id)?$editData->designer_description:''}}"  class="form-control" id="ecommerce-designer-title"
            placeholder="Enter designer description" name="designer_description" aria-label="Designer Description">
    </div>

    <!-- Image -->
    <div class="mb-3">
        <label class="form-label" for="document">Designer thumbnail</label>
        <input class="form-control" type="file"  id="document" name="document">
        @if (isset($form_id))
        <img src="{{media_url('upload/designer/'.$editData->designer_thumbnail)}}" alt="designer" style="width: 100px;">

        @endif
        <div class="mt-2">
            <small>For WEDDING TALES: <br> Image size should be 430 X 430px</small>
            <small>For DESIGNERS ON DISCOUNT: <br> Image size should be 320 X 320px</small>
            <small>For HIGHLITED DESIGNERS PRODUCTS: <br> Only One Image size should be 200 X 300px</small>
            <small>For CELEBRATING THE SAREES: <br> Image size should be 320 X 450px</small>
            <small>For HANDPICKED DEALS : <br> Image size should be 430 X 430px</small>
            <small>For THE JEWEL CABINET : <br> Image size should be 320 X 320px</small>
            <small>For DAZZLING DECOR : <br> Image size should be 320 X 320px</small>
            <small>For FOR YOUR JUNIOR : <br> Image size should be 320 X 320px</small>
            <small>For WOMEN'S JOURNA  : <br> Image size should be 320 X 320px</small>
            <small>For BESTSELLING DESIGNERS  : <br> Image size should be 320 X 450px for 1st 4 <br>
                5th image size 650 X 450px and last 2 image size 310 X 450px
            </small>
            <small>For STORES  : <br> Image size should be 320 X 320px</small>

        </div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="designer_cover">Cover</label>
        <input class="form-control" type="file"  id="designer_cover" name="designer_cover">
        @if (isset($form_id))
        <img src="{{media_url('upload/designer/'.$editData->designer_cover)}}" alt="designer" style="width: 100px;">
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
        <select name="designer_status" id="ecommerce-category-status" class="select2 form-select"
            data-placeholder="Select status">
            {{-- <option value="">Select status</option> --}}
            <option value="publish" @if(isset($form_id)) @if($editData->designer_status == 'publish') selected @endif @endif>Publish</option>
            <option value="inactive" @if(isset($form_id)) @if($editData->designer_status == 'inactive') selected @endif @endif>Inactive</option>
        </select>
    </div>

    <div class="mb-4 ecommerce-select2-dropdown">
        <label class="form-label">Select Home Page Position</label>
        <select name="home_positions" id="ecommerce-home-positions" class="select2 form-select"
            data-placeholder="Select Home Page Position">
            <option value="">Select Home Page Position</option>
            <option value="weddingt" @if(isset($form_id)) @if($editData->home_positions == 'weddingt') selected @endif @endif>WEDDING TALES </option>
            <option value="designerdis" @if(isset($form_id)) @if($editData->home_positions == 'designerdis') selected @endif @endif>DESIGNERS ON DISCOUNT</option>
             <option value="designerhigh" @if(isset($form_id)) @if($editData->home_positions == 'designerhigh') selected @endif @endif>HIGHLITED DESIGNERS PRODUCTS </option>
             <option value="celebsaree" @if(isset($form_id)) @if($editData->home_positions == 'celebsaree') selected @endif @endif>CELEBRATING THE SAREES</option>
             
             <option value="hand_deals" @if(isset($form_id)) @if($editData->home_positions == 'hand_deals') selected @endif @endif>HANDPICKED DEALS</option>
             <option value="jewel_cabinet" @if(isset($form_id)) @if($editData->home_positions == 'jewel_cabinet') selected @endif @endif>THE JEWEL CABINET </option>
             <option value="dazzdecor" @if(isset($form_id)) @if($editData->home_positions == 'dazzdecor') selected @endif @endif>DAZZLING DECOR</option>
             <option value="for_junior" @if(isset($form_id)) @if($editData->home_positions == 'for_junior') selected @endif @endif>FOR YOUR JUNIOR</option>
             <option value="women_journa" @if(isset($form_id)) @if($editData->home_positions == 'women_journa') selected @endif @endif> WOMEN'S JOURNA</option>
             <option value="best_designers" @if(isset($form_id)) @if($editData->home_positions == 'best_designers') selected @endif @endif> BESTSELLING DESIGNERS</option>
             <option value="stores" @if(isset($form_id)) @if($editData->home_positions == 'stores') selected @endif @endif>STORES</option>
             <option value="design_spotligt" @if(isset($form_id)) @if($editData->home_positions == 'design_spotligt') selected @endif @endif>DESIGNS IN SPOTLIGHT</option>
        </select>
    </div>
     <!-- Status -->
    <div class="mb-4 ecommerce-select2-dropdown">
        <label class="form-label">Select Home  BESTSELLING DESIGNERS  Position</label>
        <select name="image_positions" id="ecommerce-image-positions" class="select2 form-select"
            data-placeholder="Select Home Image Position">
            <option value="">Select BESTSELLING DESIGNERS  Position</option> 
            @for($i=1; $i<=7; $i++)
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