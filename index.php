<?php
/**
 * SUMMIT TRAVELS FALLBACK INDEX TEMPLATE
 *
 * @package SummitTravels
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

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
      <?php the_posts_pagination(); ?>
    </div>
  <?php else : ?>
    <div class="section-header">
      <div>
        <h1 class="section-title"><?php esc_html_e( 'No Posts Found', 'summit-travels' ); ?></h1>
        <p class="section-subtitle"><?php esc_html_e( 'Nothing has been published here yet.', 'summit-travels' ); ?></p>
      </div>
    </div>
  <?php endif; ?>
</main>

<?php
get_footer();
