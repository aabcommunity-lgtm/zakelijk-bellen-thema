<?php
defined( 'ABSPATH' ) || exit;
$wl_s     = wl_storingen();
$wl_eerst = array_key_first( $wl_s );
?>
<div class="wijzer" data-wijzer>
 <div class="wijzer-lijst" role="tablist" aria-label="Wat doet je laadpaal?">
  <?php foreach ( $wl_s as $k => $s ) : ?>
   <button role="tab" id="tab-<?php echo esc_attr( $k ); ?>" aria-controls="paneel-<?php echo esc_attr( $k ); ?>" aria-selected="<?php echo $k === $wl_eerst ? 'true' : 'false'; ?>" tabindex="<?php echo $k === $wl_eerst ? '0' : '-1'; ?>">
    <i class="led led-<?php echo esc_attr( $s['kleur'] ); ?>" aria-hidden="true"></i>
    <span><b><?php echo esc_html( $s['titel'] ); ?></b><small><?php echo esc_html( $s['kort'] ); ?></small></span>
   </button>
  <?php endforeach; ?>
  <p class="twijfel"><b>Twijfel je of het veilig is?</b> Zet de groep van de laadpaal in de meterkast uit en laat hem uit tot er een installateur is geweest.</p>
 </div>
 <?php foreach ( $wl_s as $k => $s ) : ?>
  <div class="wijzer-paneel" role="tabpanel" id="paneel-<?php echo esc_attr( $k ); ?>" aria-labelledby="tab-<?php echo esc_attr( $k ); ?>"<?php echo $k === $wl_eerst ? '' : ' hidden'; ?>>
   <h3><?php echo esc_html( $s['titel'] ); ?></h3>
   <h4>Dit kun je zelf nakijken</h4>
   <ul class="vinklijst">
    <?php foreach ( $s['zelf'] as $z ) : ?><li><?php echo esc_html( $z ); ?></li><?php endforeach; ?>
   </ul>
   <h4>Wanneer je een installateur nodig hebt</h4>
   <p><?php echo esc_html( $s['monteur'] ); ?></p>
   <p class="let-op"><b>Nog onder garantie?</b> Bel dan eerst de leverancier of het bedrijf dat de paal plaatste.</p>
   <a class="knop" href="<?php echo esc_url( add_query_arg( 'storing', $k, home_url( '/aanvragen/' ) ) ); ?>">Installateur aanvragen voor deze storing</a>
  </div>
 <?php endforeach; ?>
</div>
