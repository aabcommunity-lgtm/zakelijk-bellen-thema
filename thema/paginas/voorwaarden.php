<?php
defined( 'ABSPATH' ) || exit;
get_header();
$wl_m = wl( 'merk' );
$wl_w = wl( 'bedrijf' ) ? wl( 'bedrijf' ) . ( wl( 'kvk' ) ? ' (KvK ' . wl( 'kvk' ) . ')' : '' ) : $wl_m;
?>
<section class="pagina-kop"><div class="wrap smal"><h1>Voorwaarden</h1><p>Wat je van <?php echo esc_html( $wl_m ); ?> mag verwachten als je een aanvraag doet, en wat niet.</p></div></section>
<section class="blok"><div class="wrap smal tekst">
 <h2 style="margin-top:0">Wat <?php echo esc_html( $wl_m ); ?> is</h2>
 <p><?php echo esc_html( $wl_m ); ?> is een handelsnaam van <?php echo esc_html( $wl_w ); ?>. Via deze website kun je een aanvraag doen voor de reparatie van een laadpaal. Wij leggen die aanvraag voor aan een zelfstandige installateur. Wij voeren zelf geen reparaties uit.</p>

 <h2>De overeenkomst met de installateur</h2>
 <p>Als je met een installateur een afspraak maakt, sluit je een overeenkomst met die installateur, niet met ons. De installateur bepaalt zijn prijs, voert het werk uit en is verantwoordelijk voor de kwaliteit en de garantie. Op die overeenkomst zijn de voorwaarden van de installateur van toepassing. Klachten over het werk bespreek je eerst met hem. Kom je er samen niet uit, laat het ons dan weten; installateurs die zich niet aan onze afspraken houden, krijgen geen aanvragen meer.</p>

 <h2>Kosten</h2>
 <p>Een aanvraag doen is gratis en verplicht je tot niets. Je betaalt alleen de installateur, voor het werk dat je met hem afspreekt. De installateur betaalt ons een vast bedrag per uitgevoerde klus. Dat bedrag mag hij niet aan jou doorberekenen.</p>

 <h2>Wat we niet kunnen beloven</h2>
 <p>We doen ons best om voor elke aanvraag een installateur te vinden, maar dat lukt niet altijd, bijvoorbeeld als er in je regio niemand beschikbaar is of als het om een merk gaat waar onze installateurs niet mee werken. Je hebt dan geen kosten gemaakt.</p>
 <p>Omdat we geen partij zijn bij de reparatie, zijn we niet aansprakelijk voor schade door het werk van de installateur. Dat laat je recht onverlet om de installateur zelf aan te spreken.</p>

 <h2>Garantie van de fabrikant</h2>
 <p>Een reparatie door een ander bedrijf dan de fabrikant of zijn servicepartner kan de fabrieksgarantie op je laadpaal laten vervallen. Valt je paal nog onder garantie, neem dan eerst contact op met de leverancier.</p>

 <h2>Je gegevens</h2>
 <p>Hoe we met je gegevens omgaan, staat in de <a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>">privacyverklaring</a>.</p>

 <p class="klein">Laatst bijgewerkt: <?php echo esc_html( date_i18n( 'j F Y', filemtime( __FILE__ ) ) ); ?></p>
</div></section>
<?php
get_footer();
