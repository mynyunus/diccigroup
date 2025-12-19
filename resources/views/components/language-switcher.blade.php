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
    
    // Check CSRF token - try multiple methods
    let csrfToken = null;
    
    // Method 1: Check meta tag
    const csrfTokenMeta = document.querySelector('meta[name="csrf-token"]');
    if (csrfTokenMeta) {
        csrfToken = csrfTokenMeta.getAttribute('content');
    }
    
    // Method 2: Check if token is in window (if set by Laravel)
    if (!csrfToken && window.Laravel && window.Laravel.csrfToken) {
        csrfToken = window.Laravel.csrfToken;
    }
    
    // Method 3: Try to get from cookie (Laravel stores it as XSRF-TOKEN)
    if (!csrfToken) {
        const cookies = document.cookie.split(';');
        for (let i = 0; i < cookies.length; i++) {
            const cookie = cookies[i].trim();
            if (cookie.startsWith('XSRF-TOKEN=')) {
                csrfToken = decodeURIComponent(cookie.substring('XSRF-TOKEN='.length));
                break;
            }
        }
    }
    
    // If still no token, try to get from form if exists
    if (!csrfToken) {
        const csrfInput = document.querySelector('input[name="_token"]');
        if (csrfInput) {
            csrfToken = csrfInput.value;
        }
    }
    
    // Final check - if still no token, show error but don't block (route is excluded from CSRF)
    if (!csrfToken) {
        console.warn('CSRF token not found, but continuing as route is excluded from CSRF verification');
        // Continue anyway since route is excluded from CSRF
        csrfToken = '';
    }
    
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

    // Get route URL
    const routeUrl = '{{ route("language.switch") }}';
    if (!routeUrl || routeUrl.trim() === '' || routeUrl.includes('language.switch')) {
        console.error('Language switch route not found:', routeUrl);
        alert('Language switch route not configured. Please refresh the page.');
        // Restore button states
        allSwitchers.forEach(switcher => {
            const btn = switcher.querySelector('.language-switcher-btn');
            if (btn) {
                btn.disabled = false;
                btn.style.opacity = '1';
            }
        });
        return;
    }

    // Send AJAX request
    // Note: Route is excluded from CSRF verification, so token is optional
    const headers = {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
    };
    
    // Add CSRF token if available (optional since route is excluded)
    if (csrfToken) {
        headers['X-CSRF-TOKEN'] = csrfToken;
        headers['X-XSRF-TOKEN'] = csrfToken;
    }
    
    fetch(routeUrl, {
        method: 'POST',
        headers: headers,
        body: JSON.stringify({ locale: locale }),
        credentials: 'include'
    })
    .then(response => {
        console.log('Language switch response status:', response.status);
        
        if (!response.ok) {
            // Log response details for debugging
            console.error('Language switch failed:', response.status, response.statusText);
            return response.text().then(text => {
                console.error('Response body:', text);
                let errorMessage = `Network error (${response.status})`;
                
                // Try to parse as JSON for better error message
                try {
                    const errorData = JSON.parse(text);
                    if (errorData.message) {
                        errorMessage = errorData.message;
                    }
                } catch (e) {
                    // Not JSON, use text as is
                    if (text && text.length < 200) {
                        errorMessage = text;
                    }
                }
                
                throw new Error(errorMessage);
            });
        }
        return response.json();
    })
    .then(data => {
        console.log('Language switch response data:', data);
        
        if (data && data.success) {
            // Small delay to ensure cookie is set, then reload
            setTimeout(() => {
                window.location.reload();
            }, 100);
        } else {
            const errorMsg = (data && data.message) ? data.message : 'Language switch failed';
            console.error('Language switch failed:', errorMsg);
            throw new Error(errorMsg);
        }
    })
    .catch(error => {
        console.error('Language switch error:', error);
        console.error('Error details:', {
            message: error.message,
            stack: error.stack,
            routeUrl: routeUrl,
            locale: locale,
            csrfToken: csrfToken ? 'present' : 'missing'
        });
        
        // Restore button states
        allSwitchers.forEach(switcher => {
            const btn = switcher.querySelector('.language-switcher-btn');
            if (btn) {
                btn.disabled = false;
                btn.style.opacity = '1';
            }
        });
        
        // Show user-friendly error message with more details
        let userMessage = 'Failed to switch language. ';
        if (error.message) {
            userMessage += error.message;
        } else {
            userMessage += 'Please try again or refresh the page.';
        }
        alert(userMessage);
    });
}
</script>
@endpush

