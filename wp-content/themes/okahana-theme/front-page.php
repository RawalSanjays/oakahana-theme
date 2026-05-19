<?php get_header(); ?>

<!-- Main Visual - ONLY ON HOMEPAGE -->
<?php if (is_front_page() || is_home()) : ?>
<div class="inner">
    <div class="logo sp_none" data-aos="fade-in" data-aos-duration="1500" data-aos-delay="500">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo.png" alt="<?php bloginfo('name'); ?>" class="main-logo pc-only-logo" style="margin-bottom: 50px;">
    </div>
    <h2 data-aos="fade-in" data-aos-duration="1500" data-aos-delay="1000"></h2>
</div>
<div class="slider">
    <div class="image"></div>
    <div class="image"></div>
    <div class="image"></div>
    <div class="image"></div>
    <div class="image"></div>
</div>
<?php endif; ?>

</main>

<?php 
// Get images from admin settings
$carousel_1_images = array();
for($i = 1; $i <= 7; $i++) {
    $img = get_option('carousel_1_img_' . $i);
    if($img) {
        $carousel_1_images[] = $img;
    }
}
// If no images uploaded, use defaults
if(empty($carousel_1_images)) {
    $carousel_1_images = array(
        get_template_directory_uri() . '/assets/images/slider1.jpeg',
        get_template_directory_uri() . '/assets/images/slider2.jpeg',
        get_template_directory_uri() . '/assets/images/slider3.jpeg',
        get_template_directory_uri() . '/assets/images/slider4.jpeg',
        get_template_directory_uri() . '/assets/images/slider5.jpeg',
    );
}
?>

<section id="carousel_01" >
    <div class="pc">
        <ul>
            <?php foreach($carousel_1_images as $img): ?>
                <li><img src="<?php echo esc_url($img); ?>" alt=""></li>
            <?php endforeach; ?>
        </ul>
        <ul>
            <?php foreach($carousel_1_images as $img): ?>
                <li><img src="<?php echo esc_url($img); ?>" alt=""></li>
            <?php endforeach; ?>
        </ul>
        <ul>
            <?php foreach($carousel_1_images as $img): ?>
                <li><img src="<?php echo esc_url($img); ?>" alt=""></li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>


        
<section id="info">
    <div class="inner">
        <div class="info-top">
            <div class="info-left">
                <div class="tel">
                    <a href="tel:<?php echo get_theme_mod('phone_number', '0598-56-6800'); ?>">
                        <small>Tel.</small> <?php echo get_theme_mod('phone_number', '0598-56-6800'); ?>
                    </a>
                </div>
                <div class="btn">
                    <div class="yoyaku"><a href="https://vet489.jp/okahana/mobile/index.php">WEB予約</a></div>
                    <div class="line"><a href="#">LINE問合せ</a></div>
                    <div class="access"><a href="<?php echo home_url('/access'); ?>">アクセス</a></div>
                </div>
            </div>
            
            <div class="info-schedule">
    <div class="schedule">
        <table class="timetable--t1">
            <thead>
                <tr>
                    <th></th>
                    <th>月</th>
                    <th>火</th>
                    <th>水</th>
                    <th>木</th>
                    <th>金</th>
                    <th>土</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="time-slot">09:00 – 12:30</td>
                    <td><i class="fa-solid fa-circle"></i></td>
                    <td><i class="fa-solid fa-circle"></i></td>
                    <td><i class="fa-solid fa-circle"></i></td>
                    <td><i class="fa-solid fa-circle"></i></td>
                    <td><i class="fa-solid fa-circle"></i></td>
                    <td><i class="fa-solid fa-circle"></i></td>
                </tr>
                <tr>
                    <td class="time-slot">16:00 – 20:00</td>
                    <td><i class="fa-solid fa-circle"></i></td>
                    <td><i class="fa-solid fa-circle"></i></td>
                    <td><i class="fa-solid fa-circle"></i></td>
                    <td><i class="fa-solid fa-x"></i></td>
                    <td><i class="fa-solid fa-circle"></i></td>
                    <td><i class="fa-solid fa-circle"></i></td>
                </tr>
                <thead>
                <tr>
                    <td colspan="7"><span class="tbl-head"><i class="fa-solid fa-moon"></i> 夜間</span></td>
                </tr>
                </thead>
                <tr>
                    <td class="time-slot">20:00 – 24:00</td>
                    <td><i class="fa-solid fa-moon"></i></td>
                    <td><i class="fa-solid fa-moon"></i></td>
                    <td><i class="fa-solid fa-moon"></i></td>
                    <td><i class="fa-solid fa-x"></i></td>
                    <td><i class="fa-solid fa-moon"></i></td>
                    <td><i class="fa-solid fa-moon"></i></td>
                </tr>
            </tbody>
        </table>
        <p>毎週木曜日午後、日曜・祝日は休診日（夜間も同様）<br>
        夜間診察ご希望の方は、事前にお電話にてご連絡ください。<br>
        連絡先： 090-8458-6800</p>
    </div>
</div>
        </div>

        <div class="info-bottom">
            <div class="feed-container">
                <h3>NEWS</h3>
                <div class="news-scroll">
                    <ul>
                        <?php $news = new WP_Query(array('post_type' => 'news', 'posts_per_page' => 10));
                        while ($news->have_posts()) : $news->the_post(); ?>
                            <li><span class="date"><?php echo get_the_date('Y/m/d'); ?></span> <a class="news-item" href="<?php the_permalink(); ?>">
    <?php the_title(); ?>
  </a></li>
                        <?php endwhile; wp_reset_postdata(); ?>
                    </ul>
                </div>
                <!-- NEWS MORE BUTTON -->
                <ul class="btn_04" style="margin-top: 20px; text-align: center;">
                    <li>
                        <a href="<?php echo home_url('/NEWS'); ?>">
                            <em><span>NEWS</span></em>
                        </a>
                    </li>
                </ul>
            </div>
            
            <div class="feed-container">
                <h3>BLOG</h3>
                <div class="news-scroll">
                    <ul>
                        <?php $blog = new WP_Query(array('post_type' => 'blog', 'posts_per_page' => 10));
                        while ($blog->have_posts()) : $blog->the_post(); ?>
                            <li class="blog-item">
                                <?php if (has_post_thumbnail()) { the_post_thumbnail('thumbnail'); } ?>
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </li>
                        <?php endwhile; wp_reset_postdata(); ?>
                    </ul>
                </div>
                <!-- BLOG MORE BUTTON -->
                <ul class="btn_04" style="margin-top: 20px; text-align: center;">
                    <li>
                        <a href="<?php echo home_url('/Blog'); ?>">
                            <em><span>BLOG</span></em>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Policy Section -->
<section id="policy">
    <div class="inner">
        <h2>私たちおかはな動物病院は<br class="pc_none"><strong>「Web予約」「案内」</strong><br><span>をしております。</span></h2>
        <p>Web予約は当日の来院予約であり、時間をお約束するものではありません。なお、お呼び出しの順番は、担当医師やペットの状況で前後することがあります。</p>
    </div>
</section>

<!-- Group Section -->
<section id="okana-group" >
    <div class="group-container">
    <div class="section-header">
    <h2>FEATURE </h2>
    
    <p>当院の特徴</p>
</div>
           
        
        <div class="group-subtitle">
            <p>私たちは、動物とご家族の幸せを切に願います。<br>スタッフ一同行動を一つにし、笑顔と納得のために全力を尽くします。</p>
        </div>
        <div class="group-list">
            <div class="group-item group-item-left" data-aos="fade-right" data-aos-duration="600" data-aos-delay="400">
                <div class="group-content">
                    <h3><span>病院案内</span></h3>
                    <p>

            私たちおかはな動物病院は、<br>

            受付順にてご案内をしております。<br>

            Web予約は当日の来院予約であり、<br>

            時間をお約束するものではありません。<br>

            なお、お呼び出しの順番は、<br>

            担当医師やペットの状況で前後することがあります。

        </p>
        
                </div>
            </div>
            <div class="group-item group-item-right" data-aos="fade-left" data-aos-duration="600" data-aos-delay="500">
                <div class="group-content">
                    <h3><span>当動物病院について</span></h3>
                    <p>

三重県松阪市で長らく地元の皆様にご利用いただく、<br>

ペットのための動物病院です。<br>

従来の院長から引き継ぎ、<br>

皆様に愛される病院を目指してまいります。<br>

引き続きよろしくお願いいたします。<br>

最新の情報はこちらからもご覧いただけます。<br>



</p>

                </div>
            </div>
        </div>
        <ul class="btn_02" style="margin-top: 20px; text-align: center;">
        <li>
            <a href="<?php echo home_url('/feature'); ?>">
                <em><span>FEATURE</span></em>
            </a>
        </li>
    </ul>
    </div>
    
</section>
<!-- スタッフ紹介セクション -->
<section class="staff-intro-area">
    <div class="inner">
        
    <div class="section-header">
    <h2>STAFF</h2>
    <p>スタッフー</p>
</div>
<div class="staff-list"
        <!-- 院長 -->
        <div class="staff-detail-row" >
            <div class="staff-visual">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/director_matsui.jpeg">
                <span class="specialty-tag">得意科目：外科全般、腫瘍科</span>
            </div>
           
        </div>

        <!-- 獣医師 -->
        <div class="staff-detail-row reverse" >
            <div class="staff-visual">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/vet_matsui.jpeg">
                <span class="specialty-tag">得意科目：歯科、東洋医学</span>
            </div>
           
        </div>
    </div>
    <ul class="btn_02" style="margin-top: 20px; text-align: center;">
        <li>
            <a href="<?php echo home_url('/staff'); ?>">
                <em><span>STAFF</span></em>
            </a>
        </li>
    </ul>
</div>
</section>
<?php 
$carousel_2_images = array();
for($i = 1; $i <= 4; $i++) {
    $img = get_option('carousel_2_img_' . $i);
    if($img) {
        $carousel_2_images[] = $img;
    }
}
if(empty($carousel_2_images)) {
    $carousel_2_images = array(
        get_template_directory_uri() . '/assets/images/slider1.jpeg',
        get_template_directory_uri() . '/assets/images/slider2.jpeg',
        get_template_directory_uri() . '/assets/images/slider3.jpeg',
        get_template_directory_uri() . '/assets/images/slider4.jpeg',
        get_template_directory_uri() . '/assets/images/slider5.jpeg',
    );
}
?>

<section id="carousel_02">
    <div class="pc">
        <ul>
            <?php foreach($carousel_2_images as $img): ?>
                <li><img src="<?php echo esc_url($img); ?>" alt=""></li>
            <?php endforeach; ?>
        </ul>
        <ul>
            <?php foreach($carousel_2_images as $img): ?>
                <li><img src="<?php echo esc_url($img); ?>" alt=""></li>
            <?php endforeach; ?>
        </ul>
        <ul>
            <?php foreach($carousel_2_images as $img): ?>
                <li><img src="<?php echo esc_url($img); ?>" alt=""></li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- Simple 2 Month Calendar -->
<section id="calendar-section">
    <div class="container">
    <div class="section-header">
    <h2>CALENDER </h2>
    <p>カレンダー</p>
</div>
        <div class="two-calendars">
            <div class="calendar-box">
                
                <iframe src="https://calendar.google.com/calendar/embed?src=sanjaymedist%40gmail.com&ctz=Asia%2FTokyo&mode=MONTH&showTitle=0&showCalendars=0&showTz=0&showPrint=0&showTabs=0" style="border:0;width:100%;height:400px"></iframe>
            </div>
            
        </div>
        <ul class="btn_02" style="margin-top: 50px; text-align: center;">
        <li>
            <a href="<?php echo home_url('/staff'); ?>">
                <em><span>CALENDER </span></em>
            </a>
        </li>
    </ul>
    </div>
</section>



<section id="access-section">
    <div class="container">
    <div class="section-header">
    
    <h2>ACCESS</h2>
    <p>アクセス</p>
</div>
        <div class="access-content">
            <div class="access-info">
                <div class="access-address">
                    <h3>医院情報</h3>
                    <address>
                        〒515-2106<br>
                        三重県松阪市西肥留町59-7<br>
                        Tel: <?php echo get_theme_mod('phone_number', '0598-56-6800'); ?>
                    </address>
                </div>
                <div class="access-hours">
                    <h3>診療時間</h3>
                    <table class="access-table">
                        <tr>
                            <th>月・水・木・金・土</th>
                            <td>9:00-12:00 / 16:00-19:00</span></td>
                        </tr>
                        <tr>
                            <th>日曜日</th>
                            <td>9:00-12:00</span></td>
                        </tr>
                        <tr>
                            <th>休診日</th>
                            <td class="closed">火曜日 / 日曜午後</span></td>
                        </tr>
                    </table>
                    <p class="access-note">※予約優先制</p>
                </div>
            </div>
            <div class="access-map">
    <h3>地図</h3>
    <div class="map-wrapper">
        <iframe 
             src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3282.7626910541326!2d136.5024798!3d34.6354368!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x600413275990f491%3A0xfcc4dd79b8b4b896!2z44CSNTE1LTIxMDYg5LiJ6YeN55yM5p2-6Ziq5biC6KW_6IKl55WZ55S677yV77yZ4oiS77yX!5e0!3m2!1sja!2sjp!4v1777132576669!5m2!1sja!2sjp" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
            width="100%" 
            height="350" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy"
            title="Okahana Animal Hospital Map">
        </iframe>
    </div>
    <!-- BUTTON BELOW MAP -->
    
</div>

        </div>
        <ul class="btn_02" style="margin-top: 30px; text-align: center;">
        <li>
            <a href="<?php echo home_url('/access'); ?>">
                <em><span>ACCESS </span></em>
            </a>
        </li>
    </ul>
    </div>
   
</section>

<?php get_footer(); ?>