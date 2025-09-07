<?php
$rest_api_endpoint = KAIRA_IMPORT_URL .'/wp-json/wp/v2/page-layouts/';
$action   = null;
$category = '';
$keywords = '';

if ( isset( $_GET['action'] ) ) {
	$action = $_GET['action'];
}

if ( $action == 'filter_page_layouts' ) {
	if ( isset( $_REQUEST['category'] ) ) {
		$category = trim( $_REQUEST['category'] );
	}
	
	if ( isset( $_REQUEST['keywords'] ) ) {
		$keywords = trim( $_POST['keywords'] );
	}
		
	if ( !empty( $keywords ) || !empty( $category ) ) {
		$rest_api_endpoint .= 'tags-and-categories/' . str_replace( ' ', '-', strtolower( $keywords ) );
		
		if ( !empty( $keywords ) && !empty( $category ) ) {
			$rest_api_endpoint .= ',';
		}
		
		$rest_api_endpoint .= $category;
	}
	
} else if ( $action == 'filter_page_layout_packs' ) {
	$rest_api_endpoint = KAIRA_IMPORT_URL .'/wp-json/wp/v2/page-layout-packs/';
	
	if ( isset( $_REQUEST['keywords'] ) ) {
		$keywords = trim( $_POST['keywords'] );
	}	
	
	if ( !empty( $keywords ) || !empty( $category ) ) {
		$rest_api_endpoint .= 'tags-and-categories/' . str_replace( ' ', '-', strtolower( $keywords ) );
		
		if ( !empty( $keywords ) && !empty( $category ) ) {
			$rest_api_endpoint .= ',';
		}
		
		$rest_api_endpoint .= $category;
	}
	
} else {
	$rest_api_endpoint .= '?per_page=100';
}

$response = wp_remote_get( $rest_api_endpoint, array( 'timeout' => 120 ) );

if ( is_wp_error( $response ) ) {
	return;
}

$posts = json_decode( wp_remote_retrieve_body( $response ) );
?>

<div class="wrap upgrade-page-wrap">
    <h2 class="upgrade-page-title">
        <?php esc_html_e( 'Page Layouts', 'topshop' ); ?>
    </h2>
    
	<div class="page-layouts-wrap">
    
    	<div class="wp-filter page-layouts-filter">
			<div class="page-layouts-filter-sort">
				<span class="layout-count"><?php echo esc_html( count( $posts ) ); ?></span>

				<ul class="layout-categories">
					<li>
						<a href="<?php echo esc_url( add_query_arg( array( 'action' => '', 'category' => '' ) ) ); ?>" class="<?php echo ( empty( $category ) && $action != 'filter_page_layout_packs' ) ? sanitize_html_class( 'selected' ) : ''; ?>"><?php echo esc_html( 'View All', 'topshop' ); ?></a>
					</li>
					<li>
						<a href="<?php echo esc_url( add_query_arg( array( 'action' => 'filter_page_layouts', 'category' => 'homepage' ) ) ); ?>" class="<?php echo $category == 'homepage' ? sanitize_html_class( 'selected' ) : ''; ?>"><?php echo esc_html( 'Homepage', 'topshop' ); ?></a>
					</li>
					<li>
						<a href="<?php echo esc_url( add_query_arg( array( 'action' => 'filter_page_layouts', 'category' => 'about' ) ) ); ?>" class="<?php echo $category == 'about' ? sanitize_html_class( 'selected' ) : ''; ?>"><?php echo esc_html( 'About', 'topshop' ); ?></a>
					<li>
						<a href="<?php echo esc_url( add_query_arg( array( 'action' => 'filter_page_layouts', 'category' => 'contact' ) ) ); ?>" class="<?php echo $category == 'contact' ? sanitize_html_class( 'selected' ) : ''; ?>"><?php echo esc_html( 'Contact', 'topshop' ); ?></a>
					</li>
					<li>
						<a href="<?php echo esc_url( add_query_arg( array( 'action' => 'filter_page_layouts', 'category' => 'one-page' ) ) ); ?>" class="<?php echo $category == 'one-page' ? sanitize_html_class( 'selected' ) : ''; ?>"><?php echo esc_html( 'One Page', 'topshop' ); ?></a>
					</li>
					<!-- <li>
						<a href="<?php echo esc_url( add_query_arg( array( 'action' => 'filter_page_layout_packs', 'category' => '' ) ) ); ?>" class="<?php echo $action == 'filter_page_layout_packs' ? sanitize_html_class( 'selected' ) : ''; ?>"><?php echo esc_html( 'Layout Packs', 'topshop' ); ?></a>
					</li> -->
				</ul>
				
			</div>
			<div class="page-layouts-filter-type">
				<ul class="layout-tags">
					<li>
						<a href="<?php echo esc_url( add_query_arg( array( 'action' => 'filter_page_layouts', 'category' => 'wedding' ) ) ); ?>" class="<?php echo $category == 'wedding' ? sanitize_html_class( 'selected' ) : ''; ?>"><?php echo esc_html( 'Wedding', 'topshop' ); ?></a>
					</li>
					<li>
						<a href="<?php echo esc_url( add_query_arg( array( 'action' => 'filter_page_layouts', 'category' => 'Spa' ) ) ); ?>" class="<?php echo $category == 'Spa' ? sanitize_html_class( 'selected' ) : ''; ?>"><?php echo esc_html( 'Spa', 'topshop' ); ?></a>
					</li>
					<li>
						<a href="<?php echo esc_url( add_query_arg( array( 'action' => 'filter_page_layouts', 'category' => 'Simple' ) ) ); ?>" class="<?php echo $category == 'Simple' ? sanitize_html_class( 'selected' ) : ''; ?>"><?php echo esc_html( 'Simple', 'topshop' ); ?></a>
					</li>
				</ul>
				<!-- <?php 
				if ( !isset( $action ) ) {
					$action = 'filter_page_layouts';
				}
				?>
				<form action="<?php echo esc_url( add_query_arg( 'action', $action ) ); ?>" method="post">
					<input type="text" id="keywords" name="keywords" placeholder="Search keywords" value="<?php echo esc_attr( $keywords ); ?>" />
					<input type="hidden" name="category" value="<?php echo esc_attr( $category ); ?>" />
				</form> -->
			</div>
    	</div>
        
        <?php
		if ( empty( $posts ) ) { ?>
			<p class="no-layouts"><?php esc_html_e( 'There are no page layouts that match your keywords.', 'topshop' ); ?>
		<?php
		} else { ?>
		
		<?php
		if ( !kaira_is_elementor_activated() ) {
		?>
			<p class="wp-filter no-elementor">
				<a href="<?php echo esc_url( KAIRA_ELEMENTOR_AFFILIATE_LINK ); ?>" target="_blank"><img src="<?php echo esc_url( get_template_directory_uri() . '/page-layouts/library/images/elementor-logo.png' ); ?>" alt="Elementor" /></a>
				<?php printf( __( 'Please install the <a href="%s" target="_blank">Elementor Page Builder</a> to start importing and using the page layouts.', 'topshop' ) , KAIRA_ELEMENTOR_AFFILIATE_LINK ); ?>
			</p>
		<?php
		} else if ( !kaira_is_elementor_pro() ) {
		?>
			<p class="wp-filter no-elementor">
				<a href="<?php echo esc_url( KAIRA_ELEMENTOR_AFFILIATE_LINK ); ?>" target="_blank"><img src="<?php echo esc_url( get_template_directory_uri() . '/page-layouts/library/images/elementor-logo.png' ); ?>" alt="Elementor" /></a>
				<?php printf( __( 'Upgrade to <a href="%s" target="_blank">Elementor Page Builder PRO</a>.', 'topshop' ) , esc_url( KAIRA_ELEMENTOR_AFFILIATE_LINK ) ); ?>
			</p>
		<?php
		}
		?>
		
			<ul class="page-layout-list">
				<?php
				foreach ($posts as $page_layout) { ?>
					<li class="<?php echo $action == 'filter_page_layout_packs' ? sanitize_html_class( 'packlayout-pack' ) : ''; ?>">
						<div class="image-container">
							<?php
							if ( $page_layout->requires_elementor_pro ) { ?>
								<div class="requires-pro"></div>
							<?php
							} ?>
							<?php
							if ( 1 == 2 ) { ?>
								<div class="in-pack"></div>
							<?php
							} ?>
							<div class="loader"></div>
							<img src="<?php echo esc_url( $page_layout->featured_image ); ?>" />
						</div>
						<h3><?php echo esc_html( $page_layout->title ); ?></h3>

						<div class="page-layout-buttons">
							<?php
							if ( kaira_is_elementor_activated() ) {
								if ( $action == 'filter_page_layout_packs' ) {
							?>
								<a href="" class="page-layout-pack layout-button import" data-pack="<?php echo esc_attr( $page_layout->title ); ?>" data-elementor-template-type="<?php echo esc_attr( $page_layout->elementor_template_type ); ?>"><?php esc_html_e( 'Import Layouts', 'topshop' ); ?></a>
							<?php
								} else {
							?>
								<a href="" class="page-layout layout-button import" data-name="<?php echo esc_attr( $page_layout->title ); ?>" data-elementor-template-type="<?php echo esc_attr( $page_layout->elementor_template_type ); ?>"><?php esc_html_e( 'Import Layout', 'topshop' ); ?></a>
							<?php
								}
							} else {
							?>
								<a href="<?php echo esc_url( KAIRA_ELEMENTOR_AFFILIATE_LINK ); ?>" target="_blank" class="page-layout layout-button get-elementor"><?php esc_html_e( 'Get Elementor', 'topshop' ); ?></a>
							<?php
							} ?>
						</div>
					</li>
				<?php
				} ?>
			</ul>

		<?php
		} ?>

    </div>
</div>