<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use Carbon\Carbon;

class ContactController extends Controller
{
    public function Contact(){

        
        return view('frontend.contact');

    }// End Method

    public function StoreMessage(Request $request){

        Contact::insert([

            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'phone' => $request->phone,
            'massage' => $request->massage,
            'created_at' => Carbon::now(),

        ]);

        $notification = array(
                'message' => 'Your Massage Submited Successfully', 
                'alert-type' => 'success'
            );
        return redirect()->back()->with($notification);


    }// End Method

    public function ContactMassage(){

        $contacts = Contact::latest()->get();
        return view('admin.contact.allcontact',compact('contacts'));


    }// End Method

    public function DeleteMassage($id){

        Contact::findOrFail($id)->delete();

        $notification = array(
                'message' => 'Your Massage Delete Successfully', 
                'alert-type' => 'success'
            );
        return redirect()->back()->with($notification);


    }// End Method
}
