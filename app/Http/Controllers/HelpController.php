<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\HelpRequest;

class HelpController extends Controller
{
    public function sendHelpRequest(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ]);

        try {
            // Send email to project coordinator
            Mail::to('projectcordinator@gisaxiom.com')->send(new HelpRequest($request->all()));

            return response()->json([
                'success' => true,
                'message' => 'Your help request has been sent successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send help request. Please try again.'
            ], 500);
        }
    }
}

