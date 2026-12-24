<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\admin\SizeChart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SizeChartController extends Controller
{
    public function index()
    {
        $data['title'] = 'Size Charts';
        $data['charts'] = SizeChart::orderBy('id', 'desc')->get();

        return view('admin.pages.product.size_chart.size_chart', $data);
    }

    public function form_html(Request $request)
    {
        $data['form_id'] = $request->form_id;

        $chart = null;
        $payload = null;
        if (!empty($request->form_id)) {
            $chart = SizeChart::with(['columns', 'rows', 'values'])->where('id', $request->form_id)->first();
            if ($chart) {
                $payload = $this->buildPayload($chart);
            }
        }

        $data['payload'] = $payload;

        return view('admin.pages.product.size_chart.size_chart_form', $data);
    }

    public function list()
    {
        $charts = SizeChart::orderBy('id', 'desc')->get();

        return $this->sendResponse($charts, 'Size Chart List');
    }

    public function details(Request $request)
    {
        $chart = SizeChart::with(['columns', 'rows', 'values'])
            ->where('id', $request->id)
            ->first();

        if (!$chart) {
            return $this->sendError('Not found');
        }

        return $this->sendResponse($this->buildPayload($chart), 'Size Chart Details');
    }

    public function upsert(Request $request)
    {
        $request->validate([
            'id' => 'nullable|integer',
            'title' => 'nullable|string',
            'unit' => 'nullable|string',
            'columns' => 'array',
            'rows' => 'array',
            'values' => 'array',
        ]);

        $chart = DB::transaction(function () use ($request) {
            $chart = null;
            if ($request->id) {
                $chart = SizeChart::where('id', $request->id)->first();
            }

            if (!$chart) {
                $chart = SizeChart::create([
                    'title' => $request->title,
                    'unit' => $request->unit,
                ]);
            } else {
                $chart->title = $request->title;
                $chart->unit = $request->unit;
                $chart->save();

                $chart->values()->delete();
                $chart->rows()->delete();
                $chart->columns()->delete();
            }

            $columns = $request->input('columns', []);
            $rows = $request->input('rows', []);
            $values = $request->input('values', []);

            $colIdMap = [];
            foreach ($columns as $index => $col) {
                $created = $chart->columns()->create([
                    'key' => $col['key'] ?? null,
                    'label' => $col['label'] ?? '',
                    'sort_order' => $col['sort_order'] ?? $index,
                ]);
                $clientId = $col['temp_id'] ?? ($col['key'] ?? $created->id);
                $colIdMap[(string) $clientId] = $created->id;
            }

            $rowIdMap = [];
            foreach ($rows as $index => $row) {
                $created = $chart->rows()->create([
                    'key' => $row['key'] ?? null,
                    'label' => $row['label'] ?? '',
                    'sort_order' => $row['sort_order'] ?? $index,
                ]);
                $clientId = $row['temp_id'] ?? ($row['key'] ?? $created->id);
                $rowIdMap[(string) $clientId] = $created->id;
            }

            foreach ($values as $cell) {
                $rowKey = (string) ($cell['row'] ?? '');
                $colKey = (string) ($cell['column'] ?? '');

                if ($rowKey === '' || $colKey === '') {
                    continue;
                }

                $rowId = $rowIdMap[$rowKey] ?? null;
                $colId = $colIdMap[$colKey] ?? null;

                if (!$rowId || !$colId) {
                    continue;
                }

                $chart->values()->create([
                    'size_chart_row_id' => $rowId,
                    'size_chart_column_id' => $colId,
                    'value' => $cell['value'] ?? null,
                ]);
            }

            return SizeChart::with(['columns', 'rows', 'values'])->where('id', $chart->id)->first();
        });

        return $this->sendResponse($this->buildPayload($chart), 'Size Chart Saved');
    }

    public function delete($id)
    {
        $chart = SizeChart::where('id', $id)->first();
        if (!$chart) {
            return $this->sendError('Not found');
        }

        $chart->delete();

        return $this->sendResponse(true, 'Size Chart Deleted');
    }

    private function buildPayload(SizeChart $chart)
    {
        $cells = [];
        foreach ($chart->values as $v) {
            $cells[(string) $v->size_chart_row_id][(string) $v->size_chart_column_id] = $v->value;
        }

        return [
            'id' => $chart->id,
            'title' => $chart->title,
            'unit' => $chart->unit,
            'columns' => $chart->columns->map(function ($c) {
                return [
                    'id' => $c->id,
                    'key' => $c->key,
                    'label' => $c->label,
                    'sort_order' => $c->sort_order,
                ];
            })->values(),
            'rows' => $chart->rows->map(function ($r) use ($cells) {
                $rowCells = $cells[(string) $r->id] ?? [];

                $rowCellsObj = new \stdClass();
                foreach ($rowCells as $colId => $value) {
                    $rowCellsObj->{(string) $colId} = $value;
                }
                return [
                    'id' => $r->id,
                    'key' => $r->key,
                    'label' => $r->label,
                    'sort_order' => $r->sort_order,
                    'cells' => $rowCellsObj,
                ];
            })->values(),
        ];
    }
}
