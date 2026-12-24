<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\admin\BookAppointmentImage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class BookAppointmentImageController extends Controller
{
    public function list()
    {
        $data['title'] = 'Book Appointment Image';
        // Since we only allow single image, get the first record or create one
        $data['bookAppointmentImage'] = BookAppointmentImage::first();
        return view('admin.pages.book_appointment_image.list', $data);
    }

    public function add_form_html()
    {
        $data['bookAppointmentImage'] = BookAppointmentImage::first();
        return view('admin.pages.book_appointment_image.form_html', $data);
    }

    public function add_or_update(Request $request)
    {
        // Check if image already exists
        $existingImage = BookAppointmentImage::first();
        $isUpdate = $existingImage && !empty($existingImage->image_name);

        // Manual validation to avoid reliance on PHP fileinfo (which may be disabled on some servers)
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
        $maxFileSize = 2 * 1024 * 1024; // 2MB

        if (!$isUpdate && !$request->hasFile('document')) {
            return redirect()->back()->withErrors(['document' => 'Please upload an image.']);
        }

        if ($request->hasFile('document')) {
            $file = $request->file('document');
            $extension = strtolower($file->getClientOriginalExtension());

            if (!in_array($extension, $allowedExtensions)) {
                return redirect()->back()->withErrors(['document' => 'Invalid image type. Allowed types: JPG, JPEG, PNG, GIF, WEBP.']);
            }

            if ($file->getSize() > $maxFileSize) {
                return redirect()->back()->withErrors(['document' => 'Image size should not exceed 2MB.']);
            }
        }

        // Since we only allow single image, update existing or create new
        $bookAppointmentImage = $existingImage;

        if (!$bookAppointmentImage) {
            $bookAppointmentImage = new BookAppointmentImage();
            $bookAppointmentImage->created_by = Auth::user()->id;
        } else {
            $bookAppointmentImage->updated_by = Auth::user()->id;
        }

        // Handle image upload
        if ($request->hasFile('document')) {
            // Delete old image if exists
            if (!empty($bookAppointmentImage->image_name)) {
                $filePath = public_path('upload/book_appointment/' . $bookAppointmentImage->image_name);
                if (File::exists($filePath)) {
                    File::delete($filePath);
                }
            }
            
            $file = $request->file('document');
            $fileName = time() . uniqid() . '.' . $file->getClientOriginalExtension();
            
            // Create directory if it doesn't exist
            $uploadPath = public_path('upload/book_appointment');
            if (!File::exists($uploadPath)) {
                File::makeDirectory($uploadPath, 0755, true);
            }
            
            $file->move($uploadPath, $fileName);
            $bookAppointmentImage->image_name = $fileName;
        }

        $bookAppointmentImage->save();

        if ($bookAppointmentImage) {
            return redirect('admin/product/book_appointment_image')->with('success', 'Book Appointment Image Updated Successfully');
        } else {
            return redirect('admin/product/book_appointment_image')->with('error', 'Book Appointment Image is not updated');
        }
    }

    public function edit(Request $request)
    {
        $data['form_id'] = $form_id = $request->form_id;
        $data['bookAppointmentImage'] = BookAppointmentImage::first();
        return view('admin.pages.book_appointment_image.form_html', $data);
    }
}
