<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class LanguageController extends Controller
{
    public function switch(Request $request)
    {
        $locale = $request->input('locale');

        if (in_array($locale, config('app.locales', ['ms', 'en']))) {
            // Set cookie with proper configuration
            $cookie = Cookie::make(
                'locale', 
                $locale, 
                365 * 24 * 60, // 1 year in minutes
                '/', // path
                null, // domain
                false, // secure
                false, // httpOnly
                false, // raw
                'Lax' // sameSite
            );
            
            // Always return JSON for AJAX requests
            return response()->json([
                'success' => true, 
                'locale' => $locale,
                'message' => 'Language switched successfully'
            ])->withCookie($cookie);
        }

        return response()->json(['success' => false, 'message' => 'Invalid locale'], 400);
    }
}

