<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Store a newly created contact message.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validate reCAPTCHA if enabled
        if (config('services.recaptcha.site_key') && config('services.recaptcha.secret_key')) {
            $recaptchaResponse = $request->input('g-recaptcha-response');
            
            if (!$recaptchaResponse) {
                return back()->withErrors(['g-recaptcha-response' => 'Sila lengkapkan verifikasi reCAPTCHA.'])->withInput();
            }

            // Verify reCAPTCHA with Google (using HTTP client for better performance)
            $response = \Illuminate\Support\Facades\Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                'secret' => config('services.recaptcha.secret_key'),
                'response' => $recaptchaResponse,
            ]);
            $responseData = $response->json();

            if (!$responseData->success) {
                return back()->withErrors(['g-recaptcha-response' => 'Verifikasi reCAPTCHA gagal. Sila cuba lagi.'])->withInput();
            }
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,gif,pdf', 'max:5120'], // 5MB max
        ]);

        // Handle file upload if present
        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('contact_attachments', $filename, 'public');
            $validated['attachment'] = $path;
        }

        ContactMessage::create($validated);

        return back()->with('status', 'Terima kasih, mesej anda telah diterima. Kami akan hubungi anda secepat mungkin.');
    }
}


