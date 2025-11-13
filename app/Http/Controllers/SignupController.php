<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Auth,Redirect,route,Session,View,Validator,Config,Hash;
use DB;
use App\User;

class SignupController extends Controller
{
    public function signupPage(Request $request)
    {
        $page_title = "Digi vCard";

        return view('front.signup.register',compact('page_title'));
    }
    
    public function registerStore(Request $request)
    {
        $visitor = DB::table('users')->orderby('id', 'desc')->limit(1)->value('id');
        $visitor_id = $visitor+1;
        
        $input = $request->all();
        $this->validate($request, [
            'email' => ['required','email', 'max:255', 'unique:users'],
            'password' => 'required|min:6',
            'is_active' => 'ACTIVE',
        ]);
        $input['password']=Hash::make($request['password']);
         $input['is_active']= "ACTIVE";
        $name = $request->name;
        $input['visitor_id']= $name.$visitor_id.date('y').date('m').date('d');
        unset($input['_token']);
        DB::table('users')->insert($input);
        
        $user_id = DB::getPdo()->lastInsertId();
        
        $data['user_id'] = $user_id;
        DB::table('user_information')->insert($data);
        
        if($request->isMethod('post')){
            $userdata = array(
                'email' 		=> 	$request->get('email'),
                'password' 		=> 	$request->get('password'),
                'user_role' 	=> 	'FRONT',
                
            );
            if (Auth::attempt($userdata)){
//                echo "Login";
           return redirect(url('wizard1'));
            }else{
                $request->session()->flash('alert-danger','Invaild Id and Password !!');
                return Redirect::back() ->withInput();
            }
        }
        else
        {
            return view('front.login.login');
        }
    }
}
