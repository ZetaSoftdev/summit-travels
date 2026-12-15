<?php
/**
 * TEMPLATE PART: HERO SECTION, QUICK INQUIRY WIDGET & CATEGORY STRIP
 *
 * @package SummitTravels
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$img_uri      = get_template_directory_uri() . '/assets/images/';
$licence_no   = get_theme_mod( 'summit_licence_no', 'CN-6894647' );
$addr_short   = get_theme_mod( 'summit_address_short', 'Al Danah, Abu Dhabi Office' );
$adcci_no     = get_theme_mod( 'summit_adcci_no', '8800165274' );
$hero_before  = get_theme_mod( 'summit_hero_title_before', 'Flights, UAE Visas &' );
$hero_accent  = get_theme_mod( 'summit_hero_title_accent', 'Curated Holidays' );
$hero_after   = get_theme_mod( 'summit_hero_title_after', 'Made Simple.' );
$hero_lead    = get_theme_mod(
	'summit_hero_lead',
	'From Philippines to Dubai and Abu Dhabi air tickets to UAE tourist visas, A2A and B2B visa changes, city tours, and holiday getaways from Dubai, Summit Travels handles every detail personally.'
);
$cta_primary  = get_theme_mod( 'summit_hero_cta_primary', 'Message on WhatsApp' );
$cta_second   = get_theme_mod( 'summit_hero_cta_secondary', 'Explore Our Services' );
?>

<!-- HERO SECTION -->
<section class="hero" id="home">
  <picture>
    <source srcset="<?php echo esc_url( $img_uri . 'hero-skyline.webp' ); ?>" type="image/webp">
    <img src="<?php echo esc_url( $img_uri . 'hero-skyline.jpg' ); ?>" alt="<?php esc_attr_e( 'Twilight view of the UAE skyline with a passenger aircraft ascending', 'summit-travels' ); ?>" class="hero-bg-img" width="1344" height="756" fetchpriority="high" loading="eager">
  </picture>
  <div class="hero-scrim" aria-hidden="true"></div>

  <div class="container hero-grid">
    <div class="hero-copy">
      <h1 class="hero-title">
        <?php echo esc_html( $hero_before ); ?> <span class="accent"><?php echo esc_html( $hero_accent ); ?></span> <?php echo esc_html( $hero_after ); ?>
      </h1>
      <p class="hero-lead">
        <?php echo esc_html( $hero_lead ); ?>
      </p>

      <div class="hero-cta-row">
        <a href="<?php echo esc_url( summit_travels_whatsapp_url( 'Hello Summit Travels, please assist me with a booking inquiry.' ) ); ?>" class="btn btn-gold" target="_blank" rel="noopener">
          <?php echo summit_travels_whatsapp_svg( 18 ); ?>
          <span><?php echo esc_html( $cta_primary ); ?></span>
        </a>
        <a href="#visas" class="btn btn-outline-light">
          <?php echo esc_html( $cta_second ); ?>
        </a>
      </div>

      <div class="hero-trust-row">
        <span class="trust-pill">
          <?php echo summit_travels_icon_svg( 'shield-check', 16 ); ?>
          <?php echo esc_html( 'Abu Dhabi Licence ' . $licence_no ); ?>
        </span>
        <span class="trust-pill">
          <?php echo summit_travels_icon_svg( 'map-pin', 16 ); ?>
          <?php echo esc_html( $addr_short ); ?>
        </span>
        <span class="trust-pill">
          <?php echo summit_travels_icon_svg( 'badge-check', 16 ); ?>
          <?php echo esc_html( 'ADCCI Member #' . $adcci_no ); ?>
        </span>
      </div>
    </div>

    <!-- QUICK INQUIRY WIDGET -->
    <aside class="inquiry-widget" aria-label="<?php esc_attr_e( 'Quick travel inquiry', 'summit-travels' ); ?>">
      <div class="widget-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Service category', 'summit-travels' ); ?>">
        <button class="widget-tab" type="button" role="tab" aria-selected="true" data-tab="flights">
          <?php echo summit_travels_icon_svg( 'plane', 15 ); ?>
          <span><?php esc_html_e( 'Flights', 'summit-travels' ); ?></span>
        </button>
        <button class="widget-tab" type="button" role="tab" aria-selected="false" data-tab="visa">
          <?php echo summit_travels_icon_svg( 'id-card', 15 ); ?>
          <span><?php esc_html_e( 'UAE Visa', 'summit-travels' ); ?></span>
        </button>
        <button class="widget-tab" type="button" role="tab" aria-selected="false" data-tab="holidays">
          <?php echo summit_travels_icon_svg( 'tree-palm', 15 ); ?>
          <span><?php esc_html_e( 'Holidays', 'summit-travels' ); ?></span>
        </button>
        <button class="widget-tab" type="button" role="tab" aria-selected="false" data-tab="tours">
          <?php echo summit_travels_icon_svg( 'compass', 15 ); ?>
          <span><?php esc_html_e( 'City Tours', 'summit-travels' ); ?></span>
        </button>
      </div>

      <h2 id="widget-heading" class="widget-heading"><?php esc_html_e( 'Flight Ticket Inquiry', 'summit-travels' ); ?></h2>
      <p id="widget-sub" class="widget-sub"><?php esc_html_e( 'Philippines to Dubai/Abu Dhabi & global air ticket quotes.', 'summit-travels' ); ?></p>

      <form id="hero-inquiry-form" novalidate>
        <div class="widget-form-grid">
          <div id="widget-dynamic-fields" class="widget-form-grid"></div>

          <div class="form-row-2">
            <div class="field">
              <label for="inq-name"><?php esc_html_e( 'Full Name', 'summit-travels' ); ?></label>
              <input id="inq-name" name="name" type="text" autocomplete="name" placeholder="<?php esc_attr_e( 'Your full name', 'summit-travels' ); ?>" required>
              <span class="field-error" aria-live="polite"></span>
            </div>
            <div class="field">
              <label for="inq-phone"><?php esc_html_e( 'WhatsApp / Mobile', 'summit-travels' ); ?></label>
              <input id="inq-phone" name="phone" type="tel" autocomplete="tel" placeholder="+971 5X XXX XXXX" required>
              <span class="field-error" aria-live="polite"></span>
            </div>
          </div>

          <div class="widget-actions">
            <button type="submit" class="btn btn-gold"><?php esc_html_e( 'Request Quote', 'summit-travels' ); ?></button>
            <a href="<?php echo esc_url( summit_travels_whatsapp_url( 'Hello Summit Travels, I would like to chat directly about a booking.' ) ); ?>" class="btn btn-whatsapp" target="_blank" rel="noopener">
              <?php echo summit_travels_whatsapp_svg( 17 ); ?>
              <span><?php esc_html_e( 'Direct WhatsApp', 'summit-travels' ); ?></span>
            </a>
          </div>
        </div>
        <p class="widget-note"><?php esc_html_e( 'Custom rates shared directly on WhatsApp based on your travel dates.', 'summit-travels' ); ?></p>
      </form>
    </aside>
  </div>
</section>

<!-- QUICK CATEGORY STRIP -->
<div class="quick-strip">
  <div class="container quick-strip-grid">
    <a href="#visas" class="strip-item">
      <span class="strip-icon" aria-hidden="true">
        <?php echo summit_travels_icon_svg( 'id-card', 20 ); ?>
      </span>
      <span class="strip-copy">
        <span class="strip-title"><?php esc_html_e( 'UAE Visas', 'summit-travels' ); ?></span>
        <span class="strip-desc"><?php esc_html_e( 'Tourist Visa, A2A & B2B Change', 'summit-travels' ); ?></span>
      </span>
    </a>
    <a href="#holidays" class="strip-item">
      <span class="strip-icon" aria-hidden="true">
        <?php echo summit_travels_icon_svg( 'tree-palm', 20 ); ?>
      </span>
      <span class="strip-copy">
        <span class="strip-title"><?php esc_html_e( 'Holiday Packages', 'summit-travels' ); ?></span>
        <span class="strip-desc"><?php esc_html_e( 'Armenia, Azerbaijan, Georgia & Kazakhstan', 'summit-travels' ); ?></span>
      </span>
    </a>
    <a href="#flights" class="strip-item">
      <span class="strip-icon" aria-hidden="true">
        <?php echo summit_travels_icon_svg( 'plane', 20 ); ?>
      </span>
      <span class="strip-copy">
        <span class="strip-title"><?php esc_html_e( 'Air Ticket Services', 'summit-travels' ); ?></span>
        <span class="strip-desc"><?php esc_html_e( 'Philippines to UAE & Global Flights', 'summit-travels' ); ?></span>
      </span>
    </a>
    <a href="#tours" class="strip-item">
      <span class="strip-icon" aria-hidden="true">
        <?php echo summit_travels_icon_svg( 'compass', 20 ); ?>
      </span>
      <span class="strip-copy">
        <span class="strip-title"><?php esc_html_e( 'UAE City Tours', 'summit-travels' ); ?></span>
        <span class="strip-desc"><?php esc_html_e( 'Desert Safari, Dubai & Abu Dhabi', 'summit-travels' ); ?></span>
      </span>
    </a>
  </div>
</div>
