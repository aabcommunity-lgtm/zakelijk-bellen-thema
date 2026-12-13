<?php
/**
 * Vaste inhoud: storingen, merken, vragen.
 *
 * @package weerladen
 */

defined( 'ABSPATH' ) || exit;

function wl_merken() {
	return array( 'Alfen', 'ABB', 'Easee', 'Etrel', 'go-e', 'Peblar', 'Ratio', 'Smappee', 'Tesla Wall Connector', 'Wallbox', 'Zaptec' );
}

/**
 * Storingen. kleur = kleur van het lampje in de lijst.
 * zelf = wat je zelf kunt nakijken, monteur = wanneer een installateur nodig is.
 */
function wl_storingen() {
	return array(
		'aardlek'   => array(
			'kleur'   => 'rood',
			'titel'   => 'De aardlekschakelaar springt eruit',
			'kort'    => 'Tijdens het laden, of meteen bij het inschakelen.',
			'zelf'    => array(
				'Haal de stekker uit de auto en zet de aardlekschakelaar één keer terug.',
				'Springt hij meteen weer, zonder auto eraan? Laat hem dan uit en probeer het niet steeds opnieuw.',
				'Springt hij alleen tijdens het laden, en heb je de kans om een andere auto aan te sluiten? Dan weet je of het aan de auto of aan de paal ligt.',
			),
			'monteur' => 'Een aardlek die steeds afschakelt wijst bijna altijd op een lekstroom of een fout in de bekabeling, de paal of de beveiliging in de meterkast. Bij een laadpaal hoort een aardlek die ook gelijkstroom-lekstroom afvangt, of een paal die dat zelf meet. De installateur meet de installatie door en kijkt of dat goed geregeld is.',
		),
		'lampje'    => array(
			'kleur'   => 'oranje',
			'titel'   => 'Het lampje knippert rood of oranje',
			'kort'    => 'De paal geeft een fout aan, maar laadt niet.',
			'zelf'    => array(
				'Zoek de betekenis van de kleur of het knipperpatroon op in de handleiding of de app van het merk.',
				'Herstart de paal: zet de groep van de laadpaal in de meterkast een halve minuut uit en weer aan.',
				'Maak een foto van het lampje of het scherm. Die kun je meesturen met je aanvraag.',
			),
			'monteur' => 'Komt de foutmelding na een herstart terug, dan zit het probleem in de paal of de aansluiting. Met het merk en een foto van de melding kan de installateur vaak al inschatten wat er mis is en welk onderdeel hij mee moet nemen.',
		),
		'laadpas'   => array(
			'kleur'   => 'grijs',
			'titel'   => 'Mijn laadpas wordt niet herkend',
			'kort'    => 'Je houdt de pas ervoor, maar er gebeurt niets.',
			'zelf'    => array(
				'Kijk in de app of op de site van je laadpasaanbieder of de pas nog actief is.',
				'Probeer een andere pas, of start het laden via de app.',
				'Laadt de auto met een andere pas wel? Dan ligt het aan de pas en niet aan de paal. Neem dan contact op met de aanbieder van je laadpas.',
			),
			'monteur' => 'Herkent de paal geen enkele pas meer en lukt starten via de app ook niet, dan kan de paslezer of de verbinding met de beheeromgeving het probleem zijn. Dat kan een installateur nakijken.',
		),
		'langzaam'  => array(
			'kleur'   => 'geel',
			'titel'   => 'De auto laadt veel langzamer dan normaal',
			'kort'    => 'Hij laadt wel, maar het duurt opeens veel langer.',
			'zelf'    => array(
				'Kijk in de auto of in de app of er een lagere laadstroom of een laadtijd is ingesteld.',
				'Heb je slim laden of laden op zonne-energie aan staan? Dan laadt de paal soms bewust langzamer.',
				'Kijk of de paal op één fase is gaan laden terwijl hij dat eerst op drie deed. Dat zie je vaak in de app.',
			),
			'monteur' => 'Veel palen verdelen het vermogen over het huis met een meetkabel of meetklem in de meterkast. Zit die los of meet hij verkeerd, dan houdt de paal zich onnodig in. Dat is een klus voor een installateur.',
		),
		'stekker'   => array(
			'kleur'   => 'blauw',
			'titel'   => 'De stekker zit vast',
			'kort'    => 'De kabel komt niet los uit de auto of uit de paal.',
			'zelf'    => array(
				'Ontgrendel de auto met de sleutel of de app en stop het laden. Veel palen geven de stekker pas vrij als de sessie gestopt is.',
				'De meeste auto\'s hebben een noodontgrendeling voor de laadstekker, vaak bij de laadklep of in de kofferbak. Kijk in het instructieboekje waar die zit.',
				'Trek niet met kracht aan de kabel. Dan gaat de vergrendeling of de stekker stuk.',
			),
			'monteur' => 'Zit de stekker vast in de paal zelf en geeft hij na een herstart niets vrij, dan is de vergrendeling in de paal defect. Die kan een installateur vrijmaken en vervangen.',
		),
		'niets'     => array(
			'kleur'   => 'uit',
			'titel'   => 'Er gebeurt helemaal niets',
			'kort'    => 'Geen lampje, geen geluid, geen reactie.',
			'zelf'    => array(
				'Kijk in de meterkast of de groep en de aardlek van de laadpaal aan staan.',
				'Heeft de paal een eigen schakelaar of zekering aan de onderkant? Kijk of die aan staat.',
				'Kijk in de app of de paal nog verbinding heeft met wifi of het mobiele netwerk. Sommige palen laden niet als ze offline zijn.',
			),
			'monteur' => 'Staat alles aan en blijft de paal dood, dan krijgt hij geen stroom of is er binnenin iets kapot. De installateur meet waar de spanning ophoudt.',
		),
	);
}

function wl_vragen() {
	return array(
		array(
			'v' => 'Wie komt er bij mij langs?',
			'a' => 'Een zelfstandige installateur uit jouw regio die laadpalen repareert. Weerladen repareert zelf niets. We leggen je aanvraag voor aan een installateur met wie we afspraken hebben gemaakt, en jij maakt de afspraak met hem.',
		),
		array(
			'v' => 'Wat kost het om een aanvraag te doen?',
			'a' => 'Niets. Je betaalt alleen de installateur, voor het werk dat hij doet. Hij noemt zijn prijs voordat hij komt. Ben je het er niet mee eens, dan zeg je nee en zit je nergens aan vast.',
		),
		array(
			'v' => 'Mijn laadpaal is nog geen drie jaar oud. Wat nu?',
			'a' => 'Dan valt hij mogelijk nog onder de garantie van de fabrikant of van het bedrijf dat hem plaatste. Neem eerst contact op met hen. Bij een reparatie door een ander bedrijf kan de fabrieksgarantie vervallen. Valt de paal er niet meer onder, of helpt de leverancier je niet, dan kun je alsnog bij ons terecht.',
		),
		array(
			'v' => 'Bij wie ligt de verantwoordelijkheid voor het werk?',
			'a' => 'Bij de installateur. De afspraak over het werk, de prijs en de garantie op de reparatie maak je met hem. Weerladen is geen partij in die overeenkomst en ontvangt geen geld van jou.',
		),
		array(
			'v' => 'Hoe verdient Weerladen hieraan?',
			'a' => 'De installateur betaalt ons een vast bedrag per klus die hij via ons uitvoert. Dat staat los van wat jij betaalt. Hij mag daarvoor niet meer rekenen dan hij anders zou doen; daarom vragen we je na afloop wat je hebt betaald.',
		),
		array(
			'v' => 'Wat doen jullie met mijn gegevens?',
			'a' => 'We geven je naam, adres, telefoonnummer en de omschrijving van de storing door aan de installateur die je aanvraag aanneemt, en aan niemand anders. Meer staat in onze privacyverklaring.',
		),
	);
}
