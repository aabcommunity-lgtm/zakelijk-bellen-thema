<?php
/**
 * Aanvraagformulier en aanmelding voor installateurs.
 * Is de aanvraagkern (lk_formulier) aanwezig, dan gebruikt de site die; anders dit eenvoudige formulier.
 *
 * @package weerladen
 */

defined( 'ABSPATH' ) || exit;

add_action( 'init', function () {
	foreach ( array(
		'wl_aanvraag'   => array( 'Aanvragen', 'Aanvraag', 'dashicons-car' ),
		'wl_aanmelding' => array( 'Aanmeldingen', 'Aanmelding', 'dashicons-admin-tools' ),
	) as $type => $l ) {
		register_post_type( $type, array(
			'labels'          => array( 'name' => $l[0], 'singular_name' => $l[1] ),
			'public'          => false,
			'show_ui'         => true,
			'menu_icon'       => $l[2],
			'supports'        => array( 'title', 'editor', 'custom-fields' ),
			'capability_type' => 'post',
			'map_meta_cap'    => true,
		) );
	}
} );

/* Velden voor de aanvraagkern (zodra die in het thema staat) */
add_filter( 'lk_formulier_velden', function ( $velden ) {
	$storingen = array();
	foreach ( wl_storingen() as $k => $s ) {
		$storingen[ $k ] = $s['titel'];
	}
	$storingen['anders'] = 'Iets anders';
	$merken              = array_combine( wl_merken(), wl_merken() );
	$merken['anders']    = 'Ander merk of weet ik niet';
	return array_merge( array(
		array( 'naam' => 'merk', 'label' => 'Merk van de laadpaal', 'type' => 'select', 'opties' => $merken, 'verplicht' => true ),
		array( 'naam' => 'storing', 'label' => 'Wat is er aan de hand?', 'type' => 'select', 'opties' => $storingen, 'verplicht' => true ),
		array( 'naam' => 'garantie', 'label' => 'Valt de paal nog onder garantie?', 'type' => 'radio', 'opties' => array( 'ja' => 'Ja', 'nee' => 'Nee', 'weet' => 'Weet ik niet' ), 'verplicht' => true ),
		array( 'naam' => 'foto', 'label' => 'Foto van het lampje of de melding', 'type' => 'foto', 'verplicht' => false ),
	), (array) $velden );
} );

function wl_heeft_kern() {
	return function_exists( 'lk_formulier' );
}

/** Het aanvraagformulier. */
function wl_aanvraagformulier() {
	if ( wl_heeft_kern() ) {
		return lk_formulier( array( 'class' => 'aanvraag' ) );
	}
	$pc     = isset( $_GET['postcode'] ) ? strtoupper( sanitize_text_field( wp_unslash( $_GET['postcode'] ) ) ) : '';
	$merk   = isset( $_GET['merk'] ) ? sanitize_text_field( wp_unslash( $_GET['merk'] ) ) : '';
	$storing= isset( $_GET['storing'] ) ? sanitize_key( wp_unslash( $_GET['storing'] ) ) : '';
	$fout   = isset( $_GET['fout'] ) ? sanitize_key( wp_unslash( $_GET['fout'] ) ) : '';
	ob_start();
	?>
	<form class="aanvraag" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" enctype="multipart/form-data" novalidate>
		<input type="hidden" name="action" value="wl_aanvraag">
		<input type="hidden" name="t" value="<?php echo esc_attr( time() ); ?>">
		<p class="vlieg" aria-hidden="true"><label>Laat dit veld leeg <input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
		<?php if ( $fout ) : ?><p class="melding fout" role="alert">Er ging iets mis met versturen. Kijk of de velden met een sterretje zijn ingevuld en probeer het nog eens.</p><?php endif; ?>

		<fieldset>
			<legend>De laadpaal</legend>
			<div class="rij twee">
				<label class="veld"><span>Merk <i>*</i></span>
					<select name="merk" required>
						<option value="">Kies het merk</option>
						<?php foreach ( wl_merken() as $m ) : ?><option <?php selected( $merk, $m ); ?>><?php echo esc_html( $m ); ?></option><?php endforeach; ?>
						<option value="anders" <?php selected( $merk, 'anders' ); ?>>Ander merk of weet ik niet</option>
					</select>
				</label>
				<label class="veld"><span>Wat is er aan de hand? <i>*</i></span>
					<select name="storing" required>
						<option value="">Kies wat het meest lijkt</option>
						<?php foreach ( wl_storingen() as $k => $s ) : ?><option value="<?php echo esc_attr( $k ); ?>" <?php selected( $storing, $k ); ?>><?php echo esc_html( $s['titel'] ); ?></option><?php endforeach; ?>
						<option value="anders" <?php selected( $storing, 'anders' ); ?>>Iets anders</option>
					</select>
				</label>
			</div>
			<div class="veld keuze" role="radiogroup" aria-label="Garantie">
				<span>Valt de paal nog onder garantie? <i>*</i></span>
				<div class="knoppen">
					<label><input type="radio" name="garantie" value="ja" required> Ja</label>
					<label><input type="radio" name="garantie" value="nee"> Nee</label>
					<label><input type="radio" name="garantie" value="weet"> Weet ik niet</label>
				</div>
				<p class="hint garantie-hint" hidden>Neem dan eerst contact op met de leverancier of het bedrijf dat de paal plaatste. Een reparatie door een ander kan de fabrieksgarantie laten vervallen. Wil je toch een installateur van ons, vul het formulier dan gewoon verder in.</p>
			</div>
			<label class="veld"><span>Vertel kort wat je ziet</span>
				<textarea name="omschrijving" rows="3" placeholder="Bijvoorbeeld: sinds gisteren knippert het lampje oranje en de auto laadt niet."></textarea>
			</label>
			<label class="veld bestand"><span>Foto van het lampje, scherm of de meterkast</span>
				<input type="file" name="foto" accept="image/*">
				<small>Mag ook leeg blijven. Een foto helpt de installateur om het goede onderdeel mee te nemen.</small>
			</label>
		</fieldset>

		<fieldset>
			<legend>Waar staat hij?</legend>
			<div class="rij adres">
				<label class="veld"><span>Postcode <i>*</i></span><input name="postcode" value="<?php echo esc_attr( $pc ); ?>" required autocomplete="postal-code" inputmode="text" maxlength="7" pattern="[1-9][0-9]{3} ?[A-Za-z]{2}"></label>
				<label class="veld"><span>Huisnummer <i>*</i></span><input name="huisnummer" required maxlength="10" autocomplete="address-line2"></label>
			</div>
			<div class="rij twee">
				<label class="veld"><span>Straat</span><input name="straat" autocomplete="address-line1"></label>
				<label class="veld"><span>Plaats</span><input name="plaats" autocomplete="address-level2"></label>
			</div>
		</fieldset>

		<fieldset>
			<legend>Hoe bereikt de installateur je?</legend>
			<label class="veld"><span>Naam <i>*</i></span><input name="naam" required autocomplete="name"></label>
			<div class="rij twee">
				<label class="veld"><span>Telefoonnummer <i>*</i></span><input type="tel" name="telefoon" required autocomplete="tel" inputmode="tel"></label>
				<label class="veld"><span>E-mailadres</span><input type="email" name="email" autocomplete="email"></label>
			</div>
			<label class="vink"><input type="checkbox" name="prijscheck" value="1"> <span>Stuur me de dag na de reparatie één sms met de vraag wat ik heb betaald<?php echo wl( 'bedankje' ) ? esc_html( '. Daarvoor krijg ik ' . wl( 'bedankje' ) ) : ''; ?>.</span></label>
			<p class="klein">We geven je gegevens alleen door aan de installateur die je aanvraag aanneemt. Lees de <a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>">privacyverklaring</a> en de <a href="<?php echo esc_url( home_url( '/voorwaarden/' ) ); ?>">voorwaarden</a>.</p>
		</fieldset>

		<button class="knop groot" type="submit">Aanvraag versturen</button>
	</form>
	<?php
	return ob_get_clean();
}

function wl_spam() {
	$t = isset( $_POST['t'] ) ? (int) $_POST['t'] : 0;
	return ! empty( $_POST['website'] ) || ! $t || ( time() - $t ) < 4;
}

function wl_post( $k, $max = 200 ) {
	return isset( $_POST[ $k ] ) ? mb_substr( sanitize_text_field( wp_unslash( $_POST[ $k ] ) ), 0, $max ) : '';
}

function wl_aanvraag_opslaan() {
	$terug = wp_get_referer() ? wp_get_referer() : home_url( '/aanvragen/' );
	if ( wl_spam() ) {
		wp_safe_redirect( home_url( '/bedankt/' ) );
		exit;
	}
	$d = array();
	foreach ( array( 'merk', 'storing', 'garantie', 'postcode', 'huisnummer', 'straat', 'plaats', 'naam', 'telefoon', 'email' ) as $k ) {
		$d[ $k ] = wl_post( $k );
	}
	$d['omschrijving'] = isset( $_POST['omschrijving'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['omschrijving'] ) ), 0, 2000 ) : '';
	$d['prijscheck']   = empty( $_POST['prijscheck'] ) ? 'nee' : 'ja';
	$d['postcode']     = strtoupper( preg_replace( '/\s+/', '', $d['postcode'] ) );
	$ok = $d['merk'] && $d['storing'] && $d['garantie'] && preg_match( '/^[1-9]\d{3}[A-Z]{2}$/', $d['postcode'] ) && $d['huisnummer'] && $d['naam'] && strlen( preg_replace( '/\D/', '', $d['telefoon'] ) ) >= 10;
	if ( ! $ok ) {
		wp_safe_redirect( add_query_arg( 'fout', 'velden', remove_query_arg( 'fout', $terug ) ) );
		exit;
	}
	$storingen = wl_storingen();
	$titel     = sprintf( '%s %s, %s', $d['postcode'], $d['huisnummer'], $storingen[ $d['storing'] ]['titel'] ?? 'Iets anders' );
	$tekst     = '';
	foreach ( $d as $k => $v ) {
		$tekst .= ucfirst( $k ) . ': ' . $v . "\n";
	}
	$id = wp_insert_post( array(
		'post_type'    => 'wl_aanvraag',
		'post_status'  => 'private',
		'post_title'   => $titel,
		'post_content' => $tekst,
	) );
	if ( $id && ! is_wp_error( $id ) ) {
		foreach ( $d as $k => $v ) {
			update_post_meta( $id, '_wl_' . $k, $v );
		}
		update_post_meta( $id, '_wl_toestemming_tijd', current_time( 'mysql' ) );
		if ( ! empty( $_FILES['foto']['name'] ) && empty( $_FILES['foto']['error'] ) && $_FILES['foto']['size'] < 12 * MB_IN_BYTES ) {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			require_once ABSPATH . 'wp-admin/includes/media.php';
			require_once ABSPATH . 'wp-admin/includes/image.php';
			$type = wp_check_filetype_and_ext( $_FILES['foto']['tmp_name'], $_FILES['foto']['name'] );
			if ( $type['type'] && strpos( $type['type'], 'image/' ) === 0 ) {
				$_FILES['foto']['name'] = 'aanvraag-' . $id . '.' . $type['ext'];
				$media                  = media_handle_upload( 'foto', $id );
				if ( ! is_wp_error( $media ) ) {
					update_post_meta( $id, '_wl_foto', $media );
					$tekst .= 'Foto: ' . wp_get_attachment_url( $media ) . "\n";
				}
			}
		}
		$aan = wl( 'mail_aan' ) ? wl( 'mail_aan' ) : get_option( 'admin_email' );
		wp_mail( $aan, 'Nieuwe aanvraag: ' . $titel, $tekst . "\n" . admin_url( 'post.php?post=' . $id . '&action=edit' ) );
	}
	wp_safe_redirect( home_url( '/bedankt/' ) );
	exit;
}
add_action( 'admin_post_nopriv_wl_aanvraag', 'wl_aanvraag_opslaan' );
add_action( 'admin_post_wl_aanvraag', 'wl_aanvraag_opslaan' );

/** Aanmelding voor installateurs. */
function wl_aanmeldformulier() {
	$ok   = isset( $_GET['aangemeld'] );
	$fout = isset( $_GET['fout'] );
	ob_start();
	if ( $ok ) :
		?>
		<div class="gelukt"><?php echo wl_ring( 'vol' ); // phpcs:ignore ?><div><h3>Bedankt, je aanmelding is binnen.</h3><p>We bellen je om kennis te maken en de afspraken door te nemen. Pas daarna krijg je aanvragen.</p></div></div>
		<?php
	else :
		?>
		<form class="aanvraag aanmelden" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
			<input type="hidden" name="action" value="wl_aanmelding">
			<input type="hidden" name="t" value="<?php echo esc_attr( time() ); ?>">
			<p class="vlieg" aria-hidden="true"><label>Laat dit veld leeg <input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
			<?php if ( $fout ) : ?><p class="melding fout" role="alert">Vul de velden met een sterretje in, met een KvK-nummer van acht cijfers.</p><?php endif; ?>
			<div class="rij twee">
				<label class="veld"><span>Bedrijfsnaam <i>*</i></span><input name="bedrijf" required autocomplete="organization"></label>
				<label class="veld"><span>KvK-nummer <i>*</i></span><input name="kvk" required inputmode="numeric" maxlength="8" pattern="\d{8}"></label>
			</div>
			<div class="rij twee">
				<label class="veld"><span>Je naam <i>*</i></span><input name="naam" required autocomplete="name"></label>
				<label class="veld"><span>Telefoonnummer <i>*</i></span><input type="tel" name="telefoon" required autocomplete="tel"></label>
			</div>
			<div class="rij twee">
				<label class="veld"><span>E-mailadres <i>*</i></span><input type="email" name="email" required autocomplete="email"></label>
				<label class="veld"><span>Werkgebied <i>*</i></span><input name="gebied" required placeholder="Bijvoorbeeld: Breda en 25 km eromheen"></label>
			</div>
			<label class="veld"><span>Met welke merken heb je ervaring?</span><input name="merken" placeholder="Bijvoorbeeld: Alfen, Easee, Zaptec"></label>
			<label class="veld"><span>Erkenningen en opleidingen</span><textarea name="erkenningen" rows="2" placeholder="Bijvoorbeeld: InstallQ-erkend, servicepartner van een merk, NEN 3140"></textarea></label>
			<p class="klein">Na je aanmelding bellen we je. Je zit nergens aan vast tot we samen de afspraken hebben vastgelegd.</p>
			<button class="knop groot" type="submit">Aanmelden</button>
		</form>
		<?php
	endif;
	return ob_get_clean();
}

function wl_aanmelding_opslaan() {
	$terug = home_url( '/voor-installateurs/' );
	if ( wl_spam() ) {
		wp_safe_redirect( add_query_arg( 'aangemeld', 1, $terug ) . '#aanmelden' );
		exit;
	}
	$d = array();
	foreach ( array( 'bedrijf', 'kvk', 'naam', 'telefoon', 'email', 'gebied', 'merken' ) as $k ) {
		$d[ $k ] = wl_post( $k );
	}
	$d['erkenningen'] = isset( $_POST['erkenningen'] ) ? mb_substr( sanitize_textarea_field( wp_unslash( $_POST['erkenningen'] ) ), 0, 1000 ) : '';
	if ( ! $d['bedrijf'] || ! preg_match( '/^\d{8}$/', $d['kvk'] ) || ! $d['naam'] || ! $d['telefoon'] || ! is_email( $d['email'] ) || ! $d['gebied'] ) {
		wp_safe_redirect( add_query_arg( 'fout', 1, $terug ) . '#aanmelden' );
		exit;
	}
	$tekst = '';
	foreach ( $d as $k => $v ) {
		$tekst .= ucfirst( $k ) . ': ' . $v . "\n";
	}
	$id = wp_insert_post( array(
		'post_type'    => 'wl_aanmelding',
		'post_status'  => 'private',
		'post_title'   => $d['bedrijf'] . ' (' . $d['gebied'] . ')',
		'post_content' => $tekst,
	) );
	if ( $id && ! is_wp_error( $id ) ) {
		foreach ( $d as $k => $v ) {
			update_post_meta( $id, '_wl_' . $k, $v );
		}
		$aan = wl( 'mail_aan' ) ? wl( 'mail_aan' ) : get_option( 'admin_email' );
		wp_mail( $aan, 'Aanmelding installateur: ' . $d['bedrijf'], $tekst );
	}
	wp_safe_redirect( add_query_arg( 'aangemeld', 1, $terug ) . '#aanmelden' );
	exit;
}
add_action( 'admin_post_nopriv_wl_aanmelding', 'wl_aanmelding_opslaan' );
add_action( 'admin_post_wl_aanmelding', 'wl_aanmelding_opslaan' );

/* Aanvragen ouder dan twee jaar opruimen (zoals in de privacyverklaring staat) */
add_action( 'init', function () {
	if ( ! wp_next_scheduled( 'wl_opruimen' ) ) {
		wp_schedule_event( time() + 3600, 'daily', 'wl_opruimen' );
	}
} );
add_action( 'wl_opruimen', function () {
	$oud = get_posts( array(
		'post_type'      => 'wl_aanvraag',
		'post_status'    => 'any',
		'posts_per_page' => 100,
		'fields'         => 'ids',
		'date_query'     => array( array( 'before' => '2 years ago' ) ),
	) );
	foreach ( $oud as $id ) {
		$foto = (int) get_post_meta( $id, '_wl_foto', true );
		if ( $foto ) {
			wp_delete_attachment( $foto, true );
		}
		wp_delete_post( $id, true );
	}
} );
