@php
    $currentLocale = app()->getLocale();
    $locales = [
        'ms' => [
            'name' => 'Bahasa Malaysia',
            'flag' => '🇲🇾',
            'code' => 'ms',
        ],
        'en' => [
            'name' => 'English',
            'flag' => '🇬🇧',
            'code' => 'en',
        ],
    ];
    $isFooter = isset($footer) && $footer;
@endphp

<div class="relative language-switcher" id="language-switcher-{{ uniqid() }}" style="position: relative; z-index: 9999; display: flex; align-items: center;">
    <button 
        type="button"
        class="language-switcher-btn flex items-center justify-center space-x-2 px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-[#D6B467] focus:ring-offset-2 {{ $isFooter ? 'text-white/90 hover:text-[#D6B467] hover:bg-white/10 w-full justify-center' : 'text-gray-700 hover:text-[#D6B467] hover:bg-[#0A3D45]/10' }}"
        style="align-items: center; justify-content: center;"
        aria-label="{{ __('common.language.switch') }}"
        aria-expanded="false"
        aria-haspopup="true">
        <span class="text-lg flex-shrink-0">{{ $locales[$currentLocale]['flag'] }}</span>
        <span class="{{ $isFooter ? '' : 'hidden sm:inline' }}" style="min-width: 1.75rem; text-align: center;">{{ strtoupper($currentLocale) }}</span>
        <svg class="language-switcher-arrow w-4 h-4 transition-transform duration-200 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
        </svg>
    </button>

    <!-- Dropdown Menu -->
    <div 
        class="language-switcher-dropdown hidden absolute right-0 lg:right-0 w-48 rounded-lg shadow-xl py-1 overflow-hidden {{ $isFooter ? 'bg-[#0A3D45] border border-white/10 mb-2' : 'bg-white border border-slate-200 mb-2 lg:mt-2 lg:mb-0' }}"
        style="z-index: 99999; {{ $isFooter ? 'bottom: 100%; top: auto;' : 'bottom: 100%; top: auto;' }}">
        @foreach($locales as $locale)
            <button
                type="button"
                onclick="switchLanguage('{{ $locale['code'] }}')"
                class="w-full flex items-center space-x-3 px-4 py-2.5 text-sm transition-colors duration-200 {{ $isFooter ? 'text-white/80 hover:bg-white/10 hover:text-[#D6B467]' : 'text-gray-700 hover:bg-[#0A3D45]/10 hover:text-[#0A3D45]' }} {{ $currentLocale === $locale['code'] ? ($isFooter ? 'bg-white/5 text-[#D6B467] font-medium' : 'bg-[#0A3D45]/5 text-[#0A3D45] font-medium') : '' }}"
                data-locale="{{ $locale['code'] }}">
                <span class="text-lg">{{ $locale['flag'] }}</span>
                <span>{{ $locale['name'] }}</span>
            </button>
        @endforeach
    </div>
</div>

@push('scripts')
<script>
(function() {
    function initLanguageSwitcher() {
        const switchers = document.querySelectorAll('.language-switcher');
        
        switchers.forEach(function(switcher) {
            const button = switcher.querySelector('.language-switcher-btn');
            const dropdown = switcher.querySelector('.language-switcher-dropdown');
            const arrow = switcher.querySelector('.language-switcher-arrow');
            
            if (!button || !dropdown) {
                return;
            }
            
            // Toggle dropdown
            button.addEventListener('click', function(e) {
                e.stopPropagation();
                e.preventDefault();
                
                const isHidden = dropdown.classList.contains('hidden');
                const isFooter = switcher.closest('footer') !== null;
                const isMobile = window.innerWidth < 1024; // Mobile and tablet
                
                if (isHidden) {
                    dropdown.classList.remove('hidden');
                    // Reset positioning
                    dropdown.style.top = '';
                    dropdown.style.bottom = '';
                    dropdown.style.marginTop = '';
                    dropdown.style.marginBottom = '';
                    
                    if (isFooter) {
                        // Footer: always show above button
                        dropdown.style.bottom = '100%';
                        dropdown.style.marginBottom = '0.5rem';
                        dropdown.style.top = 'auto';
                        if (arrow) arrow.style.transform = 'rotate(0deg)';
                    } else if (isMobile) {
                        // Header on mobile/tablet: show above button (like footer)
                        dropdown.style.bottom = '100%';
                        dropdown.style.marginBottom = '0.5rem';
                        dropdown.style.top = 'auto';
                        if (arrow) arrow.style.transform = 'rotate(0deg)';
                    } else {
                        // Header on desktop: show below button
                        dropdown.style.top = '100%';
                        dropdown.style.marginTop = '0.5rem';
                        dropdown.style.bottom = 'auto';
                        if (arrow) arrow.style.transform = 'rotate(180deg)';
                    }
                    button.setAttribute('aria-expanded', 'true');
                } else {
                    dropdown.classList.add('hidden');
                    if (arrow) arrow.style.transform = 'rotate(0deg)';
                    button.setAttribute('aria-expanded', 'false');
                }
            });
            
            // Close dropdown when clicking outside
            document.addEventListener('click', function(e) {
                if (switcher && !switcher.contains(e.target)) {
                    dropdown.classList.add('hidden');
                    if (arrow) arrow.style.transform = 'rotate(0deg)';
                    button.setAttribute('aria-expanded', 'false');
                }
            });
            
            // Update positioning on window resize
            let resizeTimeout;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimeout);
                resizeTimeout = setTimeout(function() {
                    if (!dropdown.classList.contains('hidden')) {
                        const isFooter = switcher.closest('footer') !== null;
                        const isMobile = window.innerWidth < 1024;
                        
                        // Reset positioning
                        dropdown.style.top = '';
                        dropdown.style.bottom = '';
                        dropdown.style.marginTop = '';
                        dropdown.style.marginBottom = '';
                        
                        if (isFooter) {
                            dropdown.style.bottom = '100%';
                            dropdown.style.marginBottom = '0.5rem';
                            dropdown.style.top = 'auto';
                            if (arrow) arrow.style.transform = 'rotate(0deg)';
                        } else if (isMobile) {
                            dropdown.style.bottom = '100%';
                            dropdown.style.marginBottom = '0.5rem';
                            dropdown.style.top = 'auto';
                            if (arrow) arrow.style.transform = 'rotate(0deg)';
                        } else {
                            dropdown.style.top = '100%';
                            dropdown.style.marginTop = '0.5rem';
                            dropdown.style.bottom = 'auto';
                            if (arrow) arrow.style.transform = 'rotate(180deg)';
                        }
                    }
                }, 100);
            });
        });
    }
    
    // Initialize
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initLanguageSwitcher);
    } else {
        initLanguageSwitcher();
    }
})();

function switchLanguage(locale) {
    const button = event.target.closest('button');
    if (!button) return;
    
    // Prevent multiple clicks
    if (button.disabled) return;
    
    // Show loading state on all language switchers
    const allSwitchers = document.querySelectorAll('.language-switcher');
    allSwitchers.forEach(switcher => {
        const btn = switcher.querySelector('.language-switcher-btn');
        const dropdown = switcher.querySelector('.language-switcher-dropdown');
        if (btn) {
            btn.disabled = true;
            btn.style.opacity = '0.6';
        }
        if (dropdown) {
            dropdown.classList.add('hidden');
        }
    });

    // Set cookie immediately for instant feedback
    // Note: Server response will set cookie properly with correct domain/secure settings
    // This is just for instant feedback - server cookie will override if different
    const maxAge = 365 * 24 * 60 * 60; // 1 year in seconds
    const isSecure = window.location.protocol === 'https:';
    
    let cookieString = `locale=${locale}; path=/; max-age=${maxAge}; SameSite=Lax`;
    if (isSecure) {
        cookieString += '; Secure';
    }
    // Don't set domain in JavaScript - let server handle it based on SESSION_DOMAIN config
    document.cookie = cookieString;

    // Send AJAX request
    fetch('{{ route("language.switch") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json',
        },
        body: JSON.stringify({ locale: locale }),
        credentials: 'same-origin'
    })
    .then(response => {
        if (!response.ok) {
            // Log response details for debugging
            console.error('Language switch failed:', response.status, response.statusText);
            return response.text().then(text => {
                console.error('Response body:', text);
                throw new Error(`Network response was not ok: ${response.status}`);
            });
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Small delay to ensure cookie is set, then reload
            setTimeout(() => {
                window.location.reload();
            }, 100);
        } else {
            console.error('Language switch failed:', data.message || 'Unknown error');
            throw new Error(data.message || 'Language switch failed');
        }
    })
    .catch(error => {
        console.error('Language switch error:', error);
        // Restore button states
        allSwitchers.forEach(switcher => {
            const btn = switcher.querySelector('.language-switcher-btn');
            if (btn) {
                btn.disabled = false;
                btn.style.opacity = '1';
            }
        });
        // Show user-friendly error message
        alert('Failed to switch language. Please try again or refresh the page.');
    });
}
</script>
@endpush

