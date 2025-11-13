<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Session;
use Auth,Redirect,View,File,Config,Image,Hash;
use DB;

class PasswordUpdateController extends Controller
{
     public function changePasswordPage(Request $request)
   {
   		$user_id = Auth::user()->id;
        $users['users_datas'] = DB::table('users')->where('user_role', 'FRONT')->where('id', $user_id)->get();
        $page_title = "User Panel List - Visiting Card";
       return view('front.password.passowrd',compact('page_title'),$users);
   }

   public function passwordsUpdatePage(Request $request,$id)
  {
      $users['users_data'] =  DB::table('users')->where('id','=',$id)->get();
      $page_title = "Edit User Panel - Visiting Card";
      return view('front.password.edit_password',compact('page_title'),$users);
  }

  public function forgotPasswordStore(Request $request)
    {

      $id = $request->id;
      $old_pass = Auth::user()->password;
      $old_password = $request->oldpassword;
      if((Hash::check($old_password , $old_pass)))
      {
          
        $input['password']=Hash::make($request['password']);
         $input['email']=$request->email; 
         DB::table('users')->where('id',$id)->update($input); 
          
          Auth::logout();
          $request->session()->flash('alert-danger','Password Updated Successfully!!'); 
          return Redirect('/');
          return redirect('/');
      }
      else
      {
         
          $request->session()->flash('alert-danger','Old Password does not match !!');
          return Redirect('changePassword');
          
      }
    }
}
