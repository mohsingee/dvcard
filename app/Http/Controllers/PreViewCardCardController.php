<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Auth,Redirect,route,Session,View,Validator,Config,Hash;
use DB;
use App\User;

class PreViewCardCardController extends Controller
{
    public function preViewCardPage(Request $request, $visitor_id)
    {
        $page_title = "Pre View Visiting Card - Digi vCard";
        
        $id = DB::table('users')->where('visitor_id', $visitor_id)->value('id');
        $user_id = DB::table('user_information')->where('user_id', $id)->value('user_id');
        
        if($user_id != "")
        {
            $theme_slug = DB::table('user_information')->where('user_id', $user_id)->value('theme');
        
            $blade_file = DB::table('theme_slug')->where('slug', $theme_slug)->value('blade_file');

            $data['user_info'] = DB::table('user_information')->where('user_id', $user_id)->get();

            $data['socialLink_data'] = DB::table('sociallink')
                ->join('link', 'link.link_id', '=', 'sociallink.link_id')
                ->where('sociallink.user_id', $user_id)->get();

            $achiv_name = DB::table('achievement')->where('user_id', $user_id)->value('user_id');

            $data['achiv_info'] = DB::table('achievement')->where('user_id', $user_id)->get();

            $data['exp_info'] = DB::table('experience')->where('user_id', $user_id)->get();

            $data['edu_info'] = DB::table('education')->where('user_id', $user_id)->get();

            $data['skil_info'] = DB::table('skil')->where('user_id', $user_id)->get();
            
            $data['product_data'] = DB::table('product')->where('user_id', $user_id)->get();
            
            $data['payment_info'] = DB::table('paymentlink')->join('payment', 'payment.payment_id', '=', 'paymentlink.payment_id')->where('paymentlink.user_id', $user_id)->get();
            
            $data['shoping_info'] = DB::table('shopinglink')->join('shoping', 'shoping.shoping_id', '=', 'shopinglink.shoping_id')->where('shopinglink.user_id', $user_id)->get();

            /*echo "<pre>";
            print_r ($data);
            echo "</pre>";*/
          return view('front.visiting.'.$blade_file,compact('page_title', 'achiv_name','visitor_id'), $data);
        }
        else
        {
            return redirect('/');
        }
        
    }
}
