<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\admin\Order;
use App\Models\admin\OrderProduct;
use App\Models\OrderProductCustomTailorDetail;
use Illuminate\Support\Facades\DB;
class ReportsController extends Controller
{
    public function salesReport(){
        $data['title']='Sales Report';
        $order_query = DB::table('order_products')
            ->select('orders.id as orderiD','orders.order_number','orders.total_amount','orders.status','products.product_title','products.sku','orders.created_at', 'order_products.product_id', 'order_products.gift_id' , 'users.name as user_name','users.email','users.phone_no')
            ->join('orders', 'order_products.order_id', '=', 'orders.id')
            ->join('products', 'order_products.user_id', '=', 'products.id')
            ->join('users', 'orders.user_id', '=', 'users.id'); 
         $Order = $order_query->where('order_products.product_id','!=',"")->orderBy('orders.order_number', 'desc')->get();
        $data['Order'] = $Order;
        return view('admin.pages.reports.sales',$data);
    }
    public function productReport(){
        $data['title']='Product Report';
        $data['orderstatus']=DB::table('orders')
            ->select('status')
            ->distinct()
            ->get();
        $order_query = DB::table('order_products')
            ->select('orders.id as orderiD','orders.order_number','orders.total_amount','orders.status','products.product_title','products.sku','orders.created_at', 'order_products.product_id', 'order_products.gift_id' , 'users.name as user_name','users.email','users.phone_no')
            ->join('orders', 'order_products.order_id', '=', 'orders.id')
            ->join('products', 'order_products.user_id', '=', 'products.id')
            ->join('users', 'orders.user_id', '=', 'users.id'); 
         $Order = $order_query->where('order_products.product_id','!=',"")->orderBy('orders.order_number', 'desc')->get();
        $data['Order'] = $Order;
        return view('admin.pages.reports.product',$data);
    }
    public function paymentReport(){
        $data['title']='Payment Report';
        return view('admin.pages.reports.payment',$data);
    }
}
