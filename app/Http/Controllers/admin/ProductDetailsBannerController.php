<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\admin\ProductDetailsBanner;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class ProductDetailsBannerController extends Controller
{
    private function applyTimerFields(ProductDetailsBanner $banner, Request $request): void
    {
        $timerEnabled = $request->boolean('timer_enabled');
        $banner->timer_enabled = $timerEnabled;

        if (!$timerEnabled) {
            $banner->timer_duration = (int) ($request->input('timer_duration') ?: 3600);
            $banner->timer_ends_at = null;
            return;
        }

        $duration = (int) $request->input('timer_duration', 3600);
        if ($duration < 1) {
            $duration = 3600;
        }
        $banner->timer_duration = $duration;

        if ($request->filled('timer_ends_at')) {
            $banner->timer_ends_at = Carbon::parse($request->timer_ends_at);
        } else {
            $banner->timer_ends_at = Carbon::now()->addSeconds($duration);
        }
    }

    public function list()
    {
        $data['title'] = 'Product Details Banner list';
        $data['Banner'] = ProductDetailsBanner::orderBy('id', 'desc')->get();
        return view('admin.pages.product_details_banner.list', $data);
    }

    public function add_form_html()
    {
        return view('admin.pages.product_details_banner.form_html');
    }

    public function add_or_update(Request $request)
    {
        $uploadDir = public_path('upload/product_details_banner');
        if (!File::isDirectory($uploadDir)) {
            File::makeDirectory($uploadDir, 0755, true);
        }

        if ($request->banner_id != '') {
            $Banner = ProductDetailsBanner::findOrFail($request->banner_id);
            if (isset($request->document) && !empty($request->document)) {
                if ($request->hasFile('document')) {
                    $validator = Validator::make($request->all(), [
                        'document' => 'required|dimensions:width=1700,height=150',
                    ]);

                    if ($validator->fails()) {
                        return redirect()->back()->withErrors($validator->messages());
                    }

                    if (!empty($Banner->banner_image)) {
                        $filePath = public_path('upload/product_details_banner/' . $Banner->banner_image);
                        if (File::exists($filePath)) {
                            File::delete($filePath);
                        }
                    }

                    $file = $request->file('document');
                    $fileName = time() . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move($uploadDir, $fileName);
                    $Banner->banner_image = $fileName;
                }
            }
            $Banner->url = $request->url;
            $Banner->title = $request->title;
            $Banner->status = $request->input('status') === 'inactive' ? 'inactive' : 'active';
            $Banner->updated_by = Auth::user()->id ?? null;
            $this->applyTimerFields($Banner, $request);
            $Banner->save();
        } else {
            $validator = Validator::make($request->all(), [
                'document' => 'required|dimensions:width=1700,height=150',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator->messages());
            }

            $Banner = new ProductDetailsBanner();
            $Banner->title = $request->title;
            $Banner->url = $request->url;
            $Banner->status = $request->input('status') === 'inactive' ? 'inactive' : 'active';
            $Banner->created_by = Auth::user()->id;
            if (isset($request->document) && !empty($request->document)) {
                if ($request->hasFile('document')) {
                    $file = $request->file('document');
                    $fileName = time() . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move($uploadDir, $fileName);
                    $Banner->banner_image = $fileName;
                }
            }
            $this->applyTimerFields($Banner, $request);
            $Banner->save();
        }

        if ($Banner) {
            if ($request->banner_id != '') {
                return redirect('admin/product-details-banner/list')->with('success', 'Product Details Banner Updated Successfully');
            }
            return redirect('admin/product-details-banner/list')->with('success', 'Product Details Banner Added Successfully');
        }

        return redirect('admin/product-details-banner/list')->with('error', 'Product Details Banner is not inserted');
    }

    public function edit(Request $request)
    {
        $data['form_id'] = $request->form_id;
        $data['Banner'] = ProductDetailsBanner::where('id', $request->form_id)->first();
        return view('admin.pages.product_details_banner.form_html', $data);
    }

    public function delete($id)
    {
        ProductDetailsBanner::where('id', $id)->delete();
        return redirect()->back()->with('success', 'Product Details Banner Deleted Successfully');
    }
}
