<?php
defined( 'ABSPATH' ) || exit;
get_header();
$wl_m = wl( 'merk' );
?>
<section class="pagina-kop">
 <div class="wrap">
  <h1>Over <?php echo esc_html( $wl_m ); ?></h1>
  <p>Er staan in Nederland honderdduizenden laadpalen bij huizen. Als er een stuk gaat, weet bijna niemand wie hij moet bellen. Daarvoor is <?php echo esc_html( $wl_m ); ?>.</p>
 </div>
</section>
<section class="blok">
 <div class="wrap twee-kol">
  <div class="tekst">
   <h2 style="margin-top:0">Wat we doen</h2>
   <p>We nemen aanvragen aan van mensen bij wie de laadpaal het niet meer doet, en leggen die voor aan een zelfstandige installateur uit hun regio. We spreken met elke installateur af dat hij snel terugbelt, zijn prijs vooraf noemt en eerlijk meldt welke klussen hij doet. Na afloop vragen we klanten wat ze hebben betaald, zodat we kunnen zien of die afspraken worden nagekomen.</p>
   <h2>Wat we niet doen</h2>
   <p>We repareren zelf geen laadpalen en we hebben geen monteurs in dienst. We zijn geen partij in de afspraak tussen jou en de installateur, en we ontvangen geen geld van jou. De installateur is verantwoordelijk voor zijn werk en voor de garantie daarop.</p>
   <p>We doen ook niet alsof we een bedrijf in jouw straat zijn. We werken in heel Nederland, voor zover we in een regio installateurs hebben gevonden.</p>
  </div>
  <div>
   <div class="kader">
    <h3>Gegevens</h3>
    <?php if ( wl( 'bedrijf' ) ) : ?>
     <p><?php echo esc_html( $wl_m ); ?> is een handelsnaam van <?php echo esc_html( wl( 'bedrijf' ) ); ?>.</p>
     <p style="margin:0">
      <?php echo wl( 'kvk' ) ? 'KvK ' . esc_html( wl( 'kvk' ) ) . '<br>' : ''; ?>
      <?php echo wl( 'adres' ) ? esc_html( wl( 'adres' ) ) . '<br>' : ''; ?>
      <?php echo wl( 'email' ) ? '<a href="mailto:' . esc_attr( wl( 'email' ) ) . '">' . esc_html( wl( 'email' ) ) . '</a><br>' : ''; ?>
      <?php echo wl( 'telefoon' ) ? esc_html( wl( 'telefoon' ) ) : ''; ?>
     </p>
    <?php else : ?>
     <p style="margin:0">Vragen over een aanvraag? Gebruik het <a href="<?php echo esc_url( home_url( '/aanvragen/' ) ); ?>">aanvraagformulier</a><?php echo wl( 'email' ) ? ' of mail naar <a href="mailto:' . esc_attr( wl( 'email' ) ) . '">' . esc_html( wl( 'email' ) ) . '</a>' : ''; ?>.</p>
    <?php endif; ?>
   </div>
  </div>
 </div>
</section>
<?php
get_template_part( 'delen/oproep' );
get_footer();
