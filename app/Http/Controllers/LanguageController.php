<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class LanguageController extends Controller
{
    public function switch(Request $request)
    {
        try {
            $locale = $request->input('locale');
            
            // Validate locale
            if (!$locale) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Locale parameter is required'
                ], 400);
            }
            
            // Get allowed locales from config or use default
            $allowedLocales = config('app.locales', ['ms', 'en']);
            
            if (!in_array($locale, $allowedLocales)) {
                return response()->json([
                    'success' => false, 
                    'message' => 'Invalid locale. Allowed: ' . implode(', ', $allowedLocales)
                ], 400);
            }
            
            // Get session configuration for consistency
            $secure = config('session.secure', false);
            $domain = config('session.domain');
            $sameSite = config('session.same_site', 'lax');
            
            // Handle null domain - use null instead of empty string
            // This allows cookie to work on current domain without subdomain restrictions
            if ($domain === null || $domain === '') {
                $domain = null;
            }
            
            // Set cookie with proper configuration matching session settings
            $cookie = Cookie::make(
                'locale', 
                $locale, 
                365 * 24 * 60, // 1 year in minutes
                '/', // path
                $domain, // domain - match session domain (null for current domain)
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
            
        } catch (\Exception $e) {
            // Log error for debugging
            \Log::error('Language switch error: ' . $e->getMessage(), [
                'locale' => $request->input('locale'),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false, 
                'message' => 'An error occurred while switching language: ' . $e->getMessage()
            ], 500);
        }
    }
}

