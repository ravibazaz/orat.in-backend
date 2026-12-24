<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


use App\Models\admin\Banner;
use App\Models\admin\Subbanner;
use Illuminate\Support\Facades\Auth;
use Config;
use Mail;

use App\Mail\ClientMail;
use DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;

class BannerController extends Controller
{
    private function applyBannerTimerFields(Banner $banner, Request $request): void
    {
        $timerEnabled = $request->boolean('timer_enabled');
        $banner->timer_enabled = $timerEnabled;

        if (!$timerEnabled) {
            $banner->timer_duration = (int) ($request->input('timer_duration') ?: 3600);
            $banner->timer_ends_at = null;
            return;
        }

        $duration = (int) $request->input('timer_duration', 3600);
        if ($duration < 1) {
            $duration = 3600;
        }
        $banner->timer_duration = $duration;

        if ($request->filled('timer_ends_at')) {
            $banner->timer_ends_at = Carbon::parse($request->timer_ends_at);
        } else {
            $banner->timer_ends_at = Carbon::now()->addSeconds($duration);
        }
    }

    /**
     * Optional schedule: with the switch on, the banner shows only from "Show from" to "Show until"
     * (India time in the form, stored as UTC). Either may be empty for an open-ended schedule.
     */
    private function scheduleErrors(Request $request): array
    {
        if (!$request->boolean('schedule_enabled')) return [];
        $from = $request->input('schedule_starts_at');
        $until = $request->input('schedule_ends_at');
        if (!$from && !$until) {
            return ['schedule_starts_at' => 'Choose a start and/or end date for the schedule, or switch scheduling off.'];
        }
        try {
            $tz = Banner::SCHEDULE_TIMEZONE;
            if ($from && $until && Carbon::parse($until, $tz)->lessThanOrEqualTo(Carbon::parse($from, $tz))) {
                return ['schedule_ends_at' => '"Show until" must be after "Show from".'];
            }
        } catch (\Throwable $e) {
            return ['schedule_starts_at' => 'Invalid schedule date.'];
        }
        return [];
    }

    private function applyBannerScheduleFields(Banner $banner, Request $request): void
    {
        $enabled = $request->boolean('schedule_enabled');
        $banner->schedule_enabled = $enabled;
        $toUtc = fn ($value) => $value ? Carbon::parse($value, Banner::SCHEDULE_TIMEZONE)->setTimezone('UTC') : null;
        $banner->schedule_starts_at = $enabled ? $toUtc($request->input('schedule_starts_at')) : null;
        $banner->schedule_ends_at = $enabled ? $toUtc($request->input('schedule_ends_at')) : null;
    }

    public function bannerList()
    {
        $data['title'] = 'banner list';
        $data['Banner'] = Banner::get();
        return view('admin.pages.banner.banner_list', $data);
    }

    public function add_banner_form_html()
    {

        return view('admin.pages.banner.banner_form_html');
    }

    public function add_banner(Request $request)
    {
        if ($errors = $this->scheduleErrors($request)) {
            return redirect()->back()->withErrors($errors);
        }

        if ($request->banner_id != '') {
            $Banner = Banner::findOrFail($request->banner_id);
            $Banner->title = '';
            if (isset($request->document) && !empty($request->document)) {
                if ($request->hasFile('document')) {
                    $validator = Validator::make($request->all(), [
                        'document' => 'required|dimensions:width=1290,height=600',
                    ]);

                    if ($validator->fails()) {
                        return redirect()->back()->withErrors($validator->messages());
                    }

                    if (!empty($Banner->banner_image)) {
                        $filePath = public_path('upload/banner/' . $Banner->banner_image);

                        if (File::exists($filePath)) {
                            File::delete($filePath);
                        }
                    }

                    $file = $request->file('document');
                    $fileName = time() . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('upload/banner'), $fileName);
                    $Banner->banner_image = $fileName;

                    /*  $c_image=$request->file('document');
                    $milisecond=round(microtime(true)*1000);
                    $name=$c_image->getClientOriginalName();
                    $actual_name=str_replace(" ","_",$name);
                    $uploadName=$milisecond."_".$actual_name;
                    $c_image->move(public_path().'/upload/banner/',$uploadName);
                    $url = media_url('upload/banner/'.$uploadName);
                    $c_image = $uploadName;
                    //$Banner->banner_image = $url;
                    if ($Banner->banner_image != null) {
                        $filePath=public_path('upload/banner/'.$Banner->banner_image);
                        if (File::exists($filePath)) {
                            File::delete($filePath);
                        }
                    }
                    $Banner->banner_image = $uploadName; */
                }
            }
            $Banner->url = $request->url;
            $Banner->title = $request->title;
            $Banner->status = $request->input('status') === 'inactive' ? 'inactive' : 'active';
            $this->applyBannerTimerFields($Banner, $request);
            $this->applyBannerScheduleFields($Banner, $request);
            $Banner->save();
        } else {
            $validator = Validator::make($request->all(), [
                'document' => 'required|dimensions:width=1290,height=600',
            ]);

            if ($validator->fails()) {
                return redirect()->back()->withErrors($validator->messages());
            }
            $c_image = '';
            $Banner = new Banner();
            $Banner->title = $request->title;
            $Banner->url = $request->url;
            $Banner->status = $request->input('status') === 'inactive' ? 'inactive' : 'active';
            $Banner->created_by = Auth::user()->id;
            if (isset($request->document) && !empty($request->document)) {
                if ($request->hasFile('document')) {
                    $file = $request->file('document');
                    $fileName = time() . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('upload/banner'), $fileName);
                    $Banner->banner_image = $fileName;
                }
            }
            $this->applyBannerTimerFields($Banner, $request);
            $this->applyBannerScheduleFields($Banner, $request);
            $Banner->save();
        }
        if ($Banner) {
            if ($request->banner_id != '') {
                return redirect('admin/banner/list')->with('success', 'Banner Updated Successfully');
            } else {
                return redirect('admin/banner/list')->with('success', 'Banner Added Successfully');
            }
        } else {
            return redirect('admin/banner/list')->with('success', 'Banner is not inserted');
        }
    }

    public function edit_banner(Request $request)
    {

        $data['form_id'] = $form_id = $request->form_id;

        $data['Banner'] = Banner::where('id', $form_id)->first();

        return view('admin.pages.banner.banner_form_html', $data);
    }

    public function delete($id)
    {

        $data['Banner'] = Banner::where('id', $id)->delete();
        return redirect()->back();
    }

    public function subbannerList()
    {
        $data['title'] = 'Sub banner list';
        $data['SubBanner'] = Subbanner::get();
        return view('admin.pages.subbanner.subbanner_list', $data);
    }

    public function edit_subbanner(Request $request)
    {

        $data['form_id'] = $form_id = $request->form_id;

        $data['SubBanner'] = Subbanner::where('id', $form_id)->first();

        return view('admin.pages.subbanner.subbanner_form_html', $data);
    }

    public function update_subbanner(Request $request)
    {
        if ($request->banner_id != '') {
            $Banner = Subbanner::findOrFail($request->banner_id);
            if (isset($request->document) && !empty($request->document)) {
                if ($request->hasFile('document')) {
                    $c_image = $request->file('document');
                    $milisecond = round(microtime(true) * 1000);
                    $name = $c_image->getClientOriginalName();
                    $actual_name = str_replace(" ", "_", $name);
                    $uploadName = $milisecond . "_" . $actual_name;
                    $c_image->move(public_path() . '/upload/subbanner/', $uploadName);
                    $url = media_url('upload/subbanner/' . $uploadName);
                    $c_image = $uploadName;
                    //$Banner->banner_image = $url;
                    if ($Banner->img_file != null) {
                        $filePath = public_path('upload/subbanner/' . $Banner->img_file);
                        if (File::exists($filePath)) {
                            File::delete($filePath);
                        }
                    }
                    $Banner->img_file = $uploadName;
                }
            }
            $Banner->position = $request->position;
            $Banner->url = $request->url;
            $Banner->save();
        }

        if ($Banner) {
            return $this->sendResponse($Banner, 'Sub Banner Updated Successfully');
        } else {
            return $this->sendError('Insert Error.', ['error' => 'Sub Banner is not inserted']);
        }
    }
}
