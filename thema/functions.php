<?php
/**
 * Zakelijk Bellen
 *
 * @package zakelijk-bellen
 */

defined( 'ABSPATH' ) || exit;

define( 'ZB_VERSIE', '1.0.13' );
define( 'ZB_BRON', 'https://raw.githubusercontent.com/aabcommunity-lgtm/zakelijk-bellen-thema/main/' );

/* ------------------------------------------------------------------ */
/* Instellingen                                                        */
/* ------------------------------------------------------------------ */

function zb_standaard() {
	return array(
		'merk'        => 'Belwolk',
		'merk_vet'    => 3,
		'telefoon'    => '',
		'email'       => '',
		'mail_aan'    => get_option( 'admin_email' ),
		'inlog_url'   => '',
		'voorbeeld_nr' => '',
		'bedrijf_naam' => '',
		'kvk'          => '',
		'btw'          => '',
		'adres'        => '',
		'acm'          => 0,
		'service_tijd' => '',
		'subverwerkers' => '',
		'storing_stand' => 'ok',
		'storing_tekst' => '',
		'storing_log'   => '',
		'regios'      => "Breda|076\nEtten-Leur|076\nRoosendaal|0165\nBergen op Zoom|0164\nLandelijk|085\nRotterdam|010\nTilburg|013\nAmsterdam|020\nUtrecht|030",
		'nummers'     => '',
		'jaarkorting' => 10,
		'extra_nr'    => '2,50',
		'uitgelicht'  => 2,
		'p1_naam'     => 'Basis',
		'p1_prijs'    => '9',
		'p1_wie'      => "Voor de zzp'er die vooral mobiel werkt.",
		'p1_regels'   => "Vast nummer op je mobiel\nVoicemail in je mail\nOpeningstijden\nBellen € 0,05 per minuut",
		'p2_naam'     => 'Zaak',
		'p2_prijs'    => '17',
		'p2_wie'      => 'Voor kleine teams die samen de telefoon doen.',
		'p2_regels'   => "Alles van Basis\nOnbeperkt bellen binnen NL\nWelkomstbericht\nDoorverbinden naar collega's\nBellen vanuit je browser",
		'p3_naam'     => 'Kantoor',
		'p3_prijs'    => '24',
		'p3_wie'      => 'Voor bedrijven met een receptie of klantenservice.',
		'p3_regels'   => "Alles van Zaak\nKeuzemenu\nWachtrij met muziek\nGesprekken opnemen\nKoppeling met je CRM",
	);
}

function zb( $sleutel ) {
	$std = zb_standaard();
	$w   = get_theme_mod( 'zb_' . $sleutel, $std[ $sleutel ] ?? '' );
	return is_string( $w ) ? trim( $w ) : $w;
}

function zb_prijs_getal( $tekst ) {
	return (float) str_replace( ',', '.', preg_replace( '/[^0-9,\.]/', '', (string) $tekst ) );
}

function zb_eur( $getal ) {
	$s = number_format( (float) $getal, 2, ',', '.' );
	return '€ ' . ( substr( $s, -3 ) === ',00' ? substr( $s, 0, -3 ) . ',-' : $s );
}

function zb_regios() {
	$uit = array();
	foreach ( preg_split( '/\r\n|\n/', zb( 'regios' ) ) as $r ) {
		$d = array_map( 'trim', explode( '|', $r ) );
		if ( count( $d ) === 2 && $d[0] !== '' && preg_match( '/^0\d{1,3}$/', $d[1] ) ) {
			$uit[] = array( 'naam' => $d[0], 'nn' => $d[1] );
		}
	}
	return $uit;
}

function zb_nummers() {
	$uit = array();
	foreach ( preg_split( '/\r\n|\n/', zb( 'nummers' ) ) as $r ) {
		$cijfers = preg_replace( '/\D/', '', $r );
		if ( strlen( $cijfers ) === 10 && $cijfers[0] === '0' ) {
			$uit[] = zb_nummer_netjes( $cijfers );
		}
	}
	return array_values( array_unique( $uit ) );
}

function zb_nummer_netjes( $c ) {
	$nn4 = array( '0111','0113','0114','0115','0117','0118','0161','0162','0164','0165','0166','0167','0168','0172','0174','0180','0181','0182','0183','0184','0186','0187','0222','0223','0224','0226','0227','0228','0229','0251','0252','0255','0294','0297','0299','0313','0314','0315','0316','0317','0318','0320','0321','0341','0342','0343','0344','0345','0346','0347','0348','0411','0412','0413','0416','0418','0475','0478','0481','0485','0486','0487','0488','0492','0493','0495','0497','0499','0511','0512','0513','0514','0515','0516','0517','0518','0519','0521','0522','0523','0524','0525','0527','0528','0529','0541','0543','0544','0545','0546','0547','0548','0561','0562','0566','0570','0571','0572','0573','0575','0577','0578','0591','0592','0593','0594','0595','0596','0597','0598','0599' );
	if ( in_array( substr( $c, 0, 4 ), $nn4, true ) ) {
		return substr( $c, 0, 4 ) . ' ' . substr( $c, 4, 2 ) . ' ' . substr( $c, 6, 2 ) . ' ' . substr( $c, 8, 2 );
	}
	return substr( $c, 0, 3 ) . ' ' . substr( $c, 3, 3 ) . ' ' . substr( $c, 6, 2 ) . ' ' . substr( $c, 8, 2 );
}

function zb_pakketten() {
	$uit = array();
	for ( $i = 1; $i <= 3; $i++ ) {
		$naam = zb( "p{$i}_naam" );
		if ( $naam === '' ) {
			continue;
		}
		$uit[] = array(
			'id'     => sanitize_title( $naam ),
			'naam'   => $naam,
			'prijs'  => zb_prijs_getal( zb( "p{$i}_prijs" ) ),
			'wie'    => zb( "p{$i}_wie" ),
			'regels' => array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\n/', zb( "p{$i}_regels" ) ) ) ) ),
			'hot'    => (int) zb( 'uitgelicht' ) === $i,
		);
	}
	return $uit;
}

function zb_merk_html() {
	$naam = zb( 'merk' );
	$vet  = max( 0, (int) zb( 'merk_vet' ) );
	return '<b>' . esc_html( mb_substr( $naam, 0, $vet ) ) . '</b>' . esc_html( mb_substr( $naam, $vet ) );
}

function zb_tel_link( $tel ) {
	$c = preg_replace( '/[^\d+]/', '', $tel );
	if ( strpos( $c, '0' ) === 0 ) {
		$c = '+31' . substr( $c, 1 );
	}
	return 'tel:' . $c;
}

add_action( 'customize_register', function ( $wpc ) {
	$std = zb_standaard();
	$wpc->add_panel( 'zb', array( 'title' => 'Telefonie', 'priority' => 30 ) );
	$secties = array(
		'zb_merk'      => array( 'Naam en contact', array(
			'merk'      => array( 'Naam van het bedrijf', 'text', 'Staat in de kop, de voet en de mails.' ),
			'merk_vet'  => array( 'Aantal letters dik gedrukt in het logo', 'number', 'Bij Belwolk is dat 3 (bel).' ),
			'telefoon'  => array( 'Telefoonnummer op de site', 'text', 'Leeg laten om niet te tonen.' ),
			'email'     => array( 'E-mailadres op de site', 'email', 'Leeg laten om niet te tonen.' ),
			'mail_aan'  => array( 'Bestellingen mailen naar', 'email', 'Elke bestelling komt ook onder Aanvragen in WordPress.' ),
			'inlog_url' => array( 'Link achter Inloggen', 'url', 'De klantomgeving van je telefonieleverancier. Leeg laten om de knop te verbergen.' ),
			'voorbeeld_nr' => array( 'Nummer in de voorbeeldschermen', 'text', 'Zet hier een nummer van jezelf. Leeg laten toont 076 123 45 67.' ),
		) ),
		'zb_bedrijf'   => array( 'Bedrijfsgegevens', array(
			'bedrijf_naam'  => array( 'Naam zoals bij de KvK', 'text', 'Staat in de voet en op de pagina\'s Voorwaarden, Privacy en Verwerkersovereenkomst. Zolang naam of KvK-nummer leeg is, staat op die pagina\'s dat het een concept is.' ),
			'kvk'           => array( 'KvK-nummer', 'text', '' ),
			'btw'           => array( 'Btw-nummer', 'text', '' ),
			'adres'         => array( 'Adres', 'textarea', 'Straat en huisnummer, postcode en plaats. Eén regel per onderdeel.' ),
			'acm'           => array( 'Geregistreerd bij de ACM als telecomaanbieder', 'checkbox', 'Pas aanvinken als de registratie rond is. Dan staat het in de voet en op de pagina Storingen.' ),
			'service_tijd'  => array( 'Bereikbaarheid klantenservice', 'text', 'Bijvoorbeeld: werkdagen van 8.30 tot 17.30 uur. Leeg laten om niet te tonen.' ),
			'subverwerkers' => array( 'Subverwerkers', 'textarea', 'Voor de verwerkersovereenkomst. Eén per regel: naam|wat ze doen|land.' ),
		) ),
		'zb_storing'   => array( 'Storingen en onderhoud', array(
			'storing_stand' => array( 'Stand van zaken', 'select', 'Dit staat bovenaan de pagina Storingen.', array( 'ok' => 'Geen storingen', 'storing' => 'Storing', 'onderhoud' => 'Onderhoud' ) ),
			'storing_tekst' => array( 'Toelichting', 'textarea', 'Wat is er aan de hand en wanneer verwacht je dat het over is. Alleen zichtbaar bij Storing of Onderhoud.' ),
			'storing_log'   => array( 'Eerdere meldingen', 'textarea', 'Eén per regel: datum|titel|toelichting. De nieuwste bovenaan.' ),
		) ),
		'zb_nummers'   => array( 'Nummers', array(
			'regios'  => array( "Regio's", 'textarea', 'Eén per regel: plaats|netnummer, bijv. Breda|076' ),
			'nummers' => array( 'Vrije nummers', 'textarea', 'Eén nummer per regel. Ze verschijnen vanzelf bij de juiste regio. Geen nummers voor een regio? Dan kiest de klant alleen het netnummer.' ),
		) ),
		'zb_pakketten' => array( 'Pakketten en prijzen', array(
			'jaarkorting' => array( 'Korting bij jaarbetaling (%)', 'number', '0 = geen keuze per jaar tonen.' ),
			'extra_nr'    => array( 'Prijs extra nummer per maand', 'text', '' ),
			'uitgelicht'  => array( 'Welk pakket blauw uitlichten (1, 2 of 3)', 'number', '' ),
			'p1_naam' => array( 'Pakket 1: naam', 'text', '' ), 'p1_prijs' => array( 'Pakket 1: prijs per gebruiker per maand', 'text', '' ), 'p1_wie' => array( 'Pakket 1: voor wie', 'text', '' ), 'p1_regels' => array( 'Pakket 1: wat zit erin (één per regel)', 'textarea', '' ),
			'p2_naam' => array( 'Pakket 2: naam', 'text', '' ), 'p2_prijs' => array( 'Pakket 2: prijs per gebruiker per maand', 'text', '' ), 'p2_wie' => array( 'Pakket 2: voor wie', 'text', '' ), 'p2_regels' => array( 'Pakket 2: wat zit erin (één per regel)', 'textarea', '' ),
			'p3_naam' => array( 'Pakket 3: naam', 'text', 'Leeg laten voor maar twee pakketten.' ), 'p3_prijs' => array( 'Pakket 3: prijs per gebruiker per maand', 'text', '' ), 'p3_wie' => array( 'Pakket 3: voor wie', 'text', '' ), 'p3_regels' => array( 'Pakket 3: wat zit erin (één per regel)', 'textarea', '' ),
		) ),
	);
	foreach ( $secties as $sid => $sectie ) {
		$wpc->add_section( $sid, array( 'title' => $sectie[0], 'panel' => 'zb' ) );
		foreach ( $sectie[1] as $k => $v ) {
			$san = array( 'text' => 'sanitize_text_field', 'textarea' => 'sanitize_textarea_field', 'email' => 'sanitize_email', 'url' => 'esc_url_raw', 'number' => 'absint', 'checkbox' => 'absint', 'select' => 'sanitize_key' );
			$wpc->add_setting( 'zb_' . $k, array( 'default' => $std[ $k ], 'sanitize_callback' => $san[ $v[1] ] ) );
			$ctl = array( 'label' => $v[0], 'type' => $v[1], 'section' => $sid, 'description' => $v[2] );
			if ( isset( $v[3] ) ) {
				$ctl['choices'] = $v[3];
			}
			$wpc->add_control( 'zb_' . $k, $ctl );
		}
	}
} );

/* ------------------------------------------------------------------ */
/* Thema                                                               */
/* ------------------------------------------------------------------ */

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'zb', get_theme_file_uri( 'assets/site.css' ), array(), ZB_VERSIE );
	wp_enqueue_script( 'zb', get_theme_file_uri( 'assets/site.js' ), array(), ZB_VERSIE, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_add_inline_script( 'zb', 'window.ZB=' . wp_json_encode( array(
		'regios'      => zb_regios(),
		'nummers'     => zb_nummers(),
		'pakketten'   => zb_pakketten(),
		'jaarkorting' => (int) zb( 'jaarkorting' ),
		'bestellen'   => home_url( '/bestellen/' ),
	) ) . ';', 'before' );
	wp_dequeue_style( 'wp-block-library' );
	wp_dequeue_style( 'global-styles' );
	wp_dequeue_style( 'classic-theme-styles' );
}, 20 );

add_action( 'wp_head', function () {
	echo '<link rel="preload" href="' . esc_url( get_theme_file_uri( 'assets/fonts/outfit.woff2' ) ) . '" as="font" type="font/woff2" crossorigin>' . "\n";
	echo '<link rel="icon" type="image/svg+xml" href="' . esc_url( get_theme_file_uri( 'assets/img/wolk.svg' ) ) . '">' . "\n";
	if ( is_front_page() ) {
		echo '<meta name="description" content="' . esc_attr( 'Zakelijk vast nummer op je mobiel en je laptop. Kies een nummer in je eigen regio en regel openingstijden, voicemail en doorschakelen zelf.' ) . '">' . "\n";
	}
}, 2 );

add_filter( 'document_title_parts', function ( $t ) {
	$t['site'] = zb( 'merk' );
	if ( is_front_page() ) {
		$t = array( 'title' => 'Zakelijk vast nummer op je mobiel', 'site' => zb( 'merk' ) );
	}
	return $t;
} );

/* Pagina Bestellen aanmaken bij activeren */
add_action( 'after_switch_theme', function () {
	if ( ! get_page_by_path( 'bestellen' ) ) {
		wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Bestellen', 'post_name' => 'bestellen', 'post_content' => '' ) );
	}
} );

add_action( 'init', function () {
	if ( get_option( 'zb_demo_pagina' ) ) {
		return;
	}
	if ( ! get_page_by_path( 'demo' ) ) {
		wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Klantomgeving bekijken', 'post_name' => 'demo', 'post_content' => '' ) );
	}
	update_option( 'zb_demo_pagina', 1 );
} );

/* Oude merknaam eenmalig vervangen door de standaard */
add_action( 'init', function () {
	if ( get_option( 'zb_merk_106' ) ) {
		return;
	}
	if ( in_array( get_theme_mod( 'zb_merk' ), array( 'Skywired', 'Belbereik' ), true ) ) {
		remove_theme_mod( 'zb_merk' );
	}
	update_option( 'zb_merk_106', 1 );
} );

/* Nummer in de voorbeeldschermen */
function zb_voorbeeld_nr() {
	return zb( 'voorbeeld_nr' ) ?: '076 123 45 67';
}

/* Eenmalig opruimen: voorbeeldpagina van WordPress en mailadres als weergavenaam */
add_action( 'init', function () {
	if ( get_option( 'zb_opruim_108' ) ) {
		return;
	}
	$p = get_page_by_path( 'sample-page' );
	if ( $p && false !== strpos( $p->post_content, 'This is an example page' ) ) {
		wp_trash_post( $p->ID );
	}
	foreach ( get_users( array( 'capability' => 'edit_posts' ) ) as $u ) {
		if ( is_email( $u->display_name ) || is_email( $u->nickname ) ) {
			wp_update_user( array( 'ID' => $u->ID, 'display_name' => 'Atlas', 'nickname' => 'Atlas' ) );
		}
	}
	update_option( 'zb_opruim_108', 1 );
}, 20 );

/* Gebruikers niet openbaar: geen lijst via de REST API, geen auteurspagina, niet in de sitemap */
add_filter( 'rest_endpoints', function ( $e ) {
	if ( ! is_user_logged_in() ) {
		foreach ( array_keys( $e ) as $k ) {
			if ( 0 === strpos( $k, '/wp/v2/users' ) ) {
				unset( $e[ $k ] );
			}
		}
	}
	return $e;
} );
add_action( 'template_redirect', function () {
	if ( is_author() || isset( $_GET['author'] ) ) { // phpcs:ignore
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
} );
add_filter( 'wp_sitemaps_add_provider', function ( $p, $naam ) {
	return 'users' === $naam ? false : $p;
}, 10, 2 );
add_filter( 'oembed_response_data', function ( $d ) {
	unset( $d['author_name'], $d['author_url'] );
	return $d;
} );

/* Vergelijktabel: per regel in welke pakketten hij zit ("Alles van X" telt mee) */
function zb_vergelijk() {
	$pk = zb_pakketten();
	if ( count( $pk ) < 2 ) {
		return array();
	}
	$heeft = array();
	$bel   = array();
	$volg  = array();
	foreach ( $pk as $i => $p ) {
		$heeft[ $i ] = array();
		foreach ( $p['regels'] as $r ) {
			if ( preg_match( '/^Alles van (.+)$/iu', $r, $m ) ) {
				foreach ( $pk as $j => $q ) {
					if ( $j < $i && 0 === strcasecmp( $q['naam'], trim( $m[1] ) ) ) {
						$heeft[ $i ] = array_merge( $heeft[ $i ], $heeft[ $j ] );
						if ( isset( $bel[ $j ] ) && 'Onbeperkt' === $bel[ $j ] ) {
							$bel[ $i ] = 'Onbeperkt';
						}
					}
				}
			} elseif ( preg_match( '/^Bellen (€.+)$/u', $r, $m ) ) {
				$bel[ $i ] = $m[1];
			} elseif ( preg_match( '/^Onbeperkt bellen/iu', $r ) ) {
				$bel[ $i ] = 'Onbeperkt';
			} else {
				$heeft[ $i ][] = $r;
				if ( ! in_array( $r, $volg, true ) ) {
					$volg[] = $r;
				}
			}
		}
	}
	$rijen = array();
	if ( count( $bel ) === count( $pk ) ) {
		$rijen[] = array( 'Bellen binnen Nederland', $bel );
	}
	foreach ( $volg as $r ) {
		$c = array();
		foreach ( $pk as $i => $p ) {
			$c[ $i ] = in_array( $r, $heeft[ $i ], true );
		}
		$rijen[] = array( $r, $c );
	}
	return $rijen;
}

function zb_pagina_url( $slug ) {
	$p = get_page_by_path( $slug );
	return ( $p && $p->post_status === 'publish' ) ? get_permalink( $p ) : '';
}

/* ------------------------------------------------------------------ */
/* Aanvragen                                                           */
/* ------------------------------------------------------------------ */

add_action( 'init', function () {
	register_post_type( 'zb_aanvraag', array(
		'labels'          => array( 'name' => 'Aanvragen', 'singular_name' => 'Aanvraag', 'menu_name' => 'Aanvragen', 'all_items' => 'Alle aanvragen', 'edit_item' => 'Aanvraag bekijken' ),
		'public'          => false,
		'show_ui'         => true,
		'menu_icon'       => 'dashicons-phone',
		'menu_position'   => 25,
		'supports'        => array( 'title' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
} );

function zb_velden() {
	return array(
		'soort'     => 'Soort',
		'nummer'    => 'Nummer',
		'netnummer' => 'Netnummer',
		'wens'      => 'Wensnummer',
		'oud'       => 'Huidig nummer',
		'aanbieder' => 'Huidige aanbieder',
		'pakket'    => 'Pakket',
		'aantal'    => 'Gebruikers',
		'periode'   => 'Betaalperiode',
		'bedrag'    => 'Bedrag per maand excl. btw',
		'bedrijf'   => 'Bedrijfsnaam',
		'kvk'       => 'KvK-nummer',
		'naam'      => 'Naam',
		'tel'       => 'Telefoon',
		'mail'      => 'E-mail',
		'vak'       => 'Soort bedrijf',
		'moment'    => 'Terugbellen',
	);
}

add_action( 'add_meta_boxes', function () {
	add_meta_box( 'zb_gegevens', 'Gegevens', function ( $post ) {
		echo '<table class="widefat striped"><tbody>';
		foreach ( zb_velden() as $k => $label ) {
			$w = get_post_meta( $post->ID, '_zb_' . $k, true );
			if ( $w !== '' ) {
				echo '<tr><th style="width:200px">' . esc_html( $label ) . '</th><td>' . esc_html( $w ) . '</td></tr>';
			}
		}
		echo '</tbody></table>';
	}, 'zb_aanvraag', 'normal', 'high' );
} );

add_filter( 'manage_zb_aanvraag_posts_columns', function ( $c ) {
	return array( 'cb' => $c['cb'], 'title' => 'Bedrijf', 'zb_pakket' => 'Pakket', 'zb_nummer' => 'Nummer', 'date' => 'Datum' );
} );
add_action( 'manage_zb_aanvraag_posts_custom_column', function ( $kol, $id ) {
	if ( $kol === 'zb_pakket' && get_post_meta( $id, '_zb_soort', true ) === 'Terugbelverzoek' ) {
		echo esc_html( 'Terugbellen: ' . get_post_meta( $id, '_zb_tel', true ) );
	} elseif ( $kol === 'zb_pakket' ) {
		echo esc_html( get_post_meta( $id, '_zb_pakket', true ) . ', ' . get_post_meta( $id, '_zb_aantal', true ) . 'x' );
	}
	if ( $kol === 'zb_nummer' ) {
		$soort = get_post_meta( $id, '_zb_soort', true );
		echo esc_html( $soort === 'Nummer meenemen' ? get_post_meta( $id, '_zb_oud', true ) . ' (meenemen)' : ( get_post_meta( $id, '_zb_nummer', true ) ?: get_post_meta( $id, '_zb_netnummer', true ) ) );
	}
}, 10, 2 );

function zb_bestellen_verwerk() {
	$terug = zb_pagina_url( 'bestellen' ) ?: home_url( '/' );
	if ( ! isset( $_POST['zb_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['zb_nonce'] ) ), 'zb_bestellen' ) ) {
		wp_safe_redirect( add_query_arg( 'fout', '1', $terug ) );
		exit;
	}
	if ( ! empty( $_POST['website'] ) ) { // honingpot
		wp_safe_redirect( add_query_arg( 'klaar', '1', $terug ) );
		exit;
	}
	$in = function ( $k ) {
		return isset( $_POST[ $k ] ) ? sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) : '';
	};
	$d = array(
		'soort'     => $in( 'soort' ) === 'mee' ? 'Nummer meenemen' : 'Nieuw nummer',
		'nummer'    => $in( 'nummer' ),
		'netnummer' => $in( 'netnummer' ),
		'wens'      => $in( 'wens' ),
		'oud'       => $in( 'oud' ),
		'aanbieder' => $in( 'aanbieder' ),
		'aantal'    => (string) max( 1, min( 500, absint( $in( 'aantal' ) ) ) ),
		'periode'   => $in( 'periode' ) === 'j' && (int) zb( 'jaarkorting' ) > 0 ? 'Per jaar' : 'Per maand',
		'bedrijf'   => $in( 'bedrijf' ),
		'kvk'       => $in( 'kvk' ),
		'naam'      => $in( 'naam' ),
		'tel'       => $in( 'tel' ),
		'mail'      => sanitize_email( wp_unslash( $_POST['mail'] ?? '' ) ),
	);
	$pakket = null;
	foreach ( zb_pakketten() as $p ) {
		if ( $p['id'] === $in( 'pakket' ) ) {
			$pakket = $p;
		}
	}
	if ( ! $pakket || $d['bedrijf'] === '' || $d['naam'] === '' || ! is_email( $d['mail'] ) || ( zb_pagina_url( 'voorwaarden' ) && $in( 'akkoord' ) === '' ) ) {
		wp_safe_redirect( add_query_arg( 'fout', '1', $terug ) );
		exit;
	}
	$prijs       = $pakket['prijs'] * ( $d['periode'] === 'Per jaar' ? ( 100 - (int) zb( 'jaarkorting' ) ) / 100 : 1 );
	$d['pakket'] = $pakket['naam'];
	$d['bedrag'] = zb_eur( $prijs * (int) $d['aantal'] );
	if ( $d['soort'] === 'Nummer meenemen' ) {
		$d['nummer'] = $d['netnummer'] = $d['wens'] = '';
	} else {
		$d['oud'] = $d['aanbieder'] = '';
	}

	$id = wp_insert_post( array( 'post_type' => 'zb_aanvraag', 'post_status' => 'private', 'post_title' => $d['bedrijf'] . ' (' . $d['naam'] . ')' ) );
	if ( $id && ! is_wp_error( $id ) ) {
		foreach ( $d as $k => $w ) {
			update_post_meta( $id, '_zb_' . $k, $w );
		}
	}

	$aan = zb( 'mail_aan' ) ?: get_option( 'admin_email' );
	if ( is_email( $aan ) ) {
		$regels = array();
		foreach ( zb_velden() as $k => $label ) {
			if ( isset( $d[ $k ] ) && $d[ $k ] !== '' ) {
				$regels[] = $label . ': ' . $d[ $k ];
			}
		}
		$regels[] = '';
		$regels[] = 'Bekijk alle aanvragen: ' . admin_url( 'edit.php?post_type=zb_aanvraag' );
		wp_mail( $aan, 'Nieuwe bestelling: ' . $d['bedrijf'], implode( "\n", $regels ), array( 'Reply-To: ' . $d['naam'] . ' <' . $d['mail'] . '>' ) );
	}

	wp_safe_redirect( add_query_arg( 'klaar', '1', $terug ) );
	exit;
}
add_action( 'admin_post_nopriv_zb_bestellen', 'zb_bestellen_verwerk' );
add_action( 'admin_post_zb_bestellen', 'zb_bestellen_verwerk' );

/* Teller in het menu */
add_action( 'admin_menu', function () {
	global $menu;
	$n = (int) ( wp_count_posts( 'zb_aanvraag' )->private ?? 0 );
	$gezien = (int) get_option( 'zb_gezien', 0 );
	$nieuw  = max( 0, $n - $gezien );
	if ( $nieuw ) {
		foreach ( $menu as $i => $m ) {
			if ( isset( $m[2] ) && $m[2] === 'edit.php?post_type=zb_aanvraag' ) {
				$menu[ $i ][0] .= ' <span class="awaiting-mod">' . $nieuw . '</span>';
			}
		}
	}
}, 99 );
add_action( 'load-edit.php', function () {
	if ( ( $_GET['post_type'] ?? '' ) === 'zb_aanvraag' ) {
		update_option( 'zb_gezien', (int) ( wp_count_posts( 'zb_aanvraag' )->private ?? 0 ), false );
	}
} );

/* ------------------------------------------------------------------ */
/* Updates: nieuwe versies komen vanzelf binnen                         */
/* ------------------------------------------------------------------ */

function zb_update_info() {
	$info = get_site_transient( 'zb_update_info' );
	if ( false === $info ) {
		$r    = wp_remote_get( ZB_BRON . 'versie.json', array( 'timeout' => 10 ) );
		$info = ( ! is_wp_error( $r ) && 200 === wp_remote_retrieve_response_code( $r ) ) ? json_decode( wp_remote_retrieve_body( $r ), true ) : array();
		set_site_transient( 'zb_update_info', is_array( $info ) ? $info : array(), HOUR_IN_SECONDS );
	}
	return is_array( $info ) ? $info : array();
}

add_filter( 'pre_set_site_transient_update_themes', function ( $t ) {
	if ( ! is_object( $t ) ) {
		return $t;
	}
	$slug = get_template();
	$info = zb_update_info();
	if ( ! empty( $info['version'] ) && ! empty( $info['package'] ) && version_compare( $info['version'], ZB_VERSIE, '>' ) ) {
		$t->response[ $slug ] = array(
			'theme'       => $slug,
			'new_version' => $info['version'],
			'url'         => 'https://github.com/aabcommunity-lgtm/zakelijk-bellen-thema',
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
	delete_site_transient( 'zb_update_info' );
} );

require get_theme_file_path( 'inc/paginas.php' );
