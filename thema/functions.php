<?php
/**
 * Weerladen
 *
 * @package weerladen
 */

defined( 'ABSPATH' ) || exit;

define( 'WL_VERSIE', '1.0.0' );
define( 'WL_BRON', 'https://raw.githubusercontent.com/aabcommunity-lgtm/zakelijk-bellen-thema/weerladen/' );

require_once __DIR__ . '/inc/inhoud.php';
require_once __DIR__ . '/inc/formulieren.php';

/* ------------------------------------------------------------------ */
/* Instellingen (Weergave > Customizer > Weerladen)                    */
/* ------------------------------------------------------------------ */

function wl_standaard() {
	return array(
		'merk'           => 'Weerladen',
		'bedrijf'        => '',
		'kvk'            => '',
		'adres'          => '',
		'email'          => '',
		'telefoon'       => '',
		'mail_aan'       => get_option( 'admin_email' ),
		'bedankje'       => '',
		'klusbedrag'     => '',
		'partners_tonen' => 0,
		'partners'       => '',
		'tijdelijk'      => 1,
	);
}

function wl( $sleutel ) {
	$std = wl_standaard();
	$w   = get_theme_mod( 'wl_' . $sleutel, $std[ $sleutel ] ?? '' );
	return is_string( $w ) ? trim( $w ) : $w;
}

/** Aangesloten installateurs, alleen als de schakelaar aan staat. Regel: Naam|Plaats|KvK|Merken */
function wl_partners() {
	if ( ! wl( 'partners_tonen' ) ) {
		return array();
	}
	$uit = array();
	foreach ( preg_split( '/\r\n|\n/', wl( 'partners' ) ) as $r ) {
		$d = array_map( 'trim', explode( '|', $r ) );
		if ( count( $d ) >= 3 && $d[0] !== '' && preg_match( '/^\d{8}$/', $d[2] ) ) {
			$uit[] = array( 'naam' => $d[0], 'plaats' => $d[1], 'kvk' => $d[2], 'merken' => $d[3] ?? '' );
		}
	}
	return $uit;
}

function wl_tel_link( $tel ) {
	$c = preg_replace( '/[^\d+]/', '', $tel );
	if ( strpos( $c, '0' ) === 0 ) {
		$c = '+31' . substr( $c, 1 );
	}
	return 'tel:' . $c;
}

add_action( 'customize_register', function ( $wp ) {
	$wp->add_section( 'wl', array( 'title' => 'Weerladen', 'priority' => 30 ) );
	$velden = array(
		'merk'           => array( 'Merknaam', 'text', '' ),
		'bedrijf'        => array( 'Bedrijfsnaam (zoals bij de KvK)', 'text', 'Verschijnt in de voettekst, de privacyverklaring en de voorwaarden. Leeg = niet tonen.' ),
		'kvk'            => array( 'KvK-nummer', 'text', '' ),
		'adres'          => array( 'Vestigingsadres', 'text', 'Straat, postcode en plaats.' ),
		'email'          => array( 'E-mailadres voor bezoekers', 'email', '' ),
		'telefoon'       => array( 'Telefoonnummer', 'text', 'Leeg = geen nummer op de site.' ),
		'mail_aan'       => array( 'Meldingen van aanvragen naar', 'email', '' ),
		'bedankje'       => array( 'Bedankje voor de prijscheck', 'text', 'Bijvoorbeeld: een cadeaubon van 5 euro. Leeg = niet noemen.' ),
		'klusbedrag'     => array( 'Bedrag per uitgevoerde klus voor installateurs', 'text', 'Bijvoorbeeld 30. Leeg = niet op de site.' ),
		'partners_tonen' => array( 'Aangesloten installateurs op de site tonen', 'checkbox', 'Pas aanzetten als er echte installateurs zijn aangesloten.' ),
		'partners'       => array( 'Aangesloten installateurs', 'textarea', 'Eén per regel: Naam|Plaats|KvK-nummer|Merken' ),
		'tijdelijk'      => array( 'Niet laten vinden door zoekmachines', 'checkbox', 'Aan laten zolang de site op het tijdelijke domein staat.' ),
	);
	$std = wl_standaard();
	foreach ( $velden as $k => $v ) {
		$wp->add_setting( 'wl_' . $k, array(
			'default'           => $std[ $k ],
			'sanitize_callback' => 'checkbox' === $v[1] ? 'absint' : ( 'textarea' === $v[1] ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
		) );
		$wp->add_control( 'wl_' . $k, array( 'label' => $v[0], 'type' => $v[1], 'section' => 'wl', 'description' => $v[2] ) );
	}
} );

/* ------------------------------------------------------------------ */
/* Thema                                                               */
/* ------------------------------------------------------------------ */

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'responsive-embeds' );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'weerladen', get_stylesheet_uri(), array(), WL_VERSIE );
	wp_enqueue_script( 'weerladen', get_theme_file_uri( 'assets/js/site.js' ), array(), WL_VERSIE, array( 'strategy' => 'defer', 'in_footer' => true ) );
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
}, 20 );

add_action( 'wp_head', function () {
	foreach ( array( 'schibsted-grotesk', 'hanken-grotesk' ) as $f ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( get_theme_file_uri( "assets/fonts/$f.woff2" ) ) );
	}
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( get_theme_file_uri( 'assets/img/icoon.svg' ) ) );
	printf( '<meta name="theme-color" content="#1B1E22">' . "\n" );
	$beschr = wl_beschrijving();
	if ( $beschr ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $beschr ) );
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $beschr ) );
	}
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( wp_get_document_title() ) );
	printf( '<meta property="og:type" content="website">' . "\n" );
	printf( '<meta property="og:image" content="%s">' . "\n", esc_url( get_theme_file_uri( 'assets/img/storing-oprit.jpg' ) ) );
	printf( '<meta property="og:locale" content="nl_NL">' . "\n" );
	if ( wl( 'bedrijf' ) && wl( 'kvk' ) ) {
		$org = array(
			'@context' => 'https://schema.org',
			'@type'    => 'Organization',
			'name'     => wl( 'merk' ),
			'legalName'=> wl( 'bedrijf' ),
			'url'      => home_url( '/' ),
			'logo'     => get_theme_file_uri( 'assets/img/icoon.svg' ),
		);
		if ( wl( 'email' ) ) {
			$org['email'] = wl( 'email' );
		}
		echo '<script type="application/ld+json">' . wp_json_encode( $org, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
	}
}, 2 );

remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );

/** Paginatitels en omschrijvingen per pagina. */
function wl_paginas() {
	return array(
		'storingen'          => array( 'Storingen', 'Laadpaal storing: wat je zelf kunt nakijken', 'Je laadpaal laadt niet, de aardlek springt of het lampje knippert? Zo kijk je zelf na wat er aan de hand is, en wanneer je een installateur nodig hebt.' ),
		'zo-werkt-het'       => array( 'Zo werkt het', 'Zo werkt Weerladen', 'Wat er gebeurt nadat je een reparatie aanvraagt, wat een installateur ongeveer kost en wie waarvoor verantwoordelijk is.' ),
		'aanvragen'          => array( 'Reparatie aanvragen', 'Reparatie van je laadpaal aanvragen', 'Vraag gratis een installateur aan voor je laadpaal. Vertel wat er aan de hand is; een installateur uit je regio belt je met een prijs.' ),
		'voor-installateurs' => array( 'Voor installateurs', 'Laadpaalklussen voor installateurs', 'Repareer jij laadpalen? Krijg storingsklussen in je eigen regio. Geen abonnement, je betaalt alleen per uitgevoerde klus.' ),
		'over-weerladen'     => array( 'Over Weerladen', 'Over Weerladen', 'Wie we zijn, wat we doen en wat we niet doen.' ),
		'privacy'            => array( 'Privacyverklaring', 'Privacyverklaring', 'Welke gegevens Weerladen verwerkt, waarom, en wat je rechten zijn.' ),
		'voorwaarden'        => array( 'Voorwaarden', 'Voorwaarden', 'De voorwaarden voor het gebruik van Weerladen.' ),
		'bedankt'            => array( 'Aanvraag ontvangen', 'Je aanvraag is binnen', '' ),
	);
}

function wl_beschrijving() {
	if ( is_front_page() ) {
		return 'Laadpaal kapot of laadt hij niet? Vraag gratis een installateur aan die laadpalen repareert. Hij belt je met een prijs voordat hij komt.';
	}
	if ( is_page() ) {
		$p = wl_paginas()[ get_post_field( 'post_name', get_queried_object_id() ) ] ?? null;
		if ( $p ) {
			return $p[2];
		}
		$ex = get_post_field( 'post_excerpt', get_queried_object_id() );
		return $ex ? wp_strip_all_tags( $ex ) : '';
	}
	return '';
}

add_filter( 'document_title_parts', function ( $t ) {
	if ( is_page() ) {
		$p = wl_paginas()[ get_post_field( 'post_name', get_queried_object_id() ) ] ?? null;
		if ( $p ) {
			$t['title'] = $p[1];
		}
	}
	if ( is_front_page() ) {
		$t = array( 'title' => 'Laadpaal storing? Vraag een installateur aan', 'site' => wl( 'merk' ) );
	}
	return $t;
} );
add_filter( 'document_title_separator', function () {
	return '|';
} );

/* Zoekmachines weren zolang de site tijdelijk is */
add_filter( 'wp_robots', function ( $r ) {
	if ( wl( 'tijdelijk' ) || is_page( 'bedankt' ) ) {
		$r['noindex']  = true;
		$r['nofollow'] = (bool) wl( 'tijdelijk' );
		unset( $r['max-image-preview'] );
	}
	return $r;
} );
add_filter( 'robots_txt', function ( $txt ) {
	return wl( 'tijdelijk' ) ? "User-agent: *\nDisallow: /\n" : $txt;
}, 99 );

/* Pagina's aanmaken bij activeren en na elke update */
function wl_pagina_aanmaken() {
	foreach ( wl_paginas() as $slug => $p ) {
		if ( ! get_page_by_path( $slug ) ) {
			wp_insert_post( array(
				'post_type'   => 'page',
				'post_status' => 'publish',
				'post_name'   => $slug,
				'post_title'  => $p[0],
				'post_content'=> '',
			) );
		}
	}
	$priv = get_page_by_path( 'privacy' );
	if ( $priv ) {
		update_option( 'wp_page_for_privacy_policy', $priv->ID );
	}
	update_option( 'show_on_front', 'posts' );
	if ( get_option( 'permalink_structure' ) === '' ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	flush_rewrite_rules();
	update_option( 'wl_paginas_versie', WL_VERSIE );
}
add_action( 'after_switch_theme', 'wl_pagina_aanmaken' );
add_action( 'init', function () {
	if ( get_option( 'wl_paginas_versie' ) !== WL_VERSIE ) {
		wl_pagina_aanmaken();
	}
}, 20 );

/* Template per pagina-slug */
add_filter( 'template_include', function ( $t ) {
	if ( is_page() ) {
		$slug = get_post_field( 'post_name', get_queried_object_id() );
		$f    = __DIR__ . '/paginas/' . sanitize_file_name( $slug ) . '.php';
		if ( isset( wl_paginas()[ $slug ] ) && file_exists( $f ) ) {
			return $f;
		}
	}
	return $t;
} );

/* Geen standaard WordPress-rommel voor bezoekers */
add_action( 'template_redirect', function () {
	if ( is_author() || is_attachment() || ( is_date() ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
} );
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'rest_endpoints', function ( $e ) {
	if ( ! current_user_can( 'list_users' ) ) {
		unset( $e['/wp/v2/users'], $e['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $e;
} );

/** Afbeelding uit het thema met breedtes. */
function wl_foto( $naam, $alt, $sizes = '100vw', $attr = '' ) {
	$basis = get_theme_file_uri( 'assets/img/' );
	$set   = array();
	foreach ( array( 640, 1024, 1536 ) as $w ) {
		if ( file_exists( __DIR__ . "/assets/img/$naam-$w.webp" ) ) {
			$set[] = esc_url( $basis . "$naam-$w.webp" ) . " {$w}w";
		}
	}
	$dim = @getimagesize( __DIR__ . "/assets/img/$naam.jpg" );
	return sprintf(
		'<picture><source type="image/webp" srcset="%s" sizes="%s"><img src="%s" alt="%s" width="%d" height="%d" %s></picture>',
		implode( ', ', $set ),
		esc_attr( $sizes ),
		esc_url( $basis . "$naam.jpg" ),
		esc_attr( $alt ),
		$dim ? $dim[0] : 1536,
		$dim ? $dim[1] : 1024,
		$attr
	);
}

/** De statusring uit het logo. */
function wl_ring( $class = '' ) {
	return '<svg class="ring ' . esc_attr( $class ) . '" viewBox="0 0 100 100" aria-hidden="true"><circle cx="50" cy="50" r="46" pathLength="100" class="ring-spoor"/><circle cx="50" cy="50" r="46" pathLength="100" class="ring-vol"/></svg>';
}

function wl_logo() {
	return '<svg class="merkteken" viewBox="0 0 64 64" aria-hidden="true"><circle cx="32" cy="32" r="29" fill="none" stroke="currentColor" stroke-opacity=".16" stroke-width="4"/><path d="M32 3a29 29 0 1 1 -27.6 20" fill="none" stroke="#C75B2A" stroke-width="4" stroke-linecap="round"/><path d="M19.5 20.5h25l2.6 3.2a17 17 0 1 1 -30.2 0z" fill="currentColor"/><g class="pen"><circle cx="28" cy="25" r="1.8"/><circle cx="36" cy="25" r="1.8"/><circle cx="22.8" cy="32.6" r="2.9"/><circle cx="32" cy="32.6" r="2.9"/><circle cx="41.2" cy="32.6" r="2.9"/><circle cx="27.4" cy="41" r="2.9"/><circle cx="36.6" cy="41" r="2.9"/></g></svg>';
}

/* ------------------------------------------------------------------ */
/* Updates: nieuwe versies komen vanzelf binnen                         */
/* ------------------------------------------------------------------ */

function wl_update_info( $vers = false ) {
	$info = $vers ? false : get_site_transient( 'wl_update_info' );
	if ( false === $info ) {
		$r    = wp_remote_get( WL_BRON . 'versie.json', array( 'timeout' => 10, 'redirection' => 5 ) );
		$info = ( ! is_wp_error( $r ) && 200 === wp_remote_retrieve_response_code( $r ) ) ? json_decode( wp_remote_retrieve_body( $r ), true ) : array();
		set_site_transient( 'wl_update_info', is_array( $info ) ? $info : array(), HOUR_IN_SECONDS );
	}
	return is_array( $info ) ? $info : array();
}

add_filter( 'pre_set_site_transient_update_themes', function ( $t ) {
	if ( ! is_object( $t ) ) {
		return $t;
	}
	$slug = get_template();
	$info = wl_update_info();
	if ( ! empty( $info['version'] ) && ! empty( $info['package'] ) && version_compare( $info['version'], WL_VERSIE, '>' ) ) {
		$t->response[ $slug ] = array(
			'theme'       => $slug,
			'new_version' => $info['version'],
			'url'         => home_url( '/' ),
			'package'     => $info['package'],
		);
	} else {
		unset( $t->response[ $slug ] );
	}
	return $t;
} );

add_filter( 'auto_update_theme', function ( $update, $item ) {
	return ( isset( $item->theme ) && get_template() === $item->theme ) ? true : $update;
}, 10, 2 );

add_action( 'upgrader_process_complete', function () {
	delete_site_transient( 'wl_update_info' );
} );

/* Elk uur zelf kijken en meteen bijwerken, zonder te wachten op de WordPress-ronde van 12 uur */
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'wl_zelf_bijwerken' ) ) {
		wp_schedule_event( time() + 300, 'hourly', 'wl_zelf_bijwerken' );
	}
} );
add_action( 'wl_zelf_bijwerken', 'wl_zelf_bijwerken' );
function wl_zelf_bijwerken() {
	$info = wl_update_info( true );
	if ( empty( $info['version'] ) || empty( $info['package'] ) || ! version_compare( $info['version'], WL_VERSIE, '>' ) ) {
		return;
	}
	require_once ABSPATH . 'wp-admin/includes/class-wp-upgrader.php';
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/misc.php';
	delete_site_transient( 'update_themes' );
	wp_update_themes();
	$up = new Theme_Upgrader( new Automatic_Upgrader_Skin() );
	$up->upgrade( get_template() );
}
