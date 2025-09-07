( function( $ ) {

	$( document ).ready( function() {
		
		$('.layout-button.import').bind('click', function( e ) {
			e.preventDefault();
			
			var link 					= $(this);
			var elementor_template_type = link.data('elementor-template-type');
			
			link.parent().parent().find( '.image-container' ).addClass('loading');
			
			if ( link.hasClass('page-layout') ) {
				var name = link.data('name');
				
			    data = {
			    	'action' : 'kaira_import_page_layout',
			    	// 'domain' : site_data.site_url,
			    	// 'theme' : site_data.theme,
			    	'name' : name,
			    	'elementor_template_type' : elementor_template_type
			    }
				
			} else if ( link.hasClass('page-layout-pack') ) {
				var pack = link.data('pack');
				
			    data = {
			    	'action' : 'kaira_import_page_layout_pack',
			    	// 'domain' : site_data.site_url,
			    	// 'theme' : site_data.theme,
			    	'pack' : pack,
			    	'elementor_template_type' : elementor_template_type
			    }
				
			}
			
			$.ajax({
				type: 'POST',
			    url: site_data.site_url + '/wp-admin/admin-ajax.php',
			    data: data,
			    dataType: 'json',
			    error: function(jqXHR, textStatus, errorThrown){
			    	console.error("The following error occured: " + textStatus, errorThrown);
			    	link.parent().parent().find( '.image-container' ).removeClass('loading');
			    },
			    success: function(data) {
			    	link.parent().parent().find( '.image-container' ).removeClass('loading');
			    }
			});
			
		});
		
	});

} )( jQuery );
