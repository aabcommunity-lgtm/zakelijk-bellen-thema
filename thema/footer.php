<?php defined( 'ABSPATH' ) || exit; ?>
</main>
<footer class="voet">
 <div class="wrap">
  <div class="voet-boven">
   <div class="voet-merk">
    <a class="merk licht" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo wl_logo(); // phpcs:ignore ?><span><?php echo esc_html( strtolower( wl( 'merk' ) ) ); ?></span></a>
    <p><?php echo esc_html( wl( 'merk' ) ); ?> zoekt voor je een installateur die je laadpaal kan repareren. De installateur doet het werk en is daar zelf verantwoordelijk voor. Wij repareren niets en ontvangen geen geld van jou.</p>
   </div>
   <nav aria-label="Voettekst">
    <h2>Hulp</h2>
    <a href="<?php echo esc_url( home_url( '/aanvragen/' ) ); ?>">Reparatie aanvragen</a>
    <a href="<?php echo esc_url( home_url( '/storingen/' ) ); ?>">Storingen nakijken</a>
    <a href="<?php echo esc_url( home_url( '/zo-werkt-het/' ) ); ?>">Zo werkt het</a>
    <a href="<?php echo esc_url( home_url( '/zo-werkt-het/#kosten' ) ); ?>">Wat kost het</a>
   </nav>
   <nav aria-label="Over ons">
    <h2><?php echo esc_html( wl( 'merk' ) ); ?></h2>
    <a href="<?php echo esc_url( home_url( '/over-weerladen/' ) ); ?>">Over ons</a>
    <a href="<?php echo esc_url( home_url( '/voor-installateurs/' ) ); ?>">Voor installateurs</a>
    <a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>">Privacy</a>
    <a href="<?php echo esc_url( home_url( '/voorwaarden/' ) ); ?>">Voorwaarden</a>
   </nav>
   <div class="voet-contact">
    <h2>Contact</h2>
    <?php if ( wl( 'telefoon' ) ) : ?><a href="<?php echo esc_attr( wl_tel_link( wl( 'telefoon' ) ) ); ?>"><?php echo esc_html( wl( 'telefoon' ) ); ?></a><?php endif; ?>
    <?php if ( wl( 'email' ) ) : ?><a href="mailto:<?php echo esc_attr( wl( 'email' ) ); ?>"><?php echo esc_html( wl( 'email' ) ); ?></a><?php endif; ?>
    <a href="<?php echo esc_url( home_url( '/aanvragen/' ) ); ?>">Aanvraagformulier</a>
   </div>
  </div>
  <div class="voet-onder">
   <span>&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . wl( 'merk' ) ); ?></span>
   <?php if ( wl( 'bedrijf' ) ) : ?><span><?php echo esc_html( wl( 'merk' ) ); ?> is een handelsnaam van <?php echo esc_html( wl( 'bedrijf' ) ); ?><?php echo wl( 'kvk' ) ? esc_html( ', KvK ' . wl( 'kvk' ) ) : ''; ?><?php echo wl( 'adres' ) ? esc_html( ', ' . wl( 'adres' ) ) : ''; ?></span><?php endif; ?>
  </div>
 </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
