<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use App\Models\admin\Order;
use App\Models\Product;
use App\Models\User;
use Validator;
class AdminAuthController extends Controller
{
    public function login(){
        return view('admin.Auth.login');
    }
    public function adminLoginAction(Request $request){
        $inputs = $request->all();
       
            $rule=array(
                'email' => 'required|email|max:25|regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/',
                'password' => 'required|min:6'
                 );       

        


         $validator = \Validator::make($inputs,$rule);
 
        if ($validator->fails())
        {
                return redirect()->back()->withErrors($validator->messages());
        } 
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {

            if (strcasecmp((string) Auth::user()->user_type, 'admin') !== 0) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return redirect()->back()->withErrors('You have entered wrong Email or Password.');
            }
            $request->session()->regenerate();
            $request->session()->flash('success', 'Login Success');
            return redirect('admin/dashboard');
               
           
        } else {
            
            return redirect()->back()->withErrors('You have entered wrong Email or Password.');
        }
    }
    /** Dashboard: sales by day / month / year, order status, payments, customers, trend (India time). */
    public function dashboard(Request $request, \App\Services\DashboardStats $stats){
        $range = $request->input('range', 'month');
        [$start, $end, $startLocal, $endLocal, $label] = \App\Services\DashboardStats::period($range, $request->input('from'), $request->input('to'));
        // previous period of the same length, for the % change
        $length = $end->diffInSeconds($start);
        $previous = $range === 'all' ? null : $stats->summary($start->copy()->subSeconds($length), $start->copy());

        return view('admin.pages.dashboard.dashboard', [
            'range' => $range,
            'label' => $label,
            'from' => $startLocal->toDateString(),
            'to' => $endLocal->copy()->subDay()->toDateString(),
            'current' => $stats->summary($start, $end),
            'previous' => $previous,
            'trend' => $stats->trend($startLocal, $endLocal),
            'topProducts' => $stats->topProducts($start, $end),
            'recentOrders' => $stats->recentOrders(),
            'totals' => $stats->totals(),
        ]);
    }
    public function logout(Request $request){
        Auth::logout();


     $request->session()->flash('error','loged out');
     return redirect('/');
    }

    public function enquiry(){
        return view('admin.pages.enquiry.enquiry');
    }

}
