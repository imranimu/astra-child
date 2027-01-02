<?php
/**
 * Astra Child Theme functions
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ASTRA_CHILD_VERSION', '1.0.0' );

/**
 * Enqueue child theme styles (loads after parent's styles).
 */
function astra_child_enqueue_styles() {
	wp_enqueue_style(
		'astra-child-theme-css',
		get_stylesheet_directory_uri() . '/style.css',
		array( 'astra-theme-css' ),
		filemtime( get_stylesheet_directory() . '/style.css' )
	);
}
add_action( 'wp_enqueue_scripts', 'astra_child_enqueue_styles', 15 );

/* Add your custom PHP functions below */

// Auto Dynamic Hreflang Tags for Multilingual Pages
add_action('wp_head', function() {
    $pairs = [
        [
            'paths' => ['/about-us-2/', '/about-us-spanish/'],
            'en'    => 'https://erp.smartpublicschool.org/about-us-2/',
            'es'    => 'https://erp.smartpublicschool.org/about-us-spanish/'
        ],
        [
            'paths' => ['/adult-driver-ed/', '/educacion-vial-para-adultos/'],
            'en'    => 'https://erp.smartpublicschool.org/adult-driver-ed/',
            'es'    => 'https://erp.smartpublicschool.org/educacion-vial-para-adultos/'
        ],
        [
            'paths' => ['/teen-driver-ed/', '/teen-driver-ed-spanish/'],
            'en'    => 'https://erp.smartpublicschool.org/teen-driver-ed/',
            'es'    => 'https://erp.smartpublicschool.org/teen-driver-ed-spanish/'
        ],
        [
            'paths' => ['/contact-us/', '/contact-us-spanish/'],
            'en'    => 'https://erp.smartpublicschool.org/contact-us/',
            'es'    => 'https://erp.smartpublicschool.org/contact-us-spanish/'
        ],
        [
            'paths' => ['/', '/home-spanish/'],
            'en'    => 'https://erp.smartpublicschool.org/',
            'es'    => 'https://erp.smartpublicschool.org/home-spanish/'
        ],
        [
            'paths' => ['/online-drivers-ed-dallas/', '/online-drivers-ed-dallas-spanish/'],
            'en'    => 'https://erp.smartpublicschool.org/online-drivers-ed-dallas/',
            'es'    => 'https://erp.smartpublicschool.org/online-drivers-ed-dallas-spanish/'
        ]
    ];

    $current_path = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') . '/';

    foreach ($pairs as $pair) {
        if (in_array($current_path, $pair['paths'])) {
            echo '<link rel="alternate" hreflang="en" href="' . esc_url($pair['en']) . '" />' . "\n";
            echo '<link rel="alternate" hreflang="es" href="' . esc_url($pair['es']) . '" />' . "\n";
            echo '<link rel="alternate" hreflang="x-default" href="' . esc_url($pair['en']) . '" />' . "\n";
            break;
        }
    }
}, 1);
// Astra থিমের সব ডিফল্ট স্কিমা বন্ধ করার ফিল্টার
add_filter( 'astra_schema_enabled', '__return_false' );

function custom_home_url_shortcode() {
    return esc_url( home_url( '/' ) );
}
add_shortcode( 'my_home_url', 'custom_home_url_shortcode' );

function sps_home_url_shortcode( $atts ) {
    $atts = shortcode_atts( array(
        'path' => '/',
    ), $atts, 'home_url' );

    return esc_url( home_url( $atts['path'] ) );
}
add_shortcode( 'home_url', 'sps_home_url_shortcode' );

/**
 * Spanish URLs for duplicated WordPress Pages.
 *
 * English: /page-slug/
 * Spanish: /es/spanish-page-slug/
 * Spanish Home: /es/
 */

/**
 * 1. Add a language selector to the Page editor.
 */
add_action('add_meta_boxes_page', function () {
    add_meta_box(
        'spanish_page_language',
        'Page Language',
        function ($page) {
            wp_nonce_field('save_page_language', 'page_language_nonce');
            $language = get_post_meta($page->ID, '_page_language', true);
            ?>
            <label for="page_language">Language:</label>
            <select name="page_language" id="page_language">
                <option value="en" <?php selected($language, 'en'); ?>>English</option>
                <option value="es" <?php selected($language, 'es'); ?>>Spanish</option>
            </select>
            <?php
        },
        'page',
        'side',
        'default'
    );
});

/**
 * 2. Save the selected language.
 */
add_action('save_post_page', function ($page_id) {
    if (
        !isset($_POST['page_language_nonce']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['page_language_nonce'])), 'save_page_language')
    ) {
        return;
    }

    if (
        (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) ||
        !current_user_can('edit_page', $page_id) ||
        !isset($_POST['page_language'])
    ) {
        return;
    }

    $language = sanitize_key(wp_unslash($_POST['page_language']));

    if (in_array($language, ['en', 'es'], true)) {
        update_post_meta($page_id, '_page_language', $language);
    }
});

/**
 * 3. Register /es/ AND /es/{page-slug}/ URLs.
 */
add_action('init', function () {
    // /es/ -> custom query var
    add_rewrite_rule(
        '^es/?$',
        'index.php?kukd_spanish_home=1',
        'top'
    );

    // /es/{page-slug}/ -> Spanish pages
    add_rewrite_rule(
        '^es/([^/]+)/?$',
        'index.php?pagename=$matches[1]&kukd_page_language=es',
        'top'
    );
});

/**
 * 4. Register custom query variables.
 */
add_filter('query_vars', function ($vars) {
    $vars[] = 'kukd_page_language';
    $vars[] = 'kukd_spanish_home'; // New var
    return $vars;
});

/**
 * 5. Force WordPress to load the Spanish Home Page for /es/
 */
add_action('pre_get_posts', function ($query) {
    if (is_admin() || !$query->is_main_query()) {
        return;
    }

    // Handle /es/ (Spanish Home)
    if ($query->get('kukd_spanish_home') == 1) {
        // Apnar Spanish home page er slug ba ID ekhane din
        $spanish_home_slug = 'home-spanish'; 
        $page = get_page_by_path($spanish_home_slug);

        if ($page) {
            $query->set('page_id', $page->ID);
            $query->set('post_type', 'page');
            $query->is_home = false;
            $query->is_front_page = true;
            $query->is_page = true;
            $query->is_singular = true;
        }
        return;
    }

    // Handle /es/{page-slug}/
    if ($query->get('kukd_page_language') === 'es') {
        $query->set('post_type', 'page');
        $query->set('meta_query', [
            [
                'key'     => '_page_language',
                'value'   => 'es',
                'compare' => '=',
            ],
        ]);
    }
});

/**
 * 6. Generate the Spanish Page permalink.
 */
add_filter('page_link', function ($url, $page_id) {
    if (get_post_meta($page_id, '_page_language', true) !== 'es') {
        return $url;
    }

    // Spanish home page er slug holo 'home-spanish', setar link /es/ hobe
    if (get_post_field('post_name', $page_id) === 'home-spanish') {
        return home_url('/es/');
    }

    $slug = get_post_field('post_name', $page_id);
    return home_url('/es/' . $slug . '/');
}, 10, 2);

/**
 * 7. Redirect old Spanish Page URLs to the new URL.
 */
add_action('template_redirect', function () {
    // Jodi user /es/home-spanish/ e ashe, take /es/ e pathiye din
    if (is_page('home-spanish') && !get_query_var('kukd_spanish_home')) {
        wp_safe_redirect(home_url('/es/'), 301);
        exit;
    }

    if (!is_page() || get_query_var('kukd_page_language') === 'es' || get_query_var('kukd_spanish_home')) {
        return;
    }

    $page_id = get_queried_object_id();

    if (!$page_id || get_post_meta($page_id, '_page_language', true) !== 'es') {
        return;
    }

    wp_safe_redirect(get_permalink($page_id), 301);
    exit;
});

// Promo Top Bar shortcode
$aauto_promo_top_bar_file = get_stylesheet_directory() . '/inc/promo-top-bar.php';
if ( file_exists( $aauto_promo_top_bar_file ) ) {
    require_once $aauto_promo_top_bar_file;
}

// Course Cards shortcode
$aauto_course_cards_file = get_stylesheet_directory() . '/inc/course-cards.php';
if ( file_exists( $aauto_course_cards_file ) ) {
    require_once $aauto_course_cards_file;
}

require_once get_stylesheet_directory() . '/inc/lang-switch-btn.php';