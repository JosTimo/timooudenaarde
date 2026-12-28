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
function pg_violen_producten() {
	return array(
		'tray'    => array( 'Traytje met 18 potjes violen', 'Potmaat 9 cm, gemengde kleuren door elkaar', pg_violen_veld( 'prijs_tray' ) ),
		'paars'   => array( 'Hangzak met violen, paars', 'Om aan de muur of het hek te hangen', pg_violen_veld( 'prijs_hangzak' ) ),
		'gemengd' => array( 'Hangzak met violen, gemengd', 'Om aan de muur of het hek te hangen', pg_violen_veld( 'prijs_hangzak' ) ),
	);
}
function pg_violen_bedrag( $p ) { $p = str_replace( array( '€', ' ', ',' ), array( '', '', '.' ), $p ); return is_numeric( $p ) ? (float) $p : null; }
function pg_violen_euro( $f ) { return '€ ' . number_format( (float) $f, 2, ',', '.' ); }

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
		'start'         => array( 'Start van de actie', 'Bijvoorbeeld: zaterdag 16 januari' ),
		'einde'         => array( 'Bestellen kan tot en met', 'Bijvoorbeeld: zondag 28 februari' ),
		'afhalen'       => array( 'Afhalen bij het clubhuis', 'Bijvoorbeeld: vrijdag 5 maart 13.00–19.00 uur en zaterdag 6 maart 9.00–16.00 uur' ),
		'bezorgen'      => array( 'Bezorgen in Maassluis', 'Bijvoorbeeld: zaterdag 6 maart tussen 9.00 en 15.00 uur' ),
		'prijs_tray'    => array( 'Prijs traytje (18 potjes)', 'Alleen het bedrag, bijvoorbeeld: 9,00' ),
		'prijs_hangzak' => array( 'Prijs hangzak', 'Alleen het bedrag, bijvoorbeeld: 10,00' ),
		'rekening'      => array( 'Rekeningnummer voor vooraf betalen', 'Leeg laten als je dit niet op de site wilt' ),
		'mail'          => array( 'Bestellingen ook mailen naar', 'Bijvoorbeeld: scoutingviolen@gmail.com. Leeg = het beheerdersadres van de site' ),
	);
	foreach ( $velden as $n => $v ) {
		$wpc->add_setting( 'pg_violen_' . $n, array( 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ) );
		$wpc->add_control( 'pg_violen_' . $n, array( 'label' => $v[0], 'description' => $v[1], 'section' => 'pg_violen', 'type' => 'text' ) );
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
function pg_violen_regels( $id ) {
	$m = get_post_meta( $id );
	$g = function ( $k ) use ( $m ) { return isset( $m[ $k ][0] ) ? $m[ $k ][0] : ''; };
	$r = array();
	foreach ( pg_violen_producten() as $k => $p ) { $a = (int) $g( 'aantal_' . $k ); if ( $a ) { $r[] = $a . ' × ' . $p[0]; } }
	return array(
		'naam' => $g( 'naam' ), 'telefoon' => $g( 'telefoon' ), 'email' => $g( 'email' ), 'adres' => $g( 'adres' ),
		'wijze' => 'bezorgen' === $g( 'wijze' ) ? 'Bezorgen' : 'Afhalen', 'betalen' => $g( 'betalen' ),
		'producten' => implode( ', ', $r ), 'totaal' => $g( 'totaal' ), 'opmerking' => $g( 'opmerking' ),
	);
}
add_filter( 'manage_pg_bestelling_posts_columns', function () {
	return array( 'cb' => '<input type="checkbox">', 'title' => 'Naam', 'pg_wat' => 'Bestelling', 'pg_wijze' => 'Afhalen of bezorgen', 'pg_contact' => 'Telefoon en e-mail', 'pg_totaal' => 'Totaal', 'date' => 'Besteld op' );
} );
add_action( 'manage_pg_bestelling_posts_custom_column', function ( $kol, $id ) {
	$r = pg_violen_regels( $id );
	if ( 'pg_wat' === $kol ) { echo esc_html( $r['producten'] ); if ( $r['opmerking'] ) { echo '<br><em>' . esc_html( $r['opmerking'] ) . '</em>'; } }
	if ( 'pg_wijze' === $kol ) { echo esc_html( $r['wijze'] ); if ( 'Bezorgen' === $r['wijze'] ) { echo '<br>' . esc_html( $r['adres'] ); } echo '<br><small>' . esc_html( $r['betalen'] ) . '</small>'; }
	if ( 'pg_contact' === $kol ) { echo esc_html( $r['telefoon'] ) . '<br>' . esc_html( $r['email'] ); }
	if ( 'pg_totaal' === $kol ) { echo esc_html( $r['totaal'] ); }
}, 10, 2 );
add_action( 'add_meta_boxes_pg_bestelling', function () {
	add_meta_box( 'pg_bestelling_info', 'Bestelling', function ( $post ) {
		$r = pg_violen_regels( $post->ID );
		$namen = array( 'naam' => 'Naam', 'telefoon' => 'Telefoon', 'email' => 'E-mail', 'wijze' => 'Afhalen of bezorgen', 'adres' => 'Adres', 'betalen' => 'Betalen', 'producten' => 'Bestelling', 'totaal' => 'Totaal', 'opmerking' => 'Opmerking' );
		echo '<table class="widefat striped">';
		foreach ( $namen as $k => $l ) { echo '<tr><th style="width:180px">' . esc_html( $l ) . '</th><td>' . esc_html( $r[ $k ] ) . '</td></tr>'; }
		echo '</table>';
	}, 'pg_bestelling', 'normal', 'high' );
} );
add_action( 'manage_posts_extra_tablenav', function ( $waar ) {
	if ( 'top' !== $waar || 'pg_bestelling' !== get_current_screen()->post_type ) { return; }
	$url = wp_nonce_url( admin_url( 'admin-post.php?action=pg_violen_csv' ), 'pg_violen_csv' );
	echo '<div class="alignleft actions"><a class="button button-primary" href="' . esc_url( $url ) . '">Download alle bestellingen (Excel)</a></div>';
} );
add_action( 'admin_post_pg_violen_csv', function () {
	if ( ! current_user_can( 'edit_posts' ) || ! check_admin_referer( 'pg_violen_csv' ) ) { wp_die( 'Geen toegang' ); }
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=violenbestellingen-' . wp_date( 'Y-m-d' ) . '.csv' );
	$f = fopen( 'php://output', 'w' );
	fwrite( $f, "\xEF\xBB\xBF" );
	$kop = array( 'Besteld op', 'Naam', 'Telefoon', 'E-mail', 'Afhalen of bezorgen', 'Adres', 'Betalen' );
	foreach ( pg_violen_producten() as $p ) { $kop[] = $p[0]; }
	array_push( $kop, 'Totaal', 'Opmerking' );
	fputcsv( $f, $kop, ';' );
	foreach ( get_posts( array( 'post_type' => 'pg_bestelling', 'numberposts' => -1, 'post_status' => 'private', 'orderby' => 'date', 'order' => 'ASC' ) ) as $b ) {
		$r = pg_violen_regels( $b->ID );
		$rij = array( get_the_date( 'd-m-Y H:i', $b ), $r['naam'], $r['telefoon'], $r['email'], $r['wijze'], $r['adres'], $r['betalen'] );
		foreach ( array_keys( pg_violen_producten() ) as $k ) { $rij[] = (int) get_post_meta( $b->ID, 'aantal_' . $k, true ); }
		array_push( $rij, $r['totaal'], $r['opmerking'] );
		fputcsv( $f, $rij, ';' );
	}
	exit;
} );

add_filter( 'display_post_states', function ( $st, $post ) { return 'pg_bestelling' === $post->post_type ? array() : $st; }, 10, 2 );

/* Een bestelling ontvangen */
add_action( 'template_redirect', function () {
	if ( 'POST' !== $_SERVER['REQUEST_METHOD'] || empty( $_POST['pg_violen_bestel'] ) ) { return; }
	$terug = remove_query_arg( array( 'besteld', 'fout' ), ( is_ssl() ? 'https://' : 'http://' ) . $_SERVER['HTTP_HOST'] . wp_unslash( $_SERVER['REQUEST_URI'] ) );
	if ( 'open' !== pg_violen_stand() && ! current_user_can( 'edit_pages' ) ) { wp_safe_redirect( $terug ); exit; }
	if ( ! empty( $_POST['website'] ) || ( time() - (int) ( $_POST['pg_t'] ?? 0 ) ) < 4 ) { wp_safe_redirect( add_query_arg( 'besteld', '1', $terug ) . '#bestellen' ); exit; }
	$v = function ( $k ) { return isset( $_POST[ $k ] ) ? sanitize_text_field( wp_unslash( $_POST[ $k ] ) ) : ''; };
	$aantal = array(); $totaal = 0; $prijsbekend = true; $iets = 0;
	foreach ( pg_violen_producten() as $k => $p ) {
		$a = max( 0, min( 99, (int) $v( 'aantal_' . $k ) ) ); $aantal[ $k ] = $a; $iets += $a;
		$b = pg_violen_bedrag( $p[2] ); if ( null === $b ) { $prijsbekend = false; } else { $totaal += $a * $b; }
	}
	$wijze = 'bezorgen' === $v( 'wijze' ) ? 'bezorgen' : 'afhalen';
	$naam = $v( 'naam' ); $tel = $v( 'telefoon' ); $mail = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) ); $adres = $v( 'adres' );
	if ( ! $naam || ! $iets || ( ! $tel && ! $mail ) || ( 'bezorgen' === $wijze && ! $adres ) ) { wp_safe_redirect( add_query_arg( 'fout', '1', $terug ) . '#bestellen' ); exit; }
	$betalen = array( 'pin' => 'Contant of pinnen bij afhalen', 'contant' => 'Contant bij bezorgen', 'vooraf' => 'Vooraf overmaken' );
	$bt = $v( 'betalen' ); $bt = isset( $betalen[ $bt ] ) ? $betalen[ $bt ] : ( 'bezorgen' === $wijze ? $betalen['contant'] : $betalen['pin'] );
	$id = wp_insert_post( array( 'post_type' => 'pg_bestelling', 'post_status' => 'private', 'post_title' => $naam ) );
	if ( ! $id || is_wp_error( $id ) ) { wp_safe_redirect( add_query_arg( 'fout', '2', $terug ) . '#bestellen' ); exit; }
	$tot = $prijsbekend ? pg_violen_euro( $totaal ) : 'Prijs volgt';
	$meta = array( 'naam' => $naam, 'telefoon' => $tel, 'email' => $mail, 'adres' => $adres, 'wijze' => $wijze, 'betalen' => $bt, 'totaal' => $tot, 'opmerking' => sanitize_textarea_field( wp_unslash( $_POST['opmerking'] ?? '' ) ) );
	foreach ( $aantal as $k => $a ) { $meta[ 'aantal_' . $k ] = $a; }
	foreach ( $meta as $k => $w ) { update_post_meta( $id, $k, $w ); }
	$r = pg_violen_regels( $id );
	$tekst = "Nieuwe violenbestelling (nummer $id)\n\nNaam: {$r['naam']}\nTelefoon: {$r['telefoon']}\nE-mail: {$r['email']}\n{$r['wijze']}" . ( 'bezorgen' === $wijze ? ": {$r['adres']}" : '' ) . "\nBetalen: {$r['betalen']}\n\nBestelling: {$r['producten']}\nTotaal: {$r['totaal']}\n" . ( $r['opmerking'] ? "\nOpmerking: {$r['opmerking']}\n" : '' );
	wp_mail( pg_violen_mail(), 'Violenbestelling van ' . $naam, $tekst . "\nAlle bestellingen: " . admin_url( 'edit.php?post_type=pg_bestelling' ) );
	if ( $mail ) {
		$wanneer = 'bezorgen' === $wijze ? pg_violen_veld( 'bezorgen' ) : pg_violen_veld( 'afhalen' );
		wp_mail( $mail, 'Je violenbestelling bij Scouting Paulusgroep', "Hallo $naam,\n\nBedankt voor je bestelling! Dit hebben we genoteerd:\n\n{$r['producten']}\nTotaal: {$r['totaal']}\n{$r['wijze']}" . ( $wanneer ? ": $wanneer" : '' ) . "\nBetalen: {$r['betalen']}\n\nKlopt er iets niet? Mail ons op " . pg_violen_mail() . ".\n\nGroeten,\nScouting Paulusgroep Maassluis", array( 'Reply-To: ' . pg_violen_mail() ) );
	}
	wp_safe_redirect( add_query_arg( 'besteld', $id, $terug ) . '#bestellen' ); exit;
}, 0 );

/* Buiten de actie: niet in Google */
add_action( 'wp_head', function () {
	if ( is_page( 'violenactie' ) && ! pg_violen_zichtbaar() ) { echo '<meta name="robots" content="noindex">' . "\n"; }
} );

function pg_violen_foto( $i, $maat = 'large' ) {
	$id = absint( get_theme_mod( 'pg_violen_foto_' . $i, 412 + (int) $i ) );
	return $id ? wp_get_attachment_image_url( $id, $maat ) : '';
}

/* De pagina zelf: [pg_violen] */
add_shortcode( 'pg_violen', function () {
	$stand = pg_violen_stand(); $j = pg_violen_jaar(); $beheer = current_user_can( 'edit_pages' );
	$vul = function ( $n, $leeg = 'volgt nog' ) { $w = pg_violen_veld( $n ); return $w ? esc_html( $w ) : '<span class="volgt">' . $leeg . '</span>'; };
	$mail = esc_html( pg_violen_veld( 'mail' ) ? pg_violen_veld( 'mail' ) : 'scoutingviolen@gmail.com' );
	ob_start();
	if ( $beheer ) {
		$namen = array( 'uit' => 'verborgen', 'bijna' => 'bijna', 'open' => 'open' );
		echo '<div class="violen-beheer"><div class="wrap"><strong>Alleen jij ziet deze balk.</strong> Voor bezoekers staat de actie nu op <b>' . esc_html( $namen[ get_theme_mod( 'pg_violen_stand', 'uit' ) ] ?? 'verborgen' ) . '</b>. Bekijk als: ';
		foreach ( $namen as $k => $l ) { echo '<a href="' . esc_url( add_query_arg( 'violen', $k ) ) . '"' . ( $k === $stand ? ' aria-current="true"' : '' ) . '>' . esc_html( $l ) . '</a> '; }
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
        <div><dt>Bestellen tot en met</dt><dd><?php echo $vul( 'einde' ); ?></dd></div>
        <div><dt>Bezorgen in Maassluis</dt><dd><?php echo $vul( 'bezorgen' ); ?></dd></div>
        <div><dt>Vragen?</dt><dd><a href="mailto:<?php echo $mail; ?>"><?php echo $mail; ?></a></dd></div>
      </dl>
    </div>
  </div>
</section>
<div class="das" aria-hidden="true"><i class="tartan"></i></div>
<div class="inhoud">
  <div class="wrap kolommen">
    <article class="tekst">
<?php if ( 'uit' === $stand ) : ?>
      <div class="violen-melding"><svg aria-hidden="true"><use href="#m-viool"/></svg><div><h2>De violenactie is voorbij</h2><p>Bedankt aan iedereen die violen heeft gekocht! Elk jaar in januari kun je hier weer violen bestellen.</p></div></div>
<?php elseif ( 'bijna' === $stand ) : ?>
      <div class="violen-melding"><svg aria-hidden="true"><use href="#m-viool"/></svg><div><h2>Bijna kun je weer violen bestellen!</h2><p>Vanaf <?php echo $vul( 'start', 'half januari' ); ?> kun je hier je violen bestellen. Of je wacht tot een van onze leden bij je aanbelt.</p></div></div>
<?php endif; ?>
<?php if ( 'uit' !== $stand ) : ?>
      <h2>Dit kun je bij ons kopen</h2>
      <ul class="violen-aanbod">
<?php foreach ( pg_violen_producten() as $k => $p ) : $b = pg_violen_bedrag( $p[2] ); ?>
        <li><strong><?php echo esc_html( $p[0] ); ?></strong><span><?php echo esc_html( $p[1] ); ?></span><b class="prijs"><?php echo null === $b ? '<span class="volgt">prijs volgt</span>' : esc_html( pg_violen_euro( $b ) ); ?></b></li>
<?php endforeach; ?>
      </ul>
      <p>Wie de violen komt afhalen, kan op het clubhuis zelf uitzoeken. Daar is er ook meer keus, zoals hangzakken in andere kleuren en schalen met violen. Op is op!</p>
<?php endif; ?>
<?php $fotos = array_filter( array( pg_violen_foto( 1 ), pg_violen_foto( 2 ), pg_violen_foto( 3 ), pg_violen_foto( 4 ) ) ); if ( $fotos ) : ?>
      <div class="violen-fotos"><?php foreach ( $fotos as $f ) { echo '<img src="' . esc_url( $f ) . '" alt="Violen van de violenactie" loading="lazy">'; } ?></div>
<?php endif; ?>
<?php if ( 'uit' !== $stand ) : ?>
      <h2>Zo werkt het</h2>
      <ol class="stappen">
        <li><strong>Bestel je violen</strong>Bestel op deze pagina, mail naar <a href="mailto:<?php echo $mail; ?>"><?php echo $mail; ?></a>, of bestel bij een van onze leden als die bij je aanbelt. Dat kan tot en met <?php echo $vul( 'einde' ); ?>.</li>
        <li><strong>Afhalen of laten bezorgen</strong>Haal je violen op bij ons clubhuis aan de Vlaardingsedijk 9, of laat ze thuis bezorgen. We bezorgen alleen in Maassluis.</li>
        <li><strong>Betalen</strong>Bij het afhalen betaal je contant of met pin. Bij bezorgen betaal je contant aan de deur<?php echo pg_violen_veld( 'rekening' ) ? ', of je maakt het bedrag vooraf over' : ''; ?>.</li>
      </ol>
<?php endif; ?>
<?php if ( 'open' === $stand ) : $p = pg_violen_producten(); ?>
      <h2 id="bestellen">Bestellen</h2>
<?php if ( ! empty( $_GET['besteld'] ) ) : ?>
      <div class="violen-bedankt" role="status"><h3>Bedankt voor je bestelling!</h3><p>We hebben je bestelling goed ontvangen. Heb je je e-mailadres ingevuld? Dan krijg je ook een mail met wat je hebt besteld.</p><p><a href="<?php echo esc_url( remove_query_arg( 'besteld' ) ); ?>#bestellen">Nog een bestelling doen</a></p></div>
<?php else : ?>
<?php if ( ! empty( $_GET['fout'] ) ) : ?>
      <p class="violen-fout" role="alert">Er ging iets mis. Vul je naam in, je telefoonnummer of e-mailadres, en bij bezorgen je adres. Kies ook minstens één product.</p>
<?php endif; ?>
      <form class="violen-form" method="post" action="<?php echo esc_url( remove_query_arg( array( 'besteld', 'fout' ) ) ); ?>">
        <input type="hidden" name="pg_violen_bestel" value="1"><input type="hidden" name="pg_t" value="<?php echo time(); ?>">
        <p class="vf-weg" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></p>
        <fieldset><legend>Wat wil je bestellen?</legend>
<?php foreach ( $p as $k => $pr ) : $b = pg_violen_bedrag( $pr[2] ); ?>
          <label class="vf-product"><span><strong><?php echo esc_html( $pr[0] ); ?></strong><small><?php echo null === $b ? 'prijs volgt' : esc_html( pg_violen_euro( $b ) ); ?></small></span><input type="number" name="aantal_<?php echo esc_attr( $k ); ?>" min="0" max="99" value="0" inputmode="numeric" data-prijs="<?php echo null === $b ? '' : esc_attr( $b ); ?>"></label>
<?php endforeach; ?>
          <p class="vf-totaal" aria-live="polite"></p>
        </fieldset>
        <fieldset><legend>Afhalen of bezorgen?</legend>
          <label class="vf-keus"><input type="radio" name="wijze" value="afhalen" checked> Ik haal ze op bij het clubhuis<small><?php echo $vul( 'afhalen' ); ?></small></label>
          <label class="vf-keus"><input type="radio" name="wijze" value="bezorgen"> Bezorg ze bij mij thuis (alleen in Maassluis)<small><?php echo $vul( 'bezorgen' ); ?></small></label>
        </fieldset>
        <fieldset><legend>Jouw gegevens</legend>
          <label>Naam <input type="text" name="naam" required autocomplete="name"></label>
          <label class="vf-adres">Adres in Maassluis <input type="text" name="adres" autocomplete="street-address" placeholder="Straat en huisnummer"></label>
          <label>Telefoonnummer <input type="tel" name="telefoon" autocomplete="tel"></label>
          <label>E-mailadres <input type="email" name="email" autocomplete="email"><small>Dan krijg je een bevestiging van je bestelling.</small></label>
          <label>Betalen
            <select name="betalen"><option value="pin" data-wijze="afhalen">Contant of pinnen bij het afhalen</option><option value="contant" data-wijze="bezorgen">Contant bij het bezorgen</option><?php if ( pg_violen_veld( 'rekening' ) ) : ?><option value="vooraf">Vooraf overmaken</option><?php endif; ?></select>
          </label>
<?php if ( pg_violen_veld( 'rekening' ) ) : ?>
          <p class="vf-vooraf"><small>Vooraf overmaken kan naar <?php echo esc_html( pg_violen_veld( 'rekening' ) ); ?> t.n.v. Scouting Paulusgroep. Zet je naam en bestelling in de omschrijving.</small></p>
<?php endif; ?>
          <label>Opmerking <textarea name="opmerking" rows="3"></textarea></label>
        </fieldset>
        <button class="knop knop-viool" type="submit">Bestelling versturen</button>
      </form>
      <script>
      (function(){var f=document.querySelector('.violen-form');if(!f)return;
      function bij(){var t=0,ok=true,n=0;f.querySelectorAll('input[type=number]').forEach(function(i){var a=+i.value||0;n+=a;if(i.dataset.prijs==='')ok=false;else t+=a*+i.dataset.prijs;});
      f.querySelector('.vf-totaal').textContent=n?(ok?'Totaal: € '+t.toFixed(2).replace('.',','):'Totaal: volgt, de prijzen zijn nog niet bekend'):'';
      var bz=f.querySelector('input[name=wijze]:checked').value==='bezorgen';f.classList.toggle('bezorgen',bz);f.querySelector('input[name=adres]').required=bz;
      var s=f.querySelector('select[name=betalen]');[].forEach.call(s.options,function(o){o.hidden=!!o.dataset.wijze&&o.dataset.wijze!==(bz?'bezorgen':'afhalen');});if(s.selectedOptions[0].hidden){s.value=bz?'contant':'pin';}}
      f.addEventListener('input',bij);f.addEventListener('change',bij);bij();
      f.addEventListener('submit',function(e){var n=0;f.querySelectorAll('input[type=number]').forEach(function(i){n+=+i.value||0;});if(!n){e.preventDefault();alert('Kies eerst hoeveel violen je wilt.');return;}if(!f.telefoon.value&&!f.email.value){e.preventDefault();f.telefoon.focus();alert('Vul je telefoonnummer of e-mailadres in, dan kunnen we je bereiken.');}});})();
      </script>
<?php endif; ?>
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
		$foto = pg_violen_foto( 1, 'medium_large' );
		$einde = pg_violen_veld( 'einde' );
		$tekst = $open ? ( 'Bestel nu je violen' . ( $einde ? ', dat kan tot en met ' . esc_html( $einde ) : '' ) . '. We bezorgen ze thuis in Maassluis, of je haalt ze op bij het clubhuis.' ) : 'Binnenkort kun je weer violen bij ons bestellen. Met de opbrengst houden we het kamp en de contributie betaalbaar.';
		$blok = '<section class="violen-strook" aria-label="Violenactie"><div class="wrap">'
			. ( $foto ? '<img src="' . esc_url( $foto ) . '" alt="" loading="lazy">' : '<svg class="vs-bloem" aria-hidden="true"><use href="#m-viool"/></svg>' )
			. '<div><p class="vs-label">Violenactie ' . (int) pg_violen_jaar() . '</p><h2>Fleur je tuin op met onze violen</h2><p>' . $tekst . '</p></div>'
			. '<a class="knop knop-goud" href="#/violenactie">' . ( $open ? 'Violen bestellen' : 'Meer over de actie' ) . '</a></div></section>';
		$html = preg_replace( '#<section class="sectie" id="speltakken"#', $blok . "\n  " . '$0', $html, 1 );
	}
	return $html;
}
