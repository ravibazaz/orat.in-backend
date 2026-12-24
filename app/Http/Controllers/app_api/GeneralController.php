<?php

namespace App\Http\Controllers\app_api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\admin\ProductColor;
use App\Models\admin\ProductSize;
use App\Models\admin\Category;
use App\Models\admin\ExhibitionProduct;
use App\Models\admin\ExhibitionProductVariant;
use App\Models\ExhibitionProductImage;
use App\Models\admin\ExhibitionCartTemp;
use App\Models\admin\ExhibitionCartProductTemp;
use App\Models\admin\ExhibitionCartproductCustomTailorDetail;
use App\Models\admin\ExhibitionOrderProduct;
use App\Models\admin\ExhibitionOrder;
use App\Models\admin\ExhibitionCustomer;
use App\Models\admin\ExhibitionOrderproductCustomTailorDetail;
use App\Models\User;
use App\Models\admin\Coupon;
use App\Http\Requests;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use DB;
use Validator;
use Session;
use File;
use Mail;
use JD\Cloudder\Facades\Cloudder;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use App\Models\admin\TaxSetting;
use App\Models\admin\UserAddress;
use App\Models\admin\ProductPriceSlab;
use App\Models\HomeScreenImage;

class GeneralController extends Controller
{
    public function category_list(Request $request){
        $categories = Category::where('status', 'publish')->get();
        $categoriesd=array();
        $categorieslist=array();
        foreach ($categories as $key=> $item){
             $categoriesd['id']=$item->id;  
             $categoriesd['title']=$item->title;
             array_push($categorieslist,$categoriesd);
        }
        return response()->json([
            'success' => true,
            'data' => $categorieslist,
            'message' => 'Category List'
        ]);
    }
    public function sizelist(){
        $sizes = ProductSize::where('status', 'publish')->get();
    
        return response()->json([
            'success' => true,
            'data' => $sizes,
            'message' => 'Size List'
        ]);
    }
    public function colorlist(){
        $color = ProductColor::where('status', 'publish')->get();
    
        return response()->json([
            'success' => true,
            'data' => $color,
            'message' => 'Color List'
        ]);
    }

    public function home_image()
    {
        $record = HomeScreenImage::where('status', 'active')->orderBy('id', 'desc')->first();
        $url = null;
        if ($record) {
            $base = rtrim(request()->getSchemeAndHttpHost(), '/');
            // Build URL with '/public' prefix to match server docroot configuration
            if (!empty($record->image_path)) {
                $cleanPath = ltrim($record->image_path, '/');
                if (strpos($cleanPath, 'public/') !== 0) {
                    $cleanPath = 'public/' . $cleanPath;
                }
                $url = $base . '/' . $cleanPath;
            } elseif (!empty($record->image_url)) {
                $abs = $record->image_url;
                // Normalize to include '/public' segment and correct base domain
                $parsed = parse_url($abs);
                $path = $parsed['path'] ?? '';
                if (strpos($path, '/public/') === false) {
                    $path = '/public' . (strpos($path, '/') === 0 ? $path : '/' . $path);
                }
                $url = $base . $path;
            }
        }
        return response()->json([
            'success' => true,
            'image_url' => $url,
            'message' => 'Home image'
        ]);
    }

    public function productlist(Request $request)
    {
        // Initialize the query builder
        $query = ExhibitionProduct::query();

        // Resolve size filter (supports size_id or size_label)
        $resolvedSizeId = null;
        if ($request->has('size_id') && !empty($request->input('size_id'))) {
            $resolvedSizeId = $request->input('size_id');
        } elseif ($request->has('size_label') && !empty($request->input('size_label'))) {
            $resolvedSizeId = \App\Models\admin\ProductSize::where('size', $request->input('size_label'))->value('id');
        }
        if (!empty($resolvedSizeId)) {
            $query->whereHas('variants', function ($q) use ($resolvedSizeId) {
                $q->where('product_size_id', $resolvedSizeId);
            });
        }

        // Resolve color filter (supports color_id, color_hex, or color_title)
        $resolvedColorId = null;
        if ($request->has('color_id') && !empty($request->input('color_id'))) {
            $resolvedColorId = $request->input('color_id');
        } elseif ($request->has('color_hex') && !empty($request->input('color_hex'))) {
            $hex = strtolower(trim($request->input('color_hex')));
            $resolvedColorId = \App\Models\admin\ProductColor::whereRaw('LOWER(color) = ?', [$hex])->value('id');
        } elseif ($request->has('color_title') && !empty($request->input('color_title'))) {
            $title = trim($request->input('color_title'));
            $resolvedColorId = \App\Models\admin\ProductColor::where('title', $title)->value('id');
        }
        if (!empty($resolvedColorId)) {
            $query->whereHas('variants', function ($q) use ($resolvedColorId) {
                $q->where('product_color_id', $resolvedColorId);
            });
        }

        // Filter by name or description
        if (!empty($request->input('name')) && $request->has('name')) {
            $query->where('product_title', 'LIKE', '%' . $request->input('name') . '%');
            $query->orwhere('product_short_description', 'LIKE', '%' . $request->input('name') . '%');
            $category_name=Category::where('title', 'LIKE', '%' . $request->input('name') . '%')->first();
            if($category_name){
            $query->orWhereRaw('FIND_IN_SET(?, category_id)', [(int) $category_name['id']]);
            }
        }

        // Filter by category IDs
        if (!empty($request->input('category_id')) && $request->has('category_id')) {
            $query->whereRaw('FIND_IN_SET(?, category_id)', [(int) $request->input('category_id')]);
        }

        $query->where('prod_status','Published');

        // Handle offset and limit
        $offset = $request->input('offset', 0);
        $limit = $request->input('limit', 10);
        $query->offset($offset)->limit($limit);

        // Get the results
        $products = $query->get();
        $totals=$products->count();
        $productsd=array();
        $productslist=array();
         foreach ($products as $key=> $item){            
             $productsd['product_thumbail']=media_url('uploads/'.$item->product_thumbail);
             $productsd['product_back_image']=media_url('uploads/'.$item->product_back_image);
             $productsd['cover_image']=media_url('uploads/'.$item->cover_image);
             $productsd['id']=$item->id;
             $productsd['product_id']=$item->id;
             $productsd['updated_at']=$item->updated_at;
             $productsd['created_at']=$item->created_at;
             $productsd['updated_by']=$item->updated_by;
             $productsd['created_by']=$item->created_by;
             $productsd['quantity']=$item->quantity;
             $productsd['prod_status']=$item->prod_status;
             //$productsd['video_url']=$item->video_url;
             $productsd['description']=$item->description;
             $productsd['product_slug']=$item->product_slug;
             $productsd['discount_type']=$item->discount_type;
             $productsd['discount']=$item->discount;
             $productsd['sku']=$item->sku;
             $productsd['designer_id']=$item->designer_id;
             $productsd['product_short_description']=$item->product_short_description;
             $productsd['product_title']=$item->product_title;
            // $productsd['sub_occution_id']=$item->sub_occution_id;
             $productsd['occution_id']=$item->occution_id;
            // $productsd['sub_category_id']=$item->sub_category_id;
             $productsd['category_id']=$item->category_id;
             $productsd['campaign_id']=$item->campaign_id;
              $prvarprice = ExhibitionProductVariant::where('product_id',$item->id)->where('product_price_enable',1)->orderBy('id', 'desc')->first();
          
              if(!empty($prvarprice)){
                $productsd['envpriceid']=$prvarprice->id;
                $productsd['price']=$prvarprice->product_varient_price;
                $productsd['product_fit_info']=$prvarprice->product_fit_info;
                $productsd['discount_type']=$prvarprice->discount_type;
                $discountamount=0;
                $saleprice=$prvarprice->product_varient_price;
                if($prvarprice->discount_type=='percentage'){
                 $discountamount=($prvarprice->product_varient_price*$prvarprice->discount_amount)/100;
                  $saleprice=$prvarprice->product_varient_price-$discountamount;
                }
                if($prvarprice->discount_type=='flat'){ 
                  $discountamount=$item->discount_amount;
                  $saleprice=$prvarprice->product_varient_price-$prvarprice->discount_amount;
                 }
                $productsd['discount_price']=$discountamount;
                $productsd['discount_amount']=$prvarprice->discount_amount;
                $productsd['saleprice']=round($saleprice,0); 

             }

             // Collect sizes and colors from variants so mobile can filter/display
             $variantRows = ExhibitionProductVariant::where('product_id', $item->id)->get();
             $sizeNames = [];
             $colorTitles = [];
             $colorHexes = [];
             foreach ($variantRows as $vr) {
                 if ($vr->product_size_id) {
                     $ps = ProductSize::where('id', $vr->product_size_id)->first();
                     if ($ps && !empty($ps->size)) $sizeNames[] = $ps->size;
                 }
                 if ($vr->product_color_id) {
                     $pc = ProductColor::where('id', $vr->product_color_id)->first();
                     if ($pc && !empty($pc->title)) $colorTitles[] = $pc->title;
                     if ($pc && !empty($pc->color)) $colorHexes[] = $pc->color;
                 }
             }
             $productsd['sizes'] = array_values(array_unique($sizeNames));
             $productsd['colors'] = array_values(array_unique($colorTitles));
             $productsd['color_hex'] = array_values(array_unique($colorHexes));

             array_push($productslist,$productsd);
         }

        // Get total count for pagination
        $total = ExhibitionProduct::count();

        return response()->json([
            'products' => $productslist,
            'total' => $totals,
            'offset' => $offset,
            'limit' => $limit,
            'hasMore' => ($offset + $limit) < $total,
            'message'=>'product list',
        ]);
    }
    public function checkProduct(Request $request){
        //$cart_id=$request->cart_id;
        $product_id=$request->product_id;
        $color_id=$request->color_id;
        $size_id=$request->size_id;
        $prvars = ExhibitionProductVariant::where('product_id',$request->product_id)->where('product_color_id',$request->color_id)->where('product_size_id',$request->size_id)->get()->count();
        if($prvars>0){
            $product = ExhibitionProduct::first('id',$request->product_id);
        $prvarprice = ExhibitionProductVariant::where('product_id',$request->product_id)->where('product_color_id',$request->color_id)->where('product_size_id',$request->size_id)->first();
        if(!empty($prvarprice)){
                $product->enablevarpriceid=$prvarprice->id;
                $product->price=$prvarprice->product_varient_price;
                $product->product_fit_info=$prvarprice->product_fit_info;
                $product->discount_type=$prvarprice->discount_type;
                $saleprice=$prvarprice->product_varient_price;
                $discountamount=0;
                if($prvarprice->discount_type=='percentage'){ 
                 $discountamount=($prvarprice->product_varient_price*$prvarprice->discount_amount)/100;
                  $saleprice=$prvarprice->product_varient_price-$discountamount;
                }
                if($prvarprice->discount_type=='flat'){ 
                  $discountamount=$item->discount_amount;
                  $saleprice=$prvarprice->product_varient_price-$prvarprice->discount_amount;
                 }
                $product->discount_amount=$prvarprice->discount_amount;
                $product->discount_price=$discountamount;
                $product->saleprice=round($saleprice,0);

             }
        return response()->json([
        'product' => $product,    
        'success' => true,
        'message' => 'Product available.'
        ]);
        }else{
        return response()->json([
        'success' => false,
        'message' => 'Product is not available.'
        ]);  
        } 
    }

    public function singleProduct(Request $request)
    {
        try {

            $product = ExhibitionProduct::first('id',$request->product_id);
            //dd(DB::getQueryLog());
            // Fetch similar products
             $productd = ExhibitionProduct::where('id',$request->product_id)->first();
             $product->id=$productd->id;
             $product->product_short_description=$productd->product_short_description;
             $product->description=$productd->description;
             $product->product_title=$productd->product_title;
             $product->quantity=$productd->quantity;
             $product->product_thumbail=media_url('uploads/'.$productd->product_thumbail);
             $product->product_back_image=media_url('uploads/'.$productd->product_back_image);
             $product->cover_image=media_url('uploads/'.$productd->cover_image);
             $primg=array();
             $primglist=array();
             $primglistdata=array();
             $primglistm=array();
             $primglist[]['image_name']=media_url('uploads/'.$productd->cover_image);
             $primglist[]['image_name']=media_url('uploads/'.$productd->product_back_image);
             $productimages = ExhibitionProductImage::where('product_id',$request->product_id)->get();
             if(!empty( $productimages)){
                foreach ($productimages as $key=> $item){ 
                if($item->image_name){                
                 $primg['image_name']=media_url('uploads/'.$item->image_name);
                 array_push($primglist,$primg);
             }                

                }
             }
             $prvar=array();
             $prvarlist=array();
             $productsizes=array();
             $productsz=array();
             $productcolors=array();
             $productcl=array();
             $prvars = ExhibitionProductVariant::where('product_id',$request->product_id)->get();
             if(!empty( $prvars)){
                foreach ($prvars as $key=> $item){               
                 $prvar['varid']=$item->id;
                 //$prvar['product_size_id']=$item->product_size_id;
                 //$prvar['product_color_id']=$item->product_color_id;
                 $prvar['product_price_enable']=$item->product_price_enable;
                 $prvar['price']=$item->product_varient_price;
                 $prvar['product_fit_info']=$item->product_fit_info;
                 $prvar['discount_type']=$item->discount_type;
                 $prvar['discount_amount']=$item->discount_amount;
                 $saleprice=$item->product_varient_price;
                 $discountamount=0;
                 if($item->discount_type=='percentage'){
                  $discountamount=($item->product_varient_price*$item->discount_amount)/100;
                  $saleprice=$item->product_varient_price-$discountamount;
                 }
                 if($item->discount_type=='flat'){
                  $discountamount=$item->discount_amount;
                  $saleprice=$item->product_varient_price-$item->discount_amount;
                 }
                 $prvar['discount_price']=$discountamount;
                 $prvar['saleprice']=round($saleprice,0);
                 $product_size = ProductSize::where('id',$item->product_size_id)->first();
                 $prvar['size']=$product_size->size;
                 $productsz['size_id']=$product_size->id;
                 $productsz['size']=$product_size->size;
                 $product_color = ProductColor::where('id',$item->product_color_id)->first();
                 $prvar['color']=$product_color->title;
                 $productcl['color_id']=$product_color->id;
                 $productcl['color']=$product_color->title;
                 $productcl['color_code']=$product_color->color;
                 array_push($productcolors,$productcl);
                 array_push($productsizes,$productsz); 
                 array_push($prvarlist,$prvar);  
                }
             }
             $prvarprice = ExhibitionProductVariant::where('product_id',$request->product_id)->where('product_price_enable',1)->orderBy('id', 'desc')->first();
             if(!empty($prvarprice)){
                $product->enablevarpriceid=$prvarprice->id;
                $product->price=$prvarprice->product_varient_price;
                $product->product_fit_info=$prvarprice->product_fit_info;
                $product->discount_type=$prvarprice->discount_type;
                $saleprice=$prvarprice->product_varient_price;
                $discountamount=0;
                if($prvarprice->discount_type=='percentage'){ 
                 $discountamount=($prvarprice->product_varient_price*$prvarprice->discount_amount)/100;
                  $saleprice=$prvarprice->product_varient_price-$discountamount;
                }
                if($prvarprice->discount_type=='flat'){ 
                  $discountamount=$item->discount_amount;
                  $saleprice=$prvarprice->product_varient_price-$prvarprice->discount_amount;
                 }
                $product->discount_amount=$prvarprice->discount_amount;
                $product->discount_price=$discountamount;
                $product->saleprice=round($saleprice,0);

             }
            $cartcount = ExhibitionCartProductTemp::where('product_id',$request->product_id)->where('user_id',$request->user_id)->get()->count();
            $cart_status=0;
            if($cartcount >0){
                $cart_status=1;
            }
            $product->cart_status=$cart_status;
    
            return response()->json([
                'product' => $product,
                'productimages' => $primglist,
                'productvariants' => $prvarlist, 
                'productsizes'=>$productsizes,
                'productcolors'=>$productcolors
                //'similar_products' => $similarProducts->isEmpty() ? [] : $similarProducts,
            ]);
        } catch (\Exception $e) {
            // Catch and return any exception with a 500 status code
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
    
    public function addcart(Request $request){ 
       
        $user_id=$request->user_id;
        //$exhibition_id=Auth::user()->exhibition_id;
        $varient_id=$request->varid;

        $cartcount = ExhibitionCartProductTemp::where('varient_id',$varient_id)->where('product_id',$request->product_id)->where('user_id',$user_id)->get()->count();
        // Allow duplicates for custom tailor submissions
        if($cartcount > 0 && empty($request->custom_tailor)){
            return response()->json([
            'success' => false,
            'message' => 'Product already added to cart'
            ]);

        }else{  
        $pro_varient=ExhibitionProductVariant::where('id',$varient_id)->first();
        
        /*$discountprice=0;
        $saleprices=$pro_varient->product_varient_price;
        if($pro_varient->discount_type=='percentage'){
            $discountprice=($pro_varient->product_varient_price*$pro_varient->discount_amount)/100;
            $saleprices=$pro_varient->product_varient_price-$discountprice;
        }
        if($pro_varient->discount_type=='flat'){
            $discountprice=$pro_varient->discount_amount;
            $saleprices=$pro_varient->product_varient_price-$discountprice;
        }*/

        $cartvalue=ExhibitionCartTemp::where('user_id',$user_id);
        $cartdata=$cartvalue->first();
        $cartcount= $cartvalue->get()->count();
        //if ($cartvalue->isNotEmpty()) {
        if($cartcount=== 0){
            $cartdata=new ExhibitionCartTemp;
            $cartdata->user_id=$user_id;
        }else{
        }
        $cartdata->save();
        

        $cartproduct = new ExhibitionCartProductTemp;        
        $cartproduct->product_id= $request->product_id;
        $cartproduct->user_id= $user_id;
        $cartproduct->cart_id=$cartdata->id;
        $cartproduct->varient_id= $varient_id;
        $cartproduct->quantity= 1;
        // $cartproduct->special_note=$request->special_note;    
        // $cartproduct->save();
        $cartproduct->special_note = $request->special_note;
// optional color fields from request
if ($request->has('product_color_id')) { $cartproduct->product_color_id = $request->product_color_id; }
if ($request->has('color_code')) { $cartproduct->color_code = $request->color_code; }
if ($request->has('color')) { $cartproduct->color = $request->color; }
$cartproduct->save();

        if($cartproduct){   
            
            if(!empty($request->custom_tailor) && isset($request->custom_tailor)){
                
             $custom_tailors=$request->custom_tailor;
             if(!empty($custom_tailors['unit_type'])){
             $custome_tailer=new ExhibitionCartproductCustomTailorDetail;
             $custome_tailer->cart_item_id=$cartproduct->id;
             $custome_tailer->cart_id=$cartdata->id;
             $custome_tailer->product_id=$request->product_id;
             $custome_tailer->varient_id=$varient_id;
             $custome_tailer->unit_type=$custom_tailors['unit_type'];
             $custome_tailer->shoulder=$custom_tailors['shoulder'] ?? null;  
             $custome_tailer->top_length=$custom_tailors['top_length'] ?? null;  
             $custome_tailer->bust=$custom_tailors['bust'] ?? null;  
             $custome_tailer->bottom_length=$custom_tailors['bottom_length'] ?? null;  
             $custome_tailer->armhole=$custom_tailors['armhole'] ?? null;
             $custome_tailer->front_length_depth=$custom_tailors['front_length_depth'] ?? null;
             $custome_tailer->sleeve_length=$custom_tailors['sleeve_length'] ?? null;
             $custome_tailer->crotch_length=$custom_tailors['crotch_length'] ?? null;
             $custome_tailer->bicep=$custom_tailors['bicep'] ?? null;
             $custome_tailer->back_neck_depth=$custom_tailors['back_neck_depth'] ?? null;
             $custome_tailer->eibow=$custom_tailors['eibow'] ?? ($custom_tailors['elbow'] ?? null);
             $custome_tailer->thigh_circumferences=$custom_tailors['thigh_circumferences'] ?? null;
             $custome_tailer->waist=$custom_tailors['waist'] ?? null;
             // additional fields (total 20)
             if(isset($custom_tailors['under_bust'])){ $custome_tailer->under_bust=$custom_tailors['under_bust']; }
             if(isset($custom_tailors['kurta_length'])){ $custome_tailer->kurta_length=$custom_tailors['kurta_length']; }
             if(isset($custom_tailors['knee_circumferences'])){ $custome_tailer->knee_circumferences=$custom_tailors['knee_circumferences']; }
             if(isset($custom_tailors['calf_circumferences'])){ $custome_tailer->calf_circumferences=$custom_tailors['calf_circumferences']; }
             if(isset($custom_tailors['lower_waist'])){ $custome_tailer->lower_waist=$custom_tailors['lower_waist']; }
             if(isset($custom_tailors['ankle_circumferences'])){ $custome_tailer->ankle_circumferences=$custom_tailors['ankle_circumferences']; }
             if(isset($custom_tailors['hip'])){ $custome_tailer->hip=$custom_tailors['hip']; }
             if(isset($custom_tailors['elbow'])){ $custome_tailer->elbow=$custom_tailors['elbow']; }
             $custome_tailer->save(); 
             }
            }
        }

        return response()->json([
            'success' => true,
            //'data' => $cartdata,
            'message' => 'Exhibition product added to cart successfully.'
        ]);
    }

    }
    public function remove_cart(Request $request)
    {
        if ($request->gift_id && $request->gift_id != '') {
            $dacrt['gift_id'] = $request->gift_id;
            $dacrt['user_id'] = $request->user_id;
            $data['cart'] = self::cart_update($dacrt);

            $cartproductdelect = ExhibitionCartProductTemp::where('gift_id', $request->gift_id)->where('user_id', $request->user_id)->delete();
            $json_resp['success'] = true;
            //$json_resp['data'] = $data;
            $json_resp['message'] = 'Gift Card Removed from cart successfully.';
            return response()->json($json_resp);
        } else {
            $dacrt['gift_id'] = '';
            $dacrt['varient_id'] = $request->varient_id;
            $dacrt['product_id'] = $request->product_id;
            $dacrt['user_id'] = $request->user_id;
            $data['cart'] = self::cart_update($dacrt);

            $cartproductdelect = ExhibitionCartProductTemp::where('product_id', $request->product_id)->where('user_id', $request->user_id)->delete();
            $json_resp['success'] = true;
            //$json_resp['data'] = $data;
            $json_resp['message'] = 'Product Removed from cart successfully.';
            return response()->json($json_resp);
        }
    }
    public function cart_update($data, $addPrice = false)
    {

        $cartqry = ExhibitionCartTemp::where('user_id', $data['user_id']);
        $cart = $cartqry->first();
        $cartqrycount = $cartqry->get()->count();
        $discountamount = 0;
        if ($data['gift_id'] && !empty($data['gift_id'])) {
            $cartproduct = ExhibitionCartProductTemp::where('gift_id', $data['gift_id'])->where('user_id', $data['user_id'])->first();
            $saleprice = $cartproduct->saleprice;
            $tax = TaxSetting::where('id', '1')->where('status', 'active')->first();
            if ($addPrice) {
                if (!empty($tax)) {
                    $tax_amount = ($saleprice * $tax->tax_amount) / 100;
                    $saleprice = $saleprice + $tax_amount;
                    $cart->tax_amount = $cart->tax_amount + $tax_amount;
                }
                $cart->discount = $cart->discount + round($discountamount, 0);
                $cart->sub_total = $cart->total_amount + $cartproduct->price;
                $cart->total_amount = $cart->total_amount + round($saleprice, 0);
                $cart->user_id = $data['user_id'];
                $cartProduct = new CartProduct();
                $cartProduct->gift_id = $data['gift_id'];
                $cartProduct->cart_id = $cart->id;
                $cartProduct->user_id = $data['user_id'];
                $cartProduct->price = $cartproduct->price;
                $cartProduct->saleprice = round($saleprice, 0);
                $cartProduct->quantity = 1;
                $cartProduct->amount = $saleprice;
                $cartProduct->discount_amount = $discountamount;
                $cartProduct->save();
            } else {
                if (!empty($tax)) {
                    $tax_amount = ($saleprice * $tax->tax_amount) / 100;
                    $saleprice = $saleprice + $tax_amount;
                    $cart->tax_amount = $cart->tax_amount - $tax_amount;
                }
                $cart->discount = $cart->discount - round($discountamount, 0);
                $cart->sub_total = $cart->total_amount - $cartproduct->price;
                $cart->total_amount = $cart->total_amount - round($saleprice, 0);
                $cart->user_id = $data['user_id'];
            }

            $cart->save();
        } else {
            $prvarprice = ExhibitionProductVariant::where('id', $data['varient_id'])->first();
            $saleprice = $prvarprice->product_varient_price;
            if ($prvarprice->discount_type == 'percentage') {
                $discountamount = ($prvarprice->product_varient_price * $prvarprice->discount_amount) / 100;
                $saleprice = $prvarprice->product_varient_price - $discountamount;
            }
            if ($prvarprice->discount_type == 'flat') {
                $discountamount = $prvarprice->discount_amount;
                $saleprice = $prvarprice->product_varient_price - $prvarprice->discount_amount;
            }
            $tax = TaxSetting::where('id', '1')->where('status', 'active')->first();

            if ($addPrice) {
                if (!empty($tax)) {
                    $tax_amount = ($saleprice * $tax->tax_amount) / 100;
                    $saleprice = $saleprice + $tax_amount;
                    $cart->tax_amount = $cart->tax_amount + $tax_amount;
                }
                $cart->discount = $cart->discount + round($discountamount, 0);
                $cart->sub_total = $cart->total_amount + $saleprice;
                $cart->total_amount = $cart->total_amount + round($saleprice, 0);
                $cart->user_id = $data['user_id'];
                $cartProduct = new CartProduct();
                $cartProduct->product_id = $prvarprice->product_id;
                $cartProduct->cart_id = $cart->id;
                $cartProduct->user_id = $data['user_id'];
                $cartProduct->varient_id = $data['varient_id'];
                $cartProduct->price = $prvarprice->product_varient_price;
                $cartProduct->saleprice = round($saleprice, 0);
                $cartProduct->quantity = 1;
                $cartProduct->amount = $saleprice;
                $cartProduct->discount_type = $prvarprice->discount_type;
                $cartProduct->discount_amount = $discountamount;
                $cartProduct->save();
            } else {
                if (!empty($tax)) {
                    $tax_amount = ($saleprice * $tax->tax_amount) / 100;
                    $saleprice = $saleprice + $tax_amount;
                    $cart->tax_amount = $cart->tax_amount - $tax_amount;
                }
                $cart->discount = $cart->discount - round($discountamount, 0);
                $cart->sub_total = $cart->total_amount - $prvarprice->product_varient_price;
                $cart->total_amount = $cart->total_amount - round($saleprice, 0);
                $cart->user_id = $data['user_id'];
            }

            $cart->save();
        }

        return $cart;
    }

    public function cartlist(Request $request){
        $user_id=$request->user_id;
        $cartvalue=ExhibitionCartTemp::where('user_id',$user_id)->get();
        $cartcount=$cartvalue->count();
       //print_r($cartvalue);die;
       
        if($cartcount >0){
        $cartitem=ExhibitionCartProductTemp::where('cart_id',$cartvalue[0]['id'])->get();
        $cartitemcount=$cartitem->count();
        if(!empty($cartitem)){
        $product=array();
        $productslist=array();
        $totalsaleprice=0;
        foreach($cartitem as $key=>$value) {
        $exproduct = ExhibitionProduct::where('id',$value['product_id'])->first();
       // print_r($productddata->id);
       // die('dd');
       $product['product_id']=$exproduct->id;
       $product['cart_id']=$value->cart_id;
       $product['cart_item_id']=$value->id;
       $product['quantity']=$value->quantity;
       $product['special_note']=$value->special_note;
       $product['product_short_description']=$exproduct->product_short_description;
       $product['product_title']=$exproduct->product_title;
       $product['product_thumbail']=media_url('uploads/'.$exproduct->product_thumbail);
       $product['product_back_image']=media_url('uploads/'.$exproduct->product_back_image);
       $product['cover_image']=media_url('uploads/'.$exproduct->cover_image);   
       $prvarprice = ExhibitionProductVariant::where('id',$value->varient_id)->first();
      if(!empty($prvarprice)){
       $product_size = ProductSize::where('id',$prvarprice->product_size_id)->first();
      if(!empty($product_size)){
       $product['size']=$product_size->size;
   }else{
    $product['size']='';
   }
   
}else{
    $product['size']='';
   }
   // include color info saved in cart item (if any)
$product['product_color_id'] = $value->product_color_id ?? null;
$product['color_code'] = $value->color_code ?? null;
$product['color'] = $value->color ?? null;
       if(!empty($prvarprice)){
          $product['varient_id']=$prvarprice->id;
          $product['price']=($prvarprice->product_varient_price);
          $product['product_fit_info']=$prvarprice->product_fit_info;
          $product['discount_type']=$prvarprice->discount_type;
          $product['discount_amount']=($prvarprice->discount_amount);
          $discountprice=0;
          $saleprice=$prvarprice->product_varient_price;
          if($prvarprice->discount_type=='percentage'){
           $discountprice=(($prvarprice->product_varient_price*$prvarprice->discount_amount)/100);
            $saleprice=($prvarprice->product_varient_price-$discountprice);
          }
          if($prvarprice->discount_type=='flat'){ 
            $discountprice=$prvarprice->discount_amount;
            $saleprice=($prvarprice->product_varient_price-$prvarprice->discount_amount);
           }
          $product['discount_price']=$discountprice;
          $product['saleprice']=round($saleprice,0);     
        }
        // $customtailor_details=ExhibitionCartproductCustomTailorDetail::where('cart_item_id',$value->id)->first();
        // $product['custom_tailer_id']=$customtailor_details['id'] ??null; 

        //add cart page select size ..............
        $product_var=array();
        $prlist=array();
        $prductvar = ExhibitionProductVariant::where('product_id',$value['product_id'])->get();
        if(!empty( $prductvar)){
           foreach ($prductvar as $key=> $pv){               
            $product_var['varientid']=$pv->id;
            $product_var['product_price_enable']=$pv->product_price_enable;
            $product_var['price']=$pv->product_varient_price;
            $product_var['product_fit_info']=$pv->product_fit_info;
            $product_var['discount_type']=$pv->discount_type;
            $product_var['discount_amount']=$pv->discount_amount;
            $saleprice=$pv->product_varient_price;
            $discountamount=0;
            if($pv->discount_type=='percentage'){
             $discountamount=($pv->product_varient_price*$pv->discount_amount)/100;
             $saleprice=$pv->product_varient_price-$discountamount;
            }
            if($pv->discount_type=='flat'){
             $discountamount=$pv->discount_amount;
             $saleprice=$pv->product_varient_price-$pv->discount_amount;
            }
            $product_var['discount_price']=$discountamount;
            $product_var['saleprice']=round($saleprice,0);
            $product_size = ProductSize::where('id',$pv->product_size_id)->first();
            
            if(!empty($product_size)){
       $product_var['size']=$product_size->size;
   }else{
    $product_var['size']='';
   }

            array_push($prlist,$product_var);  
           }
        }
        $product['productvariants']=$prlist;
        //add cart page select size ..............

        array_push($productslist,$product);

        // Calculate totals using current cart item's quantity (avoid inner loop variable shadowing)
        $qty = isset($value->quantity) ? max(1, (int)$value->quantity) : 1;
        $totalsaleprice += round($saleprice,0) * $qty;
        
        }

        
        $coupondetails=Coupon::where('id',$cartvalue[0]['coupon_id'])->first();
        if($coupondetails){
        if($coupondetails->coupon_type==0){
        $dis_type='flat';
        $discount_price=$coupondetails->discount;
        }else{
        $dis_type='percentage';
        $discount_price=($totalsaleprice*$coupondetails->discount)/100;
        }
        }

        $cartdetails=array(
            'id'=>$cartvalue[0]['id'],
            'user_id'=>$cartvalue[0]['user_id'],
            'coupon_id'=>$cartvalue[0]['coupon_id'],
            'coupon_code'=>$coupondetails->coupon_code ?? null,
            'coupon_dis_type'=>$dis_type ?? null,
            'coupon_discount_amount'=>$coupondetails->discount ?? 0,
            'discount_price'=>$discount_price ?? 0,
            'totalsaleprice'=>$totalsaleprice,
           // 'after_discount_sale_price'=>$totalsaleprice-$discount_price,
        );
        

        $data=array('cart_item'=>$productslist,'cartDetails'=>$cartdetails);
        

         return response()->json([
                'success' => true,
                'cartitemcount'=>$cartitemcount,
                // expose totals at top-level too for clients that expect it
                'totalsaleprice' => $totalsaleprice,
                'total_amount' => $totalsaleprice,
                'data' => $data,
                'message' => 'cart list.'
            ]); 
        }

        }else{
            return response()->json([
                'success' => true,
                'cartitemcount'=>0,
                'data' => '{}',
                'message' => 'Empty Cart.'
            ]); 
        }
    }

   

    public function cartitemquantityupdate(Request $request){
        //$cart_id=$request->cart_id;
        $cart_item_id=$request->cart_item_id;
        $cartitem=ExhibitionCartProductTemp::where('id',$cart_item_id)->where('user_id',Auth::user()->id)->first();
        if($cartitem){
        $cartitem->quantity=$request->quantity;
        $cartitem->save();
        return response()->json([
        'success' => true,
        'message' => 'item quantity updated done.'
        ]);
        }else{
        return response()->json([
        'success' => false,
        'message' => 'item quantity is not updated.'
        ]);  
        } 
    }

    public function changesize(Request $request){
        $var_id=$request->varientid;
        $cart_item_id=$request->cart_item_id;
        $cart_id=$request->cart_id;
        $prvar = ExhibitionProductVariant::where('id',$var_id)->first();
        $cartcount = ExhibitionCartProductTemp::where('varient_id',$var_id)->where('product_id',$prvar->product_id)->where('user_id',Auth::user()->id)->get()->count();
        if($cartcount >0)
        {
            return response()->json([
                'success' => false,
                'message' => 'product size already added to cart.'
            ]);  
        }else{
            $cartproduct_update = ExhibitionCartProductTemp::where('id', $cart_item_id)->where('user_id',Auth::user()->id)->first();
            $cartproduct_update->varient_id=$var_id;
            $cartproduct_update->quantity=1;
            $cartproduct_update->save();
            return response()->json([
                'success' => true,
                'message' => 'product size updated successfully.'
            ]);
        }
    }

    //cart item remove...............
    public function cartitemremove(Request $request){

    $cart_id=$request->cart_id;
    $cart_item_id=$request->cart_item_id;
    $cart_item=ExhibitionCartProductTemp::where('cart_id',$cart_id)->where('user_id',Auth::user()->id)->get()->count();
    if($cart_item){
    if($cart_item <= 1){
        $delete_item=ExhibitionCartProductTemp::where('id',$cart_item_id)->where('user_id',Auth::user()->id)->Delete();
        $delete_cart=ExhibitionCartTemp::where('id',$cart_id)->where('user_id',Auth::user()->id)->Delete();
    }else{
        $delete_item=ExhibitionCartProductTemp::where('id',$cart_item_id)->where('user_id',Auth::user()->id)->Delete();
    }
    return response()->json([
        'success' => true,
        'message' => 'Cart data remove successfully.'
    ]);
    }else{
        return response()->json([
        'success' => false,
        'message' => 'item not found.'
        ]); 
    }
    }

    //apply coupon.......
    public function applycoupon(Request $request){
        $cart_id=$request->cart_id;
        $searchcoupon=Coupon::where('coupon_code','LIKE','%'.$request->coupon_code .'%')->first();
        if(!empty($searchcoupon)){
        $cart=ExhibitionCartTemp::where('id',$cart_id)->first();
        if(empty($cart->coupon_id)){
        $cart->coupon_id=$searchcoupon->id;
        $cart->save();
        return response()->json([
            'success' => true,
            //'data'=>$searchcoupon,
            'message' => 'coupon added to cart.'
        ]);
        }else{
        return response()->json([
            'success' => false,
            'message' => 'already coupon added to cart.'
        ]);
        } 
        }else{
        return response()->json([
            'success' => false,
            'message' => 'coupon code not found.'
        ]); 

        }
       
    }

    //remove coupon...........
    public function removecoupon(Request $request){
        $cart_id=$request->cart_id;
        $cart=ExhibitionCartTemp::where('id',$cart_id)->where('user_id',Auth::user()->id)->first();
        if($cart){
        $cart->coupon_id=null;
        $cart->save();
        return response()->json([
        'success' => true,
        'message' => 'coupon code remove successfully.'
        ]);
        }else{
        return response()->json([
        'success' => false,
        'message' => 'not founds.'
        ]);
        }
    }

    public function placeorder(Request $request){

      /* echo "<pre>";
       print_r($request->all());
       cartDetails[cart_item][0][product_id]*/
         
        $cusdetail=json_decode($request->cusdetails);

        // Build customer details from address if available, otherwise from request (email/phone/name)
        $customer_details = new ExhibitionCustomer();
        $useradd = null;
        if ($request->address_id) {
            $useradd = UserAddress::find($request->address_id);
        }
        if(!empty($useradd)){
            $customer_details->name=$useradd->name;
            $customer_details->phone_no=$useradd->phone;
            $customer_details->email=$useradd->email;
            $customer_details->permanent_address=$useradd->permanent_address;
            $customer_details->delivery_address=$useradd->delivery_address;
            $customer_details->dob=$useradd->birth_date;
            $customer_details->anniversarydate=$useradd->anniversary_date;
        } else {
            $customer_details->name = $request->name ?? $request->customer_name ?? '';
            $customer_details->phone_no = $request->phone ?? $request->mobile ?? '';
            $customer_details->email = $request->email ?? '';
            $customer_details->permanent_address = $request->permanent_address ?? '';
            $customer_details->delivery_address = $request->delivery_address ?? '';
        }
        $customer_details->save();

        //$cartDetails=json_decode($request->cartDetails);


        $coupondis=0;
        $appliedcouponcode='';
        $total_discount=0;
        if($request->coupon_id){
        $searchcoupon=Coupon::where('id',$request->coupon_id)->first();
        if(!empty($searchcoupon)){
        if($searchcoupon->coupon_type=='1'){
        $coupondis=($request->cartTotalAmount*$searchcoupon->discount)/100;
        $total_discount=$total_discount+$coupondis;
        //$total_saleprice=$total_saleprice-$coupondis;
        }
        if($searchcoupon->coupon_type=='0'){ 
        $coupondis=$searchcoupon->discount;
        $total_discount=$total_discount+$coupondis;
        //$total_saleprice=$total_saleprice-$coupondis;
        }
        $appliedcouponcode=$searchcoupon->coupon_code; 
        }
        }

        // compute cart subtotal from current cart rows (resilient to client payload)
        $cartRows = ExhibitionCartProductTemp::where('user_id', $request->user_id)->get();
        $cart_sub_total = 0;
        foreach ($cartRows as $row) {
            $prvarprice = ExhibitionProductVariant::where('id', $row->varient_id)->first();
            if ($prvarprice) {
                $saleprice = $prvarprice->product_varient_price;
                if ($prvarprice->discount_type == 'percentage') {
                    $saleprice = $prvarprice->product_varient_price - (($prvarprice->product_varient_price * $prvarprice->discount_amount) / 100);
                }
                if ($prvarprice->discount_type == 'flat') {
                    $saleprice = $prvarprice->product_varient_price - $prvarprice->discount_amount;
                }
                $cart_sub_total += round($saleprice, 0) * max(1, (int) $row->quantity);
            }
        }


        $order = new ExhibitionOrder();
        $order->user_id = $request->user_id;
        $order->user_address_id = $request->address_id;
        $order->cus_id=$customer_details->id;
        // set only if column exists to avoid SQL error on environments without this column
        if (Schema::hasColumn('exhibition_orders', 'policy_urgent')) {
            $order->policy_urgent = $request->policy_urgent ?? 0;
        }
        // set date fields only if columns exist
        if (Schema::hasColumn('exhibition_orders', 'purchase_date')) {
            $order->purchase_date = $request->purchase_date;
        }
        if (Schema::hasColumn('exhibition_orders', 'extimated_delivery_date')) {
            $order->extimated_delivery_date = $request->extimated_delivery_date;
        }
        if (Schema::hasColumn('exhibition_orders', 'deliver_type')) {
            $order->deliver_type = $request->deliver_type;
        }
        if (Schema::hasColumn('exhibition_orders', 'coupon')) {
            $order->coupon = $request->coupon_id;
        }
        //$searchcoupon=Coupon::where('id',$cartDetails['coupon_id'])->first();
       // $order->discount=$searchcoupon->discount;
        $order->discount=$total_discount;
        $gst = (float) ($request->gst ?? 0);
        $shipping = (float) ($request->shipping_cost ?? 0);
        if (Schema::hasColumn('exhibition_orders', 'gst')) {
            $order->gst = $gst;
        }
        if (Schema::hasColumn('exhibition_orders', 'tax_amount')) {
            $order->tax_amount = $gst;
        }
        if (Schema::hasColumn('exhibition_orders', 'shipping_cost')) {
            $order->shipping_cost = $shipping;
        }
        if (Schema::hasColumn('exhibition_orders', 'sub_total')) {
            $order->sub_total = $cart_sub_total;
        } elseif (Schema::hasColumn('exhibition_orders', 'subtotal')) {
            $order->subtotal = $cart_sub_total;
        }
        //$order->total_amount = $cartDetails['cartTotalAmount']-$request->discount+$request->gst+$request->shipping_cost;
        $order->total_amount = $cart_sub_total - $total_discount + $gst + $shipping;
        $order->status = 'placed';
        $order->payment_method=$request->payment_method;
        if (Schema::hasColumn('exhibition_orders', 'payment_amount')) {
            $order->payment_amount = $request->filled('payment_amount') ? $request->payment_amount : $order->total_amount;
        }
        if (Schema::hasColumn('exhibition_orders', 'other_company_name')) {
            $order->other_company_name = $request->other_company_name;
        }
        if (Schema::hasColumn('exhibition_orders', 'special_note')) {
            $order->special_note = $request->special_note;
        }
        $order->save();

        // Generate order_number if the column exists and it's empty
        if (Schema::hasColumn('exhibition_orders', 'order_number') && empty($order->order_number)) {
            $order->order_number = 'EXH' . date('ymd') . str_pad((string)$order->id, 5, '0', STR_PAD_LEFT);
            $order->save();
        }

        // If no address_id provided, create a minimal address from request fields and link it
        if (empty($request->address_id) && Schema::hasColumn('exhibition_orders', 'user_address_id')) {
            $addr = new UserAddress();
            $addr->user_id = $request->user_id;
            $addr->name = $request->name ?? '';
            $addr->email = $request->email ?? '';
            $addr->phone = $request->phone ?? '';
            // map both permanent and delivery to available columns
            if (Schema::hasColumn($addr->getTable(), 'parmanent_address')) {
                $addr->parmanent_address = $request->permanent_address ?? $request->delivery_address ?? '';
            }
            if (Schema::hasColumn($addr->getTable(), 'permanent_address')) {
                $addr->permanent_address = $request->permanent_address ?? $request->delivery_address ?? '';
            }
            if (Schema::hasColumn($addr->getTable(), 'delivary_address')) {
                $addr->delivary_address = $request->delivery_address ?? $request->permanent_address ?? '';
            }
            if (Schema::hasColumn($addr->getTable(), 'delivery_address')) {
                $addr->delivery_address = $request->delivery_address ?? $request->permanent_address ?? '';
            }
            $addr->save();

            $order->user_address_id = $addr->id;
            if (Schema::hasColumn('exhibition_orders', 'user_bill_address_id')) {
                $order->user_bill_address_id = $addr->id;
            }
            $order->save();
        }

        //$cartitemDetails=$request->cart_item;
        $cartitemDetails =  ExhibitionCartProductTemp::where('user_id', $request->user_id)->get();
        //foreach($cartDetails['cartItems'] as $i => $ordprod)
        $custom_tailer_ids=0;
        foreach($cartitemDetails as $i => $ordprod)
        {
            $orderProduct = new ExhibitionOrderProduct();        
            $orderProduct->product_id= $ordprod['product_id'];
            $orderProduct->varient_id= $ordprod['varient_id'];
            $orderProduct->order_id= $order->id;
            // optional columns depending on schema
            if (Schema::hasColumn('exhibition_order_products', 'user_id')) {
                $orderProduct->user_id = Auth::user()->id;
            }
            if (Schema::hasColumn('exhibition_order_products', 'special_note')) {
                $orderProduct->special_note = $order->special_note;
            }
            //$orderProduct->custom_tailer_id= $ordprod['custom_tailer_id'];
            // derive pricing from variant (cart temp does not store price columns)
            $prvarprice = ExhibitionProductVariant::where('id', $ordprod['varient_id'])->first();
            $basePrice = 0; $salePrice = 0; $discountType = null; $discountAmt = 0; $qty = max(1, (int)$ordprod['quantity']);
            if ($prvarprice) {
                $basePrice = (float) $prvarprice->product_varient_price;
                $discountType = $prvarprice->discount_type;
                if ($discountType === 'percentage') {
                    $discountAmt = (float) $prvarprice->discount_amount;
                    $salePrice = $basePrice - (($basePrice * $discountAmt) / 100);
                } elseif ($discountType === 'flat') {
                    $discountAmt = (float) $prvarprice->discount_amount;
                    $salePrice = $basePrice - $discountAmt;
                } else {
                    $salePrice = $basePrice;
                }
            }
            $orderProduct->price = $basePrice;
            if (Schema::hasColumn('exhibition_order_products', 'discount_type')) {
                $orderProduct->discount_type = $discountType;
            }
            if (Schema::hasColumn('exhibition_order_products', 'discount')) {
                // store absolute discount per unit when column exists
                $orderProduct->discount = ($discountType === 'percentage') ? (($basePrice * $discountAmt) / 100) : ($discountType === 'flat' ? $discountAmt : 0);
            }
            $orderProduct->discount_amount = ($discountType === 'percentage') ? (($basePrice * $discountAmt) / 100) : ($discountType === 'flat' ? $discountAmt : 0);
            $orderProduct->saleprice = round($salePrice, 0);
            $orderProduct->quantity = $qty;
            if (Schema::hasColumn('exhibition_order_products', 'total_amount')) {
                $orderProduct->total_amount = round($salePrice, 0) * $qty;
            }
            $orderProduct->save();


            if(!empty($ordprod['custom_tailer_id'])){
                $custom_tailer_ids=1;
                $details=ExhibitionCartproductCustomTailorDetail::where('id',$ordprod['custom_tailer_id'])->first();
                $custome_tailer=new ExhibitionOrderProductCustomTailorDetail;
                $custome_tailer->order_item_id=$orderProduct->id;
                $custome_tailer->order_id=$orderProduct->order_id;
                $custome_tailer->product_id=$details->product_id;
                $custome_tailer->varient_id=$details->varient_id; 
                $custome_tailer->unit_type=$details->unit_type;
                $custome_tailer->shoulder=$details->shoulder;  
                $custome_tailer->top_length=$details->top_length;  
                $custome_tailer->bust=$details->bust;  
                $custome_tailer->bottom_length=$details->bottom_length;  
                $custome_tailer->armhole=$details->armhole;
                $custome_tailer->front_length_depth=$details->front_length_depth;
                $custome_tailer->sleeve_length=$details->sleeve_length;
                $custome_tailer->crotch_length=$details->crotch_length;
                $custome_tailer->bicep=$details->bicep;
                $custome_tailer->back_neck_depth=$details->back_neck_depth;
                $custome_tailer->eibow=$details->eibow;
                $custome_tailer->thigh_circumferences=$details->thigh_circumferences;
                $custome_tailer->waist=$details->waist;
                $custome_tailer->save(); 
                
            }
        }
        $deletecartdetails=ExhibitionCartTemp::where('user_id',Auth::user()->id)->where('id',$request->cartid)->delete();
        $deletecartProduct=ExhibitionCartProductTemp::where('user_id',Auth::user()->id)->where('cart_id',$request->cartid)->delete();
        if($custom_tailer_ids>0){
        $deletecustomtailor=ExhibitionCartproductCustomTailorDetail::where('cart_id',$request->cartid)->delete();
    }

        return response()->json([
            'success' => true,
            //'data' => $cartdata,
            'message' => 'Order Place Successfully.'
        ]);
    }



 public function addaddress(Request $request)
    {
        $validator = Validator::make($request->all(), [

            'mobileno' => 'required|min:10|max:10||regex:/[0-9]/|not_regex:/[a-z]/',
            

        ]);

        if ($validator->fails()) {
            $json_resp['status'] = false;
            $json_resp['message'] = $validator->errors()->all();
            return response()->json($json_resp);
        }

        $input = $request->all();
        if (!empty($input['address_id'])) {
            $user = UserAddress::findOrFail($input['address_id']);
        } else {
            $user = new UserAddress();
        }

        $user->user_id = $input['user_id'];
        $user->name = $input['name'];
        $user->email = $input['email'];
        $user->phone = $input['mobileno'];
        $user->parmanent_address = $input['parmanent_address'];
        $user->delivary_address = $input['delivary_address'];
        $user->birth_date = date('Y-m-d', strtotime($input['birth_date']));
        $user->anniversary_date = date('Y-m-d', strtotime($input['anniversary_date']));
        $user->save();

        $cartuser = ExhibitionCartTemp::where('user_id', $request->user_id)->first();
     
        $cartDetails = $request->input('carts');
        $total_saleprice = 0;
        $total_price = 0;
        $total_discount = 0;
        $total_tax_amount = 0;
        $discountamount = 0;
        $priced = 0;
        $saleprice=0;
        $cartcountd = ExhibitionCartProductTemp::where('user_id', $request->user_id)->get()->count();
        $cartDetails =  ExhibitionCartProductTemp::where('user_id', $request->user_id)->get();
        if ($cartcountd > 0) {
            foreach ($cartDetails as $key => $item) {
                if ($item->gift_id) {
                    $saleprice = $item->saleprice;
                    $priced = $item->price;
                } else {
                    $prvarprice = ExhibitionProductVariant::where('id', $item->varient_id)->first();
                    if (!empty($prvarprice)) {

                        $saleprice = $prvarprice->product_varient_price;
                        if ($prvarprice->discount_type == 'percentage') {
                            $discountamount = ($prvarprice->product_varient_price * $prvarprice->discount_amount) / 100;
                            $saleprice = $prvarprice->product_varient_price - $discountamount;
                        }
                        if ($prvarprice->discount_type == 'flat') {
                            $discountamount = $prvarprice->discount_amount;
                            $saleprice = $prvarprice->product_varient_price - $prvarprice->discount_amount;
                        }
                        $priced = $prvarprice->product_varient_price;
                    }
                    
                }
                $total_discount = $total_discount + round($discountamount, 0);
                $total_saleprice = $total_saleprice + round($saleprice, 0);
                $total_price = $total_price + $priced;
            }

            $priceSlab = ProductPriceSlab::where('min_price', '<=', $total_saleprice)->where('max_price', '>=', $total_saleprice)->first();
            $priceSlabdis = 0;
            if (!empty($priceSlab)) {
                if ($priceSlab->discount_type == 'Percentage') {
                    $priceSlabdis = ($total_saleprice * $priceSlab->discount_amount) / 100;
                    //$total_discount=$total_discount+$priceSlabdis;
                    $total_saleprice = $total_saleprice - $priceSlabdis;
                }
                if ($priceSlab->discount_type == 'Flat') {
                    $priceSlabdis = $priceSlab->discount_amount;
                    //$total_discount=$total_discount+$priceSlabdis;
                    $total_saleprice = $total_saleprice - $priceSlabdis;
                }
            }
            
            $tax_amount = 0;
            $tax = TaxSetting::where('id', '1')->where('status', 'active')->first();
            if (!empty($tax)) {
                $tax_amount = ($total_saleprice * $tax->tax_amount) / 100;
                $total_saleprice = $total_saleprice + $tax_amount;
            }
            $total_tax_amount = round($tax_amount, 2);

            if ($total_saleprice > 0) {




                $datacartd['total_discount']=$total_discount;
                $datacartd['total_amount']=$total_saleprice;
                $datacartd['total_price']=$total_price;
                $datacartd['price_slab_discount']=$priceSlabdis;
                $datacartd['total_tax_amount']=$total_tax_amount;
            } else {
            $total_discount=0;
            $total_saleprice=0;
            }
        } else {
            $total_discount=0;
            $total_saleprice=0;
            
        }
        $datacartd['total_discount']=$total_discount;
        $datacartd['total_amount']=$total_saleprice;
        $datacartd['total_price']=$total_price;
        $datacartd['price_slab_discount']=$priceSlabdis;
        $datacartd['total_tax_amount']=$total_tax_amount;
        $datacartd['address']=$user;

        $json_resp['status'] = true;
        $json_resp['data'] = $datacartd;
        $json_resp['message'] = 'Address added successfully.';
        return response()->json($json_resp);
    }


   
    

    public function availablesizelist(Request $request){
        $cart_item_id=$request->cart_item_id;
        $cartitem=ExhibitionCartProductTemp::where('id',$cart_item_id)->where('user_id',$request->user_id)->first();
        $cart=ExhibitionCartTemp::where('id',$cart_id)->where('user_id',Auth::user()->id)->first();
        if($cart){
        $cart->coupon_id=null;
        $cart->save();
        return response()->json([
        'success' => true,
        'message' => 'coupon code remove successfully.'
        ]);
        }else{
        return response()->json([
        'success' => false,
        'message' => 'not founds.'
        ]);
        }
    }


 public function placeTailorOrder(Request $request)
{
    try {
        // Flatten measurements whether they come flat or nested under custom_tailor
        $mt = $request->input('custom_tailor', []) ?: [];
        $get = fn($k) => $request->input($k, $mt[$k] ?? null);

        // Build measurements map (20 fields)
        $measurements = [
            'shoulder' => $get('shoulder'),
            'top_length' => $get('top_length'),
            'bust' => $get('bust'),
            'bottom_length' => $get('bottom_length'),
            'under_bust' => $get('under_bust'),
            'kurta_length' => $get('kurta_length'),
            'armhole' => $get('armhole'),
            'front_length_depth' => $get('front_length_depth'),
            'sleeve_length' => $get('sleeve_length'),
            'crotch_length' => $get('crotch_length'),
            'bicep' => $get('bicep'),
            'back_neck_depth' => $get('back_neck_depth'),
            // Keep legacy eibow too, but also store elbow
            'eibow' => $get('eibow') ?? $get('elbow'),
            'elbow' => $get('elbow'),
            'thigh_circumferences' => $get('thigh_circumferences'),
            'waist' => $get('waist'),
            'knee_circumferences' => $get('knee_circumferences'),
            'calf_circumferences' => $get('calf_circumferences'),
            'lower_waist' => $get('lower_waist'),
            'ankle_circumferences' => $get('ankle_circumferences'),
            'hip' => $get('hip'),
            'unit_type' => $get('unit_type'),
        ];

        // Prepare row for your table schema
       // Prepare row for your table schema
$row = [
    'user_id' => $request->user_id ?? (Auth::user()->id ?? null),
    'product_id' => $request->product_id,
    'order_id' => $request->order_id ?? null, // optional, we’ll backfill if null
    'name' => $request->name ?? '',
    'email' => $request->email ?? '',
    'phone' => $request->phone ?? '',
    'measurements_json' => json_encode($measurements),
    'notes' => $request->special_note ?? $request->notes ?? '',
    'status' => 'placed',
    // ensure timestamps are written
    'created_at' => now(),
    'updated_at' => now(),
];

// Insert and get PK
$id = \DB::table('exhibition_order_product_custom_tailor_details')->insertGetId($row);

// If no order_id was provided, use the inserted id as a self reference
if (empty($row['order_id'])) {
    \DB::table('exhibition_order_product_custom_tailor_details')
      ->where('id', $id)
      ->update(['order_id' => $id, 'updated_at' => now()]);
}

return response()->json([
    'success' => true,
    'message' => 'Custom tailor order placed successfully.',
]);

        
    } catch (\Throwable $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
        ], 500);
    }
}
    
    

}