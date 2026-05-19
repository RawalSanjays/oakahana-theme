</main>

<div class="footer">
    <div class="inner">
        <!-- Box 01 - Left Side -->
        <div class="box_01">
            <!-- Logo with image AND text -->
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
            
          
            
            <address>
                <?php echo get_theme_mod('address', '〒515-2106 三重県松阪市西肥留町59-7'); ?>
            </address>
            
          <div class="btn">
    <div class="yoyaku"><a href="https://vet489.jp/okahana/mobile/index.php"><span>WEB予約</span></a></div>
    <div class="line"><a href="#"><span>LINE問合せ</span></a></div>
    <div class="access"><a href="<?php echo home_url('/access'); ?>"><span>アクセス</span></a></div>
</div>
            
            <div class="bnr_01">
                <div class="ig">
                    <a href="#" target="_blank">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/image.png" alt="Instagram">
                    </a>
                </div>
                <div class="fb">
                    <a href="#" target="_blank">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/image1.png" alt="Facebook">
                    </a>
                </div>
            </div>
            
            
            <div id="footer-schedule"></div>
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
            <tr class="night-label">
                <td colspan="7"><span class="tbl-head"><i class="fa-solid fa-moon"></i> 夜間</span></td>
            </tr>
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
        
        <!-- Box 02 - Right Side -->
        <div class="box_02">
            <div class="tel sp_none">
                <a href="tel:<?php echo get_theme_mod('phone_number', '0598-56-6800'); ?>" class="js-tap is-tel">
                    <small>Tel.</small><?php echo get_theme_mod('phone_number', '0598-56-6800'); ?>
                </a>
            </div>
            
            <div class="link">
                <dl class="sitemap">
                    <dt>MENU</dt>
                    <dd>
                        <nav>
                            <ul>
                                <li><a href="<?php echo home_url('/'); ?>"><span>トップ</span></a></li>
                                <li><a href="<?php echo home_url('/feature'); ?>"><span>当院の特徴</span></a></li>
                                <li><a href="<?php echo home_url('/service'); ?>"><span>診療案内</span></a></li>
                                <li><a href="<?php echo home_url('/staff'); ?>"><span>スタッフー</span></a></li>
                                <li><a href="<?php echo home_url('/trimming'); ?>"><span>トリミング</span></a></li>
                                <li><a href="<?php echo home_url('/blog'); ?>"><span>ブログ</span></a></li>
                                <li><a href="<?php echo home_url('/access'); ?>"><span>アクセス</span></a></li>
                                <li class="ig"><a href="#" target="_blank"><span>&nbsp;</span></a></li>
                                <li class="fb"><a href="#" target="_blank"><span>&nbsp;</span></a></li>
                                <li class="line"><a href="#" target="_blank"><span>&nbsp;</span></a></li>
                            </ul>
                        </nav>
                    </dd>
                </dl>
                
                <dl class="medical">
                    <dt>MEDICAL</dt>
                    <dd>
                        <nav>
                            <ul>
                                  <li><a href="<?php echo home_url('/'); ?>"><span>トップ</span></a></li>
                                <li><a href="<?php echo home_url('/feature'); ?>"><span>当院の特徴</span></a></li>
                                <li><a href="<?php echo home_url('/service'); ?>"><span>診療案内</span></a></li>
                                <li><a href="<?php echo home_url('/staff'); ?>"><span>スタッフー</span></a></li>
                                <li><a href="<?php echo home_url('/trimming'); ?>"><span>トリミング</span></a></li>
                                <li><a href="<?php echo home_url('/blog'); ?>"><span>ブログ</span></a></li>
                                <li><a href="<?php echo home_url('/access'); ?>"><span>アクセス</span></a></li>
                            </ul>
                        </nav>
                       
                    </dd>
                </dl>
            </div>
        </div>
    </div>
</div>

<!-- Copyright -->
<div class="footer-bottom">
    <p>© <?php echo date('Y'); ?> <?php bloginfo('name'); ?></p>
</div>

<!-- Mobile Navigation -->
<div class="spNav">
    <ul>
        <li class="tel">
            <a href="tel:<?php echo get_theme_mod('phone_number', '0598-56-6800'); ?>" class="js-tap is-tel">
                <span>電話</span>
            </a>
        </li>
        <li class="yoyaku">
            <a href="#" target="_blank">
                <span>WEB予約</span>
            </a>
        </li>
        <li class="line">
            <a href="#" target="_blank" class="js-tap is-line">
                <span>LINE</span>
            </a>
        </li>
        <li class="parking">
            <a href="<?php echo home_url('/access'); ?>">
                <span>駐車場</span>
            </a>
        </li>
        <li class="night">
            <a href="#attention">
                <span>夜間・休日</span>
            </a>
        </li>
        <li class="pagetop">
            <a href="<?php echo home_url('/'); ?>">
                <span>TOP</span>
            </a>
        </li>
    </ul>
</div>

</div><!-- .wrapper -->

<?php wp_footer(); ?>
<script>
// Loading screen - ONLY on homepage
(function() {
    var loading = document.getElementById('loading');
    
    // Check if we're on the homepage
    var isHomepage = window.location.pathname === '/' || 
                     window.location.pathname === '/home/' ||
                     document.body.classList.contains('home') ||
                     document.body.classList.contains('front-page');
    
    // Only run loading screen on homepage
    if (loading && isHomepage) {
        // Smooth hide when page loads
        window.addEventListener('load', function() {
            setTimeout(function() {
                loading.classList.add('loaded');
                setTimeout(function() {
                    loading.style.display = 'none';
                }, 500);
            }, 500); // Smooth delay
        });
        
        // Fallback after 3 seconds
        setTimeout(function() {
            if (loading && !loading.classList.contains('loaded')) {
                loading.classList.add('loaded');
                setTimeout(function() {
                    loading.style.display = 'none';
                }, 500);
            }
        }, 3000);
    } else if (loading) {
        // If not homepage, hide loading immediately
        loading.style.display = 'none';
    }
})();
</script>
<script>
document.addEventListener("DOMContentLoaded", function () {
    lucide.createIcons();
});
</script>
</body>
</html>