<?php
defined('ABSPATH') || exit;
$unl_key = unl_page_key();
$unl_part = get_template_directory() . '/parts/' . $unl_key . '.php';
$unl_shop = in_array($unl_key, ['kosik', 'pokladna', 'dekujeme'], true);
$unl_account = function_exists('is_account_page') && is_account_page();
get_header(); ?>
<main>
<?php if (file_exists($unl_part)) : include $unl_part;
elseif ($unl_shop) :
    $step = ['kosik' => 0, 'pokladna' => 1, 'dekujeme' => 2][$unl_key]; ?>
<ol class="stp sn"><?php foreach (['Košík', 'Objednávka', 'Hotovo'] as $i => $t) : ?><li<?php echo $i <= $step ? ' class="on"' : ''; ?>><i><?php echo $i + 1; ?></i><?php echo esc_html($t); ?></li><?php endforeach; ?></ol>
<?php if ($unl_key !== 'dekujeme') : ?><section class="kh"><h1><?php echo $unl_key === 'kosik' ? 'Váš košík' : 'Objednávka'; ?></h1></section><?php endif; ?>
<?php /* Košík a pokladnu vykreslujeme přímo, nezávisle na tom, čím je stránka v administraci postavená. */ ?>
<div class="shopwrap"><?php echo do_shortcode($unl_key === 'kosik' ? '[woocommerce_cart]' : '[woocommerce_checkout]'); ?></div>
<?php if ($unl_key === 'kosik') : ?>
<div class="tr">
  <div class="rv"><h4>Záruka originality</h4><p>Ke každému kousku dostanete certifikát pravosti Entrupy nebo Legit App.</p></div>
  <div class="rv"><h4>Pojištěná doprava zdarma</h4><p>Odesíláme do 24 hodin, nebo si kousek převezmete v butiku.</p></div>
  <div class="rv"><h4>Potřebujete poradit?</h4><p>Napište nám na <a class="ul" href="<?php echo esc_url(UNL_IG); ?>" target="_blank" rel="noopener">Instagram</a> nebo <a class="ul" href="<?php echo esc_url(UNL_WA); ?>" target="_blank" rel="noopener">WhatsApp</a>.</p></div>
</div>
<?php endif; ?>
<?php else : ?>
<div class="wrap<?php echo $unl_account ? ' wide' : ''; ?>">
<?php while (have_posts()) : the_post(); ?>
  <h1><?php the_title(); ?></h1>
  <?php the_content(); ?>
<?php endwhile; ?>
</div>
<?php endif; ?>
</main>
<?php get_footer();
