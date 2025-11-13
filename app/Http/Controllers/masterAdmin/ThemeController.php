<?php

namespace App\Http\Controllers\masterAdmin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


use Session;
use Auth,Redirect,View,File,Config,Image,Hash;
use DB;


class ThemeController extends Controller
{
    public function themePage(Request $request)
    {
        $page_title = "Themes List - Visiting Card";
        
        $data['theme_data'] = DB::table('theme_slug')->orderby('theme_slug_id', 'asc')->get();

        return view('masters.theme.theme',compact('page_title'),$data);
    }
    
    public function addThemePage(Request $request)
    {
        $page_title = "Add Themes - Visiting Card";

        return view('masters.theme.add_theme',compact('page_title'));
    }
    
    public function themeStore(Request $request)
   {
      $input = $request->all();
       
        
      if($request->file('image')!='')
      {
          $file=$request->file('image');
          $filename=$file->getClientOriginalName();
          $imgname = uniqid().$filename;
          
          $input['image']= $imgname;       
          $destinationPath=public_path('upload/theme/');       
          $request->file('image')->move($destinationPath, $imgname);
         
      } 
           DB::table('theme_slug')->insert($input);
            $request->session()->flash('alert-success','Themes has been sucessfully added.');
            return Redirect::route('addTheme');
        
       
   }
    
    public function themeUpdatePage(Request $request,$theme_slug_id)
  {
      $users['themes_data'] = DB::table('theme_slug')->where('theme_slug_id',$theme_slug_id)->get();
      $page_title = "Edit Themes - Visiting Card";
      return view('masters.theme.edit_theme',compact('page_title'),$users);
  }
    
    
    public function themeEditStore(Request $request)
    {
      $input = $request->all();
      $theme_slug_id = $request->theme_slug_id;
    /*$this->validate($request , array
     (    
         'image' => 'required|dimensions:width=1024,height=263',
     ));*/ 
      if($request->file('image')!='')
      {
          $data=DB::table('theme_slug')->where('theme_slug_id','=',$theme_slug_id)->value('image');
          $fullpath=public_path('upload/theme/').$data;
          File::delete($fullpath);
          
          $file=$request->file('image');
          $filename=$file->getClientOriginalName();
          $imgname = uniqid().$filename;

          $input['image']= $imgname;       
          $destinationPath=public_path('upload/theme/');       
          $request->file('image')->move($destinationPath, $imgname);

      } 
      
      else
	      {
	           unset($input['image']);
	      }
      
       DB::table('theme_slug')->where('theme_slug_id',$theme_slug_id)->update($input);

        $request->session()->flash('alert-success','Themes has been sucessfully Updated.');
        return Redirect::route('theme');
    

    }
    
    public function themeDeleteFormat(Request $request,$theme_slug_id)
  {
      $data=DB::table('theme_slug')->where('theme_slug_id','=',$theme_slug_id)->value('image');
          $fullpath=public_path('upload/theme/').$data;
          File::delete($fullpath);
      $m = DB::table('theme_slug')->where('theme_slug_id','=',$theme_slug_id)->delete();
      $request->session()->flash('alert-success','Themes has been deleted Successfully!!');
      return Redirect::route('theme');
  }
    
    
    
    
    public function themeStatusUpdateStore(Request $request)
    {
        $input = $request->all();
        DB::table('theme_slug')->where('theme_slug_id',$input['theme_slug_id'])->update($input);
        $request->session()->flash('alert-success','Themes Status has been sucessfully Updated.');
        return Redirect::route('theme');
    }
}
