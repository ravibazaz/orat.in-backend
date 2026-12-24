<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\admin\Style;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Config;
use Mail;
use App\Mail\ClientMail;
use App\Models\ProductType;
use App\Models\Campaign;
use DB;

class StyleController extends Controller
{
    public function style()
    {
        $data['title'] = 'product Add';
        $data['style'] = Style::orderBy('id', 'desc')->get();
        return view('admin.pages.product.style.style', $data);
    }
    public function add_style_form_html()
    {

        $data['campaign'] = Campaign::get();
        return view('admin.pages.product.style.style_form_html', $data);
    }

    public function add_style(Request $request)
    {
        if ($request->edit_id != '') {

            $style = Style::findOrFail($request->edit_id);
            $style->title = $request->title;
            $str = strtolower($request->title);

            // Replace the spaces with hyphens
            $slug = str_replace(' ', '-', $str);

            $style->slug = $slug;
            $style->campaign_id = $request->campaign;
            if (isset($request->document) && !empty($request->document)) {
                if ($request->hasFile('document')) {
                    $uploadPath = public_path('upload/style');
                    if (!File::exists($uploadPath)) {
                        File::makeDirectory($uploadPath, 0755, true);
                    }
                    if ($style->icon != null) {
                        $filePath = $uploadPath . '/' . $style->icon;
                        if (File::exists($filePath)) {
                            File::delete($filePath);
                        }
                    }
                    $c_image = $request->file('document');
                    $milisecond = round(microtime(true) * 1000);
                    $name = $c_image->getClientOriginalName();
                    $actual_name = str_replace(" ", "_", $name);
                    $uploadName = $milisecond . "_" . $actual_name;
                    $c_image->move($uploadPath, $uploadName);
                    $c_image = $uploadName;
                    //$style->icon = $url;
                    $style->icon = $uploadName;
                }
            }
            if (isset($request->thumbnail) && !empty($request->thumbnail)) {
                if ($request->hasFile('thumbnail')) {
                    $uploadPath = public_path('upload/style');
                    if (!File::exists($uploadPath)) {
                        File::makeDirectory($uploadPath, 0755, true);
                    }
                    if ($style->thumbnail != null) {
                        $filePath = $uploadPath . '/' . $style->thumbnail;
                        if (File::exists($filePath)) {
                            File::delete($filePath);
                        }
                    }
                    $c_image = $request->file('thumbnail');
                    $milisecond = round(microtime(true) * 1000);
                    $name = $c_image->getClientOriginalName();
                    $actual_name = str_replace(" ", "_", $name);
                    $uploadName = $milisecond . "_" . $actual_name;
                    $c_image->move($uploadPath, $uploadName);
                    $c_image = $uploadName;
                    // $style->thumbnail = $url;
                    $style->thumbnail = $uploadName;
                }
            }
            if (isset($request->cover) && !empty($request->cover)) {
                if ($request->hasFile('cover')) {
                    $uploadPath = public_path('upload/style');
                    if (!File::exists($uploadPath)) {
                        File::makeDirectory($uploadPath, 0755, true);
                    }
                    if ($style->cover != null) {
                        $filePath = $uploadPath . '/' . $style->cover;
                        if (File::exists($filePath)) {
                            File::delete($filePath);
                        }
                    }
                    $c_image = $request->file('cover');
                    $milisecond = round(microtime(true) * 1000);
                    $name = $c_image->getClientOriginalName();
                    $actual_name = str_replace(" ", "_", $name);
                    $uploadName = $milisecond . "_" . $actual_name;
                    $c_image->move($uploadPath, $uploadName);
                    $c_image = $uploadName;
                    //$style->cover = $url;
                    $style->cover = $uploadName;
                }
            }
            $style->status = $request->status;
            $style->save();
        } else {
            $url = '';

            $style = new Style();
            $style->title = $request->title;

            $str = strtolower($request->title);

            // Replace the spaces with hyphens
            $slug = str_replace(' ', '-', $str);

            $style->slug = $slug;
            $style->campaign_id = $request->campaign;
            if (isset($request->document) && !empty($request->document)) {
                if ($request->hasFile('document')) {
                    $uploadPath = public_path('upload/style');
                    if (!File::exists($uploadPath)) {
                        File::makeDirectory($uploadPath, 0755, true);
                    }
                    $c_image = $request->file('document');
                    $milisecond = round(microtime(true) * 1000);
                    $name = $c_image->getClientOriginalName();
                    $actual_name = str_replace(" ", "_", $name);
                    $uploadName = $milisecond . "_" . $actual_name;
                    $c_image->move($uploadPath, $uploadName);
                    $c_image = $uploadName;
                    // $style->icon = $url;
                    $style->icon = $uploadName;
                }
            }
            if (isset($request->thumbnail) && !empty($request->thumbnail)) {
                if ($request->hasFile('thumbnail')) {
                    $uploadPath = public_path('upload/style');
                    if (!File::exists($uploadPath)) {
                        File::makeDirectory($uploadPath, 0755, true);
                    }
                    $c_image = $request->file('thumbnail');
                    $milisecond = round(microtime(true) * 1000);
                    $name = $c_image->getClientOriginalName();
                    $actual_name = str_replace(" ", "_", $name);
                    $uploadName = $milisecond . "_" . $actual_name;
                    $c_image->move($uploadPath, $uploadName);
                    $c_image = $uploadName;
                    //$style->thumbnail = $url;
                    $style->thumbnail = $uploadName;
                }
            }
            if (isset($request->cover) && !empty($request->cover)) {
                if ($request->hasFile('cover')) {
                    $uploadPath = public_path('upload/style');
                    if (!File::exists($uploadPath)) {
                        File::makeDirectory($uploadPath, 0755, true);
                    }
                    $c_image = $request->file('cover');
                    $milisecond = round(microtime(true) * 1000);
                    $name = $c_image->getClientOriginalName();
                    $actual_name = str_replace(" ", "_", $name);
                    $uploadName = $milisecond . "_" . $actual_name;
                    $c_image->move($uploadPath, $uploadName);
                    $c_image = $uploadName;
                    // $style->cover = $url;
                    $style->cover = $uploadName;
                }
            }

            $style->status = $request->status;
            $style->save();
        }

        if ($style) {
            if ($request->edit_id != '') {
                return $this->sendResponse($style, 'Style Updated Successfully');
            } else {
                return $this->sendResponse($style, 'Style Added Successfully');
            }
        } else {
            return $this->sendError('Insert Error.', ['error' => 'Style is not inserted']);
        }
    }

    public function edit_style(Request $request)
    {

        $data['form_id'] = $form_id = $request->form_id;

        $data['editData'] = Style::where('id', $form_id)->first();
        $data['campaign'] = Campaign::get();
        return view('admin.pages.product.style.style_form_html', $data);
    }

    public function delete_style($id)
    {

        $data['style'] = Style::where('id', $id)->delete();
        return redirect()->back();
    }
}
