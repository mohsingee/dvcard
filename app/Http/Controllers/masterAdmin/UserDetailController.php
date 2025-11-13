<?php

namespace App\Http\Controllers\masterAdmin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


use Session;
use Auth,Redirect,View,File,Config,Image,Hash;
use DB;


use App\Exports\UsersExport;
use App\Imports\UsersImport;
use Maatwebsite\Excel\Facades\Excel;


class UserDetailController extends Controller
{
    public function usersDetails(Request $request)
       {
             $data['user_data'] = DB::table('user_information')->orderBy('user_id', 'asc')->where('first_name','!=',"")->get();
            $page_title = "Users Details List - Visiting Card";
           return view('masters.user_detail.user_detail',compact('page_title'), $data);
       }
    
    public function userInformationDetailShowPage(Request $request,$user_id)
       {
              $data['users_data'] = DB::table('user_information')
                  ->join('theme_slug', 'theme_slug.blade_file', '=', 'user_information.theme')
                  ->orderBy('user_information.user_id', 'asc')
                  ->where('user_information.user_id',$user_id)
                  ->where('user_information.first_name','!=',"")->get();
            $page_title = "Users Infomation Details List - Visiting Card";
           return view('masters.user_detail.user_informationdetail',compact('page_title'), $data);
       }
    
    public function registerUserUpdateStore(Request $request)
    {
        $input = $request->all();
        unset($input['_token']);
        DB::table('user_information')->where('user_id',$input['user_id'])->update($input);
        
        $request->session()->flash('alert-success','User Information Status Successfully Updated !!');
        return Redirect::route('usersDetails');
    }
    
    public function export() 
    {
        return Excel::download(new UsersExport, 'users.xlsx');
    }
}
