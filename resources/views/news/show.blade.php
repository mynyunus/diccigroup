@extends('layouts.app')

@section('title', $news ? $news->getTranslated('title') : __('pages.news.title'))
@section('description', $news ? $news->getTranslated('excerpt') : __('pages.news.description'))

@section('content')
    <section class="bg-gradient-to-br from-[#0A3D45]/10 via-white to-slate-50 bg-pattern relative overflow-hidden">
        <!-- Decorative Shapes -->
        <div class="decorative-shape shape-1"></div>
        <div class="decorative-shape shape-2"></div>
        <div class="grid-overlay"></div>
        <div class="container mx-auto px-4 lg:px-6 py-20 relative z-10">
            <div class="max-w-4xl mx-auto">
                <!-- Breadcrumb -->
                <nav class="mb-8 animate-on-scroll fade-in">
                    <ol class="flex flex-wrap items-center gap-x-1 gap-y-1 text-xs sm:text-sm">
                        <li><a href="{{ route('home') }}" class="text-slate-500 hover:text-[#D6B467] transition-colors">{{ __('common.nav.home') }}</a></li>
                        <li class="text-slate-400">/</li>
                        <li><a href="{{ route('news.index') }}" class="text-slate-500 hover:text-[#D6B467] transition-colors">{{ __('pages.news.title') }}</a></li>
                        <li class="text-slate-400">/</li>
                        <li class="text-slate-700 font-medium truncate max-w-xs">{{ $news ? $news->getTranslated('title') : __('pages.news.title') }}</li>
                    </ol>
                </nav>

                <!-- Header -->
                <header class="mb-8 md:mb-10 animate-on-scroll fade-in md:bg-white md:rounded-2xl md:shadow-lg md:border md:border-white/70 md:px-8 md:py-6">
                    <p class="text-sm font-semibold text-[#D6B467] mb-4 uppercase tracking-wide">
                        {{ __('pages.news.subtitle') }}
                    </p>
                    <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-slate-900 mb-6 leading-tight relative pb-4 inline-block">
                        {{ $news ? $news->getTranslated('title') : __('pages.news.title') }}
                        <span class="absolute bottom-0 left-0 w-20 h-1 bg-[#D6B467] rounded-full"></span>
                    </h1>
                    @if (!empty($news->published_at ?? $news->created_at))
                        <div class="flex items-center text-slate-500">
                            <svg class="w-5 h-5 mr-2 text-[#D6B467]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <p class="text-base font-medium">
                                {{ optional($news->published_at ?? $news->created_at)->translatedFormat('d F Y') }}
                            </p>
                        </div>
                    @endif
                </header>

                <!-- Featured Image -->
                @if (!empty($news->image))
                    <div class="mb-10 rounded-2xl overflow-hidden border-2 border-slate-200 shadow-lg animate-on-scroll fade-in">
                        <img src="{{ $news->image }}" 
                             alt="{{ $news ? $news->getTranslated('title') : __('pages.news.title') }}" 
                             class="w-full h-auto max-h-80 sm:h-80 lg:h-96 object-cover hover:scale-105 transition-transform duration-500">
                    </div>
                @endif

                <!-- Content -->
                <div class="prose prose-base sm:prose-lg max-w-none text-slate-700 mb-10 animate-on-scroll fade-in">
                    @if (!empty($news->content))
                        <div class="prose-headings:text-slate-900 prose-headings:font-bold prose-p:leading-relaxed prose-p:mb-4 prose-a:text-[#D6B467] prose-a:no-underline hover:prose-a:underline prose-strong:text-slate-900 prose-ul:text-slate-700 prose-li:text-slate-700">
                            {!! $news->getTranslated('content') !!}
                        </div>
                    @endif
                </div>

                <!-- Back Button -->
                <div class="border-t border-slate-200 pt-8 animate-on-scroll fade-in">
                    <a href="{{ route('news.index') }}"
                       class="inline-flex items-center px-6 py-3 rounded-xl bg-[#0A3D45] text-white font-semibold hover:bg-[#072a30] hover:shadow-lg transition-all duration-300 transform hover:scale-105 group">
                        <svg class="mr-2 h-5 w-5 transform group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 19l-7-7 7-7" />
                        </svg>
                        {{ __('pages.news.back_to_news') }}
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection


