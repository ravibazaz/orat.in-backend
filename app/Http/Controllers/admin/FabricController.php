<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\admin\Fabric;
use Illuminate\Support\Facades\Auth;
use Validator;
use Config;
use Mail;
use File;
use App\Mail\ClientMail;
use App\Models\ProductType;
use App\Models\Campaign;
use DB;

class FabricController extends Controller
{
    public function fabric()
    {
        $data['title'] = 'Fabrics';
        $data['fabric'] = Fabric::orderBy('id', 'desc')->get();
        return view('admin.pages.product.fabric.fabric', $data);
    }
    public function add_fabric_form_html()
    {

        $data['campaign']=Campaign::get();
        return view('admin.pages.product.fabric.fabric_form_html',$data);
    }

    public function add_fabric(Request $request)
    {

        if ($request->edit_id != '') {

            $fabric = Fabric::findOrFail($request->edit_id);
            $fabric->title = $request->title;
            $str = strtolower($request->title); 

            // Replace the spaces with hyphens 
            $slug = str_replace(' ', '-', $str); 

            $fabric->slug = $slug;
            $fabric->campaign_id = $request->campaign;
            if (isset($request->document) && !empty($request->document)) {
                if ($request->hasFile('document')) {
                    if ($fabric->icon != null) {
                        $filePath=public_path('upload/fabric/'.$fabric->icon);
                        if (File::exists($filePath)) {
                            File::delete($filePath);
                        }
                    }
                    $c_image=$request->file('document');
                    $milisecond=round(microtime(true)*1000);
                    $name=$c_image->getClientOriginalName();
                    $actual_name=str_replace(" ","_",$name);
                    $uploadName=$milisecond."_".$actual_name;
                    $c_image->move(public_path().'/upload/fabric/',$uploadName);
                    $url = media_url('upload/fabric/'.$uploadName);
                    $c_image = $uploadName;
                    //$fabric->icon = $url;
                    $fabric->icon = $uploadName;
                }
            }
            if (isset($request->thumbnail) && !empty($request->thumbnail)) {
                if ($request->hasFile('thumbnail')) {
                    if ($fabric->thumbnail != null) {
                        $filePath=public_path('upload/fabric/'.$fabric->thumbnail);
                        if (File::exists($filePath)) {
                            File::delete($filePath);
                        }
                    }
                    $c_image=$request->file('thumbnail');
                    $milisecond=round(microtime(true)*1000);
                    $name=$c_image->getClientOriginalName();
                    $actual_name=str_replace(" ","_",$name);
                    $uploadName=$milisecond."_".$actual_name;
                    $c_image->move(public_path().'/upload/fabric/',$uploadName);
                    $url = media_url('upload/fabric/'.$uploadName);
                    $c_image = $uploadName;
                   // $fabric->thumbnail = $url;
                    $fabric->thumbnail = $uploadName;
                }
            }
            if (isset($request->cover) && !empty($request->cover)) {
                if ($request->hasFile('cover')) {
                    if ($fabric->cover != null) {
                        $filePath=public_path('upload/fabric/'.$fabric->cover);
                        if (File::exists($filePath)) {
                            File::delete($filePath);
                        }
                    }
                    $c_image=$request->file('cover');
                    $milisecond=round(microtime(true)*1000);
                    $name=$c_image->getClientOriginalName();
                    $actual_name=str_replace(" ","_",$name);
                    $uploadName=$milisecond."_".$actual_name;
                    $c_image->move(public_path().'/upload/fabric/',$uploadName);
                    $url = media_url('upload/fabric/'.$uploadName);
                    $c_image = $uploadName;
                    //$fabric->cover = $url;
                    $fabric->cover = $uploadName;
                }
            }
            $fabric->status = $request->status;
            $fabric->save();
        } else {
            $url = '';
            
            $fabric = new fabric();
            $fabric->title = $request->title;

            $str = strtolower($request->title); 

            // Replace the spaces with hyphens 
            $slug = str_replace(' ', '-', $str); 

            $fabric->slug = $slug;
            $fabric->campaign_id = $request->campaign;
            if (isset($request->document) && !empty($request->document)) {
                if ($request->hasFile('document')) {
                    $c_image=$request->file('document');
                    $milisecond=round(microtime(true)*1000);
                    $name=$c_image->getClientOriginalName();
                    $actual_name=str_replace(" ","_",$name);
                    $uploadName=$milisecond."_".$actual_name;
                    $c_image->move(public_path().'/upload/fabric/',$uploadName);
                    $url = media_url('upload/fabric/'.$uploadName);
                    $c_image = $uploadName;
                   // $fabric->icon = $url;
                    $fabric->icon = $uploadName;
                }
            }
            if (isset($request->thumbnail) && !empty($request->thumbnail)) {
                if ($request->hasFile('thumbnail')) {
                    $c_image=$request->file('thumbnail');
                    $milisecond=round(microtime(true)*1000);
                    $name=$c_image->getClientOriginalName();
                    $actual_name=str_replace(" ","_",$name);
                    $uploadName=$milisecond."_".$actual_name;
                    $c_image->move(public_path().'/upload/fabric/',$uploadName);
                    $url = media_url('upload/fabric/'.$uploadName);
                    $c_image = $uploadName;
                    //$fabric->thumbnail = $url;
                    $fabric->thumbnail = $uploadName;
                }
            }
            if (isset($request->cover) && !empty($request->cover)) {
                if ($request->hasFile('cover')) {
                    $c_image=$request->file('cover');
                    $milisecond=round(microtime(true)*1000);
                    $name=$c_image->getClientOriginalName();
                    $actual_name=str_replace(" ","_",$name);
                    $uploadName=$milisecond."_".$actual_name;
                    $c_image->move(public_path().'/upload/fabric/',$uploadName);
                    $url = media_url('upload/fabric/'.$uploadName);
                    $c_image = $uploadName;
                   // $fabric->cover = $url;
                    $fabric->cover = $uploadName;
                }
            }
            
            $fabric->status = $request->status;
            $fabric->save();
        }

        if ($fabric) {
            if ($request->edit_id != ''){
            return $this->sendResponse($fabric, 'Fabric Updated Successfully');
            }else{
            return $this->sendResponse($fabric, 'Fabric Added Successfully');
            }
        } else {
            return $this->sendError('Insert Error.', ['error' => 'Fabric is not inserted']);
        }
    }

    public function edit_fabric(Request $request)
    {

        $data['form_id'] = $form_id = $request->form_id;

        $data['editData'] = Fabric::where('id', $form_id)->first();
        $data['campaign']=Campaign::get();
        return view('admin.pages.product.fabric.fabric_form_html', $data);
    }

    public function delete_fabric($id)
    {

        $data['fabric'] = Fabric::where('id', $id)->delete();
        return redirect()->back();
    }
}
