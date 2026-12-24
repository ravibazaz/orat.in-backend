<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\admin\BestSellerBanner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class BestSellerBannerController extends Controller
{
    public function index()
    {
        $data['title'] = 'Best Seller Banner';
        $data['banner'] = BestSellerBanner::orderBy('updated_at', 'desc')->first();
        return view('admin.pages.best_seller_banner.list', $data);
    }

    public function form()
    {
        $data['banner'] = BestSellerBanner::orderBy('updated_at', 'desc')->first();
        return view('admin.pages.best_seller_banner.form_html', $data);
    }

    public function save(Request $request)
    {
        $bannerId = $request->banner_id;
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $maxFileSize = 2 * 1024 * 1024;

        if (empty($bannerId) && !$request->hasFile('image')) {
            return redirect()->back()->withErrors(['image' => 'Please upload banner image.']);
        }

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $extension = strtolower($file->getClientOriginalExtension());

            if (!in_array($extension, $allowedExtensions)) {
                return redirect()->back()->withErrors(['image' => 'Invalid image type. Allowed: JPG, JPEG, PNG, GIF, WEBP.']);
            }

            if ($file->getSize() > $maxFileSize) {
                return redirect()->back()->withErrors(['image' => 'Image size should not exceed 2MB.']);
            }
        }

        if ($bannerId) {
            $banner = BestSellerBanner::find($bannerId);
        } else {
            $banner = BestSellerBanner::orderBy('updated_at', 'desc')->first();
        }

        if (!$banner) {
            $banner = new BestSellerBanner();
        }

        $banner->title = $request->title;
        $banner->subtitle = $request->subtitle;
        $banner->description = $request->description;
        $banner->button_text = $request->button_text;
        $banner->button_url = $request->button_url;
        $banner->status = $request->status ?? 'published';

        if ($request->hasFile('image')) {
            if (!empty($banner->image_name)) {
                $filePath = public_path('upload/best_seller_banner/' . $banner->image_name);
                if (File::exists($filePath)) {
                    File::delete($filePath);
                }
            }

            $file = $request->file('image');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $uploadPath = public_path('upload/best_seller_banner');
            if (!File::exists($uploadPath)) {
                File::makeDirectory($uploadPath, 0755, true);
            }

            $file->move($uploadPath, $fileName);
            $banner->image_name = $fileName;
        }

        if ($bannerId || $banner->exists) {
            $banner->updated_by = Auth::user()->id ?? null;
        } else {
            $banner->created_by = Auth::user()->id ?? null;
        }

        $banner->save();

        return redirect('admin/product/best-seller-banner')->with('success', 'Banner saved successfully.');
    }

    public function delete($id)
    {
        $banner = BestSellerBanner::find($id);
        if ($banner) {
            if (!empty($banner->image_name)) {
                $filePath = public_path('upload/best_seller_banner/' . $banner->image_name);
                if (File::exists($filePath)) {
                    File::delete($filePath);
                }
            }
            $banner->delete();
        }
        return redirect()->back()->with('success', 'Banner deleted successfully.');
    }
}
