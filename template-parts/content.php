<?php
/**
 * Template part for displaying posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Gaetan_Masson_2019
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry' ); ?>>
	<header class="entry__header">

	<?php 
	$post__logo = get_field('post__logo');

	if( !empty($post__logo) ): ?>

		<figure class="entry__logo">
			<img src="<?php echo esc_url( $post__logo['url'] ); ?>" alt="<?php echo esc_attr( $post__logo['alt'] ); ?>" />
		</figure>

	<?php endif;
	
	$post__type = get_field( 'post__type' );

	if( !empty($post__type) ) : ?>

		<p class="entry__type"><?php echo esc_html( $post__type ); ?></p>

	<?php endif;

	the_title( '<h1 class="entry__title">', '</h1>' );
	
	$the_excerpt = get_the_excerpt();

	if( !empty($the_excerpt) ) : ?>

		<p class="entry__excerpt"><?php echo esc_html( $the_excerpt ); ?></p>

	<?php endif; ?>

	</header><!-- .entry__header -->
	<div class="entry__meta-container">
		<div class="entry__meta-grid">
			<div class="entry__meta">

				<?php
				$post_id = get_the_ID();
				$post__role = get_field( 'post__role', $post_id );
				$post__length = get_field( 'post__length', $post_id );
				$post__team_size = get_field( 'post__team-size', $post_id );
				$post__scope = get_field( 'post__scope', $post_id );
				$post__focus = get_field( 'post__focus', $post_id );

				if( $post__role ):
				?>

				<div class="entry__meta-item">
					<span class="entry__meta-title">My role</span>
					<span class="entry__meta-content"><?php echo esc_html( $post__role ); ?></span>
				</div>

				<?php 
				endif;

				if( $post__length ):
				?>

				<div class="entry__meta-item">
					<span class="entry__meta-title">Duration</span>
					<span class="entry__meta-content"><?php echo esc_html( $post__length ); ?></span>
				</div>

				<?php 
				endif;

				if( $post__team_size ):
				?>

				<div class="entry__meta-item">
					<span class="entry__meta-title">Team size</span>
					<span class="entry__meta-content"><?php echo esc_html( $post__team_size ); ?></span>
				</div>

				<?php 
				endif;
				
				if( $post__scope ):
				?>

				<div class="entry__meta-item">
					<span class="entry__meta-title">Scope</span>
					<span class="entry__meta-content"><?php echo esc_html( $post__scope ); ?></span>
				</div>

				<?php 
				endif;

				if( $post__focus ):
				?>

				<div class="entry__meta-item">
					<span class="entry__meta-title">Focus</span>
					<span class="entry__meta-content"><?php echo esc_html( $post__focus ); ?></span>
				</div>

				<?php 
				endif;
				?>
			</div>
		</div>
	</div>
	<div class="entry__content-container">
		<div class="entry__content-grid">
			<div class="entry__content">

				<?php
				the_content( sprintf(
					wp_kses(
						/* translators: %s: Name of current post. Only visible to screen readers */
						__( 'Continue reading<span class="screen-reader-text"> "%s"</span>', 'gaetan_masson_design' ),
						array(
							'span' => array(
								'class' => array(),
							),
						)
					),
					get_the_title()
				) );

				wp_link_pages( array(
					'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'gaetan_masson_design' ),
					'after'  => '</div>',
				) );
				?>
			</div>
		</div>
	</div><!-- .entry__content-container -->
</article><!-- #post-<?php the_ID(); ?> -->
