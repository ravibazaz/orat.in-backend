<?php

namespace App\Http\Controllers\app_api;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Passport\HasApiTokens;
use App\Models\User;
use App\Models\admin\Exhibition;

class UserController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt(['email' => $request->email, 'password' => $request->password, 'user_type'=>'exhibition'])) { //
            $user = Auth::user();
            // $tokenResult = $user->createToken('MyApp');
            $token = $user->createToken('appToken')->accessToken; // Use plainTextToken instead of accessToken
            // $token = $tokenResult->plainTextToken; // Use plainTextToken instead of accessToken
            $user_details=array(
                'id'=>$user->id,
                'email'=>$user->email,
                'name'=>$user->name,
                'user_type'=>$user->user_type,
            );
            $exhibition_details=Exhibition::where('id',$user->exhibition_id)->get();
            return response()->json([
                'success' => true,
                'data' => [
                    'token' => $token,
                    //'user' => $user,
                    'user' => $user_details,
                    'user_exhibition'=>$exhibition_details,
                ],
                'message' => 'User login successfully.'
            ]);
        } else {
            return response()->json(['error' => 'Unauthorized'], 401);
        }
    }

    public function data(Request $request)
    {
        //return response()->json(Auth::user(), 200);
        //if (!$request->user()) {
        return response()->json([
            'success' => true,
            'data' => [
                'user' => $request->user(),
            ],
            'message' => 'User Details.'
        ]);
    //}
    }

    public function logout(Request $request)
    {
        if (!$request->user()) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        $request->user()->token()->revoke();
        return response()->json(['message' => 'Successfully logged out']);
    }


}
