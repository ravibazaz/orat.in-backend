<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\admin\Pattern;
use Illuminate\Support\Facades\Auth;
use Validator;
use Config;
use Mail;
use File;
use App\Mail\ClientMail;
use App\Models\ProductType;
use App\Models\Campaign;
use DB;

class PatternController extends Controller
{
    public function pattern()
    {
        $data['title'] = 'Patterns';
        $data['pattern'] = Pattern::orderBy('id', 'desc')->get();
        return view('admin.pages.product.pattern.pattern', $data);
    }
    public function add_pattern_form_html()
    {

        $data['campaign']=Campaign::get();
        return view('admin.pages.product.pattern.pattern_form_html',$data);
    }

    public function add_pattern(Request $request)
    {

        if ($request->edit_id != '') {

            $pattern = Pattern::findOrFail($request->edit_id);
            $pattern->title = $request->title;
            $str = strtolower($request->title); 

            // Replace the spaces with hyphens 
            $slug = str_replace(' ', '-', $str); 

            $pattern->slug = $slug;
            $pattern->campaign_id = $request->campaign;
            if (isset($request->document) && !empty($request->document)) {
                if ($request->hasFile('document')) {
                    if ($pattern->icon != null) {
                        $filePath=public_path('upload/pattern/'.$pattern->icon);
                        if (File::exists($filePath)) {
                            File::delete($filePath);
                        }
                    }
                    $c_image=$request->file('document');
                    $milisecond=round(microtime(true)*1000);
                    $name=$c_image->getClientOriginalName();
                    $actual_name=str_replace(" ","_",$name);
                    $uploadName=$milisecond."_".$actual_name;
                    $c_image->move(public_path().'/upload/pattern/',$uploadName);
                    $url = media_url('upload/pattern/'.$uploadName);
                    $c_image = $uploadName;
                    //$pattern->icon = $url;
                    $pattern->icon = $uploadName;
                }
            }
            if (isset($request->thumbnail) && !empty($request->thumbnail)) {
                if ($request->hasFile('thumbnail')) {
                    if ($pattern->thumbnail != null) {
                        $filePath=public_path('upload/pattern/'.$pattern->thumbnail);
                        if (File::exists($filePath)) {
                            File::delete($filePath);
                        }
                    }
                    $c_image=$request->file('thumbnail');
                    $milisecond=round(microtime(true)*1000);
                    $name=$c_image->getClientOriginalName();
                    $actual_name=str_replace(" ","_",$name);
                    $uploadName=$milisecond."_".$actual_name;
                    $c_image->move(public_path().'/upload/pattern/',$uploadName);
                    $url = media_url('upload/pattern/'.$uploadName);
                    $c_image = $uploadName;
                   // $pattern->thumbnail = $url;
                    $pattern->thumbnail = $uploadName;
                }
            }
            if (isset($request->cover) && !empty($request->cover)) {
                if ($request->hasFile('cover')) {
                    if ($pattern->cover != null) {
                        $filePath=public_path('upload/pattern/'.$pattern->cover);
                        if (File::exists($filePath)) {
                            File::delete($filePath);
                        }
                    }
                    $c_image=$request->file('cover');
                    $milisecond=round(microtime(true)*1000);
                    $name=$c_image->getClientOriginalName();
                    $actual_name=str_replace(" ","_",$name);
                    $uploadName=$milisecond."_".$actual_name;
                    $c_image->move(public_path().'/upload/pattern/',$uploadName);
                    $url = media_url('upload/pattern/'.$uploadName);
                    $c_image = $uploadName;
                    //$pattern->cover = $url;
                    $pattern->cover = $uploadName;
                }
            }
            $pattern->status = $request->status;
            $pattern->save();
        } else {
            $url = '';
            
            $pattern = new pattern();
            $pattern->title = $request->title;

            $str = strtolower($request->title); 

            // Replace the spaces with hyphens 
            $slug = str_replace(' ', '-', $str); 

            $pattern->slug = $slug;
            $pattern->campaign_id = $request->campaign;
            if (isset($request->document) && !empty($request->document)) {
                if ($request->hasFile('document')) {
                    $c_image=$request->file('document');
                    $milisecond=round(microtime(true)*1000);
                    $name=$c_image->getClientOriginalName();
                    $actual_name=str_replace(" ","_",$name);
                    $uploadName=$milisecond."_".$actual_name;
                    $c_image->move(public_path().'/upload/pattern/',$uploadName);
                    $url = media_url('upload/pattern/'.$uploadName);
                    $c_image = $uploadName;
                   // $pattern->icon = $url;
                    $pattern->icon = $uploadName;
                }
            }
            if (isset($request->thumbnail) && !empty($request->thumbnail)) {
                if ($request->hasFile('thumbnail')) {
                    $c_image=$request->file('thumbnail');
                    $milisecond=round(microtime(true)*1000);
                    $name=$c_image->getClientOriginalName();
                    $actual_name=str_replace(" ","_",$name);
                    $uploadName=$milisecond."_".$actual_name;
                    $c_image->move(public_path().'/upload/pattern/',$uploadName);
                    $url = media_url('upload/pattern/'.$uploadName);
                    $c_image = $uploadName;
                    //$pattern->thumbnail = $url;
                    $pattern->thumbnail = $uploadName;
                }
            }
            if (isset($request->cover) && !empty($request->cover)) {
                if ($request->hasFile('cover')) {
                    $c_image=$request->file('cover');
                    $milisecond=round(microtime(true)*1000);
                    $name=$c_image->getClientOriginalName();
                    $actual_name=str_replace(" ","_",$name);
                    $uploadName=$milisecond."_".$actual_name;
                    $c_image->move(public_path().'/upload/pattern/',$uploadName);
                    $url = media_url('upload/pattern/'.$uploadName);
                    $c_image = $uploadName;
                   // $pattern->cover = $url;
                    $pattern->cover = $uploadName;
                }
            }
            
            $pattern->status = $request->status;
            $pattern->save();
        }

        if ($pattern) {
            if ($request->edit_id != ''){
            return $this->sendResponse($pattern, 'Pattern Updated Successfully');
            }else{
            return $this->sendResponse($pattern, 'Pattern Added Successfully');
            }
        } else {
            return $this->sendError('Insert Error.', ['error' => 'Pattern is not inserted']);
        }
    }

    public function edit_pattern(Request $request)
    {

        $data['form_id'] = $form_id = $request->form_id;

        $data['editData'] = Pattern::where('id', $form_id)->first();
        $data['campaign']=Campaign::get();
        return view('admin.pages.product.pattern.pattern_form_html', $data);
    }

    public function delete_pattern($id)
    {

        $data['pattern'] = Pattern::where('id', $id)->delete();
        return redirect()->back();
    }
}
