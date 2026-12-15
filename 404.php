<?php
/**
 * SUMMIT TRAVELS 404 PAGE TEMPLATE
 *
 * @package SummitTravels
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main class="container section not-found-wrap">
  <div>
    <div class="not-found-code">404</div>
    <h1 class="section-title" style="margin-block: 1rem 0.75rem;"><?php esc_html_e( 'Page Not Found', 'summit-travels' ); ?></h1>
    <p class="section-subtitle" style="margin-inline: auto; margin-block-end: 2rem;">
      <?php esc_html_e( 'The page you are looking for may have moved or does not exist.', 'summit-travels' ); ?>
    </p>
    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn-gold">
      <?php esc_html_e( 'Back to Home', 'summit-travels' ); ?>
    </a>
  </div>
</main>

<?php
get_footer();
