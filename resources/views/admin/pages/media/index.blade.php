@extends('admin.layouts.main')

@section('content')
@php use App\Models\Media; @endphp
<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <h4 class="mb-0"><span class="text-muted fw-light">Admin /</span> Media Library</h4>
        <div class="d-flex gap-2">
            <form method="POST" action="{{ url('admin/media/rescan') }}">
                @csrf
                <button type="submit" class="btn btn-outline-secondary"><i class="bx bx-refresh me-1"></i>Re-check used / unused</button>
            </form>
            <button type="button" class="btn btn-primary" data-bs-toggle="collapse" data-bs-target="#mediaUploadBox"><i class="bx bx-upload me-1"></i>Upload</button>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    {{-- Upload new files into the library (upload/media) --}}
    <div class="collapse {{ $errors->any() ? 'show' : '' }}" id="mediaUploadBox">
        <div class="card mb-3"><div class="card-body">
            <form method="POST" action="{{ url('admin/media/upload') }}" enctype="multipart/form-data" class="row g-2 align-items-end" data-no-library>
                @csrf
                <div class="col-md-6">
                    <label class="form-label">Files (images, PDF, video – up to 20 MB each)</label>
                    <input type="file" name="files[]" class="form-control" multiple required data-no-library>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Alt text (optional, for all files in this upload)</label>
                    <input type="text" name="alt" class="form-control" maxlength="500" placeholder="e.g. Red silk kurta set, front view">
                </div>
                <div class="col-md-2 d-grid"><button type="submit" class="btn btn-primary">Upload</button></div>
            </form>
        </div></div>
    </div>

    {{-- Totals --}}
    <div class="row g-3 mb-3">
        @foreach ([['All files', $stats['total'], 'all', 'bx-images', 'primary'], ['Used', $stats['used'], 'used', 'bx-check-circle', 'success'], ['Unused', $stats['unused'], 'unused', 'bx-minus-circle', 'secondary'], ['Images without alt', $stats['noAlt'], 'noalt', 'bx-text', 'warning']] as [$label, $count, $key, $icon, $color])
            @php
                $link = match ($key) {
                    'used', 'unused' => url('admin/media') . '?usage=' . $key,
                    'noalt' => url('admin/media') . '?type=image&alt=missing',
                    default => url('admin/media'),
                };
            @endphp
            <div class="col-6 col-md-3">
                <a href="{{ $link }}" class="card h-100 text-body"><div class="card-body d-flex align-items-center gap-3">
                    <span class="avatar-initial rounded bg-label-{{ $color }} p-2"><i class="bx {{ $icon }} fs-4"></i></span>
                    <div><div class="fs-4 fw-semibold">{{ number_format($count) }}</div><small class="text-muted">{{ $label }}</small></div>
                </div></a>
            </div>
        @endforeach
    </div>
    <p class="text-muted small mb-3">
        "Used" = the file name appears in any saved record (products, banners, categories, blogs, …; deleted records don't count).
        Last checked: {{ $stats['checked'] ? \Carbon\Carbon::parse($stats['checked'])->setTimezone('Asia/Kolkata')->format('d M Y, h:i A') : 'never' }}.
        Alt text set here is used for that image everywhere on the website.
    </p>

    {{-- Filters --}}
    <form method="GET" action="{{ url('admin/media') }}" class="card mb-3" data-no-library><div class="card-body row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label">Search</label>
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="File name or alt text">
        </div>
        <div class="col-md-3">
            <label class="form-label">Section / folder</label>
            <select name="folder" class="form-select">
                <option value="">All</option>
                @foreach ($folders as $f)
                    <option value="{{ $f }}" @selected(request('folder') === $f)>{{ Media::folderLabel($f) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Usage</label>
            <select name="usage" class="form-select">
                <option value="">All</option>
                <option value="used" @selected(request('usage') === 'used')>Used</option>
                <option value="unused" @selected(request('usage') === 'unused')>Unused</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Type</label>
            <select name="type" class="form-select">
                <option value="">All</option>
                <option value="image" @selected(request('type') === 'image')>Images</option>
                <option value="pdf" @selected(request('type') === 'pdf')>PDF</option>
                <option value="video" @selected(request('type') === 'video')>Video</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-2">
            @if (request('alt')) <input type="hidden" name="alt" value="{{ request('alt') }}"> @endif
            <button class="btn btn-primary flex-grow-1">Filter</button>
            <a href="{{ url('admin/media') }}" class="btn btn-outline-secondary" title="Clear filters"><i class="bx bx-x"></i></a>
        </div>
    </div></form>

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
        <p class="text-muted small mb-0">{{ number_format($media->total()) }} file(s){{ request()->hasAny(['q','folder','usage','type','alt']) ? ' match the filters' : '' }}.</p>
        {{-- Delete unused: ticked files, or all unused in the current filter. Used files can't be selected. --}}
        @if ($unusedInFilter > 0)
            <div class="d-flex flex-wrap align-items-center gap-2">
                <label class="form-check mb-0 small">
                    <input type="checkbox" class="form-check-input" id="mediaSelectPage"> Select unused on this page
                </label>
                <button type="button" class="btn btn-sm btn-outline-danger" id="mediaDeleteSelected" disabled>
                    <i class="bx bx-trash me-1"></i>Delete selected (<span id="mediaSelectedCount">0</span>)
                </button>
                <button type="button" class="btn btn-sm btn-danger" id="mediaDeleteAll" data-count="{{ $unusedInFilter }}">
                    <i class="bx bx-trash me-1"></i>Delete all {{ number_format($unusedInFilter) }} unused{{ request()->hasAny(['q','folder','type','alt']) ? ' in this filter' : '' }}
                </button>
            </div>
        @endif
    </div>

    <form method="POST" action="{{ url('admin/media/delete') }}" id="mediaDeleteForm" class="d-none" data-no-library>
        @csrf
    </form>
    <form method="POST" action="{{ url('admin/media/delete') }}" id="mediaDeleteAllForm" class="d-none" data-no-library>
        @csrf
        <input type="hidden" name="all_unused" value="1">
        @foreach (['q', 'folder', 'type', 'alt'] as $f)
            @if (request($f)) <input type="hidden" name="{{ $f }}" value="{{ request($f) }}"> @endif
        @endforeach
    </form>

    {{-- Grid --}}
    <div class="row g-3">
        @forelse ($media as $m)
            <div class="col-6 col-md-4 col-xl-3">
                <div class="card h-100 media-card">
                    @if ($m->used === false)
                        <input type="checkbox" class="form-check-input media-select" value="{{ $m->id }}" aria-label="Select {{ $m->filename }}">
                    @endif
                    <a href="{{ $m->url() }}" target="_blank" rel="noopener" class="media-thumb">
                        @if ($m->isImage())
                            <img src="{{ $m->url() }}" alt="{{ $m->alt }}" loading="lazy" decoding="async">
                        @else
                            <i class="bx {{ str_starts_with((string) $m->mime, 'video/') ? 'bx-video' : 'bx-file' }} display-4 text-muted"></i>
                        @endif
                    </a>
                    <div class="card-body p-2 d-flex flex-column gap-1">
                        <div class="small fw-semibold text-truncate" title="{{ $m->filename }}">{{ $m->filename }}</div>
                        <div class="small text-muted">
                            {{ Media::folderLabel($m->folder) }} · {{ $m->sizeLabel() }}@if ($m->width) · {{ $m->width }}×{{ $m->height }}@endif
                        </div>
                        <div>
                            @if ($m->used === true)
                                <span class="badge bg-label-success" title="Used in: {{ implode(', ', $m->used_in ?? []) }}">Used</span>
                                <small class="text-muted">{{ implode(', ', array_map(fn ($w) => explode('.', $w)[0], $m->used_in ?? [])) }}</small>
                            @elseif ($m->used === false)
                                <span class="badge bg-label-secondary">Unused</span>
                            @else
                                <span class="badge bg-label-info">Not checked</span>
                            @endif
                        </div>
                        @if ($m->isImage())
                            <div class="input-group input-group-sm mt-auto">
                                <input type="text" class="form-control media-alt" value="{{ $m->alt }}" maxlength="500"
                                    placeholder="Alt text" data-id="{{ $m->id }}" aria-label="Alt text for {{ $m->filename }}">
                                <button class="btn btn-outline-primary media-alt-save" type="button" data-id="{{ $m->id }}">Save</button>
                            </div>
                        @endif
                        <div class="d-flex justify-content-between align-items-center">
                            <button type="button" class="btn btn-sm btn-text-secondary p-0 text-start media-copy" data-url="{{ $m->url() }}">
                                <i class="bx bx-link"></i> Copy link
                            </button>
                            @if ($m->used === false)
                                <button type="button" class="btn btn-sm btn-text-danger p-0 media-delete-one" data-id="{{ $m->id }}" data-name="{{ $m->filename }}">
                                    <i class="bx bx-trash"></i> Delete
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12"><div class="alert alert-secondary">No files match.</div></div>
        @endforelse
    </div>

    <div class="mt-4 d-flex justify-content-center">{{ $media->links('pagination::bootstrap-5') }}</div>
</div>

<style>
    .media-card .media-thumb { display: flex; align-items: center; justify-content: center; height: 170px; background: #f5f5f9; border-radius: .375rem .375rem 0 0; overflow: hidden; }
    .media-card .media-thumb img { width: 100%; height: 100%; object-fit: contain; }
    .media-alt.is-saved { border-color: #71dd37; }
    .media-card { position: relative; }
    .media-card .media-select { position: absolute; top: 8px; left: 8px; z-index: 2; width: 20px; height: 20px; background-color: #fff; box-shadow: 0 0 0 2px #fff; }
    .media-card.is-selected { outline: 2px solid #ff3e1d; }
</style>
@endsection

@section('js')
<script>
    (function () {
        var token = @json(csrf_token());
        function saveAlt(id) {
            var input = document.querySelector('.media-alt[data-id="' + id + '"]');
            if (!input) return;
            fetch(@json(url('admin/media')) + '/' + id + '/alt', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': token },
                body: JSON.stringify({ alt: input.value })
            }).then(function (r) { return r.ok ? r.json() : Promise.reject(r); }).then(function () {
                input.classList.add('is-saved');
                setTimeout(function () { input.classList.remove('is-saved'); }, 1500);
            }).catch(function () { alert('Could not save the alt text. Please try again.'); });
        }
        document.querySelectorAll('.media-alt-save').forEach(function (b) { b.addEventListener('click', function () { saveAlt(b.dataset.id); }); });
        document.querySelectorAll('.media-alt').forEach(function (i) {
            i.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); saveAlt(i.dataset.id); } });
        });
        // ---- delete unused (folder + database); cannot be undone, so always confirm ----
        var selectBoxes = Array.prototype.slice.call(document.querySelectorAll('.media-select'));
        var selectedBtn = document.getElementById('mediaDeleteSelected');
        var countEl = document.getElementById('mediaSelectedCount');
        function refreshSelection() {
            var n = selectBoxes.filter(function (c) { return c.checked; }).length;
            selectBoxes.forEach(function (c) { c.closest('.media-card').classList.toggle('is-selected', c.checked); });
            if (countEl) countEl.textContent = n;
            if (selectedBtn) selectedBtn.disabled = n === 0;
        }
        function submitDelete(ids) {
            var form = document.getElementById('mediaDeleteForm');
            ids.forEach(function (id) {
                var i = document.createElement('input');
                i.type = 'hidden'; i.name = 'ids[]'; i.value = id;
                form.appendChild(i);
            });
            form.submit();
        }
        selectBoxes.forEach(function (c) { c.addEventListener('change', refreshSelection); });
        var selectPage = document.getElementById('mediaSelectPage');
        if (selectPage) selectPage.addEventListener('change', function () {
            selectBoxes.forEach(function (c) { c.checked = selectPage.checked; });
            refreshSelection();
        });
        if (selectedBtn) selectedBtn.addEventListener('click', function () {
            var ids = selectBoxes.filter(function (c) { return c.checked; }).map(function (c) { return c.value; });
            if (!ids.length) return;
            if (confirm('Permanently delete ' + ids.length + ' unused file(s)?\n\nThey are removed from the server folder and the database. This cannot be undone.')) submitDelete(ids);
        });
        document.querySelectorAll('.media-delete-one').forEach(function (b) {
            b.addEventListener('click', function () {
                if (confirm('Permanently delete "' + b.dataset.name + '"?\n\nIt is removed from the server folder and the database. This cannot be undone.')) submitDelete([b.dataset.id]);
            });
        });
        var allBtn = document.getElementById('mediaDeleteAll');
        if (allBtn) allBtn.addEventListener('click', function () {
            var n = allBtn.dataset.count;
            var typed = prompt('Permanently delete ALL ' + n + ' unused file(s) in this view from the server folder and the database?\n\nThis cannot be undone. Type DELETE to confirm.');
            if (typed === 'DELETE') document.getElementById('mediaDeleteAllForm').submit();
        });

        document.querySelectorAll('.media-copy').forEach(function (b) {
            b.addEventListener('click', function () {
                navigator.clipboard && navigator.clipboard.writeText(b.dataset.url);
                b.innerHTML = '<i class="bx bx-check"></i> Copied';
            });
        });
    })();
</script>
@endsection
