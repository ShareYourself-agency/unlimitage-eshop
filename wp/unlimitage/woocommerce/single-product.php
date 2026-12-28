<?php
/** Detail produktu. */
defined('ABSPATH') || exit;
get_header();
while (have_posts()) : the_post();
$product = wc_get_product(get_the_ID());
$id = $product->get_id();
$brand = unl_brand($id);
$images = array_filter(array_merge([$product->get_image_id()], $product->get_gallery_image_ids()));
$stav_map = ['nove' => 'Nové, nenošené', 'jako-nove' => 'Jako nové', 'velmi-dobry' => 'Velmi dobrý', 'dobry' => 'Dobrý'];
$stav = get_post_meta($id, '_unl_stav', true);
$parts_all = ['dustbag' => 'Prachový sáček', 'krabice' => 'Krabice', 'certifikat' => 'Certifikát pravosti', 'uctenka' => 'Účtenka', 'popruh' => 'Popruh', 'zamek' => 'Zámek a klíčky'];
$parts = get_post_meta($id, '_unl_soucasti', true);
?>
<main>
<div class="crumb sn"><a href="<?php echo esc_url(home_url('/')); ?>">Úvod</a> / <?php if ($brand) : ?><a href="<?php echo esc_url(get_term_link($brand)); ?>"><?php echo esc_html($brand->name); ?></a> / <?php endif; echo esc_html(unl_model($product, $brand)); ?></div>
<section class="pd">
  <div class="gal">
    <div class="big real"><span class="tgs"><?php echo unl_tags($product); ?></span><?php if ($images) echo wp_get_attachment_image($images[0], unl_size($images[0], 'unl-large'), false, ['id' => 'big', 'alt' => $product->get_name(), 'fetchpriority' => 'high']); else echo wc_placeholder_img('unl-large'); ?></div>
    <?php if (count($images) > 1) : ?>
    <div class="th" id="th"><?php foreach ($images as $i => $img) : $full = wp_get_attachment_image_url($img, unl_size($img, 'unl-large')); ?><button type="button" class="real<?php echo $i ? '' : ' on'; ?>" data-full="<?php echo esc_url($full); ?>"><?php echo wp_get_attachment_image($img, 'thumbnail', false, ['alt' => 'Fotka ' . ($i + 1)]); ?></button><?php endforeach; ?></div>
    <p class="gn sn">Aktuální fotografie pořízené v butiku</p>
    <?php endif; ?>
  </div>
  <div class="inf">
    <?php if ($brand) : ?><a class="br sn" href="<?php echo esc_url(get_term_link($brand)); ?>"><?php echo esc_html($brand->name); ?></a><?php endif; ?>
    <h1><?php echo esc_html(unl_model($product, $brand)); ?></h1>
    <div class="pr"><?php echo $product->get_price_html(); ?></div>
    <div class="act sn"><button type="button" class="hl" data-fav="<?php echo (int) $id; ?>"><?php echo unl_heart_svg(); ?><span>Do oblíbených</span></button><?php if ($product->is_in_stock()) : ?><button type="button" data-watch="<?php echo (int) $id; ?>" data-price="<?php echo esc_attr($product->get_price()); ?>"><svg class="i" viewBox="0 0 24 24"><path d="M6 16V11a6 6 0 0 1 12 0v5l1.500 2h-15L6 16z"/><path d="M10 20a2 2 0 0 0 4 0"/></svg><span>Hlídat slevu</span></button><?php endif; ?></div>
    <dl class="meta">
      <?php $desc = unl_description($product); if ($stav && isset($stav_map[$stav])) : ?><dt>Stav</dt><dd><?php echo esc_html($stav_map[$stav]); ?></dd><?php elseif ($desc['stav'] !== '') : ?><dt>Stav</dt><dd><?php echo esc_html($desc['stav']); ?></dd><?php endif; ?>
      <dt>Pravost</dt><dd>100% originál se zárukou originality</dd>
      <?php if (is_array($parts) && $parts) : ?><dt>Součástí</dt><dd class="inc"><?php foreach ($parts_all as $k => $l) : ?><span<?php echo in_array($k, $parts, true) ? '' : ' class="no"'; ?>><?php echo esc_html($l); ?></span><?php endforeach; ?></dd><?php endif; ?>
      <dt>Dostupnost</dt><dd><?php echo $product->is_in_stock() ? 'Skladem v butiku Na Příkopě' : 'Prodáno'; ?></dd>
    </dl>
    <div class="cta"><?php if ($product->is_in_stock() && $product->is_purchasable()) : ?><a class="dsc fill" href="<?php echo esc_url($product->add_to_cart_url()); ?>" data-add="<?php echo (int) $id; ?>">Přidat do košíku</a><?php else : ?><a class="dsc fill" href="<?php echo esc_url(unl_url('zakazka')); ?>">Sehnat podobný kousek</a><?php endif; ?><a class="dsc" href="<?php echo esc_url(UNL_IG); ?>" target="_blank" rel="noopener">Zeptat se na Instagramu</a></div>
    <p class="wa">Odpovídáme i na <a class="ul" href="<?php echo esc_url(UNL_WA); ?>" target="_blank" rel="noopener">WhatsAppu</a> a rádi vám kousek připravíme <a class="ul nw" href="<?php echo esc_url(unl_url('butik')); ?>">k&nbsp;vyzkoušení v&nbsp;butiku</a>.</p>
    <?php if ($desc['html'] !== '' || $desc['specs']) : ?>
    <div class="acc on"><button type="button">Popis<i>+</i></button><div class="bd"><?php echo wp_kses_post($desc['html']); ?><?php if ($desc['specs']) : ?><dl class="spec"><?php foreach ($desc['specs'] as $k => $v) : ?><div><dt><?php echo esc_html($k); ?></dt><dd><?php echo esc_html($v); ?></dd></div><?php endforeach; ?></dl><?php endif; ?></div></div>
    <?php endif; ?>
    <div class="acc"><button type="button">Doprava a platba<i>+</i></button><div class="bd"><p>Pojištěná doprava zdarma, odesíláme do 24 hodin, nebo si kousek převezmete v butiku. Platit můžete bankovním převodem, kartou, Apple Pay, Google Pay nebo hotově.</p><span class="certs pay"><img src="<?php echo UNL_IMG; ?>pay-applepay.png" alt="Apple Pay" width="389" height="160" loading="lazy"><img src="<?php echo UNL_IMG; ?>pay-mastercard.png" alt="Mastercard" width="300" height="233" loading="lazy"></span></div></div>
    <div class="acc"><button type="button">Záruka originality<i>+</i></button><div class="bd"><p>Garantujeme originalitu. Ke každému produktu dostanete certifikát pravosti Entrupy nebo Legit App.</p><span class="certs"><img src="<?php echo UNL_IMG; ?>entrupy-dark.png" alt="Entrupy" width="294" height="78" loading="lazy"><img src="<?php echo UNL_IMG; ?>legitapp-dark.png" alt="Legit App" width="506" height="99" loading="lazy"></span></div></div>
  </div>
</section>
<?php /* Doporučujeme jen kousky, které jsou skladem: nejdřív od stejné značky, zbytek doplníme nejnovějšími. */
$rel_args = ['status' => 'publish', 'stock_status' => 'instock', 'limit' => 4, 'exclude' => [$id], 'orderby' => 'date', 'order' => 'DESC'];
$rel = $brand ? wc_get_products($rel_args + ['category' => [$brand->slug]]) : [];
if (count($rel) < 4) {
    $have = array_merge([$id], array_map(function ($r) { return $r->get_id(); }, $rel));
    $rel = array_merge($rel, wc_get_products(['limit' => 4 - count($rel), 'exclude' => $have] + $rel_args));
}
if ($rel) : ?>
<section class="ct"><h2 class="rv">Mohlo by se vám líbit</h2></section>
<div class="sel"><?php foreach ($rel as $r) echo unl_card($r); ?></div>
<?php endif; ?>
</main>
<?php endwhile;
get_footer();
