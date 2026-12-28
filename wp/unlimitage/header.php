<?php
defined('ABSPATH') || exit;
$unl_solid = !is_front_page() && unl_page_key() !== 'prodat';
$unl_at = is_front_page() ? 140 : 220;
function unl_nav() {
    $items = [['Novinky', unl_url('shop'), ''], ['Dámské', unl_url('damske'), ''], ['Pánské', unl_url('panske'), ''], ['Značky', '#', ' data-open="menu"'], ['Hodinky', add_query_arg('typ', 'hodinky', unl_url('shop')), ''], ['Šperky', add_query_arg('typ', 'sperky', unl_url('shop')), ''], ['Seženeme na přání', unl_url('zakazka'), ''], ['Prodat', unl_url('prodat'), ''], ['Butik', unl_url('butik'), '']];
    $h = '';
    foreach ($items as $i) $h .= '<a href="' . esc_url($i[1]) . '"' . $i[2] . '>' . esc_html($i[0]) . '</a>';
    return $h;
}
function unl_tools() {
    return '<button type="button" class="tb" data-open="menu" aria-label="Menu"><svg class="i" viewBox="0 0 24 24"><path d="M3 7h18M3 12h18M3 17h18"/></svg><span>Menu</span></button>'
        . '<button type="button" class="tb s" data-open="search" aria-label="Hledat"><svg class="i" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.500-3.500"/></svg><span>Hledat značku nebo model</span></button>';
}
function unl_cart_icon() {
    return '<a href="' . esc_url(unl_url('kosik')) . '" class="cart" data-open="cart" aria-label="Košík"><svg class="i" viewBox="0 0 24 24"><path d="M6 8h12l-1 12H7L6 8z"/><path d="M9 8a3 3 0 0 1 6 0"/></svg><sup data-cc></sup></a>';
}
function unl_switch() {
    $h = '<div class="sw sn"><a class="on" data-lang="cs">CZ</a><a data-lang="en">EN</a><a data-lang="pl">PL</a>';
    $cur = unl_currencies();
    if ($cur) {
        $h .= '<i></i>';
        foreach ($cur as $c) $h .= '<a' . ($c['on'] ? ' class="on"' : '') . ' href="' . esc_url(add_query_arg('wmc-currency', $c['c'])) . '" rel="nofollow">' . esc_html($c['c']) . '</a>';
    }
    return $h . '</div>';
}
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link rel="preconnect" href="https://fonts.googleapis.com">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="ann sn">100 % originál · Butik v centru Prahy · Doprava zdarma<button type="button" aria-label="Zavřít" onclick="this.parentNode.remove()">×</button></div>
<header class="hd<?php echo $unl_solid ? ' solid' : ''; ?>">
  <div class="top">
    <div class="u sn"><?php echo unl_tools(); ?></div>
    <a href="<?php echo esc_url(home_url('/')); ?>" aria-label="Unlimitage Prague"><span class="logo"></span></a>
    <div class="ic"><?php echo unl_switch(); ?><a href="<?php echo esc_url(unl_url('ucet')); ?>" class="opt" aria-label="Účet"><svg class="i" viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg></a><a href="<?php echo esc_url(unl_url('oblibene')); ?>" class="cart" aria-label="Oblíbené"><?php echo unl_heart_svg(); ?><sup data-fc></sup></a><?php echo unl_cart_icon(); ?></div>
  </div>
  <nav class="sn"><?php echo unl_nav(); ?></nav>
</header>
<div class="bar sn" id="bar" data-at="<?php echo (int) $unl_at; ?>"><div class="u"><?php echo unl_tools(); ?></div><div class="bn"><?php echo unl_nav(); ?></div><div class="ic"><?php echo unl_cart_icon(); ?></div></div>
