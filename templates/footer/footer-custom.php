<div class="site-footer-custom site-footer-widgets <?php echo ( get_theme_mod( 'topshop-footer-custom-cols' ) ) ? sanitize_html_class( get_theme_mod( 'topshop-footer-custom-cols' ) ) : sanitize_html_class( 'topshop-footer-custom-cols-3' ); ?>">
    <div class="site-container">
    	
    	<?php if ( get_theme_mod( 'topshop-footer-custom-cols' ) == 'topshop-footer-custom-cols-5' ) : ?>
    	
            <div class="footer-custom-block footer-custom-one">
                <?php dynamic_sidebar( 'topshop-site-footer-custom-1' ); ?>
            </div>
        
            <div class="footer-custom-block footer-custom-two">
                <?php dynamic_sidebar( 'topshop-site-footer-custom-2' ); ?>
            </div>
        
            <div class="footer-custom-block footer-custom-three">
                <?php dynamic_sidebar( 'topshop-site-footer-custom-3' ); ?>
            </div>
        
            <div class="footer-custom-block footer-custom-four">
                <?php dynamic_sidebar( 'topshop-site-footer-custom-4' ); ?>
            </div>
        
            <div class="footer-custom-block footer-custom-five">
                <?php dynamic_sidebar( 'topshop-site-footer-custom-5' ); ?>
            </div>
	        
	    <?php elseif ( get_theme_mod( 'topshop-footer-custom-cols' ) == 'topshop-footer-custom-cols-4' ) : ?>
	    	
	    	<div class="footer-custom-block footer-custom-one">
                <?php dynamic_sidebar( 'topshop-site-footer-custom-1' ); ?>
            </div>
        
            <div class="footer-custom-block footer-custom-two">
                <?php dynamic_sidebar( 'topshop-site-footer-custom-2' ); ?>
            </div>
        
            <div class="footer-custom-block footer-custom-three">
                <?php dynamic_sidebar( 'topshop-site-footer-custom-3' ); ?>
            </div>
        
            <div class="footer-custom-block footer-custom-four">
                <?php dynamic_sidebar( 'topshop-site-footer-custom-4' ); ?>
            </div>
        
        <?php elseif ( get_theme_mod( 'topshop-footer-custom-cols' ) == 'topshop-footer-custom-cols-1' ) : ?>
        	
        	<div class="footer-custom-block footer-custom-one">
                <?php dynamic_sidebar( 'topshop-site-footer-custom-1' ); ?>
            </div>
        
        <?php elseif ( get_theme_mod( 'topshop-footer-custom-cols' ) == 'topshop-footer-custom-cols-2' ) : ?>
        	
        	<div class="footer-custom-block footer-custom-one">
                <?php dynamic_sidebar( 'topshop-site-footer-custom-1' ); ?>
            </div>
        
            <div class="footer-custom-block footer-custom-two">
                <?php dynamic_sidebar( 'topshop-site-footer-custom-2' ); ?>
            </div>
            
        <?php else : ?>
        	
        	<div class="footer-custom-block footer-custom-one">
                <?php dynamic_sidebar( 'topshop-site-footer-custom-1' ); ?>
            </div>
        
            <div class="footer-custom-block footer-custom-two">
                <?php dynamic_sidebar( 'topshop-site-footer-custom-2' ); ?>
            </div>
        
            <div class="footer-custom-block footer-custom-three">
                <?php dynamic_sidebar( 'topshop-site-footer-custom-3' ); ?>
            </div>
            
        <?php endif; ?>
        
    </div>
</div>