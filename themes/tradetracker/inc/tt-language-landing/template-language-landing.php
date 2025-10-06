<?php
/**
 * Template Name: Language Landing
 *
 */

get_header('language-landing');

// Retrieve the transient data
$languages_data = tt_language_landing_data();

// Data used in this template is strictly limited to supportedCountries
$lang_supported_data = $languages_data['supportedCountries'];
$default_data        = $lang_supported_data['GB']['supportedLocales']['en_GB'];
?>

    <main class="lang-landing-main">
        <div class="container">
            <div class="lang-landing-top skeleton">
                <h1 class="lang-landing-title" id="lang_landing_title"><?php echo !empty($default_data['title']) ? $default_data['title'] : ''; ?></h1>
                <div class="lang-landing-content" id="lang_landing_welcome_message"><?php echo !empty($default_data['welcomeMessage']) ? $default_data['welcomeMessage'] : ''; ?></div>

                <div class="lang-landing-user-locale-wrapper" id="lang_landing_user_locale_wrapper">
                    <div class="lang-landing-user-locale-wrapper-2">
                        <div class="lang-landing-click-here">
                            <p id="lang_landing_click_here_message"><?php echo !empty($default_data['clickHereMessage']) ? $default_data['clickHereMessage'] : ''; ?></p>
                            <img width="60" height="16.27" class="graphic" src="<?php echo ASSETS_URI; ?>/img/svg/curved-arrow.svg" alt="arrow">
                        </div>

                        <ul id="lang_landing_user_locales">
                            <li data-country="GB">
                                <a class="lang-landing-cta" href="<?php echo esc_url(site_url('gb/')); ?>" data-locale="en_gb" data-locale-cookie="gb">
                                    <svg viewBox="0 0 60 35" width="28" role="presentation"><use href="#flag_gb_SVG"></use></svg>
                                    <span>United Kingdom</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <label class="tt-landing-label" for="lang_landing_remember_selection" id="lang_landing_remember_selection_wrapper">
                    <input type="checkbox" name="lang_landing_remember_selection" id="lang_landing_remember_selection" value="1">
                    <span id="lang_landing_remember_selection_message"><?php echo !empty($default_data['rememberSelectionMessage']) ? $default_data['rememberSelectionMessage'] : ''; ?></span>
                </label>

                <div class="lang-landing-content" id="lang_landing_select_different_message"><?php echo !empty($default_data['selectDifferentMessage']) ? $default_data['selectDifferentMessage'] : ''; ?></div>
            </div>

            <?php if ( $lang_supported_data ) : ?>
                <nav class="continent-nav lang-landing-nav">
                    <ul>
                        <li><button class="active" data-continent="all">All</button></li>
                        <li><button data-continent="Europe">Europe</button></li>
                        <li><button data-continent="North America">North America</button></li>
                        <li><button data-continent="South America">South America</button></li>
                        <li><button data-continent="Asia">Asia</button></li>
                    </ul>
                </nav>

                <ul class="lang-landing-list" id="lang_landing_main_list">
                    <?php
                    foreach ( $lang_supported_data as $country_code => $country_data ) :
                        $locales = $country_data['supportedLocales'];
                        $single_locale = count($locales) === 1;
                        $continent = $country_data['continent'];
                        $country_name = $country_data['country_name'];
                        $country_code_lower = strtolower($country_code);

                        // For countries with multiple locales, add a list item for the country itself
                        if (!$single_locale) :
                            ?>
                            <li class="multi-locale" data-continent="<?php echo esc_attr($continent); ?>" data-country="<?php echo esc_attr($country_code); ?>">
                                <a class="modal-multi-locale lang-landing-cta" href="#modal-<?php echo esc_attr($country_code_lower); ?>" data-toggle="modal" role="button">
                                    <img width="28" height="16.33" class="flag" src="<?php echo ASSETS_URI; ?>/img/svg/language-landing/<?php echo esc_attr($country_code_lower); ?>.svg" alt="<?php echo esc_html($country_name); ?> flag">
                                    <span><?php echo esc_html($country_name); ?></span>
                                </a>
                            </li>
                        <?php
                        else :
                            foreach ( $locales as $locale => $locale_data ) :
                                // Determine the link URL
                                $display_text = $country_name;
                                $link_url = site_url($country_code_lower . '/');
                                $locale_lower = strtolower($locale);
                                ?>

                                <li class="" data-continent="<?php echo esc_attr($continent); ?>" data-country="<?php echo esc_attr($country_code); ?>">
                                    <a class="lang-landing-cta" href="<?php echo esc_url($link_url); ?>" data-locale="<?php echo esc_attr($locale_lower); ?>" data-locale-cookie="<?php echo esc_attr($country_code_lower); ?>">
                                        <img width="28" height="16.33" class="flag" src="<?php echo ASSETS_URI; ?>/img/svg/language-landing/<?php echo esc_attr($country_code_lower); ?>.svg" alt="<?php echo esc_html($country_name); ?> flag">
                                        <span><?php echo esc_html($country_name); ?></span>
                                    </a>
                                </li>
                            <?php
                            endforeach;
                        endif;
                    endforeach;
                    ?>
                </ul>

                <ul class="lang-landing-hidden-locales lang-landing-list">
                    <?php
                    // Hidden locales used in the modal triggered by the multi-locale country buttons
                    foreach ( $lang_supported_data as $country_code => $country_data ) :
                        $locales = $country_data['supportedLocales'];
                        $single_locale = count($locales) === 1;

                        if (!$single_locale) :
                            $continent = $country_data['continent'];
                            $country_name = $country_data['country_name'];
                            $country_code_lower = strtolower($country_code);

                            foreach ($locales as $locale => $locale_data):
                                $display_text = $locale_data['name'];
                                $language_code = explode('_', $locale)[0];
                                $site_locale = $country_code_lower . strtolower($language_code);
                                $link_url = site_url($site_locale . '/');
                                $locale_lower = strtolower($locale);
                                ?>

                                <li class="hidden-locale" data-continent="<?php echo esc_attr($continent); ?>" data-country="<?php echo esc_attr($country_code); ?>">
                                    <a class="lang-landing-cta" href="<?php echo esc_url($link_url); ?>" data-locale="<?php echo esc_attr($locale_lower); ?>" data-locale-cookie="<?php echo esc_attr($site_locale); ?>">
                                        <img width="28" height="16.33" class="flag" src="<?php echo ASSETS_URI; ?>/img/svg/language-landing/<?php echo esc_attr($country_code_lower); ?>.svg" alt="<?php echo esc_html($country_name); ?> flag">
                                        <span><?php echo esc_html($display_text); ?></span>
                                    </a>
                                </li>

                            <?php
                            endforeach;
                        endif;
                    endforeach;
                    ?>
                </ul>
            <?php endif; ?>
        </div>
    </main>

    <div id="lang_multi_modal" class="">
        <div class="modal-body">
            <div class="modal-content">
                <p class="modal-close"><button class="btn-close">Close</button></p>
                <h2>Choose your language</h2>
                <div id="lang_modal_locales"></div>
            </div>
        </div>
    </div>

<?php get_footer('language-landing'); ?>