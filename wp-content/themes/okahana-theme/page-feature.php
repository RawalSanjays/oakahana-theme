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
            <h2><strong>FEATURE</strong><span><?php the_title(); ?></span></h2>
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


    <!-- INTRODUCTION SECTION -->
    <section class="clinic-intro">
        <div class="container">
            <div class="intro-wrapper">
                <h2 class="intro-title">「<span>安心して任せられる場所</span>」<br>であり続けるために。</h2>
                <p class="intro-text">
                    犬の健康は私たちにとって大切な宝物です。日々の小さな変化や症状を見逃さず、<br>
                    一頭一頭に寄り添い、信頼される獣医療を提供するために、<br>
                    当院では最新の獣医学と丁寧な診療を心がけています。
                </p>
            </div>
        </div>
    </section>

    <section id="primary-buttons">
        <div class="inner">
            <ul class="btn_01">
                <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/featurebtn1.jpeg'); background-size: cover; background-position: center;">
                    <a href="#cardiovascular"><em><span>循環器疾患</span></em></a>
                </li>
                <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/featurebtn2.jpeg'); background-size: cover; background-position: center;">
                    <a href="#dermatology"><em><span>皮膚疾患</span></em></a>
                </li>
                <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/featurebtn3.jpeg'); background-size: cover; background-position: center;">
                    <a href="#endocrine"><em><span>内分泌疾患</span></em></a>
                </li>
            </ul>
            <ul class="btn_01">
                <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/4356043_m.jpg'); background-size: cover; background-position: center;">
                    <a href="#tumor"><em><span>腫瘍</span></em></a>
                </li>
                <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/4563147_s.jpg'); background-size: cover; background-position: center;">
                    <a href="#others"><em><span>その他</span></em></a>
                </li>
                <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/31046466_s.jpg'); background-size: cover; background-position: center;">
                    <a href="#prevention"><em><span>犬の予防</span></em></a>
                </li>
            </ul>
           
        </div>
    </section>

    <!-- DISEASE DETAILS SECTIONS -->
    <div class="disease-details-wrapper">
        <div class="container">

            <!-- 1. 循環器疾患 -->
            <section id="cardiovascular" class="disease-detail-section">
                <div class="section-header1">
                    <span class="section-number">01</span>
                    <h3 class="section-title">循環器疾患</h3>
                </div>
                <div class="detail-layout1">
                    <div class="detail-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/4356043_m.jpg" alt="循環器疾患">
                    </div>
                    <div class="detail-content1">
                        <p class="detail-text">
                            犬の循環器の病気の中でも比較的よく見られるのが、心臓の弁に異常が生じる「僧帽弁閉鎖不全症」です。
                            この病気は、心臓の左心房と左心室の間にある僧帽弁が正常に閉じなくなることで血液が逆流し負担がかかる状態になります。
                        </p>
                        <p class="detail-text1">
                            特に中高齢の犬に多くみられますが、初期の段階でははっきりとした症状が出にくいこともあります。
                            そのため、症状が現れる前に変化に気づくためにも、定期的な診察や健康チェックを受けていただくことが重要です。
                        </p>
                        <div class="symptom-tags">
                            <span class="tag-label">こんな症状はありませんか？</span>
                            <ul class="tag-list">
                                <li>咳をする</li>
                                <li>呼吸が荒い</li>
                                <li>疲れやすい</li>
                                <li>食欲が低下した</li>
                                <li>失神する</li>
                                <li>体重が減った</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 2. 皮膚疾患 -->
            <section id="dermatology" class="disease-detail-section">
                <div class="section-header1">
                    <span class="section-number1">02</span>
                    <h3 class="section-title">皮膚疾患</h3>
                </div>
                <div class="detail-layout reverse">
                    <div class="detail-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/4563147_s.jpg" alt="皮膚疾患">
                    </div>
                    <div class="detail-content">
                        <p class="detail-text">
                            犬の皮膚トラブルにはさまざまな種類があります。代表的な疾患としては、細菌の感染によって皮膚や毛穴に炎症が起こる膿皮症、ノミ・ニキビダニ・ヒゼンダニなどの寄生虫が原因となる皮膚炎などがあります。
                        </p>
                        <p class="detail-text">
                            また、体質に加えて食事や生活環境など複数の要因が影響して発症する犬アトピー性皮膚炎や脂漏症もよくみられる皮膚疾患の一つです。
                        </p>
                        <p class="detail-text">
                            当院では、それぞれのワンちゃんの性格や生活環境にも配慮しながら、負担の少ない適切な治療方法をご提案いたします。
                        </p>
                        <div class="symptom-tags">
                            <span class="tag-label">こんな症状はありませんか？</span>
                            <ul class="tag-list">
                                <li>肌に出来物がある</li>
                                <li>身体をよく掻いている</li>
                                <li>フケが多く出る</li>
                                <li>普段より抜け毛が多い</li>
                                <li>肌がベタついている</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 3. 内分泌疾患 -->
            <section id="endocrine" class="disease-detail-section">
                <div class="section-header1">
                    <span class="section-number1">03</span>
                    <h3 class="section-title">内分泌疾患</h3>
                </div>
                <div class="detail-layout">
                    <div class="detail-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/4563147_s.jpg" alt="内分泌疾患">
                    </div>
                    <div class="detail-content">
                        <p class="detail-text">
                            犬でみられる内分泌疾患にはいくつかの種類があります。代表的なものとして、甲状腺機能低下症、糖尿病などが挙げられます。
                        </p>
                        <p class="detail-text">
                            これらの病気は主に内服薬などによって症状をコントロールしていきますが、多くの場合、長期的な管理が必要となり、継続的な治療や定期的な検査が重要になります。
                        </p>
                        <div class="symptom-tags">
                            <span class="tag-label">こんな症状はありませんか？</span>
                            <ul class="tag-list">
                                <li>太りやすくなった</li>
                                <li>寒がりになった</li>
                                <li>毛が薄くなる</li>
                                <li>皮膚が黒ずんでいる</li>
                                <li>貧血がある</li>
                                <li>嘔吐・下痢をする</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 4. 腫瘍 -->
            <section id="tumor" class="disease-detail-section">
                <div class="section-header1">
                    <span class="section-number">04</span>
                    <h3 class="section-title">腫瘍</h3>
                </div>
                <div class="detail-layout reverse">
                    <div class="detail-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/31046466_s.jpg" alt="腫瘍">
                    </div>
                    <div class="detail-content">
                        <p class="detail-text">
                            犬では、リンパ腫や乳腺腫瘍など、さまざまな腫瘍性疾患がみられます。
                            腫瘍が確認された場合には、状態や進行度に応じた治療を行います。
                        </p>
                        <p class="detail-text">
                            特に高齢の犬では発症しやすく、小さなしこりであっても放置すると他の臓器へ転移する可能性があります。
                            そのため、早期発見のためにも定期的な健康診断や検査を受けることが大切です。
                        </p>
                        <div class="symptom-tags">
                            <span class="tag-label">こんな症状はありませんか？</span>
                            <ul class="tag-list">
                                <li>身体にしこりがある</li>
                                <li>食欲が落ちた</li>
                                <li>疲れやすくなった</li>
                                <li>寝ている時間が長くなった</li>
                                <li>嘔吐・下痢をする</li>
                                <li>お腹が出てきた</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>

            <!-- 5. その他 -->
            <section id="others" class="disease-detail-section">
                <div class="section-header1">
                    <span class="section-number1">05</span>
                    <h3 class="section-title1">その他</h3>
                </div>
                <div class="detail-layout">
                    <div class="detail-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/4563147_s.jpg" alt="その他">
                    </div>
                    <div class="detail-content">
                        <p class="detail-text">
                            当院では予防接種、フィラリア予防、ノミ・ダニ対策など、犬の健康を守るための各種予防医療も充実しています。
                        </p>
                        <p class="detail-text">
                            飼い主様と相談しながら、愛犬に最適なケアプランをご提案し、健康な毎日をサポートします。
                        </p>
                    </div>
                </div>
            </section>

            <!-- 6. 犬の予防 -->
            <section id="prevention" class="disease-detail-section">
                <div class="section-header">
                    <span class="section-number">06</span>
                    <h3 class="section-title">犬の予防</h3>
                </div>
                <div class="detail-layout reverse">
                    <div class="detail-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/4563147_s.jpg" alt="犬の予防">
                    </div>
                    <div class="detail-content">
                        <p class="detail-text">
                            定期健診、ワクチン接種、フィラリア予防、ノミ・ダニ予防など、愛犬の健康を守るための予防医療を提供しています。
                        </p>
                        <p class="detail-text">
                            年齢や生活スタイルに合わせた最適な予防プランをご提案し、病気の予防と早期発見をサポートします。
                        </p>
                    </div>
                </div>
            </section>

        </div>
    </div>

    <?php
    // Display WordPress editor content if any
    if (have_posts()) : while (have_posts()) : the_post();
        if (get_the_content()) : ?>
            <div class="wp-editor-content">
                <div class="container">
                    <?php the_content(); ?>
                </div>
            </div>
        <?php endif;
    endwhile; endif; ?>

</main>



<?php get_footer(); ?>