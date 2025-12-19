@extends('layouts.app')

@section('title', '404 - ' . __('common.page_not_found'))
@section('description', __('common.page_not_found_description'))

@section('content')
<section class="bg-gradient-to-br from-[#0A3D45]/10 via-white to-slate-50 bg-pattern relative overflow-hidden min-h-screen flex items-center">
    <!-- Decorative Shapes -->
    <div class="decorative-shape shape-1"></div>
    <div class="decorative-shape shape-2"></div>
    <div class="grid-overlay"></div>
    
    <div class="container mx-auto px-4 lg:px-6 py-20 lg:py-24 relative z-10">
        <div class="max-w-3xl mx-auto text-center">
            <!-- 404 Number -->
            <div class="mb-8 animate-on-scroll fade-in">
                <h1 class="text-9xl lg:text-[12rem] font-bold text-[#0A3D45] opacity-20 leading-none">
                    404
                </h1>
            </div>
            
            <!-- Error Message -->
            <div class="mb-8 animate-on-scroll fade-in" style="animation-delay: 0.1s">
                <p class="text-sm font-semibold text-[#D6B467] mb-4 uppercase tracking-wide">
                    {{ __('common.error') }}
                </p>
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 mb-4 leading-tight">
                    {{ __('common.page_not_found') }}
                </h2>
                <p class="text-slate-600 text-base lg:text-lg leading-relaxed max-w-2xl mx-auto">
                    {{ __('common.page_not_found_description') }}
                </p>
            </div>
            
            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row justify-center items-center gap-4 mb-12 animate-on-scroll fade-in" style="animation-delay: 0.2s">
                <a href="{{ route('home') }}" 
                   class="inline-flex items-center justify-center px-8 py-3.5 rounded-xl bg-[#0A3D45] text-white font-semibold shadow-md hover:bg-[#072a30] hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    {{ __('common.back_to_home') }}
                </a>
                <button onclick="window.history.back()" 
                        class="inline-flex items-center justify-center px-8 py-3.5 rounded-xl bg-white border-2 border-[#0A3D45] text-[#0A3D45] font-semibold shadow-md hover:bg-[#0A3D45]/10 hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    {{ __('common.go_back') }}
                </button>
            </div>
            
            <!-- Quick Links -->
            <div class="animate-on-scroll fade-in" style="animation-delay: 0.3s">
                <p class="text-sm text-slate-500 mb-4">{{ __('common.quick_links') }}:</p>
                <div class="flex flex-wrap justify-center gap-4">
                    <a href="{{ route('services') }}" class="text-[#0A3D45] hover:text-[#D6B467] transition-colors font-medium">
                        {{ __('pages.services.title') }}
                    </a>
                    <span class="text-slate-300">•</span>
                    <a href="{{ route('about') }}" class="text-[#0A3D45] hover:text-[#D6B467] transition-colors font-medium">
                        {{ __('pages.about.title') }}
                    </a>
                    <span class="text-slate-300">•</span>
                    <a href="{{ route('career') }}" class="text-[#0A3D45] hover:text-[#D6B467] transition-colors font-medium">
                        {{ __('pages.career.title') }}
                    </a>
                    <span class="text-slate-300">•</span>
                    <a href="{{ route('contact') }}" class="text-[#0A3D45] hover:text-[#D6B467] transition-colors font-medium">
                        {{ __('pages.contact.title') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

