<?php

namespace App\Http\Controllers;

use App\Models\Newsletters;
use Illuminate\Http\Request;

class NewslettersController extends Controller
{
    public function index()
    {
        $newsletters = Newsletters::all();
        return view('admin.pages.news_letters.newsletter', compact('newsletters'));
    }

    // Store a new newsletter subscription
    public function store(Request $request)
    {
        $request->validate([
            'email' => 'required|email|unique:newsletters,email',
        ]);

        $newsletter = new Newsletters();

        $newsletter->email = $request->input('email');
        $newsletter->save();

        return redirect()->to(url()->previous())->with('success', 'Subscription successful!');
    }

    public function destroy($id)
    {
        $newsletter = Newsletters::findOrFail($id);
        $newsletter->delete();

        return redirect()->to(url()->previous())->with('success', 'Subscription deleted successfully.');
    }
}
