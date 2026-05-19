<?php
/**
 * Template Name: トリミングページ
 * Fixed - Consistent with other pages
 */
get_header();  

$featured_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
?>

<!-- MAIN VISUAL -->
<main id="main" class="feature-main">
    <div class="feature-mask" <?php if($featured_image) echo 'style="background-image: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)), url(' . esc_url($featured_image) . '); background-size: cover; background-position: center;"'; else echo 'style="background: linear-gradient(135deg, #E57CB5, #C96AA0);"'; ?>>
        <div class="feature-mask-inner">
            <h2><strong>TRIMMING</strong><span><?php the_title(); ?></span></h2>
        </div>
    </div>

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
                <h2 class="intro-title"><span>GROOMING</span></h2>
                <p class="intro-text">
                当院のトリミングサロンでは、ペットの健康状態を考慮しながら、<br>ストレスの少ない丁寧なケアを心がけています。<br>ただ可愛く仕上げるだけでなく、皮膚や被毛の状態チェック、<br>耳・爪・肛門腺のお手入れまで徹底的に行います。</p>

            </div>
        </div>
    </section>
    

    <section id="primary-buttons" >
        <div class="inner">
            <ul class="btn_01">
                <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/featurebtn1.jpeg'); background-size: cover; background-position: center;">
                    <a href="#service-menu"><em><span>トリミングメニュー</span></em></a>
                </li>
                <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/featurebtn2.jpeg'); background-size: cover; background-position: center;">
                    <a href="#price-list"><em><span>料金表</span></em></a>
                </li>
                <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/featurebtn3.jpeg'); background-size: cover; background-position: center;">
                    <a href="#optional-menu"><em><span>オプション</span></em></a>
                </li>
            </ul>
            <ul class="btn_01">
               <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/4356043_m.jpg'); background-size: cover; background-position: center;">
                    <a href="#trimming-flow"><em><span>トリミングの流れ</span></em></a>
                </li>
                <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/4563147_s.jpg'); background-size: cover; background-position: center;">
                    <a href="#trimming-notes"><em><span>ご注意事項</span></em></a>
                </li>
                  <li style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/31046466_s.jpg'); background-size: cover; background-position: center;">
                    <a href="#editor-content"><em><span>追加情報</span></em></a>
                </li>
            </ul>
        </div>
    </section>

    <!-- Service Menu Section -->
    <section id="service-menu" class="trimming-services">
        <div class="tp-container">
            <div class="trimming-section-header">
                <h2>SERVICE MENU</h2>
                <p>トリミングメニュー</p>
            </div>
            
            <div class="trimming-service-menu">
                <!-- Basic Course -->
                <div class="trimming-service-item">
                    <div class="trimming-service-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/topslider4.jpeg" alt="ベーシックコース">
                    </div>
                    <div class="trimming-service-info">
                        <h3>ベーシックコース</h3>
                        <div class="trimming-service-price">¥5,500 ~</div>
                        <ul>
                            <li>ブラッシング・コーミング</li>
                            <li>カット（バリカン・ハサミ）</li>
                            <li>シャンプー・リンス</li>
                            <li>ドライ</li>
                            <li>耳掃除</li>
                            <li>爪切り</li>
                        </ul>
                    </div>
                </div>

                <!-- Premium Course -->
                <div class="trimming-service-item trimming-reverse">
                    <div class="trimming-service-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/topslider4.jpeg" alt="プレミアムコース">
                    </div>
                    <div class="trimming-service-info">
                        <h3>プレミアムコース</h3>
                        <div class="trimming-service-price">¥8,800 ~</div>
                        <ul>
                            <li>ベーシックコース全て</li>
                            <li>薬用シャンプー（皮膚状態に合わせて選択）</li>
                            <li>トリートメント</li>
                            <li>歯磨き</li>
                            <li>スリッカーブラッシング</li>
                            <li>デザインカット</li>
                        </ul>
                    </div>
                </div>

                <!-- Puppy/Kitten Course -->
                <div class="trimming-service-item">
                    <div class="trimming-service-image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/topslider4.jpeg" alt="パピー・子猫コース">
                    </div>
                    <div class="trimming-service-info">
                        <h3>パピー・子猫コース</h3>
                        <div class="trimming-service-price">¥4,400 ~</div>
                        <ul>
                            <li>慣らしトリミング</li>
                            <li>優しいシャンプー</li>
                            <li>少しだけカット</li>
                            <li>爪切り・耳掃除練習</li>
                            <li>トリミングに慣れる</li>
                        </ul>
                        <p class="trimming-service-note">※初めてのペットちゃんにはゆっくり時間をかけて行います</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Price Table -->
    <section id="price-list" class="trimming-price">
        <div class="tp-container">
            <div class="trimming-section-header">
                <h2>PRICE LIST</h2>
                <p>料金表（目安）</p>
            </div>
            
            <div class="trimming-price-table-wrapper">
                <table class="trimming-price-table">
                    <thead>
                        <tr>
                            <th>体重</th>
                            <th>ベーシックコース</th>
                            <th>プレミアムコース</th>
                            <th>所要時間</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>〜5kg</td><td>¥5,500</td><td>¥8,800</td><td>約1.5時間</td></tr>
                        <tr><td>5kg〜10kg</td><td>¥6,600</td><td>¥9,900</td><td>約2時間</td></tr>
                        <tr><td>10kg〜15kg</td><td>¥7,700</td><td>¥11,000</td><td>約2.5時間</td></tr>
                        <tr><td>15kg〜20kg</td><td>¥8,800</td><td>¥12,100</td><td>約3時間</td></tr>
                        <tr><td>20kg〜30kg</td><td>¥11,000</td><td>¥14,300</td><td>約3.5時間</td></tr>
                    </tbody>
                </table>
            </div>
            
            <div class="trimming-price-notes">
                
            </div>
        </div>
    </section>

    <!-- Additional Options -->
    <section id="optional-menu" class="trimming-options">
        <div class="tp-container">
            <div class="trimming-section-header">
                <h2>OPTIONAL MENU</h2>
                <p>オプションメニュー</p>
            </div>
            
            <div class="trimming-options-grid">
                <div class="trimming-option-item">
                    <h3>薬用シャンプー</h3>
                    <p>皮膚疾患・アレルギー対応ー</p>
                    <span class="trimming-option-price">+¥1,100~</span>
                </div>
                <div class="trimming-option-item">
                    <h3>歯磨き</h3>
                    <p>専用歯ブラシとジェルで丁寧にケア</p>
                    <span class="trimming-option-price">+¥550</span>
                </div>
                <div class="trimming-option-item">
                    <h3>デザインカット</h3>
                    <p>お好みのスタイルにカット</p>
                    <span class="trimming-option-price">+¥1,650~</span>
                </div>
                <div class="trimming-option-item">
                    <h3>毛玉カット</h3>
                    <p>もつれた毛の特殊処理</p>
                    <span class="trimming-option-price">+¥1,100~</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Flow Section -->
    <section id="trimming-flow" class="trimming-flow">
        <div class="tp-container">
            <div class="trimming-section-header">
                <h2>FLOW</h2>
                <p>トリミングの流れ</p>
            </div>
            
            <div class="trimming-flow-steps">
                <div class="trimming-step">
                    <div class="trimming-step-number">01</div>
                    <div class="trimming-step-content">
                        <h3>ご予約</h3>
                        <p>お電話またはLINE・Web予約フォームよりご予約ください<br>初めての方はお電話でのご予約をお勧めします</p>
                    </div>
                </div>
                <div class="trimming-step">
                    <div class="trimming-step-number">02</div>
                    <div class="trimming-step-content">
                        <h3>来院・カウンセリング</h3>
                        <p>健康状態の確認、ご要望のヒアリングを行います<br>仕上がりイメージや気になる部分をお聞かせください</p>
                    </div>
                </div>
                <div class="trimming-step">
                    <div class="trimming-step-number">03</div>
                    <div class="trimming-step-content">
                        <h3>トリミング開始</h3>
                        <p>ブラッシング→シャンプー→ドライ→カットの順で進めます<br>お預かりからお渡しまで約2〜3時間</p>
                    </div>
                </div>
                <div class="trimming-step">
                    <div class="trimming-step-number">04</div>
                    <div class="trimming-step-content">
                        <h3>仕上がり確認・お会計</h3>
                        <p>仕上がりを一緒に確認し、今後のケアのアドバイスも行います</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Notes & Cautions -->
    <section id="trimming-notes" class="trimming-notes">
        <div class="tp-container">
            <div class="trimming-notes-box">
                <h3>ご注意事項</h3>
                <ul>
                    <li>トリミング中に体調不良が見られた場合は、途中で中断させていただく場合があります</li>
                    <li>攻撃性の強い子、ストレスの強い子は別途ご相談ください</li>
                    <li>高齢のペットや持病がある場合は、事前に獣医師とご相談の上ご予約ください</li>
                    <li>ノミ・ダニが発見された場合は、駆除後のお預かりとなります</li>
                    <li>ワクチン接種状況を確認させていただく場合があります</li>
                </ul>
            </div>
        </div>
    </section>

   
    <!-- WordPress Editor Content -->
    <div id="editor-content" class="trimming-editor-content">
        <div class="tp-container">
            <?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?>
        </div>
    </div>

</main>

<?php get_footer(); ?>