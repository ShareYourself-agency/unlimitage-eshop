<?php
defined('ABSPATH') || exit;
$unl_part = get_template_directory() . '/parts/' . unl_page_key() . '.php';
$unl_wide = function_exists('is_cart') && (is_cart() || is_checkout() || is_account_page());
get_header(); ?>
<main>
<?php if (file_exists($unl_part)) : include $unl_part; else : ?>
<div class="wrap<?php echo $unl_wide ? ' wide' : ''; ?>">
<?php while (have_posts()) : the_post(); ?>
  <h1><?php the_title(); ?></h1>
  <?php the_content(); ?>
<?php endwhile; ?>
</div>
<?php endif; ?>
</main>
<?php get_footer();
