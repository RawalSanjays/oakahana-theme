<?php
/**
 * Template Name: スタッフページ
 * Modified for human medical clinic
 */
get_header(); 

$featured_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
?>

<!-- MAIN VISUAL -->
<main id="main" class="feature-main">
    <div class="feature-mask" <?php if($featured_image) echo 'style="background-image: linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)), url(' . esc_url($featured_image) . '); background-size: cover; background-position: center;"'; else echo 'style="background: linear-gradient(135deg, #E57CB5, #C96AA0);"'; ?>>
        <div class="feature-mask-inner">
            <h2><strong>STAFF</strong><span><?php the_title(); ?></span></h2>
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


    

    <!-- 診療時間・予約セクション -->
    <section class="staff-info-grid-section">
        <div class="staff-container">
            <div class="staff-info-flex">
                <!-- 診療時間表 -->
                <div class="staff-time-card">
                    <h4 class="staff-card-title">診療案内</h4>
                    <p class="staff-target-text">診療対象：犬・猫</p>
                    <table class="staff-time-table">
                        <thead>
                            <tr>
                                <th>診療時間</th>
                                <th>月</th><th>火</th><th>水</th><th>木</th><th>金</th><th>土</th><th>日/祝</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>09:00～12:30</td>
                                <td>○</td><td>○</td><td>○</td><td>○</td><td>○</td><td>○</td><td>○</td>
                            </tr>
                            <tr>
                                <td>16:00～20:00</td>
                                <td>○</td><td>○</td><td>○</td><td>×</td><td>○</td><td>○</td><td>×</td>
                            </tr>
                        </tbody>
                    </table>
                    <p class="staff-notes-text">※毎週木曜日午後、日曜・祝日午後は休診日となります。</p>
                </div>

                <!-- 予約・お願い -->
                <div class="staff-reserve-card">
                    <h4 class="staff-card-title">診療予約について</h4>
                    <p class="staff-reserve-text">
                        当院ではWEB予約システムを導入しております。<br>
                        事前にご予約いただくことで、待ち時間を少なくスムーズに診療を受けていただけます。
                    </p>
                    <a href="#" class="staff-web-btn">WEB予約はこちら</a>
                    <div class="staff-notice-box">
                        <p class="staff-notice-title">【ご来院時のお願い】</p>
                        <p class="staff-notice-text">
                            ワクチン接種や体調不良などでご不安な点がございましたら、受付時にお気軽にスタッフまでお声がけください。<br>
                            安全に診療を行うため、ワンちゃんはリード、ネコちゃんはキャリーケースでのご来院をお願いしております。
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- スタッフ紹介セクション -->
    <section class="staff-profile-area">
        <div class="staff-container">
            <div class="staff-section-header">
                <h3 class="staff-section-title">人物紹介</h3>
            </div>

            <!-- 院長 -->
            <div class="staff-profile-row">
                <div class="staff-visual-box">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/director_matsui.jpeg" alt="院長 松井琢真">
                    <span class="staff-specialty-badge">得意科目：外科全般、腫瘍科</span>
                </div>
                <div class="staff-info-box">
                    <p class="staff-position">院長</p>
                    <h4 class="staff-name">松井 琢真<span class="staff-name-eng">Takuma Matsui</span></h4>
                    <dl class="staff-profile-list">
                        <dt>出身</dt><dd>三重県伊勢市</dd>
                        <dt>大学</dt><dd>北里大学獣医学部獣医学科卒</dd>
                        <dt>経歴</dt><dd>秋田県動物病院勤務</dd>
                    </dl>
                </div>
            </div>

            <!-- 獣医師 -->
            <div class="staff-profile-row staff-reverse">
                <div class="staff-visual-box">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/vet_matsui.jpeg" alt="獣医師 松井有里花">
                    <span class="staff-specialty-badge">得意科目：歯科、東洋医学</span>
                </div>
                <div class="staff-info-box">
                    <p class="staff-position">獣医師</p>
                    <h4 class="staff-name">松井 有里花<span class="staff-name-eng">Yurika Matsui</span></h4>
                    <dl class="staff-profile-list">
                        <dt>出身</dt><dd>大阪府堺市</dd>
                        <dt>大学</dt><dd>日本大学生物資源科学部獣医学科卒</dd>
                        <dt>経歴</dt><dd>大阪府、秋田県の動物病院勤務</dd>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    
    
<!-- WordPress Editor Content -->
    <div class="staff-wp-content">
        <div class="staff-container">
            <?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?>
        </div>
    </div>

</main>

<?php get_footer(); ?>