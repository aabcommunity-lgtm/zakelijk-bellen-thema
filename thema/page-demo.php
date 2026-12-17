<?php
/* Template voor de demo van de klantomgeving. */
$zb_u = get_template_directory_uri() . '/assets';
$zb_v = ZB_VERSIE;
$zb_merk = zb( 'merk' );
$zb_best = zb_pagina_url( 'bestellen' );
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="robots" content="noindex">
<title><?php echo esc_html( 'Klantomgeving bekijken - ' . $zb_merk ); ?></title>
<link rel="icon" href="<?php echo esc_url( $zb_u ); ?>/img/wolk.svg">
<link rel="stylesheet" href="<?php echo esc_url( $zb_u . '/demo/app.css?ver=' . $zb_v ); ?>">
</head>
<body>
<svg width="0" height="0" style="position:absolute" aria-hidden="true">
 <symbol id="i-huis" viewBox="0 0 24 24"><path d="M4 10.5 12 4l8 6.5V19a1 1 0 0 1-1 1h-4.5v-5.5h-5V20H5a1 1 0 0 1-1-1z"/></symbol>
 <symbol id="i-nr" viewBox="0 0 24 24"><path d="M6.6 3.5h2.6l1.4 4-1.9 1.3a10.5 10.5 0 0 0 6.5 6.5l1.3-1.9 4 1.4v2.6a2 2 0 0 1-2.2 2A16.5 16.5 0 0 1 4.6 5.7a2 2 0 0 1 2-2.2z"/></symbol>
 <symbol id="i-team" viewBox="0 0 24 24"><circle cx="9" cy="8.5" r="3.2"/><path d="M3 19.5c.6-3.3 3-5 6-5s5.4 1.7 6 5"/><path d="M15.5 5.6a3 3 0 0 1 0 5.8M17.5 14.7c1.8.6 3 2.2 3.5 4.8"/></symbol>
 <symbol id="i-lijst" viewBox="0 0 24 24"><path d="M8 6.5h12M8 12h12M8 17.5h12"/><circle cx="4.3" cy="6.5" r=".9"/><circle cx="4.3" cy="12" r=".9"/><circle cx="4.3" cy="17.5" r=".9"/></symbol>
 <symbol id="i-bon" viewBox="0 0 24 24"><path d="M6 3.5h12v17l-3-1.8-3 1.8-3-1.8-3 1.8z"/><path d="M9 8.5h6M9 12h6M9 15.5h3.5"/></symbol>
 <symbol id="i-in" viewBox="0 0 24 24"><path d="M17 7 7 17M7 9.5V17h7.5"/></symbol>
 <symbol id="i-uit" viewBox="0 0 24 24"><path d="M7 17 17 7M9.5 7H17v7.5"/></symbol>
 <symbol id="i-mis" viewBox="0 0 24 24"><path d="M4.5 7.5 11 14l4.5-4.5M15.5 13.5v-4h-4"/><path d="M3.5 18.5c5-2.6 12-2.6 17 0"/></symbol>
 <symbol id="i-vm" viewBox="0 0 24 24"><circle cx="6.5" cy="12.5" r="3.5"/><circle cx="17.5" cy="12.5" r="3.5"/><path d="M6.5 16h11"/></symbol>
 <symbol id="i-play" viewBox="0 0 24 24"><path d="M8 5.5v13l10.5-6.5z"/></symbol>
 <symbol id="i-pauze" viewBox="0 0 24 24"><path d="M8.5 5.5v13M15.5 5.5v13"/></symbol>
 <symbol id="i-klok" viewBox="0 0 24 24"><circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/></symbol>
 <symbol id="i-bericht" viewBox="0 0 24 24"><path d="M4.5 5.5h15v10h-8l-4.5 3.5v-3.5H4.5z"/></symbol>
 <symbol id="i-menu" viewBox="0 0 24 24"><circle cx="6.5" cy="6.5" r="1.3"/><circle cx="12" cy="6.5" r="1.3"/><circle cx="17.5" cy="6.5" r="1.3"/><circle cx="6.5" cy="12" r="1.3"/><circle cx="12" cy="12" r="1.3"/><circle cx="17.5" cy="12" r="1.3"/><circle cx="12" cy="17.5" r="1.3"/></symbol>
 <symbol id="i-door" viewBox="0 0 24 24"><path d="M4 12h12.5M12.5 7.5 17 12l-4.5 4.5M20 5v14"/></symbol>
 <symbol id="i-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
 <symbol id="i-vink" viewBox="0 0 24 24"><path d="m5 12.5 4.5 4.5L19 7.5"/></symbol>
 <symbol id="i-pijl" viewBox="0 0 24 24"><path d="M15 5.5 8.5 12l6.5 6.5"/></symbol>
 <symbol id="i-neer" viewBox="0 0 24 24"><path d="m6.5 9.5 5.5 5.5 5.5-5.5"/></symbol>
 <symbol id="i-x" viewBox="0 0 24 24"><path d="M6.5 6.5l11 11M17.5 6.5l-11 11"/></symbol>
 <symbol id="i-mob" viewBox="0 0 24 24"><rect x="7" y="3" width="10" height="18" rx="2.2"/><path d="M11 17.5h2"/></symbol>
 <symbol id="i-pc" viewBox="0 0 24 24"><rect x="3.5" y="5" width="17" height="11" rx="1.5"/><path d="M2 19h20"/></symbol>
 <symbol id="i-toestel" viewBox="0 0 24 24"><path d="M5 9.5c0-3 3-4.5 7-4.5s7 1.5 7 4.5v1H15V8.5H9v2H5z"/><path d="M6.5 12.5h11l1.5 7H5z"/><circle cx="12" cy="16" r="1.5"/></symbol>
 <symbol id="i-test" viewBox="0 0 24 24"><path d="M5 12h3l2.5-6 3 12 2.5-6h3"/></symbol>
 <symbol id="i-kal" viewBox="0 0 24 24"><rect x="4" y="5.5" width="16" height="14" rx="1.5"/><path d="M4 10h16M8.5 3.5v4M15.5 3.5v4"/></symbol>
 <symbol id="i-zoek" viewBox="0 0 24 24"><circle cx="10.5" cy="10.5" r="6"/><path d="m15 15 5 5"/></symbol>
 <symbol id="i-down" viewBox="0 0 24 24"><path d="M12 4.5v10M7.5 10.5 12 15l4.5-4.5M5 19.5h14"/></symbol>
 <symbol id="i-meer" viewBox="0 0 24 24"><circle cx="5.5" cy="12" r="1.3"/><circle cx="12" cy="12" r="1.3"/><circle cx="18.5" cy="12" r="1.3"/></symbol>
 <symbol id="i-maan" viewBox="0 0 24 24"><path d="M19 14.5A7.5 7.5 0 0 1 9.5 5a7.5 7.5 0 1 0 9.5 9.5z"/></symbol>
</svg>
<div class="demo-balk"><span><b>Voorbeeld</b><span class="weg"> van de klantomgeving, met verzonnen gegevens. Klik gerust overal op.</span></span><span class="rechts"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Terug naar de site</a><?php if ( $zb_best ) : ?><a class="btn-k" href="<?php echo esc_url( $zb_best ); ?>">Nummer kiezen</a><?php endif; ?></span></div>
<div class="app">
 <aside class="side">
  <a class="merk" href="#overzicht" aria-label="<?php echo esc_attr( zb( 'merk' ) ); ?>, naar het overzicht"><img src="<?php echo esc_url( $zb_u ); ?>/img/wolk.svg" alt=""><span data-merk></span></a>
  <nav class="nav" id="nav"></nav>
  <div class="side-voet">
   <button class="ik" id="ik-knop" type="button"></button>
  </div>
 </aside>
 <header class="topmob">
  <a class="merk" href="#overzicht" aria-label="<?php echo esc_attr( zb( 'merk' ) ); ?>, naar het overzicht"><img src="<?php echo esc_url( $zb_u ); ?>/img/wolk.svg" alt=""><span data-merk></span></a>
  <button class="ik" id="ik-knop-m" type="button"></button>
 </header>
 <main class="main" id="main"></main>
 <nav class="tabs-mob" id="tabs"></nav>
</div>

<div class="lade-bg" id="lade-bg"></div>
<aside class="lade" id="lade" aria-hidden="true"></aside>
<div class="toast" id="toast" role="status"><svg class="ico"><use href="#i-vink"/></svg><span></span></div>
<div class="demo" id="demo"><span>Voorbeeld</span><button type="button" data-demo="vol" aria-pressed="true">In gebruik</button><button type="button" data-demo="nieuw" aria-pressed="false">Net besteld</button></div>

<script>window.ZB_MERK=<?php echo wp_json_encode( $zb_merk ); ?>;</script>
<script src="<?php echo esc_url( $zb_u . '/demo/app.js?ver=' . $zb_v ); ?>"></script>
</body>
</html>
