@php
    $popOut = \App\Models\PopOut::getActive();
@endphp

@if($popOut)
<div id="pop-out-overlay" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-[99998] hidden transition-opacity duration-300">
</div>

<div id="pop-out-modal" class="fixed inset-0 z-[99999] flex items-center justify-center p-4 sm:p-6 hidden pointer-events-none">
    <div class="pop-out-container bg-white rounded-xl sm:rounded-2xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-hidden transform transition-all duration-300 scale-95 opacity-0 pointer-events-auto flex flex-col">
        <!-- Close Button -->
        <button id="pop-out-close" 
                class="absolute top-3 right-3 sm:top-4 sm:right-4 z-10 w-9 h-9 sm:w-10 sm:h-10 flex items-center justify-center rounded-full bg-white/90 hover:bg-[#0A3D45] text-gray-700 hover:text-white transition-all duration-200 shadow-lg hover:shadow-xl hover:scale-110"
                aria-label="Close">
            <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <div class="flex flex-col lg:flex-row flex-1 overflow-y-auto">
            <!-- Image Section -->
            @if($popOut->image)
            <div class="relative w-full lg:w-1/2 h-56 sm:h-64 lg:h-auto overflow-hidden bg-gradient-to-br from-[#0A3D45]/10 to-slate-50 flex-shrink-0">
                <img src="{{ str_starts_with($popOut->image, 'storage/') || str_starts_with($popOut->image, 'img/') ? asset($popOut->image) : asset('storage/' . $popOut->image) }}" 
                     alt="{{ $popOut->getTranslated('title') }}"
                     class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent"></div>
            </div>
            @endif

            <!-- Content Section -->
            <div class="flex-1 p-5 sm:p-6 lg:p-8 flex flex-col justify-center min-h-0">
                <div class="mb-4">
                    <p class="text-xs sm:text-sm font-semibold text-[#D6B467] mb-2 uppercase tracking-wide">
                        {{ __('pages.team.subtitle') }}
                    </p>
                    <h2 class="text-xl sm:text-2xl lg:text-3xl font-bold text-slate-900 mb-3 sm:mb-4 leading-tight">
                        {{ $popOut->getTranslated('title') }}
                    </h2>
                </div>

                <div class="mb-5 sm:mb-6 text-sm sm:text-base text-slate-600 leading-relaxed prose prose-sm sm:prose-base max-w-none">
                    {!! $popOut->getTranslated('content') !!}
                </div>

                <div class="mt-auto pt-4">
                    <a href="{{ $popOut->cta_url }}" 
                       class="inline-flex items-center justify-center w-full sm:w-auto px-5 sm:px-6 py-2.5 sm:py-3 rounded-xl bg-gradient-to-r from-[#0A3D45] to-[#0d4f5a] text-white text-sm sm:text-base font-semibold hover:from-[#072a30] hover:to-[#0A3D45] shadow-lg hover:shadow-xl hover:scale-105 transition-all duration-300 transform">
                        {{ $popOut->getTranslated('button_text') }}
                        <svg class="ml-2 h-4 w-4 sm:h-5 sm:w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endif

