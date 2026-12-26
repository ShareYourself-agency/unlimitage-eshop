<?php
/**
 * Hlídání slevy. Zájemce se uloží k produktu (pole _unl_watchers, zapisuje šablona).
 * Když cena klesne, dostane jeden e-mail a ze seznamu se odstraní.
 */
defined('ABSPATH') || exit;

/* Cena před uložením, abychom po uložení poznali zlevnění. */
add_action('woocommerce_before_product_object_save', function ($product) {
    if (!$product->get_id()) return;
    $old = wc_get_product($product->get_id());
    $GLOBALS['unlt_old_price'][$product->get_id()] = $old ? (float) $old->get_price() : 0;
});
add_action('woocommerce_after_product_object_save', function ($product) {
    $id = $product->get_id();
    $old = $GLOBALS['unlt_old_price'][$id] ?? null;
    unset($GLOBALS['unlt_old_price'][$id]);
    $watchers = get_post_meta($id, '_unl_watchers', true);
    if (!is_array($watchers) || !$watchers) return;
    /* Prodaný nebo stažený kousek: e-maily už nepotřebujeme, mažeme je. */
    if (!$product->is_in_stock() || $product->get_status() !== 'publish') {
        if (!$product->is_in_stock()) delete_post_meta($id, '_unl_watchers');
        return;
    }
    $new = (float) $product->get_price();
    if ($old === null || $new <= 0 || $new >= $old) return;
    $left = [];
    foreach ($watchers as $key => $w) {
        $below = isset($w['below']) ? (float) $w['below'] : 0;
        if (empty($w['email']) || !is_email($w['email'])) continue;
        if ($below > 0 && $new > $below) { $left[$key] = $w; continue; }
        unlt_watch_mail($w['email'], $product, $old, $new);
    }
    if ($left) update_post_meta($id, '_unl_watchers', $left); else delete_post_meta($id, '_unl_watchers');
});

function unlt_watch_mail($email, $product, $old, $new) {
    $name = $product->get_name();
    $url = $product->get_permalink();
    $fmt = function ($v) { return html_entity_decode(wp_strip_all_tags(wc_price($v)), ENT_QUOTES, 'UTF-8'); };
    $img = $product->get_image_id() ? wp_get_attachment_image_url($product->get_image_id(), 'medium') : '';
    $subject = 'Kousek, který hlídáte, je levnější: ' . $name;
    $body = '<p>Dobrý den,</p><p>cena kousku, který jste si u nás nechali hlídat, právě klesla.</p>'
        . ($img ? '<p><a href="' . esc_url($url) . '"><img src="' . esc_url($img) . '" alt="" width="260" style="max-width:260px;height:auto;border:0"></a></p>' : '')
        . '<p><strong>' . esc_html($name) . '</strong><br><span style="text-decoration:line-through;color:#8a817a">' . esc_html($fmt($old)) . '</span> &nbsp; <strong>' . esc_html($fmt($new)) . '</strong></p>'
        . '<p><a href="' . esc_url($url) . '" style="display:inline-block;background:#4E3B2F;color:#ffffff;padding:13px 22px;text-decoration:none;letter-spacing:1px;text-transform:uppercase;font-size:12px">Zobrazit kousek</a></p>'
        . '<p>Každý kousek máme jen jeden, takže se může rychle prodat.</p>'
        . '<p style="color:#8a817a;font-size:13px">Tento e-mail jste dostali, protože jste si na našem webu zapnuli hlídání slevy u tohoto kousku. Další upozornění k němu už posílat nebudeme a váš e-mail jsme ze seznamu hlídání odstranili.</p>';
    $mailer = function_exists('WC') ? WC()->mailer() : null;
    if ($mailer) return $mailer->send($email, $subject, $mailer->wrap_message('Cena klesla', $body));
    return wp_mail($email, $subject, $body, ['Content-Type: text/html; charset=UTF-8']);
}

/* Přehled hlídání v seznamu produktů. */
add_filter('manage_edit-product_columns', function ($cols) { $cols['unl_watch'] = 'Hlídají slevu'; return $cols; }, 20);
add_action('manage_product_posts_custom_column', function ($col, $id) {
    if ($col !== 'unl_watch') return;
    $w = get_post_meta($id, '_unl_watchers', true);
    echo is_array($w) && $w ? count($w) : '–';
}, 10, 2);
