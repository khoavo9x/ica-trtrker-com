<?php
use GeoIp2\Database\Reader;

/**
 * Custom language landing template
 */
add_action('template_include', 'tt_language_landing_template');
function tt_language_landing_template( $template ) {
    // Check if we're on the main page without a locale.
    if (is_front_page()) {
        // Check if a language is set in the URL or by WPML
        $language = apply_filters('wpml_current_language', NULL);

        // If no language is set, load the custom template.
        if ($language == 'en') {
            $template = locate_template( array( '/inc/tt-language-landing/template-language-landing.php' ) );

            /**
             * Store the template status in the query object
             *
             * When you manually include a template using the `template_include` hook, WordPress doesn't automatically update its internal state to reflect that change.
             * This is why functions like `is_page_template(template-language-landing.php)` or `get_page_template_slug(template-language-landing.php)` aren't returning the expected results—they rely on the internal state that isn't aware of your custom template inclusion.
             *
             * So, storing this information in the WordPress query object solves it
             */
            set_query_var('is_language_landing_template', true);
        }
    }

    return $template;
}

/**
 * Language landing JSON data processing and caching
 */
function tt_language_landing_data() {
    // Check if the transient exists
    $locale_data = get_transient('tt_language_landing_data');

    // If the transient doesn't exist, read the JSON file
    if (false === $locale_data) {
        $json_file = __DIR__. '/tt-language-data.json';

        if (file_exists($json_file)) {
            $json_content = file_get_contents($json_file);
            $locale_data = json_decode($json_content, true);

            // Create a Collator for your preferred locale (e.g., 'en_US')
            $collator = new Collator('en_US');

            // Custom sorting function to order by country_name with locale-aware comparison (so that Česká is ordered as "C", not at the bottom of the list), maintaining keys
            uasort($locale_data['supportedCountries'], function ($a, $b) use ($collator) {
                return $collator->compare($a['country_name'], $b['country_name']);
            });

            // Store the data in a transient for 1 day (24 hours)
            set_transient('tt_language_landing_data', $locale_data, DAY_IN_SECONDS);
        }
    }

    return $locale_data;
}

/**
 * Language landing CSS / JS
 */
add_action( 'wp_enqueue_scripts', 'tt_language_landing_scripts', 99999999 );
function tt_language_landing_scripts() {
    // Exit if we're not on the language landing template
    if ( get_query_var('is_language_landing_template') == '' )
        return;

    global $wp_styles, $wp_scripts;

    // Dequeue all styles
    $allowed_styles = [ 'tt-cookie-consent' ];
    if ( isset( $wp_styles->registered ) ) {
        foreach ( $wp_styles->registered as $style ) {
            if( !in_array( $style->handle, $allowed_styles ) ) {
                wp_deregister_style( $style->handle );
            }
        }
    }

    // Dequeue all scripts
    $allowed_scripts = [ 'tt-cookie-consent' ];
    if ( isset( $wp_scripts->registered ) ) {
        foreach ( $wp_scripts->registered as $script ) {
            if( !in_array( $script->handle, $allowed_scripts ) ) {
                wp_deregister_script( $script->handle );
            }
        }
    }

    add_filter( 'show_admin_bar', '__return_false' );

    // CSS
    wp_enqueue_style( 'tt-lang-landing', ( ASSETS_URI . '/css/tt-landing.min.css' ), [ ], THEME_VERSION );

    // JS
    wp_enqueue_script( 'tt-lang-landing', ( ASSETS_URI . '/js/tt-landing.min.js' ), [ ], THEME_VERSION, true );

    // Localize data, including user-information
    wp_localize_script('tt-lang-landing', 'tt_landing_data', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'page_id' => get_the_ID()
    ]);
}

/**
 * Language landing MaxMind country detection
 */
function tt_lang_landing_get_user_country_info() {
    static $user_country_info = null;

    // Check if the user country info has already been determined
    if ($user_country_info !== null) {
        return $user_country_info;
    }

    // Initialize detection data with default values
    $user_country_info = [
        'country_code' => '',
        'country_name' => ''
    ];

    // Perform geo-location
    try {
        static $reader = null;

        if ($reader === null) {
            // Instantiate the MaxMind GeoIP Reader. This reader object should be reused across lookups as creation of it is expensive.
            $reader = new Reader(__DIR__ . '/GeoLite2-Country.mmdb');
        }

        // Note: On a local server, the IP address making the request is ::1, which is the same as the IPv4 127.0.0.1 localhost IP address
        $user_ip = $_SERVER['REMOTE_ADDR'];

        // Handle local server scenarios where the IP will be IPv6 localhost
        if ($user_ip === '::1') {
            $user_ip = '127.0.0.1';
        }

        // Test IPs
        // $user_ip = '102.217.237.255'; // Argentina IP
        // $user_ip = '104.96.95.255'; // Austria IP
        // $user_ip = '103.109.244.255'; // Belgium IP
        // $user_ip = '104.132.119.255'; // Brazil IP
        // $user_ip = '103.253.99.255'; // Canada IP
        // $user_ip = '212.20.115.57'; // Czechia IP
        // $user_ip = '103.177.229.255'; // Denmark IP
        // $user_ip = '102.38.253.255'; // Estonia IP
        // $user_ip = '102.38.255.255'; // Finland IP
        // $user_ip = '103.232.175.255'; // France IP
        // $user_ip = '102.129.156.255'; // Germany IP
        // $user_ip = '134.255.127.255'; // Hungary IP
        // $user_ip = '103.1.6.255'; // India IP
        // $user_ip = '102.129.205.255'; // Italy IP
        // $user_ip = '103.239.234.255'; // Mexico IP
        // $user_ip = '195.240.48.89'; // Netherlands IP
        // $user_ip = '109.110.174.255'; // Norway IP
        // $user_ip = '104.113.255.255'; // Poland IP
        // $user_ip = '104.133.139.255'; // Portugal IP
        // $user_ip = '104.166.151.255'; // Russia IP
        // $user_ip = '103.97.207.255'; // Spain IP
        // $user_ip = '104.243.207.255'; // Sweden IP
        // $user_ip = '103.187.243.255'; // Switzerland IP
        // $user_ip = '104.121.69.255'; // Ukraine IP
        // $user_ip = '109.177.255.255'; // United Arab Emirates IP
        // $user_ip = '103.205.27.255'; // United Kingdom IP
        // $user_ip = '100.42.175.255'; // United States IP
        // $user_ip = '134.238.220.255'; // Slovakia IP

        // Perform the country lookup
        $record = $reader->country($user_ip);

        // Get country ISO code and name
        $user_country_info['country_code'] = $record->country->isoCode ?? '';
        $user_country_info['country_name'] = $record->country->name ?? '';

    } catch (Exception $e) {
        // Handle exceptions, log if needed
        error_log('GeoIP exception: ' . $e->getMessage());
    }

    return $user_country_info;
}

/**
 * Language landing detection AJAX
 */
add_action('wp_ajax_tt_lang_landing_detection', 'tt_lang_landing_detection_ajax');
add_action('wp_ajax_nopriv_tt_lang_landing_detection', 'tt_lang_landing_detection_ajax');
function tt_lang_landing_detection_ajax() {
    // Initialize response object
    $response = [];

    // Check for the page ID in the request
    $page_id = isset($_POST['page_id']) ? intval($_POST['page_id']) : 0;

    // Get user country information
    $user_country_info  = tt_lang_landing_get_user_country_info();

    // Define test arrays for countries and languages, shuffle them and assign test values
    // $testCountries = [
    //     'NL', 'UG', 'US', 'CA', 'BE', 'CZ', 'BR', // Supported countries
    //     'AF', 'AL', 'DZ', 'AD', 'AO'              // Unsupported countries
    // ];
    // $testLanguages = [
    //     'nl-NL', 'fr-FR', 'en-US', 'en-CA', 'fr-CA', 'fr-BE', 'nl-BE', 'cs-CZ', 'pt-BR', // Supported languages
    //     'en-AF', 'fr-AL', 'es-DZ', 'ar-AD', 'pt-AO'                                      // Unsupported languages
    // ];
    // shuffle($testCountries);
    // shuffle($testLanguages);
    // $user_country = $testCountries[0];
    // $user_language = substr($testLanguages[0], 0, 2);

    // Get the user's preferred language
    $user_language      = substr($_SERVER['HTTP_ACCEPT_LANGUAGE'], 0, 2);
    $user_country       = $user_country_info['country_code'];
    $user_country_name  = $user_country_info['country_name'];

    // Get page SEO
    $seo_title = tt_lang_landing_seo_title($user_country, $page_id);
    $seo_metadesc = tt_lang_landing_seo_metadesc($user_country, $page_id);

    // Load the language landing data from the transient
    $tt_language_landing_data = tt_language_landing_data();
    $matched_locale = $matched_country = null;

    // Step 1: Try to match with IP country
    if (isset($tt_language_landing_data['supportedCountries'][$user_country])) {
        $country_data = $tt_language_landing_data['supportedCountries'][$user_country];
        $locale_key = "{$user_language}_{$user_country}";

        if (isset($country_data['supportedLocales'][$locale_key])) {
            $matched_locale = $country_data['supportedLocales'][$locale_key];
            $matched_country = $user_country;
        } else {
            // Use the first available locale if no exact match
            $firstLocaleKey = array_key_first($country_data['supportedLocales']);
            $matched_locale = $country_data['supportedLocales'][$firstLocaleKey];
            $matched_country = $user_country;
        }
    }

    // Step 2: If no match from the IP country, try to match with the exact language-country combination
    if (empty($matched_locale)) {
        foreach ($tt_language_landing_data['supportedCountries'] as $country => $country_data) {
            foreach ($country_data['supportedLocales'] as $locale_key => $locale_data) {
                if ($locale_key === "{$user_language}_") {
                    $matched_locale = $locale_data;
                    $matched_country = $country;
                }
            }

            if($matched_locale)
                break;
        }
    }

    // Step 3: If still no match, fallback to unsupported locale or last-last case general default (en_US)
    if (empty($matched_locale)) {
        if (isset($tt_language_landing_data['unsupportedCountries']) && !empty($user_country_name)) {
            // Replace unsupported country welcome message placeholder with detected country
            $tt_language_landing_data['unsupportedCountries']['welcomeMessage'] = str_replace('{country_name}', $user_country_name, $tt_language_landing_data['unsupportedCountries']['welcomeMessage']);

            // Indicate that specific elements should be hidden for unsupported countries
            $response['hide_elements'] = true;
        } else {
            // Default to a general option (e.g., US)
            $matched_country = 'US';
            $matched_locale = $tt_language_landing_data['supportedCountries']['US']['supportedLocales']['en_US'];
        }
    }

    // Prepare the response data
    $response = array_merge($response, [
        'seo_title'             => $seo_title,
        'seo_metadesc'          => $seo_metadesc,
        'user_country'          => $user_country,
        'user_language'         => $user_language ?: 'en',
        'matched_locale'        => $matched_locale,
        'matched_country'       => $matched_country,
        'unsupported_countries' => $tt_language_landing_data['unsupportedCountries']
    ]);

    // Send the response back to the client
    wp_send_json_success($response);

    // Always die in functions echoing ajax content
    wp_die();
}

/**
 * Remove the YOAST SEO title and metadesc elements
 * .com landing page ID: 26607
 *
 * @param array $presenters The registered presenters.
 *
 * @return array The remaining presenters.
 */
add_action( 'wpseo_frontend_presenters', 'remove_canonical_presenter', 999999999 );
function remove_canonical_presenter( $presenters ) {
    // Check if we're on the specific landing page
    if (is_page(26607)) {
        return array_map( function( $presenter ) {
            if (
                ! $presenter instanceof Yoast\WP\SEO\Presenters\Title_Presenter &&
                ! $presenter instanceof Yoast\WP\SEO\Presenters\Meta_Description_Presenter
            ) {
                return $presenter;
            }
        }, $presenters );
    }
}

/**
 * Language landing render default SEO title & description
 * .com landing page ID: 26607
 */
add_action('wp_head', 'tt_lang_landing_render_seo_title_metadesc', 1);
function tt_lang_landing_render_seo_title_metadesc($title) {
    // Check if we're on the specific landing page
    $landing_page_id = 26607;

    if (is_page($landing_page_id)) {
        $title = get_post_meta($landing_page_id, 'wpcf-tt_lang_landing_default_seo_title', true);
        $metadesc = get_post_meta($landing_page_id, 'wpcf-tt_lang_landing_default_seo_metadesc', true);
        ?>

        <title><?php echo $title; ?></title>
        <meta name="description" content="<?php echo $metadesc; ?>">

        <?php
    }
}

/**
 * Language landing custom SEO title
 * .com landing page ID: 26607
 */
function tt_lang_landing_seo_title($user_country, $landing_page_id) {
    $title = '';

    if ($user_country != '') {
        $custom_title_meta_key = 'wpcf-tt_lang_landing_' . strtolower($user_country) . '_seo_title';
        $custom_title = get_post_meta($landing_page_id, $custom_title_meta_key, true);

        if(!empty($custom_title))
            $title = $custom_title;
    }

    return esc_html($title);
}

/**
 * Language landing custom SEO description
 * .com landing page ID: 26607
 */
function tt_lang_landing_seo_metadesc($user_country, $landing_page_id) {
    $metadesc = '';

    if ($user_country != '') {
        $custom_desc_meta_key = 'wpcf-tt_lang_landing_' . strtolower($user_country) . '_seo_metadesc';
        $custom_metadesc = get_post_meta($landing_page_id, $custom_desc_meta_key, true);

        if(!empty($custom_metadesc))
            $metadesc = $custom_metadesc;
    }

    return esc_html($metadesc);
}

/*
 *
 */
add_filter( 'monsterinsights_tracking_analytics_script_attributes', 'theme_monsterinsights_tracking_analytics_script_attributes' );
function theme_monsterinsights_tracking_analytics_script_attributes( $default_attributes ) {
    if(is_page(26607)) {
        $default_attributes['data-cfasync'] = '';
    }

    return $default_attributes;
}