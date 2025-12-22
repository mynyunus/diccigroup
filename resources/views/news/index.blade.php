@extends('layouts.app')

@section('title', __('pages.news.title'))
@section('description', __('pages.news.description'))

@section('content')
    <section class="bg-gradient-to-br from-[#0A3D45]/10 via-white to-slate-50 bg-pattern relative overflow-hidden">
        <!-- Decorative Shapes -->
        <div class="decorative-shape shape-1"></div>
        <div class="decorative-shape shape-2"></div>
        <div class="grid-overlay"></div>
        <div class="container mx-auto px-4 lg:px-6 py-20 relative z-10">
            <div class="max-w-3xl mb-14">
                <p class="text-sm font-semibold text-[#D6B467] mb-4 uppercase tracking-wide">
                    {{ __('pages.news.subtitle') }}
                </p>
                <h1 class="text-4xl lg:text-5xl font-bold text-slate-900 mb-6 leading-tight relative pb-4 inline-block">
                    {{ __('pages.news.main_title') }}
                    <span class="absolute bottom-0 left-0 w-20 h-1 bg-[#D6B467] rounded-full"></span>
                </h1>
                <p class="text-slate-600 text-base lg:text-lg leading-relaxed">
                    {{ __('pages.news.main_description') }}
                </p>
            </div>

            @if ($news->isEmpty())
                <div class="bg-gradient-to-br from-slate-50 to-white border-2 border-slate-200 rounded-2xl p-12 text-center">
                    <div class="max-w-md mx-auto">
                        <div class="h-20 w-20 rounded-full bg-[#0A3D45]/10 text-[#D6B467] flex items-center justify-center mx-auto mb-4">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-semibold text-slate-900 mb-2">{{ __('pages.news.no_news_title') }}</h3>
                        <p class="text-slate-600">{{ __('pages.news.no_news_description') }}</p>
                    </div>
                </div>
            @else
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
                    @foreach ($news as $index => $item)
                        <article class="bg-white border-2 border-slate-200 rounded-2xl overflow-hidden flex flex-col hover:shadow-xl hover:border-[#D6B467]/30 transition-all duration-300 card-animate hover-lift group">
                            @if (!empty($item->image))
                                <div class="h-48 bg-cover bg-center overflow-hidden relative"
                                     style="background-image: url('{{ $item->image }}');">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
                                </div>
                            @endif
                            <div class="p-6 lg:p-7 flex flex-col flex-1">
                                <div class="flex items-center mb-3">
                                    <svg class="w-4 h-4 text-[#D6B467] mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="text-xs font-medium text-slate-500">
                                        {{ optional($item->published_at ?? $item->created_at)->format('d M Y') }}
                                    </p>
                                </div>
                                <h2 class="font-bold text-xl text-slate-900 mb-3 group-hover:text-[#0A3D45] transition-colors">
                                    <a href="{{ route('news.show', $item->slug) }}" class="hover:text-[#D6B467] transition-colors">
                                        {{ $item->getTranslated('title') }}
                                    </a>
                                </h2>
                                <p class="text-sm text-slate-600 mb-5 flex-1 leading-relaxed">
                                    {{ $item->getTranslated('excerpt') }}
                                </p>
                                <a href="{{ route('news.show', $item->slug) }}"
                                   class="inline-flex items-center text-sm font-semibold text-[#D6B467] hover:text-[#0A3D45] group/link transition-colors">
                                    {{ __('pages.news.read_more') }}
                                    <svg class="ml-2 h-4 w-4 transform group-hover/link:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M9 5l7 7-7 7" />
                                    </svg>
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
                
                <!-- Pagination -->
                @if ($news->hasPages())
                    <div class="mt-12 flex justify-center">
                        {{ $news->links() }}
                    </div>
                @endif
            @endif
        </div>
    </section>
@endsection


