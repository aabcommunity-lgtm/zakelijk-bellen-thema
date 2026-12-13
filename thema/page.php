<?php
defined( 'ABSPATH' ) || exit;
get_header();
while ( have_posts() ) :
	the_post();
	?>
	<section class="pagina-kop"><div class="wrap smal"><h1><?php the_title(); ?></h1></div></section>
	<section class="blok"><div class="wrap smal tekst"><?php the_content(); ?></div></section>
	<?php get_template_part( 'delen/oproep' ); ?>
	<?php
endwhile;
get_footer();
