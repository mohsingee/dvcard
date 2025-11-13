<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Auth,Redirect,route,Session,View,Validator,Config,Hash;
use DB;
use App\User;

class FreeTrialController extends Controller
{
    public function freeTrialPage(Request $request)
    {
        $page_title = "Free Trial - Digi vCard";

        $data['faq_data'] = DB::table('faq')->orderby('faq_id', 'desc')->get();
        $data['faqs_data'] = DB::table('faq_des')->orderby('faq_des_id', 'desc')->get();
        $data['amount_data'] = DB::table('amount')->orderby('amount_id', 'desc')->get();
        $data['banner_data'] = DB::table('banner')->where('banner_id', 2)->get();

        return view('website.freetrial.freetrial',compact('page_title'), $data);
    }
}
