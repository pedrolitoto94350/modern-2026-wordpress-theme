<?php
/**
 * Template principal Modern-2026
 * Optimisé pour Elementor
 *
 * @package Modern-2026
 */

// Sécurité
if (!defined('ABSPATH')) {
    exit;
}

// Début du document HTML
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    
    <?php
    // Header via Elementor ou thème par défaut
    if (function_exists('elementor_theme_do_location') && elementor_theme_do_location('header')) {
        // Header géré par Elementor
        elementor_theme_do_location('header');
    } else {
        // Header par défaut Modern-2026
        ?>
        <header id="masthead" class="site-header">
            <div class="container">
                <div class="site-branding">
                    <?php
                    if (has_custom_logo()) {
                        the_custom_logo();
                    } else {
                        ?>
                        <h1 class="site-title">
                            <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                                <?php bloginfo('name'); ?>
                            </a>
                        </h1>
                        <?php
                        $modern2026_description = get_bloginfo('description', 'display');
                        if ($modern2026_description || is_customize_preview()) {
                            ?>
                            <p class="site-description"><?php echo $modern2026_description; ?></p>
                            <?php
                        }
                    }
                    ?>
                </div>

                <nav id="site-navigation" class="main-navigation">
                    <?php
                    wp_nav_menu(array(
                        'theme_location' => 'primary',
                        'menu_id'        => 'primary-menu',
                        'container'      => false,
                        'fallback_cb'    => false,
                    ));
                    ?>
                </nav>
            </div>
        </header>
        <?php
    }
    ?>

    <div id="content" class="site-content">
        <main id="primary" class="site-main">
            
            <?php
            // Contenu principal
            if (have_posts()) :
                
                // Boucle WordPress standard
                while (have_posts()) :
                    the_post();
                    
                    // Vérifier si la page utilise Elementor
                    if (class_exists('\Elementor\Plugin') && \Elementor\Plugin::$instance->db->is_built_with_elementor(get_the_ID())) {
                        // Afficher le contenu Elementor
                        the_content();
                    } else {
                        // Contenu WordPress standard
                        ?>
                        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                            
                            <?php if (!is_front_page()) : ?>
                                <header class="entry-header section bg-light">
                                    <div class="container">
                                        <?php the_title('<h1 class="entry-title">', '</h1>'); ?>
                                    </div>
                                </header>
                            <?php endif; ?>

                            <div class="entry-content section">
                                <div class="container">
                                    <?php
                                    the_content();
                                    ?>
                                </div>
                            </div>
                        </article>
                        <?php
                    }
                    
                endwhile;
                
            else :
                // Aucun contenu
                ?>
                <section class="no-results not-found section">
                    <div class="container text-center">
                        <h1 class="page-title"><?php esc_html_e('Aucun contenu trouvé', 'modern2026'); ?></h1>
                        <p><?php esc_html_e('Utilisez Elementor pour créer votre contenu.', 'modern2026'); ?></p>
                    </div>
                </section>
                <?php
                
            endif;
            ?>
            
        </main><!-- #main -->
        
        <?php
        // Sidebar
        if (!class_exists('\Elementor\Plugin') || !\Elementor\Plugin::$instance->preview->is_preview_mode()) {
            get_sidebar();
        }
        ?>
        
    </div><!-- #content -->

    <?php
    // Footer via Elementor ou thème par défaut
    if (function_exists('elementor_theme_do_location') && elementor_theme_do_location('footer')) {
        // Footer géré par Elementor
        elementor_theme_do_location('footer');
    } else {
        // Footer par défaut Modern-2026
        ?>
        <footer id="colophon" class="site-footer">
            <div class="footer-content section bg-dark">
                <div class="container">
                    <div class="grid grid-4">
                        
                        <!-- Colonne 1 : À propos -->
                        <div class="footer-column">
                            <h4><?php esc_html_e('À propos', 'modern2026'); ?></h4>
                            <?php
                            if (has_custom_logo()) {
                                the_custom_logo();
                            } else {
                                ?>
                                <h3 class="site-title"><?php bloginfo('name'); ?></h3>
                                <?php
                            }
                            ?>
                        </div>
                        
                        <!-- Colonne 2 : Liens rapides -->
                        <div class="footer-column">
                            <h4><?php esc_html_e('Liens rapides', 'modern2026'); ?></h4>
                            <?php
                            wp_nav_menu(array(
                                'theme_location' => 'primary',
                                'menu_id'        => 'footer-quick-links',
                                'container'      => false,
                                'depth'          => 1,
                                'fallback_cb'    => false,
                            ));
                            ?>
                        </div>
                        
                        <!-- Colonne 3 : Widgets footer 1 -->
                        <?php if (is_active_sidebar('footer-1')) : ?>
                            <div class="footer-column">
                                <?php dynamic_sidebar('footer-1'); ?>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Colonne 4 : Widgets footer 2 -->
                        <?php if (is_active_sidebar('footer-2')) : ?>
                            <div class="footer-column">
                                <?php dynamic_sidebar('footer-2'); ?>
                            </div>
                        <?php endif; ?>
                        
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="container">
                    <div class="footer-bottom-content">
                        <p>
                            &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?> - 
                            <?php esc_html_e('Tous droits réservés.', 'modern2026'); ?>
                        </p>
                        
                        <p class="theme-credit">
                            <?php
                            printf(
                                /* translators: %s: Theme name. */
                                esc_html__('Thème: %s', 'modern2026'),
                                '<a href="https://modern-2026.com" target="_blank">Modern-2026</a>'
                            );
                            ?>
                        </p>
                    </div>
                </div>
            </div>
        </footer>
        <?php
    }
    ?>
    
</div><!-- #page -->

<?php
// Scripts de fin
wp_footer();
?>

</body>
</html>