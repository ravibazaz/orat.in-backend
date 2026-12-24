<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\admin\Category;
use App\Models\admin\SubCategory;
use Illuminate\Support\Facades\Auth;
use Validator;
use Config;
use Mail;
use File;
use App\Mail\ClientMail;
use App\Models\ProductType;
use App\Models\Campaign;
use DB;


class CampaignController extends Controller
{
    //------------------- Category --------
    public function campaign()
    {
        $data['title'] = 'product Add';
        $data['campaign'] = Campaign::orderBy('id', 'desc')->get();
        return view('admin.pages.product.campaign.campaign', $data);
    }

    public function add_campaign_form_html()
    {

        return view('admin.pages.product.campaign.campaign_form_html');
    }


    public function add_campaign(Request $request)
    {

        if ($request->edit_id != '') {

            $capmaign = Campaign::findOrFail($request->edit_id);
            // update campaign title and link
            $capmaign->campaign_title = $request->input('campaign_title');
            $capmaign->campaign_link = $request->input('campaign_link');
            $capmaign->status = $request->input('status');
            if ($request->hasFile('cover')) {
                $file = $request->file('cover');
                $filename = time() . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('upload/category'), $filename);
                $capmaign->cover = $filename;
            }

            if ($request->hasFile('mobile_cover')) {
                $file = $request->file('mobile_cover');
                $filename = time() . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('upload/category'), $filename);
                $capmaign->mobile_cover = $filename;
            }

            if ($request->hasFile('icon')) {
                $file = $request->file('icon');
                $filename = time() . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('upload/category'), $filename);
                $capmaign->icon = $filename;
            }

            $capmaign->save();
        } else {
            // create new campaign
            $capmaign = new Campaign();
            $capmaign->campaign_title = $request->input('campaign_title');
            $capmaign->campaign_link = $request->input('campaign_link');
            $capmaign->status = $request->input('status');
            if ($request->hasFile('cover')) {
                $file = $request->file('cover');
                $filename = time() . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('upload/category'), $filename);
                $capmaign->cover = $filename;
            }

            if ($request->hasFile('mobile_cover')) {
                $file = $request->file('mobile_cover');
                $filename = time() . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('upload/category'), $filename);
                $capmaign->mobile_cover = $filename;
            }

            if ($request->hasFile('icon')) {
                $file = $request->file('icon');
                $filename = time() . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('upload/category'), $filename);
                $capmaign->icon = $filename;
            }
            $capmaign->save();
        }

        if ($capmaign) {
            if ($request->edit_id != '') {
                return $this->sendResponse($capmaign, 'Campaign Updated Successfully');
            } else {
                return $this->sendResponse($capmaign, 'Campaign Added Successfully');
            }
        } else {
            return $this->sendError('Insert Error.', ['error' => 'Campaign is not inserted']);
        }
    }

    public function edit_campaign(Request $request)
    {

        $data['form_id'] = $form_id = $request->form_id;

        $data['editData'] = Campaign::where('id', $form_id)->first();
        return view('admin.pages.product.campaign.campaign_form_html', $data);
    }

    public function delete_category($id)
    {

        $data['category'] = Category::where('id', $id)->forceDelete();
        return redirect()->back();
    }
}
