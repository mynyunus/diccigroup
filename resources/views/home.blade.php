@extends('layouts.app')

@section('title', __('pages.home.title'))
@section('description', __('pages.home.description'))

@section('content')
    <!-- Hero Section -->
    <section class="bg-gradient-to-br from-[#0A3D45]/10 via-white to-slate-50 bg-pattern relative overflow-hidden hero-hologram-section">
        <!-- Hologram Effect -->
        <div class="hologram-effect" id="hero-hologram"></div>
        
        <!-- Decorative Shapes -->
        <div class="decorative-shape shape-1"></div>
        <div class="decorative-shape shape-2"></div>
        <div class="grid-overlay"></div>
        <div class="container mx-auto px-4 lg:px-6 py-20 lg:py-28 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center">
                <div class="animate-on-scroll fade-in">
                    <p class="text-sm font-semibold text-[#D6B467] mb-4 uppercase tracking-wide">
                        {{ __('pages.home.hero_subtitle') }}
                    </p>
                    <h1 class="text-4xl lg:text-5xl xl:text-6xl font-bold text-slate-900 mb-6 leading-tight">
                        {{ __('pages.home.hero_title') }}
                    </h1>
                    <p class="text-slate-600 text-base lg:text-lg mb-8 leading-relaxed">
                        {{ __('pages.home.hero_description') }}
                    </p>
                    <!-- Buttons - Desktop Only -->
                    <div class="hidden lg:flex flex-col sm:flex-row gap-4 mb-10">
                        <a href="{{ route('contact') }}"
                           class="inline-flex items-center justify-center px-8 py-3.5 rounded-xl bg-[#0A3D45] text-white font-semibold shadow-md hover:bg-[#072a30] hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                            {{ __('common.buttons.contact_us') }}
                        </a>
                        <a href="{{ route('services') }}"
                           class="inline-flex items-center justify-center px-8 py-3.5 rounded-xl border-2 border-slate-200 text-slate-700 font-semibold hover:border-[#D6B467] hover:text-[#D6B467] bg-white transition-all duration-300">
                            {{ __('common.buttons.view_products') }}
                        </a>
                    </div>
                    
                    <!-- Stats Grid - Desktop Only -->
                    <div class="hidden lg:grid grid-cols-3 gap-6 pt-6 border-t border-slate-200 stats-grid">
                        <div class="text-center">
                            <p class="text-3xl font-bold text-[#0A3D45] mb-1">
                                <span class="stats-number" data-target="2019" data-suffix="">0</span>
                            </p>
                            <p class="text-sm text-slate-600">{{ __('pages.home.stats.year_founded') }}</p>
                        </div>
                        <div class="text-center">
                            <p class="text-3xl font-bold text-[#0A3D45] mb-1">
                                <span class="stats-number" data-target="4" data-suffix="">0</span>
                            </p>
                            <p class="text-sm text-slate-600">{{ __('pages.home.stats.subsidiaries') }}</p>
                        </div>
                        <div class="text-center">
                            <p class="text-3xl font-bold text-[#0A3D45] mb-1">
                                <span class="stats-number" data-target="3" data-suffix="+">0</span>
                            </p>
                            <p class="text-sm text-slate-600">{{ __('pages.home.stats.main_products') }}</p>
                        </div>
                    </div>
                </div>
                
                <!-- Right Side - Image and Prestasi Syarikat Card -->
                <div class="relative animate-on-scroll slide-in-right">
                    <div class="absolute inset-0 bg-gradient-to-tr from-[#0A3D45]/20 via-transparent to-[#D6B467]/20 rounded-3xl blur-2xl opacity-70 pointer-events-none"></div>
                    <div class="max-w-full lg:max-w-[75%] mx-auto space-y-5 lg:space-y-4">
                        <!-- Image Card -->
                        <div class="relative rounded-3xl shadow-xl border border-slate-100 overflow-hidden aspect-[4/3] lg:aspect-[16/9]">
                            <img src="{{ asset('img/homepage_img/OfisDicci.jpg') }}" 
                                 alt="Dicci Group Office" 
                                 class="w-full h-full object-cover">
                        </div>
                        
                        <!-- Prestasi Syarikat Card -->
                        <div class="relative rounded-3xl shadow-xl border border-slate-100 bg-white overflow-hidden">
                            <!-- Content -->
                            <div class="p-6 lg:p-4">
                            <div class="flex items-center justify-between mb-6 lg:mb-4">
                                <div>
                                    <p class="text-xs uppercase tracking-wide text-slate-500 mb-1 lg:mb-0.5">{{ __('pages.home.company_performance.overview') }}</p>
                                    <p class="text-lg lg:text-base font-semibold text-slate-900">{{ __('pages.home.company_performance.title') }}</p>
                                </div>
                                <span
                                    class="inline-flex items-center px-3 py-1 lg:px-2.5 lg:py-0.5 rounded-full text-xs font-medium bg-[#D6B467]/20 text-[#0A3D45]">
                                    {{ __('pages.home.company_performance.stable_growth') }}
                                </span>
                            </div>
                            <div class="space-y-4 lg:space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-slate-500">{{ __('pages.home.company_performance.products_sold') }}</span>
                                    <span class="text-sm font-semibold text-slate-900">
                                        <span class="progress-number" data-target="3" data-suffix="+">0</span>
                                    </span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                    <div class="progress-bar bg-[#0A3D45] h-2 rounded-full transition-all duration-[2000ms] ease-out" data-width="75" style="width: 0%"></div>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-slate-500">{{ __('pages.home.company_performance.customer_satisfaction') }}</span>
                                    <span class="text-sm font-semibold text-slate-900">
                                        <span class="progress-number" data-target="95" data-suffix="%">0</span>
                                    </span>
                                </div>
                                <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                                    <div class="progress-bar bg-[#D6B467] h-2 rounded-full transition-all duration-[2000ms] ease-out" data-width="95" style="width: 0%"></div>
                                </div>
                            </div>
                            <div class="mt-6 lg:mt-4 grid grid-cols-2 gap-4 lg:gap-3 text-sm">
                                <div class="p-4 lg:p-3 rounded-2xl lg:rounded-xl bg-slate-50">
                                    <p class="text-xs text-slate-500 mb-1 lg:mb-0.5">{{ __('pages.home.company_performance.main_focus') }}</p>
                                    <p class="font-semibold text-slate-900 text-sm">{{ __('pages.home.company_performance.main_focus_value') }}</p>
                                </div>
                                <div class="p-4 lg:p-3 rounded-2xl lg:rounded-xl bg-slate-50">
                                    <p class="text-xs text-slate-500 mb-1 lg:mb-0.5">{{ __('pages.home.company_performance.product_origin') }}</p>
                                    <p class="font-semibold text-slate-900 text-sm">{{ __('pages.home.company_performance.product_origin_value') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Buttons - Mobile/Tablet Only (Below Prestasi Syarikat Card, Outside Card) -->
                    <div class="lg:hidden flex flex-col sm:flex-row gap-4 mt-6 px-4 sm:px-0 relative z-10">
                        <a href="{{ route('contact') }}"
                           class="inline-flex items-center justify-center px-8 py-3.5 rounded-xl bg-[#0A3D45] text-white font-semibold shadow-md hover:bg-[#072a30] hover:shadow-lg transition-all duration-300 transform hover:scale-105">
                            {{ __('common.buttons.contact_us') }}
                        </a>
                        <a href="{{ route('services') }}"
                           class="inline-flex items-center justify-center px-8 py-3.5 rounded-xl border-2 border-slate-200 text-slate-700 font-semibold hover:border-[#D6B467] hover:text-[#D6B467] bg-white transition-all duration-300">
                            {{ __('common.buttons.view_products') }}
                        </a>
                    </div>
                </div>
                
                <!-- Stats Grid - Mobile Only (Bottom) -->
                <div class="lg:hidden mt-8 pt-8 border-t border-slate-200/60 stats-grid">
                    <div class="grid grid-cols-3 gap-4 sm:gap-6">
                        <div class="text-center px-2 sm:px-0">
                            <p class="text-2xl sm:text-3xl font-bold text-[#0A3D45] mb-2 sm:mb-1.5">
                                <span class="stats-number" data-target="2019" data-suffix="">0</span>
                            </p>
                            <p class="text-xs sm:text-sm text-slate-600 leading-tight">{{ __('pages.home.stats.year_founded') }}</p>
                        </div>
                        <div class="text-center px-2 sm:px-0">
                            <p class="text-2xl sm:text-3xl font-bold text-[#0A3D45] mb-2 sm:mb-1.5">
                                <span class="stats-number" data-target="4" data-suffix="">0</span>
                            </p>
                            <p class="text-xs sm:text-sm text-slate-600 leading-tight">{{ __('pages.home.stats.subsidiaries') }}</p>
                        </div>
                        <div class="text-center px-2 sm:px-0">
                            <p class="text-2xl sm:text-3xl font-bold text-[#0A3D45] mb-2 sm:mb-1.5">
                                <span class="stats-number" data-target="3" data-suffix="+">0</span>
                            </p>
                            <p class="text-xs sm:text-sm text-slate-600 leading-tight">{{ __('pages.home.stats.main_products') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Products Preview -->
    <section class="bg-white py-20 bg-pattern relative overflow-hidden">
        <!-- Decorative Shape -->
        <div class="decorative-shape shape-3"></div>
        <div class="container mx-auto px-4 lg:px-6 relative z-10">
            <div class="flex flex-col lg:flex-row lg:items-end lg:justify-between gap-6 mb-12">
                <div>
                    <h2 class="text-3xl lg:text-4xl font-bold text-slate-900 mb-4 relative pb-3 inline-block">
                        {{ __('pages.home.products.title') }}
                        <span class="absolute bottom-0 left-0 w-16 h-1 bg-[#D6B467] rounded-full"></span>
                    </h2>
                    <p class="text-slate-600 max-w-2xl text-base leading-relaxed">
                        {{ __('pages.home.products.description') }}
                    </p>
                </div>
                <a href="{{ route('services') }}"
                   class="inline-flex items-center text-sm font-semibold text-[#D6B467] hover:text-[#b8944a] transition-colors duration-300 group">
                    {{ __('common.buttons.view_all_products') }}
                    <svg class="ml-2 h-4 w-4 transform group-hover:translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>
            <div class="grid md:grid-cols-3 gap-6 lg:gap-8">
                <!-- Product Card 1: Jus Arabic Gold -->
                <div class="bg-white border-2 border-slate-200 rounded-2xl overflow-hidden hover:shadow-2xl hover:border-[#D6B467]/50 transition-all duration-300 card-animate hover-lift group">
                    <div class="relative w-full h-64 overflow-hidden bg-transparent">
                        <img src="{{ asset('img/produk_img/Jag.jpeg') }}" 
                             alt="Jus Arabic Gold" 
                             class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-6 bg-white">
                        <h3 class="font-bold text-xl text-slate-900 mb-3 group-hover:text-[#0A3D45] transition-colors">{{ __('pages.home.products.jus_arabic_gold.name') }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed mb-4">
                            {{ __('pages.home.products.jus_arabic_gold.description') }}
                        </p>
                        <div class="flex items-center text-xs text-[#D6B467] font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mr-2"></span>
                            {{ __('pages.home.products.premium_product') }}
                        </div>
                    </div>
                </div>
                
                <!-- Product Card 2: Arabic Gold Massage -->
                <div class="bg-white border-2 border-slate-200 rounded-2xl overflow-hidden hover:shadow-2xl hover:border-[#D6B467]/50 transition-all duration-300 card-animate hover-lift delay-100 group">
                    <div class="relative w-full h-64 overflow-hidden bg-transparent">
                        <img src="{{ asset('img/produk_img/AGM.jpg') }}" 
                             alt="Arabic Gold Massage" 
                             class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-6 bg-white">
                        <h3 class="font-bold text-xl text-slate-900 mb-3 group-hover:text-[#0A3D45] transition-colors">{{ __('pages.home.products.arabic_gold_massage.name') }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed mb-4">
                            {{ __('pages.home.products.arabic_gold_massage.description') }}
                        </p>
                        <div class="flex items-center text-xs text-[#D6B467] font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mr-2"></span>
                            {{ __('pages.home.products.premium_product') }}
                        </div>
                    </div>
                </div>
                
                <!-- Product Card 3: Kurma Mariami -->
                <div class="bg-white border-2 border-slate-200 rounded-2xl overflow-hidden hover:shadow-2xl hover:border-[#D6B467]/50 transition-all duration-300 card-animate hover-lift delay-200 group">
                    <div class="relative w-full h-64 overflow-hidden bg-transparent">
                        <img src="{{ asset('img/produk_img/AGKM.webp') }}" 
                             alt="Kurma Mariami" 
                             class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-6 bg-white">
                        <h3 class="font-bold text-xl text-slate-900 mb-3 group-hover:text-[#0A3D45] transition-colors">{{ __('pages.home.products.kurma_mariami.name') }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed mb-4">
                            {{ __('pages.home.products.kurma_mariami.description') }}
                        </p>
                        <div class="flex items-center text-xs text-[#D6B467] font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mr-2"></span>
                            {{ __('pages.home.products.premium_product') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Subsidiaries Section -->
    <section class="bg-slate-50 py-20 bg-pattern relative overflow-hidden">
        <!-- Decorative Shapes -->
        <div class="decorative-shape shape-1" style="top: 20%; right: -100px; width: 250px; height: 250px; background: radial-gradient(circle, rgba(214, 180, 103, 0.06) 0%, transparent 70%);"></div>
        <div class="decorative-shape shape-2" style="bottom: 10%; left: -80px; width: 180px; height: 180px; background: radial-gradient(circle, rgba(10, 61, 69, 0.05) 0%, transparent 70%);"></div>
        <div class="container mx-auto px-4 lg:px-6 relative z-10">
            <div class="text-center mb-14">
                <h2 class="text-3xl lg:text-4xl font-bold text-slate-900 mb-4 relative inline-block pb-3">
                    {{ __('pages.home.subsidiaries.title') }}
                    <span class="absolute bottom-0 left-1/2 transform -translate-x-1/2 w-16 h-1 bg-[#D6B467] rounded-full"></span>
                </h2>
                <p class="text-slate-600 max-w-2xl mx-auto text-base leading-relaxed">
                    {{ __('pages.home.subsidiaries.description') }}
                </p>
            </div>
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                <div class="bg-white rounded-2xl border border-slate-200 p-6 lg:p-7 hover:shadow-xl hover:border-[#D6B467]/30 transition-all duration-300 card-animate hover-lift group">
                    <div class="h-14 w-14 rounded-xl bg-[#0A3D45]/10 text-[#0A3D45] flex items-center justify-center mb-5 group-hover:bg-[#0A3D45] group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg text-slate-900 mb-3 group-hover:text-[#0A3D45] transition-colors">{{ __('pages.home.subsidiaries.flux.name') }}</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        {{ __('pages.home.subsidiaries.flux.description') }}
                    </p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-6 lg:p-7 hover:shadow-xl hover:border-[#D6B467]/30 transition-all duration-300 card-animate hover-lift delay-100 group">
                    <div class="h-14 w-14 rounded-xl bg-[#D6B467]/20 text-[#D6B467] flex items-center justify-center mb-5 group-hover:bg-[#D6B467] group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg text-slate-900 mb-3 group-hover:text-[#0A3D45] transition-colors">{{ __('pages.home.subsidiaries.impact.name') }}</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        {{ __('pages.home.subsidiaries.impact.description') }}
                    </p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-6 lg:p-7 hover:shadow-xl hover:border-[#D6B467]/30 transition-all duration-300 card-animate hover-lift delay-200 group">
                    <div class="h-14 w-14 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center mb-5 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg text-slate-900 mb-3 group-hover:text-[#0A3D45] transition-colors">{{ __('pages.home.subsidiaries.hub.name') }}</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        {{ __('pages.home.subsidiaries.hub.description') }}
                    </p>
                </div>
                <div class="bg-white rounded-2xl border border-slate-200 p-6 lg:p-7 hover:shadow-xl hover:border-[#D6B467]/30 transition-all duration-300 card-animate hover-lift delay-300 group">
                    <div class="h-14 w-14 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center mb-5 group-hover:bg-purple-600 group-hover:text-white transition-colors duration-300">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h3 class="font-bold text-lg text-slate-900 mb-3 group-hover:text-[#0A3D45] transition-colors">{{ __('pages.home.subsidiaries.empyre.name') }}</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        {{ __('pages.home.subsidiaries.empyre.description') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact CTA -->
    <section class="bg-white py-20">
        <div class="container mx-auto px-4 lg:px-6">
            <div class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-[#0A3D45] via-[#072a30] to-[#0d4f5a] shadow-2xl animate-on-scroll gradient-animate">
                <div class="grid lg:grid-cols-2 gap-0 items-stretch">
                    <!-- Image Section -->
                    <div class="relative h-64 lg:h-auto overflow-hidden">
                        <img src="{{ asset('img/homepage_img/meetingdc.jpg') }}" 
                             alt="Dicci Group Team" 
                             class="w-full h-full object-cover">
                        <div class="absolute inset-0 bg-gradient-to-r from-[#0A3D45]/80 to-transparent lg:hidden"></div>
                    </div>
                    
                    <!-- Content Section -->
                    <div class="px-8 py-12 lg:px-12 lg:py-16 flex flex-col justify-center">
                        <h2 class="text-3xl lg:text-4xl font-bold text-white mb-4 leading-tight">
                            {{ __('pages.home.cta.title') }}
                        </h2>
                        <p class="text-white/90 text-base lg:text-lg mb-8 leading-relaxed">
                            {{ __('pages.home.cta.description') }}
                        </p>
                        <a href="{{ route('contact') }}"
                           class="inline-flex items-center justify-center px-8 py-4 rounded-xl bg-[#D6B467] text-[#0A3D45] font-bold shadow-lg hover:bg-[#e8c885] hover:shadow-xl transition-all duration-300 transform hover:scale-105 mb-8 w-fit">
                            {{ __('common.buttons.contact_us_now') }}
                        </a>
                        <div class="text-white/90 text-base space-y-3">
                            <p class="flex items-center">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#D6B467] mr-3 flex-shrink-0"></span>
                                {{ __('pages.home.cta.features.fast_response') }}
                            </p>
                            <p class="flex items-center">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#D6B467] mr-3 flex-shrink-0"></span>
                                {{ __('pages.home.cta.features.friendly_service') }}
                            </p>
                            <p class="flex items-center">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#D6B467] mr-3 flex-shrink-0"></span>
                                {{ __('pages.home.cta.features.quality_commitment') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
