<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Mail\ContactNotification;
use Illuminate\Support\Facades\Mail;

class MessageController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string',
            'website' => 'nullable|string|max:255',
        ]);

        if ($request->filled('website')) {
            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'message' => __('form_success')]);
            }

            return redirect()->route('home')->with('success', __('form_success'))->withFragment('contact');
        }

        $message = Message::create($request->all());

        try {
            Mail::to('hadeeliug@gmail.com')->send(new ContactNotification($message));
        } catch (\Throwable $e) {
            \Log::error('MAIL_FAILED: ' . $e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => __('form_success')]);
        }

        return redirect()->route('home')->with('success', __('form_success'))->withFragment('contact');
    }
}
