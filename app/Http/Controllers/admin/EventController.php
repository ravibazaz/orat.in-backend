<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\admin\Event;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class EventController extends Controller
{
    public function eventList()
    {
        $data['title'] = 'Event list';
        $data['Event'] = Event::orderBy('event_date', 'desc')->orderBy('id', 'desc')->get();
        return view('admin.pages.events.event_list', $data);
    }

    public function add_event_form_html()
    {
        return view('admin.pages.events.event_form_html');
    }

    public function add_event(Request $request)
    {
        if ($request->event_id != '') {
            $Event = Event::findOrFail($request->event_id);

            if (isset($request->document) && !empty($request->document)) {
                if ($request->hasFile('document')) {
                    $validator = Validator::make($request->all(), [
                        'document' => 'required',
                        'event_date' => 'required|date',
                    ]);

                    if ($validator->fails()) {
                        return redirect()->back()->withErrors($validator->messages());
                    }

                    if (!empty($Event->banner_image)) {
                        $filePath = public_path('upload/events/' . $Event->banner_image);
                        if (File::exists($filePath)) {
                            File::delete($filePath);
                        }
                    }

                    $file = $request->file('document');
                    $fileName = time() . uniqid() . '.' . $file->getClientOriginalExtension();
                    $uploadPath = public_path('upload/events');
                    if (!File::exists($uploadPath)) {
                        File::makeDirectory($uploadPath, 0755, true);
                    }
                    $file->move($uploadPath, $fileName);
                    $Event->banner_image = $fileName;
                }
            } else {
                $validator = Validator::make($request->all(), [
                    'event_date' => 'required|date',
                ]);

                if ($validator->fails()) {
                    return redirect()->back()->withErrors($validator->messages());
                }
            }

            $Event->url = $request->url;
            $Event->title = $request->title;
            $Event->event_date = $request->event_date;
            $Event->updated_by = Auth::user()->id;
            $Event->save();
        } else {
            $validator = Validator::make($request->all(), [
                'document' => 'required',
                'event_date' => 'required|date',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator->messages());
            }

            $Event = new Event();
            $Event->title = $request->title;
            $Event->url = $request->url;
            $Event->event_date = $request->event_date;
            $Event->created_by = Auth::user()->id;

            if (isset($request->document) && !empty($request->document)) {
                if ($request->hasFile('document')) {
                    $file = $request->file('document');
                    $fileName = time() . uniqid() . '.' . $file->getClientOriginalExtension();
                    $uploadPath = public_path('upload/events');
                    if (!File::exists($uploadPath)) {
                        File::makeDirectory($uploadPath, 0755, true);
                    }
                    $file->move($uploadPath, $fileName);
                    $Event->banner_image = $fileName;
                }
            }
            $Event->save();
        }

        if ($Event) {
            if ($request->event_id != '') {
                return redirect('admin/events/list')->with('success', 'Event Updated Successfully');
            } else {
                return redirect('admin/events/list')->with('success', 'Event Added Successfully');
            }
        }

        return redirect('admin/events/list')->with('error', 'Event is not inserted');
    }

    public function edit_event(Request $request)
    {
        $data['form_id'] = $form_id = $request->form_id;
        $data['Event'] = Event::where('id', $form_id)->first();
        return view('admin.pages.events.event_form_html', $data);
    }

    public function delete($id)
    {
        $Event = Event::where('id', $id)->first();
        if ($Event && !empty($Event->banner_image)) {
            $filePath = public_path('upload/events/' . $Event->banner_image);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }
        Event::where('id', $id)->delete();
        return redirect()->back();
    }
}
