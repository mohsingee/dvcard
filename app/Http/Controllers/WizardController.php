<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Auth,Redirect,route,Session,View,Validator,Config,Hash;
use DB;
use App\User;

class WizardController extends Controller
{
    public function wizard1(Request $request)
    {
        return view('front.wizard.wizard1');
    }
    public function wizard2(Request $request)
    {
        return view('front.wizard.wizard2');
    }
    public function wizard3(Request $request)
    {   $user['theme_data'] = DB::table('theme_slug')->orderby('theme_slug_id', 'asc')->get();
            $request->session()->flash('alert-success','Your Information has been sucessfully added.');
            return view('front.wizard.wizard3', $user);
    }
}
