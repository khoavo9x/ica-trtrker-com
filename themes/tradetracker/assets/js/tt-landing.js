/**
 *
 */
window.addEventListener('DOMContentLoaded', function(event) {

    tt_language_landing_detect();
    tt_language_landing_locale_selection_event_handlers();
    tt_language_landing_handle_continents_nav();

    console.log('DEBUG: tt-landing.js loaded');

});

/**
 *
 */
function tt_language_landing_detect() {
    // Initialize tt_landing_data if not already defined
    if (typeof window.tt_landing_data === 'undefined') {
        window.tt_landing_data = {};
    }

    // Fetch user locale data using the Fetch API
    fetch(tt_landing_data.ajax_url, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
        },
        body: new URLSearchParams({
            action: 'tt_lang_landing_detection',
            page_id: tt_landing_data.page_id
        })
    })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                // Update the tt_landing_data object with the response data
                window.tt_landing_data = data.data;

                // Remove initial skeleton / loading class
                const langLandingTop = document.querySelector('.lang-landing-top');
                if (langLandingTop) {
                    langLandingTop.classList.remove('skeleton');
                }

                // Update SEO info
                tt_language_landing_seo();

                // Initialize user locale with the updated data
                tt_language_landing_init_user_locale();
            } else {
                console.error('Server responded with an error:', data);
            }
        })
        .catch(error => {
            console.error('Fetch operation failed:', error);
        });
}

/**
 *
 */
function tt_language_landing_seo() {
    // Check if the <title> element exists
    let titleElement = document.querySelector('head > title');
    if (!titleElement) {
        // Create the <title> element if it doesn't exist
        titleElement = document.createElement('title');
        document.head.appendChild(titleElement);
    }
    // Set the content of the <title> element
    if(window.tt_landing_data.seo_title)
        titleElement.innerHTML = window.tt_landing_data.seo_title;

    // Check if the <meta name="description"> element exists
    let metaDescriptionElement = document.querySelector('head > meta[name="description"]');
    if (!metaDescriptionElement) {
        // Create the <meta name="description"> element if it doesn't exist
        metaDescriptionElement = document.createElement('meta');
        metaDescriptionElement.setAttribute('name', 'description');
        document.head.appendChild(metaDescriptionElement);
    }
    // Set the content of the <meta name="description"> element
    if(window.tt_landing_data.seo_metadesc)
        metaDescriptionElement.setAttribute('content', window.tt_landing_data.seo_metadesc);
}

/**
 *
 */
function tt_language_landing_init_user_locale() {
    // Detected country and language (fall back to en if not present or there are issues with the detection)
    const userCountry = tt_landing_data.user_country;
    const userLanguage = tt_landing_data.user_language;

    // console.log(userCountry);
    // console.log(userLanguage);

    // Split userLanguage to get language and region
    const [languageCode, languageCountryCode] = userLanguage.split('-');

    // Select the lang-landing-list and user locales list
    const langLandingList = document.querySelector('.lang-landing-list');
    const userLocalesList = document.getElementById('lang_landing_user_locales');
    const langMultiModalElement = document.getElementById('lang_multi_modal');
    const langMultiModalLocalesElement = document.getElementById('lang_modal_locales');
    const langLandingTitle = document.getElementById('lang_landing_title');
    const langLandingWelcomeMessage = document.getElementById('lang_landing_welcome_message');
    const langLandingRememberSelectionMessage = document.getElementById('lang_landing_remember_selection_message');
    const langLandingSelectDifferentMessage = document.getElementById('lang_landing_select_different_message');
    const langLandingClickHereMessage = document.getElementById('lang_landing_click_here_message');

    // Clear any existing items in the user locales list
    if (userLocalesList) userLocalesList.innerHTML = '';
    if (langMultiModalLocalesElement) langMultiModalLocalesElement.innerHTML = '';

    // Check if the localized data is available
    let title = null;
    let welcomeMessage = null;
    let rememberSelectionMessage = null;
    let selectDifferentMessage = null;
    let clickHereMessage = null;

    // Handle unsupported countries or fallback to general default
    if (tt_landing_data.hide_elements && typeof tt_landing_data.unsupported_countries !== 'undefined' && tt_landing_data.unsupported_countries) {
        // Show unsupported country welcome message
        langLandingWelcomeMessage.innerHTML = tt_landing_data.unsupported_countries.welcomeMessage;

        // Show title
        title = tt_landing_data.unsupported_countries.title;
        if (title) {
            langLandingTitle.innerHTML = title;
        }

        // Hide specific elements for unsupported countries
        const langLandingUserLocaleWrapper = document.getElementById('lang_landing_user_locale_wrapper');
        const langLandingRememberSelectionWrapper = document.getElementById('lang_landing_remember_selection_wrapper');

        if (langLandingUserLocaleWrapper) {
            langLandingUserLocaleWrapper.style.display = 'none';
        }
        if (langLandingRememberSelectionWrapper) {
            langLandingRememberSelectionWrapper.style.display = 'none';
        }
        if (langLandingSelectDifferentMessage) {
            langLandingSelectDifferentMessage.style.display = 'none';
        }
    }

    // Iterate over each list item in lang-landing-list
    if(tt_landing_data.matched_locale || tt_landing_data.matched_country) {
        langLandingList.querySelectorAll('li').forEach(item => {
            const itemLocale = item.querySelector('a').getAttribute('data-locale');
            const itemCountry = item.getAttribute('data-country');

            if (tt_landing_data.matched_locale && itemCountry === tt_landing_data.matched_country && item.classList.contains('multi-locale')) {
                // Directly clone and append multi-locale items
                const clonedItem = item.cloneNode(true);
                userLocalesList.appendChild(clonedItem);
            }
            else if (itemLocale && !item.classList.contains('hidden-locale')) {
                const [itemLanguage, itemCountryCode] = itemLocale.split('_');

                if (tt_landing_data.matched_locale && itemLanguage === tt_landing_data.matched_locale.language && itemCountryCode.toUpperCase() === tt_landing_data.matched_country) {
                    // Clone the matching item and append it to the user locales list
                    const clonedItem = item.cloneNode(true);
                    userLocalesList.appendChild(clonedItem);
                }
            }

            // Make sure to attach modal handling on cloned DOM button element
            tt_language_landing_locale_selection_event_handlers();
        });

        // Display various locale texts
        title = tt_landing_data.matched_locale.title;
        welcomeMessage = tt_landing_data.matched_locale.welcomeMessage;
        rememberSelectionMessage = tt_landing_data.matched_locale.rememberSelectionMessage;
        selectDifferentMessage = tt_landing_data.matched_locale.selectDifferentMessage;
        clickHereMessage = tt_landing_data.matched_locale.clickHereMessage;

        if (langLandingTitle && title) {
            langLandingTitle.innerHTML = title;
        }
        if (langLandingWelcomeMessage && welcomeMessage) {
            langLandingWelcomeMessage.innerHTML = welcomeMessage;
        }
        if (langLandingRememberSelectionMessage && rememberSelectionMessage) {
            langLandingRememberSelectionMessage.innerHTML = rememberSelectionMessage;
        }
        if (langLandingSelectDifferentMessage && selectDifferentMessage) {
            langLandingSelectDifferentMessage.innerHTML = selectDifferentMessage;
        }
        if (langLandingClickHereMessage && clickHereMessage) {
            langLandingClickHereMessage.innerHTML = clickHereMessage;
        }
    }
}

/**
 * Handle click and set cookie
 */
function tt_language_landing_handle_locale_click(event, rememberSelection) {
    const link = event.currentTarget;
    const localeCookie = link.getAttribute('data-locale-cookie');
    const href = link.getAttribute('href');

    if (rememberSelection) {
        tt_language_landing_set_cookie('tt_remember_locale', localeCookie, 365); // Set cookie for 1 year
    }
}

/**
 * Locale selection event handlers
 */
function tt_language_landing_locale_selection_event_handlers() {
    // Event listeners for main list
    document.querySelectorAll('#lang_landing_main_list .lang-landing-cta:not(.modal-multi-locale)').forEach(link => {
        link.addEventListener('click', function(event) {
            tt_language_landing_handle_locale_click(event, true); // Always remember selection for main list
        });
    });

    // Event listeners for user locales list
    document.querySelectorAll('#lang_landing_user_locales .lang-landing-cta:not(.modal-multi-locale)').forEach(link => {
        link.addEventListener('click', function(event) {
            const rememberSelectionCheckbox = document.getElementById('lang_landing_remember_selection');
            const rememberSelection = rememberSelectionCheckbox.checked;
            tt_language_landing_handle_locale_click(event, rememberSelection);
        });
    });

    // Event listener for modal-multi-locale links
    document.querySelectorAll('.modal-multi-locale').forEach(link => {
        link.addEventListener('click', function(event) {
            event.preventDefault(); // Prevent default link behavior

            // Determine the source of the click
            const isFromMainList = link.closest('#lang_landing_main_list') !== null;

            console.log('DEBUG link: ', link);
            console.log('DEBUG isFromMainList: ', isFromMainList);

            // Pass the event and context to the modal handler
            tt_language_landing_handle_modal(event, isFromMainList);
        });
    });
}

/**
 * Multi-locale modal
 */
function tt_language_landing_handle_modal(event, isFromMainList) {
    // Clear the lang_modal_locales element
    const langModalLocales = document.getElementById('lang_modal_locales');
    langModalLocales.innerHTML = '';

    // Get the data-country attribute of the clicked link's parent <li> element
    const parentLi = event.currentTarget.closest('li');
    const dataCountry = parentLi.getAttribute('data-country');

    // Loop through lang-landing-list to find matching hidden-locale elements
    document.querySelectorAll('li.hidden-locale').forEach(hiddenLocale => {
        const hiddenLocaleCountry = hiddenLocale.getAttribute('data-country');

        if (hiddenLocaleCountry === dataCountry) {
            // Clone and append the matching hidden-locale elements
            const clonedHiddenLocale = hiddenLocale.cloneNode(true);
            langModalLocales.appendChild(clonedHiddenLocale);

            // Add click event to cloned hidden locale
            clonedHiddenLocale.querySelector('.lang-landing-cta').addEventListener('click', function(event) {
                const rememberSelectionCheckbox = document.getElementById('lang_landing_remember_selection');
                const rememberSelection = rememberSelectionCheckbox.checked;

                if (isFromMainList) {
                    tt_language_landing_handle_locale_click(event, true);
                } else {
                    tt_language_landing_handle_locale_click(event, rememberSelection);
                }
            });
        }
    });

    // Show the modal
    tt_language_landing_show_modal();

    // Add event listener to the modal close button
    document.querySelector('.modal-close .btn-close').addEventListener('click', function () {
        tt_language_landing_hide_modal(); // Hide the modal
    });

    // Add event listener to close the modal on click outside
    // document.addEventListener('click', function (event) {
    //     const modal = document.getElementById('lang_multi_modal');
    //     const modalContent = modal.querySelector('.modal-body');

    //     console.log(modal);
    //     console.log(modalContent);

    //     if (modal.classList.contains('tt-show') && !modalContent.contains(event.target)) {
    //         tt_language_landing_hide_modal();
    //     }
    // });
}

/**
 * Function to show the modal
 */
function tt_language_landing_show_modal() {
    const modal = document.getElementById('lang_multi_modal');
    modal.classList.add('tt-show'); // Add a class to make the modal visible
}

/**
 * Function to hide the modal
 */
function tt_language_landing_hide_modal() {
    const modal = document.getElementById('lang_multi_modal');
    modal.classList.remove('tt-show'); // Remove the class to hide the modal
}

/**
 * Continents navigation
 */
function tt_language_landing_handle_continents_nav() {
    const nav_buttons = document.querySelectorAll('.continent-nav button');
    const list_items = document.querySelectorAll('.lang-landing-list li');
    const main_list = document.getElementById('lang_landing_main_list');

    nav_buttons.forEach(link => {
        link.addEventListener('click', function(event) {
            event.preventDefault();

            // Remove the active class from all nav links
            nav_buttons.forEach(navLink => navLink.classList.remove('active'));

            // Add the active class to the clicked nav link
            this.classList.add('active');

            const continent = this.getAttribute('data-continent');

            // Check which continent button was clicked and toggle the 'filtered' class depending on the continent data
            if (continent === 'all') {
                main_list.classList.remove('filtered');
            } else {
                main_list.classList.add('filtered');
            }

            list_items.forEach(item => {
                if (continent === 'all' || item.getAttribute('data-continent') === continent) {
                    item.style.display = 'list-item';
                } else {
                    item.style.display = 'none';
                }
            });
        });
    });
}