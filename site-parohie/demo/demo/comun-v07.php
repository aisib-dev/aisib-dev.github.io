<?php
/**
 * Demo content shared by the Romanian and the English demo (design 0.4, «v0.7»):
 * the photo gallery, the menu of the home page sections, the featured article about Saint Andrew
 * and the text about the patron saint. Required by continut-demo.php and continut-demo-en.php.
 *
 * The gallery photos (imagini/galerie-*.jpg) show no faces and no icons; they are for the demo only.
 *
 * @package Candela\Demo
 */

/**
 * Imports one demo image as an attachment and returns its ID.
 *
 * @param string $fisier File name in imagini/.
 * @param string $alt    Alternative text.
 */
function candela_demo_atasament( string $fisier, string $alt ): int {
	$up   = wp_upload_dir();
	$dest = trailingslashit( $up['path'] ) . $fisier;
	copy( __DIR__ . '/imagini/' . $fisier, $dest );
	$id = wp_insert_attachment(
		array(
			'post_mime_type' => 'image/jpeg',
			'post_title'     => $alt,
			'post_status'    => 'inherit',
		),
		$dest
	);
	wp_update_attachment_metadata( $id, wp_generate_attachment_metadata( $id, $dest ) );
	update_post_meta( $id, '_wp_attachment_image_alt', $alt );
	return (int) $id;
}

/**
 * Adds the 0.4 demo pieces and returns the home page content with the demo gallery and patron text.
 *
 * @param string $acasa Home page content (the rendered `candela/acasa` pattern).
 * @param bool   $en    English demo.
 */
function candela_demo_v07( string $acasa, bool $en ): string {
	// Gallery: eight photos, in the order of the design (two wide, six tall).
	$poze = $en
		? array(
			array( 'galerie-01-lumanari.jpg', 'Candles burning in sand at the church entrance', 'Candles' ),
			array( 'galerie-03-pridvor-iarna.jpg', 'The carved porch of the wooden church in winter', 'The porch in winter' ),
			array( 'galerie-02-clopote.jpg', 'Bronze bells in the wooden bell tower', 'The bell tower' ),
			array( 'galerie-04-oua-stergar.jpg', 'A basket of red eggs on an embroidered towel', 'Pascha' ),
			array( 'galerie-05-masa-hram.jpg', 'A long table laid in the churchyard', 'The feast-day meal' ),
			array( 'galerie-07-biserica-iarna.jpg', 'The wooden church under snow, in the evening', 'The church in winter' ),
			array( 'galerie-06-cozonac.jpg', 'Sweet bread and red eggs on an embroidered towel', 'Pascha baskets' ),
			array( 'galerie-08-lumanari-2.jpg', 'Candles burning in a stand in the church porch', 'For our loved ones' ),
		)
		: array(
			array( 'galerie-01-lumanari.jpg', 'Lumânări aprinse în nisip, la intrarea în biserică', 'Lumânări' ),
			array( 'galerie-03-pridvor-iarna.jpg', 'Pridvorul sculptat al bisericii de lemn, iarna', 'Pridvorul, iarna' ),
			array( 'galerie-02-clopote.jpg', 'Clopote de bronz în clopotnița de lemn', 'Clopotnița' ),
			array( 'galerie-04-oua-stergar.jpg', 'Coș cu ouă roșii pe un ștergar cusut', 'Sfintele Paști' ),
			array( 'galerie-05-masa-hram.jpg', 'Masă lungă întinsă în curtea bisericii', 'Masa de hram' ),
			array( 'galerie-07-biserica-iarna.jpg', 'Biserica de lemn sub zăpadă, seara', 'Biserica, iarna' ),
			array( 'galerie-06-cozonac.jpg', 'Cozonac și ouă roșii pe ștergar', 'Bucatele de Paști' ),
			array( 'galerie-08-lumanari-2.jpg', 'Lumânări aprinse în sfeșnic, în pridvorul bisericii', 'Pentru cei dragi' ),
		);
	$galerie = '<!-- wp:gallery {"columns":4,"linkTo":"none","align":"wide","className":"candela-galerie"} -->' . "\n"
		. '<figure class="wp-block-gallery alignwide has-nested-images columns-4 is-cropped candela-galerie">';
	$ids     = array();
	foreach ( $poze as list( $fisier, $alt, $titlu ) ) {
		$id               = candela_demo_atasament( $fisier, $alt );
		$ids[ $fisier ]   = $id;
		$galerie         .= '<!-- wp:image {"id":' . $id . ',"sizeSlug":"large","linkDestination":"none","lightbox":{"enabled":true}} -->'
			. '<figure class="wp-block-image size-large"><img src="' . esc_url( wp_get_attachment_image_url( $id, 'large' ) ) . '" alt="' . esc_attr( $alt ) . '" class="wp-image-' . $id . '"/>'
			. '<figcaption class="wp-element-caption">' . esc_html( $titlu ) . '</figcaption></figure><!-- /wp:image -->';
	}
	$galerie .= '</figure>' . "\n" . '<!-- /wp:gallery -->';
	$acasa    = preg_replace( '#<!-- wp:gallery .*?<!-- /wp:gallery -->#s', str_replace( '$', '\$', $galerie ), $acasa, 1 );

	// The patron saint (the pattern ships a placeholder).
	$acasa = str_replace(
		esc_html__( 'A few lines about the patron saint: who they were, when we celebrate them and what we ask in our prayers to them.', 'candela' ),
		$en
			? 'Archbishop of Myra in Lycia in the fourth century, loved for the alms he gave in secret. We pray to him for children, for families and for those who travel.'
			: 'Arhiepiscop al Mirelor Lichiei în secolul al IV-lea, iubit pentru milostenia făcută în ascuns. Ne rugăm lui pentru copii, pentru familii și pentru cei aflați la drum.',
		$acasa
	);

	// The menu: the sections of the home page, as in the design.
	$meniu = $en
		? array( 'Services' => '#program', 'First visit' => '#prima-data', 'Sacraments' => '#taine', 'News' => '#vesti', 'Gallery' => '#galerie', 'Contact' => '#vizita' )
		: array( 'Slujbe' => '#program', 'Prima dată la noi' => '#prima-data', 'Taine' => '#taine', 'Vești' => '#vesti', 'Galerie' => '#galerie', 'Contact' => '#vizita' );
	$legaturi = '';
	foreach ( $meniu as $eticheta => $ancora ) {
		$legaturi .= '<!-- wp:navigation-link ' . wp_json_encode( array( 'label' => $eticheta, 'url' => home_url( '/' . $ancora ), 'kind' => 'custom', 'isTopLevelLink' => true ), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . ' /-->';
	}
	wp_insert_post(
		array(
			'post_type'    => 'wp_navigation',
			'post_status'  => 'publish',
			'post_title'   => $en ? 'Main menu' : 'Meniul principal',
			'post_content' => $legaturi,
		)
	);

	// Featured article: Saint Andrew, with the winter church photo.
	$p  = static fn( string $t ): string => '<!-- wp:paragraph --><p>' . $t . '</p><!-- /wp:paragraph -->';
	$h2 = static fn( string $t ): string => '<!-- wp:heading --><h2 class="wp-block-heading">' . $t . '</h2><!-- /wp:heading -->';
	if ( $en ) {
		$titlu    = 'Saint Andrew the Apostle, the First-Called, protector of Romania';
		$continut = $p( 'The holy Apostle Andrew was a fisherman from Bethsaida in Galilee and the brother of the holy Apostle Peter. Before he met Christ he was a disciple of Saint John the Baptist. The Evangelist John tells how, hearing the Forerunner point to Jesus as «the Lamb of God», Andrew followed the Lord, stayed with Him that day and then went to find his brother Simon, to tell him that they had found the Messiah (John 1:35-42). This is why the Church calls him «the First-Called».' )
			. $h2( 'The Apostle of the Danube and the Sea' )
			. $p( 'After the descent of the Holy Spirit, the Apostles went out to preach the Gospel to the whole world. An old tradition, kept by the church historian Eusebius of Caesarea, says that Scythia fell to Andrew. Scythia Minor is the land between the Danube and the Black Sea, today\'s Dobruja. For this reason Romanian believers honour him as the first to bring the Gospel to their land. The Cave of Saint Andrew the Apostle, in Constanța county, is still a place of prayer and pilgrimage.' )
			. $h2( 'His martyrdom' )
			. $p( 'Saint Andrew received the crown of martyrdom in the city of Patras, in Greece, where he was crucified. Tradition says that he asked not to be crucified in the same way as Christ, counting himself unworthy; hence the X-shaped cross called «Saint Andrew\'s cross».' )
			. $h2( 'Protector of Romania' )
			. $p( 'The Romanian Orthodox Church proclaimed Saint Andrew the Apostle the Protector of Romania. Since 2012, 30 November has also been a public holiday. It is a day on which we remember that we are a people christened long ago and that the Gospel reached us through the labour of an Apostle.' )
			. '<!-- wp:quote --><blockquote class="wp-block-quote"><!-- wp:paragraph --><p>Holy Apostle Andrew, the First-Called, pray to Christ our God for our country, for our families and for all Romanians everywhere.</p><!-- /wp:paragraph --></blockquote><!-- /wp:quote -->'
			. $h2( 'Here, in our parish' )
			. $p( 'On his feast day we celebrate the Divine Liturgy in the morning. After the service we pray for all who bear the Apostle\'s name: Andrew, Andrea, Andra. You are all welcome.' )
			. '<!-- wp:paragraph {"className":"candela-note"} --><p class="candela-note">Sample text for the Candela Parohiei model website. Scripture: John 1:35-42. On the preaching in Scythia: Eusebius of Caesarea, <em>Church History</em>, book III, chapter 1.</p><!-- /wp:paragraph -->';
	} else {
		$titlu    = 'Sfântul Apostol Andrei, cel întâi chemat, ocrotitorul României';
		$continut = $p( 'Sfântul Apostol Andrei era pescar din Betsaida Galileii și fratele Sfântului Apostol Petru. Înainte de a-L cunoaște pe Hristos, a fost ucenic al Sfântului Ioan Botezătorul. Evanghelistul Ioan istorisește că, auzindu-l pe Înaintemergătorul arătându-L pe Iisus drept „Mielul lui Dumnezeu”, Andrei a mers după Domnul, a rămas la El în ziua aceea și apoi l-a căutat pe fratele său Simon, ca să-i spună că L-au aflat pe Mesia (Ioan 1, 35-42). De aceea Biserica îl numește „cel întâi chemat”.' )
			. $h2( 'Apostolul de la Dunăre și Mare' )
			. $p( 'După Pogorârea Duhului Sfânt, Apostolii au plecat să propovăduiască Evanghelia în toată lumea. O tradiție veche, păstrată de istoricul bisericesc Eusebiu de Cezareea, spune că lui Andrei i-a revenit Sciția. Sciția Mică este ținutul dintre Dunăre și Marea Neagră, adică Dobrogea de astăzi. Pentru acest motiv, credincioșii români îl cinstesc ca pe cel dintâi care a adus Evanghelia pe pământul lor. Peștera Sfântului Apostol Andrei, din județul Constanța, este și astăzi loc de rugăciune și de pelerinaj.' )
			. $h2( 'Mucenicia' )
			. $p( 'Sfântul Andrei a primit cununa muceniciei în cetatea Patras, din Grecia, unde a fost răstignit pe o cruce. Tradiția spune că a cerut să nu fie răstignit la fel ca Hristos, socotindu-se nevrednic, de unde vine și chipul crucii în formă de X, numită „crucea Sfântului Andrei”.' )
			. $h2( 'Ocrotitorul României' )
			. $p( 'Biserica Ortodoxă Română l-a proclamat pe Sfântul Apostol Andrei Ocrotitorul României. Din anul 2012, ziua de 30 noiembrie este și sărbătoare legală. Este o zi în care ne aducem aminte că suntem un popor încreștinat din vechime și că Evanghelia a ajuns la noi prin osteneala unui Apostol.' )
			. '<!-- wp:quote --><blockquote class="wp-block-quote"><!-- wp:paragraph --><p>Sfinte Apostole Andrei, cel întâi chemat, roagă-te lui Hristos Dumnezeu pentru țara noastră, pentru familiile noastre și pentru toți românii de pretutindeni.</p><!-- /wp:paragraph --></blockquote><!-- /wp:quote -->'
			. $h2( 'La noi, în parohie' )
			. $p( 'În ziua prăznuirii lui săvârșim Sfânta Liturghie de dimineață. După slujbă îi pomenim pe toți cei care poartă numele Sfântului Apostol: Andrei, Andreea, Andra, Andreia. Sunteți cu toții așteptați.' )
			. '<!-- wp:paragraph {"className":"candela-note"} --><p class="candela-note">Text demonstrativ pentru site-ul model Candela Parohiei. Trimiterea biblică: Ioan 1, 35-42. Despre propovăduirea în Sciția: Eusebiu de Cezareea, <em>Istoria bisericească</em>, cartea a III-a, cap. 1.</p><!-- /wp:paragraph -->';
	}
	$art = wp_insert_post(
		array(
			'post_type'     => 'post',
			'post_status'   => 'publish',
			'post_title'    => $titlu,
			'post_excerpt'  => $en
				? 'The fisherman from Bethsaida who was the first to follow Christ and brought his brother Peter to Him. Church tradition says he preached the Gospel in Scythia Minor, in today\'s Dobruja.'
				: 'Pescarul din Betsaida care L-a urmat cel dintâi pe Hristos și l-a adus la El pe fratele său, Petru. Tradiția Bisericii spune că a propovăduit Evanghelia în Sciția Mică, pe pământul Dobrogei de azi.',
			'post_content'  => $continut,
			'post_category' => array( get_category_by_slug( 'articole' )->term_id ),
			'post_date'     => current_datetime()->format( 'Y-m-d H:i:s' ),
		)
	);
	set_post_thumbnail( $art, $ids['galerie-07-biserica-iarna.jpg'] );

	return $acasa;
}
