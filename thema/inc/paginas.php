<?php
/**
 * Vaste pagina's: voorwaarden, privacy, verwerkersovereenkomst, storingen en de pagina's per vak.
 *
 * @package zakelijk-bellen
 */

defined( 'ABSPATH' ) || exit;

function zb_vaste_paginas() {
	return array(
		'voorwaarden'            => array( 'Algemene voorwaarden', 'juridisch' ),
		'privacy'                => array( 'Privacyverklaring', 'juridisch' ),
		'verwerkersovereenkomst' => array( 'Verwerkersovereenkomst', 'juridisch' ),
		'storingen'              => array( 'Storingen en onderhoud', 'storingen' ),
		'installateurs'          => array( 'Voor installateurs', 'vak' ),
		'zorgpraktijk'           => array( 'Voor zorgpraktijken', 'vak' ),
		'kappers'                => array( 'Voor kappers', 'vak' ),
		'kantoor'                => array( 'Voor kantoren', 'vak' ),
	);
}

/* Pagina's eenmalig aanmaken */
add_action( 'init', function () {
	if ( get_option( 'zb_paginas_105' ) ) {
		return;
	}
	foreach ( zb_vaste_paginas() as $slug => $p ) {
		if ( ! get_page_by_path( $slug ) ) {
			wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => $p[0], 'post_name' => $slug, 'post_content' => '' ) );
		}
	}
	update_option( 'zb_paginas_105', 1 );
}, 20 );

function zb_vaste_pagina() {
	if ( ! is_page() ) {
		return null;
	}
	$slug = get_post_field( 'post_name', get_queried_object_id() );
	$alle = zb_vaste_paginas();
	return isset( $alle[ $slug ] ) ? array( 'slug' => $slug, 'titel' => $alle[ $slug ][0], 'soort' => $alle[ $slug ][1] ) : null;
}

add_filter( 'template_include', function ( $t ) {
	$p = zb_vaste_pagina();
	if ( $p ) {
		$nieuw = locate_template( 'tpl-' . $p['soort'] . '.php' );
		if ( $nieuw ) {
			return $nieuw;
		}
	}
	return $t;
} );

/* Bedrijfsgegevens */
function zb_bedrijf() {
	$adres = array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\n/', (string) zb( 'adres' ) ) ) ) );
	$b     = array(
		'naam'  => zb( 'bedrijf_naam' ),
		'kvk'   => zb( 'kvk' ),
		'btw'   => zb( 'btw' ),
		'adres' => $adres,
		'acm'   => (bool) zb( 'acm' ),
	);
	$b['compleet'] = $b['naam'] !== '' && $b['kvk'] !== '';
	return $b;
}

function zb_vak_links() {
	$uit = array();
	foreach ( array( 'installateurs' => 'Installateurs', 'zorgpraktijk' => 'Zorgpraktijken', 'kappers' => 'Kappers', 'kantoor' => 'Kantoren' ) as $slug => $naam ) {
		$u = zb_pagina_url( $slug );
		if ( $u ) {
			$uit[ $naam ] = $u;
		}
	}
	return $uit;
}

/* Titel, omschrijving en robots */
function zb_pagina_meta() {
	$p = zb_vaste_pagina();
	if ( ! $p ) {
		return null;
	}
	$m = array(
		'voorwaarden'            => array( 'Algemene voorwaarden', 'De voorwaarden voor abonnementen en bestellingen: looptijd, opzeggen, prijzen, nummerbehoud en storingen.' ),
		'privacy'                => array( 'Privacyverklaring', 'Welke gegevens we bewaren, waarom en hoe lang, en wat je daarover bij ons kunt opvragen.' ),
		'verwerkersovereenkomst' => array( 'Verwerkersovereenkomst', 'De afspraken over voicemails, opnames en contactgegevens die we in jouw opdracht bewaren.' ),
		'storingen'              => array( 'Storingen en onderhoud', 'De stand van zaken van onze telefonie, gepland onderhoud en hoe je een storing meldt.' ),
	);
	if ( isset( $m[ $p['slug'] ] ) ) {
		return $m[ $p['slug'] ];
	}
	$v = zb_vak( $p['slug'] );
	return $v ? array( $v['titel'], $v['meta'] ) : null;
}

add_filter( 'document_title_parts', function ( $t ) {
	$m = zb_pagina_meta();
	if ( $m ) {
		$t['title'] = $m[0];
	}
	return $t;
}, 20 );

add_action( 'wp_head', function () {
	$m = zb_pagina_meta();
	if ( $m ) {
		echo '<meta name="description" content="' . esc_attr( $m[1] ) . '">' . "\n";
	}
}, 3 );

add_filter( 'wp_robots', function ( $r ) {
	$p = zb_vaste_pagina();
	if ( $p && 'juridisch' === $p['soort'] && ! zb_bedrijf()['compleet'] ) {
		$r['noindex'] = true;
	}
	return $r;
} );

/* ------------------------------------------------------------------ */
/* Teksten voorwaarden, privacy en verwerkersovereenkomst              */
/* ------------------------------------------------------------------ */

function zb_juridisch( $slug ) {
	$merk  = esc_html( zb( 'merk' ) );
	$mail  = zb( 'email' );
	$tel   = zb( 'telefoon' );
	$via   = $mail ? 'een mail naar <a href="mailto:' . esc_attr( $mail ) . '">' . esc_html( $mail ) . '</a>' : 'een bericht aan onze klantenservice';
	$stor  = zb_pagina_url( 'storingen' );
	$priv  = zb_pagina_url( 'privacy' );
	$verw  = zb_pagina_url( 'verwerkersovereenkomst' );
	$voorw = zb_pagina_url( 'voorwaarden' );
	$jaar  = (int) zb( 'jaarkorting' ) > 0;

	if ( 'voorwaarden' === $slug ) {
		return array(
			'intro' => 'Hier staat wat je van ons mag verwachten en wat wij van jou vragen. We hebben het kort gehouden en in gewone taal geschreven.',
			'delen' => array(
				array( 'Voor wie deze voorwaarden gelden', array(
					'Deze voorwaarden gelden voor elk abonnement en elke bestelling bij ' . $merk . '. We leveren aan bedrijven, zzp\'ers en organisaties. Voor gebruik als consument is onze dienst niet bedoeld.',
					'Wijken we in een offerte of bevestiging af van deze voorwaarden, dan geldt wat daar staat.',
				) ),
				array( 'Bestellen en starten', array(
					'Je bestelt via de website. De overeenkomst begint op het moment dat wij je bestelling per e-mail bevestigen. In die bevestiging staat je pakket, het aantal gebruikers, je nummer en de datum waarop alles werkt.',
					'Kies je een nieuw nummer, dan zetten we dat zo snel mogelijk voor je klaar. Neem je een nummer mee, dan hangt de datum af van je huidige aanbieder.',
				) ),
				array( 'Looptijd en opzeggen', array(
					'Een maandabonnement loopt per maand en zeg je per maand op.' . ( $jaar ? ' Een jaarabonnement loopt twaalf maanden. Daarna loopt het door per maand en kun je op elk moment opzeggen, met een opzegtermijn van één maand.' : '' ),
					'Opzeggen doe je in je omgeving of met ' . $via . '. Je krijgt van ons een bevestiging met de einddatum.',
					'Gebruikers en extra nummers kun je tussentijds toevoegen of weghalen. Je betaalt ze tot het einde van de lopende maand.',
				) ),
				array( 'Prijzen en betalen', array(
					'De prijzen op de website zijn per gebruiker per maand en exclusief btw. Het abonnement betaal je vooraf, gesprekskosten buiten je bundel achteraf.',
					'Je krijgt elke maand een factuur per e-mail. De betaaltermijn is veertien dagen. Betaal je na een herinnering nog niet, dan mogen we de dienst tijdelijk stilzetten. Bellen naar 112 blijft altijd mogelijk.',
					'Verhogen we een prijs, dan laten we dat minstens een maand vooraf weten. Je mag je abonnement dan kosteloos opzeggen tegen de dag waarop de nieuwe prijs ingaat.',
				) ),
				array( 'Gebruik van de dienst', array(
					'Onbeperkt bellen is bedoeld voor normaal zakelijk gebruik door de gebruikers op je abonnement. Het is niet bedoeld voor belcomputers, callcenters of doorverkoop van belminuten.',
					'Bellen naar het buitenland, naar betaalde servicenummers en naar nummers buiten je bundel rekenen we per minuut. De tarieven vind je in je omgeving.',
					'Bij misbruik of fraude mogen we de dienst direct blokkeren. In andere gevallen nemen we eerst contact met je op.',
				) ),
				array( 'Je nummers', array(
					'Zolang je abonnement loopt, mag je de nummers gebruiken die bij je abonnement horen. Stap je over naar een andere aanbieder, dan werken we mee aan nummerbehoud.',
					'Neem je een nummer mee naar ons, dan geef je ons toestemming om de overstap met je huidige aanbieder te regelen. Je zegt je oude abonnement dus niet zelf op voordat het nummer over is.',
				) ),
				array( '112 bellen', array(
					'Je kunt met onze dienst 112 bellen. Omdat je via internet belt, ziet de meldkamer niet altijd waar je bent. Zeg daarom altijd eerst je adres.',
					'Een bureautoestel werkt niet zonder stroom of internet. Bel in dat geval met je mobiele telefoon over het mobiele netwerk.',
				) ),
				array( 'Storingen en onderhoud', array(
					'We doen wat we kunnen om je bereikbaar te houden, maar een dienst die via internet loopt kan uitvallen. Onderhoud waar je iets van merkt, kondigen we vooraf aan.' . ( $stor ? ' De actuele stand staat op de pagina <a href="' . esc_url( $stor ) . '">Storingen en onderhoud</a>.' : '' ),
					'Duurt een storing aan onze kant langer dan twaalf uur, dan krijg je de vergoeding die de wet daarvoor regelt.',
				) ),
				array( 'Toestellen', array(
					'Toestellen die je bij ons koopt, zijn van jou zodra de factuur betaald is. De garantie is die van de fabrikant. Gaat een toestel binnen die termijn stuk, dan regelen wij de reparatie of omruil.',
				) ),
				array( 'Aansprakelijkheid', array(
					'Loopt je bedrijf schade op door een fout van ons, dan vergoeden we de directe schade tot het bedrag dat je in de twaalf maanden daarvoor aan abonnementskosten hebt betaald. Gemiste omzet en andere gevolgschade vergoeden we niet.',
					'Deze grens geldt niet bij opzet of bewuste roekeloosheid van onze kant.',
				) ),
				array( 'Gegevens', array(
					'Hoe we met gegevens omgaan, staat in onze ' . ( $priv ? '<a href="' . esc_url( $priv ) . '">privacyverklaring</a>' : 'privacyverklaring' ) . '. Voor voicemails, opnames en contactgegevens die we in jouw opdracht bewaren, geldt de ' . ( $verw ? '<a href="' . esc_url( $verw ) . '">verwerkersovereenkomst</a>' : 'verwerkersovereenkomst' ) . '.',
				) ),
				array( 'Wijzigingen', array(
					'Passen we deze voorwaarden aan, dan hoor je dat minstens een maand vooraf per e-mail. Ben je het niet eens met de wijziging, dan mag je kosteloos opzeggen tegen de dag waarop ze ingaat.',
				) ),
				array( 'Klachten en recht', array(
					'Ben je ergens niet tevreden over, laat het ons weten met ' . $via . '. Je krijgt binnen vijf werkdagen een inhoudelijk antwoord.',
					'Op de overeenkomst is Nederlands recht van toepassing. Komen we er samen niet uit, dan leggen we het voor aan de bevoegde rechter in Nederland.',
				) ),
			),
		);
	}

	if ( 'privacy' === $slug ) {
		return array(
			'intro' => 'Telefonie gaat over wie met wie belt. Daar gaan we zorgvuldig mee om. Hier lees je welke gegevens we bewaren, waarom, en wat je erover kunt opvragen.',
			'delen' => array(
				array( 'Welke gegevens we hebben', array(
					array(
						'<b>Als je bestelt of je laat terugbellen:</b> je bedrijfsnaam, KvK-nummer, naam, telefoonnummer en e-mailadres, en wat je hebt gekozen.',
						'<b>Als je klant bent:</b> de gebruikers op je abonnement, je nummers, je instellingen en je facturen.',
						'<b>Als er gebeld wordt:</b> welk nummer met welk nummer belde, wanneer en hoe lang. De inhoud van een gesprek bewaren we niet, tenzij je zelf opnemen aanzet.',
						'<b>Wat je zelf in je omgeving zet:</b> welkomstberichten, voicemails, opnames en namen bij nummers.',
					),
				) ),
				array( 'Waarvoor we ze gebruiken', array(
					'We gebruiken je gegevens om je bestelling af te handelen, gesprekken te verbinden, de factuur te maken en je te helpen als er iets niet werkt. Dat is nodig om de overeenkomst met je uit te voeren.',
					'Daarnaast moeten we ons als telecomaanbieder aan de wet houden. Daarom bewaren we facturen en werken we mee aan bevoegde verzoeken van politie en justitie.',
					'We verkopen geen gegevens en gebruiken ze niet voor reclame van anderen.',
				) ),
				array( 'Hoe lang we ze bewaren', array(
					array(
						'Een aanvraag die geen abonnement wordt, bewaren we niet langer dan nodig is om hem af te handelen.',
						'Gegevens over gesprekken bewaren we zolang dat nodig is voor de factuur en voor vragen daarover.',
						'Facturen bewaren we zeven jaar. Dat schrijft de Belastingdienst voor.',
						'Voicemails en opnames blijven staan tot jij ze verwijdert of je abonnement stopt.',
					),
				) ),
				array( 'Wie er verder bij kan', array(
					'We schakelen bedrijven in die een deel van het werk doen: het telefonienetwerk waarover je gesprekken lopen, de hosting van deze website en onze boekhouding. Met elk van hen hebben we afgesproken dat ze je gegevens alleen voor dat werk gebruiken.',
				) ),
				array( 'Deze website', array(
					'Op deze website gebruiken we geen volgcookies en geen advertentiecookies. Vul je een formulier in, dan komen de gegevens alleen bij ons terecht.',
				) ),
				array( 'Wat je kunt opvragen', array(
					'Je mag opvragen welke gegevens we van je hebben, en ze laten verbeteren of verwijderen. Stuur daarvoor ' . $via . '. Je krijgt binnen een maand antwoord.',
					'Ben je het niet eens met hoe we met je gegevens omgaan, dan horen we dat graag eerst zelf. Je kunt ook een klacht indienen bij de Autoriteit Persoonsgegevens.',
				) ),
				array( 'Gegevens van je eigen klanten', array(
					'Bewaar je in je omgeving voicemails, opnames of contactgegevens van je eigen klanten, dan ben jij daarvoor verantwoordelijk en bewaren wij ze in jouw opdracht. De afspraken daarover staan in de ' . ( $verw ? '<a href="' . esc_url( $verw ) . '">verwerkersovereenkomst</a>' : 'verwerkersovereenkomst' ) . '.',
				) ),
			),
		);
	}

	if ( 'verwerkersovereenkomst' === $slug ) {
		$sub = array();
		foreach ( preg_split( '/\r\n|\n/', (string) zb( 'subverwerkers' ) ) as $r ) {
			$d = array_map( 'trim', explode( '|', $r ) );
			if ( ! empty( $d[0] ) ) {
				$sub[] = '<b>' . esc_html( $d[0] ) . '</b>' . ( ! empty( $d[1] ) ? ': ' . esc_html( $d[1] ) : '' ) . ( ! empty( $d[2] ) ? ' (' . esc_html( $d[2] ) . ')' : '' );
			}
		}
		return array(
			'intro' => 'Neem je gesprekken op, ontvang je voicemails of zet je namen bij nummers, dan staan er gegevens van jouw klanten in je omgeving. Jij bepaalt wat daarmee gebeurt, wij bewaren ze voor je. De wet vraagt dat we daar afspraken over vastleggen. Dat zijn deze.',
			'delen' => array(
				array( 'Wie en wat', array(
					'Jij bent de verwerkingsverantwoordelijke, ' . $merk . ' is de verwerker. Deze overeenkomst hoort bij je abonnement en geldt zolang wij gegevens voor je bewaren.',
					'Het gaat om welkomstberichten, voicemails, gespreksopnames, namen en nummers van bellers en contacten, en de gegevens van je gebruikers. Voor het verbinden van gesprekken en de facturen zijn wij zelf verantwoordelijk. Daarover lees je meer in de ' . ( $priv ? '<a href="' . esc_url( $priv ) . '">privacyverklaring</a>' : 'privacyverklaring' ) . '.',
				) ),
				array( 'Alleen in jouw opdracht', array(
					'We gebruiken de gegevens alleen om de dienst te leveren zoals jij hem hebt ingesteld. We luisteren geen opnames of voicemails af en gebruiken ze niet voor iets anders. Moeten we van de wet gegevens afgeven, dan laten we je dat vooraf weten als dat is toegestaan.',
				) ),
				array( 'Geheimhouding', array(
					'Alleen medewerkers die het voor hun werk nodig hebben, kunnen bij je omgeving. Zij hebben een geheimhoudingsplicht.',
				) ),
				array( 'Beveiliging', array(
					'We nemen passende maatregelen om de gegevens te beschermen tegen verlies en tegen toegang door onbevoegden. Daar horen in elk geval versleutelde verbindingen, afgeschermde toegang en reservekopieën bij.',
				) ),
				array( 'Bedrijven die we inschakelen', array(
					'Voor een deel van de dienst schakelen we andere bedrijven in. Met hen spreken we dezelfde verplichtingen af als in deze overeenkomst. Komt er een bedrijf bij of wisselen we, dan hoor je dat vooraf en mag je bezwaar maken.',
					$sub ? $sub : 'De lijst met deze bedrijven nemen we hier op zodra de dienst live is.',
				) ),
				array( 'Waar de gegevens staan', array(
					'We bewaren de gegevens binnen de Europese Economische Ruimte. Verandert dat, dan melden we het vooraf.',
				) ),
				array( 'Datalekken', array(
					'Ontdekken we een datalek waarbij jouw gegevens betrokken zijn, dan melden we dat zonder onnodige vertraging en uiterlijk binnen 48 uur. Je hoort van ons wat er is gebeurd, om welke gegevens het gaat en wat we eraan hebben gedaan. Of je het lek moet melden bij de Autoriteit Persoonsgegevens, beslis jij.',
				) ),
				array( 'Verzoeken van betrokkenen', array(
					'Vraagt iemand bij jou zijn gegevens op of wil hij ze laten verwijderen, dan helpen we je daarbij. Komt zo\'n verzoek bij ons binnen, dan sturen we het naar jou door.',
				) ),
				array( 'Controle', array(
					'Je mag controleren of we ons aan deze afspraken houden. Op verzoek krijg je daarvoor de informatie die je nodig hebt. Wil je zelf een controle laten uitvoeren, dan kan dat één keer per jaar, op een moment dat we samen afspreken en op jouw kosten.',
				) ),
				array( 'Als je abonnement stopt', array(
					'Tot de einddatum kun je voicemails en opnames zelf downloaden. Binnen dertig dagen daarna verwijderen we wat er nog staat, behalve gegevens die we van de wet langer moeten bewaren.',
				) ),
				array( 'Aansprakelijkheid', array(
					'Voor deze overeenkomst geldt dezelfde regeling als in de ' . ( $voorw ? '<a href="' . esc_url( $voorw ) . '">algemene voorwaarden</a>' : 'algemene voorwaarden' ) . '.',
					'Heb je een ondertekend exemplaar nodig voor je eigen administratie? Stuur dan ' . $via . '.',
				) ),
			),
		);
	}
	return null;
}

/* ------------------------------------------------------------------ */
/* Storingen                                                           */
/* ------------------------------------------------------------------ */

function zb_storing() {
	$stand = zb( 'storing_stand' );
	$stand = in_array( $stand, array( 'ok', 'storing', 'onderhoud' ), true ) ? $stand : 'ok';
	$log   = array();
	foreach ( preg_split( '/\r\n|\n/', (string) zb( 'storing_log' ) ) as $r ) {
		$d = array_map( 'trim', explode( '|', $r, 3 ) );
		if ( count( $d ) >= 2 && $d[1] !== '' ) {
			$log[] = array( 'datum' => $d[0], 'titel' => $d[1], 'tekst' => $d[2] ?? '' );
		}
	}
	$kop = array( 'ok' => 'Alles werkt', 'storing' => 'Er is een storing', 'onderhoud' => 'We zijn bezig met onderhoud' );
	return array(
		'stand' => $stand,
		'kop'   => $kop[ $stand ],
		'tekst' => 'ok' === $stand ? 'Er zijn op dit moment geen storingen bij ons bekend.' : zb( 'storing_tekst' ),
		'log'   => $log,
	);
}

/* ------------------------------------------------------------------ */
/* Pagina's per vak                                                    */
/* ------------------------------------------------------------------ */

function zb_pakket_met( $woord ) {
	foreach ( zb_pakketten() as $i => $p ) {
		foreach ( $p['regels'] as $r ) {
			if ( false !== stripos( $r, $woord ) ) {
				return $i;
			}
		}
	}
	return null;
}

function zb_vak( $slug ) {
	$merk = zb( 'merk' );
	$menu = zb_pakket_met( 'keuzemenu' );
	$n    = count( zb_pakketten() );
	$top  = null !== $menu ? $menu : $n - 1;
	$mid  = min( 1, $n - 1 );
	$vak  = array(
		'installateurs' => array(
			'naam'    => 'Installateurs',
			'titel'   => 'Zakelijke telefonie voor installateurs in West-Brabant',
			'meta'    => 'Een vaste lijn voor installatiebedrijven: storingen direct bij de monteur van dienst, afspraken naar kantoor. Met een nummer uit je eigen regio.',
			'h1'      => 'Een vaste lijn die meegaat in de bus',
			'lead'    => 'Je ligt bij een klant onder het aanrecht en op de zaak gaat de telefoon. Met ' . $merk . ' komt een storing meteen bij de monteur van dienst uit en een afspraak bij wie de planning doet.',
			'foto'    => 'vak-installateur',
			'alt'     => 'Installateur met gereedschapsgordel en ladder bij zijn bus',
			'beller'  => array( 'JV', 'Mevr. Verhoeven', 'kiest 1 · storing' ),
			'zaak'    => 'Installatiebedrijf Brouwers',
			'welkom'  => 'Welkom bij Installatiebedrijf Brouwers. Heb je een storing of lekkage, toets 1. Voor een afspraak of offerte, toets 2. Voor een vraag over je factuur, toets 3.',
			'menu'    => array( array( 'Storing of lekkage', 'Monteur van dienst, op zijn mobiel' ), array( 'Afspraak of offerte', 'Kantoor' ), array( 'Factuur', 'Administratie' ) ),
			'dicht'   => array( 'Na vijf uur en in het weekend', 'Wie 1 kiest, komt bij de storingsdienst uit. Alle andere bellers horen wanneer je weer open bent en kunnen iets inspreken.' ),
			'h2'      => 'Gemaakt voor werk dat niet op kantoor gebeurt',
			'punten'  => array(
				array( 'Je staat bij een klant', 'Alleen storingen komen door op je mobiel. Wie een afspraak wil, krijgt kantoor of de voicemail. Je hoeft niet voor elk telefoontje van de ladder.' ),
				array( 'De storingsdienst wisselt per week', 'Wie dienst heeft, zet de storingslijn met één tik op zijn eigen mobiel. Maandag neemt een collega het over.' ),
				array( 'Je belt een klant terug vanuit de bus', 'De klant ziet het nummer van de zaak en niet je 06. Belt hij later terug, dan komt hij gewoon in het keuzemenu.' ),
				array( 'In het stookseizoen is het drukker', 'Zet er zelf een collega of een extra nummer bij en haal die in het voorjaar weer weg. Je betaalt per gebruiker per maand.' ),
			),
			'pakket'  => $top,
			'waarom'  => 'Het keuzemenu houdt storingen en afspraken uit elkaar. Dat zit in dit pakket.',
			'anders'  => array( 0, 'Werk je alleen? Dan heb je geen keuzemenu nodig en is %s genoeg: je vaste nummer op je mobiel, met voicemail en openingstijden.' ),
		),
		'zorgpraktijk'  => array(
			'naam'    => 'Zorgpraktijken',
			'titel'   => 'Telefonie voor fysio- en tandartspraktijken in West-Brabant',
			'meta'    => 'Telefonie voor praktijken: afspraken naar de balie, spoed apart, en buiten de spreekuren een duidelijke melding. Met een nummer uit je eigen regio.',
			'h1'      => 'De balie bereikbaar, de behandelkamer rustig',
			'lead'    => 'Tussen negen en tien belt iedereen tegelijk. Met ' . $merk . ' hoort een patiënt hoeveelste hij is, komt een afspraak bij de balie uit en wordt een behandelaar niet uit zijn afspraak gebeld.',
			'foto'    => 'vak-zorg',
			'alt'     => 'Fysiotherapeut behandelt de schouder van een patiënt',
			'beller'  => array( 'PJ', 'Dhr. Jacobs', 'kiest 1 · afspraak' ),
			'zaak'    => 'Fysiotherapie De Linde',
			'welkom'  => 'Welkom bij Fysiotherapie De Linde. Wil je een afspraak maken of verzetten, toets 1. Bel je over een verwijzing of je declaratie, toets 2. Ben je zorgverlener, toets 3.',
			'menu'    => array( array( 'Afspraak maken of verzetten', 'Balie, met wachtrij' ), array( 'Verwijzing of declaratie', 'Administratie' ), array( 'Zorgverleners', 'Rechtstreeks naar de praktijk' ) ),
			'dicht'   => array( 'Buiten de spreekuren', 'De beller hoort wanneer de praktijk weer open is en waar hij bij spoed terechtkan. Inspreken kan, het bericht staat de volgende ochtend klaar.' ),
			'h2'      => 'Voor praktijken waar de telefoon nooit stil is',
			'punten'  => array(
				array( 'Het spreekuur loopt en de lijn staat roodgloeiend', 'Bellers komen in een wachtrij en horen hoeveelste ze zijn. Niemand krijgt een ingesprektoon en de balie handelt ze één voor één af.' ),
				array( 'Huisarts of specialist belt met een vraag', 'Zorgverleners kiezen hun eigen optie en hoeven niet in de rij achter patiënten.' ),
				array( 'Je werkt op twee locaties', 'Eén nummer voor de patiënt. Per dag stel je in welke balie opneemt.' ),
				array( 'Voicemails met gegevens van patiënten', 'Berichten staan in je eigen omgeving, niet op een toestel in de gang. De afspraken daarover staan in onze verwerkersovereenkomst.' ),
			),
			'pakket'  => $top,
			'waarom'  => 'Keuzemenu en wachtrij zitten in dit pakket. Daarmee vang je de drukte op het spreekuur op.',
			'anders'  => array( $mid, 'Een kleine praktijk zonder balie? Met %s gaat de telefoon bij iedereen tegelijk over en hoort de beller een welkomstbericht.' ),
		),
		'kappers'       => array(
			'naam'    => 'Kappers',
			'titel'   => 'Telefonie voor kappers en salons in West-Brabant',
			'meta'    => 'Een vast nummer voor je salon op je mobiel: een welkomstbericht als je staat te knippen en voicemail in je mail. Met een nummer uit je eigen regio.',
			'h1'      => 'Je handen in het haar en toch bereikbaar',
			'lead'    => 'Je kunt de schaar niet neerleggen voor elk telefoontje. Met ' . $merk . ' hoort een klant een vriendelijk bericht, kan hij iets inspreken en bel jij terug als de stoel leeg is.',
			'foto'    => 'vak-kapper',
			'alt'     => 'Kapster föhnt het haar van een klant in een lichte salon',
			'beller'  => array( 'SD', 'Sanne de Bruijn', 'belt de salon' ),
			'zaak'    => 'Kapsalon Kim',
			'welkom'  => 'Hoi, je belt met Kapsalon Kim. We zijn even aan het knippen. Blijf aan de lijn, of spreek na de piep je naam en nummer in. Dan bellen we je vandaag nog terug.',
			'menu'    => array(),
			'stappen' => array( array( 'Gaat over in de salon', '20 seconden, op het toestel bij de kassa en op je mobiel' ), array( 'Niemand kan opnemen', 'De beller spreekt iets in. Het bericht komt in je mail en in de app.' ) ),
			'dicht'   => array( 'Op maandag en na sluitingstijd', 'De beller hoort je openingstijden en dat hij ook online een afspraak kan maken, als je dat aanbiedt.' ),
			'h2'      => 'Zonder gedoe, want je hebt je handen vol',
			'punten'  => array(
				array( 'De telefoon gaat terwijl je knipt', 'Je laat hem gaan. De klant hoort je welkomstbericht en jij ziet daarna in de app wie er gebeld heeft.' ),
				array( 'Je wilt je privénummer niet op de deur', 'Je krijgt een vast nummer uit je eigen plaats. Dat gaat over op je mobiel, en terugbellen doe je met het salonnummer.' ),
				array( 'Je bent een dag dicht of op vakantie', 'Zet je lijn met één tik dicht. Bellers horen wanneer je er weer bent.' ),
			),
			'pakket'  => $mid,
			'waarom'  => 'Het welkomstbericht zit in dit pakket, en de telefoon gaat bij jou en je collega tegelijk over.',
			'anders'  => array( 0, 'Sta je alleen in de zaak? Dan kun je ook met %s toe: je vaste nummer op je mobiel, met voicemail en openingstijden.' ),
		),
		'kantoor'       => array(
			'naam'    => 'Kantoren',
			'titel'   => 'Telefonie voor kantoren in West-Brabant',
			'meta'    => 'Telefonie voor administratiekantoren, makelaars en adviseurs: bellers meteen bij de goede persoon, ook als je thuis werkt. Met een nummer uit je eigen regio.',
			'h1'      => 'Wie belt, komt meteen bij de juiste collega',
			'lead'    => 'De helft werkt thuis, de ander zit bij een klant. Met ' . $merk . ' gaat het kantoornummer met iedereen mee en ziet de receptie wie vrij is om door te verbinden.',
			'foto'    => 'vak-kantoor',
			'alt'     => 'Medewerker werkt aan haar bureau met een bureautoestel naast het beeldscherm',
			'beller'  => array( 'HB', 'Hoveniersbedrijf Bos', 'kiest 2 · eigen adviseur' ),
			'zaak'    => 'Van Loon Administraties',
			'welkom'  => 'Welkom bij Van Loon Administraties. Ben je nog geen klant, toets 1. Voor je eigen adviseur, toets 2. Voor de salarisadministratie, toets 3.',
			'menu'    => array( array( 'Nieuwe klant', 'Receptie' ), array( 'Eigen adviseur', 'Rechtstreeks, op kantoor of thuis' ), array( 'Salarisadministratie', 'Team salarissen' ) ),
			'dicht'   => array( 'Na kantoortijd', 'De beller hoort de openingstijden en kan een bericht achterlaten. Dat komt in de mail van de receptie.' ),
			'h2'      => 'Eén kantoornummer, waar je ook werkt',
			'punten'  => array(
				array( 'Een collega werkt thuis', 'Het kantoornummer gaat over op zijn laptop of mobiel. De klant merkt geen verschil met een dag op kantoor.' ),
				array( 'De receptie wil doorverbinden', 'Ze ziet wie beschikbaar is, wie in gesprek is en wie afwezig. Niemand wordt doorgezet naar een lege stoel.' ),
				array( 'Het is druk rond de aangiftes', 'Bellers komen in de wachtrij in plaats van op een ingesprektoon. Een tijdelijke kracht zet je er zelf bij.' ),
				array( 'Je wilt afspraken kunnen nalezen', 'Je kunt gesprekken opnemen. Zeg dat wel vooraf tegen de beller, bijvoorbeeld in je welkomstbericht.' ),
			),
			'pakket'  => $top,
			'waarom'  => 'Keuzemenu, wachtrij en opnemen zitten in dit pakket.',
			'anders'  => array( $mid, 'Een klein kantoor zonder receptie? Met %s gaat de telefoon bij iedereen tegelijk over en verbind je onderling door.' ),
		),
	);
	return $vak[ $slug ] ?? null;
}

/* ------------------------------------------------------------------ */
/* Bel mij terug                                                       */
/* ------------------------------------------------------------------ */

function zb_terugbel_verwerk() {
	$terug = wp_get_referer() ?: home_url( '/' );
	$terug = remove_query_arg( array( 'gebeld', 'fout' ), $terug );
	if ( ! isset( $_POST['zb_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['zb_nonce'] ) ), 'zb_terugbel' ) ) {
		wp_safe_redirect( add_query_arg( 'fout', '1', $terug ) . '#terugbel' );
		exit;
	}
	if ( ! empty( $_POST['website'] ) ) { // honingpot
		wp_safe_redirect( add_query_arg( 'gebeld', '1', $terug ) . '#terugbel' );
		exit;
	}
	$in = function ( $k ) {
		return isset( $_POST[ $k ] ) ? sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) : '';
	};
	$momenten = array( 'ochtend' => 'In de ochtend', 'middag' => 'In de middag', 'maakt-niet-uit' => 'Maakt niet uit' );
	$d        = array(
		'soort'   => 'Terugbelverzoek',
		'naam'    => $in( 'naam' ),
		'bedrijf' => $in( 'bedrijf' ),
		'tel'     => $in( 'tel' ),
		'vak'     => $in( 'vak' ),
		'moment'  => $momenten[ $in( 'moment' ) ] ?? 'Maakt niet uit',
	);
	if ( $d['naam'] === '' || strlen( preg_replace( '/\D/', '', $d['tel'] ) ) < 9 ) {
		wp_safe_redirect( add_query_arg( 'fout', '1', $terug ) . '#terugbel' );
		exit;
	}
	$id = wp_insert_post( array( 'post_type' => 'zb_aanvraag', 'post_status' => 'private', 'post_title' => ( $d['bedrijf'] ?: $d['naam'] ) . ' (terugbellen)' ) );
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
		wp_mail( $aan, 'Terugbelverzoek: ' . ( $d['bedrijf'] ?: $d['naam'] ), implode( "\n", $regels ) );
	}
	wp_safe_redirect( add_query_arg( 'gebeld', '1', $terug ) . '#terugbel' );
	exit;
}
add_action( 'admin_post_nopriv_zb_terugbel', 'zb_terugbel_verwerk' );
add_action( 'admin_post_zb_terugbel', 'zb_terugbel_verwerk' );
