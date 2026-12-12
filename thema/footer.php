<?php
defined( 'ABSPATH' ) || exit;
$zb_home = is_front_page() ? '' : home_url( '/' );
$zb_tel  = zb( 'telefoon' );
$zb_mail = zb( 'email' );
$zb_inlog = zb( 'inlog_url' );
$zb_pag  = array_filter( array(
	'Contact'     => zb_pagina_url( 'contact' ),
	'Voorwaarden' => zb_pagina_url( 'voorwaarden' ),
	'Privacy'     => zb_pagina_url( 'privacy' ) ?: get_privacy_policy_url(),
) );
?>
<footer>
 <div class="wrap">
  <div class="cols">
   <div>
    <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/wolk.png' ) ); ?>" alt="" width="54" height="34" loading="lazy"><span><?php echo zb_merk_html(); // phpcs:ignore ?></span></a>
    <p style="margin-top:12px;max-width:26em">Zakelijk bellen voor zzp'ers en kleine bedrijven. Vast nummer op mobiel, laptop en bureau.</p>
   </div>
   <div><h4>Product</h4><a href="<?php echo esc_url( $zb_home ); ?>#hoe">Hoe het werkt</a><a href="<?php echo esc_url( $zb_home ); ?>#functies">Mogelijkheden</a><a href="<?php echo esc_url( $zb_home ); ?>#tarieven">Tarieven</a><a href="<?php echo esc_url( home_url( '/bestellen/' ) ); ?>">Nummer kiezen</a></div>
   <div><h4>Hulp</h4><a href="<?php echo esc_url( $zb_home ); ?>#vragen">Vragen</a><a href="<?php echo esc_url( $zb_home ); ?>#service">Installatie</a><?php if ( $zb_inlog ) : ?><a href="<?php echo esc_url( $zb_inlog ); ?>">Inloggen</a><?php endif; ?></div>
   <?php if ( $zb_tel || $zb_mail || $zb_pag ) : ?><div><h4>Contact</h4>
    <?php if ( $zb_tel ) : ?><a href="<?php echo esc_url( zb_tel_link( $zb_tel ) ); ?>"><?php echo esc_html( $zb_tel ); ?></a><?php endif; ?>
    <?php if ( $zb_mail ) : ?><a href="mailto:<?php echo esc_attr( $zb_mail ); ?>"><?php echo esc_html( $zb_mail ); ?></a><?php endif; ?>
    <?php foreach ( $zb_pag as $zb_t => $zb_u ) : ?><a href="<?php echo esc_url( $zb_u ); ?>"><?php echo esc_html( $zb_t ); ?></a><?php endforeach; ?>
   </div><?php endif; ?>
  </div>
  <div class="onder"><span>© <?php echo esc_html( gmdate( 'Y' ) . ' ' . zb( 'merk' ) ); ?></span><span>Alle prijzen excl. btw</span></div>
 </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
