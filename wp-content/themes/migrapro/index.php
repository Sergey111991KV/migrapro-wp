<?php
/**
 * Fallback for non-front pages (menu destinations).
 *
 * @package Migrapro
 */

declare(strict_types=1);

get_header();
?>
<main id="content" class="site-main inner-page">
  <div class="container">
    <?php if (have_posts()) : ?>
      <?php while (have_posts()) : the_post(); ?>
        <h1><?php the_title(); ?></h1>
        <div class="inner-page__body"><?php the_content(); ?></div>
      <?php endwhile; ?>
    <?php endif; ?>
  </div>
</main>
<?php
get_footer();
