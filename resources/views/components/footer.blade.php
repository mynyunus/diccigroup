<footer class="bg-[#0A3D45] text-white/80">
    <div class="container mx-auto px-4 lg:px-6 py-12 lg:py-16">
        <!-- Main Footer Content -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-12 mb-8">
            <!-- Company Info -->
            <div class="footer-section animate-on-scroll fade-in lg:col-span-1">
                <div class="mb-5">
                    <div class="footer-logo-container mb-3">
                        <img src="{{ asset('img/header_img/LogoDicci.png') }}" 
                             alt="Dicci Group Logo" 
                             class="footer-logo h-12 sm:h-14 object-contain transition-all duration-300">
                    </div>
                </div>
                <p class="text-white/70 text-sm leading-relaxed mb-3" style="opacity: 1 !important;">
                    {{ __('footer.company_description') }}
                </p>
                <div class="bg-white/5 rounded-lg p-3 mb-3" style="opacity: 1 !important;">
                    <p class="text-white/90 text-xs font-medium mb-1">Dicci Group Sdn Bhd</p>
                    <p class="text-white/70 text-xs">201901040762 (1350092-M)</p>
                </div>
                <div class="flex space-x-3">
                    <a href="https://www.facebook.com/diccihqofficial" target="_blank" rel="noopener noreferrer" class="footer-social-icon w-9 h-9 rounded-lg bg-white/5 flex items-center justify-center text-white/60 hover:text-[#D6B467] hover:bg-white/10 transition-all duration-300 hover:scale-110">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                    <a href="https://www.instagram.com/diccihq/" target="_blank" rel="noopener noreferrer" class="footer-social-icon w-9 h-9 rounded-lg bg-white/5 flex items-center justify-center text-white/60 hover:text-[#D6B467] hover:bg-white/10 transition-all duration-300 hover:scale-110">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                        </svg>
                    </a>
                    <a href="https://www.tiktok.com/@arabicgoldhq" target="_blank" rel="noopener noreferrer" class="footer-social-icon w-9 h-9 rounded-lg bg-white/5 flex items-center justify-center text-white/60 hover:text-[#D6B467] hover:bg-white/10 transition-all duration-300 hover:scale-110">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1z"/>
                        </svg>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div class="footer-section animate-on-scroll fade-in delay-100">
                <h4 class="text-white font-semibold text-base mb-5 relative pb-2">
                    {{ __('footer.quick_links') }}
                    <span class="absolute bottom-0 left-0 w-10 h-0.5 bg-[#D6B467]"></span>
                </h4>
                <ul class="space-y-2.5 footer-links">
                    <li class="footer-link-item"><a href="{{ route('home') }}" class="footer-link text-white/70 hover:text-[#D6B467] transition-all duration-300 hover:translate-x-1 inline-block text-sm">{{ __('common.nav.home') }}</a></li>
                    <li class="footer-link-item"><a href="{{ route('about') }}" class="footer-link text-white/70 hover:text-[#D6B467] transition-all duration-300 hover:translate-x-1 inline-block text-sm">{{ __('common.nav.about') }}</a></li>
                    <li class="footer-link-item"><a href="{{ route('services') }}" class="footer-link text-white/70 hover:text-[#D6B467] transition-all duration-300 hover:translate-x-1 inline-block text-sm">{{ __('common.nav.services') }}</a></li>
                    <li class="footer-link-item"><a href="{{ route('team') }}" class="footer-link text-white/70 hover:text-[#D6B467] transition-all duration-300 hover:translate-x-1 inline-block text-sm">{{ __('common.nav.team') }}</a></li>
                    <li class="footer-link-item"><a href="{{ route('career') }}" class="footer-link text-white/70 hover:text-[#D6B467] transition-all duration-300 hover:translate-x-1 inline-block text-sm">{{ __('common.nav.career') }}</a></li>
                    <li class="footer-link-item"><a href="{{ route('news.index') }}" class="footer-link text-white/70 hover:text-[#D6B467] transition-all duration-300 hover:translate-x-1 inline-block text-sm">{{ __('common.nav.news') }}</a></li>
                </ul>
            </div>

            <!-- Products -->
            <div class="footer-section animate-on-scroll fade-in delay-200">
                <h4 class="text-white font-semibold text-base mb-5 relative pb-2">
                    {{ __('footer.our_products') }}
                    <span class="absolute bottom-0 left-0 w-10 h-0.5 bg-[#D6B467]"></span>
                </h4>
                <ul class="space-y-2.5 footer-links">
                    <li class="footer-link-item"><a href="{{ route('services') }}" class="footer-link text-white/70 hover:text-[#D6B467] transition-all duration-300 hover:translate-x-1 inline-block text-sm">{{ __('footer.products.jus_arabic_gold') }}</a></li>
                    <li class="footer-link-item"><a href="{{ route('services') }}" class="footer-link text-white/70 hover:text-[#D6B467] transition-all duration-300 hover:translate-x-1 inline-block text-sm">{{ __('footer.products.arabic_gold_massage') }}</a></li>
                    <li class="footer-link-item"><a href="{{ route('services') }}" class="footer-link text-white/70 hover:text-[#D6B467] transition-all duration-300 hover:translate-x-1 inline-block text-sm">{{ __('footer.products.kurma_mariami') }}</a></li>
                    <li class="footer-link-item"><a href="{{ route('services') }}" class="footer-link text-white/70 hover:text-[#D6B467] transition-all duration-300 hover:translate-x-1 inline-block text-sm">{{ __('footer.products.other_products') }}</a></li>
                </ul>
            </div>

            <!-- Contact Info -->
            <div class="footer-section animate-on-scroll fade-in delay-300">
                <h4 class="text-white font-semibold text-base mb-5 relative pb-2">
                    {{ __('footer.contact_us') }}
                    <span class="absolute bottom-0 left-0 w-10 h-0.5 bg-[#D6B467]"></span>
                </h4>
                <ul class="space-y-3 footer-links">
                    <li class="flex items-start footer-link-item">
                        <svg class="w-5 h-5 mr-3 mt-0.5 flex-shrink-0 text-[#D6B467]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <span class="text-white/70 text-sm leading-relaxed">
                            No.15, Tingkat Atas, Jalan Keladan Indah 1/2,<br>
                            Taman Keladan Indah<br>
                            28000 Temerloh, Malaysia
                        </span>
                    </li>
                    <li class="flex items-center footer-link-item">
                        <svg class="w-5 h-5 mr-3 flex-shrink-0 text-[#D6B467]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <a href="tel:+60199004687" class="footer-link text-white/70 hover:text-[#D6B467] transition-all duration-300 hover:translate-x-1 inline-block text-sm">+60 19-900 4687</a>
                    </li>
                    <li class="flex items-center footer-link-item">
                        <svg class="w-5 h-5 mr-3 flex-shrink-0 text-[#D6B467]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <a href="mailto:diccigroup@gmail.com" class="footer-link text-white/70 hover:text-[#D6B467] transition-all duration-300 hover:translate-x-1 inline-block text-sm">diccigroup@gmail.com</a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Language Switcher & Copyright Section -->
        <div class="border-t border-white/10 pt-6 footer-copyright animate-on-scroll fade-in">
            <div class="flex flex-col items-center gap-4 mb-4">
                <div class="bg-white/5 rounded-lg px-4 py-2 backdrop-blur-sm border border-white/10">
                    <x-language-switcher :footer="true" />
                </div>
            </div>
            <div class="flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-white/60 text-sm text-center md:text-left">
                    &copy; {{ date('Y') }} Dicci Group Sdn Bhd. {{ __('footer.copyright') }}
                </p>
                <p class="text-white/50 text-xs text-center md:text-right">
                    {{ __('footer.developed_by') }} <a href="https://www.facebook.com/yunusnajahuddin" target="_blank" rel="noopener noreferrer" class="text-[#D6B467] hover:text-[#e8c885] transition-colors duration-300 font-medium">Yunus Najahuddin</a>
                </p>
            </div>
        </div>
    </div>
</footer>

