<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Auth,Redirect,route,Session,View,Validator,Config,Hash;
use DB;
use App\User;

class EducationController extends Controller
{
    public function educationPage(Request $request)
    {
        $page_title = "Education - Digi vCard";
        
        $user_id = Auth::user()->id;
        
        $data['education_data'] = DB::table('education')->where('user_id', $user_id)->get();

        return view('front.education.education',compact('page_title'), $data);
    }
    
    public function addEducationPage(Request $request)
    {
        $page_title = "Add Education - Digi vCard";

        return view('front.education.add_education',compact('page_title'));
    }
    
    public function educationStore(Request $request)
    {
        $user_id = Auth::user()->id;
        
        $input = $request->all();
        $input['user_id'] = $user_id;
        DB::table('education')->insert($input);
        $request->session()->flash('alert-success','Educations has been sucessfully added.');
        return redirect('education'); 
    }
    
    public function educationUpdate(Request $request, $education_id)
    {
        $page_title = "Edit Education - Digi vCard";
        
        $user_id = Auth::user()->id;
        
        $data['educations_data'] = DB::table('education')->where('user_id', $user_id)->where('education_id', $education_id)->get();

        return view('front.education.edit_education',compact('page_title'), $data);
    }
    
    public function educationEditStore (Request $request)
    {
        $education_id = $request->education_id;
        
        $input = $request->all();
        DB::table('education')->where('education_id', $education_id)->update($input);
        $request->session()->flash('alert-success','Educations has been sucessfully Updated.');
        return redirect('education'); 
    }
    
    public function educationDeleteFormat (Request $request, $education_id)
    {
        
        DB::table('education')->where('education_id', $education_id)->delete();
        $request->session()->flash('alert-success','Educations has been sucessfully deleted.');
        return redirect('education'); 
    }
}
