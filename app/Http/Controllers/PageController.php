<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('home');
    }

    public function about()
    {
        return view('about');
    }

    public function services()
    {
        $products = \App\Models\Product::where('is_active', true)
            ->orderBy('order')
            ->get();
        
        $subsidiaries = \App\Models\SubsidiaryService::where('is_active', true)
            ->orderBy('order')
            ->get();

        return view('services', compact('products', 'subsidiaries'));
    }

    public function team()
    {
        $teamMembers = \App\Models\TeamMember::where('is_active', true)
            ->orderBy('order')
            ->get();

        return view('team', compact('teamMembers'));
    }

    public function career()
    {
        return view('career');
    }

    public function dicciFlux()
    {
        return view('subsidiaries.dicci-flux');
    }

    public function dicciImpact()
    {
        return view('subsidiaries.dicci-impact');
    }

    public function dicciHub()
    {
        return view('subsidiaries.dicci-hub');
    }

    public function dicciEmpyre()
    {
        return view('subsidiaries.dicci-empyre');
    }


    public function productJusArabicGold()
    {
        return view('products.jus-arabic-gold');
    }

    public function productArabicGoldMassage()
    {
        return view('products.arabic-gold-massage');
    }

    public function productKurmaMariami()
    {
        return view('products.kurma-mariami');
    }


    public function contact()
    {
        return view('contact');
    }
}

