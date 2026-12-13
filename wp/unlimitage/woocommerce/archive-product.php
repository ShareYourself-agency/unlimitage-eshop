<?php
/** Výpis produktů: obchod, kategorie, značka, hledání. */
defined('ABSPATH') || exit;
get_header();
$term = is_product_taxonomy() ? get_queried_object() : null;
$title = is_search() ? 'Hledání: ' . get_search_query() : ($term ? $term->name : 'Nově naskladněno');
$desc = $term && $term->description ? $term->description : 'Každý kousek je jen jeden a ke každému dostanete záruku originality.';
$orderby = isset($_GET['orderby']) ? wc_clean(wp_unslash($_GET['orderby'])) : 'date';
$base = $term ? get_term_link($term) : unl_url('shop');
$brands_parent = unl_brands_parent();
$is_brand = $term && (int) $term->parent === $brands_parent;
$gender = [['Vše', unl_url('shop'), !$term || $is_brand], ['Dámské', unl_url('damske'), false], ['Pánské', unl_url('panske'), false]];
if ($term && !$is_brand) {
    $anc = array_merge([$term->term_id], get_ancestors($term->term_id, 'product_cat'));
    foreach (['damska-moda' => 1, 'panska-moda' => 2] as $slug => $i) { $t = get_term_by('slug', $slug, 'product_cat'); if ($t && in_array($t->term_id, $anc)) { $gender[$i][2] = true; $gender[0][2] = false; } }
}
?>
<main>
<div class="crumb sn"><a href="<?php echo esc_url(home_url('/')); ?>">Úvod</a> / <?php echo esc_html($title); ?></div>
<section class="ct" style="padding-top:44px"><h1><?php echo esc_html($title); ?></h1><p><?php echo wp_kses_post($desc); ?></p></section>
<div class="flt">
  <div id="g"><?php foreach ($gender as $g) : ?><a class="<?php echo $g[2] ? 'on' : ''; ?>" href="<?php echo esc_url($g[1]); ?>"><?php echo esc_html($g[0]); ?></a><?php endforeach; ?></div>
  <div id="f"><a class="<?php echo $is_brand ? '' : 'on'; ?>" href="<?php echo esc_url(unl_url('shop')); ?>">Všechny značky</a><?php foreach (unl_brand_list(7) as $b) : ?><a class="<?php echo ($term && $term->term_id === $b->term_id) ? 'on' : ''; ?>" href="<?php echo esc_url(get_term_link($b)); ?>"><?php echo esc_html($b->name); ?></a><?php endforeach; ?></div>
  <div id="s"><span>Řadit</span><?php foreach (['date' => 'Nejnovější', 'price' => 'Od nejlevnějšího', 'price-desc' => 'Od nejdražšího'] as $k => $l) : ?><a class="<?php echo $orderby === $k ? 'on' : ''; ?>" href="<?php echo esc_url(add_query_arg('orderby', $k, remove_query_arg('paged'))); ?>" rel="nofollow"><?php echo esc_html($l); ?></a><?php endforeach; ?></div>
</div>
<?php if (woocommerce_product_loop()) : ?>
<div class="sel" id="grid">
<?php while (have_posts()) : the_post(); echo unl_card(wc_get_product(get_the_ID())); endwhile; ?>
</div>
<?php $pg = paginate_links(['prev_text' => '←', 'next_text' => '→', 'type' => 'plain']); if ($pg) echo '<nav class="pg" aria-label="Stránkování">' . $pg . '</nav>'; ?>
<?php else : ?>
<p class="empty">V této kategorii teď nic nemáme. <a class="ul" href="<?php echo esc_url(unl_url('zakazka')); ?>">Kousek vám seženeme na zakázku.</a></p>
<?php endif; ?>
</main>
<?php get_footer();
