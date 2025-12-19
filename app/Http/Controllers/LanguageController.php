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
            // Get session configuration for consistency
            $secure = config('session.secure', false);
            $domain = config('session.domain');
            $sameSite = config('session.same_site', 'lax');
            
            // Set cookie with proper configuration matching session settings
            $cookie = Cookie::make(
                'locale', 
                $locale, 
                365 * 24 * 60, // 1 year in minutes
                '/', // path
                $domain, // domain - match session domain
                $secure, // secure - match session secure setting
                false, // httpOnly - allow JavaScript access
                false, // raw
                $sameSite // sameSite - match session sameSite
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

