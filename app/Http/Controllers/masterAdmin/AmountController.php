<?php

namespace App\Http\Controllers\masterAdmin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use Session;
use Auth,Redirect,View,File,Config,Image,Hash;
use DB;


class AmountController extends Controller
{
    /* Amount Code Start */
    
    
    public function amountPage(Request $request)
	   {
	        $data['amount_datas'] = DB::table('amount')->orderBy('amount_id', 'asc')->get();
	        $page_title = "Amount List - Visiting Card";
	       return view('masters.amount.amount',compact('page_title'),$data);
	   }


	public function amountUpdatePage(Request $request, $amount_id)
	  {

	      $data['amounts_datas'] = DB::table('amount')->where('amount_id', $amount_id)->get();
	        
	      $page_title = "Edit Amount  - Visiting Card";
	      return view('masters.amount.edit_amount',compact('page_title'),$data);
	  }

	public function amountEditStore(Request $request)
	    {
	        $input = $request->all();
	        DB::table('amount')->where('amount_id', 1)->update($input);
	        $request->session()->flash('alert-success','coupon Image  Updated !!');
	        return Redirect::route('amount');
	         
	    }
    
    /* Amount Code End */


    /* Coupon Code Start */

    public function couponPage(Request $request)
	   {
	        $data['coupon_datas'] = DB::table('coupon')->orderBy('coupon_id', 'asc')->get();
	        $page_title = "Coupon List - Visiting Card";
	       return view('masters.coupon.coupon',compact('page_title'),$data);
	   }
    
    public function addCouponPage(Request $request)
	   {
	        $page_title = "Add Coupon - Visiting Card";
	       return view('masters.coupon.add_coupondes',compact('page_title'));
	   }
    
    public function couponStore(Request $request)
	   {
	        $input = $request->all();
            DB::table('coupon')->insert($input);
            $request->session()->flash('alert-success','Coupon has been sucessfully added.');
            return Redirect::route('addCoupon');
	   }
    
    public function couponUpdatePage(Request $request, $coupon_id)
    {
        $page_title = "Edit Coupon - Visiting Card";
        
        $data['coupons_data'] = DB::table('coupon')->where('coupon_id', $coupon_id)->get();

        return view('masters.coupon.edit_coupon',compact('page_title'),$data);
    }
    
    public function couponEditStore(Request $request)
    {
        $input = $request->all();
        DB::table('coupon')->where('coupon_id',$input['coupon_id'])->update($input);
        $request->session()->flash('alert-success','Coupon has been sucessfully updated.');
        return Redirect::route('coupon');
    }
    
    public function couponDeleteFormat(Request $request,$coupon_id)
    {
      $m =  DB::table('coupon')->where('coupon_id',$coupon_id)->delete();
      $request->session()->flash('alert-success','Coupon has been deleted Successfully!!');
      return Redirect::route('coupon');
    }

    /* Coupon Code End */
}
