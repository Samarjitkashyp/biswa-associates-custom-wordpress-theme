<?php
/**
 * Single Recent Project Template.
 *
 * @package biswathem
 */

get_header();
$hero_bg = biswathem_upload_url( '2025/04/hero-slider-2.jpg' );

while ( have_posts() ) :
	the_post();
	$gallery = function_exists( 'get_field' ) ? get_field( 'projects_gallery' ) : array();
?>
<main id="primary">
	<section class="bt-page-hero" style="background-image:url('<?php echo esc_url( $hero_bg ); ?>'); background-size:cover; background-position:center;">
		<div class="bt-page-hero-inner">
			<h1><?php the_title(); ?></h1>
			<div class="bt-breadcrumbs">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> &rsaquo;
				<a href="<?php echo esc_url( home_url( '/all-recent-projects/' ) ); ?>">All Recent Projects</a> &rsaquo;
				<?php the_title(); ?>
			</div>
		</div>
	</section>

	<section class="bt-about">
		<div class="bt-container">
			<?php if ( has_post_thumbnail() ) : ?>
				<div style="margin-bottom:28px;">
					<?php the_post_thumbnail( 'large', array( 'style' => 'border-radius:10px; max-height:460px; width:100%; object-fit:cover;' ) ); ?>
				</div>
			<?php endif; ?>

			<div class="bt-about-text">
				<?php the_content(); ?>
			</div>

			<?php if ( is_array( $gallery ) && ! empty( $gallery ) ) : ?>
				<h2 class="bt-section-title" style="font-size:28px; margin-top:36px;">Project Gallery</h2>
				<div class="bt-projects-grid">
					<?php foreach ( $gallery as $img ) :
						$img_url = is_array( $img ) ? ( $img['url'] ?? '' ) : wp_get_attachment_url( $img );
						if ( ! $img_url ) continue;
						?>
						<div class="bt-project-card" style="padding:10px;">
							<img class="bt-project-card-img" src="<?php echo esc_url( $img_url ); ?>" alt="<?php the_title_attribute(); ?>" style="margin-bottom:0;">
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</section>
</main>
<?php
endwhile;
get_footer();
