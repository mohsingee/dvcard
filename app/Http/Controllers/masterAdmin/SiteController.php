<?php

namespace App\Http\Controllers\masterAdmin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


use Session;
use Auth,Redirect,View,File,Config,Image,Hash;
use DB;


class SiteController extends Controller
{
    public function addressUpdatePage(Request $request)
  {

      $users['address_datas'] = DB::table('site_profile')->where('site_profile_id',1)->get();
      $page_title = "Edit Address";
      return view('masters.site_update.site_update',compact('page_title'),$users);
  }


  public function addressEditUpdate(Request $request)
    {

        $input = $request->all();
        DB::table('site_profile')->where('site_profile_id',1)->update($input);

        $request->session()->flash('alert-success','Address Updated !!');
        return Redirect::route('addressUpdate');
         
    }
}
