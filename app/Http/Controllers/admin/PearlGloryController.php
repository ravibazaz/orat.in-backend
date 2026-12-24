<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\admin\PearlGlory;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class PearlGloryController extends Controller
{
    public function pearlGloryList()
    {
        $data['title'] = 'Pearl Glory list';
        $data['PearlGlory'] =PearlGlory::orderBy('event_date', 'desc')->orderBy('id', 'desc')->get();
        return view('admin.pages.pearl_glory.pearl_glory_list', $data);
    }

    public function add_pearl_glory_form_html()
    {
        return view('admin.pages.pearl_glory.pearl_glory_form_html');
    }

    public function add_pearl_glory(Request $request)
    {
        if ($request->event_id != '') {
            $PearlGlory =PearlGlory::findOrFail($request->event_id);

            if (isset($request->document) && !empty($request->document)) {
                if ($request->hasFile('document')) {
                    $validator = Validator::make($request->all(), [
                        'document' => 'required',
                        'event_date' => 'required|date',
                    ]);

                    if ($validator->fails()) {
                        return redirect()->back()->withErrors($validator->messages());
                    }

                    if (!empty($PearlGlory->banner_image)) {
                        $filePath = public_path('upload/pearl_glory/' . $PearlGlory->banner_image);
                        if (File::exists($filePath)) {
                            File::delete($filePath);
                        }
                    }

                    $file = $request->file('document');
                    $fileName = time() . uniqid() . '.' . $file->getClientOriginalExtension();
                    $uploadPath = public_path('upload/pearl_glory');
                    if (!File::exists($uploadPath)) {
                        File::makeDirectory($uploadPath, 0755, true);
                    }
                    $file->move($uploadPath, $fileName);
                    $PearlGlory->banner_image = $fileName;
                }
            } else {
                $validator = Validator::make($request->all(), [
                    'event_date' => 'required|date',
                ]);

                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator->messages());
                }
            }

            $PearlGlory->url = $request->url;
            $PearlGlory->title = $request->title;
            $PearlGlory->event_date = $request->event_date;
            $PearlGlory->updated_by = Auth::user()->id;
            $PearlGlory->save();
        } else {
            $validator = Validator::make($request->all(), [
                'document' => 'required',
                'event_date' => 'required|date',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator->messages());
            }

            $PearlGlory = new PearlGlory();
            $PearlGlory->title = $request->title;
            $PearlGlory->url = $request->url;
            $PearlGlory->event_date = $request->event_date;
            $PearlGlory->created_by = Auth::user()->id;

            if (isset($request->document) && !empty($request->document)) {
                if ($request->hasFile('document')) {
                    $file = $request->file('document');
                    $fileName = time() . uniqid() . '.' . $file->getClientOriginalExtension();
                    $uploadPath = public_path('upload/pearl_glory');
                    if (!File::exists($uploadPath)) {
                        File::makeDirectory($uploadPath, 0755, true);
                    }
                    $file->move($uploadPath, $fileName);
                    $PearlGlory->banner_image = $fileName;
                }
            }
            $PearlGlory->save();
        }

        if ($PearlGlory) {
            if ($request->event_id != '') {
                return redirect('admin/pearl-glory/list')->with('success', 'PearlGlory Updated Successfully');
            } else {
                return redirect('admin/pearl-glory/list')->with('success', 'PearlGlory Added Successfully');
            }
        }

        return redirect('admin/pearl-glory/list')->with('error', 'PearlGlory is not inserted');
    }

    public function edit_pearl_glory(Request $request)
    {
        $data['form_id'] = $form_id = $request->form_id;
        $data['PearlGlory'] =PearlGlory::where('id', $form_id)->first();
        return view('admin.pages.pearl_glory.pearl_glory_form_html', $data);
    }

    public function delete_pearl_glory($id)
    {
        $PearlGlory =PearlGlory::where('id', $id)->first();
        if ($PearlGlory && !empty($PearlGlory->banner_image)) {
            $filePath = public_path('upload/pearl_glory/' . $PearlGlory->banner_image);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }
       PearlGlory::where('id', $id)->delete();
        return redirect()->back();
    }
}
