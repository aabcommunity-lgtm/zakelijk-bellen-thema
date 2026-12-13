<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="pagina-kop" style="padding:96px 0">
 <div class="wrap bedankt-in">
  <?php echo wl_ring( 'vol' ); // phpcs:ignore ?>
  <div>
   <h1>Je aanvraag is binnen</h1>
   <p>We leggen hem nu voor aan een installateur bij jou in de buurt. Neemt hij hem aan, dan belt hij je zelf, met zijn naam en een prijs. Houd je telefoon bij de hand; het nummer kan onbekend voor je zijn.</p>
  </div>
 </div>
</section>
<section class="blok">
 <div class="wrap twee-kol">
  <div class="tekst">
   <h2 style="margin-top:0">In de tussentijd</h2>
   <p>Laat de groep van de laadpaal uit als de aardlek steeds afschakelt of als je iets ruikt of ziet smelten. Heb je nog een foto van de melding of de meterkast? Die kun je straks aan de installateur laten zien.</p>
  </div>
  <div class="kader">
   <h3>Belt er niemand?</h3>
   <p style="margin:0">Dan hebben we nog geen installateur gevonden die op korte termijn kan. <?php if ( wl( 'email' ) ) : ?>Mail ons gerust op <a href="mailto:<?php echo esc_attr( wl( 'email' ) ); ?>"><?php echo esc_html( wl( 'email' ) ); ?></a>, dan kijken we wat er kan.<?php endif; ?></p>
  </div>
 </div>
</section>
<?php
get_footer();
