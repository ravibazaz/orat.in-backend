<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Campaign;

class Pattern extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        // add other fields you want to allow
    ];
    public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'campaign_id');
    }
}
