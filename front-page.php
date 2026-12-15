<?php
/**
 * SUMMIT TRAVELS FRONT PAGE TEMPLATE
 *
 * @package SummitTravels
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main>
<?php
get_template_part( 'template-parts/hero' );

get_template_part( 'template-parts/services-section', null, array(
	'section_key'   => 'visas',
	'section_id'    => 'visas',
	'section_class' => 'section',
	'grid_class'    => 'cards-grid-3',
	'eyebrow'       => __( 'UAE Services', 'summit-travels' ),
	'title'         => __( 'UAE Tourist Visas & Visa Change', 'summit-travels' ),
	'subtitle'      => __( 'Smooth processing and end-to-end coordination for travelers visiting the UAE or extending their stay via Airport-to-Airport or Bus-to-Bus options.', 'summit-travels' ),
	'header_cta'    => array(
		'label' => __( 'Ask About Requirements', 'summit-travels' ),
		'class' => 'btn btn-outline-navy',
		'url'   => summit_travels_whatsapp_url( 'Hello Summit Travels, I need help with UAE Visa options.' ),
	),
	'show_filters'  => false,
) );

get_template_part( 'template-parts/services-section', null, array(
	'section_key'   => 'holidays',
	'section_id'    => 'holidays',
	'section_class' => 'section section--soft',
	'grid_class'    => 'cards-grid-4',
	'eyebrow'       => __( 'International Getaways', 'summit-travels' ),
	'title'         => __( 'Holiday Packages from Dubai', 'summit-travels' ),
	'subtitle'      => __( 'Short-flight holiday escapes across the Caucasus and Central Asia with flights, hotels, airport transfers, and guided sightseeing arranged for you.', 'summit-travels' ),
	'header_cta'    => array(
		'label' => __( 'Plan Your Holiday', 'summit-travels' ),
		'class' => 'btn btn-gold',
		'url'   => summit_travels_whatsapp_url( 'Hello Summit Travels, please share itineraries for your Holiday Packages from Dubai.' ),
	),
	'show_filters'  => false,
) );

get_template_part( 'template-parts/services-section', null, array(
	'section_key'   => 'flights',
	'section_id'    => 'flights',
	'section_class' => 'section',
	'grid_class'    => 'cards-grid-4',
	'eyebrow'       => __( 'Licensed Ticketing', 'summit-travels' ),
	'title'         => __( 'Air Ticket Services', 'summit-travels' ),
	'subtitle'      => __( 'Dedicated flight booking support connecting Manila, Cebu, Clark, Davao, and GenSan to Dubai and Abu Dhabi, plus global air routes on leading airlines.', 'summit-travels' ),
	'header_cta'    => null,
	'show_filters'  => true,
) );

get_template_part( 'template-parts/services-section', null, array(
	'section_key'   => 'tours',
	'section_id'    => 'tours',
	'section_class' => 'section section--soft',
	'grid_class'    => 'cards-grid-2',
	'eyebrow'       => __( 'Tourism Trips', 'summit-travels' ),
	'title'         => __( 'UAE City Tours & Desert Safari', 'summit-travels' ),
	'subtitle'      => __( 'Memorable sightseeing across Dubai and Abu Dhabi for visiting relatives, residents hosting guests, and holiday groups.', 'summit-travels' ),
	'header_cta'    => array(
		'label' => __( 'Book a UAE Tour', 'summit-travels' ),
		'class' => 'btn btn-gold',
		'url'   => summit_travels_whatsapp_url( 'Hello Summit Travels, I want to book a UAE City Tour or Desert Safari.' ),
	),
	'show_filters'  => false,
) );

get_template_part( 'template-parts/about-faq' );
get_template_part( 'template-parts/contact' );
?>
</main>
<?php
get_footer();
