<?php
/**
 * Single Product Template with ACF Specifications Table & Get a Quote Form.
 *
 * @package biswathem
 */

get_header();
$hero_bg = biswathem_upload_url( '2025/04/hero-slider-2.jpg' );

while ( have_posts() ) :
	the_post();
	$product_id = get_the_ID();
	$thumb_url  = get_the_post_thumbnail_url( $product_id, 'large' ) ?: wc_placeholder_img_src( 'large' );
	$specs      = biswathem_get_product_specs( $product_id );
	$terms      = get_the_terms( $product_id, 'product_cat' );
?>
<main id="primary">
	<section class="bt-page-hero" style="background-image:url('<?php echo esc_url( $hero_bg ); ?>'); background-size:cover; background-position:center;">
		<div class="bt-page-hero-inner">
			<h1><?php the_title(); ?></h1>
			<div class="bt-breadcrumbs">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> &rsaquo;
				<a href="<?php echo esc_url( home_url( '/all-products/' ) ); ?>">All Products</a> &rsaquo;
				<?php the_title(); ?>
			</div>
		</div>
	</section>

	<section class="bt-single-product">
		<div class="bt-container">
			<div class="bt-single-product-top">
				<div class="bt-single-left-col">
					<div class="bt-product-gallery-box">
						<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php the_title_attribute(); ?>">
					</div>

					<div class="bt-quote-box" id="get-quote">
						<h2 class="bt-section-title" style="font-size:26px;">Get a Quote</h2>
						<?php
						if ( shortcode_exists( 'contact-form-7' ) ) {
							echo do_shortcode( '[contact-form-7 id="cb4fb7e" title="Quote Form"]' );
						} else {
							?>
							<form class="bt-ajax-form" method="post">
								<input type="hidden" name="form_type" value="product_quote">
								<input type="hidden" name="subject" value="Quote Request: <?php echo esc_attr( get_the_title() ); ?>">
								<div class="bt-form-group">
									<input class="bt-input" type="text" name="name" placeholder="Enter your name" required>
								</div>
								<div class="bt-form-group">
									<input class="bt-input" type="email" name="email" placeholder="Enter your email" required>
								</div>
								<div class="bt-form-group">
									<textarea class="bt-textarea" name="message" rows="4" placeholder="Put your query" required></textarea>
								</div>
								<button class="bt-btn bt-btn--pill" type="submit">Submit Quote Request</button>
								<div class="bt-form-status" role="status" aria-live="polite"></div>
							</form>
							<?php
						}
						?>
					</div>
				</div>

				<div class="bt-single-right-col">
					<?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
						<div class="bt-product-card-meta" style="margin-bottom:12px;">
							<span class="bt-cat-label">Category:</span>
							<a class="bt-single-cat-pill" href="<?php echo esc_url( get_term_link( $terms[0] ) ); ?>"><?php echo esc_html( $terms[0]->name ); ?></a>
						</div>
					<?php endif; ?>

					<h2 class="bt-section-title" style="font-size:32px;"><?php the_title(); ?></h2>

					<?php if ( get_the_content() ) : ?>
						<div style="margin-bottom:20px; color: var(--bt-navy-alt);">
							<?php the_content(); ?>
						</div>
					<?php endif; ?>

					<?php if ( ! empty( $specs ) ) : ?>
						<table class="bt-specs-table">
							<thead>
								<tr>
									<th>Specification</th>
									<th>Details</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $specs as $label => $value ) : ?>
									<tr>
										<th><?php echo esc_html( $label ); ?></th>
										<td><?php echo wp_kses_post( nl2br( $value ) ); ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</section>
</main>
<?php
endwhile;
get_footer();
