<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Auth,Redirect,route,Session,View,Validator,Config,Hash;
use DB;
use App\User;

class ThemeController extends Controller
{
    public function themeSelectPage(Request $request)
    {
        $page_title = "Your Theme Select Card - Digi vCard";
        $user_id = Auth::user()->id;
        
        
        $theme = DB::table('user_information')->where('user_id', $user_id)->value('theme');
        
        $data['theme_data'] = DB::table('theme_slug')->orderby('theme_slug_id', 'asc')->get();
        
        return view('front.theme.theme_select',compact('page_title', 'theme'), $data);
        
    }
    
    public function themeEditStore(Request $request)
    {
        $input = $request->all();
        $user_id = Auth::user()->id;
        
         DB::table('user_information')->where('user_id', $user_id)->update($input);
        $request->session()->flash('alert-success','Theme has been sucessfully updated.');
        return redirect()->back(); 
    }
}
