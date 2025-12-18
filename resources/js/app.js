import './bootstrap';

// Loading Screen - Homepage Only
(function() {
    // Cookie helper functions
    function getCookie(name) {
        const value = `; ${document.cookie}`;
        const parts = value.split(`; ${name}=`);
        if (parts.length === 2) return parts.pop().split(';').shift();
        return null;
    }
    
    function setCookie(name, value, minutes) {
        const date = new Date();
        date.setTime(date.getTime() + (minutes * 60 * 1000));
        const expires = `expires=${date.toUTCString()}`;
        document.cookie = `${name}=${value}; ${expires}; path=/; SameSite=Lax`;
    }
    
    // Check if loading screen should be shown (cookie check)
    const loadingScreenCookie = getCookie('loading_screen_shown');
    const shouldShowLoading = !loadingScreenCookie; // Show if cookie doesn't exist
    
    // Check if current page is homepage
    const isHomepage = window.location.pathname === '/' || window.location.pathname === '/home';
    
    const loadingScreen = document.getElementById('loading-screen');
    const loadingProgress = document.getElementById('loading-progress');
    const loadingPercentage = document.getElementById('loading-percentage');
    const loadingLogoWhite = document.getElementById('loading-logo-white');
    const loadingLogoColored = document.getElementById('loading-logo-colored');
    const loadingGreetingColored = document.getElementById('loading-greeting-colored');
    
    // Only show loading screen on homepage
    if (!isHomepage) {
        if (loadingScreen) {
            loadingScreen.style.display = 'none';
            document.body.style.overflow = '';
        }
        // Ensure content is visible on non-homepage
        const main = document.querySelector('main');
        const header = document.querySelector('header');
        const footer = document.querySelector('footer');
        
        if (main) {
            main.classList.remove('homepage-content-hidden');
            main.classList.add('homepage-content-visible');
        }
        if (header) {
            header.classList.remove('homepage-content-hidden');
            header.classList.add('homepage-content-visible');
        }
        if (footer) {
            footer.classList.remove('homepage-content-hidden');
            footer.classList.add('homepage-content-visible');
        }
        return;
    }
    
    // Skip loading screen if cookie exists (within 5 minutes)
    if (!shouldShowLoading) {
        if (loadingScreen) {
            loadingScreen.style.display = 'none';
            document.body.style.overflow = '';
        }
        // Ensure content is visible immediately
        const main = document.querySelector('main');
        const header = document.querySelector('header');
        const footer = document.querySelector('footer');
        
        if (main) {
            main.classList.remove('homepage-content-hidden');
            main.classList.add('homepage-content-visible');
        }
        if (header) {
            header.classList.remove('homepage-content-hidden');
            header.classList.add('homepage-content-visible');
        }
        if (footer) {
            footer.classList.remove('homepage-content-hidden');
            footer.classList.add('homepage-content-visible');
        }
        // Mark loading screen as complete
        window.loadingScreenComplete = true;
        // Check and show pop out (if not shown via loading screen)
        showPopOut();
        return;
    }
    
    // Pop Out Handler
    function showPopOut() {
        const popOutModal = document.getElementById('pop-out-modal');
        const popOutOverlay = document.getElementById('pop-out-overlay');
        const popOutClose = document.getElementById('pop-out-close');
        const popOutContainer = document.querySelector('.pop-out-container');
        
        if (!popOutModal || !popOutOverlay) {
            // No pop out, proceed with animations
            window.loadingScreenComplete = true;
            window.dispatchEvent(new CustomEvent('loadingScreenComplete'));
            return;
        }
        
        // Check cookie for pop out
        const popOutCookie = getCookie('pop_out_shown');
        const shouldShowPopOut = !popOutCookie; // Show if cookie doesn't exist
        
        if (!shouldShowPopOut) {
            // Pop out already shown, proceed with animations
            window.loadingScreenComplete = true;
            window.dispatchEvent(new CustomEvent('loadingScreenComplete'));
            return;
        }
        
        // Show pop out
        popOutOverlay.classList.remove('hidden');
        popOutModal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        
        // Animate pop out in
        setTimeout(() => {
            popOutOverlay.style.opacity = '1';
            if (popOutContainer) {
                popOutContainer.style.transform = 'scale(1)';
                popOutContainer.style.opacity = '1';
            }
        }, 50);
        
        // Close button handler
        function closePopOut() {
            popOutOverlay.style.opacity = '0';
            if (popOutContainer) {
                popOutContainer.style.transform = 'scale(0.95)';
                popOutContainer.style.opacity = '0';
            }
            
            setTimeout(() => {
                popOutOverlay.classList.add('hidden');
                popOutModal.classList.add('hidden');
                document.body.style.overflow = '';
                // Set cookie for 5 minutes
                setCookie('pop_out_shown', 'true', 5);
                // Now allow homepage animations to start
                window.loadingScreenComplete = true;
                window.dispatchEvent(new CustomEvent('loadingScreenComplete'));
            }, 300);
        }
        
        if (popOutClose) {
            popOutClose.addEventListener('click', closePopOut);
        }
        
        // Close on overlay click
        popOutOverlay.addEventListener('click', function(e) {
            if (e.target === popOutOverlay) {
                closePopOut();
            }
        });
        
        // Close on Escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && !popOutModal.classList.contains('hidden')) {
                closePopOut();
            }
        });
    }
    
    // Show loading screen for homepage
    if (loadingScreen && loadingProgress && loadingPercentage && loadingLogoWhite && loadingLogoColored && loadingGreetingColored) {
        // Hide homepage content initially
        const main = document.querySelector('main');
        const header = document.querySelector('header');
        const footer = document.querySelector('footer');
        
        if (main) {
            main.classList.add('homepage-content-hidden');
        }
        if (header) {
            header.classList.add('homepage-content-hidden');
        }
        if (footer) {
            footer.classList.add('homepage-content-hidden');
        }
        
        // Prevent body scroll during loading
        document.body.style.overflow = 'hidden';
        
        // Reset logo colored layer to hidden
        loadingLogoColored.style.clipPath = 'inset(0 100% 0 0)';
        
        // Reset greeting colored layer to hidden
        loadingGreetingColored.style.clipPath = 'inset(0 100% 0 0)';
        
        // Reset progress
        loadingProgress.style.width = '0%';
        loadingPercentage.textContent = '0%';
        loadingScreen.style.opacity = '1';
        loadingScreen.style.display = 'flex';
        loadingScreen.style.position = 'fixed';
        loadingScreen.style.top = '0';
        loadingScreen.style.left = '0';
        loadingScreen.style.width = '100vw';
        loadingScreen.style.height = '100vh';
        loadingScreen.style.zIndex = '99999';
        
        let progress = 0;
        const duration = 2500; // 2.5 seconds total
        const startTime = Date.now();
        
        // Simulate loading progress
        function updateProgress() {
            const elapsed = Date.now() - startTime;
            const progressPercent = Math.min((elapsed / duration) * 100, 100);
            
            // Update progress bar
            progress = Math.floor(progressPercent);
            loadingProgress.style.width = progress + '%';
            loadingPercentage.textContent = progress + '%';
            
            // Update logo color transition from left to right (sync with progress bar)
            // Reveal colored logo from left to right using clip-path
            const revealPercent = 100 - progress; // From 100% (hidden) to 0% (fully visible)
            loadingLogoColored.style.clipPath = `inset(0 ${revealPercent}% 0 0)`;
            
            // Update greeting text reveal from left to right (sync with progress bar)
            loadingGreetingColored.style.clipPath = `inset(0 ${revealPercent}% 0 0)`;
            
            // Continue animation until 100%
            if (progress < 100) {
                requestAnimationFrame(updateProgress);
            } else {
                // Ensure logo and greeting are fully colored at 100%
                loadingLogoColored.style.clipPath = 'inset(0 0% 0 0)';
                loadingGreetingColored.style.clipPath = 'inset(0 0% 0 0)';
                
                // Fade out loading screen and fade in homepage content
                setTimeout(() => {
                    loadingScreen.style.opacity = '0';
                    
                    // Start homepage content fade-in animation
                    const main = document.querySelector('main');
                    const header = document.querySelector('header');
                    const footer = document.querySelector('footer');
                    
                    if (main) {
                        main.classList.remove('homepage-content-hidden');
                        main.classList.add('homepage-content-visible');
                    }
                    if (header) {
                        header.classList.remove('homepage-content-hidden');
                        header.classList.add('homepage-content-visible');
                    }
                    if (footer) {
                        footer.classList.remove('homepage-content-hidden');
                        footer.classList.add('homepage-content-visible');
                    }
                    
                    setTimeout(() => {
                        loadingScreen.style.display = 'none';
                        // Restore body scroll
                        document.body.style.overflow = '';
                        // Set cookie for 5 minutes to prevent showing loading screen again
                        setCookie('loading_screen_shown', 'true', 5);
                        // Check and show pop out after loading screen
                        showPopOut();
                    }, 500);
                }, 300);
            }
        }
        
        // Start progress animation
        requestAnimationFrame(updateProgress);
    }
})();

// Scroll Animation Observer
document.addEventListener('DOMContentLoaded', function() {
    // Check if loading screen is active (homepage only)
    const isHomepage = window.location.pathname === '/' || window.location.pathname === '/home';
    const shouldWaitForLoading = isHomepage && !window.loadingScreenComplete;
    
    // Function to initialize animations
    function initializeAnimations() {
        // Intersection Observer for scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated');
                    // Add fade-in-up effect
                    if (entry.target.classList.contains('animate-on-scroll')) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                }
            });
        }, observerOptions);

        // Observe all elements with animate-on-scroll class
        document.querySelectorAll('.animate-on-scroll').forEach(el => {
            observer.observe(el);
        });

        // Stagger animation for cards
        const cardObserver = new IntersectionObserver(function(entries) {
            entries.forEach((entry, index) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.classList.add('fade-in-up');
                        entry.target.style.opacity = '1';
                    }, index * 100);
                }
            });
        }, observerOptions);

        // Observe cards in grid layouts
        document.querySelectorAll('.card-animate').forEach(el => {
            cardObserver.observe(el);
        });

    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const href = this.getAttribute('href');
            if (href !== '#' && href.length > 1) {
                e.preventDefault();
                const target = document.querySelector(href);
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });
    });

    // Header scroll effect - Compressed sticky header (Desktop Only)
    let lastScroll = 0;
    const header = document.querySelector('header');
    
    if (header) {
        const isDesktop = () => window.innerWidth >= 1024;
        
        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll > 100 && isDesktop()) {
                header.classList.add('scrolled');
                header.classList.add('header-compressed');
            } else {
                header.classList.remove('scrolled');
                header.classList.remove('header-compressed');
            }
            
            lastScroll = currentScroll;
        });
        
        // Handle window resize - remove compressed state if resized to mobile/tablet
        window.addEventListener('resize', () => {
            if (!isDesktop()) {
                header.classList.remove('scrolled');
                header.classList.remove('header-compressed');
            }
        });
    }

    // Parallax effect for hero sections (subtle)
    const heroElements = document.querySelectorAll('.hero-parallax');
    if (heroElements.length > 0) {
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            heroElements.forEach(element => {
                const rate = scrolled * 0.3;
                element.style.transform = `translateY(${rate}px)`;
            });
        });
    }

    // Hologram Effect - Interactive Mouse Movement (Homepage Hero Only)
    const heroHologramSection = document.querySelector('.hero-hologram-section');
    const hologramEffect = document.getElementById('hero-hologram');
    
    if (heroHologramSection && hologramEffect) {
        let mouseX = 50;
        let mouseY = 50;
        let targetX = 50;
        let targetY = 50;
        let isHovering = false;
        
        // Smooth mouse tracking with easing
        function updateHologram() {
            if (isHovering) {
                const dx = targetX - mouseX;
                const dy = targetY - mouseY;
                
                // Smooth easing
                mouseX += dx * 0.15;
                mouseY += dy * 0.15;
            } else {
                // Return to center when not hovering
                const dx = 50 - mouseX;
                const dy = 50 - mouseY;
                
                mouseX += dx * 0.1;
                mouseY += dy * 0.1;
            }
            
            // Update CSS variables for hologram position
            hologramEffect.style.setProperty('--mouse-x', mouseX + '%');
            hologramEffect.style.setProperty('--mouse-y', mouseY + '%');
            hologramEffect.style.setProperty('--before-x', mouseX + '%');
            hologramEffect.style.setProperty('--before-y', mouseY + '%');
            
            requestAnimationFrame(updateHologram);
        }
        
        // Mouse move event
        heroHologramSection.addEventListener('mousemove', (e) => {
            const rect = heroHologramSection.getBoundingClientRect();
            targetX = ((e.clientX - rect.left) / rect.width) * 100;
            targetY = ((e.clientY - rect.top) / rect.height) * 100;
            isHovering = true;
        });
        
        // Mouse enter
        heroHologramSection.addEventListener('mouseenter', () => {
            isHovering = true;
        });
        
        // Mouse leave - reset to center
        heroHologramSection.addEventListener('mouseleave', () => {
            targetX = 50;
            targetY = 50;
            isHovering = false;
        });
        
        // Start animation loop
        updateHologram();
    }

        // Progress bar animation with number counter
        const progressBars = document.querySelectorAll('.progress-bar');
        
        if (progressBars.length > 0) {
            const progressObserver = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
                    const targetWidth = entry.target.getAttribute('data-width');
                    if (targetWidth) {
                        // Find corresponding number element - go up to parent container
                        const progressBarContainer = entry.target.parentElement;
                        const progressSection = progressBarContainer.parentElement;
                        
                        // Find the number element that is in the previous sibling div (the row before the progress bar)
                        const progressBarIndex = Array.from(progressSection.children).indexOf(progressBarContainer);
                        const numberRow = progressSection.children[progressBarIndex - 1];
                        const numberElement = numberRow ? numberRow.querySelector('.progress-number') : null;
                            
                        if (numberElement && !numberElement.classList.contains('animated')) {
                            const targetValue = parseInt(numberElement.getAttribute('data-target'));
                            const suffix = numberElement.getAttribute('data-suffix') || '';
                            const duration = 2000; // 2 seconds
                            const startTime = Date.now();
                            const startValue = 0;
                            
                            // Animate number
                            function animateNumber() {
                                const elapsed = Date.now() - startTime;
                                const progress = Math.min(elapsed / duration, 1);
                                
                                // Easing function (ease-out)
                                const easeOut = 1 - Math.pow(1 - progress, 3);
                                const currentValue = Math.floor(startValue + (targetValue - startValue) * easeOut);
                                
                                numberElement.textContent = currentValue + suffix;
                                
                                if (progress < 1) {
                                    requestAnimationFrame(animateNumber);
                                } else {
                                    numberElement.textContent = targetValue + suffix;
                                    numberElement.classList.add('animated');
                                }
                            }
                            
                            // Start animations
                            setTimeout(() => {
                                entry.target.style.width = targetWidth + '%';
                                entry.target.classList.add('animated');
                                animateNumber();
                            }, 200);
                        }
                    }
                }
            });
        }, {
            threshold: 0.5,
            rootMargin: '0px'
        });

            progressBars.forEach(bar => {
                progressObserver.observe(bar);
            });
        }

        // Stats number animation
        const statsNumbers = document.querySelectorAll('.stats-number');
        
        if (statsNumbers.length > 0) {
            const statsObserver = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
                    const targetValue = parseInt(entry.target.getAttribute('data-target'));
                    const suffix = entry.target.getAttribute('data-suffix') || '';
                    const duration = 2000; // 2 seconds
                    const startTime = Date.now();
                    const startValue = 0;
                    
                    // Animate number
                    function animateNumber() {
                        const elapsed = Date.now() - startTime;
                        const progress = Math.min(elapsed / duration, 1);
                        
                        // Easing function (ease-out)
                        const easeOut = 1 - Math.pow(1 - progress, 3);
                        const currentValue = Math.floor(startValue + (targetValue - startValue) * easeOut);
                        
                        entry.target.textContent = currentValue + suffix;
                        
                        if (progress < 1) {
                            requestAnimationFrame(animateNumber);
                        } else {
                            entry.target.textContent = targetValue + suffix;
                            entry.target.classList.add('animated');
                        }
                    }
                    
                    // Start animation
                    setTimeout(() => {
                        animateNumber();
                    }, 200);
                }
            });
        }, {
            threshold: 0.5,
            rootMargin: '0px'
        });

            statsNumbers.forEach(number => {
                statsObserver.observe(number);
            });
        }
    }
    
    // Initialize animations based on loading screen status
    if (shouldWaitForLoading) {
        // Wait for loading screen to complete
        window.addEventListener('loadingScreenComplete', initializeAnimations);
    } else {
        // Start animations immediately (not homepage or loading already complete)
        initializeAnimations();
    }

    // Footer animations - Ensure links are always visible
    const footerSections = document.querySelectorAll('.footer-section');
    if (footerSections.length > 0) {
        footerSections.forEach(section => {
            // Ensure all footer links are visible by default
            const footerLinks = section.querySelectorAll('.footer-link-item');
            footerLinks.forEach(link => {
                // Set visible by default with transition for smooth animation
                link.style.opacity = '1';
                link.style.transform = 'translateY(0)';
                link.style.transition = 'opacity 0.3s ease-out, transform 0.3s ease-out';
            });
            
            // Ensure all other content is visible
            const allContent = section.querySelectorAll('p, h3, h4, img, .footer-social-icon, span, a');
            allContent.forEach(content => {
                if (!content.classList.contains('footer-link-item')) {
                    content.style.opacity = '1';
                }
            });
        });
        
        // Optional: Add subtle animation on scroll (non-blocking)
        const footerObserver = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
                    entry.target.classList.add('animated');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px'
        });

        footerSections.forEach(section => {
            footerObserver.observe(section);
        });
    }

    // Footer copyright animation
    const footerCopyright = document.querySelector('.footer-copyright');
    if (footerCopyright) {
        const copyrightObserver = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting && !entry.target.classList.contains('animated')) {
                    entry.target.classList.add('animated');
                }
            });
        }, {
            threshold: 0.1
        });

        copyrightObserver.observe(footerCopyright);
    }

    // Animated Progress Ring for Coming Soon Section
    const progressRing = document.getElementById('progress-ring');
    
    if (progressRing) {
        let progress = 0;
        const circumference = 2 * Math.PI * 45; // radius = 45
        const duration = 3000; // 3 seconds for full rotation
        let startTime = Date.now();
        
        function animateProgress() {
            const elapsed = Date.now() - startTime;
            progress = (elapsed % duration) / duration;
            
            // Animate from 0% to 100% and loop
            const offset = circumference - (progress * circumference);
            progressRing.style.strokeDashoffset = offset;
            
            requestAnimationFrame(animateProgress);
        }
        
        // Start animation
        animateProgress();
    }

});
