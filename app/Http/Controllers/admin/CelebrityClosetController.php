<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\admin\CelebrityCloset;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class CelebrityClosetController extends Controller
{
    public function celebrityClosetList()
    {
        $data['title'] = 'Celebrity Closet list';
        $data['CelebrityCloset'] = CelebrityCloset::orderBy('id', 'desc')->get();
        return view('admin.pages.celebrity_closet.celebrity_closet_list', $data);
    }

    public function add_celebrity_closet_form_html()
    {
        return view('admin.pages.celebrity_closet.celebrity_closet_form_html');
    }

    public function add_celebrity_closet(Request $request)
    {
        if ($request->celebrity_closet_id != '') {
            $item = CelebrityCloset::findOrFail($request->celebrity_closet_id);

            if (isset($request->document) && !empty($request->document)) {
                if ($request->hasFile('document')) {
                    $validator = Validator::make($request->all(), [
                        'document' => 'required',
                    ]);

                    if ($validator->fails()) {
                        return redirect()->back()->withErrors($validator->messages());
                    }

                    if (!empty($item->banner_image)) {
                        $filePath = public_path('upload/celebrity_closet/' . $item->banner_image);
                        if (File::exists($filePath)) {
                            File::delete($filePath);
                        }
                    }

                    $file = $request->file('document');
                    $fileName = time() . uniqid() . '.' . $file->getClientOriginalExtension();
                    $uploadPath = public_path('upload/celebrity_closet');
                    if (!File::exists($uploadPath)) {
                        File::makeDirectory($uploadPath, 0755, true);
                    }
                    $file->move($uploadPath, $fileName);
                    $item->banner_image = $fileName;
                }
            }

            $item->url = $request->url;
            $item->title = $request->title;
            $item->first_content = $request->first_content;
            $item->second_content = $request->second_content;
            $item->updated_by = Auth::user()->id;
            $item->save();
        } else {
            $validator = Validator::make($request->all(), [
                'document' => 'required',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator->messages());
            }

            $item = new CelebrityCloset();
            $item->title = $request->title;
            $item->url = $request->url;
            $item->first_content = $request->first_content;
            $item->second_content = $request->second_content;
            $item->created_by = Auth::user()->id;

            if (isset($request->document) && !empty($request->document)) {
                if ($request->hasFile('document')) {
                    $file = $request->file('document');
                    $fileName = time() . uniqid() . '.' . $file->getClientOriginalExtension();
                    $uploadPath = public_path('upload/celebrity_closet');
                    if (!File::exists($uploadPath)) {
                        File::makeDirectory($uploadPath, 0755, true);
                    }
                    $file->move($uploadPath, $fileName);
                    $item->banner_image = $fileName;
                }
            }
            $item->save();
        }

        if ($item) {
            if ($request->celebrity_closet_id != '') {
                return redirect('admin/celebrity-closet/list')->with('success', 'Celebrity Closet Updated Successfully');
            }
            return redirect('admin/celebrity-closet/list')->with('success', 'Celebrity Closet Added Successfully');
        }

        return redirect('admin/celebrity-closet/list')->with('error', 'Celebrity Closet is not inserted');
    }

    public function edit_celebrity_closet(Request $request)
    {
        $data['form_id'] = $form_id = $request->form_id;
        $data['CelebrityCloset'] = CelebrityCloset::where('id', $form_id)->first();
        return view('admin.pages.celebrity_closet.celebrity_closet_form_html', $data);
    }

    public function delete($id)
    {
        $item = CelebrityCloset::where('id', $id)->first();
        if ($item && !empty($item->banner_image)) {
            $filePath = public_path('upload/celebrity_closet/' . $item->banner_image);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }
        CelebrityCloset::where('id', $id)->delete();
        return redirect()->back();
    }
}
