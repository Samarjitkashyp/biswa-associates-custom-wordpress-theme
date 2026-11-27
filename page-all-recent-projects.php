<?php
/**
 * All Recent Projects Page Template (slug: all-recent-projects).
 * Shares dynamic Hero & Section settings with Website Option -> Projects / Industries.
 *
 * @package biswathem
 */

get_header();
$pp         = function_exists( 'biswathem_get_projects_page_options' ) ? biswathem_get_projects_page_options() : array();
$hero_bg    = $pp['hero_bg'] ?? biswathem_upload_url( '2025/04/hero-slider-2.jpg' );
$icon_badge = biswathem_upload_url( '2025/04/download.png' );
$ov_hex     = ltrim( $pp['overlay_color'] ?? '#101840', '#' );
$ov_alpha   = max( 0, min( 100, (int) ( $pp['overlay_opacity'] ?? 65 ) ) ) / 100;
$r = 16; $g = 24; $b = 64;
if ( 6 === strlen( $ov_hex ) ) {
	$r = hexdec( substr( $ov_hex, 0, 2 ) );
	$g = hexdec( substr( $ov_hex, 2, 2 ) );
	$b = hexdec( substr( $ov_hex, 4, 2 ) );
}
$ov_rgba = "rgba({$r}, {$g}, {$b}, {$ov_alpha})";
?>
<main id="primary">
	<section class="bt-page-hero" style="--bt-page-overlay: <?php echo esc_attr( $ov_rgba ); ?>; background-image:url('<?php echo esc_url( $hero_bg ); ?>'); background-size:cover; background-position:center;">
		<div class="bt-page-hero-inner">
			<h1><?php echo esc_html( $pp['hero_title'] ?? 'All Recent Projects' ); ?></h1>
			<div class="bt-breadcrumbs">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> &rsaquo; <?php echo esc_html( $pp['breadcrumb_label'] ?? 'All Recent Projects' ); ?>
			</div>
		</div>
	</section>

	<section class="bt-projects-section">
		<div class="bt-container">
			<div style="margin-bottom:28px;">
				<div class="bt-badge bt-badge--lg">
					<img src="<?php echo esc_url( $icon_badge ); ?>" alt="">
					<span><?php echo esc_html( $pp['badge_text'] ?? 'Case Studies' ); ?></span>
				</div>
				<h2 class="bt-section-title"><?php echo esc_html( $pp['heading'] ?? 'Industries We Empower' ); ?></h2>
			</div>

			<?php
			$projects = new WP_Query( array(
				'post_type'      => 'recent-projects',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => 'date',
				'order'          => 'DESC',
			) );
			if ( $projects->have_posts() ) :
			?>
				<div class="bt-projects-grid">
					<?php
					while ( $projects->have_posts() ) :
						$projects->the_post();
						get_template_part( 'template-parts/project-card' );
					endwhile;
					wp_reset_postdata();
					?>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
get_footer();
