<?php
/* Thema Scouting Paulusgroep Maassluis */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'script', 'style', 'navigation-widgets' ) );
} );

/* Welke WordPress-pagina hoort bij welk onderdeel van de mockup (#/naam). */
function pg_route_ids() {
	return array(
		'home' => 96, 'speltakken' => 124, 'bevers' => 102, 'welpenjongens' => 104, 'welpenmeiden' => 106,
		'scouts' => 108, 'explorers' => 110, 'stam' => 112, 'klusploeg' => 114, 'lid-worden' => 116,
		'contact' => 120, 'verhuur' => 125, 'onze-groep' => 100,
		'planning' => 118, 'evenementen' => 149, 'veelgestelde-vragen' => 367, 'violenactie' => 417,
	);
}
function pg_routes() {
	static $r = null;
	if ( null !== $r ) { return $r; }
	$r = array();
	$namen = array( 'home','speltakken','bevers','welpenjongens','welpenmeiden','scouts','explorers','stam','bestuur','klusploeg','lid-worden','vrijwilliger','onze-groep','sociale-veiligheid','privacy','verhuur','in-de-buurt','contact','scoutfit','planning','evenementen','veelgestelde-vragen','violenactie' );
	$ids = pg_route_ids();
	foreach ( $namen as $n ) {
		$url = '';
		if ( isset( $ids[ $n ] ) && get_post_status( $ids[ $n ] ) ) { $url = get_permalink( $ids[ $n ] ); }
		if ( ! $url ) { $p = get_page_by_path( $n ); if ( $p ) { $url = get_permalink( $p ); } }
		if ( ! $url ) { $url = ( 'home' === $n ) ? home_url( '/' ) : home_url( '/' . $n . '/' ); }
		if ( 'home' === $n ) { $url = home_url( '/' ); }
		$r[ $n ] = $url;
	}
	return $r;
}

/* Links als href="#/bevers" omzetten naar het echte adres. */
function pg_links( $html ) {
	$html = pg_violen_menu( $html );
	$routes = pg_routes();
	/* Zoekformulieren sturen naar de zoekpagina van WordPress. */
	$html = str_replace( 'action="#/zoeken"', 'action="' . esc_url( home_url( '/' ) ) . '"', $html );
	return preg_replace_callback( '/href="#\/([a-z0-9-]*)((?:#[^"]*)?)"/', function ( $m ) use ( $routes ) {
		$n = '' === $m[1] ? 'home' : $m[1];
		$url = isset( $routes[ $n ] ) ? $routes[ $n ] : home_url( '/' . $n . '/' );
		return 'href="' . esc_url( $url ) . $m[2] . '" data-route="' . esc_attr( $n ) . '"';
	}, $html );
}
add_action( 'template_redirect', function () {
	if ( is_admin() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) ) { return; }
	ob_start( 'pg_links' );
}, 1 );

add_action( 'wp_enqueue_scripts', function () {
	$v   = wp_get_theme()->get( 'Version' );
	$uri = get_template_directory_uri();
	wp_enqueue_style( 'pg-fonts', 'https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&family=Figtree:ital,wght@0,400;0,600;0,700;1,400&display=swap', array(), null );
	wp_enqueue_style( 'paulusgroep', get_stylesheet_uri(), array( 'pg-fonts' ), $v );
	wp_enqueue_script( 'pg-kop', $uri . '/assets/js/pg-kop.js', array(), $v, false );
	wp_enqueue_script( 'pg-fotos', $uri . '/assets/js/pg-fotos.js', array(), $v, true );
	wp_add_inline_script( 'pg-fotos', 'var PG=' . wp_json_encode( array(
		'thema'  => $uri,
		'home'   => home_url( '/' ),
		'routes' => pg_routes(),
		'fotos'  => pg_fotos(),
	) ) . ';', 'before' );
	wp_enqueue_script( 'pg-site', $uri . '/assets/js/pg-site.js', array( 'pg-fotos' ), $v, true );
	wp_enqueue_script( 'pg-stof', $uri . '/assets/js/pg-stof.js', array( 'pg-site' ), $v, true );
	wp_enqueue_script( 'pg-figuren', $uri . '/assets/js/pg-figuren.js', array( 'pg-stof' ), $v, true );
} );

add_action( 'wp_head', function () {
	echo '<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
}, 1 );


/* ---------- Foto's: te kiezen in Weergave > Customizer > Foto's ---------- */
function pg_foto_vakken() {
	$v = array(
		'home'    => array( 'Homepage', 'De grote foto bovenaan de homepage.', array(
			'DSC_0194-klein.jpg' => array( 'Grote foto bovenaan', 210 ),
		) ),
		'terrein' => array( 'Terrein en verhuur', 'Deze foto\'s staan bij de terreinkaart op de homepage en op de pagina Clubhuis huren.', array(
			'DSCI0004-1024x768.jpg' => array( 'Clubhuis (kaart en verhuur)', 211 ),
			'DSCI0026-1024x768.jpg' => array( 'Lokaal met beschilderde muur (verhuur)', 212 ),
			'DSCI0030-1024x768.jpg' => array( 'Lokaal met banken (verhuur)', 213 ),
			'DSCI0010-1024x768.jpg' => array( 'Kampvuurkuil (kaart en verhuur)', 214 ),
			'DSCI0001-1024x768.jpg' => array( 'Ingang (verhuur)', 215 ),
			'DSCI0007-1024x768.jpg' => array( 'Speelveld en bos (kaart en verhuur)', 216 ),
		) ),
		'kleding' => array( 'Onze eigen kleding', 'De foto\'s bij het T-shirt en de trui op de pagina Scoutfit. Bij meer dan een foto kun je op de site met kleine fotootjes wisselen. Laat een vak leeg als je het niet nodig hebt.', array(
			'merch-trui-1'   => array( 'Trui, foto 1 (komt bovenaan)', 238 ),
			'merch-trui-2'   => array( 'Trui, foto 2', 239 ),
			'merch-trui-3'   => array( 'Trui, foto 3', 240 ),
			'merch-trui-4'   => array( 'Trui, foto 4', 241 ),
			'merch-trui-5'   => array( 'Trui, foto 5', 228 ),
			'merch-trui-6'   => array( 'Trui, foto 6', 0 ),
			'merch-tshirt-1' => array( 'T-shirt, foto 1 (komt bovenaan)', 0 ),
			'merch-tshirt-2' => array( 'T-shirt, foto 2', 0 ),
			'merch-tshirt-3' => array( 'T-shirt, foto 3', 0 ),
		) ),
	);
	$namen = array( 'bevers' => 'Bevers', 'welpenjongens' => 'Welpenjongens', 'welpenmeiden' => 'Welpenmeiden', 'scouts' => 'Scouts', 'explorers' => 'Explorers' );
	foreach ( $namen as $sp => $naam ) {
		$d = array();
		for ( $i = 1; $i <= 4; $i++ ) { $d[ 'dia-' . $sp . '-' . $i ] = array( 'Foto ' . $i, 0 ); }
		$v[ 'dia-' . $sp ] = array( 'Diashow ' . $naam, 'De wisselende foto\'s bij "Wat doen we?" op de pagina ' . $naam . '. Laat een vak leeg voor "Foto volgt".', $d );
	}
	$leiding = array(
		'bevers'        => array( 'Bas Bos', 'Rebbel Kwebbel', 'Professor Plof', 'Sterre Stroom' ),
		'welpenjongens' => array( 'Baloe', 'Hathi', 'Chil', 'Tabaqui', 'Chikai' ),
		'welpenmeiden'  => array( 'Shere Khan', 'Bagheera', 'Malchi', 'Raksha', 'Leela' ),
		'scouts'        => array( 'Jake', 'Wouter', 'Rosalie', 'Floortje', 'Thijs', 'Fleur' ),
		'explorers'     => array( 'Menno', 'Timo', 'Floortje', 'Justin' ),
	);
	foreach ( $leiding as $sp => $lijst ) {
		$d = array();
		foreach ( $lijst as $i => $wie ) { $d[ 'leiding-' . $sp . '-' . ( $i + 1 ) ] = array( $wie, 0 ); }
		$wat = 'explorers' === $sp ? 'begeleiding' : 'leiding';
		$v[ 'leiding-' . $sp ] = array( ucfirst( $wat ) . ' ' . $namen[ $sp ], 'De ronde foto\'s bij "Onze ' . $wat . '" op de pagina ' . $namen[ $sp ] . '. In de volgorde van de pagina.', $d );
	}
	return $v;
}
function pg_foto_id( $sleutel ) { return 'pg_foto_' . trim( preg_replace( '/[^a-z0-9]+/', '_', strtolower( $sleutel ) ), '_' ); }

add_action( 'customize_register', function ( $wpc ) {
	$wpc->add_panel( 'pg_fotos', array( 'title' => "Foto's", 'priority' => 30, 'description' => "Kies per plek op de site een foto uit de mediabibliotheek, of upload een nieuwe. Een leeg vak toont \"Foto volgt\" of de standaardfoto." ) );
	$p = 0;
	foreach ( pg_foto_vakken() as $groep => $g ) {
		$wpc->add_section( 'pg_fotos_' . $groep, array( 'title' => $g[0], 'description' => $g[1], 'panel' => 'pg_fotos', 'priority' => ++$p ) );
		foreach ( $g[2] as $sleutel => $vak ) {
			$id = pg_foto_id( $sleutel );
			$wpc->add_setting( $id, array( 'default' => $vak[1], 'sanitize_callback' => 'absint', 'transport' => 'refresh' ) );
			$wpc->add_control( new WP_Customize_Media_Control( $wpc, $id, array( 'label' => $vak[0], 'section' => 'pg_fotos_' . $groep, 'mime_type' => 'image' ) ) );
		}
	}
} );

/* Gekozen foto's als adressen voor het script */
function pg_fotos() {
	$uit = array();
	foreach ( pg_foto_vakken() as $groep => $g ) {
		foreach ( $g[2] as $sleutel => $vak ) {
			$id = absint( get_theme_mod( pg_foto_id( $sleutel ), $vak[1] ) );
			if ( $id ) {
				$url = wp_get_attachment_image_url( $id, 'home' === $groep ? 'full' : 'large' );
				if ( $url ) { $uit[ $sleutel ] = $url; }
			}
		}
	}
	return $uit;
}

/* Grote tekeningen (kaarten, blouse) staan in het thema: [pg_tekening naam="home-1"] */
add_shortcode( 'pg_tekening', function ( $atts ) {
	$a = shortcode_atts( array( 'naam' => '' ), $atts );
	$n = preg_replace( '/[^a-z0-9-]/', '', strtolower( $a['naam'] ) );
	$f = get_template_directory() . '/inhoud/svg/' . $n . '.html';
	return ( $n && file_exists( $f ) ) ? file_get_contents( $f ) : '';
} );

/* Staat er een blouse-plek in de inhoud, dan is de gedeelde blouse nodig. */
function pg_heeft_blouse() {
	if ( ! is_singular() ) { return false; }
	$p = get_post();
	return $p && false !== strpos( $p->post_content, 'data-blouse-plek' );
}

/* Korte tekst bij een zoekresultaat: zonder stijlen, scripts en tekeningen. */
function pg_zoek_uittreksel( $post = null ) {
	$t = get_post_field( 'post_content', $post );
	$t = preg_replace( '#<(style|script|svg|template)\b[^>]*>.*?</\1>#is', ' ', $t );
	$t = strip_shortcodes( $t );
	$t = wp_strip_all_tags( $t );
	return wp_trim_words( html_entity_decode( $t, ENT_QUOTES, 'UTF-8' ), 32, ' …' );
}

/* ---------- Violenactie: pagina, menuknop, homepage-blok en bestellingen ---------- */
/* Aan- en uitzetten: Weergave > Customizer > Violenactie */
function pg_violen_stand() {
	$s = get_theme_mod( 'pg_violen_stand', 'uit' );
	if ( current_user_can( 'edit_pages' ) && isset( $_GET['violen'] ) && in_array( $_GET['violen'], array( 'uit', 'bijna', 'open' ), true ) ) {
		$s = $_GET['violen']; /* alleen beheerders: voorbeeld bekijken */
	}
	return in_array( $s, array( 'uit', 'bijna', 'open' ), true ) ? $s : 'uit';
}
function pg_violen_zichtbaar() { return 'uit' !== pg_violen_stand(); }
function pg_violen_veld( $n ) { return trim( (string) get_theme_mod( 'pg_violen_' . $n, '' ) ); }
function pg_violen_jaar() { $m = (int) wp_date( 'n' ); $j = (int) wp_date( 'Y' ); return $m >= 4 ? $j + 1 : $j; }
function pg_violen_mail() { $m = pg_violen_veld( 'mail' ); return is_email( $m ) ? $m : get_option( 'admin_email' ); }
function pg_violen_toonmail() { $m = pg_violen_veld( 'mail' ); return is_email( $m ) ? $m : 'scoutingviolen@gmail.com'; }
function pg_violen_producten() {
	return array(
		'tray'    => array( 'Traytje met 18 potjes', 'Potmaat 9 cm, gemengde kleuren door elkaar', pg_violen_veld( 'prijs_tray' ), 449, 445 ),
		'paars'   => array( 'Hangzak, paars', 'Vol met violen, om aan de muur of het hek te hangen', pg_violen_veld( 'prijs_hangzak' ), 441, 441 ),
		'gemengd' => array( 'Hangzak, gemengde kleuren', 'Vol met violen, om aan de muur of het hek te hangen', pg_violen_veld( 'prijs_hangzak' ), 448, 446 ),
	);
}
function pg_violen_speltakken() { return array( 'Bevers', 'Welpenjongens', 'Welpenmeiden', 'Scouts', 'Explorers', 'Stam of leiding' ); }
function pg_violen_betaalwijzen() {
	$b = array();
	if ( pg_violen_veld( 'ideal' ) ) { $b['ideal'] = array( 'Direct betalen met iDEAL', 'Na het bestellen krijg je een knop om meteen te betalen', '' ); }
	if ( pg_violen_veld( 'rekening' ) ) { $b['vooraf'] = array( 'Vooraf overmaken', 'Na het bestellen zie je het rekeningnummer en je bestelnummer', '' ); }
	$b['pin']     = array( 'Contant of pinnen bij het afhalen', 'Je betaalt op het clubhuis', 'afhalen' );
	$b['contant'] = array( 'Contant bij het bezorgen', 'Graag met gepast geld', 'bezorgen' );
	return $b;
}
function pg_violen_bedrag( $p ) { $p = str_replace( array( '€', ' ', ',' ), array( '', '', '.' ), $p ); return is_numeric( $p ) ? (float) $p : null; }
function pg_violen_euro( $f ) { return '€ ' . number_format( (float) $f, 2, ',', '.' ); }
function pg_violen_foto( $i, $maat = 'large' ) {
	$id = absint( get_theme_mod( 'pg_violen_foto_' . $i, 412 + (int) $i ) );
	return $id ? wp_get_attachment_image_url( $id, $maat ) : '';
}

add_action( 'customize_register', function ( $wpc ) {
	$wpc->add_section( 'pg_violen', array(
		'title'       => 'Violenactie',
		'priority'    => 31,
		'description' => 'Hier zet je de violenactie aan of uit. Velden die je leeg laat, tonen op de site "volgt nog". Bestellingen vind je in het menu links onder Violenbestellingen.',
	) );
	$wpc->add_setting( 'pg_violen_stand', array( 'default' => 'uit', 'sanitize_callback' => function ( $v ) { return in_array( $v, array( 'uit', 'bijna', 'open' ), true ) ? $v : 'uit'; } ) );
	$wpc->add_control( 'pg_violen_stand', array(
		'label'   => 'Wat ziet een bezoeker?',
		'section' => 'pg_violen',
		'type'    => 'radio',
		'choices' => array(
			'uit'   => 'Verborgen: geen knop in het menu, geen blok op de homepage',
			'bijna' => 'Bijna: pagina en knop zijn te zien, met de melding dat bestellen bijna kan',
			'open'  => 'Open: mensen kunnen bestellen',
		),
	) );
	$velden = array(
		'start'         => array( 'Vanaf wanneer kun je bestellen?', 'Bijvoorbeeld: zaterdag 16 januari. Staat ook op de homepage als de actie op "bijna" staat.' ),
		'einde'         => array( 'Bestellen kan tot en met', 'Bijvoorbeeld: zondag 28 februari' ),
		'afhalen'       => array( 'Afhalen bij het clubhuis', 'Bijvoorbeeld: vrijdag 5 maart 13.00–19.00 uur en zaterdag 6 maart 9.00–16.00 uur' ),
		'bezorgen'      => array( 'Bezorgen in Maassluis', 'Bijvoorbeeld: zaterdag 6 maart tussen 9.00 en 15.00 uur' ),
		'prijs_tray'    => array( 'Prijs traytje (18 potjes)', 'Alleen het bedrag, bijvoorbeeld: 9,00' ),
		'prijs_hangzak' => array( 'Prijs hangzak', 'Alleen het bedrag, bijvoorbeeld: 10,00' ),
		'ideal'         => array( 'iDEAL-betaallink', 'De link waarmee mensen met iDEAL betalen, bijvoorbeeld van een betaalverzoek of Tikkie. Leeg = geen iDEAL.' ),
		'rekening'      => array( 'Rekeningnummer voor vooraf overmaken', 'Leeg laten als je dit niet op de site wilt' ),
		'mail'          => array( 'Bestellingen ook mailen naar', 'Bijvoorbeeld: scoutingviolen@gmail.com. Leeg = het beheerdersadres van de site' ),
		'sheet'         => array( 'Google Sheet: webadres van de koppeling', 'Plak hier het adres dat eindigt op /exec (stap 5 van het stappenplan). Leeg = geen Google Sheet.' ),
		'sheetcode'     => array( 'Google Sheet: geheime code', 'Staat in de Sheet op het tabblad Instellingen.' ),
	);
	foreach ( $velden as $n => $v ) {
		$wpc->add_setting( 'pg_violen_' . $n, array( 'default' => '', 'sanitize_callback' => in_array( $n, array( 'ideal', 'sheet' ), true ) ? 'esc_url_raw' : 'sanitize_text_field' ) );
		$wpc->add_control( 'pg_violen_' . $n, array( 'label' => $v[0], 'description' => $v[1], 'section' => 'pg_violen', 'type' => in_array( $n, array( 'ideal', 'sheet' ), true ) ? 'url' : 'text' ) );
	}
	for ( $i = 1; $i <= 4; $i++ ) {
		$id = 'pg_violen_foto_' . $i;
		$wpc->add_setting( $id, array( 'default' => 412 + $i, 'sanitize_callback' => 'absint' ) );
		$wpc->add_control( new WP_Customize_Media_Control( $wpc, $id, array( 'label' => 'Foto ' . $i . ( 1 === $i ? ' (ook op de homepage)' : '' ), 'section' => 'pg_violen', 'mime_type' => 'image' ) ) );
	}
} );

/* Bestellingen bewaren in wp-admin */
add_action( 'init', function () {
	register_post_type( 'pg_bestelling', array(
		'labels'          => array( 'name' => 'Violenbestellingen', 'singular_name' => 'Violenbestelling', 'menu_name' => 'Violenbestellingen', 'all_items' => 'Alle bestellingen', 'edit_item' => 'Bestelling bekijken', 'search_items' => 'Bestelling zoeken', 'not_found' => 'Nog geen bestellingen' ),
		'public'          => false,
		'show_ui'         => true,
		'menu_icon'       => 'dashicons-cart',
		'menu_position'   => 25,
		'supports'        => array( 'title' ),
		'capability_type' => 'post',
		'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
		'map_meta_cap'    => true,
	) );
} );
add_filter( 'display_post_states', function ( $st, $post ) { return 'pg_bestelling' === $post->post_type ? array() : $st; }, 10, 2 );
function pg_violen_kenmerk( $id ) { return 'Violen ' . (int) $id; }
function pg_violen_regels( $id ) {
	$m = get_post_meta( $id );
	$g = function ( $k ) use ( $m ) { return isset( $m[ $k ][0] ) ? $m[ $k ][0] : ''; };
	$r = array(); $stuks = 0;
	foreach ( pg_violen_producten() as $k => $p ) { $a = (int) $g( 'aantal_' . $k ); $stuks += $a; if ( $a ) { $r[] = $a . ' × ' . $p[0]; } }
	return array(
		'naam' => $g( 'naam' ), 'telefoon' => $g( 'telefoon' ), 'email' => $g( 'email' ), 'adres' => $g( 'adres' ),
		'wijze' => 'bezorgen' === $g( 'wijze' ) ? 'Bezorgen' : 'Afhalen', 'betalen' => $g( 'betalen' ),
		'lid' => trim( $g( 'lid' ) . ( $g( 'lid_speltak' ) ? ' (' . $g( 'lid_speltak' ) . ')' : '' ) ),
		'producten' => implode( ', ', $r ), 'stuks' => $stuks, 'totaal' => $g( 'totaal' ), 'opmerking' => $g( 'opmerking' ),
		'kenmerk' => pg_violen_kenmerk( $id ), 'betaald' => $g( 'betaald' ) ? 'Ja, betaald' : 'Nog niet',
	);
}
add_filter( 'manage_pg_bestelling_posts_columns', function () {
	return array( 'cb' => '<input type="checkbox">', 'pg_nr' => 'Kenmerk', 'title' => 'Naam', 'pg_wat' => 'Bestelling', 'pg_wijze' => 'Afhalen of bezorgen', 'pg_contact' => 'E-mail', 'pg_lid' => 'Verkocht door', 'pg_totaal' => 'Totaal', 'date' => 'Besteld op' );
} );
add_action( 'manage_pg_bestelling_posts_custom_column', function ( $kol, $id ) {
	$r = pg_violen_regels( $id );
	if ( 'pg_wat' === $kol ) { echo esc_html( $r['producten'] ); if ( $r['opmerking'] ) { echo '<br><em>' . esc_html( $r['opmerking'] ) . '</em>'; } }
	if ( 'pg_wijze' === $kol ) { echo esc_html( $r['wijze'] ); if ( 'Bezorgen' === $r['wijze'] ) { echo '<br>' . esc_html( $r['adres'] ); } echo '<br><small>' . esc_html( $r['betalen'] ) . '</small>'; }
	if ( 'pg_contact' === $kol ) { echo esc_html( $r['email'] ? $r['email'] : $r['telefoon'] ); }
	if ( 'pg_lid' === $kol ) { echo esc_html( $r['lid'] ); }
	if ( 'pg_totaal' === $kol ) { echo esc_html( $r['totaal'] ); }
	if ( 'pg_nr' === $kol ) { echo '<strong>' . esc_html( $r['kenmerk'] ) . '</strong>'; }
}, 10, 2 );
/* Zoeken op kenmerk: "424" of "Violen 424" */
add_action( 'pre_get_posts', function ( $q ) {
	if ( ! is_admin() || ! $q->is_main_query() || 'pg_bestelling' !== $q->get( 'post_type' ) ) { return; }
	if ( preg_match( '/^\s*(?:violen\s*)?(\d+)\s*$/i', (string) $q->get( 's' ), $m ) ) { $q->set( 's', '' ); $q->set( 'p', (int) $m[1] ); }
} );
add_action( 'add_meta_boxes_pg_bestelling', function () {
	add_meta_box( 'pg_bestelling_info', 'Bestelling', function ( $post ) {
		$r = pg_violen_regels( $post->ID );
		$namen = array( 'kenmerk' => 'Kenmerk', 'naam' => 'Naam', 'email' => 'E-mail', 'wijze' => 'Afhalen of bezorgen', 'adres' => 'Adres', 'betalen' => 'Betalen', 'producten' => 'Bestelling', 'totaal' => 'Totaal', 'lid' => 'Verkocht door', 'opmerking' => 'Opmerking' );
		echo '<table class="widefat striped">';
		foreach ( $namen as $k => $l ) { echo '<tr><th style="width:180px">' . esc_html( $l ) . '</th><td>' . esc_html( $r[ $k ] ) . '</td></tr>'; }
		echo '</table>';
	}, 'pg_bestelling', 'normal', 'high' );
} );
add_action( 'manage_posts_extra_tablenav', function ( $waar ) {
	if ( 'top' !== $waar || 'pg_bestelling' !== get_current_screen()->post_type ) { return; }
	echo '<div class="alignleft actions">';
	if ( pg_violen_veld( 'sheet' ) ) { echo '<a class="button button-primary" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=pg_violen_sheet' ), 'pg_violen_sheet' ) ) . '">Alles opnieuw naar de Google Sheet sturen</a>'; }
	echo ' <a class="button" href="' . esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=pg_violen_testmail' ), 'pg_violen_testmail' ) ) . '">Stuur testmails naar mij</a>';
	if ( isset( $_GET['pg_test'] ) ) { echo ' <strong style="line-height:30px">' . (int) $_GET['pg_test'] . ' testmails gestuurd naar ' . esc_html( wp_get_current_user()->user_email ) . '.</strong>'; }
	if ( isset( $_GET['pg_sheet'] ) ) { $d = explode( '-', sanitize_text_field( wp_unslash( $_GET['pg_sheet'] ) ) ); echo ' <strong style="line-height:30px">' . (int) $d[0] . ' bestellingen naar de Sheet gestuurd' . ( ! empty( $d[1] ) ? ', ' . (int) $d[1] . ' mislukt' : '' ) . '.</strong>'; }
	echo '</div>';
} );
add_action( 'admin_notices', function () {
	$sc = get_current_screen();
	if ( ! $sc || 'edit-pg_bestelling' !== $sc->id ) { return; }
	echo '<div class="notice notice-info"><p><strong>Werk met de Google Sheet.</strong> Betalingen afvinken, afhalen, bezorgen, losse verkoop en de beste verkopers houd je bij in de Sheet. Hier staan alleen de bestellingen die via de website binnenkwamen. Gooi je hier een bestelling weg, dan verdwijnt hij ook uit de Sheet.</p></div>';
} );

/* Bestelling naar de Google Sheet sturen */
function pg_violen_naar_sheet( $id ) {
	$url = pg_violen_veld( 'sheet' );
	if ( ! $url || 'pg_bestelling' !== get_post_type( $id ) ) { return false; }
	$m = function ( $k ) use ( $id ) { return (string) get_post_meta( $id, $k, true ); };
	$korte = array( 'vooraf' => 'Vooraf overmaken', 'pin' => 'Bij afhalen (contant of pin)', 'contant' => 'Contant bij bezorgen', 'ideal' => 'iDEAL' );
	$straat = $m( 'straat' ); $huisnr = $m( 'huisnr' );
	if ( 'bezorgen' === $m( 'wijze' ) && ! $straat && $m( 'adres' ) && preg_match( '/^(.*?)\s+(\d+\S*)$/', $m( 'adres' ), $d ) ) { $straat = $d[1]; $huisnr = $d[2]; }
	$data = array(
		'code' => pg_violen_veld( 'sheetcode' ), 'nr' => (int) $id, 'datum' => get_the_date( 'Y-m-d H:i', $id ), 'bron' => 'Website',
		'naam' => $m( 'naam' ), 'email' => $m( 'email' ), 'wijze' => 'bezorgen' === $m( 'wijze' ) ? 'Bezorgen' : 'Afhalen', 'straat' => $straat, 'huisnr' => $huisnr,
		'tray' => (int) $m( 'aantal_tray' ), 'paars' => (int) $m( 'aantal_paars' ), 'gemengd' => (int) $m( 'aantal_gemengd' ),
		'betalen' => isset( $korte[ $m( 'betaalcode' ) ] ) ? $korte[ $m( 'betaalcode' ) ] : $m( 'betalen' ),
		'lid' => $m( 'lid' ), 'speltak' => $m( 'lid_speltak' ), 'opmerking' => $m( 'opmerking' ),
		'prijs_tray' => pg_violen_bedrag( pg_violen_veld( 'prijs_tray' ) ), 'prijs_hangzak' => pg_violen_bedrag( pg_violen_veld( 'prijs_hangzak' ) ),
	);
	$r = wp_remote_post( $url, array( 'body' => wp_json_encode( $data ), 'headers' => array( 'Content-Type' => 'application/json' ), 'timeout' => 15, 'redirection' => 0 ) );
	$ok = ! is_wp_error( $r ) && in_array( (int) wp_remote_retrieve_response_code( $r ), array( 200, 302 ), true );
	update_post_meta( $id, 'in_sheet', $ok ? wp_date( 'Y-m-d H:i' ) : '' );
	return $ok;
}
/* Prijzen in de Customizer aangepast: ook in de Sheet */
add_action( 'customize_save_after', function () {
	$url = pg_violen_veld( 'sheet' );
	if ( ! $url ) { return; }
	wp_remote_post( $url, array( 'body' => wp_json_encode( array( 'code' => pg_violen_veld( 'sheetcode' ), 'actie' => 'prijzen', 'prijs_tray' => pg_violen_bedrag( pg_violen_veld( 'prijs_tray' ) ), 'prijs_hangzak' => pg_violen_bedrag( pg_violen_veld( 'prijs_hangzak' ) ) ) ), 'headers' => array( 'Content-Type' => 'application/json' ), 'timeout' => 15, 'redirection' => 0 ) );
} );
/* Weggegooid op de site: ook uit de Sheet. Teruggezet uit de prullenbak: weer erin. */
function pg_violen_weg_uit_sheet( $id ) {
	$url = pg_violen_veld( 'sheet' );
	if ( ! $url || 'pg_bestelling' !== get_post_type( $id ) || ! empty( $GLOBALS['pg_violen_test'] ) ) { return; }
	wp_remote_post( $url, array( 'body' => wp_json_encode( array( 'code' => pg_violen_veld( 'sheetcode' ), 'actie' => 'weg', 'nr' => (int) $id ) ), 'headers' => array( 'Content-Type' => 'application/json' ), 'timeout' => 15, 'redirection' => 0 ) );
}
add_action( 'wp_trash_post', 'pg_violen_weg_uit_sheet' );
add_action( 'before_delete_post', function ( $id ) { if ( 'trash' !== get_post_status( $id ) ) { pg_violen_weg_uit_sheet( $id ); } } );
add_action( 'untrashed_post', function ( $id ) { if ( 'pg_bestelling' === get_post_type( $id ) ) { pg_violen_naar_sheet( $id ); } } );
add_filter( 'wp_untrash_post_status', function ( $st, $id, $oud ) { return 'pg_bestelling' === get_post_type( $id ) ? 'private' : $st; }, 10, 3 );
add_action( 'admin_post_pg_violen_sheet', function () {
	if ( ! current_user_can( 'edit_posts' ) || ! check_admin_referer( 'pg_violen_sheet' ) ) { wp_die( 'Geen toegang' ); }
	$ok = 0; $mis = 0;
	foreach ( get_posts( array( 'post_type' => 'pg_bestelling', 'numberposts' => -1, 'post_status' => 'private', 'orderby' => 'date', 'order' => 'ASC', 'fields' => 'ids' ) ) as $id ) { pg_violen_naar_sheet( $id ) ? $ok++ : $mis++; }
	wp_safe_redirect( add_query_arg( array( 'post_type' => 'pg_bestelling', 'pg_sheet' => $ok . '-' . $mis ), admin_url( 'edit.php' ) ) ); exit;
} );

/* Testmails: alleen de mail aan de klant, niet in de Sheet en niet in de lijst */
add_action( 'admin_post_pg_violen_testmail', function () {
	if ( ! current_user_can( 'edit_posts' ) || ! check_admin_referer( 'pg_violen_testmail' ) ) { wp_die( 'Geen toegang' ); }
	$GLOBALS['pg_violen_test'] = true; $aan = wp_get_current_user()->user_email; $n = 0;
	$p = pg_violen_producten(); $b = function ( $k ) use ( $p ) { $x = pg_violen_bedrag( $p[ $k ][2] ); return null === $x ? 0 : $x; };
	$soorten = array(
		array( 'afhalen', 'vooraf', array( 'tray' => 1, 'paars' => 1 ) ),
		array( 'bezorgen', 'vooraf', array( 'tray' => 2, 'gemengd' => 1 ) ),
		array( 'afhalen', 'pin', array( 'tray' => 1 ) ),
		array( 'bezorgen', 'contant', array( 'paars' => 2 ) ),
	);
	$bw = pg_violen_betaalwijzen();
	foreach ( $soorten as $s ) {
		$id = wp_insert_post( array( 'post_type' => 'pg_bestelling', 'post_status' => 'draft', 'post_title' => 'Testmail' ) );
		if ( ! $id || is_wp_error( $id ) ) { continue; }
		$tot = 0; foreach ( $s[2] as $k => $a ) { $tot += $a * $b( $k ); update_post_meta( $id, 'aantal_' . $k, $a ); }
		$meta = array( 'naam' => 'Test', 'email' => $aan, 'wijze' => $s[0], 'straat' => 'bezorgen' === $s[0] ? 'Voorbeeldstraat' : '', 'huisnr' => 'bezorgen' === $s[0] ? '1' : '', 'adres' => 'bezorgen' === $s[0] ? 'Voorbeeldstraat 1' : '', 'betaalcode' => $s[1], 'betalen' => isset( $bw[ $s[1] ] ) ? $bw[ $s[1] ][0] : $s[1], 'totaal' => pg_violen_euro( $tot ), 'lid' => '', 'opmerking' => '' );
		foreach ( $meta as $k => $w ) { update_post_meta( $id, $k, $w ); }
		$km = pg_violen_klantmail( $id );
		if ( wp_mail( $aan, '[TEST ' . $s[0] . ' + ' . $s[1] . '] ' . $km['onderwerp'], $km['html'], array( 'Content-Type: text/html; charset=UTF-8', 'Reply-To: ' . pg_violen_toonmail() ) ) ) { $n++; }
		wp_delete_post( $id, true );
	}
	wp_safe_redirect( add_query_arg( array( 'post_type' => 'pg_bestelling', 'pg_test' => $n ), admin_url( 'edit.php' ) ) ); exit;
} );

/* Een bestelling ontvangen */
add_action( 'template_redirect', function () {
	if ( 'POST' !== $_SERVER['REQUEST_METHOD'] || empty( $_POST['pg_violen_bestel'] ) ) { return; }
	$terug = remove_query_arg( array( 'besteld', 'fout' ), ( is_ssl() ? 'https://' : 'http://' ) . $_SERVER['HTTP_HOST'] . wp_unslash( $_SERVER['REQUEST_URI'] ) );
	if ( 'open' !== pg_violen_stand() ) { wp_safe_redirect( $terug ); exit; }
	if ( ! empty( $_POST['website'] ) || ( time() - (int) ( $_POST['pg_t'] ?? 0 ) ) < 4 ) { wp_safe_redirect( add_query_arg( 'besteld', '1', $terug ) . '#bestellen' ); exit; }
	$v = function ( $k ) { return isset( $_POST[ $k ] ) ? sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) : ''; };
	$aantal = array(); $totaal = 0; $prijsbekend = true; $iets = 0;
	foreach ( pg_violen_producten() as $k => $p ) {
		$a = max( 0, min( 99, (int) $v( 'aantal_' . $k ) ) ); $aantal[ $k ] = $a; $iets += $a;
		$b = pg_violen_bedrag( $p[2] ); if ( null === $b ) { $prijsbekend = false; } else { $totaal += $a * $b; }
	}
	$wijze = 'bezorgen' === $v( 'wijze' ) ? 'bezorgen' : 'afhalen';
	$naam = $v( 'naam' ); $tel = ''; $mail = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ); $adres = trim( $v( 'straat' ) . ' ' . $v( 'huisnr' ) );
	if ( ! $naam || ! $iets || ! is_email( $mail ) || ( 'bezorgen' === $wijze && ( ! $v( 'straat' ) || ! $v( 'huisnr' ) ) ) ) { wp_safe_redirect( add_query_arg( 'fout', '1', $terug ) . '#bestellen' ); exit; }
	$bw = pg_violen_betaalwijzen(); $bt = $v( 'betalen' );
	if ( ! isset( $bw[ $bt ] ) || ( $bw[ $bt ][2] && $bw[ $bt ][2] !== $wijze ) ) { $bt = 'bezorgen' === $wijze ? 'contant' : 'pin'; }
	$sp = $v( 'lid_speltak' ); if ( ! in_array( $sp, pg_violen_speltakken(), true ) ) { $sp = ''; }
	$id = wp_insert_post( array( 'post_type' => 'pg_bestelling', 'post_status' => 'private', 'post_title' => $naam ) );
	if ( ! $id || is_wp_error( $id ) ) { wp_safe_redirect( add_query_arg( 'fout', '2', $terug ) . '#bestellen' ); exit; }
	$tot = $prijsbekend ? pg_violen_euro( $totaal ) : 'Prijs volgt';
	$meta = array( 'naam' => $naam, 'email' => $mail, 'adres' => $adres, 'straat' => 'bezorgen' === $wijze ? $v( 'straat' ) : '', 'huisnr' => 'bezorgen' === $wijze ? $v( 'huisnr' ) : '', 'wijze' => $wijze, 'betalen' => $bw[ $bt ][0], 'betaalcode' => $bt, 'totaal' => $tot, 'lid' => $v( 'lid' ), 'lid_speltak' => $sp, 'opmerking' => sanitize_textarea_field( wp_unslash( $_POST['opmerking'] ?? '' ) ) );
	foreach ( $aantal as $k => $a ) { $meta[ 'aantal_' . $k ] = $a; }
	foreach ( $meta as $k => $w ) { update_post_meta( $id, $k, $w ); }
	$r = pg_violen_regels( $id );
	$tekst = "Nieuwe violenbestelling ({$r['kenmerk']})\n\nNaam: {$r['naam']}\nE-mail: {$r['email']}\n{$r['wijze']}" . ( 'bezorgen' === $wijze ? ": {$r['adres']}" : '' ) . "\nBetalen: {$r['betalen']}\n\nBestelling: {$r['producten']}\nTotaal: {$r['totaal']}\n" . ( $r['lid'] ? "Verkocht door: {$r['lid']}\n" : '' ) . ( $r['opmerking'] ? "\nOpmerking: {$r['opmerking']}\n" : '' );
	pg_violen_naar_sheet( $id );
	wp_mail( pg_violen_mail(), 'Violenbestelling van ' . $naam, $tekst . "\nAlle bestellingen: " . admin_url( 'edit.php?post_type=pg_bestelling' ) );
	if ( $mail ) {
		$km = pg_violen_klantmail( $id );
		wp_mail( $mail, $km['onderwerp'], $km['html'], array( 'Content-Type: text/html; charset=UTF-8', 'Reply-To: ' . pg_violen_toonmail() ) );
	}
	wp_safe_redirect( add_query_arg( 'besteld', $id, $terug ) . '#bestellen' ); exit;
}, 0 );

/* Mail aan de klant na een violenbestelling (opgemaakt) */
function pg_violen_klantmail( $id ) {
	$m = function ( $k ) use ( $id ) { return (string) get_post_meta( $id, $k, true ); };
	$e = function ( $t ) { return esc_html( $t ); };
	$r = pg_violen_regels( $id );
	$bezorgen = 'bezorgen' === $m( 'wijze' );
	$code = $m( 'betaalcode' );
	$naam = $r['naam'];
	$kenmerk = $r['kenmerk'];
	$totaal = 'Prijs volgt' === $r['totaal'] ? '' : $r['totaal'];
	$einde = pg_violen_veld( 'einde' );
	$afhalen = pg_violen_veld( 'afhalen' );
	$wanneer = $bezorgen ? pg_violen_veld( 'bezorgen' ) : $afhalen;
	$rek = pg_violen_veld( 'rekening' );
	$mail = pg_violen_toonmail();
	$groen = '#123f33'; $viool = '#4f2a86'; $violl = '#efe8f8'; $mist = '#eef4ee'; $inkt = '#1c2622'; $grijs = '#53635d';
	$f = "font-family:Arial,Helvetica,sans-serif;";
	$h2 = "margin:0 0 12px;{$f}font-size:19px;line-height:1.3;color:$groen;";
	$p = "margin:0 0 10px;{$f}font-size:16px;line-height:1.5;color:$inkt;";
	$klein = "margin:0;{$f}font-size:14px;line-height:1.5;color:$grijs;";
	$vak = function ( $inhoud, $rand = '#d9e4dc', $achter = '#ffffff' ) {
		return '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-collapse:separate;margin:0 0 18px;"><tr><td style="padding:20px 22px;background:' . $achter . ';border:2px solid ' . $rand . ';border-radius:12px;">' . $inhoud . '</td></tr></table>';
	};
	$rij = function ( $l, $w, $vet = false ) use ( $f, $inkt, $grijs ) {
		return '<tr><td style="padding:6px 0;' . $f . 'font-size:15px;color:' . $grijs . ';vertical-align:top;width:42%;">' . $l . '</td><td style="padding:6px 0;' . $f . 'font-size:16px;color:' . $inkt . ';vertical-align:top;' . ( $vet ? 'font-weight:bold;' : '' ) . '">' . $w . '</td></tr>';
	};

	/* Bestelling */
	$regels = '';
	foreach ( pg_violen_producten() as $k => $pr ) {
		$a = (int) $m( 'aantal_' . $k ); if ( ! $a ) { continue; }
		$b = pg_violen_bedrag( $pr[2] );
		$regels .= '<tr><td style="padding:8px 0;border-bottom:1px solid #e3ebe5;' . $f . 'font-size:16px;color:' . $inkt . ';">' . $a . ' × ' . $e( $pr[0] ) . '</td><td align="right" style="padding:8px 0;border-bottom:1px solid #e3ebe5;' . $f . 'font-size:16px;color:' . $inkt . ';white-space:nowrap;">' . ( null === $b ? '' : $e( pg_violen_euro( $a * $b ) ) ) . '</td></tr>';
	}
	$regels .= '<tr><td style="padding:10px 0 0;' . $f . 'font-size:16px;font-weight:bold;color:' . $inkt . ';">Totaal</td><td align="right" style="padding:10px 0 0;' . $f . 'font-size:18px;font-weight:bold;color:' . $inkt . ';white-space:nowrap;">' . $e( $totaal ? $totaal : 'volgt nog' ) . '</td></tr>';
	$best = '<h2 style="' . $h2 . '">Je bestelling</h2><p style="' . $klein . 'margin-bottom:10px;">Bestelnummer: <strong style="color:' . $inkt . ';">' . $e( $kenmerk ) . '</strong></p>'
		. '<table role="presentation" width="100%" cellpadding="0" cellspacing="0">' . $regels . '</table>'
		. ( $r['lid'] ? '<p style="' . $klein . 'margin-top:12px;">Verkocht door: ' . $e( $r['lid'] ) . '</p>' : '' )
		. ( $r['opmerking'] ? '<p style="' . $klein . 'margin-top:6px;">Je opmerking: ' . $e( $r['opmerking'] ) . '</p>' : '' );

	/* Betalen */
	$later = $bezorgen ? 'contant bij het bezorgen (graag met gepast geld)' : 'met pin of contant bij het afhalen';
	if ( 'vooraf' === $code && $rek ) {
		$betaal = '<h2 style="' . $h2 . 'color:' . $viool . ';">Zo betaal je</h2>'
			. '<p style="' . $p . '">Maak het bedrag over' . ( $einde ? ' vóór of op <strong>' . $e( $einde ) . '</strong>' : '' ) . ':</p>'
			. '<table role="presentation" width="100%" cellpadding="0" cellspacing="0">'
			. $rij( 'Bedrag', $e( $totaal ? $totaal : 'volgt nog' ), true )
			. $rij( 'Rekeningnummer', $e( $rek ), true )
			. $rij( 'Ten name van', 'Scouting Paulusgroep' )
			. '</table>'
			. '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:14px 0 12px;"><tr><td style="padding:14px 16px;background:#ffffff;border:2px dashed ' . $viool . ';border-radius:10px;">'
			. '<p style="margin:0 0 4px;' . $f . 'font-size:14px;color:' . $grijs . ';">Zet dit in de omschrijving:</p>'
			. '<p style="margin:0;' . $f . 'font-size:24px;font-weight:bold;letter-spacing:.5px;color:' . $viool . ';">' . $e( $kenmerk ) . '</p></td></tr></table>'
			. '<p style="' . $p . '">Zo weten wij dat jij betaald hebt.</p>'
			. '<p style="' . $klein . '">Lukt het niet om op tijd over te maken? Dan kun je ook ' . ( $bezorgen ? 'contant betalen bij het bezorgen (graag met gepast geld)' : 'met pin of contant betalen bij het afhalen' ) . '.</p>';
		$betaal = $vak( $betaal, $viool, $violl );
	} elseif ( 'ideal' === $code && pg_violen_veld( 'ideal' ) ) {
		$betaal = $vak( '<h2 style="' . $h2 . 'color:' . $viool . ';">Zo betaal je</h2><p style="' . $p . '"><a href="' . esc_url( pg_violen_veld( 'ideal' ) ) . '" style="display:inline-block;padding:12px 20px;background:' . $viool . ';color:#ffffff;border-radius:8px;text-decoration:none;font-weight:bold;">Betaal met iDEAL</a></p><p style="' . $p . 'margin:0;">Zet <strong>' . $e( $kenmerk ) . '</strong> in de omschrijving.</p>', $viool, $violl );
	} else {
		$betaal = $vak( '<h2 style="' . $h2 . 'color:' . $viool . ';">Betalen</h2><p style="' . $p . 'margin:0;">Je betaalt ' . $later . '.</p>', $viool, $violl );
	}

	/* Afhalen of bezorgen */
	if ( $bezorgen ) {
		$adres = trim( $m( 'straat' ) . ' ' . $m( 'huisnr' ) ); if ( ! $adres ) { $adres = $r['adres']; }
		$ah = '<h2 style="' . $h2 . '">Bezorgen</h2><table role="presentation" width="100%" cellpadding="0" cellspacing="0">'
			. $rij( 'Adres', $e( $adres ) . ', Maassluis' )
			. $rij( 'Wanneer', $e( $wanneer ? $wanneer : 'volgt nog' ) )
			. '</table>';
		if ( 'vooraf' === $code ) {
			$ah .= '<p style="' . $p . 'margin-top:12px;"><strong>Heb je vooraf betaald en ben je niet thuis?</strong> Dan zetten we de violen bij je voor de deur.</p>';
		}
		$ah .= '<p style="' . $p . ( 'vooraf' === $code ? '' : 'margin-top:12px;' ) . '"><strong>Nog niet betaald en doet niemand open?</strong> Dan doen we een briefje in de bus en proberen we het later nog een keer. Lukt dat ook niet? Dan kun je de violen zelf ophalen bij het clubhuis' . ( $afhalen ? ' (' . $e( $afhalen ) . ')' : '' ) . '.</p>';
	} else {
		$ah = '<h2 style="' . $h2 . '">Afhalen</h2><table role="presentation" width="100%" cellpadding="0" cellspacing="0">'
			. $rij( 'Waar', 'Clubhuis de Aalkeet<br>Vlaardingsedijk 9, Maassluis' )
			. $rij( 'Wanneer', $e( $wanneer ? $wanneer : 'volgt nog' ) )
			. '</table><p style="' . $klein . 'margin-top:12px;">Noem bij het afhalen je naam of je bestelnummer (' . $e( $kenmerk ) . ').</p>';
	}
	$ah = $vak( $ah, '#d9e4dc', $mist );

	$logo = wp_get_attachment_url( 433 ); /* groepslogo als PNG */
	$html = '<!DOCTYPE html><html lang="nl"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Je violenbestelling</title></head>'
		. '<body style="margin:0;padding:0;background:' . $mist . ';">'
		. '<div style="display:none;max-height:0;overflow:hidden;">Bedankt voor je bestelling! Je bestelnummer is ' . $e( $kenmerk ) . '.</div>'
		. '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:' . $mist . ';"><tr><td align="center" style="padding:24px 12px;">'
		. '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:600px;background:#ffffff;border-radius:14px;overflow:hidden;">'
		. '<tr><td style="background:' . $groen . ';padding:16px 26px;">'
		. '<table role="presentation" width="100%" cellpadding="0" cellspacing="0"><tr>'
		. ( $logo ? '<td style="vertical-align:middle;"><img src="' . esc_url( $logo ) . '" width="140" height="81" alt="Scouting Paulusgroep Maassluis" style="display:block;border:0;"></td>' : '<td style="vertical-align:middle;' . $f . 'font-size:16px;font-weight:bold;color:#ffffff;">Scouting Paulusgroep Maassluis</td>' )
		. '<td align="right" style="vertical-align:middle;' . $f . 'font-size:15px;font-weight:bold;color:#cfe0d6;">Violenactie</td></tr></table></td></tr>'
		. '<tr><td style="padding:28px 26px 8px;">'
		. '<h1 style="margin:0 0 10px;' . $f . 'font-size:26px;line-height:1.25;color:' . $groen . ';">Bedankt voor je bestelling, ' . $e( $naam ) . '!</h1>'
		. '<p style="' . $p . 'margin-bottom:22px;">We hebben je bestelling goed ontvangen. Hieronder staat alles op een rij.</p>'
		. $vak( $best ) . $betaal . $ah
		. '<p style="' . $p . '">Klopt er iets niet? Beantwoord deze mail of mail ons op <a href="mailto:' . esc_attr( $mail ) . '" style="color:#13604d;">' . $e( $mail ) . '</a>.</p>'
		. '<p style="' . $p . 'margin-bottom:24px;">Bedankt dat je de scouting steunt!<br>Groeten,<br><strong>Scouting Paulusgroep Maassluis</strong></p>'
		. '</td></tr>'
		. '<tr><td style="background:' . $mist . ';padding:14px 26px;' . $f . 'font-size:13px;color:' . $grijs . ';text-align:center;"><a href="https://paulusscout.nl/violenactie/" style="color:#53635d;">paulusscout.nl/violenactie</a></td></tr>'
		. '</table></td></tr></table></body></html>';
	return array( 'onderwerp' => 'Je violenbestelling ' . $kenmerk, 'html' => $html );
}

/* Buiten de actie: niet in Google */
add_action( 'wp_head', function () {
	if ( is_page( 'violenactie' ) && ! pg_violen_zichtbaar() ) { echo '<meta name="robots" content="noindex">' . "\n"; }
} );

/* De pagina zelf: [pg_violen] */
add_shortcode( 'pg_violen', function () {
	$stand = pg_violen_stand(); $j = pg_violen_jaar(); $beheer = current_user_can( 'edit_pages' );
	$vul = function ( $n, $leeg = 'volgt nog' ) { $w = pg_violen_veld( $n ); return $w ? esc_html( $w ) : '<span class="volgt">' . $leeg . '</span>'; };
	$mail = esc_html( pg_violen_toonmail() );
	$prod = pg_violen_producten();
	ob_start();
	if ( $beheer ) {
		$namen = array( 'uit' => 'verborgen', 'bijna' => 'bijna', 'open' => 'open' );
		$nu = get_theme_mod( 'pg_violen_stand', 'uit' );
		echo '<div class="violen-beheer"><div class="wrap"><strong>Alleen jij ziet deze balk.</strong> Voor bezoekers staat de actie nu op <b>' . esc_html( isset( $namen[ $nu ] ) ? $namen[ $nu ] : 'verborgen' ) . '</b>. Bekijk als: ';
		foreach ( $namen as $k => $l ) { echo '<a href="' . esc_url( add_query_arg( 'violen', $k, remove_query_arg( array( 'besteld', 'fout' ) ) ) ) . '"' . ( $k === $stand ? ' aria-current="true"' : '' ) . '>' . esc_html( $l ) . '</a> '; }
		echo '· <a href="' . esc_url( admin_url( 'customize.php?autofocus[section]=pg_violen' ) ) . '">Aanzetten of gegevens invullen</a> · <a href="' . esc_url( admin_url( 'edit.php?post_type=pg_bestelling' ) ) . '">Bestellingen</a></div></div>';
	}
	?>
<section class="paginakop violen-kop" style="--k:var(--viool);--op:#fff">
  <svg class="motief" aria-hidden="true"><use href="#m-viool"/></svg>
  <div class="wrap">
    <div>
      <p class="kruimel"><a href="#/">Home</a></p>
      <h1>Violenactie <?php echo (int) $j; ?></h1>
      <p class="onder">Kleurrijke violen voor je tuin of balkon, en je steunt er de scouting mee</p>
      <dl class="feiten">
<?php if ( 'bijna' === $stand ) : ?>
        <div><dt>Bestellen kan vanaf</dt><dd><?php echo $vul( 'start', 'half januari' ); ?></dd></div>
<?php else : ?>
        <div><dt>Bestellen tot en met</dt><dd><?php echo $vul( 'einde' ); ?></dd></div>
<?php endif; ?>
        <div><dt>Bezorgen in Maassluis</dt><dd><?php echo $vul( 'bezorgen' ); ?></dd></div>
        <div><dt>Vragen?</dt><dd><a href="mailto:<?php echo $mail; ?>"><?php echo $mail; ?></a></dd></div>
      </dl>
    </div>
  </div>
</section>
<div class="das" aria-hidden="true"><i class="tartan"></i></div>
<?php if ( 'open' === $stand ) : ?>
<button type="button" class="vb-zijknop" data-vb-open aria-controls="bestellen"><svg aria-hidden="true"><use href="#i-viool"/></svg><span>Violen bestellen</span></button>
<div class="vb-laag" id="bestellen" role="dialog" aria-modal="true" aria-labelledby="vb-titel" hidden>
  <div class="vb-paneel">
    <button type="button" class="vb-sluit" data-vb-dicht aria-label="Bestelformulier sluiten">&times;</button>
<?php if ( ! empty( $_GET['besteld'] ) ) :
	$bid = absint( $_GET['besteld'] ); $bp = $bid > 1 ? get_post( $bid ) : null; $ok = $bp && 'pg_bestelling' === $bp->post_type && ( time() - get_post_time( 'U', true, $bp ) ) < 3600;
	$r = $ok ? pg_violen_regels( $bid ) : null; $code = $ok ? get_post_meta( $bid, 'betaalcode', true ) : ''; $ideal = 'ideal' === $code ? pg_violen_veld( 'ideal' ) : ''; ?>
    <div class="vb-bedankt" role="status">
      <svg aria-hidden="true"><use href="#m-viool"/></svg>
      <h2 id="vb-titel">Bedankt voor je bestelling!</h2>
<?php if ( $r ) : ?>
      <p class="vb-samen"><small>Bestelnummer <?php echo esc_html( $r['kenmerk'] ); ?></small><br><strong><?php echo esc_html( $r['producten'] ); ?></strong><br><?php echo esc_html( $r['wijze'] . ( 'Bezorgen' === $r['wijze'] ? ' bij ' . $r['adres'] : ' bij het clubhuis' ) ); ?> · Totaal: <?php echo esc_html( $r['totaal'] ); ?></p>
<?php endif; ?>
<?php if ( $ideal ) : ?>
      <p><a class="knop knop-viool vb-ideal" href="<?php echo esc_url( $ideal ); ?>" target="_blank" rel="noopener">Nu betalen met iDEAL<?php echo $r && 'Prijs volgt' !== $r['totaal'] ? ' (' . esc_html( $r['totaal'] ) . ')' : ''; ?></a></p>
      <p><small>Zet <strong><?php echo esc_html( $r['kenmerk'] ); ?></strong> in de omschrijving van de betaling, dan weten wij van wie hij is.</small></p>
<?php endif; ?>
<?php if ( 'vooraf' === $code && $r ) : ?>
      <div class="vb-overmaken">
        <h3>Nu nog betalen</h3>
        <dl>
          <div><dt>Bedrag</dt><dd><?php echo esc_html( 'Prijs volgt' === $r['totaal'] ? 'volgt nog' : $r['totaal'] ); ?></dd></div>
          <div><dt>Rekeningnummer</dt><dd><?php echo esc_html( pg_violen_veld( 'rekening' ) ); ?></dd></div>
          <div><dt>Ten name van</dt><dd>Scouting Paulusgroep</dd></div>
          <div class="vb-kenmerk"><dt>Omschrijving</dt><dd><?php echo esc_html( $r['kenmerk'] ); ?></dd></div>
        </dl>
        <p><small>Zet echt <strong><?php echo esc_html( $r['kenmerk'] ); ?></strong> in de omschrijving. Zo weten wij dat jij betaald hebt.</small></p>
      </div>
<?php endif; ?>
      <p>Je krijgt ook een mail met wat je hebt besteld. Zie je hem niet? Kijk dan even bij je ongewenste mail.</p>
      <p><a href="<?php echo esc_url( remove_query_arg( 'besteld' ) ); ?>#bestellen">Nog een bestelling doen</a></p>
    </div>
<?php else : ?>
    <div class="vb-kop">
      <h2 id="vb-titel">Bestel je violen</h2>
      <p>Kies wat je wilt, vul je gegevens in en klaar. <?php $bwz = pg_violen_betaalwijzen(); echo isset( $bwz['ideal'] ) ? 'Je kunt direct met iDEAL betalen, of bij het afhalen of bezorgen.' : ( isset( $bwz['vooraf'] ) ? 'Je kunt vooraf overmaken, of betalen bij het afhalen of bezorgen.' : 'Je betaalt pas bij het afhalen of bezorgen.' ); ?></p>
    </div>
<?php if ( ! empty( $_GET['fout'] ) ) : ?>
    <p class="violen-fout" role="alert">Er ging iets mis. Vul je naam en e-mailadres in, en bij bezorgen je straatnaam en huisnummer. Kies ook minstens één product.</p>
<?php endif; ?>
    <form class="vb-form" id="vb-form" method="post" action="<?php echo esc_url( remove_query_arg( array( 'besteld', 'fout' ) ) ); ?>#bestellen">
      <input type="hidden" name="pg_violen_bestel" value="1"><input type="hidden" name="pg_t" value="<?php echo time(); ?>">
      <p class="vf-weg" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
      <div class="vb-stappen">
        <fieldset class="vb-stap"><legend><span class="vb-nr">1</span>Kies je violen <b class="vb-ster" aria-hidden="true">*</b></legend>
          <div class="vb-producten">
<?php foreach ( $prod as $k => $p ) : $b = pg_violen_bedrag( $p[2] ); $img = wp_get_attachment_image_url( $p[3], 'medium' ); ?>
            <div class="vb-product" data-naam="<?php echo esc_attr( $p[0] ); ?>">
              <?php if ( $img ) : $groot = wp_get_attachment_image_url( ! empty( $p[4] ) ? $p[4] : $p[3], 'large' ); ?><button type="button" class="vb-vergroot" data-groot="<?php echo esc_url( $groot ); ?>" aria-label="Foto van <?php echo esc_attr( $p[0] ); ?> groter bekijken"><img src="<?php echo esc_url( $img ); ?>" alt="" loading="lazy"></button><?php else : ?><span class="vb-geenfoto" aria-hidden="true"><svg><use href="#m-viool"/></svg>Foto volgt</span><?php endif; ?>
              <div class="vb-info"><strong><?php echo esc_html( $p[0] ); ?></strong><span><?php echo esc_html( $p[1] ); ?></span><b class="vb-prijs"><?php echo null === $b ? 'Prijs volgt' : esc_html( pg_violen_euro( $b ) ); ?></b></div>
              <div class="vb-teller" role="group" aria-label="Aantal <?php echo esc_attr( $p[0] ); ?>">
                <button type="button" class="vb-min" aria-label="Eén minder">−</button>
                <input type="number" name="aantal_<?php echo esc_attr( $k ); ?>" min="0" max="99" value="0" inputmode="numeric" data-prijs="<?php echo null === $b ? '' : esc_attr( $b ); ?>" aria-label="Aantal">
                <button type="button" class="vb-plus" aria-label="Eén meer">+</button>
              </div>
            </div>
<?php endforeach; ?>
          </div>
          <p class="vb-hint">Bij het afhalen kun je op het clubhuis ook nog extra kiezen, zolang de voorraad strekt.</p>
        </fieldset>
        <fieldset class="vb-stap"><legend><span class="vb-nr">2</span>Afhalen of bezorgen?</legend>
          <div class="vb-tegels">
            <label class="vb-tegel"><input type="radio" name="wijze" value="afhalen" checked><span><strong>Ik haal ze op</strong>Bij het clubhuis, Vlaardingsedijk 9<small><?php echo $vul( 'afhalen' ); ?></small></span></label>
            <label class="vb-tegel"><input type="radio" name="wijze" value="bezorgen"><span><strong>Bezorg ze bij mij thuis</strong>Alleen in Maassluis<small><?php echo $vul( 'bezorgen' ); ?></small></span></label>
          </div>
          <div class="vb-velden vb-adres">
            <p class="vb-breed vb-hint">Waar mogen we de violen bezorgen?</p>
            <label><span>Straatnaam <b class="vb-ster" aria-hidden="true">*</b></span><input type="text" name="straat" autocomplete="address-line1" placeholder="Bijvoorbeeld: Lange Boonestraat"></label>
            <label><span>Huisnummer <b class="vb-ster" aria-hidden="true">*</b></span><input type="text" name="huisnr" autocomplete="address-line2" placeholder="12a"></label>
          </div>
        </fieldset>
        <fieldset class="vb-stap"><legend><span class="vb-nr">3</span>Je gegevens</legend>
          <div class="vb-velden">
            <label><span>Naam <b class="vb-ster" aria-hidden="true">*</b></span><input type="text" name="naam" required autocomplete="name"></label>
            <label><span>E-mailadres <b class="vb-ster" aria-hidden="true">*</b></span><input type="email" name="email" required autocomplete="email"></label>
            <p class="vb-breed vb-hint">Je krijgt een mail met je bestelling. Zo kunnen we je ook bereiken als er iets is. Velden met een <b class="vb-ster">*</b> moet je invullen.</p>
            <label class="vb-breed"><span>Opmerking <em class="vb-mag">(mag je leeg laten)</em></span><textarea name="opmerking" rows="2" placeholder="Bijvoorbeeld: zet ze achter het hek"></textarea></label>
          </div>
        </fieldset>
        <fieldset class="vb-stap"><legend><span class="vb-nr">4</span>Betalen</legend>
          <div class="vb-tegels">
<?php $eerst = true; foreach ( pg_violen_betaalwijzen() as $k => $bw ) : ?>
            <label class="vb-tegel"<?php echo $bw[2] ? ' data-wijze="' . esc_attr( $bw[2] ) . '"' : ''; ?>><input type="radio" name="betalen" value="<?php echo esc_attr( $k ); ?>"<?php echo $eerst ? ' checked' : ''; ?>><span><strong><?php echo esc_html( $bw[0] ); ?></strong><?php echo esc_html( $bw[1] ); ?></span></label>
<?php $eerst = false; endforeach; ?>
          </div>
        </fieldset>
        <fieldset class="vb-stap vb-lid"><legend><span class="vb-nr">5</span>Wie verkoopt je de violen? <em>(mag je overslaan)</em></legend>
          <p class="vb-hint">Bestel je via een lid van de Paulusgroep? Vul dan zijn of haar naam in. Elke bestelling telt mee voor de prijs voor de beste verkopers!</p>
          <div class="vb-velden">
            <label>Naam van het lid <input type="text" name="lid" autocomplete="off" placeholder="Bijvoorbeeld: Sanne de Vries"></label>
            <label>Speltak
              <select name="lid_speltak"><option value="">Weet ik niet</option><?php foreach ( pg_violen_speltakken() as $s ) { echo '<option>' . esc_html( $s ) . '</option>'; } ?></select>
            </label>
          </div>
        </fieldset>
      </div>
      <aside class="vb-mand" aria-label="Je bestelling">
        <h3>Je bestelling</h3>
        <ul class="vb-regels"><li class="vb-leeg">Nog niets gekozen</li></ul>
        <p class="vb-wijze">Afhalen bij het clubhuis</p>
        <p class="vb-totaal"><span>Totaal</span><b>€ 0,00</b></p>
        <button class="knop knop-viool vb-verstuur" type="submit">Bestelling plaatsen</button>
        <p class="vb-klein">Je zit nergens aan vast tot je je violen ophaalt of krijgt.</p>
      </aside>
    </form>
    <script>
    (function(){var f=document.getElementById('vb-form');if(!f)return;
    var euro=function(n){return '€ '+n.toFixed(2).replace('.',',');};
    f.addEventListener('click',function(e){var b=e.target.closest('.vb-min,.vb-plus');if(!b)return;var i=b.parentNode.querySelector('input');i.value=Math.max(0,Math.min(99,(+i.value||0)+(b.classList.contains('vb-plus')?1:-1)));bij();});
    function bij(){var t=0,ok=true,n=0,ul=f.querySelector('.vb-regels');ul.innerHTML='';
      f.querySelectorAll('.vb-product').forEach(function(p){var i=p.querySelector('input'),a=+i.value||0;p.classList.toggle('gekozen',a>0);if(!a)return;n+=a;var li=document.createElement('li');var s=document.createElement('span');s.textContent=a+' × '+p.dataset.naam;var w=document.createElement('b');
        if(i.dataset.prijs===''){ok=false;w.textContent='';}else{t+=a*+i.dataset.prijs;w.textContent=euro(a*+i.dataset.prijs);}li.append(s,w);ul.append(li);});
      if(!n){var l=document.createElement('li');l.className='vb-leeg';l.textContent='Nog niets gekozen';ul.append(l);}
      f.querySelector('.vb-totaal b').textContent=ok?euro(t):'Prijs volgt';
      var bz=f.querySelector('input[name=wijze]:checked').value==='bezorgen';f.classList.toggle('bezorgen',bz);f.straat.required=bz;f.huisnr.required=bz;
      f.querySelector('.vb-wijze').textContent=bz?'Bezorgen in Maassluis':'Afhalen bij het clubhuis';
      f.querySelectorAll('.vb-tegel[data-wijze]').forEach(function(l){var weg=l.dataset.wijze!==(bz?'bezorgen':'afhalen');l.hidden=weg;if(weg)l.querySelector('input').checked=false;});
      if(!f.querySelector('input[name=betalen]:checked')){var v=f.querySelector('.vb-tegel:not([hidden]) input[name=betalen]');if(v)v.checked=true;}
      f.classList.toggle('heeft-iets',n>0);}
    f.addEventListener('input',bij);f.addEventListener('change',bij);bij();
    f.addEventListener('submit',function(e){var n=0;f.querySelectorAll('.vb-product input').forEach(function(i){n+=+i.value||0;});var m='';
      if(!n)m='Kies eerst hoeveel violen je wilt.';else if(!f.naam.value.trim())m='Vul je naam in.';else if(!f.email.value.trim()||!f.email.checkValidity())m='Vul je e-mailadres in, dan krijg je een mail met je bestelling.';else if(f.classList.contains('bezorgen')&&(!f.straat.value.trim()||!f.huisnr.value.trim()))m='Vul je straatnaam en huisnummer in, dan weten we waar we de violen moeten bezorgen.';
      if(m){e.preventDefault();var p=f.querySelector('.vb-melding')||document.createElement('p');p.className='vb-melding violen-fout';p.setAttribute('role','alert');p.textContent=m;f.querySelector('.vb-mand').insertBefore(p,f.querySelector('.vb-verstuur'));}});})();
    </script>
<?php endif; ?>
  </div>
</div>
<script>
(function(){var l=document.getElementById('bestellen');if(!l)return;var terug=null,h=document.documentElement;
function open(){terug=document.activeElement;l.hidden=false;h.classList.add('vb-open');var e=l.querySelector('.vb-plus,.vb-sluit');if(e)e.focus({preventScroll:true});}
function dicht(){l.hidden=true;h.classList.remove('vb-open');if(location.hash==='#bestellen')history.replaceState(null,'',location.pathname+location.search.replace(/([?&])(besteld|fout)=[^&]*&?/g,'$1').replace(/[?&]$/,''));if(terug&&terug.focus)terug.focus();}
document.addEventListener('click',function(e){var a=e.target.closest('[data-vb-open],a[href$="#bestellen"]');if(a&&!l.contains(a)){e.preventDefault();open();return;}if(e.target.closest('[data-vb-dicht]')||e.target===l){e.preventDefault();dicht();}});
var g=document.createElement('div');g.className='vb-groot';g.hidden=true;g.setAttribute('role','dialog');g.setAttribute('aria-label','Foto');var gi=document.createElement('img');gi.alt='';var gx=document.createElement('button');gx.type='button';gx.className='vb-groot-dicht';gx.setAttribute('aria-label','Foto sluiten');gx.textContent='\u00d7';g.append(gi,gx);l.append(g);var gt=null;
function gdicht(){g.hidden=true;gi.removeAttribute('src');if(gt)gt.focus();}
l.addEventListener('click',function(e){var v=e.target.closest('.vb-vergroot');if(v){e.preventDefault();e.stopPropagation();gt=v;gi.src=v.dataset.groot;gi.alt=v.getAttribute('aria-label').replace(' groter bekijken','');g.hidden=false;gx.focus();return;}if(!g.hidden&&g.contains(e.target)){e.preventDefault();e.stopPropagation();gdicht();}},true);
document.addEventListener('keydown',function(e){if(e.key!=='Escape')return;if(!g.hidden){gdicht();return;}if(!l.hidden)dicht();});
if(location.hash==='#bestellen'||/[?&](besteld|fout)=/.test(location.search))open();})();
</script>
<?php endif; ?>
<div class="inhoud">
  <div class="wrap kolommen">
    <article class="tekst">
<?php if ( 'uit' === $stand ) : ?>
      <div class="violen-melding"><svg aria-hidden="true"><use href="#m-viool"/></svg><div><h2>De violenactie is voorbij</h2><p>Bedankt aan iedereen die violen heeft gekocht! Elk jaar in januari kun je hier weer violen bestellen.</p></div></div>
<?php elseif ( 'bijna' === $stand ) : ?>
      <div class="violen-melding"><svg aria-hidden="true"><use href="#m-viool"/></svg><div><h2>Bijna kun je weer violen bestellen!</h2><p>Vanaf <?php echo $vul( 'start', 'half januari' ); ?> kun je hier je violen bestellen. Of je wacht tot een van onze leden bij je aanbelt.</p></div></div>
<?php endif; ?>
<?php if ( 'bijna' === $stand ) : ?>
      <h2>Dit kun je bij ons kopen</h2>
      <ul class="violen-aanbod">
<?php foreach ( $prod as $k => $p ) : $b = pg_violen_bedrag( $p[2] ); ?>
        <li><strong><?php echo esc_html( $p[0] ); ?></strong><span><?php echo esc_html( $p[1] ); ?></span><b class="prijs"><?php echo null === $b ? '<span class="volgt">prijs volgt</span>' : esc_html( pg_violen_euro( $b ) ); ?></b></li>
<?php endforeach; ?>
      </ul>
<?php endif; ?>
<?php if ( 'uit' !== $stand ) : ?>
      <h2>Zo werkt het</h2>
      <ol class="stappen">
        <li><strong>Bestel je violen</strong>Bestel op deze pagina, mail naar <a href="mailto:<?php echo $mail; ?>"><?php echo $mail; ?></a>, of bestel bij een van onze leden als die bij je aanbelt. Dat kan tot en met <?php echo $vul( 'einde' ); ?>.</li>
        <li><strong>Afhalen of laten bezorgen</strong>Haal je violen op bij ons clubhuis aan de Vlaardingsedijk 9, of laat ze thuis bezorgen. We bezorgen alleen in Maassluis.</li>
        <li><strong>Betalen</strong><?php $bwz = pg_violen_betaalwijzen(); echo isset( $bwz['ideal'] ) ? 'Betaal direct met iDEAL, of ' : ( isset( $bwz['vooraf'] ) ? 'Maak het bedrag vooraf over met je bestelnummer in de omschrijving, of betaal ' : 'Je betaalt ' ); ?>contant of met pin bij het afhalen, of contant bij het bezorgen.</li>
      </ol>
<?php if ( 'open' === $stand ) : ?>
      <p class="vb-infoknop"><button type="button" class="knop knop-viool" data-vb-open>Violen bestellen</button></p>
<?php endif; ?>
      <p>Wie de violen komt afhalen, kan op het clubhuis zelf uitzoeken. Daar is er ook meer keus, zoals hangzakken in andere kleuren en schalen met violen. Op is op!</p>
<?php endif; ?>
<?php $fotos = array_filter( array( pg_violen_foto( 1 ), pg_violen_foto( 2 ), pg_violen_foto( 3 ), pg_violen_foto( 4 ) ) ); if ( $fotos ) : ?>
      <div class="violen-fotos"><?php foreach ( $fotos as $f ) { echo '<img src="' . esc_url( $f ) . '" alt="Violen van de violenactie" loading="lazy">'; } ?></div>
<?php endif; ?>
      <h2>Waar gaat het geld naartoe?</h2>
      <p>Met de opbrengst van de violen houden we de kosten van het kamp en de contributie laag. We kopen er ook nieuw materiaal van en gebruiken het voor de activiteiten op zaterdag. Elke tray helpt dus echt!</p>
    </article>
    <aside class="zijkant">
      <div class="kaartje"><span class="tartan" style="position:absolute;left:0;right:0;top:0;height:8px"></span>
        <h3>Afhalen</h3>
        <p>Clubhuis de Aalkeet<br>Vlaardingsedijk 9, Maassluis</p>
        <p><?php echo $vul( 'afhalen' ); ?></p>
      </div>
      <div class="kaartje">
        <h3>Bezorgen</h3>
        <p>We bezorgen in heel Maassluis: <?php echo $vul( 'bezorgen' ); ?>.</p>
      </div>
      <div class="kaartje donker">
        <h3>Vragen?</h3>
        <p>Mail ons op <a href="mailto:<?php echo $mail; ?>"><?php echo $mail; ?></a>.</p>
      </div>
    </aside>
  </div>
</div>
	<?php
	return ob_get_clean();
} );

/* Menuknop en homepage-blok, alleen als de actie aan staat */
function pg_violen_menu( $html ) {
	if ( ! pg_violen_zichtbaar() ) { return $html; }
	$open = 'open' === pg_violen_stand();
	$knop = '<li><a href="#/violenactie" class="nav-violen"><svg aria-hidden="true"><use href="#i-viool"/></svg>' . ( $open ? 'Violen<span class="nv-extra"> bestellen</span>' : 'Violen<span class="nv-extra">actie</span>' ) . '</a></li>';
	$html = preg_replace( '#<li><a href="\#/lid-worden" class="nav-lid">#', $knop . '$0', $html, 1 );
	if ( is_front_page() ) {
		$foto  = pg_violen_foto( 1, 'medium_large' );
		$einde = pg_violen_veld( 'einde' );
		$start = pg_violen_veld( 'start' );
		if ( $open ) {
			$tekst = 'Bestel nu je violen' . ( $einde ? ', dat kan tot en met ' . esc_html( $einde ) : '' ) . '. We bezorgen ze thuis in Maassluis, of je haalt ze op bij het clubhuis.';
		} else {
			$tekst = '<strong class="vs-wanneer">Bestellen kan vanaf ' . ( $start ? esc_html( $start ) : 'half januari' ) . '</strong>We bezorgen in Maassluis, of je haalt ze op bij het clubhuis.';
		}
		$blok = '<aside class="violen-held" aria-label="Violenactie">'
			. ( $foto ? '<img src="' . esc_url( $foto ) . '" alt="">' : '<svg class="vs-bloem" aria-hidden="true"><use href="#m-viool"/></svg>' )
			. '<p class="vs-label">Violenactie ' . (int) pg_violen_jaar() . '</p><h2>Fleur je tuin op met onze violen</h2><p>' . $tekst . '</p>'
			. '<a class="knop knop-goud" href="#/violenactie' . ( $open ? '#bestellen' : '' ) . '">' . ( $open ? 'Violen bestellen' : 'Meer over de actie' ) . '</a></aside>';
		$html = preg_replace( '#<p class="sinds">#', $blok . "\n    " . '$0', $html, 1 );
	}
	return $html;
}
