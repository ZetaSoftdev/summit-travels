<?php
/**
 * SUMMIT TRAVELS WORDPRESS THEME FUNCTIONS & ENGINE
 * Company: SUMMIT TRAVELS - L.L.C - S.P.C (Abu Dhabi Licence CN-6894647)
 *
 * @package SummitTravels
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * 1. THEME SETUP
 */
function summit_travels_setup() {
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );

	add_image_size( 'service-poster', 1200, 675, false );
	add_image_size( 'blog-thumb', 760, 440, true );

	add_theme_support( 'custom-logo', array(
		'height'      => 52,
		'width'       => 52,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	add_theme_support( 'html5', array(
		'search-form',
		'comment-form',
		'comment-list',
		'gallery',
		'caption',
		'style',
		'script',
	) );

	register_nav_menus( array(
		'primary' => esc_html__( 'Primary Header Menu', 'summit-travels' ),
	) );
}
add_action( 'after_setup_theme', 'summit_travels_setup' );

/**
 * 2. ENQUEUE STYLES AND SCRIPTS
 */
function summit_travels_enqueue_assets() {
	wp_enqueue_style(
		'summit-travels-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'summit-travels-main',
		get_template_directory_uri() . '/assets/css/main.css',
		array( 'summit-travels-fonts' ),
		'1.0.2'
	);

	wp_enqueue_style(
		'summit-travels-style',
		get_stylesheet_uri(),
		array( 'summit-travels-main' ),
		'1.0.2'
	);

	wp_enqueue_script(
		'summit-travels-js',
		get_template_directory_uri() . '/assets/js/main.js',
		array(),
		'1.0.2',
		true
	);

	wp_localize_script(
		'summit-travels-js',
		'summitTravelsConfig',
		array(
			'whatsappNumber' => summit_travels_get_whatsapp_digits(),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'summit_travels_enqueue_assets' );

/**
 * 3. SHARED URL, ICON & NAVIGATION HELPERS
 */
function summit_travels_get_whatsapp_digits() {
	$raw    = get_theme_mod( 'summit_whatsapp_digits', '971589128891' );
	$digits = preg_replace( '/\D+/', '', (string) $raw );
	return ! empty( $digits ) ? $digits : '971589128891';
}

function summit_travels_whatsapp_url( $message = '' ) {
	$digits = summit_travels_get_whatsapp_digits();
	$url    = 'https://wa.me/' . $digits;
	if ( '' !== $message ) {
		$url .= '?text=' . rawurlencode( $message );
	}
	return $url;
}

function summit_travels_anchor_href( $hash ) {
	return is_front_page() ? $hash : home_url( '/' . $hash );
}

function summit_travels_whatsapp_svg( $size = 18 ) {
	$s = absint( $size );
	return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>';
}

function summit_travels_icon_svg( $name, $size = 20 ) {
	$s     = absint( $size );
	$paths = array(
		'phone'          => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.362 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.338 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/>',
		'mail'           => '<rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/>',
		'map-pin'        => '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
		'shield-check'   => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
		'badge-check'    => '<path d="M3.85 8.62a4 4 0 0 1 4.78-4.77 4 4 0 0 1 6.74 0 4 4 0 0 1 4.78 4.78 4 4 0 0 1 0 6.74 4 4 0 0 1-4.77 4.78 4 4 0 0 1-6.75 0 4 4 0 0 1-4.78-4.77 4 4 0 0 1 0-6.76Z"/><path d="m9 12 2 2 4-4"/>',
		'plane'          => '<path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z"/>',
		'id-card'        => '<path d="M16 10h2"/><path d="M16 14h2"/><path d="M6.17 15a3 3 0 0 1 5.66 0"/><circle cx="9" cy="11" r="2"/><rect x="2" y="5" width="20" height="14" rx="2"/>',
		'tree-palm'      => '<path d="M13 8c0-2.76-2.46-5-5.5-5S2 5.24 2 8h2l1-1 1 1h4"/><path d="M13 7.14A5.82 5.82 0 0 1 16.5 6c3.04 0 5.5 2.24 5.5 5h-3l-1-1-1 1h-3"/><path d="M5.89 9.71c-2.15 2.15-2.3 5.47-.35 7.43l4.24-4.25.7-.7.71-.71 2.12-2.12c-1.95-1.96-5.27-1.8-7.42.35"/><path d="M11 15.5c.5 2.5-.17 4.5-1 6.5h4c2-5.5-.5-12-1-14"/>',
		'compass'        => '<path d="m16.24 7.76-1.804 5.411a2 2 0 0 1-1.265 1.265L7.76 16.24l1.804-5.411a2 2 0 0 1 1.265-1.265z"/><circle cx="12" cy="12" r="10"/>',
		'message-square' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
		'calendar-check' => '<path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/><path d="m9 16 2 2 4-4"/>',
		'plane-takeoff'  => '<path d="M2 22h20"/><path d="M6.36 17.4 4 17l-2-4 1.1-.55a2 2 0 0 1 1.8 0l.17.1a2 2 0 0 0 1.8 0L8 12 5 6l.9-.45a2 2 0 0 1 2.09.2l4.02 3a2 2 0 0 0 2.1.2l4.19-2.06a2.41 2.41 0 0 1 1.73-.17L21 7a1.4 1.4 0 0 1 .87 1.99l-.38.76c-.23.46-.6.84-1.07 1.08L7.58 17.2a2 2 0 0 1-1.22.18Z"/>',
		'menu'           => '<line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>',
	);

	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}

	return '<svg width="' . $s . '" height="' . $s . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $paths[ $name ] . '</svg>';
}

/**
 * 4. CUSTOM POST TYPE: TRAVEL SERVICES (UNIFIED CPT FOR VISAS, HOLIDAYS, FLIGHTS, TOURS)
 */
function summit_travels_register_services_cpt() {
	$labels = array(
		'name'               => _x( 'Travel Services', 'Post Type General Name', 'summit-travels' ),
		'singular_name'      => _x( 'Travel Service', 'Post Type Singular Name', 'summit-travels' ),
		'menu_name'          => __( 'Travel Services', 'summit-travels' ),
		'all_items'          => __( 'All Travel Services', 'summit-travels' ),
		'add_new_item'       => __( 'Add New Travel Service', 'summit-travels' ),
		'edit_item'          => __( 'Edit Travel Service', 'summit-travels' ),
		'new_item'           => __( 'New Travel Service', 'summit-travels' ),
		'view_item'          => __( 'View Travel Service', 'summit-travels' ),
		'search_items'       => __( 'Search Travel Services', 'summit-travels' ),
		'not_found'          => __( 'No custom services added yet (using starter cards).', 'summit-travels' ),
	);

	$args = array(
		'label'               => __( 'Travel Services', 'summit-travels' ),
		'labels'              => $labels,
		'supports'            => array( 'title', 'excerpt', 'thumbnail', 'page-attributes' ),
		'hierarchical'        => false,
		'public'              => true,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'menu_position'       => 5,
		'menu_icon'           => 'dashicons-airplane',
		'show_in_admin_bar'   => true,
		'show_in_nav_menus'   => false,
		'can_export'          => true,
		'has_archive'         => false,
		'exclude_from_search' => true,
		'publicly_queryable'  => false,
		'capability_type'     => 'post',
		'show_in_rest'        => true,
	);

	register_post_type( 'travel_service', $args );
}
add_action( 'init', 'summit_travels_register_services_cpt', 0 );

/**
 * 5. TRAVEL SERVICE DETAILS META BOX
 */
function summit_travels_add_service_metabox() {
	add_meta_box(
		'summit_travels_service_details',
		__( 'Travel Service Card Settings', 'summit-travels' ),
		'summit_travels_render_service_metabox',
		'travel_service',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'summit_travels_add_service_metabox' );

function summit_travels_render_service_metabox( $post ) {
	wp_nonce_field( 'summit_travels_save_service_meta', 'summit_travels_service_nonce' );

	$section       = get_post_meta( $post->ID, '_service_section', true );
	$eyebrow       = get_post_meta( $post->ID, '_service_eyebrow', true );
	$route_filter  = get_post_meta( $post->ID, '_service_route_filter', true );
	$bullets       = get_post_meta( $post->ID, '_service_bullets', true );
	$cta_label     = get_post_meta( $post->ID, '_service_cta_label', true );
	$whatsapp_text = get_post_meta( $post->ID, '_service_whatsapp_text', true );

	$sections = array(
		'visas'    => __( '1. UAE Visas & Visa Change', 'summit-travels' ),
		'holidays' => __( '2. Holiday Packages from Dubai', 'summit-travels' ),
		'flights'  => __( '3. Air Ticket Services', 'summit-travels' ),
		'tours'    => __( '4. UAE City Tours & Safari', 'summit-travels' ),
	);

	$route_filters = array(
		''         => __( 'Not Applicable', 'summit-travels' ),
		'dubai'    => __( 'To Dubai', 'summit-travels' ),
		'abudhabi' => __( 'To Abu Dhabi', 'summit-travels' ),
	);
	?>
	<p class="description">
		<?php esc_html_e( 'Use the post Title as card heading, Excerpt as card description, Featured Image as poster banner, and Page Order (right sidebar) to sort cards. Adding posts to a section replaces the built-in starter cards for that section.', 'summit-travels' ); ?>
	</p>
	<table class="form-table">
		<tr>
			<th><label for="service_section"><?php esc_html_e( 'Homepage Section', 'summit-travels' ); ?></label></th>
			<td>
				<select name="service_section" id="service_section" class="regular-text">
					<?php foreach ( $sections as $key => $label ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $section, $key ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</td>
		</tr>
		<tr>
			<th><label for="service_eyebrow"><?php esc_html_e( 'Eyebrow Label', 'summit-travels' ); ?></label></th>
			<td>
				<input type="text" name="service_eyebrow" id="service_eyebrow" value="<?php echo esc_attr( $eyebrow ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'e.g. From Dubai, To Dubai, By Air, Signature Experience', 'summit-travels' ); ?>" />
			</td>
		</tr>
		<tr>
			<th><label for="service_route_filter"><?php esc_html_e( 'Airline Filter (Air Tickets Section Only)', 'summit-travels' ); ?></label></th>
			<td>
				<select name="service_route_filter" id="service_route_filter" class="regular-text">
					<?php foreach ( $route_filters as $key => $label ) : ?>
						<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $route_filter, $key ); ?>><?php echo esc_html( $label ); ?></option>
					<?php endforeach; ?>
				</select>
			</td>
		</tr>
		<tr>
			<th><label for="service_bullets"><?php esc_html_e( 'Highlights / Tags (Comma-Separated)', 'summit-travels' ); ?></label></th>
			<td>
				<input type="text" name="service_bullets" id="service_bullets" value="<?php echo esc_attr( $bullets ); ?>" class="large-text" placeholder="<?php esc_attr_e( 'e.g. Tbilisi & Gudauri, Hotel & Transfers', 'summit-travels' ); ?>" />
			</td>
		</tr>
		<tr>
			<th><label for="service_cta_label"><?php esc_html_e( 'Button Text', 'summit-travels' ); ?></label></th>
			<td>
				<input type="text" name="service_cta_label" id="service_cta_label" value="<?php echo esc_attr( $cta_label ); ?>" class="regular-text" placeholder="<?php esc_attr_e( 'e.g. Enquire on WhatsApp', 'summit-travels' ); ?>" />
			</td>
		</tr>
		<tr>
			<th><label for="service_whatsapp_text"><?php esc_html_e( 'Pre-filled WhatsApp Message', 'summit-travels' ); ?></label></th>
			<td>
				<textarea name="service_whatsapp_text" id="service_whatsapp_text" rows="3" class="large-text" placeholder="<?php esc_attr_e( 'Hello Summit Travels, I would like details for...', 'summit-travels' ); ?>"><?php echo esc_textarea( $whatsapp_text ); ?></textarea>
			</td>
		</tr>
	</table>
	<?php
}

function summit_travels_save_service_metabox( $post_id ) {
	if ( ! isset( $_POST['summit_travels_service_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['summit_travels_service_nonce'] ) ), 'summit_travels_save_service_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$allowed_sections = array( 'visas', 'holidays', 'flights', 'tours' );
	if ( isset( $_POST['service_section'] ) ) {
		$val = sanitize_key( wp_unslash( $_POST['service_section'] ) );
		update_post_meta( $post_id, '_service_section', in_array( $val, $allowed_sections, true ) ? $val : 'visas' );
	}

	$allowed_filters = array( '', 'dubai', 'abudhabi' );
	if ( isset( $_POST['service_route_filter'] ) ) {
		$val = sanitize_key( wp_unslash( $_POST['service_route_filter'] ) );
		update_post_meta( $post_id, '_service_route_filter', in_array( $val, $allowed_filters, true ) ? $val : '' );
	}

	if ( isset( $_POST['service_eyebrow'] ) ) {
		update_post_meta( $post_id, '_service_eyebrow', sanitize_text_field( wp_unslash( $_POST['service_eyebrow'] ) ) );
	}
	if ( isset( $_POST['service_bullets'] ) ) {
		update_post_meta( $post_id, '_service_bullets', sanitize_text_field( wp_unslash( $_POST['service_bullets'] ) ) );
	}
	if ( isset( $_POST['service_cta_label'] ) ) {
		update_post_meta( $post_id, '_service_cta_label', sanitize_text_field( wp_unslash( $_POST['service_cta_label'] ) ) );
	}
	if ( isset( $_POST['service_whatsapp_text'] ) ) {
		update_post_meta( $post_id, '_service_whatsapp_text', sanitize_textarea_field( wp_unslash( $_POST['service_whatsapp_text'] ) ) );
	}
}
add_action( 'save_post_travel_service', 'summit_travels_save_service_metabox' );

/**
 * 6. WORDPRESS CUSTOMIZER SETTINGS (APPEARANCE -> CUSTOMIZE)
 */
function summit_travels_customize_register( $wp_customize ) {
	// Section A: Business & Contact Info
	$wp_customize->add_section( 'summit_business_section', array(
		'title'    => __( 'Summit: Business & Contact Info', 'summit-travels' ),
		'priority' => 25,
	) );

	$business_fields = array(
		'summit_brand_name'      => array( 'Brand Name', 'SUMMIT TRAVELS', 'sanitize_text_field', 'text' ),
		'summit_brand_tagline'   => array( 'Brand Tagline', 'Explore More · Experience The World', 'sanitize_text_field', 'text' ),
		'summit_company_legal'   => array( 'Legal Company Name', 'SUMMIT TRAVELS - L.L.C - S.P.C', 'sanitize_text_field', 'text' ),
		'summit_phone_display'   => array( 'Phone Display Number', '+971 58 912 8891', 'sanitize_text_field', 'text' ),
		'summit_whatsapp_digits' => array( 'WhatsApp Number (Digits Only, Country Code First)', '971589128891', 'sanitize_text_field', 'text' ),
		'summit_email'           => array( 'Email Address', 'Morlamarckelly6@gmail.com', 'sanitize_email', 'email' ),
		'summit_address_short'   => array( 'Short Location Label', 'Al Danah, Abu Dhabi Office', 'sanitize_text_field', 'text' ),
		'summit_address_full'    => array( 'Full Office Address', 'Al Danah, East 8, Abu Dhabi, UAE', 'sanitize_text_field', 'text' ),
		'summit_licence_no'      => array( 'Economic Licence Number', 'CN-6894647', 'sanitize_text_field', 'text' ),
		'summit_adcci_no'        => array( 'ADCCI Membership Number', '8800165274', 'sanitize_text_field', 'text' ),
		'summit_domain_label'    => array( 'Footer Domain Label', 'summittravelsuae.com', 'sanitize_text_field', 'text' ),
	);

	foreach ( $business_fields as $setting_id => $cfg ) {
		$wp_customize->add_setting( $setting_id, array(
			'default'           => $cfg[1],
			'sanitize_callback' => $cfg[2],
		) );
		$wp_customize->add_control( $setting_id, array(
			'label'   => $cfg[0],
			'section' => 'summit_business_section',
			'type'    => $cfg[3],
		) );
	}

	// Section B: Hero Copy & CTAs
	$wp_customize->add_section( 'summit_hero_section', array(
		'title'    => __( 'Summit: Hero Section', 'summit-travels' ),
		'priority' => 30,
	) );

	$hero_fields = array(
		'summit_hero_title_before' => array( 'Hero Headline (Before Gold Text)', 'Flights, UAE Visas &', 'sanitize_text_field', 'text' ),
		'summit_hero_title_accent' => array( 'Hero Headline (Gold Accent Text)', 'Curated Holidays', 'sanitize_text_field', 'text' ),
		'summit_hero_title_after'  => array( 'Hero Headline (After Gold Text)', 'Made Simple.', 'sanitize_text_field', 'text' ),
		'summit_hero_lead'         => array(
			'Hero Description',
			'From Philippines to Dubai and Abu Dhabi air tickets to UAE tourist visas, A2A and B2B visa changes, city tours, and holiday getaways from Dubai, Summit Travels handles every detail personally.',
			'sanitize_textarea_field',
			'textarea',
		),
		'summit_hero_cta_primary'  => array( 'Primary WhatsApp Button Label', 'Message on WhatsApp', 'sanitize_text_field', 'text' ),
		'summit_hero_cta_secondary'=> array( 'Secondary Button Label', 'Explore Our Services', 'sanitize_text_field', 'text' ),
	);

	foreach ( $hero_fields as $setting_id => $cfg ) {
		$wp_customize->add_setting( $setting_id, array(
			'default'           => $cfg[1],
			'sanitize_callback' => $cfg[2],
		) );
		$wp_customize->add_control( $setting_id, array(
			'label'   => $cfg[0],
			'section' => 'summit_hero_section',
			'type'    => $cfg[3],
		) );
	}

	// Section C: About & Credentials Copy
	$wp_customize->add_section( 'summit_about_section', array(
		'title'    => __( 'Summit: About & Credentials', 'summit-travels' ),
		'priority' => 35,
	) );

	$about_fields = array(
		'summit_about_eyebrow' => array( 'Section Eyebrow', 'Who We Are', 'sanitize_text_field', 'text' ),
		'summit_about_title'   => array( 'About Heading', 'Licensed in Abu Dhabi. Built on Personal Service.', 'sanitize_text_field', 'text' ),
		'summit_about_body'    => array(
			'About Description',
			'Led by Marc Kelly Quejada Morla in Al Danah, Abu Dhabi, Summit Travels - L.L.C - S.P.C is registered with the Abu Dhabi Department of Economic Development for Tourism Trips Organizing and Travel Tickets Selling. Whether you are flying home to the Philippines, bringing family to the UAE, or booking your next holiday from Dubai, you speak directly with a real travel specialist from quote to boarding.',
			'sanitize_textarea_field',
			'textarea',
		),
	);

	foreach ( $about_fields as $setting_id => $cfg ) {
		$wp_customize->add_setting( $setting_id, array(
			'default'           => $cfg[1],
			'sanitize_callback' => $cfg[2],
		) );
		$wp_customize->add_control( $setting_id, array(
			'label'   => $cfg[0],
			'section' => 'summit_about_section',
			'type'    => $cfg[3],
		) );
	}
}
add_action( 'customize_register', 'summit_travels_customize_register' );

/**
 * 7. STARTER SERVICE CATALOG (FALLBACK WHEN NO CUSTOM SERVICES ARE PUBLISHED PER SECTION)
 */
function summit_travels_get_default_services( $section_filter = '' ) {
	$img_uri = get_template_directory_uri() . '/assets/images/';

	$catalog = array(
		'visas'    => array(
			array(
				'tag'          => 'UAE Visa',
				'title'        => 'UAE Tourist Visa',
				'text'         => 'Hassle-free UAE tourist visa processing for individuals, couples, and visiting families heading to Dubai or Abu Dhabi.',
				'bullets'      => array( 'Single & Family Visits', 'Fast Document Check', 'Direct WhatsApp Updates' ),
				'cta_label'    => 'Enquire on WhatsApp',
				'wa_text'      => 'Hello Summit Travels, I would like details for a UAE Tourist Visa.',
				'image_webp'   => $img_uri . 'visa-uae-tourist.webp',
				'image_jpg'    => $img_uri . 'visa-uae-tourist.jpg',
				'image_alt'    => 'Family arriving in Dubai for a UAE Tourist Visa visit',
				'width'        => 1200,
				'height'       => 675,
				'media_class'  => 'card-media',
				'route_cat'    => '',
			),
			array(
				'tag'          => 'By Air',
				'title'        => 'A2A Visa Change',
				'text'         => 'Airport-to-Airport visa change with flight arrangement and status coordination so you return smoothly the same day.',
				'bullets'      => array( 'Flight & Visa Included', 'Same-Day Turnaround', 'Guided Check-In Support' ),
				'cta_label'    => 'Enquire on WhatsApp',
				'wa_text'      => 'Hello Summit Travels, I would like details for A2A Visa Change.',
				'image_webp'   => $img_uri . 'visa-a2a-change.webp',
				'image_jpg'    => $img_uri . 'visa-a2a-change.jpg',
				'image_alt'    => 'Airport-to-Airport A2A visa change flight service',
				'width'        => 1200,
				'height'       => 800,
				'media_class'  => 'card-media',
				'route_cat'    => '',
			),
			array(
				'tag'          => 'By Bus',
				'title'        => 'B2B Visa Change',
				'text'         => 'Comfortable Bus-to-Bus border exit and re-entry coordination with clear pickup schedules and document assistance.',
				'bullets'      => array( 'Coordinated Coach Travel', 'Pickup Guidance', 'Step-by-Step Support' ),
				'cta_label'    => 'Enquire on WhatsApp',
				'wa_text'      => 'Hello Summit Travels, I would like details for B2B Visa Change.',
				'image_webp'   => $img_uri . 'visa-b2b-change.webp',
				'image_jpg'    => $img_uri . 'visa-b2b-change.jpg',
				'image_alt'    => 'Bus-to-Bus B2B visa change transport service in the UAE',
				'width'        => 1200,
				'height'       => 800,
				'media_class'  => 'card-media',
				'route_cat'    => '',
			),
		),
		'holidays' => array(
			array(
				'tag'          => 'From Dubai',
				'title'        => 'Georgia',
				'text'         => "Explore Tbilisi's cobblestone old town, Narikala Fortress, Gudauri mountain vistas, and Kazbegi valleys.",
				'bullets'      => array( 'Tbilisi & Gudauri', 'Hotel & Transfers' ),
				'cta_label'    => 'Get Itinerary Details',
				'wa_text'      => 'Hello Summit Travels, I want details for your Georgia Holiday Package from Dubai.',
				'image_webp'   => $img_uri . 'holiday-georgia.webp',
				'image_jpg'    => $img_uri . 'holiday-georgia.jpg',
				'image_alt'    => 'Georgia holiday package showing Tbilisi and Caucasus mountains',
				'width'        => 1200,
				'height'       => 675,
				'media_class'  => 'card-media card-media--wide card-media--contain',
				'route_cat'    => '',
			),
			array(
				'tag'          => 'From Dubai',
				'title'        => 'Armenia',
				'text'         => 'Discover Yerevan, scenic Mount Ararat viewpoints, Lake Sevan, and historic mountain monasteries.',
				'bullets'      => array( 'Yerevan & Lake Sevan', 'Guided Sightseeing' ),
				'cta_label'    => 'Get Itinerary Details',
				'wa_text'      => 'Hello Summit Travels, I want details for your Armenia Holiday Package from Dubai.',
				'image_webp'   => $img_uri . 'holiday-armenia.webp',
				'image_jpg'    => $img_uri . 'holiday-armenia.jpg',
				'image_alt'    => 'Armenia holiday package with Mount Ararat and historic architecture',
				'width'        => 1200,
				'height'       => 675,
				'media_class'  => 'card-media card-media--wide card-media--contain',
				'route_cat'    => '',
			),
			array(
				'tag'          => 'From Dubai',
				'title'        => 'Kazakhstan',
				'text'         => "Visit Almaty's alpine peaks, Shymbulak resort, Kok Tobe, and modern city landmarks across Kazakhstan.",
				'bullets'      => array( 'Almaty & Shymbulak', 'Flexible Dates' ),
				'cta_label'    => 'Get Itinerary Details',
				'wa_text'      => 'Hello Summit Travels, I want details for your Kazakhstan Holiday Package from Dubai.',
				'image_webp'   => $img_uri . 'holiday-kazakhstan.webp',
				'image_jpg'    => $img_uri . 'holiday-kazakhstan.jpg',
				'image_alt'    => 'Kazakhstan holiday package showing skyline and snow mountains',
				'width'        => 1200,
				'height'       => 600,
				'media_class'  => 'card-media card-media--wide card-media--contain',
				'route_cat'    => '',
			),
			array(
				'tag'          => 'From Dubai',
				'title'        => 'Azerbaijan',
				'text'         => "Experience Baku's iconic Flame Towers, Caspian Boulevard, Maiden Tower Old City, and Gabala excursions.",
				'bullets'      => array( 'Baku & Gabala', 'Group & Private Trips' ),
				'cta_label'    => 'Get Itinerary Details',
				'wa_text'      => 'Hello Summit Travels, I want details for your Azerbaijan Holiday Package from Dubai.',
				'image_webp'   => $img_uri . 'holiday-azerbaijan.webp',
				'image_jpg'    => $img_uri . 'holiday-azerbaijan.jpg',
				'image_alt'    => 'Azerbaijan holiday package showing Baku Flame Towers and Old City',
				'width'        => 1200,
				'height'       => 600,
				'media_class'  => 'card-media card-media--wide card-media--contain',
				'route_cat'    => '',
			),
		),
		'flights'  => array(
			array(
				'tag'          => 'To Dubai',
				'title'        => 'Emirates',
				'text'         => 'Fly from Cebu, Manila, and Clark to Dubai with full baggage options and multi-city flexibility.',
				'bullets'      => array( 'Cebu → Dubai', 'Manila → Dubai', 'Clark → Dubai' ),
				'cta_label'    => 'Check Flight Options',
				'wa_text'      => 'Hello Summit Travels, please check Emirates flights from Cebu, Manila, or Clark to Dubai.',
				'image_webp'   => $img_uri . 'flight-emirates.webp',
				'image_jpg'    => $img_uri . 'flight-emirates.jpg',
				'image_alt'    => 'Emirates flights from Cebu, Manila, and Clark to Dubai',
				'width'        => 1200,
				'height'       => 675,
				'media_class'  => 'card-media card-media--wide card-media--contain',
				'route_cat'    => 'dubai',
			),
			array(
				'tag'          => 'To Dubai',
				'title'        => 'Cebu Pacific',
				'text'         => 'Convenient departures from Davao, Cebu, GenSan, Manila, and regional hubs connecting smoothly to Dubai.',
				'bullets'      => array( 'Davao & GenSan', 'Cebu & Manila → Dubai' ),
				'cta_label'    => 'Check Flight Options',
				'wa_text'      => 'Hello Summit Travels, please check Cebu Pacific flights from Davao, Cebu, GenSan, or Manila to Dubai.',
				'image_webp'   => $img_uri . 'flight-cebu-pacific.webp',
				'image_jpg'    => $img_uri . 'flight-cebu-pacific.jpg',
				'image_alt'    => 'Cebu Pacific flights from Davao, Cebu, GenSan, and Manila to Dubai',
				'width'        => 1200,
				'height'       => 675,
				'media_class'  => 'card-media card-media--wide card-media--contain',
				'route_cat'    => 'dubai',
			),
			array(
				'tag'          => 'To Abu Dhabi',
				'title'        => 'Etihad Airways',
				'text'         => 'Fly directly from Manila to Abu Dhabi with one-way, round-trip, and family ticket assistance.',
				'bullets'      => array( 'Manila → Abu Dhabi', 'Direct & Connecting' ),
				'cta_label'    => 'Check Flight Options',
				'wa_text'      => 'Hello Summit Travels, please check Etihad Airways flights from Manila to Abu Dhabi.',
				'image_webp'   => $img_uri . 'flight-etihad.webp',
				'image_jpg'    => $img_uri . 'flight-etihad.jpg',
				'image_alt'    => 'Etihad Airways direct flights from Manila to Abu Dhabi',
				'width'        => 1200,
				'height'       => 675,
				'media_class'  => 'card-media card-media--wide card-media--contain',
				'route_cat'    => 'abudhabi',
			),
			array(
				'tag'          => 'To Dubai',
				'title'        => 'Philippine Airlines',
				'text'         => 'Full-service flights from Davao, GenSan, and Manila to Dubai with personalized schedule support.',
				'bullets'      => array( 'Davao & GenSan', 'Manila → Dubai' ),
				'cta_label'    => 'Check Flight Options',
				'wa_text'      => 'Hello Summit Travels, please check Philippine Airlines flights from Davao, GenSan, or Manila to Dubai.',
				'image_webp'   => $img_uri . 'flight-philippine-airlines.webp',
				'image_jpg'    => $img_uri . 'flight-philippine-airlines.jpg',
				'image_alt'    => 'Philippine Airlines flights from Davao, GenSan, and Manila to Dubai',
				'width'        => 1200,
				'height'       => 675,
				'media_class'  => 'card-media card-media--wide card-media--contain',
				'route_cat'    => 'dubai',
			),
		),
		'tours'    => array(
			array(
				'tag'          => 'Signature Experience',
				'title'        => 'Desert Safari Dubai',
				'text'         => 'An unforgettable Arabian evening in the golden dunes featuring thrilling 4x4 dune bashing, sunset photo stops, camp entertainment, and dinner.',
				'bullets'      => array( 'Dune Bashing', 'Camel Ride', 'BBQ Dinner', 'Belly Dance', 'Henna Painting', 'Desert Camp' ),
				'cta_label'    => 'Book Desert Safari',
				'wa_text'      => 'Hello Summit Travels, please share details for Desert Safari Dubai.',
				'image_webp'   => $img_uri . 'tour-desert-safari.webp',
				'image_jpg'    => $img_uri . 'tour-desert-safari.jpg',
				'image_alt'    => 'Desert Safari Dubai with 4x4 dune bashing, camel ride, BBQ dinner, and desert camp',
				'width'        => 1200,
				'height'       => 675,
				'media_class'  => 'card-media card-media--wide card-media--contain',
				'route_cat'    => '',
			),
			array(
				'tag'          => 'Sightseeing',
				'title'        => 'Dubai & Abu Dhabi City Tour',
				'text'         => "Explore the UAE's most famous skylines and cultural landmarks in one smooth guided itinerary tailored for families and groups.",
				'bullets'      => array( 'Burj Khalifa', 'Dubai Mall', 'Palm Jumeirah', 'Etihad Towers', 'Sheikh Zayed Grand Mosque', 'Ferrari World' ),
				'cta_label'    => 'Book City Tour',
				'wa_text'      => 'Hello Summit Travels, please share details for the Dubai and Abu Dhabi City Tour.',
				'image_webp'   => $img_uri . 'tour-city-tour.webp',
				'image_jpg'    => $img_uri . 'tour-city-tour.jpg',
				'image_alt'    => 'Dubai and Abu Dhabi City Tour covering Burj Khalifa, Dubai Mall, Sheikh Zayed Grand Mosque, and Ferrari World',
				'width'        => 1200,
				'height'       => 675,
				'media_class'  => 'card-media card-media--wide card-media--contain',
				'route_cat'    => '',
			),
		),
	);

	if ( '' !== $section_filter ) {
		return isset( $catalog[ $section_filter ] ) ? $catalog[ $section_filter ] : array();
	}

	return $catalog;
}

/**
 * 8. FETCH PUBLISHED CPT SERVICES FOR A SECTION (WITH AUTOMATIC STARTER FALLBACK)
 */
function summit_travels_get_section_services( $section ) {
	$query = new WP_Query( array(
		'post_type'      => 'travel_service',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'ASC',
		),
		'meta_query'     => array(
			array(
				'key'   => '_service_section',
				'value' => sanitize_key( $section ),
			),
		),
	) );

	if ( ! $query->have_posts() ) {
		return summit_travels_get_default_services( $section );
	}

	$media_class = ( 'visas' === $section ) ? 'card-media' : 'card-media card-media--wide card-media--contain';
	$fallback    = get_template_directory_uri() . '/assets/images/hero-skyline.jpg';
	$items       = array();

	while ( $query->have_posts() ) {
		$query->the_post();
		$post_id      = get_the_ID();
		$raw_bullets  = (string) get_post_meta( $post_id, '_service_bullets', true );
		$bullets      = array_filter( array_map( 'trim', explode( ',', $raw_bullets ) ) );
		$eyebrow      = (string) get_post_meta( $post_id, '_service_eyebrow', true );
		$cta_label    = (string) get_post_meta( $post_id, '_service_cta_label', true );
		$wa_text      = (string) get_post_meta( $post_id, '_service_whatsapp_text', true );
		$route_cat    = (string) get_post_meta( $post_id, '_service_route_filter', true );
		$thumb_url    = has_post_thumbnail( $post_id ) ? get_the_post_thumbnail_url( $post_id, 'service-poster' ) : $fallback;
		$title        = get_the_title();

		$items[] = array(
			'tag'         => '' !== $eyebrow ? $eyebrow : __( 'Summit Service', 'summit-travels' ),
			'title'       => $title,
			'text'        => has_excerpt( $post_id ) ? get_the_excerpt() : wp_strip_all_tags( get_the_content() ),
			'bullets'     => $bullets,
			'cta_label'   => '' !== $cta_label ? $cta_label : __( 'Enquire on WhatsApp', 'summit-travels' ),
			'wa_text'     => '' !== $wa_text ? $wa_text : 'Hello Summit Travels, I would like details for ' . $title . '.',
			'image_webp'  => '',
			'image_jpg'   => $thumb_url,
			'image_alt'   => $title,
			'width'       => 1200,
			'height'      => 675,
			'media_class' => $media_class,
			'route_cat'   => $route_cat,
		);
	}
	wp_reset_postdata();

	return $items;
}
