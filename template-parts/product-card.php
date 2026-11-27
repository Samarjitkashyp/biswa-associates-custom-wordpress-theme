<?php
/**
 * Product Card Template Part (Modern rounded card with Quick View, Category pill, Short Desc, Pill CTA).
 *
 * @package biswathem
 */

$product_id = get_the_ID();
$thumb_url  = get_the_post_thumbnail_url( $product_id, 'medium_large' );
if ( ! $thumb_url ) {
	$thumb_url = wc_placeholder_img_src( 'medium' );
}
$terms    = get_the_terms( $product_id, 'product_cat' );
$cat_name = 'Equipment';
$cat_link = home_url( '/all-products/' );
if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) {
	$primary_term = $terms[0];
	$cat_name     = $primary_term->name;
	$term_link    = get_term_link( $primary_term );
	if ( ! is_wp_error( $term_link ) ) {
		$cat_link = $term_link;
	}
}
$raw_desc   = get_the_excerpt() ?: wp_strip_all_tags( get_the_content() );
$short_desc = $raw_desc ? wp_trim_words( $raw_desc, 11, '...' ) : 'Certified safety, firefighting & tactical equipment.';
?>
<article class="bt-product-card">
	<div>
		<div class="bt-product-card-media">
			<a href="<?php the_permalink(); ?>">
				<img class="bt-product-card-img" src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
			</a>
			<button
				type="button"
				class="bt-quick-view-btn"
				data-title="<?php echo esc_attr( get_the_title() ); ?>"
				data-cat="<?php echo esc_attr( $cat_name ); ?>"
				data-img="<?php echo esc_url( $thumb_url ); ?>"
				data-desc="<?php echo esc_attr( $short_desc ); ?>"
				data-url="<?php echo esc_url( get_permalink() ); ?>"
				aria-label="<?php esc_attr_e( 'Quick View', 'biswathem' ); ?>"
			>
				<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
					<path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
					<circle cx="12" cy="12" r="3"></circle>
				</svg>
				<span>Quick View</span>
			</button>
		</div>

		<div class="bt-product-card-meta">
			<span class="bt-cat-label">Category:</span>
			<a class="bt-cat-pill" href="<?php echo esc_url( $cat_link ); ?>"><?php echo esc_html( $cat_name ); ?></a>
		</div>

		<h3 class="bt-product-card-title">
			<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
		</h3>

		<p class="bt-product-card-desc"><?php echo esc_html( $short_desc ); ?></p>
	</div>

	<div class="bt-product-card-footer">
		<a class="bt-product-card-btn" href="<?php the_permalink(); ?>">
			<span>View Product</span>
			<span aria-hidden="true">&rarr;</span>
		</a>
	</div>
</article>
