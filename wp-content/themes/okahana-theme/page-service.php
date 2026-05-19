<?php
/**
 * Template Name: トリミングページ
 * 
 */
get_header();  

$featured_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
?>

<!-- MAIN VISUAL -->
<main id="main" class="feature-main">
    <div class="feature-mask" <?php if($featured_image) echo 'style="background-image: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)), url(' . esc_url($featured_image) . '); background-size: cover; background-position: center;"'; else echo 'style="background: linear-gradient(135deg, #0c2b60, #1b4091);"'; ?>>
        <div class="feature-mask-inner">
            <h2><strong>SERVICE</strong><span><?php the_title(); ?></span></h2>
        </div>
    </div>

    <!-- BREADCRUMB -->
    <div class="page-breadcrumb">
        <div class="container">
            <a href="<?php echo home_url('/'); ?>">ホーム</a>
            <span class="separator">›</span>
            <span class="current"><?php the_title(); ?></span>
        </div>
    </div>



 <section class="clinic-intro">
    <div class="container">
        <div class="intro-wrapper">
            <h2 class="intro-title">「<span>大切な家族の健康を守る場所</span>」<br>であり続けるために。</h2>
            <p class="intro-text">
                私たちは、動物たちと飼い主さまが安心して通える環境づくりを大切にしています。<br>
                一頭一頭の個性や症状に丁寧に向き合い、わかりやすい説明と親身な診療を心がけ、<br>
                地域の皆さまに信頼される動物病院を目指しています。
            </p>
        </div>
    </div>
</section>

    <!-- MAIN SERVICE CONTENT -->
    <div class="service-content-wrapper">
        <!-- MAIN SERVICE CONTENT -->
    <div class="service-content-wrapper">
        <section id="primary-buttons">
        <div class="inner">
            <ul class="btn_01">
                <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/featurebtn1.jpeg'); background-size: cover; background-position: center;">
                    <a href="#safety-promise"><em><span>365日の安心</span></em></a>
                </li>
                <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/featurebtn2.jpeg'); background-size: cover; background-position: center;">
                    <a href="#treatment-policy"><em><span>診療方針</span></em></a>
                </li>
                <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/featurebtn3.jpeg'); background-size: cover; background-position: center;">
                    <a href="#vaccine-info"><em><span>ワクチン</span></em></a>
                </li>
            </ul>
            <ul class="btn_01">
                <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/4356043_m.jpg'); background-size: cover; background-position: center;">
                    <a href="#treatment-flow"><em><span>診療の流れ</span></em></a>
                </li>
                <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/4563147_s.jpg'); background-size: cover; background-position: center;">
                    <a href="#specialist"><em><span>専門外来</span></em></a>
                </li>
                <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/31046466_s.jpg'); background-size: cover; background-position: center;">
                    <a href="#medical-conditions"><em><span>対応疾患</span></em></a>
                </li>
            </ul>
           
        </div>
    </section>
        <div class="container">
            

            <!-- 365 DAYS SAFETY -->
            <section id="safety-promise" class="service-section">
                <div class="section-header1">
                    <h3 class="section-headline">どうぶつと暮らす皆様に、365日の安心を。</h3>
                </div>
                <div class="service-layout">
                    <div class="service-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/featurebtn1.jpeg" alt="診療風景">
                    </div>
                    <div class="service-details">
                        <div class="target-animals">
                            <span class="target-label">診療対象</span>
                            <ul class="target-list">
                                <li>一般内科</li>
                                <li>外科</li>
                                <li>予防医療</li>
                            </ul>
                        </div>
                        <p class="service-description">
                            当院では、地域の皆様が安心して通える診療環境を整えています。<br>
                            大切なご家族の健康を守るため、日々丁寧な診療とわかりやすい説明を心がけています。
                        </p>
                    </div>
                </div>
                <div class="service-note">
                    <p>当院では、患者様とご家族の気持ちに寄り添った丁寧な診療を心がけています。病状や治療内容について分かりやすく説明し、ご理解・ご納得いただいた上で治療を進めてまいります。</p>
                </div>
            </section>

            <!-- TREATMENT POLICY -->
            <section id="treatment-policy" class="service-section">
                <div class="section-header1">
                    <h3 class="section-headline">診療方針</h3>
                </div>
                <div class="service-layout reverse">
                    <div class="service-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/featurebtn2.jpeg" alt="診療方針">
                    </div>
                    <div class="service-details">
                        <div class="target-animals">
                            <span class="target-label">基本方針</span>
                            <ul class="target-list">
                                <li>患者様中心の医療</li>
                                <li>明確な説明と同意</li>
                                <li>予防医学の重視</li>
                            </ul>
                        </div>
                        <p class="service-description">
                            最新の医療知識と技術を提供しつつ、常に患者様の立場に立った医療を実践します。
                            治療の選択肢やリスクについて十分な説明を行い、ご家族と一緒に最適な治療法を考えていきます。
                        </p>
                    </div>
                </div>
                <div class="service-note">
                    <p>不明な点や不安なことがあれば、どんなことでもお気軽にご相談ください。スタッフ一同、丁寧に対応させていただきます。</p>
                </div>
            </section>

            <!-- VACCINE INFORMATION -->
            <section id="vaccine-info" class="service-section">
                <div class="section-header1">
                    <h3 class="section-headline">ワクチンについて</h3>
                </div>
                <div class="service-layout">
                    <div class="service-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/featurebtn3.jpeg" alt="ワクチン">
                    </div>
                    <div class="service-details">
                        <div class="target-animals">
                            <span class="target-label">こんな症状はありませんか？</span>
                            <ul class="target-list">
                                <li>ワクチン接種後の体調変化</li>
                                <li>アレルギー反応への不安</li>
                                <li>接種前の健康チェック</li>
                            </ul>
                        </div>
                        <p class="service-description">
                            体質によっては、まれにワクチン接種後に副反応が見られることがあります。<br>
                            万が一そのような症状が現れた場合にも迅速に対応できるよう、当院ではワクチン接種はできるだけ午前中のご来院をおすすめしております。
                        </p>
                    </div>
                </div>
                <div class="service-note">
                    <p>※下痢や発熱など体調が万全でない場合には、副反応が起こる可能性が高くなることがあります。少しでも体調に不安がある場合は、受付の際にお気軽にスタッフへお知らせください。</p>
                </div>
            </section>

            <!-- TREATMENT FLOW -->
            <section id="treatment-flow" class="service-section">
                <div class="section-header1">
                    <h3 class="section-headline">診療の流れ</h3>
                </div>
                <div class="flow-steps">
                    <div class="step-item">
                        <div class="step-number">01</div>
                        <div class="step-content">
                            <h4>事前診療・予約</h4>
                            <p>WEB予約システムを導入しております。事前にご予約いただくことで、スムーズに診療を受けていただけます。</p>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-number">02</div>
                        <div class="step-content">
                            <h4>受付</h4>
                            <p>受付にて診察券をご提示ください。初診の方には問診票をご記入いただき、スタッフが丁寧にご案内いたします。</p>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-number">03</div>
                        <div class="step-content">
                            <h4>診察・検査</h4>
                            <p>獣医師が丁寧に診察を行い、症状に応じて必要な検査や処置を実施しながら健康状態を詳しく確認いたします。</p>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-number">04</div>
                        <div class="step-content">
                            <h4>治療・お薬</h4>
                            <p>診断結果をもとに、症状や体調に合わせた治療方法をご提案し、お薬のご説明まで丁寧に行います。</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- SPECIALIST CLINIC -->
            <section id="specialist" class="service-section">
                <div class="section-header1">
                    <h3 class="section-headline">専門外来<span class="subtitle">［完全予約制］</span></h3>
                </div>
                <div class="service-layout reverse">
                    <div class="service-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/featurebtn1.jpeg" alt="専門外来">
                    </div>
                    <div class="service-details">
                        <div class="target-animals">
                            <span class="target-label">専門外来について</span>
                            <ul class="target-list">
                                <li>専門医による診療</li>
                                <li>完全予約制</li>
                                <li>高度医療への対応</li>
                            </ul>
                        </div>
                        <p class="service-description">
                            専門医をお迎えし、完全予約制の特別診療として専門外来を行っています。
                            各分野の最先端でご活躍されている先生のご指導と連携のもと、より質の高い医療をご提供できますよう院長はじめスタッフ一同力を合わせて取り組んでいます。
                        </p>
                    </div>
                </div>
                <div class="service-note">
                    <p>専門外来のご予約・お問い合わせは、お電話または受付にて承っております。</p>
                </div>
            </section>

            <!-- MEDICAL CONDITIONS -->
            <section id="medical-conditions" class="service-section">
                <div class="section-header1">
                    <h3 class="section-headline">対応疾患・診療内容</h3>
                </div>
                <div class="conditions-grid">
                    <div class="condition-category">
                        <h4>内科系</h4>
                        <ul>
                            <li>呼吸器科</li>
                            <li>消化器科</li>
                            <li>循環器科</li>
                            <li>腎泌尿器科</li>
                            <li>内分泌代謝科</li>
                            <li>神経科</li>
                        </ul>
                    </div>
                    <div class="condition-category">
                        <h4>外科系</h4>
                        <ul>
                            <li>一般外科</li>
                            <li>整形外科</li>
                            <li>腫瘍外科</li>
                            <li>軟部組織外科</li>
                        </ul>
                    </div>
                    <div class="condition-category">
                        <h4>その他診療</h4>
                        <ul>
                            <li>皮膚科</li>
                            <li>眼科</li>
                            <li>歯科・口腔外科</li>
                            <li>予防診療</li>
                            <li>健康診断</li>
                        </ul>
                    </div>
                </div>
            </section>

            <!-- WORDPRESS CONTENT AREA -->
            <div class="wp-editor-content">
                <?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?>
            </div>

        </div>
    </div>
</main>

<?php get_footer(); ?>