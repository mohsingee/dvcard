<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Auth,Redirect,route,Session,View,Validator,Config,Hash;
use DB;
use App\User;

class SocialLinkController extends Controller
{
    
    /* Social Code Start */
    
    
    public function socialLinkPage(Request $request)
    {
        $page_title = "Social Link - Digi vCard";
        
        $user_id = Auth::user()->id;
        
        $data['socialLink_data'] = DB::table('sociallink')
            ->join('link', 'link.link_id', '=', 'sociallink.link_id')
            ->where('sociallink.user_id', $user_id)->get();

        return view('front.sociallink.sociallink',compact('page_title'), $data);
    }
    
    public function addSocialLinkPage(Request $request)
    {
        $page_title = "Add Social Link - Digi vCard";
        
        $data['link_data'] = DB::table('link')->orderby('link_id', 'asc')->get();

        return view('front.sociallink.add_socialLink',compact('page_title'), $data);
    }
    
    public function socialLinkStore(Request $request)
    {
        $user_id = Auth::user()->id;
        
        $input = $request->all();
        $input['user_id'] = $user_id;
        DB::table('sociallink')->insert($input);
        $request->session()->flash('alert-success','Social Links has been sucessfully added.');
        return redirect('socialLink'); 
    }
    
    public function socialLinkUpdate(Request $request, $sociallink_id)
    {
        $page_title = "Edit Social Link - Digi vCard";
        
        $user_id = Auth::user()->id;
        
        $data['link_data'] = DB::table('link')->orderby('link_id', 'asc')->get();
        
        $data['socialLinks_data'] = DB::table('sociallink')->where('user_id', $user_id)->where('sociallink_id', $sociallink_id)->get();

        return view('front.sociallink.edit_socialLink',compact('page_title'), $data);
    }
    
    public function socialLinkEditStore (Request $request)
    {
        $sociallink_id = $request->sociallink_id;
        
        $input = $request->all();
        DB::table('sociallink')->where('sociallink_id', $sociallink_id)->update($input);
        $request->session()->flash('alert-success','Social Links has been sucessfully Updated.');
        return redirect('socialLink'); 
    }
    
    public function socialLinkDeleteFormat (Request $request, $sociallink_id)
    {
        
        DB::table('sociallink')->where('sociallink_id', $sociallink_id)->delete();
        $request->session()->flash('alert-success','Social Links has been sucessfully deleted.');
        return redirect('socialLink'); 
    }
    
     /* Social Code End */
    
    
    
    /* payment Code Start */
    
    
    public function paymentLinkPage(Request $request)
    {
        $page_title = "payment Link - Digi vCard";
        
        $user_id = Auth::user()->id;
        
        $data['paymentLink_data'] = DB::table('paymentlink')
            ->join('payment', 'payment.payment_id', '=', 'paymentlink.payment_id')
            ->where('paymentlink.user_id', $user_id)->get();

        return view('front.paymentlink.paymentlink',compact('page_title'), $data);
    }
    
    public function addPaymentLinkPage(Request $request)
    {
        $page_title = "Add payment Link - Digi vCard";
        
        $data['payment_data'] = DB::table('payment')->orderby('payment_id', 'asc')->get();

        return view('front.paymentlink.add_paymentLink',compact('page_title'), $data);
    }
    
    public function paymentLinkStore(Request $request)
    {
        $user_id = Auth::user()->id;
        
        $input = $request->all();
        $input['user_id'] = $user_id;
        DB::table('paymentlink')->insert($input);
        $request->session()->flash('alert-success','payment Links has been sucessfully added.');
        return redirect('paymentLink'); 
    }
    
    public function paymentLinkUpdate(Request $request, $paymentlink_id)
    {
        $page_title = "Edit payment Link - Digi vCard";
        
        $user_id = Auth::user()->id;
        
        $data['payment_data'] = DB::table('payment')->orderby('payment_id', 'asc')->get();
        
        $data['paymentLinks_data'] = DB::table('paymentlink')->where('user_id', $user_id)->where('paymentlink_id', $paymentlink_id)->get();

        return view('front.paymentlink.edit_paymentLink',compact('page_title'), $data);
    }
    
    public function paymentLinkEditStore (Request $request)
    {
        $paymentlink_id = $request->paymentlink_id;
        
        $input = $request->all();
        DB::table('paymentlink')->where('paymentlink_id', $paymentlink_id)->update($input);
        $request->session()->flash('alert-success','payment Links has been sucessfully Updated.');
        return redirect('paymentLink'); 
    }
    
    public function paymentLinkDeleteFormat (Request $request, $paymentlink_id)
    {
        
        DB::table('paymentlink')->where('paymentlink_id', $paymentlink_id)->delete();
        $request->session()->flash('alert-success','payment Links has been sucessfully deleted.');
        return redirect('paymentLink'); 
    }
    
     /* payment Code End */
    
    
    /* shoping Code Start */
    
    
    public function shopingLinkPage(Request $request)
    {
        $page_title = "shoping Link - Digi vCard";
        
        $user_id = Auth::user()->id;
        
        $data['shopingLink_data'] = DB::table('shopinglink')
            ->join('shoping', 'shoping.shoping_id', '=', 'shopinglink.shoping_id')
            ->where('shopinglink.user_id', $user_id)->get();

        return view('front.shopinglink.shopinglink',compact('page_title'), $data);
    }
    
    public function addShopingLinkPage(Request $request)
    {
        $page_title = "Add shoping Link - Digi vCard";
        
        $data['shoping_data'] = DB::table('shoping')->orderby('shoping_id', 'asc')->get();

        return view('front.shopinglink.add_shopingLink',compact('page_title'), $data);
    }
    
    public function shopingLinkStore(Request $request)
    {
        $user_id = Auth::user()->id;
        
        $input = $request->all();
        $input['user_id'] = $user_id;
        DB::table('shopinglink')->insert($input);
        $request->session()->flash('alert-success','Shoping Links has been sucessfully added.');
        return redirect('shopingLink'); 
    }
    
    public function shopingLinkUpdate(Request $request, $shopinglink_id)
    {
        $page_title = "Edit shoping Link - Digi vCard";
        
        $user_id = Auth::user()->id;
        
        $data['shoping_data'] = DB::table('shoping')->orderby('shoping_id', 'asc')->get();
        
        $data['shopingLinks_data'] = DB::table('shopinglink')->where('user_id', $user_id)->where('shopinglink_id', $shopinglink_id)->get();

        return view('front.shopinglink.edit_shopingLink',compact('page_title'), $data);
    }
    
    public function shopingLinkEditStore (Request $request)
    {
        $shopinglink_id = $request->shopinglink_id;
        
        $input = $request->all();
        DB::table('shopinglink')->where('shopinglink_id', $shopinglink_id)->update($input);
        $request->session()->flash('alert-success','Shoping Links has been sucessfully Updated.');
        return redirect('shopingLink'); 
    }
    
    public function shopingLinkDeleteFormat (Request $request, $shopinglink_id)
    {
        
        DB::table('shopinglink')->where('shopinglink_id', $shopinglink_id)->delete();
        $request->session()->flash('alert-success','Shoping Links has been sucessfully deleted.');
        return redirect('shopingLink'); 
    }
    
     /* shoping Code End */
    
    
}
