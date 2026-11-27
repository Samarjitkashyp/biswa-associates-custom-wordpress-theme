<?php
/**
 * Biswa Theme (biswathem) functions and definitions.
 *
 * @package biswathem
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BISWATHEM_VERSION', '1.0.0' );
define( 'BISWATHEM_DIR', get_template_directory() );
define( 'BISWATHEM_URI', get_template_directory_uri() );

require_once BISWATHEM_DIR . '/inc/website-options.php';
require_once BISWATHEM_DIR . '/inc/login-style.php';

/**
 * Theme setup.
 */
function biswathem_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	// WooCommerce support.
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus( array(
		'primary' => esc_html__( 'Primary Menu', 'biswathem' ),
		'footer_categories' => esc_html__( 'Footer Categories', 'biswathem' ),
		'footer_links'      => esc_html__( 'Footer Important Links', 'biswathem' ),
	) );
}
add_action( 'after_setup_theme', 'biswathem_setup' );

/**
 * Enqueue styles and scripts.
 */
function biswathem_scripts() {
	wp_enqueue_style(
		'biswathem-google-fonts',
		'https://fonts.googleapis.com/css2?family=Exo:wght@400;500;600;700&family=Rubik:wght@600&display=swap',
		array(),
		null
	);

	wp_enqueue_style( 'biswathem-style', get_stylesheet_uri(), array(), BISWATHEM_VERSION );
	$css_ver = file_exists( BISWATHEM_DIR . '/assets/css/biswathem.css' ) ? filemtime( BISWATHEM_DIR . '/assets/css/biswathem.css' ) : BISWATHEM_VERSION;
	$js_ver  = file_exists( BISWATHEM_DIR . '/assets/js/biswathem.js' ) ? filemtime( BISWATHEM_DIR . '/assets/js/biswathem.js' ) : BISWATHEM_VERSION;

	wp_enqueue_style(
		'biswathem-main',
		BISWATHEM_URI . '/assets/css/biswathem.css',
		array( 'biswathem-google-fonts' ),
		$css_ver
	);

	wp_enqueue_script(
		'biswathem-main-js',
		BISWATHEM_URI . '/assets/js/biswathem.js',
		array(),
		$js_ver,
		true
	);

	wp_localize_script( 'biswathem-main-js', 'biswathemData', array(
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'biswathem_form_nonce' ),
		'homeUrl' => home_url( '/' ),
	) );
}
add_action( 'wp_enqueue_scripts', 'biswathem_scripts' );

/**
 * Performance: Strip heavy unused plugin/core assets on biswathem frontend so pages load fast with zero lag.
 */
function biswathem_strip_unused_frontend_assets() {
	if ( is_admin() ) {
		return;
	}
	// Remove WP emoji overhead.
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );

	// Dequeue unused legacy plugin styles/scripts (Elementor, RevSlider, WOOF, OceanExtra, Gutenberg blocks).
	global $wp_styles, $wp_scripts;
	$bloat_prefixes = array( 'elementor', 'e-animation', 'widget-', 'swiper', 'e-swiper', 'sr7', 'revslider', 'woof', 'chosen', 'icheck', 'ion.range', 'oe-', 'ocean', 'wp-block-library' );

	if ( isset( $wp_styles->queue ) && is_array( $wp_styles->queue ) ) {
		foreach ( $wp_styles->queue as $handle ) {
			foreach ( $bloat_prefixes as $prefix ) {
				if ( 0 === strpos( $handle, $prefix ) ) {
					wp_dequeue_style( $handle );
					break;
				}
			}
		}
	}
	if ( isset( $wp_scripts->queue ) && is_array( $wp_scripts->queue ) ) {
		foreach ( $wp_scripts->queue as $handle ) {
			foreach ( $bloat_prefixes as $prefix ) {
				if ( 0 === strpos( $handle, $prefix ) ) {
					wp_dequeue_script( $handle );
					break;
				}
			}
		}
	}
}
add_action( 'wp_enqueue_scripts', 'biswathem_strip_unused_frontend_assets', 9999 );

/**
 * Helper: Return upload URL for known assets relative to site uploads.
 */
function biswathem_upload_url( $relative_path ) {
	$uploads = wp_upload_dir();
	return trailingslashit( $uploads['baseurl'] ) . ltrim( $relative_path, '/' );
}

/**
 * Helper: Get all non-empty ACF specification fields for a product.
 * Falls back gracefully to post meta if ACF is inactive.
 */
function biswathem_get_product_specs( $post_id ) {
	$spec_fields = array(
		'chassis_name'                     => 'Chassis Name',
		'chassis_capacity'                 => 'Chassis Capacity',
		'pump_type'                        => 'Pump Type',
		'water_tank_capacity'              => 'Water Tank Capacity',
		'monitor_type'                     => 'Monitor Type',
		'accessories'                      => 'Accessories',
		'custom_modification'              => 'Custom Modification',
		'lockers'                          => 'Lockers',
		'foam_tank_capacity'               => 'Foam Tank Capacity',
		'foam_inducter'                    => 'Foam Inducter',
		'mounted_equipments'               => 'Mounted Equipments',
		'water_browser_mounted_equipments' => 'Water Browser Mounted Equipments',
		'supplementary_extinguishers'      => 'Supplementary Extinguishers',
		'dcp_vessels_kg'                   => 'DCP Vessels (kg)',
		'expellent_gas_i'                  => 'Expellent Gas (I)',
		'special_system'                   => 'Special System',
		'auxiliary_engine'                 => 'Auxiliary Engine',
		'irritant_ink_tank'                => 'Irritant Ink Tank',
		'indelible_tank'                   => 'Indelible Tank',
		'control_system'                   => 'Control System',
		'more_information'                 => 'More Information',
		'option_one'                       => 'Option One',
		'option_two'                       => 'Option Two',
		'accessories_information'          => 'Accessories Information',
		'metal'                            => 'Metal',
		'size'                             => 'Size',
	);

	$specs = array();
	foreach ( $spec_fields as $key => $label ) {
		$val = function_exists( 'get_field' ) ? get_field( $key, $post_id ) : get_post_meta( $post_id, $key, true );
		if ( is_string( $val ) ) {
			$val = trim( $val );
		}
		if ( ! empty( $val ) ) {
			$specs[ $label ] = $val;
		}
	}
	return $specs;
}

/**
 * AJAX handler for Contact, Enquiry, and Product Quote forms.
 */
function biswathem_handle_form_submission() {
	check_ajax_referer( 'biswathem_form_nonce', 'nonce' );

	$form_type = isset( $_POST['form_type'] ) ? sanitize_text_field( wp_unslash( $_POST['form_type'] ) ) : 'contact';
	$name      = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email     = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone     = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$subject   = isset( $_POST['subject'] ) ? sanitize_text_field( wp_unslash( $_POST['subject'] ) ) : 'Website Inquiry';
	$message   = isset( $_POST['message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['message'] ) ) : '';

	if ( empty( $name ) && empty( $email ) && empty( $phone ) ) {
		wp_send_json_error( array( 'message' => __( 'Please fill in the required fields.', 'biswathem' ) ) );
	}

	$admin_email = get_option( 'admin_email', 'biswa_associates@yahoo.co.in' );
	$body        = "Form Type: {$form_type}\nName: {$name}\nEmail: {$email}\nPhone: {$phone}\nSubject: {$subject}\n\nDetails:\n{$message}\n";

	// Extra enquiry fields if present.
	foreach ( array( 'item_name' => 'Item Name', 'manufacturer' => 'Manufacturer', 'model' => 'Model', 'rate_mode' => 'Send Rates Via', 'address' => 'Address' ) as $k => $lbl ) {
		if ( ! empty( $_POST[ $k ] ) ) {
			$body .= "{$lbl}: " . sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) . "\n";
		}
	}

	@wp_mail( $admin_email, "[Biswa Associates] {$subject}", $body );

	wp_send_json_success( array(
		'message' => __( 'Thank you! Your inquiry has been received. We will get back to you within 24 hours.', 'biswathem' ),
	) );
}
add_action( 'wp_ajax_biswathem_submit_form', 'biswathem_handle_form_submission' );
add_action( 'wp_ajax_nopriv_biswathem_submit_form', 'biswathem_handle_form_submission' );

/**
 * Ensure WooCommerce shop / product archive uses 12 products per page and supports category filter via ?product_cat=.
 */
function biswathem_products_per_page( $cols ) {
	return 12;
}
add_filter( 'loop_shop_per_page', 'biswathem_products_per_page', 20 );

/**
 * Custom template loader for biswathem (runs after Elementor at priority 9999).
 */
function biswathem_template_include( $template ) {
	if ( is_front_page() ) {
		$custom = BISWATHEM_DIR . '/front-page.php';
		if ( file_exists( $custom ) ) {
			return $custom;
		}
	}
	if ( is_singular( 'product' ) ) {
		$custom = BISWATHEM_DIR . '/woocommerce/single-product.php';
		if ( file_exists( $custom ) ) {
			return $custom;
		}
	}
	if ( is_post_type_archive( 'product' ) || is_tax( 'product_cat' ) ) {
		$custom = BISWATHEM_DIR . '/woocommerce/archive-product.php';
		if ( file_exists( $custom ) ) {
			return $custom;
		}
	}
	if ( is_singular( 'recent-projects' ) ) {
		$custom = BISWATHEM_DIR . '/single-recent-projects.php';
		if ( file_exists( $custom ) ) {
			return $custom;
		}
	}
	if ( is_tax( 'project-categories' ) || is_post_type_archive( 'recent-projects' ) ) {
		$custom = BISWATHEM_DIR . '/taxonomy-project-categories.php';
		if ( file_exists( $custom ) ) {
			return $custom;
		}
	}
	if ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		$slug_template = BISWATHEM_DIR . '/page-' . $slug . '.php';
		if ( $slug && file_exists( $slug_template ) ) {
			return $slug_template;
		}
		$default_page = BISWATHEM_DIR . '/page.php';
		if ( file_exists( $default_page ) ) {
			return $default_page;
		}
	}
	return $template;
}
add_filter( 'template_include', 'biswathem_template_include', 9999 );

/**
 * Use biswathem's native header.php and footer.php instead of Elementor Theme Builder overrides.
 */
add_action( 'get_header', function() {
	remove_all_actions( 'get_header' );
}, 1 );
add_action( 'get_footer', function() {
	remove_all_actions( 'get_footer' );
}, 1 );
