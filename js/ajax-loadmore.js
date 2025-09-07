/**
 * TopShop Custom Functionality
 * Load More Posts with Ajax
 */
( function( $ ) {
	$( '.topshop-loadmore' ).click(function(){
        var button = $(this),
            buttontxt = topshop_ajax.btn_txt,
		    data = {
			'action': 'ajax_loadmore',
			'query': topshop_ajax.posts,
			'page' : topshop_ajax.current_page
		};

		$.ajax({
			url : topshop_ajax.ajaxurl,
			data : data,
			type : 'POST',
			beforeSend : function ( xhr ) {
				button.text( 'Loading...' );
			},
			success : function( data ){
				if ( data ) {
                    var container = $( '.topshop-list-wrap' );
                    container.append( data );
                    // if ( container.hasClass( 'masonry' ) ) {
                    //     container.masonry( 'reload' );
                    // }
					button.text( buttontxt );
					topshop_ajax.current_page++;

					if ( topshop_ajax.current_page == topshop_ajax.max_page )
						button.remove(); // if last page, remove the button

					// you can also fire the "post-load" event here if you use a plugin that requires it
					// $( document.body ).trigger( 'post-load' );
				} else {
					button.remove();
				}
			}
		});
	});
} )( jQuery );
