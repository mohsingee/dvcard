<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Auth,Redirect,route,Session,View,Validator,Config,Hash;
use DB;
use App\User;

class AboutController extends Controller
{
    public function aboutPage(Request $request)
    {
        $page_title = "About - Digi vCard";
        
        $user_id = Auth::user()->id;
        
        $data['user_data'] = DB::table('user_information')->where('user_id', $user_id)->get();

        return view('front.about.about',compact('page_title'), $data);
    }
    
    public function aboutStore(Request $request)
    {
        $user_id = Auth::user()->id;
        
        $input = $request->all();
        
        DB::table('user_information')->where('user_id', $user_id)->update($input);
        $request->session()->flash('alert-success','About Us has been sucessfully updated.');
        return redirect()->back(); 
    }
}
