<?php
defined( 'ABSPATH' ) || exit;
get_header();
$wl_m = wl( 'merk' );
$wl_b = wl( 'klusbedrag' );
?>
<section class="pagina-kop met-foto">
 <div class="wrap">
  <div>
   <h1>Storingsklussen voor installateurs</h1>
   <p>Mensen met een kapotte laadpaal vragen bij ons een installateur aan. Werk je in hun regio en repareer je laadpalen, dan krijg jij die aanvraag. Je betaalt alleen voor klussen die je echt hebt gedaan.</p>
  </div>
  <figure><?php echo wl_foto( 'installateur-straat', 'Installateur met gereedschapskoffer in een woonstraat', '(min-width: 1060px) 520px, 100vw' ); // phpcs:ignore ?></figure>
 </div>
</section>

<section class="blok">
 <div class="wrap twee-kol">
  <div class="tekst">
   <h2 style="margin-top:0">Hoe een aanvraag bij je binnenkomt</h2>
   <div class="verloop">
    <p><b>Je krijgt een bericht met de storing.</b> Postcode, merk, wat de klant ziet en eventueel een foto. Nog zonder naam en telefoonnummer.</p>
    <p><b>Je neemt hem aan, of niet.</b> Met één tik op de link in het bericht. Kun je niet, dan gaat de aanvraag na de afgesproken tijd naar de volgende installateur. Daar zit geen straf op.</p>
    <p><b>Je belt de klant.</b> Na het aannemen krijg je de contactgegevens. Je noemt je naam, je bedrijf en je prijs. De afspraak en de betaling regel je zelf met de klant.</p>
    <p><b>Je meldt of de klus is gedaan.</b> Via dezelfde link: uitgevoerd of niet, en zo niet, waarom. Aan het eind van de maand krijg je een overzicht en een factuur.</p>
   </div>
  </div>
  <div>
   <div class="kader">
    <h3>Wat het kost</h3>
    <p>Geen abonnement, geen tegoed vooraf en geen kosten per aanvraag. Je betaalt <?php echo $wl_b ? '<b>' . esc_html( '€ ' . $wl_b ) . '</b> (excl. btw)' : 'een vast bedrag'; ?> per klus die je hebt uitgevoerd. Kwam je niet verder dan een telefoontje, of zag de klant ervan af, dan betaal je niets.</p>
    <p style="margin:0">Dat bedrag reken je niet door aan de klant. Om dat te controleren vragen we klanten na afloop wat ze hebben betaald.</p>
   </div>
  </div>
 </div>
</section>

<section class="blok" style="background:var(--kalk)">
 <div class="wrap twee-kol">
  <div class="tekst">
   <h2 style="margin-top:0">Wat we van je vragen</h2>
   <ul class="vinklijst">
    <li>Een inschrijving bij de KvK als installatiebedrijf.</li>
    <li>Ervaring met het repareren van laadpalen, en werk dat voldoet aan NEN 1010.</li>
    <li>Een bedrijfsaansprakelijkheidsverzekering.</li>
    <li>Dat je de klant belt binnen de tijd die we afspreken, en je prijs noemt voordat je komt.</li>
    <li>Dat je eerlijk meldt welke klussen je hebt uitgevoerd.</li>
   </ul>
   <p>Ben je servicepartner van een merk, InstallQ-erkend of opgeleid voor NEN 3140? Vermeld het bij je aanmelding. Dan kunnen we je aanvragen voor die merken eerder sturen.</p>
  </div>
  <div class="tekst">
   <h2 style="margin-top:0">Wat je van ons mag verwachten</h2>
   <p>We sturen je alleen aanvragen uit het werkgebied dat je opgeeft, en alleen voor laadpalen. Klanten weten vooraf dat ze met een zelfstandige installateur te maken krijgen en dat ze met jou de prijs afspreken.</p>
   <p>We sturen dezelfde aanvraag niet tegelijk naar meerdere installateurs. Je hoeft dus niet tegen anderen op te bieden.</p>
  </div>
 </div>
</section>

<section class="blok" id="aanmelden">
 <div class="wrap smal">
  <h2>Aanmelden</h2>
  <p style="margin-bottom:32px;color:var(--inkt-2)">Laat je gegevens achter. We bellen je om kennis te maken en de afspraken door te nemen.</p>
  <?php echo wl_aanmeldformulier(); // phpcs:ignore ?>
 </div>
</section>
<?php
get_footer();
