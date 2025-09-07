<?php
/**
 * Add TopShop Slides Shortcode
 */
add_shortcode( 'topshop_slider', 'topshop_slider_shortcode' );

/**
 * Create TopShop Slides Shortcode
 */
function topshop_slider_shortcode( $atts ) {
    // Extract attriutes passed to shortcode
    extract( shortcode_atts( array(
		'id' => ''
	), $atts ) );

    // Get Slider Values from the $id
    $topshop_slider_meta_group = get_post_meta( $id, 'topshop_slider_group_meta', true );
    $topshop_slider_style = ( get_post_meta( $id, 'topshop_slider_style', true ) ) ? get_post_meta( $id, 'topshop_slider_style', true ) : 'topshop-slide-style-default';
    $topshop_slider_color = ( get_post_meta( $id, 'topshop_slider_color', true ) ) ? get_post_meta( $id, 'topshop_slider_color', true ) : 'topshop-slider-dark';
    $topshop_slider_size = ( get_post_meta( $id, 'topshop_slider_size', true ) ) ? get_post_meta( $id, 'topshop_slider_size', true ) : 'actual';
    $topshop_slider_scroll_effect = ( get_post_meta( $id, 'topshop_slider_scroll_effect', true ) ) ? get_post_meta( $id, 'topshop_slider_scroll_effect', true ) : 'crossfade';
    $topshop_slider_rm_pagination = ( get_post_meta( $id, 'topshop_slider_rm_pagination', true ) ) ? get_post_meta( $id, 'topshop_slider_rm_pagination', true ) : 0;
    $topshop_slider_rm_auto = ( get_post_meta( $id, 'topshop_slider_rm_auto', true ) ) ? 'false' : get_post_meta( $id, 'topshop_slider_duration', true );
    $topshop_slider_poh = ( get_post_meta( $id, 'topshop_slider_poh', true ) ) ? 1 : 0;
    $topshop_slider_speed = ( get_post_meta( $id, 'topshop_slider_speed', true ) ) ? get_post_meta( $id, 'topshop_slider_speed', true ) : 950;
    $topshop_slider_duration = ( get_post_meta( $id, 'topshop_slider_speed', true ) ) ? get_post_meta( $id, 'topshop_slider_speed', true ) : 2200;

    // Return Slider Output
    ob_start(); ?>
    
    <?php if ( $topshop_slider_meta_group ) : ?>
        <div class="topshop-slider-container topshop-slider-remove <?php echo sanitize_html_class( $topshop_slider_style ); ?> <?php echo sanitize_html_class( $topshop_slider_color ); ?>" id="topshop-slider-<?php echo esc_attr( $id ); ?>">
            <div class="topshop-slider-prev"></div>
            <div class="topshop-slider-next"></div>

            <div class="topshop-slider">

                <?php foreach ( $topshop_slider_meta_group as $field ) : ?>

                    <?php if ( $field['topshop_slider_link'] == 'topshop-custom-slide-link' ) : ?>
                        <a href="<?php if ( $field['topshop_slider_url'] ) echo esc_url( $field['topshop_slider_url'] ); ?>" class="topshop-slide box-<?php echo isset( $field['topshop_slider_boxpos'] ) ? sanitize_html_class( $field['topshop_slider_boxpos'] ) : sanitize_html_class( 'default' ); ?>" <?php echo 'actual' == $topshop_slider_size ? '' : 'style="background-image: url('. esc_url( $field['topshop_slider_image'] ) . ');"'; ?>>
                    <?php else : ?>
                        <div class="topshop-slide box-<?php echo isset( $field['topshop_slider_boxpos'] ) ? sanitize_html_class( $field['topshop_slider_boxpos'] ) : sanitize_html_class( 'default' ); ?>" <?php echo 'actual' == $topshop_slider_size ? '' : 'style="background-image: url('. esc_url( $field['topshop_slider_image'] ) . ');"'; ?>>
                    <?php endif; ?>

                        <?php if ( 'actual' == $topshop_slider_size ) : ?>
                            <img src="<?php echo esc_url( $field['topshop_slider_image'] ); ?>" <?php echo $field['topshop_slider_imgalt'] ? 'alt="' . esc_attr( $field['topshop_slider_imgalt'] ) . '"' : ''; ?> <?php echo $field['topshop_slider_imgtxt'] ? 'title="' . esc_attr( $field['topshop_slider_imgtxt'] ) . '"' : ''; ?> />    
                        <?php else : ?>
                            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/includes/basic-slider/images/blog-img-<?php echo esc_attr( $topshop_slider_size ); ?>.png" alt="<?php echo esc_html( $field['topshop_slider_title'] ); ?>" <?php echo $field['topshop_slider_imgalt'] ? 'alt="' . esc_attr( $field['topshop_slider_imgalt'] ) . '"' : ''; ?> <?php echo $field['topshop_slider_imgtxt'] ? 'title="' . esc_attr( $field['topshop_slider_imgtxt'] ) . '"' : ''; ?> />
                        <?php endif; ?>

                        <?php
                        if ( isset( $field['topshop_slider_boxpos'] ) && $field['topshop_slider_boxpos'] !== 'none' ) :
                            if ( $field['topshop_slider_title'] || $field['topshop_slider_content'] ) : ?>
                                <div class="topshop-block-inner">
                                    <div class="topshop-block-inner-inner">
                                        <div class="topshop-block-bg" style="max-width: <?php echo isset( $field['topshop_slider_boxwidth'] ) ? esc_attr( $field['topshop_slider_boxwidth'] ) : '60'; ?>%;">
                                            <?php if ( $field['topshop_slider_title'] ) : ?>
                                                <h4 class="topshop-title">
                                                    <?php echo esc_html( $field['topshop_slider_title'] ); ?>
                                                </h4>
                                            <?php endif; ?>

                                            <?php if ( $field['topshop_slider_content'] ) :  ?>
                                                <div class="topshop-block-content">
                                                    <?php echo esc_html( $field['topshop_slider_content'] ); ?>
                                                </div>
                                            <?php endif; ?>

                                            <?php if ( $field['topshop_slider_link'] == 'topshop-custom-button-link' ) : ?>
                                                <a href="<?php echo esc_url( $field['topshop_slider_url'] ); ?>" class="topshop-btn"><?php echo !empty( $field['topshop_slider_btntxt'] ) ? esc_html( $field['topshop_slider_btntxt'] ) : 'Read More'; ?></a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div><?php
                            endif;
                        endif; ?>
                        
                    <?php if ( $field['topshop_slider_link'] == 'topshop-custom-slide-link' ) : ?>
                        </a> <!-- .swiper-slide -->
                    <?php else : ?>
                        </div> <!-- .swiper-slide -->
                    <?php endif; ?>

                <?php endforeach; ?>

            </div>

            <?php if ( !$topshop_slider_rm_pagination ) : ?>
                <div class="topshop-slider-pager"></div>
            <?php endif; ?>

            <?php
            // Extra Code for Elementor Activated and in_edit_mode.
            if ( did_action( 'elementor/loaded' ) ) {
                if ( \Elementor\Plugin::$instance->editor->is_edit_mode() ) { ?>
                    <div class="topshop-slider-elementor">
                        <?php esc_html_e( 'TopShop Slider', 'topshop' ); ?>
                        <p><?php esc_html_e( 'Please view the page to see the slider working', 'topshop' ); ?></p>
                    </div>
                <?php
                }
            } ?>
        </div>
        <script type="text/javascript">
            (function($) {
                jQuery( window ).on('load',function () {
                    jQuery( '#topshop-slider-<?php echo esc_attr( $id ); ?> .topshop-slider' ).carouFredSel({
                        responsive: true,
                        circular: true,
                        infinite: false,
                        width: 1200,
                        height: 'variable',
                        items: {
                            visible: 1,
                            width: 1200,
                            height: 'variable'
                        },
                        onCreate: function(items) {
                            jQuery( '.topshop-slider-container' ).removeClass( 'topshop-slider-remove' );
                        },
                        scroll: {
                            fx: '<?php echo esc_attr( $topshop_slider_scroll_effect ); ?>',
                            pauseOnHover: <?php echo esc_attr( $topshop_slider_poh ); ?>,
                            duration: <?php echo esc_attr( $topshop_slider_duration ); ?>
                        },
                        auto: <?php echo esc_attr( $topshop_slider_rm_auto ); ?>,
                        pagination: '#topshop-slider-<?php echo esc_attr( $id ); ?> .topshop-slider-pager',
                        prev: '#topshop-slider-<?php echo esc_attr( $id ); ?> .topshop-slider-prev',
                        next: '#topshop-slider-<?php echo esc_attr( $id ); ?> .topshop-slider-next'
                    });
                });
            })(jQuery);
        </script>
    <?php else : ?>
        <div class="topshop-slider-noslides"><?php esc_html_e( 'Invalid Shortcode ID,', 'topshop' ); ?> <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=topshop-slider' ) ); ?>" target="_blank"><?php esc_html_e( 'create a new TopShop Slider', 'topshop' ); ?></a></div>
    <?php endif; ?>
    <?php
	return ob_get_clean();
}