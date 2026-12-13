<?php
defined( 'ABSPATH' ) || exit;
get_header();
$wl_m = wl( 'merk' );
$wl_w = wl( 'bedrijf' ) ? wl( 'bedrijf' ) . ( wl( 'kvk' ) ? ' (KvK ' . wl( 'kvk' ) . ')' : '' ) . ( wl( 'adres' ) ? ', ' . wl( 'adres' ) : '' ) : $wl_m;
?>
<section class="pagina-kop"><div class="wrap smal"><h1>Privacyverklaring</h1><p>Welke gegevens we van je verwerken, waarom, en wat je rechten zijn.</p></div></section>
<section class="blok"><div class="wrap smal tekst">
 <h2 style="margin-top:0">Wie is verantwoordelijk</h2>
 <p><?php echo esc_html( $wl_m ); ?> wordt gevoerd door <?php echo esc_html( $wl_w ); ?>. Dat bedrijf is verantwoordelijk voor de verwerking van je gegevens via deze website.<?php echo wl( 'email' ) ? ' Je bereikt ons op <a href="mailto:' . esc_attr( wl( 'email' ) ) . '">' . esc_html( wl( 'email' ) ) . '</a>.' : ''; // phpcs:ignore ?></p>

 <h2>Als je een reparatie aanvraagt</h2>
 <p>We vragen je naam, telefoonnummer, adres, eventueel je e-mailadres, het merk van je laadpaal, de storing en eventueel een foto. Die gegevens gebruiken we om je aanvraag voor te leggen aan een installateur en om bij te houden welke aanvragen tot een klus hebben geleid. De grondslag is dat je ons vraagt een installateur te zoeken.</p>
 <p>Een installateur die je aanvraag krijgt voorgelegd, ziet eerst alleen je postcode, het merk en de storing. Je naam, adres en telefoonnummer krijgt alleen de installateur die je aanvraag aanneemt. De installateur is daarna zelf verantwoordelijk voor hoe hij met je gegevens omgaat.</p>
 <p>Als je postcode en huisnummer invult, zoekt de website je straat en plaats op bij de openbare adresservice van PDOK (Kadaster). Daarbij gaan alleen je postcode en huisnummer naar PDOK.</p>

 <h2>De sms na afloop</h2>
 <p>Heb je het vakje aangevinkt, dan sturen we je de dag na de reparatie één sms met de vraag wat je hebt betaald. Dat doen we op basis van je toestemming. We gebruiken je antwoord alleen om te controleren of installateurs zich aan de afspraken houden. Je kunt je toestemming altijd intrekken door STOP te antwoorden of ons te mailen.</p>

 <h2>Als je je als installateur aanmeldt</h2>
 <p>We bewaren je bedrijfsgegevens, contactgegevens, werkgebied en erkenningen om contact met je op te nemen en, als we gaan samenwerken, om je aanvragen te sturen en te factureren.</p>

 <h2>Hoe lang we gegevens bewaren</h2>
 <p>Aanvragen bewaren we twee jaar, zodat we vragen en klachten kunnen afhandelen en de afrekening met installateurs kunnen controleren. Gegevens die we nodig hebben voor de boekhouding bewaren we zeven jaar, omdat de wet dat vraagt. Aanmeldingen van installateurs met wie we niet gaan samenwerken, verwijderen we na een jaar.</p>

 <h2>Met wie we gegevens delen</h2>
 <p>Met de installateur die je aanvraag aanneemt, met ons hostingbedrijf en, voor de sms, met een sms-dienst. Met die dienstverleners hebben we afspraken over beveiliging en geheimhouding. We verkopen je gegevens niet en gebruiken ze niet voor reclame.</p>

 <h2>Cookies</h2>
 <p>Deze website plaatst alleen cookies die nodig zijn om de site te laten werken. We gebruiken geen cookies om je te volgen of voor advertenties.</p>

 <h2>Je rechten</h2>
 <p>Je mag je gegevens inzien, laten verbeteren of laten verwijderen, en bezwaar maken tegen het gebruik ervan. Stuur ons daarvoor een bericht. We reageren binnen een maand. Ben je het niet eens met hoe we met je gegevens omgaan, dan kun je een klacht indienen bij de Autoriteit Persoonsgegevens.</p>

 <p class="klein">Laatst bijgewerkt: <?php echo esc_html( date_i18n( 'j F Y', filemtime( __FILE__ ) ) ); ?></p>
</div></section>
<?php
get_footer();
