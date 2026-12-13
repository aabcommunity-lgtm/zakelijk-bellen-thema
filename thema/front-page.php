<?php
defined( 'ABSPATH' ) || exit;
get_header();
$wl_partners = wl_partners();
?>
<section class="held">
 <div class="wrap held-in">
  <div class="held-tekst">
   <p class="bovenregel"><span class="status" aria-hidden="true"></span>Reparatie van laadpalen thuis en op de zaak</p>
   <h1>Laadpaal stuk? We zoeken een installateur die hem maakt.</h1>
   <p class="intro">Vertel wat je laadpaal doet. Wij leggen je vraag voor aan een installateur uit jouw regio die laadpalen repareert. Hij belt je en noemt zijn prijs voordat hij komt.</p>
   <form class="snel" action="<?php echo esc_url( home_url( '/aanvragen/' ) ); ?>" method="get">
    <label><span>Postcode</span><input name="postcode" placeholder="1234 AB" maxlength="7" autocomplete="postal-code" required></label>
    <label><span>Merk laadpaal</span>
     <select name="merk">
      <option value="">Kies het merk</option>
      <?php foreach ( wl_merken() as $m ) : ?><option><?php echo esc_html( $m ); ?></option><?php endforeach; ?>
      <option value="anders">Ander merk of weet ik niet</option>
     </select>
    </label>
    <button class="knop" type="submit">Verder</button>
   </form>
   <p class="onder-form">Aanvragen is gratis. Je zit nergens aan vast tot je met de installateur een prijs afspreekt.</p>
  </div>
  <figure class="held-foto">
   <?php echo wl_foto( 'storing-oprit', 'Installateur meet de aansluiting van een geopende laadpaal aan de gevel van een rijtjeshuis', '(min-width: 1100px) 640px, 100vw', 'fetchpriority="high"' ); // phpcs:ignore ?>
   <?php echo wl_ring( 'held-ring' ); // phpcs:ignore ?>
  </figure>
 </div>
</section>

<section class="blok wijzer-blok" id="storingen">
 <div class="wrap">
  <div class="blok-kop">
   <h2>Eerst zelf even kijken?</h2>
   <p>Soms is het een instelling, een laadpas of een groep die eruit ligt. Kies wat je ziet. Dan lees je wat je zelf kunt nakijken en wanneer het een klus is voor een installateur.</p>
  </div>
  <?php get_template_part( 'delen/storingswijzer' ); ?>
 </div>
</section>

<section class="blok gang">
 <div class="wrap gang-in">
  <figure class="gang-foto"><?php echo wl_foto( 'meterkast', 'Installateur test de aardlekautomaat van de laadpaalgroep in een meterkast', '(min-width: 1000px) 560px, 100vw', 'loading="lazy"' ); // phpcs:ignore ?></figure>
  <div class="gang-tekst">
   <h2>Wat er gebeurt na je aanvraag</h2>
   <div class="verloop">
    <p><b>We zoeken een installateur bij jou in de buurt.</b> Je aanvraag gaat naar één installateur die in jouw postcodegebied werkt en ervaring heeft met laadpalen. Neemt hij hem niet aan, dan vragen we de volgende.</p>
    <p><b>Hij belt je zelf.</b> Hij vraagt door over de storing, kijkt naar je foto en zegt wat hij verwacht dat het kost. Je hoort ook zijn naam en die van zijn bedrijf, zodat je weet wie er komt.</p>
    <p><b>Je spreekt alles met hem af.</b> Het tijdstip, de prijs en de garantie op zijn werk. De overeenkomst is tussen jou en de installateur. Je betaalt hem rechtstreeks.</p>
    <p><b>De dag erna vragen we hoe het ging.</b> Als je dat wilt, krijg je één sms met de vraag wat je hebt betaald<?php echo wl( 'bedankje' ) ? esc_html( '. Daarvoor krijg je ' . wl( 'bedankje' ) ) : ''; ?>. Zo houden we in de gaten dat installateurs zich aan hun prijs houden.</p>
   </div>
   <a class="tekstlink" href="<?php echo esc_url( home_url( '/zo-werkt-het/' ) ); ?>">Meer over hoe het werkt</a>
  </div>
 </div>
</section>

<section class="blok kosten" id="kosten">
 <div class="wrap">
  <div class="blok-kop">
   <h2>Wat kost een reparatie?</h2>
   <p>Dat hangt af van de storing en het merk. Elke installateur heeft zijn eigen tarief en noemt dat voordat hij komt. Om je een idee te geven, dit zijn gangbare prijzen voor een elektricien in Nederland:</p>
  </div>
  <dl class="prijzen">
   <div><dt>Voorrijkosten</dt><dd>€ 20 tot € 40</dd></div>
   <div><dt>Uurtarief overdag</dt><dd>€ 40 tot € 80</dd></div>
   <div><dt>Uurtarief bij spoed, 's avonds of in het weekend</dt><dd>€ 90 tot € 120</dd></div>
   <div><dt>Onderdelen</dt><dd>Verschilt per merk en storing</dd></div>
  </dl>
  <p class="bron">Richtprijzen, gebaseerd op het prijsoverzicht voor elektriciens van Werkspot (2026). De aanvraag via <?php echo esc_html( wl( 'merk' ) ); ?> zelf is gratis.</p>
 </div>
</section>

<section class="blok merken">
 <div class="wrap merken-in">
  <div>
   <h2>Voor de meeste merken thuislaadpalen</h2>
   <p>Bij je aanvraag kies je het merk van je paal. We leggen hem voor aan een installateur die met dat merk werkt. Staat jouw merk er niet bij, of weet je het niet, kies dan 'ander merk'. Meestal staat de naam op de voorkant of op een sticker aan de zijkant.</p>
   <p class="let-op"><b>Is je paal minder dan drie jaar oud?</b> Kijk dan eerst of hij nog onder garantie valt. Fabrikanten kunnen de garantie laten vervallen als iemand anders dan hun eigen servicepartner eraan werkt.</p>
  </div>
  <ul class="merklijst">
   <?php foreach ( wl_merken() as $m ) : ?><li><?php echo esc_html( $m ); ?></li><?php endforeach; ?>
  </ul>
 </div>
</section>

<?php if ( $wl_partners ) : ?>
<section class="blok partners">
 <div class="wrap">
  <div class="blok-kop"><h2>Installateurs die via ons werken</h2><p>Met deze bedrijven hebben we afspraken gemaakt over bereikbaarheid, prijs vooraf en het melden van klussen.</p></div>
  <ul class="partnerlijst">
   <?php foreach ( $wl_partners as $p ) : ?>
    <li><b><?php echo esc_html( $p['naam'] ); ?></b><span><?php echo esc_html( $p['plaats'] ); ?></span><?php if ( $p['merken'] ) : ?><small><?php echo esc_html( $p['merken'] ); ?></small><?php endif; ?><small>KvK <?php echo esc_html( $p['kvk'] ); ?></small></li>
   <?php endforeach; ?>
  </ul>
 </div>
</section>
<?php endif; ?>

<section class="vakman">
 <div class="wrap vakman-in">
  <div class="vakman-tekst">
   <h2>Repareer jij laadpalen?</h2>
   <p>Wij krijgen aanvragen van mensen bij wie de laadpaal het niet meer doet. Werk je in hun regio, dan bellen we jou. Je betaalt geen abonnement en niets vooraf, alleen <?php echo wl( 'klusbedrag' ) ? esc_html( '€ ' . wl( 'klusbedrag' ) ) : 'een vast bedrag'; ?> per klus die je ook echt hebt uitgevoerd.</p>
   <a class="knop licht" href="<?php echo esc_url( home_url( '/voor-installateurs/' ) ); ?>">Zo werkt het voor installateurs</a>
  </div>
  <figure class="vakman-foto"><?php echo wl_foto( 'installateur-straat', 'Installateur loopt met zijn gereedschapskoffer naar een woning', '(min-width: 1000px) 520px, 100vw', 'loading="lazy"' ); // phpcs:ignore ?></figure>
 </div>
</section>

<section class="blok vragen">
 <div class="wrap smal">
  <h2>Vragen die we vaak krijgen</h2>
  <?php foreach ( wl_vragen() as $v ) : ?>
   <details><summary><?php echo esc_html( $v['v'] ); ?></summary><p><?php echo esc_html( $v['a'] ); ?></p></details>
  <?php endforeach; ?>
 </div>
</section>

<?php
get_template_part( 'delen/oproep' );
get_footer();
