<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Auth,Redirect,route,Session,View,Validator,Config,Hash;
use DB;
use App\User;

class VisitingCardController extends Controller
{
    public function visitingCardPage(Request $request, $visitor_id)
    {
        $page_title = "Visiting Card - Digi vCard";
       
         
        $id = DB::table('users')->where('visitor_id', $visitor_id)->where('is_active', 'ACTIVE')->value('id');
       
        $user_id = DB::table('user_information')->where('user_id', $id)->where('is_active', 'ACTIVE')->value('user_id');
        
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
            
             $data['payment_info'] = DB::table('paymentlink')->join('payment', 'payment.payment_id', '=', 'paymentlink.payment_id')->where('paymentlink.user_id', $user_id)->get();
            
            $data['shoping_info'] = DB::table('shopinglink')->join('shoping', 'shoping.shoping_id', '=', 'shopinglink.shoping_id')->where('shopinglink.user_id', $user_id)->get();
            
            $data['product_data'] = DB::table('product')->where('user_id', $user_id)->get();
            
            
          
            return view('front.visiting.'.$blade_file,compact('page_title', 'achiv_name','visitor_id'), $data);
        }
        else
        {
            return redirect('/');
        }
        
    }
    function visitingCardshare(Request $request){
        $request->validate(['phone'=>'required']);
        //https://api.whatsapp.com/send?phone=9111234567890&text=https%3a%2f%2fmydvc.in%3fd%3dDIGITAL-VISITING-CARD%20Reply%20with%20Hi%20incase%20link%20is%20not%20clickable&source=&data=
        
        $phone = $request->country_code.$request->phone;
        //$text = str_replace("%20","",$request->link);
        $text = urlencode($request->link);
       
      
        $url = "https://api.whatsapp.com/send?phone=".$phone."&text=".$text;
        return redirect($url);
    }
}
