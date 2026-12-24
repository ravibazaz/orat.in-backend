<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\admin\Edit;
use Illuminate\Support\Facades\Auth;
use Validator;
use Config;
use Mail;
use File;
use App\Mail\ClientMail;
use App\Models\ProductType;
use App\Models\Campaign;
use DB;

class editController extends Controller
{
    public function edit()
    {

        $data['title'] = 'Edits';
        $data['edit'] =Edit::orderBy('id', 'desc')->get();
        return view('admin.pages.product.edit.edit', $data);
    }
    public function add_edit_form_html()
    {

        $data['campaign']=Campaign::get();
        return view('admin.pages.product.edit.edit_form_html',$data);
    }

    public function add_edit(Request $request)
    {

        if ($request->edit_id != '') {

            $edit =Edit::findOrFail($request->edit_id);
            $edit->title = $request->title;
            $str = strtolower($request->title); 

            // Replace the spaces with hyphens 
            $slug = str_replace(' ', '-', $str); 

            $edit->slug = $slug;
            $edit->campaign_id = $request->campaign;
            if (isset($request->document) && !empty($request->document)) {
                if ($request->hasFile('document')) {
                    if ($edit->icon != null) {
                        $filePath=public_path('upload/edit/'.$edit->icon);
                        if (File::exists($filePath)) {
                            File::delete($filePath);
                        }
                    }
                    $c_image=$request->file('document');
                    $milisecond=round(microtime(true)*1000);
                    $name=$c_image->getClientOriginalName();
                    $actual_name=str_replace(" ","_",$name);
                    $uploadName=$milisecond."_".$actual_name;
                    $c_image->move(public_path().'/upload/edit/',$uploadName);
                    $url = media_url('upload/edit/'.$uploadName);
                    $c_image = $uploadName;
                    //$edit->icon = $url;
                    $edit->icon = $uploadName;
                }
            }
            if (isset($request->thumbnail) && !empty($request->thumbnail)) {
                if ($request->hasFile('thumbnail')) {
                    if ($edit->thumbnail != null) {
                        $filePath=public_path('upload/edit/'.$edit->thumbnail);
                        if (File::exists($filePath)) {
                            File::delete($filePath);
                        }
                    }
                    $c_image=$request->file('thumbnail');
                    $milisecond=round(microtime(true)*1000);
                    $name=$c_image->getClientOriginalName();
                    $actual_name=str_replace(" ","_",$name);
                    $uploadName=$milisecond."_".$actual_name;
                    $c_image->move(public_path().'/upload/edit/',$uploadName);
                    $url = media_url('upload/edit/'.$uploadName);
                    $c_image = $uploadName;
                   // $edit->thumbnail = $url;
                    $edit->thumbnail = $uploadName;
                }
            }
            if (isset($request->cover) && !empty($request->cover)) {
                if ($request->hasFile('cover')) {
                    if ($edit->cover != null) {
                        $filePath=public_path('upload/edit/'.$edit->cover);
                        if (File::exists($filePath)) {
                            File::delete($filePath);
                        }
                    }
                    $c_image=$request->file('cover');
                    $milisecond=round(microtime(true)*1000);
                    $name=$c_image->getClientOriginalName();
                    $actual_name=str_replace(" ","_",$name);
                    $uploadName=$milisecond."_".$actual_name;
                    $c_image->move(public_path().'/upload/edit/',$uploadName);
                    $url = media_url('upload/edit/'.$uploadName);
                    $c_image = $uploadName;
                    //$edit->cover = $url;
                    $edit->cover = $uploadName;
                }
            }
            $edit->status = $request->status;
            $edit->save();
        } else {
            $url = '';
            
            $edit = new edit();
            $edit->title = $request->title;

            $str = strtolower($request->title); 

            // Replace the spaces with hyphens 
            $slug = str_replace(' ', '-', $str); 

            $edit->slug = $slug;
            $edit->campaign_id = $request->campaign;
            if (isset($request->document) && !empty($request->document)) {
                if ($request->hasFile('document')) {
                    $c_image=$request->file('document');
                    $milisecond=round(microtime(true)*1000);
                    $name=$c_image->getClientOriginalName();
                    $actual_name=str_replace(" ","_",$name);
                    $uploadName=$milisecond."_".$actual_name;
                    $c_image->move(public_path().'/upload/edit/',$uploadName);
                    $url = media_url('upload/edit/'.$uploadName);
                    $c_image = $uploadName;
                   // $edit->icon = $url;
                    $edit->icon = $uploadName;
                }
            }
            if (isset($request->thumbnail) && !empty($request->thumbnail)) {
                if ($request->hasFile('thumbnail')) {
                    $c_image=$request->file('thumbnail');
                    $milisecond=round(microtime(true)*1000);
                    $name=$c_image->getClientOriginalName();
                    $actual_name=str_replace(" ","_",$name);
                    $uploadName=$milisecond."_".$actual_name;
                    $c_image->move(public_path().'/upload/edit/',$uploadName);
                    $url = media_url('upload/edit/'.$uploadName);
                    $c_image = $uploadName;
                    //$edit->thumbnail = $url;
                    $edit->thumbnail = $uploadName;
                }
            }
            if (isset($request->cover) && !empty($request->cover)) {
                if ($request->hasFile('cover')) {
                    $c_image=$request->file('cover');
                    $milisecond=round(microtime(true)*1000);
                    $name=$c_image->getClientOriginalName();
                    $actual_name=str_replace(" ","_",$name);
                    $uploadName=$milisecond."_".$actual_name;
                    $c_image->move(public_path().'/upload/edit/',$uploadName);
                    $url = media_url('upload/edit/'.$uploadName);
                    $c_image = $uploadName;
                   // $edit->cover = $url;
                    $edit->cover = $uploadName;
                }
            }
            
            $edit->status = $request->status;
            $edit->save();
        }

        if ($edit) {
            if ($request->edit_id != ''){
            return $this->sendResponse($edit, 'Edits Updated Successfully');
            }else{
            return $this->sendResponse($edit, 'Edits Added Successfully');
            }
        } else {
            return $this->sendError('Insert Error.', ['error' => 'Edits is not inserted']);
        }
    }

    public function edit_edit(Request $request)
    {

        $data['form_id'] = $form_id = $request->form_id;

        $data['editData'] =Edit::where('id', $form_id)->first();
        $data['campaign']=Campaign::get();
        return view('admin.pages.product.edit.edit_form_html', $data);
    }

    public function delete_edit($id)
    {

        $data['edit'] =Edit::where('id', $id)->delete();
        return redirect()->back();
    }
}
