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
        $positions = \App\Models\CareerPosition::where('is_active', true)
            ->orderBy('order')
            ->get();

        return view('career', compact('positions'));
    }

    public function dicciFlux()
    {
        $subsidiary = \App\Models\SubsidiaryService::where('route_name', 'subsidiaries.flux')->firstOrFail();
        return view('subsidiaries.dicci-flux', compact('subsidiary'));
    }

    public function dicciImpact()
    {
        $subsidiary = \App\Models\SubsidiaryService::where('route_name', 'subsidiaries.impact')->firstOrFail();
        return view('subsidiaries.dicci-impact', compact('subsidiary'));
    }

    public function dicciHub()
    {
        $subsidiary = \App\Models\SubsidiaryService::where('route_name', 'subsidiaries.hub')->firstOrFail();
        return view('subsidiaries.dicci-hub', compact('subsidiary'));
    }

    public function dicciEmpyre()
    {
        $subsidiary = \App\Models\SubsidiaryService::where('route_name', 'subsidiaries.empyre')->firstOrFail();
        return view('subsidiaries.dicci-empyre', compact('subsidiary'));
    }


    public function productJusArabicGold()
    {
        $product = \App\Models\Product::where('route_name', 'products.jus-arabic-gold')->firstOrFail();
        return view('products.product-sales', compact('product'));
    }

    public function productArabicGoldMassage()
    {
        $product = \App\Models\Product::where('route_name', 'products.arabic-gold-massage')->firstOrFail();
        return view('products.product-sales', compact('product'));
    }

    public function productKurmaMariami()
    {
        $product = \App\Models\Product::where('route_name', 'products.kurma-mariami')->firstOrFail();
        return view('products.product-sales', compact('product'));
    }


    public function contact()
    {
        return view('contact');
    }
}

