<form class="pt-0" action="{{ URL::to('admin/blog/add_blog') }}" id="bannerForm" enctype="multipart/form-data" method="POST">
    @csrf
    <!-- <input type="hidden" name="banner_id" id="banner_id" value="{{isset($form_id)?$form_id:''}}"> -->
    <input type="hidden" name="edit_id" id="edit_id" value="{{isset($form_id)?$form_id:''}}">
    <!-- Title -->
    <div class="mb-3">
        <label class="form-label" for="ecommerce-blog-title">Title</label>
        <input type="text" value="{{isset($form_id)?$editData->blog_title:''}}"  class="form-control" id="ecommerce-blog-title"
            placeholder="Enter blog title" name="blog_title" aria-label="blog title" required>
    </div>   
    <div class="mb-3">
            <label class="form-label" for="ecommerce-product-name">Short Description</label>
            <input type="text" name="blog_short_desc" class="form-control"
                id="ecommerce-product-name" placeholder="Enter blog short description"
                aria-label="Short Description" value="{{isset($form_id)?$editData->blog_short_desc:''}}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea class="form-control" id="body" placeholder="Enter Blog description" name="blog_long_desc">{{isset($form_id)?$editData->blog_long_desc:''}}</textarea>
    </div>            
    
     <div class="mb-3">
        <label class="form-label" for="blog_thumb_img">Blog Thumbnail Image</label>
        <input class="form-control" type="file"  id="blog_thumb_img" name="blog_thumb_img" @if (!isset($form_id)) required @endif>
        @if (isset($form_id))
        {{--<img src="{{$editData->blog_thumb_img}}" alt="blog_thumb_img" style="width: 100px;">--}}
        <img src="{{media_url('upload/blog/'.$editData->blog_thumb_img)}}" alt="blog" style="width: 100px;" class="mt-1">
        @endif
        <div class="mt-2">
            <small>For Home Page: <br> Image size should be 150 X 100px</small>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="blog_img">Blog Image</label>
        <input class="form-control" type="file"  id="blog_img" name="blog_img" @if (!isset($form_id)) required @endif>
        @if (isset($form_id))
        <img src="{{media_url('upload/blog/'.$editData->blog_img)}}" alt="blog" style="width: 100px;" class="mt-1">
        @endif
        <div class="mt-2">
            <small>For Details Page: <br> Image size should be 900 X 400px</small>
        </div>
    </div>
    <div class="mb-4 ecommerce-select2-dropdown">
        <label class="form-label">Select status</label>
        <select name="status" id="ecommerce-status" class="select2 form-select"
            data-placeholder="Select status" required>
            {{--<option value="">Select status</option> --}}
            <option value="publish" @if(isset($form_id)) @if($editData->status == 'publish') selected @endif @endif>Publish</option>
            <option value="inactive" @if(isset($form_id)) @if($editData->status == 'inactive') selected @endif @endif>Inactive</option>
        </select>
    </div>
    <div class="mb-3">
        <button type="submit"  class="btn btn-primary me-sm-3 me-1 data-submit">Submit</button>
        <button type="reset" class="btn bg-label-danger"
            data-bs-dismiss="offcanvas">Discard</button>
    </div>
</form>

<script>

 ClassicEditor
    .create(document.querySelector('#body'))
    .catch(error => {
        console.error(error);
    });

</script> 
