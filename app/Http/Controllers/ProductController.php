<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Session;
use Auth,Redirect,View,File,Config,Image,Hash;
use DB;

class ProductController extends Controller
{
    public function productPage(Request $request)
    {
        $page_title = "Product - Digi vCard";
        
        $user_id = Auth::user()->id;
        
        $data['product_data'] = DB::table('product')->where('user_id', $user_id)->orderby('product_id', 'asc')->get();

        return view('front.product.product',compact('page_title'), $data);
    }
    
    public function addProductPage(Request $request)
    {
        $page_title = "Add Product - Digi vCard";
        
        return view('front.product.add_product',compact('page_title'));
    }
    
    public function productStore(Request $request)
    {
        $user_id = Auth::user()->id;
        
        $input = $request->all();
        $input['user_id'] = $user_id;
        
        if($request->file('head_image')!='')
        {
            $file=$request->file('head_image');
            $filename=$file->getClientOriginalName();
            $imgname = $filename;
            $input['head_image']= $imgname;       
            $destinationPath=public_path('upload/product/');       
            $request->file('head_image')->move($destinationPath, $imgname);
        } 
        if($request->file('mul_image')!='')
        {
            foreach($request->file('mul_image') as $image)
            {
                $name= $image->getClientOriginalName();
                $destinationPath=public_path('upload/product/');       
                $image->move($destinationPath,$name);  
                $product_image[] = $name;
            }
        }
        
         $input['mul_image'] = json_encode($product_image);
         DB::table('product')->insert($input);
        $request->session()->flash('alert-success','Product has been sucessfully added.');
        return redirect('addProduct'); 
    }
    
    public function productUpdatePage(Request $request, $product_id)
    {
        $page_title = "Edit Product - Digi vCard";
        
        $user_id = Auth::user()->id;
        
        $data['products_data'] = DB::table('product')->where('user_id', $user_id)->where('product_id', $product_id)->get();

        return view('front.product.edit_product',compact('page_title'), $data);
    }
    
    public function productEditStoer(Request $request)
    {
         $product_id = $request->product_id;
        
        $input = $request->all();
        
        if($request->file('head_image')!='')
      {
          $data=DB::table('product')->where('product_id','=',$product_id)->value('head_image');
          $fullpath=public_path('upload/product/').$data;
          File::delete($fullpath);
          
          $file=$request->file('head_image');
          $filename=$file->getClientOriginalName();
          $imgname = uniqid().$filename;

          $input['head_image']= $imgname;       
          $destinationPath=public_path('upload/product/');       
          $request->file('head_image')->move($destinationPath, $imgname);

      } 
      
      else
	      {
	           unset($input['head_image']);
	      }
        
        
        if($request->file('mul_image')!='')
        {
          $data=DB::table('product')->where('product_id','=',$product_id)->value('mul_image');
          $backimagess=json_decode($data);
          foreach($backimagess as $proudctimage)
          {
            $fullpath=public_path('upload/product/').$proudctimage;
            File::delete($fullpath);
          }

            foreach($request->file('mul_image') as $image)
            {
                $name= $image->getClientOriginalName();
                $destinationPath=public_path('upload/product/');       
                $image->move($destinationPath,$name);  
                $product_image[] = $name;
            }
            $input['mul_image'] = json_encode($product_image);
        }
        
        DB::table('product')->where('product_id','=',$product_id)->update($input);

        $request->session()->flash('alert-success','Product has been sucessfully Updated.');
        return redirect('product'); 
    }
    
    public function productDeleteFormat(Request $request,$product_id)
  {
        
        $data=DB::table('product')->where('product_id','=',$product_id)->value('head_image');
          $fullpath=public_path('upload/product/').$data;
          File::delete($fullpath);
        
        
      $data=DB::table('product')->where('product_id','=',$product_id)->value('mul_image');
          $backimagess=json_decode($data);
          foreach($backimagess as $proudctimage)
          {
            $fullpath=public_path('upload/product/').$proudctimage;
            File::delete($fullpath);
          }
        
        
      $m = DB::table('product')->where('product_id','=',$product_id)->delete();
      $request->session()->flash('alert-success','Product has been deleted Successfully!!');
      return redirect('product'); 
  }
}
