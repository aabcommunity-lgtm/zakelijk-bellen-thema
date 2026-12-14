<?php
defined( 'ABSPATH' ) || exit;
get_header();
$zb_s    = zb_storing();
$zb_b    = zb_bedrijf();
$zb_mail = zb( 'email' );
$zb_tel  = zb( 'telefoon' );
$zb_tijd = zb( 'service_tijd' );
?>
<main id="inhoud" class="stor">
 <div class="jur-kop">
  <div class="wrap">
   <h1>Storingen en onderhoud</h1>
   <p>Hier zie je of onze telefonie werkt, wanneer we onderhoud doen en wat je kunt doen als je zelf niet kunt bellen.</p>
  </div>
 </div>
 <div class="wrap stor-in">
  <div class="stand stand-<?php echo esc_attr( $zb_s['stand'] ); ?>" role="status">
   <span class="stand-ic" aria-hidden="true">
	<?php if ( 'ok' === $zb_s['stand'] ) : ?>
    <svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
	<?php elseif ( 'storing' === $zb_s['stand'] ) : ?>
    <svg viewBox="0 0 24 24"><path d="M12 7v7M12 17.5v.5"/></svg>
	<?php else : ?>
    <svg viewBox="0 0 24 24"><path d="M14.5 6.5a4 4 0 0 0-5.3 5.3L4 17l3 3 5.2-5.2a4 4 0 0 0 5.3-5.3L15 12l-3-3z"/></svg>
	<?php endif; ?>
   </span>
   <div>
    <h2><?php echo esc_html( $zb_s['kop'] ); ?></h2>
    <?php if ( $zb_s['tekst'] ) : ?><p><?php echo nl2br( esc_html( $zb_s['tekst'] ) ); ?></p><?php endif; ?>
   </div>
  </div>

  <div class="stor-rij">
   <section>
    <h2>Kun je zelf niet bellen?</h2>
    <p>Staat hierboven dat alles werkt, dan zit het meestal aan jouw kant. Loop deze punten na voordat je ons belt.</p>
    <ul class="vinkjes">
     <li>Heeft je telefoon of laptop internet? Open een willekeurige website om het te testen.</li>
     <li>Sluit de app helemaal af en open hem opnieuw.</li>
     <li>Werkt een bureautoestel niet, haal dan de stekker er tien seconden uit.</li>
     <li>Kijk in je omgeving of je lijn niet op dicht staat.</li>
    </ul>
    <p>Ligt je internet eruit, dan gaan gesprekken naar je mobiel of je voicemail, zoals je dat hebt ingesteld. Zo mis je geen klant.</p>
   </section>
   <section>
    <h2>Een storing melden</h2>
	<?php if ( $zb_tel || $zb_mail ) : ?>
    <p>Kom je er niet uit, of merk je iets wat hier nog niet staat? Laat het ons weten.</p>
    <p class="stor-contact">
     <?php if ( $zb_tel ) : ?><a href="<?php echo esc_url( zb_tel_link( $zb_tel ) ); ?>"><?php echo esc_html( $zb_tel ); ?></a><?php endif; ?>
     <?php if ( $zb_mail ) : ?><a href="mailto:<?php echo esc_attr( $zb_mail ); ?>"><?php echo esc_html( $zb_mail ); ?></a><?php endif; ?>
    </p>
	<?php else : ?>
    <p>Kom je er niet uit, of merk je iets wat hier nog niet staat? Meld het bij onze klantenservice.</p>
	<?php endif; ?>
    <?php if ( $zb_tijd ) : ?><p class="small">Bereikbaar: <?php echo esc_html( $zb_tijd ); ?></p><?php endif; ?>
    <p>Vertel erbij om welk nummer het gaat, sinds wanneer het speelt en of het bij bellen, gebeld worden of allebei is.</p>
   </section>
  </div>

  <section class="stor-112">
   <h2>112 bellen tijdens een storing</h2>
   <p>Bel 112 bij een storing altijd met je mobiele telefoon over het mobiele netwerk. Een bureautoestel en de app hebben internet nodig. Zeg bij elk gesprek met 112 eerst je adres, want bij bellen via internet ziet de meldkamer niet altijd waar je bent.</p>
  </section>

  <section class="stor-log">
   <h2>Eerdere meldingen</h2>
	<?php if ( $zb_s['log'] ) : ?>
   <ol>
	<?php foreach ( $zb_s['log'] as $zb_l ) : ?>
    <li><time><?php echo esc_html( $zb_l['datum'] ); ?></time><div><b><?php echo esc_html( $zb_l['titel'] ); ?></b><?php if ( $zb_l['tekst'] ) : ?><p><?php echo esc_html( $zb_l['tekst'] ); ?></p><?php endif; ?></div></li>
	<?php endforeach; ?>
   </ol>
	<?php else : ?>
   <p class="leeg">Er zijn nog geen meldingen geweest.</p>
	<?php endif; ?>
  </section>
  <?php if ( $zb_b['acm'] ) : ?><p class="small stor-acm"><?php echo esc_html( zb( 'merk' ) ); ?> staat als telecomaanbieder geregistreerd bij de Autoriteit Consument en Markt (ACM).</p><?php endif; ?>
 </div>
</main>
<?php
get_footer();
