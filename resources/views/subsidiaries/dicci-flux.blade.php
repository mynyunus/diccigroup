@extends('layouts.app')

@section('title', $subsidiary ? $subsidiary->getTranslated('name') . ' - ' . __('pages.services.title') : 'Subsidiary')
@section('description', $subsidiary ? $subsidiary->getTranslated('description') : 'Subsidiary Description')

@section('content')
    <section class="bg-gradient-to-br from-[#0A3D45]/10 via-white to-slate-50 bg-pattern relative overflow-hidden">
        <div class="decorative-shape shape-1"></div>
        <div class="decorative-shape shape-2"></div>
        <div class="grid-overlay"></div>

        <div class="container mx-auto px-4 lg:px-6 py-20 lg:py-24 relative z-10">
            <div class="max-w-5xl mx-auto">
                <nav class="mb-6 text-xs sm:text-sm animate-on-scroll fade-in">
                    <ol class="flex flex-wrap items-center gap-x-1 gap-y-1 text-slate-500">
                        <li><a href="{{ route('home') }}" class="hover:text-[#D6B467] transition-colors">{{ __('common.nav.home') }}</a></li>
                        <li class="text-slate-400">/</li>
                        <li><a href="{{ route('services') }}" class="hover:text-[#D6B467] transition-colors">{{ __('pages.services.title') }}</a></li>
                        <li class="text-slate-400">/</li>
                        <li class="text-slate-700 font-medium">{{ $subsidiary ? $subsidiary->getTranslated('name') : 'Subsidiary' }}</li>
                    </ol>
                </nav>

                <header class="mb-10 lg:mb-12 animate-on-scroll fade-in">
                    <p class="text-sm font-semibold text-[#D6B467] mb-3 uppercase tracking-wide">
                        {{ $subsidiary ? ($subsidiary->getTranslated('hero_subtitle') ?: __('pages.subsidiaries.common.subtitle')) : __('pages.subsidiaries.common.subtitle') }}
                    </p>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 mb-4 leading-tight relative pb-3 inline-block">
                        {{ $subsidiary ? ($subsidiary->getTranslated('hero_title') ?: $subsidiary->getTranslated('name')) : 'Subsidiary' }}
                        <span class="absolute bottom-0 left-0 w-20 h-1 bg-[#D6B467] rounded-full"></span>
                    </h1>
                    <p class="text-slate-600 text-base lg:text-lg max-w-3xl">
                        {{ $subsidiary ? ($subsidiary->getTranslated('hero_description') ?: $subsidiary->getTranslated('description')) : '' }}
                    </p>
                </header>

                <div class="grid lg:grid-cols-3 gap-8 lg:gap-10 mb-14 animate-on-scroll fade-in">
                    @if($subsidiary && ($subsidiary->role_focus_title || $subsidiary->role_focus_description || $subsidiary->role_focus_items))
                    <div class="lg:col-span-2 bg-white/80 border border-slate-200 rounded-2xl p-6 lg:p-8 shadow-sm">
                        @if($subsidiary->getTranslated('role_focus_title'))
                        <h2 class="text-xl lg:text-2xl font-bold text-slate-900 mb-4">
                            {{ $subsidiary->getTranslated('role_focus_title') }}
                        </h2>
                        @endif
                        @if($subsidiary->getTranslated('role_focus_description'))
                        <p class="text-slate-600 text-sm lg:text-base mb-4 leading-relaxed">
                            {{ $subsidiary->getTranslated('role_focus_description') }}
                        </p>
                        @endif
                        @if($subsidiary->role_focus_items)
                        @php
                            $translatedItems = $subsidiary->getTranslated('role_focus_items');
                            $items = is_array($translatedItems) ? $translatedItems : ($subsidiary->role_focus_items ?? []);
                        @endphp
                        <ul class="space-y-2 text-sm lg:text-base text-slate-600">
                            @foreach($items as $item)
                            <li class="flex items-start">
                                <span class="w-1.5 h-1.5 rounded-full bg-[#D6B467] mt-2 mr-2.5 flex-shrink-0"></span>
                                <span>{{ $item }}</span>
                            </li>
                            @endforeach
                        </ul>
                        @endif
                    </div>
                    @endif

                    @if($subsidiary && ($subsidiary->company_summary_title || $subsidiary->company_summary_items))
                    <div class="bg-white/80 border border-slate-200 rounded-2xl p-6 shadow-sm flex flex-col justify-between">
                        <div>
                            @if($subsidiary->getTranslated('company_summary_title'))
                            <h3 class="text-lg font-bold text-slate-900 mb-3">{{ $subsidiary->getTranslated('company_summary_title') }}</h3>
                            @endif
                            @if($subsidiary->company_summary_items)
                            @php
                                $translatedSummaryItems = $subsidiary->getTranslated('company_summary_items');
                                $summaryItems = is_array($translatedSummaryItems) ? $translatedSummaryItems : ($subsidiary->company_summary_items ?? []);
                            @endphp
                            <dl class="space-y-2 text-sm text-slate-600">
                                @foreach($summaryItems as $item)
                                <div class="flex justify-between">
                                    <dt class="font-medium text-slate-700">{{ $item['label'] ?? '' }}</dt>
                                    <dd class="text-right">{{ $item['value'] ?? '' }}</dd>
                                </div>
                                @endforeach
                            </dl>
                            @endif
                        </div>
                        @if($subsidiary->getTranslated('company_summary_footer'))
                        <div class="mt-5 pt-4 border-t border-slate-200 text-xs text-slate-500">
                            {{ $subsidiary->getTranslated('company_summary_footer') }}
                        </div>
                        @endif
                    </div>
                    @endif
                </div>

                @if($subsidiary && ($subsidiary->org_chart_title || $subsidiary->org_chart_items))
                <div class="mb-14 animate-on-scroll fade-in">
                    @if($subsidiary->getTranslated('org_chart_title'))
                    <h2 class="text-2xl lg:text-3xl font-bold text-slate-900 mb-6 relative inline-block pb-2">
                        {{ $subsidiary->getTranslated('org_chart_title') }}
                        <span class="absolute bottom-0 left-0 w-16 h-1 bg-[#D6B467] rounded-full"></span>
                    </h2>
                    @endif
                    @if($subsidiary->org_chart_items)
                    @php
                        $translatedOrgChartItems = $subsidiary->getTranslated('org_chart_items');
                        $orgChartItems = is_array($translatedOrgChartItems) ? $translatedOrgChartItems : ($subsidiary->org_chart_items ?? []);
                    @endphp
                    <div class="bg-white/80 border border-slate-200 rounded-2xl p-6 lg:p-8 shadow-sm">
                        <div class="grid md:grid-cols-3 gap-6 text-sm text-slate-700">
                            @foreach($orgChartItems as $index => $item)
                            @if($index === 0)
                            <div class="md:col-span-3 flex flex-col items-center mb-4">
                                <div class="px-4 py-3 rounded-xl bg-[#0A3D45] text-white text-sm font-semibold shadow-md">
                                    {{ $item['position_title'] ?? '' }}
                                </div>
                                @if($item['position_description'] ?? '')
                                <p class="mt-2 text-xs text-slate-500 text-center max-w-xs">
                                    {{ $item['position_description'] }}
                                </p>
                                @endif
                            </div>
                            @else
                            <div class="space-y-3">
                                @if($item['unit_title'] ?? '')
                                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wide">{{ $item['unit_title'] }}</p>
                                @endif
                                <div class="px-4 py-3 rounded-xl bg-slate-50 border border-slate-200">
                                    @if($item['position_title'] ?? '')
                                    <p class="font-semibold text-slate-900 mb-1">{{ $item['position_title'] }}</p>
                                    @endif
                                    @if($item['position_description'] ?? '')
                                    <p class="text-xs text-slate-600">{{ $item['position_description'] }}</p>
                                    @endif
                                </div>
                            </div>
                            @endif
                            @endforeach
                        </div>
                    </div>
                    @endif
                </div>
                @endif

                @if($subsidiary && ($subsidiary->cta_title || $subsidiary->cta_description))
                <div class="animate-on-scroll fade-in">
                    <div class="bg-gradient-to-r from-[#0A3D45] to-[#0d4f5a] rounded-2xl px-6 py-7 lg:px-10 lg:py-8 text-white shadow-lg flex flex-col md:flex-row items-start md:items-center gap-4 md:gap-8">
                        <div class="flex-1">
                            @if($subsidiary->getTranslated('cta_title'))
                            <h2 class="text-xl lg:text-2xl font-bold mb-2">{{ $subsidiary->getTranslated('cta_title') }}</h2>
                            @endif
                            @if($subsidiary->getTranslated('cta_description'))
                            <p class="text-sm lg:text-base text-white/80">
                                {{ $subsidiary->getTranslated('cta_description') }}
                            </p>
                            @endif
                        </div>
                        <div class="flex flex-col sm:flex-row gap-3 sm:items-center">
                            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#D6B467] text-[#0A3D45] font-semibold text-sm hover:bg-[#e8c885] transition-colors shadow-md">
                                {{ $subsidiary ? ($subsidiary->getTranslated('cta_button_text') ?: __('common.nav.contact')) : __('common.nav.contact') }}
                            </a>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>
@endsection
