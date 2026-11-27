<?php
/**
 * Contact Us Page Template (slug: contact-us).
 * Dynamic via Website Option -> Contact Page (Hero Section + Get In Touch).
 *
 * @package biswathem
 */

get_header();
$cp         = function_exists( 'biswathem_get_contact_page_options' ) ? biswathem_get_contact_page_options() : array();
$hero_bg    = $cp['hero_bg'] ?? biswathem_upload_url( '2025/04/hero-slider-2.jpg' );
$icon_badge = biswathem_upload_url( '2025/04/download.png' );
$phone_tel  = preg_replace( '/[^0-9+]/', '', $cp['phone'] ?? '+91-9101251559' );
$ov_hex     = ltrim( $cp['overlay_color'] ?? '#101840', '#' );
$ov_alpha   = max( 0, min( 100, (int) ( $cp['overlay_opacity'] ?? 65 ) ) ) / 100;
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
			<h1><?php echo esc_html( $cp['hero_title'] ?? 'Contact Us' ); ?></h1>
			<div class="bt-breadcrumbs">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> &rsaquo; <?php echo esc_html( $cp['breadcrumb_label'] ?? 'Contact Us' ); ?>
			</div>
		</div>
	</section>

	<section class="bt-contact-section">
		<div class="bt-container">
			<div class="bt-contact-grid">
				<div class="bt-contact-form-box">
					<div class="bt-badge">
						<img src="<?php echo esc_url( $icon_badge ); ?>" alt="">
						<span><?php echo esc_html( $cp['badge_text'] ?? 'Get In Touch' ); ?></span>
					</div>
					<h2 class="bt-section-title"><?php echo esc_html( $cp['heading'] ?? 'Contact Us' ); ?></h2>

					<?php if ( ! empty( $cp['cf7_shortcode'] ) ) : ?>
						<?php echo do_shortcode( $cp['cf7_shortcode'] ); ?>
					<?php else : ?>
						<form class="bt-ajax-form" method="post">
							<input type="hidden" name="form_type" value="contact_page">
							<input type="hidden" name="subject" value="Contact Us Page Inquiry">
							<div class="bt-form-group">
								<input class="bt-input" type="text" name="name" placeholder="Your name" required>
							</div>
							<div class="bt-form-group">
								<input class="bt-input" type="email" name="email" placeholder="Your email" required>
							</div>
							<div class="bt-form-group">
								<textarea class="bt-textarea" name="message" rows="5" placeholder="Your Message" required></textarea>
							</div>
							<button class="bt-btn bt-btn--pill" type="submit"><?php echo esc_html( $cp['btn_text'] ?? 'Send Message' ); ?></button>
							<div class="bt-form-status" role="status" aria-live="polite"></div>
						</form>
					<?php endif; ?>
				</div>

				<div class="bt-contact-info-card">
					<div>
						<h3><?php echo esc_html( $cp['location_heading'] ?? 'Our Location' ); ?></h3>
						<p><?php echo esc_html( $cp['location_text'] ?? 'House No.-14, Tarun Nagar, Guwahati, Assam 781005' ); ?></p>
					</div>
					<div>
						<h3><?php echo esc_html( $cp['call_heading'] ?? 'Call Us' ); ?></h3>
						<p><a href="tel:<?php echo esc_attr( $phone_tel ); ?>"><?php echo esc_html( $cp['phone'] ?? '+91-9101251559' ); ?></a></p>
					</div>
					<div>
						<h3><?php echo esc_html( $cp['email_heading'] ?? 'Email Us' ); ?></h3>
						<p><a href="mailto:<?php echo esc_attr( $cp['email'] ?? 'biswa_associates@yahoo.co.in' ); ?>"><?php echo esc_html( $cp['email'] ?? 'biswa_associates@yahoo.co.in' ); ?></a></p>
					</div>
					<div>
						<h3><?php echo esc_html( $cp['hours_heading'] ?? 'Working Hours' ); ?></h3>
						<p><?php echo esc_html( $cp['hours_text'] ?? 'Everyday, 09:00AM – 04:00PM' ); ?></p>
					</div>
				</div>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
