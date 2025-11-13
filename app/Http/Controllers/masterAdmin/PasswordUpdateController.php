<?php

namespace App\Http\Controllers\masterAdmin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


use Session;
use Auth,Redirect,View,File,Config,Image,Hash;
use DB;



class PasswordUpdateController extends Controller
{
    public function change_password_list(Request $request)
   {
        $users['users_datas'] = DB::table('users')->where('user_role', 'FRONT')->orderBy('id', 'desc')->get();
        $page_title = "User Panel List - Visiting Card";
       return view('masters.passwordupdate.change_password_list',compact('page_title'),$users);
   }
    
    public function admin_change_password_list(Request $request)
   {
        $users['admin_datas'] = DB::table('users')->where('user_role', 'ADMIN')->orderBy('id', 'desc')->get();
        $page_title = "Admin Panel List - Visiting Card";
       return view('masters.passwordupdate.adminpassword',compact('page_title'),$users);
   }
    
    public function passwordUpdateForamt(Request $request,$id)
  {
      $users['user_data'] =  DB::table('users')->where('id','=',$id)->get();
      $page_title = "Edit User - Visiting Card";
      return view('masters.passwordupdate.edit_change_password',compact('page_title'),$users);
  }
    
    
    public function passwordStatusUpdateSave(Request $request)
    {
        $input = $request->all();
        unset($input['_token']);
        DB::table('users')->where('id',$input['id'])->update($input);
        
        $request->session()->flash('alert-success','User Password Status Successfully Updated !!');
        return Redirect::route('change_password');
    }
    
    public function change_password_update_store(Request $request)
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
          return Redirect::route('/');
          return redirect('/');
      }
      else
      {
         
          $request->session()->flash('alert-danger','Old Password does not match !!');
          return Redirect::route('change_password');
          
      }
    }
}
