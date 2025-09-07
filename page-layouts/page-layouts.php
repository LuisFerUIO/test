<?php
/**
 * Functions for users wanting to upgrade to premium
 *
 * @package topshop
 */
add_action( 'wp_ajax_kaira_import_page_layout', 'kaira_import_page_layout' );
add_action( 'wp_ajax_nopriv_kaira_import_page_layout', 'kaira_import_page_layout' );
add_action( 'wp_ajax_kaira_import_page_layout_pack', 'kaira_import_page_layout_pack' );
add_action( 'wp_ajax_nopriv_kaira_import_page_layout_pack', 'kaira_import_page_layout_pack' );

// ini_set('display_errors', 1);
// ini_set('display_startup_errors', 1);
// error_reporting(E_ALL);

define( 'KAIRA_ELEMENTOR_AFFILIATE_LINK' , 'https://kairaweb.com/go/elementor/' );
define( 'KAIRA_IMPORT_URL' , 'https://layouts.kairaweb.com/' );

function kaira_is_elementor_activated() {
	if ( did_action( 'elementor/loaded' ) ) {
		return true;
	} else {
		return false;
	}
}

function kaira_is_elementor_pro() {
	if ( did_action( 'elementor/loaded' ) && function_exists( 'elementor_pro_load_plugin' ) ) {
		return true;
	} else {
		return false;
	}
}

function kaira_import_page_layout() {
    // maybe check some permissions here, depending on your app
    if ( !current_user_can( 'edit_posts' ) ) {
		exit;
	}
    
	$content				 = '';
	// $domain 			 	 = $_REQUEST["domain"];
	// $theme 			 	 = $_REQUEST["theme"];
	$layout_name 			 = $_REQUEST["name"];
	$elementor_template_type = $_REQUEST["elementor_template_type"];
	$layout_file 			 = sanitize_title( $layout_name );
	
	$layout_content = wp_remote_get(
		// KAIRA_IMPORT_URL .'import.php?elementor_template_type=' .$elementor_template_type. '&file=' .$layout_file. '&domain=' .$domain. '&theme=' .$theme,
		KAIRA_IMPORT_URL .'import.php?elementor_template_type=' .$elementor_template_type. '&file=' .$layout_file,
		array(
    		'timeout' => 120
		)
	);
    
	if ( !is_wp_error($layout_content) && ($layout_content['response']['code'] == 200) ) {
		$content = wp_remote_retrieve_body( $layout_content );
	}
	
	if ( !empty( $content ) ) {
		if ( importTemplate( $content, $layout_file . '.json', $elementor_template_type ) ) {
		    // Send some information back to the JavaScript handler
			$response = array(
				'status' => '200',
				'message' => 'OK'
			);
		} else {
		    // Send some information back to the JavaScript handler
		    header('HTTP/1.0 500 Could not import');
		    exit();
		}
	
	} else{
		header('HTTP/1.0 500 The content is empty');
		exit();
	}
    
    //$this->response->addHeader('Content-Type: application/json');
	echo json_encode( $response );
	
	exit();
}

function kaira_import_page_layout_pack() {

    // maybe check some permissions here, depending on your app
    if ( !current_user_can( 'edit_posts' ) ) {
		exit;
	}
    
   	$layout_pack 		 	 = sanitize_title( $_REQUEST["pack"] );
	$elementor_template_type = $_REQUEST["elementor_template_type"];
	
	$args = array(
		'post_type' => 'page-layout',
		'posts_per_page' => 30,
		'tax_query' => array(
			array(
				'taxonomy' => 'page-layout-pack',
				'field'    => 'slug',
				'terms'	   => array( $layout_pack ),
				'operator' => 'IN'
			)
		)
	);
	
	$posts = get_posts( $args );
	
	echo count ( $posts );
	
	foreach ( $posts as $post ) {
		$layout_file = $post->slug;
		
		/*
		$layout_content = wp_remote_get(
			KAIRA_IMPORT_URL .'import.php?elementor_template_type=' .$elementor_template_type. '&file='. $layout_file,
			array(
	    		'timeout' => 120
			)
		);
		if( !is_wp_error($layout_content) && ($layout_content['response']['code'] == 200) ) {
			$content = wp_remote_retrieve_body( $layout_content );
		}
		importTemplate( $content, $layout_file . '.json', $elementor_template_type );
		*/

		echo KAIRA_IMPORT_URL .'import.php?elementor_template_type=' .$elementor_template_type. '&file='. $layout_file;
	}
	
    // Send some information back to the JavaScript handler
    $response = array(
		'status' => '200',
		'message' => 'OK'
	);

	exit();
}

function importTemplate( $fileContents, $fileName, $elementorTemplateType ) {
	
	if ( !class_exists( '\Elementor\Plugin' ) ) {
		header('HTTP/1.0 500 Elementor class does not exist');
	    exit();
		return false;
	}
	
	$result = \Elementor\Plugin::$instance->templates_manager->import_template( array(
			'fileData' => base64_encode( $fileContents ),
			'fileName' => $fileName
		)
	);
	
    if ( empty( $result ) || is_wp_error($result) ) {
		header('HTTP/1.0 500 ' . $result->get_error_message());
	    exit();
		return false;
    } else {
		update_post_meta( $result[0]['template_id'], '_wp_page_template', 'elementor_canvas' );
		update_post_meta( $result[0]['template_id'], '_elementor_template_type', $elementorTemplateType ); // page, section, popup
		//update_post_meta( $result[0]['template_id'], '_elementor_conditions', [ 'include/general' ] );
		return true;
    }
}

/**
 * Display the upgrade to Premium page & load styles.
 */
function kaira_page_layouts_admin_menu() {
    global $kaira_page_layouts_page;
    $kaira_page_layouts_page = add_theme_page(
    	__( 'TopShop Page Layouts', 'topshop' ),
    	'<span>' . __( 'TopShop Page Layouts', 'topshop' ) . '</span>',
    	'edit_theme_options',
    	'page_layouts',
    	'kaira_render_page_layouts_page'
	);
}
add_action( 'admin_menu', 'kaira_page_layouts_admin_menu' );

/**
 * Enqueue admin stylesheet only on upgrade page.
 */
function kaira_load_page_layouts_page_scripts( $hook ) {
    global $kaira_page_layouts_page;
    if ( $hook == $kaira_page_layouts_page ) {
		wp_enqueue_script( 'kaira-page-layouts-js', get_template_directory_uri() . '/page-layouts/library/js/scripts.js', array(), TOPSHOP_THEME_VERSION );
		
	    $kaira_client_side_variables = array(
	    	'site_url' => site_url(),
	    	//'theme' => get_option('template')
	    );
		
		wp_localize_script( 'kaira-page-layouts-js', 'site_data', $kaira_client_side_variables );
		
		wp_enqueue_style( 'kaira-page-layouts', get_template_directory_uri() . '/page-layouts/library/css/style.css', array(), TOPSHOP_THEME_VERSION );
	}
}
add_action( 'admin_enqueue_scripts', 'kaira_load_page_layouts_page_scripts' );

/**
 * Render the premium upgraded page
 */
function kaira_render_page_layouts_page() {
	$action = null;
	
	if ( isset( $_GET['action'] ) ) {
		$action = $_GET['action'];
	}

	get_template_part( 'page-layouts/library/template-parts/content', 'page-layouts' );
	
}
