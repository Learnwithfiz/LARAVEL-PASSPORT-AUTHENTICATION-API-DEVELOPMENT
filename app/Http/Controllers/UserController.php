<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
class UserController extends Controller
{
    public function OnRegister(Request $req)
    {
       $name =  $req->name;
       $email = $req->email;
       $pass =  Hash::make($req->pass);
       $data = User::create([
            'name'=>$name,
            'email'=>$email,
            'password'=>$pass
       ]);
       $token = $data->createToken('passport_token')->accessToken;
       return response()->json([
        'msg'=>'Data Insert Success',
        'status'=>true,
        'data'=>$data,
        'token'=>$token
       ]);
    }
    public function OnLogin(Request $req)
    {
        $email = $req->email;
        $pass = $req->pass;
         
        $credintional = ['email'=>$email,'password'=>$pass];
        if(!Auth::attempt($credintional))
        {
            return response()->json([
                'msg'=>"user Email or Password Invalid"
            ]) ; 
        }
        
        $data = Auth::user(); 
        $token = $data->createToken('passport_token')->accessToken;
         return response()->json([
                'msg'=>"Success",
                'data'=>$data,
                'token'=>$token 
            ]) ; 

    }
    public function OnAdminDashboard()
    {
        $data = Auth::user();
        return response()->json([
                'msg'=>"Welcome Admin Dashboard",
                'data'=>$data
            ]) ; 
    }
    public function OnLogout(Request $req)
    {
        $user = Auth::user();
        $req->user()->token()->revoke();
         return response()->json([
                'msg'=>"Succesfully Logout",
            ]) ; 
    }
}
