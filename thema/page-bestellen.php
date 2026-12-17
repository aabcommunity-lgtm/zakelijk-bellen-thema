<?php
defined( 'ABSPATH' ) || exit;
get_header();
$zb_klaar = isset( $_GET['klaar'] ); // phpcs:ignore
$zb_fout  = isset( $_GET['fout'] ); // phpcs:ignore
$zb_korting = (int) zb( 'jaarkorting' );
$zb_voorw = zb_pagina_url( 'voorwaarden' );
$zb_priv  = zb_pagina_url( 'privacy' );
?>
<main id="inhoud">
<?php if ( $zb_klaar ) : ?>
 <div class="wrap">
  <div class="done">
   <img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/wolk.svg' ) ); ?>" alt="" width="102" height="64">
   <h1 style="font-size:clamp(32px,4vw,44px)">Bedankt, je bestelling is binnen</h1>
   <p class="small" style="font-size:18px;max-width:32em">We zetten je nummer klaar en nemen contact met je op. Je krijgt een mail met je inloggegevens en hoe je de app installeert.</p>
   <a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Terug naar de homepage</a>
  </div>
 </div>
<?php else : ?>
 <form class="wrap order" id="bestel" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
  <input type="hidden" name="action" value="zb_bestellen">
  <?php wp_nonce_field( 'zb_bestellen', 'zb_nonce' ); ?>
  <input type="hidden" name="soort" id="i-soort" value="nieuw">
  <input type="hidden" name="nummer" id="i-nummer" value="">
  <input type="hidden" name="netnummer" id="i-netnummer" value="">
  <input type="hidden" name="periode" id="i-periode" value="m">
  <input type="hidden" name="aantal" id="i-aantal" value="1">
  <div class="zb-hp" aria-hidden="true"><label for="website">Website</label><input id="website" name="website" tabindex="-1" autocomplete="off"></div>
  <div>
   <div class="steps" id="steps"><span data-s="1"><i>1</i>Nummer</span><span data-s="2"><i>2</i>Pakket</span><span data-s="3"><i>3</i>Gegevens</span></div>
   <?php if ( $zb_fout ) : ?><p class="melding">Er ging iets mis met je bestelling. Controleer je gegevens en probeer het nog een keer.</p><?php endif; ?>

   <div class="stap on" data-s="1">
    <h1>Kies je nummer</h1>
    <p>Neem een nieuw nummer of houd het nummer dat je al hebt.</p>
    <div class="seg" role="group" aria-label="Soort nummer"><button type="button" aria-pressed="true" data-soort="nieuw">Nieuw nummer</button><button type="button" aria-pressed="false" data-soort="mee">Nummer meenemen</button></div>
    <div id="nieuw">
     <div class="zoek"><input id="zoek" placeholder="Zoek op plaats of netnummer, bijv. Breda of 076" aria-label="Zoek op plaats of netnummer" autocomplete="off"></div>
     <div class="regios" id="regio2" role="group" aria-label="Regio"></div>
     <div class="nrlist" id="nrlist"></div>
     <div id="geennr" hidden>
      <p class="small" style="margin:14px 0 12px;font-size:16px" id="geennr-t"></p>
      <div class="form"><label class="vol">Wensnummer (mag leeg)<input name="wens" id="wens" inputmode="numeric" placeholder="Bijv. iets met 1000 of je huisnummer"></label></div>
     </div>
    </div>
    <div id="mee" hidden>
     <div class="form">
      <label class="vol">Je huidige nummer<input name="oud" id="oud" inputmode="tel" placeholder="Bijv. 076 123 45 67"></label>
      <label class="vol">Bij welke aanbieder zit je nu?<input name="aanbieder" id="aanb" placeholder="Naam aanbieder"></label>
     </div>
     <p class="small" style="margin-top:12px">Het overzetten duurt meestal een paar werkdagen. Tot die tijd blijft je oude aansluiting gewoon werken.</p>
    </div>
    <div class="nav2"><a class="btn ghost" href="<?php echo esc_url( home_url( '/' ) ); ?>">Terug</a><button type="button" class="btn" data-next="2">Verder</button></div>
   </div>

   <div class="stap" data-s="2">
    <h2>Kies je pakket</h2>
    <p>Je kunt later altijd wisselen.</p>
    <?php if ( $zb_korting ) : ?>
    <div class="toggle" role="group" aria-label="Betaalperiode" style="margin-bottom:16px"><button type="button" aria-pressed="true" data-per="m">Per maand</button><button type="button" aria-pressed="false" data-per="j">Per jaar, <?php echo esc_html( $zb_korting ); ?>% korting</button></div>
    <?php endif; ?>
    <div class="keuze" id="keuze">
     <?php foreach ( zb_pakketten() as $zb_i => $zb_p ) : ?>
     <label><input type="radio" name="pakket" value="<?php echo esc_attr( $zb_p['id'] ); ?>"<?php checked( $zb_p['hot'] || ( 0 === $zb_i && ! array_filter( array_column( zb_pakketten(), 'hot' ) ) ) ); ?>><span><b><?php echo esc_html( $zb_p['naam'] ); ?></b><em><?php echo esc_html( $zb_p['wie'] ); ?></em></span><span class="p" data-prijs="<?php echo esc_attr( $zb_p['prijs'] ); ?>"><?php echo esc_html( zb_eur( $zb_p['prijs'] ) ); ?></span></label>
     <?php endforeach; ?>
    </div>
    <div class="teller"><span style="font-weight:600">Aantal gebruikers</span><button type="button" data-n="-1" aria-label="Minder">−</button><output id="n">1</output><button type="button" data-n="1" aria-label="Meer">+</button></div>
    <div class="nav2"><button type="button" class="btn ghost" data-next="1">Terug</button><button type="button" class="btn" data-next="3">Verder</button></div>
   </div>

   <div class="stap" data-s="3">
    <h2>Je gegevens</h2>
    <p>Hiermee maken we je account aan.</p>
    <div class="form">
     <label>Bedrijfsnaam<input name="bedrijf" id="f-bedrijf" required autocomplete="organization"></label>
     <label>KvK-nummer<input name="kvk" id="f-kvk" inputmode="numeric"></label>
     <label>Je naam<input name="naam" id="f-naam" required autocomplete="name"></label>
     <label>Telefoon<input name="tel" id="f-tel" type="tel" autocomplete="tel"></label>
     <label class="vol">E-mail<input name="mail" id="f-mail" type="email" required autocomplete="email"></label>
     <div class="vol nagaan" id="nagaan" aria-live="polite"></div>
     <?php if ( $zb_voorw ) : ?>
     <label class="vol vink"><input type="checkbox" required id="f-akkoord" name="akkoord" value="1"> <span>Ik ga akkoord met de <a href="<?php echo esc_url( $zb_voorw ); ?>" target="_blank" rel="noopener">algemene voorwaarden</a><?php if ( $zb_priv ) : ?> en heb de <a href="<?php echo esc_url( $zb_priv ); ?>" target="_blank" rel="noopener">privacyverklaring</a> gelezen<?php endif; ?>.</span></label>
     <?php endif; ?>
     <div class="nav2 vol"><button type="button" class="btn ghost" data-next="2">Terug</button><button class="btn" type="submit">Bestelling afronden</button></div>
     <p class="vol small hierna">Je rekent nu nog niets af. Na het afronden zetten we je nummer klaar en nemen we contact met je op. Daarna krijg je een mail met je inloggegevens en de uitleg voor de app.</p>
    </div>
   </div>
  </div>
  <aside class="sum" id="sum" aria-live="polite"></aside>
 </form>
<?php endif; ?>
</main>
<?php
get_footer();
