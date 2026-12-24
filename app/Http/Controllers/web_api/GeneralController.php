<?php

namespace App\Http\Controllers\web_api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;
use App\Models\admin\Banner;
use App\Models\admin\Subbanner;
use App\Models\admin\Category;
use App\Models\Product;
use App\Models\admin\SubCategory;
use App\Models\admin\CmsSetting;
use App\Models\admin\ShopOnlineText;
use App\Models\admin\Designer;
use App\Models\admin\ProductColor;
use App\Models\admin\ProductSize;
use App\Models\admin\ProductOccution;
use App\Models\admin\Country;
use App\Models\admin\State;
use App\Models\admin\Blog;
use App\Models\admin\BookAppointmentImage;
use App\Models\admin\Edit;
use Carbon\Carbon;

class GeneralController extends Controller
{
    public function blog_list(Request $request)
    {
        $limit = $request->input('limit', 3);

        $blogs = Blog::orderBy('id', 'desc')->where('status', 'publish')
            ->limit($limit)
            ->get();

        $blogsd = array();
        $blogslist = array();
        foreach ($blogs as $key => $item) {
            $blogsd['blog_title'] = $item->blog_title;
            $blogsd['blog_slug'] = $item->blog_slug;
            $blogsd['blog_short_desc'] = substr($item->blog_short_desc, 0, 70);
            $blogsd['blog_desc_list'] = strip_tags(substr($item->blog_long_desc, 0, 150));
            $blogsd['blog_long_desc'] = strip_tags($item->blog_long_desc);
            $blogsd['blog_date'] = date('F j, Y', strtotime($item->created_at));
            $blogsd['id'] = $item->id;
            $blogsd['blog_thumb_img'] = media_url('upload/blog/' . $item->blog_thumb_img);
            $blogsd['blog_img'] = media_url('upload/blog/' . $item->blog_img);
            array_push($blogslist, $blogsd);
        }
        return response()->json([
            'success' => true,
            'data' => $blogslist,
            'message' => 'Blogs List'
        ], 200, [], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    }
    public function blog_details(Request $request)
    {
        $limit = $request->input('limit', 3);

        $blog = Blog::where('id', $request->blog_id)->first();
        if (!$blog) {
            return response()->json(['success' => false, 'data' => null, 'message' => 'Blog not found'], 404);
        }
        $blog->blog_date = date('F j, Y', strtotime($blog->created_at));
        $blog->blog_thumb_img = media_url('upload/blog/' . $blog->blog_thumb_img);
        $blog->blog_img = media_url('upload/blog/' . $blog->blog_img);
        $blog->blog_long_desc = $blog->blog_long_desc;
        return response()->json([
            'success' => true,
            'data' => $blog,
            'message' => 'Blog Details'
        ], 200, [], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    }
    public function banner_list()
    {
        // Active banners, and scheduled ones only inside their From–Until window (admin → Banner → Schedule banner)
        $Banner = Banner::shownNow()->orderBy('id', 'desc')->get();
        $bannerlist = [];
        $now = Carbon::now();

        foreach ($Banner as $item) {
            $timerEnabled = (bool) $item->timer_enabled;
            $timerDuration = (int) ($item->timer_duration ?: 3600);
            $timerEndsAt = $item->timer_ends_at ? Carbon::parse($item->timer_ends_at) : null;

            $timerActive = false;
            $remainingSeconds = 0;

            if ($timerEnabled && $timerEndsAt && $timerEndsAt->greaterThan($now)) {
                $timerActive = true;
                $remainingSeconds = $now->diffInSeconds($timerEndsAt);
            }

            // When timer is finished, clear timer payload so frontend can show blank countdown.
            $bannerlist[] = [
                'id' => $item->id,
                'title' => $item->title,
                'banner_image' => media_url('upload/banner/' . $item->banner_image),
                'url' => $item->url,
                'status' => $item->status ?? 'active',
                'timer_enabled' => $timerEnabled,
                'timer_duration' => $timerDuration,
                'timer_ends_at' => $timerActive ? $timerEndsAt->toIso8601String() : null,
                'timer_active' => $timerActive,
                'remaining_seconds' => $remainingSeconds,
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $bannerlist,
            'message' => 'Banner List'
        ]);
    }
    public function top_subbanner_list()
    {

        $Banner = Subbanner::where('position', 'top')->get();
        $banners = array();
        $bannerlist = array();
        foreach ($Banner as $key => $item) {
            $banners['banner_image'] = media_url('upload/subbanner/' . $item->img_file);
            $banners['position'] = $item->position;
            $banners['url'] = $item->url;
            array_push($bannerlist, $banners);
        }

        return response()->json([
            'success' => true,
            'data' => $bannerlist,
            'message' => 'Banner List'
        ]);
    }
    public function bottom_subbanner_list()
    {

        $Banner = Subbanner::where('position', 'bottom')->get();
        $banners = array();
        $bannerlist = array();
        foreach ($Banner as $key => $item) {
            $banners['banner_image'] = media_url('upload/subbanner/' . $item->img_file);
            $banners['position'] = $item->position;
            $banners['url'] = $item->url;
            array_push($bannerlist, $banners);
        }

        return response()->json([
            'success' => true,
            'data' => $bannerlist,
            'message' => 'Banner List'
        ]);
    }
    public function productColor()
    {
        $colors = ProductColor::withCount(['variants as products_count' => function ($query) {
            $query->select(DB::raw('count(distinct product_id)'));
        }])->get();

        return response()->json([
            'success' => true,
            'data' => $colors,
            'message' => 'Color List'
        ]);
    }

    /**
     * Colors that have at least one published product.
     * Returns color id, color name, and a product thumbnail.
     */
    public function productColorsWithImage()
    {
        $rows = DB::table('product_colors')
            ->join('product_variants', 'product_colors.id', '=', 'product_variants.product_color_id')
            ->join('products', 'product_variants.product_id', '=', 'products.id')
            ->where('product_colors.status', 'publish')
            ->where('products.prod_status', 'Published')
            ->whereNotNull('products.product_thumbail')
            ->where('products.product_thumbail', '!=', '')
            ->select(
                'product_colors.id as color_id',
                'product_colors.title as color_name',
                'products.id as product_id',
                'products.product_thumbail'
            )
            ->orderBy('product_colors.title', 'asc')
            ->get();

        // One entry per color (first matching product image)
        $colorslist = array();
        $seen = array();

        foreach ($rows as $item) {
            if (isset($seen[$item->color_id])) {
                continue;
            }
            $seen[$item->color_id] = true;

            $colorslist[] = [
                'color_id' => $item->color_id,
                'color_name' => $item->color_name,
                'product_thumbail' => media_url('uploads/' . $item->product_thumbail),
            ];
        }

        return response()->json([
            'success' => true,
            'data' => $colorslist,
            'message' => 'Color list with product images',
        ]);
    }

    public function productSize()
    {
        $sizes = ProductSize::select('product_sizes.*')
            ->selectSub(function ($query) {
                $query->from('product_variants')
                    ->join('products', 'product_variants.product_id', '=', 'products.id')
                    ->whereColumn('product_variants.product_size_id', 'product_sizes.id')
                    ->where('products.prod_status', 'Published')
                    ->selectRaw('COUNT(DISTINCT product_variants.product_id)');
            }, 'products_count')
            ->where('product_sizes.status', 'publish')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $sizes,
            'message' => 'Size List'
        ]);
    }
    public function ProductOccutionList(Request $request)
    {
        if ($request->occ_stat) {
            if ($request->occ_stat == 'shop_byocc') {
                $occasions = ProductOccution::where('home_positions', 'shop_byocc')->where('type', 'occution')->where('status', 'publish')->get();

                $occasionsd = array();
                $occasionslist = array();
                foreach ($occasions as $key => $item) {
                    $occasionsd['occution_slug'] = $item->occution_slug;
                    $occasionsd['title'] = $item->title;
                    $occasionsd['id'] = $item->id;
                    $occasionsd['thumbnail'] = media_url('upload/occasion/' . $item->thumbnail);
                    $occasionsd['products_count'] = Product::where('prod_status', 'Published')
                        ->whereRaw('FIND_IN_SET(?, occution_id)', [(int) $item->id])
                        ->count();
                    array_push($occasionslist, $occasionsd);
                }

                return response()->json([
                    'success' => true,
                    'data' => $occasionslist,
                    'message' => 'Product Occution List',
                    'section_ttile' => CmsSetting::where('id', 17)->value('name')
                ]);
            }
        } else {
            $occasions = ProductOccution::where('type', 'occution')->where('status', 'publish')->get();

            $occasionsd = array();
            $occasionslist = array();
            foreach ($occasions as $key => $item) {
                $occasionsd['occution_slug'] = $item->occution_slug;
                $occasionsd['title'] = $item->title;
                $occasionsd['id'] = $item->id;
                $occasionsd['thumbnail'] = media_url('upload/occasion/' . $item->thumbnail);
                $occasionsd['products_count'] = Product::where('prod_status', 'Published')
                    ->whereRaw('FIND_IN_SET(?, occution_id)', [(int) $item->id])
                    ->count();
                array_push($occasionslist, $occasionsd);
            }

            return response()->json([
                'success' => true,
                'data' => $occasionslist,
                'message' => 'Product Occution List',
                'section_ttile' => CmsSetting::where('id', 17)->value('name')
            ]);
        }
    }
    public function category_list(Request $request)
    {
        $limit = $request->input('limit', 10);

        $categories = Category::where('show_home', '1')->where('status', 'publish')
            ->limit($limit)
            ->get();

        $categoriesd = array();
        $categorieslist = array();
        foreach ($categories as $key => $item) {
            $categoriesd['category_slug'] = $item->category_slug;
            $categoriesd['title'] = $item->title;
            $categoriesd['id'] = $item->id;
            $categoriesd['thumbnail'] = media_url('upload/category/' . $item->thumbnail);
            $categoriesd['cover'] = media_url('upload/category/' . $item->cover);
            $categoriesd['icon'] = media_url('upload/category/' . $item->icon);
            $categoriesd['products_count'] = Product::where('prod_status', 'Published')
                ->whereRaw('FIND_IN_SET(?, category_id)', [(int) $item->id])
                ->count();
            array_push($categorieslist, $categoriesd);
        }
        return response()->json([
            'success' => true,
            'data' => $categorieslist,
            'message' => 'Category List'
        ]);
    }

    public function home_last_chance_list(Request $request)
    {
        $limit = $request->input('limit', 10);

        $categories = Category::where('status', 'publish')
            ->where('home_positions', 'last_chance')
            ->withCount('products')
            ->limit($limit)
            ->get();
        $categoriesd = array();
        $categorieslist = array();
        foreach ($categories as $key => $item) {
            $categoriesd['category_slug'] = $item->category_slug;
            $categoriesd['title'] = $item->title;
            $categoriesd['id'] = $item->id;
            $categoriesd['thumbnail'] = media_url('upload/category/' . $item->thumbnail);
            array_push($categorieslist, $categoriesd);
        }
        return response()->json([
            'success' => true,
            'data' => $categorieslist,
            'message' => 'Last Chance List'
        ]);
    }
    public function home_celeb_musthave_list(Request $request)
    {
        $limit = $request->input('limit', 10);

        $categories = Category::where('status', 'publish')
            ->where('home_positions', 'cmust_have')
            ->withCount('products')
            ->limit($limit)
            ->orderBy('image_positions', 'asc')
            ->get();
        $categoriesd = array();
        $categorieslist = array();
        foreach ($categories as $key => $item) {
            $categoriesd['category_slug'] = $item->category_slug;
            $categoriesd['title'] = $item->title;
            $categoriesd['id'] = $item->id;
            $categoriesd['home_positions'] = $item->home_positions;
            $categoriesd['image_positions'] = $item->image_positions;
            $categoriesd['thumbnail'] = media_url('upload/category/' . $item->thumbnail);
            array_push($categorieslist, $categoriesd);
        }
        return response()->json([
            'success' => true,
            'data' => $categorieslist,
            'message' => 'Celeb must have List'
        ]);
    }


    public function designer_list(Request $request)
    {
        $limit = $request->input('limit', 10);
        if ($request->designer_stat) {
            if ($request->designer_stat == 'best_designers') {
                $designers = Designer::where('designer_status', 'publish')
                    ->where('home_positions', 'best_designers')
                    ->withCount('products')
                    ->limit($limit)
                    ->orderBy('image_positions', 'asc')
                    ->get();


                $designersd = array();
                $designerslist = array();
                foreach ($designers as $key => $item) {
                    $designersd['designer_name'] = $item->designer_name;
                    $designersd['id'] = $item->id;
                    $designersd['designer_thumbnail'] = media_url('upload/designer/' . $item->designer_thumbnail);
                    $designersd['designer_cover'] = media_url('upload/designer/' . $item->designer_cover);
                    $designersd['home_positions'] = $item->home_positions;
                    $designersd['image_positions'] = $item->image_positions;
                    array_push($designerslist, $designersd);
                }
                return response()->json([
                    'success' => true,
                    'data' => $designerslist,
                    'message' => 'Designer List'
                ]);
            }
        } else {
            $designers = Designer::where('designer_status', 'publish')
                ->withCount('products')
                ->limit($limit)
                ->get();


            $designersd = array();
            $designerslist = array();
            foreach ($designers as $key => $item) {
                $designersd['designer_name'] = $item->designer_name;
                $designersd['id'] = $item->id;
                $designersd['designer_thumbnail'] = media_url('upload/designer/' . $item->designer_thumbnail);
                $designersd['designer_cover'] = media_url('upload/designer/' . $item->designer_cover);
                array_push($designerslist, $designersd);
            }
            return response()->json([
                'success' => true,
                'data' => $designerslist,
                'message' => 'Designer List'
            ]);
        }
    }
    public function HomeShowhideList()
    {

        $cmslist = CmsSetting::get();

        return response()->json([
            'success' => true,
            'data' => $cmslist,
            'message' => 'Cms Settings List'
        ]);
    }
    public function shop_online_text()
    {
        $record = ShopOnlineText::first();
        return response()->json([
            'success' => true,
            'data' => [
                'content' => $record ? $record->content : '',
            ],
            'message' => 'Shop Online Text'
        ]);
    }
    public function country_list()
    {

        $Country = Country::get();
        $countries = array();
        $countrieslist = array();
        foreach ($Country as $key => $item) {
            $countries['id'] = $item->id;
            $countries['name'] = $item->name;
            array_push($countrieslist, $countries);
        }

        return response()->json([
            'success' => true,
            'data' => $countrieslist,
            'message' => 'Country List'
        ]);
    }
    public function state_list()
    {

        $Country = State::where('country_id', '101')->get();
        $countries = array();
        $countrieslist = array();
        foreach ($Country as $key => $item) {
            $countries['id'] = $item->id;
            $countries['name'] = $item->name;
            array_push($countrieslist, $countries);
        }

        return response()->json([
            'success' => true,
            'data' => $countrieslist,
            'message' => 'State List'
        ]);
    }

    public function book_appointment_image()
    {
        $bookAppointmentImage = BookAppointmentImage::first();

        if ($bookAppointmentImage && !empty($bookAppointmentImage->image_name)) {
            $imageData = [
                'id' => $bookAppointmentImage->id,
                'image_url' => media_url('upload/book_appointment/' . $bookAppointmentImage->image_name),
                'image_name' => $bookAppointmentImage->image_name,
                'created_at' => $bookAppointmentImage->created_at,
                'updated_at' => $bookAppointmentImage->updated_at
            ];

            return response()->json([
                'success' => true,
                'data' => $imageData,
                'message' => 'Book Appointment Image'
            ]);
        } else {
            return response()->json([
                'success' => false,
                'data' => null,
                'message' => 'No image found'
            ]);
        }
    }

    public function edit_list(Request $request)
    {
        $edits = Edit::with('campaign')->orderBy('id', 'desc')->get();

        $editsd = array();
        $editslist = array();

        foreach ($edits as $key => $item) {
            $editsd['id'] = $item->id;
            $editsd['title'] = $item->title;
            $editsd['slug'] = $item->slug;
            $editsd['campaign_id'] = $item->campaign_id;
            $editsd['campaign_title'] = ($item->campaign_id && $item->campaign) ? $item->campaign->campaign_title : null;
            $editsd['icon'] = $item->icon ? media_url('upload/edit/' . $item->icon) : null;
            $editsd['thumbnail'] = $item->thumbnail ? media_url('upload/edit/' . $item->thumbnail) : null;
            $editsd['cover'] = $item->cover ? media_url('upload/edit/' . $item->cover) : null;
            $editsd['status'] = $item->status;
            $editsd['created_at'] = $item->created_at;
            $editsd['updated_at'] = $item->updated_at;
            array_push($editslist, $editsd);
        }

        return response()->json([
            'success' => true,
            'data' => $editslist,
            'message' => 'Edit List'
        ]);
    }
}
