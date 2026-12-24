<?php

namespace App\Models\admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Campaign;

class Edit extends Model
{
    use HasFactory;
    public function campaign()
    {
        return $this->belongsTo(Campaign::class, 'campaign_id');
    }
}
