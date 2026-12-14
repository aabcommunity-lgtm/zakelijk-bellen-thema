<?php
defined( 'ABSPATH' ) || exit;
get_header();
$zb_p = zb_vaste_pagina();
$zb_j = zb_juridisch( $zb_p['slug'] );
$zb_b = zb_bedrijf();
$zb_m = zb( 'email' );
$zb_t = zb( 'telefoon' );
?>
<main id="inhoud" class="jur">
 <div class="jur-kop">
  <div class="wrap">
   <h1><?php echo esc_html( $zb_p['titel'] ); ?></h1>
   <p><?php echo esc_html( $zb_j['intro'] ); ?></p>
  </div>
 </div>
 <div class="wrap jur-in">
  <nav class="jur-nav" aria-label="Op deze pagina">
   <p>Op deze pagina</p>
   <ol>
	<?php foreach ( $zb_j['delen'] as $zb_i => $zb_d ) : ?>
    <li><a href="#a<?php echo (int) $zb_i + 1; ?>"><?php echo esc_html( $zb_d[0] ); ?></a></li>
	<?php endforeach; ?>
   </ol>
  </nav>
  <div class="jur-tekst">
<?php if ( ! $zb_b['compleet'] ) : ?>
   <p class="concept"><b>Concept.</b> Deze tekst is nog niet definitief en geldt pas als onze bedrijfsgegevens hieronder staan.</p>
<?php endif; ?>
<?php foreach ( $zb_j['delen'] as $zb_i => $zb_d ) : ?>
   <section id="a<?php echo (int) $zb_i + 1; ?>">
    <h2><span><?php echo (int) $zb_i + 1; ?>.</span> <?php echo esc_html( $zb_d[0] ); ?></h2>
	<?php
	foreach ( $zb_d[1] as $zb_al ) :
		if ( is_array( $zb_al ) ) :
			?>
    <ul><?php foreach ( $zb_al as $zb_li ) : ?><li><?php echo wp_kses_post( $zb_li ); ?></li><?php endforeach; ?></ul>
		<?php else : ?>
    <p><?php echo wp_kses_post( $zb_al ); ?></p>
			<?php
		endif;
	endforeach;
	?>
   </section>
<?php endforeach; ?>
   <section class="jur-wie">
    <h2>Met wie je te maken hebt</h2>
    <p>
     <?php echo esc_html( zb( 'merk' ) ); ?><?php if ( $zb_b['naam'] && $zb_b['naam'] !== zb( 'merk' ) ) : ?> is een handelsnaam van <?php echo esc_html( $zb_b['naam'] ); ?><?php endif; ?><br>
     <?php foreach ( $zb_b['adres'] as $zb_r ) : ?><?php echo esc_html( $zb_r ); ?><br><?php endforeach; ?>
     <?php if ( $zb_b['kvk'] ) : ?>KvK <?php echo esc_html( $zb_b['kvk'] ); ?><br><?php endif; ?>
     <?php if ( $zb_b['btw'] ) : ?>Btw <?php echo esc_html( $zb_b['btw'] ); ?><br><?php endif; ?>
     <?php if ( $zb_m ) : ?><a href="mailto:<?php echo esc_attr( $zb_m ); ?>"><?php echo esc_html( $zb_m ); ?></a><br><?php endif; ?>
     <?php if ( $zb_t ) : ?><a href="<?php echo esc_url( zb_tel_link( $zb_t ) ); ?>"><?php echo esc_html( $zb_t ); ?></a><?php endif; ?>
    </p>
    <?php if ( $zb_b['acm'] ) : ?><p>We staan als telecomaanbieder geregistreerd bij de Autoriteit Consument en Markt (ACM).</p><?php endif; ?>
    <p class="small">Versie van december 2026</p>
   </section>
  </div>
 </div>
</main>
<?php
get_footer();
