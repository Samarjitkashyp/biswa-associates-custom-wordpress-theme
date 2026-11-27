<?php
/**
 * Enquiry Page Template (slug: enquiry).
 * Dynamic via Website Option -> Enquiry Page (Hero Section + Enquiry Form).
 *
 * @package biswathem
 */

get_header();
$eq         = function_exists( 'biswathem_get_enquiry_page_options' ) ? biswathem_get_enquiry_page_options() : array();
$hero_bg    = $eq['hero_bg'] ?? biswathem_upload_url( '2025/04/hero-slider-2.jpg' );
$icon_badge = biswathem_upload_url( '2025/04/download.png' );
$ov_hex     = ltrim( $eq['overlay_color'] ?? '#101840', '#' );
$ov_alpha   = max( 0, min( 100, (int) ( $eq['overlay_opacity'] ?? 65 ) ) ) / 100;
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
			<h1><?php echo esc_html( $eq['hero_title'] ?? 'Enquiry' ); ?></h1>
			<div class="bt-breadcrumbs">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> &rsaquo; <?php echo esc_html( $eq['breadcrumb_label'] ?? 'Enquiry' ); ?>
			</div>
		</div>
	</section>

	<section class="bt-contact-section">
		<div class="bt-container" style="max-width: 860px;">
			<div class="bt-quote-box">
				<div class="bt-badge">
					<img src="<?php echo esc_url( $icon_badge ); ?>" alt="">
					<span><?php echo esc_html( $eq['badge_text'] ?? 'Product & Rate Enquiry' ); ?></span>
				</div>
				<h2 class="bt-section-title"><?php echo esc_html( $eq['heading'] ?? 'Enquire Now' ); ?></h2>

				<?php if ( ! empty( $eq['cf7_shortcode'] ) ) : ?>
					<?php echo do_shortcode( $eq['cf7_shortcode'] ); ?>
				<?php else : ?>
					<form class="bt-ajax-form" method="post">
						<input type="hidden" name="form_type" value="enquiry_page">
						<input type="hidden" name="subject" value="Product Rate Enquiry">
						<div class="bt-form-grid">
							<div class="bt-form-group">
								<input class="bt-input" type="text" name="item_name" placeholder="Name of the item" required>
							</div>
							<div class="bt-form-group">
								<input class="bt-input" type="text" name="manufacturer" placeholder="Name of manufacturer" required>
							</div>
							<div class="bt-form-group">
								<input class="bt-input" type="text" name="model" placeholder="Model" required>
							</div>
							<div class="bt-form-group">
								<input class="bt-input" type="text" name="name" placeholder="Name of user" required>
							</div>
							<div class="bt-form-group">
								<input class="bt-input" type="tel" name="phone" placeholder="Phone" required>
							</div>
							<div class="bt-form-group">
								<input class="bt-input" type="text" name="rate_mode" placeholder="Send your rates through courier/ by post/ Fax No./ E-mails">
							</div>
							<div class="bt-form-group bt-form-group--full">
								<textarea class="bt-textarea" name="address" rows="4" placeholder="Address (optional)"></textarea>
							</div>
						</div>
						<button class="bt-btn bt-btn--pill" type="submit"><?php echo esc_html( $eq['btn_text'] ?? 'Submit Enquiry' ); ?></button>
						<div class="bt-form-status" role="status" aria-live="polite"></div>
					</form>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
