<?php
/**
 * Website Option -> Homepage Admin Settings for biswathem.
 *
 * @package biswathem
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default values for Homepage Hero (About Us) Section.
 */
function biswathem_homepage_hero_defaults() {
	return array(
		'badge_text'  => 'About Us',
		'heading'     => 'Your Trusted Partner in Safety and Disaster Management',
		'description' => 'We would like to introduce ourselves as one of the leading manufacturer of Fire vehicle, Fire fighting equipments, Safety equipments, Disaster Management equipments , Security equipments, Bomb Disposable Equipments, Communication equipments, CCTV, Audio Visual Equipments, Riot Control Equipments, Vehicle Armouring and High Mobility Solutions, Genarator Set, Speed Boat and FSL Equipments of various reputed companies to Central Govt.',
		'check_1'     => 'Comprehensive Safety Solutions',
		'check_2'     => 'Emergency and Mobility Expertise',
		'check_3'     => 'Advanced Security Technology',
		'check_4'     => 'Trusted by the Central Government',
		'btn_text'    => 'Read More',
		'btn_url'     => '/contact-us/',
		'image_url'   => biswathem_upload_url( '2025/04/about-us.jpg' ),
	);
}

/**
 * Retrieve saved Homepage Hero options merged with defaults.
 */
function biswathem_get_homepage_hero_options() {
	$defaults = biswathem_homepage_hero_defaults();
	$saved    = get_option( 'biswathem_homepage_hero', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$opts = wp_parse_args( $saved, $defaults );
	foreach ( $defaults as $k => $def ) {
		if ( '' === trim( (string) $opts[ $k ] ) ) {
			$opts[ $k ] = $def;
		}
	}
	return $opts;
}

/**
 * Register "Website Option" top-level menu and "Homepage" submenu.
 */
function biswathem_register_website_option_menu() {
	add_menu_page(
		__( 'Website Option', 'biswathem' ),
		__( 'Website Option', 'biswathem' ),
		'manage_options',
		'biswathem-homepage',
		'biswathem_render_homepage_options_page',
		'dashicons-admin-generic',
		25
	);

	add_submenu_page(
		'biswathem-homepage',
		__( 'Homepage', 'biswathem' ),
		__( 'Homepage', 'biswathem' ),
		'manage_options',
		'biswathem-homepage',
		'biswathem_render_homepage_options_page'
	);

	add_submenu_page(
		'biswathem-homepage',
		__( 'Footer', 'biswathem' ),
		__( 'Footer', 'biswathem' ),
		'manage_options',
		'biswathem-footer',
		'biswathem_render_footer_options_page'
	);

	add_submenu_page(
		'biswathem-homepage',
		__( 'Contact Page', 'biswathem' ),
		__( 'Contact Page', 'biswathem' ),
		'manage_options',
		'biswathem-contact-page',
		'biswathem_render_contact_page_options'
	);

	add_submenu_page(
		'biswathem-homepage',
		__( 'Enquiry Page', 'biswathem' ),
		__( 'Enquiry Page', 'biswathem' ),
		'manage_options',
		'biswathem-enquiry-page',
		'biswathem_render_enquiry_page_options'
	);

	add_submenu_page(
		'biswathem-homepage',
		__( 'Industries / Projects', 'biswathem' ),
		__( 'Industries / Projects', 'biswathem' ),
		'manage_options',
		'biswathem-projects-page',
		'biswathem_render_projects_page_options'
	);

	add_submenu_page(
		'biswathem-homepage',
		__( 'Login', 'biswathem' ),
		__( 'Login', 'biswathem' ),
		'manage_options',
		'biswathem-login-page',
		'biswathem_render_login_page_options'
	);
}
add_action( 'admin_menu', 'biswathem_register_website_option_menu' );

/**
 * Register setting & sanitize callback.
 */
function biswathem_register_website_settings() {
	register_setting( 'biswathem_homepage_group', 'biswathem_homepage_hero', array(
		'type'              => 'array',
		'sanitize_callback' => 'biswathem_sanitize_homepage_hero',
	) );
	register_setting( 'biswathem_homepage_group', 'biswathem_homepage_distributors', array(
		'type'              => 'array',
		'sanitize_callback' => 'biswathem_sanitize_distributors',
	) );
	register_setting( 'biswathem_homepage_group', 'biswathem_homepage_products', array(
		'type'              => 'array',
		'sanitize_callback' => 'biswathem_sanitize_products_section',
	) );
	register_setting( 'biswathem_homepage_group', 'biswathem_homepage_industries', array(
		'type'              => 'array',
		'sanitize_callback' => 'biswathem_sanitize_industries',
	) );
	register_setting( 'biswathem_homepage_group', 'biswathem_homepage_why', array(
		'type'              => 'array',
		'sanitize_callback' => 'biswathem_sanitize_why_choose',
	) );
	register_setting( 'biswathem_homepage_group', 'biswathem_homepage_case_studies', array(
		'type'              => 'array',
		'sanitize_callback' => 'biswathem_sanitize_case_studies',
	) );
	register_setting( 'biswathem_homepage_group', 'biswathem_homepage_inquiries', array(
		'type'              => 'array',
		'sanitize_callback' => 'biswathem_sanitize_inquiries',
	) );
	register_setting( 'biswathem_footer_group', 'biswathem_footer_options', array(
		'type'              => 'array',
		'sanitize_callback' => 'biswathem_sanitize_footer_options',
	) );
	register_setting( 'biswathem_contact_page_group', 'biswathem_contact_page_options', array(
		'type'              => 'array',
		'sanitize_callback' => 'biswathem_sanitize_contact_page_options',
	) );
	register_setting( 'biswathem_enquiry_page_group', 'biswathem_enquiry_page_options', array(
		'type'              => 'array',
		'sanitize_callback' => 'biswathem_sanitize_enquiry_page_options',
	) );
	register_setting( 'biswathem_projects_page_group', 'biswathem_projects_page_options', array(
		'type'              => 'array',
		'sanitize_callback' => 'biswathem_sanitize_projects_page_options',
	) );
	register_setting( 'biswathem_login_page_group', 'biswathem_login_page_options', array(
		'type'              => 'array',
		'sanitize_callback' => 'biswathem_sanitize_login_page_options',
	) );
}
add_action( 'admin_init', 'biswathem_register_website_settings' );

/**
 * Default values for Industries / Projects Pages.
 */
function biswathem_projects_page_defaults() {
	return array(
		'industries_hero_title' => 'Industries',
		'industries_breadcrumb' => 'Industries',
		'hero_title'            => 'All Recent Projects',
		'breadcrumb_label'      => 'All Recent Projects',
		'hero_bg'               => biswathem_upload_url( '2025/04/hero-slider-2.jpg' ),
		'overlay_color'         => '#101840',
		'overlay_opacity'       => '65',
		'badge_text'            => 'Case Studies',
		'heading'               => 'Industries We Empower',
	);
}

function biswathem_get_projects_page_options() {
	$defaults = biswathem_projects_page_defaults();
	$saved    = get_option( 'biswathem_projects_page_options', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$opts = wp_parse_args( $saved, $defaults );
	foreach ( $defaults as $k => $def ) {
		if ( '' === trim( (string) $opts[ $k ] ) ) {
			$opts[ $k ] = $def;
		}
	}
	return $opts;
}

function biswathem_sanitize_projects_page_options( $input ) {
	$defaults = biswathem_projects_page_defaults();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}
	$clean = array();
	foreach ( array( 'industries_hero_title', 'industries_breadcrumb', 'hero_title', 'breadcrumb_label', 'badge_text', 'heading' ) as $k ) {
		$clean[ $k ] = isset( $input[ $k ] ) ? sanitize_text_field( wp_unslash( $input[ $k ] ) ) : $defaults[ $k ];
	}
	$clean['hero_bg']         = isset( $input['hero_bg'] ) ? esc_url_raw( wp_unslash( $input['hero_bg'] ) ) : $defaults['hero_bg'];
	$clean['overlay_color']   = isset( $input['overlay_color'] ) ? ( sanitize_hex_color( wp_unslash( $input['overlay_color'] ) ) ?: '#101840' ) : '#101840';
	$clean['overlay_opacity'] = isset( $input['overlay_opacity'] ) ? (string) max( 0, min( 100, (int) $input['overlay_opacity'] ) ) : '65';
	return $clean;
}

/**
 * Default values for Enquiry Page.
 */
function biswathem_enquiry_page_defaults() {
	return array(
		'hero_title'       => 'Enquiry',
		'breadcrumb_label' => 'Enquiry',
		'hero_bg'          => biswathem_upload_url( '2025/04/hero-slider-2.jpg' ),
		'overlay_color'    => '#101840',
		'overlay_opacity'  => '65',
		'badge_text'       => 'Product & Rate Enquiry',
		'heading'          => 'Enquire Now',
		'btn_text'         => 'Submit Enquiry',
		'cf7_shortcode'    => '',
	);
}

/**
 * Retrieve saved Enquiry Page options merged with defaults.
 */
function biswathem_get_enquiry_page_options() {
	$defaults = biswathem_enquiry_page_defaults();
	$saved    = get_option( 'biswathem_enquiry_page_options', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$opts = wp_parse_args( $saved, $defaults );
	foreach ( $defaults as $k => $def ) {
		if ( 'cf7_shortcode' === $k ) {
			continue;
		}
		if ( '' === trim( (string) $opts[ $k ] ) ) {
			$opts[ $k ] = $def;
		}
	}
	return $opts;
}

function biswathem_sanitize_enquiry_page_options( $input ) {
	$defaults = biswathem_enquiry_page_defaults();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}
	$clean = array();
	foreach ( array( 'hero_title', 'breadcrumb_label', 'badge_text', 'heading', 'btn_text', 'cf7_shortcode' ) as $k ) {
		$clean[ $k ] = isset( $input[ $k ] ) ? sanitize_text_field( wp_unslash( $input[ $k ] ) ) : $defaults[ $k ];
	}
	$clean['hero_bg']         = isset( $input['hero_bg'] ) ? esc_url_raw( wp_unslash( $input['hero_bg'] ) ) : $defaults['hero_bg'];
	$clean['overlay_color']   = isset( $input['overlay_color'] ) ? ( sanitize_hex_color( wp_unslash( $input['overlay_color'] ) ) ?: '#101840' ) : '#101840';
	$clean['overlay_opacity'] = isset( $input['overlay_opacity'] ) ? (string) max( 0, min( 100, (int) $input['overlay_opacity'] ) ) : '65';
	return $clean;
}

/**
 * Default values for Contact Page.
 */
function biswathem_contact_page_defaults() {
	return array(
		'hero_title'       => 'Contact Us',
		'breadcrumb_label' => 'Contact Us',
		'hero_bg'          => biswathem_upload_url( '2025/04/hero-slider-2.jpg' ),
		'overlay_color'    => '#101840',
		'overlay_opacity'  => '65',
		'badge_text'       => 'Get In Touch',
		'heading'          => 'Contact Us',
		'btn_text'         => 'Send Message',
		'cf7_shortcode'    => '',
		'location_heading' => 'Our Location',
		'location_text'    => 'House No.-14, Tarun Nagar, Guwahati, Assam 781005',
		'call_heading'     => 'Call Us',
		'phone'            => '+91-9101251559',
		'email_heading'    => 'Email Us',
		'email'            => 'biswa_associates@yahoo.co.in',
		'hours_heading'    => 'Working Hours',
		'hours_text'       => 'Everyday, 09:00AM – 04:00PM',
	);
}

/**
 * Retrieve saved Contact Page options merged with defaults.
 */
function biswathem_get_contact_page_options() {
	$defaults = biswathem_contact_page_defaults();
	$saved    = get_option( 'biswathem_contact_page_options', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$opts = wp_parse_args( $saved, $defaults );
	foreach ( $defaults as $k => $def ) {
		if ( 'cf7_shortcode' === $k ) {
			continue;
		}
		if ( '' === trim( (string) $opts[ $k ] ) ) {
			$opts[ $k ] = $def;
		}
	}
	return $opts;
}

function biswathem_sanitize_contact_page_options( $input ) {
	$defaults = biswathem_contact_page_defaults();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}
	$clean = array();
	foreach ( array( 'hero_title', 'breadcrumb_label', 'badge_text', 'heading', 'btn_text', 'cf7_shortcode', 'location_heading', 'location_text', 'call_heading', 'phone', 'email_heading', 'hours_heading', 'hours_text' ) as $k ) {
		$clean[ $k ] = isset( $input[ $k ] ) ? sanitize_text_field( wp_unslash( $input[ $k ] ) ) : $defaults[ $k ];
	}
	$clean['hero_bg']         = isset( $input['hero_bg'] ) ? esc_url_raw( wp_unslash( $input['hero_bg'] ) ) : $defaults['hero_bg'];
	$clean['overlay_color']   = isset( $input['overlay_color'] ) ? ( sanitize_hex_color( wp_unslash( $input['overlay_color'] ) ) ?: '#101840' ) : '#101840';
	$clean['overlay_opacity'] = isset( $input['overlay_opacity'] ) ? (string) max( 0, min( 100, (int) $input['overlay_opacity'] ) ) : '65';
	$clean['email']           = isset( $input['email'] ) ? sanitize_email( wp_unslash( $input['email'] ) ) : $defaults['email'];
	return $clean;
}

/**
 * Default values for Footer.
 */
function biswathem_footer_defaults() {
	return array(
		'bg_image'         => biswathem_upload_url( '2025/04/hero-slider-2.jpg' ),
		'logo'             => biswathem_upload_url( '2025/04/3124db9a-b0d0-402d-a15f-df7ebe31b78d-1.jpg' ),
		'about_text'       => 'We would like to introduce ourselves as one of the leading manufacturer of Fire vehicle, Fire fighting equipments, Safety equipments, Disaster Management equipments…',
		'facebook_url'     => '#',
		'twitter_url'      => '#',
		'youtube_url'      => '#',
		'col2_heading'     => 'Categories',
		'col3_heading'     => 'Important Links',
		'col4_heading'     => 'Contact',
		'map_embed_url'    => 'https://maps.google.com/maps?q=BISWA%20ASSOCIATES%20%26%20INDUSTRIES%2C%20House%20No.-14%2C%20Tarun%20Nagar%2C%20Guwahati%2C%20Assam%20781005&t=m&z=10&output=embed&iwloc=near',
		'copyright_html'   => 'Copyright 2024 &copy; <a href="' . esc_url( home_url( '/' ) ) . '">Biswaassociate</a>. Design by <a href="https://www.webcomindia.biz/" target="_blank" rel="noopener">Web.com (India) Pvt Ltd</a>.',
		'location'         => 'Guwahati, Assam',
		'phone'            => '+91-9101251559',
		'email'            => 'biswa_associates@yahoo.co.in',
	);
}

/**
 * Retrieve saved Footer options merged with defaults.
 */
function biswathem_get_footer_options() {
	$defaults = biswathem_footer_defaults();
	$saved    = get_option( 'biswathem_footer_options', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$opts = wp_parse_args( $saved, $defaults );
	foreach ( array( 'bg_image', 'logo', 'about_text', 'col2_heading', 'col3_heading', 'col4_heading', 'map_embed_url', 'copyright_html', 'location', 'phone', 'email' ) as $k ) {
		if ( '' === trim( (string) $opts[ $k ] ) ) {
			$opts[ $k ] = $defaults[ $k ];
		}
	}
	return $opts;
}

function biswathem_sanitize_footer_options( $input ) {
	$defaults = biswathem_footer_defaults();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}
	return array(
		'bg_image'       => isset( $input['bg_image'] ) ? esc_url_raw( wp_unslash( $input['bg_image'] ) ) : $defaults['bg_image'],
		'logo'           => isset( $input['logo'] ) ? esc_url_raw( wp_unslash( $input['logo'] ) ) : $defaults['logo'],
		'about_text'     => isset( $input['about_text'] ) ? sanitize_textarea_field( wp_unslash( $input['about_text'] ) ) : $defaults['about_text'],
		'facebook_url'   => isset( $input['facebook_url'] ) ? sanitize_text_field( wp_unslash( $input['facebook_url'] ) ) : '',
		'twitter_url'    => isset( $input['twitter_url'] ) ? sanitize_text_field( wp_unslash( $input['twitter_url'] ) ) : '',
		'youtube_url'    => isset( $input['youtube_url'] ) ? sanitize_text_field( wp_unslash( $input['youtube_url'] ) ) : '',
		'col2_heading'   => isset( $input['col2_heading'] ) ? sanitize_text_field( wp_unslash( $input['col2_heading'] ) ) : $defaults['col2_heading'],
		'col3_heading'   => isset( $input['col3_heading'] ) ? sanitize_text_field( wp_unslash( $input['col3_heading'] ) ) : $defaults['col3_heading'],
		'col4_heading'   => isset( $input['col4_heading'] ) ? sanitize_text_field( wp_unslash( $input['col4_heading'] ) ) : $defaults['col4_heading'],
		'map_embed_url'  => isset( $input['map_embed_url'] ) ? esc_url_raw( wp_unslash( $input['map_embed_url'] ) ) : $defaults['map_embed_url'],
		'copyright_html' => isset( $input['copyright_html'] ) ? wp_kses_post( wp_unslash( $input['copyright_html'] ) ) : $defaults['copyright_html'],
		'location'       => isset( $input['location'] ) ? sanitize_text_field( wp_unslash( $input['location'] ) ) : $defaults['location'],
		'phone'          => isset( $input['phone'] ) ? sanitize_text_field( wp_unslash( $input['phone'] ) ) : $defaults['phone'],
		'email'          => isset( $input['email'] ) ? sanitize_email( wp_unslash( $input['email'] ) ) : $defaults['email'],
	);
}

/**
 * Default values for Inquiries (Contact Us) section.
 */
function biswathem_inquiries_defaults() {
	return array(
		'badge_text'       => 'Inquiries',
		'heading'          => 'Contact Us',
		'btn_text'         => 'Send',
		'cf7_shortcode'    => '',
		'location_heading' => 'Our Location',
		'location_text'    => 'Guwahati, Assam',
		'details_heading'  => 'Contact Details',
		'phone'            => '+91-9101251559',
		'email'            => 'biswa_associates@yahoo.co.in',
		'hours_note'       => 'We will get back to you within 24 hours, or Call us everyday, 09:00AM – 04:00PM',
	);
}

/**
 * Retrieve saved Inquiries options merged with defaults.
 */
function biswathem_get_inquiries_options() {
	$defaults = biswathem_inquiries_defaults();
	$saved    = get_option( 'biswathem_homepage_inquiries', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$opts = wp_parse_args( $saved, $defaults );
	foreach ( $defaults as $k => $def ) {
		if ( 'cf7_shortcode' === $k ) {
			continue;
		}
		if ( '' === trim( (string) $opts[ $k ] ) ) {
			$opts[ $k ] = $def;
		}
	}
	return $opts;
}

function biswathem_sanitize_inquiries( $input ) {
	$defaults = biswathem_inquiries_defaults();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}
	$clean = array();
	foreach ( array( 'badge_text', 'heading', 'btn_text', 'cf7_shortcode', 'location_heading', 'location_text', 'details_heading', 'phone' ) as $key ) {
		$clean[ $key ] = isset( $input[ $key ] ) ? sanitize_text_field( wp_unslash( $input[ $key ] ) ) : $defaults[ $key ];
	}
	$clean['email']      = isset( $input['email'] ) ? sanitize_email( wp_unslash( $input['email'] ) ) : $defaults['email'];
	$clean['hours_note'] = isset( $input['hours_note'] ) ? sanitize_textarea_field( wp_unslash( $input['hours_note'] ) ) : $defaults['hours_note'];
	return $clean;
}

/**
 * Default values for Case Studies (Our Recent Projects) section.
 */
function biswathem_case_studies_defaults() {
	return array(
		'badge_text' => 'Case Studies',
		'heading'    => 'Our Recent Projects',
		'btn_text'   => 'View All Projects',
		'btn_url'    => '/all-recent-projects/',
		'count'      => 3,
		'sort'       => 'date_desc',
	);
}

/**
 * Retrieve saved Case Studies options merged with defaults.
 */
function biswathem_get_case_studies_options() {
	$defaults = biswathem_case_studies_defaults();
	$saved    = get_option( 'biswathem_homepage_case_studies', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$opts = wp_parse_args( $saved, $defaults );
	foreach ( array( 'badge_text', 'heading', 'btn_text', 'btn_url' ) as $k ) {
		if ( '' === trim( (string) $opts[ $k ] ) ) {
			$opts[ $k ] = $defaults[ $k ];
		}
	}
	$opts['count'] = max( 1, min( 12, (int) $opts['count'] ) );
	return $opts;
}

function biswathem_sanitize_case_studies( $input ) {
	$defaults = biswathem_case_studies_defaults();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}
	$allowed_sort = array( 'date_desc', 'date_asc', 'title_asc', 'rand' );
	$sort         = isset( $input['sort'] ) && in_array( $input['sort'], $allowed_sort, true ) ? $input['sort'] : 'date_desc';
	return array(
		'badge_text' => isset( $input['badge_text'] ) ? sanitize_text_field( wp_unslash( $input['badge_text'] ) ) : $defaults['badge_text'],
		'heading'    => isset( $input['heading'] ) ? sanitize_text_field( wp_unslash( $input['heading'] ) ) : $defaults['heading'],
		'btn_text'   => isset( $input['btn_text'] ) ? sanitize_text_field( wp_unslash( $input['btn_text'] ) ) : $defaults['btn_text'],
		'btn_url'    => isset( $input['btn_url'] ) ? sanitize_text_field( wp_unslash( $input['btn_url'] ) ) : $defaults['btn_url'],
		'count'      => isset( $input['count'] ) ? max( 1, min( 12, (int) $input['count'] ) ) : 3,
		'sort'       => $sort,
	);
}

/**
 * Default values for Why Choose Us section.
 */
function biswathem_why_choose_defaults() {
	$icon = biswathem_upload_url( '2025/04/green-innovation-1.png' );
	return array(
		'badge_text'  => 'Why Choose Us',
		'heading'     => 'Why you choose our services',
		'description' => 'With decades of experience supplying mission-critical firefighting, forensic, security, and disaster management equipment across Northeast India, we deliver certified reliability and dedicated support.',
		'image'       => biswathem_upload_url( '2025/04/why-choose-us.jpg' ),
		'btn_text'    => 'Contact Us',
		'btn_url'     => '/contact-us/',
		'features'    => array(
			array( 'title' => 'Wide range of solutions', 'icon' => $icon ),
			array( 'title' => 'Trusted by government & private sectors', 'icon' => $icon ),
			array( 'title' => 'Focus on innovation & quality', 'icon' => $icon ),
			array( 'title' => 'Strong presence in the Northeastern region', 'icon' => $icon ),
		),
	);
}

/**
 * Retrieve saved Why Choose Us options merged with defaults.
 */
function biswathem_get_why_choose_options() {
	$defaults = biswathem_why_choose_defaults();
	$saved    = get_option( 'biswathem_homepage_why', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$opts = wp_parse_args( $saved, $defaults );
	foreach ( array( 'badge_text', 'heading', 'description', 'image', 'btn_text', 'btn_url' ) as $k ) {
		if ( '' === trim( (string) $opts[ $k ] ) ) {
			$opts[ $k ] = $defaults[ $k ];
		}
	}
	if ( ! is_array( $opts['features'] ) ) {
		$opts['features'] = $defaults['features'];
	}
	return $opts;
}

function biswathem_sanitize_why_choose( $input ) {
	$defaults = biswathem_why_choose_defaults();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}
	$clean = array(
		'badge_text'  => isset( $input['badge_text'] ) ? sanitize_text_field( wp_unslash( $input['badge_text'] ) ) : $defaults['badge_text'],
		'heading'     => isset( $input['heading'] ) ? sanitize_text_field( wp_unslash( $input['heading'] ) ) : $defaults['heading'],
		'description' => isset( $input['description'] ) ? sanitize_textarea_field( wp_unslash( $input['description'] ) ) : $defaults['description'],
		'image'       => isset( $input['image'] ) ? esc_url_raw( wp_unslash( $input['image'] ) ) : $defaults['image'],
		'btn_text'    => isset( $input['btn_text'] ) ? sanitize_text_field( wp_unslash( $input['btn_text'] ) ) : $defaults['btn_text'],
		'btn_url'     => isset( $input['btn_url'] ) ? sanitize_text_field( wp_unslash( $input['btn_url'] ) ) : $defaults['btn_url'],
		'features'    => array(),
	);
	if ( ! empty( $input['features'] ) && is_array( $input['features'] ) ) {
		foreach ( $input['features'] as $row ) {
			$title = isset( $row['title'] ) ? sanitize_text_field( wp_unslash( $row['title'] ) ) : '';
			$icon  = isset( $row['icon'] ) ? esc_url_raw( wp_unslash( $row['icon'] ) ) : '';
			if ( '' !== $title ) {
				$clean['features'][] = array(
					'title' => $title,
					'icon'  => $icon ?: biswathem_upload_url( '2025/04/green-innovation-1.png' ),
				);
			}
		}
	}
	return $clean;
}

/**
 * Default values for Industries We Serve section.
 */
function biswathem_industries_defaults() {
	return array(
		'badge_text' => 'Industries',
		'heading'    => 'Industries We Serve',
		'bg_image'   => biswathem_upload_url( '2025/04/hero-slider-1.jpg' ),
		'items'      => array(
			array(
				'title'    => 'Central & State Government Departments',
				'image'    => biswathem_upload_url( '2025/04/1-1.jpg' ),
				'url'      => '',
				'featured' => '1',
			),
			array(
				'title'    => 'Police & Fire Services',
				'image'    => biswathem_upload_url( '2025/04/2-1.jpg' ),
				'url'      => '',
				'featured' => '0',
			),
			array(
				'title'    => 'Disaster Management Departments',
				'image'    => biswathem_upload_url( '2025/04/3-1.jpg' ),
				'url'      => '',
				'featured' => '0',
			),
			array(
				'title'    => 'Public & Private Sector Organizations',
				'image'    => biswathem_upload_url( '2025/04/4-1.jpg' ),
				'url'      => '',
				'featured' => '0',
			),
		),
	);
}

/**
 * Retrieve saved Industries options merged with defaults.
 */
function biswathem_get_industries_options() {
	$defaults = biswathem_industries_defaults();
	$saved    = get_option( 'biswathem_homepage_industries', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$opts = wp_parse_args( $saved, $defaults );
	foreach ( array( 'badge_text', 'heading', 'bg_image' ) as $k ) {
		if ( '' === trim( (string) $opts[ $k ] ) ) {
			$opts[ $k ] = $defaults[ $k ];
		}
	}
	if ( ! is_array( $opts['items'] ) ) {
		$opts['items'] = $defaults['items'];
	}
	return $opts;
}

function biswathem_sanitize_industries( $input ) {
	$defaults = biswathem_industries_defaults();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}
	$clean = array(
		'badge_text' => isset( $input['badge_text'] ) ? sanitize_text_field( wp_unslash( $input['badge_text'] ) ) : $defaults['badge_text'],
		'heading'    => isset( $input['heading'] ) ? sanitize_text_field( wp_unslash( $input['heading'] ) ) : $defaults['heading'],
		'bg_image'   => isset( $input['bg_image'] ) ? esc_url_raw( wp_unslash( $input['bg_image'] ) ) : $defaults['bg_image'],
		'items'      => array(),
	);
	if ( ! empty( $input['items'] ) && is_array( $input['items'] ) ) {
		foreach ( $input['items'] as $row ) {
			$title = isset( $row['title'] ) ? sanitize_text_field( wp_unslash( $row['title'] ) ) : '';
			$image = isset( $row['image'] ) ? esc_url_raw( wp_unslash( $row['image'] ) ) : '';
			$url   = isset( $row['url'] ) ? sanitize_text_field( wp_unslash( $row['url'] ) ) : '';
			$feat  = ! empty( $row['featured'] ) ? '1' : '0';
			if ( '' !== $title || '' !== $image ) {
				$clean['items'][] = array(
					'title'    => $title,
					'image'    => $image,
					'url'      => $url,
					'featured' => $feat,
				);
			}
		}
	}
	return $clean;
}

/**
 * Default values for Products & Services section.
 */
function biswathem_products_section_defaults() {
	return array(
		'badge_text' => 'What We Do',
		'heading'    => 'Products and Services',
		'btn_text'   => 'View All Products',
		'btn_url'    => '/all-products/',
		'count'      => 9,
		'sort'       => 'date_desc',
	);
}

/**
 * Retrieve saved Products & Services options merged with defaults.
 */
function biswathem_get_products_section_options() {
	$defaults = biswathem_products_section_defaults();
	$saved    = get_option( 'biswathem_homepage_products', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$opts = wp_parse_args( $saved, $defaults );
	foreach ( array( 'badge_text', 'heading', 'btn_text', 'btn_url' ) as $k ) {
		if ( '' === trim( (string) $opts[ $k ] ) ) {
			$opts[ $k ] = $defaults[ $k ];
		}
	}
	$opts['count'] = max( 3, min( 24, (int) $opts['count'] ) );
	return $opts;
}

function biswathem_sanitize_products_section( $input ) {
	$defaults = biswathem_products_section_defaults();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}
	$allowed_sort = array( 'date_desc', 'date_asc', 'title_asc', 'rand' );
	$sort         = isset( $input['sort'] ) && in_array( $input['sort'], $allowed_sort, true ) ? $input['sort'] : 'date_desc';
	return array(
		'badge_text' => isset( $input['badge_text'] ) ? sanitize_text_field( wp_unslash( $input['badge_text'] ) ) : $defaults['badge_text'],
		'heading'    => isset( $input['heading'] ) ? sanitize_text_field( wp_unslash( $input['heading'] ) ) : $defaults['heading'],
		'btn_text'   => isset( $input['btn_text'] ) ? sanitize_text_field( wp_unslash( $input['btn_text'] ) ) : $defaults['btn_text'],
		'btn_url'    => isset( $input['btn_url'] ) ? sanitize_text_field( wp_unslash( $input['btn_url'] ) ) : $defaults['btn_url'],
		'count'      => isset( $input['count'] ) ? max( 3, min( 24, (int) $input['count'] ) ) : 9,
		'sort'       => $sort,
	);
}

/**
 * Default values for Distributors & Partners section.
 */
function biswathem_distributors_defaults() {
	return array(
		'dist_heading'     => 'Authorised Distributors of',
		'dist_logos'       => array(
			array( 'url' => biswathem_upload_url( '2025/04/godrej-logo.jpg' ), 'alt' => 'Godrej' ),
			array( 'url' => biswathem_upload_url( '2025/04/ICcezHlt_400x400.jpg' ), 'alt' => 'Authorized Partner' ),
			array( 'url' => biswathem_upload_url( '2025/04/ceasefire-logo.jpg' ), 'alt' => 'Ceasefire' ),
			array( 'url' => biswathem_upload_url( '2025/04/firefly-logo.jpg' ), 'alt' => 'Firefly' ),
		),
		'partners_heading' => 'Partners of',
		'partners_logos'   => array(
			array( 'url' => biswathem_upload_url( '2025/04/mahindra-powerol-logo.jpg' ), 'alt' => 'Mahindra Powerol' ),
			array( 'url' => biswathem_upload_url( '2025/04/mahindra-and-mahindra-logo.jpg' ), 'alt' => 'Mahindra and Mahindra' ),
		),
	);
}

/**
 * Retrieve saved Distributors & Partners options merged with defaults.
 */
function biswathem_get_distributors_options() {
	$defaults = biswathem_distributors_defaults();
	$saved    = get_option( 'biswathem_homepage_distributors', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$opts = wp_parse_args( $saved, $defaults );
	if ( '' === trim( (string) $opts['dist_heading'] ) ) {
		$opts['dist_heading'] = $defaults['dist_heading'];
	}
	if ( '' === trim( (string) $opts['partners_heading'] ) ) {
		$opts['partners_heading'] = $defaults['partners_heading'];
	}
	if ( ! is_array( $opts['dist_logos'] ) ) {
		$opts['dist_logos'] = $defaults['dist_logos'];
	}
	if ( ! is_array( $opts['partners_logos'] ) ) {
		$opts['partners_logos'] = $defaults['partners_logos'];
	}
	return $opts;
}

function biswathem_sanitize_distributors( $input ) {
	$defaults = biswathem_distributors_defaults();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}
	$clean = array(
		'dist_heading'     => isset( $input['dist_heading'] ) ? sanitize_text_field( wp_unslash( $input['dist_heading'] ) ) : $defaults['dist_heading'],
		'partners_heading' => isset( $input['partners_heading'] ) ? sanitize_text_field( wp_unslash( $input['partners_heading'] ) ) : $defaults['partners_heading'],
		'dist_logos'       => array(),
		'partners_logos'   => array(),
	);
	foreach ( array( 'dist_logos', 'partners_logos' ) as $list_key ) {
		if ( ! empty( $input[ $list_key ] ) && is_array( $input[ $list_key ] ) ) {
			foreach ( $input[ $list_key ] as $row ) {
				$url = isset( $row['url'] ) ? esc_url_raw( wp_unslash( $row['url'] ) ) : '';
				$alt = isset( $row['alt'] ) ? sanitize_text_field( wp_unslash( $row['alt'] ) ) : '';
				if ( '' !== $url ) {
					$clean[ $list_key ][] = array( 'url' => $url, 'alt' => $alt );
				}
			}
		}
	}
	return $clean;
}

function biswathem_sanitize_homepage_hero( $input ) {
	$defaults = biswathem_homepage_hero_defaults();
	if ( ! is_array( $input ) ) {
		return $defaults;
	}
	$clean = array();
	$text_keys = array( 'badge_text', 'heading', 'check_1', 'check_2', 'check_3', 'check_4', 'btn_text', 'btn_url' );
	foreach ( $text_keys as $key ) {
		$clean[ $key ] = isset( $input[ $key ] ) ? sanitize_text_field( wp_unslash( $input[ $key ] ) ) : $defaults[ $key ];
	}
	$clean['description'] = isset( $input['description'] ) ? sanitize_textarea_field( wp_unslash( $input['description'] ) ) : $defaults['description'];
	$clean['image_url']   = isset( $input['image_url'] ) ? esc_url_raw( wp_unslash( $input['image_url'] ) ) : $defaults['image_url'];
	return $clean;
}

/**
 * Enqueue WP Media scripts on Website Option -> Homepage screen.
 */
function biswathem_admin_media_scripts( $hook ) {
	if ( false === strpos( $hook, 'biswathem-homepage' ) && false === strpos( $hook, 'biswathem-footer' ) && false === strpos( $hook, 'biswathem-contact-page' ) && false === strpos( $hook, 'biswathem-enquiry-page' ) && false === strpos( $hook, 'biswathem-projects-page' ) && false === strpos( $hook, 'biswathem-login-page' ) ) {
		return;
	}
	wp_enqueue_media();
}
add_action( 'admin_enqueue_scripts', 'biswathem_admin_media_scripts' );

/**
 * Render Website Option -> Homepage admin page.
 */
function biswathem_render_homepage_options_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$opts      = biswathem_get_homepage_hero_options();
	$dist_opts = biswathem_get_distributors_options();
	$prod_opts = biswathem_get_products_section_options();
	$ind_opts  = biswathem_get_industries_options();
	$why_opts  = biswathem_get_why_choose_options();
	$cs_opts   = biswathem_get_case_studies_options();
	$inq_opts  = biswathem_get_inquiries_options();
	$tabs      = array(
		'hero'         => __( 'Homepage Hero Section', 'biswathem' ),
		'distributors' => __( 'Distributors', 'biswathem' ),
		'products'     => __( 'Products & Services', 'biswathem' ),
		'industries'   => __( 'Industries', 'biswathem' ),
		'why_choose'   => __( 'Why Choose Us', 'biswathem' ),
		'case_studies' => __( 'Case Studies', 'biswathem' ),
		'inquiries'    => __( 'Inquiries', 'biswathem' ),
	);
	$active_tab = isset( $_GET['tab'] ) && isset( $tabs[ sanitize_key( $_GET['tab'] ) ] ) ? sanitize_key( $_GET['tab'] ) : 'hero';
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Website Option — Homepage', 'biswathem' ); ?></h1>
		<?php settings_errors(); ?>

		<nav class="nav-tab-wrapper wp-clearfix" style="margin-top:14px;max-width:968px;" aria-label="<?php esc_attr_e( 'Homepage Sections', 'biswathem' ); ?>">
			<?php foreach ( $tabs as $slug => $label ) : ?>
				<a href="#tab-<?php echo esc_attr( $slug ); ?>" data-bt-tab="<?php echo esc_attr( $slug ); ?>" class="nav-tab <?php echo $active_tab === $slug ? 'nav-tab-active' : ''; ?>">
					<?php echo esc_html( $label ); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<form method="post" action="options.php">
			<?php settings_fields( 'biswathem_homepage_group' ); ?>

			<div class="bt-tab-panel" data-bt-panel="hero" style="display:<?php echo 'hero' === $active_tab ? 'block' : 'none'; ?>;background:#fff;border:1px solid #ccd0d4;border-top:none;border-radius:0 0 6px 6px;padding:20px 24px;max-width:920px;">
				<h2 style="margin-top:0;padding-bottom:10px;border-bottom:1px solid #eee;">
					<?php esc_html_e( 'Homepage Hero Section (About Us)', 'biswathem' ); ?>
				</h2>
				<p class="description" style="margin-bottom:14px;">
					<?php esc_html_e( 'Note: Section badge icon and checklist icons remain static. All text, button, and image fields below are dynamic.', 'biswathem' ); ?>
				</p>

				<table class="form-table">
					<tr>
						<th><label for="bt_hero_badge"><?php esc_html_e( 'Badge Text', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_hero_badge" name="biswathem_homepage_hero[badge_text]" value="<?php echo esc_attr( $opts['badge_text'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_hero_heading"><?php esc_html_e( 'Main Heading', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_hero_heading" name="biswathem_homepage_hero[heading]" value="<?php echo esc_attr( $opts['heading'] ); ?>" class="large-text"></td>
					</tr>
					<tr>
						<th><label for="bt_hero_desc"><?php esc_html_e( 'Description', 'biswathem' ); ?></label></th>
						<td><textarea id="bt_hero_desc" name="biswathem_homepage_hero[description]" rows="5" class="large-text"><?php echo esc_textarea( $opts['description'] ); ?></textarea></td>
					</tr>
					<tr>
						<th><label for="bt_hero_c1"><?php esc_html_e( 'Checklist Item 1', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_hero_c1" name="biswathem_homepage_hero[check_1]" value="<?php echo esc_attr( $opts['check_1'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_hero_c2"><?php esc_html_e( 'Checklist Item 2', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_hero_c2" name="biswathem_homepage_hero[check_2]" value="<?php echo esc_attr( $opts['check_2'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_hero_c3"><?php esc_html_e( 'Checklist Item 3', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_hero_c3" name="biswathem_homepage_hero[check_3]" value="<?php echo esc_attr( $opts['check_3'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_hero_c4"><?php esc_html_e( 'Checklist Item 4', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_hero_c4" name="biswathem_homepage_hero[check_4]" value="<?php echo esc_attr( $opts['check_4'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_hero_btn_text"><?php esc_html_e( 'Button Text', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_hero_btn_text" name="biswathem_homepage_hero[btn_text]" value="<?php echo esc_attr( $opts['btn_text'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_hero_btn_url"><?php esc_html_e( 'Button URL', 'biswathem' ); ?></label></th>
						<td>
							<input type="text" id="bt_hero_btn_url" name="biswathem_homepage_hero[btn_url]" value="<?php echo esc_attr( $opts['btn_url'] ); ?>" class="regular-text">
							<p class="description"><?php esc_html_e( 'Relative path (e.g. /contact-us/) or full URL.', 'biswathem' ); ?></p>
						</td>
					</tr>
					<tr>
						<th><label for="bt_hero_image_url"><?php esc_html_e( 'Section Image', 'biswathem' ); ?></label></th>
						<td>
							<div style="margin-bottom:10px;">
								<img id="bt_hero_image_preview" src="<?php echo esc_url( $opts['image_url'] ); ?>" style="max-width:220px;height:auto;border-radius:4px;border:1px solid #ddd;display:<?php echo $opts['image_url'] ? 'block' : 'none'; ?>;" alt="">
							</div>
							<input type="text" id="bt_hero_image_url" name="biswathem_homepage_hero[image_url]" value="<?php echo esc_attr( $opts['image_url'] ); ?>" class="large-text" style="margin-bottom:8px;">
							<button type="button" class="button" id="bt_hero_upload_btn"><?php esc_html_e( 'Select / Upload Image', 'biswathem' ); ?></button>
							<button type="button" class="button" id="bt_hero_reset_img_btn"><?php esc_html_e( 'Reset Default', 'biswathem' ); ?></button>
						</td>
					</tr>
				</table>
			</div>

			<!-- Tab 2: Distributors & Partners -->
			<div class="bt-tab-panel" data-bt-panel="distributors" style="display:<?php echo 'distributors' === $active_tab ? 'block' : 'none'; ?>;background:#fff;border:1px solid #ccd0d4;border-top:none;border-radius:0 0 6px 6px;padding:20px 24px;max-width:920px;">
				<h2 style="margin-top:0;padding-bottom:10px;border-bottom:1px solid #eee;">
					<?php esc_html_e( 'Authorised Distributors & Partners', 'biswathem' ); ?>
				</h2>

				<table class="form-table">
					<tr>
						<th><label for="bt_dist_heading"><?php esc_html_e( 'Distributors Heading', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_dist_heading" name="biswathem_homepage_distributors[dist_heading]" value="<?php echo esc_attr( $dist_opts['dist_heading'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><?php esc_html_e( 'Distributor Logos', 'biswathem' ); ?></th>
						<td>
							<div id="bt_dist_logos_list" class="bt-logo-repeater" data-field="dist_logos">
								<?php foreach ( $dist_opts['dist_logos'] as $idx => $logo ) : ?>
									<div class="bt-repeater-row" style="display:flex;align-items:center;gap:10px;margin-bottom:10px;padding:8px;background:#f8f9fa;border:1px solid #e2e4e7;border-radius:4px;">
										<img src="<?php echo esc_url( $logo['url'] ); ?>" style="width:60px;height:42px;object-fit:contain;background:#fff;border:1px solid #ddd;border-radius:3px;" alt="">
										<input type="text" name="biswathem_homepage_distributors[dist_logos][<?php echo (int) $idx; ?>][url]" value="<?php echo esc_attr( $logo['url'] ); ?>" class="regular-text bt-rep-url" placeholder="Image URL">
										<input type="text" name="biswathem_homepage_distributors[dist_logos][<?php echo (int) $idx; ?>][alt]" value="<?php echo esc_attr( $logo['alt'] ); ?>" class="small-text" style="width:150px;" placeholder="Brand Name">
										<button type="button" class="button bt-rep-upload"><?php esc_html_e( 'Upload', 'biswathem' ); ?></button>
										<button type="button" class="button bt-rep-remove" style="color:#b32d2e;">&times;</button>
									</div>
								<?php endforeach; ?>
							</div>
							<button type="button" class="button bt-rep-add" data-target="bt_dist_logos_list" data-field="dist_logos">+ <?php esc_html_e( 'Add Distributor Logo', 'biswathem' ); ?></button>
						</td>
					</tr>
					<tr>
						<th><label for="bt_partners_heading"><?php esc_html_e( 'Partners Heading', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_partners_heading" name="biswathem_homepage_distributors[partners_heading]" value="<?php echo esc_attr( $dist_opts['partners_heading'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><?php esc_html_e( 'Partner Logos', 'biswathem' ); ?></th>
						<td>
							<div id="bt_partners_logos_list" class="bt-logo-repeater" data-field="partners_logos">
								<?php foreach ( $dist_opts['partners_logos'] as $idx => $logo ) : ?>
									<div class="bt-repeater-row" style="display:flex;align-items:center;gap:10px;margin-bottom:10px;padding:8px;background:#f8f9fa;border:1px solid #e2e4e7;border-radius:4px;">
										<img src="<?php echo esc_url( $logo['url'] ); ?>" style="width:60px;height:42px;object-fit:contain;background:#fff;border:1px solid #ddd;border-radius:3px;" alt="">
										<input type="text" name="biswathem_homepage_distributors[partners_logos][<?php echo (int) $idx; ?>][url]" value="<?php echo esc_attr( $logo['url'] ); ?>" class="regular-text bt-rep-url" placeholder="Image URL">
										<input type="text" name="biswathem_homepage_distributors[partners_logos][<?php echo (int) $idx; ?>][alt]" value="<?php echo esc_attr( $logo['alt'] ); ?>" class="small-text" style="width:150px;" placeholder="Brand Name">
										<button type="button" class="button bt-rep-upload"><?php esc_html_e( 'Upload', 'biswathem' ); ?></button>
										<button type="button" class="button bt-rep-remove" style="color:#b32d2e;">&times;</button>
									</div>
								<?php endforeach; ?>
							</div>
							<button type="button" class="button bt-rep-add" data-target="bt_partners_logos_list" data-field="partners_logos">+ <?php esc_html_e( 'Add Partner Logo', 'biswathem' ); ?></button>
						</td>
					</tr>
				</table>
			</div>

			<!-- Tab 3: Products & Services -->
			<div class="bt-tab-panel" data-bt-panel="products" style="display:<?php echo 'products' === $active_tab ? 'block' : 'none'; ?>;background:#fff;border:1px solid #ccd0d4;border-top:none;border-radius:0 0 6px 6px;padding:20px 24px;max-width:920px;">
				<h2 style="margin-top:0;padding-bottom:10px;border-bottom:1px solid #eee;">
					<?php esc_html_e( 'Products and Services Section', 'biswathem' ); ?>
				</h2>
				<p class="description" style="margin-bottom:14px;">
					<?php esc_html_e( 'Badge icon remains static. Customize the badge text, heading, button, product count, and sort order below.', 'biswathem' ); ?>
				</p>
				<table class="form-table">
					<tr>
						<th><label for="bt_prod_badge"><?php esc_html_e( 'Badge Text', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_prod_badge" name="biswathem_homepage_products[badge_text]" value="<?php echo esc_attr( $prod_opts['badge_text'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_prod_heading"><?php esc_html_e( 'Section Heading', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_prod_heading" name="biswathem_homepage_products[heading]" value="<?php echo esc_attr( $prod_opts['heading'] ); ?>" class="large-text"></td>
					</tr>
					<tr>
						<th><label for="bt_prod_btn_text"><?php esc_html_e( 'Button Text', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_prod_btn_text" name="biswathem_homepage_products[btn_text]" value="<?php echo esc_attr( $prod_opts['btn_text'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_prod_btn_url"><?php esc_html_e( 'Button URL', 'biswathem' ); ?></label></th>
						<td>
							<input type="text" id="bt_prod_btn_url" name="biswathem_homepage_products[btn_url]" value="<?php echo esc_attr( $prod_opts['btn_url'] ); ?>" class="regular-text">
							<p class="description"><?php esc_html_e( 'Relative path (e.g. /all-products/) or full URL.', 'biswathem' ); ?></p>
						</td>
					</tr>
					<tr>
						<th><label for="bt_prod_count"><?php esc_html_e( 'Products to Show', 'biswathem' ); ?></label></th>
						<td><input type="number" id="bt_prod_count" name="biswathem_homepage_products[count]" value="<?php echo (int) $prod_opts['count']; ?>" min="3" max="24" class="small-text"></td>
					</tr>
					<tr>
						<th><label for="bt_prod_sort"><?php esc_html_e( 'Sort Order', 'biswathem' ); ?></label></th>
						<td>
							<select id="bt_prod_sort" name="biswathem_homepage_products[sort]">
								<option value="date_desc" <?php selected( $prod_opts['sort'], 'date_desc' ); ?>><?php esc_html_e( 'Latest First', 'biswathem' ); ?></option>
								<option value="date_asc" <?php selected( $prod_opts['sort'], 'date_asc' ); ?>><?php esc_html_e( 'Oldest First', 'biswathem' ); ?></option>
								<option value="title_asc" <?php selected( $prod_opts['sort'], 'title_asc' ); ?>><?php esc_html_e( 'Title (A–Z)', 'biswathem' ); ?></option>
								<option value="rand" <?php selected( $prod_opts['sort'], 'rand' ); ?>><?php esc_html_e( 'Random', 'biswathem' ); ?></option>
							</select>
						</td>
					</tr>
				</table>
			</div>

			<!-- Tab 4: Industries -->
			<div class="bt-tab-panel" data-bt-panel="industries" style="display:<?php echo 'industries' === $active_tab ? 'block' : 'none'; ?>;background:#fff;border:1px solid #ccd0d4;border-top:none;border-radius:0 0 6px 6px;padding:20px 24px;max-width:920px;">
				<h2 style="margin-top:0;padding-bottom:10px;border-bottom:1px solid #eee;">
					<?php esc_html_e( 'Industries We Serve Section', 'biswathem' ); ?>
				</h2>
				<table class="form-table">
					<tr>
						<th><label for="bt_ind_badge"><?php esc_html_e( 'Badge Text', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_ind_badge" name="biswathem_homepage_industries[badge_text]" value="<?php echo esc_attr( $ind_opts['badge_text'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_ind_heading"><?php esc_html_e( 'Section Heading', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_ind_heading" name="biswathem_homepage_industries[heading]" value="<?php echo esc_attr( $ind_opts['heading'] ); ?>" class="large-text"></td>
					</tr>
					<tr>
						<th><label for="bt_ind_bg"><?php esc_html_e( 'Background Image', 'biswathem' ); ?></label></th>
						<td>
							<div style="margin-bottom:10px;">
								<img id="bt_ind_bg_preview" src="<?php echo esc_url( $ind_opts['bg_image'] ); ?>" style="max-width:220px;height:auto;border-radius:4px;border:1px solid #ddd;display:<?php echo $ind_opts['bg_image'] ? 'block' : 'none'; ?>;" alt="">
							</div>
							<input type="text" id="bt_ind_bg" name="biswathem_homepage_industries[bg_image]" value="<?php echo esc_attr( $ind_opts['bg_image'] ); ?>" class="large-text" style="margin-bottom:8px;">
							<button type="button" class="button" id="bt_ind_bg_upload_btn"><?php esc_html_e( 'Select / Upload Image', 'biswathem' ); ?></button>
							<button type="button" class="button" id="bt_ind_bg_reset_btn"><?php esc_html_e( 'Reset Default', 'biswathem' ); ?></button>
						</td>
					</tr>
					<tr>
						<th><?php esc_html_e( 'Industry Cards', 'biswathem' ); ?></th>
						<td>
							<div id="bt_industries_list">
								<?php foreach ( $ind_opts['items'] as $idx => $item ) : ?>
									<div class="bt-ind-row" style="display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin-bottom:10px;padding:10px;background:#f8f9fa;border:1px solid #e2e4e7;border-radius:4px;">
										<img src="<?php echo esc_url( $item['image'] ); ?>" style="width:52px;height:52px;object-fit:contain;background:#fff;border:1px solid #ddd;border-radius:4px;display:<?php echo $item['image'] ? 'block' : 'none'; ?>;" alt="">
										<input type="text" name="biswathem_homepage_industries[items][<?php echo (int) $idx; ?>][title]" value="<?php echo esc_attr( $item['title'] ); ?>" class="regular-text" placeholder="Industry Title">
										<input type="text" name="biswathem_homepage_industries[items][<?php echo (int) $idx; ?>][image]" value="<?php echo esc_attr( $item['image'] ); ?>" class="regular-text bt-ind-img-url" placeholder="Icon / Image URL">
										<input type="text" name="biswathem_homepage_industries[items][<?php echo (int) $idx; ?>][url]" value="<?php echo esc_attr( $item['url'] ); ?>" class="small-text" style="width:150px;" placeholder="Link URL (optional)">
										<label><input type="checkbox" name="biswathem_homepage_industries[items][<?php echo (int) $idx; ?>][featured]" value="1" <?php checked( $item['featured'], '1' ); ?>> <?php esc_html_e( 'Blue Active', 'biswathem' ); ?></label>
										<button type="button" class="button bt-ind-upload"><?php esc_html_e( 'Upload', 'biswathem' ); ?></button>
										<button type="button" class="button bt-ind-remove" style="color:#b32d2e;">&times;</button>
									</div>
								<?php endforeach; ?>
							</div>
							<button type="button" class="button" id="bt_ind_add_btn">+ <?php esc_html_e( 'Add Industry', 'biswathem' ); ?></button>
						</td>
					</tr>
				</table>
			</div>

			<!-- Tab 5: Why Choose Us -->
			<div class="bt-tab-panel" data-bt-panel="why_choose" style="display:<?php echo 'why_choose' === $active_tab ? 'block' : 'none'; ?>;background:#fff;border:1px solid #ccd0d4;border-top:none;border-radius:0 0 6px 6px;padding:20px 24px;max-width:920px;">
				<h2 style="margin-top:0;padding-bottom:10px;border-bottom:1px solid #eee;">
					<?php esc_html_e( 'Why Choose Us Section', 'biswathem' ); ?>
				</h2>
				<table class="form-table">
					<tr>
						<th><label for="bt_why_badge"><?php esc_html_e( 'Badge Text', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_why_badge" name="biswathem_homepage_why[badge_text]" value="<?php echo esc_attr( $why_opts['badge_text'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_why_heading"><?php esc_html_e( 'Section Heading', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_why_heading" name="biswathem_homepage_why[heading]" value="<?php echo esc_attr( $why_opts['heading'] ); ?>" class="large-text"></td>
					</tr>
					<tr>
						<th><label for="bt_why_desc"><?php esc_html_e( 'Description', 'biswathem' ); ?></label></th>
						<td><textarea id="bt_why_desc" name="biswathem_homepage_why[description]" rows="4" class="large-text"><?php echo esc_textarea( $why_opts['description'] ); ?></textarea></td>
					</tr>
					<tr>
						<th><label for="bt_why_img"><?php esc_html_e( 'Left Image', 'biswathem' ); ?></label></th>
						<td>
							<div style="margin-bottom:10px;">
								<img id="bt_why_img_preview" src="<?php echo esc_url( $why_opts['image'] ); ?>" style="max-width:220px;height:auto;border-radius:4px;border:1px solid #ddd;display:<?php echo $why_opts['image'] ? 'block' : 'none'; ?>;" alt="">
							</div>
							<input type="text" id="bt_why_img" name="biswathem_homepage_why[image]" value="<?php echo esc_attr( $why_opts['image'] ); ?>" class="large-text" style="margin-bottom:8px;">
							<button type="button" class="button" id="bt_why_img_upload_btn"><?php esc_html_e( 'Select / Upload Image', 'biswathem' ); ?></button>
							<button type="button" class="button" id="bt_why_img_reset_btn"><?php esc_html_e( 'Reset Default', 'biswathem' ); ?></button>
						</td>
					</tr>
					<tr>
						<th><?php esc_html_e( 'Feature Highlights', 'biswathem' ); ?></th>
						<td>
							<div id="bt_why_features_list">
								<?php foreach ( $why_opts['features'] as $idx => $feat ) : ?>
									<div class="bt-why-row" style="display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin-bottom:10px;padding:10px;background:#f8f9fa;border:1px solid #e2e4e7;border-radius:4px;">
										<img src="<?php echo esc_url( $feat['icon'] ); ?>" style="width:42px;height:42px;object-fit:contain;background:#fff;border:1px solid #ddd;border-radius:4px;" alt="">
										<input type="text" name="biswathem_homepage_why[features][<?php echo (int) $idx; ?>][title]" value="<?php echo esc_attr( $feat['title'] ); ?>" class="regular-text" placeholder="Feature Title">
										<input type="text" name="biswathem_homepage_why[features][<?php echo (int) $idx; ?>][icon]" value="<?php echo esc_attr( $feat['icon'] ); ?>" class="regular-text bt-why-icon-url" placeholder="Icon URL">
										<button type="button" class="button bt-why-icon-upload"><?php esc_html_e( 'Upload', 'biswathem' ); ?></button>
										<button type="button" class="button bt-why-row-remove" style="color:#b32d2e;">&times;</button>
									</div>
								<?php endforeach; ?>
							</div>
							<button type="button" class="button" id="bt_why_add_btn">+ <?php esc_html_e( 'Add Feature', 'biswathem' ); ?></button>
						</td>
					</tr>
					<tr>
						<th><label for="bt_why_btn_text"><?php esc_html_e( 'Button Text', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_why_btn_text" name="biswathem_homepage_why[btn_text]" value="<?php echo esc_attr( $why_opts['btn_text'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_why_btn_url"><?php esc_html_e( 'Button URL', 'biswathem' ); ?></label></th>
						<td>
							<input type="text" id="bt_why_btn_url" name="biswathem_homepage_why[btn_url]" value="<?php echo esc_attr( $why_opts['btn_url'] ); ?>" class="regular-text">
							<p class="description"><?php esc_html_e( 'Relative path (e.g. /contact-us/) or full URL.', 'biswathem' ); ?></p>
						</td>
					</tr>
				</table>
			</div>

			<!-- Tab 6: Case Studies -->
			<div class="bt-tab-panel" data-bt-panel="case_studies" style="display:<?php echo 'case_studies' === $active_tab ? 'block' : 'none'; ?>;background:#fff;border:1px solid #ccd0d4;border-top:none;border-radius:0 0 6px 6px;padding:20px 24px;max-width:920px;">
				<h2 style="margin-top:0;padding-bottom:10px;border-bottom:1px solid #eee;">
					<?php esc_html_e( 'Case Studies (Our Recent Projects)', 'biswathem' ); ?>
				</h2>
				<p class="description" style="margin-bottom:14px;">
					<?php esc_html_e( 'Projects are loaded from the Recent Projects custom post type. Customize the section heading, button, count, and order below.', 'biswathem' ); ?>
				</p>
				<table class="form-table">
					<tr>
						<th><label for="bt_cs_badge"><?php esc_html_e( 'Badge Text', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_cs_badge" name="biswathem_homepage_case_studies[badge_text]" value="<?php echo esc_attr( $cs_opts['badge_text'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_cs_heading"><?php esc_html_e( 'Section Heading', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_cs_heading" name="biswathem_homepage_case_studies[heading]" value="<?php echo esc_attr( $cs_opts['heading'] ); ?>" class="large-text"></td>
					</tr>
					<tr>
						<th><label for="bt_cs_btn_text"><?php esc_html_e( 'Button Text', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_cs_btn_text" name="biswathem_homepage_case_studies[btn_text]" value="<?php echo esc_attr( $cs_opts['btn_text'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_cs_btn_url"><?php esc_html_e( 'Button URL', 'biswathem' ); ?></label></th>
						<td>
							<input type="text" id="bt_cs_btn_url" name="biswathem_homepage_case_studies[btn_url]" value="<?php echo esc_attr( $cs_opts['btn_url'] ); ?>" class="regular-text">
							<p class="description"><?php esc_html_e( 'Relative path (e.g. /all-recent-projects/) or full URL.', 'biswathem' ); ?></p>
						</td>
					</tr>
					<tr>
						<th><label for="bt_cs_count"><?php esc_html_e( 'Projects to Show', 'biswathem' ); ?></label></th>
						<td><input type="number" id="bt_cs_count" name="biswathem_homepage_case_studies[count]" value="<?php echo (int) $cs_opts['count']; ?>" min="1" max="12" class="small-text"></td>
					</tr>
					<tr>
						<th><label for="bt_cs_sort"><?php esc_html_e( 'Sort Order', 'biswathem' ); ?></label></th>
						<td>
							<select id="bt_cs_sort" name="biswathem_homepage_case_studies[sort]">
								<option value="date_desc" <?php selected( $cs_opts['sort'], 'date_desc' ); ?>><?php esc_html_e( 'Latest First', 'biswathem' ); ?></option>
								<option value="date_asc" <?php selected( $cs_opts['sort'], 'date_asc' ); ?>><?php esc_html_e( 'Oldest First', 'biswathem' ); ?></option>
								<option value="title_asc" <?php selected( $cs_opts['sort'], 'title_asc' ); ?>><?php esc_html_e( 'Title (A–Z)', 'biswathem' ); ?></option>
								<option value="rand" <?php selected( $cs_opts['sort'], 'rand' ); ?>><?php esc_html_e( 'Random', 'biswathem' ); ?></option>
							</select>
						</td>
					</tr>
				</table>
			</div>

			<!-- Tab 7: Inquiries -->
			<div class="bt-tab-panel" data-bt-panel="inquiries" style="display:<?php echo 'inquiries' === $active_tab ? 'block' : 'none'; ?>;background:#fff;border:1px solid #ccd0d4;border-top:none;border-radius:0 0 6px 6px;padding:20px 24px;max-width:920px;">
				<h2 style="margin-top:0;padding-bottom:10px;border-bottom:1px solid #eee;">
					<?php esc_html_e( 'Inquiries & Contact Details Section', 'biswathem' ); ?>
				</h2>
				<table class="form-table">
					<tr>
						<th><label for="bt_inq_badge"><?php esc_html_e( 'Badge Text', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_inq_badge" name="biswathem_homepage_inquiries[badge_text]" value="<?php echo esc_attr( $inq_opts['badge_text'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_inq_heading"><?php esc_html_e( 'Section Heading', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_inq_heading" name="biswathem_homepage_inquiries[heading]" value="<?php echo esc_attr( $inq_opts['heading'] ); ?>" class="large-text"></td>
					</tr>
					<tr>
						<th><label for="bt_inq_btn"><?php esc_html_e( 'Submit Button Text', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_inq_btn" name="biswathem_homepage_inquiries[btn_text]" value="<?php echo esc_attr( $inq_opts['btn_text'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_inq_cf7"><?php esc_html_e( 'Contact Form 7 Shortcode (Optional)', 'biswathem' ); ?></label></th>
						<td>
							<input type="text" id="bt_inq_cf7" name="biswathem_homepage_inquiries[cf7_shortcode]" value="<?php echo esc_attr( $inq_opts['cf7_shortcode'] ); ?>" class="large-text" placeholder='[contact-form-7 id="123" title="Contact form 1"]'>
							<p class="description"><?php esc_html_e( 'Optional: Paste a Contact Form 7 shortcode to replace the built-in AJAX form, or leave blank to use the built-in form.', 'biswathem' ); ?></p>
						</td>
					</tr>
					<tr>
						<th><label for="bt_inq_loc_h"><?php esc_html_e( 'Location Heading', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_inq_loc_h" name="biswathem_homepage_inquiries[location_heading]" value="<?php echo esc_attr( $inq_opts['location_heading'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_inq_loc_t"><?php esc_html_e( 'Location Address', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_inq_loc_t" name="biswathem_homepage_inquiries[location_text]" value="<?php echo esc_attr( $inq_opts['location_text'] ); ?>" class="large-text"></td>
					</tr>
					<tr>
						<th><label for="bt_inq_det_h"><?php esc_html_e( 'Contact Details Heading', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_inq_det_h" name="biswathem_homepage_inquiries[details_heading]" value="<?php echo esc_attr( $inq_opts['details_heading'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_inq_phone"><?php esc_html_e( 'Phone Number', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_inq_phone" name="biswathem_homepage_inquiries[phone]" value="<?php echo esc_attr( $inq_opts['phone'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_inq_email"><?php esc_html_e( 'Email Address', 'biswathem' ); ?></label></th>
						<td><input type="email" id="bt_inq_email" name="biswathem_homepage_inquiries[email]" value="<?php echo esc_attr( $inq_opts['email'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_inq_hours"><?php esc_html_e( 'Response / Hours Note', 'biswathem' ); ?></label></th>
						<td><textarea id="bt_inq_hours" name="biswathem_homepage_inquiries[hours_note]" rows="3" class="large-text"><?php echo esc_textarea( $inq_opts['hours_note'] ); ?></textarea></td>
					</tr>
				</table>
			</div>

			<?php submit_button( __( 'Save Homepage Options', 'biswathem' ) ); ?>
		</form>
	</div>

	<script>
	jQuery(function($){
		// Tab switching
		$('[data-bt-tab]').on('click', function(e){
			e.preventDefault();
			var target = $(this).data('bt-tab');
			$('[data-bt-tab]').removeClass('nav-tab-active');
			$(this).addClass('nav-tab-active');
			$('[data-bt-panel]').hide();
			$('[data-bt-panel="' + target + '"]').show();
		});

		var frame;
		$('#bt_hero_upload_btn').on('click', function(e){
			e.preventDefault();
			if (frame) { frame.open(); return; }
			frame = wp.media({
				title: 'Select Homepage Hero Section Image',
				button: { text: 'Use this image' },
				multiple: false
			});
			frame.on('select', function(){
				var att = frame.state().get('selection').first().toJSON();
				$('#bt_hero_image_url').val(att.url);
				$('#bt_hero_image_preview').attr('src', att.url).show();
			});
			frame.open();
		});
		$('#bt_hero_reset_img_btn').on('click', function(){
			var def = '<?php echo esc_js( biswathem_upload_url( '2025/04/about-us.jpg' ) ); ?>';
			$('#bt_hero_image_url').val(def);
			$('#bt_hero_image_preview').attr('src', def).show();
		});

		// Logo repeater: Add, Remove, Upload
		$(document).on('click', '.bt-rep-add', function(){
			var list = $('#' + $(this).data('target'));
			var field = $(this).data('field');
			var idx = Date.now();
			var row = '<div class="bt-repeater-row" style="display:flex;align-items:center;gap:10px;margin-bottom:10px;padding:8px;background:#f8f9fa;border:1px solid #e2e4e7;border-radius:4px;">'
				+ '<img src="" style="width:60px;height:42px;object-fit:contain;background:#fff;border:1px solid #ddd;border-radius:3px;display:none;" alt="">'
				+ '<input type="text" name="biswathem_homepage_distributors[' + field + '][' + idx + '][url]" value="" class="regular-text bt-rep-url" placeholder="Image URL">'
				+ '<input type="text" name="biswathem_homepage_distributors[' + field + '][' + idx + '][alt]" value="" class="small-text" style="width:150px;" placeholder="Brand Name">'
				+ '<button type="button" class="button bt-rep-upload">Upload</button>'
				+ '<button type="button" class="button bt-rep-remove" style="color:#b32d2e;">&times;</button>'
				+ '</div>';
			list.append(row);
		});

		$(document).on('click', '.bt-rep-remove', function(){
			$(this).closest('.bt-repeater-row').remove();
		});

		$(document).on('click', '.bt-rep-upload', function(e){
			e.preventDefault();
			var row = $(this).closest('.bt-repeater-row');
			var repFrame = wp.media({
				title: 'Select Logo Image',
				button: { text: 'Use this logo' },
				multiple: false
			});
			repFrame.on('select', function(){
				var att = repFrame.state().get('selection').first().toJSON();
				row.find('.bt-rep-url').val(att.url);
				row.find('img').attr('src', att.url).show();
			});
			repFrame.open();
		});

		// Industries background upload & reset
		$('#bt_ind_bg_upload_btn').on('click', function(e){
			e.preventDefault();
			var f = wp.media({ title: 'Select Industries Background', button: { text: 'Use image' }, multiple: false });
			f.on('select', function(){
				var att = f.state().get('selection').first().toJSON();
				$('#bt_ind_bg').val(att.url);
				$('#bt_ind_bg_preview').attr('src', att.url).show();
			});
			f.open();
		});
		$('#bt_ind_bg_reset_btn').on('click', function(){
			var def = '<?php echo esc_js( biswathem_upload_url( '2025/04/hero-slider-1.jpg' ) ); ?>';
			$('#bt_ind_bg').val(def);
			$('#bt_ind_bg_preview').attr('src', def).show();
		});

		// Industries repeater
		$('#bt_ind_add_btn').on('click', function(){
			var idx = Date.now();
			var row = '<div class="bt-ind-row" style="display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin-bottom:10px;padding:10px;background:#f8f9fa;border:1px solid #e2e4e7;border-radius:4px;">'
				+ '<img src="" style="width:52px;height:52px;object-fit:contain;background:#fff;border:1px solid #ddd;border-radius:4px;display:none;" alt="">'
				+ '<input type="text" name="biswathem_homepage_industries[items][' + idx + '][title]" value="" class="regular-text" placeholder="Industry Title">'
				+ '<input type="text" name="biswathem_homepage_industries[items][' + idx + '][image]" value="" class="regular-text bt-ind-img-url" placeholder="Icon / Image URL">'
				+ '<input type="text" name="biswathem_homepage_industries[items][' + idx + '][url]" value="" class="small-text" style="width:150px;" placeholder="Link URL (optional)">'
				+ '<label><input type="checkbox" name="biswathem_homepage_industries[items][' + idx + '][featured]" value="1"> Blue Active</label>'
				+ '<button type="button" class="button bt-ind-upload">Upload</button>'
				+ '<button type="button" class="button bt-ind-remove" style="color:#b32d2e;">&times;</button>'
				+ '</div>';
			$('#bt_industries_list').append(row);
		});
		$(document).on('click', '.bt-ind-remove', function(){
			$(this).closest('.bt-ind-row').remove();
		});
		$(document).on('click', '.bt-ind-upload', function(e){
			e.preventDefault();
			var row = $(this).closest('.bt-ind-row');
			var f = wp.media({ title: 'Select Industry Icon/Image', button: { text: 'Use image' }, multiple: false });
			f.on('select', function(){
				var att = f.state().get('selection').first().toJSON();
				row.find('.bt-ind-img-url').val(att.url);
				row.find('img').attr('src', att.url).show();
			});
			f.open();
		});

		// Why Choose Us image upload & reset
		$('#bt_why_img_upload_btn').on('click', function(e){
			e.preventDefault();
			var f = wp.media({ title: 'Select Why Choose Us Image', button: { text: 'Use image' }, multiple: false });
			f.on('select', function(){
				var att = f.state().get('selection').first().toJSON();
				$('#bt_why_img').val(att.url);
				$('#bt_why_img_preview').attr('src', att.url).show();
			});
			f.open();
		});
		$('#bt_why_img_reset_btn').on('click', function(){
			var def = '<?php echo esc_js( biswathem_upload_url( '2025/04/why-choose-us.jpg' ) ); ?>';
			$('#bt_why_img').val(def);
			$('#bt_why_img_preview').attr('src', def).show();
		});

		// Why Choose Us features repeater
		$('#bt_why_add_btn').on('click', function(){
			var idx = Date.now();
			var defIcon = '<?php echo esc_js( biswathem_upload_url( '2025/04/green-innovation-1.png' ) ); ?>';
			var row = '<div class="bt-why-row" style="display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin-bottom:10px;padding:10px;background:#f8f9fa;border:1px solid #e2e4e7;border-radius:4px;">'
				+ '<img src="' + defIcon + '" style="width:42px;height:42px;object-fit:contain;background:#fff;border:1px solid #ddd;border-radius:4px;" alt="">'
				+ '<input type="text" name="biswathem_homepage_why[features][' + idx + '][title]" value="" class="regular-text" placeholder="Feature Title">'
				+ '<input type="text" name="biswathem_homepage_why[features][' + idx + '][icon]" value="' + defIcon + '" class="regular-text bt-why-icon-url" placeholder="Icon URL">'
				+ '<button type="button" class="button bt-why-icon-upload">Upload</button>'
				+ '<button type="button" class="button bt-why-row-remove" style="color:#b32d2e;">&times;</button>'
				+ '</div>';
			$('#bt_why_features_list').append(row);
		});
		$(document).on('click', '.bt-why-row-remove', function(){
			$(this).closest('.bt-why-row').remove();
		});
		$(document).on('click', '.bt-why-icon-upload', function(e){
			e.preventDefault();
			var row = $(this).closest('.bt-why-row');
			var f = wp.media({ title: 'Select Feature Icon', button: { text: 'Use icon' }, multiple: false });
			f.on('select', function(){
				var att = f.state().get('selection').first().toJSON();
				row.find('.bt-why-icon-url').val(att.url);
				row.find('img').attr('src', att.url).show();
			});
			f.open();
		});
	});
	</script>
	<?php
}

/**
 * Render Website Option -> Footer admin page.
 */
function biswathem_render_footer_options_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$f = biswathem_get_footer_options();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Website Option — Footer', 'biswathem' ); ?></h1>
		<?php settings_errors(); ?>

		<form method="post" action="options.php">
			<?php settings_fields( 'biswathem_footer_group' ); ?>

			<div style="background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:20px 24px;margin-top:16px;max-width:920px;">
				<h2 style="margin-top:0;padding-bottom:10px;border-bottom:1px solid #eee;">
					<?php esc_html_e( 'Footer Content, Media & Contact Settings', 'biswathem' ); ?>
				</h2>
				<p class="description" style="margin-bottom:14px;">
					<?php esc_html_e( 'Footer menus (Categories & Important Links) are managed under Appearance -> Menus.', 'biswathem' ); ?>
				</p>

				<table class="form-table">
					<tr>
						<th><label for="bt_ft_logo"><?php esc_html_e( 'Footer Logo', 'biswathem' ); ?></label></th>
						<td>
							<div style="margin-bottom:8px;">
								<img id="bt_ft_logo_preview" src="<?php echo esc_url( $f['logo'] ); ?>" style="max-width:180px;height:auto;border:1px solid #ddd;border-radius:4px;" alt="">
							</div>
							<input type="text" id="bt_ft_logo" name="biswathem_footer_options[logo]" value="<?php echo esc_attr( $f['logo'] ); ?>" class="large-text" style="margin-bottom:6px;">
							<button type="button" class="button bt-ft-upload" data-target="bt_ft_logo" data-preview="bt_ft_logo_preview"><?php esc_html_e( 'Select / Upload Logo', 'biswathem' ); ?></button>
						</td>
					</tr>
					<tr>
						<th><label for="bt_ft_bg"><?php esc_html_e( 'Background Image', 'biswathem' ); ?></label></th>
						<td>
							<div style="margin-bottom:8px;">
								<img id="bt_ft_bg_preview" src="<?php echo esc_url( $f['bg_image'] ); ?>" style="max-width:220px;height:auto;border:1px solid #ddd;border-radius:4px;" alt="">
							</div>
							<input type="text" id="bt_ft_bg" name="biswathem_footer_options[bg_image]" value="<?php echo esc_attr( $f['bg_image'] ); ?>" class="large-text" style="margin-bottom:6px;">
							<button type="button" class="button bt-ft-upload" data-target="bt_ft_bg" data-preview="bt_ft_bg_preview"><?php esc_html_e( 'Select / Upload Image', 'biswathem' ); ?></button>
						</td>
					</tr>
					<tr>
						<th><label for="bt_ft_about"><?php esc_html_e( 'About Text', 'biswathem' ); ?></label></th>
						<td><textarea id="bt_ft_about" name="biswathem_footer_options[about_text]" rows="3" class="large-text"><?php echo esc_textarea( $f['about_text'] ); ?></textarea></td>
					</tr>
					<tr>
						<th><label for="bt_ft_fb"><?php esc_html_e( 'Facebook URL', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_ft_fb" name="biswathem_footer_options[facebook_url]" value="<?php echo esc_attr( $f['facebook_url'] ); ?>" class="regular-text" placeholder="Leave blank to hide"></td>
					</tr>
					<tr>
						<th><label for="bt_ft_tw"><?php esc_html_e( 'Twitter / X URL', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_ft_tw" name="biswathem_footer_options[twitter_url]" value="<?php echo esc_attr( $f['twitter_url'] ); ?>" class="regular-text" placeholder="Leave blank to hide"></td>
					</tr>
					<tr>
						<th><label for="bt_ft_yt"><?php esc_html_e( 'YouTube URL', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_ft_yt" name="biswathem_footer_options[youtube_url]" value="<?php echo esc_attr( $f['youtube_url'] ); ?>" class="regular-text" placeholder="Leave blank to hide"></td>
					</tr>
					<tr>
						<th><label for="bt_ft_c2"><?php esc_html_e( 'Column 2 Heading', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_ft_c2" name="biswathem_footer_options[col2_heading]" value="<?php echo esc_attr( $f['col2_heading'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_ft_c3"><?php esc_html_e( 'Column 3 Heading', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_ft_c3" name="biswathem_footer_options[col3_heading]" value="<?php echo esc_attr( $f['col3_heading'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_ft_c4"><?php esc_html_e( 'Column 4 Heading', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_ft_c4" name="biswathem_footer_options[col4_heading]" value="<?php echo esc_attr( $f['col4_heading'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_ft_map"><?php esc_html_e( 'Google Map Embed URL', 'biswathem' ); ?></label></th>
						<td><input type="url" id="bt_ft_map" name="biswathem_footer_options[map_embed_url]" value="<?php echo esc_attr( $f['map_embed_url'] ); ?>" class="large-text"></td>
					</tr>
					<tr>
						<th><label for="bt_ft_copy"><?php esc_html_e( 'Copyright Text (HTML allowed)', 'biswathem' ); ?></label></th>
						<td><textarea id="bt_ft_copy" name="biswathem_footer_options[copyright_html]" rows="2" class="large-text"><?php echo esc_textarea( $f['copyright_html'] ); ?></textarea></td>
					</tr>
					<tr>
						<th><label for="bt_ft_loc"><?php esc_html_e( 'Bottom Location', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_ft_loc" name="biswathem_footer_options[location]" value="<?php echo esc_attr( $f['location'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_ft_phone"><?php esc_html_e( 'Bottom Phone', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_ft_phone" name="biswathem_footer_options[phone]" value="<?php echo esc_attr( $f['phone'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_ft_email"><?php esc_html_e( 'Bottom Email', 'biswathem' ); ?></label></th>
						<td><input type="email" id="bt_ft_email" name="biswathem_footer_options[email]" value="<?php echo esc_attr( $f['email'] ); ?>" class="regular-text"></td>
					</tr>
				</table>
			</div>

			<?php submit_button( __( 'Save Footer Options', 'biswathem' ) ); ?>
		</form>
	</div>

	<script>
	jQuery(function($){
		$(document).on('click', '.bt-ft-upload', function(e){
			e.preventDefault();
			var target = $('#' + $(this).data('target'));
			var preview = $('#' + $(this).data('preview'));
			var f = wp.media({ title: 'Select Footer Image', button: { text: 'Use image' }, multiple: false });
			f.on('select', function(){
				var att = f.state().get('selection').first().toJSON();
				target.val(att.url);
				preview.attr('src', att.url).show();
			});
			f.open();
		});
	});
	</script>
	<?php
}

/**
 * Render Website Option -> Contact Page admin page (2 tabs: Hero Section, Get In Touch).
 */
function biswathem_render_contact_page_options() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$c = biswathem_get_contact_page_options();
	$tabs = array(
		'hero'         => __( 'Hero Section', 'biswathem' ),
		'get_in_touch' => __( 'Get In Touch', 'biswathem' ),
	);
	$active_tab = isset( $_GET['tab'] ) && isset( $tabs[ sanitize_key( $_GET['tab'] ) ] ) ? sanitize_key( $_GET['tab'] ) : 'hero';
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Website Option — Contact Page', 'biswathem' ); ?></h1>
		<?php settings_errors(); ?>

		<nav class="nav-tab-wrapper wp-clearfix" style="margin-top:14px;max-width:968px;" aria-label="<?php esc_attr_e( 'Contact Page Sections', 'biswathem' ); ?>">
			<?php foreach ( $tabs as $slug => $label ) : ?>
				<a href="#tab-<?php echo esc_attr( $slug ); ?>" data-bt-cp-tab="<?php echo esc_attr( $slug ); ?>" class="nav-tab <?php echo $active_tab === $slug ? 'nav-tab-active' : ''; ?>">
					<?php echo esc_html( $label ); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<form method="post" action="options.php">
			<?php settings_fields( 'biswathem_contact_page_group' ); ?>

			<!-- Tab 1: Hero Section -->
			<div class="bt-cp-panel" data-bt-cp-panel="hero" style="display:<?php echo 'hero' === $active_tab ? 'block' : 'none'; ?>;background:#fff;border:1px solid #ccd0d4;border-top:none;border-radius:0 0 6px 6px;padding:20px 24px;max-width:920px;">
				<h2 style="margin-top:0;padding-bottom:10px;border-bottom:1px solid #eee;">
					<?php esc_html_e( 'Contact Page — Hero Section', 'biswathem' ); ?>
				</h2>
				<table class="form-table">
					<tr>
						<th><label for="bt_cp_hero_title"><?php esc_html_e( 'Hero Title', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_cp_hero_title" name="biswathem_contact_page_options[hero_title]" value="<?php echo esc_attr( $c['hero_title'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_cp_breadcrumb"><?php esc_html_e( 'Breadcrumb Label', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_cp_breadcrumb" name="biswathem_contact_page_options[breadcrumb_label]" value="<?php echo esc_attr( $c['breadcrumb_label'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_cp_hero_bg"><?php esc_html_e( 'Hero Background Image', 'biswathem' ); ?></label></th>
						<td>
							<div style="margin-bottom:8px;">
								<img id="bt_cp_hero_preview" src="<?php echo esc_url( $c['hero_bg'] ); ?>" style="max-width:220px;height:auto;border:1px solid #ddd;border-radius:4px;" alt="">
							</div>
							<input type="text" id="bt_cp_hero_bg" name="biswathem_contact_page_options[hero_bg]" value="<?php echo esc_attr( $c['hero_bg'] ); ?>" class="large-text" style="margin-bottom:6px;">
							<button type="button" class="button" id="bt_cp_bg_upload_btn"><?php esc_html_e( 'Select / Upload Image', 'biswathem' ); ?></button>
							<button type="button" class="button" id="bt_cp_bg_reset_btn"><?php esc_html_e( 'Reset Default', 'biswathem' ); ?></button>
						</td>
					</tr>
					<tr>
						<th><label for="bt_cp_ov_color"><?php esc_html_e( 'Overlay Color', 'biswathem' ); ?></label></th>
						<td>
							<input type="color" id="bt_cp_ov_color" name="biswathem_contact_page_options[overlay_color]" value="<?php echo esc_attr( $c['overlay_color'] ); ?>">
							<span id="bt_cp_ov_hex" style="margin-left:8px;font-family:monospace;"><?php echo esc_html( $c['overlay_color'] ); ?></span>
						</td>
					</tr>
					<tr>
						<th><label for="bt_cp_ov_op"><?php esc_html_e( 'Overlay Opacity (%)', 'biswathem' ); ?></label></th>
						<td>
							<input type="range" id="bt_cp_ov_op" name="biswathem_contact_page_options[overlay_opacity]" min="0" max="100" step="5" value="<?php echo esc_attr( $c['overlay_opacity'] ); ?>" oninput="document.getElementById('bt_cp_ov_val').textContent=this.value+'%'">
							<strong id="bt_cp_ov_val" style="margin-left:10px;"><?php echo esc_html( $c['overlay_opacity'] ); ?>%</strong>
							<p class="description"><?php esc_html_e( '0% = no overlay, 100% = solid overlay color.', 'biswathem' ); ?></p>
						</td>
					</tr>
				</table>
			</div>

			<!-- Tab 2: Get In Touch -->
			<div class="bt-cp-panel" data-bt-cp-panel="get_in_touch" style="display:<?php echo 'get_in_touch' === $active_tab ? 'block' : 'none'; ?>;background:#fff;border:1px solid #ccd0d4;border-top:none;border-radius:0 0 6px 6px;padding:20px 24px;max-width:920px;">
				<h2 style="margin-top:0;padding-bottom:10px;border-bottom:1px solid #eee;">
					<?php esc_html_e( 'Contact Page — Get In Touch Section', 'biswathem' ); ?>
				</h2>
				<table class="form-table">
					<tr>
						<th><label for="bt_cp_badge"><?php esc_html_e( 'Badge Text', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_cp_badge" name="biswathem_contact_page_options[badge_text]" value="<?php echo esc_attr( $c['badge_text'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_cp_heading"><?php esc_html_e( 'Section Heading', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_cp_heading" name="biswathem_contact_page_options[heading]" value="<?php echo esc_attr( $c['heading'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_cp_btn"><?php esc_html_e( 'Submit Button Text', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_cp_btn" name="biswathem_contact_page_options[btn_text]" value="<?php echo esc_attr( $c['btn_text'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_cp_cf7"><?php esc_html_e( 'Contact Form 7 Shortcode (Optional)', 'biswathem' ); ?></label></th>
						<td>
							<input type="text" id="bt_cp_cf7" name="biswathem_contact_page_options[cf7_shortcode]" value="<?php echo esc_attr( $c['cf7_shortcode'] ); ?>" class="large-text" placeholder='[contact-form-7 id="123" title="Contact form"]'>
							<p class="description"><?php esc_html_e( 'Optional: Paste a Contact Form 7 shortcode to replace the built-in AJAX form.', 'biswathem' ); ?></p>
						</td>
					</tr>
					<tr>
						<th><label for="bt_cp_loc_h"><?php esc_html_e( 'Location Heading', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_cp_loc_h" name="biswathem_contact_page_options[location_heading]" value="<?php echo esc_attr( $c['location_heading'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_cp_loc_t"><?php esc_html_e( 'Location Address', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_cp_loc_t" name="biswathem_contact_page_options[location_text]" value="<?php echo esc_attr( $c['location_text'] ); ?>" class="large-text"></td>
					</tr>
					<tr>
						<th><label for="bt_cp_call_h"><?php esc_html_e( 'Call Heading', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_cp_call_h" name="biswathem_contact_page_options[call_heading]" value="<?php echo esc_attr( $c['call_heading'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_cp_phone"><?php esc_html_e( 'Phone Number', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_cp_phone" name="biswathem_contact_page_options[phone]" value="<?php echo esc_attr( $c['phone'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_cp_email_h"><?php esc_html_e( 'Email Heading', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_cp_email_h" name="biswathem_contact_page_options[email_heading]" value="<?php echo esc_attr( $c['email_heading'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_cp_email"><?php esc_html_e( 'Email Address', 'biswathem' ); ?></label></th>
						<td><input type="email" id="bt_cp_email" name="biswathem_contact_page_options[email]" value="<?php echo esc_attr( $c['email'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_cp_hrs_h"><?php esc_html_e( 'Working Hours Heading', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_cp_hrs_h" name="biswathem_contact_page_options[hours_heading]" value="<?php echo esc_attr( $c['hours_heading'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_cp_hrs_t"><?php esc_html_e( 'Working Hours Text', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_cp_hrs_t" name="biswathem_contact_page_options[hours_text]" value="<?php echo esc_attr( $c['hours_text'] ); ?>" class="regular-text"></td>
					</tr>
				</table>
			</div>

			<?php submit_button( __( 'Save Contact Page Options', 'biswathem' ) ); ?>
		</form>
	</div>

	<script>
	jQuery(function($){
		$('[data-bt-cp-tab]').on('click', function(e){
			e.preventDefault();
			var target = $(this).data('bt-cp-tab');
			$('[data-bt-cp-tab]').removeClass('nav-tab-active');
			$(this).addClass('nav-tab-active');
			$('[data-bt-cp-panel]').hide();
			$('[data-bt-cp-panel="' + target + '"]').show();
		});

		$('#bt_cp_bg_upload_btn').on('click', function(e){
			e.preventDefault();
			var f = wp.media({ title: 'Select Contact Hero Background', button: { text: 'Use image' }, multiple: false });
			f.on('select', function(){
				var att = f.state().get('selection').first().toJSON();
				$('#bt_cp_hero_bg').val(att.url);
				$('#bt_cp_hero_preview').attr('src', att.url).show();
			});
			f.open();
		});
		$('#bt_cp_bg_reset_btn').on('click', function(){
			var def = '<?php echo esc_js( biswathem_upload_url( '2025/04/hero-slider-2.jpg' ) ); ?>';
			$('#bt_cp_hero_bg').val(def);
			$('#bt_cp_hero_preview').attr('src', def).show();
		});
	});
	</script>
	<?php
}

/**
 * Render Website Option -> Enquiry Page admin page (2 tabs: Hero Section, Enquiry Form).
 */
function biswathem_render_enquiry_page_options() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$eq = biswathem_get_enquiry_page_options();
	$tabs = array(
		'hero'         => __( 'Hero Section', 'biswathem' ),
		'enquiry_form' => __( 'Enquiry Form', 'biswathem' ),
	);
	$active_tab = isset( $_GET['tab'] ) && isset( $tabs[ sanitize_key( $_GET['tab'] ) ] ) ? sanitize_key( $_GET['tab'] ) : 'hero';
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Website Option — Enquiry Page', 'biswathem' ); ?></h1>
		<?php settings_errors(); ?>

		<nav class="nav-tab-wrapper wp-clearfix" style="margin-top:14px;max-width:968px;" aria-label="<?php esc_attr_e( 'Enquiry Page Sections', 'biswathem' ); ?>">
			<?php foreach ( $tabs as $slug => $label ) : ?>
				<a href="#tab-<?php echo esc_attr( $slug ); ?>" data-bt-eq-tab="<?php echo esc_attr( $slug ); ?>" class="nav-tab <?php echo $active_tab === $slug ? 'nav-tab-active' : ''; ?>">
					<?php echo esc_html( $label ); ?>
				</a>
			<?php endforeach; ?>
		</nav>

		<form method="post" action="options.php">
			<?php settings_fields( 'biswathem_enquiry_page_group' ); ?>

			<!-- Tab 1: Hero Section -->
			<div class="bt-eq-panel" data-bt-eq-panel="hero" style="display:<?php echo 'hero' === $active_tab ? 'block' : 'none'; ?>;background:#fff;border:1px solid #ccd0d4;border-top:none;border-radius:0 0 6px 6px;padding:20px 24px;max-width:920px;">
				<h2 style="margin-top:0;padding-bottom:10px;border-bottom:1px solid #eee;">
					<?php esc_html_e( 'Enquiry Page — Hero Section', 'biswathem' ); ?>
				</h2>
				<table class="form-table">
					<tr>
						<th><label for="bt_eq_hero_title"><?php esc_html_e( 'Hero Title', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_eq_hero_title" name="biswathem_enquiry_page_options[hero_title]" value="<?php echo esc_attr( $eq['hero_title'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_eq_breadcrumb"><?php esc_html_e( 'Breadcrumb Label', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_eq_breadcrumb" name="biswathem_enquiry_page_options[breadcrumb_label]" value="<?php echo esc_attr( $eq['breadcrumb_label'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_eq_hero_bg"><?php esc_html_e( 'Hero Background Image', 'biswathem' ); ?></label></th>
						<td>
							<div style="margin-bottom:8px;">
								<img id="bt_eq_hero_preview" src="<?php echo esc_url( $eq['hero_bg'] ); ?>" style="max-width:220px;height:auto;border:1px solid #ddd;border-radius:4px;" alt="">
							</div>
							<input type="text" id="bt_eq_hero_bg" name="biswathem_enquiry_page_options[hero_bg]" value="<?php echo esc_attr( $eq['hero_bg'] ); ?>" class="large-text" style="margin-bottom:6px;">
							<button type="button" class="button" id="bt_eq_bg_upload_btn"><?php esc_html_e( 'Select / Upload Image', 'biswathem' ); ?></button>
							<button type="button" class="button" id="bt_eq_bg_reset_btn"><?php esc_html_e( 'Reset Default', 'biswathem' ); ?></button>
						</td>
					</tr>
					<tr>
						<th><label for="bt_eq_ov_color"><?php esc_html_e( 'Overlay Color', 'biswathem' ); ?></label></th>
						<td>
							<input type="color" id="bt_eq_ov_color" name="biswathem_enquiry_page_options[overlay_color]" value="<?php echo esc_attr( $eq['overlay_color'] ); ?>">
							<span style="margin-left:8px;font-family:monospace;"><?php echo esc_html( $eq['overlay_color'] ); ?></span>
						</td>
					</tr>
					<tr>
						<th><label for="bt_eq_ov_op"><?php esc_html_e( 'Overlay Opacity (%)', 'biswathem' ); ?></label></th>
						<td>
							<input type="range" id="bt_eq_ov_op" name="biswathem_enquiry_page_options[overlay_opacity]" min="0" max="100" step="5" value="<?php echo esc_attr( $eq['overlay_opacity'] ); ?>" oninput="document.getElementById('bt_eq_ov_val').textContent=this.value+'%'">
							<strong id="bt_eq_ov_val" style="margin-left:10px;"><?php echo esc_html( $eq['overlay_opacity'] ); ?>%</strong>
						</td>
					</tr>
				</table>
			</div>

			<!-- Tab 2: Enquiry Form -->
			<div class="bt-eq-panel" data-bt-eq-panel="enquiry_form" style="display:<?php echo 'enquiry_form' === $active_tab ? 'block' : 'none'; ?>;background:#fff;border:1px solid #ccd0d4;border-top:none;border-radius:0 0 6px 6px;padding:20px 24px;max-width:920px;">
				<h2 style="margin-top:0;padding-bottom:10px;border-bottom:1px solid #eee;">
					<?php esc_html_e( 'Enquiry Page — Form Section', 'biswathem' ); ?>
				</h2>
				<table class="form-table">
					<tr>
						<th><label for="bt_eq_badge"><?php esc_html_e( 'Badge Text', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_eq_badge" name="biswathem_enquiry_page_options[badge_text]" value="<?php echo esc_attr( $eq['badge_text'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_eq_heading"><?php esc_html_e( 'Section Heading', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_eq_heading" name="biswathem_enquiry_page_options[heading]" value="<?php echo esc_attr( $eq['heading'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_eq_btn"><?php esc_html_e( 'Submit Button Text', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_eq_btn" name="biswathem_enquiry_page_options[btn_text]" value="<?php echo esc_attr( $eq['btn_text'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_eq_cf7"><?php esc_html_e( 'Contact Form 7 Shortcode (Optional)', 'biswathem' ); ?></label></th>
						<td>
							<input type="text" id="bt_eq_cf7" name="biswathem_enquiry_page_options[cf7_shortcode]" value="<?php echo esc_attr( $eq['cf7_shortcode'] ); ?>" class="large-text" placeholder='[contact-form-7 id="123" title="Enquiry form"]'>
							<p class="description"><?php esc_html_e( 'Optional: Paste a Contact Form 7 shortcode to replace the built-in AJAX enquiry form.', 'biswathem' ); ?></p>
						</td>
					</tr>
				</table>
			</div>

			<?php submit_button( __( 'Save Enquiry Page Options', 'biswathem' ) ); ?>
		</form>
	</div>

	<script>
	jQuery(function($){
		$('[data-bt-eq-tab]').on('click', function(e){
			e.preventDefault();
			var target = $(this).data('bt-eq-tab');
			$('[data-bt-eq-tab]').removeClass('nav-tab-active');
			$(this).addClass('nav-tab-active');
			$('[data-bt-eq-panel]').hide();
			$('[data-bt-eq-panel="' + target + '"]').show();
		});

		$('#bt_eq_bg_upload_btn').on('click', function(e){
			e.preventDefault();
			var f = wp.media({ title: 'Select Enquiry Hero Background', button: { text: 'Use image' }, multiple: false });
			f.on('select', function(){
				var att = f.state().get('selection').first().toJSON();
				$('#bt_eq_hero_bg').val(att.url);
				$('#bt_eq_hero_preview').attr('src', att.url).show();
			});
			f.open();
		});
		$('#bt_eq_bg_reset_btn').on('click', function(){
			var def = '<?php echo esc_js( biswathem_upload_url( '2025/04/hero-slider-2.jpg' ) ); ?>';
			$('#bt_eq_hero_bg').val(def);
			$('#bt_eq_hero_preview').attr('src', def).show();
		});
	});
	</script>
	<?php
}

/**
 * Render Website Option -> Industries / Projects admin page.
 */
function biswathem_render_projects_page_options() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$pp = biswathem_get_projects_page_options();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Website Option — Industries / Projects', 'biswathem' ); ?></h1>
		<?php settings_errors(); ?>

		<form method="post" action="options.php">
			<?php settings_fields( 'biswathem_projects_page_group' ); ?>

			<div style="background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:20px 24px;margin-top:16px;max-width:920px;">
				<h2 style="margin-top:0;padding-bottom:10px;border-bottom:1px solid #eee;">
					<?php esc_html_e( 'Hero Section & Projects Grid Heading', 'biswathem' ); ?>
				</h2>
				<table class="form-table">
					<tr>
						<th><label for="bt_pp_ind_title"><?php esc_html_e( 'Hero Title (Industries Page)', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_pp_ind_title" name="biswathem_projects_page_options[industries_hero_title]" value="<?php echo esc_attr( $pp['industries_hero_title'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_pp_ind_bc"><?php esc_html_e( 'Breadcrumb Label (Industries Page)', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_pp_ind_bc" name="biswathem_projects_page_options[industries_breadcrumb]" value="<?php echo esc_attr( $pp['industries_breadcrumb'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_pp_hero_title"><?php esc_html_e( 'Hero Title (All Recent Projects)', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_pp_hero_title" name="biswathem_projects_page_options[hero_title]" value="<?php echo esc_attr( $pp['hero_title'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_pp_breadcrumb"><?php esc_html_e( 'Breadcrumb Label', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_pp_breadcrumb" name="biswathem_projects_page_options[breadcrumb_label]" value="<?php echo esc_attr( $pp['breadcrumb_label'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_pp_hero_bg"><?php esc_html_e( 'Hero Background Image', 'biswathem' ); ?></label></th>
						<td>
							<div style="margin-bottom:8px;">
								<img id="bt_pp_hero_preview" src="<?php echo esc_url( $pp['hero_bg'] ); ?>" style="max-width:220px;height:auto;border:1px solid #ddd;border-radius:4px;" alt="">
							</div>
							<input type="text" id="bt_pp_hero_bg" name="biswathem_projects_page_options[hero_bg]" value="<?php echo esc_attr( $pp['hero_bg'] ); ?>" class="large-text" style="margin-bottom:6px;">
							<button type="button" class="button" id="bt_pp_bg_upload_btn"><?php esc_html_e( 'Select / Upload Image', 'biswathem' ); ?></button>
							<button type="button" class="button" id="bt_pp_bg_reset_btn"><?php esc_html_e( 'Reset Default', 'biswathem' ); ?></button>
						</td>
					</tr>
					<tr>
						<th><label for="bt_pp_ov_color"><?php esc_html_e( 'Overlay Color', 'biswathem' ); ?></label></th>
						<td>
							<input type="color" id="bt_pp_ov_color" name="biswathem_projects_page_options[overlay_color]" value="<?php echo esc_attr( $pp['overlay_color'] ); ?>">
							<span style="margin-left:8px;font-family:monospace;"><?php echo esc_html( $pp['overlay_color'] ); ?></span>
						</td>
					</tr>
					<tr>
						<th><label for="bt_pp_ov_op"><?php esc_html_e( 'Overlay Opacity (%)', 'biswathem' ); ?></label></th>
						<td>
							<input type="range" id="bt_pp_ov_op" name="biswathem_projects_page_options[overlay_opacity]" min="0" max="100" step="5" value="<?php echo esc_attr( $pp['overlay_opacity'] ); ?>" oninput="document.getElementById('bt_pp_ov_val').textContent=this.value+'%'">
							<strong id="bt_pp_ov_val" style="margin-left:10px;"><?php echo esc_html( $pp['overlay_opacity'] ); ?>%</strong>
						</td>
					</tr>
					<tr>
						<th><label for="bt_pp_badge"><?php esc_html_e( 'Section Badge Text', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_pp_badge" name="biswathem_projects_page_options[badge_text]" value="<?php echo esc_attr( $pp['badge_text'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_pp_heading"><?php esc_html_e( 'Section Heading', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_pp_heading" name="biswathem_projects_page_options[heading]" value="<?php echo esc_attr( $pp['heading'] ); ?>" class="regular-text"></td>
					</tr>
				</table>
			</div>

			<?php submit_button( __( 'Save Industries / Projects Options', 'biswathem' ) ); ?>
		</form>
	</div>

	<script>
	jQuery(function($){
		$('#bt_pp_bg_upload_btn').on('click', function(e){
			e.preventDefault();
			var f = wp.media({ title: 'Select Hero Background', button: { text: 'Use image' }, multiple: false });
			f.on('select', function(){
				var att = f.state().get('selection').first().toJSON();
				$('#bt_pp_hero_bg').val(att.url);
				$('#bt_pp_hero_preview').attr('src', att.url).show();
			});
			f.open();
		});
		$('#bt_pp_bg_reset_btn').on('click', function(){
			var def = '<?php echo esc_js( biswathem_upload_url( '2025/04/hero-slider-2.jpg' ) ); ?>';
			$('#bt_pp_hero_bg').val(def);
			$('#bt_pp_hero_preview').attr('src', def).show();
		});
	});
	</script>
	<?php
}

/**
 * Default values for Website Option -> Login Page.
 */
function biswathem_login_page_defaults() {
	return array(
		'bg_image'        => biswathem_upload_url( '2025/04/hero-slider-2.jpg' ),
		'overlay_color_1' => '#101840',
		'overlay_color_2' => '#1E3A8A',
		'logo_url'        => biswathem_upload_url( '2025/04/3124db9a-b0d0-402d-a15f-df7ebe31b78d.jpg' ),
		'pill_text'       => 'WELCOME TO ' . strtoupper( get_bloginfo( 'name' ) ),
		'hero_heading'    => "Secure Access\nfor a Better Tomorrow",
		'hero_desc'       => 'Login to manage your products, enquiries, recent projects and website settings.',
		'card_title'      => 'Login to Your Account',
		'card_subtitle'   => 'Enter your credentials to continue',
		'tile_1_label'    => 'Products',
		'tile_2_label'    => 'Enquiries',
		'tile_3_label'    => 'Manage Site',
		'tile_4_label'    => 'Get Support',
		'accent_tile'     => '3',
	);
}

/**
 * Retrieve saved Login Page options merged with defaults.
 */
function biswathem_get_login_page_options() {
	$defaults = biswathem_login_page_defaults();
	$saved    = get_option( 'biswathem_login_page_options', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$opts = wp_parse_args( $saved, $defaults );
	foreach ( $defaults as $k => $def ) {
		if ( '' === trim( (string) $opts[ $k ] ) ) {
			$opts[ $k ] = $def;
		}
	}
	return $opts;
}

/**
 * Sanitize Login Page options.
 */
function biswathem_sanitize_login_page_options( $input ) {
	$defaults = biswathem_login_page_defaults();
	$out      = array();
	$input    = is_array( $input ) ? $input : array();

	$out['bg_image']        = ! empty( $input['bg_image'] ) ? esc_url_raw( $input['bg_image'] ) : $defaults['bg_image'];
	$out['logo_url']        = ! empty( $input['logo_url'] ) ? esc_url_raw( $input['logo_url'] ) : $defaults['logo_url'];
	$out['overlay_color_1'] = ! empty( $input['overlay_color_1'] ) ? ( sanitize_hex_color( $input['overlay_color_1'] ) ?: $defaults['overlay_color_1'] ) : $defaults['overlay_color_1'];
	$out['overlay_color_2'] = ! empty( $input['overlay_color_2'] ) ? ( sanitize_hex_color( $input['overlay_color_2'] ) ?: $defaults['overlay_color_2'] ) : $defaults['overlay_color_2'];
	$out['pill_text']       = isset( $input['pill_text'] ) ? sanitize_text_field( $input['pill_text'] ) : $defaults['pill_text'];
	$out['hero_heading']    = isset( $input['hero_heading'] ) ? sanitize_textarea_field( $input['hero_heading'] ) : $defaults['hero_heading'];
	$out['hero_desc']       = isset( $input['hero_desc'] ) ? sanitize_textarea_field( $input['hero_desc'] ) : $defaults['hero_desc'];
	$out['card_title']      = isset( $input['card_title'] ) ? sanitize_text_field( $input['card_title'] ) : $defaults['card_title'];
	$out['card_subtitle']   = isset( $input['card_subtitle'] ) ? sanitize_text_field( $input['card_subtitle'] ) : $defaults['card_subtitle'];
	$out['tile_1_label']    = isset( $input['tile_1_label'] ) ? sanitize_text_field( $input['tile_1_label'] ) : $defaults['tile_1_label'];
	$out['tile_2_label']    = isset( $input['tile_2_label'] ) ? sanitize_text_field( $input['tile_2_label'] ) : $defaults['tile_2_label'];
	$out['tile_3_label']    = isset( $input['tile_3_label'] ) ? sanitize_text_field( $input['tile_3_label'] ) : $defaults['tile_3_label'];
	$out['tile_4_label']    = isset( $input['tile_4_label'] ) ? sanitize_text_field( $input['tile_4_label'] ) : $defaults['tile_4_label'];
	$accent                 = isset( $input['accent_tile'] ) ? sanitize_text_field( $input['accent_tile'] ) : $defaults['accent_tile'];
	$out['accent_tile']     = in_array( $accent, array( '1', '2', '3', '4', 'none' ), true ) ? $accent : $defaults['accent_tile'];

	return $out;
}

/**
 * Render Website Option -> Login admin page.
 */
function biswathem_render_login_page_options() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$lg = biswathem_get_login_page_options();
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Website Option — Login', 'biswathem' ); ?></h1>
		<?php settings_errors(); ?>

		<form method="post" action="options.php">
			<?php settings_fields( 'biswathem_login_page_group' ); ?>

			<div style="background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:20px 24px;margin-top:16px;max-width:920px;">
				<h2 style="margin-top:0;padding-bottom:10px;border-bottom:1px solid #eee;">
					<?php esc_html_e( 'Background, Logo & Card Header', 'biswathem' ); ?>
				</h2>
				<table class="form-table">
					<tr>
						<th><label for="bt_lg_bg_image"><?php esc_html_e( 'Background Image', 'biswathem' ); ?></label></th>
						<td>
							<div style="margin-bottom:8px;">
								<img id="bt_lg_bg_preview" src="<?php echo esc_url( $lg['bg_image'] ); ?>" style="max-width:220px;height:auto;border:1px solid #ddd;border-radius:4px;" alt="">
							</div>
							<input type="text" id="bt_lg_bg_image" name="biswathem_login_page_options[bg_image]" value="<?php echo esc_attr( $lg['bg_image'] ); ?>" class="large-text" style="margin-bottom:6px;">
							<button type="button" class="button" id="bt_lg_bg_upload_btn"><?php esc_html_e( 'Select / Upload Image', 'biswathem' ); ?></button>
							<button type="button" class="button" id="bt_lg_bg_reset_btn"><?php esc_html_e( 'Reset Default', 'biswathem' ); ?></button>
						</td>
					</tr>
					<tr>
						<th><label for="bt_lg_ov1"><?php esc_html_e( 'Overlay Gradient Colors', 'biswathem' ); ?></label></th>
						<td>
							<label style="margin-right:16px;">
								<?php esc_html_e( 'Start:', 'biswathem' ); ?>
								<input type="color" id="bt_lg_ov1" name="biswathem_login_page_options[overlay_color_1]" value="<?php echo esc_attr( $lg['overlay_color_1'] ); ?>">
							</label>
							<label>
								<?php esc_html_e( 'End:', 'biswathem' ); ?>
								<input type="color" id="bt_lg_ov2" name="biswathem_login_page_options[overlay_color_2]" value="<?php echo esc_attr( $lg['overlay_color_2'] ); ?>">
							</label>
						</td>
					</tr>
					<tr>
						<th><label for="bt_lg_logo_url"><?php esc_html_e( 'Card Logo Image', 'biswathem' ); ?></label></th>
						<td>
							<div style="margin-bottom:8px;">
								<img id="bt_lg_logo_preview" src="<?php echo esc_url( $lg['logo_url'] ); ?>" style="max-width:160px;height:auto;border:1px solid #ddd;border-radius:4px;padding:4px;background:#fff;" alt="">
							</div>
							<input type="text" id="bt_lg_logo_url" name="biswathem_login_page_options[logo_url]" value="<?php echo esc_attr( $lg['logo_url'] ); ?>" class="large-text" style="margin-bottom:6px;">
							<button type="button" class="button" id="bt_lg_logo_upload_btn"><?php esc_html_e( 'Select / Upload Logo', 'biswathem' ); ?></button>
							<button type="button" class="button" id="bt_lg_logo_reset_btn"><?php esc_html_e( 'Reset Default', 'biswathem' ); ?></button>
						</td>
					</tr>
					<tr>
						<th><label for="bt_lg_card_title"><?php esc_html_e( 'Card Heading', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_lg_card_title" name="biswathem_login_page_options[card_title]" value="<?php echo esc_attr( $lg['card_title'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_lg_card_sub"><?php esc_html_e( 'Card Subtitle', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_lg_card_sub" name="biswathem_login_page_options[card_subtitle]" value="<?php echo esc_attr( $lg['card_subtitle'] ); ?>" class="regular-text"></td>
					</tr>
				</table>
			</div>

			<div style="background:#fff;border:1px solid #ccd0d4;border-radius:6px;padding:20px 24px;margin-top:16px;max-width:920px;">
				<h2 style="margin-top:0;padding-bottom:10px;border-bottom:1px solid #eee;">
					<?php esc_html_e( 'Left Hero Section & Feature Tiles', 'biswathem' ); ?>
				</h2>
				<table class="form-table">
					<tr>
						<th><label for="bt_lg_pill"><?php esc_html_e( 'Top Pill Badge Text', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_lg_pill" name="biswathem_login_page_options[pill_text]" value="<?php echo esc_attr( $lg['pill_text'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_lg_heading"><?php esc_html_e( 'Hero Heading', 'biswathem' ); ?></label></th>
						<td>
							<textarea id="bt_lg_heading" name="biswathem_login_page_options[hero_heading]" rows="2" class="large-text"><?php echo esc_textarea( $lg['hero_heading'] ); ?></textarea>
							<p class="description"><?php esc_html_e( 'Use a new line for a line break.', 'biswathem' ); ?></p>
						</td>
					</tr>
					<tr>
						<th><label for="bt_lg_desc"><?php esc_html_e( 'Hero Description', 'biswathem' ); ?></label></th>
						<td><textarea id="bt_lg_desc" name="biswathem_login_page_options[hero_desc]" rows="3" class="large-text"><?php echo esc_textarea( $lg['hero_desc'] ); ?></textarea></td>
					</tr>
					<tr>
						<th><label for="bt_lg_tile1"><?php esc_html_e( 'Tile 1 Label', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_lg_tile1" name="biswathem_login_page_options[tile_1_label]" value="<?php echo esc_attr( $lg['tile_1_label'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_lg_tile2"><?php esc_html_e( 'Tile 2 Label', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_lg_tile2" name="biswathem_login_page_options[tile_2_label]" value="<?php echo esc_attr( $lg['tile_2_label'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_lg_tile3"><?php esc_html_e( 'Tile 3 Label', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_lg_tile3" name="biswathem_login_page_options[tile_3_label]" value="<?php echo esc_attr( $lg['tile_3_label'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_lg_tile4"><?php esc_html_e( 'Tile 4 Label', 'biswathem' ); ?></label></th>
						<td><input type="text" id="bt_lg_tile4" name="biswathem_login_page_options[tile_4_label]" value="<?php echo esc_attr( $lg['tile_4_label'] ); ?>" class="regular-text"></td>
					</tr>
					<tr>
						<th><label for="bt_lg_accent"><?php esc_html_e( 'Highlighted Accent Tile', 'biswathem' ); ?></label></th>
						<td>
							<select id="bt_lg_accent" name="biswathem_login_page_options[accent_tile]">
								<option value="1" <?php selected( $lg['accent_tile'], '1' ); ?>><?php esc_html_e( 'Tile 1', 'biswathem' ); ?></option>
								<option value="2" <?php selected( $lg['accent_tile'], '2' ); ?>><?php esc_html_e( 'Tile 2', 'biswathem' ); ?></option>
								<option value="3" <?php selected( $lg['accent_tile'], '3' ); ?>><?php esc_html_e( 'Tile 3', 'biswathem' ); ?></option>
								<option value="4" <?php selected( $lg['accent_tile'], '4' ); ?>><?php esc_html_e( 'Tile 4', 'biswathem' ); ?></option>
								<option value="none" <?php selected( $lg['accent_tile'], 'none' ); ?>><?php esc_html_e( 'None', 'biswathem' ); ?></option>
							</select>
						</td>
					</tr>
				</table>
			</div>

			<?php submit_button( __( 'Save Login Options', 'biswathem' ) ); ?>
		</form>
	</div>

	<script>
	jQuery(function($){
		$('#bt_lg_bg_upload_btn').on('click', function(e){
			e.preventDefault();
			var f = wp.media({ title: 'Select Login Background', button: { text: 'Use image' }, multiple: false });
			f.on('select', function(){
				var att = f.state().get('selection').first().toJSON();
				$('#bt_lg_bg_image').val(att.url);
				$('#bt_lg_bg_preview').attr('src', att.url).show();
			});
			f.open();
		});
		$('#bt_lg_bg_reset_btn').on('click', function(){
			var def = '<?php echo esc_js( biswathem_upload_url( '2025/04/hero-slider-2.jpg' ) ); ?>';
			$('#bt_lg_bg_image').val(def);
			$('#bt_lg_bg_preview').attr('src', def).show();
		});

		$('#bt_lg_logo_upload_btn').on('click', function(e){
			e.preventDefault();
			var f = wp.media({ title: 'Select Login Card Logo', button: { text: 'Use logo' }, multiple: false });
			f.on('select', function(){
				var att = f.state().get('selection').first().toJSON();
				$('#bt_lg_logo_url').val(att.url);
				$('#bt_lg_logo_preview').attr('src', att.url).show();
			});
			f.open();
		});
		$('#bt_lg_logo_reset_btn').on('click', function(){
			var def = '<?php echo esc_js( biswathem_upload_url( '2025/04/3124db9a-b0d0-402d-a15f-df7ebe31b78d.jpg' ) ); ?>';
			$('#bt_lg_logo_url').val(def);
			$('#bt_lg_logo_preview').attr('src', def).show();
		});
	});
	</script>
	<?php
}
