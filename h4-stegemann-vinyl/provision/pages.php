<?php
/**
 * Pages and page settings for Stegemann Vinyl. Run with: wp eval-file /provision/pages.php
 * Idempotent: pages are matched on slug and updated instead of duplicated.
 */

defined( 'ABSPATH' ) || exit;

$log = static function ( $message ) {
	WP_CLI::log( '  ' . $message );
};

/**
 * Create or update a published page by slug.
 */
$upsert_page = static function ( $slug, $title, $content ) use ( $log ) {
	$page = get_page_by_path( $slug, OBJECT, 'page' );

	$data = array(
		'post_title'   => $title,
		'post_name'    => $slug,
		'post_content' => $content,
		'post_status'  => 'publish',
		'post_type'    => 'page',
		'post_author'  => 1,
	);

	if ( $page instanceof WP_Post ) {
		$data['ID'] = $page->ID;
		$id         = wp_update_post( $data, true );
		$log( sprintf( 'Page "%s" updated (#%d).', $title, $id ) );
	} else {
		$id = wp_insert_post( $data, true );
		$log( sprintf( 'Page "%s" created (#%d).', $title, $id ) );
	}

	if ( is_wp_error( $id ) ) {
		WP_CLI::error( $id->get_error_message() );
	}

	return (int) $id;
};

/* ------------------------------------------------- algemene voorwaarden */

$terms_id = $upsert_page(
	'algemene-voorwaarden',
	'Algemene voorwaarden',
	'<!-- wp:paragraph --><p>Deze voorwaarden gelden voor elke bestelling bij Stegemann Vinyl, een platenzaak van de familie Stegemann. Dit is een demo-omgeving voor een schoolopdracht; de bedrijfsgegevens zijn fictief.</p><!-- /wp:paragraph -->'
	. '<!-- wp:heading {"level":2} --><h2>Prijzen en btw</h2><!-- /wp:heading -->'
	. '<!-- wp:paragraph --><p>Alle prijzen op deze website zijn in euro en inclusief 21% btw. Verzendkosten binnen Nederland zijn &euro; 6,95 inclusief btw. Afhalen in de winkel is gratis. Je ziet de verzendkosten en het totaalbedrag voordat je de bestelling plaatst.</p><!-- /wp:paragraph -->'
	. '<!-- wp:heading {"level":2} --><h2>Betalen en levering</h2><!-- /wp:heading -->'
	. '<!-- wp:paragraph --><p>Je betaalt per bankoverschrijving. Je ontvangt de betaalgegevens per e-mail. We verzenden of leggen je bestelling klaar zodra de betaling binnen is. We leveren alleen binnen Nederland.</p><!-- /wp:paragraph -->'
	. '<!-- wp:heading {"level":2} --><h2>Herroepingsrecht: 14 dagen bedenktijd</h2><!-- /wp:heading -->'
	. '<!-- wp:paragraph --><p>Omdat je online koopt, heb je 14 dagen bedenktijd. Je mag de bestelling binnen 14 dagen na ontvangst zonder opgaaf van reden terugsturen. Meld dit per e-mail. Je krijgt het aankoopbedrag terug, inclusief de verzendkosten die je hebt betaald. De kosten van het terugsturen zijn voor jou. Stuur de plaat terug zoals je hem hebt ontvangen: in de hoes en zonder beschadigingen. Het herroepingsrecht geldt niet voor een plaat die in de winkel is afgehaald en daar is bekeken en gekocht.</p><!-- /wp:paragraph -->'
	. '<!-- wp:heading {"level":2} --><h2>Staat van een plaat (Goldmine-schaal)</h2><!-- /wp:heading -->'
	. '<!-- wp:paragraph --><p>Tweedehands platen beoordelen we met de Goldmine-schaal, de standaard onder platenliefhebbers. Bij elke plaat staat de staat op de productpagina:</p><!-- /wp:paragraph -->'
	. '<!-- wp:list --><ul>'
	. '<li><strong>Nieuw</strong> &ndash; nog in het plastic, nooit gedraaid.</li>'
	. '<li><strong>Tweedehands &ndash; Mint (M)</strong> &ndash; als nieuw, geen gebruiksspoor.</li>'
	. '<li><strong>Tweedehands &ndash; VG+ (Very Good Plus)</strong> &ndash; licht gebruikt, lichte sporen op hoes of plaat, speelt zonder storing.</li>'
	. '<li><strong>Tweedehands &ndash; VG (Very Good)</strong> &ndash; duidelijk gebruikt, hoorbare oppervlakteruis tussen de nummers, speelt door.</li>'
	. '</ul><!-- /wp:list -->'
	. '<!-- wp:paragraph --><p>Klopt de staat volgens jou niet met wat je hebt ontvangen? Neem contact op; dan lossen we het op.</p><!-- /wp:paragraph -->'
	. '<!-- wp:heading {"level":2} --><h2>Voorraad</h2><!-- /wp:heading -->'
	. '<!-- wp:paragraph --><p>Elke plaat is een los exemplaar. Bij elke plaat staat hoeveel er op voorraad zijn. Is een plaat uitverkocht, dan kun je hem niet in de winkelwagen leggen.</p><!-- /wp:paragraph -->'
	. '<!-- wp:heading {"level":2} --><h2>Je gegevens</h2><!-- /wp:heading -->'
	. '<!-- wp:paragraph --><p>Hoe we met je gegevens omgaan staat in de <a href="/privacyverklaring/">privacyverklaring</a>. Voor het forum gelden daarnaast de <a href="/forumregels/">forumregels</a>.</p><!-- /wp:paragraph -->'
);

/* ------------------------------------------------------------ forumregels */

$upsert_page(
	'forumregels',
	'Forumregels',
	'<!-- wp:paragraph --><p>Het forum van Stegemann Vinyl is er om over muziek te praten: aanwinsten, tips, platenspelers en alles wat daarbij hoort. Om het voor iedereen leuk te houden, gelden deze regels.</p><!-- /wp:paragraph -->'
	. '<!-- wp:list {"ordered":true} --><ol>'
	. '<li><strong>Respect.</strong> Je mag het oneens zijn over een persing of een band. Beledigen, bedreigen of discrimineren mag niet.</li>'
	. '<li><strong>Geen persoonsgegevens van anderen.</strong> Plaats geen namen, adressen, telefoonnummers of e-mailadressen van andere mensen.</li>'
	. '<li><strong>Geen handel buiten de winkel om.</strong> Het forum is geen marktplaats. Platen kopen en verkopen gaat via de winkel.</li>'
	. '<li><strong>Geen reclame of spam.</strong> Links naar webshops van anderen halen we weg.</li>'
	. '<li><strong>Blijf bij het onderwerp.</strong> Kies het forum dat bij je vraag past en geef je topic een duidelijke titel.</li>'
	. '</ol><!-- /wp:list -->'
	. '<!-- wp:heading {"level":2} --><h2>Wat doen wij als een regel wordt overtreden?</h2><!-- /wp:heading -->'
	. '<!-- wp:paragraph --><p>Vader en zoon Stegemann modereren het forum. We grijpen zo licht in als kan:</p><!-- /wp:paragraph -->'
	. '<!-- wp:list --><ul>'
	. '<li><strong>Topic sluiten</strong> als een discussie uit de hand loopt. Het topic blijft leesbaar, reageren kan niet meer.</li>'
	. '<li><strong>Als spam markeren</strong> bij reclame.</li>'
	. '<li><strong>Naar de prullenbak</strong> bij een grove overtreding, bijvoorbeeld bedreiging of het plaatsen van gegevens van iemand anders.</li>'
	. '</ul><!-- /wp:list -->'
	. '<!-- wp:paragraph --><p>Een gewone mening halen we niet weg, ook niet als we het er niet mee eens zijn.</p><!-- /wp:paragraph -->'
	. '<!-- wp:heading {"level":2} --><h2>Je account en je gegevens</h2><!-- /wp:heading -->'
	. '<!-- wp:paragraph --><p>Om te schrijven heb je een account nodig; lezen kan zonder. Bij je berichten staat alleen de gebruikersnaam die je zelf kiest. Je e-mailadres is nooit zichtbaar voor andere bezoekers. Bij elk bericht slaan we het IP-adres op, zodat we spam en misbruik kunnen aanpakken; alleen de moderatoren zien dat. Lees de <a href="/privacyverklaring/">privacyverklaring</a>.</p><!-- /wp:paragraph -->'
);

/* ----------------------------------------------------------------- contact */

$upsert_page(
	'contact',
	'Contact',
	'<!-- wp:paragraph --><p>Een vraag over een plaat, een bestelling of het forum? Laat het ons weten. Dit is een demo-omgeving voor een schoolopdracht; de gegevens hieronder zijn fictief.</p><!-- /wp:paragraph -->'
	. '<!-- wp:heading {"level":2} --><h2>Stegemann Vinyl</h2><!-- /wp:heading -->'
	. '<!-- wp:list --><ul>'
	. '<li>Grotestraat 1, 6511 AA Nijmegen</li>'
	. '<li>E-mail: <a href="mailto:winkel@example.com">winkel@example.com</a></li>'
	. '<li>Telefoon: 024 000 00 00</li>'
	. '</ul><!-- /wp:list -->'
	. '<!-- wp:heading {"level":2} --><h2>Openingstijden</h2><!-- /wp:heading -->'
	. '<!-- wp:list --><ul>'
	. '<li>Dinsdag t/m vrijdag: 10.00 &ndash; 18.00</li>'
	. '<li>Zaterdag: 10.00 &ndash; 17.00</li>'
	. '<li>Zondag en maandag: gesloten</li>'
	. '</ul><!-- /wp:list -->'
	. '<!-- wp:paragraph --><p>Een bestelling ophalen? Kies bij het afrekenen "Afhalen in de winkel". We laten je per e-mail weten wanneer je plaat klaarligt.</p><!-- /wp:paragraph -->'
);

/* ------------------------------------------------------- privacyverklaring */

$privacy_content =
	'<!-- wp:paragraph --><p>Stegemann Vinyl verwerkt persoonsgegevens om bestellingen af te handelen en het forum te laten werken. We bewaren niet meer dan nodig en we gebruiken geen trackingcookies. Deze verklaring hoort bij een demo-omgeving voor een schoolopdracht.</p><!-- /wp:paragraph -->'
	. '<!-- wp:heading {"level":2} --><h2>Welke gegevens en waarvoor?</h2><!-- /wp:heading -->'
	. '<!-- wp:list --><ul>'
	. '<li><strong>Bestelling:</strong> voornaam, achternaam, straat en huisnummer, postcode, plaats, e-mailadres en eventueel telefoonnummer. Nodig om de bestelling te leveren en je de betaalgegevens en bevestiging te sturen.</li>'
	. '<li><strong>Account (optioneel):</strong> gebruikersnaam, e-mailadres en wachtwoord (versleuteld). Bestellen kan ook als gast, zonder account.</li>'
	. '<li><strong>Forum:</strong> gebruikersnaam, de tekst van je berichten en de datum.</li>'
	. '<li><strong>IP-adres:</strong> bij een bestelling slaan we je IP-adres en je browser op (fraude herkennen), bij een forumbericht het IP-adres van de schrijver (spam en misbruik aanpakken). Dit is een gerechtvaardigd belang: de veiligheid van de winkel en het forum. Alleen de moderatoren en de beheerder zien deze gegevens. Ze verdwijnen samen met de bestelling of het bericht. Bij herhaald verkeerd inloggen wordt een IP-adres tijdelijk geblokkeerd; dat gegeven bewaren we alleen zolang de blokkade duurt.</li>'
	. '</ul><!-- /wp:list -->'
	. '<!-- wp:heading {"level":2} --><h2>Wat anderen van je zien</h2><!-- /wp:heading -->'
	. '<!-- wp:paragraph --><p>Op het forum is alleen je zelfgekozen gebruikersnaam zichtbaar. Je e-mailadres is nooit zichtbaar voor andere bezoekers. Daarom kies je bij het registreren zelf een gebruikersnaam en maken we die niet van je e-mailadres.</p><!-- /wp:paragraph -->'
	. '<!-- wp:heading {"level":2} --><h2>Hoe lang bewaren we het?</h2><!-- /wp:heading -->'
	. '<!-- wp:table --><figure class="wp-block-table"><table><thead><tr><th>Gegevens</th><th>Bewaartermijn</th><th>Waarom</th></tr></thead><tbody>'
	. '<tr><td>Voltooide en terugbetaalde bestellingen</td><td>7 jaar, daarna geanonimiseerd</td><td>Fiscale bewaarplicht</td></tr>'
	. '<tr><td>Onbetaalde, mislukte en geannuleerde bestellingen</td><td>1 maand</td><td>Geen reden om langer te bewaren</td></tr>'
	. '<tr><td>Inactieve klantaccounts</td><td>24 maanden na laatste activiteit</td><td>Lang genoeg voor terugkerende klanten</td></tr>'
	. '<tr><td>Forumberichten</td><td>Zolang het forum bestaat</td><td>De discussie blijft leesbaar; je kunt verwijdering vragen</td></tr>'
	. '</tbody></table></figure><!-- /wp:table -->'
	. '<!-- wp:heading {"level":2} --><h2>Cookies</h2><!-- /wp:heading -->'
	. '<!-- wp:paragraph --><p>We gebruiken alleen functionele cookies: die van de winkelwagen en die van het inloggen. Er is geen Google Analytics of andere statistiekdienst en we delen geen gebruiksgegevens met WooCommerce. Daarom is er geen cookiebanner nodig.</p><!-- /wp:paragraph -->'
	. '<!-- wp:heading {"level":2} --><h2>Je rechten</h2><!-- /wp:heading -->'
	. '<!-- wp:paragraph --><p>Je mag je gegevens inzien, laten corrigeren, laten wissen of een kopie opvragen. Stuur een e-mail naar <a href="mailto:winkel@example.com">winkel@example.com</a>. We reageren binnen een maand. Je kunt ook een klacht indienen bij de Autoriteit Persoonsgegevens.</p><!-- /wp:paragraph -->'
	. '<!-- wp:paragraph --><p>Voor het forum gelden daarnaast de <a href="/forumregels/">forumregels</a>.</p><!-- /wp:paragraph -->';

$privacy_id = (int) get_option( 'wp_page_for_privacy_policy' );
if ( $privacy_id && get_post( $privacy_id ) ) {
	wp_update_post(
		array(
			'ID'           => $privacy_id,
			'post_title'   => 'Privacyverklaring',
			'post_name'    => 'privacyverklaring',
			'post_content' => $privacy_content,
			'post_status'  => 'publish',
		)
	);
	$log( sprintf( 'WordPress privacy page renamed to "Privacyverklaring" and published (#%d).', $privacy_id ) );
} else {
	$privacy_id = $upsert_page( 'privacyverklaring', 'Privacyverklaring', $privacy_content );
	update_option( 'wp_page_for_privacy_policy', $privacy_id );
}

/* -------------------------------------------------- WooCommerce page wiring */

update_option( 'woocommerce_terms_page_id', $terms_id );
$log( 'Terms page linked to the checkout checkbox.' );

// Classic cart and checkout shortcodes instead of the block checkout: the design
// (wireframe afrekenen) follows the classic layout and its hidden-field options.
foreach ( array(
	'woocommerce_cart_page_id'     => '<!-- wp:shortcode -->[woocommerce_cart]<!-- /wp:shortcode -->',
	'woocommerce_checkout_page_id' => '<!-- wp:shortcode -->[woocommerce_checkout]<!-- /wp:shortcode -->',
) as $option => $content ) {
	$page_id = (int) get_option( $option );
	if ( $page_id && get_post( $page_id ) ) {
		wp_update_post(
			array(
				'ID'           => $page_id,
				'post_content' => $content,
				'post_status'  => 'publish',
			)
		);
		$log( sprintf( 'Page #%d set to the classic shortcode.', $page_id ) );
	}
}

/* ------------------------------------------------------- shop as front page */

$shop_id = (int) get_option( 'woocommerce_shop_page_id' );
if ( $shop_id && get_post( $shop_id ) ) {
	update_option( 'show_on_front', 'page' );
	update_option( 'page_on_front', $shop_id );
	update_option( 'page_for_posts', 0 );
	$log( sprintf( 'Shop page #%d is the homepage.', $shop_id ) );
}

/* ---------------------------------------------- remove the WordPress samples */

foreach ( array( 'hello-world', 'sample-page', 'hallo-wereld', 'voorbeeldpagina' ) as $slug ) {
	foreach ( array( 'post', 'page' ) as $type ) {
		$sample = get_page_by_path( $slug, OBJECT, $type );
		if ( $sample instanceof WP_Post ) {
			wp_delete_post( $sample->ID, true );
			$log( sprintf( 'Sample %s "%s" deleted.', $type, $slug ) );
		}
	}
}
// The sample comment belongs to the sample post.
foreach ( get_comments( array( 'number' => 50 ) ) as $comment ) {
	if ( ! get_post( $comment->comment_post_ID ) ) {
		wp_delete_comment( $comment->comment_ID, true );
	}
}

// Needed so a visitor can register an account from My account (AC-02.2).
update_option( 'users_can_register', 1 );

WP_CLI::success( 'pages.php done.' );
