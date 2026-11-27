<?php
/**
 * WooCommerce Product Archive & Category Template.
 *
 * @package biswathem
 */

get_header();
$hero_bg      = biswathem_upload_url( '2025/04/hero-slider-2.jpg' );
$current_term = is_tax( 'product_cat' ) ? get_queried_object() : null;
$page_title   = $current_term ? $current_term->name : 'All Products';
$search_q     = isset( $_GET['s_prod'] ) ? sanitize_text_field( wp_unslash( $_GET['s_prod'] ) ) : '';
?>
<main id="primary">
	<section class="bt-page-hero" style="background-image:url('<?php echo esc_url( $hero_bg ); ?>'); background-size:cover; background-position:center;">
		<div class="bt-page-hero-inner">
			<h1><?php echo esc_html( $page_title ); ?></h1>
			<div class="bt-breadcrumbs">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> &rsaquo;
				<a href="<?php echo esc_url( home_url( '/all-products/' ) ); ?>">Products</a>
				<?php if ( $current_term ) : ?>
					&rsaquo; <?php echo esc_html( $current_term->name ); ?>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<section class="bt-shop-section">
		<div class="bt-shop-layout">
			<aside class="bt-shop-sidebar">
				<h2 class="bt-sidebar-title">Product Categories</h2>
				<ul class="bt-cat-list">
					<li class="<?php echo ! $current_term ? 'is-active' : ''; ?>">
						<a href="<?php echo esc_url( home_url( '/all-products/' ) ); ?>">
							<span>All Products</span>
						</a>
					</li>
					<?php
					$parent_cats = get_terms( array(
						'taxonomy'   => 'product_cat',
						'hide_empty' => true,
						'parent'     => 0,
					) );
					if ( ! empty( $parent_cats ) && ! is_wp_error( $parent_cats ) ) :
						foreach ( $parent_cats as $cat ) :
							$is_active = $current_term && (int) $current_term->term_id === (int) $cat->term_id;
							$children  = get_terms( array(
								'taxonomy'   => 'product_cat',
								'hide_empty' => true,
								'parent'     => $cat->term_id,
							) );
							?>
							<li class="<?php echo $is_active ? 'is-active' : ''; ?>">
								<a href="<?php echo esc_url( get_term_link( $cat ) ); ?>">
									<span><?php echo esc_html( $cat->name ); ?></span>
									<span>(<?php echo esc_html( $cat->count ); ?>)</span>
								</a>
								<?php if ( ! empty( $children ) && ! is_wp_error( $children ) ) : ?>
									<ul class="bt-cat-children">
										<?php foreach ( $children as $child ) : ?>
											<li class="<?php echo ( $current_term && (int) $current_term->term_id === (int) $child->term_id ) ? 'is-active' : ''; ?>">
												<a href="<?php echo esc_url( get_term_link( $child ) ); ?>">
													<span><?php echo esc_html( $child->name ); ?></span>
													<span>(<?php echo esc_html( $child->count ); ?>)</span>
												</a>
											</li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</li>
						<?php endforeach;
					endif;
					?>
				</ul>
			</aside>

			<div>
				<?php
				$paged = max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) );
				$args  = array(
					'post_type'      => 'product',
					'post_status'    => 'publish',
					'posts_per_page' => 12,
					'paged'          => $paged,
				);
				if ( $current_term ) {
					$args['tax_query'] = array(
						array(
							'taxonomy' => 'product_cat',
							'field'    => 'term_id',
							'terms'    => $current_term->term_id,
						),
					);
				}
				if ( $search_q ) {
					$args['s'] = $search_q;
				}
				$shop_query = new WP_Query( $args );
				if ( $shop_query->have_posts() ) :
				?>
					<div class="bt-shop-grid">
						<?php
						while ( $shop_query->have_posts() ) :
							$shop_query->the_post();
							get_template_part( 'template-parts/product-card' );
						endwhile;
						?>
					</div>
					<div class="bt-pagination">
						<?php
						echo paginate_links( array(
							'total'     => $shop_query->max_num_pages,
							'current'   => $paged,
							'prev_text' => '&laquo; Prev',
							'next_text' => 'Next &raquo;',
						) );
						?>
					</div>
					<?php wp_reset_postdata(); ?>
				<?php else : ?>
					<div class="bt-empty-state">
						<div class="bt-empty-state-icon" aria-hidden="true">
							<svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
								<circle cx="11" cy="11" r="8"></circle>
								<line x1="21" y1="21" x2="16.65" y2="16.65"></line>
								<line x1="8" y1="11" x2="14" y2="11"></line>
							</svg>
						</div>
						<h3>No Products Found</h3>
						<p>We couldn&rsquo;t find any equipment in this category<?php echo $search_q ? ' matching &ldquo;' . esc_html( $search_q ) . '&rdquo;' : ''; ?>.</p>
						<a class="bt-product-card-btn" href="<?php echo esc_url( home_url( '/all-products/' ) ); ?>">
							<span>View All Products</span>
							<span aria-hidden="true">&rarr;</span>
						</a>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
