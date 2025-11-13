<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Auth,Redirect,route,Session,View,Validator,Config,Hash,File;
use DB;
use App\User;

class ProfilePhotoController extends Controller
{
    
    /* Profile Photo Code Start */
    
    
    public function profilePhotoPage(Request $request)
    {
        $page_title = "Profile Photo - Digi vCard";
        
        $user_id = Auth::user()->id;
        
        $data['user_data'] = DB::table('user_information')->where('user_id', $user_id)->get();

        return view('front.profile.profile',compact('page_title'), $data);
    }
    
    public function profilePhotoStore(Request $request)
    {
        $input = $request->all();
        $user_id = Auth::user()->id;
        if($request->file('image')!='')
	      {
	          $data=DB::table('user_information')->where('user_id', $user_id)->value('image');
	          $fullpath=public_path('upload/userinformation/').$data;
	          File::delete($fullpath);
	          
	          $file=$request->file('image');
	          $filename=$file->getClientOriginalName();
	          $imgname = uniqid().$filename;

	          $input['image']= $imgname;       
	          $destinationPath=public_path('upload/userinformation/');       
	          $request->file('image')->move($destinationPath, $imgname);

	      } 

	      else
	      {
	           unset($input['image']);
	      }
        
        
         DB::table('user_information')->where('user_id', $user_id)->update($input);
        $request->session()->flash('alert-success','Profile Image has been sucessfully updated.');
        return redirect()->back(); 
    }
    
    /* Profile Photo Code End */
    
    /* Logo Code Start */
    
    public function companyLogoPage(Request $request)
    {
        $page_title = "Company Logo - Digi vCard";
        
        $user_id = Auth::user()->id;
        
        $data['users_data'] = DB::table('user_information')->where('user_id', $user_id)->get();

        return view('front.profile.logo',compact('page_title'), $data);
    }
    
    public function companyLogoStore(Request $request)
    {
        $input = $request->all();
        $user_id = Auth::user()->id;
        if($request->file('logo')!='')
	      {
	          $data=DB::table('user_information')->where('user_id', $user_id)->value('logo');
	          $fullpath=public_path('upload/userinformation/').$data;
	          File::delete($fullpath);
	          
	          $file=$request->file('logo');
	          $filename=$file->getClientOriginalName();
	          $imgname = uniqid().$filename;

	          $input['logo']= $imgname;       
	          $destinationPath=public_path('upload/userinformation/');       
	          $request->file('logo')->move($destinationPath, $imgname);

	      } 

	      else
	      {
	           unset($input['logo']);
	      }
        
         $request->session()->flash('alert-success','Company Profile has been sucessfully updated.');
        
         DB::table('user_information')->where('user_id', $user_id)->update($input);

        return redirect()->back(); 
    }
    
    /* Logo Code End */
    
    
}
