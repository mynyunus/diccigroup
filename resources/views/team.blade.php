@extends('layouts.app')

@section('title', __('pages.team.title'))
@section('description', __('pages.team.description'))

@section('content')

    <section class="bg-gradient-to-br from-[#0A3D45]/10 via-white to-slate-50 bg-pattern relative overflow-hidden">
        <!-- Decorative Shapes -->
        <div class="decorative-shape shape-1"></div>
        <div class="decorative-shape shape-2"></div>
        <div class="grid-overlay"></div>
        <div class="container mx-auto px-4 lg:px-6 py-20 relative z-10">
            <div class="max-w-3xl mb-14">
                <p class="text-sm font-semibold text-[#D6B467] mb-4 uppercase tracking-wide">
                    {{ __('pages.team.subtitle') }}
                </p>
                <h1 class="text-4xl lg:text-5xl font-bold text-slate-900 mb-6 leading-tight relative pb-4 inline-block">
                    {{ __('pages.team.main_title') }}
                    <span class="absolute bottom-0 left-0 w-20 h-1 bg-[#D6B467] rounded-full"></span>
                </h1>
                <p class="text-slate-600 text-base lg:text-lg leading-relaxed">
                    {{ __('pages.team.main_description') }}
                </p>
            </div>

            <!-- Team Members -->
            <div class="mb-16">
                <h2 class="text-3xl lg:text-4xl font-bold text-slate-900 mb-10 relative inline-block pb-3">
                    {{ __('pages.team.team_section_title') }}
                    <span class="absolute bottom-0 left-0 w-16 h-1 bg-[#D6B467] rounded-full"></span>
                </h2>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                    @foreach($teamMembers as $index => $member)
                    <div class="team-member-card bg-white border-2 border-slate-200 rounded-2xl overflow-hidden hover:shadow-2xl hover:border-[#D6B467]/50 transition-all duration-300 card-animate hover-lift {{ $index > 0 ? 'delay-' . ($index * 100) : '' }} group flex flex-col h-full">
                        @if($member->image)
                        <div class="relative w-full bg-transparent flex items-center justify-center p-4 flex-shrink-0">
                            <img src="{{ str_starts_with($member->image, 'storage/') || str_starts_with($member->image, 'img/') ? asset($member->image) : asset('storage/' . $member->image) }}" 
                                 alt="{{ $member->getTranslated('name') }}" 
                                 class="w-full h-auto max-h-80 object-contain group-hover:scale-105 transition-transform duration-500">
                        </div>
                        @else
                        <div class="relative w-full h-72 overflow-hidden bg-gradient-to-br from-slate-50 to-slate-100 flex-shrink-0">
                            <div class="w-full h-full bg-gradient-to-br {{ $member->gradient_color ?? 'from-slate-400 to-slate-600' }} flex items-center justify-center">
                                <span class="text-6xl font-bold {{ $member->gradient_color && str_contains($member->gradient_color, '#') ? 'text-[#D6B467]/30' : 'text-white/30' }}">{{ $member->initials ?? 'TM' }}</span>
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                        </div>
                        @endif
                        <div class="p-6 flex flex-col flex-1">
                            <h3 class="font-bold text-xl text-slate-900 mb-2 group-hover:text-[#0A3D45] transition-colors">{{ $member->getTranslated('name') }}</h3>
                            <p class="text-sm text-[#D6B467] font-semibold mb-3">{{ $member->getTranslated('position') }}</p>
                            <div class="flex-1">
                                @if($member->description)
                                <p class="text-sm text-slate-600 leading-relaxed">
                                    {{ $member->getTranslated('description') }}
                                </p>
                                @else
                                <p class="text-sm text-slate-600 leading-relaxed opacity-0" aria-hidden="true">&nbsp;</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>


            <!-- Anak Syarikat -->
            <div class="border-t border-slate-200 pt-14">
                <h2 class="text-3xl lg:text-4xl font-bold text-slate-900 mb-10 relative inline-block pb-3">
                    {{ __('pages.team.org_structure_title') }}
                    <span class="absolute bottom-0 left-0 w-16 h-1 bg-[#D6B467] rounded-full"></span>
                </h2>
                <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
                    <div class="bg-white border border-slate-200 rounded-2xl p-6 lg:p-7 hover:shadow-xl hover:border-[#D6B467]/30 transition-all duration-300 card-animate hover-lift group flex flex-col h-full">
                        <div class="h-14 w-14 rounded-xl bg-[#0A3D45]/10 text-[#0A3D45] flex items-center justify-center mb-5 group-hover:bg-[#0A3D45] group-hover:text-white transition-colors duration-300 flex-shrink-0">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-lg text-slate-900 mb-3 group-hover:text-[#0A3D45] transition-colors">{{ __('pages.team.subsidiaries.flux.name') }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed flex-1">
                            {{ __('pages.team.subsidiaries.flux.description') }}
                        </p>
                    </div>

                    <div class="bg-white border border-slate-200 rounded-2xl p-6 lg:p-7 hover:shadow-xl hover:border-[#D6B467]/30 transition-all duration-300 card-animate hover-lift delay-100 group flex flex-col h-full">
                        <div class="h-14 w-14 rounded-xl bg-[#D6B467]/20 text-[#D6B467] flex items-center justify-center mb-5 group-hover:bg-[#D6B467] group-hover:text-white transition-colors duration-300 flex-shrink-0">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-lg text-slate-900 mb-3 group-hover:text-[#0A3D45] transition-colors">{{ __('pages.team.subsidiaries.impact.name') }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed flex-1">
                            {{ __('pages.team.subsidiaries.impact.description') }}
                        </p>
                    </div>

                    <div class="bg-white border border-slate-200 rounded-2xl p-6 lg:p-7 hover:shadow-xl hover:border-[#D6B467]/30 transition-all duration-300 card-animate hover-lift delay-200 group flex flex-col h-full">
                        <div class="h-14 w-14 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center mb-5 group-hover:bg-emerald-600 group-hover:text-white transition-colors duration-300 flex-shrink-0">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-lg text-slate-900 mb-3 group-hover:text-[#0A3D45] transition-colors">{{ __('pages.team.subsidiaries.hub.name') }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed flex-1">
                            {{ __('pages.team.subsidiaries.hub.description') }}
                        </p>
                    </div>

                    <div class="bg-white border border-slate-200 rounded-2xl p-6 lg:p-7 hover:shadow-xl hover:border-[#D6B467]/30 transition-all duration-300 card-animate hover-lift delay-300 group flex flex-col h-full">
                        <div class="h-14 w-14 rounded-xl bg-purple-100 text-purple-700 flex items-center justify-center mb-5 group-hover:bg-purple-600 group-hover:text-white transition-colors duration-300 flex-shrink-0">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <h3 class="font-bold text-lg text-slate-900 mb-3 group-hover:text-[#0A3D45] transition-colors">{{ __('pages.team.subsidiaries.empyre.name') }}</h3>
                        <p class="text-sm text-slate-600 leading-relaxed flex-1">
                            {{ __('pages.team.subsidiaries.empyre.description') }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
