<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Auth,Redirect,route,Session,View,Validator,Config,Hash;
use DB;
use App\User;

class AchievementController extends Controller
{
    public function achievementPage(Request $request)
    {
        $page_title = "Achievement - Digi vCard";
        
        $user_id = Auth::user()->id;
        
        $data['achievement_data'] = DB::table('achievement')->where('user_id', $user_id)->get();

        return view('front.achievement.achievement',compact('page_title'), $data);
    }
    
    public function addAchievementPage(Request $request)
    {
        $page_title = "Add Achievement - Digi vCard";

        return view('front.achievement.add_achievement',compact('page_title'));
    }
    
    public function achievementStore(Request $request)
    {
        $user_id = Auth::user()->id;
        
        $input = $request->all();
        $input['user_id'] = $user_id;
        DB::table('achievement')->insert($input);
        $request->session()->flash('alert-success','Achievements has been sucessfully added.');
        return redirect('achievement'); 
    }
    
    public function achievementUpdate(Request $request, $achievement_id)
    {
        $page_title = "Edit Achievement - Digi vCard";
        
        $user_id = Auth::user()->id;
        
        $data['achievements_data'] = DB::table('achievement')->where('user_id', $user_id)->where('achievement_id', $achievement_id)->get();

        return view('front.achievement.edit_achievement',compact('page_title'), $data);
    }
    
    public function achievementEditStore (Request $request)
    {
        $achievement_id = $request->achievement_id;
        
        $input = $request->all();
        DB::table('achievement')->where('achievement_id', $achievement_id)->update($input);
        $request->session()->flash('alert-success','Achievements has been sucessfully Updated.');
        return redirect('achievement'); 
    }
    
    public function achievementDeleteFormat (Request $request, $achievement_id)
    {
        
        DB::table('achievement')->where('achievement_id', $achievement_id)->delete();
        $request->session()->flash('alert-success','Achievements has been sucessfully deleted.');
        return redirect('achievement'); 
    }
}
