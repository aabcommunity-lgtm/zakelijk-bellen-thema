<?php
defined( 'ABSPATH' ) || exit;
get_header();
$wl_m = wl( 'merk' );
?>
<section class="pagina-kop met-foto">
 <div class="wrap">
  <div>
   <h1>Zo werkt <?php echo esc_html( $wl_m ); ?></h1>
   <p><?php echo esc_html( $wl_m ); ?> brengt je in contact met een installateur die laadpalen repareert. Hieronder lees je wat wij doen, wat de installateur doet, en wat je kunt verwachten.</p>
  </div>
  <figure><?php echo wl_foto( 'laadkabel', 'Laadkabel met Type 2-stekker in de laadklep van een elektrische auto', '(min-width: 1060px) 520px, 100vw' ); // phpcs:ignore ?></figure>
 </div>
</section>

<section class="blok">
 <div class="wrap twee-kol">
  <div class="tekst">
   <h2 style="margin-top:0">Van aanvraag tot reparatie</h2>
   <div class="verloop">
    <p><b>Je vult het formulier in.</b> Merk, storing, adres en hoe we je kunnen bereiken. Een foto van de melding of de meterkast helpt.</p>
    <p><b>We leggen je aanvraag voor aan één installateur.</b> Iemand die in jouw postcodegebied werkt en ervaring heeft met laadpalen. Hij krijgt je gegevens pas als hij de aanvraag aanneemt. Doet hij dat niet binnen de afgesproken tijd, dan gaat de aanvraag naar de volgende.</p>
    <p><b>De installateur belt je.</b> Hij stelt zich voor, vraagt door over de storing en noemt de prijs of een duidelijke schatting. Je beslist zelf of je een afspraak maakt.</p>
    <p><b>Hij komt en repareert de paal.</b> Je betaalt hem rechtstreeks, op de manier die jullie afspreken. Garantie op het werk krijg je van hem.</p>
    <p><b>We vragen je hoe het ging.</b> Als je dat bij je aanvraag hebt aangevinkt, sturen we je de dag erna één sms met de vraag wat je hebt betaald<?php echo wl( 'bedankje' ) ? esc_html( '. Als dank krijg je ' . wl( 'bedankje' ) ) : ''; ?>. Meer sturen we niet.</p>
   </div>
  </div>
  <div>
   <div class="kader">
    <h3>Wie doet wat</h3>
    <p><b><?php echo esc_html( $wl_m ); ?></b> neemt je aanvraag aan, zoekt een installateur in je regio en houdt bij of installateurs doen wat ze beloven.</p>
    <p><b>De installateur</b> belt je, noemt zijn prijs, voert de reparatie uit en is verantwoordelijk voor de kwaliteit en de garantie van zijn werk.</p>
    <p style="margin:0"><b>Jij</b> spreekt de prijs en het tijdstip af met de installateur en betaalt hem rechtstreeks. <?php echo esc_html( $wl_m ); ?> is geen partij in die afspraak en ontvangt geen geld van jou.</p>
   </div>
  </div>
 </div>
</section>

<section class="blok kosten" id="kosten" style="background:var(--kalk)">
 <div class="wrap">
  <div class="blok-kop">
   <h2>Wat kost het?</h2>
   <p>De aanvraag is gratis. Voor de reparatie betaal je de installateur. Zijn prijs hangt af van wat er stuk is, hoe lang hij bezig is en of er een onderdeel nodig is. Gangbare prijzen voor een elektricien in Nederland:</p>
  </div>
  <dl class="prijzen">
   <div><dt>Voorrijkosten</dt><dd>€ 20 tot € 40</dd></div>
   <div><dt>Uurtarief overdag</dt><dd>€ 40 tot € 80</dd></div>
   <div><dt>Uurtarief bij spoed, 's avonds of in het weekend</dt><dd>€ 90 tot € 120</dd></div>
   <div><dt>Onderdelen</dt><dd>Verschilt per merk en storing</dd></div>
  </dl>
  <p class="bron">Richtprijzen, gebaseerd op het prijsoverzicht voor elektriciens van Werkspot (2026). Veel installateurs rekenen een minimum van een uur.</p>
  <div class="twee-kol" style="margin-top:56px">
   <div class="tekst">
    <h3 style="margin-top:0">Hoe we prijzen in de gaten houden</h3>
    <p>De installateur betaalt ons een vast bedrag per klus die hij via ons doet. Dat bedrag mag hij niet extra bij jou in rekening brengen. Daarom vragen we je na afloop wat je hebt betaald en vergelijken we dat met wat de installateur meldt. Wie zich niet aan de afspraken houdt, krijgt van ons geen aanvragen meer.</p>
   </div>
   <div class="tekst">
    <h3 style="margin-top:0">Onder garantie?</h3>
    <p>Is je laadpaal nog vrij nieuw, neem dan eerst contact op met de leverancier of het bedrijf dat hem plaatste. Een reparatie door een ander bedrijf kan de fabrieksgarantie laten vervallen. Sommige fabrikanten laten garantiewerk alleen doen door hun eigen gecertificeerde servicepartners.</p>
   </div>
  </div>
 </div>
</section>

<section class="blok vragen">
 <div class="wrap smal">
  <h2>Vragen</h2>
  <?php foreach ( wl_vragen() as $v ) : ?>
   <details><summary><?php echo esc_html( $v['v'] ); ?></summary><p><?php echo esc_html( $v['a'] ); ?></p></details>
  <?php endforeach; ?>
 </div>
</section>
<?php
get_template_part( 'delen/oproep' );
get_footer();
