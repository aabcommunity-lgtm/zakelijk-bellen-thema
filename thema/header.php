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
?>
<header class="top" id="top">
 <div class="wrap bar">
  <a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( zb( 'merk' ) ); ?>, home"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/img/wolk.svg' ) ); ?>" alt="" width="54" height="34"><span><?php echo zb_merk_html(); // phpcs:ignore ?></span></a>
  <nav class="main" id="nav" aria-label="Hoofdmenu">
   <a href="<?php echo esc_url( $zb_home ); ?>#hoe">Hoe het werkt</a>
   <a href="<?php echo esc_url( $zb_home ); ?>#functies">Mogelijkheden</a>
   <a href="<?php echo esc_url( $zb_home ); ?>#service">Installatie</a>
   <a href="<?php echo esc_url( $zb_home ); ?>#tarieven">Tarieven</a>
   <a href="<?php echo esc_url( $zb_home ); ?>#vragen">Vragen</a>
   <?php if ( $zb_inlog ) : ?><a class="mob" href="<?php echo esc_url( $zb_inlog ); ?>">Inloggen</a><?php endif; ?>
   <a class="mob" href="<?php echo esc_url( home_url( '/bestellen/' ) ); ?>">Nummer kiezen</a>
  </nav>
  <?php if ( $zb_inlog ) : ?><a class="login" href="<?php echo esc_url( $zb_inlog ); ?>">Inloggen</a><?php endif; ?>
  <a class="btn" href="<?php echo esc_url( home_url( '/bestellen/' ) ); ?>">Nummer kiezen</a>
  <button id="menu" aria-label="Menu" aria-expanded="false" aria-controls="nav"><span></span><span></span><span></span></button>
 </div>
</header>
