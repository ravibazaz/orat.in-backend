<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SizeChartValue extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function chart()
    {
        return $this->belongsTo(SizeChart::class, 'size_chart_id');
    }

    public function row()
    {
        return $this->belongsTo(SizeChartRow::class, 'size_chart_row_id');
    }

    public function column()
    {
        return $this->belongsTo(SizeChartColumn::class, 'size_chart_column_id');
    }
}
