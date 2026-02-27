<?php
/**
 * Modern-2026 Theme Functions
 * Template WordPress premium optimisé pour Elementor
 * Business model: 800-1500€ par site + 50-200€/mois maintenance
 */

// Sécurité
if (!defined('ABSPATH')) {
    exit;
}

// ========== CONSTANTES ==========
define('MODERN2026_VERSION', '1.0.0');
define('MODERN2026_THEME_DIR', get_template_directory());
define('MODERN2026_THEME_URI', get_template_directory_uri());

// ========== CONFIGURATION DU THÈME ==========
function modern2026_setup() {
    // Support des fonctionnalités WordPress
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    add_theme_support('customize-selective-refresh-widgets');
    add_theme_support('responsive-embeds');
    add_theme_support('align-wide');
    add_theme_support('editor-styles');
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));
    
    // Support Elementor
    add_theme_support('elementor');
    
    // Tailles d'images personnalisées
    add_image_size('modern2026-hero', 1920, 1080, true);
    add_image_size('modern2026-card', 400, 300, true);
    add_image_size('modern2026-square', 600, 600, true);
}
add_action('after_setup_theme', 'modern2026_setup');

// ========== SCRIPTS ET STYLES ==========
function modern2026_scripts() {
    // Google Fonts
    wp_enqueue_style(
        'modern2026-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap',
        array(),
        null
    );
    
    // Style principal
    wp_enqueue_style(
        'modern2026-style',
        get_stylesheet_uri(),
        array('modern2026-fonts'),
        MODERN2026_VERSION
    );
    
    // Script principal
    wp_enqueue_script(
        'modern2026-script',
        MODERN2026_THEME_URI . '/js/main.js',
        array(),
        MODERN2026_VERSION,
        true
    );
}
add_action('wp_enqueue_scripts', 'modern2026_scripts');

// ========== MENUS DE NAVIGATION ==========
function modern2026_register_menus() {
    register_nav_menus(array(
        'primary' => __('Menu Principal', 'modern2026'),
        'footer'  => __('Menu Footer', 'modern2026'),
    ));
}
add_action('init', 'modern2026_register_menus');

// ========== ZONES DE WIDGETS ==========
function modern2026_widgets_init() {
    // Sidebar principale
    register_sidebar(array(
        'name'          => __('Sidebar', 'modern2026'),
        'id'            => 'sidebar-1',
        'description'   => __('Ajoutez des widgets ici.', 'modern2026'),
        'before_widget' => '<section id="%1$s" class="widget %2$s card">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
    
    // Footer widgets
    for ($i = 1; $i <= 4; $i++) {
        register_sidebar(array(
            'name'          => sprintf(__('Footer %d', 'modern2026'), $i),
            'id'            => 'footer-' . $i,
            'description'   => sprintf(__('Colonne %d du footer.', 'modern2026'), $i),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h4 class="widget-title">',
            'after_title'   => '</h4>',
        ));
    }
}
add_action('widgets_init', 'modern2026_widgets_init');

// ========== SUPPORT ELEMENTOR ==========
function modern2026_elementor_support() {
    // Enregistrer les emplacements Elementor
    if (class_exists('\Elementor\Plugin')) {
        $elementor = \Elementor\Plugin::instance();
        
        $elementor->theme_builder->register_location('header');
        $elementor->theme_builder->register_location('footer');
        $elementor->theme_builder->register_location('single');
        $elementor->theme_builder->register_location('archive');
    }
}
add_action('elementor/theme/register_locations', 'modern2026_elementor_support');

// ========== FONCTIONS COMMERCIALES ==========
// Shortcode pour afficher le prix
function modern2026_price_shortcode($atts) {
    $atts = shortcode_atts(array(
        'type' => 'basic',
    ), $atts, 'modern2026_price');
    
    $prices = array(
        'basic'    => '800€',
        'pro'      => '1200€',
        'premium'  => '1500€',
        'maintenance' => '50-200€/mois',
    );
    
    return isset($prices[$atts['type']]) ? $prices[$atts['type']] : '800€';
}
add_shortcode('modern2026_price', 'modern2026_price_shortcode');

// Shortcode pour les caractéristiques
function modern2026_features_shortcode() {
    ob_start();
    ?>
    <div class="grid grid-3">
        <div class="card text-center">
            <div class="card-icon">
                <i>🎨</i>
            </div>
            <h3>Design Premium</h3>
            <p>Palette noir/or/bleu, typographie élégante, animations smooth</p>
        </div>
        
        <div class="card text-center">
            <div class="card-icon">
                <i>⚡</i>
            </div>
            <h3>Performance</h3>
            <p>Lighthouse 95+, chargement &lt; 2s, optimisé pour mobile</p>
        </div>
        
        <div class="card text-center">
            <div class="card-icon">
                <i>🔒</i>
            </div>
            <h3>Sécurité</h3>
            <p>Firewall, backup automatique, protection contre injections</p>
        </div>
    </div>
    <?php
    return ob_get_clean();
}
add_shortcode('modern2026_features', 'modern2026_features_shortcode');

// ========== SÉCURITÉ ==========
// Désactiver les emojis pour la performance
function modern2026_disable_emojis() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
}
add_action('init', 'modern2026_disable_emojis');

// Désactiver XML-RPC
add_filter('xmlrpc_enabled', '__return_false');

// ========== PERFORMANCE ==========
// Limiter les révisions
if (!defined('WP_POST_REVISIONS')) {
    define('WP_POST_REVISIONS', 3);
}

// Désactiver les heartbeats sauf dans l'admin
function modern2026_disable_heartbeat() {
    if (!is_admin()) {
        wp_deregister_script('heartbeat');
    }
}
add_action('init', 'modern2026_disable_heartbeat');

// ========== CONFIGURATION PAR DÉFAUT ==========
function modern2026_theme_activation() {
    if (!get_option('modern2026_activated')) {
        // Permaliens SEO
        update_option('permalink_structure', '/%postname%/');
        
        // Fuseau horaire
        update_option('timezone_string', 'Europe/Paris');
        
        // Formats de date
        update_option('date_format', 'j F Y');
        update_option('time_format', 'H:i');
        
        // Description du site
        update_option('blogdescription', __('Site professionnel Modern-2026', 'modern2026'));
        
        // Marquer comme activé
        update_option('modern2026_activated', true);
    }
}
add_action('after_switch_theme', 'modern2026_theme_activation');

// ========== FONCTIONS UTILITAIRES ==========
// Classes CSS pour le body
function modern2026_body_classes($classes) {
    // Page actuelle
    if (is_page()) {
        $classes[] = 'page-' . get_post_field('post_name');
    }
    
    // Pas de sidebar
    if (!is_active_sidebar('sidebar-1')) {
        $classes[] = 'no-sidebar';
    }
    
    return $classes;
}
add_filter('body_class', 'modern2026_body_classes');

// Longueur d'extrait
function modern2026_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'modern2026_excerpt_length');

// "Lire la suite"
function modern2026_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'modern2026_excerpt_more');