<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class OrdersController extends Controller
{
    //
    public function testEmailSender(Request $request){
        try{
            Mail::to($request->email)
                ->send(new MailSender('Testing Email Sender', $request->all()));

            // Send to admin
            Mail::to('himanshu@symstech.com')# config('mail.admin_email'))
                ->send(new MailSender('Testing Email Sender', $request->all()));
            return $request->all();
        } catch (\Exception $e){
            return response()->json([
                'success'=> false,
                'message'=> $e->getMessage(),
                'error'=> $e->getMessage()
            ],500);
        }
    }
}
