<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after
 *
 */

global $tt_options_backend;
$hide_member_links    = get_option( "tt_hide_member_links" );
$hide_nl_member_links = get_option( "tt_hide_nl_member_links" );

$tt_tw = __('TradeTracker on Twitter', 'tradetracker');
$tt_fb = __('TradeTracker on Facebook', 'tradetracker');
$tt_ln = __('TradeTracker on Linkedin', 'tradetracker');
$tt_yt = __('TradeTracker on YouTube', 'tradetracker');
$size  = "24";
?>
<section class="part-footer" id="part-footer2">
    <div class="row">
        <img class="tt-circles" src="<?php echo tt_get_circles_logo(); ?>" alt="TradeTracker" title="TradeTracker" />
    </div>
    <div class="row">
        <?php if (function_exists('dynamic_sidebar') && dynamic_sidebar('sidebar-footer-address')) : else : ?>
            <!-- NO WIDGETS -->
        <?php endif; ?>
        <div class="vc_col-sm-3">
            <p class="footer-h3"><?php _e('Connect With Us', 'tradetracker'); ?></p>
            <ul class="footer-social">
                <li>
                    <a rel="noreferer noopener" aria-label="<?php echo $tt_tw; ?>" class="tt-twitter" href="<?php echo $tt_options_backend['social-twitter']; ?>" target="_blank">
                        <img height="<?php echo $size; ?>" width="<?php echo $size; ?>" src="/assets/svg/icon_tw.svg" alt="<?php echo $tt_tw; ?>" title="<?php echo $tt_tw; ?>" />
                    </a>
                </li>
                <li>
                    <a rel="noreferer noopener" aria-label="<?php echo $tt_fb; ?>" class="tt-facebook" href="<?php echo $tt_options_backend['social-facebook']; ?>" target="_blank">
                        <img height="<?php echo $size; ?>" width="<?php echo $size; ?>" src="/assets/svg/icon_fb.svg" alt="<?php echo $tt_fb; ?>" title="<?php echo $tt_fb; ?>" />
                    </a>
                </li>
                <li>
                    <a rel="noreferer noopener" aria-label="<?php echo $tt_ln; ?>" class="tt-linkedin" href="<?php echo $tt_options_backend['social-linkedin']; ?>" target="_blank">
                        <img height="<?php echo $size; ?>" width="<?php echo $size; ?>" src="/assets/svg/icon_ln.svg" alt="<?php echo $tt_ln; ?>" title="<?php echo $tt_ln; ?>" />
                    </a>
                </li>
                <li>
                    <a rel="noreferer noopener" aria-label="<?php echo $tt_yt; ?>" class="tt-youtube" href="<?php echo $tt_options_backend['social-youtube']; ?>" target="_blank">
                        <img height="<?php echo $size; ?>" width="<?php echo $size; ?>" src="/assets/svg/icon_yt.svg" alt="<?php echo $tt_yt; ?>" title="<?php echo $tt_yt; ?>" />
                    </a>
                </li>
            </ul>
        </div>

        <div class="vc_col-sm-3 featured-case-study-wrap">
            <div class="featured-case-study">
                <?php

                $args = [
                    'post_status'      => 'publish',
                    'post_type'        => 'case-study',
                    'posts_per_page'   => 1,
                    'suppress_filters' => 0,
                    'meta_query'       => [
                        [
                            'key'     => 'wpcf-main-case-study',
                            'value'   => 'yes',
                            'compare' => '=',
                        ],
                    ],
                ];

                $case_study = get_posts( $args );

                if ( !empty( $case_study ) ) : ?>
                    <p class="footer-h3"><?php _e('Featured Case Study', 'tradetracker'); ?>
                        :<br/><?php echo $case_study[0]->post_title; ?></p>
                    <a class="footer-business-case" href="<?php echo get_post_permalink( $case_study[0]->ID ); ?>">
                        <img alt="<?php echo get_the_title( $case_study[0]->ID ); ?>"
                             title="<?php echo get_the_title( $case_study[0]->ID ); ?>"
                             src="<?php echo get_the_post_thumbnail_url( $case_study[0]->ID ); ?>">
                    </a>
                    <?php
                    $default_contact = home_url('/knowledge-centre/case-studies/' );
                    $wpml_permalink = apply_filters( 'wpml_permalink', $default_contact, ICL_LANGUAGE_CODE, true);
                    ?>

                    <a  href="<?php echo $wpml_permalink ?>" class="more-cases">
                        <span class="more-cases-txt"><?php _e('More success cases', 'tradetracker') ?></span>
                    </a>
                <?php endif; ?>
            </div>
        </div>

    </div>
</section>

<section class="part-footer" id="part-footer3">
    <div class="row">
        <div class="vc_col-sm-3">
            <p class="footer-h3"><?php _e('Advertisers', 'tradetracker'); ?></p>
            <?php wp_nav_menu(array('theme_location' => 'footer-advertisers', 'container' => '', 'menu_id' => '', 'menu_class' => 'footer-menu')); ?>
        </div>
        <div class="vc_col-sm-3">
            <p class="footer-h3"><?php _e('Publishers', 'tradetracker'); ?></p>
            <?php wp_nav_menu(array('theme_location' => 'footer-publishers', 'container' => '', 'menu_id' => '', 'menu_class' => 'footer-menu')); ?>
        </div>
        <div class="vc_col-sm-3">
            <p class="footer-h3"><?php _e('TradeTracker.com', 'tradetracker'); ?></p>
            <?php wp_nav_menu(array('theme_location' => 'footer-tt', 'container' => '', 'menu_id' => '', 'menu_class' => 'footer-menu')); ?>
        </div>
        <div class="vc_col-sm-3">
            <p class="footer-h3"><?php _e('Support', 'tradetracker'); ?></p>
            <?php wp_nav_menu(array('theme_location' => 'footer-support', 'container' => '', 'menu_id' => '', 'menu_class' => 'footer-menu')); ?>
            <br />
            <p class="footer-h3"><?php _e('Agencies', 'tradetracker'); ?></p>
            <?php wp_nav_menu(array('theme_location' => 'footer-agencies', 'container' => '', 'menu_id' => '', 'menu_class' => 'footer-menu')); ?>
        </div>
    </div>
</section>

<section class="part-footer-legals" id="part-footer-legals">
    <div class="row">
        <div class="vc_col-sm-12">
            <div class="row">
                <div class="vc_col-sm-4">
                    <p class="copyright"><?php echo do_shortcode( $tt_options_backend['footer-copyright'] ); ?></p>
                </div>
                <div class="vc_col-sm-4"></div>
                <div class="vc_col-sm-4">
                    <?php
                    if ( ICL_LANGUAGE_CODE == 'nl' ) {
                        $thuiswinkel = ( $hide_nl_member_links == "yes" ) ? "" : 'href="//thuiswinkel.org" target="_blank" ';
                        $twinkle100 = ( $hide_nl_member_links == "yes" ) ? "" : 'href="//twinkle100.nl/" target="_blank" ';
                        ?>
                        <img class="logo-thuiswinkel" src="/assets/logo-thuiswinkel.png" title="Thuiswinkel.org" alt="Thuiswinkel.org" />
                        <img class="logo-thuiswinkel100" src="<?php echo trailingslashit( get_stylesheet_directory_uri() ); ?>assets/css/imgs/logo-thuiswinkel100.png" title="twinkle100.org" alt="twinkle100.org" />
                        <?php
                    }

                    $iab = ( $hide_member_links == "yes" ) ? "" : 'href="//iab.net/" target="_blank"';
                    ?>

                    <img class="logo-iab" width="48" height="24" src="/assets/iab-logo-48x24.svg" title="Iab.net" alt="Iab.net" />

                    <?php
                    if ( ICL_LANGUAGE_CODE !== 'nl' ) {
                        ?>
                        <span class="iab-member"><?php _e('We are member of', 'tradetracker') ?>:</span><?php
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</section>


<a aria-label="<?php _e('Scroll to top'); ?>" href="#top"
   class="fixed-top smooth-scroll icon-up-open-1 hidden transparent">Scroll to top</a>
<?php
if (!empty($_COOKIE['TT_allowCookies'])) {
    $analyticsIdentifier = $tt_options_backend['google_analytics_identifier'];

    echo "<script>
				  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
				  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
				  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
				  })(window,document,'script','//www.google-analytics.com/analytics.js','ga');

				  ga('create', '{$analyticsIdentifier}', 'auto');
				  ga('send', 'pageview');
				</script>";
}
?>

<?php wp_footer(); ?>

</body>
</html>