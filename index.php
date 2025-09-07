<?php
/**
 * The main template file.
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 * Learn more: http://codex.wordpress.org/Template_Hierarchy
 *
 * @package TopShop
 */

get_header(); ?>
    
    <?php if ( ! is_front_page() ) : ?>
        
        <?php if ( function_exists( 'bcn_display' ) ) : ?>
        <div class="breadcrumbs">
            <?php bcn_display(); ?>
        </div>
        <?php endif; ?>
    
    <?php endif; ?>

	<div id="primary" class="content-area <?php echo ( get_theme_mod( 'topshop-setting-blog-full-width', false ) ) ? sanitize_html_class( 'content-area-full' ) : ''; ?>">
		<main id="main" class="site-main" role="main">
        
        <?php get_template_part( '/templates/titlebar' ); ?>

        <?php if ( have_posts() ) : ?>
        
            <div class="topshop-list-wrap <?php echo sanitize_html_class( get_theme_mod( 'topshop-blog-layout', customizer_library_get_default( 'topshop-blog-layout' ) ) ); ?>">

                <?php /* Start the Loop */ ?>
                <?php while ( have_posts() ) : the_post(); ?>

                    <?php
                        /* Include the Post-Format-specific template for the content.
                        * If you want to override this in a child theme, then include a file
                        * called content-___.php (where ___ is the Post Format name) and that will be used instead.
                        */
                        get_template_part( 'content' );
                    ?>

                <?php endwhile; ?>

            </div>

			<?php
            if ( 'topshop-pagination-ajaxload' == get_theme_mod( 'topshop-blog-pagination-type', customizer_library_get_default( 'topshop-blog-pagination-type' ) ) || 'topshop-pagination-scrollload' == get_theme_mod( 'topshop-blog-pagination-type', customizer_library_get_default( 'topshop-blog-pagination-type' ) ) ) :
                if ( 'topshop-pagination-scrollload' == get_theme_mod( 'topshop-blog-pagination-type', customizer_library_get_default( 'topshop-blog-pagination-type' ) ) ) : ?>
                    <div class="topshop-scrollmore"></div><?php
                else :
                    if (  $wp_query->max_num_pages > 1 ) : ?>
                        <div class="topshop-loadmore-wrap <?php echo sanitize_html_class( get_theme_mod( 'topshop-blog-pagination-btn-style', customizer_library_get_default( 'topshop-blog-pagination-btn-style' ) ) ); ?>">
                            <button class="topshop-loadmore <?php echo ( get_theme_mod( 'topshop-blog-pagination-btn-big', customizer_library_get_default( 'topshop-blog-pagination-btn-big' ) ) ) ? sanitize_html_class( 'wide' ) : ''; ?>">
                                <?php echo esc_html( get_theme_mod( 'topshop-blog-pagination-btntxt', customizer_library_get_default( 'topshop-blog-pagination-btntxt' ) ) ); ?>
                            </button>
                        </div><?php
                    endif;
                endif;
            elseif ( 'topshop-pagination-numeric' == get_theme_mod( 'topshop-blog-pagination-type', customizer_library_get_default( 'topshop-blog-pagination-type' ) ) ) :
                topshop_numeric_post_navigation();
            else :
                topshop_paging_nav();
            endif; ?>

		<?php else : ?>

			<?php get_template_part( 'content', 'none' ); ?>

		<?php endif; ?>

		</main><!-- #main -->
	</div><!-- #primary -->
    
    <?php if ( is_home() ) : ?>
    
        <?php if ( get_theme_mod( 'topshop-setting-blog-full-width', false ) ) : ?>
            <!-- No Sidebar -->
        <?php else : ?>
            <?php get_sidebar(); ?>
        <?php endif; ?>
        
    <?php else : ?>
    <?php get_sidebar(); ?>
    <?php endif; ?>
    
<?php get_footer(); ?>