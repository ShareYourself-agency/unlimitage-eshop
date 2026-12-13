<?php
defined('ABSPATH') || exit;
get_header(); ?>
<main><div class="wrap">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>
  <h1><?php the_title(); ?></h1>
  <?php the_content(); ?>
<?php endwhile; else : ?>
  <p class="empty">Tady zatím nic není.</p>
<?php endif; ?>
</div></main>
<?php get_footer();
