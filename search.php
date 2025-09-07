<?php
/**
 * The template for displaying search results pages.
 *
 * @package TopShop
 */

get_header(); ?>

	<section id="primary" class="content-area <?php echo ( get_theme_mod( 'topshop-setting-blog-full-width', false ) ) ? sanitize_html_class( ' content-area-full' ) : ''; ?>">
		<main id="main" class="site-main" role="main">

		<?php if ( have_posts() ) : ?>
            
            <?php if ( function_exists( 'bcn_display' ) ) : ?>
            <div class="breadcrumbs">
                <?php bcn_display(); ?>
            </div>
            <?php endif; ?>

			<header class="page-header">
				<h1 class="page-title"><?php printf( __( 'Search Results for: %s', 'topshop' ), '<span>' . get_search_query() . '</span>' ); ?></h1>
            </header><!-- .page-header -->
            
            <div class="topshop-list-wrap <?php echo sanitize_html_class( get_theme_mod( 'topshop-blog-layout', customizer_library_get_default( 'topshop-blog-layout' ) ) ); ?>">

                <?php /* Start the Loop */ ?>
                <?php while ( have_posts() ) : the_post(); ?>

                    <?php
                    /**
                     * Run the loop for the search to output the results.
                     * If you want to overload this in a child theme then include a file
                     * called content-search.php and that will be used instead.
                     */
                    get_template_part( 'content', 'search' );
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
	</section><!-- #primary -->

	<?php if ( get_theme_mod( 'topshop-setting-blog-full-width', false ) ) : ?>
        <!-- No Sidebar -->
    <?php else : ?>
        <?php get_sidebar(); ?>
    <?php endif; ?>

<?php get_footer(); ?>
