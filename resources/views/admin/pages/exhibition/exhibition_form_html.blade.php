<form class="pt-0" id="exhibitionForm" enctype="multipart/form-data" method="POST">
    @csrf
    <input type="hidden" name="exhibition_id" id="exhibition_id" value="{{isset($form_id)?$form_id:''}}">
    
     <div class="mb-3">
        <label class="form-label" for="ecommerce-category-title">Name</label>
        <input type="text" class="form-control" id="name" value="{{isset($form_id)?$editData->name:''}}"
            placeholder="Enter Exhibition Name" name="name" aria-label="category title">
            <div id="exhibition-title-error" style="color: red;"></div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="ecommerce-category-slug">Location</label>
        <input type="text" id="loaction" class="form-control" placeholder="Enter location" value="{{isset($form_id)?$editData->location:''}}"
            aria-label="slug" name="location">
    </div>
  
    <div class="mb-3">
        <label class="form-label" for="ecommerce-category-image">Date</label>
        <input class="form-control" type="date" name="exhi_date" id="exhi_date" value="{{isset($form_id)?$editData->exhibition_date:''}}">
    </div>
    
    <div class="mb-3">
        <button type="button" onclick="submit_exhiform()" class="btn btn-primary me-sm-3 me-1 data-submit">Add</button>
        <button type="reset" class="btn bg-label-danger"
            data-bs-dismiss="offcanvas">Discard</button>
    </div>
</form>