<?php
/**
 * SUMMIT TRAVELS HEADER TEMPLATE
 *
 * @package SummitTravels
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$brand_name    = get_theme_mod( 'summit_brand_name', 'SUMMIT TRAVELS' );
$brand_tagline = get_theme_mod( 'summit_brand_tagline', 'Explore More · Experience The World' );
$phone_display = get_theme_mod( 'summit_phone_display', '+971 58 912 8891' );
$phone_tel     = preg_replace( '/[^\d+]/', '', (string) $phone_display );
$email_address = get_theme_mod( 'summit_email', 'Morlamarckelly6@gmail.com' );
$licence_no    = get_theme_mod( 'summit_licence_no', 'CN-6894647' );
$address_short = get_theme_mod( 'summit_address_short', 'Al Danah, Abu Dhabi Office' );
$logo_fallback = get_template_directory_uri() . '/assets/images/summit-logo.png';
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="profile" href="https://gmpg.org/xfn/11">
  <?php if ( ! has_site_icon() ) : ?>
    <link rel="icon" type="image/png" href="<?php echo esc_url( $logo_fallback ); ?>">
  <?php endif; ?>
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

  <!-- MOBILE NAVIGATION DRAWER -->
  <dialog class="Drawer" id="drawer" aria-label="<?php esc_attr_e( 'Mobile navigation', 'summit-travels' ); ?>">
    <div class="Drawer-scroller">
      <nav class="Drawer-sheet" aria-label="<?php esc_attr_e( 'Mobile menu', 'summit-travels' ); ?>">
        <div class="drawer-header">
          <span class="drawer-title"><?php echo esc_html( $brand_name ); ?></span>
          <button id="drawer-close" class="drawer-close-btn" type="button" aria-label="<?php esc_attr_e( 'Close navigation menu', 'summit-travels' ); ?>" autofocus>&times;</button>
        </div>

        <ul class="drawer-nav-list">
          <li><a href="<?php echo esc_url( summit_travels_anchor_href( '#visas' ) ); ?>"><?php esc_html_e( 'UAE Visas & Visa Change', 'summit-travels' ); ?></a></li>
          <li><a href="<?php echo esc_url( summit_travels_anchor_href( '#holidays' ) ); ?>"><?php esc_html_e( 'Holiday Packages', 'summit-travels' ); ?></a></li>
          <li><a href="<?php echo esc_url( summit_travels_anchor_href( '#flights' ) ); ?>"><?php esc_html_e( 'Air Ticket Services', 'summit-travels' ); ?></a></li>
          <li><a href="<?php echo esc_url( summit_travels_anchor_href( '#tours' ) ); ?>"><?php esc_html_e( 'UAE City Tours', 'summit-travels' ); ?></a></li>
          <li><a href="<?php echo esc_url( summit_travels_anchor_href( '#about' ) ); ?>"><?php esc_html_e( 'About & License', 'summit-travels' ); ?></a></li>
          <li><a href="<?php echo esc_url( summit_travels_anchor_href( '#faq' ) ); ?>"><?php esc_html_e( 'FAQ', 'summit-travels' ); ?></a></li>
          <li><a href="<?php echo esc_url( summit_travels_anchor_href( '#contact' ) ); ?>"><?php esc_html_e( 'Contact Us', 'summit-travels' ); ?></a></li>
          <?php if ( get_option( 'page_for_posts' ) ) : ?>
            <li><a href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ); ?>"><?php esc_html_e( 'Travel Blog', 'summit-travels' ); ?></a></li>
          <?php endif; ?>
        </ul>

        <div class="drawer-footer">
          <a href="<?php echo esc_url( summit_travels_whatsapp_url( 'Hello Summit Travels, I would like to enquire about your travel services.' ) ); ?>" class="btn btn-whatsapp" target="_blank" rel="noopener">
            <?php echo summit_travels_whatsapp_svg( 18 ); ?>
            <span><?php echo esc_html( 'WhatsApp ' . $phone_display ); ?></span>
          </a>
          <a href="<?php echo esc_url( 'tel:' . $phone_tel ); ?>" class="btn btn-outline-light">
            <?php esc_html_e( 'Call Office Mobile', 'summit-travels' ); ?>
          </a>
        </div>
      </nav>
    </div>
  </dialog>

  <!-- TOP UTILITY BAR -->
  <div class="top-utility-bar">
    <div class="container utility-inner">
      <div class="utility-badge">
        <span class="utility-dot" aria-hidden="true"></span>
        <span><?php echo esc_html( sprintf( 'Abu Dhabi Licensed Travel Agency (%s) · %s', $licence_no, $address_short ) ); ?></span>
      </div>
      <div class="utility-links">
        <a href="<?php echo esc_url( 'tel:' . $phone_tel ); ?>">
          <?php echo summit_travels_icon_svg( 'phone', 14 ); ?>
          <span><?php echo esc_html( $phone_display ); ?></span>
        </a>
        <a href="<?php echo esc_url( 'mailto:' . $email_address ); ?>">
          <?php echo summit_travels_icon_svg( 'mail', 14 ); ?>
          <span><?php echo esc_html( $email_address ); ?></span>
        </a>
      </div>
    </div>
  </div>

  <!-- SITE HEADER -->
  <header class="site-header">
    <div class="container header-inner">
      <a href="<?php echo esc_url( is_front_page() ? '#home' : home_url( '/' ) ); ?>" class="brand-link">
        <?php if ( has_custom_logo() ) : ?>
          <?php
          $logo_id  = get_theme_mod( 'custom_logo' );
          $logo_src = wp_get_attachment_image_url( $logo_id, 'full' );
          ?>
          <img src="<?php echo esc_url( $logo_src ? $logo_src : $logo_fallback ); ?>" alt="<?php echo esc_attr( $brand_name ); ?>" class="brand-logo-img" width="52" height="52">
        <?php else : ?>
          <img src="<?php echo esc_url( $logo_fallback ); ?>" alt="<?php echo esc_attr( $brand_name ); ?>" class="brand-logo-img" width="52" height="52">
        <?php endif; ?>
        <span class="brand-wordmark">
          <span class="brand-name"><?php echo esc_html( $brand_name ); ?></span>
          <span class="brand-tagline"><?php echo esc_html( $brand_tagline ); ?></span>
        </span>
      </a>

      <nav class="desktop-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'summit-travels' ); ?>">
        <?php
        if ( has_nav_menu( 'primary' ) ) {
          wp_nav_menu( array(
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => 'desktop-nav-list',
            'depth'          => 1,
          ) );
        } else {
          ?>
          <a href="<?php echo esc_url( summit_travels_anchor_href( '#visas' ) ); ?>"><?php esc_html_e( 'UAE Visas', 'summit-travels' ); ?></a>
          <a href="<?php echo esc_url( summit_travels_anchor_href( '#holidays' ) ); ?>"><?php esc_html_e( 'Holidays', 'summit-travels' ); ?></a>
          <a href="<?php echo esc_url( summit_travels_anchor_href( '#flights' ) ); ?>"><?php esc_html_e( 'Air Tickets', 'summit-travels' ); ?></a>
          <a href="<?php echo esc_url( summit_travels_anchor_href( '#tours' ) ); ?>"><?php esc_html_e( 'City Tours', 'summit-travels' ); ?></a>
          <a href="<?php echo esc_url( summit_travels_anchor_href( '#about' ) ); ?>"><?php esc_html_e( 'About', 'summit-travels' ); ?></a>
          <a href="<?php echo esc_url( summit_travels_anchor_href( '#contact' ) ); ?>"><?php esc_html_e( 'Contact', 'summit-travels' ); ?></a>
          <?php
        }
        ?>
      </nav>

      <div class="header-actions">
        <a href="<?php echo esc_url( summit_travels_whatsapp_url( 'Hello Summit Travels, I would like to request a travel quote.' ) ); ?>" class="btn btn-gold header-cta" target="_blank" rel="noopener">
          <?php esc_html_e( 'Inquire Now', 'summit-travels' ); ?>
        </a>
        <button id="drawer-open" class="menu-open-btn" type="button" aria-label="<?php esc_attr_e( 'Open navigation menu', 'summit-travels' ); ?>" aria-expanded="false" aria-controls="drawer">
          <?php echo summit_travels_icon_svg( 'menu', 24 ); ?>
        </button>
      </div>
    </div>
  </header>
