<?php
/**
 * @package TopShop
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    
    <?php if ( !get_theme_mod( 'topshop-single-remove-title' ) ) : ?>
		<header class="entry-header">
			<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>
			
			<?php if ( !get_theme_mod( 'topshop-single-remove-meta' ) ) : ?>
				<div class="entry-meta">
					<?php topshop_posted_on(); ?>
				</div><!-- .entry-meta -->
			<?php endif; ?>
		</header><!-- .entry-header -->
    <?php endif; ?>
    
    <?php if ( !get_theme_mod( 'topshop-single-remove-img' ) ) : ?>
	    <?php if ( has_post_thumbnail() ): ?>
	        <div class="entry-thumbnail"><?php the_post_thumbnail( 'full' ) ?></div>
	    <?php endif; ?>
	<?php endif; ?>

	<div class="entry-content">
		<?php the_content(); ?>
		<?php
			wp_link_pages( array(
				'before' => '<div class="page-links">' . __( 'Pages:', 'topshop' ),
				'after'  => '</div>',
			) );
		?>
	</div><!-- .entry-content -->
	
	<?php if ( !get_theme_mod( 'topshop-single-remove-cats-tags' ) ) : ?>
		<footer class="entry-footer">
			<?php topshop_entry_footer(); ?>
		</footer><!-- .entry-footer -->
    <?php endif; ?>
    
</article><!-- #post-## -->
