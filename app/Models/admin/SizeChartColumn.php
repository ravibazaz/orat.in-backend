<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SizeChartColumn extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function chart()
    {
        return $this->belongsTo(SizeChart::class, 'size_chart_id');
    }
}
