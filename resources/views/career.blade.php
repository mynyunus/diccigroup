@extends('layouts.app')

@section('title', __('pages.career.title'))
@section('description', __('pages.career.description'))

@section('content')
    <section class="bg-gradient-to-br from-[#0A3D45]/10 via-white to-slate-50 bg-pattern relative overflow-hidden">
        <!-- Decorative Shapes -->
        <div class="decorative-shape shape-1"></div>
        <div class="decorative-shape shape-2"></div>
        <div class="grid-overlay"></div>
        <div class="container mx-auto px-4 lg:px-6 py-20 relative z-10">
            <div class="grid lg:grid-cols-2 gap-12 lg:gap-16 items-center mb-14">
                <div>
                    <p class="text-sm font-semibold text-[#D6B467] mb-4 uppercase tracking-wide">
                        {{ __('pages.career.subtitle') }}
                    </p>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 mb-6 leading-tight relative pb-4 inline-block">
                        {{ __('pages.career.main_title') }}
                        <span class="absolute bottom-0 left-0 w-20 h-1 bg-[#D6B467] rounded-full"></span>
                    </h1>
                    <p class="text-slate-600 text-base lg:text-lg leading-relaxed">
                        {{ __('pages.career.main_description') }}
                    </p>
                </div>
                
                <!-- Career Image -->
                <div class="relative animate-on-scroll slide-in-right">
                    <div class="absolute inset-0 bg-gradient-to-tr from-[#0A3D45]/20 via-transparent to-[#D6B467]/20 rounded-3xl blur-2xl opacity-70"></div>
                    <div class="relative rounded-3xl shadow-xl border border-slate-100 overflow-hidden">
                        <img src="{{ asset('img/homepage_img/meetingdc.jpg') }}" 
                             alt="Dicci Group Team Working" 
                             class="w-full h-full object-cover aspect-[4/3]">
                    </div>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6 lg:gap-8 mb-16">
                @foreach ($positions as $position)
                    <article class="bg-white border-2 border-slate-200 rounded-2xl overflow-hidden hover:shadow-2xl hover:border-[#D6B467]/50 transition-all duration-300 card-animate hover-lift group flex flex-col h-full">
                        @if($position->image)
                        <div class="relative w-full h-56 sm:h-64 lg:h-72 overflow-hidden">
                            <img src="{{ str_starts_with($position->image, 'storage/') || str_starts_with($position->image, 'img/') ? asset($position->image) : asset('storage/' . $position->image) }}" 
                                 alt="{{ $position->getTranslated('title') }}" 
                                 class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 ease-out">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/20 to-transparent"></div>
                            
                            <!-- Title Overlay -->
                            <div class="absolute bottom-0 left-0 right-0 p-4 sm:p-5 lg:p-6">
                                <p class="text-xs sm:text-sm font-semibold text-[#D6B467] mb-1.5 uppercase tracking-wide">
                                    {{ $position->getTranslated('department') }}
                                </p>
                                <h3 class="font-bold text-xl sm:text-2xl lg:text-3xl text-white mb-0 group-hover:text-[#D6B467] transition-colors">
                                    {{ $position->getTranslated('title') }}
                                </h3>
                            </div>
                        </div>
                        @endif
                        
                        <div class="p-5 sm:p-6 lg:p-7 flex flex-col flex-1">
                            <div class="flex-1 flex flex-col">
                                <p class="text-slate-600 mb-5 sm:mb-6 leading-relaxed text-sm sm:text-base">
                                    {{ $position->getTranslated('description') }}
                                </p>

                                <div class="space-y-4 sm:space-y-5 flex-1">
                                    <div>
                                        <h4 class="font-bold text-slate-900 mb-2.5 sm:mb-3 text-xs sm:text-sm uppercase tracking-wide">{{ __('pages.career.responsibilities') }}</h4>
                                        <ul class="text-xs sm:text-sm text-slate-600 space-y-1.5 sm:space-y-2">
                                            @php
                                                $responsibilities = $position->getTranslated('responsibilities');
                                                $responsibilities = is_array($responsibilities) ? $responsibilities : [];
                                            @endphp
                                            @foreach ($responsibilities as $responsibility)
                                                <li class="flex items-start">
                                                    <span class="w-1 h-1 sm:w-1.5 sm:h-1.5 rounded-full bg-[#D6B467] mt-1.5 sm:mt-2 mr-2 sm:mr-2.5 flex-shrink-0"></span>
                                                    <span class="leading-relaxed">{{ $responsibility }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>

                                    <div>
                                        <h4 class="font-bold text-slate-900 mb-2.5 sm:mb-3 text-xs sm:text-sm uppercase tracking-wide">{{ __('pages.career.requirements') }}</h4>
                                        <ul class="text-xs sm:text-sm text-slate-600 space-y-1.5 sm:space-y-2">
                                            @php
                                                $requirements = $position->getTranslated('requirements');
                                                $requirements = is_array($requirements) ? $requirements : [];
                                            @endphp
                                            @foreach ($requirements as $requirement)
                                                <li class="flex items-start">
                                                    <span class="w-1 h-1 sm:w-1.5 sm:h-1.5 rounded-full bg-[#0A3D45] mt-1.5 sm:mt-2 mr-2 sm:mr-2.5 flex-shrink-0"></span>
                                                    <span class="leading-relaxed">{{ $requirement }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <div class="mt-5 sm:mt-6 pt-5 sm:pt-6 border-t border-slate-200">
                                <a href="{{ route('contact') }}" 
                                   class="inline-flex items-center justify-center w-full px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl bg-[#0A3D45] text-white text-sm sm:text-base font-semibold hover:bg-[#072a30] hover:shadow-lg transition-all duration-300 transform hover:scale-[1.02]">
                                    {{ __('pages.career.apply_now') }}
                                    <svg class="ml-2 h-4 w-4 sm:h-5 sm:w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- CTA Section -->
            <div class="border-t border-slate-200 pt-12 sm:pt-14">
                <div class="bg-gradient-to-br from-[#0A3D45] to-[#072a30] rounded-2xl sm:rounded-3xl p-8 sm:p-10 lg:p-14 text-center shadow-2xl">
                    <h2 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white mb-3 sm:mb-4">
                        {{ __('pages.career.cta.title') }}
                    </h2>
                    <p class="text-white/90 text-sm sm:text-base lg:text-lg mb-6 sm:mb-8 max-w-2xl mx-auto leading-relaxed">
                        {{ __('pages.career.cta.description') }}
                    </p>
                    <a href="{{ route('contact') }}" 
                       class="inline-flex items-center px-6 sm:px-8 py-3 sm:py-4 rounded-xl bg-[#D6B467] text-[#0A3D45] text-sm sm:text-base font-bold shadow-lg hover:bg-[#e8c885] hover:shadow-xl transition-all duration-300 transform hover:scale-105">
                        {{ __('pages.career.cta.button') }}
                        <svg class="ml-2 h-4 w-4 sm:h-5 sm:w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
