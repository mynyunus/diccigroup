<!-- Loading Screen - Homepage Only -->
<div id="loading-screen" class="fixed inset-0 z-[9999] bg-white bg-pattern relative overflow-hidden flex flex-col items-center justify-center transition-opacity duration-500">
    <!-- Islamic/Timur Tengah Background Effects -->
    <div class="decorative-shape shape-1" style="top: -150px; right: -150px; width: 300px; height: 300px;"></div>
    <div class="decorative-shape shape-2" style="bottom: -100px; left: -100px; width: 250px; height: 250px;"></div>
    <div class="grid-overlay"></div>
    
    <div class="text-center w-full relative z-10">
        <!-- Greeting Text with Animation -->
        <div class="mb-6 sm:mb-8 loading-greeting-container">
            <div class="relative inline-block">
                <!-- Base Greeting (Dark) -->
                <p id="loading-greeting-base" class="loading-greeting text-2xl sm:text-3xl md:text-4xl font-semibold text-slate-300 mb-2">
                    <span class="text-slate-300">{{ __('common.loading.greeting') }}</span>
                </p>
                
                <!-- Colored Greeting (Reveal Layer) -->
                <p id="loading-greeting-colored" class="loading-greeting absolute top-0 left-0 text-2xl sm:text-3xl md:text-4xl font-semibold text-slate-800 mb-2" style="clip-path: inset(0 100% 0 0);">
                    <span class="text-[#0A3D45]">{{ __('common.loading.greeting') }}</span>
                </p>
            </div>
        </div>
        
        <!-- Logo with Color Transition from Left to Right -->
        <div class="mb-8 loading-logo-container flex justify-center items-center">
            <div class="relative inline-block">
                <!-- Dark Logo (Base Layer) -->
                <img src="{{ asset('img/header_img/LogoDicci.png') }}" 
                     alt="Dicci Group Logo" 
                     id="loading-logo-white"
                     class="h-24 sm:h-32 md:h-40 object-contain loading-logo-dark">
                
                <!-- Colored Logo (Reveal Layer) -->
                <img src="{{ asset('img/header_img/LogoDicci.png') }}" 
                     alt="Dicci Group Logo" 
                     id="loading-logo-colored"
                     class="absolute top-0 left-0 h-24 sm:h-32 md:h-40 object-contain loading-logo-colored"
                     style="clip-path: inset(0 100% 0 0);">
            </div>
        </div>
        
        <!-- Progress Bar -->
        <div class="w-64 sm:w-80 md:w-96 mx-auto mb-4">
            <div class="w-full bg-slate-200/60 rounded-full h-2 overflow-hidden">
                <div id="loading-progress" 
                     class="h-2 rounded-full bg-[#D6B467] transition-all duration-300 ease-out" 
                     style="width: 0%"></div>
            </div>
        </div>
        
        <!-- Progress Percentage -->
        <p id="loading-percentage" class="text-slate-700 text-sm sm:text-base font-medium">
            0%
        </p>
    </div>
</div>

