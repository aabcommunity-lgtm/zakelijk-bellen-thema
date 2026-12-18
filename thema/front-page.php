<?php
defined( 'ABSPATH' ) || exit;
get_header();
$zb_best    = home_url( '/bestellen/' );
$zb_tel     = zb( 'telefoon' );
$zb_mail    = zb( 'email' );
$zb_korting = (int) zb( 'jaarkorting' );
$zb_img     = function ( $naam, $alt, $sizes, $extra = '' ) {
	$u = get_theme_file_uri( 'assets/img/' . $naam . '.webp' );
	$s = get_theme_file_uri( 'assets/img/' . $naam . '-900.webp' );
	return '<img src="' . esc_url( $u ) . '" srcset="' . esc_url( $s ) . ' 1000w, ' . esc_url( $u ) . ' 1800w" sizes="' . esc_attr( $sizes ) . '" width="1800" height="1200" alt="' . esc_attr( $alt ) . '" ' . $extra . '>';
};
$zb_faq = array(
	array( 'Kan ik mijn huidige nummer houden?', 'Ja. Kies bij het bestellen voor nummer meenemen. Wij regelen het overzetten met je huidige aanbieder. Tot de overstapdag blijft je oude aansluiting gewoon werken.' ),
	array( 'Heb ik een speciaal toestel nodig?', 'Nee. De app werkt op iPhone en Android, en op je laptop bel je via de browser. Wil je toch een toestel op je bureau, dan leveren we dat ingesteld.' ),
	array( 'Ziet de klant mijn privénummer?', 'Nee. Bel je via de app, dan ziet de klant je zakelijke nummer.' ),
	array( 'Zit ik ergens aan vast?', 'Een maandabonnement zeg je per maand op.' . ( $zb_korting ? ' Kies je voor een jaar, dan betaal je minder en loopt het contract een jaar.' : '' ) ),
	array( 'Wat als mijn internet eruit ligt?', 'Dan gaan gesprekken naar je mobiel of naar de voicemail, zoals je dat hebt ingesteld.' ),
	array( 'Kan ik later collega\'s of nummers toevoegen?', 'Ja, dat doe je zelf in je omgeving. Je betaalt per gebruiker, dus je rekening groeit mee met je team.' ),
);
?>
<main id="inhoud">

 <section class="hero">
  <div class="wrap hero-in">
   <div class="hero-txt">
    <h1>Je vaste nummer, gewoon op je mobiel</h1>
    <p class="lead">Bel en word gebeld op je zakelijke nummer, waar je ook zit. Op je telefoon, je laptop of het toestel op je bureau. Openingstijden, voicemail en doorschakelen stel je zelf in.</p>
    <div class="pick" id="pick">
     <p class="lbl">Kies een nummer in jouw regio</p>
     <div class="regios" id="regio" role="group" aria-label="Regio"></div>
     <div class="nrs" id="nrs"></div>
     <div class="row">
      <span class="small" id="pickinfo">Eerste nummer zit bij elk pakket.</span>
      <a class="btn" href="<?php echo esc_url( $zb_best ); ?>" id="pickgo">Verder</a>
     </div>
    </div>
   </div>
   <div class="hero-beeld">
    <div class="wolkfoto">
     <picture><source media="(max-width:860px)" srcset="<?php echo esc_url( get_theme_file_uri( 'assets/img/hero-staand.webp' ) ); ?>"><?php echo $zb_img( 'hero', 'Medewerker neemt lachend de telefoon op aan haar bureau', '(max-width:860px) 100vw, 56vw', 'fetchpriority="high"' ); // phpcs:ignore ?></picture>
    </div>
    <div class="mob mob-hero" aria-hidden="true">
     <div class="mob-scherm bel">
      <p class="via">Zakelijk · <span data-nr><?php echo esc_html( zb_voorbeeld_nr() ); ?></span></p>
      <div class="av groot">BV</div>
      <p class="naam">Bakkerij Van Dongen</p>
      <p class="sub">belt je bedrijfsnummer</p>
      <div class="knoppen"><span class="neer"><svg viewBox="0 0 24 24"><path d="M3 15c5-5 13-5 18 0l-2.5 2.5-3-1.5v-3a12 12 0 0 0-7 0v3l-3 1.5z"/></svg></span><span class="op"><svg viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg></span></div>
     </div>
    </div>
   </div>
  </div>
  <div class="wrap overal">
   <span>Werkt op</span><b>iPhone</b><b>Android</b><b>laptop en pc</b><b>bureautoestel</b>
  </div>
 </section>

 <section class="band product" id="product">
  <div class="wrap product-in">
   <div class="product-txt">
    <h2>Je telefonie in één overzicht</h2>
    <p>In de app en in je browser zie je meteen of je bereikbaar bent, wie je nog moet terugbellen en wat er vandaag binnenkwam. Even dicht? Eén tik en bellers horen je bericht.</p>
    <ul class="vinkjes licht">
     <li>Per nummer één belroute die je op één scherm aanpast</li>
     <li>Gemiste gesprekken en voicemail met één tik terugbellen</li>
     <li>Collega's toevoegen zonder ons te bellen</li>
    </ul>
<?php if ( $zb_demo = zb_pagina_url( 'demo' ) ) : ?>
    <p><a class="btn btn-licht" href="<?php echo esc_url( $zb_demo ); ?>">Klik zelf door de klantomgeving</a></p>
<?php endif; ?>
   </div>
   <div class="product-beeld" aria-hidden="true">
    <div class="scherm">
     <div class="scherm-bar"><svg viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>Mijn omgeving</div>
     <img class="scherm-img" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/klant-desk.webp' ); ?>" width="1200" height="760" alt="" loading="lazy" decoding="async">
    </div>
    <div class="mob mob-app">
     <div class="mob-scherm"><img class="mob-img" src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/klant-mob.webp' ); ?>" width="390" height="800" alt="" loading="lazy" decoding="async"></div>
    </div>
   </div>
  </div>
  <p class="wrap voorb">Voorbeeld van de klantomgeving, met verzonnen namen en gesprekken.</p>
 </section>

 <section class="band" id="hoe">
  <div class="wrap">
   <div class="kop">
    <h2>Jij bepaalt waar een gesprek heen gaat</h2>
    <p>Overdag gaat de telefoon bij het team over, 's avonds hoort de beller wanneer je weer open bent. Kies hieronder een moment en zie hoe een gesprek loopt.</p>
   </div>
   <div class="scen" role="tablist" aria-label="Moment van de dag" id="scen">
    <button role="tab" aria-selected="true" data-s="0">Dinsdag 10:15</button>
    <button role="tab" aria-selected="false" data-s="1">Dinsdag 20:30</button>
    <button role="tab" aria-selected="false" data-s="2">Iedereen in gesprek</button>
   </div>
   <div class="route" id="route" aria-live="polite"></div>
  </div>
 </section>

 <section class="band fx" id="functies">
  <div class="wrap">
   <div class="kop">
    <h2>Alles wat een zakelijke lijn nodig heeft</h2>
    <p>Je stelt het in de app of in je browser in, en het werkt meteen. Je hoeft er niemand voor te bellen.</p>
   </div>
   <div class="groepen">
    <section class="grp">
     <h3>Als iemand belt</h3>
     <p>Wat de beller hoort en waar hij uitkomt.</p>
     <ul class="opties">
      <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 5.5h14a1.5 1.5 0 0 1 1.5 1.5v8a1.5 1.5 0 0 1-1.5 1.5h-7l-4.5 3.5v-3.5H5A1.5 1.5 0 0 1 3.5 15V7A1.5 1.5 0 0 1 5 5.5z"/><path d="M8 11h8"/></svg><div><b>Welkomstbericht</b><span>Je eigen begroeting</span></div></li>
      <li><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="6" r="1.4"/><circle cx="12" cy="6" r="1.4"/><circle cx="18" cy="6" r="1.4"/><circle cx="6" cy="12" r="1.4"/><circle cx="12" cy="12" r="1.4"/><circle cx="18" cy="12" r="1.4"/><circle cx="6" cy="18" r="1.4"/><circle cx="12" cy="18" r="1.4"/><circle cx="18" cy="18" r="1.4"/></svg><div><b>Keuzemenu</b><span>Toets 1 voor verkoop</span></div></li>
      <li><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="6" cy="8" r="2.2"/><circle cx="12" cy="8" r="2.2"/><circle cx="18" cy="8" r="2.2"/><path d="M3 18.5c.3-2.5 1.4-4 3-4s2.7 1.5 3 4M9 18.5c.3-2.5 1.400-4 3-4s2.7 1.5 3 4M15 18.5c.3-2.5 1.400-4 3-4s2.7 1.5 3 4"/></svg><div><b>Wachtrij</b><span>Bellers blijven aan de lijn</span></div></li>
      <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9.5 17.5V6l9-2v11.5"/><circle cx="7" cy="17.5" r="2.5"/><circle cx="16" cy="15.5" r="2.5"/></svg><div><b>Wachtmuziek</b><span>Muziek tijdens het wachten</span></div></li>
     </ul>
    </section>
    <section class="grp">
     <h3>Als je niet kunt opnemen</h3>
     <p>Je mist geen gesprek meer.</p>
     <ul class="opties">
      <li><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/></svg><div><b>Openingstijden</b><span>Per dag en per feestdag</span></div></li>
      <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 18v-4a5 5 0 0 1 5-5h10.5"/><path d="m15.5 5 4 4-4 4"/></svg><div><b>Doorschakelen</b><span>Niet opgenomen, dan door</span></div></li>
      <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 8h15.5M16 4.5 19.5 8 16 11.5M20 16H4.5M8 12.5 4.5 16 8 19.5"/></svg><div><b>Doorverbinden</b><span>Naar een collega die vrij is</span></div></li>
      <li><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="5.5" width="17" height="13" rx="2.5"/><path d="m4.5 7.5 7.5 5.5 7.5-5.5"/></svg><div><b>Voicemail in je mail</b><span>Als geluidsbestand in je inbox</span></div></li>
     </ul>
    </section>
    <section class="grp">
     <h3>Zelf bellen en bijhouden</h3>
     <p>Met je zakelijke nummer, op elk apparaat.</p>
     <ul class="opties">
      <li><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="7" y="3" width="10" height="18" rx="2.5"/><path d="M10.5 17.5h3"/></svg><div><b>Bellen met je mobiel</b><span>De klant ziet je zakelijke nummer</span></div></li>
      <li><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="5" y="5.5" width="14" height="9.5" rx="1.5"/><path d="M2.5 18.5h19"/></svg><div><b>Bellen vanuit je browser</b><span>Met een headset achter je laptop</span></div></li>
      <li><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="3.2"/></svg><div><b>Gesprekken opnemen</b><span>Later terugluisteren</span></div></li>
      <li><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 14a4 4 0 0 0 5.7 0l3-3A4 4 0 0 0 13 5.300l-1 1"/><path d="M14 10a4 4 0 0 0-5.7 0l-3 3A4 4 0 0 0 11 18.7l1-1"/></svg><div><b>Koppeling met je CRM</b><span>Zie wie er belt</span></div></li>
     </ul>
    </section>
   </div>
   <p class="fx-meer">Welke opties in welk pakket zitten, zie je bij de <a href="#tarieven">tarieven</a>.</p>
  </div>
 </section>

 <section class="band" id="voorwie">
  <div class="wrap">
   <div class="kop">
    <h2>Voor wie het is</h2>
    <p>Een zzp'er die vooral onderweg is, heeft iets anders nodig dan een bedrijf met een receptie. Daarom zijn er drie pakketten.</p>
   </div>
   <div class="wie-tabs" role="tablist" aria-label="Soort bedrijf">
    <button role="tab" aria-selected="true" aria-controls="w0" id="t0">Zzp'ers</button>
    <button role="tab" aria-selected="false" aria-controls="w1" id="t1">Kleine teams</button>
    <button role="tab" aria-selected="false" aria-controls="w2" id="t2">Bedrijven met een receptie</button>
   </div>
   <?php
   $zb_pk  = zb_pakketten();
   $zb_wie = array(
	   array( 'laptop', 'Ondernemer werkt op zijn laptop', 'Eén nummer, overal bereikbaar', 'Je zit bij een klant, in de auto of thuis aan de keukentafel. Je zakelijke nummer gaat gewoon mee in je broekzak, en na werktijd zet je het met één tik op voicemail.' ),
	   array( 'bureau', 'Medewerker aan de telefoon op kantoor', 'Samen de telefoon doen', 'Een klant belt, en wie vrij is neemt op. Lukt dat niet, dan gaat het gesprek door naar een collega. Iedereen ziet wie er gebeld heeft, dus niemand wordt vergeten.' ),
	   array( 'monitor', 'Medewerker achter twee beeldschermen', 'Een vaste lijn die klaar is voor drukte', 'Met een keuzemenu komt de beller meteen bij de goede afdeling. In een wachtrij hoort hij hoeveelste hij is. Gesprekken kun je opnemen voor training of afspraken.' ),
   );
   foreach ( $zb_wie as $zb_i => $zb_w ) :
	   $zb_p = $zb_pk[ min( $zb_i, count( $zb_pk ) - 1 ) ] ?? null;
	   ?>
   <div class="wie" role="tabpanel" id="w<?php echo (int) $zb_i; ?>" aria-labelledby="t<?php echo (int) $zb_i; ?>"<?php echo $zb_i ? ' hidden' : ''; ?>>
    <div class="wie-foto"><?php echo $zb_img( $zb_w[0], $zb_w[1], '(max-width:860px) 100vw, 50vw', 'loading="lazy"' ); // phpcs:ignore ?></div>
    <div class="wie-txt">
     <h3><?php echo esc_html( $zb_w[2] ); ?></h3>
     <p><?php echo esc_html( $zb_w[3] ); ?></p>
     <?php if ( $zb_p ) : ?>
     <div class="wie-pk"><span>Past het best bij</span><b><?php echo esc_html( $zb_p['naam'] ); ?></b><em data-prijs="<?php echo esc_attr( $zb_p['prijs'] ); ?>"><?php echo esc_html( zb_eur( $zb_p['prijs'] ) ); ?></em><small>p.p. per maand</small></div>
     <a class="btn" href="<?php echo esc_url( add_query_arg( 'pakket', $zb_p['id'], $zb_best ) ); ?>">Kies <?php echo esc_html( $zb_p['naam'] ); ?></a>
     <?php endif; ?>
    </div>
   </div>
   <?php endforeach; ?>
<?php if ( $zb_vakl = zb_vak_links() ) : ?>
   <p class="pervak"><span>Bekijk het voor jouw vak:</span><?php foreach ( $zb_vakl as $zb_t => $zb_u ) : ?><a href="<?php echo esc_url( $zb_u ); ?>"><?php echo esc_html( $zb_t ); ?></a><?php endforeach; ?></p>
<?php endif; ?>
  </div>
 </section>

 <section class="svc" id="service">
  <div class="wrap svc-in">
   <div class="svc-foto">
    <div class="f1"><?php echo $zb_img( 'rack', 'Technicus werkt aan de bekabeling in een serverkast', '(max-width:860px) 80vw, 36vw', 'loading="lazy"' ); // phpcs:ignore ?></div>
    <div class="f2"><?php echo $zb_img( 'toestel', 'Monteur sluit een bureautoestel aan', '(max-width:860px) 60vw, 24vw', 'loading="lazy"' ); // phpcs:ignore ?></div>
   </div>
   <div class="svc-txt">
    <h2>Toestellen op het bureau? Die sluiten wij aan.</h2>
    <p>Veel bedrijven willen naast de app ook gewoon een telefoon op tafel. Wij leveren de toestellen, zetten ze klaar met jullie nummers en komen ze aansluiten. Is je netwerk er niet op berekend, dan zeggen we dat vooraf.</p>
    <ul class="vinkjes licht">
     <li>Toestellen ingesteld geleverd, stekker erin en bellen</li>
     <li>We kijken mee of je netwerk het aankan</li>
     <li>Je huidige nummers zetten we voor je over</li>
    </ul>
    <?php if ( $zb_tel ) : ?>
    <a class="btn white" href="<?php echo esc_url( zb_tel_link( $zb_tel ) ); ?>">Bel ons: <?php echo esc_html( $zb_tel ); ?></a>
    <?php else : ?>
    <a class="btn white" href="#vragen">Vraag het ons</a>
    <?php endif; ?>
   </div>
  </div>
 </section>

 <section class="band fx" id="overstappen">
  <div class="wrap">
   <div class="kop">
    <h2>Overstappen met je eigen nummer</h2>
    <p>Je houdt het nummer dat al op je bus, je visitekaartjes en je website staat. Het overzetten regelen wij.</p>
   </div>
   <ol class="stappen">
    <li><b>Je kiest nummer meenemen</b><span>Bij het bestellen vul je je huidige nummer en je aanbieder in.</span></li>
    <li><b>Wij regelen de overstap</b><span>We vragen het nummer aan bij je oude aanbieder en spreken een overstapdag af.</span></li>
    <li><b>Je nummer gaat over</b><span>Tot die dag werkt alles zoals nu. Daarna gaat je nummer over in de app.</span></li>
   </ol>
  </div>
 </section>

 <section class="band" id="tarieven">
  <div class="wrap">
   <div class="kop">
    <h2>Tarieven</h2>
    <div>
     <p style="margin-bottom:16px">Prijs per gebruiker per maand, excl. btw. Je eerste nummer zit erbij.</p>
     <?php if ( $zb_korting ) : ?>
     <div class="toggle" role="group" aria-label="Betaalperiode"><button type="button" aria-pressed="true" data-per="m">Per maand</button><button type="button" aria-pressed="false" data-per="j">Per jaar, <?php echo esc_html( $zb_korting ); ?>% korting</button></div>
     <?php endif; ?>
    </div>
   </div>
   <div class="plans" id="plans">
    <?php foreach ( $zb_pk as $zb_p ) : ?>
    <div class="plan<?php echo $zb_p['hot'] ? ' hot' : ''; ?>">
     <div class="plan-kop">
      <h3><?php echo esc_html( $zb_p['naam'] ); ?></h3>
      <?php if ( $zb_p['wie'] ) : ?><p class="wie-r"><?php echo esc_html( $zb_p['wie'] ); ?></p><?php endif; ?>
     </div>
     <div class="prijs"><span data-prijs="<?php echo esc_attr( $zb_p['prijs'] ); ?>"><?php echo esc_html( zb_eur( $zb_p['prijs'] ) ); ?></span><small>per gebruiker<br>per maand</small></div>
     <a class="btn<?php echo $zb_p['hot'] ? ' white' : ''; ?>" href="<?php echo esc_url( add_query_arg( 'pakket', $zb_p['id'], $zb_best ) ); ?>">Kies <?php echo esc_html( $zb_p['naam'] ); ?></a>
     <ul><?php foreach ( $zb_p['regels'] as $zb_r ) : ?><li><?php echo esc_html( $zb_r ); ?></li><?php endforeach; ?></ul>
    </div>
    <?php endforeach; ?>
   </div>
   <div class="tar-onder">
    <p><b>Altijd inbegrepen</b>Je eerste nummer, de app voor iPhone en Android, bellen via de browser en je eigen omgeving.</p>
    <p><b>Meer nummers</b><?php echo zb( 'extra_nr' ) ? 'Extra nummer ' . esc_html( zb_eur( zb_prijs_getal( zb( 'extra_nr' ) ) ) ) . ' per maand.' : 'Voeg zelf nummers toe wanneer je wilt.'; ?></p>
    <p><b>Groter team</b>Meer dan 10 gebruikers? Dan maken we een prijs op maat.</p>
   </div>
  </div>
 </section>

 <section class="band fx" id="vragen">
  <div class="wrap faq">
   <div>
    <h2>Vragen die we vaak krijgen</h2>
    <p class="small" style="margin-top:16px;font-size:17px">Staat je vraag er niet bij?
    <?php if ( $zb_tel ) : ?>Bel ons op <a href="<?php echo esc_url( zb_tel_link( $zb_tel ) ); ?>"><?php echo esc_html( $zb_tel ); ?></a><?php if ( $zb_mail ) : ?> of mail naar <a href="mailto:<?php echo esc_attr( $zb_mail ); ?>"><?php echo esc_html( $zb_mail ); ?></a><?php endif; ?>.
    <?php elseif ( $zb_mail ) : ?>Mail naar <a href="mailto:<?php echo esc_attr( $zb_mail ); ?>"><?php echo esc_html( $zb_mail ); ?></a>.
    <?php else : ?>Neem contact met ons op, we helpen je verder.<?php endif; ?></p>
   </div>
   <div>
    <?php foreach ( $zb_faq as $zb_i => $zb_q ) : ?>
    <details<?php echo $zb_i ? '' : ' open'; ?>><summary><?php echo esc_html( $zb_q[0] ); ?></summary><p><?php echo esc_html( $zb_q[1] ); ?></p></details>
    <?php endforeach; ?>
   </div>
  </div>
 </section>

 <section class="cta">
  <div class="cta-foto"><?php echo $zb_img( 'bureau', '', '100vw', 'loading="lazy"' ); // phpcs:ignore ?></div>
  <div class="wrap cta-in">
   <h2>Klaar om je nummer te kiezen?</h2>
   <p>In drie stappen geregeld. Daarna installeer je de app en kun je bellen.</p>
   <a class="btn white" href="<?php echo esc_url( $zb_best ); ?>">Nummer kiezen</a>
  </div>
 </section>

 <div class="plak" id="plak"><a class="btn" href="<?php echo esc_url( $zb_best ); ?>">Kies je nummer</a></div>
</main>
<?php
get_footer();
