<header class="sticky top-0 z-50 transition-all duration-300 header-sticky">
    <nav class="container mx-auto px-4 lg:px-6">
        <div class="flex items-center justify-between h-20 transition-all duration-300 header-content">
            <!-- Logo -->
            <div class="flex-shrink-0 header-logo transition-all duration-300">
                <a href="{{ route('home') }}" class="flex items-center group">
                    <img src="{{ asset('img/header_img/LogoDicci.png') }}" 
                         alt="Dicci Group Logo" 
                         class="h-12 sm:h-14 md:h-16 object-contain group-hover:opacity-90 transition-opacity duration-300">
                </a>
            </div>

            <!-- Desktop Navigation -->
            <div class="hidden lg:flex items-center space-x-1 nav-items header-nav-content header-nav-wrapper" style="align-items: center;">
                <a href="{{ route('home') }}" 
                   class="nav-item px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-[#D6B467] hover:bg-[#0A3D45]/10 transition-all duration-200 relative {{ request()->routeIs('home') ? 'text-[#D6B467] bg-[#0A3D45]/10 active-nav' : '' }}">
                    <span class="relative z-10">{{ __('common.nav.home') }}</span>
                    <span class="nav-underline"></span>
                </a>
                <a href="{{ route('about') }}" 
                   class="nav-item px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-[#D6B467] hover:bg-[#0A3D45]/10 transition-all duration-200 relative {{ request()->routeIs('about') ? 'text-[#D6B467] bg-[#0A3D45]/10 active-nav' : '' }}">
                    <span class="relative z-10">{{ __('common.nav.about') }}</span>
                    <span class="nav-underline"></span>
                </a>
                <a href="{{ route('services') }}" 
                   class="nav-item px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-[#D6B467] hover:bg-[#0A3D45]/10 transition-all duration-200 relative {{ request()->routeIs('services') ? 'text-[#D6B467] bg-[#0A3D45]/10 active-nav' : '' }}">
                    <span class="relative z-10">{{ __('common.nav.services') }}</span>
                    <span class="nav-underline"></span>
                </a>
                <a href="{{ route('team') }}" 
                   class="nav-item px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-[#D6B467] hover:bg-[#0A3D45]/10 transition-all duration-200 relative {{ request()->routeIs('team') ? 'text-[#D6B467] bg-[#0A3D45]/10 active-nav' : '' }}">
                    <span class="relative z-10">{{ __('common.nav.team') }}</span>
                    <span class="nav-underline"></span>
                </a>
                <a href="{{ route('career') }}" 
                   class="nav-item px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-[#D6B467] hover:bg-[#0A3D45]/10 transition-all duration-200 relative {{ request()->routeIs('career') ? 'text-[#D6B467] bg-[#0A3D45]/10 active-nav' : '' }}">
                    <span class="relative z-10">{{ __('common.nav.career') }}</span>
                    <span class="nav-underline"></span>
                </a>
                <a href="{{ route('news.index') }}" 
                   class="nav-item px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-[#D6B467] hover:bg-[#0A3D45]/10 transition-all duration-200 relative {{ request()->routeIs('news.*') ? 'text-[#D6B467] bg-[#0A3D45]/10 active-nav' : '' }}">
                    <span class="relative z-10">{{ __('common.nav.news') }}</span>
                    <span class="nav-underline"></span>
                </a>
                <div class="ml-3 flex items-center" style="align-items: center; height: 2.5rem;">
                    <div class="h-6 w-px bg-slate-300 mr-3" style="align-self: center;"></div>
                    <x-language-switcher />
                </div>
                <a href="{{ route('contact') }}" 
                   class="nav-item ml-3 px-6 py-2 rounded-lg bg-gradient-to-r from-[#0A3D45] to-[#0d4f5a] text-white font-medium hover:from-[#072a30] hover:to-[#0A3D45] shadow-sm hover:shadow-md hover:scale-105 transition-all duration-200 header-cta">
                    {{ __('common.nav.contact') }}
                </a>
            </div>

            <!-- Mobile Menu Button -->
            <button id="mobile-menu-button" 
                    class="lg:hidden p-2 rounded-lg text-gray-700 hover:bg-gray-100 transition-colors duration-200"
                    aria-label="Toggle menu">
                <svg id="menu-icon" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg id="close-icon" class="h-6 w-6 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </nav>

    <!-- Mobile Navigation Dropdown -->
    <div id="mobile-menu" class="hidden lg:hidden pb-4 border-t border-slate-100 mt-2 mobile-menu-dropdown">
        <div class="flex flex-col space-y-1 pt-4 mobile-menu-items">
            <a href="{{ route('home') }}" 
               class="mobile-menu-item px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-[#D6B467] hover:bg-[#0A3D45]/10 transition-all duration-200 {{ request()->routeIs('home') ? 'text-[#D6B467] bg-[#0A3D45]/10' : '' }}">
                {{ __('common.nav.home') }}
            </a>
            <a href="{{ route('about') }}" 
               class="mobile-menu-item px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-[#D6B467] hover:bg-[#0A3D45]/10 transition-all duration-200 {{ request()->routeIs('about') ? 'text-[#D6B467] bg-[#0A3D45]/10' : '' }}">
                {{ __('common.nav.about') }}
            </a>
            <a href="{{ route('services') }}" 
               class="mobile-menu-item px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-[#D6B467] hover:bg-[#0A3D45]/10 transition-all duration-200 {{ request()->routeIs('services') ? 'text-[#D6B467] bg-[#0A3D45]/10' : '' }}">
                {{ __('common.nav.services') }}
            </a>
            <a href="{{ route('team') }}" 
               class="mobile-menu-item px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-[#D6B467] hover:bg-[#0A3D45]/10 transition-all duration-200 {{ request()->routeIs('team') ? 'text-[#D6B467] bg-[#0A3D45]/10' : '' }}">
                {{ __('common.nav.team') }}
            </a>
            <a href="{{ route('career') }}" 
               class="mobile-menu-item px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-[#D6B467] hover:bg-[#0A3D45]/10 transition-all duration-200 {{ request()->routeIs('career') ? 'text-[#D6B467] bg-[#0A3D45]/10' : '' }}">
                {{ __('common.nav.career') }}
            </a>
            <a href="{{ route('news.index') }}" 
               class="mobile-menu-item px-4 py-2 rounded-lg text-sm font-medium text-gray-700 hover:text-[#D6B467] hover:bg-[#0A3D45]/10 transition-all duration-200 {{ request()->routeIs('news.*') ? 'text-[#D6B467] bg-[#0A3D45]/10' : '' }}">
                {{ __('common.nav.news') }}
            </a>
            <div class="px-4 py-2 border-t border-slate-200 mt-2">
                <x-language-switcher />
            </div>
            <a href="{{ route('contact') }}" 
               class="mobile-menu-item mx-4 mt-2 px-6 py-2.5 rounded-lg bg-gradient-to-r from-[#0A3D45] to-[#0d4f5a] text-white text-sm font-medium hover:from-[#072a30] hover:to-[#0A3D45] hover:scale-105 transition-all duration-200 text-center">
                {{ __('common.nav.contact') }}
            </a>
        </div>
    </div>
</header>

<script>
    (function() {
        const menuButton = document.getElementById('mobile-menu-button');
        const menu = document.getElementById('mobile-menu');
        const menuIcon = document.getElementById('menu-icon');
        const closeIcon = document.getElementById('close-icon');
        const menuItems = document.querySelectorAll('.mobile-menu-item');
        
        function openMenu() {
            menu.classList.remove('hidden');
            menuIcon.classList.add('hidden');
            closeIcon.classList.remove('hidden');
            
            // Animate menu items with stagger
            menuItems.forEach((item, index) => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(-10px)';
                setTimeout(() => {
                    item.style.transition = 'opacity 0.3s ease-out, transform 0.3s ease-out';
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, index * 50);
            });
        }
        
        function closeMenu() {
            menuIcon.classList.remove('hidden');
            closeIcon.classList.add('hidden');
            
            // Fade out menu items
            menuItems.forEach((item) => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(-10px)';
            });
            
            setTimeout(() => {
                menu.classList.add('hidden');
            }, 200);
        }
        
        menuButton.addEventListener('click', function() {
            if (menu.classList.contains('hidden')) {
                openMenu();
            } else {
                closeMenu();
            }
        });
        
        // Animate desktop nav items on load
        document.addEventListener('DOMContentLoaded', function() {
            const navItems = document.querySelectorAll('.nav-item');
            navItems.forEach((item, index) => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(-5px)';
                setTimeout(() => {
                    item.style.transition = 'opacity 0.4s ease-out, transform 0.4s ease-out';
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }, 100 + (index * 50));
            });
        });
    })();
</script>
