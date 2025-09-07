<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after
 *
 * @package TopShop
 */
?>
</div><!-- #content -->

<?php do_action ( 'topshop_before_footer' ); ?>

<footer id="colophon" class="site-footer" role="contentinfo">
	
	<?php do_action ( 'topshop_inside_footer_before_widgets' ); ?>
	
	<?php if ( get_theme_mod( 'topshop-footer-layout' ) == 'topshop-footer-layout-custom' ) : ?>

	    <?php get_template_part( '/templates/footer/footer-custom' ); ?>
	
	<?php elseif ( get_theme_mod( 'topshop-footer-layout' ) == 'topshop-footer-layout-social' ) : ?>
		
		<?php get_template_part( '/templates/footer/footer-social' ); ?>
	    
	<?php else : ?>
		
		<?php get_template_part( '/templates/footer/footer-standard' ); ?>
	    
	<?php endif; ?>
    
    <?php do_action ( 'topshop_inside_footer_after_widgets' ); ?>
	
	<?php if ( !get_theme_mod( 'topshop-footer-remove-bottombar' ) ) : ?>
		<div class="site-footer-bottom-bar <?php echo ( get_theme_mod( 'topshop-footer-switch-bottombar' ) ) ? sanitize_html_class( 'site-footer-bottom-bar-switch' ) : ''; ?>">
		
			<div class="site-container">
				
				<div class="site-footer-bottom-bar-left">
	                
	                <?php echo wp_kses_post( get_theme_mod( 'topshop-website-txt-copy', 'TopShop theme, by <a href="https://kairaweb.com">Kaira</a>' ) ) ?>
	                
				</div>
		        
		        <div class="site-footer-bottom-bar-right">
	                
		            <?php wp_nav_menu( array( 'theme_location' => 'footer-bar','container' => false, 'fallback_cb' => false, 'depth'  => 1 ) ); ?>
	                
		        </div>
		        
		    </div>
			
	        <div class="clearboth"></div>
		</div>
	<?php endif; ?>
	
</footer> <!-- .site-footer -->

<?php do_action ( 'topshop_after_footer' ); ?>

<?php
if ( get_theme_mod( 'topshop-site-layout', false ) == 'topshop-layout-boxed' ) { ?>
</div>
<?php
} ?>
</div>  <!-- #page -->
<?php if ( get_theme_mod( 'topshop-btt-button' ) ) : ?>
	<div class="scroll-to-top"><i class="fas fa-angle-up"></i></div> <!-- Scroll To Top Button -->
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>