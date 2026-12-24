<?php

namespace App\Models;

use App\Models\admin\Category;
use App\Models\admin\Designer;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\admin\Style;
use App\Models\admin\Edit;
use App\Models\admin\Pattern;
use App\Models\admin\Fabric;
use App\Models\admin\ProductOccution;
class Campaign extends Model
{
    use HasFactory;
    protected $fillable = [
        'campaign_title',
        'campaign_link',
        'mobile_cover',
        'icon',
    ];
    public function categories()
    {

        $instance =$this->hasMany(Category::class, 'campaign_id');
        $instance->getQuery()->where('status', 'publish');
        return $instance;
    }

    public function designers()
    {

        $instance =$this->hasMany(Designer::class, 'campaign_id');
        $instance->getQuery()->where('designer_status', 'publish');
        return $instance;
    }

    public function products()
    {
        return $this->hasMany(Product::class, 'campaign_id');
    }
     public function style()
    {

        $instance =$this->hasMany(Style::class, 'campaign_id');
        $instance->getQuery()->where('status', 'publish');
        return $instance;
    }
     public function edit()
    {
        $instance =$this->hasMany(Edit::class, 'campaign_id');
        $instance->getQuery()->where('status', 'publish');
        return $instance;

    }
     public function pattern()
    {
        $instance =$this->hasMany(Pattern::class, 'campaign_id');
        $instance->getQuery()->where('status', 'publish');
        return $instance;

    }
     public function fabric()
    {
        $instance =$this->hasMany(Fabric::class, 'campaign_id');
        $instance->getQuery()->where('status', 'publish');
        return $instance;

    }
    public function occasion()
    {
        $instance =$this->hasMany(ProductOccution::class, 'campaign_id');
        $instance->getQuery()->where('status', 'publish');
        return $instance;

    }
}
