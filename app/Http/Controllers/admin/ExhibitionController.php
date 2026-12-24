<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\ExhibitionTravel;
use App\Models\ExhibitionCommission;
use App\Models\ExhibitionFees;
use App\Models\ExhibitionFood;
use App\Models\ExhibitionHotel;
use App\Models\ExhibitionOtherCurrier;
use App\Models\ExhibitionOtherFabrication;
use App\Models\ExhibitionOtherFabricationCharge;
use App\Models\ExhibitionOtherMiscExpenses;
use App\Models\ExhibitionOtherStall;
use App\Models\ExhibitionOtherpackagingMaterial;
use App\Models\admin\Exhibition;
use App\Models\admin\ExhibitionProduct;
use App\Models\admin\Category;
use App\Models\admin\Designer;
use App\Models\admin\ProductOccution;
use App\Models\admin\ProductColor;
use App\Models\admin\ProductSize;
use App\Models\admin\ExhibitionProductVariant;
use App\Models\admin\ExhibitionInventory;
use App\Models\Product;
use App\Models\User;
use App\Models\ExpenseDetail;
use App\Models\ExhibitionHotelPayment;
use App\Models\ExhibitionProductImage;
use App\Models\ExhibitionOrderProductCustomTailorDetail;
use App\Models\admin\ExhibitionOrder;
use App\Models\admin\ExhibitionOrderProduct;

use Auth;
use DB;
use File;
use Hash;
use App\Models\admin\Style;
use App\Models\admin\Pattern;
use App\Models\admin\Fabric;
use App\Models\admin\Edit;

class ExhibitionController extends Controller
{
    public function order_list(){
        $data['title']='order Lists';
        $order_query = DB::table('exhibition_orders')
            ->select('exhibition_orders.*', 'exhibition_order_products.product_id',  'users.name as user_name')
            ->join('exhibition_order_products', 'exhibition_order_products.order_id', '=', 'exhibition_orders.id')
            ->join('users', 'exhibition_orders.user_id', '=', 'users.id'); 
         $Order = $order_query->where('exhibition_order_products.product_id','!=','')->orderBy('exhibition_orders.id', 'desc')->get();
        $data['Order'] = $Order;
        return view('admin.pages.exhibition.order.order_list',$data);
    }
    public function order_customtailoreds(){
        $data['title']='order Lists';
        $data['Order'] = ExhibitionOrderProductCustomTailorDetail::with(['user','product'])->orderBy('id','DESC')->get();
        return view('admin.pages.exhibition.order.order_custom_tailored_list',$data);
    }
    public function order_details($order_id){
        $data['title']='order Add';
        $data['Order'] = ExhibitionOrder::with(['user','useraddress','orderproduct'])->where('id',$order_id)->first();
        $data['OrderProduct'] = ExhibitionOrderProduct::where('order_id',$order_id)->get();
        return view('admin.pages.exhibition.order.details',$data);
    }
    public function order_product_customer_details(Request $request){
        $data['custom_tailor'] = ExhibitionOrderProductCustomTailorDetail::where('id',$request->cus_tailor_id)->first();
        return view('admin.pages.exhibition.order.order_product_custom_tailor_details',$data);
    }
   
    //exhibition add....
    public function list(){
        $data['title']='Exhibition List';
        $data['exhibitionlist']=Exhibition::orderBy('id','DESC')->get();
        return view('admin.pages.exhibition.list',$data);
    }
    public function add_exhibition_form_html()
    {
        return view('admin.pages.exhibition.exhibition_form_html');
    }
    public function add_exhibition(Request $request){
        if ($request->exhibition_id !='') {
            $Exhibition = Exhibition::findOrFail($request->exhibition_id);
            $Exhibition->name = $request->name;
            $Exhibition->location = $request->location;
            $Exhibition->exhibition_date = $request->exhi_date;
            $Exhibition->update();
        } else {          
            $Exhibition = new Exhibition();
            $Exhibition->name = $request->name;
            $Exhibition->location = $request->location;
            $Exhibition->exhibition_date = $request->exhi_date;
            $Exhibition->save();
        }
        
        if ($Exhibition) {
            if ($request->exhibition_id !='') {
                return $this->sendResponse($Exhibition, 'Exhibition Updated Successfully');
            }else{
                return $this->sendResponse($Exhibition, 'Exhibition Added Successfully');
            }
            
        } 
        else{ 
            return $this->sendError('Insert Error.', ['error'=>'Exhibition is not inserted']);
        } 
    }
    public function edit_exhibition(Request $request)
    {
        $data['form_id'] = $form_id = $request->form_id;
        $data['editData'] = Exhibition::where('id', $form_id)->first();
        return view('admin.pages.exhibition.exhibition_form_html',$data);
    }
    public function delete($id){
        $data['exhibition'] = Exhibition::where('id',$id)->delete();
        return redirect()->back();
    }
    public function query(){
        $data['title']='Exhibition query';
        return view('admin.pages.exhibition.exhibition_query',$data);
    }

    //exhibition inventory create
    public function inventory(){
        $data['title']='Exhibition inventory';
        $data['inventory']=ExhibitionInventory::get();
        return view('admin.pages.exhibition.inventory.inventory',$data);
    }
    public function create_inventory()
    {
        $product_list = ExhibitionProduct::get();
        return view('admin.pages.exhibition.inventory.add',compact('product_list'));
    }
    public function store_inventory(Request $request)
    {
        DB::beginTransaction();
        try {
            
            $product_stock = ExhibitionProduct::where('id', $request->product_id)->get()->toArray();
            $after_main_stock='';
            if($request->adjustment=="Quantity Add")
            {
            $after_main_stock=($product_stock[0]['quantity'])+($request->quantity);
            }
            if($request->adjustment=="Transfer To Website")
            {
            $after_main_stock=($product_stock[0]['quantity'])-($request->quantity);
            
            $product_sku=Product::where('sku', 'like', '%' . $product_stock[0]['sku'] . '%')->get()->toArray();
            if(!empty($product_sku))
            {
            $stock=($request->quantity)+($product_sku[0]['quantity']);   
            $trsf_website=Product::where('id',$product_sku[0]['id'])->update([
                'quantity'=>$stock,
              ]);
            }else{
            return redirect('admin/exhibition/inventory')->with('success', 'Product is not available in website');
            }
            }
            
            $inventory=new ExhibitionInventory;
            $inventory->product_id=$request->product_id;
            $inventory->quantity=$request->quantity;
            $inventory->adjustment_type=$request->adjustment;
            $inventory->created_by=Auth::user()->id;
            $inventory->save();

            $stock_update=ExhibitionProduct::find($request->product_id);
            $stock_update->quantity=$after_main_stock;
            $stock_update->update();
            DB::commit();
            if($inventory){
            return redirect('admin/exhibition/inventory')->with('success', 'Product stock details is added');
            }else{
            return redirect('admin/exhibition/inventory')->with('success', 'Product stockdetails is not added');
            }
        }
        catch (\Exception $e) {
          // Rollback transaction
           DB::rollBack();

          //return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
         return redirect('admin/exhibition/inventory')->with('success', 'Product stockdetails is not Updated');
        }
    }
    public function getproductquantity($product_id)
    {
        $getproductquantity = ExhibitionProduct::where('id', $product_id)->get()->toArray();
        return response()->json($getproductquantity);
    }

    //exhibition user .........
    public function ExhibitionUserlist(){
        $data['title']='Exhibition  User';
        $data['exhibitionuser']=User::where('user_type','exhibition')->get();
        return view('admin.pages.exhibition.user.exhibitionuser_list',$data);
    }
    public function create_exhibition_user()
    {
        $exhibition=Exhibition::get();
        return view('admin.pages.exhibition.user.add',compact('exhibition'));
    }
    public function store_exhibition_user(Request $request)
    {
        $inputs = $request->all();
       
            $rule=array(
                'email' => 'required|email|max:25|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/|unique:users',
                 );       

        


         $validator = \Validator::make($inputs,$rule);
 
        if ($validator->fails())
        {
                return redirect()->back()->withErrors($validator->messages());
        } 
        $Ex_user = new User();
        $Ex_user->name = $request->user_name;
        $Ex_user->email = $request->email;
        $Ex_user->phone_no = $request->phoneno;
        $Ex_user->password = hash::make($request->password);
        $Ex_user->exhibition_id = $request->exhibition_id;
        $Ex_user->status = $request->status;
        $Ex_user->user_type = 'exhibition';
        $Ex_user->save();
        if($Ex_user){
            return redirect('admin/exhibition/user/list')->with('success', 'User details is added Successfully');
        }else{
            return redirect('admin/exhibition/user/list')->with('success', 'User details is not added');
 
        }
    }
    public function edit_exhibition_user($id)
    {
        $exhibition=Exhibition::get();
        $user=User::where('id',$id)->get();
        return view('admin.pages.exhibition.user.edit',compact('exhibition','user'));
    }
    public function update_exhibition_user(Request $request,$id)
    {
        $request->validate([
            "email" => "email|unique:users,email,".$id,
        ]);
        $Ex_user = User::find($id);
        $Ex_user->name = $request->user_name;
        $Ex_user->email = $request->email;
        $Ex_user->phone_no = $request->phoneno;
        $Ex_user->exhibition_id = $request->exhibition_id;
        $Ex_user->status = $request->status;
        $Ex_user->user_type = 'exhibition';
        $Ex_user->update();
        if($Ex_user){
            return redirect('admin/exhibition/user/list')->with('success', 'User details is updated Successfully');
        }else{
            return redirect('admin/exhibition/user/list')->with('success', 'User details is not updated');
 
        }
    }

    public function sales_create(){
        $data['title']='Exhibition Sales';
        return view('admin.pages.exhibition.exhibitionsales',$data);
    }
    public function sales_list(){
        $data['title']='Exhibition Sales';
        return view('admin.pages.exhibition.exhibitionsales_list',$data);
    }
    public function expense(){
        $data['title']='Exhibition expense';
        return view('admin.pages.exhibition.exhibitionexpense',$data);
    }

    /*public function model_list(){
        $data['title']='Exhibition model';

        $data['ExhibitionTravel'] = ExhibitionTravel::where('exhibition_type','model')->get();
        $data['ExhibitionCommission'] = ExhibitionCommission::where('exhibition_type','model')->get();
        $data['ExhibitionFees'] = ExhibitionFees::where('exhibition_type','model')->get();
        $data['ExhibitionFood'] = ExhibitionFood::where('exhibition_type','model')->get();
        $data['ExhibitionHotel'] = ExhibitionHotel::where('exhibition_type','model')->get();

        return view('admin.pages.exhibition.model_list',$data);
    }*/

    //exhibition product..........
    public function exhibition_product_list()
    {
        $exhibition_product=ExhibitionProduct::orderBy('id','DESC')->get();
        return view('admin.pages.exhibition.exhibition_product_list',compact('exhibition_product'));
    }

    public function add_exhibition_product()
    {
        $data['title'] = 'product Add';
       // $data['product_types'] = ProductType::where('created_by', Auth::user()->id)->get();
        $data['categories'] = Category::get();
        $data['designers'] = Designer::get();
        $data['occutions'] = ProductOccution::where('type','occution')->get();
        $data['colors'] = ProductColor::get();
        $data['sizes'] = ProductSize::get();
        $data['styles'] = Style::get();
        $data['fabrics'] = Fabric::get();
        $data['patterns'] = Pattern::get();
        $data['edits'] = Edit::get();
        return view('admin.pages.exhibition.add_exhibition_product', $data);
    }
    public function store_exhibition_product(Request $request)
    {
       
        // Begin transaction
        DB::beginTransaction();

        try {
            // Handle thumbnail image upload
            if ($request->hasFile('thumbail_image')) {
                $thumbnailImage = $request->file('thumbail_image');
                $thumbnailName = uniqid() . '_' . $thumbnailImage->getClientOriginalName();
                $thumbnailImage->move(public_path('uploads'), $thumbnailName);
                $thumbnailPath = media_url('uploads/' . $thumbnailName);
            }

            if ($request->hasFile('product_back_image')) {
                $thumbnailImage1 = $request->file('product_back_image');
                $thumbnailName1 = uniqid() . '_' . $thumbnailImage1->getClientOriginalName();
                $thumbnailImage1->move(public_path('uploads'), $thumbnailName1);
                $product_back_imagePath = media_url('uploads/' . $thumbnailName1);
            }

            // Handle cover image upload
            if ($request->hasFile('cover_image')) {
                $coverImage = $request->file('cover_image');
                $coverName = uniqid() . '_' . $coverImage->getClientOriginalName();
                $coverImage->move(public_path('uploads'), $coverName);
                $coverPath = media_url('uploads/' . $coverName);
            }
            
           $exhibition_product=new ExhibitionProduct;
           $exhibition_product->product_title=$request->product_title;
           $exhibition_product->prod_status=$request->prod_status;
           $exhibition_product->product_short_description=$request->product_short_description;
           $exhibition_product->sku=$request->productSku;
           $exhibition_product->discount=$request->discount;
           $exhibition_product->discount_type=$request->discount_type;
           $exhibition_product->description=$request->product_description;
           $exhibition_product->tax_enable = $request->has('tax_enable') ? $request->tax_enable : 0;
           $exhibition_product->category_id=$request->category_id;
           $exhibition_product->occasion_id=$request->occution_id;
           $exhibition_product->designer_id=$request->designer_id;
           $exhibition_product->style_id=$request->style_id;
           $exhibition_product->edit_id=$request->edit_id;
           $exhibition_product->pattern_id=$request->pattern_id;
           $exhibition_product->fabric_id=$request->fabric_id;          
           $exhibition_product->product_thumbail=$thumbnailName ?? null;
           $exhibition_product->product_back_image=$thumbnailName1 ?? null;
           $exhibition_product->cover_image=$coverName ?? null;
           $exhibition_product->created_by=Auth::user()->id;
           $exhibition_product->product_slug=strtolower(str_replace(' ', '-',$request->product_title));
           $exhibition_product->save();


            // Insert variants
            $sizes = $request->input('product_size_id', []);
            $colors = $request->input('product_color_id', []);
            $prices = $request->input('product_varient_price', []);
            $fitInfos = $request->input('product_fit_info', []);
            $distype = $request->input('product_varient_discount_type', []);
            $disamount = $request->input('product_varient_discount_amount', []);
            $product_price_enable = $request->input('product_price_enable', []);

            //for ($i = 0; $i < count($sizes); $i++) {
                foreach($sizes as $i=>$value){
                ExhibitionProductVariant::create([
                    'product_id' => $exhibition_product->id,
                    'product_size_id' => $sizes[$i] ?? null,
                    'product_color_id' => $colors[$i] ?? null,
                    'product_varient_price' => $prices[$i] ?? null,
                    'product_fit_info' => $fitInfos[$i] ?? null,
                    'discount_type' => $distype[$i] ?? null,
                    'discount_amount' => $disamount[$i] ?? null,
                    'product_price_enable' => $product_price_enable[$i] ?? null,
                ]);
            }
              // Handle multiple product images
              if ($request->hasFile('prouct_multiple_image')) {
                foreach ($request->file('prouct_multiple_image') as $image) {
                    $imageName = uniqid() . '_' . $image->getClientOriginalName();
                    $image->move(public_path('uploads'), $imageName);
                     $imagePath = media_url('uploads/' . $imageName);

                    ExhibitionProductImage::create([
                        'product_id' => $exhibition_product->id,
                        //'image_path' => $imagePath,
                        'image_name' => $imageName,
                    ]);
                }
            }


               // Commit transaction
               DB::commit();
            return redirect('admin/exhibition/exhibition_product_list')->with('success', 'Product details is added');
        } catch (\Exception $e) {
            // Rollback transaction
            DB::rollBack();

            // Surface the actual error message temporarily for debugging
            return redirect('admin/exhibition/exhibition_product_list')->with('success', 'Product details is not added: ' . $e->getMessage());
        }
    }
    public function edit_exhibition_product($id)
    {
        $data['form_id'] = $id;
        $form_id=$id;
        $data['editData'] = ExhibitionProduct::where('id', $id)->first();
        $data['product_varient']=ExhibitionProductVariant::where('product_id',$id)->get();
        $data['categories'] = Category::get();
        $data['designers'] = Designer::get();
        $data['colors'] = ProductColor::get();
        $data['sizes'] = ProductSize::get();
        $data['occutions'] = ProductOccution::where('type','occution')->get();
        $data['images'] = ExhibitionProductImage::where('product_id',$id)->get();
         $data['styles'] = Style::get();
        $data['fabrics'] = Fabric::get();
        $data['patterns'] = Pattern::get();
        $data['edits'] = Edit::get();
        return view('admin.pages.exhibition.edit_exhibition_product',$data);
    }


    public function update_exhibition_product_action($id,Request $request)
    {
        // Begin transaction

        DB::beginTransaction();
        try {
            $product_image=ExhibitionProduct::where('id', $id)->get()->toArray();
            // Handle thumbnail image upload
            if ($request->hasFile('thumbail_image')) {
                if(!empty($product_image[0]['product_thumbail'])){
                    $filePath=public_path('uploads/'.$product_image[0]['product_thumbail']);
                    // if($filePath){
                    // File::delete($filePath);
                    // }   
                }
                $thumbnailImage = $request->file('thumbail_image');
                $thumbnailName = uniqid() . '_' . $thumbnailImage->getClientOriginalName();
                $thumbnailImage->move(public_path('uploads'), $thumbnailName);
                $thumbnailPath = media_url('uploads/' . $thumbnailName);
            }

            if ($request->hasFile('product_back_image')) {
                if(!empty($product_image[0]['product_back_image'])){
                    $filePath=public_path('uploads/'.$product_image[0]['product_back_image']);
                    // if($filePath){
                    // File::delete($filePath);
                    // }   
                }
                $thumbnailImage1 = $request->file('product_back_image');
                $thumbnailName1 = uniqid() . '_' . $thumbnailImage1->getClientOriginalName();
                $thumbnailImage1->move(public_path('uploads'), $thumbnailName1);
                $product_back_imagePath = media_url('uploads/' . $thumbnailName1);
            }

            // Handle cover image upload
            if ($request->hasFile('cover_image')) {
                if(!empty($product_image[0]['cover_image'])){
                    $filePath=public_path('uploads/'.$product_image[0]['cover_image']);
                    // if($filePath){
                    // File::delete($filePath);
                    // }   
                }
                $coverImage = $request->file('cover_image');
                $coverName = uniqid() . '_' . $coverImage->getClientOriginalName();
                $coverImage->move(public_path('uploads'), $coverName);
                $coverPath = media_url('uploads/' . $coverName);
            }

           $exhibition_product=ExhibitionProduct::find($id);
           $exhibition_product->product_title=$request->product_title;
           $exhibition_product->prod_status=$request->prod_status;
           $exhibition_product->product_short_description=$request->product_short_description;
           $exhibition_product->sku=$request->productSku;
           $exhibition_product->discount=$request->discount;
           $exhibition_product->discount_type=$request->discount_type;
           $exhibition_product->description=$request->product_description;
           $exhibition_product->tax_enable = $request->has('tax_enable') ? $request->tax_enable : 0;
           $exhibition_product->category_id=$request->category_id;
           $exhibition_product->occasion_id=$request->occasion_id;
           $exhibition_product->designer_id=$request->designer_id;
           $exhibition_product->style_id=$request->style_id;
           $exhibition_product->edit_id=$request->edit_id;
           $exhibition_product->pattern_id=$request->pattern_id;
           $exhibition_product->fabric_id=$request->fabric_id;    
           $exhibition_product->product_thumbail=$thumbnailName ?? $request->thumbail_image_pre;
           $exhibition_product->product_back_image=$thumbnailName1 ?? $request->product_back_image_pre;
           $exhibition_product->cover_image=$coverName ?? $request->cover_image_pre;
           $exhibition_product->updated_by=Auth::user()->id;
           $exhibition_product->product_slug=strtolower(str_replace(' ', '-',$request->product_title));
           $exhibition_product->save();
          
                
            // Insert variants
            $sizes = $request->input('product_size_id', []);
            $colors = $request->input('product_color_id', []);
            $prices = $request->input('product_varient_price', []);
            $fitInfos = $request->input('product_fit_info', []);
            $distype = $request->input('product_varient_discount_type', []);
            $disamount = $request->input('product_varient_discount_amount', []);
            $product_price_enable = $request->input('product_price_enable', []);
            $vars=ExhibitionProductVariant::where('product_id',$id)->get()->toArray();
            $deletevar=ExhibitionProductVariant::where('product_id', $id)->delete(); 
            //for ($i = 0; $i < count($sizes); $i++) {
                foreach($sizes as $i=>$value){
                ExhibitionProductVariant::create([
                    'product_id' => $id,
                    'product_size_id' => $sizes[$i] ?? null,
                    'product_color_id' => $colors[$i] ?? null,
                    'product_varient_price' => $prices[$i] ?? null,
                    'product_fit_info' => $fitInfos[$i] ?? null,
                    'discount_type' => $distype[$i] ?? null,
                    'discount_amount' => $disamount[$i] ?? null,
                    'product_price_enable'=>$product_price_enable[$i] ?? null,
                ]);
            }

             // Handle multiple product images
             if ($request->hasFile('prouct_multiple_image')) {
                
                //$pro_images = ProductImage::where('product_id',$id)->delete();
                foreach ($request->file('prouct_multiple_image') as $image) {
                    $imageName = uniqid() . '_' . $image->getClientOriginalName(); 
                    $image->move(public_path('uploads'), $imageName);
                     $imagePath = media_url('uploads/' . $imageName);

                    ExhibitionProductImage::create([
                        'product_id' => $id,
                        //'image_path' => $imagePath,
                        'image_name' => $imageName,
                    ]);
                }
            }
           
            // Commit transaction
            DB::commit();

           // return response()->json(['success' => true, 'message' => 'Product added successfully']);
            return redirect('admin/exhibition/exhibition_product_list')->with('success', 'Product details is Updated');
        } catch (\Exception $e) {
            // Rollback transaction
            DB::rollBack();

            //return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            return redirect('admin/exhibition/exhibition_product_list')->with('success', 'Product details is not Updated');
        }
    }

    public function main_stock_transfer($id)
    {
        $data['product']=ExhibitionProduct::where('id',$id)->get();
        return view('admin.pages.exhibition.inventory.product_stock_transfer',$data);
    }
    public function store_main_stock_transfer($id,Request $request)
    {
        DB::beginTransaction();
        try {
        $product_stock = ExhibitionProduct::where('id', $id)->get()->toArray();
        $product_sku=Product::where('sku', 'like', '%' . $product_stock[0]['sku'] . '%')->get()->toArray();
        if(!empty($product_sku))
        {
        $stock=($request->transfer_stock)+($product_sku[0]['quantity']);   
        $trsf_website=Product::where('id',$product_sku[0]['id'])->update([
            'quantity'=>$stock,
        ]);

        $inventory=new ExhibitionInventory;
        $inventory->product_id=$id;
        $inventory->quantity=$request->transfer_stock;
        $inventory->adjustment_type='Transfer To Website';
        $inventory->created_by=Auth::user()->id;
        $inventory->save();
        
        $stock_update=ExhibitionProduct::find($id);
        $stock_update->quantity=($product_stock[0]['quantity'])-($request->transfer_stock);
        $stock_update->update();
        // Commit transaction
        DB::commit();
        return redirect('admin/exhibition/exhibition_product_list')->with('success', 'Stock transfer is successfully');
        }else{
        return redirect('admin/exhibition/exhibition_product_list')->with('success', 'Product is not available in website');
        }
    }
    catch (\Exception $e) {
        // Rollback transaction
        DB::rollBack();

        //return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        return redirect('admin/exhibition/exhibition_product_list')->with('success', 'Stock transfer is not successfully');
    }
    }

    public function getproductskucode($sku)
    {
        $getproductskucode=ExhibitionProduct::where('sku',$sku)->get()->toArray();
        return response()->json($getproductskucode);
    }

    public function image_delete(Request $request){
        $id = $request->input('id');
        $img_row = ExhibitionProductImage::where('id',$id)->first();
        $filePath=public_path('uploads/'.$img_row->image_name);   
        //unlink($imagePath);
        File::delete($filePath);
        $delete = ExhibitionProductImage::where('id',$id)->delete();
        if($delete > 0){
            $data['success'] = 1;
        }else{
            $data['error'] = 1;
        }
        return exit(json_encode($data));

    }


}
