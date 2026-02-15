<?php
/**
 * Template part for displaying author Meta
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package Chromax
 */

$chromax_author_data 	   = get_the_author_meta( 'description' );
$chromax_active_author_id  = get_the_author_meta( 'ID' );
$chromax_active_user_id    = is_user_logged_in() ? wp_get_current_user()->ID : false;
?>
<article id="author" class="author-details">
	<div class="media">
		<div class="auth-mata">
			<?php echo get_avatar( get_the_author_meta('ID'), 200); ?>
		</div>
		<div class="media-body author-meta-det">
			<h5><?php the_author_link(); ?></h5>
			<p>
				<?php 
					if ( '' === $chromax_author_data ) {
						if ( $chromax_active_user_id && $chromax_active_author_id === $chromax_active_user_id ) {

							// Translators: %1$s: <a> tag. %2$s: </a>.
							printf( wp_kses_post( __( 'You haven&rsquo;t entered your Biographical Information yet. %1$sEdit your Profile%2$s now.', 'chromax-pro' ) ), '<a href="' . esc_url( get_edit_user_link( $chromax_active_user_id ) ) . '">', '</a>' );
						}
					}else{
						echo wp_kses_post( $chromax_author_data ); 
					}
				?>
			</p>
		</div>
	</div>
</article>