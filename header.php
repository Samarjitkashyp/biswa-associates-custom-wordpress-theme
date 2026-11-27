<?php
/**
 * Header template for biswathem.
 *
 * @package biswathem
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<!-- Professional Page Preloader -->
<div id="bt-preloader" class="bt-preloader" aria-hidden="true">
	<div class="bt-preloader-box">
		<div class="bt-preloader-rings">
			<span class="bt-ring bt-ring--outer"></span>
			<span class="bt-ring bt-ring--inner"></span>
			<span class="bt-ring-dot"></span>
		</div>
		<div class="bt-preloader-label"><?php bloginfo( 'name' ); ?></div>
	</div>
</div>

<?php
$logo_url     = biswathem_upload_url( '2025/04/3124db9a-b0d0-402d-a15f-df7ebe31b78d.jpg' );
$header_class = is_front_page() ? 'bt-header' : 'bt-header bt-header--inner';
?>
<header class="<?php echo esc_attr( $header_class ); ?>">
	<div class="bt-logo">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php bloginfo( 'name' ); ?>">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<img src="<?php echo esc_url( $logo_url ); ?>" alt="<?php bloginfo( 'name' ); ?>">
			<?php endif; ?>
		</a>
	</div>

	<button class="bt-menu-toggle" type="button" aria-label="<?php esc_attr_e( 'Toggle Navigation', 'biswathem' ); ?>" aria-expanded="false">
		<svg viewBox="0 0 24 24" aria-hidden="true">
			<path d="M3 6h18v2H3V6zm0 5h18v2H3v-2zm0 5h18v2H3v-2z"/>
		</svg>
	</button>

	<div class="bt-nav-backdrop" aria-hidden="true"></div>

	<nav class="bt-nav-pill" aria-label="<?php esc_attr_e( 'Primary Navigation', 'biswathem' ); ?>">
		<div class="bt-drawer-header">
			<span class="bt-drawer-title"><?php bloginfo( 'name' ); ?></span>
			<button type="button" class="bt-drawer-close" aria-label="<?php esc_attr_e( 'Close Menu', 'biswathem' ); ?>">&times;</button>
		</div>
		<?php
		if ( has_nav_menu( 'primary' ) ) {
			wp_nav_menu( array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'bt-nav-menu',
				'fallback_cb'    => false,
			) );
		} else {
			wp_nav_menu( array(
				'menu'        => 'Primary Menu',
				'container'   => false,
				'menu_class'  => 'bt-nav-menu',
				'fallback_cb' => false,
			) );
		}
		?>
	</nav>
</header>
