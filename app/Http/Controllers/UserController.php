<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Auth,Redirect,route,Session,View,Validator,Config,Hash;
use DB;
use App\User;

class UserController extends Controller
{
    public function Login(Request $request)
    {
        if(Auth::check()){
            if(Auth::user()->user_role=='FRONT') {
               return redirect(url('dashboard'));
            }
        }
        if($request->isMethod('post'))
        {
            $userdata = array(
                'email' 		=> 	$request->get('email'),
                'password' 		=> 	$request->get('password'),
                'user_role' 	=> 	'FRONT',
                
            );
            if (Auth::attempt($userdata)){
                if(Auth::user()->is_active == "ACTIVE")
                {
                    $user_id = Auth::user()->id;
                    $first_name = DB::table("user_information")->where('user_id', $user_id)->value('first_name');
                    $image = DB::table("user_information")->where('user_id', $user_id)->value('image');
                    $theme = DB::table("user_information")->where('user_id', $user_id)->value('theme');
                    $payment_status = DB::table("user_information")->where('user_id', $user_id)->value('payment_status');
                    if($first_name == "" || $first_name == "NULL")
                    {
                        return redirect(url('wizard1'));
                    }
                    else if($image == "" || $image == "NULL")
                    {
                        return redirect(url('wizard2'));
                    }
                    else if($theme == "" || $theme == "NULL")
                    {
                        return redirect(url('wizard3'));
                    }
                    else if($payment_status == "" || $payment_status == "NULL")
                    {
                        return redirect(url('payment'));
                    }
                    else
                    {
                        return redirect(url('dashboard'));
                    }
                    
                }
                else
                {
                    Auth::logout();
                    $request->session()->flash('alert-danger','Sorry!! , Your account is deactive by admin please contact this side admin !!');
                    return view('front.login.login');
                }
                
                
            }else{
                $request->session()->flash('alert-danger','Sorry!! , Invaild user id  and Password !!');
                return Redirect::back() ->withInput();
            }
        }
        else
        {
            return view('front.login.login');
        }
        
    }
    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->flash('alert-danger','You are Logout !!');
        return redirect(url('/'));
    }
}
