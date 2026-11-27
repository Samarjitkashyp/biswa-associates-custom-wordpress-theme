<?php
/**
 * Custom Modern Split-Screen Design for wp-login.php
 *
 * @package biswathem
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Custom login logo URL & title.
 */
add_filter( 'login_headerurl', function() {
	return home_url( '/' );
} );

add_filter( 'login_headertext', function() {
	return get_bloginfo( 'name' );
} );

/**
 * Convert hex color to rgba() string.
 */
function biswathem_login_hex_to_rgba( $hex, $alpha = 0.85 ) {
	$hex = ltrim( (string) $hex, '#' );
	if ( strlen( $hex ) === 3 ) {
		$hex = $hex[0] . $hex[0] . $hex[1] . $hex[1] . $hex[2] . $hex[2];
	}
	if ( strlen( $hex ) !== 6 ) {
		return 'rgba(16, 24, 64, ' . floatval( $alpha ) . ')';
	}
	$r = hexdec( substr( $hex, 0, 2 ) );
	$g = hexdec( substr( $hex, 2, 2 ) );
	$b = hexdec( substr( $hex, 4, 2 ) );
	return sprintf( 'rgba(%d, %d, %d, %.2f)', $r, $g, $b, floatval( $alpha ) );
}

/**
 * Enqueue custom login styles & Google Font.
 */
function biswathem_login_assets() {
	$lg       = function_exists( 'biswathem_get_login_page_options' ) ? biswathem_get_login_page_options() : array();
	$bg_url   = ! empty( $lg['bg_image'] ) ? $lg['bg_image'] : biswathem_upload_url( '2025/04/hero-slider-2.jpg' );
	$logo_url = ! empty( $lg['logo_url'] ) ? $lg['logo_url'] : biswathem_upload_url( '2025/04/3124db9a-b0d0-402d-a15f-df7ebe31b78d.jpg' );
	$ov1      = biswathem_login_hex_to_rgba( ! empty( $lg['overlay_color_1'] ) ? $lg['overlay_color_1'] : '#101840', 0.88 );
	$ov2      = biswathem_login_hex_to_rgba( ! empty( $lg['overlay_color_2'] ) ? $lg['overlay_color_2'] : '#1E3A8A', 0.82 );
	?>
	<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Exo:wght@400;500;600;700&display=swap">
	<style>
		*, *::before, *::after { box-sizing: border-box; }
		body.login {
			margin: 0 !important;
			min-height: 100vh !important;
			font-family: "Exo", -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif !important;
			background:
				linear-gradient(135deg, <?php echo esc_attr( $ov1 ); ?> 0%, <?php echo esc_attr( $ov2 ); ?> 100%),
				url("<?php echo esc_url( $bg_url ); ?>") center center / cover no-repeat fixed !important;
			display: flex !important;
			flex-direction: row !important;
			align-items: center !important;
			justify-content: center !important;
			padding: 32px 40px !important;
		}
		.bt-login-shell {
			width: 100%;
			max-width: 1160px;
			margin: 0 auto;
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 48px;
		}
		.bt-login-hero {
			flex: 1 1 52%;
			color: #ffffff;
			text-align: left;
			display: flex;
			flex-direction: column;
			align-items: flex-start;
		}
		.bt-login-pill {
			display: inline-flex !important;
			align-items: center !important;
			gap: 10px;
			background: #ffffff;
			color: #101840;
			font-size: 12px;
			font-weight: 700;
			letter-spacing: 0.9px;
			text-transform: uppercase;
			padding: 10px 22px !important;
			border-radius: 999px;
			margin: 0 0 28px 0 !important;
		}
		.bt-login-pill::after {
			content: "";
			width: 18px;
			height: 2px;
			background: #101840;
			display: inline-block;
		}
		.bt-login-hero h1 {
			font-size: 46px !important;
			font-weight: 700 !important;
			line-height: 1.16 !important;
			color: #ffffff !important;
			text-align: left !important;
			margin: 12px 0 16px 0 !important;
			padding: 0 !important;
		}
		.bt-login-hero p {
			font-size: 16px;
			line-height: 1.6;
			color: rgba(255, 255, 255, 0.86);
			max-width: 440px;
			margin: 0 0 30px;
		}
		.bt-login-tiles {
			display: flex;
			flex-wrap: wrap;
			gap: 18px;
		}
		.bt-login-tile {
			display: flex;
			flex-direction: column;
			align-items: center;
			gap: 8px;
			text-align: center;
			width: 92px;
		}
		.bt-login-tile-icon {
			width: 54px;
			height: 54px;
			border-radius: 14px;
			background: rgba(255, 255, 255, 0.95);
			color: #1E3A8A;
			display: flex;
			align-items: center;
			justify-content: center;
			box-shadow: 0 8px 20px rgba(10, 18, 50, 0.25);
		}
		.bt-login-tile.is-accent .bt-login-tile-icon {
			background: #F47629;
			color: #ffffff;
		}
		.bt-login-tile span {
			font-size: 12px;
			font-weight: 500;
			color: rgba(255, 255, 255, 0.92);
		}

		/* Right White Login Card */
		#login {
			flex: 0 0 350px !important;
			width: 350px !important;
			max-width: 100% !important;
			height: auto !important;
			min-height: 0 !important;
			align-self: center !important;
			margin: 0 !important;
			padding: 24px 24px 22px !important;
			background: #ffffff !important;
			border-radius: 14px !important;
			box-shadow: 0 24px 60px rgba(8, 15, 45, 0.36) !important;
		}
		.login h1 a {
			background-image: url("<?php echo esc_url( $logo_url ); ?>") !important;
			background-size: contain !important;
			background-position: center !important;
			background-repeat: no-repeat !important;
			width: 140px !important;
			height: 44px !important;
			margin: 0 auto 8px !important;
		}
		.bt-login-card-head {
			text-align: center;
			margin-bottom: 12px;
		}
		.bt-login-card-head h2 {
			font-size: 18px;
			font-weight: 700;
			color: #101840;
			margin: 0 0 2px;
		}
		.bt-login-card-head p {
			font-size: 12px;
			color: #64748B;
			margin: 0;
		}
		.login form {
			margin: 0 !important;
			padding: 0 !important;
			border: none !important;
			box-shadow: none !important;
			background: transparent !important;
		}
		.login label {
			font-size: 12px !important;
			font-weight: 600;
			color: #334155;
			margin-bottom: 4px !important;
		}
		.login form .input,
		.login input[type="text"],
		.login input[type="password"] {
			font-family: "Exo", sans-serif;
			font-size: 13px !important;
			padding: 8px 12px !important;
			margin-bottom: 10px !important;
			border: 1px solid #CBD5E1;
			border-radius: 8px;
			background: #F8FAFC;
			color: #101840;
			box-shadow: none;
		}
		.login form .input:focus {
			border-color: #4069DF;
			background: #ffffff;
			box-shadow: 0 0 0 3px rgba(64, 105, 223, 0.14);
		}
		.login .button-primary {
			width: 100% !important;
			float: none !important;
			margin-top: 10px !important;
			padding: 9px 16px !important;
			height: auto !important;
			font-family: "Exo", sans-serif !important;
			font-size: 14px !important;
			font-weight: 600 !important;
			border: none !important;
			border-radius: 8px !important;
			background: linear-gradient(90deg, #1E3A8A 0%, #101840 100%) !important;
			box-shadow: 0 8px 20px rgba(16, 24, 64, 0.25) !important;
			transition: transform 0.2s ease, opacity 0.2s ease;
		}
		.login .button-primary:hover {
			background: linear-gradient(90deg, #F47629 0%, #ea580c 100%) !important;
			transform: translateY(-1px);
		}
		.login .forgetmenot {
			float: none !important;
			margin: 2px 0 0 !important;
		}
		.login #nav,
		.login #backtoblog {
			display: none !important;
		}
		.login .message,
		.login #login_error {
			border-radius: 8px;
			font-size: 13px;
			margin-bottom: 14px;
		}
		@media (max-width: 900px) {
			body.login {
				padding: 24px 16px !important;
				align-items: flex-start !important;
			}
			.bt-login-shell {
				flex-direction: column;
				align-items: center;
				gap: 0;
			}
			.bt-login-hero {
				display: contents;
				text-align: center;
			}
			.bt-login-pill {
				order: 1;
				margin: 0 auto 14px !important;
				padding: 8px 16px !important;
				font-size: 11px;
			}
			.bt-login-hero h1 {
				order: 2;
				font-size: 28px !important;
				text-align: center !important;
				margin: 0 0 10px 0 !important;
			}
			.bt-login-hero p {
				order: 3;
				font-size: 14px;
				text-align: center;
				margin: 0 auto 22px;
				max-width: 360px;
			}
			#login {
				order: 4;
				flex: none !important;
				width: 100% !important;
				max-width: 360px !important;
				padding: 22px 20px 20px !important;
				margin: 0 auto 24px !important;
			}
			.bt-login-tiles {
				order: 5;
				justify-content: center;
				gap: 12px;
				width: 100%;
			}
			.bt-login-tile {
				width: 72px;
			}
			.bt-login-tile-icon {
				width: 46px;
				height: 46px;
				border-radius: 12px;
			}
		}
	</style>
	<?php
}
add_action( 'login_enqueue_scripts', 'biswathem_login_assets' );

/**
 * Open split-screen wrapper & render left hero panel before #login.
 */
function biswathem_login_open_shell() {
	$lg     = function_exists( 'biswathem_get_login_page_options' ) ? biswathem_get_login_page_options() : array();
	$pill   = ! empty( $lg['pill_text'] ) ? $lg['pill_text'] : 'WELCOME TO ' . strtoupper( get_bloginfo( 'name' ) );
	$head   = ! empty( $lg['hero_heading'] ) ? $lg['hero_heading'] : "Secure Access\nfor a Better Tomorrow";
	$desc   = ! empty( $lg['hero_desc'] ) ? $lg['hero_desc'] : 'Login to manage your products, enquiries, recent projects and website settings.';
	$accent = isset( $lg['accent_tile'] ) ? (string) $lg['accent_tile'] : '3';
	$tiles  = array(
		'1' => array(
			'label' => ! empty( $lg['tile_1_label'] ) ? $lg['tile_1_label'] : 'Products',
			'icon'  => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>',
		),
		'2' => array(
			'label' => ! empty( $lg['tile_2_label'] ) ? $lg['tile_2_label'] : 'Enquiries',
			'icon'  => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>',
		),
		'3' => array(
			'label' => ! empty( $lg['tile_3_label'] ) ? $lg['tile_3_label'] : 'Manage Site',
			'icon'  => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
		),
		'4' => array(
			'label' => ! empty( $lg['tile_4_label'] ) ? $lg['tile_4_label'] : 'Get Support',
			'icon'  => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 18v-6a9 9 0 0 1 18 0v6"/><path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"/></svg>',
		),
	);
	?>
	<div class="bt-login-shell">
		<div class="bt-login-hero">
			<div class="bt-login-pill"><?php echo esc_html( $pill ); ?></div>
			<h1><?php echo nl2br( esc_html( $head ) ); ?></h1>
			<p><?php echo esc_html( $desc ); ?></p>
			<div class="bt-login-tiles">
				<?php foreach ( $tiles as $idx => $tile ) : ?>
					<div class="bt-login-tile<?php echo ( $accent === (string) $idx ) ? ' is-accent' : ''; ?>">
						<div class="bt-login-tile-icon">
							<?php echo $tile['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
						<span><?php echo esc_html( $tile['label'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	<?php
}
add_action( 'login_header', 'biswathem_login_open_shell' );

/**
 * Add "Login to Your Account" subtitle inside #login before the form.
 */
add_filter( 'login_message', function( $message ) {
	$lg    = function_exists( 'biswathem_get_login_page_options' ) ? biswathem_get_login_page_options() : array();
	$title = ! empty( $lg['card_title'] ) ? $lg['card_title'] : 'Login to Your Account';
	$sub   = ! empty( $lg['card_subtitle'] ) ? $lg['card_subtitle'] : 'Enter your credentials to continue';
	$head  = '<div class="bt-login-card-head"><h2>' . esc_html( $title ) . '</h2><p>' . esc_html( $sub ) . '</p></div>';
	return $head . $message;
} );

/**
 * Close .bt-login-shell.
 */
add_action( 'login_footer', function() {
	?>
	</div><!-- /.bt-login-shell -->
	<?php
} );
