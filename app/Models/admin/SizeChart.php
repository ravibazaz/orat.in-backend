<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SizeChart extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function columns()
    {
        return $this->hasMany(SizeChartColumn::class, 'size_chart_id')->orderBy('sort_order');
    }

    public function rows()
    {
        return $this->hasMany(SizeChartRow::class, 'size_chart_id')->orderBy('sort_order');
    }

    public function values()
    {
        return $this->hasMany(SizeChartValue::class, 'size_chart_id');
    }
}
