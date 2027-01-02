<?php
/**
 * Unlimitage – šablona pro WooCommerce.
 */
defined('ABSPATH') || exit;

define('UNL_VER', '1.4.2');
define('UNL_URI', get_template_directory_uri());
define('UNL_IMG', UNL_URI . '/assets/img/');
define('UNL_IG', 'https://ig.me/m/unlimitageprague');
define('UNL_WA', 'https://wa.me/420773155173');
define('UNL_RESERVIO', 'https://unlimitage.reservio.com');

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);
    add_image_size('unl-card', 720, 792, true);
    add_image_size('unl-large', 1400, 1540, false);
});

/**
 * Velikost obrázku, která u dané fotky opravdu existuje. Fotky nahrané před nasazením šablony
 * nemají naše velikosti, proto se použije nejbližší existující a nenačítá se originál.
 */
function unl_size($attachment_id, $want) {
    static $fallback = ['unl-card' => ['woocommerce_single', 'medium_large', 'large', 'woocommerce_thumbnail'], 'unl-large' => ['1536x1536', 'large', 'woocommerce_single', 'medium_large']];
    $meta = wp_get_attachment_metadata($attachment_id);
    if (!is_array($meta) || empty($meta['sizes'])) return $want;
    if (!empty($meta['sizes'][$want])) return $want;
    foreach ($fallback[$want] ?? [] as $s) if (!empty($meta['sizes'][$s])) return $s;
    return $want;
}

/* ---------- Adresy stránek ---------- */
function unl_page_url($slugs) {
    foreach ((array) $slugs as $s) {
        $p = get_page_by_path($s);
        if ($p) return get_permalink($p);
    }
    return home_url('/' . ((array) $slugs)[0] . '/');
}
function unl_cat_url($slug) {
    $t = get_term_by('slug', $slug, 'product_cat');
    $l = $t ? get_term_link($t) : '';
    return ($l && !is_wp_error($l)) ? $l : unl_url('shop');
}
function unl_url($key) {
    switch ($key) {
        case 'home': return home_url('/');
        case 'shop': return function_exists('wc_get_page_permalink') ? wc_get_page_permalink('shop') : home_url('/');
        case 'kosik': return function_exists('wc_get_cart_url') ? wc_get_cart_url() : home_url('/');
        case 'pokladna': return function_exists('wc_get_checkout_url') ? wc_get_checkout_url() : home_url('/');
        case 'ucet': return function_exists('wc_get_page_permalink') ? wc_get_page_permalink('myaccount') : home_url('/');
        case 'damske': return unl_cat_url('damska-moda');
        case 'panske': return unl_cat_url('panska-moda');
        case 'znacky': return unl_cat_url('znacky');
        case 'zakazka': return unl_page_url(['na-zakazku']);
        case 'prodat': return unl_page_url(['prodat', 'poptat-prodat']);
        case 'butik': return unl_page_url(['kontakt', 'butik']);
        case 'autenticita': return unl_page_url(['kontrola-autenticity']);
        case 'oblibene': return unl_page_url(['oblibene']);
        case 'onas': return unl_page_url(['o-nas']);
    }
    return home_url('/');
}

/* ---------- Značky (podkategorie kategorie „Značky“) ---------- */
function unl_brands_parent() {
    static $id = null;
    if ($id === null) { $t = get_term_by('slug', 'znacky', 'product_cat'); $id = $t ? (int) $t->term_id : 0; }
    return $id;
}
function unl_brand($product_id) {
    $parent = unl_brands_parent();
    if (!$parent) return null;
    $terms = get_the_terms($product_id, 'product_cat');
    if (!$terms || is_wp_error($terms)) return null;
    foreach ($terms as $t) if ((int) $t->parent === $parent) return $t;
    return null;
}
function unl_brand_list($limit = 0) {
    $parent = unl_brands_parent();
    if (!$parent) return [];
    $t = get_terms(['taxonomy' => 'product_cat', 'parent' => $parent, 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC', 'number' => $limit]);
    return is_wp_error($t) ? [] : $t;
}
/** Název modelu bez značky na začátku („ROLEX Datejust 41“ → „Datejust 41“). */
function unl_model($product, $brand = null) {
    $name = $product->get_name();
    $cands = [];
    if ($brand) { $cands[] = $brand->name; $parts = explode(' ', $brand->name); if (count($parts) > 1) $cands[] = end($parts); }
    foreach ($cands as $c) {
        if (mb_stripos($name, $c) === 0) { $name = ltrim(mb_substr($name, mb_strlen($c)), " \t-–:"); break; }
    }
    return $name;
}

/* ---------- Karta produktu ---------- */
function unl_heart_svg() {
    return '<svg class="i" viewBox="0 0 24 24"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg>';
}
function unl_is_new_condition($id) { return get_post_meta($id, '_unl_stav', true) === 'nove'; }
function unl_tags($product) {
    $h = '';
    if ($product->is_on_sale() && $product->get_regular_price() > 0) {
        $pct = round((1 - (float) $product->get_sale_price() / (float) $product->get_regular_price()) * 100);
        if ($pct > 0) $h .= '<span class="tag sl sn">−' . $pct . ' %</span>';
    }
    if (unl_is_new_condition($product->get_id())) $h .= '<span class="tag sn">Nové</span>';
    if (!$product->is_in_stock()) $h .= '<span class="tag sn">Prodáno</span>';
    return $h;
}
function unl_card($product, $reveal = true) {
    if (is_numeric($product)) $product = wc_get_product($product);
    if (!$product) return '';
    $id = $product->get_id();
    $brand = unl_brand($id);
    $img = $product->get_image_id() ? wp_get_attachment_image($product->get_image_id(), unl_size($product->get_image_id(), 'unl-card'), false, ['alt' => $product->get_name(), 'loading' => 'lazy']) : wc_placeholder_img('unl-card');
    return '<a class="pc' . ($reveal ? ' rv' : ' rv in') . '" href="' . esc_url($product->get_permalink()) . '"><div class="ph"><span class="tgs">' . unl_tags($product) . '</span>'
        . '<button type="button" class="hrt" data-fav="' . $id . '" aria-label="Přidat do oblíbených">' . unl_heart_svg() . '</button>'
        . $img . '<span class="go sn">Zobrazit detail</span></div>'
        . '<h3>' . esc_html($brand ? $brand->name : '') . '</h3><span class="n">' . esc_html(unl_model($product, $brand)) . '</span><em>' . $product->get_price_html() . '</em></a>';
}
function unl_products($args = []) {
    $q = wc_get_products(array_merge(['status' => 'publish', 'limit' => 8, 'orderby' => 'date', 'order' => 'DESC', 'stock_status' => 'instock'], $args));
    return implode('', array_map('unl_card', $q));
}
/** Řádek produktu pro hledání, košík a hlídání slevy. */
function unl_row($product, $extra = '') {
    $brand = unl_brand($product->get_id());
    $img = $product->get_image_id() ? wp_get_attachment_image($product->get_image_id(), 'thumbnail', false, ['alt' => '']) : '';
    return '<div class="it"><a href="' . esc_url($product->get_permalink()) . '" class="im">' . $img . '</a><div><b class="sn">' . esc_html($brand ? $brand->name : '') . '</b><span>' . esc_html(unl_model($product, $brand)) . '</span><em>' . $product->get_price_html() . '</em></div>' . $extra . '</div>';
}

/* ---------- Styly a skripty ---------- */
function unl_page_key() {
    if (!empty($GLOBALS['unl_virtual'])) return $GLOBALS['unl_virtual'][0];
    if (is_front_page()) return 'home';
    if (function_exists('is_product') && is_product()) return 'produkt';
    if (function_exists('is_shop') && (is_shop() || is_product_taxonomy() || is_search())) return 'kategorie';
    if (function_exists('is_cart') && is_cart()) return 'kosik';
    if (function_exists('is_order_received_page') && is_order_received_page()) return 'dekujeme';
    if (function_exists('is_checkout') && is_checkout()) return 'pokladna';
    if (is_page()) {
        $map = ['na-zakazku' => 'zakazka', 'prodat' => 'prodat', 'poptat-prodat' => 'prodat', 'kontakt' => 'butik', 'butik' => 'butik', 'kontrola-autenticity' => 'autenticita', 'oblibene' => 'oblibene'];
        $slug = get_post_field('post_name', get_queried_object_id());
        if (isset($map[$slug])) return $map[$slug];
        $tpl = get_page_template_slug();
        if ($tpl && preg_match('~tpl-([a-z]+)\.php$~', $tpl, $m)) return $m[1];
    }
    return 'page';
}
add_action('wp_enqueue_scripts', function () {
    wp_enqueue_style('unl-fonts', 'https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600&family=EB+Garamond:ital,wght@0,400;0,500;1,400&display=swap', [], null);
    wp_enqueue_style('unl-main', UNL_URI . '/assets/css/maison.css', [], UNL_VER);
    $key = unl_page_key();
    $css = get_template_directory() . "/assets/css/$key.css";
    if (file_exists($css)) wp_enqueue_style("unl-$key", UNL_URI . "/assets/css/$key.css", ['unl-main'], UNL_VER);
    wp_enqueue_script('unl-main', UNL_URI . '/assets/js/maison.js', [], UNL_VER, true);
    $js = get_template_directory() . "/assets/js/$key.js";
    if (file_exists($js)) wp_enqueue_script("unl-$key", UNL_URI . "/assets/js/$key.js", ['unl-main'], UNL_VER, true);
    $brands = [];
    foreach (unl_brand_list(9) as $t) $brands[] = ['n' => $t->name, 'u' => get_term_link($t)];
    $urls = [];
    foreach (['home', 'shop', 'damske', 'panske', 'znacky', 'zakazka', 'prodat', 'butik', 'autenticita', 'oblibene', 'kosik', 'pokladna', 'onas', 'ucet'] as $k) $urls[$k] = unl_url($k);
    wp_localize_script('unl-main', 'UNL', [
        'ajax' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('unl'),
        'img' => UNL_IMG,
        'urls' => $urls,
        'brands' => $brands,
        'count' => (function_exists('WC') && WC()->cart) ? WC()->cart->get_cart_contents_count() : 0,
        'wa' => UNL_WA,
        'ig' => UNL_IG,
        'currencies' => unl_currencies(),
    ]);
});
/* Vlastní vzhled místo výchozích stylů WooCommerce (košík a pokladnu stylujeme sami). */
add_filter('woocommerce_enqueue_styles', '__return_empty_array');
add_filter('body_class', function ($c) { $c[] = 'unl-' . unl_page_key(); return $c; });

/* ---------- Měny (plugin CURCY, pokud je aktivní) ---------- */
function unl_currencies() {
    if (!class_exists('WOOMULTI_CURRENCY_Data')) return [];
    $d = WOOMULTI_CURRENCY_Data::get_ins();
    $out = [];
    foreach ((array) $d->get_currencies() as $c) $out[] = ['c' => $c, 'on' => $c === $d->get_current_currency()];
    return $out;
}

/* ---------- AJAX: hledání, karty podle ID, košík ---------- */
function unl_ajax($name, $fn) { add_action("wp_ajax_$name", $fn); add_action("wp_ajax_nopriv_$name", $fn); }

unl_ajax('unl_search', function () {
    $q = sanitize_text_field(wp_unslash($_GET['q'] ?? ''));
    $args = ['status' => 'publish', 'limit' => 6, 'stock_status' => 'instock'];
    if ($q !== '') $args['s'] = $q; else $args['limit'] = 4;
    $items = wc_get_products($args);
    $label = $q === '' ? 'Nově naskladněno' : ($items ? 'Nalezeno: ' . count($items) : 'Nic jsme nenašli. Napište nám, kousek vám seženeme.');
    wp_send_json(['html' => '<p class="sn">' . esc_html($label) . '</p>' . implode('', array_map('unl_row', $items))]);
});
unl_ajax('unl_cards', function () {
    $ids = array_filter(array_map('absint', explode(',', $_GET['ids'] ?? '')));
    $ids = array_slice($ids, 0, 60);
    $html = ''; $found = [];
    foreach ($ids as $id) { $p = wc_get_product($id); if ($p && $p->get_status() === 'publish') { $html .= unl_card($p, false); $found[] = $id; } }
    wp_send_json(['html' => $html, 'ids' => $found]);
});
function unl_cart_payload() {
    $cart = WC()->cart;
    $html = '';
    foreach ($cart->get_cart() as $key => $item) {
        $p = $item['data'];
        $html .= unl_row($p, '<button type="button" data-rm="' . esc_attr($key) . '" aria-label="Odebrat">×</button>');
    }
    if ($html) {
        $html .= '<div class="sum"><div><span class="sn">Doprava</span><span>Pojištěná, zdarma</span></div><div class="t"><span class="sn">Celkem</span><span>' . $cart->get_cart_total() . '</span></div>'
            . '<a class="dsc fill" href="' . esc_url(wc_get_cart_url()) . '">Zobrazit košík</a><button type="button" class="dsc" data-close>Pokračovat v nákupu</button>'
            . '<p>Platba okamžitým převodem, bankovním převodem nebo kartou online.</p></div>';
    } else {
        $html = '<div class="em"><p>Košík je zatím prázdný.</p><a class="dsc" href="' . esc_url(unl_url('shop')) . '">Nově naskladněno</a></div>';
    }
    return ['html' => $html, 'count' => $cart->get_cart_contents_count()];
}
/**
 * Kontrolní kód vyžadujeme jen u přihlášených. Nepřihlášeným ho stránková cache může podat už propadlý
 * a košík by pak nešel použít (WooCommerce ho u přidání do košíku také nevyžaduje).
 */
function unl_guard() { if (is_user_logged_in()) check_ajax_referer('unl', 'nonce'); }
function unl_throttle($key, $max, $minutes) {
    $k = 'unl_' . $key . '_' . md5($_SERVER['REMOTE_ADDR'] ?? 'x');
    $n = (int) get_transient($k);
    if ($n >= $max) return false;
    set_transient($k, $n + 1, $minutes * MINUTE_IN_SECONDS);
    return true;
}
unl_ajax('unl_cart', function () { wp_send_json(unl_cart_payload()); });
unl_ajax('unl_add', function () {
    unl_guard();
    $id = absint($_POST['id'] ?? 0);
    $p = $id ? wc_get_product($id) : null;
    $ok = false; $msg = '';
    if ($p && $p->is_purchasable() && $p->is_in_stock()) {
        $in = false;
        foreach (WC()->cart->get_cart() as $item) if ((int) $item['product_id'] === $id) $in = true;
        $ok = $in ? true : (bool) WC()->cart->add_to_cart($id, 1);
    } else $msg = 'Tento kousek už bohužel není dostupný.';
    wc_clear_notices();
    wp_send_json(array_merge(unl_cart_payload(), ['ok' => $ok, 'msg' => $msg]));
});
unl_ajax('unl_remove', function () {
    unl_guard();
    WC()->cart->remove_cart_item(sanitize_text_field(wp_unslash($_POST['key'] ?? '')));
    wp_send_json(unl_cart_payload());
});
/* Hlídání slevy: e-mail a cílová cena se uloží k produktu; odeslání řeší plugin Unlimitage Tools. */
unl_ajax('unl_watch', function () {
    unl_guard();
    $id = absint($_POST['id'] ?? 0);
    $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    if (!$id || !is_email($email) || get_post_type($id) !== 'product') wp_send_json(['ok' => false]);
    $list = get_post_meta($id, '_unl_watchers', true);
    if (!is_array($list)) $list = [];
    if (count($list) >= 500) wp_send_json(['ok' => true]);
    $list[md5(strtolower($email))] = ['email' => $email, 'below' => absint($_POST['below'] ?? 0), 'at' => time()];
    update_post_meta($id, '_unl_watchers', $list);
    wp_send_json(['ok' => true]);
});

/* Poptávka na prodej: e-mail do butiku s fotkami v příloze. */
unl_ajax('unl_sell', function () {
    if (!empty($_POST['web'])) wp_send_json(['ok' => true, 'msg' => 'Děkujeme, ozveme se vám s nabídkou.']); /* past na roboty */
    $kontakt = sanitize_text_field(wp_unslash($_POST['kontakt'] ?? ''));
    if (mb_strlen($kontakt) < 5) wp_send_json(['ok' => false, 'msg' => 'Vyplňte prosím telefon nebo e-mail.']);
    if (!unl_throttle('sell', 5, 30)) wp_send_json(['ok' => false, 'msg' => 'Příliš mnoho pokusů. Zkuste to prosím později, nebo nám napište na WhatsApp.']);
    $typ = sanitize_text_field(wp_unslash($_POST['typ'] ?? ''));
    $model = sanitize_text_field(wp_unslash($_POST['model'] ?? ''));
    $jmeno = sanitize_text_field(wp_unslash($_POST['jmeno'] ?? ''));
    $files = []; $dir = '';
    if (!empty($_FILES['fotky']['tmp_name']) && is_array($_FILES['fotky']['tmp_name'])) {
        $dir = trailingslashit(get_temp_dir()) . 'unl-sell-' . wp_generate_password(12, false);
        foreach ($_FILES['fotky']['tmp_name'] as $i => $tmp) {
            if (count($files) >= 8 || !$tmp || !is_uploaded_file($tmp) || $_FILES['fotky']['size'][$i] > 8 * MB_IN_BYTES) continue;
            $info = @getimagesize($tmp);
            $ext = $info ? ([IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'][$info[2]] ?? '') : '';
            if ($ext === '') continue;
            if (!is_dir($dir) && !wp_mkdir_p($dir)) break;
            $to = $dir . '/fotka-' . (count($files) + 1) . '.' . $ext;
            if (@move_uploaded_file($tmp, $to)) $files[] = $to;
        }
    }
    $to = apply_filters('unl_sell_recipient', 'info@unlimitage.com');
    $body = "Nová poptávka na prodej z webu\n\n"
        . "Co prodává: $typ\nZnačka a model: " . ($model !== '' ? $model : '–') . "\nJméno: " . ($jmeno !== '' ? $jmeno : '–') . "\nKontakt: $kontakt\nFotek v příloze: " . count($files) . "\n";
    $headers = [];
    if (is_email($kontakt)) $headers[] = 'Reply-To: ' . $kontakt;
    $sent = wp_mail($to, 'Poptávka na prodej: ' . ($model !== '' ? $model : $typ), $body, $headers, $files);
    foreach ($files as $f) @unlink($f);
    if ($dir && is_dir($dir)) @rmdir($dir);
    if (!$sent) wp_send_json(['ok' => false, 'msg' => 'Odeslání se nepovedlo. Napište nám prosím na WhatsApp nebo Instagram.']);
    wp_send_json(['ok' => true, 'msg' => 'Děkujeme, ozveme se vám s nabídkou.']);
});

/* Stránky šablony fungují, i když v administraci ještě nejsou založené (například v náhledu před aktivací). */
function unl_virtual_pages() { return ['na-zakazku' => ['zakazka', 'Seženeme na přání'], 'prodat' => ['prodat', 'Prodejte s námi'], 'oblibene' => ['oblibene', 'Oblíbené'], 'kontrola-autenticity' => ['autenticita', 'Kontrola autenticity']]; }
add_filter('template_include', function ($tpl) {
    if (!is_404()) return $tpl;
    $slug = basename(trim((string) wp_parse_url(isset($_SERVER['REQUEST_URI']) ? wp_unslash($_SERVER['REQUEST_URI']) : '', PHP_URL_PATH), '/'));
    $map = unl_virtual_pages();
    if (!isset($map[$slug])) return $tpl;
    global $wp_query;
    $wp_query->is_404 = false;
    status_header(200);
    $GLOBALS['unl_virtual'] = $map[$slug];
    return get_template_directory() . '/page.php';
}, 99);
/* Titulek nastavujeme až po SEO pluginech (SmartCrawl), které by jinak vypsaly titulek stránky 404. */
$unl_vt = function ($t) { return empty($GLOBALS['unl_virtual']) ? $t : $GLOBALS['unl_virtual'][1] . ' | ' . get_bloginfo('name'); };
add_filter('pre_get_document_title', $unl_vt, PHP_INT_MAX);
add_filter('wds_title', $unl_vt, PHP_INT_MAX);

/* ---------- Úpravy WooCommerce ---------- */
add_filter('woocommerce_product_get_image', function ($html) { return $html; });
add_filter('loop_shop_per_page', function () { return 24; });
add_filter('woocommerce_catalog_orderby', function () {
    return ['date' => 'Nejnovější', 'price' => 'Od nejlevnějšího', 'price-desc' => 'Od nejdražšího'];
});
add_filter('woocommerce_default_catalog_orderby', function () { return 'date'; });
/* Každý kousek je jen jeden: množství v košíku se nemění. */
add_filter('woocommerce_is_sold_individually', '__return_true');

/* Stránky, které šablona potřebuje, se při aktivaci založí, pokud chybí. */
add_action('after_switch_theme', function () {
    foreach (['na-zakazku' => 'Seženeme na přání', 'prodat' => 'Prodat', 'oblibene' => 'Oblíbené', 'kontrola-autenticity' => 'Kontrola autenticity', 'kontakt' => 'Kontakt'] as $slug => $title) {
        if (get_page_by_path($slug)) continue;
        if ($slug === 'prodat' && get_page_by_path('poptat-prodat')) continue;
        wp_insert_post(['post_type' => 'page', 'post_status' => 'publish', 'post_title' => $title, 'post_name' => $slug]);
    }
});

/* ---------- Pokladna: platbu vykreslujeme v levém sloupci, ne v souhrnu ---------- */
add_action('init', function () { remove_action('woocommerce_checkout_order_review', 'woocommerce_checkout_payment', 20); });
add_filter('woocommerce_order_button_text', function () { return 'Odeslat objednávku'; });
add_filter('woocommerce_cart_item_name', function ($name, $item) { return is_checkout() ? esc_html($item['data']->get_name()) : $name; }, 10, 2);

/* ---------- Popis produktu ---------- */
/**
 * Starší produkty mají v popisu nadpis „Popis“, větu „Stav: …“ a parametry zapsané pod sebou
 * (řádek s názvem a pod ním nadpis s hodnotou). Rozdělíme to na text, stav a úspornou tabulku parametrů.
 * Vrací ['html' => text popisu, 'stav' => stav z textu nebo '', 'specs' => [název => hodnota]].
 */
function unl_description($product) {
    $html = (string) $product->get_description();
    $short = (string) $product->get_short_description();
    $out = ['html' => '', 'stav' => '', 'specs' => []];
    $stav = function ($text) use (&$out) {
        return preg_replace_callback('/\s*\bStav:\s*([^.<\n]{2,40})\.?/u', function ($m) use (&$out) {
            if ($out['stav'] === '') $out['stav'] = trim(wp_strip_all_tags($m[1]));
            return '';
        }, $text);
    };
    $short = $stav($short);
    if (trim(wp_strip_all_tags($html)) === '') { $out['html'] = trim(wp_strip_all_tags($short)) !== '' ? wpautop($short) : ''; return $out; }
    $html = wpautop($html);
    $html = preg_replace('/^\s*<h[1-6][^>]*>\s*popis\s*<\/h[1-6]>/iu', '', $html, 1);
    $html = preg_replace_callback('/<p[^>]*>\s*([^<]{2,40}?)\s*<\/p>\s*<h([2-6])[^>]*>(.*?)<\/h\2>/su', function ($m) use (&$out) {
        $label = trim(html_entity_decode($m[1], ENT_QUOTES, 'UTF-8'));
        if ($label === '' || mb_strtoupper($label) !== $label) return $m[0];
        $value = trim(wp_strip_all_tags($m[3]));
        if ($value !== '' && !preg_match('/^[\-–—\s]+$/u', $value)) $out['specs'][mb_convert_case(mb_strtolower($label), MB_CASE_TITLE, 'UTF-8') === '' ? $label : mb_strtoupper(mb_substr(mb_strtolower($label), 0, 1)) . mb_substr(mb_strtolower($label), 1)] = $value;
        return '';
    }, $html);
    $html = $stav($html);
    $html = preg_replace('/<p[^>]*>\s*<\/p>/u', '', $html);
    $out['html'] = trim($html);
    return $out;
}

/* ---------- Soužití s Elementorem na stávajícím webu ---------- */
/* Elementor Pro (Theme Builder) jinak nahradí hlavičku, patičku a šablonu produktu svými šablonami. */
add_action('elementor/theme/register_locations', function ($manager) {
    foreach (['header', 'footer', 'single', 'archive'] as $location) $manager->register_location($location);
}, 1);
add_filter('elementor/theme/need_override_location', '__return_false', 99);
/* Globální styly Elementoru (kit) by přepisovaly písma a tlačítka šablony. */
add_filter('body_class', function ($classes) {
    return array_values(array_filter($classes, function ($c) { return strpos($c, 'elementor-kit-') !== 0; }));
}, 99);

/* ---------- Filtr podle typu kousku a ceny ----------
   Typ se určuje ze stávajících kategorií e-shopu a ze slov v názvu produktu,
   takže není potřeba nic přeřazovat v datech. */
function unl_typ_rx() {
    return [
        'batohy'    => 'backpack|batoh|rucksack',
        'penezenky' => 'wallet|peněžen|penezen|card holder|cardholder|card case|coin purse|pouzdro na karty',
        'hodinky'   => 'watch|hodink|rolex|omega|breitling|patek|audemars|hublot|tag heuer|tudor|longines|datejust|submariner|daytona|day-date|speedmaster|seamaster|chronograph|royal oak|nautilus|navitimer| tank | santos ',
        'boty'      => 'sneaker|shoe| boots | boot |loafer|sandal| pumps | heels | slides | mules |espadril|trainers|tenisk| boty |lodičk|mokasín|slipper',
        'doplnky'   => ' belt |pásek|opasek|scarf|šátek| šála |sunglasses|brýle|key ?chain|key holder|key ring|klíčenk| charm | cap | hat |čepic|klobouk|gloves|rukavic| tie |kravat|twilly|bandeau|shawl|passport|agenda|phone case|airpods',
    ];
}
function unl_typ_labels() {
    return ['tasky' => 'Tašky', 'batohy' => 'Batohy', 'sperky' => 'Šperky', 'hodinky' => 'Hodinky', 'penezenky' => 'Peněženky', 'doplnky' => 'Doplňky', 'boty' => 'Boty', 'ostatni' => 'Ostatní'];
}
/** Podkategorie Dámské a Pánské rozdělené na tašky, šperky s hodinkami a ostatní. */
function unl_cat_groups() {
    static $g = null;
    if ($g !== null) return $g;
    $g = ['bags' => [], 'jewel' => [], 'other' => []];
    foreach (['damska-moda', 'panska-moda'] as $slug) {
        $root = get_term_by('slug', $slug, 'product_cat');
        if (!$root) continue;
        $kids = get_terms(['taxonomy' => 'product_cat', 'parent' => $root->term_id, 'hide_empty' => false]);
        if (is_wp_error($kids)) continue;
        foreach ($kids as $k) {
            if (strpos($k->slug, 'batoh') !== false || strpos($k->slug, 'kabelk') !== false || strpos($k->slug, 'task') !== false) $g['bags'][] = $k->term_id;
            elseif (strpos($k->slug, 'sperk') !== false || strpos($k->slug, 'hodink') !== false) $g['jewel'][] = $k->term_id;
            elseif (strpos($k->slug, 'ostatni') !== false) $g['other'][] = $k->term_id;
        }
    }
    return $g;
}
/** Podmínky dotazu pro daný typ: [kategorie, výraz v názvu, výraz, který v názvu být nesmí]. */
function unl_typ_rule($typ) {
    $rx = unl_typ_rx(); $g = unl_cat_groups();
    switch ($typ) {
        case 'tasky':     return [$g['bags'], '', $rx['batohy'] . '|' . $rx['penezenky'], 'wallet on chain'];
        case 'batohy':    return [[], $rx['batohy'], ''];
        case 'sperky':    return [$g['jewel'], '', $rx['hodinky']];
        case 'hodinky':   return [[], $rx['hodinky'], ''];
        case 'penezenky': return [[], $rx['penezenky'], 'wallet on chain'];
        case 'doplnky':   return [[], $rx['doplnky'], $rx['penezenky'] . '|' . $rx['hodinky']];
        case 'boty':      return [[], $rx['boty'], ''];
        case 'ostatni':   return [$g['other'], '', $rx['batohy'] . '|' . $rx['penezenky'] . '|' . $rx['boty'] . '|' . $rx['doplnky'] . '|' . $rx['hodinky']];
    }
    return null;
}
function unl_typ_apply($q, $typ) {
    $rule = unl_typ_rule($typ);
    if (!$rule) return;
    if ($rule[0]) {
        $tax = (array) $q->get('tax_query');
        $tax[] = ['taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => $rule[0]];
        $q->set('tax_query', $tax);
    } elseif (!$rule[1]) {
        $q->set('post__in', [0]); // kategorie pro tento typ v e-shopu není
    }
    $q->set('unl_rx_in', $rule[1]);
    $q->set('unl_rx_out', $rule[2]);
    $q->set('unl_rx_keep', isset($rule[3]) ? $rule[3] : '');
}
function unl_current_typ() {
    $t = isset($_GET['typ']) ? sanitize_key(wp_unslash($_GET['typ'])) : '';
    return isset(unl_typ_labels()[$t]) ? $t : '';
}
function unl_current_price() {
    $od = isset($_GET['cena_od']) ? absint($_GET['cena_od']) : 0;
    $do = isset($_GET['cena_do']) ? absint($_GET['cena_do']) : 0;
    return [$od, $do];
}
add_action('woocommerce_product_query', function ($q) {
    if ($t = unl_current_typ()) unl_typ_apply($q, $t);
    $st = unl_filter_state();
    $tax = (array) $q->get('tax_query');
    if ($st['pro']) { $root = get_term_by('slug', $st['pro'] === 'damske' ? 'damska-moda' : 'panska-moda', 'product_cat'); if ($root) $tax[] = ['taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => [$root->term_id]]; }
    if ($st['znacka']) $tax[] = ['taxonomy' => 'product_cat', 'field' => 'slug', 'terms' => $st['znacka']];
    if ($st['pro'] || $st['znacka']) $q->set('tax_query', $tax);
    if ($st['sklad']) { $meta = (array) $q->get('meta_query'); $meta[] = ['key' => '_stock_status', 'value' => 'instock']; $q->set('meta_query', $meta); }
    list($od, $do) = unl_current_price();
    if ($od || $do) {
        $meta = (array) $q->get('meta_query');
        $meta[] = ['key' => '_price', 'value' => [$od, $do ?: 999999999], 'compare' => 'BETWEEN', 'type' => 'NUMERIC'];
        $q->set('meta_query', $meta);
    }
});
add_filter('posts_where', function ($where, $q) {
    global $wpdb;
    $title = "CONCAT(' ', LOWER({$wpdb->posts}.post_title), ' ')";
    if ($in = $q->get('unl_rx_in')) $where .= $wpdb->prepare(" AND $title REGEXP %s", $in);
    if ($out = $q->get('unl_rx_out')) {
        $keep = $q->get('unl_rx_keep');
        $where .= $keep ? $wpdb->prepare(" AND ($title NOT REGEXP %s OR $title REGEXP %s)", $out, $keep) : $wpdb->prepare(" AND $title NOT REGEXP %s", $out);
    }
    return $where;
}, 10, 2);
/** Počty kousků podle typu, aby se ve filtru nenabízel prázdný typ. */
function unl_typ_counts() {
    $c = get_transient('unl_typ_counts');
    if (is_array($c)) return $c;
    $c = [];
    foreach (array_keys(unl_typ_labels()) as $t) {
        $q = new WP_Query();
        $q->set('post_type', 'product'); $q->set('post_status', 'publish'); $q->set('posts_per_page', 1); $q->set('fields', 'ids');
        unl_typ_apply($q, $t);
        $q->query($q->query_vars);
        $c[$t] = (int) $q->found_posts;
    }
    set_transient('unl_typ_counts', $c, HOUR_IN_SECONDS);
    return $c;
}
add_action('save_post_product', function () { delete_transient('unl_typ_counts'); });
/** Stupně posuvníku ceny v Kč; poslední znamená bez horní hranice. */
function unl_price_steps() {
    return [0, 5000, 10000, 20000, 30000, 50000, 75000, 100000, 150000, 250000, 500000, 1000000, 0];
}
function unl_price_label($czk) {
    $v = function_exists('wmc_get_price') ? wmc_get_price($czk) : $czk;
    return html_entity_decode(wp_strip_all_tags(wc_price($v, ['decimals' => 0])), ENT_QUOTES, 'UTF-8');
}

/** Stav filtru z adresy: pro koho, typ, značky, cena, jen skladem. */
function unl_filter_state() {
    $pro = isset($_GET['pro']) ? sanitize_key(wp_unslash($_GET['pro'])) : '';
    $zn = isset($_GET['znacka']) ? array_filter(array_map('sanitize_title', (array) wp_unslash($_GET['znacka']))) : [];
    list($od, $do) = unl_current_price();
    return ['pro' => in_array($pro, ['damske', 'panske'], true) ? $pro : '', 'typ' => unl_current_typ(), 'znacka' => array_values(array_slice($zn, 0, 30)), 'cena_od' => $od, 'cena_do' => $do, 'sklad' => empty($_GET['sklad']) ? 0 : 1];
}
function unl_kousky($n) {
    return number_format_i18n($n) . ' ' . ($n === 1 ? 'kousek' : ($n >= 2 && $n <= 4 ? 'kousky' : 'kousků'));
}

/* ---------- E-maily k objednávce ve vzhledu webu ----------
   Platí jen s touto šablonou; nastavení WooCommerce v databázi se nemění. */
foreach ([
    'woocommerce_email_base_color'            => '#4E3B2F',
    'woocommerce_email_background_color'      => '#F8F4EE',
    'woocommerce_email_body_background_color' => '#FFFDF9',
    'woocommerce_email_text_color'            => '#2A211B',
    'woocommerce_email_footer_text_color'     => '#8A7F75',
    'woocommerce_email_header_image_width'    => '190',
    'woocommerce_email_header_alignment'      => 'center',
] as $unl_opt => $unl_val) {
    add_filter('option_' . $unl_opt, function () use ($unl_val) { return $unl_val; });
    add_filter('default_option_' . $unl_opt, function () use ($unl_val) { return $unl_val; });
}
add_filter('option_woocommerce_email_header_image', function () { return UNL_IMG . 'logo.png'; });
add_filter('default_option_woocommerce_email_header_image', function () { return UNL_IMG . 'logo.png'; });
add_filter('option_woocommerce_email_footer_text', function () {
    return 'UNLIMITAGE Prague · Na Příkopě 23, Pánská pasáž, Praha 1 · +420 773 155 173 · Po–So 10:30–17:30';
});
add_filter('woocommerce_email_styles', function ($css) {
    return $css . '
#template_header_image img{max-width:190px;height:auto;margin:0 auto}
#template_container{border:1px solid #E2D9CC!important;border-radius:0!important;box-shadow:none!important}
#template_header{border-radius:0!important}
#template_header h1,#header_wrapper h1{font-family:Montserrat,"Helvetica Neue",Arial,sans-serif!important;font-weight:500!important;font-size:19px!important;letter-spacing:.12em!important;text-transform:uppercase!important;line-height:1.5!important;text-shadow:none!important}
#body_content_inner,#body_content p,#body_content li,#body_content td,#body_content th{font-family:Georgia,"Times New Roman",serif!important;font-size:15px;line-height:1.65}
#body_content h2,#body_content h3{font-family:Montserrat,"Helvetica Neue",Arial,sans-serif!important;font-weight:500!important;font-size:13px!important;letter-spacing:.14em!important;text-transform:uppercase!important;color:#2A211B!important}
#body_content table.td,#body_content .td{border-color:#E2D9CC!important}
#body_content a{color:#4E3B2F}
#template_footer #credit,#template_footer p{font-family:Montserrat,"Helvetica Neue",Arial,sans-serif!important;font-size:11px!important;letter-spacing:.06em;line-height:1.7}
';
}, 20);

/* ---------- Zeď značek na úvodu ----------
   Značky se berou z e-shopu. Logo se zobrazí, když je pro značku záznam
   v assets/img/logos.json a soubor existuje; jinak název písmem webu. */
function unl_brand_wall($limit = 17) {
    $all = unl_brand_list(0);
    if (!$all) return;
    /* Pořadí, které si vybral klient; zbytek se doplní podle počtu kousků. */
    $want = ['hermes', 'chanel', 'dior', 'louis vuitton', 'rolex', 'cartier', 'gucci', 'celine', 'van cleef', 'saint laurent', 'prada', 'bottega', 'balenciaga', 'patek', 'omega', 'goyard', 'fendi'];
    $brands = []; $used = [];
    foreach ($want as $w) {
        foreach ($all as $t) {
            if (isset($used[$t->term_id])) continue;
            if (strpos(strtolower(remove_accents($t->name)), $w) !== false) { $brands[] = $t; $used[$t->term_id] = 1; break; }
        }
    }
    foreach ($all as $t) { if (count($brands) >= $limit) break; if (!isset($used[$t->term_id])) { $brands[] = $t; $used[$t->term_id] = 1; } }
    $brands = array_slice($brands, 0, $limit);
    $dir = get_template_directory() . '/assets/img/';
    $logos = is_file($dir . 'logos.json') ? (array) json_decode((string) file_get_contents($dir . 'logos.json'), true) : [];
    echo '<div class="bwall rv" id="bwall">';
    foreach ($brands as $b) {
        $link = get_term_link($b);
        if (is_wp_error($link)) continue;
        $n = strtolower(remove_accents($b->name)); $img = '';
        foreach ($logos as $key => $l) {
            if (strpos($n, $key) !== false && !empty($l['file']) && is_file($dir . $l['file'])) {
                $img = '<img src="' . esc_url(UNL_IMG . $l['file']) . '" alt="' . esc_attr($b->name) . '" style="width:' . (int) $l['w'] . '%" loading="lazy">'; break;
            }
        }
        echo '<a href="' . esc_url($link) . '" aria-label="' . esc_attr($b->name) . '">' . ($img ?: '<span>' . esc_html($b->name) . '</span>') . '</a>';
    }
    echo '<a class="all" href="' . esc_url(unl_url('shop')) . '"><span>Všechny značky</span></a></div>';
}
