<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactFormMail;
use Illuminate\Support\Facades\Http;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact_us');
    }

    public function store(Request $request)
    {
        // Validate the form data
        $validationRules = [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:1000',
        ];

        // Only require reCAPTCHA if it's configured
        if (config('services.recaptcha.site_key')) {
            $validationRules['g-recaptcha-response'] = 'required';
        }

        $request->validate($validationRules);

        // Verify reCAPTCHA token (only if configured)
        if (config('services.recaptcha.site_key')) {
            $recaptchaToken = $request->input('g-recaptcha-response');
            $recaptchaSecret = config('services.recaptcha.secret_key');
            
            $recaptchaResponse = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => $recaptchaSecret,
                'response' => $recaptchaToken,
                'remoteip' => $request->ip(),
            ]);

            $recaptchaData = $recaptchaResponse->json();

            // Check if reCAPTCHA verification failed
            if (!$recaptchaData['success']) {
                return response()->json([
                    'success' => false,
                    'message' => 'reCAPTCHA verification failed. Please try again.'
                ], 400);
            }
        }

        // Prepare the data
        $contactData = [
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'phone' => $request->phone,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'full_name' => $request->first_name . ' ' . $request->last_name,
        ];

        try {
            // Send email to admin
            $adminEmail = env('ADMIN_EMAIL', 'gautamnavdiya6537@gmail.com');
            Mail::to($adminEmail)->send(new ContactFormMail($contactData, 'admin'));

            // Send confirmation email to user
            Mail::to($request->email)->send(new ContactFormMail($contactData, 'user'));

            return response()->json([
                'success' => true,
                'message' => 'Thank you for your message! We will get back to you within 24 hours.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Sorry, there was an error sending your message. Please try again later.'
            ], 500);
        }
    }
}

