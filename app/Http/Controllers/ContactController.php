<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Auth,Redirect,route,Session,View,Validator,Config,Hash;
use DB;
use App\User;

class ContactController extends Controller
{
    public function contactPage(Request $request)
    {
        $page_title = "Contact - Digi vCard";

        $data['contact_data'] = DB::table('site_profile')->orderby('site_profile_id', 'asc')->get();
        $data['banner_data'] = DB::table('banner')->where('banner_id', 2)->get();

        return view('website.contact.contact',compact('page_title'), $data);
    }
    
    public function contactStore(Request $request)
    {
        $input = $request->all();

        /*$name=$request->name;
        $eamil=$request->email;
        $contact=$request->contact;
        $message=$request->message;
        $subject=$request->subject;*/


        DB::table('contact')->insert($input);

       /* $messageBody = "<!DOCTYPE html>
                        <html>
                            <head>
                                <title> </title>
                                
                            </head>
                            <body>
                                <h1> New Enquiry Generat</h1>
                                
                                <table border='2px'>
                                    <tr>
                                        <th>Name</th>
                                        <td>{$name}</td>
                                    </tr>
                                    <tr>
                                        <th>Email</th>
                                        <td>{$eamil}</td>
                                    </tr>
                                    <tr>
                                        <th>Contact</th>
                                        <td>{$contact}</td>    
                                    </tr>
                                    <tr>
                                        <th>Subject</th>
                                        <td>{$subject}</td>    
                                    </tr>
                                    <tr>
                                        <th>Message</th>
                                        <td>{$message}</td>
                                    </tr>
                                </table>
                            </body>
                        </html>
                        ";
                        
                    $subject = "New Enquiry";
                    $data['msg']=$messageBody;
                    $data['subject']=$subject;
                    $data['email']="solution@loveproblemsolutionmkbabaji.com";
                    Mail::send([],[],  function ($message)  use($data) 
                    {
                        $message->to($data['email'])->subject($data['subject'])
                            ->setBody($data['msg'], 'text/html'); 
                    });*/

        $request->session()->flash('alert-success','Thank you for submitting your request. Our executive will get back to you soon.!!');
        return redirect()->back(); 
    }
}
