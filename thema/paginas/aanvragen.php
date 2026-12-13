<?php
defined( 'ABSPATH' ) || exit;
get_header();
?>
<section class="pagina-kop">
 <div class="wrap">
  <h1>Reparatie aanvragen</h1>
  <p>Vul in wat je weet. Hoe meer de installateur vooraf weet, hoe beter hij kan inschatten wat het kost en wat hij mee moet nemen.</p>
 </div>
</section>
<section class="form-blok">
 <div class="wrap form-in">
  <div><?php echo wl_aanvraagformulier(); // phpcs:ignore ?></div>
  <aside class="zijkant">
   <div class="kader">
    <h3>Wat er daarna gebeurt</h3>
    <p>We leggen je aanvraag voor aan een installateur die in jouw postcodegebied werkt en laadpalen repareert.</p>
    <p>Neemt hij hem aan, dan belt hij je zelf. Hij noemt zijn naam, zijn bedrijf en wat hij verwacht dat het kost.</p>
    <p>Pas als je het eens bent over de prijs, maak je een afspraak. Tot dat moment zit je nergens aan vast.</p>
   </div>
   <p class="klein" style="margin-top:18px">Aanvragen is gratis. <?php echo esc_html( wl( 'merk' ) ); ?> repareert zelf niets en ontvangt geen geld van jou; de installateur betaalt ons per klus.</p>
  </aside>
 </div>
</section>
<?php
get_footer();
