/**
 * TopShop Basic Slider
 */
(function($) {
    //$( ".topshop-list-group" ).sortable({ handle: '.topshop-list-sort', revert: true });
    $( ".topshop-list-group" ).sortable({ handle: '.topshop-list-sort',
        stop: function(event,ui){
            $('.topshop-list-group-item').removeClass('topshop-hover');
        },
        over: function(event,ui){
            $('.ui-sortable-placeholder').parents('.topshop-list-group-item').addClass('topshop-hover');
        },
        out: function(event,ui){
            $('.ui-sortable-placeholder').parents('.topshop-list-group-item').removeClass('topshop-hover');
        },
        change: function(event, ui) {
            $('.ui-sortable-placeholder').css({ visibility: 'visible', background: '#b9b9b9' });
        }
    });

    $.wpMediaUploader();

    jQuery(document).ready(function() {
        
        $(".topshop-list-link select").each(function(index, value) {
            var topshop_link_val = $(this).val();
            if ( topshop_link_val == "topshop-no-link" ) {
                $(this).next().find("input").fadeOut(200);
            } else if ( topshop_link_val == "topshop-custom-button-link" ) {
                $(this).next().find(".topshop-slide-link").fadeIn(200);
                $(this).next().find(".topshop-slide-btntxt").fadeIn(200);
            } else {
                $(this).next().find(".topshop-slide-link").fadeIn(200);
                $(this).next().find(".topshop-slide-btntxt").fadeOut(200);
            }

            $(this).on("change", function() {
                var topshop_link_val = $(this).val();
                if (topshop_link_val == "topshop-no-link") {
                    $(this).next().find("input").fadeOut(200);
                } else if ( topshop_link_val == "topshop-custom-button-link" ) {
                    $(this).next().find(".topshop-slide-link").fadeIn(200);
                    $(this).next().find(".topshop-slide-btntxt").fadeIn(200);
                } else {
                    $(this).next().find(".topshop-slide-link").fadeIn(200);
                    $(this).next().find(".topshop-slide-btntxt").fadeOut(200);
                }
            });
        });

        // Slide Tabs Switch
		$( '.topshopsl-tabs li a' ).click( function(e) {
			e.preventDefault();
			
			if ( !$( this ).hasClass( 'active' ) ) {

				var tabContainer = $( this ).parents( '.topshop-list-title-txt' );
				var tabSelector  = $( this ).data( 'tab' );

				console.log( tabSelector );
			
				tabContainer.find( '.topshopsl-tabs li a' ).removeClass( 'active' );
				$( this ).addClass('active');
				
				tabContainer.find( '.topshopsl-tab-content' ).hide();
				tabContainer.find( '.topshopsl-tab-content.' + tabSelector ).fadeIn();
			}
        });
        
        // Show values for Range Inputs
		$(document).on( 'input change', '.topshopsl-range-row input[type="range"]', function() {
			$(this).parent().parent().find( '.topshopsl-range-val' ).html( $(this).val() );
		});
        
        $("#topshop-add-row").on("click", function() {
            var row = $(".empty-row.screen-reader-text").clone(true);
            row.removeClass("empty-row screen-reader-text");
            row.insertBefore("#repeatablefieldset>tr:last");
            return false;
        });

        $(".remove-row").on("click", function() {
            $(this).parents("tr").remove();
            return false;
        });

        // Copy the slider shortcode
		$( '.topshop-shortcode-copy' ).click( function(e) {
			$( this ).prev( '.topshop-shortcode' ).select();
			document.execCommand( "copy" );

			$( '.topshop-shortcode-meta-box' ).addClass( 'topshop-shortcode-added' );
			
			setTimeout(function () {
				$( '.topshop-shortcode-meta-box' ).removeClass( 'topshop-shortcode-added' );
			}, 2000);
		});

        // Basic Slider Demo Style Changes
        $("#topshop_slider_color").on("change", function() {
            $( '.topshop-slider-demo' ).removeClass( 'topshop-slider-dark topshop-slider-light' );
            $( '.topshop-slider-demo' ).addClass( $( this ).val() );
        });
        $("#topshop_slider_style").on("change", function() {
            $( '.topshop-slider-demo' ).removeClass( 'topshop-slide-style-default topshop-slide-style-round topshop-slide-style-square' );
            $( '.topshop-slider-demo' ).addClass( $( this ).val() );
        });
        
        // Show / Hide Blog Extra Search Settings
        topshop_auto_check();
        $( '#topshop_slider_rm_auto' ).on( 'change', function() {
            topshop_auto_check();
        });
        function topshop_auto_check() {
            if ( $( '#topshop_slider_rm_auto' ).is( ':checked' ) ) {
                $( '.topshop-setting-block-7' ).hide();
                $( '.topshop-setting-block-6' ).addClass( 'topshop-admin-setting-block-last' );
            } else {
                $( '.topshop-setting-block-6' ).removeClass( 'topshop-admin-setting-block-last' );
                $( '.topshop-setting-block-7' ).show();
            }
        }

    });
})(jQuery);
