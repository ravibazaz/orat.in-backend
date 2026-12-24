<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\admin\CmsSetting;
use App\Models\admin\ShopOnlineText;
use App\Models\admin\ProductPriceSlab;
use Redirect;
use App\Models\admin\TaxSetting;
use App\Models\admin\RoleManagements;
use App\Models\admin\Newsletter;
use App\Models\User;
use App\Models\AppSetting;
use Hash;
use Validator;
class SettingController extends Controller
{
    public function profile(){
        $data['title']='setting Lists';
        return view('admin.pages.setting.profile',$data);
    }
    public function tax(){
        $data['title']='Tax Setting';
        $data['tax']=TaxSetting::where('id','1')->first();
        return view('admin.pages.setting.tax',$data);
    }
    public function add_tax(Request $request){
        $tax=TaxSetting::where('id','1')->first();
        $tax->tax_amount=$request->tax_amount;
        $tax->status=$request->status;
        $tax->save();
        if($tax){
            return redirect('admin/setting/tax')->with('success', 'Tax added successfully.');

        }
    }
    public function cms(){
        $data['title']='setting Lists';
        $data['cms']=CmsSetting::get();
        return view('admin.pages.setting.cms',$data);
    }
    public function cms_edit($id)
    {
        $cms = CmsSetting::findOrFail($id);
        $data['title'] = 'Edit CMS';
        $data['record'] = $cms;
        return view('admin.pages.setting.cms_edit', $data);
    }
    public function cms_edit_update(Request $request, $id)
    {
        $cms = CmsSetting::findOrFail($id);
        $cms->name = $request->input('name', $cms->name);
        $cms->status = (int)$request->input('status', $cms->status);
        $cms->save();

        return redirect('admin/setting/cms')->with('success', 'CMS setting updated successfully.');
    }
    public function shop_online_text()
    {
        $data['title'] = 'Shop Online Text';
        $data['record'] = ShopOnlineText::first();
        return view('admin.pages.setting.shop_online_text', $data);
    }
    public function shop_online_text_save(Request $request)
    {
        $request->validate([
            'content' => 'nullable|string',
        ]);

        $record = ShopOnlineText::first();
        if (!$record) {
            $record = new ShopOnlineText();
        }
        $record->content = $request->input('content');
        $record->save();

        return redirect()->back()->with('success', 'Content updated successfully.');
    }
    public function store(){
        $data['title']='setting Lists';
        return view('admin.pages.setting.store',$data);
    }
    public function pyments(){
        $data['title']='setting Add';
        return view('admin.pages.setting.pyments',$data);
    }
    public function checkout(){
        $data['title']='setting Add';
        return view('admin.pages.setting.checkout',$data);
    }
    public function shipping_and_delivery(){
        $data['title']='setting Add';
        return view('admin.pages.setting.shipping_and_delivery',$data);
    }
    public function location(){
        $data['title']='setting Add';
        return view('admin.pages.setting.location',$data);
    }
    public function notification(){
        $data['title']='setting Add';
        $data['notificationEmail'] = AppSetting::get('admin_notification_email', config('mail.admin_address'));
        return view('admin.pages.setting.notification',$data);
    }

    /** Where admin notification emails go (new order, new registration). One or more addresses, comma-separated. */
    public function notification_update(Request $request){
        $emails = array_values(array_filter(array_map('trim', explode(',', (string) $request->input('notification_email')))));
        if (empty($emails)) {
            return redirect()->back()->withInput()->withErrors(['notification_email' => 'Enter at least one email address.']);
        }
        foreach ($emails as $email) {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return redirect()->back()->withInput()->withErrors(['notification_email' => "\"$email\" is not a valid email address."]);
            }
        }
        AppSetting::put('admin_notification_email', implode(', ', array_unique($emails)));
        return redirect('admin/setting/notification')->with('success', 'Notification email saved.');
    }
     public function roles(){
        $data['title']='Role Management';
        $data['roles']=RoleManagements::with(['user'])->orderBy('id', 'desc')->get();
        return view('admin.pages.setting.roles.list',$data);
    }

    public function newsletters()
    {
        $data['title'] = 'Newsletter';
        $data['newsletters'] = Newsletter::orderBy('id', 'desc')->get();
        return view('admin.pages.setting.newsletter.list', $data);
    }

    public function delete_newsletter($id)
    {
        Newsletter::where('id', $id)->delete();
        return redirect('admin/setting/newsletters')->with('success', 'Newsletter email is deleted');
    }
    public function add_roles(){
        $data['title']='Role Management Add';
        return view('admin.pages.setting.roles.create',$data);
    }
    public function store_roles(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|max:75|unique:users|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
            'password' => 'required|min:6',
        ]);
     
        if ($validator->fails())
        {
                return redirect()->back()->withErrors($validator->messages());
        } 

        $user=new User;
        $user->name=$request->name;
        $user->email=$request->email;
        $user->password=bcrypt($request->password);
        $user->user_type='Admin';
        $user->status=$request->status;
        $user->save();

        $banner=0;
        if($request->has('banner')){
            $banner=1;
        }
        $master_details=0;
        if($request->has('master_details')){
            $master_details=1;
        }
        $products=0;
        if($request->has('products')){
            $products=1;
        }
        $discount_on_cart=0;
        if($request->has('discount_on_cart')){
            $discount_on_chart=1;
        }
        $user_management=0;
        if($request->has('user_management')){
            $user_management=1;
        }
        $orders=0;
        if($request->has('orders')){
            $orders=1;
        }
        $gift_cards_managements=0;
        if($request->has('gift_cards_managements')){
            $gift_cards_managements=1;
        }
        $coupons=0;
        if($request->has('coupons')){
            $coupons=1;
        }
        $book_appointments=0;
        if($request->has('book_appointments')){
            $book_appointments=1;
        }
        $reports=0;
        if($request->has('reports')){
            $reports=1;
        }
        $exihibitions=0;
        if($request->has('exihibitions')){
            $exihibitions=1;
        }
        $pearl_glory=0;
        if($request->has('pearl_glory')){
            $pearl_glory=1;
        }

        $events=0;
        if($request->has('events')){
            $events=1;
        }
        $celebrity_closet=0;
        if($request->has('celebrity_closet')){
            $celebrity_closet=1;
        }
        $blog=0;
        if($request->has('blog')){
            $blog=1;
        }
        $role_managements=0;
        if($request->has('role_managements')){
            $role_managements=1;
        }
        $settings=0;
        if($request->has('settings')){
            $settings=1;
        }
        $dashboards=0;
        if($request->has('dashboards')){
            $dashboards=1;
        }

        $role=new RoleManagements;
        $role->user_id=$user->id;
        $role->dashboards=$dashboards;
        $role->banner=$banner;
        $role->master_details=$master_details;
        $role->products=$products;
        $role->discount_on_cart=$discount_on_cart;
        $role->user_management=$user_management;
        $role->orders=$orders;
        $role->gift_cards_managements=$gift_cards_managements;
        $role->coupons=$coupons;
        $role->book_appointments=$book_appointments;
        $role->reports=$reports;
        $role->exihibitions=$exihibitions;
        $role->events=$events;
        $role->celebrity_closet=$celebrity_closet;
        $role->pearl_glory=$pearl_glory;
        $role->blog=$blog;
        $role->role_managements=$role_managements;
        $role->settings=$settings;        
        $role->status=$request->status;
        $role->save();
        if($role){
            return redirect('admin/setting/roles')->with('success', 'Roles added successfully.');

        }
    }

    public function edit_roles($id){

        $role=RoleManagements::where('id',$id)->first();
        $data['role']=$role;
        $data['user']=User::where('id',$role->user_id)->first();
        return view('admin.pages.setting.roles.edit',$data);
    }
    public function update_roles($id,Request $request){
        $role=RoleManagements::find($id);
        $user=User::where('id',$role->user_id)->first();
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|max:75|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/|unique:users,email,'.$user->id,
        ]);
     
        if ($validator->fails())
        {
                return redirect()->back()->withErrors($validator->messages());
        } 
        
        $user->name=$request->name;
        $user->email=$request->email;
        if($request->has('password') && $request->password!=''){
        $user->password=bcrypt($request->password);
         }
        $user->user_type='Admin';
        $user->status=$request->status;
        $user->save();

         $dashboards=$role->dashboards;
        if($request->has('dashboards')){
            $dashboards=1;
        }

        $banner=$role->banner;
        if($request->has('banner')){
            $banner=1;
        }
        $master_details=$role->master_details;
        if($request->has('master_details')){
            $master_details=1;
        }
        $products=$role->products;
        if($request->has('products')){
            $products=1;
        }
        $discount_on_cart=$role->discount_on_cart;
        if($request->has('discount_on_cart')){
            $discount_on_chart=1;
        }
        $user_management=$role->user_management;
        if($request->has('user_management')){
            $user_management=1;
        }
        $orders=$role->orders;
        if($request->has('orders')){
            $orders=1;
        }
        $gift_cards_managements=$role->gift_cards_managements;
        if($request->has('gift_cards_managements')){
            $gift_cards_managements=1;
        }
        $coupons=$role->coupons;
        if($request->has('coupons')){
            $coupons=1;
        }
        $book_appointments=$role->book_appointments;
        if($request->has('book_appointments')){
            $book_appointments=1;
        }
        $reports=$role->reports;
        if($request->has('reports')){
            $reports=1;
        }
        $exihibitions=$role->exihibitions;
        if($request->has('exihibitions')){
            $exihibitions=1;
        }

        $pearl_glory = isset($role->pearl_glory) ? $role->pearl_glory : 0;
        if($request->has('pearl_glory')){
            $pearl_glory=1;
        } else {
            $pearl_glory=0;
        }
        
        $events = isset($role->events) ? $role->events : 0;
        if($request->has('events')){
            $events=1;
        } else {
            $events=0;
        }
        $celebrity_closet = isset($role->celebrity_closet) ? $role->celebrity_closet : 0;
        if($request->has('celebrity_closet')){
            $celebrity_closet=1;
        } else {
            $celebrity_closet=0;
        }
        $blog=$role->blog;
        if($request->has('blog')){
            $blog=1;
        }
        $role_managements=$role->role_managements;
        if($request->has('role_managements')){
            $role_managements=1;
        }
        $settings=$role->settings;
        if($request->has('settings')){
            $settings=1;
        }

        $role->user_id=$user->id;
        $role->dashboards=$dashboards;
        $role->banner=$banner;
        $role->master_details=$master_details;
        $role->products=$products;
        $role->discount_on_cart=$discount_on_cart;
        $role->user_management=$user_management;
        $role->orders=$orders;
        $role->gift_cards_managements=$gift_cards_managements;
        $role->coupons=$coupons;
        $role->book_appointments=$book_appointments;
        $role->reports=$reports;
        $role->exihibitions=$exihibitions;
        $role->pearl_glory=$pearl_glory;
        $role->events=$events;
        $role->celebrity_closet=$celebrity_closet;
        $role->blog=$blog;
        $role->role_managements=$role_managements;
        $role->settings=$settings;         
        $role->status=$request->status;
        $role->save();
        return redirect('admin/setting/roles')->with('success', 'Roles is updated');

        
    }
     public function delete_role($id){
        $role=RoleManagements::where('id',$id)->first();
        $dusr=User::where('id',$role->user_id)->delete();
        $datr=RoleManagements::where('id', $id)->delete();
        return redirect('admin/setting/roles')->with('success', 'Role is deleted');
    }
    public function update_cms_status($id)
    {
        $cms=CmsSetting::find($id);
        if($cms->status == 1) {
            $cms->status = '0';
        } else {
            $cms->status = '1';
        }
        $cms->save();
        return Redirect::back()->with('success','Status Updated Successfully.');
    }

    public function product_price_manage(){
        $data['price_slab_list']=ProductPriceSlab::get();
        return view('admin.pages.setting.product_price_slab.list',$data);
    }
    public function product_price_slab_create(){
        return view('admin.pages.setting.product_price_slab.create');
    }
    public function store_product_price_slab(Request $request){
        $priceslab=new ProductPriceSlab;
        $priceslab->min_price=$request->min_price;
        $priceslab->max_price=$request->max_price;
        $priceslab->discount_type=$request->discount_type;
        $priceslab->discount_amount=$request->discount_amount;
        $priceslab->status=$request->status;
        $priceslab->created_by=Auth()->user()->id;
        $priceslab->save();
        if($priceslab){
            return redirect('admin/setting/product_price_manage')->with('success', 'Price range wise discount is added');

        }
    }
    public function product_price_slab_edit($id){
        $data['price_slab']=ProductPriceSlab::where('id',$id)->get();
        return view('admin.pages.setting.product_price_slab.edit',$data);
    }
    public function update_product_price_slab($id,Request $request){
        $priceslab=ProductPriceSlab::find($id);
        $priceslab->min_price=$request->min_price;
        $priceslab->max_price=$request->max_price;
        $priceslab->discount_type=$request->discount_type;
        $priceslab->discount_amount=$request->discount_amount;
        $priceslab->status=$request->status;
        $priceslab->updated_by=Auth()->user()->id;
        $priceslab->Update();
        if($priceslab){
            return redirect('admin/setting/product_price_manage')->with('success', 'Price range wise discount is updated');

        }
    }
    public function delete_product_price_slab($id){
        $data=ProductPriceSlab::where('id', $id)->delete();
        if($data){
            return redirect('admin/setting/product_price_manage')->with('success', 'Price range wise discount is deleted');

        }
    }
}
