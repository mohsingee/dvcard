<?php

namespace App\Http\Controllers\masterAdmin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use Session;
use Auth,Redirect,View,File,Config,Image,Hash;
use DB;

class FaqController extends Controller
{
    
    /* Faq Image Code Start */
    
    
    public function faqImagePage(Request $request)
	   {
	        $data['faq_datas'] = DB::table('faq')->orderBy('faq_id', 'asc')->get();
	        $page_title = "Faq Image List - Visiting Card";
	       return view('masters.faq.faq_image',compact('page_title'),$data);
	   }


	public function faqUpdatePage(Request $request, $faq_id)
	  {

	      $data['faqs_data'] = DB::table('faq')->where('faq_id', $faq_id)->get();
	        
	      $page_title = "Edit Faq Image  - Visiting Card";
	      return view('masters.faq.edit_faq',compact('page_title'),$data);
	  }

	public function faqEditStore(Request $request)
	    {
	        $input = $request->all();
	        

	        if($request->file('image')!='')
	      {
	          $data= DB::table('faq')->where('faq_id', 1)->value('image');
	          $fullpath=public_path('upload/faq/').$data;
	          File::delete($fullpath);
	          
	          $file=$request->file('image');
	          $filename=$file->getClientOriginalName();
	          $imgname = uniqid().$filename;

	          $input['image']= $imgname;       
	          $destinationPath=public_path('upload/faq/');       
	          $request->file('image')->move($destinationPath, $imgname);

	      } 

	      else
	      {
	           unset($input['image']);
	      }
	      DB::table('faq')->where('faq_id', 1)->update($input);
	        $request->session()->flash('alert-success','Faq Image  Updated !!');
	        return Redirect::route('faqImage');
	         
	    }
    
    /* Faq Image Code End */
    
    
    /* Faq Code Start */
    
    public function faqPage(Request $request)
	   {
	        $data['faq_des_datas'] = DB::table('faq_des')->orderBy('faq_des_id', 'asc')->get();
	        $page_title = "Faq List - Visiting Card";
	       return view('masters.faq.faq',compact('page_title'),$data);
	   }
    
    public function addFaqPage(Request $request)
	   {
	        $page_title = "Add Faq - Visiting Card";
	       return view('masters.faq.add_faqdes',compact('page_title'));
	   }
    
    public function faqStore(Request $request)
	   {
	        $input = $request->all();
            DB::table('faq_des')->insert($input);
            $request->session()->flash('alert-success','Faq has been sucessfully added.');
            return Redirect::route('addFaq');
	   }
    
    public function faqdesUpdatePage(Request $request, $faq_des_id)
    {
        $page_title = "Edit Faq - Visiting Card";
        
        $data['faq_dess_data'] = DB::table('faq_des')->where('faq_des_id', $faq_des_id)->get();

        return view('masters.faq.edit_faqdes',compact('page_title'),$data);
    }
    
    public function faqdesEditStore(Request $request)
    {
        $input = $request->all();
        DB::table('faq_des')->where('faq_des_id',$input['faq_des_id'])->update($input);
        $request->session()->flash('alert-success','Faq has been sucessfully updated.');
        return Redirect::route('faq');
    }
    
    public function faqdesDeleteFormat(Request $request,$faq_des_id)
    {
      $m =  DB::table('faq_des')->where('faq_des_id',$faq_des_id)->delete();
      $request->session()->flash('alert-success','Faq has been deleted Successfully!!');
      return Redirect::route('faq');
    }
    
    
    /* Faq Code End */
}
