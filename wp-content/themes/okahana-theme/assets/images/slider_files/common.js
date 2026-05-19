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
    
    // Run on scroll with throttle for better performance
    var ticking = false;
    window.addEventListener('scroll', function() {
        if (!ticking) {
            requestAnimationFrame(function() {
                checkAnimations();
                ticking = false;
            });
            ticking = true;
        }
    });
    
    window.addEventListener('load', checkAnimations);
    window.addEventListener('resize', checkAnimations);
    
    // Initial check
    setTimeout(checkAnimations, 100);
    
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
            $('#header').css('background', 'rgba(12, 54, 118, 0.95)');
        } else {
            $('#header').css('background', 'rgba(12, 54, 118, 0.4)');
        }
    });
    
});