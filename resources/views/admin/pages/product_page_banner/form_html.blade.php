<form action="{{ URL::to('admin/product/page-banner/add_or_update') }}" class="pt-0" id="productPageBannerForm"
    enctype="multipart/form-data" method="POST">
    @csrf
    <input type="hidden" name="banner_id" id="banner_id" value="{{ isset($banner) ? $banner->id : '' }}">

    <div class="mb-3">
        <label class="form-label" for="title">Title</label>
        <input class="form-control" type="text" id="title" name="title"
            value="{{ isset($banner) ? $banner->title : '' }}" placeholder="Enter title">
    </div>

    <div class="mb-3">
        <label class="form-label" for="subtitle">Subtitle</label>
        <input class="form-control" type="text" id="subtitle" name="subtitle"
            value="{{ isset($banner) ? $banner->subtitle : '' }}" placeholder="Enter subtitle">
    </div>

    <div class="mb-3">
        <label class="form-label" for="description">Description</label>
        <textarea class="form-control" id="description" name="description" rows="3"
            placeholder="Enter short description">{{ isset($banner) ? $banner->description : '' }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label" for="button_text">Button Text</label>
        <input class="form-control" type="text" id="button_text" name="button_text"
            value="{{ isset($banner) ? $banner->button_text : '' }}" placeholder="Enter button text">
    </div>

    <div class="mb-3">
        <label class="form-label" for="button_url">Button URL</label>
        <input class="form-control" type="text" id="button_url" name="button_url"
            value="{{ isset($banner) ? $banner->button_url : '' }}" placeholder="Enter button URL">
    </div>

    <div class="mb-3">
        <label class="form-label" for="status">Status</label>
        <select id="status" name="status" class="form-select">
            <option value="published" {{ isset($banner) && $banner->status === 'published' ? 'selected' : '' }}>Published
            </option>
            <option value="draft" {{ isset($banner) && $banner->status === 'draft' ? 'selected' : '' }}>Draft</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label" for="image">Banner Image</label>
        <input class="form-control" type="file" accept="image/png, image/gif, image/jpeg, image/jpg, image/webp"
            id="image" name="image">
        @if (isset($banner) && !empty($banner->image_name))
            <div class="mt-3">
                <img src="{{ media_url('upload/product_page_banner/' . $banner->image_name) }}" alt="Banner"
                    style="width: 200px; height: auto; border: 1px solid #ddd; padding: 5px; border-radius: 5px;">
            </div>
        @endif
        <div class="mt-2">
            <small>Recommended size: 1800 x 600 px. Supported formats: JPG, PNG, GIF, WEBP. Max size: 2MB.</small>
        </div>
    </div>

    <div class="mb-3">
        <button type="submit" class="btn btn-primary me-sm-3 me-1 data-submit">
            {{ isset($banner) ? 'Update' : 'Add' }}
        </button>
        <button type="button" class="btn bg-label-danger" onclick="closeModal('productPageBannerModal')">Cancel</button>
    </div>
</form>

