<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Auth,Redirect,route,Session,View,Validator,Config,Hash;
use DB;
use App\User;

class SkilController extends Controller
{
    public function skilPage(Request $request)
    {
        $page_title = "Skil - Digi vCard";
        
        $user_id = Auth::user()->id;
        
        $data['skil_data'] = DB::table('skil')->where('user_id', $user_id)->get();

        return view('front.skil.skil',compact('page_title'), $data);
    }
    
    public function addSkilPage(Request $request)
    {
        $page_title = "Add Skil - Digi vCard";

        return view('front.skil.add_skil',compact('page_title'));
    }
    
    public function skilStore(Request $request)
    {
        $user_id = Auth::user()->id;
        
        $input = $request->all();
        $input['user_id'] = $user_id;
        DB::table('skil')->insert($input);
        $request->session()->flash('alert-success','Skils has been sucessfully added.');
        return redirect('skil'); 
    }
    
    public function skilUpdate(Request $request, $skil_id)
    {
        $page_title = "Edit Skil - Digi vCard";
        
        $user_id = Auth::user()->id;
        
        $data['skils_data'] = DB::table('skil')->where('user_id', $user_id)->where('skil_id', $skil_id)->get();

        return view('front.skil.edit_skil',compact('page_title'), $data);
    }
    
    public function skilEditStore (Request $request)
    {
        $skil_id = $request->skil_id;
        
        $input = $request->all();
        DB::table('skil')->where('skil_id', $skil_id)->update($input);
        $request->session()->flash('alert-success','Skils has been sucessfully Updated.');
        return redirect('skil'); 
    }
    
    public function skilDeleteFormat (Request $request, $skil_id)
    {
        
        DB::table('skil')->where('skil_id', $skil_id)->delete();
        $request->session()->flash('alert-success','Skils has been sucessfully deleted.');
        return redirect('skil'); 
    }
}
