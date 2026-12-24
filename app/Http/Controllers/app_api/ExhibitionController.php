<?php

namespace App\Http\Controllers\app_api;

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
use App\Models\ExpenseDetail;
use App\Models\ExhibitionHotelPayment;
use App\Models\ExhibitionTravelPayment;
use App\Models\ExhibitionOtherPackagingMaterial;
use App\Models\ExpenseImage;
use App\Models\admin\Category;
use App\Http\Requests;
use Illuminate\Support\Facades\Auth;
use DB;
use Validator;
use Session;
use File;
use Mail;
use JD\Cloudder\Facades\Cloudder;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use App\Models\User;

class ExhibitionController extends Controller
{
    private function storeExpenseImages(Request $request, $expenseId)
    {
        // Photos sent as base64 text under expense_invoice (one or several)
        $base64Array = $request->input('expense_invoice');
        foreach (is_array($base64Array) ? $base64Array : [$base64Array] as $b64) {
            $this->saveExpenseImage($expenseId, $b64);
        }
        // ... or as uploaded files under invoice_file / invoice
        foreach (['invoice_file', 'invoice'] as $field) {
            if ($request->hasFile($field)) {
                $files = $request->file($field);
                foreach (is_array($files) ? $files : [$files] as $file) {
                    $this->saveExpenseImage($expenseId, $file);
                }
            }
        }
    }

    /**
     * Save one expense invoice photo / PDF as a real file in public/upload/expense_invoices (moved to S3
     * after the request, like every upload) and store its short path. Base64 text used to be stored
     * in expense_images.file (varchar 200), which cut every photo off after 200 characters.
     */
    private function saveExpenseImage($expenseId, $content): void
    {
        if (!$content) return;
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/heic' => 'heic', 'application/pdf' => 'pdf'];
        $dir = public_path('upload/expense_invoices');
        if (!is_dir($dir)) mkdir($dir, 0755, true);

        if ($content instanceof \Illuminate\Http\UploadedFile) {
            $mime = $content->getMimeType();
            if (!isset($allowed[$mime]) || $content->getSize() > 15 * 1024 * 1024) return;
            $name = uniqid('exp_') . '.' . $allowed[$mime];
            $content->move($dir, $name);
        } elseif (is_string($content)) {
            $raw = base64_decode(preg_replace('#^data:[^;]+;base64,#', '', trim($content)), true);
            if ($raw === false || $raw === '' || strlen($raw) > 15 * 1024 * 1024) return;
            $mime = (new \finfo(FILEINFO_MIME_TYPE))->buffer($raw);
            if (!isset($allowed[$mime])) return;
            $name = uniqid('exp_') . '.' . $allowed[$mime];
            file_put_contents($dir . '/' . $name, $raw);
        } else {
            return;
        }

        $uploadefile = new ExpenseImage;
        $uploadefile->expense_id = $expenseId;
        $uploadefile->file = 'upload/expense_invoices/' . $name;
        $uploadefile->save();
    }
    public function others_expenses(Request $request)
    {

        if ($request->type == 'stall_rent') {
            $create =  ExhibitionOtherStall::create([
                'exhibition_id' => Auth::user()->exhibition_id,
                'date' => $request->stall_date,
                'payment_mode' => $request->payment_mode,
                'payment_amount' => $request->payment_amount,
                'created_by' => Auth::user()->id,
            ]);
            $data =  $create; // Replace this with your actual data
            $message = 'stall rent data inserted successfully';
            //return $this->sendResponse($data, $message);
            return response()->json([
                "success" => true,
                //"data"=>$data,
                "message" => $message,
            ], 200);
        } else if ($request->type == 'courier') {
            $create =  ExhibitionOtherCurrier::create([
                'exhibition_id'   => Auth::user()->exhibition_id,
                'date'            => $request->courier_date,
                'created_by' => Auth::user()->id,
            ]);
            if($create){
                if($request->from_city){
                    $from_city = $request->input('from_city', []);
                    $to_city = $request->input('to_city', []);
                    $travel_mode = $request->input('travel_mode', []);
                    $piece = $request->input('piece', []);
                    $weight = $request->input('weight', []);
                    $tracking_no = $request->input('tracking_no', []);
                    $courier_charges = $request->input('courier_charges', []);
                    $courier_company = $request->input('courier_company', []);

                    for ($i = 0; $i < count($from_city); $i++) {
                        
                        ExhibitionOtherCurrierCharge::create([
                            'courier_id' => $create->id,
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
                }
            }

            $data =  $create; // Replace this with your actual data
            $message = 'Curier data inserted successfully';
            //return $this->sendResponse($data, $message);
            return response()->json([
                "success" => true,
                //"data"=>$data,
                "message" => $message,
            ], 200);
        } else if ($request->type == 'fabrication') {
            $type = json_encode(array_values($request->input('fab_type', [])),true);
            $price = json_encode(array_values($request->input('price', [])),true);
            $quantity = json_encode(array_values($request->input('quantity', [])),true);
            $create =  ExhibitionOtherFabrication::create([
                'type' =>  $type,
                'exhibition_id' => Auth::user()->exhibition_id,
                'price' =>  $price,
                'quantity' =>$quantity,
                'created_by' => Auth::user()->id,
            ]);
            if ($create) {
                if ($request->amount) {
                    $details = $request->input('fabrication_details', []);
                    $amount = $request->input('amount', []);
                    $date = $request->input('fabcharge_date', []);
                    for ($i = 0; $i < count($amount); $i++) {
                        ExhibitionOtherFabricationCharge::create([
                            'other_fabrication_id' => $create->id,
                            'fabrication_details' => $details[$i] ?? null,
                            'fabrication_date' => $date[$i] ?? null,
                            'amount' => $amount[$i] ?? null,
                        ]);
                    }
                }
            }

            $data =  $create; // Replace this with your actual data
            $message = 'fabrication data inserted successfully';

            // return $this->sendResponse($data, $message);
            return response()->json([
                "success" => true,
                //"data"=>$data,
                "message" => $message,
            ], 200);
        } else if ($request->type == 'mise_expenses') {

            /*$feature_image = '';
            if ($request->hasFile('file')) {
                $thumbnail = $request->file('file');
                $thumbnailName = Str::uuid() . '_' . $thumbnail->getClientOriginalName(); // Unique filename
                $feature_image = '/upload/' . $thumbnailName; // Adjust path as needed
                $thumbnail->move(public_path('upload'), $thumbnailName);
                
            }*/

            $create =  ExhibitionOtherMiscExpenses::create([
                //'type' => $request->type,
                'exhibition_id' => Auth::user()->exhibition_id,
                'date' => $request->misc_date,
                //'misc_expenses' => $request->misc_expenses,
                'misc_amount' => $request->misc_amount,
                'misc_expenses_details' => $request->misc_expence_details,
                //'file' => $feature_image,
                'created_by' => Auth::user()->id,
            ]);

            $data =  $create; // Replace this with your actual data
            $message = 'miscExpenses data inserted successfully';

            //return $this->sendResponse($data, $message);
            return response()->json([
                "success" => true,
                //"data"=>$data,
                "message" => $message,
            ], 200);
        } else if ($request->type == 'packaging_material') {
            $create =  ExhibitionOtherPackagingMaterial::create([
                'exhibition_id' => Auth::user()->exhibition_id,
                'pp_amount' => $request->pp_amount,
                'pp_date' => $request->pp_date,
                'totbags_amount' => $request->totbags_amount,
                'totbags_date' => $request->totbags_date,
                'paperbags_amount' => $request->paperbags_amount,
                'paperbages_date' => $request->paperbages_date,
                'tags_amount' => $request->tags_amount,
                'tags_date' => $request->tags_date,
                'cartoon_amount' => $request->cartoon_amount,
                'cartoon_date' => $request->cartoon_date,
                'other_date' => $request->other_date,
                'other_amount' => $request->other_amount,
                'other_details' => $request->other_details,
                'created_by' => Auth::user()->id,
            ]);
            $data =  $create; // Replace this with your actual data
            $message = 'packaging material data inserted successfully';

            return response()->json([
                "success" => true,
                //"data"=>$data,
                "message" => $message,
            ], 200);
        } else {
            return response()->json([
                "success" => false,
                //"data"=>$data,
                "message" => 'data not inserted',
            ], 400);
        }
    }

    public function expense_typename(Request $request)
    {
        $expense_details = ExpenseDetail::where('exhibition_id', Auth::user()->exhibition_id)
            ->where('exhibition_type', $request->exhibition_type)->whereNull('front_show')
            ->get(['id as expense_id','exhibition_id','exhibition_type','expenser_name']);
            
        
        return response()->json([
            "success" => true,
            "data" => $expense_details,
            "message" => 'expensedetials for ' . $request->exhibition_type,
        ], 200);
    }
    public function expense_userlist(Request $request)
    {
        $user_id=$request->user_id;
        $user_type=$request->user_type;
        $user=User::findOrFail($user_id);
        $expense_details = ExpenseDetail::where('exhibition_id', $user->exhibition_id)
            ->where('exhibition_type', $user_type)
            ->get();
        $usersd=array();
        $userslist=array();
         foreach ($expense_details as $key=> $item){
             $usersd['expense_id']=$item->id;
             $usersd['name']=$item->expenser_name;
             array_push($userslist,$usersd);
         }
        
        return response()->json([
            "success" => true,
            "data" => $userslist,
            "message" => 'user for ' . $request->user_type,
        ], 200);
    }

    public function exhibition_expenses_store(Request $request)
    {

        DB::beginTransaction();

        try {
            if (empty($request->expense_id)) {
                $exhibition_expense = new ExpenseDetail;
                $exhibition_expense->expenser_name = $request->expenser_name;
                //$exhibition_expense->exhibition_id=$request->exhibition_id;
                $exhibition_expense->exhibition_id = Auth::user()->exhibition_id;
                $exhibition_expense->exhibition_type = $request->exhibition_type;
                $exhibition_expense->created_by = Auth::user()->id;
                $exhibition_expense->front_show = 1;
                $exhibition_expense->save();
            }else{
                $exhibition_expense = ExpenseDetail::find($request->expense_id);
                if ($exhibition_expense) {
                    $exhibition_expense->expenser_name = $request->expenser_name;
                    $exhibition_expense->exhibition_type = $request->exhibition_type;
                    $exhibition_expense->updated_by = Auth::user()->id;
                    $exhibition_expense->front_show = 1;
                    $exhibition_expense->update();
                }else {
                    return response()->json(
                        [
                            "success" => false,
                            "message" => 'not fount this expense',
                        ],
                        400
                    );
                }
            }
        //if ($request->travel_mode) {
                $expensetravel = new ExhibitionTravel;
                $expensetravel->expense_id = $exhibition_expense->id;
                $expensetravel->date = $request->travel_date;
                $expensetravel->travel_mode = $request->travel_mode;
                $expensetravel->expenses_cost = $request->expenses_cost;
                $expensetravel->note = $request->note;
                $expensetravel->payment_mode = $request->payment_mode;
                //$expensetravel->created_by = Auth::user()->id;
                $expensetravel->save();
        //}
          
        //if ($request->hotel_name){
            $expensehotel = new ExhibitionHotel;
            $expensehotel->expense_id = $exhibition_expense->id;
            $expensehotel->hotel_name = $request->hotel_name;
            $expensehotel->city = $request->city;
            $expensehotel->checkin = $request->checkin;
            $expensehotel->checkout = $request->checkout;
            //$expensehotel->created_by = Auth::user()->id;
            $expensehotel->save();
        //}

        if ($expensehotel) {
            if ($request->hotel_pay_amount) {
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

        //if ($request->payment_mode_food) {
                $expensefood = new Exhibitionfood;
                $expensefood->expense_id = $exhibition_expense->id;
                $expensefood->food_name = $request->food_name;
                $expensefood->food_type = $request->food_type;
                $expensefood->date = $request->date_food;
                $expensefood->expenses_cost = $request->expenses_cost_food;
                $expensefood->payment_mode = $request->payment_mode_food;
               // $expensefood->created_by = Auth::user()->id;
                $expensefood->save();
        //}

            //if ($request->payment_mode_fees) {
                

                $payment_date_fee = json_encode($request->input('date_fees', []));
                $payment_mode_fee = json_encode($request->input('payment_mode_fees', []));
                $payment_amount_fee = json_encode($request->input('payment_amount_fees', []));
                $expensefee = new ExhibitionFees;
                $expensefee->expense_id=$exhibition_expense->id;
                $expensefee->payment_date=$payment_date_fee ?? null;
                $expensefee->payment_mode=$payment_mode_fee ?? null;
                $expensefee->payment_amount=$payment_amount_fee ?? null;
                //$expensefee->created_by = Auth::user()->id;
                $expensefee->save();
                
            //}
            //if ($request->payment_mode) {
                $expensecommission = new ExhibitionCommission;
                $expensecommission->expense_id = $exhibition_expense->id;
                $expensecommission->payment_date = $request->date_commission;
                $expensecommission->payment_mode = $request->payment_mode_commission;
                $expensecommission->payment_amount = $request->payment_amount_commission;
                //$expensecommission->created_by = Auth::user()->id;
                $expensecommission->save();
            //}

            if ($request->doc) {
                // base64 photos or uploaded files → real files (then S3), not text in the database
                foreach ((array) ($request->file('doc') ?: $request->doc) as $value) {
                    $this->saveExpenseImage($exhibition_expense->id, $value);
                }
            }

            DB::commit();
            if ($exhibition_expense) {
                return response()->json([
                    "success" => true,
                    "message" => $exhibition_expense->exhibition_type . ' successfully created',
                ], 200);
            } else {
                return response()->json(
                    [
                        "success" => false,
                        "message" => $exhibition_expense->exhibition_type . ' not created',
                    ],
                    400
                );
            }
        }catch (\Exception $e) {
            // Rollback transaction
            DB::rollBack();

            //return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            return response()->json(
                [
                    "success" => false,
                    "message" => $e->getMessage(),
                ],
                500
            );
        }
    }

    public function expense_travel(Request $request){

            $exhibition_expense = ExpenseDetail::findOrFail($request->expense_id);
            $user_id=$request->user_id;
            $user_type=$request->user_type;
            $user=User::findOrFail($user_id);
            if ($exhibition_expense) {
                $exhibition_expense->expenser_name = $exhibition_expense->expenser_name;
                $exhibition_expense->exhibition_type = $user_type;
                $exhibition_expense->updated_by = $user->id;
                $exhibition_expense->front_show = 1;
                $exhibition_expense->update();
            }else {
                return response()->json(
                    [
                        "success" => false,

                        "message" => 'Expense not found!',
                    ],
                    400
                );
            }
        $expensetravel = new ExhibitionTravel;
        $expensetravel->expense_id = $exhibition_expense->id;
        $expensetravel->date = date('Y-m-d',strtotime($request->date));
        $expensetravel->travel_mode = $request->travel_mode;
        $expensetravel->current_place = $request->current_place;
        $expensetravel->destination = $request->destination;
        $expensetravel->expenses_cost = $request->expenses_cost;
        // $expensetravel->note = $request->note;
        $expensetravel->payment_mode = $request->payment_mode;
        $expensetravel->created_by = $user_id;
        $expensetravel->save();
        $this->storeExpenseImages($request, $exhibition_expense->id);
        $data =  $expensetravel ; // Replace this with your actual data
        $message = 'Data added successfully';

       return response()->json([
            "success" => true,
            //"data" => $data,
            "message" => $message,
        ], 200);

    }

    public function expense_hotel(Request $request){

        $exhibition_expense = ExpenseDetail::findOrFail($request->expense_id);
            $user_id=$request->user_id;
            $user_type=$request->user_type;
            $user=User::findOrFail($user_id);
            if ($exhibition_expense) {
                $exhibition_expense->expenser_name = $exhibition_expense->expenser_name;
                $exhibition_expense->exhibition_type = $user_type;
                $exhibition_expense->updated_by = $user->id;
                $exhibition_expense->front_show = 1;
                $exhibition_expense->update();
            }else {
                return response()->json(
                    [
                        "success" => false,

                        "message" => 'Expense not found!',
                    ],
                    400
                );
            }
            $expensehotel = new ExhibitionHotel;
            $expensehotel->expense_id = $exhibition_expense->id;
            $expensehotel->hotel_name = $request->hotel_name;
            $expensehotel->city = $request->city;
            $expensehotel->checkin =  date('Y-m-d',strtotime($request->checkin));
            $expensehotel->checkout =  date('Y-m-d',strtotime($request->checkout));
            $expensehotel->expenses_cost = $request->expenses_cost;
            $expensehotel->payment_mode = $request->payment_mode;
            $expensehotel->created_by = $user_id;            
            $expensehotel->save();
        //}

        // if ($expensehotel) {
        //     if ($request->hotel_pay_amount) {
        //         $payment_mode = $request->input('payment_mode_hotel', []);
        //         $payment_amount = $request->input('hotel_pay_amount', []);

        //         for ($i = 0; $i < count($payment_amount); $i++) {
        //         ExhibitionHotelPayment::create([
        //             'exhibition_hotel_id' => $expensehotel->id,
        //             'payment_mode' => $payment_mode[$i] ?? null,
        //             'payment_amount' => $payment_amount[$i] ?? null,
        //             ]);
        //         }
        //     }
        // }

        $this->storeExpenseImages($request, $exhibition_expense->id);
        $data =  $expensehotel ; // Replace this with your actual data
        $message = 'Data added successfully';

       return response()->json([
            "success" => true,
           // "data" => $data,
            "message" => $message,
        ], 200);

    }

    public function expense_food(Request $request){

            $exhibition_expense = ExpenseDetail::findOrFail($request->expense_id);
            $user_id=$request->user_id;
            $user_type=$request->user_type;
            $user=User::findOrFail($user_id);
            if ($exhibition_expense) {
                $exhibition_expense->expenser_name = $exhibition_expense->expenser_name;
                $exhibition_expense->exhibition_type = $user_type;
                $exhibition_expense->updated_by = $user->id;
                $exhibition_expense->front_show = 1;
                $exhibition_expense->update();
            }else {
                return response()->json(
                    [
                        "success" => false,

                        "message" => 'Expense not found!',
                    ],
                    400
                );
            }
        
        $expensefood = new Exhibitionfood;
        $expensefood->expense_id = $exhibition_expense->id;
        $expensefood->food_name = $request->food_name;
        $expensefood->food_type = $request->food_type;
        $expensefood->date = date('Y-m-d',strtotime($request->date));
        $expensefood->expenses_cost = $request->expenses_cost;
        $expensefood->payment_mode = $request->payment_mode;
        $expensefood->created_by = $user_id;
        $expensefood->save();
        $this->storeExpenseImages($request, $exhibition_expense->id);
        $data =  $expensefood ; // Replace this with your actual data
        $message = 'Data added successfully';

       return response()->json([
            "success" => true,
            //"data" => $data,
            "message" => $message,
        ], 200);

    }

    public function expense_fees(Request $request){

         $exhibition_expense = ExpenseDetail::findOrFail($request->expense_id);
            $user_id=$request->user_id;
            $user_type=$request->user_type;
            $user=User::findOrFail($user_id);
            if ($exhibition_expense) {
                $exhibition_expense->expenser_name = $exhibition_expense->expenser_name;
                $exhibition_expense->exhibition_type = $user_type;
                $exhibition_expense->updated_by = $user->id;
                $exhibition_expense->front_show = 1;
                $exhibition_expense->update();
            }else {
                return response()->json(
                    [
                        "success" => false,

                        "message" => 'Expense not found!',
                    ],
                    400
                );
            }
    
                // $payment_date_fee = json_encode($request->input('date', []));
                // $payment_mode_fee = json_encode($request->input('payment_mode', []));
                // $payment_amount_fee = json_encode($request->input('expenses_cost', []));
                $expensefee = new ExhibitionFees;
                $expensefee->expense_id=$exhibition_expense->id;
                $expensefee->payment_date=date('Y-m-d',strtotime($request->date));
                $expensefee->payment_mode=$request->payment_mode;
                $expensefee->payment_amount=$request->expenses_cost;
                $expensefee->created_by = $user_id;
                $expensefee->save();
        $this->storeExpenseImages($request, $exhibition_expense->id);
        $data =  $expensefee ; // Replace this with your actual data
        $message = 'Data added successfully';

       return response()->json([
            "success" => true,
            //"data" => $data,
            "message" => $message,
        ], 200);

    }

    public function expense_commission(Request $request){

         $exhibition_expense = ExpenseDetail::findOrFail($request->expense_id);
            $user_id=$request->user_id;
            $user_type=$request->user_type;
            $user=User::findOrFail($user_id);
            if ($exhibition_expense) {
                $exhibition_expense->expenser_name = $exhibition_expense->expenser_name;
                $exhibition_expense->exhibition_type = $user_type;
                $exhibition_expense->updated_by = $user->id;
                $exhibition_expense->front_show = 1;
                $exhibition_expense->update();
            }else {
                return response()->json(
                    [
                        "success" => false,

                        "message" => 'Expense not found!',
                    ],
                    400
                );
            }
      
        $expensecommission = new ExhibitionCommission;
        $expensecommission->expense_id = $exhibition_expense->id;
        $expensecommission->payment_date = date('Y-m-d',strtotime($request->date));
        $expensecommission->payment_mode = $request->payment_mode;
        $expensecommission->payment_amount = $request->expenses_cost;
        $expensecommission->created_by = $user_id;
        $expensecommission->save();
        $this->storeExpenseImages($request, $exhibition_expense->id);
        $data =  $expensecommission ; // Replace this with your actual data
        $message = 'Data added successfully';

       return response()->json([
            "success" => true,
           // "data" => $data,
            "message" => $message,
        ], 200);

    }

    public function others_expenses_staff(Request $request)
    {

            $user_id=$request->user_id;
            $user=User::findOrFail($user_id);
            $create =  ExhibitionOtherStall::create([
                'exhibition_id' => $user->exhibition_id,
                'date' => date('Y-m-d',strtotime($request->stall_date)),
                'payment_mode' => $request->payment_mode,
                'payment_amount' => $request->payment_amount,
                'created_by' => $user_id,
            ]);
            $data =  $create; // Replace this with your actual data
            $message = 'Stall rent data inserted successfully';
            //return $this->sendResponse($data, $message);
            return response()->json([
                "success" => true,
                //"data"=>$data,
                "message" => $message,
            ], 200);
       
    }
     public function others_expenses_courier(Request $request)
    {

            $user_id=$request->user_id;
            $user=User::findOrFail($user_id);

          $create =  ExhibitionOtherCurrier::create([
                'exhibition_id'   => $user->exhibition_id,
                'date'            => date('Y-m-d',strtotime($request->date)),
                'created_by' => $user_id,
            ]);

            if($create){
                if($request->from_city){
                    $from_city = $request->input('from_city', []);
                    $to_city = $request->input('to_city', []);
                    $travel_mode = $request->input('travel_mode', []);
                    $piece = $request->input('piece', []);
                    $weight = $request->input('weight', []);
                    $tracking_no = $request->input('tracking_no', []);
                    $courier_charges = $request->input('courier_charges', []);
                    $courier_company = $request->input('courier_company', []);

                    for ($i = 0; $i < count($from_city); $i++) {
                        
                        ExhibitionOtherCurrierCharge::create([
                            'courier_id' => $create->id,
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
                }
            }

            $data =  $create; // Replace this with your actual data
            $message = 'Curier data inserted successfully';
            //return $this->sendResponse($data, $message);
            return response()->json([
                "success" => true,
                //"data"=>$data,
                "message" => $message,
            ], 200);
       
    }
      public function others_expenses_fabrication(Request $request)
    {

            $user_id=$request->user_id;
            $user=User::findOrFail($user_id);
            $type = $request->input('fab_type');
            $price = $request->input('price');
            $quantity = $request->input('quantity');
            $create =  ExhibitionOtherFabrication::create([
                'type' =>  $type,
                'exhibition_id' => $user->exhibition_id,
                'price' =>  $price,
                'quantity' =>$quantity,
                'created_by' => $user_id,
            ]);
            if ($create) {
                if ($request->amount) {
                    $details = $request->input('fabrication_details', []);
                    $amount = $request->input('amount', []);
                    $date = $request->input('fabcharge_date', []);
                    for ($i = 0; $i < count($amount); $i++) {
                        ExhibitionOtherFabricationCharge::create([
                            'other_fabrication_id' => $create->id,
                            'fabrication_details' => $details[$i] ?? null,
                            'fabrication_date' => date('Y-m-d',strtotime($date[$i])) ?? null,
                            'amount' => $amount[$i] ?? null,
                        ]);
                    }
                }
            }

            $data =  $create; // Replace this with your actual data
            $message = 'fabrication data inserted successfully';

            // return $this->sendResponse($data, $message);
            return response()->json([
                "success" => true,
                //"data"=>$data,
                "message" => $message,
            ], 200);
       
    }
      public function others_expenses_mise_expenses(Request $request)
    {
        $user_id=$request->user_id;
        $user=User::findOrFail($user_id);
        $create =  ExhibitionOtherMiscExpenses::create([
            //'type' => $request->type,
            'exhibition_id' => $user->exhibition_id,
            'date' => date('Y-m-d',strtotime($request->misc_date)),
            //'misc_expenses' => $request->misc_expenses,
            'misc_amount' => $request->misc_amount,
            'misc_expenses_details' => $request->misc_expence_details,
            //'file' => $feature_image,
            'created_by' => $user_id,
        ]);

        $data =  $create; // Replace this with your actual data
        $message = 'Mise Expenses data inserted successfully';

        //return $this->sendResponse($data, $message);
        return response()->json([
            "success" => true,
            //"data"=>$data,
            "message" => $message,
        ], 200);
   
    }
      public function others_expenses_packaging_material(Request $request)
    {
          $user_id=$request->user_id;
          $user=User::findOrFail($user_id);
          $create =  ExhibitionOtherPackagingMaterial::create([
                'exhibition_id' => $user->exhibition_id,
                'pp_amount' => $request->pp_amount,
                'pp_date' => date('Y-m-d',strtotime($request->pp_date)),
                'totbags_amount' => $request->totbags_amount,
                'totbags_date' => date('Y-m-d',strtotime($request->totbags_date)),
                'paperbags_amount' => $request->paperbags_amount,
                'paperbages_date' => date('Y-m-d',strtotime($request->paperbages_date)),
                'tags_amount' => $request->tags_amount,
                'tags_date' => date('Y-m-d',strtotime($request->tags_date)),
                'cartoon_amount' => $request->cartoon_amount,
                'cartoon_date' => date('Y-m-d',strtotime($request->cartoon_date)),
                'other_date' => date('Y-m-d',strtotime($request->other_date)),
                'other_amount' => $request->other_amount,
                'other_details' => $request->other_details,
                'created_by' => $user_id,
            ]);
            $data =  $create; // Replace this with your actual data
            $message = 'Packaging material data inserted successfully';

            return response()->json([
                "success" => true,
                //"data"=>$data,
                "message" => $message,
            ], 200);         
       
    }


    
}
