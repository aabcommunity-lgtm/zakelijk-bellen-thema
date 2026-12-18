<?php defined( 'ABSPATH' ) || exit; ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php
wp_body_open();
$zb_home  = is_front_page() ? '' : home_url( '/' );
$zb_inlog = zb( 'inlog_url' );
$zb_ktel  = zb( 'telefoon' );
?>
<header class="top" id="top">
 <div class="wrap bar">
  <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( zb( 'merk' ) ); ?>, home"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/wolk.svg' ) ); ?>" alt="" width="54" height="34"><span><?php echo zb_merk_html(); // phpcs:ignore ?></span></a>
  <nav class="main" id="nav" aria-label="Hoofdmenu">
   <a href="<?php echo esc_url( $zb_home ); ?>#hoe">Hoe het werkt</a>
   <a href="<?php echo esc_url( $zb_home ); ?>#functies">Mogelijkheden</a>
   <a href="<?php echo esc_url( $zb_home ); ?>#tarieven">Tarieven</a>
   <a href="<?php echo esc_url( $zb_home ); ?>#vragen">Vragen</a>
   <?php if ( $zb_inlog ) : ?><a class="mob" href="<?php echo esc_url( $zb_inlog ); ?>">Inloggen</a><?php endif; ?>
   <a class="mob" href="<?php echo esc_url( home_url( '/bestellen/' ) ); ?>">Nummer kiezen</a>
  </nav>
  <?php if ( $zb_ktel ) : ?><a class="tel-kop" href="<?php echo esc_url( zb_tel_link( $zb_ktel ) ); ?>"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6.5 3.5h3l1.5 4-2 1.5a11 11 0 0 0 6 6l1.5-2 4 1.5v3a2 2 0 0 1-2.2 2A16.5 16.5 0 0 1 4.5 5.7a2 2 0 0 1 2-2.2z"/></svg><span><?php echo esc_html( $zb_ktel ); ?></span></a><?php endif; ?>
  <?php if ( $zb_inlog ) : ?><a class="login" href="<?php echo esc_url( $zb_inlog ); ?>">Inloggen</a><?php endif; ?>
  <a class="btn" href="<?php echo esc_url( home_url( '/bestellen/' ) ); ?>">Nummer kiezen</a>
  <button id="menu" aria-label="Menu" aria-expanded="false" aria-controls="nav"><span></span><span></span><span></span></button>
 </div>
</header>
