<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ContactData;
use App\Mail\SendContact;
use Mail;
use GeneralHelper;
class ContactFormController extends Controller
{
    public function reactout(Request $request) {
        
       
      
         $entry = new ContactData;
        $entry->name  = $request->name;
        $entry->email  = $request->email;
         $entry->subject  = $request->subject;
        $entry->message  = $request->message;
      $entry->save();
        
        //  Mail::send(new SendContact($request));
         //$data=['request'=>$request->all()];
         //GeneralHelper::sendMailWithFromName('Mail.contact', $data, 'shubham.ibeess@gmail.com', 'Subham', 'shubham.ibees@gmail.com', 'Query From Home');
          return redirect()->back()->with(['msg' => 'Your Form submitted successfully']);
        
        
        
       }
}
