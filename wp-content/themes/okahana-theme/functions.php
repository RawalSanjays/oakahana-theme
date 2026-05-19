<?php
/**
 * Theme Functions - Okahana Animal Hospital
 */

// Disable direct access
if (!defined('ABSPATH')) {
    exit;
}

function okahana_assets() {
    // AOS CSS for scroll animations
    wp_enqueue_style('aos-css', 'https://unpkg.com/aos@2.3.1/dist/aos.css', array(), '2.3.1');
    
    // Get file modification times for automatic cache busting
    $css_path = get_template_directory() . '/assets/css/okahana-v2.css';
    $css_version = file_exists($css_path) ? filemtime($css_path) : '2.0';
    
    wp_enqueue_style(
        'okahana-style',
        get_template_directory_uri() . '/assets/css/okahana-v2.css',
        array(),
        $css_version  // ← Changes every time file is edited
    );

    $feature_css_path = get_template_directory() . '/assets/css/feature-v2.css';
    $feature_version = file_exists($feature_css_path) ? filemtime($feature_css_path) : '2.0';
    
    wp_enqueue_style(
        'feature-style',
        get_template_directory_uri() . '/assets/css/feature-v2.css',
        array(),
        $feature_version
    );

    $footer_css_path = get_template_directory() . '/assets/css/footer-v2.css';
    $footer_version = file_exists($footer_css_path) ? filemtime($footer_css_path) : '2.0';
    
    wp_enqueue_style(
        'footer-style',
        get_template_directory_uri() . '/assets/css/footer-v2.css',
        array(),
        $footer_version
    );
  $page_css_path = get_template_directory() . '/assets/css/page-v2.css';
    $page_version = file_exists($page_css_path) ? filemtime($page_css_path) : '2.0';
    
    wp_enqueue_style(
        'page-style',
        get_template_directory_uri() . '/assets/css/page-v2.css',
        array(),
        $footer_version
    );

    $primary_css_path = get_template_directory() . '/assets/css/primarybutton-v2.css';
    $primary_version = file_exists($primary_css_path) ? filemtime($primary_css_path) : '2.0';
    
    wp_enqueue_style(
        'primary-style',
        get_template_directory_uri() . '/assets/css/primarybutton-v2.css',
        array(),
        $primary_version
    );
    
    // jQuery
    wp_enqueue_script('jquery');
    
    // AOS JS
    wp_enqueue_script('aos-js', 'https://unpkg.com/aos@2.3.1/dist/aos.js', array(), '2.3.1', true);
    
    // JS with automatic versioning
    $js_path = get_template_directory() . '/assets/js/common-v2.js';
    $js_version = file_exists($js_path) ? filemtime($js_path) : '2.0';
    
    wp_enqueue_script(
        'okahana-common', 
        get_template_directory_uri() . '/assets/js/common-v2.js', 
        array('jquery'), 
        $js_version,  // ← Changes every time file is edited
        true
    );
    
    wp_add_inline_script('aos-js', 'AOS.init({ duration: 800, once: false, offset: 50, easing: "ease-out" });');
}
add_action('wp_enqueue_scripts', 'okahana_assets');


function add_font_awesome() {
    wp_enqueue_style('font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css');
}
add_action('wp_enqueue_scripts', 'add_font_awesome');





// ========== THEME SETUP ==========
function okahana_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails', array('post', 'page'));
    add_theme_support('custom-logo', array(
        'height' => 80,
        'width' => 200,
        'flex-height' => true,
        'flex-width' => true,
    ));
    
    // Register navigation menus
    register_nav_menus(array(
        'header_menu' => __('ヘッダーメニュー', 'okahana'),
    ));
    
    // Set thumbnail sizes
    set_post_thumbnail_size(1200, 600, true);
    add_image_size('page-header', 1920, 500, true);
}
add_action('after_setup_theme', 'okahana_setup');

// ========== CUSTOMIZER SETTINGS ==========
function okahana_customize_register($wp_customize) {
    // Phone Number
    $wp_customize->add_setting('phone_number', array(
        'default' => '04-7157-2105',
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('phone_number', array(
        'label' => '電話番号',
        'section' => 'title_tagline',
        'type' => 'text',
    ));
    
    // Address
    $wp_customize->add_setting('address', array(
        'default' => '〒515-2106 三重県松阪市西肥留町59－７',
        'sanitize_callback' => 'sanitize_textarea_field',
    ));
    $wp_customize->add_control('address', array(
        'label' => '住所',
        'section' => 'title_tagline',
        'type' => 'textarea',
    ));
}
add_action('customize_register', 'okahana_customize_register');

// ========== CUSTOM MENU WALKER (ADD SPAN TAGS FOR ICONS) ==========
class Okahana_Menu_Walker extends Walker_Nav_Menu {
    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0) {
        $output .= '<li';
        if (!empty($item->classes)) {
            $output .= ' class="' . implode(' ', $item->classes) . '"';
        }
        $output .= '>';
        $output .= '<a href="' . $item->url . '">';
        $output .= '<span>' . $item->title . '</span>';
        $output .= '</a>';
        $output .= '</li>';
    }
}

// ========== ALLOW SVG UPLOAD ==========
function okahana_mime_types($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'okahana_mime_types');

// ========== ADD CUSTOM CLASSES TO BODY ==========
function okahana_body_classes($classes) {
    if (is_page()) {
        $classes[] = 'page-' . get_post_field('post_name');
    }
    return $classes;
}
add_filter('body_class', 'okahana_body_classes');

// ========== REMOVE EMOJI SCRIPTS (FASTER LOADING) ==========
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');



/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function okahana_content_width() {
	$GLOBALS['content_width'] = apply_filters( 'okahana_content_width', 640 );
}
add_action( 'after_setup_theme', 'okahana_content_width', 0 );

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function okahana_widgets_init() {
	register_sidebar(
		array(
			'name'          => esc_html__( 'Sidebar', 'okahana' ),
			'id'            => 'sidebar-1',
			'description'   => esc_html__( 'Add widgets here.', 'okahana' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget-title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'okahana_widgets_init' );


// ========== CREATE "お知らせ" CUSTOM POST TYPE ==========
function create_news_post_type() {
    $labels = array(
        'name'               => 'お知らせ',
        'singular_name'      => 'お知らせ',
        'menu_name'          => 'お知らせ',
        'add_new'            => '新着追加',
        'add_new_item'       => '新着情報を追加',
        'edit_item'          => 'お知らせを編集',
        'new_item'           => '新しいお知らせ',
        'view_item'          => 'お知らせを見る',
        'search_items'       => 'お知らせを検索',
        'not_found'          => 'お知らせはありません',
        'not_found_in_trash' => 'ゴミ箱にお知らせはありません',
    );
    
    register_post_type('news', array(
        'labels' => $labels,
        'public' => true,
        'publicly_queryable' => true,
        'show_ui' => true,
        'show_in_menu' => true,
        'query_var' => true,
        'rewrite' => array('slug' => 'news'),
        'capability_type' => 'post',
        'has_archive' => true,
        'hierarchical' => false,
        'menu_position' => 5,
        'menu_icon' => 'dashicons-megaphone',
        'supports' => array('title', 'editor', 'thumbnail'),
    ));
}

add_action('init', 'create_news_post_type');


function create_blog_post_type() {
    register_post_type('blog',
        array(
            'labels' => array('name' => __('ブログ'), 'singular_name' => __('Blog')),
            'public' => true,
            'has_archive' => true,
            'supports' => array('title', 'editor', 'thumbnail', 'excerpt'),
            'menu_icon' => 'dashicons-edit',
            'rewrite' => array('slug' => 'blog'),
        )
    );
}
add_action('init', 'create_blog_post_type');
add_theme_support('post-thumbnails');
// ========== CAROUSEL ADMIN MENU (UPLOAD IMAGES DIRECTLY) ==========

// Add admin menu
function okahana_carousel_admin_menu() {
    add_menu_page(
        'カルーセル設定',
        'カルーセル設定',
        'manage_options',
        'okahana-carousel',
        'okahana_carousel_admin_page',
        'dashicons-images-alt2',
        25
    );
}
add_action('admin_menu', 'okahana_carousel_admin_menu');

// Register settings
function okahana_carousel_register_settings() {
    for($i = 1; $i <= 5; $i++) {
        register_setting('okahana_carousel_group', 'carousel_1_img_' . $i);
        register_setting('okahana_carousel_group', 'carousel_2_img_' . $i);
    }
}
add_action('admin_init', 'okahana_carousel_register_settings');

// Admin page HTML
function okahana_carousel_admin_page() {
    ?>
    <div class="wrap">
        <h1>カルーセル画像設定</h1>
        <form method="post" action="options.php">
            <?php settings_fields('okahana_carousel_group'); ?>
            <?php do_settings_sections('okahana_carousel_group'); ?>
            
            <h2>カルーセル1 (上段)</h2>
            <table class="form-table">
                <?php for($i = 1; $i <= 5; $i++): 
                    $img_id = 'carousel_1_img_' . $i;
                    $img_url = get_option($img_id, '');
                ?>
                <tr>
                    <th scope="row">画像 <?php echo $i; ?></th>
                    <td>
                        <input type="text" name="<?php echo $img_id; ?>" id="<?php echo $img_id; ?>" value="<?php echo esc_url($img_url); ?>" class="regular-text" />
                        <input type="button" class="button carousel-upload-btn" data-target="<?php echo $img_id; ?>" value="画像をアップロード" />
                        <br><span class="description">画像をアップロードするか、URLを直接入力してください</span>
                        <?php if($img_url): ?>
                            <br><img src="<?php echo esc_url($img_url); ?>" style="max-width:150px; margin-top:10px;" />
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endfor; ?>
            </table>
            
            <h2>カルーセル2 (下段)</h2>
            <table class="form-table">
                <?php for($i = 1; $i <= 5; $i++): 
                    $img_id = 'carousel_2_img_' . $i;
                    $img_url = get_option($img_id, '');
                ?>
                <tr>
                    <th scope="row">画像 <?php echo $i; ?></th>
                    <td>
                        <input type="text" name="<?php echo $img_id; ?>" id="<?php echo $img_id; ?>" value="<?php echo esc_url($img_url); ?>" class="regular-text" />
                        <input type="button" class="button carousel-upload-btn" data-target="<?php echo $img_id; ?>" value="画像をアップロード" />
                        <br><span class="description">画像をアップロードするか、URLを直接入力してください</span>
                        <?php if($img_url): ?>
                            <br><img src="<?php echo esc_url($img_url); ?>" style="max-width:150px; margin-top:10px;" />
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endfor; ?>
            </table>
            
            <?php submit_button(); ?>
        </form>
    </div>
    
    <script>
    jQuery(document).ready(function($){
        $('.carousel-upload-btn').click(function(e){
            e.preventDefault();
            var targetField = $(this).data('target');
            var customUploader = wp.media({
                title: '画像を選択',
                button: { text: '画像を選択' },
                multiple: false
            });
            customUploader.on('select', function() {
                var attachment = customUploader.state().get('selection').first().toJSON();
                $('#' + targetField).val(attachment.url);
            });
            customUploader.open();
        });
    });
    </script>
    <?php
}

// Load media uploader scripts
function okahana_carousel_admin_scripts($hook) {
    if($hook != 'toplevel_page_okahana-carousel') {
        return;
    }
    wp_enqueue_media();
    wp_enqueue_script('jquery');
}
add_action('admin_enqueue_scripts', 'okahana_carousel_admin_scripts');

// Helper functions to get images in front-end
function okahana_get_carousel_1_images() {
    $images = array();
    for($i = 1; $i <= 5; $i++) {
        $img = get_option('carousel_1_img_' . $i);
        if($img) {
            $images[] = $img;
        }
    }
    return $images;
}

function okahana_get_carousel_2_images() {
    $images = array();
    for($i = 1; $i <= 5; $i++) {
        $img = get_option('carousel_2_img_' . $i);
        if($img) {
            $images[] = $img;
        }
    }
    return $images;
}
?>