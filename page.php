<?php
/**
 * Default Page Template.
 *
 * @package biswathem
 */

get_header();
$hero_bg = biswathem_upload_url( '2025/04/hero-slider-2.jpg' );
?>
<main id="primary">
	<section class="bt-page-hero" style="background-image:url('<?php echo esc_url( $hero_bg ); ?>'); background-size:cover; background-position:center;">
		<div class="bt-page-hero-inner">
			<h1><?php the_title(); ?></h1>
			<div class="bt-breadcrumbs">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> &rsaquo; <?php the_title(); ?>
			</div>
		</div>
	</section>

	<section class="bt-about">
		<div class="bt-container">
			<?php
			while ( have_posts() ) :
				the_post();
				the_content();
			endwhile;
			?>
		</div>
	</section>
</main>
<?php
get_footer();
