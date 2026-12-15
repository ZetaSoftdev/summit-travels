<?php
/**
 * SUMMIT TRAVELS SINGLE ARTICLE TEMPLATE
 *
 * @package SummitTravels
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main class="single-post-container">
  <?php
  while ( have_posts() ) :
    the_post();
    $categories = get_the_category();
    ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
      <header class="single-post-header">
        <div class="post-meta" style="margin-block-end: 0.75rem;">
          <?php
          if ( ! empty( $categories ) ) {
            echo '<a href="' . esc_url( get_category_link( $categories[0]->term_id ) ) . '">' . esc_html( $categories[0]->name ) . '</a> · ';
          }
          echo esc_html( get_the_date( 'F j, Y' ) );
          ?>
        </div>

        <h1 class="single-post-title"><?php the_title(); ?></h1>

        <div class="single-post-meta">
          <span><?php esc_html_e( 'By', 'summit-travels' ); ?> <strong><?php the_author(); ?></strong></span>
          <span>&bull;</span>
          <span><?php echo esc_html( get_comments_number() . ' ' . __( 'Comments', 'summit-travels' ) ); ?></span>
        </div>
      </header>

      <?php if ( has_post_thumbnail() ) : ?>
        <div class="single-post-thumbnail">
          <?php the_post_thumbnail( 'large', array( 'style' => 'width: 100%; height: auto;' ) ); ?>
        </div>
      <?php endif; ?>

      <div class="single-post-content">
        <?php
        the_content();

        wp_link_pages( array(
          'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'summit-travels' ),
          'after'  => '</div>',
        ) );
        ?>
      </div>

      <footer class="single-post-footer">
        <?php if ( has_tag() ) : ?>
          <div class="post-tags">
            <strong style="color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase;"><?php esc_html_e( 'Tags:', 'summit-travels' ); ?></strong>
            <?php the_tags( '', ' ', '' ); ?>
          </div>
        <?php endif; ?>

        <div class="post-navigation">
          <div><?php previous_post_link( '%link', '&larr; %title' ); ?></div>
          <div><?php next_post_link( '%link', '%title &rarr;' ); ?></div>
        </div>
      </footer>
    </article>
  <?php endwhile; ?>
</main>

<?php
get_footer();
