<?php
defined( 'ABSPATH' ) || exit;
get_header();
$zb_p    = zb_vaste_pagina();
$zb_v    = zb_vak( $zb_p['slug'] );
$zb_best = home_url( '/bestellen/' );
$zb_pk   = zb_pakketten();
$zb_pak  = $zb_pk[ $zb_v['pakket'] ] ?? null;
$zb_alt  = $zb_pk[ $zb_v['anders'][0] ] ?? null;
$zb_reg  = array_slice( array_filter( zb_regios(), function ( $r ) {
	return ! in_array( $r['nn'], array( '085', '088' ), true );
} ), 0, 4 );
$zb_u    = get_theme_file_uri( 'assets/img/' . $zb_v['foto'] . '.webp' );
$zb_u9   = get_theme_file_uri( 'assets/img/' . $zb_v['foto'] . '-900.webp' );
$zb_ok   = isset( $_GET['gebeld'] ); // phpcs:ignore
$zb_fout = isset( $_GET['fout'] ); // phpcs:ignore
?>
<main id="inhoud" class="vak">

 <section class="hero vak-hero">
  <div class="wrap hero-in">
   <div class="hero-txt">
    <p class="kruimel"><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html( zb( 'merk' ) ); ?></a> voor <?php echo esc_html( mb_strtolower( $zb_v['naam'] ) ); ?></p>
    <h1><?php echo esc_html( $zb_v['h1'] ); ?></h1>
    <p class="lead"><?php echo esc_html( $zb_v['lead'] ); ?></p>
    <div class="vak-knoppen">
     <a class="btn white" href="#terugbel">Bel mij terug</a>
     <a class="btn btn-rand" href="<?php echo esc_url( $zb_pak ? add_query_arg( 'pakket', $zb_pak['id'], $zb_best ) : $zb_best ); ?>">Nummer kiezen</a>
    </div>
   </div>
   <div class="hero-beeld">
    <div class="wolkfoto"><img src="<?php echo esc_url( $zb_u ); ?>" srcset="<?php echo esc_url( $zb_u9 ); ?> 900w, <?php echo esc_url( $zb_u ); ?> 1568w" sizes="(max-width:860px) 100vw, 56vw" width="1568" height="1040" alt="<?php echo esc_attr( $zb_v['alt'] ); ?>" fetchpriority="high"></div>
    <div class="mob mob-hero" aria-hidden="true">
     <div class="mob-scherm bel">
      <p class="via"><?php echo esc_html( $zb_v['zaak'] ); ?></p>
      <div class="av groot"><?php echo esc_html( $zb_v['beller'][0] ); ?></div>
      <p class="naam"><?php echo esc_html( $zb_v['beller'][1] ); ?></p>
      <p class="sub"><?php echo esc_html( $zb_v['beller'][2] ); ?></p>
      <div class="knoppen"><span class="neer"><svg viewBox="0 0 24 24"><path d="M3 15c5-5 13-5 18 0l-2.5 2.5-3-1.5v-3a12 12 0 0 0-7 0v3l-3 1.5z"/></svg></span><span class="op"><svg viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg></span></div>
     </div>
    </div>
   </div>
  </div>
 </section>

 <section class="band" id="voorbeeld">
  <div class="wrap lijn">
   <div class="lijn-txt">
    <h2>Zo klinkt je lijn</h2>
    <p>Een voorbeeld van hoe <?php echo esc_html( $zb_v['zaak'] ); ?> het zou kunnen instellen. De tekst spreek je zelf in of typ je, de rest klik je aan in je omgeving. Verandert er iets, dan pas je het in een minuut aan.</p>
    <?php if ( $zb_demo = zb_pagina_url( 'demo' ) ) : ?><p><a class="tekstlink" href="<?php echo esc_url( $zb_demo ); ?>">Bekijk hoe je dat instelt</a></p><?php endif; ?>
   </div>
   <div class="lijn-route">
    <div class="lr lr-welkom">
     <span class="lr-ic" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 10v4M8 6v12M12 9v6M16 4v16M20 10v4"/></svg></span>
     <div><h3>Welkomstbericht</h3><blockquote>“<?php echo esc_html( $zb_v['welkom'] ); ?>”</blockquote></div>
    </div>
	<?php if ( $zb_v['menu'] ) : ?>
    <div class="lr lr-menu">
     <span class="lr-ic" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 4v6M12 10c-6 0-7 3-7 7M12 10c6 0 7 3 7 7M12 10v7"/></svg></span>
     <div><h3>Keuzemenu</h3>
      <ul>
		<?php foreach ( $zb_v['menu'] as $zb_i => $zb_k ) : ?>
       <li><kbd><?php echo (int) $zb_i + 1; ?></kbd><b><?php echo esc_html( $zb_k[0] ); ?></b><span><?php echo esc_html( $zb_k[1] ); ?></span></li>
		<?php endforeach; ?>
      </ul>
     </div>
    </div>
	<?php else : ?>
		<?php foreach ( $zb_v['stappen'] as $zb_i => $zb_k ) : ?>
    <div class="lr <?php echo $zb_i ? 'lr-vm' : 'lr-team'; ?>">
     <span class="lr-ic" aria-hidden="true"><?php if ( $zb_i ) : ?><svg viewBox="0 0 24 24"><circle cx="7" cy="12" r="3.5"/><circle cx="17" cy="12" r="3.5"/><path d="M7 15.5h10"/></svg><?php else : ?><svg viewBox="0 0 24 24"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg><?php endif; ?></span>
     <div><h3><?php echo esc_html( $zb_k[0] ); ?></h3><p><?php echo esc_html( $zb_k[1] ); ?></p></div>
    </div>
		<?php endforeach; ?>
	<?php endif; ?>
    <div class="lr lr-dicht">
     <span class="lr-ic" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="8"/><path d="M12 7.5V12l3 2"/></svg></span>
     <div><h3><?php echo esc_html( $zb_v['dicht'][0] ); ?></h3><p><?php echo esc_html( $zb_v['dicht'][1] ); ?></p></div>
    </div>
   </div>
  </div>
 </section>

 <section class="band fx" id="praktijk">
  <div class="wrap praktijk">
   <h2><?php echo esc_html( $zb_v['h2'] ); ?></h2>
   <dl>
	<?php foreach ( $zb_v['punten'] as $zb_k ) : ?>
    <div><dt><?php echo esc_html( $zb_k[0] ); ?></dt><dd><?php echo esc_html( $zb_k[1] ); ?></dd></div>
	<?php endforeach; ?>
   </dl>
  </div>
 </section>

<?php if ( $zb_pak ) : ?>
 <section class="band" id="pakket">
  <div class="wrap">
   <div class="vak-pk">
    <div class="vak-pk-l">
     <p class="past">Past het best bij <?php echo esc_html( mb_strtolower( $zb_v['naam'] ) ); ?></p>
     <h2><?php echo esc_html( $zb_pak['naam'] ); ?></h2>
     <p class="waarom"><?php echo esc_html( $zb_v['waarom'] ); ?></p>
     <div class="vak-prijs"><b><?php echo esc_html( zb_eur( $zb_pak['prijs'] ) ); ?></b><span>per gebruiker per maand, excl. btw</span></div>
     <a class="btn white" href="<?php echo esc_url( add_query_arg( 'pakket', $zb_pak['id'], $zb_best ) ); ?>">Kies <?php echo esc_html( $zb_pak['naam'] ); ?></a>
    </div>
    <ul class="vinkjes licht">
		<?php foreach ( $zb_pak['regels'] as $zb_r ) : ?>
     <li><?php echo esc_html( $zb_r ); ?></li>
		<?php endforeach; ?>
     <li>Je eerste nummer en de app voor iPhone en Android</li>
    </ul>
   </div>
	<?php if ( $zb_alt && $zb_alt['id'] !== $zb_pak['id'] ) : ?>
   <p class="vak-alt"><?php echo esc_html( sprintf( $zb_v['anders'][1], $zb_alt['naam'] . ' (' . zb_eur( $zb_alt['prijs'] ) . ' per maand)' ) ); ?> <a href="<?php echo esc_url( home_url( '/#tarieven' ) ); ?>">Vergelijk de pakketten</a></p>
	<?php endif; ?>
  </div>
 </section>
<?php endif; ?>

 <section class="band fx" id="terugbel">
  <div class="wrap terug">
   <div class="terug-txt">
    <h2>Liever eerst even overleggen?</h2>
    <p>Laat je nummer achter. We bellen je op een werkdag terug en lopen samen door hoe je lijn eruit moet zien. Je zit nergens aan vast.</p>
	<?php if ( $zb_reg ) : ?>
    <p class="regio">We werken in heel West-Brabant, met nummers uit je eigen plaats:</p>
    <ul class="net"><?php foreach ( $zb_reg as $zb_r ) : ?><li><b><?php echo esc_html( $zb_r['nn'] ); ?></b><?php echo esc_html( $zb_r['naam'] ); ?></li><?php endforeach; ?></ul>
	<?php endif; ?>
   </div>
   <div class="terug-form">
	<?php if ( $zb_ok ) : ?>
    <div class="terug-klaar" role="status"><h3>Dank je, we bellen je terug</h3><p>Je verzoek is binnen. Je hoort van ons op een werkdag.</p></div>
	<?php else : ?>
    <form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
     <input type="hidden" name="action" value="zb_terugbel">
     <input type="hidden" name="vak" value="<?php echo esc_attr( $zb_v['naam'] ); ?>">
		<?php wp_nonce_field( 'zb_terugbel', 'zb_nonce' ); ?>
     <p class="hp" aria-hidden="true"><label>Website<input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
		<?php if ( $zb_fout ) : ?><p class="fout" role="alert">Vul je naam en een telefoonnummer in, dan kunnen we je bellen.</p><?php endif; ?>
     <label>Naam<input type="text" name="naam" required autocomplete="name"></label>
     <label>Bedrijf<input type="text" name="bedrijf" autocomplete="organization"></label>
     <label>Telefoonnummer<input type="tel" name="tel" required autocomplete="tel" inputmode="tel"></label>
     <label>Wanneer schikt het?<select name="moment"><option value="maakt-niet-uit">Maakt niet uit</option><option value="ochtend">In de ochtend</option><option value="middag">In de middag</option></select></label>
     <button class="btn" type="submit">Bel mij terug</button>
     <p class="small">We gebruiken je nummer alleen om je hierover te bellen.<?php if ( $zb_priv = zb_pagina_url( 'privacy' ) ) : ?> <a href="<?php echo esc_url( $zb_priv ); ?>">Privacyverklaring</a><?php endif; ?></p>
    </form>
	<?php endif; ?>
   </div>
  </div>
 </section>

 <div class="plak" id="plak"><a class="btn" href="#terugbel">Bel mij terug</a></div>
</main>
<?php
get_footer();
