/**
 * wpMediaUploader v1.0 2016-11-05
 * Copyright (c) 2016 Smartcat
 */
( function( $) {
    jQuery( document ).ready( function() {
        $( '.topshop-media-upload-input' ).each( function (index, value){
            var gs_input_img = $( this ).val();
            if ( gs_input_img != '' ) {
                $(this).parent().addClass( 'topshop-media-has-img' );
                $(this).parent().find( '.topshop-media-preview-img' ).attr( 'src', gs_input_img );
            } else {
                $(this).parent().removeClass( 'topshop-media-has-img' );
            }
        });

        $( '.topshop-media-preview-del' ).click( function(e) {
            $(this).parent().parent().removeClass( 'topshop-media-has-img' );
            $(this).parent().parent().find( '.topshop-media-upload-input' ).attr( 'value', '' );
        });
    });

    $.wpMediaUploader = function( options ) {
        var settings = $.extend({
            multiple : false, // Allow multiple images
            modal : false, // Is the upload button within a bootstrap modal?
        }, options );
        
        $('body').on('click', '.topshop-media-upload-btn', function(e) {
            e.preventDefault();
            var selector = $(this).parent( '.topshop-media-uploader' );
            var custom_uploader = wp.media({
                title: 'Select or upload image',
                button: {
                    text: 'Set Image'
                },
                multiple: settings.multiple
            })
            .on('select', function() {
                var attachment = custom_uploader.state().get('selection').first().toJSON();
                selector.find( 'img' ).attr( 'src', attachment.url).show();
                selector.find( 'input' ).attr( 'value', attachment.url );
                selector.addClass( 'topshop-media-has-img' );
                if( settings.modal ) {
                    $( '.modal' ).css( 'overflowY', 'auto' );
                }
            })
            .open();
        });
    }
})(jQuery);