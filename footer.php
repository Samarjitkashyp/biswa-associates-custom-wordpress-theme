<?php
/**
 * Footer template for biswathem.
 *
 * @package biswathem
 */

$ft = function_exists( 'biswathem_get_footer_options' ) ? biswathem_get_footer_options() : array();
$footer_bg = $ft['bg_image'] ?? biswathem_upload_url( '2025/04/hero-slider-2.jpg' );
$footer_logo = $ft['logo'] ?? biswathem_upload_url( '2025/04/3124db9a-b0d0-402d-a15f-df7ebe31b78d-1.jpg' );
$phone_tel = preg_replace( '/[^0-9+]/', '', $ft['phone'] ?? '+91-9101251559' );
?>
<footer class="bt-footer" style="--footer-bg: url('<?php echo esc_url( $footer_bg ); ?>');">
	<style>.bt-footer::before { background-image: var(--footer-bg); }</style>
	<div class="bt-footer-inner">
		<div class="bt-footer-grid">
			<!-- Column 1: Brand & Socials -->
			<div>
				<img class="bt-footer-logo" src="<?php echo esc_url( $footer_logo ); ?>" alt="<?php bloginfo( 'name' ); ?>">
				<p class="bt-footer-about">
					<?php echo nl2br( esc_html( $ft['about_text'] ?? '' ) ); ?>
				</p>
				<div class="bt-social-list">
					<?php if ( ! empty( $ft['facebook_url'] ) ) : ?>
						<a href="<?php echo esc_url( $ft['facebook_url'] ); ?>" aria-label="Facebook" title="Facebook" target="_blank" rel="noopener">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
						</a>
					<?php endif; ?>
					<?php if ( ! empty( $ft['twitter_url'] ) ) : ?>
						<a href="<?php echo esc_url( $ft['twitter_url'] ); ?>" aria-label="Twitter" title="Twitter" target="_blank" rel="noopener">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M22.46 6c-.77.35-1.6.58-2.46.69.88-.53 1.56-1.37 1.88-2.38-.83.5-1.75.85-2.72 1.05C18.37 4.5 17.26 4 16 4c-2.35 0-4.27 1.92-4.27 4.29 0 .34.04.67.11.98C8.28 9.09 5.11 7.38 3 4.79c-.37.63-.58 1.37-.58 2.15 0 1.49.75 2.81 1.91 3.56-.71 0-1.37-.2-1.95-.5v.03c0 2.08 1.48 3.82 3.44 4.21a4.22 4.22 0 0 1-1.93.07 4.28 4.28 0 0 0 4 2.98 8.521 8.521 0 0 1-5.33 1.84c-.34 0-.68-.02-1.02-.06C3.44 20.29 5.7 21 8.12 21 16 21 20.33 14.46 20.33 8.79c0-.19 0-.37-.01-.56.84-.6 1.56-1.36 2.14-2.23z"/></svg>
						</a>
					<?php endif; ?>
					<?php if ( ! empty( $ft['youtube_url'] ) ) : ?>
						<a href="<?php echo esc_url( $ft['youtube_url'] ); ?>" aria-label="YouTube" title="YouTube" target="_blank" rel="noopener">
							<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31.3 31.3 0 0 0 0 12a31.3 31.3 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31.3 31.3 0 0 0 24 12a31.3 31.3 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
						</a>
					<?php endif; ?>
				</div>
			</div>

			<!-- Column 2: Categories -->
			<div>
				<h4 class="bt-footer-title"><?php echo esc_html( $ft['col2_heading'] ?? 'Categories' ); ?></h4>
				<?php
				if ( has_nav_menu( 'footer_categories' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'footer_categories',
						'container'      => false,
						'menu_class'     => 'bt-footer-links',
						'depth'          => 1,
						'link_before'    => '&rsaquo; ',
					) );
				} else {
					?>
					<ul class="bt-footer-links">
						<li><a href="<?php echo esc_url( home_url( '/product-category/oem/fire-fighting-vehicle/' ) ); ?>">&rsaquo; Fire Fighting Vehicle</a></li>
						<li><a href="<?php echo esc_url( home_url( '/product-category/firefighting-equipments/' ) ); ?>">&rsaquo; Firefighting Equipments</a></li>
						<li><a href="<?php echo esc_url( home_url( '/product-category/forensic-kits-equipment/' ) ); ?>">&rsaquo; Forensic Kits &amp; Equipment</a></li>
						<li><a href="<?php echo esc_url( home_url( '/product-category/security-equipments/' ) ); ?>">&rsaquo; Security Equipments</a></li>
						<li><a href="<?php echo esc_url( home_url( '/product-category/others/' ) ); ?>">&rsaquo; Others</a></li>
					</ul>
					<?php
				}
				?>
			</div>

			<!-- Column 3: Important Links -->
			<div>
				<h4 class="bt-footer-title"><?php echo esc_html( $ft['col3_heading'] ?? 'Important Links' ); ?></h4>
				<?php
				if ( has_nav_menu( 'footer_links' ) ) {
					wp_nav_menu( array(
						'theme_location' => 'footer_links',
						'container'      => false,
						'menu_class'     => 'bt-footer-links',
						'depth'          => 1,
						'link_before'    => '&rsaquo; ',
					) );
				} else {
					?>
					<ul class="bt-footer-links">
						<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">&rsaquo; Home</a></li>
						<li><a href="<?php echo esc_url( home_url( '/all-products/' ) ); ?>">&rsaquo; All Products</a></li>
						<li><a href="<?php echo esc_url( home_url( '/all-recent-projects/' ) ); ?>">&rsaquo; Industries Served</a></li>
						<li><a href="<?php echo esc_url( home_url( '/enquiry/' ) ); ?>">&rsaquo; Enquiry</a></li>
						<li><a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">&rsaquo; Contact Us</a></li>
					</ul>
					<?php
				}
				?>
			</div>

			<!-- Column 4: Contact Map -->
			<div>
				<h4 class="bt-footer-title"><?php echo esc_html( $ft['col4_heading'] ?? 'Contact' ); ?></h4>
				<div class="bt-footer-map">
					<iframe
						loading="lazy"
						src="<?php echo esc_url( $ft['map_embed_url'] ?? '' ); ?>"
						title="Biswa Associates & Industries Guwahati"
						aria-label="Biswa Associates & Industries Guwahati"></iframe>
				</div>
			</div>
		</div>

		<div class="bt-footer-bottom">
			<div>
				<?php echo wp_kses_post( $ft['copyright_html'] ?? '' ); ?>
			</div>
			<div class="bt-footer-contact-inline" style="color:#ffffff;">
				<span>
					<svg width="15" height="15" viewBox="0 0 24 24" fill="#ffffff" aria-hidden="true"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/></svg>
					<?php echo esc_html( $ft['location'] ?? 'Guwahati, Assam' ); ?>
				</span>
				<span>
					<svg width="15" height="15" viewBox="0 0 24 24" fill="#ffffff" aria-hidden="true"><path d="M6.62 10.79a15.05 15.05 0 0 0 6.59 6.59l2.2-2.2a1 1 0 0 1 1.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 0 1 1 1V20a1 1 0 0 1-1 1C10.61 21 3 13.39 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.46.57 3.58a1 1 0 0 1-.25 1.01l-2.2 2.2z"/></svg>
					<a href="tel:<?php echo esc_attr( $phone_tel ); ?>"><?php echo esc_html( $ft['phone'] ?? '+91-9101251559' ); ?></a>
				</span>
				<span>
					<svg width="15" height="15" viewBox="0 0 24 24" fill="#ffffff" aria-hidden="true"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4-8 5-8-5V6l8 5 8-5v2z"/></svg>
					<a href="mailto:<?php echo esc_attr( $ft['email'] ?? 'biswa_associates@yahoo.co.in' ); ?>"><?php echo esc_html( $ft['email'] ?? 'biswa_associates@yahoo.co.in' ); ?></a>
				</span>
			</div>
		</div>
	</div>
</footer>

<!-- Product Quick View Modal -->
<div id="bt-qv-modal" class="bt-qv-modal" aria-hidden="true" role="dialog" aria-modal="true">
	<div class="bt-qv-dialog">
		<button type="button" class="bt-qv-close" aria-label="Close">&times;</button>
		<div class="bt-qv-img-box">
			<img class="bt-qv-img" src="" alt="">
		</div>
		<div>
			<div class="bt-product-card-meta">
				<span class="bt-cat-label">Category:</span>
				<span class="bt-cat-pill bt-qv-cat"></span>
			</div>
			<h3 class="bt-product-card-title bt-qv-title" style="font-size:22px;"></h3>
			<p class="bt-product-card-desc bt-qv-desc" style="-webkit-line-clamp:unset;margin-bottom:20px;"></p>
			<a class="bt-product-card-btn bt-qv-link" href="#">
				<span>View Product</span>
				<span aria-hidden="true">&rarr;</span>
			</a>
		</div>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
