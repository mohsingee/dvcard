<?php

namespace App\Http\Controllers\masterAdmin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use Session;
use Auth,Redirect,View,File,Config,Image,Hash;
use DB;

class DashboardController extends Controller
{
   public function showdashboard(Request $request)
    { 
        return view('masters.dashboard.dashboard');
    }
    
    public function logout()
    {
        Auth::logout();
        Session::flash('flash_notice',trans("messages.Login.logout"));
        return redirect(route('login'));
    }
    
    
    
    
    
    /* Banner Code Start */
    
    public function mainBannerPage(Request $request)
    {
      $data['banner_data'] = DB::table('banner')->where('banner_id', 1)->get();
      $page_title = "Main Banner List - Visiting Card";
      return view('masters.dashboard.main_banner',compact('page_title'),$data);
    }
    
    public function subBannerPage(Request $request)
    {
      $data['banner_data'] = DB::table('banner')->where('banner_id', 2)->get();
      $page_title = "Sub Banner List - Visiting Card";
      return view('masters.dashboard.sub_banner',compact('page_title'),$data);
    }
    
    public function bannerUpdatePage(Request $request, $banner_id)
    {
      $data['banners_data'] = DB::table('banner')->where('banner_id', $banner_id)->get();
      $page_title = "Edit Banner List - Visiting Card";
      return view('masters.dashboard.edit_banner',compact('page_title'),$data);
    }
    
     public function bannerEditStore(Request $request)
    {
      $input = $request->all();
      $banner_id = $request->banner_id;
    /*$this->validate($request , array
     (    
         'image' => 'required|dimensions:width=1024,height=263',
     ));*/ 
      if($request->file('image')!='')
      {
          $data=DB::table('banner')->where('banner_id','=',$banner_id)->value('image');
          $fullpath=public_path('upload/banner/').$data;
          File::delete($fullpath);
          
          $file=$request->file('image');
          $filename=$file->getClientOriginalName();
          $imgname = uniqid().$filename;

          $input['image']= $imgname;       
          $destinationPath=public_path('upload/banner/');       
          $request->file('image')->move($destinationPath, $imgname);

      } 
      
      else
	      {
	           unset($input['image']);
	      }
      
       DB::table('banner')->where('banner_id','=',$banner_id)->update($input);

        $request->session()->flash('alert-success','Banner has been sucessfully Updated.');
        return redirect()->back(); 
    

    }
    
    
    /* Banner Code End */
}
