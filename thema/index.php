<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="pagina-kop"><div class="wrap smal"><h1><?php echo is_404() ? 'Deze pagina bestaat niet' : esc_html( wp_get_document_title() ); ?></h1></div></section>
<section class="blok"><div class="wrap smal tekst">
<?php
if ( is_404() ) :
	echo '<p>De pagina die je zoekt is er niet (meer). Ga naar de <a href="' . esc_url( home_url( '/' ) ) . '">startpagina</a> of <a href="' . esc_url( home_url( '/aanvragen/' ) ) . '">vraag meteen een reparatie aan</a>.</p>';
else :
	while ( have_posts() ) :
		the_post();
		echo '<h2><a href="' . esc_url( get_permalink() ) . '">' . esc_html( get_the_title() ) . '</a></h2>';
		the_excerpt();
	endwhile;
endif;
?>
</div></section>
<?php
get_footer();
