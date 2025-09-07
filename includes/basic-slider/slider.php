<?php
/*
 * Default Slider Custom Post Type
 */
function topshop_slider_post_type() {
    $labels = array(
		'name'               => _x( 'TopShop Sliders', 'TopShop Sliders', 'topshop' ),
		'singular_name'      => _x( 'TopShop Slider', 'TopShop Slider', 'topshop' ),
		'add_new'            => _x( 'Add New', 'book', 'topshop' ),
		'add_new_item'       => __( 'Add New Slider', 'topshop' ),
		'new_item'           => __( 'New Slider', 'topshop' ),
		'edit_item'          => __( 'Edit Slider', 'topshop' ),
		'view_item'          => __( 'View Slider', 'topshop' ),
		'all_items'          => __( 'All Sliders', 'topshop' ),
		'search_items'       => __( 'Search Sliders', 'topshop' ),
		'parent_item_colon'  => __( 'Parent Sliders:', 'topshop' ),
		'not_found'          => __( 'No Sliders found.', 'topshop' ),
		'not_found_in_trash' => __( 'No Sliders found in Trash.', 'topshop' )
	);

	$args = array(
		'labels'             => $labels,
        'description'        => __( 'Description.', 'topshop' ),
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'query_var'          => true,
		'rewrite'            => array( 'slug' => 'topshop-slider' ),
		'capability_type'    => 'post',
		'has_archive'        => true,
		'hierarchical'       => false,
		'menu_position'      => 101,
		'supports'           => array( 'title' )
	);

    register_post_type( 'topshop-slider', $args );
}
add_action( 'init', 'topshop_slider_post_type' );

function topshop_slider_meta_boxes() {
    // Create Slides Meta Box
    add_meta_box( 'topshop-meta-slides-group', __( 'Slides', 'topshop' ), 'topshop_slider_repeatable_meta_box_display', 'topshop-slider', 'normal', 'default' );
    // Create Settings Meta Box
    add_meta_box( 'topshop-global-meta-group', __( 'Slider Settings', 'topshop' ), 'topshop_slider_global_meta_box_display', 'topshop-slider', 'side', 'default' );
    // Create Slider Shortcode Box
    add_meta_box( 'topshop-meta-shortcode', __( 'Slider Shortcode', 'topshop' ), 'topshop_slider_shortcode_meta_box_display', 'topshop-slider', 'side', 'high' );
}
add_action( 'admin_init', 'topshop_slider_meta_boxes' );

/**
 * Slider Shortcode
 */
require get_template_directory() . '/includes/basic-slider/slider-shortcode.php';

/**
 * Enqueue scripts and styles
 */
function topshop_enqueue_scripts() {
    wp_enqueue_style( 'topshop-slider-style', get_template_directory_uri() . '/includes/basic-slider/css/style.css', array( 'topshop-font-awesome' ), TOPSHOP_THEME_VERSION );
    wp_enqueue_script( 'caroufredsel', get_template_directory_uri() . '/js/jquery.carouFredSel-6.2.1-packed.js', array('jquery'), TOPSHOP_THEME_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'topshop_enqueue_scripts' );

/**
 * Enqueue admin scripts and styles / only on slides admin pages
 */
function topshop_enqueue_admin_scripts() {
    global $pagenow;

    if ( ( 'post-new.php' === $pagenow && isset( $_GET['post_type'] ) ) || ( 'post.php' === $pagenow && 'topshop-slider' === get_post_type( $_GET['post'] ) ) ) {
        wp_enqueue_style( 'topshop-admin-styles', get_template_directory_uri() . '/includes/basic-slider/css/admin-style.css', array(), TOPSHOP_THEME_VERSION );
        
        wp_enqueue_media();
        wp_enqueue_script( 'wp-media-uploader', get_template_directory_uri() . '/includes/basic-slider/js/wp_media_uploader.js', array( 'jquery' ), TOPSHOP_THEME_VERSION );
        
        wp_enqueue_script( 'topshop-admin-js', get_template_directory_uri() . '/includes/basic-slider/js/admin-js.js', array( 'jquery', 'jquery-ui-sortable' ), TOPSHOP_THEME_VERSION, true );
    }
}
add_action( 'admin_enqueue_scripts', 'topshop_enqueue_admin_scripts' );

/*
 * Create html for repeatable Slider Fields
 */
function topshop_slider_repeatable_meta_box_display() {
    global $post;

    $topshop_slider_meta_group = get_post_meta( $post->ID, 'topshop_slider_group_meta', true );

    wp_nonce_field( 'topshop_slider_repeater_nonce', 'topshop_slider_repeater_nonce' ); ?>

    <div class="topshop-admin-slider-wrap">

        <table width="100%" cellpadding="0" cellspacing="0" border="0">
            <tbody id="repeatablefieldset" class="topshop-list-group">
                <?php
                if ( $topshop_slider_meta_group ) :
                    foreach ( $topshop_slider_meta_group as $field ) { ?>
                        <tr class="topshop-list-group-item">
                            <td class="topshop-list-sort "><span class="dashicons dashicons-menu"></span></td>
                            <td class="topshop-list-img">
                                <div class="form-group topshop-media-uploader">
                                    <a href="#" class="button topshop-media-upload-btn"><?php esc_html_e( 'Upload Image', 'topshop' ); ?></a>
                                    <input type="text" class="topshop-media-upload-input" name="topshop_slider_image[]" value="<?php echo ( isset( $field['topshop_slider_image'] ) ) ? esc_url( $field['topshop_slider_image'] ) : ''; ?>">
                                    <div class="topshop-media-preview">
                                        <div class="topshop-media-preview-del dashicons dashicons-no"></div>
                                        <img src="#" class="topshop-media-preview-img" />
                                    </div>
                                </div>
                            </td>
                            <td class="topshop-list-title-txt">
                                <!-- Tabs -->
                                <ul class="topshopsl-tabs">
                                    <li><a data-tab="general" class="active"><?php esc_html_e( 'General', 'topshop' ); ?></a></li>
                                    <li><a data-tab="seo"><?php esc_html_e( 'SEO', 'topshop' ); ?></a></li>
                                    <li><a data-tab="styling"><?php esc_html_e( 'Styling', 'topshop' ); ?></a></li>
                                </ul>
                                <!-- General -->
                                <div class="topshopsl-tab-content active general">
                                    <input type="text" placeholder="Title" name="topshop_slider_title[]" value="<?php echo ( isset( $field['topshop_slider_title'] ) ) ? esc_html( $field['topshop_slider_title'] ) : ''; ?>" />
                                    <textarea placeholder="Text" cols="55" rows="5" name="topshop_slider_content[]"><?php echo ( isset( $field['topshop_slider_content'] ) ) ? esc_html( $field['topshop_slider_content'] ) : ''; ?></textarea>
                                    <div class="topshop-list-link">
                                        <select name="topshop_slider_link[]">
                                            <option value="topshop-no-link" <?php if ( $field['topshop_slider_link'] == 'topshop-no-link' ) echo esc_html( 'selected="selected"' ); ?>><?php esc_html_e( 'No Link', 'topshop' ); ?></option>
                                            <option value="topshop-custom-slide-link" <?php if ( $field['topshop_slider_link'] == 'topshop-custom-slide-link' ) echo esc_html( 'selected="selected"' ); ?>><?php esc_html_e( 'Slide Link', 'topshop' ); ?></option>
                                            <option value="topshop-custom-button-link" <?php if ( $field['topshop_slider_link'] == 'topshop-custom-button-link' ) echo esc_html( 'selected="selected"' ); ?>><?php esc_html_e( 'Button Link', 'topshop' ); ?></option>
                                        </select>
                                        <div class="topshop-list-link-input">
                                            <input type="text" placeholder="Add a url to link to" class="topshop-slide-link" name="topshop_slider_url[]" value="<?php echo ( isset( $field['topshop_slider_url'] ) ) ? esc_url( $field['topshop_slider_url'] ) : ''; ?>" />
                                            <input type="text" placeholder="Button Text" class="topshop-slide-btntxt" name="topshop_slider_btntxt[]" value="<?php echo ( isset( $field['topshop_slider_btntxt'] ) ) ? esc_html( $field['topshop_slider_btntxt'] ) : ''; ?>" />
                                        </div>
                                    </div>
                                </div>
                                <!-- SEO -->
                                <div class="topshopsl-tab-content seo">
                                    <input type="text" placeholder="Image Alt Text" class="topshop-slide-img-alt" name="topshop_slider_imgalt[]" value="<?php echo ( isset( $field['topshop_slider_imgalt'] ) ) ? esc_html( $field['topshop_slider_imgalt'] ) : ''; ?>" />
                                    <input type="text" placeholder="Image Title Text" class="topshop-slide-img-title" name="topshop_slider_imgtxt[]" value="<?php echo ( isset( $field['topshop_slider_imgtxt'] ) ) ? esc_html( $field['topshop_slider_imgtxt'] ) : ''; ?>" />
                                </div>
                                <!-- Styling -->
                                <div class="topshopsl-tab-content styling">
                                    <?php
                                    $topshop_boxpos_default = isset( $field['topshop_slider_boxpos'] ) ? $field['topshop_slider_boxpos'] : 'default'; ?>
                                    <p class="topshopsl-txt"><?php esc_html_e( 'Slide Text Box Position', 'topshop' ); ?></p>
                                    <select name="topshop_slider_boxpos[]">
                                        <option value="default" <?php if ( $topshop_boxpos_default == 'default' ) echo esc_html( 'selected="selected"' ); ?>><?php esc_html_e( 'Default Position', 'topshop' ); ?></option>
                                        <option value="topleft" <?php if ( $topshop_boxpos_default == 'topleft' ) echo esc_html( 'selected="selected"' ); ?>><?php esc_html_e( 'Top Left', 'topshop' ); ?></option>
                                        <option value="topcenter" <?php if ( $topshop_boxpos_default == 'topcenter' ) echo esc_html( 'selected="selected"' ); ?>><?php esc_html_e( 'Top Center', 'topshop' ); ?></option>
                                        <option value="topright" <?php if ( $topshop_boxpos_default == 'topright' ) echo esc_html( 'selected="selected"' ); ?>><?php esc_html_e( 'Top Right', 'topshop' ); ?></option>
                                        <option value="middleleft" <?php if ( $topshop_boxpos_default == 'middleleft' ) echo esc_html( 'selected="selected"' ); ?>><?php esc_html_e( 'Middle Left', 'topshop' ); ?></option>
                                        <option value="middlecenter" <?php if ( $topshop_boxpos_default == 'middlecenter' ) echo esc_html( 'selected="selected"' ); ?>><?php esc_html_e( 'Middle Center', 'topshop' ); ?></option>
                                        <option value="middleright" <?php if ( $topshop_boxpos_default == 'middleright' ) echo esc_html( 'selected="selected"' ); ?>><?php esc_html_e( 'Middle Right', 'topshop' ); ?></option>
                                        <option value="bottomleft" <?php if ( $topshop_boxpos_default == 'bottomleft' ) echo esc_html( 'selected="selected"' ); ?>><?php esc_html_e( 'Bottom Left', 'topshop' ); ?></option>
                                        <option value="bottomcenter" <?php if ( $topshop_boxpos_default == 'bottomcenter' ) echo esc_html( 'selected="selected"' ); ?>><?php esc_html_e( 'Bottom Center', 'topshop' ); ?></option>
                                        <option value="bottomright" <?php if ( $topshop_boxpos_default == 'bottomright' ) echo esc_html( 'selected="selected"' ); ?>><?php esc_html_e( 'Bottom Right', 'topshop' ); ?></option>
                                        <option value="none" <?php if ( $topshop_boxpos_default == 'none' ) echo esc_html( 'selected="selected"' ); ?>><?php esc_html_e( 'Remove Text Box from this Slide', 'topshop' ); ?></option>
                                    </select><br /><br />
                                    <p class="topshopsl-txt"><?php esc_html_e( 'Slide Text Box Width', 'topshop' ); ?></p>
                                    <div class="topshopsl-range-row">
                                        <span class="topshopsl-range-no">40</span>
                                        <span><input id="topshopsl-rangeput" type="range" name="topshop_slider_boxwidth[]" min="40" max="100" step="1" value="<?php echo ( isset( $field['topshop_slider_boxwidth'] ) ) ? esc_html( $field['topshop_slider_boxwidth'] ) : 60; ?>" /></span>
                                        <span class="topshopsl-range-no">100</span>
                                        <span class="topshopsl-range-val"><?php echo ( isset( $field['topshop_slider_boxwidth'] ) ) ? esc_html( $field['topshop_slider_boxwidth'] ) : 60; ?></span>
                                    </div>
                                </div>
                            </td>
                            <td class="topshop-list-x">
                                <a class="remove-row dashicons dashicons-no" href="#1"></a>
                            </td>
                        </tr>
                    <?php
                    }
                else : // show a blank one ?>
                    <tr class="topshop-list-group-item">
                        <td class="topshop-list-sort "><span class="dashicons dashicons-menu"></span></td>
                        <td class="topshop-list-img">
                            <div class="form-group topshop-media-uploader">
                                <a href="#" class="button topshop-media-upload-btn"><?php esc_html_e( 'Upload Image', 'topshop' ); ?></a>
                                <input type="text" class="topshop-media-upload-input" name="topshop_slider_image[]" value="">
                                <div class="topshop-media-preview">
                                    <div class="topshop-media-preview-del dashicons dashicons-no"></div>
                                    <img src="#" class="topshop-media-preview-img" />
                                </div>
                            </div>
                        </td>
                        <td class="topshop-list-title-txt">
                            <!-- Tabs -->
                            <ul class="topshopsl-tabs">
                                <li><a data-tab="general" class="active"><?php esc_html_e( 'General', 'topshop' ); ?></a></li>
                                <li><a data-tab="seo"><?php esc_html_e( 'SEO', 'topshop' ); ?></a></li>
                                <li><a data-tab="styling"><?php esc_html_e( 'Styling', 'topshop' ); ?></a></li>
                            </ul>
                            <!-- General -->
                            <div class="topshopsl-tab-content active general">
                                <input type="text" placeholder="Title" title="Title" name="topshop_slider_title[]" />
                                <textarea  placeholder="Text" cols="55" rows="5" name="topshop_slider_content[]" cols="55" rows="5"></textarea>
                                <div class="topshop-list-link">
                                    <select name="topshop_slider_link[]">
                                        <option value="topshop-no-link" selected="selected"><?php esc_html_e( 'No Link', 'topshop' ); ?></option>
                                        <option value="topshop-custom-slide-link"><?php esc_html_e( 'Slide Link', 'topshop' ); ?></option>
                                        <option value="topshop-custom-button-link"><?php esc_html_e( 'Button Link', 'topshop' ); ?></option>
                                    </select>
                                    <div class="topshop-list-link-input">
                                        <input type="text" placeholder="Add a url to link to" class="topshop-slide-link" name="topshop_slider_url[]" value="" />
                                        <input type="text" placeholder="Button Text" class="topshop-slide-btntxt" name="topshop_slider_btntxt[]" value="" />
                                    </div>
                                </div>
                            </div>
                            <!-- SEO -->
                            <div class="topshopsl-tab-content seo">
                                <input type="text" placeholder="Image Alt Text" class="topshop-slide-img-alt" name="topshop_slider_imgalt[]" value="" />
                                <input type="text" placeholder="Image Title Text" class="topshop-slide-img-title" name="topshop_slider_imgtxt[]" value="" />
                            </div>
                            <!-- Styling -->
                            <div class="topshopsl-tab-content styling">
                                <p class="topshopsl-txt"><?php esc_html_e( 'Slide Text Box Position', 'topshop' ); ?></p>
                                <select name="topshop_slider_boxpos[]">
                                    <option value="default"><?php esc_html_e( 'Default Position', 'topshop' ); ?></option>
                                    <option value="topleft"><?php esc_html_e( 'Top Left', 'topshop' ); ?></option>
                                    <option value="topcenter"><?php esc_html_e( 'Top Center', 'topshop' ); ?></option>
                                    <option value="topright"><?php esc_html_e( 'Top Right', 'topshop' ); ?></option>
                                    <option value="middleleft"><?php esc_html_e( 'Middle Left', 'topshop' ); ?></option>
                                    <option value="middlecenter"><?php esc_html_e( 'Middle Center', 'topshop' ); ?></option>
                                    <option value="middleright"><?php esc_html_e( 'Middle Right', 'topshop' ); ?></option>
                                    <option value="bottomleft"><?php esc_html_e( 'Bottom Left', 'topshop' ); ?></option>
                                    <option value="bottomcenter"><?php esc_html_e( 'Bottom Center', 'topshop' ); ?></option>
                                    <option value="bottomright"><?php esc_html_e( 'Bottom Right', 'topshop' ); ?></option>
                                    <option value="none"><?php esc_html_e( 'Remove Text Box from this Slide', 'topshop' ); ?></option>
                                </select><br /><br />
                                <p class="topshopsl-txt"><?php esc_html_e( 'Slide Text Box Width', 'topshop' ); ?></p>
                                <div class="topshopsl-range-row">
                                    <span class="topshopsl-range-no">40</span>
                                    <span><input id="topshopsl-rangeput" type="range" name="topshop_slider_boxwidth[]" min="40" max="100" step="1" value="60" /></span>
                                    <span class="topshopsl-range-no">100</span>
                                    <span class="topshopsl-range-val">60</span>
                                </div>
                            </div>
                        </td>
                        <td class="topshop-list-x">
                            <a class="dashicons dashicons-no button-disabled" href="#"></a>
                        </td>
                    </tr>
                <?php endif; ?>
                <!-- empty hidden one for jQuery -->
                <tr class="topshop-list-group-item empty-row screen-reader-text">
                    <td class="topshop-list-sort "><span class="dashicons dashicons-menu"></span></td>
                    <td class="topshop-list-img">
                        <div class="form-group topshop-media-uploader">
                            <a href="#" class="button topshop-media-upload-btn"><?php esc_html_e( 'Upload Image', 'topshop' ); ?></a>
                            <input type="text" class="topshop-media-upload-input" name="topshop_slider_image[]" value="">
                            <div class="topshop-media-preview">
                                <div class="topshop-media-preview-del dashicons dashicons-no"></div>
                                <img src="#" class="topshop-media-preview-img" />
                            </div>
                        </div>
                    </td>
                    <td class="topshop-list-title-txt">
                        <!-- Tabs -->
                        <ul class="topshopsl-tabs">
                            <li><a data-tab="general" class="active"><?php esc_html_e( 'General', 'topshop' ); ?></a></li>
                            <li><a data-tab="seo"><?php esc_html_e( 'SEO', 'topshop' ); ?></a></li>
                            <li><a data-tab="styling"><?php esc_html_e( 'Styling', 'topshop' ); ?></a></li>
                        </ul>
                        <!-- General -->
                        <div class="topshopsl-tab-content active general">
                            <input type="text" placeholder="Title" name="topshop_slider_title[]"/>
                            <textarea placeholder="Text" cols="55" rows="5" name="topshop_slider_content[]"></textarea>
                            <div class="topshop-list-link">
                                <select name="topshop_slider_link[]">
                                    <option value="topshop-no-link" selected="selected"><?php esc_html_e( 'No Link', 'topshop' ); ?></option>
                                    <option value="topshop-custom-slide-link"><?php esc_html_e( 'Slide Link', 'topshop' ); ?></option>
                                    <option value="topshop-custom-button-link"><?php esc_html_e( 'Button Link', 'topshop' ); ?></option>
                                </select>
                                <div class="topshop-list-link-input">
                                    <input type="text" placeholder="Add a url to link to" class="topshop-slide-link" name="topshop_slider_url[]" value="" />
                                    <input type="text" placeholder="Button Text" class="topshop-slide-link" name="topshop_slider_btntxt[]" value="" />
                                </div>
                            </div>
                        </div>
                        <!-- SEO -->
                        <div class="topshopsl-tab-content seo">
                            <input type="text" placeholder="Image Alt Text" class="topshop-slide-img-alt" name="topshop_slider_imgalt[]" value="" />
                            <input type="text" placeholder="Image Title Text" class="topshop-slide-img-title" name="topshop_slider_imgtxt[]" value="" />
                        </div>
                        <!-- Styling -->
                        <div class="topshopsl-tab-content styling">
                            <p class="topshopsl-txt"><?php esc_html_e( 'Slide Text Box Position', 'topshop' ); ?></p>
                            <select name="topshop_slider_boxpos[]">
                                <option value="default"><?php esc_html_e( 'Default Position', 'topshop' ); ?></option>
                                <option value="topleft"><?php esc_html_e( 'Top Left', 'topshop' ); ?></option>
                                <option value="topcenter"><?php esc_html_e( 'Top Center', 'topshop' ); ?></option>
                                <option value="topright"><?php esc_html_e( 'Top Right', 'topshop' ); ?></option>
                                <option value="middleleft"><?php esc_html_e( 'Middle Left', 'topshop' ); ?></option>
                                <option value="middlecenter"><?php esc_html_e( 'Middle Center', 'topshop' ); ?></option>
                                <option value="middleright"><?php esc_html_e( 'Middle Right', 'topshop' ); ?></option>
                                <option value="bottomleft"><?php esc_html_e( 'Bottom Left', 'topshop' ); ?></option>
                                <option value="bottomcenter"><?php esc_html_e( 'Bottom Center', 'topshop' ); ?></option>
                                <option value="bottomright"><?php esc_html_e( 'Bottom Right', 'topshop' ); ?></option>
                                <option value="none"><?php esc_html_e( 'Remove Text Box from this Slide', 'topshop' ); ?></option>
                            </select><br /><br />
                            <p class="topshopsl-txt"><?php esc_html_e( 'Slide Text Box Width', 'topshop' ); ?></p>
                            <div class="topshopsl-range-row">
                                <span class="topshopsl-range-no">40</span>
                                <span><input id="topshopsl-rangeput" type="range" name="topshop_slider_boxwidth[]" min="40" max="100" step="1" value="60" /></span>
                                <span class="topshopsl-range-no">100</span>
                                <span class="topshopsl-range-val">60</span>
                            </div>
                        </div>
                    </td>
                    <td class="topshop-list-x">
                        <a class="remove-row dashicons dashicons-no" href="#"></a>
                    </td>
                </tr>
            </tbody>
        </table>

    </div>
    <div class="topshop-admin-slider-btn">
        <a id="topshop-add-row" class="button" href="#"><?php esc_html_e( 'Add Another Slide', 'topshop' ); ?></a>
    </div>
<?php
}
add_action( 'save_post', 'topshop_slider_save_repeatable_meta_box' );

function topshop_slider_global_meta_box_display() {
    global $post;
    
    wp_nonce_field( 'topshop_slider_repeater_nonce', 'topshop_slider_repeater_nonce' ); ?>

    <div class="topshop-admin-setting-wrap">

        <div class="topshop-admin-setting-block topshop-setting-block-0">
            <div class="topshop-slider-demo <?php echo esc_html( get_post_meta( $post->ID, 'topshop_slider_style', true ) ) ? sanitize_html_class( get_post_meta( $post->ID, 'topshop_slider_style', true ) ) : sanitize_html_class( 'topshop-slide-style-default' ); ?> <?php echo esc_html( get_post_meta( $post->ID, 'topshop_slider_color', true ) ) ? sanitize_html_class( get_post_meta( $post->ID, 'topshop_slider_color', true ) ) : sanitize_html_class( 'topshop-slider-dark' ); ?>">
                <div class="topshop-slider-demo-prev"></div>
                <div class="topshop-slider-demo-next"></div>
                <div class="topshop-slider-demo-box">
                    <div class="topshop-slider-demo-box-inner"><?php esc_html_e( 'Kaira', 'topshop' ); ?></div>
                </div>
                <div class="topshop-slider-demo-pager"><a class="selected"><span></span></a><a><span></span></a></div>
            </div>

            <h4><?php esc_html_e( 'Slider Design', 'topshop' ); ?></h4>
            <select name="topshop_slider_style" id="topshop_slider_style">
                <option value="topshop-slide-style-default" <?php selected( get_post_meta( $post->ID, 'topshop_slider_style', true ), 'topshop-slide-style-default' ); ?>><?php esc_html_e( 'Default', 'topshop' ); ?></option>
                <option value="topshop-slide-style-round" <?php selected( get_post_meta( $post->ID, 'topshop_slider_style', true ), 'topshop-slide-style-round' ); ?>><?php esc_html_e( 'Round', 'topshop' ); ?></option>
                <option value="topshop-slide-style-square" <?php selected( get_post_meta( $post->ID, 'topshop_slider_style', true ), 'topshop-slide-style-square' ); ?>><?php esc_html_e( 'Square', 'topshop' ); ?></option>
            </select>
            <br /><br />
            <h4><?php esc_html_e( 'Slider Color Scheme', 'topshop' ); ?></h4>
            <select name="topshop_slider_color" id="topshop_slider_color">
                <option value="topshop-slider-dark" <?php selected( get_post_meta( $post->ID, 'topshop_slider_color', true ), 'topshop-slider-dark' ); ?>><?php esc_html_e( 'Dark', 'topshop' ); ?></option>
                <option value="topshop-slider-light" <?php selected( get_post_meta( $post->ID, 'topshop_slider_color', true ), 'topshop-slider-light' ); ?>><?php esc_html_e( 'Light', 'topshop' ); ?></option>
            </select>
        </div>

        <div class="topshop-admin-setting-block topshop-setting-block-1">
            <h4><?php esc_html_e( 'Slider Size', 'topshop' ); ?></h4>
            <select name="topshop_slider_size" id="topshop_slider_size">
                <option value="actual" <?php selected( get_post_meta( $post->ID, 'topshop_slider_size', true ), 'actual' ); ?>><?php esc_html_e( 'Actual Image', 'topshop' ); ?></option>
                <option value="small" <?php selected( get_post_meta( $post->ID, 'topshop_slider_size', true ), 'small' ); ?>><?php esc_html_e( 'Small Height Image', 'topshop' ); ?></option>
                <option value="medium" <?php selected( get_post_meta( $post->ID, 'topshop_slider_size', true ), 'medium' ); ?>><?php esc_html_e( 'Medium Height Image', 'topshop' ); ?></option>
                <option value="large" <?php selected( get_post_meta( $post->ID, 'topshop_slider_size', true ), 'large' ); ?>><?php esc_html_e( 'Large Height Image', 'topshop' ); ?></option>
                <option value="1-1" <?php selected( get_post_meta( $post->ID, 'topshop_slider_size', true ), '1-1' ); ?>><?php esc_html_e( 'Square Image (1:1)', 'topshop' ); ?></option>
                <option value="3-2" <?php selected( get_post_meta( $post->ID, 'topshop_slider_size', true ), '3-2' ); ?>><?php esc_html_e( 'Standard (3:2)', 'topshop' ); ?></option>
                <option value="4-3" <?php selected( get_post_meta( $post->ID, 'topshop_slider_size', true ), '4-3' ); ?>><?php esc_html_e( 'Micro Four-Thirds (4:3)', 'topshop' ); ?></option>
            </select>
        </div>

        <div class="topshop-admin-setting-block topshop-setting-block-2">
            <h4><?php esc_html_e( 'Slider Scroll Effect', 'topshop' ); ?></h4>
            <select name="topshop_slider_scroll_effect" id="topshop_slider_scroll_effect">
                <option value="crossfade" <?php selected( get_post_meta( $post->ID, 'topshop_slider_scroll_effect', true ), 'crossfade' ); ?>><?php esc_html_e( 'Cross Fade', 'topshop' ); ?></option>
                <option value="cover-fade" <?php selected( get_post_meta( $post->ID, 'topshop_slider_scroll_effect', true ), 'cover-fade' ); ?>><?php esc_html_e( 'Cover Fade', 'topshop' ); ?></option>
                <option value="uncover-fade" <?php selected( get_post_meta( $post->ID, 'topshop_slider_scroll_effect', true ), 'uncover-fade' ); ?>><?php esc_html_e( 'Uncover Fade', 'topshop' ); ?></option>
                <option value="cover" <?php selected( get_post_meta( $post->ID, 'topshop_slider_scroll_effect', true ), 'cover' ); ?>><?php esc_html_e( 'Cover', 'topshop' ); ?></option>
                <option value="scroll" <?php selected( get_post_meta( $post->ID, 'topshop_slider_scroll_effect', true ), 'scroll' ); ?>><?php esc_html_e( 'Scroll', 'topshop' ); ?></option>
            </select>
        </div>

        <div class="topshop-admin-setting-block topshop-setting-block-3">
            <h4><?php esc_html_e( 'Remove Pagination Dots', 'topshop' ); ?></h4>
            <?php
            $topshop_slider_rm_pagination = (int) get_post_meta( $post->ID, "topshop_slider_rm_pagination", true );
            if ( $topshop_slider_rm_pagination == 0 ) { ?>
                <input name="topshop_slider_rm_pagination" type="checkbox" value="1" id="topshop_slider_rm_pagination" />
            <?php
            } else if ( $topshop_slider_rm_pagination == 1 ) { ?>
                <input name="topshop_slider_rm_pagination" type="checkbox" value="1" id="topshop_slider_rm_pagination" checked />
            <?php
            } ?> <label for="topshop_slider_rm_pagination"><?php esc_html_e( 'Remove the clickable Pagination', 'topshop' ); ?></label>
        </div>

        <div class="topshop-admin-setting-block topshop-setting-block-4">
            <h4><?php esc_html_e( 'Stop Auto Scroll', 'topshop' ); ?></h4>
            <?php
            $topshop_slider_rm_auto = (int) get_post_meta( $post->ID, "topshop_slider_rm_auto", true );
            if ( $topshop_slider_rm_auto == 0 ) { ?>
                <input name="topshop_slider_rm_auto" type="checkbox" value="1" id="topshop_slider_rm_auto" />
            <?php
            } else if ( $topshop_slider_rm_auto == 1 ) { ?>  
                <input name="topshop_slider_rm_auto" type="checkbox" value="1" id="topshop_slider_rm_auto" checked />
            <?php
            } ?> <label for="topshop_slider_rm_auto"><?php esc_html_e( 'Stop the slider auto scrolling', 'topshop' ); ?></label>
        </div>

        <div class="topshop-admin-setting-block topshop-setting-block-5">
            <h4><?php esc_html_e( 'Pause On Hover', 'topshop' ); ?></h4>
            <?php
            $topshop_slider_poh = (int) get_post_meta( $post->ID, "topshop_slider_poh", true );
            if ( $topshop_slider_poh == 0 ) { ?>
                <input name="topshop_slider_poh" type="checkbox" value="1" id="topshop_slider_poh" />
            <?php
            } else if ( $topshop_slider_poh == 1 ) { ?>  
                <input name="topshop_slider_poh" type="checkbox" value="1" id="topshop_slider_poh" checked />
            <?php
            } ?> <label for="topshop_slider_poh"><?php esc_html_e( 'Pause when mouse is on the slider', 'topshop' ); ?></label>
        </div>

        <div class="topshop-admin-setting-block topshop-setting-block-6">
            <h4><?php esc_html_e( 'Transition Speed', 'topshop' ); ?></h4>
            <input name="topshop_slider_speed" type="number" value="<?php echo ( get_post_meta( $post->ID, "topshop_slider_speed", true ) ) ? esc_attr( get_post_meta( $post->ID, "topshop_slider_speed", true ) ) : 950; ?>" id="topshop_slider_speed" />
            <label for="topshop_slider_speed"><br /><?php esc_html_e( 'Edit the Speed from one slide to the next', 'topshop' ); ?></label>
        </div>

        <div class="topshop-admin-setting-block topshop-setting-block-7 topshop-admin-setting-block-last">
            <h4><?php esc_html_e( 'Duration of Slides', 'topshop' ); ?></h4>
            <input name="topshop_slider_duration" type="number" value="<?php echo ( get_post_meta( $post->ID, "topshop_slider_duration", true ) ) ? esc_attr( get_post_meta( $post->ID, "topshop_slider_duration", true ) ) : 2200; ?>" id="topshop_slider_duration" />
            <label for="topshop_slider_duration"><br /><?php esc_html_e( 'Edit the time spent on each slide', 'topshop' ); ?></label>
        </div>

    </div>
<?php
}
add_action( 'save_post', 'topshop_slider_save_global_meta_box' );

/*
 * Save Default Slider Fields
 */
function topshop_slider_save_repeatable_meta_box( $post_id ) {
    if ( !isset( $_POST['topshop_slider_repeater_nonce'] ) || !wp_verify_nonce( $_POST['topshop_slider_repeater_nonce'], 'topshop_slider_repeater_nonce' ) )
        return;

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
        return;

    if ( !current_user_can( 'edit_post', $post_id ) )
        return;

    $topshop_old = get_post_meta( $post_id, 'topshop_slider_group_meta', true );
    $topshop_new = array();
    // General
    $topshop_images = wp_unslash( $_POST['topshop_slider_image'] );
    $topshop_titles = wp_unslash( $_POST['topshop_slider_title'] );
    $topshop_contents = wp_unslash( $_POST['topshop_slider_content'] );
    $topshop_link = wp_unslash( $_POST['topshop_slider_link'] );
    $topshop_link_url = wp_unslash( $_POST['topshop_slider_url'] );
    $topshop_link_btntxt = wp_unslash( $_POST['topshop_slider_btntxt'] );
    // SEO
    $topshop_img_alt = wp_unslash( $_POST['topshop_slider_imgalt'] );
    $topshop_img_title = wp_unslash( $_POST['topshop_slider_imgtxt'] );
    // Styling
    $topshop_slide_boxpos = wp_unslash( $_POST['topshop_slider_boxpos'] );
    $topshop_slide_boxwidth = wp_unslash( $_POST['topshop_slider_boxwidth'] );

    $topshop_count = count( $topshop_titles );
    for ( $i = 0; $i < $topshop_count; $i++ ) {
        if ( $topshop_images[$i] != '' || $topshop_titles[$i] != '' || $topshop_contents[$i] != '' ) :
            // General
            $topshop_new[$i]['topshop_slider_image'] = esc_url( $topshop_images[$i] );
            $topshop_new[$i]['topshop_slider_title'] = stripslashes( strip_tags( $topshop_titles[$i] ) );
            $topshop_new[$i]['topshop_slider_content'] = sanitize_textarea_field( $topshop_contents[$i] );
            $topshop_new[$i]['topshop_slider_link'] = stripslashes( $topshop_link[$i] );
            $topshop_new[$i]['topshop_slider_url'] = esc_url( $topshop_link_url[$i] ); // and however you want to sanitize
            $topshop_new[$i]['topshop_slider_btntxt'] = sanitize_textarea_field( $topshop_link_btntxt[$i] );
            // SEO
            $topshop_new[$i]['topshop_slider_imgalt'] = sanitize_textarea_field( $topshop_img_alt[$i] );
            $topshop_new[$i]['topshop_slider_imgtxt'] = sanitize_textarea_field( $topshop_img_title[$i] );
            // Styling
            $topshop_new[$i]['topshop_slider_boxpos'] = stripslashes( $topshop_slide_boxpos[$i] );
            $topshop_new[$i]['topshop_slider_boxwidth'] = stripslashes( $topshop_slide_boxwidth[$i] );
        endif;
    }
    
    if ( !empty( $topshop_new ) && $topshop_new != $topshop_old ) {
        update_post_meta( $post_id, 'topshop_slider_group_meta', $topshop_new );
    } elseif ( empty( $topshop_new ) && $topshop_old ) {
        delete_post_meta( $post_id, 'topshop_slider_group_meta', $topshop_old );
    }

}

/*
 * Save Default Slider Fields
 */
function topshop_slider_save_global_meta_box( $post_id ) {
    if ( !isset( $_POST['topshop_slider_repeater_nonce'] ) || !wp_verify_nonce( $_POST['topshop_slider_repeater_nonce'], 'topshop_slider_repeater_nonce' ) )
        return;

    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
        return;

    if ( !current_user_can( 'edit_post', $post_id ) )
        return;
    
    $topshop_slider_style = ( isset( $_POST['topshop_slider_style'] ) ) ? sanitize_text_field( wp_unslash( $_POST['topshop_slider_style'] ) ) : 'topshop-slide-style-default';
    $topshop_slider_color = ( isset( $_POST['topshop_slider_color'] ) ) ? sanitize_text_field( wp_unslash( $_POST['topshop_slider_color'] ) ) : 'topshop-slider-dark';
    $topshop_slider_size = ( isset( $_POST['topshop_slider_size'] ) ) ? sanitize_text_field( wp_unslash( $_POST['topshop_slider_size'] ) ) : '';
    $topshop_slider_scroll_effect = ( isset( $_POST['topshop_slider_scroll_effect'] ) ) ? sanitize_text_field( wp_unslash( $_POST['topshop_slider_scroll_effect'] ) ) : '';
    $topshop_slider_rm_pagination = (int) ( isset( $_POST['topshop_slider_rm_pagination'] ) ) ? 1 : 0;
    $topshop_slider_rm_auto = (int) ( isset( $_POST['topshop_slider_rm_auto'] ) ) ? 1 : 0;
    $topshop_slider_poh = (int) ( isset( $_POST['topshop_slider_poh'] ) ) ? 1 : 0;
    $topshop_slider_speed = ( isset( $_POST['topshop_slider_speed'] ) ) ? sanitize_text_field( wp_unslash( $_POST['topshop_slider_speed'] ) ) : 950;
    $topshop_slider_duration = ( isset( $_POST['topshop_slider_duration'] ) ) ? sanitize_text_field( wp_unslash( $_POST['topshop_slider_duration'] ) ) : 2200;

    update_post_meta( $post_id, "topshop_slider_style", $topshop_slider_style );
    update_post_meta( $post_id, "topshop_slider_color", $topshop_slider_color );
    update_post_meta( $post_id, "topshop_slider_size", $topshop_slider_size );
    update_post_meta( $post_id, "topshop_slider_scroll_effect", $topshop_slider_scroll_effect );
    update_post_meta( $post_id, "topshop_slider_rm_pagination", $topshop_slider_rm_pagination );
    update_post_meta( $post_id, "topshop_slider_rm_auto", $topshop_slider_rm_auto );
    update_post_meta( $post_id, "topshop_slider_poh", $topshop_slider_poh );
    update_post_meta( $post_id, "topshop_slider_speed", $topshop_slider_speed );
    update_post_meta( $post_id, "topshop_slider_duration", $topshop_slider_duration );
}

/*
 * Display TopShop Slider Shortcode
 */
function topshop_slider_shortcode_meta_box_display() {
    global $post; ?>
    <div class="topshop-shortcode-meta-box">
        <input class="topshop-shortcode" name="topshop-shortcode" value="<?php echo esc_html( '[topshop_slider id="' . $post->ID . '"]' ); ?>" />
        <div class="topshop-shortcode-copy"></div>
        <div class="topshop-copied"><?php esc_html_e( 'Copied to Clipboard', 'topshop' ); ?></div>
    </div><?php
}