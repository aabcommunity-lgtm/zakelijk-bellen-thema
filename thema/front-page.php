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
      <p class="via">Zakelijk · <span data-nr>076 204 31 18</span></p>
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
    <p>In de app en in je browser zie je wie er belde, wie er nog teruggebeld moet worden en hoe je bereikbaar bent. Even niet storen? Eén tik en bellers gaan naar de voicemail.</p>
    <ul class="vinkjes licht">
     <li>Gemiste gesprekken met één tik terugbellen</li>
     <li>Openingstijden en vakanties zelf aanpassen</li>
     <li>Collega's toevoegen zonder ons te bellen</li>
    </ul>
   </div>
   <div class="product-beeld" aria-hidden="true">
    <div class="scherm">
     <div class="scherm-bar"><svg viewBox="0 0 24 24"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>Mijn omgeving</div>
     <div class="scherm-in">
      <div class="s-side">
       <span class="on">Vandaag</span><span>Gesprekken</span><span>Bereikbaarheid</span><span>Team</span><span>Facturen</span>
      </div>
      <div class="s-main">
       <p class="s-h">Goedemiddag, Sanne</p>
       <div class="s-status"><i></i><div><b>Je bent bereikbaar</b><span>Gaat over op mobiel en bureautoestel</span></div><em>Niet storen</em></div>
       <div class="s-grid">
        <div class="s-box">
         <p class="s-t">Vandaag</p>
         <div class="s-kpi"><div><b>23</b><span>gesprekken</span></div><div class="m"><b>3</b><span>gemist</span></div><div><b>2:41</b><span>gem. duur</span></div></div>
         <div class="s-uren" id="s-uren"></div>
        </div>
        <div class="s-box">
         <p class="s-t">Nog terugbellen</p>
         <ul class="s-lijst"><li><b>Bakkerij Van Dongen</b><span>14:12, belde 2 keer</span></li><li><b>06 41 28 77 90</b><span>11:37</span></li><li><b>Hoveniersbedrijf Akkers</b><span>09:20, voicemail</span></li></ul>
        </div>
       </div>
      </div>
     </div>
    </div>
    <div class="mob mob-app">
     <div class="mob-scherm app">
      <p class="app-h">Status</p>
      <div class="app-st"><i></i><b>Bereikbaar</b></div>
      <div class="app-rij"><span>Niet storen</span><span class="sw"></span></div>
      <p class="app-h">Gemist</p>
      <div class="app-call"><b>Bakkerij Van Dongen</b><span>14:12</span><em>Bel terug</em></div>
      <div class="app-call"><b>06 41 28 77 90</b><span>11:37</span><em>Bel terug</em></div>
      <div class="app-tabs"><i class="on"></i><i></i><i></i><i></i></div>
     </div>
    </div>
   </div>
  </div>
  <p class="wrap voorb">Voorbeeld van de klantomgeving, met verzonnen namen.</p>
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
   <div class="bento">
    <article class="b b-breed">
     <div><h3>Openingstijden en feestdagen</h3><p>Stel per dag in wanneer je bereikbaar bent. Buiten die tijden hoort de beller een melding en kan hij iets inspreken.</p></div>
     <div class="ui ui-tijden" aria-hidden="true">
      <div><span>ma – vr</span><b>08:30 – 17:30</b></div>
      <div><span>zaterdag</span><b>10:00 – 14:00</b></div>
      <div class="dicht"><span>zondag</span><b>gesloten</b></div>
      <div class="dicht"><span>2e kerstdag</span><b>gesloten</b></div>
     </div>
    </article>
    <article class="b">
     <h3>Voicemail in je mail</h3><p>Elk bericht komt als geluidsbestand in je inbox.</p>
     <div class="ui ui-mail" aria-hidden="true">
      <p><b>Nieuwe voicemail</b><span>van 06 41 28 77 90</span></p>
      <div class="speel"><i></i><span class="golf"></span><em>0:42</em></div>
     </div>
    </article>
    <article class="b">
     <h3>Keuzemenu</h3><p>Laat bellers kiezen waar ze heen willen.</p>
     <div class="ui ui-menu" aria-hidden="true">
      <div><kbd>1</kbd>Verkoop</div><div><kbd>2</kbd>Service</div><div><kbd>3</kbd>Administratie</div>
     </div>
    </article>
    <article class="b b-breed">
     <div><h3>Bellen met je vaste nummer vanaf je mobiel</h3><p>Je belt via de app. De klant ziet je bedrijfsnummer, nooit je privénummer. Werk en privé blijven netjes gescheiden op één telefoon.</p></div>
     <div class="ui ui-uit" aria-hidden="true">
      <p class="k">Je belt als</p>
      <p class="nr"><span data-nr>076 204 31 18</span></p>
      <p class="k">naar</p>
      <p class="nr klein">Installatiebedrijf Brouwers</p>
     </div>
    </article>
    <article class="b">
     <h3>Doorschakelen</h3><p>Niet opgenomen? Dan gaat het gesprek door.</p>
     <div class="ui ui-door" aria-hidden="true">
      <div><span>Sanne</span><em>20 sec</em></div><div><span>Mark, mobiel</span><em>20 sec</em></div><div><span>Voicemail</span></div>
     </div>
    </article>
    <article class="b">
     <h3>Zien wie er beschikbaar is</h3><p>Verbind door naar wie vrij is.</p>
     <div class="ui ui-team" aria-hidden="true">
      <div><i class="g"></i>Sanne<span>beschikbaar</span></div><div><i class="r"></i>Mark<span>in gesprek</span></div><div><i class="o"></i>Lisa<span>afwezig</span></div>
     </div>
    </article>
   </div>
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
