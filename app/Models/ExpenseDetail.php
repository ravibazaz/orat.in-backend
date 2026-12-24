<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\admin\Exhibition;

class ExpenseDetail extends Model
{
    use HasFactory;
    protected $guarded = [];

    public function exhibition_name()
    {
        return $this->belongsTo(Exhibition::class, 'exhibition_id');
    }
    public function exhibitions()
    {
        return $this->belongsTo(Exhibition::class, 'exhibition_id');
    }
    public function organized_user()
    {
        return $this->belongsTo(User::class, 'organize_user');
    }
}
