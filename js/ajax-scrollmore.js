/**
 * TopShop Custom Functionality
 * Load More Posts with Ajax
 */
( function( $ ) {
    
    var canBeLoaded = true, // allows to initiate the AJAX call if necessary
        button = $( '.topshop-scrollmore' ),
        bottomOffset = 1200; // the distance (in px) from the page bottom when you want to load more posts

	$( window ).scroll( function() {
		var data = {
			'action': 'ajax_loadmore',
			'query': topshop_ajax.posts,
			'page' : topshop_ajax.current_page
		};
		if ( $( document ).scrollTop() > ( $( document ).height() - bottomOffset ) && canBeLoaded == true ) {
			$.ajax({
				url : topshop_ajax.ajaxurl,
				data: data,
				type: 'POST',
				beforeSend: function( xhr ){
					// you can also add your own preloader here
                    // you see, the AJAX call is in process, we shouldn't run it again until complete
                    button.show();
					canBeLoaded = false; 
				},
				success:function( data ){
					if ( data ) {
                        var container = $( '.topshop-list-wrap' );
                        container.append( data );
                        // if ( container.hasClass( 'masonry' ) ) {
                        //     container.masonry( 'reload' );
                        // }
                        button.hide();
						canBeLoaded = true; // the ajax is completed, now we can run it again
                        topshop_ajax.current_page++;
                        
                        if ( topshop_ajax.current_page == topshop_ajax.max_page )
                            button.remove(); // if last page, remove the button
                            
					} else {
                        button.remove();
                    }
				}
			});
		}
    });
    
} )( jQuery );
