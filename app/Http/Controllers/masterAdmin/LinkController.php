<?php

namespace App\Http\Controllers\masterAdmin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use Session;
use Auth,Redirect,View,File,Config,Image,Hash;
use DB;

class LinkController extends Controller
{
    
    /* Social Link Code Start */
    
    
    public function linkPage(Request $request)
    {
        $page_title = "Link List - Visiting Card";
        
        $data['link_data'] = DB::table('link')->orderby('link_id', 'asc')->get();

        return view('masters.link.link',compact('page_title'),$data);
    }
    
    public function addLinkPage(Request $request)
    {
        $page_title = "Add Link - Visiting Card";

        return view('masters.link.add_link',compact('page_title'));
    }
    
    public function linkStore(Request $request)
    {
        $input = $request->all();
        
        if($request->file('image')!='')
      {
          $file=$request->file('image');
          $filename=$file->getClientOriginalName();
          $imgname = uniqid().$filename;
          
          $input['image']= $imgname;       
          $destinationPath=public_path('upload/link/');       
          $request->file('image')->move($destinationPath, $imgname);
         
      }
        DB::table('link')->insert($input);
        $request->session()->flash('alert-success','Link has been sucessfully added.');
        return Redirect::route('addLink');
    }
    
    public function linkStatusUpdateStore(Request $request)
    {
        $input = $request->all();
        DB::table('link')->where('link_id',$input['link_id'])->update($input);
        $request->session()->flash('alert-success','Link has been sucessfully updated.');
        return Redirect::route('link');
    }
    
    public function linkUpdatePage(Request $request, $link_id)
    {
        $page_title = "Edit Link - Visiting Card";
        
        $data['links_data'] = DB::table('link')->where('link_id', $link_id)->get();

        return view('masters.link.edit_link',compact('page_title'),$data);
    }
    
    public function linkEditStore(Request $request)
    {
        $input = $request->all();
        
        if($request->file('image')!='')
      {
          $data=DB::table('link')->where('link_id',$input['link_id'])->value('image');
          $fullpath=public_path('upload/link/').$data;
          File::delete($fullpath);
          
          $file=$request->file('image');
          $filename=$file->getClientOriginalName();
          $imgname = uniqid().$filename;

          $input['image']= $imgname;       
          $destinationPath=public_path('upload/link/');       
          $request->file('image')->move($destinationPath, $imgname);

      } 
      
      else
	      {
	           unset($input['image']);
	      }
        DB::table('link')->where('link_id',$input['link_id'])->update($input);
        $request->session()->flash('alert-success','Link has been sucessfully updated.');
        return Redirect::route('link');
    }
    
    public function linkDeleteFormat(Request $request,$link_id)
    {
      $m = DB::table('link')->where('link_id','=',$link_id)->delete();
      $request->session()->flash('alert-success','Link has been deleted Successfully!!');
      return Redirect::route('link');
  }
    
     /* Social Link Code End */
    
     /* Payment Link Code Start */
    
    
    public function paymentPage(Request $request)
    {
        $page_title = "Payment List - Visiting Card";
        
        $data['payment_data'] = DB::table('payment')->orderby('payment_id', 'asc')->get();

        return view('masters.payment.payment',compact('page_title'),$data);
    }
    
    public function addPaymentPage(Request $request)
    {
        $page_title = "Add Payment - Visiting Card";

        return view('masters.payment.add_payment',compact('page_title'));
    }
    
    public function paymentStore(Request $request)
    {
        $input = $request->all();
        
        if($request->file('image')!='')
      {
          $file=$request->file('image');
          $filename=$file->getClientOriginalName();
          $imgname = uniqid().$filename;
          
          $input['image']= $imgname;       
          $destinationPath=public_path('upload/payment/');       
          $request->file('image')->move($destinationPath, $imgname);
         
      }
        DB::table('payment')->insert($input);
        $request->session()->flash('alert-success','Payment has been sucessfully added.');
        return Redirect::route('addPayment');
    }
    
    public function paymentStatusUpdateStore(Request $request)
    {
        $input = $request->all();
        DB::table('payment')->where('payment_id',$input['payment_id'])->update($input);
        $request->session()->flash('alert-success','Payment has been sucessfully updated.');
        return Redirect::route('payment');
    }
    
    public function paymentUpdatePage(Request $request, $payment_id)
    {
        $page_title = "Edit Payment - Visiting Card";
        
        $data['payment_data'] = DB::table('payment')->where('payment_id', $payment_id)->get();

        return view('masters.payment.edit_payment',compact('page_title'),$data);
    }
    
    public function paymentEditStore(Request $request)
    {
        $input = $request->all();
        
        if($request->file('image')!='')
      {
          $data=DB::table('payment')->where('payment_id',$input['payment_id'])->value('image');
          $fullpath=public_path('upload/payment/').$data;
          File::delete($fullpath);
          
          $file=$request->file('image');
          $filename=$file->getClientOriginalName();
          $imgname = uniqid().$filename;

          $input['image']= $imgname;       
          $destinationPath=public_path('upload/payment/');       
          $request->file('image')->move($destinationPath, $imgname);

      } 
      
      else
	      {
	           unset($input['image']);
	      }
        DB::table('payment')->where('payment_id',$input['payment_id'])->update($input);
        $request->session()->flash('alert-success','Payment has been sucessfully updated.');
        return Redirect::route('payment');
    }
    
    public function paymentDeleteFormat(Request $request,$payment_id)
    {
      $m = DB::table('payment')->where('payment_id','=',$payment_id)->delete();
      $request->session()->flash('alert-success','Payment has been deleted Successfully!!');
      return Redirect::route('payment');
  }
    
    
     /* Payment Link Code End */
    
    
    
    /* Shoping Site Link Code Start */
    
    public function shopingPage(Request $request)
    {
        $page_title = "Shoping List - Visiting Card";
        
        $data['shoping_data'] = DB::table('shoping')->orderby('shoping_id', 'asc')->get();

        return view('masters.shoping.shoping',compact('page_title'),$data);
    }
    
    public function addShopingPage(Request $request)
    {
        $page_title = "Add Shoping - Visiting Card";

        return view('masters.shoping.add_shoping',compact('page_title'));
    }
    
    public function shopingStore(Request $request)
    {
        $input = $request->all();
        
        if($request->file('image')!='')
      {
          $file=$request->file('image');
          $filename=$file->getClientOriginalName();
          $imgname = uniqid().$filename;
          
          $input['image']= $imgname;       
          $destinationPath=public_path('upload/shoping/');       
          $request->file('image')->move($destinationPath, $imgname);
         
      }
        DB::table('shoping')->insert($input);
        $request->session()->flash('alert-success','shoping has been sucessfully added.');
        return Redirect::route('addShoping');
    }
    
    public function shopingStatusUpdateStore(Request $request)
    {
        $input = $request->all();
        DB::table('shoping')->where('shoping_id',$input['shoping_id'])->update($input);
        $request->session()->flash('alert-success','shoping has been sucessfully updated.');
        return Redirect::route('shoping');
    }
    
    public function shopingUpdatePage(Request $request, $shoping_id)
    {
        $page_title = "Edit Shoping - Visiting Card";
        
        $data['shoping_data'] = DB::table('shoping')->where('shoping_id', $shoping_id)->get();

        return view('masters.shoping.edit_shoping',compact('page_title'),$data);
    }
    
    public function shopingEditStore(Request $request)
    {
        $input = $request->all();
        
        if($request->file('image')!='')
      {
          $data=DB::table('shoping')->where('shoping_id',$input['shoping_id'])->value('image');
          $fullpath=public_path('upload/shoping/').$data;
          File::delete($fullpath);
          
          $file=$request->file('image');
          $filename=$file->getClientOriginalName();
          $imgname = uniqid().$filename;

          $input['image']= $imgname;       
          $destinationPath=public_path('upload/shoping/');       
          $request->file('image')->move($destinationPath, $imgname);

      } 
      
      else
	      {
	           unset($input['image']);
	      }
        DB::table('shoping')->where('shoping_id',$input['shoping_id'])->update($input);
        $request->session()->flash('alert-success','shoping has been sucessfully updated.');
        return Redirect::route('shoping');
    }
    
    public function shopingDeleteFormat(Request $request,$shoping_id)
    {
      $m = DB::table('shoping')->where('shoping_id','=',$shoping_id)->delete();
      $request->session()->flash('alert-success','shoping has been deleted Successfully!!');
      return Redirect::route('shoping');
  }
    
     /* Shoping Site Link Code End */
    
}
