<form class="pt-0" id="campaignForm">
    @csrf
    <input type="hidden" name="edit_id" id="edit_id" value="{{ isset($form_id) ? $form_id : '' }}">
    <!-- Title -->
    <div class="mb-3">
        <label class="form-label" for="ecommerce-category-title">Campaign Name</label>
        <input type="text" value="{{ isset($form_id) ? $editData->campaign_title : '' }}" class="form-control"
            id="ecommerce-campaign-title" placeholder="Enter campaign name" name="campaign_title"
            aria-label="campaign title">
        <div id="ecommerce-campaign-title-error" style="color: red;"></div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="campaign_link">Campaign Link (e.g. /about)</label>
        <input
            type="text"
            class="form-control"
            id="campaign_link"
            name="campaign_link"
            placeholder="Enter campaign link"
            value="{{ isset($form_id) ? $editData->campaign_link : '' }}"
        >
    </div>
    <div class="mb-3">
        <label class="form-label" for="cover">Cover</label>
        <input class="form-control" type="file" id="cover" name="cover">
        @if (isset($form_id))
            <img src="{{ media_url('upload/category/' . $editData->cover) }}" alt="category" style="width: 100px;">
        @endif
    </div>
    <div class="mb-3">
        <label class="form-label" for="mobile_cover">Mobile Cover</label>
        <input class="form-control" type="file" id="mobile_cover" name="mobile_cover">
        @if (isset($form_id) && !empty($editData->mobile_cover))
            <img src="{{ media_url('upload/category/' . $editData->mobile_cover) }}" alt="mobile cover" style="width: 100px;">
        @endif
    </div>
    <div class="mb-3">
        <label class="form-label" for="icon">Icon (Rounded)</label>
        <input class="form-control" type="file" id="icon" name="icon">
        @if (isset($form_id) && !empty($editData->icon))
            <img src="{{ media_url('upload/category/' . $editData->icon) }}" alt="icon" style="width: 60px; height: 60px; border-radius: 50%; object-fit: cover;">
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

    
    </div>
    <!-- Submit and reset -->
    <div class="mb-3">
        <button type="button" onclick="submit_form()" class="btn btn-primary me-sm-3 me-1 data-submit">Add</button>
        <button type="reset" class="btn bg-label-danger" data-bs-dismiss="offcanvas">Discard</button>
    </div>
</form>
