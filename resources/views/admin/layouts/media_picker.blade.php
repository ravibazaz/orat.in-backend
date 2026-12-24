{{--
    "Choose from library" for every admin upload field (input type=file), including forms loaded later
    into modals / side panels. A pick adds hidden media_pick_field[] / media_pick_path[] inputs to the form;
    the UseLibraryMedia middleware turns them into an uploaded copy, so every existing form works unchanged.
    Opt out with data-no-library on the input or its form.
--}}
<div id="mediaPicker" class="mp-overlay" hidden>
    <div class="mp-dialog" role="dialog" aria-modal="true" aria-labelledby="mpTitle">
        <div class="mp-head">
            <h5 class="mb-0" id="mpTitle">Choose from media library</h5>
            <button type="button" class="btn-close" data-mp-close aria-label="Close"></button>
        </div>
        <div class="mp-tools">
            <input type="search" class="form-control form-control-sm" id="mpSearch" placeholder="Search file name or alt text">
            <select class="form-select form-select-sm" id="mpFolder"><option value="">All sections</option></select>
            <select class="form-select form-select-sm" id="mpUsage">
                <option value="">Used + unused</option><option value="used">Used</option><option value="unused">Unused</option>
            </select>
            <label class="btn btn-sm btn-outline-primary mb-0">
                <i class="bx bx-upload"></i> Upload new
                <input type="file" id="mpUpload" hidden multiple data-no-library>
            </label>
        </div>
        <div class="mp-grid" id="mpGrid"></div>
        <div class="mp-foot">
            <div class="small text-muted" id="mpInfo"></div>
            <div class="d-flex gap-2">
                <button type="button" class="btn btn-sm btn-outline-secondary" id="mpPrev">‹ Prev</button>
                <button type="button" class="btn btn-sm btn-outline-secondary" id="mpNext">Next ›</button>
                <button type="button" class="btn btn-sm btn-primary" id="mpUse" hidden>Use selected</button>
            </div>
        </div>
    </div>
</div>

<style>
    .mp-overlay { position: fixed; inset: 0; z-index: 3000; background: rgba(34, 48, 62, .55); display: flex; align-items: center; justify-content: center; padding: 16px; }
    .mp-overlay[hidden] { display: none; }
    .mp-dialog { background: #fff; border-radius: .5rem; width: min(1000px, 100%); max-height: 92vh; display: flex; flex-direction: column; box-shadow: 0 10px 40px rgba(0,0,0,.25); }
    .mp-head, .mp-foot { display: flex; justify-content: space-between; align-items: center; gap: 8px; padding: 12px 16px; border-bottom: 1px solid #eee; }
    .mp-foot { border-top: 1px solid #eee; border-bottom: 0; flex-wrap: wrap; }
    .mp-tools { display: grid; grid-template-columns: 2fr 1.4fr 1fr auto; gap: 8px; padding: 12px 16px; }
    .mp-grid { overflow-y: auto; padding: 0 16px 12px; display: grid; grid-template-columns: repeat(auto-fill, minmax(140px, 1fr)); gap: 10px; min-height: 200px; }
    .mp-item { border: 2px solid transparent; border-radius: .375rem; background: #f5f5f9; cursor: pointer; padding: 0; text-align: left; overflow: hidden; }
    .mp-item:hover { border-color: #c3c8ff; }
    .mp-item.is-selected { border-color: #696cff; box-shadow: 0 0 0 2px #696cff33; }
    .mp-item .mp-img { height: 110px; display: flex; align-items: center; justify-content: center; background: #eceef1; }
    .mp-item img { width: 100%; height: 100%; object-fit: contain; }
    .mp-item .mp-meta { padding: 4px 6px; font-size: 11px; line-height: 1.3; }
    .mp-item .mp-name { white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-weight: 600; }
    .media-pick { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin-top: 6px; }
    .media-pick-chip { display: inline-flex; align-items: center; gap: 4px; background: #f0f1ff; border: 1px solid #d6d8ff; border-radius: 4px; padding: 2px 4px; font-size: 12px; max-width: 220px; }
    .media-pick-chip img { width: 32px; height: 32px; object-fit: cover; border-radius: 3px; }
    .media-pick-chip span { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .media-pick-chip button { border: 0; background: none; color: #ff3e1d; font-size: 16px; line-height: 1; padding: 0 2px; }
    @media (max-width: 640px) { .mp-tools { grid-template-columns: 1fr 1fr; } }
</style>

<script>
(function () {
    var PICKER_URL = @json(url('admin/media/picker'));
    var UPLOAD_URL = @json(url('admin/media/upload'));
    var TOKEN = @json(csrf_token());
    var overlay = document.getElementById('mediaPicker');
    if (!overlay) return;
    var grid = document.getElementById('mpGrid'), info = document.getElementById('mpInfo');
    var search = document.getElementById('mpSearch'), folder = document.getElementById('mpFolder'), usage = document.getElementById('mpUsage');
    var prev = document.getElementById('mpPrev'), next = document.getElementById('mpNext'), useBtn = document.getElementById('mpUse');
    var state = { input: null, multiple: false, page: 1, last: 1, imagesOnly: true, selected: {} };
    var foldersLoaded = false;

    function esc(s) { return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) { return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]; }); }

    // ---------- enhance every file input ----------
    function eligible(input) {
        return input.type === 'file' && input.name && !input.dataset.mediaEnhanced
            && !input.closest('[data-no-library]') && !input.hasAttribute('data-no-library') && input.closest('form');
    }
    function enhance(input) {
        if (!eligible(input)) return;
        input.dataset.mediaEnhanced = '1';
        var box = document.createElement('div');
        box.className = 'media-pick';
        box.innerHTML = '<button type="button" class="btn btn-sm btn-outline-primary media-pick-open"><i class="bx bx-images"></i> Choose from library</button><span class="media-pick-chosen" style="display:contents"></span>';
        input.insertAdjacentElement('afterend', box);
        box.querySelector('.media-pick-open').addEventListener('click', function () { open(input); });
        // A newly chosen file replaces a single library pick
        input.addEventListener('change', function () {
            if (input.files && input.files.length && !isMultiple(input)) clearPicks(input);
        });
    }
    function isMultiple(input) { return input.multiple || /\[\]$/.test(input.name); }
    function pickBox(input) { var b = input.nextElementSibling; return b && b.classList.contains('media-pick') ? b : null; }

    function addPick(input, item) {
        var box = pickBox(input); if (!box) return;
        if (!isMultiple(input)) clearPicks(input);
        var chip = document.createElement('span');
        chip.className = 'media-pick-chip';
        chip.innerHTML = (item.is_image ? '<img src="' + esc(item.url) + '" alt="">' : '<i class="bx bx-file"></i>')
            + '<span title="' + esc(item.filename) + '">' + esc(item.filename) + '</span>'
            + '<button type="button" aria-label="Remove">&times;</button>'
            + '<input type="hidden" name="media_pick_field[]" value="' + esc(input.name) + '">'
            + '<input type="hidden" name="media_pick_path[]" value="' + esc(item.path) + '">';
        chip.querySelector('button').addEventListener('click', function () { chip.remove(); syncRequired(input); });
        box.querySelector('.media-pick-chosen').appendChild(chip);
        if (!isMultiple(input)) input.value = '';
        syncRequired(input);
    }
    function clearPicks(input) {
        var box = pickBox(input); if (!box) return;
        box.querySelectorAll('.media-pick-chip').forEach(function (c) { c.remove(); });
        syncRequired(input);
    }
    // A picked file satisfies "required" on the upload field
    function syncRequired(input) {
        var box = pickBox(input);
        var hasPick = box && box.querySelector('.media-pick-chip');
        if (hasPick && input.required) { input.dataset.wasRequired = '1'; input.required = false; }
        if (!hasPick && input.dataset.wasRequired) { input.required = true; delete input.dataset.wasRequired; }
    }

    document.querySelectorAll('input[type=file]').forEach(enhance);
    new MutationObserver(function (records) {
        records.forEach(function (r) {
            r.addedNodes.forEach(function (n) {
                if (n.nodeType !== 1) return;
                if (n.matches && n.matches('input[type=file]')) enhance(n);
                if (n.querySelectorAll) n.querySelectorAll('input[type=file]').forEach(enhance);
            });
        });
    }).observe(document.body, { childList: true, subtree: true });

    // ---------- picker window ----------
    function open(input) {
        state.input = input;
        state.multiple = isMultiple(input);
        state.page = 1;
        state.selected = {};
        var accept = (input.getAttribute('accept') || '').toLowerCase();
        state.imagesOnly = !accept || /image/.test(accept) && !/pdf|csv|video/.test(accept);
        useBtn.hidden = !state.multiple;
        overlay.hidden = false;
        search.value = '';
        load();
        setTimeout(function () { search.focus(); }, 50);
    }
    function close() { overlay.hidden = true; state.input = null; }

    function load() {
        var params = new URLSearchParams({ page: state.page, q: search.value, folder: folder.value, usage: usage.value });
        if (state.imagesOnly) params.set('type', 'image');
        grid.innerHTML = '<div class="text-muted p-3">Loading…</div>';
        fetch(PICKER_URL + '?' + params.toString(), { headers: { Accept: 'application/json' } })
            .then(function (r) { return r.json(); })
            .then(function (res) {
                if (!foldersLoaded) {
                    res.folders.forEach(function (f) { folder.insertAdjacentHTML('beforeend', '<option value="' + esc(f.value) + '">' + esc(f.label) + '</option>'); });
                    foldersLoaded = true;
                }
                state.last = res.last_page;
                prev.disabled = res.page <= 1; next.disabled = res.page >= res.last_page;
                info.textContent = res.total + ' file(s) · page ' + res.page + ' of ' + Math.max(1, res.last_page) + (state.multiple ? ' · select several, then "Use selected"' : ' · click a file to use it');
                if (!res.data.length) { grid.innerHTML = '<div class="text-muted p-3">No files match.</div>'; return; }
                grid.innerHTML = '';
                res.data.forEach(function (item) {
                    var b = document.createElement('button');
                    b.type = 'button';
                    b.className = 'mp-item' + (state.selected[item.path] ? ' is-selected' : '');
                    b.title = item.filename + (item.alt ? '\nAlt: ' + item.alt : '');
                    b.innerHTML = '<div class="mp-img">' + (item.is_image ? '<img loading="lazy" src="' + esc(item.url) + '" alt="' + esc(item.alt) + '">' : '<i class="bx bx-file fs-1 text-muted"></i>') + '</div>'
                        + '<div class="mp-meta"><div class="mp-name">' + esc(item.filename) + '</div>'
                        + '<div class="text-muted">' + esc(item.folder) + (item.dimensions ? ' · ' + esc(item.dimensions) : '') + (item.used === false ? ' · unused' : '') + '</div></div>';
                    b.addEventListener('click', function () { choose(item, b); });
                    grid.appendChild(b);
                });
            })
            .catch(function () { grid.innerHTML = '<div class="text-danger p-3">Could not load the media library.</div>'; });
    }
    function choose(item, el) {
        if (!state.input) return;
        if (!state.multiple) { addPick(state.input, item); close(); return; }
        if (state.selected[item.path]) { delete state.selected[item.path]; el.classList.remove('is-selected'); }
        else { state.selected[item.path] = item; el.classList.add('is-selected'); }
        useBtn.textContent = 'Use selected (' + Object.keys(state.selected).length + ')';
    }
    useBtn.addEventListener('click', function () {
        var input = state.input;
        Object.keys(state.selected).forEach(function (p) { addPick(input, state.selected[p]); });
        close();
    });

    var timer;
    search.addEventListener('input', function () { clearTimeout(timer); timer = setTimeout(function () { state.page = 1; load(); }, 300); });
    folder.addEventListener('change', function () { state.page = 1; load(); });
    usage.addEventListener('change', function () { state.page = 1; load(); });
    prev.addEventListener('click', function () { if (state.page > 1) { state.page--; load(); } });
    next.addEventListener('click', function () { if (state.page < state.last) { state.page++; load(); } });
    overlay.addEventListener('click', function (e) { if (e.target === overlay || e.target.closest('[data-mp-close]')) close(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape' && !overlay.hidden) close(); });

    // Upload new straight into the library, then use it
    document.getElementById('mpUpload').addEventListener('change', function () {
        var files = this.files; if (!files.length) return;
        var fd = new FormData();
        Array.prototype.forEach.call(files, function (f) { fd.append('files[]', f); });
        grid.innerHTML = '<div class="text-muted p-3">Uploading…</div>';
        fetch(UPLOAD_URL, { method: 'POST', body: fd, headers: { Accept: 'application/json', 'X-CSRF-TOKEN': TOKEN } })
            .then(function (r) { return r.json().then(function (j) { if (!r.ok) throw j; return j; }); })
            .then(function (res) {
                var input = state.input;
                res.data.forEach(function (item) { addPick(input, item); });
                close();
            })
            .catch(function (err) {
                var msg = err && err.errors ? Object.values(err.errors).flat().join(' ') : 'Upload failed.';
                grid.innerHTML = '<div class="text-danger p-3">' + esc(msg) + '</div>';
            });
        this.value = '';
    });
})();
</script>
