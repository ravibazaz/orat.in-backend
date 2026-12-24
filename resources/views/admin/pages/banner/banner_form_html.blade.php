@php
    $timerEnabled = isset($Banner) ? (bool) $Banner->timer_enabled : false;
    $timerDuration = isset($Banner) && $Banner->timer_duration ? (int) $Banner->timer_duration : 3600;
    $bannerStatus = isset($Banner) && $Banner->status === 'inactive' ? 'inactive' : 'active';
    $timerEndsAt = '';
    if (isset($Banner) && $Banner->timer_ends_at) {
        $timerEndsAt = \Carbon\Carbon::parse($Banner->timer_ends_at)->format('Y-m-d\TH:i');
    }
    $scheduleEnabled = isset($Banner) ? (bool) $Banner->schedule_enabled : false;
    $scheduleFrom = isset($Banner) ? $Banner->scheduleLocal('schedule_starts_at') : '';
    $scheduleUntil = isset($Banner) ? $Banner->scheduleLocal('schedule_ends_at') : '';
@endphp
<form action="{{ URL::to('admin/banner/add_banner') }}" class="pt-0" id="bannerForm" enctype="multipart/form-data" method="POST" >
    @csrf
    <input type="hidden" name="banner_id" id="banner_id" value="{{isset($form_id)?$form_id:''}}">
    <div class="mb-3">
        <label class="form-label" for="document">Banner</label>
        <input class="form-control" type="file" accept="image/png, image/gif, image/jpeg" id="document" name="document" @if (empty($form_id)) required @endif>
        <div class="error" id="fileError"></div>
        <div id="ecommerce-banner-error" style="color: red;"></div>

        @if (isset($form_id))
        <input type="hidden" name="pre_document" id="pre_document" value="{{isset($Banner->banner_image)?$Banner->banner_image:''}}">
        <img src="{{media_url('upload/banner/'.$Banner->banner_image)}}" alt="banner" style="width: 100px;">
        @endif
        <div class="mt-2">
            <small>Image size should be 1290 X 600px</small>
        </div>
    </div>
    <div class="mb-3">
        <label class="form-label" for="title">Title</label>
        <input class="form-control" type="text"  id="title" name="title" value="{{isset($Banner->title)?$Banner->title:''}}">
    </div>
    <div class="mb-3">
        <label class="form-label" for="url">Url</label>
        <input class="form-control" type="text"  id="url" name="url" value="{{isset($Banner->url)?$Banner->url:''}}">
    </div>
    <div class="mb-3">
        <label class="form-label" for="status">Status</label>
        <select class="form-select" id="status" name="status" required>
            <option value="active" {{ $bannerStatus === 'active' ? 'selected' : '' }}>Active</option>
            <option value="inactive" {{ $bannerStatus === 'inactive' ? 'selected' : '' }}>Inactive</option>
        </select>
    </div>

    <div class="mb-3">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="timer_enabled" name="timer_enabled" value="1"
                {{ $timerEnabled ? 'checked' : '' }}
                onchange="toggleBannerTimerFields(this.checked)">
            <label class="form-check-label" for="timer_enabled">Enable Timer</label>
        </div>
    </div>

    <div id="banner_timer_fields" style="{{ $timerEnabled ? '' : 'display:none;' }}">
        <div class="mb-3">
            <label class="form-label" for="timer_duration">Timer Duration (seconds)</label>
            <input class="form-control" type="number" min="1" step="1" id="timer_duration" name="timer_duration"
                value="{{ $timerDuration }}"
                placeholder="e.g. 3600 for 1 hour">
            <small class="text-muted">Default 3600 = 1 hour. Used to calculate end time when End At is empty.</small>
        </div>
        <div class="mb-3">
            <label class="form-label" for="timer_ends_at">Timer Ends At</label>
            <input class="form-control" type="datetime-local" id="timer_ends_at" name="timer_ends_at"
                value="{{ $timerEndsAt }}">
            <small class="text-muted">Leave blank to set end time as now + duration on save.</small>
        </div>
    </div>

    {{-- Optional schedule: banner shows on the site only between these times (India time) --}}
    <div class="mb-3">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" id="schedule_enabled" name="schedule_enabled" value="1"
                {{ $scheduleEnabled ? 'checked' : '' }}
                onchange="toggleBannerScheduleFields(this.checked)">
            <label class="form-check-label" for="schedule_enabled">Schedule banner</label>
        </div>
        <small class="text-muted">Off: the banner shows whenever its status is Active.</small>
    </div>

    <div id="banner_schedule_fields" style="{{ $scheduleEnabled ? '' : 'display:none;' }}">
        <div class="mb-3">
            <label class="form-label" for="schedule_starts_at">Show from</label>
            <input class="form-control" type="datetime-local" id="schedule_starts_at" name="schedule_starts_at"
                value="{{ $scheduleFrom }}">
        </div>
        <div class="mb-3">
            <label class="form-label" for="schedule_ends_at">Show until</label>
            <input class="form-control" type="datetime-local" id="schedule_ends_at" name="schedule_ends_at"
                value="{{ $scheduleUntil }}">
            <small class="text-muted">India time (IST). Leave one empty for no start / no end.</small>
        </div>
    </div>

    <div class="mb-3">
        <button type="submit"  class="btn btn-primary me-sm-3 me-1 data-submit">{{ isset($form_id) ? 'Update' : 'Add' }}</button>
        <button type="reset" class="btn bg-label-danger"
            data-bs-dismiss="offcanvas">Discard</button>
    </div>
</form>

<script>
    function toggleBannerTimerFields(enabled) {
        var box = document.getElementById('banner_timer_fields');
        if (!box) return;
        box.style.display = enabled ? '' : 'none';
    }
    function toggleBannerScheduleFields(enabled) {
        var box = document.getElementById('banner_schedule_fields');
        if (!box) return;
        box.style.display = enabled ? '' : 'none';
    }
</script>
