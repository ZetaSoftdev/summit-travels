<?php
/**
 * SUMMIT TRAVELS BLOG HOME TEMPLATE (POSTS ARCHIVE)
 *
 * @package SummitTravels
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<header class="blog-hero-header">
  <div class="container">
    <div class="section-eyebrow" style="color: var(--gold-400);"><?php esc_html_e( 'Travel Guides', 'summit-travels' ); ?></div>
    <h1 class="section-title"><?php esc_html_e( 'Summit Travels Journal', 'summit-travels' ); ?></h1>
    <p class="section-subtitle">
      <?php esc_html_e( 'UAE visa updates, holiday itineraries from Dubai, and flight tips from our Abu Dhabi desk.', 'summit-travels' ); ?>
    </p>
  </div>
</header>

<main class="container section">
  <?php if ( have_posts() ) : ?>
    <div class="posts-grid">
      <?php
      while ( have_posts() ) :
        the_post();
        get_template_part( 'template-parts/post-card' );
      endwhile;
      ?>
    </div>

    <div class="pagination-wrapper" style="margin-block-start: 3rem; text-align: center;">
      <?php
      echo wp_kses_post(
        paginate_links( array(
          'prev_text' => esc_html__( '← Previous', 'summit-travels' ),
          'next_text' => esc_html__( 'Next →', 'summit-travels' ),
        ) )
      );
      ?>
    </div>
  <?php else : ?>
    <div style="text-align: center; padding-block: 3rem;">
      <h2 class="section-title"><?php esc_html_e( 'No Articles Published Yet', 'summit-travels' ); ?></h2>
      <p class="section-subtitle" style="margin-inline: auto; margin-block-start: 0.75rem;">
        <?php esc_html_e( 'Publish your first travel guide in WordPress Admin under Posts.', 'summit-travels' ); ?>
      </p>
    </div>
  <?php endif; ?>
</main>

<?php
get_footer();
