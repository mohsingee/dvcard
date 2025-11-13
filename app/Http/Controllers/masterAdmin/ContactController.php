<?php

namespace App\Http\Controllers\masterAdmin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use Session;
use Auth,Redirect,View,File,Config,Image,Hash;
use DB;

class ContactController extends Controller
{
    public function contactPage(Request $request)
    {
      $data['contact_data'] = DB::table('contact')->orderBy('contact_id', 'desc')->get();
      $page_title = "Contact List";
      return view('masters.contact.contact',compact('page_title'),$data);
    }

    public function contactDelete_format(Request $request,$contact_id)
    {
        DB::table('contact')->where('contact_id','=',$contact_id)->delete();
        $request->session()->flash('alert-success','Contact has been deleted Successfully!!');
        return Redirect::route('contact');
    }
}
