/**
 * TopShop Customizer Custom Functionality
 *
 */
( function( $ ) {
    
    $( window ).on('load',function () {

        // Show / Hide Fonts Google/Websafe settings
        topshop_websafe_check();
        $( '#customize-control-topshop-disable-google-fonts input[type=checkbox]' ).on( 'change', function() {
            topshop_websafe_check();
        });
        function topshop_websafe_check() {
            if ( $( '#customize-control-topshop-disable-google-fonts input[type=checkbox]' ).is( ':checked' ) ) {
                $( '#sub-accordion-section-topshop-styling #customize-control-topshop-title-font' ).hide();
                $( '#sub-accordion-section-topshop-styling #customize-control-topshop-body-font' ).hide();
                $( '#sub-accordion-section-topshop-styling #customize-control-topshop-heading-font' ).hide();
                $( '#sub-accordion-section-topshop-styling #customize-control-topshop-nav-font' ).hide();
                $( '#sub-accordion-section-topshop-styling #customize-control-topshop-title-font-websafe' ).show();
                $( '#sub-accordion-section-topshop-styling #customize-control-topshop-body-font-websafe' ).show();
                $( '#sub-accordion-section-topshop-styling #customize-control-topshop-heading-font-websafe' ).show();
                $( '#sub-accordion-section-topshop-styling #customize-control-topshop-nav-font-websafe' ).show();
            } else {
                $( '#sub-accordion-section-topshop-styling #customize-control-topshop-title-font' ).show();
                $( '#sub-accordion-section-topshop-styling #customize-control-topshop-body-font' ).show();
                $( '#sub-accordion-section-topshop-styling #customize-control-topshop-heading-font' ).show();
                $( '#sub-accordion-section-topshop-styling #customize-control-topshop-nav-font' ).show();
                $( '#sub-accordion-section-topshop-styling #customize-control-topshop-title-font-websafe' ).hide();
                $( '#sub-accordion-section-topshop-styling #customize-control-topshop-body-font-websafe' ).hide();
                $( '#sub-accordion-section-topshop-styling #customize-control-topshop-heading-font-websafe' ).hide();
                $( '#sub-accordion-section-topshop-styling #customize-control-topshop-nav-font-websafe' ).hide();
            }
        }

        // Site Loader
        var topshop_sloader = $( '#customize-control-topshop-site-loader select' ).val();
        topshop_sloader_value_check( topshop_sloader );
        $( '#customize-control-topshop-site-loader select' ).on( 'change', function() {
            var topshop_sloader_value = $( this ).val();
            topshop_sloader_value_check( topshop_sloader_value );
        } );
        function topshop_sloader_value_check( topshop_sloader_value ) {
            if ( topshop_sloader_value == 'none' ) {
                $( '#sub-accordion-section-topshop-panel-layout-section-site #customize-control-topshop-site-load-on' ).hide();
                $( '#sub-accordion-section-topshop-panel-layout-section-site #customize-control-topshop-site-loader-img' ).hide();
                $( '#sub-accordion-section-topshop-panel-layout-section-site #customize-control-topshop-site-loader-size' ).hide();
                $( '#sub-accordion-section-topshop-panel-layout-section-site #customize-control-topshop-site-loader-bgcolor' ).hide();
                $( '#sub-accordion-section-topshop-panel-layout-section-site #customize-control-topshop-site-loader-opacity' ).hide();
                $( '#sub-accordion-section-topshop-panel-layout-section-site #customize-control-topshop-site-loader-color' ).hide();
                $( '#sub-accordion-section-topshop-panel-layout-section-site #customize-control-topshop-site-loader-border' ).hide();
            } else {
                $( '#sub-accordion-section-topshop-panel-layout-section-site #customize-control-topshop-site-load-on' ).show();
                $( '#sub-accordion-section-topshop-panel-layout-section-site #customize-control-topshop-site-loader-img' ).show();
                $( '#sub-accordion-section-topshop-panel-layout-section-site #customize-control-topshop-site-loader-size' ).show();
                $( '#sub-accordion-section-topshop-panel-layout-section-site #customize-control-topshop-site-loader-bgcolor' ).show();
                $( '#sub-accordion-section-topshop-panel-layout-section-site #customize-control-topshop-site-loader-opacity' ).show();
                $( '#sub-accordion-section-topshop-panel-layout-section-site #customize-control-topshop-site-loader-color' ).show();
                $( '#sub-accordion-section-topshop-panel-layout-section-site #customize-control-topshop-site-loader-border' ).show();
            }
        }
        
        var topshop_site_select_value = $( '#customize-control-topshop-site-layout select' ).val();
        topshop_customizer_site_check( topshop_site_select_value );
        
        $( '#customize-control-topshop-site-layout select' ).on( 'change', function() {
            var topshop_site_value = $( this ).val();
            topshop_customizer_site_check( topshop_site_value );
        } );
        
        function topshop_customizer_site_check( topshop_site_value ) {
            if ( topshop_site_value == 'topshop-layout-boxed' ) {
                $( '#customize-control-topshop-site-boxed-bg-color' ).show();
            } else {
                $( '#customize-control-topshop-site-boxed-bg-color' ).hide();
            }
        }

        // Show / Hide Search Settings
        topshop_search_check();
        $( '#customize-control-topshop-header-search input[type=checkbox]' ).on( 'change', function() {
            topshop_search_check();
        });
        function topshop_search_check() {
            if ( $( '#customize-control-topshop-header-search input[type=checkbox]' ).is( ':checked' ) ) {
                $( '#sub-accordion-section-topshop-panel-layout-section-header #customize-control-topshop-search-pholder' ).show();
                $( '#sub-accordion-section-topshop-panel-layout-section-header #customize-control-topshop-search-shortcode' ).show();
            } else {
                $( '#sub-accordion-section-topshop-panel-layout-section-header #customize-control-topshop-search-pholder' ).hide();
                $( '#sub-accordion-section-topshop-panel-layout-section-header #customize-control-topshop-search-shortcode' ).hide();
            }
        }
        
        var the_select_value = $( '#customize-control-topshop-slider-type select' ).val();
        topshop_customizer_slider_check( the_select_value );
        
        $( '#customize-control-topshop-slider-type select' ).on( 'change', function() {
            var select_value = $( this ).val();
            topshop_customizer_slider_check( select_value );
        } );
        
        function topshop_customizer_slider_check( select_value ) {
            if ( select_value == 'topshop-slider-default' ) {
                $( '#customize-control-topshop-slider-cats' ).show();
                $( '#customize-control-topshop-slider-linkto-post' ).show();
                $( '#customize-control-topshop-slider-remove-title' ).show();
                $( '#customize-control-topshop-slider-auto-scroll' ).show();
                $( '#customize-control-topshop-meta-slider-shortcode' ).hide();
            } else if ( select_value == 'topshop-meta-slider' ) {
                $( '#customize-control-topshop-slider-cats' ).hide();
                $( '#customize-control-topshop-slider-linkto-post' ).hide();
                $( '#customize-control-topshop-slider-remove-title' ).hide();
                $( '#customize-control-topshop-slider-auto-scroll' ).hide();
                $( '#customize-control-topshop-meta-slider-shortcode' ).show();
            } else {
                $( '#customize-control-topshop-slider-cats' ).hide();
                $( '#customize-control-topshop-slider-linkto-post' ).hide();
                $( '#customize-control-topshop-slider-remove-title' ).hide();
                $( '#customize-control-topshop-slider-auto-scroll' ).hide();
                $( '#customize-control-topshop-meta-slider-shortcode' ).hide();
            }
        }
        
        var topshop_head_select_value = $( '#customize-control-topshop-header-layout select' ).val();
        topshop_customizer_head_check( topshop_head_select_value );
        
        $( '#customize-control-topshop-header-layout select' ).on( 'change', function() {
            var topshop_head_value = $( this ).val();
            topshop_customizer_head_check( topshop_head_value );
        } );
        
        function topshop_customizer_head_check( topshop_head_value ) {
            if ( topshop_head_value == 'topshop-header-layout-centered' ) {
                $( '#customize-control-topshop-nav-center' ).show();
            } else {
                $( '#customize-control-topshop-nav-center' ).hide();
            }
        }
        
        var topshop_header_select_value = $( '#customize-control-topshop-header-layout select' ).val();
        topshop_customizer_header_check( topshop_header_select_value );
        
        $( '#customize-control-topshop-header-layout select' ).on( 'change', function() {
            var topshop_header_value = $( this ).val();
            topshop_customizer_header_check( topshop_header_value );
        } );
        
        function topshop_customizer_header_check( topshop_header_value ) {
            if ( topshop_header_value == 'topshop-header-layout-three' ) {
                $( '#customize-control-topshop-header-remove-acc' ).hide();
            } else {
                $( '#customize-control-topshop-header-remove-acc' ).show();
            }
        }

        // Show / Hide Numeric Pagination Settings
        var topshop_blogpag_select = $( '#customize-control-topshop-blog-pagination-type select' ).val();
        topshop_blogpag_select_value_check( topshop_blogpag_select );
        $( '#customize-control-topshop-blog-pagination-type select' ).on( 'change', function() {
            var topshop_blogpag_select_value = $( this ).val();
            topshop_blogpag_select_value_check( topshop_blogpag_select_value );
        } );
        function topshop_blogpag_select_value_check( topshop_blogpag_select_value ) {
            if ( topshop_blogpag_select_value == 'topshop-pagination-scrollload' ) {
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-blog-pagination-btntxt' ).hide();
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-blog-pagination-btn-style' ).hide();
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-blog-pagination-btn-big' ).hide();
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-pagination-remove-nextprev-links' ).hide();
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-blog-pagination-style' ).hide();
            } else if ( topshop_blogpag_select_value == 'topshop-pagination-ajaxload' ) {
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-blog-pagination-btntxt' ).show();
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-blog-pagination-btn-style' ).show();
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-blog-pagination-btn-big' ).show();
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-pagination-remove-nextprev-links' ).hide();
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-blog-pagination-style' ).hide();
            } else if ( topshop_blogpag_select_value == 'topshop-pagination-numeric' ) {
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-pagination-remove-nextprev-links' ).show();
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-blog-pagination-style' ).show();
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-blog-pagination-btntxt' ).hide();
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-blog-pagination-btn-style' ).hide();
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-blog-pagination-btn-big' ).hide();
            } else {
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-pagination-remove-nextprev-links' ).hide();
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-blog-pagination-style' ).hide();
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-blog-pagination-btntxt' ).hide();
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-blog-pagination-btn-style' ).hide();
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-blog-pagination-btn-big' ).hide();
            }
        }
        
        // Show / Hide footer layout settings
        var topshop_foot_select_value = $( '#customize-control-topshop-footer-layout select' ).val();
        topshop_foot_value_check( topshop_foot_select_value );
        
        $( '#customize-control-topshop-footer-layout select' ).on( 'change', function() {
            var foot_select_value = $( this ).val();
            topshop_foot_value_check( foot_select_value );
        } );
        
        function topshop_foot_value_check( foot_select_value ) {
            if ( foot_select_value == 'topshop-footer-layout-custom' ) {
                $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-custom-cols' ).show();
                $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize' ).show();
                $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-social-icon-size' ).hide();
                $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-social-icon-space' ).hide();
            } else if ( foot_select_value == 'topshop-footer-layout-social' ) {
                $( '#customize-control-topshop-footer-customize input[type=checkbox]' ).attr( 'checked', false );
                topshop_fc_check();
                $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-custom-cols' ).hide();
                $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize' ).hide();
                $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-social-icon-size' ).show();
                $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-social-icon-space' ).show();
            } else {
                $( '#customize-control-topshop-footer-customize input[type=checkbox]' ).attr( 'checked', false );
                topshop_fc_check();
                $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-custom-cols' ).hide();
                $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize' ).hide();
                $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-social-icon-size' ).hide();
                $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-social-icon-space' ).hide();
            }
        }
        
        // Show / Hide Blog Summary Settings
        var topshop_blg_value = $( '#customize-control-topshop-article-content-display select' ).val();
        topshop_blg_type_check( topshop_blg_value );
        
        $( '#customize-control-topshop-article-content-display select' ).on( 'change', function() {
            var topshop_blg_select_value = $( this ).val();
            topshop_blg_type_check( topshop_blg_select_value );
        });
        
        function topshop_blg_type_check( topshop_blg_select_value ) {
            if ( topshop_blg_select_value == 'blog-display-summary' ) {
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-article-content-word-count' ).show();
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-article-content-readmore' ).show();
            } else {
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-article-content-word-count' ).hide();
                $( '#sub-accordion-section-topshop-blog #customize-control-topshop-article-content-readmore' ).hide();
            }
        }
        
        var topshop_ft_select_value = $( '#customize-control-topshop-footer-layout select' ).val();
        topshop_customizer_ft_check( topshop_ft_select_value );
        
        $( '#customize-control-topshop-footer-layout select' ).on( 'change', function() {
            var topshop_ft_value = $( this ).val();
            topshop_customizer_ft_check( topshop_ft_value );
        } );
        
        function topshop_customizer_ft_check( topshop_ft_value ) {
            if ( topshop_ft_value == 'topshop-footer-layout-social' ) {
                $( '#customize-control-topshop-footer-head-font-color' ).hide();
            } else {
                $( '#customize-control-topshop-footer-head-font-color' ).show();
            }
        }
        
        // Show / Hide Footer Custom Elements
        var topshop_fc_select_value = $( '#customize-control-topshop-footer-custom-cols select' ).val();
        topshop_fc_check( topshop_fc_select_value );
        
        $( '#customize-control-topshop-footer-custom-cols select' ).on( 'change', function() {
            var topshop_check_fc_select_value = $( this ).val();
            topshop_fc_check( topshop_check_fc_select_value );
        } );
        $( '#customize-control-topshop-footer-customize input[type=checkbox]' ).on( 'change', function() {
            var topshop_fc_select_value = $( '#customize-control-topshop-footer-custom-cols select' ).val();
            topshop_fc_check( topshop_fc_select_value );
        });
        
        function topshop_fc_check( topshop_check_fc_select_value ) {
            if ( $( '#customize-control-topshop-footer-customize input[type=checkbox]' ).is( ':checked' ) ) {
                if ( topshop_check_fc_select_value == 'topshop-footer-custom-cols-1' ) {
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-1' ).show();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-2' ).hide();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-3' ).hide();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-4' ).hide();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-5' ).hide();
                } else if ( topshop_check_fc_select_value == 'topshop-footer-custom-cols-2' ) {
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-1' ).show();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-2' ).show();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-3' ).hide();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-4' ).hide();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-5' ).hide();
                } else if ( topshop_check_fc_select_value == 'topshop-footer-custom-cols-3' ) {
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-1' ).show();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-2' ).show();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-3' ).show();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-4' ).hide();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-5' ).hide();
                } else if ( topshop_check_fc_select_value == 'topshop-footer-custom-cols-4' ) {
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-1' ).show();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-2' ).show();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-3' ).show();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-4' ).show();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-5' ).hide();
                } else if ( topshop_check_fc_select_value == 'topshop-footer-custom-cols-5' ) {
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-1' ).show();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-2' ).show();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-3' ).show();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-4' ).show();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-5' ).show();
                } else {
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-1' ).hide();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-2' ).hide();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-3' ).hide();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-4' ).hide();
                    $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-5' ).hide();
                }
            } else {
                $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-1' ).hide();
                $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-2' ).hide();
                $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-3' ).hide();
                $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-4' ).hide();
                $( '#sub-accordion-section-topshop-footer #customize-control-topshop-footer-customize-col-5' ).hide();
            }
        }
        
    } );
    
} )( jQuery );