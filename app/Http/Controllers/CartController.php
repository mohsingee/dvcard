<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Auth,Redirect,View,File,Config,Image;
use Validator;
use DB;
use Input;
use App\Helpers\BasicFunction;
use Response;
use Session;
use App\Product;
use App\User;
use App\Order;
use App\Category;
use Mail;
use Razorpay\Api\Api;

class CartController extends Controller
{
    public function paymentPage(Request $request)
    {
        $page_title = "Payment List - Digi vCard";
        
        $user_id = Auth::user()->id;
        
        $payment_status = DB::table('user_information')->where('user_id', $user_id)->value('payment_status');
        
        $payment_date = DB::table('user_information')->where('user_id', $user_id)->value('payment_date');
        
        $total_amount = DB::table('amount')->where('amount_id', 1)->value('amount');
        
        $data['amount_data'] = DB::table('amount')->orderby('amount_id', 'asc')->get();

        return view('front.payment.payment',compact('page_title', 'payment_status', 'total_amount', 'payment_date'),$data);
    }
    
    public function checkCoupenApply(Request $request)
    {
         $coupon = $request->coupon;
        
         $coupon_id = DB::table('coupon')->where('code', $coupon)->value('coupon_id');
         $coupon_code = DB::table('coupon')->where('code', $coupon)->value('code');
        
         $user_id = Auth::user()->id;
        
        if($coupon_id == 0)
        {
            $coupenApply = "NO";
            $text = "Oops!! You have entered an invalid coupon code. Kindly entered a valid  coupon code for the benefits.";
        }
        else
        {
             $coupenApply = "YES";
             $text = "Hurray!! Coupon code has been successfully applied on your purchase.";
        }
        
        $percentage = DB::table('coupon')->where('code', $coupon)->value('amount');
        $total_amount = DB::table('amount')->where('amount_id', 1)->value('amount');
        
         $discount = $total_amount * $percentage/100;
        
         $final_amount = $total_amount - $discount; 
    
        
        $dataqs['percentage'] = $percentage;
        $dataqs['total_amount'] = $total_amount;
        $dataqs['discount'] = $discount;
        $dataqs['final_amount'] = round($final_amount,2);
        $dataqs['coupon_code'] = $coupon_code;
        $dataqs['coupenApply'] = $coupenApply;
        $dataqs['text'] = $text;
        
        return $dataqs;
        
    }
}
