<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="pagina-kop">
 <div class="wrap">
  <h1>Je laadpaal laadt niet. Wat nu?</h1>
  <p>Kies wat je ziet. Per storing staat erbij wat je zelf veilig kunt nakijken, en wanneer je beter een installateur kunt laten komen. Open de paal nooit zelf: binnenin staat 230 of 400 volt.</p>
 </div>
</section>
<section class="blok wijzer-blok">
 <div class="wrap">
  <?php get_template_part( 'delen/storingswijzer' ); ?>
 </div>
</section>
<section class="blok" style="padding-top:0">
 <div class="wrap twee-kol">
  <div class="tekst">
   <h2 style="margin-top:0">Ligt het aan de paal of aan de auto?</h2>
   <p>Dat is vaak de eerste vraag. Laadt je auto bij een openbare laadpaal of bij de buren wel, dan zit het probleem waarschijnlijk in je eigen paal of de aansluiting in huis. Laadt hij nergens, dan kan het aan de laadkabel of de auto liggen. Dan is de dealer of je pechhulp het juiste adres.</p>
   <p>Laadt een andere auto wel bij jouw paal? Dan ligt het aan je eigen auto of kabel.</p>
  </div>
  <div class="kader">
   <h3>Wat je beter niet doet</h3>
   <p>De voorkant van de paal losschroeven, draden aanraken of de aardlek met een stukje tape vastzetten. Een laadpaal hangt op een eigen groep met een hoog vermogen. Fouten zie je niet altijd, maar ze kunnen brand of een schok geven.</p>
   <p style="margin:0">Twijfel je, zet dan de groep van de laadpaal uit en laat hem uit tot de installateur er is.</p>
  </div>
 </div>
</section>
<?php
get_template_part( 'delen/oproep' );
get_footer();
