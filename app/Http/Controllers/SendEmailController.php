<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class SendEmailController extends Controller
{
    //

    public function sendTestEmail(Request $request)
    {
        $to = $request->input('to');
        $messageText = $request->input('message', 'Ini adalah email percobaan dari EventEase.');

        Mail::raw($messageText, function ($message) use ($to) {
            $message->to($to)
                ->subject('Test Email dari EventEase');
        });

        return response()->json(['status' => 'Email sent to ' . $to]);
    }
}
