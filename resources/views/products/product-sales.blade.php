@extends('layouts.app')

@section('title', $product ? $product->getTranslated('name') . ' - ' . __('pages.services.title') : 'Product')
@section('description', $product ? $product->getTranslated('description') : 'Product')

@section('content')
    <section class="bg-gradient-to-br from-[#0A3D45]/10 via-white to-slate-50 bg-pattern relative overflow-hidden">
        <div class="decorative-shape shape-1"></div>
        <div class="decorative-shape shape-2"></div>
        <div class="grid-overlay"></div>

        <div class="container mx-auto px-4 lg:px-6 py-20 lg:py-24 relative z-10">
            <div class="max-w-6xl mx-auto">
                <nav class="mb-6 text-xs sm:text-sm animate-on-scroll fade-in">
                    <ol class="flex flex-wrap items-center gap-x-1 gap-y-1 text-slate-500">
                        <li><a href="{{ route('home') }}" class="hover:text-[#D6B467] transition-colors">{{ __('common.nav.home') }}</a></li>
                        <li class="text-slate-400">/</li>
                        <li><a href="{{ route('services') }}" class="hover:text-[#D6B467] transition-colors">{{ __('pages.services.title') }}</a></li>
                        <li class="text-slate-400">/</li>
                        <li class="text-slate-700 font-medium">{{ $product ? $product->getTranslated('name') : 'Product' }}</li>
                    </ol>
                </nav>

                <div class="grid lg:grid-cols-2 gap-10 lg:gap-14 items-start mb-12 animate-on-scroll fade-in">
                    <div class="bg-white/80 border border-slate-200 rounded-2xl p-6 lg:p-8 shadow-sm flex flex-col items-center justify-center">
                        <div class="relative w-full max-w-sm aspect-[4/5] flex items-center justify-center">
                            <img src="{{ $product && $product->image ? (str_starts_with($product->image, 'storage/') || str_starts_with($product->image, 'img/') ? asset($product->image) : asset('storage/' . $product->image)) : asset('img/produk_img/Jag.jpeg') }}" 
                                 alt="{{ $product ? $product->getTranslated('name') : 'Product' }}" 
                                 class="w-full h-full object-contain drop-shadow-xl">
                        </div>
                    </div>

                    <div>
                        <p class="text-sm font-semibold text-[#D6B467] mb-3 uppercase tracking-wide">
                            {{ __('pages.services.subtitle') }}
                        </p>
                        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 mb-4 leading-tight relative pb-3 inline-block">
                            {{ $product ? ($product->getTranslated('hero_title') ?: $product->getTranslated('name')) : 'Product' }}
                            <span class="absolute bottom-0 left-0 w-20 h-1 bg-[#D6B467] rounded-full"></span>
                        </h1>
                        <p class="text-slate-600 text-base lg:text-lg mb-5 leading-relaxed">
                            {{ $product ? ($product->getTranslated('hero_description') ?: $product->getTranslated('description')) : '' }}
                        </p>
                        @if($product && $product->features)
                        @php
                            $translatedFeatures = $product->getTranslated('features');
                            $features = is_array($translatedFeatures) ? $translatedFeatures : $product->features;
                        @endphp
                        <ul class="space-y-2 text-sm lg:text-base text-slate-700 mb-6">
                            @foreach($features as $feature)
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mt-2 mr-2.5 flex-shrink-0"></span>
                                <span>{{ $feature }}</span>
                            </li>
                            @endforeach
                        </ul>
                        @endif
                    </div>
                </div>

                <div class="grid lg:grid-cols-2 gap-8 lg:gap-12 mb-14 animate-on-scroll fade-in">
                    @if($product && $product->benefits)
                    <div class="bg-white/80 border border-slate-200 rounded-2xl p-6 lg:p-8 shadow-sm">
                        <h2 class="text-xl lg:text-2xl font-bold text-slate-900 mb-4">
                            {{ __('pages.products.jus_arabic_gold.benefits_title') }}
                        </h2>
                        @php
                            $translatedBenefits = $product->getTranslated('benefits');
                            $benefits = is_array($translatedBenefits) ? $translatedBenefits : ($product->benefits ?? []);
                        @endphp
                        <ul class="space-y-2 text-sm lg:text-base text-slate-700">
                            @foreach($benefits as $benefit)
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mt-2 mr-2.5 flex-shrink-0"></span>
                                <span>{{ $benefit }}</span>
                            </li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    @if($product && $product->usage_instructions)
                    <div class="bg-white/80 border border-slate-200 rounded-2xl p-6 lg:p-8 shadow-sm">
                        <h2 class="text-xl lg:text-2xl font-bold text-slate-900 mb-4">
                            {{ $product->getTranslated('usage_title') ?: __('pages.products.jus_arabic_gold.how_to_use_title') }}
                        </h2>
                        @php
                            $translatedUsage = $product->getTranslated('usage_instructions');
                            $usage = is_array($translatedUsage) ? $translatedUsage : ($product->usage_instructions ?? []);
                        @endphp
                        <ul class="space-y-2 text-sm lg:text-base text-slate-700 mb-4">
                            @foreach($usage as $instruction)
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mt-2 mr-2.5 flex-shrink-0"></span>
                                <span>{{ $instruction }}</span>
                            </li>
                            @endforeach
                        </ul>
                        <p class="text-xs text-slate-500">*{{ __('pages.products.jus_arabic_gold.how_to_use_text') }}</p>
                    </div>
                    @endif
                </div>

                <div class="animate-on-scroll fade-in">
                    <h2 class="text-2xl lg:text-3xl font-bold text-slate-900 mb-4 text-center">
                        {{ $product ? ($product->getTranslated('purchase_title') ?: __('pages.products.jus_arabic_gold.purchase_options_title')) : __('pages.products.jus_arabic_gold.purchase_options_title') }}
                    </h2>
                    @if($product && $product->purchase_description)
                    <p class="text-slate-600 text-sm lg:text-base mb-6 text-center max-w-2xl mx-auto">
                        {{ $product->getTranslated('purchase_description') }}
                    </p>
                    @endif
                    <div class="flex flex-col sm:flex-row justify-center items-center gap-4 sm:gap-6">
                        @if($product && $product->website_url)
                        <a href="{{ $product->website_url }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center min-w-[160px] px-6 py-3 rounded-xl bg-[#0A3D45] text-white text-sm font-semibold hover:bg-[#072a30] transition-all duration-300 shadow-md hover:shadow-xl text-center">
                            {{ __('pages.products.jus_arabic_gold.website_purchase') }}
                        </a>
                        @else
                        <button class="flex items-center justify-center min-w-[160px] px-6 py-3 rounded-xl bg-[#0A3D45]/50 text-white/50 cursor-not-allowed text-sm font-semibold text-center" disabled>
                            {{ __('pages.products.jus_arabic_gold.website_purchase') }} ({{ __('common.coming_soon') }})
                        </button>
                        @endif
                        @if($product && $product->tiktok_url)
                        <a href="{{ $product->tiktok_url }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center min-w-[160px] px-6 py-3 rounded-xl bg-black text-white text-sm font-semibold hover:bg-slate-900 transition-all duration-300 shadow-md hover:shadow-xl text-center">
                            {{ __('pages.products.jus_arabic_gold.tiktok_shop') }}
                        </a>
                        @else
                        <button class="flex items-center justify-center min-w-[160px] px-6 py-3 rounded-xl bg-black/50 text-white/50 cursor-not-allowed text-sm font-semibold text-center" disabled>
                            {{ __('pages.products.jus_arabic_gold.tiktok_shop') }}
                        </button>
                        @endif
                        @if($product && $product->shopee_url)
                        <a href="{{ $product->shopee_url }}" target="_blank" rel="noopener noreferrer" class="flex items-center justify-center min-w-[160px] px-6 py-3 rounded-xl bg-[#f97316] text-white text-sm font-semibold hover:bg-[#ea580c] transition-all duration-300 shadow-md hover:shadow-xl text-center">
                            {{ __('pages.products.jus_arabic_gold.shopee') }}
                        </a>
                        @else
                        <button class="flex items-center justify-center min-w-[160px] px-6 py-3 rounded-xl bg-[#f97316]/50 text-white/50 cursor-not-allowed text-sm font-semibold text-center" disabled>
                            {{ __('pages.products.jus_arabic_gold.shopee') }}
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

