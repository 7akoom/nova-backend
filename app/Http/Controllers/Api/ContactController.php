<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function send(Request $request)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'phone'   => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        $receiver = config('mail.contact_receiver');

        Mail::send('emails.contact', ['data' => $data], function ($mail) use ($data, $receiver) {
            $mail->to($receiver)
                ->subject($data['subject']);
        });

        return response()->json([
            'status'  => 'success',
            'message' => 'Your message has been sent successfully.'
        ], 200);
    }
}
