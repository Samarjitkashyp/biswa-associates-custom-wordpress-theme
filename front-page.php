<?php
/**
 * Front Page Template (Homepage) - exact parity with https://biswaassociates.com/demo/
 *
 * @package biswathem
 */

get_header();

$icon_badge  = biswathem_upload_url( '2025/04/download.png' );
$strip_logos = range( 1, 12 );
?>

<main id="primary">
	<!-- 1. Hero Slider (managed via [simple_hero_slider] shortcode) -->
	<?php
	if ( shortcode_exists( 'simple_hero_slider' ) ) {
		echo do_shortcode( '[simple_hero_slider]' );
	}
	?>

	<!-- 2. Overlapping Partner/Equipment Logos Strip -->
	<div class="bt-logos-strip">
		<div class="bt-logos-track">
			<?php for ( $repeat = 0; $repeat < 2; $repeat++ ) : ?>
				<?php foreach ( $strip_logos as $num ) : ?>
					<img src="<?php echo esc_url( biswathem_upload_url( "2025/04/{$num}.jpg" ) ); ?>" alt="Partner Equipment <?php echo esc_attr( $num ); ?>">
				<?php endforeach; ?>
			<?php endfor; ?>
		</div>
	</div>

	<!-- 3. About Us (Website Option -> Homepage -> Homepage Hero Section) -->
	<?php
	$hero_opt = biswathem_get_homepage_hero_options();
	$hero_btn_url = ( $hero_opt['btn_url'] && '/' === $hero_opt['btn_url'][0] ) ? home_url( $hero_opt['btn_url'] ) : $hero_opt['btn_url'];
	?>
	<section class="bt-about" id="about-us">
		<div class="bt-about-grid">
			<div>
				<div class="bt-badge">
					<img src="<?php echo esc_url( $icon_badge ); ?>" alt="">
					<span><?php echo esc_html( $hero_opt['badge_text'] ); ?></span>
				</div>
				<h2 class="bt-section-title"><?php echo esc_html( $hero_opt['heading'] ); ?></h2>
				<p class="bt-about-text">
					<?php echo nl2br( esc_html( $hero_opt['description'] ) ); ?>
				</p>

				<div class="bt-checklist-grid">
					<div class="bt-checklist-item">
						<svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
						<span><?php echo esc_html( $hero_opt['check_1'] ); ?></span>
					</div>
					<div class="bt-checklist-item">
						<svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
						<span><?php echo esc_html( $hero_opt['check_2'] ); ?></span>
					</div>
					<div class="bt-checklist-item">
						<svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
						<span><?php echo esc_html( $hero_opt['check_3'] ); ?></span>
					</div>
					<div class="bt-checklist-item">
						<svg viewBox="0 0 24 24"><path d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41z"/></svg>
						<span><?php echo esc_html( $hero_opt['check_4'] ); ?></span>
					</div>
				</div>

				<a class="bt-btn" href="<?php echo esc_url( $hero_btn_url ); ?>"><?php echo esc_html( $hero_opt['btn_text'] ); ?></a>
			</div>

			<div class="bt-about-image">
				<img src="<?php echo esc_url( $hero_opt['image_url'] ); ?>" alt="<?php echo esc_attr( $hero_opt['heading'] ); ?>">
			</div>
		</div>
	</section>

	<!-- 4. Authorised Distributors & Partners Band (Website Option -> Homepage -> Distributors) -->
	<?php $dist_opt = biswathem_get_distributors_options(); ?>
	<section class="bt-brands-band">
		<div class="bt-brands-grid">
			<div>
				<h2 class="bt-brands-heading"><?php echo esc_html( $dist_opt['dist_heading'] ); ?></h2>
				<div class="bt-brands-logos">
					<?php foreach ( $dist_opt['dist_logos'] as $logo ) : ?>
						<img src="<?php echo esc_url( $logo['url'] ); ?>" alt="<?php echo esc_attr( $logo['alt'] ); ?>">
					<?php endforeach; ?>
				</div>
			</div>
			<div class="bt-brands-col--right">
				<h2 class="bt-brands-heading"><?php echo esc_html( $dist_opt['partners_heading'] ); ?></h2>
				<div class="bt-brands-logos">
					<?php foreach ( $dist_opt['partners_logos'] as $logo ) : ?>
						<img src="<?php echo esc_url( $logo['url'] ); ?>" alt="<?php echo esc_attr( $logo['alt'] ); ?>">
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</section>

	<!-- 5. Products and Services Carousel (Website Option -> Homepage -> Products & Services) -->
	<?php
	$prod_opt     = biswathem_get_products_section_options();
	$prod_btn_url = ( $prod_opt['btn_url'] && '/' === $prod_opt['btn_url'][0] ) ? home_url( $prod_opt['btn_url'] ) : $prod_opt['btn_url'];
	$orderby_map  = array(
		'date_desc' => array( 'date', 'DESC' ),
		'date_asc'  => array( 'date', 'ASC' ),
		'title_asc' => array( 'title', 'ASC' ),
		'rand'      => array( 'rand', 'DESC' ),
	);
	$sort_pair    = $orderby_map[ $prod_opt['sort'] ] ?? array( 'date', 'DESC' );
	?>
	<section class="bt-products-section">
		<div class="bt-section-header">
			<div>
				<div class="bt-badge bt-badge--lg">
					<img src="<?php echo esc_url( $icon_badge ); ?>" alt="">
					<span><?php echo esc_html( $prod_opt['badge_text'] ); ?></span>
				</div>
				<h2 class="bt-section-title" style="margin-bottom:0;"><?php echo esc_html( $prod_opt['heading'] ); ?></h2>
			</div>
			<a class="bt-btn bt-btn--pill" href="<?php echo esc_url( $prod_btn_url ); ?>"><?php echo esc_html( $prod_opt['btn_text'] ); ?></a>
		</div>

		<?php
		$products_query = new WP_Query( array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => (int) $prod_opt['count'],
			'orderby'        => $sort_pair[0],
			'order'          => $sort_pair[1],
		) );
		if ( $products_query->have_posts() ) :
		?>
			<div class="bt-carousel-wrap">
				<div class="bt-carousel-viewport">
					<div class="bt-carousel-track">
						<?php
						while ( $products_query->have_posts() ) :
							$products_query->the_post();
							get_template_part( 'template-parts/product-card' );
						endwhile;
						wp_reset_postdata();
						?>
					</div>
				</div>
				<button class="bt-carousel-btn bt-carousel-btn--prev" type="button" aria-label="Previous">&#10094;</button>
				<button class="bt-carousel-btn bt-carousel-btn--next" type="button" aria-label="Next">&#10095;</button>
				<div class="bt-carousel-dots">
					<?php for ( $i = 0; $i < 6; $i++ ) : ?>
						<button class="bt-carousel-dot<?php echo 0 === $i ? ' is-active' : ''; ?>" type="button" aria-label="Slide <?php echo esc_attr( $i + 1 ); ?>"></button>
					<?php endfor; ?>
				</div>
			</div>
		<?php endif; ?>
	</section>

	<!-- 6. Industries We Serve (Website Option -> Homepage -> Industries) -->
	<?php $ind_opt = biswathem_get_industries_options(); ?>
	<section class="bt-industries" style="--ind-bg: url('<?php echo esc_url( $ind_opt['bg_image'] ); ?>');">
		<style>.bt-industries::before { background-image: var(--ind-bg); }</style>
		<div class="bt-industries-inner">
			<div class="bt-badge bt-badge--lg" style="justify-content:center;">
				<span><?php echo esc_html( $ind_opt['badge_text'] ); ?></span>
			</div>
			<h2 class="bt-section-title bt-section-title--white"><?php echo esc_html( $ind_opt['heading'] ); ?></h2>

			<div class="bt-industries-grid">
				<?php foreach ( $ind_opt['items'] as $item ) :
					$card_class = 'bt-industry-card' . ( '1' === $item['featured'] ? ' is-featured' : '' );
					$item_url   = ! empty( $item['url'] ) ? ( '/' === $item['url'][0] ? home_url( $item['url'] ) : $item['url'] ) : '';
					?>
					<?php if ( $item_url ) : ?>
						<a class="<?php echo esc_attr( $card_class ); ?>" href="<?php echo esc_url( $item_url ); ?>">
					<?php else : ?>
						<div class="<?php echo esc_attr( $card_class ); ?>">
					<?php endif; ?>
							<?php if ( ! empty( $item['image'] ) ) : ?>
								<img src="<?php echo esc_url( $item['image'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>">
							<?php endif; ?>
							<h3><?php echo esc_html( $item['title'] ); ?></h3>
					<?php if ( $item_url ) : ?>
						</a>
					<?php else : ?>
						</div>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
		</div>
	</section>

	<!-- 7. Why Choose Us (Website Option -> Homepage -> Why Choose Us) -->
	<?php
	$why_opt     = biswathem_get_why_choose_options();
	$why_btn_url = ( $why_opt['btn_url'] && '/' === $why_opt['btn_url'][0] ) ? home_url( $why_opt['btn_url'] ) : $why_opt['btn_url'];
	?>
	<section class="bt-why">
		<div class="bt-why-grid">
			<div class="bt-why-img">
				<img src="<?php echo esc_url( $why_opt['image'] ); ?>" alt="<?php echo esc_attr( $why_opt['heading'] ); ?>">
			</div>
			<div>
				<div class="bt-badge">
					<img src="<?php echo esc_url( $icon_badge ); ?>" alt="">
					<span><?php echo esc_html( $why_opt['badge_text'] ); ?></span>
				</div>
				<h2 class="bt-section-title"><?php echo esc_html( $why_opt['heading'] ); ?></h2>
				<p class="bt-about-text" style="margin-bottom: 18px;">
					<?php echo nl2br( esc_html( $why_opt['description'] ) ); ?>
				</p>

				<div class="bt-why-features">
					<?php foreach ( $why_opt['features'] as $feat ) : ?>
						<div class="bt-why-feature">
							<img src="<?php echo esc_url( $feat['icon'] ); ?>" alt="">
							<h3><?php echo esc_html( $feat['title'] ); ?></h3>
						</div>
					<?php endforeach; ?>
				</div>

				<a class="bt-btn bt-btn--pill" href="<?php echo esc_url( $why_btn_url ); ?>"><?php echo esc_html( $why_opt['btn_text'] ); ?></a>
			</div>
		</div>
	</section>

	<!-- 8. Our Recent Projects (Website Option -> Homepage -> Case Studies) -->
	<?php
	$cs_opt     = biswathem_get_case_studies_options();
	$cs_btn_url = ( $cs_opt['btn_url'] && '/' === $cs_opt['btn_url'][0] ) ? home_url( $cs_opt['btn_url'] ) : $cs_opt['btn_url'];
	$cs_sort    = $orderby_map[ $cs_opt['sort'] ] ?? array( 'date', 'DESC' );
	?>
	<section class="bt-projects-section">
		<div class="bt-section-header">
			<div>
				<div class="bt-badge bt-badge--lg">
					<img src="<?php echo esc_url( $icon_badge ); ?>" alt="">
					<span><?php echo esc_html( $cs_opt['badge_text'] ); ?></span>
				</div>
				<h2 class="bt-section-title" style="margin-bottom:0;"><?php echo esc_html( $cs_opt['heading'] ); ?></h2>
			</div>
			<a class="bt-btn bt-btn--pill" href="<?php echo esc_url( $cs_btn_url ); ?>"><?php echo esc_html( $cs_opt['btn_text'] ); ?></a>
		</div>

		<?php
		$projects_query = new WP_Query( array(
			'post_type'      => 'recent-projects',
			'post_status'    => 'publish',
			'posts_per_page' => (int) $cs_opt['count'],
			'orderby'        => $cs_sort[0],
			'order'          => $cs_sort[1],
		) );
		if ( $projects_query->have_posts() ) :
		?>
			<div class="bt-projects-grid">
				<?php
				while ( $projects_query->have_posts() ) :
					$projects_query->the_post();
					get_template_part( 'template-parts/project-card' );
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		<?php endif; ?>
	</section>

	<!-- 9. Contact Us (Website Option -> Homepage -> Inquiries) -->
	<?php
	$inq_opt   = biswathem_get_inquiries_options();
	$phone_tel = preg_replace( '/[^0-9+]/', '', $inq_opt['phone'] );
	?>
	<section class="bt-contact-section" id="contact-section">
		<div class="bt-contact-grid">
			<div class="bt-contact-form-box">
				<div class="bt-badge">
					<img src="<?php echo esc_url( $icon_badge ); ?>" alt="">
					<span><?php echo esc_html( $inq_opt['badge_text'] ); ?></span>
				</div>
				<h2 class="bt-section-title"><?php echo esc_html( $inq_opt['heading'] ); ?></h2>

				<?php if ( ! empty( $inq_opt['cf7_shortcode'] ) ) : ?>
					<?php echo do_shortcode( $inq_opt['cf7_shortcode'] ); ?>
				<?php else : ?>
					<form class="bt-ajax-form" method="post">
						<input type="hidden" name="form_type" value="home_contact">
						<div class="bt-form-grid">
							<div class="bt-form-group">
								<input class="bt-input" type="text" name="name" placeholder="Your Name" required>
							</div>
							<div class="bt-form-group">
								<input class="bt-input" type="email" name="email" placeholder="Your Email" required>
							</div>
							<div class="bt-form-group">
								<input class="bt-input" type="tel" name="phone" placeholder="Phone Number">
							</div>
							<div class="bt-form-group">
								<input class="bt-input" type="text" name="subject" placeholder="Subject">
							</div>
							<div class="bt-form-group bt-form-group--full">
								<textarea class="bt-textarea" name="message" rows="4" placeholder="Message" required></textarea>
							</div>
						</div>
						<button class="bt-btn bt-btn--pill" type="submit"><?php echo esc_html( $inq_opt['btn_text'] ); ?></button>
						<div class="bt-form-status" role="status" aria-live="polite"></div>
					</form>
				<?php endif; ?>
			</div>

			<div class="bt-contact-info-card">
				<div>
					<h3><?php echo esc_html( $inq_opt['location_heading'] ); ?></h3>
					<p><?php echo esc_html( $inq_opt['location_text'] ); ?></p>
				</div>
				<div>
					<h3><?php echo esc_html( $inq_opt['details_heading'] ); ?></h3>
					<p>Call Us: <a href="tel:<?php echo esc_attr( $phone_tel ); ?>"><?php echo esc_html( $inq_opt['phone'] ); ?></a></p>
					<p>Email Us: <a href="mailto:<?php echo esc_attr( $inq_opt['email'] ); ?>"><?php echo esc_html( $inq_opt['email'] ); ?></a></p>
				</div>
				<div>
					<p><?php echo nl2br( esc_html( $inq_opt['hours_note'] ) ); ?></p>
				</div>
			</div>
		</div>
	</section>
</main>

<?php
get_footer();
