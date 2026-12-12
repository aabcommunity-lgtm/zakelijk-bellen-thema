<?php
defined( 'ABSPATH' ) || exit;
get_header();
$zb_best  = home_url( '/bestellen/' );
$zb_tel   = zb( 'telefoon' );
$zb_korting = (int) zb( 'jaarkorting' );
$zb_faq   = array(
	array( 'Kan ik mijn huidige nummer houden?', 'Ja. Kies bij het bestellen voor nummer meenemen. Wij regelen het overzetten met je huidige aanbieder. Tot het nummer over is, blijft je oude aansluiting werken.' ),
	array( 'Heb ik een speciaal toestel nodig?', 'Nee. De app werkt op iPhone en Android, en op je laptop bel je via de browser. Wil je toch een toestel op je bureau, dan leveren we dat ingesteld.' ),
	array( 'Ziet de klant mijn privénummer?', 'Nee. Bel je via de app, dan ziet de klant je zakelijke nummer.' ),
	array( 'Zit ik ergens aan vast?', 'Een maandabonnement zeg je per maand op.' . ( $zb_korting ? ' Kies je voor een jaar, dan betaal je minder en loopt het contract een jaar.' : '' ) ),
	array( 'Wat als mijn internet eruit ligt?', 'Dan gaan gesprekken naar je mobiel of naar de voicemail, zoals je dat hebt ingesteld.' ),
);
?>
<main id="inhoud">
 <section class="hero">
  <div class="txt">
   <h1>Je vaste nummer, gewoon op je mobiel</h1>
   <p class="lead">Bel en word gebeld op je zakelijke nummer, waar je ook zit. Op je telefoon, op je laptop of op het toestel op je bureau. Openingstijden, voicemail en doorschakelen stel je zelf in.</p>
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
  <div class="pic"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/hero.webp' ) ); ?>" srcset="<?php echo esc_url( get_theme_file_uri( 'assets/img/hero-900.webp' ) ); ?> 900w, <?php echo esc_url( get_theme_file_uri( 'assets/img/hero.webp' ) ); ?> 1800w" sizes="(max-width:860px) 100vw, 52vw" width="1800" height="1201" alt="Medewerker aan de telefoon achter haar bureau" fetchpriority="high"></div>
 </section>

 <section class="band" id="hoe">
  <div class="wrap">
   <div class="kop">
    <h2>Zo loopt een gesprek bij jou binnen</h2>
    <p>Een klant belt je vaste nummer. Wat er daarna gebeurt, bepaal jij. Dit is hoe de meeste klanten het hebben staan.</p>
   </div>
   <div class="route">
    <div class="stop"><h3>Klant belt</h3><p>Je vaste nummer, met netnummer uit je eigen regio of 085.</p><span class="tag">Jouw nummer</span></div>
    <div class="stop"><h3>Open of dicht?</h3><p>Buiten je openingstijden hoort de beller dat, en wanneer je wel bereikbaar bent.</p><span class="tag">ma–vr 08:30–17:30</span></div>
    <div class="stop"><h3>Welkom</h3><p>Een korte begroeting, of een keuzemenu voor sales en service.</p><span class="tag">Toets 1 of 2</span></div>
    <div class="stop"><h3>Telefoons gaan over</h3><p>Bij jou, bij een collega of bij iedereen tegelijk. Op mobiel en bureautoestel.</p><span class="tag">20 seconden</span></div>
    <div class="stop"><h3>Niemand op?</h3><p>De beller spreekt iets in. Jij krijgt het bericht in je mail en ziet wie er belde.</p><span class="tag">Voicemail</span></div>
   </div>
  </div>
 </section>

 <section class="band fx" id="functies">
  <div class="wrap">
   <div class="kop">
    <h2>Wat je ermee kunt</h2>
    <p>Alles zit in de app en in je online omgeving. Je hoeft er niemand voor te bellen.</p>
   </div>
   <div class="fxgrid">
    <div><h3>Bellen met je vaste nummer vanaf je mobiel</h3><p>De klant ziet je bedrijfsnummer, niet je privénummer.</p></div>
    <div><h3>Openingstijden en feestdagen</h3><p>Stel in wanneer je bereikbaar bent. Buiten die tijden hoort de beller een melding.</p></div>
    <div><h3>Welkomstbericht en keuzemenu</h3><p>Spreek het zelf in of upload een opname. Toets 1 voor dit, 2 voor dat.</p></div>
    <div><h3>Doorschakelen en doorverbinden</h3><p>Naar een collega, naar je mobiel of naar een ander nummer.</p></div>
    <div><h3>Voicemail in je mail</h3><p>Ingesproken berichten komen als geluidsbestand in je inbox.</p></div>
    <div><h3>Bellen vanuit je browser</h3><p>Op kantoor bellen via je laptop met een headset, zonder iets te installeren.</p></div>
    <div><h3>Bureautoestellen</h3><p>Gewone vaste telefoons die we voor je instellen en aansluiten.</p></div>
    <div><h3>Wachtrij met muziek</h3><p>Druk? Bellers wachten in de rij en horen hoeveelste ze zijn.</p></div>
   </div>
  </div>
 </section>

 <section class="svc" id="service">
  <div class="imgs">
   <img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/toestel.webp' ) ); ?>" srcset="<?php echo esc_url( get_theme_file_uri( 'assets/img/toestel-900.webp' ) ); ?> 900w, <?php echo esc_url( get_theme_file_uri( 'assets/img/toestel.webp' ) ); ?> 1800w" sizes="(max-width:860px) 60vw, 32vw" width="1800" height="1201" alt="Monteur sluit een bureautoestel aan" loading="lazy">
   <img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/rack.webp' ) ); ?>" srcset="<?php echo esc_url( get_theme_file_uri( 'assets/img/rack-900.webp' ) ); ?> 900w, <?php echo esc_url( get_theme_file_uri( 'assets/img/rack.webp' ) ); ?> 1800w" sizes="(max-width:860px) 40vw, 24vw" width="1800" height="1201" alt="Technicus werkt aan de bekabeling in een serverkast" loading="lazy">
  </div>
  <div class="t">
   <h2>Toestellen op het bureau? Die sluiten wij aan.</h2>
   <p>Veel bedrijven willen naast de app ook gewoon een telefoon op tafel. Wij leveren de toestellen, zetten ze klaar met jullie nummers en komen ze aansluiten.</p>
   <ul>
    <li>Toestellen ingesteld geleverd, stekker erin en bellen</li>
    <li>We kijken mee of je netwerk het aankan</li>
    <li>Je huidige nummers zetten we voor je over</li>
   </ul>
   <?php if ( $zb_tel ) : ?>
   <a class="btn white" href="<?php echo esc_url( zb_tel_link( $zb_tel ) ); ?>" style="align-self:flex-start">Bel ons: <?php echo esc_html( $zb_tel ); ?></a>
   <?php else : ?>
   <a class="btn white" href="#vragen" style="align-self:flex-start">Vraag het ons</a>
   <?php endif; ?>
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
    <?php foreach ( zb_pakketten() as $zb_p ) : ?>
    <div class="plan<?php echo $zb_p['hot'] ? ' hot' : ''; ?>">
     <h3 style="font-size:24px"><?php echo esc_html( $zb_p['naam'] ); ?></h3>
     <div class="prijs"><span data-prijs="<?php echo esc_attr( $zb_p['prijs'] ); ?>"><?php echo esc_html( zb_eur( $zb_p['prijs'] ) ); ?></span><small>p.p. / maand</small></div>
     <?php if ( $zb_p['wie'] ) : ?><p class="wie"><?php echo esc_html( $zb_p['wie'] ); ?></p><?php endif; ?>
     <ul><?php foreach ( $zb_p['regels'] as $zb_r ) : ?><li><?php echo esc_html( $zb_r ); ?></li><?php endforeach; ?></ul>
     <a class="btn<?php echo $zb_p['hot'] ? '' : ' ghost'; ?>" href="<?php echo esc_url( add_query_arg( 'pakket', $zb_p['id'], $zb_best ) ); ?>">Kies <?php echo esc_html( $zb_p['naam'] ); ?></a>
    </div>
    <?php endforeach; ?>
   </div>
   <p class="small" style="margin-top:18px"><?php if ( zb( 'extra_nr' ) ) : ?>Extra nummer <?php echo esc_html( zb_eur( zb_prijs_getal( zb( 'extra_nr' ) ) ) ); ?> per maand. <?php endif; ?>Meer dan 10 gebruikers? Dan maken we een prijs op maat.</p>
  </div>
 </section>

 <section class="band fx" id="vragen">
  <div class="wrap faq">
   <div>
    <h2>Vragen die we vaak krijgen</h2>
    <p class="small" style="margin-top:16px;font-size:16px">Staat je vraag er niet bij?
    <?php if ( $zb_tel ) : ?>Bel ons op <a href="<?php echo esc_url( zb_tel_link( $zb_tel ) ); ?>"><?php echo esc_html( $zb_tel ); ?></a><?php if ( zb( 'email' ) ) : ?> of mail naar <a href="mailto:<?php echo esc_attr( zb( 'email' ) ); ?>"><?php echo esc_html( zb( 'email' ) ); ?></a><?php endif; ?>.
    <?php elseif ( zb( 'email' ) ) : ?>Mail naar <a href="mailto:<?php echo esc_attr( zb( 'email' ) ); ?>"><?php echo esc_html( zb( 'email' ) ); ?></a>.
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
  <div class="wrap">
   <div><h2>Kies je nummer</h2><p>In drie stappen geregeld.</p></div>
   <a class="btn white" href="<?php echo esc_url( $zb_best ); ?>">Nummer kiezen</a>
  </div>
 </section>
</main>
<?php
get_footer();
