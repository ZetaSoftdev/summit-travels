<?php
/**
 * SUMMIT TRAVELS STANDARD PAGE TEMPLATE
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
    ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
      <header class="single-post-header">
        <h1 class="single-post-title"><?php the_title(); ?></h1>
      </header>

      <div class="single-post-content">
        <?php the_content(); ?>
      </div>
    </article>
  <?php endwhile; ?>
</main>

<?php
get_footer();
