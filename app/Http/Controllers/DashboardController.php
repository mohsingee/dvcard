<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Auth,Redirect,route,Session,View,Validator,Config,Hash;
use DB;
use App\User;

class DashboardController extends Controller
{
    public function showdashboard(Request $request)
    { 
      $user_id = Auth::user()->id;
        $status = DB::table('user_information')->where('user_id', $user_id)->value('payment_status');
        return view('front.dashboard.dashboard', compact('status'));
    }
    
    
    public function userInformationStore(Request $request)
    {
       
        $input = $request->all();
        /*return $request;*/
        $user_id = Auth::user()->id;
        /*$input['user_id'] = $user_id;*/
        DB::table('user_information')->where('user_id', $user_id)->update($input);

            $request->session()->flash('alert-success','Your Information has been sucessfully added.');
            return view('front.wizard.wizard2');
    }
    
    public function userInformationProfileStore(Request $request)
    {
       
        $input = $request->all();
        $user_id = Auth::user()->id;
        
        if($request->file('image')!='')
          {
              $file=$request->file('image');
              $filename=$file->getClientOriginalName();
              $imgname = uniqid().$filename;

              $input['image']= $imgname;       
              $destinationPath=public_path('upload/userinformation/');       
              $request->file('image')->move($destinationPath, $imgname);  
          } 
        
        if($request->file('logo')!='')
          {
              $file=$request->file('logo');
              $filename=$file->getClientOriginalName();
              $imgname = uniqid().$filename;

              $input['logo']= $imgname;       
              $destinationPath=public_path('upload/userinformation/');       
              $request->file('logo')->move($destinationPath, $imgname); 
            
              
          }
        
        
        DB::table('user_information')->where('user_id', $user_id)->update($input);
        $user['theme_data'] = DB::table('theme_slug')->orderby('theme_slug_id', 'asc')->get();
            $request->session()->flash('alert-success','Your Information has been sucessfully added.');
            return view('front.wizard.wizard3', $user);
    }
    
    public function userThemeStore(Request $request)
    {
       
        $input = $request->all();
        $user_id = Auth::user()->id;
        DB::table('user_information')->where('user_id', $user_id)->update($input);
        
        
        
        /* For Payment For */
        
        
        $user_id = Auth::user()->id;
        
        $payment_status = DB::table('user_information')->where('user_id', $user_id)->value('payment_status');
        
        $payment_date = DB::table('user_information')->where('user_id', $user_id)->value('payment_date');
        
        $total_amount = DB::table('amount')->where('amount_id', 1)->value('amount');
        
        $data['amount_data'] = DB::table('amount')->orderby('amount_id', 'asc')->get();
        
        
        $request->session()->flash('alert-success','Your Information has been sucessfully added.');
        return view('front.payment.payment',compact('payment_status', 'total_amount', 'payment_date'),$data);
    }
    
    public function logout()
    {
        Auth::logout();
        Session::flash('flash_notice',trans("messages.Login.logout"));
        return redirect(url('/'));
    }
}
