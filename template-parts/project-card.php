<?php
/**
 * Recent Project Card Template Part (matches loop-283).
 *
 * @package biswathem
 */

$proj_id   = get_the_ID();
$thumb_url = get_the_post_thumbnail_url( $proj_id, 'medium_large' );
if ( ! $thumb_url ) {
	$thumb_url = biswathem_upload_url( '2025/04/police-fir.jpg' );
}
?>
<article class="bt-project-card">
	<a href="<?php the_permalink(); ?>">
		<img class="bt-project-card-img" src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php the_title_attribute(); ?>" loading="lazy">
	</a>
	<div class="bt-project-meta">
		<span>
			<svg viewBox="0 0 24 24"><path d="M12 12c2.7 0 5-2.3 5-5s-2.3-5-5-5-5 2.3-5 5 2.3 5 5 5zm0 2c-3.3 0-10 1.7-10 5v3h20v-3c0-3.3-6.7-5-10-5z"/></svg>
			admin
		</span>
		<span>
			<svg viewBox="0 0 24 24"><path d="M10 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V8c0-1.1-.9-2-2-2h-8l-2-2z"/></svg>
			Industries
		</span>
	</div>
	<h3 class="bt-project-card-title">
		<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
	</h3>
	<p class="bt-project-card-excerpt">
		<?php echo esc_html( wp_trim_words( get_the_excerpt() ?: get_the_content(), 18, '...' ) ); ?>
	</p>
</article>
