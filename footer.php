<?php
/**
 * SUMMIT TRAVELS FOOTER TEMPLATE
 *
 * @package SummitTravels
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$company_legal = get_theme_mod( 'summit_company_legal', 'SUMMIT TRAVELS - L.L.C - S.P.C' );
$address_full  = get_theme_mod( 'summit_address_full', 'Al Danah, East 8, Abu Dhabi, UAE' );
$phone_display = get_theme_mod( 'summit_phone_display', '+971 58 912 8891' );
$phone_tel     = preg_replace( '/[^\d+]/', '', (string) $phone_display );
$email_address = get_theme_mod( 'summit_email', 'Morlamarckelly6@gmail.com' );
$licence_no    = get_theme_mod( 'summit_licence_no', 'CN-6894647' );
$domain_label  = get_theme_mod( 'summit_domain_label', 'summittravelsuae.com' );
?>

  <!-- FOOTER -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="footer-heading"><?php echo esc_html( $company_legal ); ?></div>
          <p style="font-size: 0.9rem; max-inline-size: 34ch;">
            <?php esc_html_e( 'Explore More. Experience The World. Licensed Abu Dhabi travel specialists for air tickets, UAE visas, city tours, and holiday packages.', 'summit-travels' ); ?>
          </p>
        </div>

        <div>
          <div class="footer-heading"><?php esc_html_e( 'Services', 'summit-travels' ); ?></div>
          <ul class="footer-links">
            <li><a href="<?php echo esc_url( summit_travels_anchor_href( '#visas' ) ); ?>"><?php esc_html_e( 'UAE Tourist Visa', 'summit-travels' ); ?></a></li>
            <li><a href="<?php echo esc_url( summit_travels_anchor_href( '#visas' ) ); ?>"><?php esc_html_e( 'A2A & B2B Visa Change', 'summit-travels' ); ?></a></li>
            <li><a href="<?php echo esc_url( summit_travels_anchor_href( '#holidays' ) ); ?>"><?php esc_html_e( 'Holiday Packages from Dubai', 'summit-travels' ); ?></a></li>
            <li><a href="<?php echo esc_url( summit_travels_anchor_href( '#flights' ) ); ?>"><?php esc_html_e( 'Air Ticket Services', 'summit-travels' ); ?></a></li>
            <li><a href="<?php echo esc_url( summit_travels_anchor_href( '#tours' ) ); ?>"><?php esc_html_e( 'UAE City Tours & Safari', 'summit-travels' ); ?></a></li>
          </ul>
        </div>

        <div>
          <div class="footer-heading"><?php esc_html_e( 'Destinations & Airlines', 'summit-travels' ); ?></div>
          <ul class="footer-links">
            <li><a href="<?php echo esc_url( summit_travels_anchor_href( '#holidays' ) ); ?>"><?php esc_html_e( 'Georgia, Armenia & Azerbaijan', 'summit-travels' ); ?></a></li>
            <li><a href="<?php echo esc_url( summit_travels_anchor_href( '#holidays' ) ); ?>"><?php esc_html_e( 'Kazakhstan Tours', 'summit-travels' ); ?></a></li>
            <li><a href="<?php echo esc_url( summit_travels_anchor_href( '#flights' ) ); ?>"><?php esc_html_e( 'Emirates & Etihad Airways', 'summit-travels' ); ?></a></li>
            <li><a href="<?php echo esc_url( summit_travels_anchor_href( '#flights' ) ); ?>"><?php esc_html_e( 'Cebu Pacific & Philippine Airlines', 'summit-travels' ); ?></a></li>
          </ul>
        </div>

        <div>
          <div class="footer-heading"><?php esc_html_e( 'Abu Dhabi Office', 'summit-travels' ); ?></div>
          <ul class="footer-links">
            <li><?php echo esc_html( $address_full ); ?></li>
            <li><a href="<?php echo esc_url( 'tel:' . $phone_tel ); ?>"><?php echo esc_html( $phone_display ); ?></a></li>
            <li><a href="<?php echo esc_url( 'mailto:' . $email_address ); ?>"><?php echo esc_html( $email_address ); ?></a></li>
            <li><?php echo esc_html( 'Licence No. ' . $licence_no ); ?></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; <?php echo esc_html( gmdate( 'Y' ) . ' ' . $company_legal ); ?>. <?php esc_html_e( 'All Rights Reserved.', 'summit-travels' ); ?></span>
        <span><?php echo esc_html( $domain_label ); ?></span>
      </div>
    </div>
  </footer>

  <!-- FLOATING WHATSAPP CONCIERGE -->
  <a href="<?php echo esc_url( summit_travels_whatsapp_url( 'Hello Summit Travels, I would like assistance with a travel booking.' ) ); ?>" class="floating-whatsapp" target="_blank" rel="noopener" aria-label="<?php esc_attr_e( 'Chat with Summit Travels on WhatsApp', 'summit-travels' ); ?>">
    <?php echo summit_travels_whatsapp_svg( 24 ); ?>
    <span><?php esc_html_e( 'WhatsApp Us', 'summit-travels' ); ?></span>
  </a>

<?php wp_footer(); ?>
</body>
</html>
