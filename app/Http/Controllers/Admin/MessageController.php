<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Mail\ReplyToContact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MessageController extends Controller
{
    public function index()
    {
        $messages = Message::latest()->get();
        return view('admin.messages.index', compact('messages'));
    }

    public function show(Message $message)
    {
        return view('admin.messages.show', compact('message'));
    }

    public function sendReply(Request $request, Message $message)
    {
        $request->validate([
            'reply_message' => 'required|string',
        ]);

        try {
            Mail::to($message->email, $message->name)->send(new ReplyToContact($message, $request->reply_message));
            $message->update(['replied' => true]);
            return redirect()->route('admin.messages.show', $message)->with('success', __('admin_flash_reply_sent') . ' ' . $message->email);
        } catch (\Throwable $e) {
            \Log::error('REPLY_FAILED: ' . $e->getMessage());
            return back()->withErrors(['reply_message' => 'Failed to send reply: ' . $e->getMessage()]);
        }
    }

    public function destroy(Message $message)
    {
        $message->delete();
        return redirect()->route('admin.messages.index')->with('success', __('admin_flash_message_deleted'));
    }
}
