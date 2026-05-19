<?php
/**
 * Template Name: 施設設備ページ
 * Unique class names for Facilities Page (fp- prefix)
 */
get_header(); 

$featured_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
?>

<!-- MAIN VISUAL -->
<main id="main" class="feature-main">
    <div class="feature-mask" <?php if($featured_image) echo 'style="background-image: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)), url(' . esc_url($featured_image) . '); background-size: cover; background-position: center;"'; else echo 'style="background: linear-gradient(135deg, #E57CB5, #C96AA0);"'; ?>>
        <div class="feature-mask-inner">
            <h2><strong>FACILITIES</strong><span><?php the_title(); ?></span></h2>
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
    <section class="fp-cards-section">
        <section id="primary-buttons">
        <div class="inner">
            <ul class="btn_01">
                <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/featurebtn1.jpeg'); background-size: cover; background-position: center;">
                    <a href="#fp-explanation"><em><span>丁寧な説明</span></em></a>
                </li>
                <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/featurebtn2.jpeg'); background-size: cover; background-position: center;">
                    <a href="#fp-menus"><em><span>診療メニュー</span></em></a>
                </li>
                <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/featurebtn3.jpeg'); background-size: cover; background-position: center;">
                    <a href="#fp-equipment"><em><span>医療機器</span></em></a>
                </li>
            </ul>
            <ul class="btn_01">
                <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/4356043_m.jpg'); background-size: cover; background-position: center;">
                    <a href="#fp-network"><em><span>専門機関連携</span></em></a>
                </li>
                <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/4563147_s.jpg'); background-size: cover; background-position: center;">
                    <a href="#fp-partner"><em><span>専門機関</span></em></a>
                </li>
                <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/31046466_s.jpg'); background-size: cover; background-position: center;">
                    <a href="#fp-surgery"><em><span>各種手術対応</span></em></a>
                </li>
            </ul>
           
        </div>
    </section>
    </section>
   

    <!-- DETAIL SECTIONS -->
    <div class="fp-details-wrapper">
        
        <div class="fp-container">

            <!-- 1. 丁寧な説明と共有 -->
            <section id="fp-explanation" class="fp-detail-section">
                <div class="fp-section-header">
                    <span class="fp-section-number">01</span>
                    <h3 class="fp-section-title">丁寧な説明と共有</h3>
                </div>
                <div class="fp-detail-layout">
                    <div class="fp-detail-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/slider1.jpeg" alt="丁寧な説明">
                    </div>
                    <div class="fp-detail-content">
                        <h4 class="fp-detail-heading">ご不明な点は何でもご質問ください</h4>
                        <p class="fp-detail-text">
                            当院では、検査や治療の内容について、専門用語を使わずわかりやすくご説明します。どのような流れで進めるのか、どのくらいの期間がかかるのか、料金はどのくらいになるのかなど、患者さまが安心して治療を受けられるよう、納得いくまでお話しします。
                        </p>
                    </div>
                </div>
            </section>

            <!-- 2. 多彩な診療メニュー -->
            <section id="fp-menus" class="fp-detail-section">
                <div class="fp-section-header">
                    <span class="fp-section-number">02</span>
                    <h3 class="fp-section-title">多彩な診療メニュー</h3>
                </div>
                <div class="fp-detail-layout fp-reverse">
                    <div class="fp-detail-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/slider3.jpeg" alt="診療メニュー">
                    </div>
                    <div class="fp-detail-content">
                        <h4 class="fp-detail-heading">幅広い症状・疾患に対応します</h4>
                        <p class="fp-detail-text">
                            当院では、地域の皆さまの様々な健康上の悩みに対応できるよう、多彩な診療メニューをご用意しています。
                        </p>
                        <div class="fp-tags">
                            <span class="fp-tag">一般内科</span>
                            <span class="fp-tag">胃腸科</span>
                            <span class="fp-tag">循環器科</span>
                            <span class="fp-tag">泌尿器科</span>
                            <span class="fp-tag">糖尿病内科</span>
                            <span class="fp-tag">外科</span>
                            <span class="fp-tag">腫瘍内科</span>
                            <span class="fp-tag">血液内科</span>
                            <span class="fp-tag">眼科</span>
                            <span class="fp-tag">歯科</span>
                            <span class="fp-tag">脳神経外科</span>
                            <span class="fp-tag">呼吸器科</span>
                            <span class="fp-tag">予防接種</span>
                            <span class="fp-tag">健康診断</span>
                            <span class="fp-tag">婦人科</span>
                            <span class="fp-tag">小児科</span>
                        </div>
                        <a href="<?php echo home_url('/service'); ?>" class="fp-button">診療内容を見る</a>
                    </div>
                </div>
            </section>

            <!-- 3. 最新の医療機器 -->
            <section id="fp-equipment" class="fp-detail-section">
                <div class="fp-section-header">
                    <span class="fp-section-number">03</span>
                    <h3 class="fp-section-title">最新の医療機器</h3>
                </div>
                <div class="fp-detail-layout">
                    <div class="fp-detail-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/slider2.jpeg" alt="医療機器">
                    </div>
                    <div class="fp-detail-content">
                        <h4 class="fp-detail-heading">質の高い医療を提供するために</h4>
                        <p class="fp-detail-text">
                            正確な診断と安全な治療を実現するため、当院では最新の医療機器を積極的に導入しています。定期的なメンテナンスとキャリブレーションを実施し、常に最適な状態で使用しています。また、待合室はゆったりとしたスペースを確保し、リラックスしてお過ごしいただける環境を整えています。
                        </p>
                        <a href="<?php echo home_url('/clinic'); ?>" class="fp-button">施設案内</a>
                    </div>
                </div>
            </section>

            <!-- 4. 専門機関との連携 -->
            <section id="fp-network" class="fp-detail-section">
                <div class="fp-section-header">
                    <span class="fp-section-number">04</span>
                    <h3 class="fp-section-title">専門機関との連携</h3>
                </div>
                <div class="fp-detail-layout fp-reverse">
                    <div class="fp-detail-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/slider1.jpeg" alt="医療連携">
                    </div>
                    <div class="fp-detail-content">
                        <h4 class="fp-detail-heading">スムーズな連携で安心を届けます</h4>
                        <p class="fp-detail-text">
                            より専門的な検査や治療が必要な場合には、提携している高度医療機関「メディカルサポートセンターJARMeC」をご紹介します。JARMeCは各専門分野の医師がチームを組み、最先端の医療を提供している施設です。当院はJARMeCと連携しているため、スムーズにご予約・ご紹介が可能です。
                        </p>
                    </div>
                </div>
            </section>

            <!-- 5. 専門機関 -->
            <section id="fp-partner" class="fp-detail-section">
                <div class="fp-section-header">
                    <span class="fp-section-number">05</span>
                    <h3 class="fp-section-title">専門機関</h3>
                </div>
                <div class="fp-detail-layout">
                    <div class="fp-detail-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/slider1.jpeg" alt="専門機関">
                    </div>
                    <div class="fp-detail-content">
                        <h4 class="fp-detail-heading">専門医療機関との強力なネットワーク</h4>
                        <p class="fp-detail-text">
                            当院では、JARMeCをはじめとする複数の専門医療機関と連携しています。患者さまの状態に合わせて最適な医療機関をご紹介し、スムーズな受診をサポートします。紹介後も当院が継続的にフォローアップし、一貫した医療を提供します。
                        </p>
                    </div>
                </div>
            </section>

            <!-- 6. 各種手術対応 -->
            <section id="fp-surgery" class="fp-detail-section">
                <div class="fp-section-header">
                    <span class="fp-section-number">06</span>
                    <h3 class="fp-section-title">各種手術対応</h3>
                </div>
                <div class="fp-detail-layout fp-reverse">
                    <div class="fp-detail-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/featurebtn3.jpeg" alt="手術">
                    </div>
                    <div class="fp-detail-content">
                        <h4 class="fp-detail-heading">安全で質の高い手術を提供</h4>
                        <p class="fp-detail-text">
                            当院では、一般外科手術から専門的な手術まで、幅広い手術に対応しています。最新の手術機器とモニタリング装置を完備し、経験豊富な医師が執筆。術前の丁寧な説明から術後のケアまで、一貫したサポートを提供します。
                        </p>
                    </div>
                </div>
            </section>

        </div>
    </div>

    <!-- WordPress Editor Content -->
    <div class="fp-editor-content">
        <div class="fp-container">
            <?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?>
        </div>
    </div>

</main>



<?php get_footer(); ?>