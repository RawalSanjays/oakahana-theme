<?php
// Function to check if the user has access based on the cookie
// if ( ! function_exists('is_has_access') ) {
//     function is_has_access() {
//         return isset($_COOKIE['has_access']);  // Check if cookie is set
//     }
// }

// // Redirect to access1.php if the user doesn't have access
// if ( ! is_has_access() ) {
//     wp_redirect( home_url( '/access.php' ) );  // Redirect to your custom login page
//     exit;
// }
// ?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
<meta http-equiv="Pragma" content="no-cache">

<meta http-equiv="Expires" content="0">
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="format-detection" content="telephone=no">
    <script src="https://unpkg.com/lucide@latest"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<!-- Loading Screen - Only on Homepage -->
<?php if (is_front_page() || is_home()) : ?>
<div id="loading">
    <div>
        <div class="logo">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo copy.png" alt="<?php bloginfo('name'); ?>">
        </div>
        <div class="spinner">
            <span></span>
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</div>
<?php endif; ?>
<div class="wrapper">

<!-- H1 for SEO -->
<h1 style="display:none;"><?php bloginfo('name'); ?></h1>

<!-- Header -->
<header id="header">
    <div class="inner">
        <div class="logo-wrapper">
            <div class="logo">
                <a href="<?php echo home_url('/'); ?>">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-ok.png" alt="<?php bloginfo('name'); ?>">
                </a>
            </div>
            <div class="logo-text">
                <a href="<?php echo home_url('/'); ?>">
                    <span class="logo-jp">おかはな動物病院</span>
                    <br>
                    <span class="logo-en">Okahana Animal Hospital</span>
                </a>
            </div>
        </div>
        
        <!-- Desktop Navigation -->
        <nav class="desktop-nav">
            <ul>
            <li><a href="<?php echo home_url('/'); ?>"><i data-lucide="home"></i><span>トップ</span></a></li>
<li><a href="<?php echo home_url('/feature'); ?>"><i data-lucide="sparkles"></i><span>当院の特徴</span></a></li>
<li><a href="<?php echo home_url('/service'); ?>"><i data-lucide="stethoscope"></i><span>診療案内</span></a></li>
<li><a href="<?php echo home_url('/staff'); ?>"><i data-lucide="users"></i><span>スタッフ</span></a></li>
<li><a href="<?php echo home_url('/trimming'); ?>"><i data-lucide="scissors"></i><span>トリミング</span></a></li>
<li><a href="<?php echo home_url('/facility'); ?>"><i data-lucide="hospital"></i><span>施設設備</span></a></li>
<li><a href="<?php echo home_url('/Blog'); ?>"><i data-lucide="pen-tool"></i><span>ブログ</span></a></li>
<li><a href="<?php echo home_url('/access'); ?>"><i data-lucide="map-pin"></i><span>アクセス</span></a></li>
                <li class="ig"><a href="#" target="_blank"><span>&nbsp;</span></a></li>
                <li class="fb"><a href="#" target="_blank"><span>&nbsp;</span></a></li>
                <li class="line"><a href="#" target="_blank"><span>&nbsp;</span></a></li>
            </ul>
        </nav>
        
        <!-- Mobile Hamburger Button -->
        <div class="mobile-menu-btn">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</header>

<!-- Mobile Slide-out Navigation -->
<div class="mobile-nav">
    <div class="mobile-nav-header">
        <div class="mobile-logo">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-ok.png" alt="<?php bloginfo('name'); ?>">
            <div class="mobile-logo-text">
                <span class="logo-jp">おかはな動物病院</span>
                <span class="logo-en">Okahana Animal Hospital</span>
            </div>
        </div>
        <div class="mobile-nav-close">&times;</div>
    </div>
    <div class="mobile-nav-menu">
        <ul>
            <li><a href="<?php echo home_url('/'); ?>"><span>トップ</span></a></li>
            <li><a href="<?php echo home_url('/feature'); ?>"><span>当院の特徴</span></a></li>
            <li><a href="<?php echo home_url('/service'); ?>"><span>診療案内</span></a></li>
            <li><a href="<?php echo home_url('/staff'); ?>"><span>スタッフ</span></a></li>
            <li><a href="<?php echo home_url('/trimming'); ?>"><span>トリミング</span></a></li>
            <li><a href="<?php echo home_url('/facility'); ?>"><span>施設設備</span></a></li>
            <li><a href="<?php echo home_url('/Blog'); ?>"><span>ブログ</span></a></li>
            <li><a href="<?php echo home_url('/access'); ?>"><span>アクセス</span></a></li>
        </ul>
        <div class="mobile-contact">
            <a href="tel:<?php echo get_theme_mod('phone_number', '0598-56-6800'); ?>" class="mobile-tel">
                <i class="fas fa-phone"></i> <?php echo get_theme_mod('phone_number', '0598-56-6800'); ?>
            </a>
        </div>
        <div class="mobile-social">
            <a href="#" class="ig"><i class="fab fa-instagram"></i></a>
            <a href="#" class="fb"><i class="fab fa-facebook"></i></a>
            <a href="#" class="line"><i class="fab fa-line"></i></a>
        </div>
    </div>
</div>

<!-- Overlay -->
<div class="mobile-overlay"></div>

<!-- Bottom Navigation -->
<section id="bottomNav">
    <div class="tel"><a href="tel:<?php echo get_theme_mod('phone_number', '04-7157-2105'); ?>" class="js-tap is-tel"><em><small>Tel.</small><?php echo get_theme_mod('phone_number', '04-7157-2105'); ?></em></a></div>
    <div class="yoyaku"><a href="https://vet489.jp/okahana/mobile/index.php"><span>WEB予約</span></a></div>
    <div class="line"><a href="#"><span>LINE問合せ</span></a></div>
    <div class="time"><a href="#footer-schedule"><span>診療時間</span></a></div>
    <div class="parking"><a href="<?php echo home_url('/access'); ?>"><span>駐車場</span></a></div>
    <li class="night"><a href="#info"><span>休日診療</span></a></li>
    
    <div class="pagetop"><a href="<?php echo home_url('/'); ?>"></a></div>
</section>


<main id="main">