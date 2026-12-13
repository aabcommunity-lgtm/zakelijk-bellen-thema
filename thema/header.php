<?php defined( 'ABSPATH' ) || exit; ?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="sla-over" href="#inhoud">Naar de inhoud</a>
<header class="kop">
 <div class="wrap balk">
  <a class="merk" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( wl( 'merk' ) ); ?>, naar de startpagina"><?php echo wl_logo(); // phpcs:ignore ?><span><?php echo esc_html( strtolower( wl( 'merk' ) ) ); ?></span></a>
  <nav class="menu" id="menu" aria-label="Hoofdmenu">
   <a href="<?php echo esc_url( home_url( '/storingen/' ) ); ?>"<?php echo is_page( 'storingen' ) ? ' aria-current="page"' : ''; ?>>Storingen</a>
   <a href="<?php echo esc_url( home_url( '/zo-werkt-het/' ) ); ?>"<?php echo is_page( 'zo-werkt-het' ) ? ' aria-current="page"' : ''; ?>>Zo werkt het</a>
   <a href="<?php echo esc_url( home_url( '/zo-werkt-het/#kosten' ) ); ?>">Kosten</a>
   <a href="<?php echo esc_url( home_url( '/voor-installateurs/' ) ); ?>"<?php echo is_page( 'voor-installateurs' ) ? ' aria-current="page"' : ''; ?>>Voor installateurs</a>
   <?php if ( wl( 'telefoon' ) ) : ?><a class="tel" href="<?php echo esc_attr( wl_tel_link( wl( 'telefoon' ) ) ); ?>"><?php echo esc_html( wl( 'telefoon' ) ); ?></a><?php endif; ?>
  </nav>
  <a class="knop" href="<?php echo esc_url( home_url( '/aanvragen/' ) ); ?>"><span class="lang">Reparatie aanvragen</span><span class="kort">Aanvragen</span></a>
  <button class="hamburger" aria-label="Menu" aria-expanded="false" aria-controls="menu"><span></span><span></span></button>
 </div>
</header>
<main id="inhoud">
