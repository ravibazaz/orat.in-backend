<?php

namespace App\Http\Controllers\web_api;

use App\Http\Controllers\Controller;
use App\Models\Product;

class SizeChartApiController extends Controller
{
    public function byProduct($productId)
    {
        $product = Product::with(['sizeChart.columns', 'sizeChart.rows', 'sizeChart.values'])
            ->where('id', $productId)
            ->first();

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found',
            ], 404);
        }

        if (!$product->sizeChart) {
            return response()->json([
                'success' => true,
                'data' => null,
                'message' => 'No size chart assigned',
            ]);
        }

        $chart = $product->sizeChart;

        $cells = [];
        foreach ($chart->values as $v) {
            $cells[(int) $v->size_chart_row_id][(int) $v->size_chart_column_id] = $v->value;
        }

        $payload = [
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
                $rowCells = $cells[(int) $r->id] ?? [];
                return [
                    'id' => $r->id,
                    'key' => $r->key,
                    'label' => $r->label,
                    'sort_order' => $r->sort_order,
                    'cells' => $rowCells,
                ];
            })->values(),
        ];

        return response()->json([
            'success' => true,
            'data' => $payload,
            'message' => 'Size chart',
        ]);
    }
}
