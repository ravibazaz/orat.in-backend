<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HomeScreenImage;
use File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class HomeScreenImageController extends Controller
{
    public function list()
    {
        $homeScreenImages = HomeScreenImage::orderBy('id', 'desc')->get();
        return view('admin.pages.home_screen_image.list', compact('homeScreenImages'));
    }

    public function add_form_html()
    {
        return view('admin.pages.home_screen_image.add_form_html');
    }

    public function save(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:5120',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()]);
        }

        try {
            $homeScreenImage = new HomeScreenImage();
            
            if ($request->hasFile('image')) {
                $file = $request->file('image');
                $filename = time() . '_' . $file->getClientOriginalName();
                // Store directly under public/uploads/home_screen and serve via /public/uploads/home_screen
                $dest = public_path('uploads/home_screen');
                if (!file_exists($dest)) { @mkdir($dest, 0775, true); }
                $file->move($dest, $filename);
                $homeScreenImage->image_path = 'uploads/home_screen/' . $filename;
                $homeScreenImage->image_url = media_url('uploads/home_screen/' . $filename);
            }
            
            $homeScreenImage->status = $request->status;
            $homeScreenImage->save();

            if ($request->ajax() || $request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Home screen image added successfully!']);
            }
            return redirect()->to(url('admin/setting/home-screen-image'))->with('success', 'Home screen image added successfully!');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
            }
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function edit($id)
    {
        $homeScreenImage = HomeScreenImage::find($id);
        if (!$homeScreenImage) {
            return redirect()->back()->with('error', 'Image not found');
        }
        return view('admin.pages.home_screen_image.edit', compact('homeScreenImage'));
    }

    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return response()->json(['success' => false, 'errors' => $validator->errors()]);
        }

        try {
            $homeScreenImage = HomeScreenImage::find($id);
            if (!$homeScreenImage) {
                if ($request->ajax() || $request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => 'Image not found']);
                }
                return redirect()->back()->with('error', 'Image not found');
            }

            if ($request->hasFile('image')) {
                // Delete old image if present (works for both storage/ and uploads/ paths)
                if ($homeScreenImage->image_path && file_exists(public_path($homeScreenImage->image_path))) {
                    @unlink(public_path($homeScreenImage->image_path));
                }

                $file = $request->file('image');
                $filename = time() . '_' . $file->getClientOriginalName();
                $dest = public_path('uploads/home_screen');
                if (!file_exists($dest)) { @mkdir($dest, 0775, true); }
                $file->move($dest, $filename);
                $homeScreenImage->image_path = 'uploads/home_screen/' . $filename;
                $homeScreenImage->image_url = media_url('uploads/home_screen/' . $filename);
            }
            
            $homeScreenImage->status = $request->status;
            $homeScreenImage->save();

            if ($request->ajax() || $request->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Home screen image updated successfully!']);
            }
            return redirect()->to(url('admin/setting/home-screen-image'))->with('success', 'Home screen image updated successfully!');
        } catch (\Exception $e) {
            if ($request->ajax() || $request->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
            }
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function delete($id)
    {
        try {
            $homeScreenImage = HomeScreenImage::find($id);
            if (!$homeScreenImage) {
                if (request()->ajax() || request()->expectsJson()) {
                    return response()->json(['success' => false, 'message' => 'Image not found']);
                }
                return redirect()->back()->with('error', 'Image not found');
            }

            // Delete image file
            if ($homeScreenImage->image_path && file_exists(public_path($homeScreenImage->image_path))) {
                unlink(public_path($homeScreenImage->image_path));
            }

            $homeScreenImage->delete();
            if (request()->ajax() || request()->expectsJson()) {
                return response()->json(['success' => true, 'message' => 'Home screen image deleted successfully!']);
            }
            return redirect()->to(url('admin/setting/home-screen-image'))->with('success', 'Home screen image deleted successfully!');
        } catch (\Exception $e) {
            if (request()->ajax() || request()->expectsJson()) {
                return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
            }
            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}
