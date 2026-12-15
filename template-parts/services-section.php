<?php
/**
 * TEMPLATE PART: SHARED SERVICE SECTION RENDERER
 * Renders UAE Visas, Holidays from Dubai, Air Tickets, and UAE City Tours
 * using Travel Services CPT posts or built-in starter cards.
 *
 * @package SummitTravels
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$section_key   = isset( $args['section_key'] ) ? $args['section_key'] : 'visas';
$section_id    = isset( $args['section_id'] ) ? $args['section_id'] : $section_key;
$section_class = isset( $args['section_class'] ) ? $args['section_class'] : 'section';
$grid_class    = isset( $args['grid_class'] ) ? $args['grid_class'] : 'cards-grid-3';
$eyebrow       = isset( $args['eyebrow'] ) ? $args['eyebrow'] : '';
$title         = isset( $args['title'] ) ? $args['title'] : '';
$subtitle      = isset( $args['subtitle'] ) ? $args['subtitle'] : '';
$header_cta    = isset( $args['header_cta'] ) ? $args['header_cta'] : null;
$show_filters  = ! empty( $args['show_filters'] );

$items = summit_travels_get_section_services( $section_key );
?>

<section class="<?php echo esc_attr( $section_class ); ?>" id="<?php echo esc_attr( $section_id ); ?>">
  <div class="container">
    <div class="section-header">
      <div>
        <div class="section-eyebrow"><?php echo esc_html( $eyebrow ); ?></div>
        <h2 class="section-title"><?php echo esc_html( $title ); ?></h2>
        <p class="section-subtitle"><?php echo esc_html( $subtitle ); ?></p>
      </div>

      <?php if ( ! empty( $header_cta ) ) : ?>
        <a href="<?php echo esc_url( $header_cta['url'] ); ?>" class="<?php echo esc_attr( $header_cta['class'] ); ?>" target="_blank" rel="noopener">
          <?php echo esc_html( $header_cta['label'] ); ?>
        </a>
      <?php endif; ?>

      <?php if ( $show_filters ) : ?>
        <div class="filter-bar" role="group" aria-label="<?php esc_attr_e( 'Filter airline routes', 'summit-travels' ); ?>">
          <button type="button" class="filter-pill active" data-route-filter="all"><?php esc_html_e( 'All Airlines', 'summit-travels' ); ?></button>
          <button type="button" class="filter-pill" data-route-filter="dubai"><?php esc_html_e( 'To Dubai', 'summit-travels' ); ?></button>
          <button type="button" class="filter-pill" data-route-filter="abudhabi"><?php esc_html_e( 'To Abu Dhabi', 'summit-travels' ); ?></button>
        </div>
      <?php endif; ?>
    </div>

    <div class="<?php echo esc_attr( $grid_class ); ?>">
      <?php foreach ( $items as $item ) : ?>
        <article class="service-card"<?php echo ! empty( $item['route_cat'] ) ? ' data-route-category="' . esc_attr( $item['route_cat'] ) . '"' : ''; ?>>
          <div class="<?php echo esc_attr( $item['media_class'] ); ?>">
            <picture>
              <?php if ( ! empty( $item['image_webp'] ) ) : ?>
                <source srcset="<?php echo esc_url( $item['image_webp'] ); ?>" type="image/webp">
              <?php endif; ?>
              <img src="<?php echo esc_url( $item['image_jpg'] ); ?>" alt="<?php echo esc_attr( $item['image_alt'] ); ?>" width="<?php echo esc_attr( $item['width'] ); ?>" height="<?php echo esc_attr( $item['height'] ); ?>" loading="lazy">
            </picture>
          </div>

          <div class="card-body">
            <span class="card-tag"><?php echo esc_html( $item['tag'] ); ?></span>
            <h3 class="card-title"><?php echo esc_html( $item['title'] ); ?></h3>
            <p class="card-text"><?php echo esc_html( $item['text'] ); ?></p>

            <?php if ( ! empty( $item['bullets'] ) ) : ?>
              <ul class="card-bullets">
                <?php foreach ( $item['bullets'] as $bullet ) : ?>
                  <li><?php echo esc_html( $bullet ); ?></li>
                <?php endforeach; ?>
              </ul>
            <?php endif; ?>
          </div>

          <div class="card-footer">
            <a href="<?php echo esc_url( summit_travels_whatsapp_url( $item['wa_text'] ) ); ?>" class="btn btn-navy" target="_blank" rel="noopener">
              <?php echo summit_travels_whatsapp_svg( 17 ); ?>
              <span><?php echo esc_html( $item['cta_label'] ); ?></span>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
