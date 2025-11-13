<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Auth,Redirect,route,Session,View,Validator,Config,Hash;
use DB;
use App\User;

class ExperienceController extends Controller
{
    public function experiencePage(Request $request)
    {
        $page_title = "Experience - Digi vCard";
        
        $user_id = Auth::user()->id;
        
        $data['experience_data'] = DB::table('experience')->where('user_id', $user_id)->get();

        return view('front.experience.experience',compact('page_title'), $data);
    }
    
    public function addExperiencePage(Request $request)
    {
        $page_title = "Add Experience - Digi vCard";

        return view('front.experience.add_experience',compact('page_title'));
    }
    
    public function experienceStore(Request $request)
    {
        $user_id = Auth::user()->id;
        
        $input = $request->all();
        $input['user_id'] = $user_id;
        DB::table('experience')->insert($input);
        $request->session()->flash('alert-success','Experiences has been sucessfully added.');
        return redirect('experience'); 
    }
    
    public function experienceUpdate(Request $request, $experience_id)
    {
        $page_title = "Edit Experience - Digi vCard";
        
        $user_id = Auth::user()->id;
        
        $data['experiences_data'] = DB::table('experience')->where('user_id', $user_id)->where('experience_id', $experience_id)->get();

        return view('front.experience.edit_experience',compact('page_title'), $data);
    }
    
    public function experienceEditStore (Request $request)
    {
        $experience_id = $request->experience_id;
        
        $input = $request->all();
        DB::table('experience')->where('experience_id', $experience_id)->update($input);
        $request->session()->flash('alert-success','Experiences has been sucessfully Updated.');
        return redirect('experience'); 
    }
    
    public function experienceDeleteFormat (Request $request, $experience_id)
    {
        
        DB::table('experience')->where('experience_id', $experience_id)->delete();
        $request->session()->flash('alert-success','Experiences has been sucessfully deleted.');
        return redirect('experience'); 
    }
}
