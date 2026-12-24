<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;


use App\Models\ExhibitionTravel;
use App\Models\ExhibitionCommission;
use App\Models\ExhibitionFees;
use App\Models\ExhibitionFood;
use App\Models\ExhibitionHotel;
use App\Models\ExhibitionOtherCurrier;
use App\Models\ExhibitionOtherCurrierCharge;
use App\Models\ExhibitionOtherFabrication;
use App\Models\ExhibitionOtherFabricationCharge;
use App\Models\ExhibitionOtherMiscExpenses;
use App\Models\ExhibitionOtherStall;
use App\Models\ExhibitionOtherPackagingMaterial;
use App\Models\admin\Exhibition;
use App\Models\admin\ExhibitionProduct;
use App\Models\admin\Category;
use App\Models\admin\Designer;
use App\Models\admin\ProductOccution;
use App\Models\admin\ProductColor;
use App\Models\admin\ProductSize;
use App\Models\admin\ExhibitionProductVariant;
use App\Models\admin\ExhibitionInventory;
use App\Models\Product;
use App\Models\User;
use App\Models\ExpenseDetail;
use App\Models\ExhibitionHotelPayment;
use Auth;
use DB;
use File;
use Hash;

class ExhibitionExpenseController extends Controller
{
    public function models_list(){
        $data['title']='Exhibition model';
        $data['expensedetails'] = ExpenseDetail::with(['exhibitions'])->where('exhibition_type','model')->get();
        return view('admin.pages.exhibition.expensemodel.model_list',$data);
    }
    public function models_create(){
        $exhibition=Exhibition::get();
        $exhibition_user=User::where('user_type','exhibition')->get();
        return view('admin.pages.exhibition.expensemodel.create_model',compact('exhibition','exhibition_user'));
    }

    public function store_expense_model(Request $request)
    {
        // Begin transaction
        DB::beginTransaction();

        try {
        $model=new ExpenseDetail;
        $model->expenser_name=$request->model_name;
        $model->exhibition_id=$request->exhibition_id;
        $model->exhibition_type=$request->exhibition_type;
        //$model->organize_user=$request->organize_user;
        $model->created_by=Auth::user()->id;
        $model->save();

        $expensetravel=new ExhibitionTravel;
        $expensetravel->expense_id=$model->id;
        $expensetravel->date=$request->date;
        $expensetravel->travel_mode=$request->travel_mode;
        $expensetravel->expenses_cost=$request->expenses_cost;
        $expensetravel->note=$request->note;
        $expensetravel->payment_mode=$request->payment_mode;
        $expensetravel->save();

        $expensehotel=new ExhibitionHotel;
        $expensehotel->expense_id=$model->id;
        $expensehotel->hotel_name=$request->hotel_name;
        $expensehotel->city=$request->city;
        $expensehotel->checkin=$request->checkin;
        $expensehotel->checkout= $request->checkout;
        //$expensehotel->room_type=$request->room_type;
        //$expensehotel->expenses_cost=$request->expenses_cost_hotel;
        //$expensehotel->payment_mode=$request->payment_mode_hotel;
        $expensehotel->save();

        if($expensehotel)
        {
         if($request->hotel_pay_amount){
            $payment_mode = $request->input('payment_mode_hotel', []);
            $payment_amount = $request->input('hotel_pay_amount', []);

            for ($i = 0; $i < count($payment_amount); $i++) {
                ExhibitionHotelPayment::create([
                    'exhibition_hotel_id' => $expensehotel->id,
                    'payment_mode' => $payment_mode[$i] ?? null,
                    'payment_amount' => $payment_amount[$i] ?? null,
                ]);
            }
         }
        }

        /*$expensefood=new Exhibitionfood;
        $expensefood->expense_id=$model->id;
        $expensefood->food_name=$request->food_name;
        $expensefood->food_type=$request->food_type;
        $expensefood->date=$request->date_food;
        $expensefood->expenses_cost=$request->expenses_cost_food;
        $expensefood->payment_mode=$request->payment_mode_food;
        $expensefood->save();

        if($request->payment_mode_fees){
        $payment_date_fee = $request->input('date_fees', []);
        $payment_mode_fee = $request->input('payment_mode_fees', []);
        $payment_amount_fee = $request->input('payment_amount_fees', []);
        for($i = 0; $i < count($payment_amount_fee); $i++) {
        $expensefee=new ExhibitionFees;
        $expensefee->expense_id=$model->id;
        $expensefee->payment_date=$payment_date_fee[$i] ?? null;
        $expensefee->payment_mode=$payment_mode_fee[$i] ?? null;
        $expensefee->payment_amount=$payment_amount_fee[$i] ?? null;
        $expensefee->save();
        }
        }

        $expensecommission=new ExhibitionCommission;
        $expensecommission->expense_id=$model->id;
        $expensecommission->payment_date=$request->date_commission;
        $expensecommission->payment_mode=$request->payment_mode_commission;
        $expensecommission->payment_amount=$request->payment_amount_commission;
        $expensecommission->save();*/

        DB::commit();
        if($model->exhibition_type=="staff"){
            return redirect('admin/exhibition/expense/staff')->with('success', 'Staff Expense details is added');
        }
        if($model->exhibition_type=="model"){
            return redirect('admin/exhibition/expense/models')->with('success', 'Model Expense details is added');
        }
        if($model->exhibition_type=="owner"){
            return redirect('admin/exhibition/expense/owner')->with('success', 'Owner Expense details is added');
        }
       // return redirect('admin/exhibition/expense/models')->with('success', 'Model Expense details is added');

        }catch (\Exception $e) {
            // Rollback transaction
            DB::rollBack();

            // Temporarily surface error message for debugging
            return redirect('admin/exhibition/expense/models')->with('success', 'Model Expense is not added: ' . $e->getMessage());
        }

    }
    public function expense_view($id){
        $data['exhibition'] = Exhibition::get();
        $data['expense_details'] = ExpenseDetail::find($id);
        $data['ExhibitionTravel'] = ExhibitionTravel::where('expense_id',$id)->get();
        $data['ExhibitionCommission'] = ExhibitionCommission::where('expense_id',$id)->get();
        $data['ExhibitionFees'] = ExhibitionFees::where('expense_id',$id)->get();
        $data['ExhibitionFood'] = ExhibitionFood::where('expense_id',$id)->get();
        $data['ExhibitionHotel'] = ExhibitionHotel::where('expense_id',$id)->get();
        return view('admin.pages.exhibition.modeldetails_list',$data);
    }
    public function expense_travel_edit($id){
        $data['exhibition'] = Exhibition::get();
        $data['ExhibitionTravel'] = ExhibitionTravel::where('id',$id)->get();
        $data['expense_details']=ExpenseDetail::find($data['ExhibitionTravel'][0]['expense_id']);
        return view('admin.pages.exhibition.edit_travel_view',$data);
    }
    public function expense_hotel_edit($id){
        $data['exhibition'] = Exhibition::get();
        $data['ExhibitionHotel'] = ExhibitionHotel::where('id',$id)->get();
        $data['expense_details']=ExpenseDetail::find($data['ExhibitionHotel'][0]['expense_id']);
        return view('admin.pages.exhibition.edit_hotel_view',$data);
    }
    public function expense_food_edit($id){
        $data['exhibition'] = Exhibition::get();
        $data['ExhibitionFood'] = ExhibitionFood::where('id',$id)->get();
        $data['expense_details']=ExpenseDetail::find($data['ExhibitionFood'][0]['expense_id']);
        return view('admin.pages.exhibition.edit_food_view',$data);
    }
    public function expense_fees_edit($id){
        $data['exhibition'] = Exhibition::get();
        $data['ExhibitionFee'] = ExhibitionFees::where('id',$id)->get();
       /* if(!empty($data['ExhibitionFee'])){
            $data['expense_details']=ExpenseDetail::find($data['ExhibitionFee'][0]['expense_id']);
        }*/
 
        return view('admin.pages.exhibition.edit_fees_view',$data);
    }
    public function expense_commission_edit($id){
        $data['exhibition'] = Exhibition::get();
        $data['ExhibitionCommission'] = ExhibitionCommission::where('id',$id)->get();
        return view('admin.pages.exhibition.edit_commission_view',$data);
    }

    public function expense_update($id,Request $request){
        if($request->ex_type =='travel'){
        $expensetravel=ExhibitionTravel::find($id);
        //$expensetravel->expense_id=$model->id;
        $expensetravel->date=$request->date;
        $expensetravel->travel_mode=$request->travel_mode;
        // newly added fields
        $expensetravel->current_place = $request->current_place;
        $expensetravel->destination = $request->destination;
        $expensetravel->expenses_cost=$request->expenses_cost;
        $expensetravel->note=$request->note;
        $expensetravel->payment_mode=$request->payment_mode;
        $expensetravel->updated_by= Auth::user()->id;
        $expensetravel->update();
        }
        if($request->ex_type =='hotel'){
            $expensehotel=ExhibitionHotel::find($id);
            $expensehotel->hotel_name=$request->hotel_name;
            $expensehotel->city=$request->city;
            $expensehotel->checkin=$request->checkin;
            $expensehotel->checkout= $request->checkout;
            $expensehotel->updated_by= Auth::user()->id;
            $expensehotel->update();
    
            if($expensehotel)
            {
             if($request->hotel_pay_amount){
                $payment_mode = $request->input('payment_mode_hotel', []);
                $payment_amount = $request->input('hotel_pay_amount', []);
                $deletevar=ExhibitionHotelPayment::where('exhibition_hotel_id',$request->hotel_id)->Delete(); 
                for ($i = 0; $i < count($payment_amount); $i++) {
                    ExhibitionHotelPayment::create([
                        'exhibition_hotel_id' => $expensehotel->id,
                        'payment_mode' => $payment_mode[$i] ?? null,
                        'payment_amount' => $payment_amount[$i] ?? null,
                    ]);
                }
            }else{
                $var=ExhibitionHotelPayment::where('exhibition_hotel_id',$request->hotel_id)->get()->toArray();
            if($var){
                $deletevar1=ExhibitionHotelPayment::where('exhibition_hotel_id',$request->hotel_id)->delete(); 
            }
            }
            }
        }
        if($request->ex_type =='food'){
            $expensefood=Exhibitionfood::find($id);
            $expensefood->food_name=$request->food_name;
            $expensefood->food_type=$request->food_type;
            $expensefood->date=$request->date_food;
            $expensefood->expenses_cost=$request->expenses_cost_food;
            $expensefood->payment_mode=$request->payment_mode_food;
            $expensefood->updated_by= Auth::user()->id;
            $expensefood->update();
        }

        if($request->ex_type =='fees'){
            $payment_date_fee = json_encode(array_values($request->input('date_fees', [])),true);
            $payment_mode_fee = json_encode(array_values($request->input('payment_mode_fees', [])),true);
            $payment_amount_fee = json_encode(array_values($request->input('payment_amount_fees', [])),true);
            $expensefee=ExhibitionFees::find($id);
            $expensefee->payment_date=$payment_date_fee ?? null;
            $expensefee->payment_mode=$payment_mode_fee ?? null;
            $expensefee->payment_amount= $payment_amount_fee ?? null;
            $expensefee->updated_by= Auth::user()->id;
            $expensefee->update();     
        }

        if($request->ex_type =='commission'){
            $expensecommission=ExhibitionCommission::find($id);
            //$expensecommission->expense_id=$model->id;
            $expensecommission->payment_date=$request->date_commission;
            $expensecommission->payment_mode=$request->payment_mode_commission;
            $expensecommission->payment_amount=$request->payment_amount_commission;
            $expensecommission->updated_by= Auth::user()->id;
            $expensecommission->update();
        }
       
        if($request->ex_type =='travel'){
            return back()->with('success', 'Travel Expense is Updated successfully!');
        }
        if($request->ex_type =='hotel'){
            //return redirect('admin/exhibition/expense/models')->with('success', 'Model Expense details is updated');
            return back()->with('success', 'Hotel Expense is Updated successfully!');
        }
        if($request->ex_type =='food'){
            return back()->with('success', 'Food Expense is Updated successfully!');
        }
        if($request->ex_type =='fees'){
            return back()->with('success', 'Fees Expense is Updated successfully!');
        }
        if($request->ex_type =='commission'){
            return back()->with('success', 'Commission Expense is Updated successfully!');
        }
    }
    public function models_edit($id){
        $data['exhibition'] = Exhibition::get();
        $data['expense_details'] = ExpenseDetail::find($id);
        $data['ExhibitionTravel'] = ExhibitionTravel::where('expense_id',$id)->get();
        $data['ExhibitionCommission'] = ExhibitionCommission::where('expense_id',$id)->get();
        $data['ExhibitionFee'] = ExhibitionFees::where('expense_id',$id)->get();
        $data['ExhibitionFood'] = ExhibitionFood::where('expense_id',$id)->get();
        $data['ExhibitionHotel'] = ExhibitionHotel::where('expense_id',$id)->get();
        $data['exhibition_user'] = User::where('user_type','exhibition')->get();
       // $data['ExhibitionHotelPayment'] = ExhibitionHotelPayment::where('exhibition_hotel_id',$data['ExhibitionHotel'][0]['id'])->get();
        return view('admin.pages.exhibition.expensemodel.edit_model',$data);
    }

    public function update_expense_model($id,Request $request)
    {
        // Begin transaction
        DB::beginTransaction();

        try {
        $model=ExpenseDetail::find($id);
        $model->expenser_name=$request->model_name;
        $model->exhibition_id=$request->exhibition_id;
        //$model->organize_user=$request->organize_user;
        $model->updated_by=Auth::user()->id;
        $model->update(); 

        $expensetravel=ExhibitionTravel::find($request->travel_id);
        $expensetravel->expense_id=$model->id;
        $expensetravel->date=$request->date;
        $expensetravel->travel_mode=$request->travel_mode;
        $expensetravel->expenses_cost=$request->expenses_cost;
        $expensetravel->note=$request->note;
        $expensetravel->payment_mode=$request->payment_mode;
        $expensetravel->update();

        $expensehotel=ExhibitionHotel::find($request->hotel_id);
        $expensehotel->expense_id=$model->id;
        $expensehotel->hotel_name=$request->hotel_name;
        $expensehotel->city=$request->city;
        $expensehotel->checkin=$request->checkin;
        $expensehotel->checkout= $request->checkout;
        //$expensehotel->room_type=$request->room_type;
        //$expensehotel->expenses_cost=$request->expenses_cost_hotel;
        //$expensehotel->payment_mode=$request->payment_mode_hotel;
        $expensehotel->update();

        if($expensehotel)
        {
         if($request->hotel_pay_amount){
            $payment_mode = $request->input('payment_mode_hotel', []);
            $payment_amount = $request->input('hotel_pay_amount', []);
            $deletevar=ExhibitionHotelPayment::where('exhibition_hotel_id',$request->hotel_id)->Delete(); 
            for ($i = 0; $i < count($payment_amount); $i++) {
                ExhibitionHotelPayment::create([
                    'exhibition_hotel_id' => $expensehotel->id,
                    'payment_mode' => $payment_mode[$i] ?? null,
                    'payment_amount' => $payment_amount[$i] ?? null,
                ]);
            }
        }else{
            $var=ExhibitionHotelPayment::where('exhibition_hotel_id',$request->hotel_id)->get()->toArray();
        if($var){
            $deletevar1=ExhibitionHotelPayment::where('exhibition_hotel_id',$request->hotel_id)->delete(); 
        }
        }
        }

        $expensefood=Exhibitionfood::find($request->food_id);
        $expensefood->expense_id=$model->id;
        $expensefood->food_name=$request->food_name;
        $expensefood->food_type=$request->food_type;
        $expensefood->date=$request->date_food;
        $expensefood->expenses_cost=$request->expenses_cost_food;
        $expensefood->payment_mode=$request->payment_mode_food;
        $expensefood->update();


        if($request->payment_mode_fees){
            $payment_date_fee = $request->input('date_fees', []);
            
            $payment_mode_fee = $request->input('payment_mode_fees', []);
            $payment_amount_fee = $request->input('payment_amount_fees', []);
            $deletevar=ExhibitionFees::where('expense_id',$model->id)->Delete(); 
            for($i = 0; $i < count($payment_amount_fee); $i++) {
            $expensefee=new ExhibitionFees;
            $expensefee->expense_id=$model->id;
            $expensefee->payment_date=$payment_date_fee[$i] ?? null;
            $expensefee->payment_mode=$payment_mode_fee[$i] ?? null;
            $expensefee->payment_amount=$payment_amount_fee[$i] ?? null;
            $expensefee->save();
            }
            }else{
            $fees=ExhibitionFees::where('id',$request->fee_id)->get()->toArray();
            if($fees){
            $deletevar1=ExhibitionFees::where('id',$request->fee_id)->delete(); 
            } 
            }

        $expensecommission=ExhibitionCommission::find($request->commission_id);
        $expensecommission->expense_id=$model->id;
        $expensecommission->payment_date=$request->date_commission;
        $expensecommission->payment_mode=$request->payment_mode_commission;
        $expensecommission->payment_amount=$request->payment_amount_commission;
        $expensecommission->update();

        DB::commit();
        if($model->exhibition_type=="model"){
            return redirect('admin/exhibition/expense/models')->with('success', 'Model Expense details is updated');

        }
        if($model->exhibition_type=="staff"){
            return redirect('admin/exhibition/expense/staff')->with('success', 'Staff Expense details is updated');

        }
        if($model->exhibition_type=="owner"){
            return redirect('admin/exhibition/expense/owner')->with('success', 'Owner Expense details is updated');

        }

        //return redirect('admin/exhibition/expense/models')->with('success', 'Model Expense details is updated');

        }catch (\Exception $e) {
            // Rollback transaction
            DB::rollBack();

            //return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            return redirect('admin/exhibition/expense/models')->with('success', 'Model Expense is not updated');
        }

    }


    //exhibition expense for staff..
    public function staff_list(){
        $data['expensedetails'] = ExpenseDetail::where('exhibition_type','staff')->get();
        $data['title']='Exhibition staff';
        return view('admin.pages.exhibition.expensestaff.list',$data);
    }

    public function staff_create(){
        $exhibition=Exhibition::get();
        return view('admin.pages.exhibition.expensestaff.create',compact('exhibition'));
    }
    public function staff_edit($id){
        $data['exhibition'] = Exhibition::get();
        $data['expense_details'] = ExpenseDetail::find($id);
        $data['ExhibitionTravel'] = ExhibitionTravel::where('expense_id',$id)->get();
        $data['ExhibitionCommission'] = ExhibitionCommission::where('expense_id',$id)->get();
        $data['ExhibitionFee'] = ExhibitionFees::where('expense_id',$id)->get();
        $data['ExhibitionFood'] = ExhibitionFood::where('expense_id',$id)->get();
        $data['ExhibitionHotel'] = ExhibitionHotel::where('expense_id',$id)->get();
        return view('admin.pages.exhibition.expensestaff.edit',$data);
    }

    //exhibition expense for owner..
    public function owner_list(){
        $data['expensedetails'] = ExpenseDetail::where('exhibition_type','owner')->get();
        $data['title']='Exhibition owner';
        return view('admin.pages.exhibition.expenseowner.list',$data);
    }
    public function owner_create(){
        $exhibition=Exhibition::get();
        return view('admin.pages.exhibition.expenseowner.create',compact('exhibition'));
    }
    public function owner_edit($id){
        $data['exhibition'] = Exhibition::get();
        $data['expense_details'] = ExpenseDetail::find($id);
        $data['ExhibitionTravel'] = ExhibitionTravel::where('expense_id',$id)->get();
        $data['ExhibitionCommission'] = ExhibitionCommission::where('expense_id',$id)->get();
        $data['ExhibitionFee'] = ExhibitionFees::where('expense_id',$id)->get();
        $data['ExhibitionFood'] = ExhibitionFood::where('expense_id',$id)->get();
        $data['ExhibitionHotel'] = ExhibitionHotel::where('expense_id',$id)->get();
        return view('admin.pages.exhibition.expenseowner.edit',$data);
    }
    public function others_list(){
        $data['title']='Exhibition others';
        $data['stall_rent']=ExhibitionOtherStall::get();
        $data['courier']=ExhibitionOtherCurrier::get();
        $data['miscexpenses']=ExhibitionOtherMiscExpenses::get();
        $data['fabrication']=ExhibitionOtherFabrication::get();
        $data['packagingmaterial']=ExhibitionOtherPackagingMaterial::get();

        return view('admin.pages.exhibition.others_list',$data);
    }
    public function create_stall_expenses(){
        $exhibition=Exhibition::get();
        return view('admin.pages.exhibition.expenseother.createstall',compact('exhibition'));
    }
    public function store_exhibition_stall_rent(Request $request){
        $exhibitionotherstall=new ExhibitionOtherStall;
        //$exhibitionotherstall->type='stall_rent';
        $exhibitionotherstall->exhibition_id=$request->exhibition_id;
        $exhibitionotherstall->date=$request->stall_date;
        $exhibitionotherstall->payment_mode=$request->payment_mode;
        $exhibitionotherstall->payment_amount=$request->payment_amount;
        $exhibitionotherstall->created_by=Auth()->user()->id;
        $exhibitionotherstall->save();
        if($exhibitionotherstall){
        return redirect('admin/exhibition/expense/others')->with('success', 'Stall rent  details is added');
        }
    }
    public function stall_rent_edit($id){
        $exhibition=Exhibition::get();
        $stall_rent=ExhibitionOtherStall::where('id',$id)->get();
        return view('admin.pages.exhibition.expenseother.editstall',compact('exhibition','stall_rent')); 
    }
    public function update_stall_rent($id,Request $request){
        $exhibitionotherstall=ExhibitionOtherStall::find($id);
        $exhibitionotherstall->exhibition_id=$request->exhibition_id;
        $exhibitionotherstall->date=$request->stall_date;
        $exhibitionotherstall->payment_mode=$request->payment_mode;
        $exhibitionotherstall->payment_amount=$request->payment_amount;
        $exhibitionotherstall->updated_by=Auth()->user()->id;
        $exhibitionotherstall->update();
        if($exhibitionotherstall){
            return redirect('admin/exhibition/expense/others')->with('success', 'Stall rent  details is updated');
        }
    }
    public function create_courier_expenses(){
        $exhibition=Exhibition::get();
        return view('admin.pages.exhibition.expenseother.createcourier',compact('exhibition'));
    }
    public function store_exhibition_courier(Request $request){
        $exhibitionothercourier=new ExhibitionOtherCurrier;
        $exhibitionothercourier->exhibition_id=$request->exhibition_id;
        //$exhibitionothercourier->type='courier';
        $exhibitionothercourier->date=$request->date;
        $exhibitionothercourier->from_city=$request->from_city;
        $exhibitionothercourier->to_city=$request->to_city;
        $exhibitionothercourier->travel_mode=$request->travel_mode;
        $exhibitionothercourier->piece=$request->piece;
        $exhibitionothercourier->weight=$request->weight;
        $exhibitionothercourier->tracking_no=$request->tracking_no;
        $exhibitionothercourier->courier_charges=$request->courier_charges;
        $exhibitionothercourier->courier_company=$request->courier_company;
        $exhibitionothercourier->created_by=Auth()->user()->id;
        $exhibitionothercourier->save();
        if($exhibitionothercourier){
        return redirect('admin/exhibition/expense/others')->with('success', 'Courier details is added');
        }
    }
    public function courier_edit($id){
        $exhibition=Exhibition::get();
        $courier=ExhibitionOtherCurrier::where('id',$id)->get();
        $courierothercharges=ExhibitionOtherCurrierCharge::where('courier_id',$id)->get();
        return view('admin.pages.exhibition.expenseother.editcourier',compact('exhibition','courier','courierothercharges')); 
    }
    public function update_courier($id,Request $request){
        $exhibitionothercourier=ExhibitionOtherCurrier::find($id);
        $exhibitionothercourier->exhibition_id=$request->exhibition_id;
       $exhibitionothercourier->date=$request->date;
        /*$exhibitionothercourier->from_city=$request->from_city;
        $exhibitionothercourier->to_city=$request->to_city;
        $exhibitionothercourier->travel_mode=$request->travel_mode;
        $exhibitionothercourier->piece=$request->piece;
        $exhibitionothercourier->weight=$request->weight;
        $exhibitionothercourier->tracking_no=$request->tracking_no;
        $exhibitionothercourier->courier_charges=$request->courier_charges;
        $exhibitionothercourier->courier_company=$request->courier_company;*/
        $exhibitionothercourier->updated_by=Auth()->user()->id;
        $exhibitionothercourier->save();

        if($request->from_city){
            $from_city = $request->input('from_city', []);
            $to_city = $request->input('to_city', []);
            $travel_mode = $request->input('travel_mode', []);
            $piece = $request->input('piece', []);
            $weight = $request->input('weight', []);
            $tracking_no = $request->input('tracking_no', []);
            $courier_charges = $request->input('courier_charges', []);
            $courier_company = $request->input('courier_company', []);
            $deletevar=ExhibitionOtherCurrierCharge::where('courier_id',$id)->Delete(); 
            //for ($i = 0; $i < count($from_city); $i++) {
                foreach($from_city as $i=>$value) {
                ExhibitionOtherCurrierCharge::create([
                    'courier_id' => $id,
                    'from_city'=> $from_city[$i] ?? null,
                    'to_city'=> $to_city[$i] ?? null,
                    'travel_mode'=> $travel_mode[$i] ?? null,
                    'piece'=> $piece[$i] ?? null,
                    'weight'=> $weight[$i] ?? null,
                    'tracking_no'=>$tracking_no[$i] ?? null,
                    'courier_charges' => $courier_charges[$i] ?? null,
                    'courier_company' => $courier_company[$i] ?? null,
                ]);
            }
        }else{
            $var=ExhibitionOtherCurrierCharge::where('courier_id',$id)->get()->toArray();
        if($var){
            $deletevar1=ExhibitionOtherCurrierCharge::where('courier_id',$id)->delete(); 
        }
        }

        if($exhibitionothercourier){
        return redirect('admin/exhibition/expense/others')->with('success', 'Courier details is updated');
        }
    }
    public function create_mise_expenses(){
        $exhibition=Exhibition::get();
        return view('admin.pages.exhibition.expenseother.createmiscexpense',compact('exhibition'));
    }
    public function store_misc_expense(Request $request){
        $exhibitionothermisc=new ExhibitionOtherMiscexpenses;
        $exhibitionothermisc->exhibition_id=$request->exhibition_id;
       // $exhibitionothercourier->type='mise_expenses';
        $exhibitionothermisc->date=$request->date;
        $exhibitionothermisc->misc_expenses_details=$request->misc_expence_details;
        $exhibitionothermisc->misc_amount=$request->misc_amount;
        $exhibitionothermisc->created_by=Auth()->user()->id;
        $exhibitionothermisc->save();
        if($exhibitionothermisc){
        return redirect('admin/exhibition/expense/others')->with('success', 'Misc Expense details is added');
        }
    }
    public function misc_expense_edit($id){
        $exhibition=Exhibition::get();
        $misc=ExhibitionOtherMiscexpenses::where('id',$id)->get();
        return view('admin.pages.exhibition.expenseother.editmiscexpense',compact('exhibition','misc')); 
    }
    public function update_misc_expense($id,Request $request){
        $exhibitionothermisc=ExhibitionOtherMiscexpenses::find($id);
        $exhibitionothermisc->exhibition_id=$request->exhibition_id;
       // $exhibitionothercourier->type='mise_expenses';
        $exhibitionothermisc->date=$request->date;
        $exhibitionothermisc->misc_expenses_details=$request->misc_expence_details;
        $exhibitionothermisc->misc_amount=$request->misc_amount;
        $exhibitionothermisc->updated_by=Auth()->user()->id;
        $exhibitionothermisc->save();
        if($exhibitionothermisc){
        return redirect('admin/exhibition/expense/others')->with('success', 'Misc Expense details is updated');
        }
    }
    public function create_fabrication_expenses(){
        $exhibition=Exhibition::get();
        return view('admin.pages.exhibition.expenseother.createfabrication',compact('exhibition'));
    }
    public function store_fabrication(Request $request){
        // Begin transaction
        DB::beginTransaction();
        try {
        $exhibitionotherfabrication=new ExhibitionOtherFabrication;
        $exhibitionotherfabrication->exhibition_id=$request->exhibition_id;
        $exhibitionotherfabrication->type=$request->fabrication_type;
        $exhibitionotherfabrication->price=$request->price;
        $exhibitionotherfabrication->quantity=$request->quantity;
        $exhibitionotherfabrication->created_by=Auth()->user()->id;
        $exhibitionotherfabrication->save();
        if($request->amount){
            $details = $request->input('fabrication_details', []);
            $amount = $request->input('amount', []);
            $date = $request->input('date', []);
            for ($i = 0; $i < count($amount); $i++) {
                ExhibitionOtherFabricationCharge::create([
                    'other_fabrication_id' => $exhibitionotherfabrication->id,
                    'fabrication_details' => $details[$i] ?? null,
                    'fabrication_date' => $date[$i] ?? null,
                    'amount' => $amount[$i] ?? null,
                ]);
            }
        }
        DB::commit();
        if($exhibitionotherfabrication){
        return redirect('admin/exhibition/expense/others')->with('success', 'fabrication Expense details is added');
        }
        }catch (\Exception $e) {
        // Rollback transaction
        DB::rollBack();

        //return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        return redirect('admin/exhibition/expense/models')->with('success', 'Model Expense is not updated');
        }
    }
    public function fabrication_edit($id){
        $exhibition=Exhibition::get();
        $fabrication=ExhibitionOtherFabrication::where('id',$id)->get();
        return view('admin.pages.exhibition.expenseother.editfabrication',compact('exhibition','fabrication')); 
    }

    public function update_fabrication($id,Request $request){
        // Begin transaction
        DB::beginTransaction();
        try {
        $type = json_encode(array_values($request->input('fabrication_type', [])),true);
        $price = json_encode(array_values($request->input('price', [])),true);
        $quantity = json_encode(array_values($request->input('quantity', [])),true);
        $exhibitionotherfabrication=ExhibitionOtherFabrication::find($id);
        $exhibitionotherfabrication->exhibition_id=$request->exhibition_id;
        $exhibitionotherfabrication->type= $type;
        $exhibitionotherfabrication->price= $price;
        $exhibitionotherfabrication->quantity=$quantity;
        $exhibitionotherfabrication->updated_by=Auth()->user()->id;
        $exhibitionotherfabrication->update();

       /* if($request->fabrication_type){
            $type = $request->input('fabrication_type', []);
            $price = $request->input('price', []);
            $quantity = $request->input('quantity', []);
            $deletevar=ExhibitionOtherFabricationTypeCharge::where('other_fabrication_id',$id)->Delete(); 
            //for ($i = 0; $i < count($type); $i++) {
            foreach($type as $i=>$value){    
                ExhibitionOtherFabricationTypeCharge::create([
                    'other_fabrication_id' => $exhibitionotherfabrication->id,
                    'type' => $type[$i] ?? null,
                    'price' => $price[$i] ?? null,
                    'quantity' => $quantity[$i] ?? null,
                ]);
            }
        }else{
            $var=ExhibitionOtherFabricationTypeCharge::where('other_fabrication_id',$id)->get()->toArray();
        if($var){
            $deletevar1=ExhibitionOtherFabricationTypeCharge::where('other_fabrication_id',$id)->delete(); 
        }
        }*/


        if($request->amount){
            $details = $request->input('fabrication_details', []);
            $amount = $request->input('amount', []);
            $date = $request->input('date', []);
            $deletevar=ExhibitionOtherFabricationCharge::where('other_fabrication_id',$id)->Delete(); 
            for ($i = 0; $i < count($amount); $i++) {
                ExhibitionOtherFabricationCharge::create([
                    'other_fabrication_id' => $exhibitionotherfabrication->id,
                    'fabrication_details' => $details[$i] ?? null,
                    'fabrication_date' => $date[$i] ?? null,
                    'amount' => $amount[$i] ?? null,
                ]);
            }
        }else{
            $var=ExhibitionOtherFabricationCharge::where('other_fabrication_id',$id)->get()->toArray();
        if($var){
            $deletevar1=ExhibitionOtherFabricationCharge::where('other_fabrication_id',$id)->delete(); 
        }
        }
       
        DB::commit();
        if($exhibitionotherfabrication){
        return redirect('admin/exhibition/expense/others')->with('success', 'fabrication Expense details is updated');
        }
        }catch (\Exception $e) {
        // Rollback transaction
        DB::rollBack();

        //return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        return redirect('admin/exhibition/expense/others')->with('success', 'fabrication Expense details is not updated');
        }
    }
    public function create_packaging_material(){
        $exhibition=Exhibition::get();
        return view('admin.pages.exhibition.expenseother.createpackagingmaterial',compact('exhibition')); 
    }

    public function store_packaging_material(Request $request){

        $exhibitionotherpackagingmaterial=new ExhibitionOtherPackagingMaterial;
        $exhibitionotherpackagingmaterial->exhibition_id=$request->exhibition_id;
        $exhibitionotherpackagingmaterial->pp_amount=$request->pp_amount;
        $exhibitionotherpackagingmaterial->pp_date=$request->pp_date;
        $exhibitionotherpackagingmaterial->totbags_amount=$request->tot_amount;
        $exhibitionotherpackagingmaterial->totbags_date=$request->tot_date;
        $exhibitionotherpackagingmaterial->paperbags_amount=$request->paperbag_amount;
        $exhibitionotherpackagingmaterial->paperbages_date=$request->paperbag_date;
        $exhibitionotherpackagingmaterial->tags_amount=$request->tag_amount;
        $exhibitionotherpackagingmaterial->tags_date=$request->tag_date;
        $exhibitionotherpackagingmaterial->cartoon_amount=$request->cartoon_amount;
        $exhibitionotherpackagingmaterial->cartoon_date=$request->cartoon_date;
        $exhibitionotherpackagingmaterial->other_details=$request->other_details;
        $exhibitionotherpackagingmaterial->other_amount=$request->other_amount;
        $exhibitionotherpackagingmaterial->other_date=$request->other_date;
        $exhibitionotherpackagingmaterial->created_by=Auth()->user()->id;
        $exhibitionotherpackagingmaterial->save();

        if($exhibitionotherpackagingmaterial){
        return redirect('admin/exhibition/expense/others')->with('success', 'Packaging material Expense details is added');
        }
    }
    public function packagematerial_edit($id){
        $exhibition=Exhibition::get();
        $packagmaterial=ExhibitionOtherPackagingMaterial::where('id',$id)->get();
        return view('admin.pages.exhibition.expenseother.editpackagingmaterial',compact('exhibition','packagmaterial')); 
    }
    public function update_package_material($id,Request $request){

        $exhibitionotherpackagingmaterial=ExhibitionOtherPackagingMaterial::find($id);
        $exhibitionotherpackagingmaterial->exhibition_id=$request->exhibition_id;
        $exhibitionotherpackagingmaterial->pp_amount=$request->pp_amount;
        $exhibitionotherpackagingmaterial->pp_date=$request->pp_date;
        $exhibitionotherpackagingmaterial->totbags_amount=$request->tot_amount;
        $exhibitionotherpackagingmaterial->totbags_date=$request->tot_date;
        $exhibitionotherpackagingmaterial->paperbags_amount=$request->paperbag_amount;
        $exhibitionotherpackagingmaterial->paperbages_date=$request->paperbag_date;
        $exhibitionotherpackagingmaterial->tags_amount=$request->tag_amount;
        $exhibitionotherpackagingmaterial->tags_date=$request->tag_date;
        $exhibitionotherpackagingmaterial->cartoon_amount=$request->cartoon_amount;
        $exhibitionotherpackagingmaterial->cartoon_date=$request->cartoon_date;
        $exhibitionotherpackagingmaterial->other_details=$request->other_details;
        $exhibitionotherpackagingmaterial->other_amount=$request->other_amount;
        $exhibitionotherpackagingmaterial->other_date=$request->other_date;
        $exhibitionotherpackagingmaterial->updated_by=Auth()->user()->id;
        $exhibitionotherpackagingmaterial->update();

        if($exhibitionotherpackagingmaterial){
        return redirect('admin/exhibition/expense/others')->with('success', 'Packaging material Expense details is updated');
        }
    }
}