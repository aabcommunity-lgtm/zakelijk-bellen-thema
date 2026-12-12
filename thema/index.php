<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="inhoud" class="tekst">
 <div class="wrap">
<?php if ( is_404() ) : ?>
  <h1>Deze pagina bestaat niet</h1>
  <p>Misschien is de pagina verplaatst. Ga naar de <a href="<?php echo esc_url( home_url( '/' ) ); ?>">homepage</a> of <a href="<?php echo esc_url( home_url( '/bestellen/' ) ); ?>">kies meteen een nummer</a>.</p>
<?php else : ?>
	<?php while ( have_posts() ) : the_post(); ?>
  <h1><?php the_title(); ?></h1>
  <div class="inhoud"><?php the_content(); ?></div>
	<?php endwhile; ?>
<?php endif; ?>
 </div>
</main>
<?php
get_footer();
