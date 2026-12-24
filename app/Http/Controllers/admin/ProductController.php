<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\admin\Category;
use App\Models\admin\SubCategory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Config;
use Mail;
use File;
use App\Mail\ClientMail;
use App\Models\AddedProductType;
use App\Models\admin\Designer;
use App\Models\admin\ProductColor;
use App\Models\admin\ProductOccution;
use App\Models\admin\ProductSize;
use App\Models\admin\Style;
use App\Models\admin\Pattern;
use App\Models\admin\Fabric;
use App\Models\admin\Edit;
use App\Models\admin\SizeChart;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\ProductTags;
use App\Models\ProductType;
use App\Models\ProductVariant;
use App\Models\Campaign;
use App\Models\admin\Inventory;
//use App\Models\admin\ProductStock;
use App\Models\admin\ExhibitionProduct;
use App\Models\ProductColorImage;
use DB;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;


class ProductController extends Controller
{
    /**
     * Normalize form input (single value or array) into comma-separated IDs.
     */
    private function normalizeCommaIds($input): ?string
    {
        if (is_array($input)) {
            $ids = array_values(array_unique(array_filter(array_map('intval', $input))));
            return empty($ids) ? null : implode(',', $ids);
        }

        if ($input === null || $input === '') {
            return null;
        }

        $ids = array_values(array_unique(array_filter(array_map('intval', explode(',', (string) $input)))));
        return empty($ids) ? null : implode(',', $ids);
    }

    public function getSubCategories($category_id)
    {
        $subCategories = SubCategory::where('category_id', $category_id)->get();
        return response()->json($subCategories);
    }
    public function getSuboccution($occution_id)
    {
        $suboccution = ProductOccution::where('parent_id', $occution_id)->get();
        return response()->json($suboccution);
    }

    public function productList()
    {
        $data['title'] = 'product Lists';
        $product = Product::orderBy('id', 'DESC')->get();
        $data['product'] = $product;
        return view('admin.pages.product.product_list', $data);
    }

    public function addProduct()
    {
        $data['title'] = 'product Add';
        // $data['product_types'] = ProductType::where('created_by', Auth::user()->id)->get();
        $data['categories'] = Category::get();
        $data['designers'] = Designer::get();
        $data['colors'] = ProductColor::get();
        $data['sizes'] = ProductSize::get();
        $data['occutions'] = ProductOccution::where('type', 'occution')->get();
        $data['campaigns'] = Campaign::get();
        $data['styles'] = Style::get();
        $data['fabrics'] = Fabric::get();
        $data['patterns'] = Pattern::get();
        $data['edits'] = Edit::get();
        $data['size_charts'] = SizeChart::orderBy('id', 'desc')->get();
        return view('admin.pages.product.add_product', $data);
    }


    public function add_product_action(Request $request)
    {
        if ($request->has('details_banner')) {

            $validator = Validator::make($request->all(), [
                'details_banner' => 'required|dimensions:width=1700,height=150',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator->messages());
            }
        }

        // Begin transaction
        DB::beginTransaction();

        try {
            // Handle thumbnail image upload
            if ($request->hasFile('thumbail_image')) {
                $thumbnailImage = $request->file('thumbail_image');
                $thumbnailName = uniqid() . '_' . str_replace(' ', '', $thumbnailImage->getClientOriginalName());
                $thumbnailImage->move(public_path('uploads'), $thumbnailName);
                $thumbnailPath = media_url('uploads/' . $thumbnailName);
            }

            if ($request->hasFile('product_back_image')) {
                $thumbnailImage1 = $request->file('product_back_image');
                $thumbnailName1 = uniqid() . '_' . str_replace(' ', '', $thumbnailImage1->getClientOriginalName());
                $thumbnailImage1->move(public_path('uploads'), $thumbnailName1);
                $product_back_imagePath = media_url('uploads/' . $thumbnailName1);
            }

            // Handle cover image upload
            if ($request->hasFile('cover_image')) {
                $coverImage = $request->file('cover_image');
                $coverName = uniqid() . '_' . str_replace(' ', '', $coverImage->getClientOriginalName());
                $coverImage->move(public_path('uploads'), $coverName);
                $coverPath = media_url('uploads/' . $coverName);
            }
            // Handle details banner image upload
            if ($request->hasFile('details_banner')) {
                $detailsbannerImage = $request->file('details_banner');
                $detailsbannerName = uniqid() . '_' . str_replace(' ', '', $detailsbannerImage->getClientOriginalName());
                $detailsbannerImage->move(public_path('uploads'), $detailsbannerName);
                $detailsbannerPath = media_url('uploads/' . $detailsbannerName);
            }
            $readytoship_enable = 0;
            if ($request->has('readytoship_enable')) {
                $readytoship_enable = 1;
            }

            // Create the product
            $product = Product::create([
                'product_title' => $request->input('product_title'),
                'campaign_id' => $this->normalizeCommaIds($request->input('campaign_id')),
                'prod_status' => $request->input('prod_status'),
                'product_short_description' => $request->input('product_short_description'),
                'sku' => $request->input('productSku'),
                'video_url' => $request->input('video_url'),
                'discount' => $request->input('discount'),
                'discount_type' => $request->input('discount_type'),
                'note' => $request->input('note'),
                'component' => $request->input('component'),
                'fit' => $request->input('fit'),
                'care' => $request->input('care'),
                'description' => $request->input('product_description'),
                'shipping_information' => $request->input('shipping_information'),
                'readytoship_enable' => $readytoship_enable,
                'default_product_enable' => $request->input('default_product_enable'),
                //'exhibition_enable' => $request->input('exhibition_enable'),
                'tax_enable' => $request->input('tax_enable'),
                'feature_product_enable' => $request->input('feature_product_enable'),
                'todays_deal_enable' => $request->input('todays_deal_enable'),
                //'in_stock' => $request->input('in_stock'),
                'category_id' => $this->normalizeCommaIds($request->input('category_id')),
                'sub_category_id' => $request->input('sub_category_id'),
                'size_chart_id' => $request->input('size_chart_id'),
                'occution_id' => $this->normalizeCommaIds($request->input('occution_id')),
                'sub_occution_id' => $request->input('sub_occution_id'),
                'style_id' => $this->normalizeCommaIds($request->input('style_id')),
                'edit_id' => $this->normalizeCommaIds($request->input('edit_id')),
                'pattern_id' => $this->normalizeCommaIds($request->input('pattern_id')),
                'fabric_id' => $this->normalizeCommaIds($request->input('fabric_id')),
                'designer_id' => $this->normalizeCommaIds($request->input('designer_id')),
                /*'product_thumbail' => $thumbnailPath ?? null,
                'product_back_image' => $product_back_imagePath ?? null,
                'cover_image' => $coverPath ?? null,*/
                'product_thumbail' => $thumbnailName ?? null,
                'product_back_image' => $thumbnailName1 ?? null,
                'cover_image' => $coverName ?? null,
                'details_banner' => $detailsbannerName ?? null,
                'product_slug' => Product::uniqueSlug($request->input('product_title')), // unique: name, name-2, ...
                'created_by' => Auth::user()->id,
            ]);

            // Insert variants
            $sizes = $request->input('product_size_id', []);
            $colors = $request->input('product_color_id', []);
            $prices = $request->input('product_varient_price', []);
            $fitInfos = $request->input('product_fit_info', []);
            $distype = $request->input('product_varient_discount_type', []);
            $disamount = $request->input('product_varient_discount_amount', []);
            $product_price_enable = $request->input('product_price_enable', []);
            // $product_color_thumbnail = $request->input('product_color_thumbnail', []);
            //for ($i = 0; $i < count($sizes); $i++) {
            foreach ($sizes as $i => $value) {
                if ($request->hasFile('product_color_thumbnail')) {
                    $uploadedFiles = $request->file('product_color_thumbnail');
                    $uploadedPaths = [];

                    foreach ($uploadedFiles as $key => $file) {

                        if ($key == $i && $file->isValid()) {
                            $colorcoverName = uniqid() . '.' . $file->getClientOriginalExtension();
                            $file->move(public_path() . '/uploads/', $colorcoverName);
                            $colorcoverPath = media_url('uploads/' . $colorcoverName);
                        }
                    }
                }
                ProductVariant::create([
                    'product_id' => $product->id,
                    'product_size_id' => $sizes[$i] ?? null,
                    'product_color_id' => $colors[$i] ?? null,
                    'color_thumbnail' => $colorcoverName[$i] ?? null,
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
                    $imageName = uniqid() . '_' . str_replace(' ', '', $image->getClientOriginalName());
                    $image->move(public_path('uploads'), $imageName);
                    $imagePath = media_url('uploads/' . $imageName);

                    ProductImage::create([
                        'product_id' => $product->id,
                        //'image_path' => $imagePath,
                        'image_name' => $imageName,
                    ]);
                }
            }

            // Commit transaction
            DB::commit();

            // return response()->json(['success' => true, 'message' => 'Product added successfully']);
            return redirect('admin/product/list')->with('success', 'Product details is added');
        } catch (\Exception $e) {
            // Rollback transaction
            DB::rollBack();

            //return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            return redirect('admin/product/list')->with('success', 'Product details is not added');
        }
    }

    public function editProduct($id)
    {
        $data['form_id'] = $id;
        $form_id = $id;
        $data['editData'] = Product::where('id', $id)->first();
        $data['product_varient'] = ProductVariant::where('product_id', $id)->get();
        // $data['product_types'] = ProductType::where('created_by', Auth::user()->id)->get();
        $data['categories'] = Category::get();
        $data['designers'] = Designer::get();
        $data['colors'] = ProductColor::get();
        $data['sizes'] = ProductSize::get();
        $data['occutions'] = ProductOccution::where('type', 'occution')->get();
        $data['images'] = ProductImage::where('product_id', $id)->get();
        $data['campaigns'] = Campaign::get();
        $data['styles'] = Style::get();
        $data['fabrics'] = Fabric::get();
        $data['patterns'] = Pattern::get();
        $data['edits'] = Edit::get();
        $data['size_charts'] = SizeChart::orderBy('id', 'desc')->get();
        //$data['product_stock'] = ProductStock::where('product_id',$id)->get()->toArray();

        //dd($data);
        return view('admin.pages.product.edit_product', $data);
    }


    public function update_product_action($id, Request $request)
    {
        // Begin transaction
        if ($request->has('details_banner')) {

            $validator = Validator::make($request->all(), [
                'details_banner' => 'required|dimensions:width=1700,height=150',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator->messages());
            }
        }
        DB::beginTransaction();
        try {
            $product_image = Product::where('id', $id)->get()->toArray();
            // Handle thumbnail image upload
            if ($request->hasFile('thumbail_image')) {
                if (!empty($product_image[0]['product_thumbail'])) {
                    $filePath = public_path('uploads/' . $product_image[0]['product_thumbail']);
                    // if($filePath){
                    // File::delete($filePath);
                    // }
                }
                $thumbnailImage = $request->file('thumbail_image');
                $thumbnailName = uniqid() . '_' . str_replace(' ', '', $thumbnailImage->getClientOriginalName());
                $thumbnailImage->move(public_path('uploads'), $thumbnailName);
                $thumbnailPath = media_url('uploads/' . $thumbnailName);
            }

            if ($request->hasFile('product_back_image')) {
                if (!empty($product_image[0]['product_back_image'])) {
                    $filePath = public_path('uploads/' . $product_image[0]['product_back_image']);
                    // if($filePath){
                    // File::delete($filePath);
                    // }
                }
                $thumbnailImage1 = $request->file('product_back_image');
                $thumbnailName1 = uniqid() . '_' . str_replace(' ', '', $thumbnailImage1->getClientOriginalName());
                $thumbnailImage1->move(public_path('uploads'), $thumbnailName1);
                $product_back_imagePath = media_url('uploads/' . $thumbnailName1);
            }

            // Handle cover image upload
            if ($request->hasFile('cover_image')) {
                if (!empty($product_image[0]['cover_image'])) {
                    $filePath = public_path('uploads/' . $product_image[0]['cover_image']);
                    // if($filePath){
                    // File::delete($filePath);
                    // }
                }

                $coverImage = $request->file('cover_image');
                $coverName = uniqid() . '_' . str_replace(' ', '', $coverImage->getClientOriginalName());
                $coverImage->move(public_path('uploads'), $coverName);
                $coverPath = media_url('uploads/' . $coverName);
            }

            // Handle details banner image upload
            if ($request->hasFile('details_banner')) {
                if (!empty($product_image[0]['details_banner'])) {
                    $filePath = public_path('uploads/' . $product_image[0]['details_banner']);
                    // if($filePath){
                    // File::delete($filePath);
                    // }
                }

                $detailsbannerImage = $request->file('details_banner');
                $detailsbannerName = uniqid() . '_' . str_replace(' ', '', $detailsbannerImage->getClientOriginalName());
                $detailsbannerImage->move(public_path('uploads'), $detailsbannerName);
                $detailsbannerPath = media_url('uploads/' . $detailsbannerName);
            }
            $readytoship_enable = 0;
            if ($request->has('readytoship_enable')) {
                $readytoship_enable = 1;
            }

            $product = Product::where('id', $id)->update([
                'product_title' => $request->input('product_title'),
                'campaign_id' => $this->normalizeCommaIds($request->input('campaign_id')),
                'prod_status' => $request->input('prod_status'),
                'product_short_description' => $request->input('product_short_description'),
                'sku' => $request->input('productSku'),
                'video_url' => $request->input('video_url'),
                'discount' => $request->input('discount'),
                'discount_type' => $request->input('discount_type'),
                'note' => $request->input('note'),
                'component' => $request->input('component'),
                'fit' => $request->input('fit'),
                'care' => $request->input('care'),
                'description' => $request->input('product_description'),
                'shipping_information' => $request->input('shipping_information'),
                'readytoship_enable' => $readytoship_enable,
                'default_product_enable' => $request->input('default_product_enable'),
                //'exhibition_enable' => $request->input('exhibition_enable'),
                'tax_enable' => $request->input('tax_enable'),
                'feature_product_enable' => $request->input('feature_product_enable'),
                'todays_deal_enable' => $request->input('todays_deal_enable'),
                //'in_stock' => $request->input('in_stock'),
                'category_id' => $this->normalizeCommaIds($request->input('category_id')),
                'sub_category_id' => $request->input('sub_category_id'),
                'size_chart_id' => $request->input('size_chart_id'),
                'style_id' => $this->normalizeCommaIds($request->input('style_id')),
                'edit_id' => $this->normalizeCommaIds($request->input('edit_id')),
                'pattern_id' => $this->normalizeCommaIds($request->input('pattern_id')),
                'fabric_id' => $this->normalizeCommaIds($request->input('fabric_id')),
                'occution_id' => $this->normalizeCommaIds($request->input('occution_id')),
                'sub_occution_id' => $request->input('sub_occution_id'),
                'designer_id' => $this->normalizeCommaIds($request->input('designer_id')),
                'product_thumbail' => $thumbnailName ?? $request->thumbail_image_pre,
                'product_back_image' => $thumbnailName1 ?? $request->product_back_image_pre,
                'cover_image' => $coverName ?? $request->cover_image_pre,
                'details_banner' => $detailsbannerName ?? $request->details_banner_pre,
                'product_slug' => Product::uniqueSlug($request->input('product_title'), (int) $id), // keeps its slug unless the name changes
                'updated_by' => Auth::user()->id,
            ]);

            /*$product_stock = ProductStock::where('product_id', $id)->get()->toArray();
            if(empty($product_stock)){
                ProductStock::create([
                    'product_id' => $id,
                    'quantity' => $request->stock_quantity,
                    'remaining_stock' => $request->stock_quantity,
                ]);
                }else{
                    ProductStock::where('product_id',$id)->update([
                    'quantity'=>$request->stock_quantity,
                    'remaining_stock' => $request->stock_quantity,
                ]);

            }*/
            /* echo "<pre>";
            print_r($request->all()); */


            // Insert variants
            $sizes = $request->input('product_size_id', []);
            $colors = $request->input('product_color_id', []);
            $prices = $request->input('product_varient_price', []);
            $fitInfos = $request->input('product_fit_info', []);
            $distype = $request->input('product_varient_discount_type', []);
            $disamount = $request->input('product_varient_discount_amount', []);
            $product_price_enable = $request->input('product_price_enable', []);

            // Get all existing variant IDs for this product
            $existingVariantIds = ProductVariant::where('product_id', $id)->pluck('id')->toArray();
            
            // Get the variant IDs that are being submitted (keys of the sizes array)
            $submittedVariantIds = array_keys($sizes);
            
            // Find variants that need to be deleted (exist in DB but not in submitted form)
            $variantsToDelete = array_diff($existingVariantIds, $submittedVariantIds);
            
            // Delete variants that were removed from the form
            if (!empty($variantsToDelete)) {
                ProductVariant::whereIn('id', $variantsToDelete)->delete();
            }

            foreach ($sizes as $variantId => $sizeValue) {
                $colorcoverName = '';
                if ($request->hasFile('product_color_thumbnail')) {
                    $uploadedFiles = $request->file('product_color_thumbnail');
                    $uploadedPaths = [];

                    foreach ($uploadedFiles as $key => $file) {
                        if ($key == $variantId && $file->isValid()) {
                            $colorcoverName = uniqid() . '.' . $file->getClientOriginalExtension();
                            $file->move(public_path() . '/uploads/', $colorcoverName);
                            $colorcoverPath = media_url('uploads/' . $colorcoverName);
                        }
                    }
                }

                // Check if this is a new variant (ID starts with "new_") or an existing variant
                $isNewVariant = (is_string($variantId) && strpos($variantId, 'new_') === 0) || !is_numeric($variantId);
                
                if (!$isNewVariant) {
                    // This is an existing variant - try to update it
                    $checkVariant = ProductVariant::where('id', $variantId)->where('product_id', $id)->first();

                    if (isset($checkVariant) && $checkVariant->id > 0) {
                        // Update existing variant
                        if ($colorcoverName == '') {
                            $colorcoverName = $checkVariant->color_thumbnail;
                        }

                        ProductVariant::where('id', $checkVariant->id)->update([
                            'product_size_id' => $sizes[$variantId] ?? null,
                            'product_color_id' => $colors[$variantId] ?? null,
                            'color_thumbnail' => $colorcoverName ?? null,
                            'product_varient_price' => $prices[$variantId] ?? null,
                            'product_fit_info' => $fitInfos[$variantId] ?? null,
                            'discount_type' => $distype[$variantId] ?? null,
                            'discount_amount' => $disamount[$variantId] ?? null,
                            'product_price_enable' => isset($product_price_enable[$variantId]) && $product_price_enable[$variantId] == '1' ? 1 : 0,
                        ]);
                    } else {
                        // Variant ID doesn't exist - treat as new variant
                        $isNewVariant = true;
                    }
                }
                
                if ($isNewVariant) {
                    // Create new variant (for newly added variants)
                    ProductVariant::create([
                        'product_id' => $id,
                        'product_size_id' => $sizes[$variantId] ?? null,
                        'product_color_id' => $colors[$variantId] ?? null,
                        'color_thumbnail' => $colorcoverName ?? null,
                        'product_varient_price' => $prices[$variantId] ?? null,
                        'product_fit_info' => $fitInfos[$variantId] ?? null,
                        'discount_type' => $distype[$variantId] ?? null,
                        'discount_amount' => $disamount[$variantId] ?? null,
                        'product_price_enable' => isset($product_price_enable[$variantId]) && $product_price_enable[$variantId] == '1' ? 1 : 0,
                    ]);
                }
            }

            // Handle multiple product images
            if ($request->hasFile('prouct_multiple_image')) {

                //$pro_images = ProductImage::where('product_id',$id)->delete();
                foreach ($request->file('prouct_multiple_image') as $image) {
                    $imageName = uniqid() . '_' . str_replace(' ', '', $image->getClientOriginalName());
                    $image->move(public_path('uploads'), $imageName);
                    $imagePath = media_url('uploads/' . $imageName);

                    ProductImage::create([
                        'product_id' => $id,
                        //'image_path' => $imagePath,
                        'image_name' => $imageName,
                    ]);
                }
            }
            // Commit transaction
            DB::commit();

            // return response()->json(['success' => true, 'message' => 'Product added successfully']);
            return redirect('admin/product/list')->with('success', 'Product details is Updated');
        } catch (\Exception $e) {
            // Rollback transaction

            DB::rollBack();

            //return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            return redirect('admin/product/list')->with('success', 'Product details is not Updated');
        }
    }




    //----------------product type---------------
    public function productTypeList()
    {
        $data['title'] = 'product Type Lists';
        $data['producttype'] = ProductType::get();
        return view('admin.pages.product.product_type.product_Type_list', $data);
    }
    public function add_product_type_form_html()
    {
        $data['title'] = 'product Type Lists';
        $data['producttype'] = ProductType::get();
        return view('admin.pages.product.product_type.product_type_form_html', $data);
    }

    public function add_product_type(Request $request)
    {

        if ($request->edit_id != '') {

            $product_type = ProductType::findOrFail($request->edit_id);
            $product_type->name = $request->name;

            $product_type->updated_by = Auth::user()->id;

            $product_type->save();
        } else {
            $url = '';

            $product_type = new ProductType();
            $product_type->name = $request->name;
            $product_type->created_by = Auth::user()->id;

            $product_type->save();
        }

        if ($product_type) {
            return $this->sendResponse($product_type, 'product_type Added Successfully');
        } else {
            return $this->sendError('Insert Error.', ['error' => 'product_type is not inserted']);
        }
    }
    public function edit_product_type(Request $request)
    {

        $data['form_id'] = $form_id = $request->form_id;

        $data['editData'] = ProductType::where('id', $form_id)->first();

        return view('admin.pages.product.product_type.product_type_form_html', $data);
    }
    public function delete_product_type($id)
    {

        $data['category'] = ProductType::where('id', $id)->delete();
        return redirect()->back();
    }
    //------------------- Category --------
    public function category()
    {
        $data['title'] = 'product Add';
        $data['category'] = Category::get();
        return view('admin.pages.product.category.category', $data);
    }
    public function add_category_form_html()
    {

        return view('admin.pages.product.category.category_form_html');
    }

    public function add_category(Request $request)
    {

        if ($request->edit_id != '') {

            $category = Category::findOrFail($request->edit_id);
            $category->title = $request->title;
            if (isset($request->document) && !empty($request->document)) {
                if ($request->hasFile('document')) {
                    $c_image = $request->file('document');
                    $milisecond = round(microtime(true) * 1000);
                    $name = $c_image->getClientOriginalName();
                    $actual_name = str_replace(" ", "_", $name);
                    $uploadName = $milisecond . "_" . $actual_name;
                    $c_image->move(public_path() . '/upload/category/', $uploadName);
                    $url = media_url('upload/category/' . $uploadName);
                    $c_image = $uploadName;
                    $category->image = $url;
                }
            }
            $category->updated_by = Auth::user()->id;
            $category->status = $request->status;
            $category->save();
        } else {
            $url = '';
            if (isset($request->document) && !empty($request->document)) {
                if ($request->hasFile('document')) {
                    $c_image = $request->file('document');
                    $milisecond = round(microtime(true) * 1000);
                    $name = $c_image->getClientOriginalName();
                    $actual_name = str_replace(" ", "_", $name);
                    $uploadName = $milisecond . "_" . $actual_name;
                    $c_image->move(public_path() . '/upload/category/', $uploadName);
                    $url = media_url('upload/category/' . $uploadName);
                    $c_image = $uploadName;
                }
            }
            $category = new Category();
            $category->title = $request->title;
            $category->created_by = Auth::user()->id;
            $category->image = $url;
            $category->status = $request->status;
            $category->save();
        }

        if ($category) {
            return $this->sendResponse($category, 'category Added Successfully');
        } else {
            return $this->sendError('Insert Error.', ['error' => 'category is not inserted']);
        }
    }

    public function edit_category(Request $request)
    {

        $data['form_id'] = $form_id = $request->form_id;

        $data['editData'] = Category::where('id', $form_id)->first();

        return view('admin.pages.product.category.category_form_html', $data);
    }

    public function delete_category($id)
    {

        $data['category'] = Category::where('id', $id)->delete();
        return redirect()->back();
    }
    //-------------------End Category --------

    //------------------- Sub Category --------
    public function sub_category()
    {
        $data['title'] = 'product Add';
        $data['category'] = SubCategory::select('sub_categories.*', 'categories.title')->leftjoin('categories', 'categories.id', 'sub_categories.category_id')->get();
        return view('admin.pages.product.sub_category.sub_category', $data);
    }
    public function add_sub_category_form_html()
    {

        $data['category'] = Category::get();
        return view('admin.pages.product.sub_category.sub_category_form_html', $data);
    }

    public function add_sub_category(Request $request)
    {

        if ($request->edit_id != '') {

            $category = SubCategory::findOrFail($request->edit_id);
            $category->category_id = $request->category_id;
            $category->sub_title = $request->title;
            if (isset($request->document) && !empty($request->document)) {
                if ($request->hasFile('document')) {
                    $c_image = $request->file('document');
                    $milisecond = round(microtime(true) * 1000);
                    $name = $c_image->getClientOriginalName();
                    $actual_name = str_replace(" ", "_", $name);
                    $uploadName = $milisecond . "_" . $actual_name;
                    $c_image->move(public_path() . '/upload/category/', $uploadName);
                    $url = 'public/upload/category/' . $uploadName;
                    $c_image = $uploadName;
                    $category->sub_image = $url;
                }
            }
            $category->updated_by = Auth::user()->id;
            $category->status = $request->status;
            $category->save();
        } else {
            $url = '';
            if (isset($request->document) && !empty($request->document)) {
                if ($request->hasFile('document')) {
                    $c_image = $request->file('document');
                    $milisecond = round(microtime(true) * 1000);
                    $name = $c_image->getClientOriginalName();
                    $actual_name = str_replace(" ", "_", $name);
                    $uploadName = $milisecond . "_" . $actual_name;
                    $c_image->move(public_path() . '/upload/category/', $uploadName);
                    $url = 'public/upload/category/' . $uploadName;
                    $c_image = $uploadName;
                }
            }
            $category = new SubCategory();
            $category->category_id = $request->category_id;
            $category->sub_title = $request->title;
            $category->created_by = Auth::user()->id;
            $category->sub_image = $url;
            $category->status = $request->status;
            $category->save();
        }

        if ($category) {
            return $this->sendResponse($category, 'category Added Successfully');
        } else {
            return $this->sendError('Insert Error.', ['error' => 'category is not inserted']);
        }
    }

    public function edit_sub_category(Request $request)
    {

        $data['form_id'] = $form_id = $request->form_id;

        $data['editData'] = SubCategory::where('id', $form_id)->first();
        $data['category'] = Category::get();

        return view('admin.pages.product.sub_category.sub_category_form_html', $data);
    }

    public function delete_sub_category($id)
    {

        $data['category'] = SubCategory::where('id', $id)->delete();
        return redirect()->back();
    }
    //-------------------End Sub Category --------


    // public function sub_category(){
    //     $data['title']='product Add';
    //     return view('admin.pages.product.sub_category',$data);
    // }
    public function inventory()
    {
        $data['title'] = 'inventory Lists';
        $data['inventory'] = Inventory::with('product_details')->get();
        return view('admin.pages.product.inventory.inventory', $data);
    }
    public function create_inventory()
    {
        //$inventory_product=Inventory::pluck('product_id')->toArray();
        //$product_list = Product::whereNotIn('id', $inventory_product)->get();
        $product_list = Product::get();
        return view('admin.pages.product.inventory.add', compact('product_list'));
    }
    public function store_inventory(Request $request)
    {
        DB::beginTransaction();
        try {


            $product_stock = Product::where('id', $request->product_id)->get()->toArray();
            $after_stock = '';
            if ($request->adjustment == "Quantity Add Website") {
                $after_stock = ($product_stock[0]['quantity']) + ($request->quantity);
            }
            if ($request->adjustment == "Transfer To Exhibition") {
                $after_stock = ($product_stock[0]['quantity']) - ($request->quantity);
                $product_sku = ExhibitionProduct::where('sku', 'like', '%' . $product_stock[0]['sku'] . '%')->get()->toArray();
                if (!empty($product_sku)) {
                    $stock = ($request->quantity) + ($product_sku[0]['quantity']);
                    $trsf_website = ExhibitionProduct::where('id', $product_sku[0]['id'])->update([
                        'quantity' => $stock,
                    ]);
                } else {
                    return redirect('admin/product/inventory')->with('success', 'Product is not available in exhibition');
                }
            }
            $inventory = new Inventory;
            $inventory->product_id = $request->product_id;
            $inventory->quantity = $request->quantity;
            $inventory->adjustment_type = $request->adjustment;
            $inventory->created_by = Auth::user()->id;
            $inventory->save();

            $stock_update = Product::find($request->product_id);
            $stock_update->quantity = $after_stock;
            $stock_update->update();
            DB::commit();
            if ($inventory) {
                return redirect('admin/product/inventory')->with('success', 'Product stock details is added');
            } else {
                return redirect('admin/product/inventor')->with('success', 'Product stockdetails is not added');
            }
        } catch (\Exception $e) {
            // Rollback transaction
            DB::rollBack();

            //return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            return redirect('admin/product/list')->with('success', 'Product details is not Updated');
        }
    }

    public function product_price()
    {
        $data['title'] = 'product_price Lists';
        return view('admin.pages.product.product_price', $data);
    }

    public function image_delete(Request $request)
    {
        $id = $request->input('id');
        $img_row = ProductImage::where('id', $id)->first();
        $filePath = public_path('uploads/' . $img_row->image_name);
        //unlink($imagePath);
        File::delete($filePath);
        $delete = ProductImage::where('id', $id)->delete();
        if ($delete > 0) {
            $data['success'] = 1;
        } else {
            $data['error'] = 1;
        }
        return exit(json_encode($data));
    }

    public function main_stock_transfer($id)
    {
        $data['product'] = Product::where('id', $id)->get();
        //$data['stock']=ProductStock::where('product_id',$id)->get()->toArray();
        return view('admin.pages.product.inventory.product_stock_transfer', $data);
    }
    public function store_main_stock_transfer($id, Request $request)
    {
        DB::beginTransaction();
        try {
            $product_stock = Product::where('id', $id)->get()->toArray();
            $product_sku = ExhibitionProduct::where('sku', 'like', '%' . $product_stock[0]['sku'] . '%')->get()->toArray();
            if (!empty($product_sku)) {
                $stock = ($request->transfer_stock) + ($product_sku[0]['quantity']);
                $trsf_website = ExhibitionProduct::where('id', $product_sku[0]['id'])->update([
                    'quantity' => $stock,
                ]);

                $inventory = new Inventory;
                $inventory->product_id = $id;
                $inventory->quantity = $request->transfer_stock;
                $inventory->adjustment_type = 'Transfer To Exhibition';
                $inventory->created_by = Auth::user()->id;
                $inventory->save();

                $stock_update = Product::find($id);
                $stock_update->quantity = ($product_stock[0]['quantity']) - ($request->transfer_stock);
                $stock_update->update();
                // Commit transaction
                DB::commit();
                return redirect('admin/product/list')->with('success', 'Stock transfer is successfully');
            } else {
                return redirect('admin/product/list')->with('success', 'Product is not available in Exhibition');
            }
        } catch (\Exception $e) {
            // Rollback transaction
            DB::rollBack();

            //return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            return redirect('admin/product/list')->with('success', 'Stock transfer is not successfully');
        }
    }
    public function getproductquantity($product_id)
    {
        $getproductquantity = Product::where('id', $product_id)->get()->toArray();
        return response()->json($getproductquantity);
    }
    public function getproductskucode($sku)
    {
        $getproductskucode = Product::where('sku', $sku)->get()->toArray();
        return response()->json($getproductskucode);
    }

    public function uploadExcel()
    {
        return view('admin.pages.product.upload_excel');
    }

    public function uploadExcelAction(Request $request)
    {
        try {
            $file = $request->file('upload_excel_file');

            if (!$file) {
                return redirect()->back()->with('error', 'Please select a file to upload');
            }

            //get data from the uploaded Excel file without excel package
            $data = [];
            
            // Read file content and detect encoding
            $fileContent = file_get_contents($file->getRealPath());
            
            // Remove BOM if present
            $fileContent = preg_replace('/^\xEF\xBB\xBF/', '', $fileContent);
            
            // Detect delimiter (comma or semicolon)
            $firstLine = strtok($fileContent, "\n");
            $delimiter = ',';
            if (substr_count($firstLine, ';') > substr_count($firstLine, ',')) {
                $delimiter = ';';
            }
            
            // Save cleaned content to temp file
            $tempFile = tmpfile();
            fwrite($tempFile, $fileContent);
            rewind($tempFile);
            
            $rowCount = 0;
            $expectedColumns = 20; // Total expected columns in CSV (added Color column)
            $seenSKUs = []; // Track SKUs to avoid duplicates
            $headerDetected = false;
            
            while (($row = fgetcsv($tempFile, 0, $delimiter, '"', '"')) !== false) {
                // Skip completely empty rows
                if (empty(array_filter($row, function($value) { return $value !== null && trim($value) !== ''; }))) {
                    continue;
                }
                
                // Clean each cell value and remove line breaks
                $row = array_map(function($value) {
                    // Remove line breaks, carriage returns, and normalize spaces
                    $value = str_replace(["\r\n", "\r", "\n"], ' ', $value);
                    $value = preg_replace('/\s+/', ' ', $value);
                    return trim($value);
                }, $row);
                
                // First row detection (Header)
                if (!$headerDetected) {
                    // Check if first cell looks like "SKU" header
                    if (stripos($row[0], 'sku') !== false || strtoupper($row[0]) === 'SKU') {
                        $data['headers'] = $row;
                        $headerDetected = true;
                        continue;
                    }
                }
                
                // Data row validation
                if ($headerDetected) {
                    // Skip rows that don't have minimum columns
                    if (count($row) < 2) {
                        continue;
                    }
                    
                    $sku = isset($row[0]) ? trim($row[0]) : '';
                    $name = isset($row[1]) ? trim($row[1]) : '';
                    
                    // Validate SKU format (alphanumeric, hyphens, underscores only)
                    if (empty($sku) || strlen($sku) > 50 || !preg_match('/^[a-zA-Z0-9\-_]+$/', $sku)) {
                        continue;
                    }
                    
                    // Skip if SKU already seen (duplicate prevention)
                    if (isset($seenSKUs[$sku])) {
                        continue;
                    }
                    
                    // Skip if name is empty
                    if (empty($name)) {
                        continue;
                    }
                    
                    // Pad array to expected columns if needed
                    if (count($row) < $expectedColumns) {
                        $row = array_pad($row, $expectedColumns, '');
                    }
                    
                    // Only take first 19 columns
                    $row = array_slice($row, 0, $expectedColumns);
                    
                    $data['rows'][] = $row;
                    $seenSKUs[$sku] = true;
                }
                
                $rowCount++;
            }
            fclose($tempFile);
            
            // Check if file has data
            if ($rowCount === 0) {
                return redirect()->back()->with('error', 'The uploaded file is empty');
            }
            
            if (!isset($data['headers']) || empty($data['headers'])) {
                return redirect()->back()->with('error', 'Invalid file format: No headers found');
            }
            
            // Check if there are data rows (not just headers)
        if (!isset($data['rows']) || empty($data['rows'])) {
            return redirect()->back()->with('error', 'No data found in the file. Please add product data below the header row.');
        }

        // Prepare campaign lookup for validation
        $campaignLookup = [];
        $campaignNameList = [];
        $campaignCollection = Campaign::select('id', 'campaign_title')->get();
        foreach ($campaignCollection as $campaign) {
            $normalizedTitle = Str::upper(trim($campaign->campaign_title));
            $campaignLookup[$normalizedTitle] = $campaign->id;
            $campaignNameList[] = $campaign->campaign_title;
        }
        $campaignNameListString = !empty($campaignNameList) ? implode(', ', $campaignNameList) : 'No campaigns configured';
        
        // Prepare color lookup for validation
        $colorLookup = [];
        $colorNameList = [];
        $colorCollection = ProductColor::select('id', 'title')->get();
        foreach ($colorCollection as $color) {
            $normalizedColor = Str::upper(trim($color->title));
            $colorLookup[$normalizedColor] = $color->id;
            $colorNameList[] = $color->title;
        }
        $colorNameListString = !empty($colorNameList) ? implode(', ', $colorNameList) : 'No colors configured';

        if (isset($data['rows']) && !empty($data['rows'])) {
            // Process the imported data
            $processedCount = 0;
            $skippedCount = 0;
            
            foreach ($data['rows'] as $rowIndex => $row) {
                try {
                    // Ensure row is an array
                    if (!is_array($row)) {
                        $skippedCount++;
                        continue;
                    }
                    
                    // Skip empty rows
                    if (empty(array_filter($row, function($val) { return !empty(trim($val)); }))) {
                        $skippedCount++;
                        continue;
                    }
                    
                    // Safely get values with isset check AND null coalescing
                    $sku = isset($row[0]) ? trim($row[0]) : ''; 
                    $name = isset($row[1]) ? trim($row[1]) : ''; 
                    
                    // Skip rows without SKU or Name (required fields)
                    if (empty($sku) || empty($name)) {
                        $skippedCount++;
                        continue;
                    }
                    
                    // Skip if SKU contains only special characters or is corrupted
                    if (preg_match('/^[^a-zA-Z0-9\-_]+$/', $sku)) {
                        $skippedCount++;
                        continue;
                    }
                    
                $campaigns = isset($row[2]) ? trim($row[2]) : ''; 
                    $category = isset($row[3]) ? trim($row[3]) : ''; 
                    $occation = isset($row[4]) ? trim($row[4]) : ''; 
                    $style = isset($row[5]) ? trim($row[5]) : ''; 
                    $patern = isset($row[6]) ? trim($row[6]) : ''; 
                    $fabric = isset($row[7]) ? trim($row[7]) : ''; 
                    $design = isset($row[8]) ? trim($row[8]) : ''; 
                    $shortDescription = isset($row[9]) ? trim($row[9]) : ''; 
                    $description = isset($row[10]) ? trim($row[10]) : ''; 
                    $getThumbnail = isset($row[11]) ? trim($row[11]) : ''; 
                    $backThumbnail = isset($row[12]) ? trim($row[12]) : ''; 
                    $coverImage = isset($row[13]) ? trim($row[13]) : ''; 
                    $detailsBanner = isset($row[14]) ? trim($row[14]) : ''; 
                    $videoLink = isset($row[15]) ? trim($row[15]) : ''; 
                    $gstSizes = isset($row[16]) ? trim($row[16]) : ''; 
                    $color = isset($row[17]) ? trim($row[17]) : ''; 
                    $price = isset($row[18]) ? floatval($row[18]) : 0; 
                    $quantity = isset($row[19]) ? intval($row[19]) : 0; 

                $thumbnail = !empty($getThumbnail) ? explode(',', $getThumbnail) : [];

                $rowNumber = $rowIndex + 2; // +2 to account for header row

                // Validate campaign name against existing campaigns list
                $campaignId = null;
                if (!empty($campaigns)) {
                    $normalizedCampaign = Str::upper(trim($campaigns));
                    if (Str::contains($normalizedCampaign, ',')) {
                        throw new \Exception("Row {$rowNumber}: Only one campaign value is allowed. Found '{$campaigns}'.");
                    }
                    if (!array_key_exists($normalizedCampaign, $campaignLookup)) {
                        throw new \Exception("Row {$rowNumber}: Campaign '{$campaigns}' is invalid. Allowed values: {$campaignNameListString}");
                    }
                    $campaignId = $campaignLookup[$normalizedCampaign];
                }
                
                // Validate color name against existing colors list
                $colorId = null;
                if (!empty($color)) {
                    $normalizedColor = Str::upper(trim($color));
                    if (Str::contains($normalizedColor, ',')) {
                        throw new \Exception("Row {$rowNumber}: Only one color value is allowed. Found '{$color}'.");
                    }
                    if (!array_key_exists($normalizedColor, $colorLookup)) {
                        throw new \Exception("Row {$rowNumber}: Color '{$color}' is invalid. Allowed values: {$colorNameListString}");
                    }
                    $colorId = $colorLookup[$normalizedColor];
                }

                //create or exists category with campaign_id
                if (!empty($category)) {
                    $checkCategory = Category::where('title', $category)->where('campaign_id', $campaignId)->first();
                    if ($checkCategory) {
                        $categoryId = $checkCategory->id;
                    } else {
                        $newCategory = new Category();
                        $newCategory->title = $category;
                        $newCategory->status = 'publish';
                        $newCategory->campaign_id = $campaignId;
                        $newCategory->save();
                        $categoryId = $newCategory->id;
                    }
                } else {
                    $categoryId = null;
                }

                //create or exists occation with campaign_id
                if (!empty($occation)) {
                    $checkOccation = ProductOccution::where('title', $occation)->where('campaign_id', $campaignId)->first();
                    if ($checkOccation) {
                        $occationId = $checkOccation->id;
                    } else {
                        $newOccation = new ProductOccution();
                        $newOccation->title = str_replace(',', '/', $occation);
                        $newOccation->status = 'publish';
                        $newOccation->campaign_id = $campaignId;
                        $newOccation->save();
                        $occationId = $newOccation->id;
                    }
                } else {
                    $occationId = null;
                }

                //create or exists style with campaign_id
                if (!empty($style)) {
                    $checkStyle = Style::where('title', $style)->where('campaign_id', $campaignId)->first();
                    if ($checkStyle) {
                        $styleId = $checkStyle->id;
                    } else {
                        $newStyle = new Style();
                        $newStyle->title = $style;
                        $newStyle->status = 'publish';
                        $newStyle->slug = strtolower(str_replace(' ', '-', $style));
                        $newStyle->campaign_id = $campaignId;
                        $newStyle->save();
                        $styleId = $newStyle->id;
                    }
                } else {
                    $styleId = null;
                }

                //create or exists pattern with campaign_id
                if (!empty($patern)) {
                    $checkPattern = Pattern::where('title', $patern)->where('campaign_id', $campaignId)->first();
                    if ($checkPattern) {
                        $patternId = $checkPattern->id;
                    } else {
                        $newPattern = new Pattern();
                        $newPattern->title = $patern;
                        $newPattern->status = 'publish';
                        $newPattern->slug = strtolower(str_replace(' ', '-', $patern));
                        $newPattern->campaign_id = $campaignId;
                        $newPattern->save();
                        $patternId = $newPattern->id;
                    }
                } else {
                    $patternId = null;
                }

                //create or exists fabric with campaign_id
                if (!empty($fabric)) {
                    $checkFabric = Fabric::where('title', $fabric)->where('campaign_id', $campaignId)->first();
                    if ($checkFabric) {
                        $fabricId = $checkFabric->id;
                    } else {
                        $newFabric = new Fabric();
                        $newFabric->title = $fabric;
                        $newFabric->status = 'publish';
                        $newFabric->slug = strtolower(str_replace(' ', '-', $fabric));
                        $newFabric->campaign_id = $campaignId;
                        $newFabric->save();
                        $fabricId = $newFabric->id;
                    }
                } else {
                    $fabricId = null;
                }

                //create or exists design with campaign_id
                if (!empty($design)) {
                    $checkDesign = Designer::where('designer_name', $design)->where('campaign_id', $campaignId)->first();
                    if ($checkDesign) {
                        $designId = $checkDesign->id;
                    } else {
                        $newDesign = new Designer();
                        $newDesign->designer_name = $design;
                        $newDesign->designer_status = 'publish';
                        $newDesign->campaign_id = $campaignId;
                        $newDesign->save();
                        $designId = $newDesign->id;
                    }
                } else {
                    $designId = null;
                }

                //insert into product
                if (!empty($sku)) {
                    $checkSKU = Product::where('sku', $sku)->first();
                    if (!$checkSKU) {
                        $product = new Product();
                        $product->sku = $sku;
                        $product->product_title = $name;
                        $product->product_short_description = $shortDescription;
                        $product->description = $description;
                        $product->campaign_id = $campaignId;
                        $product->category_id = $categoryId;
                        $product->occution_id = $occationId;
                        $product->style_id = $styleId;
                        $product->pattern_id = $patternId;
                        $product->fabric_id = $fabricId;
                        $product->designer_id = $designId;
                        $product->product_thumbail = !empty($thumbnail) && isset($thumbnail[0]) ? trim($thumbnail[0]) : ''; // Assuming thumbnail is a URL or path
                        $product->product_back_image = $backThumbnail; // Assuming backThumbnail is a URL or path
                        $product->cover_image = $coverImage; // Assuming coverImage is a URL or path
                        $product->details_banner = $detailsBanner; // Assuming detailsBanner is a URL or path
                        $product->video_url = $videoLink; // Assuming videoUrl is a URL or path
                        $product->product_slug = Product::uniqueSlug($name);
                        $product->quantity = $quantity;
                        $product->prod_status = 'Published'; // Assuming default status is 'publish'
                        $product->save();

                        $productId = $product->id;
                        $processedCount++;
                    } else {
                        //update product data
                        $productUpdate = Product::where('sku', $sku)->first();
                        $productUpdate->product_title = $name;
                        $productUpdate->product_short_description = $shortDescription;
                        $productUpdate->description = $description;
                        $productUpdate->campaign_id = $campaignId;
                        $productUpdate->category_id = $categoryId;
                        $productUpdate->occution_id = $occationId;
                        $productUpdate->style_id = $styleId;
                        $productUpdate->pattern_id = $patternId;
                        $productUpdate->fabric_id = $fabricId;
                        $productUpdate->designer_id = $designId;
                        $productUpdate->product_thumbail = !empty($thumbnail) && isset($thumbnail[0]) ? trim($thumbnail[0]) : $productUpdate->product_thumbail; // Assuming thumbnail is a URL or path
                        $productUpdate->product_back_image = $backThumbnail; // Assuming backThumbnail is a URL or path
                        $productUpdate->cover_image = $coverImage; // Assuming coverImage is a URL or path
                        $productUpdate->details_banner = $detailsBanner; // Assuming detailsBanner is a URL or path
                        $productUpdate->video_url = $videoLink; // Assuming videoUrl is a URL or path
                        $productUpdate->product_slug = Product::uniqueSlug($name, $productUpdate->id);
                        $productUpdate->quantity = $quantity;
                        $productUpdate->prod_status = 'Published'; // Assuming default status is 'publish'
                        $productUpdate->save();

                        $productId = $productUpdate->id;
                        $processedCount++;
                    }

                    if (isset($productId) && $productId > 0) {
                        //upload product image

                        if(isset($thumbnail) && !empty($thumbnail)) {
                            foreach($thumbnail as $key => $thumb) {
                                // Upload each thumbnail image
                                $thumbnailPath = trim($thumb);
                                ProductImage::create([
                                    'product_id' => $productId,
                                    'image_name' => $thumbnailPath,
                                ]);
                                // Perform the upload operation (e.g., move the file to the desired location)
                            }
                        }

                        //create or exists size
                        if (isset($gstSizes) && !empty($gstSizes)) {
                            $sizes = explode(',', $gstSizes);
                            foreach ($sizes as $size) {
                                if (!empty($size)) {
                                    $sizeData = ProductSize::firstOrCreate(
                                        ['size' => $size],
                                        ['status' => 'publish'],
                                        ['slug' => strtolower(str_replace(' ', '-', $size))]
                                    );
                                    $sizeId = $sizeData->id;
                                } else {
                                    $sizeId = null;
                                }

                                //create product variants
                                if (isset($sizeId) && $sizeId > 0) {
                                    //check if size and color combination exists
                                    $variantQuery = ProductVariant::where('product_id', $productId)
                                        ->where('product_size_id', $sizeId);
                                    
                                    if ($colorId !== null) {
                                        $variantQuery->where('product_color_id', $colorId);
                                    } else {
                                        $variantQuery->whereNull('product_color_id');
                                    }
                                    
                                    $existingVariant = $variantQuery->first();

                                    if (!$existingVariant) {
                                        $variant = new ProductVariant();
                                        $variant->product_id = $productId;
                                        $variant->product_size_id = $sizeId;
                                        $variant->product_color_id = $colorId; // Add color to variant
                                        $variant->product_varient_price = $price;
                                        $variant->color_thumbnail = !empty($thumbnail) && isset($thumbnail[0]) ? $thumbnail[0] : null;
                                        $variant->product_price_enable = 1;
                                        $variant->save();
                                    } else {
                                        $existingVariant->product_color_id = $colorId; // Update color in variant
                                        $existingVariant->product_varient_price = $price;
                                        $existingVariant->color_thumbnail = !empty($thumbnail) && isset($thumbnail[0]) ? $thumbnail[0] : $existingVariant->color_thumbnail;
                                        $existingVariant->product_price_enable = 1;
                                        $existingVariant->save();
                                    }
                                }
                            }
                        }

                        //add product stock
                        if (isset($quantity) && $quantity > 0) {
                            //check if inventory exists with product id
                            $existingStock = Inventory::where('product_id', $productId)->first();
                            if ($existingStock) {
                                $existingStock->quantity += $quantity;
                                $existingStock->save();
                            } else {
                                $productStock = new Inventory();
                                $productStock->product_id = $productId;
                                $productStock->quantity = $quantity;
                                $productStock->adjustment_type = 'Quantity Add Website';
                                $productStock->save();
                            }
                        }
                    }
                }
                
                } catch (\Exception $rowException) {
                    // Log error for this specific row and continue with next row
                    \Log::error("Error processing row " . ($rowIndex + 1) . ": " . $rowException->getMessage());
                    $skippedCount++;
                    continue;
                }
            }
        }
        
        // Prepare success message
        $message = "Products imported successfully! Processed: $processedCount";
        if ($skippedCount > 0) {
            $message .= ", Skipped: $skippedCount (due to errors or missing data)";
        }
        
        // Redirect or return success response
        return redirect('admin/product/list')->with('success', $message);
        
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error importing products: ' . $e->getMessage());
        }
    }
}
