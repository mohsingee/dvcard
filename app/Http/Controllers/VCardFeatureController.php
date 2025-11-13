<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Auth,Redirect,route,Session,View,Validator,Config,Hash;
use DB;
use App\User;

class VCardFeatureController extends Controller
{
    public function vCardFeaturesPage(Request $request)
    {
        $page_title = "VCard Feature - Digi vCard";

        $data['vcard_data'] = DB::table('v_card_feature')->orderby('v_card_feature_id', 'asc')->get();
        
        $data['banner_data'] = DB::table('banner')->where('banner_id', 2)->get();

        return view('website.vcardfeature.vcardfeature',compact('page_title'), $data);
    }
}
