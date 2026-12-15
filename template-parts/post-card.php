<?php
/**
 * TEMPLATE PART: SHARED BLOG POST CARD
 *
 * @package SummitTravels
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$categories = get_the_category();
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
  <?php if ( has_post_thumbnail() ) : ?>
    <div class="post-thumbnail">
      <a href="<?php the_permalink(); ?>">
        <?php the_post_thumbnail( 'blog-thumb' ); ?>
      </a>
    </div>
  <?php endif; ?>

  <div class="post-card-content">
    <div class="post-meta">
      <?php
      if ( ! empty( $categories ) ) {
        echo esc_html( $categories[0]->name ) . ' · ';
      }
      echo esc_html( get_the_date( 'M j, Y' ) );
      ?>
    </div>

    <h2 class="post-card-title">
      <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
    </h2>

    <div class="post-card-excerpt">
      <?php echo esc_html( wp_trim_words( get_the_excerpt(), 22, '...' ) ); ?>
    </div>

    <a href="<?php the_permalink(); ?>" class="btn btn-outline-navy" style="align-self: flex-start; margin-block-start: auto; font-size: 0.85rem; padding: 0.5rem 1rem;">
      <?php esc_html_e( 'Read Article', 'summit-travels' ); ?> &rarr;
    </a>
  </div>
</article>
