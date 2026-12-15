<?php
/**
 * SUMMIT TRAVELS ARCHIVE TEMPLATE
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
    <h1 class="section-title"><?php the_archive_title(); ?></h1>
    <?php if ( get_the_archive_description() ) : ?>
      <div class="section-subtitle"><?php the_archive_description(); ?></div>
    <?php endif; ?>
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
      <?php the_posts_pagination(); ?>
    </div>
  <?php else : ?>
    <p style="text-align: center; color: var(--text-muted);"><?php esc_html_e( 'No posts found in this archive.', 'summit-travels' ); ?></p>
  <?php endif; ?>
</main>

<?php
get_footer();
