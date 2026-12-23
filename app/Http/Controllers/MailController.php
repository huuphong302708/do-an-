<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\MailNotify;

class MailController extends Controller
{
   public function index()
   {
       $data =[
        'subject' => 'Cambo Tutorial Mail',
            'body' => 'Hello This is my email delivery!'
       ];
       try {
              Mail::to('huuphong302708@gmail.com')->send(new MailNotify($data));
                return response()->json(['message' => 'Email sent successfully']);
       }catch (\Exception $th) {
            return response()->json(['sorry' , $th->getMessage()]); 
       
         }   
    }
}