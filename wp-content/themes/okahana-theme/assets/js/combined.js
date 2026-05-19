/**
 * Main JavaScript
 */

jQuery(document).ready(function($) {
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