<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    // Show the Contact the HOD form.
    public function create(): View
    {
        return view('contact');
    }

    // Validate and save the submitted message.
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        $message = new Message();
        $message->name = $data['name'];
        $message->email = $data['email'];
        $message->subject = $data['subject'];
        $message->message = $data['message'];
        $message->save();

        return redirect()->route('contact.create')
            ->with('success', 'Your message was sent successfully.');
    }
}
