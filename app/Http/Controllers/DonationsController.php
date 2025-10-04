<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Donations;
use App\Models\Files;
use App\Models\Images;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class DonationsController extends Controller
{
    public function index()
    {
        $donations = Donations::with('images', 'images.files')->get();
        return view('admin.pages.donations.donations', compact('donations'));
    }


    public function store(Request $request)
    {
        try {
            $request->validate([
                'full_name'        => 'required|string|max:255',
                'email'       => 'required|email|max:255',
                'contact_num' => 'required|string|max:255',
                'purpose' => 'required|string|max:255',
                'receipt'     => 'required|image|mimes:jpg,jpeg,png,gif|max:2048',
                'payment_method' => 'required|string|max:255',
            ]);



            // $recaptcha = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            //     'secret'   => env('RECAPTCHA_SECRET_KEY'),
            //     'response' => $request->input('g-recaptcha-response'),
            //     'remoteip' => $request->ip(),
            // ])->json();


            // if (!($recaptcha['success'] ? true : false)) {
            //     return back()->withErrors(['captcha' => 'reCAPTCHA verification failed.'])->withInput();
            // }

            DB::beginTransaction();

            $files = new Files();

            if ($request->has('receipt')) {
                $file = $request->file('receipt');
                $fileName = time() . '.' . $file->getClientOriginalExtension();
                $filePath = $file->move(public_path('uploads'), $fileName);
                $filePath = 'uploads/' . $fileName;
                $files->image_path = $filePath;
                $files->save();
            }

            $receiptImage = new Images();

            $receiptImage->file_id = $files->id;
            $receiptImage->uploaded_by = auth()->id();
            $receiptImage->save();


            $donation = new Donations();

            $donation->full_name = $request->input('full_name');
            $donation->email = $request->input('email');
            $donation->contact_num = $request->input('contact_num');
            $donation->purpose = $request->input('purpose');
            $donation->receipt_image_id = $receiptImage->id;
            $donation->payment_method = $request->input('payment_method');
            $donation->save();


            DB::commit();

            return redirect()->route('scholar-donation.show')->with('success', 'Your donation has been submitted successfully!');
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

            $donation = Donations::findOrFail($id);

            // Get related image
            $image = Images::find($donation->receipt_image_id);

            if ($image) {
                $file = Files::find($image->file_id);

                // Delete actual file from public/uploads if exists
                if ($file && file_exists(public_path($file->image_path))) {
                    unlink(public_path($file->image_path));
                }

                // Delete file record
                if ($file) {
                    $file->delete();
                }

                // Delete image record
                $image->delete();
            }

            // Delete donation
            $donation->delete();

            DB::commit();

            return redirect()->back()->with('success', 'Donation deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Donation delete error: " . $e->getMessage());

            return redirect()->back()->with('error', 'Failed to delete donation.');
        }
    }
}
