<?php
/**
 * Define theme constants
 */
$theme = wp_get_theme();
define( 'THEME_VERSION', $theme->Version ); //gets version written in style.css
define( 'ASSETS_URI', get_template_directory_uri() . '/assets');
define( 'ADDONS_URI', get_template_directory_uri() . '/add-ons' );

/**
 * Load theme essentials
 */
require_once get_template_directory() . '/inc/admin/admin-init.php';
require_once get_template_directory() . '/inc/admin/tt-export-import.php';
require_once get_template_directory() . '/inc/widgets/tt-register-widgets.php';
require_once get_template_directory() . '/inc/shortcodes/tt-shortcodes.php';
require_once get_template_directory() . '/inc/custom-functions/tt-campaigns.class.php';
require_once get_template_directory() . '/inc/custom-functions/custom-functions.php';
require_once get_template_directory() . '/inc/custom-functions/tt-case-studies.php';
require_once get_template_directory() . '/inc/update-locations/locations-updater.php';
require_once get_template_directory() . '/add-ons/maps/wp/config.php';
require_once get_template_directory() . '/inc/template-tags.php';
require_once get_template_directory() . '/inc/customizer.php';
require_once get_template_directory() . '/inc/custom-functions/tt-linkedin.php';
require_once get_template_directory() . '/inc/tt-language-landing/tt-language-landing.php';

add_action('after_setup_theme', 'theme_require_essentials');
function theme_require_essentials() {
    require_once(__DIR__ . '/vendor/autoload.php'); // Composer load
}

/**
 * Initialize Campaigns
 */
$tt_campaigns = new TT_Campaigns();

/**
 * Trade Tracker theme only works in WordPress 4.4 or later.
 */
if ( version_compare( $GLOBALS['wp_version'], '4.4-alpha', '<' ) ) {
    require_once get_template_directory() . '/inc/back-compat.php';
}

if ( ! function_exists( 'tradetracker_setup' ) ) :
    /**
     * Sets up theme defaults and registers support for various WordPress features.
     *
     * Note that this function is hooked into the after_setup_theme hook, which
     * runs before the init hook. The init hook is too late for some features, such
     * as indicating support for post thumbnails.
     *
     * Create your own tradetracker_setup() function to override in a child theme.
     *
     * @since Trade Tracker 1.0
     */
    add_action( 'after_setup_theme', 'tradetracker_setup' );
    function tradetracker_setup() {
        /*
         * Make theme available for translation.
         * Translations can be filed at WordPress.org. See: https://translate.wordpress.org/projects/wp-themes/tradetracker
         * If you're building a theme based on Trade Tracker, use a find and replace
         * to change 'tradetracker' to the name of your theme in all the template files
         */
        load_theme_textdomain( 'tradetracker' );

        // Add default posts and comments RSS feed links to head.
        add_theme_support( 'automatic-feed-links' );

        /*
         * Let WordPress manage the document title.
         * By adding theme support, we declare that this theme does not use a
         * hard-coded <title> tag in the document head, and expect WordPress to
         * provide it for us.
         */
        add_theme_support( 'title-tag' );

        /*
         * Enable support for custom logo.
         *
         *  @since Trade Tracker 1.2
         */
        add_theme_support( 'custom-logo', array(
            'height'      => 240,
            'width'       => 240,
            'flex-height' => true,
        ) );

        /*
         * Enable support for Post Thumbnails on posts and pages.
         *
         * @link http://codex.wordpress.org/Function_Reference/add_theme_support#Post_Thumbnails
         */
        add_theme_support( 'post-thumbnails' );
        set_post_thumbnail_size( 1200, 9999 );

        // This theme uses wp_nav_menu() in two locations.
        register_nav_menus( array(
            'primary'            => __( 'Primary Menu', 'tradetracker' ),
            'footer-advertisers' => __( 'Footer Advertisers Menu ', 'tradetracker' ),
            'footer-publishers'  => __( 'Footer Publishers Menu ', 'tradetracker' ),
            'footer-support'     => __( 'Footer Support Menu ', 'tradetracker' ),
            'footer-agencies'    => __( 'Footer Agencies Menu ', 'tradetracker' ),
            'footer-tt'          => __( 'Footer TradeTracker.com Menu ', 'tradetracker' ),
            'social'             => __( 'Social Links Menu', 'tradetracker' ),
        ) );

        /*
         * Switch default core markup for search form, comment form, and comments
         * to output valid HTML5.
         */
        add_theme_support( 'html5', array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
        ) );

        /*
         * Enable support for Post Formats.
         *
         * See: https://codex.wordpress.org/Post_Formats
         */
        add_theme_support( 'post-formats', array(
            'aside',
            'image',
            'video',
            'quote',
            'link',
            'gallery',
            'status',
            'audio',
            'chat',
        ) );

        add_post_type_support( 'page', 'excerpt' );

        /*
         * This theme styles the visual editor to resemble the theme style,
         * specifically font, colors, icons, and column width.
         */
        add_editor_style( array( 'css/editor-style.css', tradetracker_fonts_url() ) );

        // Indicate widget sidebars can use selective refresh in the Customizer.
        add_theme_support( 'customize-selective-refresh-widgets' );
    }
endif; // tradetracker_setup

/**
 * Sets the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 *
 * @since Trade Tracker 1.0
 */
add_action( 'after_setup_theme', 'tradetracker_content_width', 0 );
function tradetracker_content_width() {
    $GLOBALS['content_width'] = apply_filters( 'tradetracker_content_width', 840 );
}

add_action( 'wpcf7_autop_or_not', '__return_false' );

/**
 * Registers a widget area.
 *
 * @link https://developer.wordpress.org/reference/functions/register_sidebar/
 *
 * @since Trade Tracker 1.0
 */
add_action( 'widgets_init', 'tradetracker_widgets_init' );
function tradetracker_widgets_init() {
    register_sidebar( array(
        'name'          => sprintf( __( 'News Sidebar' ), 'tradetracker' ),
        'id'            => "news-sidebar",
        'description'   => 'Sidebar displayed on single article page',
        'class'         => 'left-sidebar',
        'before_widget' => '<li id="%1$s" class="widget %2$s">',
        'after_widget'  => "</li>\n",
        'before_title'  => '<h2 class="widgettitle">',
        'after_title'   => "</h2>\n",
    ) );

    register_sidebar( array(
        'name'          => __( 'Blog Sidebar', 'tradetracker' ),
        'id'            => 'sidebar-main',
        'description'   => __( 'This is the widgetized sidebar.', 'tradetracker' ),
        'before_widget' => '<div id="" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<p class="lined-section widget-title"><span><span>',
        'after_title'   => '</span></span></p>'
    ) );

    register_sidebar( array(
        'name'          => __( 'Sidebar', 'tradetracker' ),
        'id'            => 'sidebar-1',
        'description'   => __( 'Add widgets here to appear in your sidebar.', 'tradetracker' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Content Bottom 1', 'tradetracker' ),
        'id'            => 'sidebar-2',
        'description'   => __( 'Appears at the bottom of the content on posts and pages.', 'tradetracker' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Content Bottom 2', 'tradetracker' ),
        'id'            => 'sidebar-3',
        'description'   => __( 'Appears at the bottom of the content on posts and pages.', 'tradetracker' ),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ) );

    register_sidebar( array(
        'name'          => __( 'Sidebar Expandable 1', 'tradetracker' ),
        'id'            => 'sidebar-exp-1',
        'description'   => __( 'Appears in the header', 'tradetracker' ),
        'before_widget' => '<div id="" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<p class="lined-section widget-title"><span><span>',
        'after_title'   => '</span></span></p>'
    ) );

    register_sidebar( array(
        'name'          => __( 'Sidebar Expandable 2', 'tradetracker' ),
        'id'            => 'sidebar-exp-2',
        'description'   => __( 'Appears in the header', 'tradetracker' ),
        'before_widget' => '<div id="" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<p class="lined-section widget-title"><span><span>',
        'after_title'   => '</span></span></p>'
    ) );

    register_sidebar( array(
        'name'          => __( 'Footer Address Sidebar', 'tradetracker' ),
        'id'            => 'sidebar-footer-address',
        'description'   => __( 'Appears in the footer', 'tradetracker' ),
        'before_widget' => '<div id="" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<p class="lined-section widget-title"><span><span>',
        'after_title'   => '</span></span></p>'
    ) );
}

if ( ! function_exists( 'tradetracker_fonts_url' ) ) :
    /**
     * Register Google fonts for Trade Tracker.
     *
     * Create your own tradetracker_fonts_url() function to override in a child theme.
     *
     * @return string Google fonts URL for the theme.
     * @since Trade Tracker 1.0
     *
     */
    function tradetracker_fonts_url() {
        $fonts_url = '';
        $fonts     = array();
        $subsets   = 'latin,latin-ext';

        /* translators: If there are characters in your language that are not supported by Merriweather, translate this to 'off'. Do not translate into your own language. */
        if ( 'off' !== _x( 'on', 'Roboto font: on or off', 'tradetracker' ) ) {
            $fonts[] = 'Roboto:400,300,400italic,500,700,900';
        }

        if ( $fonts ) {
            $fonts_url = add_query_arg( array(
                'family' => urlencode( implode( '|', $fonts ) ),
                'subset' => urlencode( $subsets ),
            ), 'https://fonts.googleapis.com/css' );
        }

        return $fonts_url;
    }
endif;

/**
 * Enqueues scripts and styles.
 *
 * @since Trade Tracker 1.0
 */
add_action( 'wp_enqueue_scripts', 'tradetracker_scripts' );
function tradetracker_scripts() {
    global $post;

    // remove core WP gutenberg styles
    wp_dequeue_style( 'wp-block-library' );

    if ( is_front_page() ) {
        wp_enqueue_script( 'tt-lazyload', ( get_template_directory_uri() . '/assets/js/tt-lazyload.min.js' ), [ ], THEME_VERSION, true );
        wp_enqueue_script( 'slide-show', ( get_template_directory_uri() . '/assets/js/slide-show.min.js' ), [ ], THEME_VERSION, true );
    }
    if ( is_single() && ! wp_is_mobile() ) {
        wp_enqueue_script( 'tt-single-post', ( get_template_directory_uri() . '/assets/js/tt-single-post.min.js' ), [ ], THEME_VERSION, true );
    }
    // wp_enqueue_style("wpvc_caro_css_and_js", ( get_template_directory_uri() . '/assets/css/carousel_style.css' ), [ ], THEME_VERSION );
    // wp_enqueue_script('wpvc_caro_css_and_js', ( get_template_directory_uri() . '/assets/js/carousel-js.js' ), [ ], THEME_VERSION, true);

    // wp_enqueue_style( 'tradetracker-style', ( get_template_directory_uri() . '/assets/css/style.css' ), [ ], THEME_VERSION );

    // Fonts
    wp_enqueue_style( 'google-fonts', ( get_template_directory_uri() . '/assets/css/google-fonts.css' ), [ ], THEME_VERSION );

    // Load the tradetracker.css
    wp_enqueue_style( 'tradetracker', ( get_template_directory_uri() . '/assets/css/tradetracker.css' ), [ ], THEME_VERSION );
    // wp_enqueue_style( 'tradetracker-modal', ( get_template_directory_uri() . '/assets/css/modal.css' ), [ ], THEME_VERSION );
    wp_enqueue_style( 'real-attribution-styles', ( get_template_directory_uri() . '/assets/css/real-attribution-styles.css' ), [ ], THEME_VERSION );

    // Theme stylesheet.
    wp_enqueue_style( 'tradetracker-style', ( get_template_directory_uri() . '/style.css' ), [ ], THEME_VERSION );

    // Load the tooltipster.css
    wp_enqueue_style( 'tooltipster', ( get_template_directory_uri() . '/assets/css/tooltipster.css' ), [ ], THEME_VERSION );

    // Load the pagescroller.skins.css
    wp_enqueue_style( 'pagescroller_skins', ( get_template_directory_uri() . '/assets/css/pagescroller.skins.css' ), [ ], THEME_VERSION );

    // Load the default_colors.css
    wp_enqueue_style( 'default_colors', ( get_template_directory_uri() . '/assets/css/default_colors.css' ), [ ], THEME_VERSION );

    // Load the revamp.css
    wp_enqueue_style('revamp', ( get_template_directory_uri() . '/assets/css/revamp.css' ), [ ], THEME_VERSION );

    // Load the jquery_fancybox.css
    wp_enqueue_style( 'jquery_fancybox', ( get_template_directory_uri() . '/assets/css/jquery.fancybox.css' ), [ ], THEME_VERSION );

    // Glider slider
    wp_enqueue_style( 'glider', ( get_template_directory_uri() . '/assets/css/glider.min.css' ), [ ], THEME_VERSION );
    wp_register_script( 'glider', ( get_template_directory_uri() . '/assets/js/glider.min.js' ), [ ], THEME_VERSION, true );
    wp_register_script( 'tt-slider', ( get_template_directory_uri() . '/assets/js/tt-slider.min.js' ), [ 'glider' ], THEME_VERSION, true );

    // Load the Internet Explorer specific stylesheet.
    wp_enqueue_style( 'tradetracker-ie', ( get_template_directory_uri() . '/assets/css/ie.css' ), [ 'tradetracker-style' ], THEME_VERSION );
    wp_style_add_data( 'tradetracker-ie', 'conditional', 'lt IE 10' );

    // Load the Internet Explorer 8 specific stylesheet.
    wp_enqueue_style( 'tradetracker-ie8', ( get_template_directory_uri() . '/assets/css/ie8.css' ), [ 'tradetracker-style' ], THEME_VERSION );
    wp_style_add_data( 'tradetracker-ie8', 'conditional', 'lt IE 9' );

    // Load the Internet Explorer 7 specific stylesheet.
    wp_enqueue_style( 'tradetracker-ie7', ( get_template_directory_uri() . '/assets/css/ie7.css' ), [ 'tradetracker-style' ], THEME_VERSION );
    wp_style_add_data( 'tradetracker-ie7', 'conditional', 'lt IE 8' );

    // Load the html5 shiv.
    wp_enqueue_script( 'tradetracker-html5', ( get_template_directory_uri() . '/assets/js/html5.min.js' ), [ ], THEME_VERSION, true );
    wp_script_add_data( 'tradetracker-html5', 'conditional', 'lt IE 9' );

    wp_enqueue_script( 'tradetracker-skip-link-focus-fix', ( get_template_directory_uri() . '/assets/js/skip-link-focus-fix.min.js' ), [ ], THEME_VERSION, true );
    // wp_enqueue_script('wow-js', ( get_template_directory_uri() . '/assets/js/wow.js' ), [ ], THEME_VERSION, true);

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }

    if ( is_singular() && wp_attachment_is_image() ) {
        wp_enqueue_script( 'tradetracker-keyboard-image-navigation', ( get_template_directory_uri() . '/assets/js/keyboard-image-navigation.js' ), [ 'jquery' ], THEME_VERSION, true );
    }

    // wp_enqueue_script( 'tradetracker-script', ( get_template_directory_uri() . '/assets/js/functions.min.js' ), [ 'jquery', 'wp-util' ], THEME_VERSION, true );
    wp_enqueue_script('tradetracker-script', ( get_template_directory_uri() . '/assets/js/functions.js' ), [ 'jquery','wp-util' ], THEME_VERSION, true);

    /* Temp fix for staging. Replace image url if it is from s3 bucket */
    if ( site_url() == "https://wp-staging.tradetracker.net" ) {
        $script = 'setInterval(function () {
        jQuery("img").each(function (index, element) {
            if ( jQuery(element).attr("src").includes("assets.tradetracker.com") ) {
                jQuery(element).attr("src", jQuery(element).attr("src").replace("assets.tradetracker.com","d146xfcjrjgsxg.cloudfront.net") );
            }
        });
    }, 500);';
        wp_add_inline_script( 'tradetracker-script', $script );
    }

    wp_enqueue_script( 'jquery-scrollTo', ( get_template_directory_uri() . '/assets/js/jquery.scrollTo.js' ), [ ], THEME_VERSION, true );
    // wp_enqueue_script('jquery-fancybox-pack', ( get_template_directory_uri() . '/assets/js/jquery.fancybox.pack.js' ), [ ], THEME_VERSION, true);
    wp_enqueue_script( 'jquery_pagescroller', ( get_template_directory_uri() . '/assets/js/jquery.pagescroller.js' ), [ ], THEME_VERSION, true );
    wp_enqueue_script( 'jquery_easing', ( get_template_directory_uri() . '/assets/js/jquery.easing.js' ), [ ], THEME_VERSION, true );
    // nivo-slider
    // wp_enqueue_script('api', ( get_template_directory_uri() . '/assets/js/api.min.js' ), ['jquery'], THEME_VERSION, true);
    wp_register_script( 'ttclient', ( get_template_directory_uri() . '/assets/js/ttclient.js' ), [ ], THEME_VERSION, true );
    wp_enqueue_script( 'ttclient' );
    wp_enqueue_script( 'plugins', ( get_template_directory_uri() . '/assets/js/plugins.js' ), [ 'jquery' ], THEME_VERSION, true );
    wp_enqueue_script( 'main', ( get_template_directory_uri() . '/assets/js/main.js' ), [ 'jquery', 'glider' ], THEME_VERSION, true );
    // wp_enqueue_script( 'form-js', ( get_template_directory_uri() . '/assets/js/form.js' ), [ 'jquery' ], THEME_VERSION, true );

    if ( $post->post_name == "campaigns" ) {
        wp_enqueue_style( 'off-canvas-menu', ( get_template_directory_uri() . '/assets/css/off-canvas-menu.css' ), [ ], THEME_VERSION );
        wp_enqueue_style( 'tt-campaigns', ( get_template_directory_uri() . '/assets/css/tt-campaigns.css' ), [ ], THEME_VERSION );

        wp_enqueue_script( 'off-canvas-menu', ( get_template_directory_uri() . '/assets/js/off-canvas-menu.min.js' ), [ ], THEME_VERSION, true );
        wp_enqueue_script( 'ish-tooltipster', ( get_template_directory_uri() . '/assets/js/ish_jquery.tooltipster.min.js' ), [ ], THEME_VERSION, true );
        // wp_enqueue_script( 'tt-campaigns', ( get_template_directory_uri() . '/assets/js/tt-campaigns.min.js' ), [ 'jquery' ], THEME_VERSION, true );
        wp_enqueue_script( 'tt-campaigns', ( get_template_directory_uri() . '/assets/js/tt-campaigns.js' ), [ 'jquery' ], THEME_VERSION, true );
    } else if ( $post->post_name == "real-attribution" || $post->post_name == "mobile-metrics" ) {
        wp_enqueue_script( 'tt-ra-js', ( get_template_directory_uri() . '/assets/js/tt-ra.min.js' ), [ 'jquery' ], THEME_VERSION, true );
    } else {
        wp_enqueue_script( 'ish-tooltipster', ( get_template_directory_uri() . '/assets/js/ish_jquery.tooltipster.min.js' ), [ ], THEME_VERSION, true );
        wp_enqueue_script( 'flexsliders', ( get_template_directory_uri() . '/assets/js/jquery.flexslider-min.js' ), [ 'jquery' ], THEME_VERSION, true );
    }

    function raFormLinks() {
        global $tt_options_backend;

        return array(
            'terms'   => array(
                'text' => __( 'Terms of Service', 'tt_subscribe_modal' ),
                'link' => apply_filters(
                    'wpml_permalink',
                    get_permalink( $tt_options_backend['tap-terms'] ),
                    defined( "ICL_LANGUAGE_CODE" ) ? ICL_LANGUAGE_CODE : null
                )
            ),
            'privacy' => array(
                'text' => __( 'Privacy Policy', 'tt_subscribe_modal' ),
                'link' => apply_filters(
                    'wpml_permalink',
                    get_permalink( $tt_options_backend['tap-privacy'] ),
                    defined( "ICL_LANGUAGE_CODE" ) ? ICL_LANGUAGE_CODE : null
                )
            ),
        );
    }

    wp_localize_script( 'tradetracker-script', "raFormLinks", raFormLinks() );

    $inline_script = array(
        "success" => array(
            'title'    => __( "Thanks for reaching out!", 'tt_subscribe_modal' ),
            'subtitle' => __( "Please check your inbox now.", 'tt_subscribe_modal' ),
            'image'    => __( "data:image/svg+xml;base64,PHN2ZyBoZWlnaHQ9IjE1NyIgdmlld0JveD0iMCAwIDE1NyAxNTciIHdpZHRoPSIxNTciIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiPjxkZWZzPjxwYXRoIGlkPSJhIiBkPSJtNTkuMjM0IDctMzIuMzEyIDMyLjMxMi0xNi4xNTYtMTYuMTU2LTEwLjc2NiAxMC43NjYgMjYuOTIyIDI2LjkyMiA0My4wNzgtNDMuMDc4eiIvPjxtYXNrIGlkPSJiIiBmaWxsPSIjZmZmIj48dXNlIGZpbGw9IiNmZmYiIGZpbGwtcnVsZT0iZXZlbm9kZCIgeGxpbms6aHJlZj0iI2EiLz48L21hc2s+PC9kZWZzPjxnIGZpbGw9Im5vbmUiIGZpbGwtcnVsZT0iZXZlbm9kZCI+PGNpcmNsZSBjeD0iNzguNSIgY3k9Ijc4LjUiIHI9IjczIiBzdHJva2U9IiMyYWI1NDUiIHN0cm9rZS13aWR0aD0iMTEiLz48ZyBmaWxsLXJ1bGU9ImV2ZW5vZGQiIHRyYW5zZm9ybT0idHJhbnNsYXRlKDQ0IDQ0KSI+PHVzZSBmaWxsPSIjZmZmIiB4bGluazpocmVmPSIjYSIvPjxnIGZpbGw9IiMzM2IzNGIiIG1hc2s9InVybCgjYikiPjxwYXRoIGQ9Im0wIDBoNTA0djUwNGgtNTA0eiIgdHJhbnNmb3JtPSJ0cmFuc2xhdGUoLTIxNyAtMjE3KSIvPjwvZz48L2c+PC9nPjwvc3ZnPg==" ),
            'close'    => __( "Close", 'tt_subscribe_modal' )
        ),
        "fail"    => array(
            'title'    => __( "Thanks for reaching out!", 'tt_subscribe_modal' ),
            'subtitle' => __( "Please check your inbox now.", 'tt_subscribe_modal' ),
            'image'    => __( "data:image/svg+xml;base64,PHN2ZyBoZWlnaHQ9IjE1NyIgdmlld0JveD0iMCAwIDE1NyAxNTciIHdpZHRoPSIxNTciIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyIgeG1sbnM6eGxpbms9Imh0dHA6Ly93d3cudzMub3JnLzE5OTkveGxpbmsiPjxkZWZzPjxwYXRoIGlkPSJhIiBkPSJtMTAuMjQ1IDAtOS44NjQgOS45IDI1LjE0MSAyNS4xNC0yNS41MjIgMjUuNTIyIDkuODk2IDkuODk2IDI1LjUyMi0yNS41MjYgMjQuNjkgMjQuNzIyIDkuODkyLTkuODYtMjQuNzE4LTI0LjcyMyAyNC4wNTQtMjQuMDU3LTkuODkyLTkuODk2LTI0LjA1OCAyNC4wNTd6Ii8+PG1hc2sgaWQ9ImIiIGZpbGw9IiNmZmYiPjx1c2UgZmlsbD0iI2ZmZiIgZmlsbC1ydWxlPSJldmVub2RkIiB4bGluazpocmVmPSIjYSIvPjwvbWFzaz48L2RlZnM+PGcgZmlsbD0ibm9uZSIgZmlsbC1ydWxlPSJldmVub2RkIj48Y2lyY2xlIGN4PSI3OC41IiBjeT0iNzguNSIgcj0iNzMiIHN0cm9rZT0iI2VmM2MyMyIgc3Ryb2tlLXdpZHRoPSIxMSIvPjxnIHRyYW5zZm9ybT0idHJhbnNsYXRlKDQ0IDQ0KSI+PHVzZSBmaWxsPSIjZjQ0MzM2IiB4bGluazpocmVmPSIjYSIvPjxnIGZpbGw9IiNlZjNjMjMiIG1hc2s9InVybCgjYikiPjxwYXRoIGQ9Im0tMjE3LTIxN2g1MDR2NTA0aC01MDR6Ii8+PC9nPjwvZz48L2c+PC9zdmc+" ),
            'close'    => __( "Close", 'tt_subscribe_modal' )
        )
    );
    wp_localize_script( 'tradetracker-script', "raFormNotifications", $inline_script );

    /** Localize Scripts */
    $php_array                              = array(
        'admin_ajax' => admin_url( 'admin-ajax.php' ),
        'js_uri'     => get_template_directory_uri() . '/assets/js',
        'assets_uri' => ASSETS_URI,
        'colors'     => array()
    );
    $php_array['login_status_fail_string']  = __( 'Unable to retrieve status.', 'tradetracker' );
    $php_array['login_request_fail_string'] = __( 'Unable to process request, try again at a later moment.', 'tradetracker' );
    $php_array['login_logged_string']       = __( 'Logged in as', 'tradetracker' );
    $php_array['login_software_string']     = __( 'Go to the software', 'tradetracker' );
    $php_array['login_logout_string']       = __( 'Log out', 'tradetracker' );
    $php_array['top_nav_resp_menu_btn']     = __( 'Open menu', 'tradetracker' );
    $php_array['user_dashboard']            = __( 'Dashboard', 'tradetracker' );
    $php_array['secondary_nav_type']        = 'iconNav';
    $php_array['secondary_nav_position']    = 'right';

    $jsLocales = array(
        'en'    => 'en_GB',
        'uk'    => 'en_GB',
        'gb'    => 'en_GB',
        'be-fr' => 'fr_BE',
        'befr'  => 'fr_BE',
        'be-nl' => 'nl_BE',
        'benl'  => 'nl_BE',
        'be'    => 'nl_BE',
        'nl'    => 'nl_NL',
        'de'    => 'de_DE',
        'dk'    => 'da_DK',
        'es'    => 'es_ES',
        'fi'    => 'fi_FI',
        'fr'    => 'fr_FR',
        'it'    => 'it_IT',
        'no'    => 'nb_NO',
        'pl'    => 'pl_PL',
        'se'    => 'sv_SE',
        'ru'    => 'ru_RU',
        'ae'    => 'en_AE',
        'mx'    => 'es_MX',
        'cz'    => 'cs_CZ',
        'br'    => 'pt_BR',
    );

    if ( defined( "ICL_LANGUAGE_CODE" ) ) {
        $lang_url                  = ( ICL_LANGUAGE_CODE == 'en' ) ? 'gb' : ICL_LANGUAGE_CODE;
        $php_array['lang_company'] = ( ICL_LANGUAGE_CODE == 'en' ) ? '' : ICL_LANGUAGE_CODE;
        $php_array['lang_url']     = $lang_url;
        $php_array['locale']       = $jsLocales[ ICL_LANGUAGE_CODE ];;
    }

    wp_localize_script( 'main', 'iyb_globals', $php_array );
    wp_localize_script( 'plugins', 'iyb_globals', $php_array );

    wp_localize_script( 'tradetracker-script', 'screenReaderText', array(
        'expand'   => __( 'expand child menu', 'tradetracker' ),
        'collapse' => __( 'collapse child menu', 'tradetracker' ),
    ) );

    wp_enqueue_style( 'animate-css', ( get_template_directory_uri() . '/assets/css/animate.css' ), [ ], THEME_VERSION );
    wp_enqueue_style( 'tt-bootstrap', ( get_template_directory_uri() . '/assets/css/bootstrap.css' ), [ ], THEME_VERSION );
    // wp_enqueue_script('tt-bootstrap-js', ( get_template_directory_uri() . '/assets/js/bootstrap.min.js' ), [ ], THEME_VERSION, true );
    wp_enqueue_style( 'twitter-bootstrap-grid-css', ( get_template_directory_uri() . '/assets/css/bootstrap-grid.min.css' ), [ ], THEME_VERSION );
}

/**
 * Cookie Consent add to footer
 */
add_action( 'wp_footer', 'cookie_consent' );
function cookie_consent() {
    global $tt_options_backend;

    // $tt_options_backend['cookie-descriptions'] = __('TradeTracker uses cookies. If you continue on our website, you agree with it {{placing cookies and processing this data}} by us and our partners.','tradetracker-cookie');

    if ( $tt_options_backend['cookie-switch'] && $tt_options_backend['cookie-descriptions'] ) {
        if ( preg_match( '/{{.*}}/m', $tt_options_backend['cookie-descriptions'], $matches ) ) {
            $the_link_text = trim( $matches[0], '{}' );

            if ( function_exists( 'wpml_object_id_filter' ) ) {
                $the_link_href = get_permalink( apply_filters( 'wpml_object_id', $tt_options_backend['cookie-description-page'], 'page', true ) );
            } else {
                $the_link_href = get_permalink( $tt_options_backend['cookie-description-page'] );
            }

            $the_link                                  = "<a target='_blank' href='$the_link_href'>$the_link_text</a>";
            $tt_options_backend['cookie-descriptions'] = trim( preg_replace( '/{{.*}}/', $the_link, $tt_options_backend['cookie-descriptions'] ) );
        } else {
            // Handle the case where the pattern is not found
        }

        echo "<div id='tt-cookie-window'>
                <div id='tt-cookie-window-content'>
                    <div id='tt-cookie-window-info' class='tt-cookie-hidden'>
                        <div class='tt-window-info'>
                            {$tt_options_backend['cookie-descriptions']}
                        </div>
                    </div>
                </div>
                <span id='tt-cookie-buttonOk' class='tt-cookie-button'><img src='" . ASSETS_URI . "/img/close-icon.svg' alt='cookie-close' title='cookie-close' class='tt-close' /></span>
             </div>";
    }
}

/**
 * Add Cookie Consent script
 */
add_action( 'wp_enqueue_scripts', 'cookie_consent_script' );
function cookie_consent_script() {
    global $tt_options_backend;

    if ( $tt_options_backend['cookie-switch'] ) {
        wp_enqueue_style( 'tt-cookie-consent', ( ASSETS_URI . '/css/cookie-consent.css' ), [ ], THEME_VERSION );
        wp_enqueue_script( 'tt-cookie-consent', ( ASSETS_URI . '/js/cookie-consent.js' ), [ 'jquery' ], THEME_VERSION, true );
    }
}

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 *
 * @return array (Maybe) filtered body classes.
 * @since Trade Tracker 1.0
 *
 */
add_filter( 'body_class', 'tradetracker_body_classes' );
function tradetracker_body_classes( $classes ) {
    // Adds a class of custom-background-image to sites with a custom background image.
    $classes[] = 'unboxed';
    if ( get_background_image() ) {
        $classes[] = 'custom-background-image';
    }

    // Adds a class of group-blog to sites with more than 1 published author.
    if ( is_multi_author() ) {
        $classes[] = 'group-blog';
    }

    // Adds a class of no-sidebar to sites without active sidebar.
    if ( ! is_active_sidebar( 'sidebar-1' ) ) {
        $classes[] = 'no-sidebar';
    }

    // Adds a class of hfeed to non-singular pages.
    if ( ! is_singular() ) {
        $classes[] = 'hfeed';
    }

    return $classes;
}

/**
 * Trade Tracker functions and definitions
 *
 */

//add_action( 'wp_footer', 'appendGenerateTemplates' );
function appendGenerateTemplates() {
    echo "
        <script id=\"tmpl-wpcf7-custom-response-output\">
            <div class=\"wpcf7-custom-response-output\">
                <div class=\"success-wrap\">
                    <div class=\"success-title\">{{data.title}}</div><span class=\"success-close-cross\"></span>
                    <div class=\"success-subtitle\">{{data.subtitle}}</div>
                    <div class=\"success-image\"><img src=\"{{data.image}}\"></div>
                        <a href=\"#\" class=\"success-close form-btn form-btn-style-one\">{{data.close}}</a>
                    </div>
                </div>
            </div>
        </script>
    ";
}

/*
 *  Get terms list by taxonomoy
 *
 * */
function attr_get_terms_list( $taxonomy ) {
    $categories_array = array( __( 'All Categories', 'attribution' ) => '' );
    $category_list    = get_terms( $taxonomy, array( 'hide_empty' => false ) );

    if ( is_array( $category_list ) && ! empty( $category_list ) ) {
        foreach ( $category_list as $category_details ) {
            $begin                                                                                    = __( ' (ID: ', 'attribution' );
            $end                                                                                      = __( ')', 'attribution' );
            $categories_array[ $category_details->name . $begin . $category_details->term_id . $end ] = $category_details->term_id;
        }
    }

    return $categories_array;
}

/*
 *  Get all post types
 *
 * */
function attr_get_all_post_types() {
    $args = array(
        'public'   => true,
        '_builtin' => false
    );

    $cpt_array = array( __( 'All Custom Posts', 'attribution' ) => '' );
    $output    = 'objects'; // names or objects, note names is the default
    $operator  = 'and'; // 'and' or 'or'

    $post_types = get_post_types( $args, $output, $operator );

    foreach ( $post_types as $type => $post_type ) {
        $begin                                                             = __( ' (Slug: ', 'attribution' );
        $end                                                               = __( ')', 'attribution' );
        $cpt_array[ $post_type->label . $begin . $post_type->slug . $end ] = $post_type->slug;
    }

    return $cpt_array;
}

/*
 *  Get term by field i.e name or slug
 *
 * */
function attr_term_by_field( $term_id, $taxonomy, $field = 'name' ) {
    $term = get_term( $term_id, $taxonomy, 'ARRAY_A' );

    if ( ! empty( $term ) && ! is_wp_error( $term ) ) {
        return $term[ $field ];
    }
}

/**
 * Remove RTL for AR
 */
add_filter( 'language_attributes', 'remove_rtl_for_ar', 10, 2 );
function remove_rtl_for_ar( $output ) {
    if ( 'ar' == get_bloginfo( 'language' ) ) {
        $output = str_replace( 'rtl', 'ltr', $output );
    }

    return $output;
}

/**
 * Remove ar slug from RTL languages list
 *
 * @param $codes
 *
 * @return $codes
 */
add_filter( 'wpml_rtl_languages_codes', 'remove_ar_rtl' );
function remove_ar_rtl( $codes ) {
    $ar_pos = array_search( 'ar', $codes );
    unset( $codes[ $ar_pos ] );

    return $codes;
}

/**
 * Converts a HEX value to RGB.
 *
 * @param string $color The original color, in 3- or 6-digit hexadecimal form.
 *
 * @return array Array containing RGB (red, green, and blue) values for the given
 *               HEX code, empty array otherwise.
 * @since Trade Tracker 1.0
 *
 */
function tradetracker_hex2rgb( $color ) {
    $color = trim( $color, '#' );

    if ( strlen( $color ) === 3 ) {
        $r = hexdec( substr( $color, 0, 1 ) . substr( $color, 0, 1 ) );
        $g = hexdec( substr( $color, 1, 1 ) . substr( $color, 1, 1 ) );
        $b = hexdec( substr( $color, 2, 1 ) . substr( $color, 2, 1 ) );
    } else if ( strlen( $color ) === 6 ) {
        $r = hexdec( substr( $color, 0, 2 ) );
        $g = hexdec( substr( $color, 2, 2 ) );
        $b = hexdec( substr( $color, 4, 2 ) );
    } else {
        return array();
    }

    return array( 'red' => $r, 'green' => $g, 'blue' => $b );
}

/**
 * Add custom image sizes attribute to enhance responsive image functionality
 * for content images
 *
 * @param string $sizes A source size value for use in a 'sizes' attribute.
 * @param array $size Image size. Accepts an array of width and height
 *                      values in pixels (in that order).
 *
 * @return string A source size value for use in a content image 'sizes' attribute.
 * @since Trade Tracker 1.0
 *
 */
add_filter( 'wp_calculate_image_sizes', 'tradetracker_content_image_sizes_attr', 10, 2 );
function tradetracker_content_image_sizes_attr( $sizes, $size ) {
    $width = $size[0];

    840 <= $width && $sizes = '(max-width: 709px) 85vw, (max-width: 909px) 67vw, (max-width: 1362px) 62vw, 840px';

    if ( 'page' === get_post_type() ) {
        840 > $width && $sizes = '(max-width: ' . $width . 'px) 85vw, ' . $width . 'px';
    } else {
        840 > $width && 600 <= $width && $sizes = '(max-width: 709px) 85vw, (max-width: 909px) 67vw, (max-width: 984px) 61vw, (max-width: 1362px) 45vw, 600px';
        600 > $width && $sizes = '(max-width: ' . $width . 'px) 85vw, ' . $width . 'px';
    }

    return $sizes;
}

/**
 * Add custom image sizes attribute to enhance responsive image functionality
 * for post thumbnails
 *
 * @param array $attr Attributes for the image markup.
 * @param int $attachment Image attachment ID.
 * @param array $size Registered image size or flat array of height and width dimensions.
 *
 * @return string A source size value for use in a post thumbnail 'sizes' attribute.
 * @since Trade Tracker 1.0
 *
 */
add_filter( 'wp_get_attachment_image_attributes', 'tradetracker_post_thumbnail_sizes_attr', 10, 3 );
function tradetracker_post_thumbnail_sizes_attr( $attr, $attachment, $size ) {
    if ( 'post-thumbnail' === $size ) {
        is_active_sidebar( 'sidebar-1' ) && $attr['sizes'] = '(max-width: 709px) 85vw, (max-width: 909px) 67vw, (max-width: 984px) 60vw, (max-width: 1362px) 62vw, 840px';
        ! is_active_sidebar( 'sidebar-1' ) && $attr['sizes'] = '(max-width: 709px) 85vw, (max-width: 909px) 67vw, (max-width: 1362px) 88vw, 1200px';
    }

    return $attr;
}

/**
 * Modifies tag cloud widget arguments to have all tags in the widget same font size.
 *
 * @param array $args Arguments for tag cloud widget.
 *
 * @return array A new modified arguments.
 * @since Trade Tracker 1.1
 *
 */
add_filter( 'widget_tag_cloud_args', 'tradetracker_widget_tag_cloud_args' );
function tradetracker_widget_tag_cloud_args( $args ) {
    $args['largest']  = 1;
    $args['smallest'] = 1;
    $args['unit']     = 'em';

    return $args;
}

/**
 * Svg Uploader Hack
 */
// add_filter('upload_mimes', 'cc_mime_types');
// function cc_mime_types($mimes) {
//     $mimes['svg'] = 'image/svg';

//     return $mimes;
// }

if ( ! function_exists( 'getHttpResponseCode' ) ) {
    function getHttpResponseCode( string $url ): int {
        $headers = get_headers( $url );

        return substr( $headers[0], 9, 3 );
    }
}

if ( ! function_exists( 'url_exists' ) ) {
    function url_exists( $url ) {
        return curl_init( $url ) !== false;
    }
}

if ( ! function_exists( 'is_working_url' ) ) {
    function is_working_url( $url ) {
        $handle = curl_init( $url );
        curl_setopt( $handle, CURLOPT_RETURNTRANSFER, true );
        curl_setopt( $handle, CURLOPT_NOBODY, true );
        curl_exec( $handle );

        $httpCode = curl_getinfo( $handle, CURLINFO_HTTP_CODE );
        curl_close( $handle );

        if ( $httpCode >= 200 && $httpCode < 300 ) {
            return true;
        } else {
            return false;
        }
    }
}

/**
 * Add searchform to main menu
 */
if ( ! function_exists( 'tradetracker_add_search_form' ) ) {
    add_filter( 'wp_nav_menu_items', 'tradetracker_add_search_form', 10, 2 );
    function tradetracker_add_search_form( $items, $args ) {
        global $ish_options;
        $search_text = __( "Search...", "tradetracker" );

        if ( isset( $args->theme_location ) && ( 'primary' == $args->theme_location ) ) {
            $searchboxItem =
                '<li class="is-search">' .
                $args->before .
                '<form role="search" method="get" class="headersearchform" action="' . esc_url( home_url( "/" ) ) . '">
                        <label>
                            <input type="search" value="' . get_search_query() . '" name="s" class="s"
                                   placeholder="' . $search_text . '">
                        </label>
                        <button arial-label="' . $search_text . '" type="submit" class="headersearchsubmit icon-search">
                            <img arial-label="' . $search_text . '" alt="' . $search_text . '" title="' . $search_text . '" src="' . ASSETS_URI . '/img/tt_search.svg" width="18" height="18"/>
                        </button>
                </form>' .
                $args->after . '</li>';
            // $items = $items . $searchboxItem;
            $items = $items . $searchboxItem; // Order reversed to always have the search on right as last item
        }

        return $items;
    }
}

/**
 *
 */
// add_action( 'wp_footer', 'output_cookie_preferences' );
function output_cookie_preferences() {
    echo cookie_preferences();
}

function cookie_preferences() {
    global $tt_options_backend;

    $anlytics_id = $tt_options_backend['google_analytics_identifier'];

    return sprintf( "<!-- Begin TradeTracker SuperTag Code -->
        <script>
            var _TradeTrackerTagOptions = {
                t: 'a',
                s: '%s',
                chk: '%s',
                overrideOptions: {
                    cookieDirective_appearanceType: 'bar',
                    cookieDirective_barPosition: 'top',
                    cookieDirective_autoCloseTimeout: 600,
                    cookieDirective_gaIdentifier: ['" . $anlytics_id . "'],
                    cookieDirective_styleSheetURL: '" . get_stylesheet_directory_uri() . "/assets/css/cookieprefs.css'

                }
            };

            (function() {var tt = document.createElement('script'), s = document.getElementsByTagName('script')[0]; tt.setAttribute('type', 'text/javascript'); tt.setAttribute('src', '//tm.tradetracker.net/tag?t=' + _TradeTrackerTagOptions.t + '&amp;s=' + _TradeTrackerTagOptions.s + '&amp;chk=' + _TradeTrackerTagOptions.chk); s.parentNode.insertBefore(tt, s);})();
        </script>
        <!-- End TradeTracker SuperTag Code -->",
        (int) $tt_options_backend['cookie_aid'],
        $tt_options_backend['cookie_hash']
    );
}

/*
 * Pagination function
 *
 */
if ( ! function_exists( 'tradetracker_pagination' ) ) {
    function tradetracker_pagination( $pages = '', $range = 2 ) {
        $showitems = ( $range * 2 ) + 1;

        global $paged;
        if ( empty( $paged ) ) {
            $paged = 1;
        }

        if ( '' == $pages ) {
            global $wp_query;
            $pages = $wp_query->max_num_pages;

            if ( ! $pages ) {
                $pages = 1;
            }
        }

        if ( 1 != $pages ) {
            echo "<div class='pagination'>";
            if ( $paged > 2 && $paged > $range + 1 && $showitems < $pages ) {
                echo "<a href='" . get_pagenum_link( 1 ) . "'>&laquo;</a>";
            }
            if ( $paged > 1 && $showitems < $pages ) {
                echo "<a href='" . get_pagenum_link( $paged - 1 ) . "'>&lsaquo;</a>";
            }

            for ( $i = 1; $i <= $pages; $i ++ ) {
                if ( 1 != $pages && ( ! ( $i >= $paged + $range + 1 || $i <= $paged - $range - 1 ) || $pages <= $showitems ) ) {
                    echo ( $paged == $i ) ? "<span class='current'>" . $i . "</span>" : "<a href='" . get_pagenum_link( $i ) . "' class='inactive' >" . $i . "</a>";
                }
            }

            if ( $paged < $pages && $showitems < $pages ) {
                echo "<a href='" . get_pagenum_link( $paged + 1 ) . "'>&rsaquo;</a>";
            }
            if ( $paged < $pages - 1 && $paged + $range - 1 < $pages && $showitems < $pages ) {
                echo "<a href='" . get_pagenum_link( $pages ) . "'>&raquo;</a>";
            }
            echo "</div>\n";
        }
    }
}

if ( ! function_exists( 'tradetracker_get_pagination' ) ) {
    function tradetracker_get_pagination( $pages = '', $range = 2, $maxpages = 0, $paged = 1 ) {
        $showitems = ( $range * 2 ) + 1;

        if ( '' == $pages ) {
            $pages = $maxpages;

            if ( ! $pages ) {
                $pages = 1;
            }
        }

        $return = '';

        if ( 1 != $pages ) {
            $return .= "<div class='pagination'>";
            if ( $paged > 2 && $paged > $range + 1 && $showitems < $pages ) {
                $return .= "<a href='" . get_pagenum_link( 1 ) . "'>&laquo;</a>";
            }
            if ( $paged > 1 && $showitems < $pages ) {
                $return .= "<a href='" . get_pagenum_link( $paged - 1 ) . "'>&lsaquo;</a>";
            }

            for ( $i = 1; $i <= $pages; $i ++ ) {
                if ( 1 != $pages && ( ! ( $i >= $paged + $range + 1 || $i <= $paged - $range - 1 ) || $pages <= $showitems ) ) {
                    $return .= ( $paged == $i ) ? "<span class='current'>" . $i . "</span>" : "<a href='" . get_pagenum_link( $i ) . "' class='inactive' >" . $i . "</a>";
                }
            }

            if ( $paged < $pages && $showitems < $pages ) {
                $return .= "<a href='" . get_pagenum_link( $paged + 1 ) . "'>&rsaquo;</a>";
            }
            if ( $paged < $pages - 1 && $paged + $range - 1 < $pages && $showitems < $pages ) {
                $return .= "<a href='" . get_pagenum_link( $pages ) . "'>&raquo;</a>";
            }
            $return .= "</div>\n";
        }

        return $return;
    }
}

if ( ! function_exists( 'tradetracker_custom_excerpt' ) ) {
    function tradetracker_custom_excerpt( $custom_content, $limit, $search = null ) {
        $content = preg_replace( "~(?:\[/?)[^/\]]+/?\]~s", '', $custom_content );  # strip shortcodes, keep shortcode content
        $content = wp_strip_all_tags( $content, true );
        $content = preg_replace( '/\[.+\]/', '', $content );

        if ( isset( $search ) ) {
            $content = explode( ' ', $content );
            $index   = tradetracker_array_find( $search, $content );
            $start   = ( ( $index - $limit / 2 ) < 0 ) ? 0 : $index - $limit / 2;
            $content = array_slice( $content, $start, $limit );
        } else {
            $content = explode( ' ', $content, $limit );
        }

        if ( count( $content ) >= $limit ) {
            array_pop( $content );
            $content = implode( ' ', $content ) . '...';
        } else {
            $content = implode( ' ', $content );
        }
        //$content = preg_replace('/\[.+\]/','', $content);
        if ( isset( $search ) ) {
            $content = apply_filters( 'the_content', $content );
        }
        $content = str_replace( ']]>', ']]&gt;', $content );
        $content = str_replace( "&nbsp;", ' ', $content );
        $content = str_replace( "&amp;", '&', $content );
        //$content = str_ireplace($search, '<mark>' . $search . '</mark>' , $content);
        //$content = tradetracker_search_excerpt_highlight($content);

        return $content;
    }
}

if ( ! function_exists( 'tradetracker_array_find' ) ) {
    function tradetracker_array_find( $needle, $haystack ) {
        foreach ( $haystack as $key => $item ) {
            if ( stripos( $item, $needle ) !== false ) {
                return $key;
                break;
            }
        }

        return 0;
    }
}

if ( ! function_exists( 'pre' ) ) {
    function pre( $args ) {
        echo '<pre>';
        print_r( $args );
        echo '</pre>';
    }
}

if ( ! ( function_exists( 'wp_get_attachment_by_post_name' ) ) ) {
    function wp_get_attachment_by_post_name( $post_name ) {
        $args      = array(
            'post_per_page' => 1,
            'post_type'     => 'attachment',
            'name'          => trim( $post_name ),
        );
        $get_posts = new Wp_Query( $args );

        if ( $get_posts->posts[0] ) {
            return $get_posts->posts[0];
        } else {
            return false;
        }
    }
}

/**
 * SVG icons support for upload.
 */
add_filter( 'upload_mimes', 'cc_mime_types' );
function cc_mime_types( $mimes ) {
    $mimes['svg'] = 'image/svg+xml';

    return $mimes;
}

add_filter( 'excerpt_more', 'custom_excerpt_more' );
function custom_excerpt_more( $more ) {
    return '  [...]';
}

remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/**
 * Add TradeTracker settings section to General Settings page
 */
add_action( 'admin_init', 'tt_general_section' );
function tt_general_section() {
    add_settings_section(
        'tt_settings_section', // Section ID
        'TradeTracker Settings', // Section Title
        'tt_section_options_callback', // Callback
        'general' // What Page?  This makes the section show up on the General Settings Page
    );

    add_settings_field(
        'tt_hide_brand_links', // Option ID
        'Hide links in brands section', // Label
        'tt_checkbox_callback', //This is where the args go
        'general',
        'tt_settings_section', // Name of our section
        array( // The $args
            'tt_hide_brand_links',
        )
    );

    add_settings_field(
        'tt_hide_member_links',
        'Hide links "Member of" in footer',
        'tt_checkbox_callback',
        'general',
        'tt_settings_section',
        array(
            'tt_hide_member_links',
        )
    );

    add_settings_field(
        'tt_hide_nl_member_links',
        'Hide links "Member of" for NL footer',
        'tt_checkbox_callback',
        'general',
        'tt_settings_section',
        array(
            'tt_hide_nl_member_links',
        )
    );

    add_settings_field(
        'tt_presence_geo_data',
        'Update presence geo data',
        'tt_presence_geo_data',
        'general',
        'tt_settings_section',
        array()
    );

    register_setting( 'general', 'tt_hide_brand_links', 'esc_attr' );
    register_setting( 'general', 'tt_hide_member_links', 'esc_attr' );
    register_setting( 'general', 'tt_hide_nl_member_links', 'esc_attr' );
    register_setting( 'general', 'tt_presence_geo_data', 'esc_attr' );
}

/**
 * Output description to TradeTracker settings section
 */
function tt_section_options_callback() {
    echo '<p>Additional general settings</p>';
}

/**
 * Construct and output checkbox field for TradeTracker settings section
 *
 * @param $args
 */
function tt_checkbox_callback( $args ) {
    $option  = get_option( $args[0] );
    $checked = ( $option == "yes" ) ? 'checked="checked"' : '';

    echo '<input type="checkbox" id="' . $args[0] . '" name="' . $args[0] . '" value="yes" ' . $checked . ' />';
}

/**
 * Generate and output button and script for updating the presence geo data
 *
 * @param $args
 */
function tt_presence_geo_data( $args ) {
    $file_name = trailingslashit( get_stylesheet_directory() ) . "add-ons/maps/data/geo_data.json";

    if ( is_writable( $file_name ) ) {
        $button = '<button type="button" onclick="tt_update_presence_geo_data();">' . __( "Update", "tradetracker" ) . '</button><p id="tt_pgd_info"></p>';
        $script = '<script type="text/javascript">
function tt_update_presence_geo_data() {
    jQuery.ajax({
        url: "' . admin_url( 'admin-ajax.php' ) . '",
        method: "POST",
        data: {
            action: "tt_update_presence_geo_data"
        },
        success: function(response) {
            jQuery("#tt_pgd_info").text("Updated!" + response );
        },
        error: function(response) {
            jQuery("#tt_pgd_info").text("Could no update");
        }
    })
}
</script>';

        echo $button . $script;
    } else {
        echo __( "File is not writable", "tradetracker" ) . ": " . $file_name;
    }
}

/**
 * Make request to API for presence geo data that is used for homepage map
 * Save result under temporary option
 */
add_action( "wp_ajax_tt_update_presence_geo_data", "tt_update_presence_geo_data" );
add_action( 'update_presence_geo_data_cron_hook', 'tt_update_presence_geo_data' );
function tt_update_presence_geo_data() {
    $geo_data = "jsonp_callback(" . preg_replace( '/\s+/', '', file_get_contents( "https://merchant.tradetracker.com/portal/presenceGeoData" ) ) . ");";

    if ( function_exists( "gzencode" ) ) {
        $geo_data = gzencode( $geo_data );
    }

    file_put_contents( trailingslashit( get_stylesheet_directory() ) . "add-ons/maps/data/geo_data.json", $geo_data );

    wp_die();
}

if ( ! wp_next_scheduled( 'update_presence_geo_data_cron_hook' ) ) {
    wp_schedule_event( time(), 'daily', 'update_presence_geo_data_cron_hook' );
}

/**
 * Transliterate posts and pages slugs if they contain cyrillic letters
 *
 * @param $post_ID
 * @param $post
 * @param $update
 */
add_action( 'save_post', 'tt_rewrite_slug', 10, 3 );
function tt_rewrite_slug( $post_ID, $post, $update ) {
    // do nothing on auto-draft
    if ( $post->post_status == 'auto-draft' ) {
        return;
    }

    if ( ! is_cyrillic( urldecode( $post->post_name ) ) ) {
        return;
    }

    // use title, since $post->post_name might have unique numbers added
    $new_slug = sanitize_title( tt_cyrillic_to_latin( ( $post->post_title ) ) );

    if ( $new_slug == $post->post_name ) {
        return;
    }

    // unhook this function to prevent infinite looping
    remove_action( 'save_post', 'tt_rewrite_slug', 10 );

    // update the post slug (WP handles unique post slug)
    wp_update_post( array(
        'ID'        => $post_ID,
        'post_name' => $new_slug
    ) );

    // re-hook this function
    add_action( 'save_post', 'tt_rewrite_slug', 10, 3 );
}

/**
 * Transliterate cyrillic letters into latin
 *
 * @param $string
 *
 * @return string|string[]
 */
function tt_cyrillic_to_latin( $string ) {
    if ( is_wmpl() ) {
        $cyr1 = [
            "А",
            "Б",
            "В",
            "Д",
            "Ж",
            "З",
            "Й",
            "К",
            "Л",
            "М",
            "Н",
            "О",
            "П",
            "Р",
            "С",
            "Т",
            "У",
            "Ф",
            "Ц",
            "Ч",
            "Ш",
            "Ь",
            "Ю",
            "Я",
            "а",
            "б",
            "в",
            "д",
            "ж",
            "з",
            "й",
            "к",
            "л",
            "м",
            "н",
            "о",
            "п",
            "р",
            "с",
            "т",
            "у",
            "ф",
            "ц",
            "ч",
            "ш",
            "ь",
            "ю",
            "я",
        ];
        $lat1 = [
            "a",
            "b",
            "v",
            "d",
            "zh",
            "z",
            "j",
            "k",
            "l",
            "m",
            "n",
            "o",
            "p",
            "r",
            "s",
            "t",
            "u",
            "f",
            "ts",
            "ch",
            "sh",
            "",
            "yu",
            "ya",
            "a",
            "b",
            "v",
            "d",
            "zh",
            "z",
            "j",
            "k",
            "l",
            "m",
            "n",
            "o",
            "p",
            "r",
            "s",
            "t",
            "u",
            "f",
            "ts",
            "ch",
            "sh",
            "",
            "yu",
            "ya",
        ];

        switch ( ICL_LANGUAGE_CODE ) {
            case "ua":
                $cyr2 = [
                    "Г",
                    "Ґ",
                    "Е",
                    "Є",
                    "И",
                    "І",
                    "Ї",
                    "Х",
                    "Щ",
                    "г",
                    "ґ",
                    "е",
                    "є",
                    "и",
                    "і",
                    "ї",
                    "х",
                    "щ",
                ];
                $lat2 = [
                    "h",
                    "g",
                    "e",
                    "ye",
                    "y",
                    "i",
                    "yi",
                    "kh",
                    "shch",
                    "h",
                    "g",
                    "e",
                    "ye",
                    "y",
                    "i",
                    "yi",
                    "kh",
                    "shch",
                ];
                break;
            case "ru":
                $cyr2 = [
                    "Г",
                    "Е",
                    "Ё",
                    "И",
                    "Х",
                    "Щ",
                    "Ъ",
                    "Ы",
                    "Э",
                    "г",
                    "е",
                    "ё",
                    "и",
                    "х",
                    "щ",
                    "ъ",
                    "ы",
                    "э",
                ];
                $lat2 = [
                    "g",
                    "ye",
                    "yo",
                    "i",
                    "h",
                    "sch",
                    "",
                    "y",
                    "e",
                    "g",
                    "ye",
                    "yo",
                    "i",
                    "h",
                    "sch",
                    "",
                    "y",
                    "e",
                ];
                break;
            default:
                $cyr2 = [
                    "Г",
                    "Ґ",
                    "Е",
                    "Ё",
                    "Є",
                    "И",
                    "І",
                    "Ї",
                    "Х",
                    "Щ",
                    "Ъ",
                    "Ы",
                    "Э",
                    "г",
                    "ґ",
                    "е",
                    "ё",
                    "є",
                    "и",
                    "і",
                    "ї",
                    "х",
                    "щ",
                    "ъ",
                    "ы",
                    "э",
                ];
                $lat2 = [
                    "g",
                    "g",
                    "e",
                    "yo",
                    "ye",
                    "y",
                    "i",
                    "yi",
                    "h",
                    "shch",
                    "",
                    "y",
                    "e",
                    "g",
                    "g",
                    "e",
                    "yo",
                    "ye",
                    "y",
                    "i",
                    "yi",
                    "h",
                    "shch",
                    "",
                    "y",
                    "e",
                ];
        }

        $cyr = array_merge( $cyr1, $cyr2 );
        $lat = array_merge( $lat1, $lat2 );
    } else {
        $cyr = [
            "А",
            "Б",
            "В",
            "Г",
            "Ґ",
            "Д",
            "Ђ",
            "Ѓ",
            "Е",
            "Ѐ",
            "Ё",
            "Є",
            "Ж",
            "З",
            "З́",
            "Ѕ",
            "И",
            "Ѝ",
            "І",
            "Ї",
            "Й",
            "Ј",
            "К",
            "Л",
            "Љ",
            "М",
            "Н",
            "Њ",
            "О",
            "П",
            "Р",
            "С",
            "С́",
            "Т",
            "Ћ",
            "Ќ",
            "У",
            "Ў",
            "Ф",
            "Х",
            "Ц",
            "Ч",
            "Џ",
            "Ш",
            "Щ",
            "Ъ",
            "Ы",
            "Ь",
            "Э",
            "Ю",
            "Я",
            "а",
            "б",
            "в",
            "г",
            "ґ",
            "д",
            "е",
            "ё",
            "є",
            "ж",
            "з",
            "и",
            "і",
            "ї",
            "й",
            "к",
            "л",
            "м",
            "н",
            "о",
            "п",
            "р",
            "с",
            "т",
            "у",
            "ф",
            "х",
            "ц",
            "ч",
            "ш",
            "щ",
            "ъ",
            "ы",
            "ь",
            "э",
            "ю",
            "я"
        ];
        $lat = [
            "a",
            "b",
            "v",
            "h",
            "g",
            "d",
            "dz",
            "g",
            "e",
            "e",
            "yo",
            "ye",
            "zh",
            "z",
            "z",
            "dz",
            "i",
            "y",
            "i",
            "yi",
            "y",
            "j",
            "k",
            "l",
            "ly",
            "m",
            "n",
            "ny",
            "o",
            "p",
            "r",
            "s",
            "s",
            "t",
            "tsh",
            "kj",
            "u",
            "w",
            "f",
            "kh",
            "ts",
            "ch",
            "dzh",
            "sh",
            "shch",
            "",
            "y",
            "",
            "e",
            "yu",
            "ya",
            "a",
            "b",
            "v",
            "h",
            "g",
            "d",
            "e",
            "yo",
            "ye",
            "zh",
            "z",
            "i",
            "i",
            "yi",
            "y",
            "k",
            "l",
            "m",
            "n",
            "o",
            "p",
            "r",
            "s",
            "t",
            "u",
            "f",
            "kh",
            "ts",
            "ch",
            "sh",
            "shch",
            "",
            "",
            "e",
            "yu",
            "ya"
        ];
    }

    return str_replace( $cyr, $lat, $string );
}

/**
 * Check if string contains cyrillic characters
 *
 * @param $string
 *
 * @return false|int
 */
function is_cyrillic( $string ) {
    return preg_match( '/[А-Яа-яЁёІіЇїЄєҐґ]/u', $string );
}

/**
 * Check if WPML plugin is active
 *
 * @return bool
 */
function is_wmpl() {
    return is_plugin_active( "sitepress-multilingual-cms/sitepress.php" );
}

/**
 * Get data on currently active wpml language
 *
 * @return array
 */
function tt_get_active_wpml_language_data() {
    global $sitepress;

    if ( empty( $sitepress ) ) {
        return [];
    }

    $languages = $sitepress->get_ls_languages();
    $curr_lang = array();

    if ( ! empty( $languages ) ) {
        foreach ( $languages as $language ) {
            if ( ! empty( $language['active'] ) ) {
                $curr_lang = $language; // This will contain current language info.
                break;
            }
        }
    }

    return $curr_lang;
}

/**
 * Add custom fields to categories
 *
 * @param $term
 */
add_action( 'edit_category_form_fields', 'tt_add_fields_to_post_categories' );
function tt_add_fields_to_post_categories( $term ) {
    $path  = trailingslashit( get_theme_file_path() ) . "assets/icons/category-icons";
    $icon  = get_term_meta( $term->term_id, '_icon', true );
    $files = array_diff( scandir( $path ), array( '.', '..' ) );
    ?>
    <tr class="form-field">
        <th scope="row" valign="top"><label for="cat_icon"><?php _e( 'Category Icon' ); ?></label></th>
        <td>
            <select name="cat_icon" id="cat_icon">
                <?php
                foreach ( $files as $file ) :
                    $selected = ( $icon == $file ) ? ' selected="selected"' : '';
                    ?>
                    <option value="<?php echo $file; ?>"<?php echo $selected; ?>><?php echo $file; ?></option>
                <?php endforeach; ?>
            </select>
            <br/>
            <span class="description"><?php _e( 'Category Icon. Used to display on home page slider along with the post.' ); ?></span>
        </td>
    </tr>
    <?php
}

/**
 * Save custom fields on when saving categories
 */
add_action( 'edited_category', 'tt_save_post_category_fields' );
function tt_save_post_category_fields() {
    if ( isset( $_POST['cat_icon'] ) ) {
        update_term_meta( $_POST['tag_ID'], '_icon', $_POST['cat_icon'] );
    }
}

/**
 * Return url to the 'no-image' image
 *
 * @return string
 */
function tt_get_posts_default_image() {
    return "/assets/svg/icon-no-image-found.svg";
}

/**
 * Output social share icons
 *
 * @param $post
 */
function tt_social_share_icons( $post ) {
    ?>
    <div class="scs-social-share">
        <p><?php _e( "Share on social media", "tradetracker" ); ?>:</p>
        <div class="scs-social-share-buttons">
            <?php
            $tt_post_url   = urlencode( get_permalink( $post ) );
            $tt_post_title = get_the_title( $post );
            $icons_dir_uri = trailingslashit( get_template_directory_uri() ) . 'assets/icons/';

            if ( get_post_type( $post ) == 'case-study' ) {
                $tt_post_title = __( "Case Study", "tradetracker" ) . ': ' . $tt_post_title;
            }

            $tt_post_title = urlencode( $tt_post_title );
            ?>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $tt_post_url; ?>"
               onclick="open_social_share_window( event, this.href, 'Share on Facebook' );">
                <img src="<?php echo $icons_dir_uri . 'Icon_TT_Facebook.svg'; ?>" alt="Share on Facebook"
                     title="Share on Facebook" width="40"/>
            </a>
            <a href="https://twitter.com/intent/tweet?url=<?php echo $tt_post_url; ?>&text=<?php echo $tt_post_title; ?>"
               onclick="open_social_share_window( event, this.href, 'Share on Twitter' );">
                <img src="<?php echo $icons_dir_uri . 'Icon_TT_Twitter.svg'; ?>" alt="Share on Twitter"
                     title="Share on Twitter" width="40"/>
            </a>
            <a href="https://www.linkedin.com/shareArticle?mini=true&url=<?php echo $tt_post_url; ?>&title=<?php echo $tt_post_title; ?>&summary=<?php urldecode( site_url() ); ?>&source=<?php echo urlencode( get_bloginfo( 'name' ) ); ?>"
               onclick="open_social_share_window( event, this.href, 'Share on LinkedIn' );">
                <img src="<?php echo $icons_dir_uri . 'Icon_TT_LinkedIn.svg'; ?>" alt="Share on LinkedIn"
                     title="Share on LinkedIn" width="40"/>
            </a>
        </div>
    </div>
    <?php
}

/**
 * @param int $post_id - post id
 * @param string $tax - post id
 *
 * @return int|WP_Error|WP_Term[]
 */
function tt_get_blog_post_tags( $post_id = 0, $tax = "post_tag" ) {
    $html  = '';
    $terms = get_terms( [
        "taxonomy" => $tax,
    ] );

    if ( $post_id ) {
        $tags      = [];
        $post_tags = wp_get_post_terms( $post_id, $tax );

        foreach ( $post_tags as $post_tag ) {
            $tags[] = $post_tag->term_id;
        }

        foreach ( $terms as $term ) {
            $class = "blog-post-term";

            if ( in_array( $term->term_id, $tags ) ) {
                $class .= " active";
            } else {
                continue;
            }

            $html .= '<div class="' . $class . '">' . $term->name . '</div>';
        }
    } else {
        foreach ( $terms as $term ) {
            $html .= '<div class="blog-post-term" data-id="' . $term->term_id . '" onclick="">' . $term->name . '</div>';
        }
    }

    return $html;
}

/**
 * Select and output html of 5 recent posts
 *
 * @return string
 */
function tt_get_selected_posts() {
    $html  = '';
    $posts = wp_get_recent_posts( [
        'numberposts'      => 5,
        'post_status'      => 'publish',
        'post_type'        => 'post',
        'suppress_filters' => 0,
    ] );

    foreach ( $posts as $post ) {
        $att__url = get_the_post_thumbnail_url( $post["ID"] );
        $title    = $post["post_title"];

        if ( empty( $att__url ) ) {
            $att__url = "/assets/svg/icon-no-image-found.svg";
        }

        $html .= '<div class="selected-post">';
        $html .= '<div class="selected-post-img" style="background-image: url(' . $att__url . ');">';
        // $html .= '<img src="'.$att__url.'" title="'.$title.'" alt="'.$title.'" />';
        $html .= '</div>';
        $html .= '<div class="selected-post-content">';
        $html .= '<a href="' . get_permalink( $post["ID"] ) . '">' . $title . '</a>';
        $html .= '</div>';
        $html .= '</div>';
    }

    return $html;
}

/**
 * Generate and output homepage slider
 *
 * @return string
 */
add_shortcode( "tt_homepage_slider", "tt_homepage_slider" );
function tt_homepage_slider() {
    global $is_safari, $is_iphone;
    $html   = '<div class="tt-slides">';
    $posts  = [];
    $params = [
        'post_status'      => 'publish',
        'post_type'        => 'homepage-slide',
        'posts_per_page'   => - 1,
        'suppress_filters' => 0,
        'orderby'          => 'slide_order',
        'order'            => 'ASC',
        'meta_query'       => [
            'slide_order' => [
                'key'     => 'wpcf-hs-slide-order',
                'compare' => 'EXISTS',
                'type'    => 'NUMERIC',
            ],
        ],
    ];
    $active = 1;

    $query = new WP_Query( $params );

    if ( $query->have_posts() ) {
        $posts = $query->get_posts();
    }

    $style     = '<style type="text/css">';
    $css_media = '@media (max-width: 800px){';
    $ios_js    = '';

    foreach ( $posts as $post ) {
        $sl_class = 'tt-slide lazy';
        $top      = get_post_meta( $post->ID, 'wpcf-hs-margin-top', true );
        $shadow   = get_post_meta( $post->ID, 'wpcf-hs-apply-slide-shadow', true );
        $bg_color = get_post_meta( $post->ID, 'wpcf-hs-slide-background-color', true );
        $bg_image = get_post_meta( $post->ID, 'wpcf-hs-slide-background-image', true );
        $bg_mob   = get_post_meta( $post->ID, 'wpcf-hs-slide-background-mobile', true );
        $bg_video = get_post_meta( $post->ID, 'wpcf-hs-slide-background-video', true );
        $bg_v_mob = get_post_meta( $post->ID, 'wpcf-hs-mobile-background-video', true );
        $slide_ms = get_post_meta( $post->ID, 'wpcf-hs-slide-duration', true );

        $sl_class .= ' hs-slide-' . $post->ID;

        if ( ! empty( $bg_color ) || ( ! empty( $bg_image ) && empty( $bg_video ) ) ) {
            $style .= '.hs-slide-' . $post->ID . '{';
            $style .= ( empty( $bg_color ) ) ? '' : 'background-color:' . $bg_color . ';';
            if ( empty( $bg_video ) ) {
                $style .= ( empty( $bg_image ) ) ? '' : 'background-image:url(' . $bg_image . ');';
            }
            $style .= '}';

            if ( empty( $bg_v_mob ) && ! empty( $bg_mob ) ) {
                $css_media .= '.hs-slide-' . $post->ID . '{';
                $css_media .= ( empty( $bg_image ) ) ? '' : 'background-image:url(' . $bg_mob . ');';
                $css_media .= '}';
            }
        }

        $style .= '.hs-slide-' . $post->ID . ' .tt-slide-content{top:' . $top . '%;}';

        if ( $active ) {
            $active   = 0;
            $sl_class .= ' active';
        }

        $html .= '<div class="' . $sl_class . '" data-ms="' . $slide_ms . '">';

        if ( $shadow == "yes" ) {
            $html .= '<div class="tt-slide-bg"></div>';
        }

        if ( ! empty( $bg_video ) ) {
            $video_classes = "tt-slide-video lazy tt-slide-video-unloaded";

            if ( $is_safari || $is_iphone ) {
                $video_classes .= " ios";
                $ios_js        .= 'videos[i].play();';
            }
            //@TODO: add option to select/set video type
            $html .= '<video autoplay="autoplay" muted="muted" loop="loop" playsinline';
            if ( $bg_image ) {
                $html .= 'poster="' . $bg_image . '" ';
            }
            $html .= ' class="' . $video_classes . '">
                <source data-src="' . $bg_video . '" data-mobsrc="' . $bg_v_mob . '" type="video/mp4">
            </video>';
        }

        if ( ! empty( $post->post_content ) ) {
            $html .= '<div class="tt-slide-content">' . $post->post_content . '</div>';
        }

        $html .= '</div>';
    }

    $style .= $css_media . '}</style>';
    $i     = 1;
    $dots  = '';

    if ( $query->found_posts > 1 ) {
        while ( $i <= $query->found_posts ) {
            $class = "dot";

            if ( $i == 1 ) {
                $class .= " active";
            }

            $dots .= '<span class="' . $class . '" onclick="currentSlide(' . $i . ')"></span>';
            $i ++;
        }
    }

    if ( $i > 1 ) {
        $html .= '<div class="tt-slider-dots">' . $dots . '</div>';
    }

    if ( is_front_page() ) {
        $html .= do_shortcode( '[vertical-carousel-slider type="horizontal"]' );
    }

    $html .= '</div>';

    wp_reset_postdata();

    return $style . $html;
}

/**
 * Minify javascripts and css styles
 *
 * @param $text
 *
 * @return string|string[]
 */
function tt_minify_scripts( $text ) {
    $search  = [ "var", "function", "scripttype=", "styletype=", "new", "typeof", "elseif" ];
    $replace = [ "var ", "function ", "script type=", "style type=", "new ", "typeof ", "else if" ];

    return str_replace( $search, $replace, preg_replace( '/\s+/', '', $text ) );
}

/**
 * Add custom columns to some post types
 *
 * @param $columns
 * @param $post_type
 *
 * @return mixed
 */
add_filter( 'manage_posts_columns', 'tt_add_post_columns', 99, 2 );
function tt_add_post_columns( $columns, $post_type ) {
    $types = [
        "ra-new-channels",
        "ra-attr-insights",
        "attr-advantages",
        "attr-model",
        "attr-model-features",
        "attr-getting-started",
        "attr-industry",
        "dashboard-slider",
        "tt-extension",
        "tt-interface-slider",
        "tt-reason",
        "tt-step",
        "tt-opportunity",
        "tt-cookie",
        "tt-term-of-use",
        "tt-code-of-conduct",
        "leadership",
        "feature",
        "testimonial",
        "brand",
        "advertisers-industry",
        "knowledgecenter"
    ];

    if ( in_array( $post_type, $types ) ) {
        $columns['tt_order'] = 'Order';
    }

    return $columns;
}

/**
 * Output custom columns values
 *
 * @param $column_name
 * @param $id
 */
add_action( 'manage_posts_custom_column', 'tt_post_columns', 99, 2 );
function tt_post_columns( $column_name, $id ) {
    if ( $column_name == "tt_order" ) {
        echo get_post_meta( $id, 'tt-post-order', true );
    }
}

/**
 * Add custom css to admin dashboard
 */
add_action( 'admin_head', 'tt_custom_admin_css' );
function tt_custom_admin_css() {
    echo '<style>.column-tt_order{width: 50px; text-align: center;}</style>';
}

/**
 * Extend quick edit fields
 *
 * @param $column_name
 * @param $post_type
 */
add_action( 'quick_edit_custom_box', 'tt_extra_quick_edit', 99, 2 );
function tt_extra_quick_edit( $column_name, $post_type ) {
    if ( $column_name != 'tt_order' ) {
        return;
    }
    ?>
    <fieldset class="inline-edit-col-right">
        <div class="inline-edit-col">
            <div class="inline-edit-group wp-clearfix">
                <label class="inline-edit-status alignleft">
                    <span class="title">Order</span>
                    <input type="number" name="tt-post-order" id="tt-post-order" value=""/>
                </label>
            </div>
        </div>
    </fieldset>
    <?php
}

/**
 * Save data entered in quick edit
 *
 * @param $post_id
 *
 * @return mixed
 */
add_action( 'save_post', 'tt_save_quick_edit_data' );
function tt_save_quick_edit_data( $post_id ) {
    // If this is an auto save - do anything
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
        return $post_id;
    }
    // Check permissions
    if ( 'page' == $_POST['post_type'] ) {
        if ( ! current_user_can( 'edit_page', $post_id ) ) {
            return $post_id;
        }
    } else {
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return $post_id;
        }
    }
    $post = get_post( $post_id );
    // Save data
    if ( isset( $_POST['tt-post-order'] ) && ( $post->post_type != 'revision' ) ) {
        update_post_meta( $post_id, 'tt-post-order', $_POST['tt-post-order'] );

        if ( function_exists( "icl_get_languages" ) && ICL_LANGUAGE_CODE == "en" ) {
            $langs = icl_get_languages();

            foreach ( $langs as $code => $data ) {
                $icl_id = icl_object_id( $post->ID, $post->post_type, false, $code );

                if ( $icl_id ) {
                    update_post_meta( $icl_id, 'tt-post-order', $_POST['tt-post-order'] );
                }
            }
        }
    }

    return $_POST['tt-post-order'];
}

/**
 * Enqueue script that will put custom column current value into quick edit field
 *
 * @param $page_hook
 */
add_action( 'admin_enqueue_scripts', 'tt_enqueue_quick_edit_population' );
function tt_enqueue_quick_edit_population( $page_hook ) {
    // do nothing if we are not on the target pages
    if ( 'edit.php' != $page_hook ) {
        return;
    }

    wp_enqueue_script( 'tt_populate_quick_edit', trailingslashit( get_stylesheet_directory_uri() ) . 'assets/js/tt-populate.js', array( 'jquery' ), '', true );
}

//add_action( 'init', "set_tt_order_to_all_posts" );
function set_tt_order_to_all_posts() {
    $posts = get_posts( [
        "posts_per_page"   => - 1,
        "suppress_filters" => 0,
        "post_type"        => [
            "ra-new-channels",
            "ra-attr-insights",
            "attr-advantages",
            "attr-model",
            "attr-model-features",
            "attr-getting-started",
            "attr-industry",
            "dashboard-slider",
            "tt-extension",
            "tt-interface-slider",
            "tt-reason",
            "tt-step",
            "tt-opportunity",
            "tt-cookie",
            "tt-term-of-use",
            "tt-code-of-conduct",
            "leadership",
            "feature",
            "testimonial",
            "brand",
            "advertisers-industry",
            "knowledgecenter"
        ],
    ] );

    foreach ( $posts as $post ) {
        add_post_meta( $post->ID, "tt-post-order", 0 );
    }
}

/*
 * Redirect non-locale URLs on .com/* to root '/'
 */
add_action('template_redirect', 'theme_redirect_non_locale_urls');
function theme_redirect_non_locale_urls() {
    // Check if it's a 404 page, do nothing if it is
    if (is_404()) {
        return;
    }

    // Get the current request URI
    $request_uri = $_SERVER['REQUEST_URI'];

    // Check if the request is for the root URL, do nothing if it is
    if ($request_uri === '/') {
        return;
    }

    // Define the list of locale prefixes
    $locale_prefixes = array(
        'befr', 'benl', 'cz', 'de', 'dk', 'es', 'fi', 'fr', 'it',
        'nl', 'no', 'pl', 'ru', 'se', 'pt', 'gb', 'at', 'ee', 'hu',
        'ch', 'ua', 'ae', 'in', 'br', 'ar', 'mx', 'us', 'caen', 'cafr'
    );

    // Check if the URL starts with any of the locale prefixes
    $should_redirect = true;
    foreach ($locale_prefixes as $prefix) {
        if (preg_match('#^/' . $prefix . '(/|$)#', $request_uri)) {
            $should_redirect = false;
            break;
        }
    }

    // Redirect if necessary
    if ($should_redirect) {
        wp_redirect(home_url('/'), 301);
        exit;
    }
}

/**
 * Remove all URLs on .com/* without a locale from the hreflang tags e.g. remove the default 'English' URLs
 * e.g. <link rel="alternate" hreflang="en" href="/advertisers/" />
 *
 * Replace the value of the "x-default" <link>, which is the same as the default WPML language, with the “en-gb” value
 * <link rel="alternate" hreflang="x-default" href="/advertisers/" /> becomes
 * <link rel="alternate" hreflang="x-default" href="/gb/advertisers/" />
 *
 * One important note: Only apply these changes to everything but the front page where the generated hreflangs should stay untouched
 *
 * @return string
 */
add_filter( 'wpml_hreflangs', 'theme_wpml_hreflangs' );
function theme_wpml_hreflangs($hreflangs) {
    if(!is_front_page()) {
        if(isset($hreflangs['en'])) {
            unset($hreflangs['en']);
        }

        if(isset($hreflangs['x-default']) && isset($hreflangs['en-gb'])) {
            $hreflangs['x-default'] = $hreflangs['en-gb'];
        }
    }

    return $hreflangs;
}

/**
 * Remove all URLs on .com/* without a locale from the sitemap
 *
 * @return string
 */
add_filter('wpseo_sitemap_entry', 'theme_wpseo_sitemap_entry', 10, 3);
function theme_wpseo_sitemap_entry($url, $type, $post) {
    // Define the regular expression for URLs you want to exclude
    $pattern = '#^/(?!befr(?:/|$)|benl(?:/|$)|cz(?:/|$)|de(?:/|$)|dk(?:/|$)|es(?:/|$)|fi(?:/|$)|fr(?:/|$)|it(?:/|$)|nl(?:/|$)|no(?:/|$)|pl(?:/|$)|ru(?:/|$)|se(?:/|$)|pt(?:/|$)|gb(?:/|$)|at(?:/|$)|ee(?:/|$)|hu(?:/|$)|ch(?:/|$)|ua(?:/|$)|ae(?:/|$)|in(?:/|$)|br(?:/|$)|ar(?:/|$)|mx(?:/|$)|us(?:/|$)|caen(?:/|$)|cafr(?:/|$)|tt-v2-login(?:/|$)|wp-admin/|robots\.txt|ads\.txt|.*sitemap.*\.xml|.*sitemap\.xsl).+$#i';

    // Parse the URL to extract the path
    $parsed_url = parse_url($url['loc'], PHP_URL_PATH);

    // Check if the URL path matches the regex pattern
    if (preg_match($pattern, $parsed_url)) {
        return false; // Exclude this URL from the sitemap
    }

    return $url; // Include this URL in the sitemap
}

/**
 * Replace robots meta on staging
 *
 * @param $robots_string
 *
 * @return string
 */
add_filter( 'wpseo_robots', "manage_yoast_robots_meta", 9999 );
function manage_yoast_robots_meta( $robots_string ) {
    if ( site_url() == "https://corp-v3.tradetracker.com" || site_url() == "https://wp-staging.tradetracker.net" || site_url() == "http://corp.tradetracker.local" ) {
        $robots_string = "noindex, nofollow";
    }

    return $robots_string;
}

/**
 * Construct description meta if it is empty
 *
 * @param $meta_description
 *
 * @return string
 */
add_filter( 'wpseo_metadesc', "manage_yoast_description_meta", 9999 );
function manage_yoast_description_meta( $meta_description ) {
    global $post;
    $empty_transient = false;

    if ( empty( $meta_description ) ) {
        $meta_description = get_transient( "tt_meta_description_" . $post->ID );
        $empty_transient  = true;
    }

    if ( empty( $meta_description ) ) {
        $meta_description = tt_trim_string_with_full_word( strip_tags( do_shortcode( $post->post_content ) ), 220 );
    }

    if ( $empty_transient ) {
        set_transient( "tt_meta_description_" . $post->ID, $meta_description, DAY_IN_SECONDS );
    }

    return $meta_description;
}

/** Trim meta description
 *
 * @param $meta_description
 *
 * @return void
 */
add_filter( 'wpseo_metadesc', "trim_yoast_description_meta", 9999 );
function trim_yoast_description_meta( $meta_description ) {
    global $post;
    if ( ! empty( $meta_description ) ) {
        $meta_description = tt_trim_string_with_full_word( $meta_description, 220 );
    }

    return $meta_description;

}

/*function tt_get_language_name($code = '')
{
    global $sitepress;
    $details = $sitepress->get_language_details($code);
    $language_name = explode('-', $details['native_name'], 2)[0];

    return $language_name;
}*/

/**
 * Add twitter:title meta if it is empty
 *
 * @param $title
 *
 * @return string
 */
add_filter( 'wpseo_twitter_title', "manage_yoast_twitter_title", 9999 );
function manage_yoast_twitter_title( $title ) {
    global $post;
    $post_types = [
        "post",
        "news",
        "page",
        "case-study",
        "attr-model",
        "video",
        "ra-attr-insights",
        "knowledgecenter",
        "ra-new-channels",
        "dashboard-slider",
        "attr-industry",

    ];
    /* Proceed only if post type is blog post or news article */
    if ( ! in_array( $post->post_type, $post_types ) ) {
        return $title;
    }

    if ( empty( $title ) ) {
        $title = tt_trim_string_with_full_word( $post->post_title, 55 );
    }

    return $title;
}

/**
 * Add twitter:description meta if it is empty
 *
 * @param $description
 *
 * @return string
 */
add_filter( 'wpseo_twitter_description', "manage_yoast_twitter_description", 9999 );
function manage_yoast_twitter_description( $description ) {
    global $post;
    $post_types = [
        "post",
        "news",
        "page",
        "case-study",
        "attr-model",
        "video",
        "ra-attr-insights",
        "knowledgecenter",
        "ra-new-channels",
        "dashboard-slider",
        "attr-industry",

    ];
    /* Proceed only if post type is blog post or news article */
    if ( ! in_array( $post->post_type, $post_types ) ) {
        return $description;
    }

    $empty_transient = false;

    if ( empty( $description ) ) {
        $description     = get_transient( "tt_twitter_description_" . $post->ID );
        $empty_transient = true;
    }

    if ( empty( $description ) ) {
        $description = tt_trim_string_with_full_word( strip_tags( do_shortcode( $post->post_content ) ), 125 );
    }

    if ( $empty_transient ) {
        set_transient( "tt_twitter_description_" . $post->ID, $description, DAY_IN_SECONDS );
    }

    return $description;
}

/**
 * Add twitter:image meta if it is empty
 *
 * @param $image
 *
 * @return false|mixed|string
 */
add_filter( 'wpseo_twitter_image', "manage_yoast_twitter_image", 9999 );
function manage_yoast_twitter_image( $image ) {
    global $post;
    $post_types = [
        "post",
        "news",
        "page",
        "case-study",
        "attr-model",
        "video",
        "ra-attr-insights",
        "knowledgecenter",
        "ra-new-channels",
        "dashboard-slider",
        "attr-industry",

    ];
    /* Proceed only if post type is blog post or news article */
    if ( ! in_array( $post->post_type, $post_types ) ) {
        return $image;
    }

    $empty_transient = false;

    if ( empty( $image ) ) {
        $image = get_transient( "tt_twitter_image_" . $post->ID );
    }

    if ( empty( $image ) ) {
        $empty_transient = true;
        $og              = new Yoast\WP\SEO\Presenters\Open_Graph\Image_Presenter();
        $image           = $og->present();
    }

    if ( empty( $image ) ) {
        $image = get_the_post_thumbnail_url( $post );
    }

    if ( empty( $image ) ) {
        $image = trim( site_url(), "/" ) . tt_get_circles_logo();
    }

    if ( $empty_transient ) {
        set_transient( "tt_twitter_image_" . $post->ID, $image, DAY_IN_SECONDS );
    }

    return $image;
}

/**
 * Change og:description meta if needed
 *
 * @param $description
 *
 * @return string
 */
add_filter( 'wpseo_opengraph_desc', "manage_yoast_og_description", 9999 );
function manage_yoast_og_description( $description ) {
    global $post;
    $post_types = [
        "post",
        "news",
        "page",
        "case-study",
        "attr-model",
        "video",
        "ra-attr-insights",
        "knowledgecenter",
        "ra-new-channels",
        "dashboard-slider",
        "attr-industry",

    ];
    /* Proceed only if post type is blog post or news article */
    if ( ! in_array( $post->post_type, $post_types ) ) {
        return $description;
    }

    $tt_og_description = get_transient( "tt_og_description_" . $post->ID );

    if ( ! empty( $tt_og_description ) ) {
        return $tt_og_description;
    }

    if ( empty( $description ) ) {
        $description = tt_trim_string_with_full_word( strip_tags( do_shortcode( $post->post_content ) ), 65 );
    } else if ( strlen( $description ) > 65 ) {
        $description = tt_trim_string_with_full_word( $description, 65 );
    }

    set_transient( "tt_og_description_" . $post->ID, $description, DAY_IN_SECONDS );

    return $description;
}

/**
 * Change og:title meta if needed
 *
 * @param $description
 *
 * @return string
 */
add_filter( 'wpseo_opengraph_title', "manage_yoast_og_title", 9999 );
function manage_yoast_og_title( $title ) {
    global $post;
    $post_types = [
        "post",
        "news",
        "page",
        "case-study",
        "attr-model",
        "video",
        "ra-attr-insights",
        "knowledgecenter",
        "ra-new-channels",
        "dashboard-slider",
        "attr-industry",

    ];
    /* Proceed only if post type is blog post or news article */
    if ( ! in_array( $post->post_type, $post_types ) ) {
        return $title;
    }

    $tt_og_title = get_transient( "tt_og_title_" . $post->ID );

    if ( ! empty( $tt_og_title ) ) {
        return $tt_og_title;
    }

    $title = $post->post_title . " TradeTracker.com";

    if ( strlen( $title ) > 60 ) {
        $title = tt_trim_string_with_full_word( $title, 55 );
    }

    set_transient( "tt_og_title_" . $post->ID, $title, DAY_IN_SECONDS );

    return $title;
}

/***
 * Trim Page Title
 *
 * @param $meta_description
 *
 * @return mixed|string
 */
add_filter( 'wpseo_title', "manage_yoast_title_length", 9999 );
function manage_yoast_title_length( $meta_description ) {
    global $post;

    $meta_description = substr( $meta_description, 0, 220 );

    return $meta_description;
}

/**
 * Trim string by the entered amount of characters (width) at the last word
 *
 * @param $string
 * @param $width
 *
 * @return string
 */
function tt_trim_string_with_full_word( $string, $width ) {
    $parts       = preg_split( '/([\s\n\r]+)/u', $string, null, PREG_SPLIT_DELIM_CAPTURE );
    $parts_count = count( $parts );

    foreach ( $parts as $k => $v ) {
        if ( strpos( $v, PHP_EOL ) ) {
            $parts[ $k ] = " ";
        }
    }

    $length    = 0;
    $last_part = 0;
    for ( ; $last_part < $parts_count; ++ $last_part ) {
        $length += strlen( $parts[ $last_part ] );
        if ( $length > $width ) {
            break;
        }
    }

    return implode( array_slice( $parts, 0, $last_part ) );
}

/**
 * Get TradeTracker square logo (circles)
 *
 * @return string
 */
function tt_get_circles_logo() {
    return "/assets/tt-circles.png";
}

/**
 * Replace jquery version that is used on website
 */
add_action( 'wp_enqueue_scripts', 'replace_core_jquery_version', 9999 );
function replace_core_jquery_version() {
    wp_deregister_script( 'jquery-core' );
    wp_register_script( 'jquery-core', "https://code.jquery.com/jquery-3.6.0.min.js", array(), '3.1.1', true );
    /*    wp_deregister_script( 'jquery-migrate' );
        wp_register_script( 'jquery-migrate', "https://code.jquery.com/jquery-migrate-3.0.0.min.js", array(), '3.0.0', true );*/
    if ( defined( "ICL_LANGUAGE_CODE" ) ) {
        wp_localize_script( 'jquery-core', 'wpml', [ "lang" => ICL_LANGUAGE_CODE ] );
    }
}

/**
 * Load js files with defer attribute
 *
 * @param $tag
 * @param $handle
 * @param $src
 *
 * @return string
 */
add_filter( 'script_loader_tag', 'js_add_async_defer', 10, 3 );
function js_add_async_defer( $tag, $handle, $src ) {
    if ( is_admin() ) {
        return $tag;
    }
    if ( strpos( $src, 'jquery-3.1.1.min.js' ) ) {
        return $tag;
    }

    // wp-includes/js/dist/hooks.min.js
    if($handle == 'wp-hooks') {
        return $tag;
    }
    // wp-includes/js/dist/i18n.min.js
    if($handle == 'wp-i18n') {
        return $tag;
    }
    // plugins/contact-form-7/includes/swv/js/index.js
    if($handle == 'swv') {
        return $tag;
    }
    // plugins/contact-form-7/includes/js/index.js
    if($handle == 'contact-form-7') {
        return $tag;
    }

    return "<script type='text/javascript' defer src='" . $src . "'></script>\n";
}

/**
 * Preload css resources
 *
 * @param $html
 * @param $handle
 * @param $href
 * @param $media
 *
 * @return string
 */
// Currently not supported by firefox :(
add_filter( 'style_loader_tag', 'add_rel_preload', 10, 4 );
function add_rel_preload( $html, $handle, $href, $media ) {
    if ( is_admin() ) {
        return $html;
    }
    /* if ( !isChrome() ) {
         return $html;
     }*/
    if ( preg_match( '/tradetracker/', $handle ) ) {
        return $html;
    }

    $html = <<<EOT
<link rel='preload' as='style' onload="this.onload=null;this.rel='stylesheet'" id='$handle-css' href='$href' type='text/css' media='$media' />

EOT;

    return $html;
}

/**
 * Output urls of main pages together with their translation
 */
add_shortcode( "get_main_urls_in_all_languages", "get_main_urls_in_all_languages" );
function get_main_urls_in_all_languages() {
    $urls  = [];
    $pages = [
        "home",
        "advertisers",
        "publishers",
        "about-affiliate-marketing",
        "real-attribution",
        "mobile-metrics",
        "admonitor",
        "news",
        "case-studies",
        "knowledge-center/gdpr",
        "knowledge-center/glossary",
        "jobs",
        "advertiser-qualifications",
        "publisher-qualifications",
        "audience",
        "international-reach",
        "contact",
        "affiliate-programme",
    ];
    $langs = get_all_langs_names();

    foreach ( $pages as $page_name ) {
        $page = get_page_by_path( $page_name );

        if ( $page && function_exists( "icl_object_id" ) ) {
            $urls[] = get_page_link( $page );

            foreach ( $langs as $code => $name ) {
                if ( $page_name == "home" ) {
                    if ( $code == "en" ) {
                        continue;
                    }
                    $urls[] = trailingslashit( site_url() ) . $code;
                } else {
                    $id = icl_object_id( $page->ID, 'page', false, $code );

                    if ( $id ) {
                        $urls[] = get_page_link( $id );
                    }
                }
            }
        }
    }

    foreach ( $urls as $url ) {
        echo $url . "\n";
    }
}

/**
 * Add language code as a class to <body> tag
 *
 * @param $classes
 * @param $class
 *
 * @return array
 */
add_filter( 'body_class', 'add_wpml_lang_to_body', 99, 2 );
function add_wpml_lang_to_body( $classes, $class ) {
    if ( defined( "ICL_LANGUAGE_CODE" ) ) {
        $classes[] = ICL_LANGUAGE_CODE;
    }

    return $classes;
}

/**
 * Get region widget content
 */
function region_section_content() {
    echo get_expandable_content( 'sidebar-exp-2', 'region_section_content' );
}

/**
 * Get socials widget content
 */
function social_section_content() {
    echo get_expandable_content( 'sidebar-exp-1', 'social_section_content' );
}

/**
 * Get content of expandable section in header (social or region, etc.)
 *
 * @param $section
 *
 * @return false|string
 */
function get_expandable_content( $section, $transient ) {
    if ( defined( "ICL_LANGUAGE_CODE" ) ) {
        $transient .= "_" . ICL_LANGUAGE_CODE;
    }

    $html = get_transient( $transient );

    if ( empty( $html ) ) {
        ob_start();

        if ( is_active_sidebar( $section ) )
            dynamic_sidebar( $section );

        $html = ob_get_clean();
        set_transient( $transient, $html, DAY_IN_SECONDS );
    }

    return $html;
}

add_action( 'login_enqueue_scripts', 'tt_login_logo' );
function tt_login_logo() {
    wp_enqueue_style( 'login-custom-style', get_stylesheet_directory_uri() . '/login-style.css', array( 'login' ) );
}

add_filter( 'login_headerurl', 'my_login_logo_url' );
function my_login_logo_url() {
    return home_url();
}

add_filter( 'login_headertitle', 'my_login_logo_url_title' );
function my_login_logo_url_title() {
    return __( 'Affiliate marketing platform - TradeTracker', 'tradetracker' );
}

// add_action('wp_default_scripts', 'dequeue_jquery_migrate');
// function dequeue_jquery_migrate($scripts)
// {
//     if (!is_admin() && !empty($scripts->registered['jquery'])) {
//         $scripts->registered['jquery']->deps = array_diff(
//             $scripts->registered['jquery']->deps,
//             ['jquery-migrate']
//         );
//     }
// }

/*Structured Data by Yoast disables*/
/*add_filter( 'wpseo_json_ld_output', '__return_false' );*/

/* ---------------------------------------------------------------------------
 *  Prevent WPML from adding hreflang tag for untranslated posts
 * --------------------------------------------------------------------------- */
add_filter( 'wpml_hreflangs', 'wpml_remove_hreflang', 20, 1 );
function wpml_remove_hreflang( $hreflang_items ) {
    if ( is_array( $hreflang_items ) && ! empty( $hreflang_items ) ) {

        if ( 1 == count( $hreflang_items ) ) {
            return null;
        }
    }

    return $hreflang_items;
}

/* ---------------------------------------------------------------------------
 * Reset hreflangs for non-translated in English posts
 * --------------------------------------------------------------------------- */
add_filter( 'wpml_hreflangs', 'wpml_hreflangs_remove_hreflangs', 20, 1 );
function wpml_hreflangs_remove_hreflangs( $hreflang_items ) {

    if ( is_array( $hreflang_items ) && array_key_exists( 'en-gb', $hreflang_items ) == false ) {
        return null;
    }

    return $hreflang_items;
}

/* ---------------------------------------------------------------------------
 * Custom Yoast Canonical links
 * --------------------------------------------------------------------------- */
add_filter( 'wpseo_canonical', 'tt_filter_canonical' );
function tt_filter_canonical( $canonical ) {
    global $wp;
    $canonical = home_url( add_query_arg( array(), $wp->request ) );

    return $canonical;
}

/* ---------------------------------------------------------------------------
 * Trailing slash for canonical link
 * --------------------------------------------------------------------------- */
add_filter( 'wpseo_canonical', 'tt_trailing_slash_cannonical', 10, 1 );
function tt_trailing_slash_cannonical( $url ) {

    $my_current_lang = apply_filters( 'wpml_current_language', null );
    if ( $my_current_lang == 'en' ) {
        $url = $url . '/';
    }

    return $url;
}

/* ---------------------------------------------------------------------------
 * Disabling Archive page for custom taxonomies
 * --------------------------------------------------------------------------- */
add_filter( 'register_taxonomy_args', 'tt_disable_taxonomy_archive', 10, 2 );
function tt_disable_taxonomy_archive( $args, $taxonomy ) {
    // List of taxonomies to disable
    $taxonomies_to_disable = array(
        'knowledge-center-glossary',
        'tt-interface-category',
        'casestudy',
        'industry',
        'cookie-type',
        'reason-category',
        'feature-category',
        'video-tag',
        'tt-opp-category',
        'continent',
        'cs-industry',
        'department',
        'event-tag',
        'extension-type',
        'insights-category',
        'knowledge-centers',
        'slider-type',
        'testimonial-category',
        'tt-step-category'
    );

    // Check if the current taxonomy is in the list
    if ( in_array( $taxonomy, $taxonomies_to_disable, true ) ) {
        // Disable
        $args['public'] = false;
    }

    // Return
    return $args;
}

// Remove tags support from posts
add_action( 'parse_query', 'redirect_to_home' );
function redirect_to_home( $query ) {
    if ( is_tag() ) {
        wp_redirect( home_url() );
        exit;
    }
}

/*
 *Exclude Post Tag Taxonomy From Yoast SEO Sitemap
 */
add_filter( 'wpseo_sitemap_exclude_taxonomy', 'sitemap_exclude_taxonomy', 10, 2 );
function sitemap_exclude_taxonomy( $value, $taxonomy ) {
    if ( $taxonomy == 'post_tag' ) {
        return true;
    }
}

add_filter( 'wpseo_exclude_from_sitemap_by_post_ids', function () {
    return array(
        165666,
        26616,
        26614,
        26615,
        39728,
        26608,
        107878,
        26617,
        26609,
        26610,
        26618,
        26611,
        34931,
        26619,
        108205,
        26620,
        37368,
        52138,
        108206,
        26613,
        26621,
        100079,
        26622,
        63752,
        67408
    );
} );

/*
 * Add meta follow for posts
 */
add_filter( 'wpseo_robots', 'yoast_follow_post', 999 );
function yoast_follow_post( $string = "" ) {
    if ( is_single( 150566 ) || is_single( 151592 ) ) {
        $string = "index, follow";
    }

    return $string;
}

add_filter( 'language_attributes', 'custom_lang_attr', 10, 2 );
function custom_lang_attr( $output, $doctype ) {
    if ( is_page( 26620 ) || is_page( 67416 ) || is_page( 67428 ) || is_page( 120823 ) || is_page( 108209 ) || is_page( 13524 )
        || is_page( 13523 ) || is_page( 39753 ) || is_page( 13519 ) || is_page( 13525 ) || is_page( 13520 ) || is_page( 13528 )
        || is_page( 13521 ) || is_page( 13530 ) || is_page( 100089 ) || is_page( 13525 ) || is_page( 13520 ) || is_page( 13528 ) ) {
        return 'dir="rtl" lang="en"';
    }
    if ( is_single( 78566 ) || is_single( 67219 ) || is_single( 67217 ) || is_single( 6721 ) || is_single( 67405 ) ||
        is_single( 67407 ) ) {
        return 'dir="ltl" lang="en"';

    }

    return $output;
}

/*
 * Bulk adding img alt attr
 */
/*function callback($buffer)
{*/
/* modify buffer here, and then return the updated code*/

/* $title = '';
 $res = preg_match('/<title>(.*?)<\/title>/', $buffer, $title_matches);
 if ($res) {
     /*Clean up title: remove EOL's and excessive whitespace.*/

/*   $title = preg_replace('/\s+/', ' ', $title_matches[1]);
   $title = trim($title);
}
preg_match_all('/<img (.*?)\/>/', $buffer, $images);
if (!is_null($images)) {
   foreach ($images[1] as $index => $value) {
       preg_match('/alt="(.*?)"/', $value, $img);
       preg_match('/alt=\'(.*?)\'/', $value, $img2);
       if (!is_null($images)) {
           if ((!isset($img[1]) || $img[1] == '') || (!isset($img2[1]) || $img2[1] == '')) {
               $new_img = str_replace('<img', '<img alt="' . $title . '"', $images[0][$index]);
               $buffer = str_replace($images[0][$index], $new_img, $buffer);
           }
       }
   }
}
return $buffer;
}

function buffer_start()
{
ob_start();
}

function buffer_end()
{
echo callback(ob_get_clean());
}

add_action('wp', 'buffer_start', 0);
add_action('wp_footer', 'buffer_end');*/

/**
 * Remove the comments endpoint for the REST API
 */
add_filter('rest_endpoints', 'theme_filter_rest_endpoints');
function theme_filter_rest_endpoints($endpoints) {
    if(isset($endpoints['comments']))
        unset($endpoints['comments']);

    if(isset($endpoints['/wp/v2/comments']))
        unset($endpoints['/wp/v2/comments']);

    if(isset($endpoints['/wp/v2/comments/(?P<id>[\d]+)']))
        unset($endpoints['/wp/v2/comments/(?P<id>[\d]+)']);

    return $endpoints;
}

/**
 * Remove the X-Pingback HTTP header
 */
add_filter('wp_headers', 'theme_filter_wp_headers');
function theme_filter_wp_headers($headers) {
    unset($headers['X-Pingback']);

    return $headers;
}

/**
 * Remove support for comments and trackbacks across all post types in WordPress
 */
add_action('init', 'theme_remove_comments_trackbacks_support');
function theme_remove_comments_trackbacks_support() {
    $post_types = get_post_types();

    foreach ($post_types as $post_type) {
        remove_post_type_support($post_type, 'comments');
        remove_post_type_support($post_type, 'trackbacks');
    }
}

/**
 * Removes comment-reply.js script
 */
add_filter( 'comments_open', 'theme_comments_open', 20, 2 );
add_filter( 'pings_open', 'theme_comments_open', 20, 2 );
function theme_comments_open( $open, $post_id ) {
    return false;
}

/**
 *
 */
add_action('init', 'theme_clean_wp_head');
function theme_clean_wp_head() {
    remove_action('wp_head', 'feed_links_extra', 3); // Remove the links to the extra feeds such as category feeds
    remove_action('wp_head', 'feed_links', 2); // Remove the links to the general feeds: Post and Comment Feed
    remove_action('wp_head', 'rsd_link'); // Remove the link to the Really Simple Discovery service endpoint, EditURI link
}

/*
 * Issue a 403 for all comment feed requests
 */
add_action( 'template_redirect', 'theme_comment_feed_query', 9 );// before redirect_canonical
function theme_comment_feed_query() {
    if ( is_comment_feed() ) {
        wp_die( __( 'Comments are closed.' ), '', [ 'response' => 403 ] );
    }
}

/*
 * Remove comment links from the admin bar.
 */
add_action( 'template_redirect', 'theme_filter_admin_bar_comments' );
add_action( 'admin_init', 'theme_filter_admin_bar_comments' );
function theme_filter_admin_bar_comments() {
    if ( is_admin_bar_showing() ) {
        remove_action( 'admin_bar_menu', 'wp_admin_bar_comments_menu', 60 );
    }
}

/*
 * Generate one single UCSS for the following post types:
 * post, case-study, event, news, video,
 * video
 */
add_filter( 'litespeed_ucss_per_pagetype', 'theme_litespeed_ucss_per_pagetype' );
function theme_litespeed_ucss_per_pagetype() {
    $post_types = array( 'post', 'case-study', 'event', 'video', 'news' );
    $current_post_type = get_post_type();

    return in_array( $current_post_type, $post_types );
}