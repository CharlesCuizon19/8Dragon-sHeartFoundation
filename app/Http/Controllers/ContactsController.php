<?php

namespace App\Http\Controllers;

use App\Models\Contacts;
use App\Models\Messages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;


class ContactsController extends Controller
{
    public function index()
    {
        $messages = Contacts::with('messages')->get();
        return view('admin.pages.messages.messages', compact('messages'));
    }


    public function store(Request $request)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|max:255',
                'subject' => 'required|string|max:255',
                'message' => 'required|string',
            ]);


            $recaptcha = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret'   => env('RECAPTCHA_SECRET_KEY'),
                'response' => $request->input('g-recaptcha-response'),
                'remoteip' => $request->ip(),
            ])->json();


            if (!($recaptcha['success'] ? true : false)) {
                return back()->withErrors(['captcha' => 'reCAPTCHA verification failed.'])->withInput();
            }

            DB::beginTransaction();

            $message = new Messages();

            $message->message = $request->input('message');
            $message->save();

            $contact = new Contacts();
            $contact->name = $request->input('name');
            $contact->email = $request->input('email');
            $contact->subject = $request->input('subject');
            $contact->message_id = $message->id;
            $contact->save();

            // dd('here');

            DB::commit();

            return redirect()->route('contact-us.show')->with('success', 'Your message has been sent successfully!');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error("message store error: " . $e->getMessage());

            return redirect()->back()->with('error', 'An error occurred while sending your message. Please try again later.');
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();

            // Find contact with its related message
            $contact = contacts::with('messages')->findOrFail($id);

            // Delete the related message if exists
            if ($contact->messages) {
                $contact->messages->delete();
            }

            // Delete the contact itself
            $contact->delete();

            DB::commit();

            return redirect()->route('show.messages')->with('success', 'Contact and message deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();

            Log::error("Contact destroy error: " . $e->getMessage());

            return redirect()->back()->with('error', 'An error occurred while deleting the contact.');
        }
    }
}
