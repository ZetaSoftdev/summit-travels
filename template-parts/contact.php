<?php
/**
 * TEMPLATE PART: DIRECT CONTACT & WHATSAPP CUSTOM INQUIRY FORM
 *
 * @package SummitTravels
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$phone_display = get_theme_mod( 'summit_phone_display', '+971 58 912 8891' );
$phone_tel     = preg_replace( '/[^\d+]/', '', (string) $phone_display );
$email_address = get_theme_mod( 'summit_email', 'Morlamarckelly6@gmail.com' );
$address_full  = get_theme_mod( 'summit_address_full', 'Al Danah, East 8, Abu Dhabi, UAE' );
$licence_no    = get_theme_mod( 'summit_licence_no', 'CN-6894647' );
$company_legal = get_theme_mod( 'summit_company_legal', 'SUMMIT TRAVELS - L.L.C - S.P.C' );
?>

<!-- 7. CONTACT SECTION -->
<section class="section" id="contact">
  <div class="container">
    <div class="section-header">
      <div>
        <div class="section-eyebrow"><?php esc_html_e( 'Get In Touch', 'summit-travels' ); ?></div>
        <h2 class="section-title"><?php esc_html_e( 'Plan Your Next Trip With Summit Travels', 'summit-travels' ); ?></h2>
        <p class="section-subtitle">
          <?php esc_html_e( 'Reach our Abu Dhabi travel desk directly on WhatsApp, phone, or email for air tickets, UAE visas, city tours, and holiday packages.', 'summit-travels' ); ?>
        </p>
      </div>
    </div>

    <div class="contact-grid">
      <div class="contact-card">
        <h3 class="card-title"><?php esc_html_e( 'Direct Contact Information', 'summit-travels' ); ?></h3>
        <p class="card-text"><?php esc_html_e( 'Prefer talking right away? Tap any channel below to connect with Marc Kelly and our travel team.', 'summit-travels' ); ?></p>

        <ul class="contact-list">
          <li class="contact-item">
            <span class="contact-icon" aria-hidden="true">
              <?php echo summit_travels_icon_svg( 'phone', 20 ); ?>
            </span>
            <div>
              <div class="contact-label"><?php esc_html_e( 'Phone & WhatsApp', 'summit-travels' ); ?></div>
              <div class="contact-val"><a href="<?php echo esc_url( 'tel:' . $phone_tel ); ?>"><?php echo esc_html( $phone_display ); ?></a></div>
            </div>
          </li>
          <li class="contact-item">
            <span class="contact-icon" aria-hidden="true">
              <?php echo summit_travels_icon_svg( 'mail', 20 ); ?>
            </span>
            <div>
              <div class="contact-label"><?php esc_html_e( 'Email', 'summit-travels' ); ?></div>
              <div class="contact-val"><a href="<?php echo esc_url( 'mailto:' . $email_address ); ?>"><?php echo esc_html( $email_address ); ?></a></div>
            </div>
          </li>
          <li class="contact-item">
            <span class="contact-icon" aria-hidden="true">
              <?php echo summit_travels_icon_svg( 'map-pin', 20 ); ?>
            </span>
            <div>
              <div class="contact-label"><?php esc_html_e( 'Office Address', 'summit-travels' ); ?></div>
              <div class="contact-val"><?php echo esc_html( $address_full ); ?></div>
            </div>
          </li>
          <li class="contact-item">
            <span class="contact-icon" aria-hidden="true">
              <?php echo summit_travels_icon_svg( 'shield-check', 20 ); ?>
            </span>
            <div>
              <div class="contact-label"><?php esc_html_e( 'Economic Licence', 'summit-travels' ); ?></div>
              <div class="cred-value" style="color: var(--navy-900);"><?php echo esc_html( $licence_no . ' · ' . $company_legal ); ?></div>
            </div>
          </li>
        </ul>

        <a href="<?php echo esc_url( summit_travels_whatsapp_url( 'Hello Summit Travels, I would like to speak with a travel consultant.' ) ); ?>" class="btn btn-whatsapp" style="inline-size: 100%;" target="_blank" rel="noopener">
          <?php echo summit_travels_whatsapp_svg( 18 ); ?>
          <span><?php esc_html_e( 'Chat on WhatsApp Now', 'summit-travels' ); ?></span>
        </a>
      </div>

      <div class="contact-form-card">
        <h3 class="card-title"><?php esc_html_e( 'Send a Custom Travel Inquiry', 'summit-travels' ); ?></h3>
        <p class="card-text" style="margin-block-end: 1.15rem;"><?php esc_html_e( 'Tell us what you need and we will open WhatsApp with your details ready to send.', 'summit-travels' ); ?></p>

        <form id="contact-inquiry-form" novalidate>
          <div class="widget-form-grid">
            <div class="form-row-2">
              <div class="field">
                <label for="c-name"><?php esc_html_e( 'Full Name', 'summit-travels' ); ?></label>
                <input id="c-name" name="fullName" type="text" autocomplete="name" required>
                <span class="field-error" aria-live="polite"></span>
              </div>
              <div class="field">
                <label for="c-phone"><?php esc_html_e( 'Phone / WhatsApp', 'summit-travels' ); ?></label>
                <input id="c-phone" name="phone" type="tel" autocomplete="tel" required>
                <span class="field-error" aria-live="polite"></span>
              </div>
            </div>

            <div class="field">
              <label for="c-service"><?php esc_html_e( 'Service Needed', 'summit-travels' ); ?></label>
              <select id="c-service" name="service">
                <option value="Air Ticket Booking"><?php esc_html_e( 'Air Ticket Booking', 'summit-travels' ); ?></option>
                <option value="UAE Tourist Visa"><?php esc_html_e( 'UAE Tourist Visa', 'summit-travels' ); ?></option>
                <option value="A2A Visa Change"><?php esc_html_e( 'A2A Visa Change', 'summit-travels' ); ?></option>
                <option value="B2B Visa Change"><?php esc_html_e( 'B2B Visa Change', 'summit-travels' ); ?></option>
                <option value="Holiday Package from Dubai"><?php esc_html_e( 'Holiday Package from Dubai', 'summit-travels' ); ?></option>
                <option value="Desert Safari Dubai"><?php esc_html_e( 'Desert Safari Dubai', 'summit-travels' ); ?></option>
                <option value="Dubai & Abu Dhabi City Tour"><?php esc_html_e( 'Dubai & Abu Dhabi City Tour', 'summit-travels' ); ?></option>
              </select>
            </div>

            <div class="field">
              <label for="c-message"><?php esc_html_e( 'Travel Dates, Route & Guests', 'summit-travels' ); ?></label>
              <textarea id="c-message" name="message" placeholder="<?php esc_attr_e( 'Share your preferred dates, number of passengers, and any questions...', 'summit-travels' ); ?>" required></textarea>
              <span class="field-error" aria-live="polite"></span>
            </div>

            <button type="submit" class="btn btn-navy" style="inline-size: 100%;">
              <?php esc_html_e( 'Send Inquiry via WhatsApp', 'summit-travels' ); ?>
            </button>
          </div>
          <div id="contact-form-status" class="form-status" role="status" aria-live="polite" hidden></div>
        </form>
      </div>
    </div>
  </div>
</section>
