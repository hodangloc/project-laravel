<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Mail\MailNotify;
use Mail;

class MailController extends Controller
{
    public function sendMail()
    {   
        if (session()->has('cart')) {
            $product = session()->get('cart');
            $product = json_encode($product);
        }

        $data = [
            'subject' => 'E-Shopper',
            'body' => $product
        ];
        try{
            Mail::to('hodangloc303@gmail.com')->send(new MailNotify($data)); 
            return back()->with('success', 'Gửi mail thành công.');
        }
        catch(Exception $th){
            return back()->with('error', 'Có lỗi xảy ra, vui lòng thử lại.');
        }
    }
}
