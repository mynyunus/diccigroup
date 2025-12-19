@extends('layouts.app')

@section('title', __('pages.services.title'))
@section('description', __('pages.services.description'))

@section('content')
    <section class="bg-gradient-to-br from-[#0A3D45]/10 via-white to-slate-50 bg-pattern relative overflow-hidden">
        <!-- Decorative Shapes -->
        <div class="decorative-shape shape-1"></div>
        <div class="decorative-shape shape-2"></div>
        <div class="grid-overlay"></div>
        <div class="container mx-auto px-4 lg:px-6 py-20 relative z-10">
            <div class="max-w-3xl mb-14">
                <p class="text-sm font-semibold text-[#D6B467] mb-4 uppercase tracking-wide">
                    {{ __('pages.services.subtitle') }}
                </p>
                <h1 class="text-4xl lg:text-5xl font-bold text-slate-900 mb-6 leading-tight relative pb-4 inline-block">
                    {{ __('pages.services.main_title') }}
                    <span class="absolute bottom-0 left-0 w-20 h-1 bg-[#D6B467] rounded-full"></span>
                </h1>
                <p class="text-slate-600 text-base lg:text-lg leading-relaxed">
                    {{ __('pages.services.main_description') }}
                </p>
            </div>

            <!-- Produk Utama -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8 mb-16">
                @foreach($products as $index => $product)
                <div class="bg-white border-2 border-slate-200 rounded-2xl overflow-hidden hover:shadow-2xl hover:border-[#D6B467]/50 transition-all duration-300 card-animate hover-lift {{ $index > 0 ? 'delay-' . ($index * 100) : '' }} group">
                    <div class="relative w-full h-64 overflow-hidden bg-transparent">
                        <img src="{{ str_starts_with($product->image, 'storage/') || str_starts_with($product->image, 'img/') ? asset($product->image) : asset('storage/' . $product->image) }}" 
                             alt="{{ $product->name }}" 
                             class="w-full h-full object-contain group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-6 lg:p-7 bg-white">
                        <h2 class="font-bold text-xl text-slate-900 mb-3 group-hover:text-[#0A3D45] transition-colors">{{ $product->getTranslated('name') }}</h2>
                        <p class="text-sm text-slate-600 mb-4 leading-relaxed">
                            {{ $product->getTranslated('description') }}
                        </p>
                        @if($product->features && count($product->features) > 0)
                        @php
                            $translatedFeatures = $product->getTranslated('features');
                            $features = is_array($translatedFeatures) ? $translatedFeatures : $product->features;
                        @endphp
                        <ul class="text-sm text-slate-600 space-y-2 mb-4">
                            @foreach($features as $feature)
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mt-1.5 mr-2.5 flex-shrink-0"></span>
                                <span>{{ $feature }}</span>
                            </li>
                            @endforeach
                        </ul>
                        @endif
                        @if($product->route_name)
                        <a href="{{ route($product->route_name) }}" class="inline-flex items-center mt-1 text-sm font-semibold text-[#0A3D45] hover:text-[#D6B467] transition-colors group">
                            {{ __('pages.services.read_more') }}
                            <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                        @endif
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Produk Coming Soon -->
            <div class="border-t border-slate-200 pt-14 mb-16">
                <h2 class="text-3xl lg:text-4xl font-bold text-slate-900 mb-10 relative inline-block pb-3">
                    {{ __('pages.services.upcoming_products.title') }}
                    <span class="absolute bottom-0 left-0 w-16 h-1 bg-[#D6B467] rounded-full"></span>
                </h2>
                <div class="relative bg-gradient-to-br from-[#0A3D45]/10 via-[#D6B467]/5 to-white border-2 border-[#D6B467]/30 rounded-2xl p-8 lg:p-10 shadow-lg overflow-hidden group hover:shadow-xl transition-all duration-300">
                    <!-- Animated Background Pattern -->
                    <div class="absolute inset-0 opacity-5">
                        <div class="absolute inset-0" style="background-image: repeating-linear-gradient(45deg, transparent, transparent 10px, rgba(214, 180, 103, 0.1) 10px, rgba(214, 180, 103, 0.1) 20px); animation: slide 20s linear infinite;"></div>
                    </div>
                    
                    <div class="relative z-10">
                        <div class="flex flex-col lg:flex-row items-start lg:items-center gap-6 lg:gap-8">
                            <!-- Animated Icon with Progress Indicator -->
                            <div class="flex-shrink-0">
                                <div class="relative h-20 w-20 lg:h-24 lg:w-24 rounded-2xl bg-gradient-to-br from-[#0A3D45] to-[#072a30] text-[#D6B467] flex items-center justify-center shadow-xl group-hover:scale-105 transition-transform duration-300">
                                    <!-- Animated Progress Ring -->
                                    <svg class="absolute inset-0 w-full h-full transform -rotate-90" viewBox="0 0 100 100">
                                        <circle cx="50" cy="50" r="45" stroke="rgba(214, 180, 103, 0.2)" stroke-width="4" fill="none"/>
                                        <circle id="progress-ring" cx="50" cy="50" r="45" stroke="#D6B467" stroke-width="4" fill="none" 
                                                stroke-dasharray="283" stroke-dashoffset="283" 
                                                style="transition: stroke-dashoffset 0.3s ease;"/>
                                    </svg>
                                    <!-- Icon -->
                                    <svg class="w-10 h-10 lg:w-12 lg:h-12 relative z-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                </div>
                            </div>
                            
                            <!-- Content -->
                            <div class="flex-1">
                                <h3 class="font-bold text-xl lg:text-2xl text-slate-900 mb-3 group-hover:text-[#0A3D45] transition-colors">
                                    {{ __('pages.services.upcoming_products.heading') }}
                                </h3>
                                <p class="text-slate-600 mb-4 text-base leading-relaxed">
                                    {{ __('pages.services.upcoming_products.description') }}
                                </p>
                                <div class="flex items-center gap-3 text-sm text-slate-500">
                                    <div class="flex items-center gap-2">
                                        <div class="w-2 h-2 rounded-full bg-[#D6B467] animate-pulse"></div>
                                        <span class="font-medium">{{ __('pages.services.upcoming_products.follow_us') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Anak Syarikat -->
            <div class="border-t border-slate-200 pt-14">
                <h2 class="text-3xl lg:text-4xl font-bold text-slate-900 mb-10 relative inline-block pb-3">
                    {{ __('pages.services.subsidiary_services.title') }}
                    <span class="absolute bottom-0 left-0 w-16 h-1 bg-[#D6B467] rounded-full"></span>
                </h2>
                <div class="grid md:grid-cols-2 gap-6 lg:gap-8">
                    @foreach($subsidiaries as $index => $subsidiary)
                    @php
                        $iconClasses = [
                            'flux' => 'bg-[#0A3D45]/10 text-[#0A3D45] group-hover:bg-[#0A3D45]',
                            'impact' => 'bg-[#D6B467]/20 text-[#D6B467] group-hover:bg-[#D6B467]',
                            'hub' => 'bg-emerald-100 text-emerald-700 group-hover:bg-emerald-600',
                            'empyre' => 'bg-purple-100 text-purple-700 group-hover:bg-purple-600',
                        ];
                        $iconPaths = [
                            'flux' => 'M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z',
                            'impact' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z',
                            'hub' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
                            'empyre' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                        ];
                        $iconClass = $iconClasses[$subsidiary->icon] ?? 'bg-slate-100 text-slate-700';
                        $iconPath = $iconPaths[$subsidiary->icon] ?? '';
                    @endphp
                    <div class="bg-white border border-slate-200 rounded-2xl p-7 lg:p-8 hover:shadow-xl hover:border-[#D6B467]/30 transition-all duration-300 card-animate hover-lift {{ $index > 0 ? 'delay-' . ($index * 100) : '' }} group">
                        <div class="flex items-center mb-5">
                            <div class="h-14 w-14 rounded-xl {{ $iconClass }} group-hover:text-white flex items-center justify-center mr-4 transition-colors duration-300">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $iconPath }}" />
                                </svg>
                            </div>
                            <h3 class="font-bold text-xl text-slate-900 group-hover:text-[#0A3D45] transition-colors">{{ $subsidiary->getTranslated('name') }}</h3>
                        </div>
                        <p class="text-sm text-slate-600 leading-relaxed mb-4">
                            {{ $subsidiary->getTranslated('description') }}
                        </p>
                        @if($subsidiary->route_name)
                        <a href="{{ route($subsidiary->route_name) }}" class="inline-flex items-center mt-1 text-sm font-semibold text-[#0A3D45] hover:text-[#D6B467] transition-colors group">
                            {{ __('pages.services.read_more') }}
                            <svg class="w-4 h-4 ml-1 transform group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
