/**

 */
(function() {
    
    // Check if element is in viewport
    function isElementInViewport(el) {
        var rect = el.getBoundingClientRect();
        var windowHeight = window.innerHeight || document.documentElement.clientHeight;
        var triggerPoint = windowHeight - 80; // Trigger when element is 80px from bottom
        return rect.top <= triggerPoint;
    }
    
    // Add animation class when element comes into view
    function checkAnimations() {
        var animatedElements = document.querySelectorAll('.os-animation');
        animatedElements.forEach(function(el) {
            if (isElementInViewport(el)) {
                var animation = el.getAttribute('data-os-animation');
                var duration = el.getAttribute('data-os-duration') || '1s';
                var delay = el.getAttribute('data-os-delay') || '0s';
                
                if (animation && !el.classList.contains('os-animated')) {
                    el.style.animation = animation + ' ' + duration + ' ' + delay + ' forwards';
                    el.style.opacity = '1';
                    el.classList.add('os-animated');
                }
            } else {
                // Remove animation class when element scrolls out of view (for replay)
                if (el.classList.contains('os-animated')) {
                    el.style.animation = '';
                    el.classList.remove('os-animated');
                }
            }
        });
    }
    
    // ========================================
    // PARALLAX EFFECT FOR POLICY SECTION
    // Background scrolls SLOWLY, text scrolls NORMALLY
    // ========================================
    function initParallax() {
        const policySection = document.getElementById('policy');
        if (!policySection) return;
        
        // Make sure policy section has correct positioning
        if (getComputedStyle(policySection).position !== 'relative') {
            policySection.style.position = 'relative';
        }
        policySection.style.overflow = 'hidden';
        
        // Check if pseudo-element exists or create wrapper approach
        const existingBg = policySection.querySelector('.parallax-bg');
        
        if (!existingBg) {
            // Create a div for background instead of using pseudo-element (more reliable)
            const bgDiv = document.createElement('div');
            bgDiv.className = 'parallax-bg';
            
            // Get the background image from computed styles
            const bgImage = getComputedStyle(policySection).backgroundImage;
            
            // Clear original background
            policySection.style.background = 'none';
            
            // Set background div styles
            bgDiv.style.position = 'absolute';
            bgDiv.style.top = '-20%';
            bgDiv.style.left = '0';
            bgDiv.style.width = '100%';
            bgDiv.style.height = '140%';
            bgDiv.style.backgroundImage = bgImage;
            bgDiv.style.backgroundSize = 'cover';
            bgDiv.style.backgroundPosition = 'center center';
            bgDiv.style.backgroundRepeat = 'no-repeat';
            bgDiv.style.zIndex = '0';
            bgDiv.style.willChange = 'transform';
            
            // Insert background div at the beginning of policy section
            policySection.insertBefore(bgDiv, policySection.firstChild);
            
            // Ensure overlay exists
            let overlay = policySection.querySelector('.parallax-overlay');
            if (!overlay) {
                overlay = document.createElement('div');
                overlay.className = 'parallax-overlay';
                overlay.style.position = 'absolute';
                overlay.style.top = '0';
                overlay.style.left = '0';
                overlay.style.width = '100%';
                overlay.style.height = '100%';
                overlay.style.backgroundColor = 'transparent'; // Change to rgba(0,0,0,0.3) for a dark overlay
                overlay.style.zIndex = '1';
                policySection.insertBefore(overlay, bgDiv.nextSibling);
            }
            
            // Ensure inner content has higher z-index
            const inner = policySection.querySelector('.inner');
            if (inner) {
                inner.style.position = 'relative';
                inner.style.zIndex = '2';
            }
        }
    }
    
    // Parallax scroll handler
    let parallaxTicking = false;
    function updateParallax() {
        const policySection = document.getElementById('policy');
        if (!policySection) return;
        
        const bgDiv = policySection.querySelector('.parallax-bg');
        if (!bgDiv) return;
        
        const scrollPosition = window.scrollY;
        const sectionTop = policySection.offsetTop;
        const sectionHeight = policySection.offsetHeight;
        const windowHeight = window.innerHeight;
        
        // Calculate how much the section is visible
        const sectionCenter = sectionTop + (sectionHeight / 2);
        const viewportCenter = scrollPosition + (windowHeight / 2);
        
        // Calculate parallax offset - background moves at 40% speed
        // Adjust the multiplier (0.4) to control speed:
        // 0.3 = slower, 0.5 = faster
        const parallaxSpeed = 0.4;
        let yOffset = (scrollPosition - sectionTop) * parallaxSpeed;
        
        // Limit the offset range to prevent showing edges
        const maxOffset = sectionHeight * 0.3;
        yOffset = Math.max(-maxOffset, Math.min(maxOffset, yOffset));
        
        bgDiv.style.transform = `translateY(${yOffset}px)`;
    }
    
    // Run on scroll with throttle for better performance
    var ticking = false;
    window.addEventListener('scroll', function() {
        if (!ticking) {
            requestAnimationFrame(function() {
                checkAnimations();
                updateParallax();
                ticking = false;
            });
            ticking = true;
        }
    });
    
    window.addEventListener('load', function() {
        initParallax();
        checkAnimations();
        updateParallax();
    });
    window.addEventListener('resize', function() {
        initParallax();
        checkAnimations();
        updateParallax();
    });
    
    // Initial check
    setTimeout(function() {
        checkAnimations();
        updateParallax();
    }, 100);
    
})();

// Mobile Menu Toggle
jQuery(document).ready(function($) {
    
    // Open mobile menu
    $('.mobile-menu-btn').on('click', function() {
        $(this).toggleClass('active');
        $('.mobile-nav').toggleClass('open');
        $('.mobile-overlay').toggleClass('active');
        $('body').css('overflow', 'hidden');
    });
    
    // Close mobile menu
    $('.mobile-nav-close, .mobile-overlay').on('click', function() {
        $('.mobile-menu-btn').removeClass('active');
        $('.mobile-nav').removeClass('open');
        $('.mobile-overlay').removeClass('active');
        $('body').css('overflow', '');
    });
    
    // Close menu when clicking a link
    $('.mobile-nav-menu ul li a').on('click', function() {
        $('.mobile-menu-btn').removeClass('active');
        $('.mobile-nav').removeClass('open');
        $('.mobile-overlay').removeClass('active');
        $('body').css('overflow', '');
    });
    
    // Smooth scroll for anchor links
    $('a[href^="#"]').on('click', function(e) {
        e.preventDefault();
        var target = $(this.getAttribute('href'));
        if(target.length) {
            $('html, body').animate({
                scrollTop: target.offset().top - 100
            }, 500);
        }
    });
    
    // Header background change on scroll
    $(window).on('scroll', function() {
        if($(window).scrollTop() > 50) {
            $('#header').css('background', 'rgba(250, 225, 227, 0.9)');
        } else {
            $('#header').css('background', 'rgba(250, 225, 227, 0.9)');
        }
    });
    
});

jQuery(document).ready(function($) {
    $('#bottomNav .pagetop a').on('click', function(e){
        e.preventDefault();
        $('html, body').animate({ scrollTop: 0 }, 500);
    });
});

/**
 * Simple Section Highlighter - All sections get highlighted when viewed
 */
(function() {
    'use strict';
    
    // Get all main sections
    const sections = [
        document.getElementById('carousel_01'),
        document.getElementById('info'),
        document.getElementById('policy'),
        document.getElementById('okana-group'),
        document.querySelector('.staff-intro-area'),
        document.getElementById('carousel_02'),
        document.getElementById('calendar-section'),
        document.getElementById('access-section')
    ].filter(section => section !== null);
    
    const getHeaderHeight = () => {
        const header = document.getElementById('header');
        return header ? header.offsetHeight : 100;
    };
    
    let ticking = false;
    
    function highlightVisibleSections() {
        const headerHeight = getHeaderHeight();
        const windowHeight = window.innerHeight;
        const scrollPosition = window.scrollY;
        
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionBottom = sectionTop + section.offsetHeight;
            
            // Check if section is in viewport
            const isVisible = (scrollPosition + headerHeight + 100) >= sectionTop && 
                             (scrollPosition + headerHeight) < sectionBottom;
            
            if (isVisible) {
                // Add class when section is visible
                if (!section.classList.contains('section-visible')) {
                    section.classList.add('section-visible');
                }
            } else {
                // Optionally remove class when not visible
                section.classList.remove('section-visible');
            }
        });
    }
    
    window.addEventListener('scroll', function() {
        if (!ticking) {
            requestAnimationFrame(function() {
                highlightVisibleSections();
                ticking = false;
            });
            ticking = true;
        }
    });
    
    window.addEventListener('load', function() {
        setTimeout(highlightVisibleSections, 100);
    });
    
    window.addEventListener('resize', function() {
        setTimeout(highlightVisibleSections, 100);
    });
    
    highlightVisibleSections();
    
})();