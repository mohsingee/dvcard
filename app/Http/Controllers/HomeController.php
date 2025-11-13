<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Auth,Redirect,route,Session,View,Validator,Config,Hash;
use DB;
use App\User;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $page_title = "Welcome to Digi vCard";
        
        $data['banner_data'] = DB::table('banner')->where('banner_id', 1)->get();

        return view('website.index',compact('page_title'), $data);
    }
    
    
    /* Samole VCard Code Start */
    
    public function sampleVCardPage(Request $request)
    {
        $page_title = "Sample VCard - Digi vCard";
        
        $data['banner_data'] = DB::table('banner')->where('banner_id', 2)->get();
        
        $data['theme_data'] = DB::table('theme_slug')->orderby('theme_slug_id', 'asc')->get();

        return view('website.samplecard.samplecard',compact('page_title'), $data);
    }
    
    /* Samole VCard Code End */
}
