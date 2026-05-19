<?php
/**
 * Template Name: アクセスページ
 * Modern Access Page with Unique Class Names
 */
get_header();  

$featured_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
?>

<!-- MAIN VISUAL -->
<main id="main" class="feature-main">
    <div class="feature-mask" <?php if($featured_image) echo 'style="background-image: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)), url(' . esc_url($featured_image) . '); background-size: cover; background-position: center;"'; else echo 'style="background: linear-gradient(135deg, #E57CB5, #C96AA0);"'; ?>>
        <div class="feature-mask-inner">
            <h2><strong>ACCESS</strong><span><?php the_title(); ?></span></h2>
        </div>
    </div>

    <div class="page-breadcrumb">
        <div class="container">
            <a href="<?php echo home_url('/'); ?>">ホーム</a>
            <span class="separator">›</span>
            <span class="current"><?php the_title(); ?></span>
        </div>
    </div>

    <!-- FEATURE CARDS SECTION -->
    <section class="ap-features">
        <div class="ap-container">
            <div class="ap-features-grid">
                <div class="ap-feature-card" style="background-image: linear-gradient(rgba(203, 184, 184, 0.45), rgba(199, 191, 191, 0.45)), url('<?php echo get_template_directory_uri(); ?>/assets/images/featurebtn1.jpeg');">
                    <a href="#explanation">
                        <div class="ap-feature-overlay">
                            <span class="ap-feature-icon">💬</span>
                            <span class="ap-feature-title">丁寧な説明と共有</span>
                        </div>
                    </a>
                </div>
               <div class="ap-feature-card" style="background-image: linear-gradient(rgba(203, 184, 184, 0.45), rgba(199, 191, 191, 0.45)), url('<?php echo get_template_directory_uri(); ?>/assets/images/featurebtn1.jpeg');">
                    <a href="#facilities">
                        <div class="ap-feature-overlay">
                            <span class="ap-feature-icon">🏥</span>
                            <span class="ap-feature-title">充実した医療設備</span>
                        </div>
                    </a>
                </div>
                 <div class="ap-feature-card" style="background-image: linear-gradient(rgba(203, 184, 184, 0.45), rgba(199, 191, 191, 0.45)), url('<?php echo get_template_directory_uri(); ?>/assets/images/featurebtn1.jpeg');">
                    <a href="#surgery">
                        <div class="ap-feature-overlay">
                            <span class="ap-feature-icon">⚕️</span>
                            <span class="ap-feature-title">各種手術対応</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURE DETAIL SECTIONS -->
    <div class="ap-details-wrapper">
        <div class="ap-container">

            <!-- 1. 丁寧な説明と共有 -->
            <section id="explanation" class="ap-detail-card">
                <div class="ap-detail-header">
                    <span class="ap-detail-number">01</span>
                    <h3 class="ap-detail-title">丁寧な説明と共有</h3>
                </div>
                <div class="ap-detail-layout">
                    <div class="ap-detail-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/featurebtn1.jpeg" alt="丁寧な説明と共有">
                    </div>
                    <div class="ap-detail-content">
                        <p class="ap-detail-text">
                            当院では、診断結果や治療方針について飼い主様にわかりやすく丁寧に説明することを心がけています。
                        </p>
                        <p class="ap-detail-text">
                            医療用語を使わず、誰にでも理解できる言葉で説明し、ご質問やご不安があればどんなことでもお気軽にご相談いただけます。
                            治療方針は飼い主様と共有しながら、一緒に最善の選択をしていきます。
                        </p>
                        <div class="ap-info-badge">
                            <span>わからないことは何でもご相談ください</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 2. 充実した医療設備 -->
            <section id="facilities" class="ap-detail-card">
                <div class="ap-detail-header">
                    <span class="ap-detail-number">02</span>
                    <h3 class="ap-detail-title">充実した医療設備</h3>
                </div>
                <div class="ap-detail-layout ap-reverse">
                    <div class="ap-detail-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/featurebtn2.jpeg" alt="充実した医療設備">
                    </div>
                    <div class="ap-detail-content">
                        <p class="ap-detail-text">
                            当院には、正確な診断を可能にする最新の医療機器を備えています。
                        </p>
                        <ul class="ap-facilities-list">
                            <li>📷 デジタルレントゲン装置</li>
                            <li>🔬 最新の血液検査装置</li>
                            <li>🩺 超音波診断装置（エコー）</li>
                            <li>⚡ 手術用モニタリング機器</li>
                            <li>💉 最新の麻酔管理システム</li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- 3. 各種手術対応 -->
            <section id="surgery" class="ap-detail-card">
                <div class="ap-detail-header">
                    <span class="ap-detail-number">03</span>
                    <h3 class="ap-detail-title">各種手術対応</h3>
                </div>
                <div class="ap-detail-layout">
                    <div class="ap-detail-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/featurebtn3.jpeg" alt="各種手術対応">
                    </div>
                    <div class="ap-detail-content">
                        <p class="ap-detail-text">
                            避妊・去勢手術をはじめ、腫瘍摘出手術、消化器外科手術など、さまざまな外科処置に対応しています。
                        </p>
                        <p class="ap-detail-text">
                            手術前には必ず詳しい説明を行い、飼い主様にご納得いただいた上で手術を実施します。
                            最新の麻酔管理とモニタリング機器を使用し、安全な手術を心がけています。
                        </p>
                        <div class="ap-info-badge ap-warning">
                            <span>手術は完全予約制です。事前にご相談ください</span>
                        </div>
                    </div>
                </div>
            </section>

        </div>
    </div>

    <!-- ACCESS INFORMATION SECTION -->
    <section class="ap-access">
        <div class="ap-container">
            <div class="ap-access-header">
                <h2 class="ap-access-title">📍 医院情報</h2>
                <p class="ap-access-subtitle">アクセス・診療時間</p>
            </div>
            
            <div class="ap-access-grid">
                <!-- Access Info Card -->
                <div class="ap-info-card">
                    <div class="ap-info-group">
                        <h3 class="ap-info-heading">
                            <span class="ap-info-icon">🏠</span>
                            所在地
                        </h3>
                        <address class="ap-address">
                            〒515-2106<br>
                            三重県松阪市西肥留町59-7
                        </address>
                    </div>

                    <div class="ap-info-group">
                        <h3 class="ap-info-heading">
                            <span class="ap-info-icon">📞</span>
                            お問い合わせ
                        </h3>
                        <p class="ap-phone">
                            <a href="tel:<?php echo get_theme_mod('phone_number', '0598-56-6800'); ?>">
                                <?php echo get_theme_mod('phone_number', '0598-56-6800'); ?>
                            </a>
                        </p>
                    </div>

                    <div class="ap-info-group">
                        <h3 class="ap-info-heading">
                            <span class="ap-info-icon">🕐</span>
                            診療時間
                        </h3>
                        <table class="ap-hours-table">
                            <tr>
                                <th>月・水・木・金・土</th>
                                <td>9:00 - 12:00 / 16:00 - 19:00</span></td>
                            </tr>
                            <tr>
                                <th>日曜日</th>
                                <td>9:00 - 12:00</span></td>
                            </tr>
                            <tr>
                                <th>休診日</th>
                                <td class="ap-closed">火曜日 / 日曜午後</span></td>
                            </tr>
                        </table>
                        <div class="ap-note">
                            <span class="ap-note-mark">※</span>
                            <p>予約優先制となっております。事前のご予約をおすすめします。</p>
                        </div>
                    </div>
                </div>

                <!-- Google Map Card -->
                <div class="ap-map-card">
                    <h3 class="ap-map-heading">
                        <span class="ap-map-icon">🗺️</span>
                        アクセスマップ
                    </h3>
                    <div class="ap-map-wrapper">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3282.7626910541326!2d136.5024798!3d34.6354368!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x600413275990f491%3A0xfcc4dd79b8b4b896!2z44CSNTE1LTIxMDYg5LiJ6YeN55yM5p2-6Ziq5biC6KW_6IKl55WZ55S677yV77yZ4oiS77yX!5e0!3m2!1sja!2sjp!4v1777132576669!5m2!1sja!2sjp" 
                            width="100%" 
                            height="400" 
                            style="border:0; border-radius: 16px;" 
                            allowfullscreen="" 
                            loading="lazy"
                            title="Okahana Animal Hospital Map">
                        </iframe>
                    </div>
                    <div class="ap-map-note">
                        <p>🚗 駐車場：医院前に5台分ご用意しております</p>
                        <p>🚃 最寄り駅：松阪駅より車で15分</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- WordPress Editor Content -->
    <div class="ap-editor-content">
        <div class="ap-container">
            <?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?>
        </div>
    </div>

</main>



<?php get_footer(); ?>