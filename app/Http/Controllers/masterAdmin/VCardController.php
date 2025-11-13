<?php

namespace App\Http\Controllers\masterAdmin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

use Session;
use Auth,Redirect,View,File,Config,Image,Hash;
use DB;

class VCardController extends Controller
{
    public function vCardPage(Request $request)
    {
        $page_title = "VCard Feature List - Visiting Card";
        
        $data['vcard_data'] = DB::table('v_card_feature')->orderby('v_card_feature_id', 'asc')->get();

        return view('masters.v_card.v_card',compact('page_title'),$data);
    }
    
    public function addVCardPage(Request $request)
    {
        $page_title = "Add VCard Feature - Visiting Card";

        return view('masters.v_card.add_v_card',compact('page_title'));
    }
    
    public function vCardStore(Request $request)
    {
        $input = $request->all();
        DB::table('v_card_feature')->insert($input);
        $request->session()->flash('alert-success','VCard Feature has been sucessfully added.');
        return Redirect::route('addVCard');
    }
    
    public function vCardUpdatePage(Request $request, $v_card_feature_id)
    {
        $page_title = "Edit VCard Feature - Visiting Card";
        
        $data['vcards_data'] = DB::table('v_card_feature')->where('v_card_feature_id', $v_card_feature_id)->get();

        return view('masters.v_card.edit_v_card',compact('page_title'),$data);
    }
    
    public function vCardEditStore(Request $request)
    {
        $input = $request->all();
        $v_card_feature_id = $request->v_card_feature_id;
        DB::table('v_card_feature')->where('v_card_feature_id', $v_card_feature_id)->update($input);
        $request->session()->flash('alert-success','VCard Feature has been sucessfully Updated.');
        return Redirect::route('vCard');
    }
    
    public function vCardDeleteFormat(Request $request,$v_card_feature_id)
    {
      $m = DB::table('v_card_feature')->where('v_card_feature_id','=',$v_card_feature_id)->delete();
      $request->session()->flash('alert-success','VCard Feature has been deleted Successfully!!');
      return Redirect::route('vCard');
  }
}
