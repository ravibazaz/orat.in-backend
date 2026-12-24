<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\admin\UserAddress;
class CustomerController extends Controller
{
    public function customerList(){
        $data['title']='customer Lists';
        $data['customers'] = User::with(['orders'])->where('user_type','customer')->orderBy('id','DESC')->get();
        return view('admin.pages.customer.customer_list',$data);
    }
    public function customerview(Request $request){
       // $data['title']='customer Lists';
        $data['customers'] = User::where('id',$request->id)->first();
        $data['cus_address']=UserAddress::where('user_id',$request->id)->first();
        
        // If phone_no is not in User model, get it from UserAddress
        if (empty($data['customers']->phone_no) && !empty($data['cus_address']->phone)) {
            $data['customers']->phone_no = $data['cus_address']->phone;
        }
        
        return view('admin.pages.customer.customer_view',$data);
    }
    public function delete_customer($id)
        {
    
            $data['user'] = User::where('id', $id)->forceDelete();
            return redirect()->back();
        }
    public function overview(){
        $data['title']='customer Add';
        return view('admin.pages.customer.overview',$data);
    }
    public function security(){
        $data['title']='security Add';
        return view('admin.pages.customer.security',$data);
    }
    public function address_and_billing(){
        $data['title']='customer Add';
        return view('admin.pages.customer.address_and_billing',$data);
    }
    public function notification(){
        $data['title']='customer Add';
        return view('admin.pages.customer.notification',$data);
    }
}
