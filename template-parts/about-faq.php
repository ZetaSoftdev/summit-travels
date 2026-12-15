<?php
/**
 * TEMPLATE PART: ABOUT, OFFICIAL CREDENTIALS, BOOKING STEPS & FAQ
 *
 * @package SummitTravels
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$img_uri       = get_template_directory_uri() . '/assets/images/';
$company_legal = get_theme_mod( 'summit_company_legal', 'SUMMIT TRAVELS - L.L.C - S.P.C' );
$address_full  = get_theme_mod( 'summit_address_full', 'Al Danah, East 8, Abu Dhabi, UAE' );
$licence_no    = get_theme_mod( 'summit_licence_no', 'CN-6894647' );
$adcci_no      = get_theme_mod( 'summit_adcci_no', '8800165274' );
$about_eyebrow = get_theme_mod( 'summit_about_eyebrow', 'Who We Are' );
$about_title   = get_theme_mod( 'summit_about_title', 'Licensed in Abu Dhabi. Built on Personal Service.' );
$about_body    = get_theme_mod(
	'summit_about_body',
	'Led by Marc Kelly Quejada Morla in Al Danah, Abu Dhabi, Summit Travels - L.L.C - S.P.C is registered with the Abu Dhabi Department of Economic Development for Tourism Trips Organizing and Travel Tickets Selling. Whether you are flying home to the Philippines, bringing family to the UAE, or booking your next holiday from Dubai, you speak directly with a real travel specialist from quote to boarding.'
);
?>

<!-- 5. ABOUT & OFFICIAL CREDENTIALS -->
<section class="section section--navy" id="about">
  <div class="container about-grid">
    <div class="emblem-card">
      <img src="<?php echo esc_url( $img_uri . 'summit-logo-card.jpg' ); ?>" alt="<?php esc_attr_e( 'Summit Travels Official Emblem', 'summit-travels' ); ?>" width="619" height="626" loading="lazy">
      <div class="emblem-meta">
        <strong><?php echo esc_html( $company_legal ); ?></strong><br>
        <?php echo esc_html( $address_full ); ?>
      </div>
    </div>

    <div>
      <div class="section-eyebrow"><?php echo esc_html( $about_eyebrow ); ?></div>
      <h2 class="section-title"><?php echo esc_html( $about_title ); ?></h2>
      <p class="section-subtitle"><?php echo esc_html( $about_body ); ?></p>

      <div class="credentials-grid">
        <div class="cred-box">
          <div class="cred-label"><?php esc_html_e( 'Economic Licence No.', 'summit-travels' ); ?></div>
          <div class="cred-value"><?php echo esc_html( $licence_no ); ?></div>
        </div>
        <div class="cred-box">
          <div class="cred-label"><?php esc_html_e( 'ADCCI Membership', 'summit-travels' ); ?></div>
          <div class="cred-value"><?php echo esc_html( $adcci_no ); ?></div>
        </div>
        <div class="cred-box">
          <div class="cred-label"><?php esc_html_e( 'Licensed Activities', 'summit-travels' ); ?></div>
          <div class="cred-value"><?php esc_html_e( 'Tourism Trips & Travel Tickets', 'summit-travels' ); ?></div>
        </div>
        <div class="cred-box">
          <div class="cred-label"><?php esc_html_e( 'Head Office', 'summit-travels' ); ?></div>
          <div class="cred-value"><?php echo esc_html( $address_full ); ?></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 6. HOW IT WORKS & FAQ -->
<section class="section section--soft" id="faq">
  <div class="container">
    <div class="section-header">
      <div>
        <div class="section-eyebrow"><?php esc_html_e( 'Simple Booking Flow', 'summit-travels' ); ?></div>
        <h2 class="section-title"><?php esc_html_e( 'How Booking With Us Works', 'summit-travels' ); ?></h2>
        <p class="section-subtitle">
          <?php esc_html_e( 'Fast, transparent assistance over WhatsApp with custom options matched to your exact travel dates.', 'summit-travels' ); ?>
        </p>
      </div>
    </div>

    <div class="steps-grid">
      <div class="step-card">
        <div class="step-head">
          <span class="step-icon" aria-hidden="true">
            <?php echo summit_travels_icon_svg( 'message-square', 20 ); ?>
          </span>
          <span class="step-label"><?php esc_html_e( 'Step 01', 'summit-travels' ); ?></span>
        </div>
        <h3 class="card-title"><?php esc_html_e( 'Share Your Travel Need', 'summit-travels' ); ?></h3>
        <p class="card-text"><?php esc_html_e( 'Pick your route, UAE visa service, city tour, or holiday destination using our quick form or WhatsApp.', 'summit-travels' ); ?></p>
      </div>
      <div class="step-card">
        <div class="step-head">
          <span class="step-icon" aria-hidden="true">
            <?php echo summit_travels_icon_svg( 'calendar-check', 20 ); ?>
          </span>
          <span class="step-label"><?php esc_html_e( 'Step 02', 'summit-travels' ); ?></span>
        </div>
        <h3 class="card-title"><?php esc_html_e( 'Receive Tailored Options', 'summit-travels' ); ?></h3>
        <p class="card-text"><?php esc_html_e( 'We check live availability and reply directly with the best flight schedules, visa steps, or itinerary options.', 'summit-travels' ); ?></p>
      </div>
      <div class="step-card">
        <div class="step-head">
          <span class="step-icon" aria-hidden="true">
            <?php echo summit_travels_icon_svg( 'plane-takeoff', 20 ); ?>
          </span>
          <span class="step-label"><?php esc_html_e( 'Step 03', 'summit-travels' ); ?></span>
        </div>
        <h3 class="card-title"><?php esc_html_e( 'Confirm & Travel Smoothly', 'summit-travels' ); ?></h3>
        <p class="card-text"><?php esc_html_e( 'Once you choose your preferred option, we finalize your tickets, visa documents, or tour schedule.', 'summit-travels' ); ?></p>
      </div>
    </div>

    <div class="section-header" style="margin-block-end: 1.5rem;">
      <div>
        <div class="section-eyebrow"><?php esc_html_e( 'Frequently Asked', 'summit-travels' ); ?></div>
        <h2 class="section-title"><?php esc_html_e( 'Travel Questions', 'summit-travels' ); ?></h2>
      </div>
    </div>

    <div class="faq-list">
      <details class="faq-item" name="faq" open>
        <summary><?php esc_html_e( 'Why are package or ticket prices not listed directly on the website?', 'summit-travels' ); ?></summary>
        <p class="faq-answer">
          <?php esc_html_e( 'Airfares, seasonal holiday hotels, and visa requirements change daily depending on your travel dates and departure city. Send us your preferred dates on WhatsApp and we will share accurate, up-to-date options for your trip.', 'summit-travels' ); ?>
        </p>
      </details>
      <details class="faq-item" name="faq">
        <summary><?php esc_html_e( 'Which Philippines to UAE flight routes do you arrange?', 'summit-travels' ); ?></summary>
        <p class="faq-answer">
          <?php esc_html_e( 'We book flights across Emirates, Cebu Pacific, Etihad Airways, and Philippine Airlines covering Manila, Cebu, Clark, Davao, and GenSan to Dubai and Abu Dhabi, as well as worldwide destinations.', 'summit-travels' ); ?>
        </p>
      </details>
      <details class="faq-item" name="faq">
        <summary><?php esc_html_e( 'What is the difference between A2A and B2B UAE visa change?', 'summit-travels' ); ?></summary>
        <p class="faq-answer">
          <?php esc_html_e( 'A2A (Airport-to-Airport) uses a return flight for same-day exit and re-entry, while B2B (Bus-to-Bus) coordinates your border crossing by coach. Message us your current visa status and we will advise the right option for you.', 'summit-travels' ); ?>
        </p>
      </details>
      <details class="faq-item" name="faq">
        <summary><?php esc_html_e( 'Are your holiday packages only from Dubai, or can Abu Dhabi residents join?', 'summit-travels' ); ?></summary>
        <p class="faq-answer">
          <?php esc_html_e( 'Both Dubai and Abu Dhabi residents can book our Georgia, Armenia, Kazakhstan, and Azerbaijan holiday packages. We also assist with transport or flight timing to match your schedule.', 'summit-travels' ); ?>
        </p>
      </details>
    </div>
  </div>
</section>
