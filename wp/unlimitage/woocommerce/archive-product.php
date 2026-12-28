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
$st = unl_filter_state();
/* Stránka kategorie nebo značky se do filtru promítne jako předvybraná volba. */
$is_root = false;
if ($term && !$is_brand) {
    $anc = array_merge([$term->term_id], get_ancestors($term->term_id, 'product_cat'));
    foreach (['damske' => 'damska-moda', 'panske' => 'panska-moda'] as $key => $slug) { $r = get_term_by('slug', $slug, 'product_cat'); if ($r && in_array($r->term_id, $anc)) { if (!$st['pro']) $st['pro'] = $key; if ($r->term_id === $term->term_id) $is_root = true; } }
}
if ($is_brand && !in_array($term->slug, $st['znacka'], true)) $st['znacka'][] = $term->slug;
$action = ($term && !$is_brand && !$is_root) ? get_term_link($term) : unl_url('shop');
$extra = is_search() ? ['s' => get_search_query(), 'post_type' => 'product'] : [];
if (isset($_GET['orderby'])) $extra['orderby'] = $orderby;
$url = function ($change = []) use ($st, $action, $extra) {
    $a = array_filter(array_merge($st, $extra, $change));
    return $a ? add_query_arg(urlencode_deep($a), $action) : $action;
};
$counts = unl_typ_counts();
$types = [];
foreach (unl_typ_labels() as $slug => $label) { if (!empty($counts[$slug]) || $st['typ'] === $slug) $types[$slug] = $label; }
$all = $brands_parent ? get_terms(['taxonomy' => 'product_cat', 'parent' => $brands_parent, 'hide_empty' => true, 'orderby' => 'name']) : [];
if (is_wp_error($all)) $all = [];
$bname = []; foreach ($all as $b) $bname[$b->slug] = $b->name;
$steps = unl_price_steps(); $last = count($steps) - 1;
$i_od = 0; $i_do = $last;
foreach ($steps as $i => $v) { if ($i < $last && $v <= $st['cena_od']) $i_od = $i; }
if ($st['cena_do']) { for ($i = $last - 1; $i >= 0; $i--) { if ($steps[$i] >= $st['cena_do']) $i_do = $i; } }
$plabels = array_map('unl_price_label', array_slice($steps, 0, $last));
/* Aktivní volby jako štítky, které jdou jedním klepnutím zrušit. */
$chips = [];
if ($st['pro']) $chips[] = [$st['pro'] === 'damske' ? 'Dámské' : 'Pánské', $url(['pro' => ''])];
if ($st['typ']) $chips[] = [unl_typ_labels()[$st['typ']], $url(['typ' => ''])];
foreach ($st['znacka'] as $z) $chips[] = [isset($bname[$z]) ? $bname[$z] : $z, $url(['znacka' => array_values(array_diff($st['znacka'], [$z]))])];
if ($st['cena_od'] || $st['cena_do']) $chips[] = [$st['cena_do'] ? unl_price_label($st['cena_od']) . ' – ' . unl_price_label($st['cena_do']) : 'od ' . unl_price_label($st['cena_od']), $url(['cena_od' => 0, 'cena_do' => 0])];
if ($st['sklad']) $chips[] = ['Jen skladem', $url(['sklad' => 0])];
$total = (int) $GLOBALS['wp_query']->found_posts;
$sorts = ['date' => 'Nejnovější', 'price' => 'Od nejlevnějšího', 'price-desc' => 'Od nejdražšího'];
if ($is_brand && count($st['znacka']) > 1) $title = 'Výběr značek';
?>
<main>
<div class="crumb sn"><a href="<?php echo esc_url(home_url('/')); ?>">Úvod</a> / <?php echo esc_html($title); ?></div>
<section class="ct" style="padding-top:44px"><h1><?php echo esc_html($title); ?></h1><p><?php echo wp_kses_post($desc); ?></p></section>
<div class="fbar">
  <button type="button" class="fbtn" data-fp aria-controls="fp"><svg width="16" height="12" viewBox="0 0 16 12" aria-hidden="true"><path d="M0 2h16M0 10h16" stroke="currentColor" fill="none"/><circle cx="5" cy="2" r="2" fill="var(--bg)" stroke="currentColor"/><circle cx="11" cy="10" r="2" fill="var(--bg)" stroke="currentColor"/></svg>Filtr<?php if ($chips) echo ' <b>' . count($chips) . '</b>'; ?></button>
  <span class="fcnt"><?php echo esc_html(unl_kousky($total)); ?></span>
  <label class="fsort"><span>Řadit</span><select aria-label="Řazení" data-sort><?php foreach ($sorts as $key => $l) : ?><option value="<?php echo esc_url($url(['orderby' => $key])); ?>"<?php selected($orderby, $key); ?>><?php echo esc_html($l); ?></option><?php endforeach; ?></select></label>
</div>
<?php if ($types) : ?><nav class="ftyp" aria-label="Typ kousku"><?php foreach ($types as $slug => $label) : ?><a class="<?php echo $st['typ'] === $slug ? 'on' : ''; ?>" href="<?php echo esc_url($url(['typ' => $st['typ'] === $slug ? '' : $slug])); ?>"><?php echo esc_html($label); ?></a><?php endforeach; ?></nav><?php endif; ?>
<?php if ($chips) : ?><div class="fchips"><?php foreach ($chips as $c) : ?><a href="<?php echo esc_url($c[1]); ?>" rel="nofollow" aria-label="Zrušit filtr <?php echo esc_attr($c[0]); ?>"><?php echo esc_html($c[0]); ?><i aria-hidden="true">×</i></a><?php endforeach; ?><?php if (count($chips) > 1) : ?><a class="all" href="<?php echo esc_url(unl_url('shop')); ?>">Zrušit vše</a><?php endif; ?></div><?php endif; ?>

<div class="fpo" data-fp-close></div>
<aside class="fp" id="fp" aria-label="Filtr" aria-hidden="true">
<form method="get" action="<?php echo esc_url($action); ?>">
  <header><h2>Filtr</h2><button type="button" data-fp-close aria-label="Zavřít">×</button></header>
  <div class="fps">
    <?php foreach ($extra as $key => $v) : ?><input type="hidden" name="<?php echo esc_attr($key); ?>" value="<?php echo esc_attr($v); ?>"><?php endforeach; ?>
    <details open><summary>Pro koho</summary><div class="opt">
      <?php foreach (['' => 'Vše', 'damske' => 'Dámské', 'panske' => 'Pánské'] as $key => $l) : ?><label><input type="radio" name="pro" value="<?php echo esc_attr($key); ?>"<?php checked($st['pro'], $key); ?>><span><?php echo esc_html($l); ?></span></label><?php endforeach; ?>
    </div></details>
    <?php if ($types) : ?><details open><summary>Typ</summary><div class="opt">
      <label><input type="radio" name="typ" value=""<?php checked($st['typ'], ''); ?>><span>Vše</span></label>
      <?php foreach ($types as $slug => $label) : ?><label><input type="radio" name="typ" value="<?php echo esc_attr($slug); ?>"<?php checked($st['typ'], $slug); ?>><span><?php echo esc_html($label); ?></span></label><?php endforeach; ?>
    </div></details><?php endif; ?>
    <details open><summary>Cena</summary>
      <div id="p" data-steps="<?php echo esc_attr(wp_json_encode(array_slice($steps, 0, $last))); ?>" data-labels="<?php echo esc_attr(wp_json_encode($plabels)); ?>"><output></output><div class="rng"><i></i><input type="range" min="0" max="<?php echo (int) $last; ?>" step="1" value="<?php echo (int) $i_od; ?>" aria-label="Cena od"><input type="range" min="0" max="<?php echo (int) $last; ?>" step="1" value="<?php echo (int) $i_do; ?>" aria-label="Cena do"></div><input type="hidden" name="cena_od" value="<?php echo $st['cena_od'] ? (int) $st['cena_od'] : ''; ?>"><input type="hidden" name="cena_do" value="<?php echo $st['cena_do'] ? (int) $st['cena_do'] : ''; ?>"></div>
    </details>
    <?php if ($all) : ?><details<?php echo $st['znacka'] ? ' open' : ''; ?>><summary>Značka<?php if ($st['znacka']) echo ' <b>' . count($st['znacka']) . '</b>'; ?></summary>
      <input type="search" class="bq" placeholder="Hledat značku" aria-label="Hledat značku">
      <div class="opt col"><?php foreach ($all as $b) : ?><label><input type="checkbox" name="znacka[]" value="<?php echo esc_attr($b->slug); ?>"<?php checked(in_array($b->slug, $st['znacka'], true)); ?>><span><?php echo esc_html($b->name); ?></span><em><?php echo (int) $b->count; ?></em></label><?php endforeach; ?></div>
    </details><?php endif; ?>
    <details open><summary>Dostupnost</summary><div class="opt"><label><input type="checkbox" name="sklad" value="1"<?php checked($st['sklad'], 1); ?>><span>Jen kousky skladem</span></label></div></details>
  </div>
  <footer><a href="<?php echo esc_url(unl_url('shop')); ?>">Zrušit vše</a><button type="submit">Zobrazit kousky</button></footer>
</form>
</aside>
<?php if (woocommerce_product_loop()) : ?>
<div class="sel" id="grid">
<?php while (have_posts()) : the_post(); echo unl_card(wc_get_product(get_the_ID())); endwhile; ?>
</div>
<?php $pg = paginate_links(['prev_text' => '←', 'next_text' => '→', 'type' => 'plain']); if ($pg) echo '<nav class="pg" aria-label="Stránkování">' . $pg . '</nav>'; ?>
<?php else : ?>
<p class="empty">Tomuto výběru teď nic neodpovídá. <a class="ul" href="<?php echo esc_url(unl_url('zakazka')); ?>">Kousek vám seženeme na zakázku.</a></p>
<?php endif; ?>
</main>
<script>
(function(){var fp=document.getElementById('fp');if(!fp)return;
function tog(on){fp.classList.toggle('on',on);document.querySelector('.fpo').classList.toggle('on',on);fp.setAttribute('aria-hidden',on?'false':'true');document.documentElement.style.overflow=on?'hidden':'';}
document.querySelectorAll('[data-fp]').forEach(function(b){b.addEventListener('click',function(){tog(true);});});
document.querySelectorAll('[data-fp-close]').forEach(function(b){b.addEventListener('click',function(){tog(false);});});
document.addEventListener('keydown',function(e){if(e.key==='Escape')tog(false);});
/* Řazení: v náhledu šablony si adresa podrží parametry náhledu. */
var so=document.querySelector('[data-sort]');if(so)so.addEventListener('change',function(){var u=new URL(so.value,location.href),c=new URL(location.href).searchParams;['customize_theme','customize_changeset_uuid'].forEach(function(k){if(c.get(k))u.searchParams.set(k,c.get(k));});location.href=u.toString();});
var p=document.getElementById('p'),st=JSON.parse(p.dataset.steps),lb=JSON.parse(p.dataset.labels),r=p.querySelectorAll('input[type=range]'),h=p.querySelectorAll('input[type=hidden]'),o=p.querySelector('output'),bar=p.querySelector('i'),max=+r[0].max;
function draw(){var a=+r[0].value,b=+r[1].value;bar.style.left=(a/max*100)+'%';bar.style.right=(100-b/max*100)+'%';o.textContent=(b>=max?(a?'od '+lb[a]:'Všechny ceny'):lb[a]+' – '+lb[b]);h[0].value=a?st[a]:'';h[1].value=b<max?st[b]:'';}
r.forEach(function(x){x.addEventListener('input',function(e){var a=+r[0].value,b=+r[1].value;if(a>=b){if(e.target===r[0])r[0].value=b-1;else r[1].value=a+1;}draw();});});draw();
var q=fp.querySelector('.bq');if(q)q.addEventListener('input',function(){var v=q.value.toLowerCase();fp.querySelectorAll('.opt.col label').forEach(function(l){l.hidden=v&&l.textContent.toLowerCase().indexOf(v)<0;});});
/* Prázdná pole do adresy neposíláme. */
fp.querySelector('form').addEventListener('submit',function(){this.querySelectorAll('input').forEach(function(i){if((i.type==='hidden'||i.type==='radio')&&i.value==='')i.disabled=true;});});
})();
</script>
<?php get_footer();
