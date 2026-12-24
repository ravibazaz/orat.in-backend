@php
    $payloadJson = isset($payload) && $payload ? json_encode($payload) : 'null';
@endphp

<form class="pt-0" id="sizeChartForm">
    @csrf
    <input type="hidden" name="id" id="size_chart_id" value="{{isset($form_id)?$form_id:''}}">

    <div class="mb-3">
        <label class="form-label" for="size-chart-title">Title</label>
        <input type="text" class="form-control" id="size-chart-title" name="title" placeholder="Enter chart title">
    </div>

    <div class="mb-3">
        <label class="form-label" for="size-chart-unit">Unit</label>
        <input type="text" class="form-control" id="size-chart-unit" name="unit" placeholder="in / cm">
    </div>

    <div class="mb-3">
        <div class="d-flex" style="gap: 8px; flex-wrap: wrap;">
            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addColumn()">Add Header</button>
            <button type="button" class="btn btn-outline-primary btn-sm" onclick="addRow()">Add Size Row</button>
        </div>
    </div>

    <div class="mb-3" style="overflow:auto;">
        <table class="table table-bordered" id="sizeChartGrid">
            <thead>
                <tr id="gridHeaderRow">
                    <th style="min-width:120px;">Size</th>
                </tr>
            </thead>
            <tbody id="gridBody"></tbody>
        </table>
    </div>

    <div class="mb-3">
        <button type="button" onclick="submit_size_chart()" class="btn btn-primary me-sm-3 me-1 data-submit">Save</button>
        <button type="button" onclick="discard_size_chart()" class="btn bg-label-danger">Discard</button>
    </div>
</form>

<script>
    const existingPayload = {!! $payloadJson !!};

    let columns = [];
    let rows = [];
    let values = {}; // values[rowIdx][colIdx] = string

    function uuid(prefix) {
        return prefix + '_' + Math.random().toString(36).slice(2) + '_' + Date.now();
    }

    function setInitialState() {
        if (!existingPayload) {
            return;
        }

        console.log('SizeChart existingPayload', existingPayload);
        $('#size-chart-title').val(existingPayload.title || '');
        $('#size-chart-unit').val(existingPayload.unit || '');

        columns = (existingPayload.columns || []).map((c) => ({
            id: String(c.id),
            temp_id: String(c.id),
            key: c.key || '',
            label: c.label || '',
            sort_order: c.sort_order || 0
        }));

        rows = (existingPayload.rows || []).map((r) => ({
            id: String(r.id),
            temp_id: String(r.id),
            key: r.key || '',
            label: r.label || '',
            sort_order: r.sort_order || 0
        }));

        values = {};
        const colIndexById = {};
        columns.forEach((c, colIdx) => {
            colIndexById[String(c.id || c.temp_id)] = colIdx;
        });

        (existingPayload.rows || []).forEach((r, rowIdx) => {
            if (!r.cells) {
                return;
            }
            values[rowIdx] = {};

            const cellsObj = r.cells;
            for (const k in cellsObj) {
                if (!Object.prototype.hasOwnProperty.call(cellsObj, k)) continue;
                const colIdStr = String(k);
                const colIdx = colIndexById[colIdStr] ?? colIndexById[String(parseInt(colIdStr, 10))];
                if (colIdx === undefined) continue;

                const cellVal = cellsObj[k];
                if (cellVal !== undefined && cellVal !== null) {
                    values[rowIdx][colIdx] = String(cellVal);
                }
            }
        });

        console.log('SizeChart autofill values', values);
    }

    function renderGrid() {
        const headerRow = $('#gridHeaderRow');
        headerRow.empty();
        headerRow.append('<th style="min-width:120px;">Size</th>');

        columns.forEach((c, colIdx) => {
            const th = document.createElement('th');
            th.style.minWidth = '140px';
            th.innerHTML = `
                <div class="d-flex" style="gap:6px; align-items:center;">
                    <input type="text" class="form-control form-control-sm" value="${escapeHtml(c.label)}" placeholder="Header" oninput="updateColumnLabel(${colIdx}, this.value)">
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeColumn(${colIdx})">X</button>
                </div>
                <input type="text" class="form-control form-control-sm mt-1" value="${escapeHtml(c.key)}" placeholder="key (optional)" oninput="updateColumnKey(${colIdx}, this.value)">
            `;
            headerRow.append(th);
        });

        const body = $('#gridBody');
        body.empty();

        rows.forEach((r, rowIdx) => {
            const tr = document.createElement('tr');

            const tdSize = document.createElement('td');
            tdSize.innerHTML = `
                <div class="d-flex" style="gap:6px; align-items:center;">
                    <input type="text" class="form-control form-control-sm" value="${escapeHtml(r.label)}" placeholder="XS" oninput="updateRowLabel(${rowIdx}, this.value)">
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeRow(${rowIdx})">X</button>
                </div>
                <input type="text" class="form-control form-control-sm mt-1" value="${escapeHtml(r.key)}" placeholder="key (optional)" oninput="updateRowKey(${rowIdx}, this.value)">
            `;
            tr.appendChild(tdSize);

            columns.forEach((c, colIdx) => {
                const td = document.createElement('td');
                const cellVal = (values[rowIdx] && values[rowIdx][colIdx]) ? values[rowIdx][colIdx] : '';
                td.innerHTML = `<input type="text" class="form-control form-control-sm" value="${escapeHtml(cellVal)}" placeholder="value" oninput="updateCell(${rowIdx}, ${colIdx}, this.value)">`;
                tr.appendChild(td);
            });

            body.append(tr);
        });
    }

    function escapeHtml(str) {
        if (str === null || str === undefined) return '';
        return String(str)
          .replaceAll('&', '&amp;')
          .replaceAll('<', '&lt;')
          .replaceAll('>', '&gt;')
          .replaceAll('"', '&quot;')
          .replaceAll("'", '&#039;');
    }

    function addColumn() {
        columns.push({ temp_id: uuid('c'), key: '', label: '', sort_order: columns.length + 1 });
        renderGrid();
    }

    function addRow() {
        rows.push({ temp_id: uuid('r'), key: '', label: '', sort_order: rows.length + 1 });
        renderGrid();
    }

    function removeColumn(colIdx) {
        columns.splice(colIdx, 1);
        Object.keys(values).forEach((rk) => {
            if (values[rk]) {
                const rowObj = values[rk];
                const newRow = {};
                let n = 0;
                Object.keys(rowObj).sort((a,b)=>parseInt(a)-parseInt(b)).forEach((k) => {
                    if (parseInt(k) === colIdx) return;
                    newRow[n++] = rowObj[k];
                });
                values[rk] = newRow;
            }
        });
        renderGrid();
    }

    function removeRow(rowIdx) {
        rows.splice(rowIdx, 1);
        delete values[rowIdx];
        const newValues = {};
        Object.keys(values).sort((a,b)=>parseInt(a)-parseInt(b)).forEach((k) => {
            const oldIdx = parseInt(k);
            const newIdx = oldIdx > rowIdx ? oldIdx - 1 : oldIdx;
            newValues[newIdx] = values[k];
        });
        values = newValues;
        renderGrid();
    }

    function updateColumnLabel(colIdx, val) {
        columns[colIdx].label = val;
    }

    function updateColumnKey(colIdx, val) {
        columns[colIdx].key = val;
    }

    function updateRowLabel(rowIdx, val) {
        rows[rowIdx].label = val;
    }

    function updateRowKey(rowIdx, val) {
        rows[rowIdx].key = val;
    }

    function updateCell(rowIdx, colIdx, val) {
        if (!values[rowIdx]) values[rowIdx] = {};
        values[rowIdx][colIdx] = val;
    }

    function discard_size_chart() {
        closeModal('categoryAddModal');
    }

    function submit_size_chart() {
        const csrfToken = $('input[name="_token"]').val();

        const payload = {
            id: $('#size_chart_id').val() || null,
            title: $('#size-chart-title').val() || null,
            unit: $('#size-chart-unit').val() || null,
            columns: columns.map((c, idx) => ({
                temp_id: c.temp_id,
                key: c.key || null,
                label: c.label || '',
                sort_order: idx + 1
            })),
            rows: rows.map((r, idx) => ({
                temp_id: r.temp_id,
                key: r.key || null,
                label: r.label || '',
                sort_order: idx + 1
            })),
            values: []
        };

        rows.forEach((r, rowIdx) => {
            columns.forEach((c, colIdx) => {
                const val = (values[rowIdx] && values[rowIdx][colIdx]) ? values[rowIdx][colIdx] : '';
                payload.values.push({
                    row: r.temp_id,
                    column: c.temp_id,
                    value: val
                });
            });
        });

        $.ajax({
            url: "{{ URL::to('admin/product/size-charts/save') }}",
            type: 'POST',
            data: JSON.stringify(payload),
            processData: false,
            contentType: 'application/json',
            headers: {
                'X-CSRF-TOKEN': csrfToken
            },
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    window.location.reload();
                } else {
                    alert('There was an issue with the submission.');
                }
            },
            error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    }

    setInitialState();

    if (columns.length === 0) {
        columns = [
            { temp_id: uuid('c'), key: 'uk', label: 'UK', sort_order: 1 },
            { temp_id: uuid('c'), key: 'bust', label: 'Bust', sort_order: 2 },
            { temp_id: uuid('c'), key: 'waist', label: 'Waist', sort_order: 3 }
        ];
    }

    if (rows.length === 0) {
        rows = [
            { temp_id: uuid('r'), key: 'xs', label: 'XS', sort_order: 1 },
            { temp_id: uuid('r'), key: 's', label: 'S', sort_order: 2 },
            { temp_id: uuid('r'), key: 'm', label: 'M', sort_order: 3 }
        ];
    }

    renderGrid();
</script>
