<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\ExpenseDetail;

class ExhibitionFees extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function exhibition_expense_name()
    {
        return $this->belongsTo(ExpenseDetail::class,'expense_id');
    }
}
