<?php
/** Stav kousku a součásti balení jako zaškrtávátka přímo v úpravě produktu. */
defined('ABSPATH') || exit;

function unlt_chips($name, $options, $selected, $type = 'checkbox') {
    $h = '<div class="unlt-chips">';
    foreach ($options as $k => $label) {
        $on = $type === 'radio' ? ((string) $selected === (string) $k) : in_array($k, (array) $selected, true);
        $h .= '<label><input type="' . $type . '" name="' . esc_attr($name) . ($type === 'checkbox' ? '[]' : '') . '" value="' . esc_attr($k) . '"' . ($on ? ' checked' : '') . '><span>' . esc_html($label) . '</span></label>';
    }
    return $h . '</div>';
}
add_action('add_meta_boxes', function () {
    add_meta_box('unlt_fields', 'Stav a součásti kousku', function ($post) {
        wp_nonce_field('unlt_fields', 'unlt_fields_nonce');
        echo '<p><strong>Stav</strong></p>' . unlt_chips('unlt_stav', unlt_stav_options(), get_post_meta($post->ID, '_unl_stav', true), 'radio');
        echo '<p><strong>Součástí balení</strong></p>' . unlt_chips('unlt_soucasti', unlt_soucasti_options(), (array) get_post_meta($post->ID, '_unl_soucasti', true));
    }, 'product', 'side', 'high');
});
add_action('save_post_product', function ($id) {
    if (!isset($_POST['unlt_fields_nonce']) || !wp_verify_nonce(sanitize_key($_POST['unlt_fields_nonce']), 'unlt_fields')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $id)) return;
    $stav = sanitize_key($_POST['unlt_stav'] ?? '');
    if (isset(unlt_stav_options()[$stav])) update_post_meta($id, '_unl_stav', $stav); else delete_post_meta($id, '_unl_stav');
    $parts = array_values(array_intersect(array_map('sanitize_key', (array) ($_POST['unlt_soucasti'] ?? [])), array_keys(unlt_soucasti_options())));
    update_post_meta($id, '_unl_soucasti', $parts);
});
add_action('admin_head', function () {
    $s = function_exists('get_current_screen') ? get_current_screen() : null;
    if (!$s || ($s->id !== 'product' && strpos((string) $s->id, 'unlt-add-piece') === false)) return;
    echo '<style>.unlt-chips{display:flex;flex-wrap:wrap;gap:6px;margin:0 0 10px}.unlt-chips label{cursor:pointer}.unlt-chips input{position:absolute;opacity:0;pointer-events:none}.unlt-chips span{display:inline-block;padding:6px 11px;border:1px solid #c3c4c7;border-radius:3px;background:#fff;font-size:13px;line-height:1.3}.unlt-chips input:checked+span{background:#4E3B2F;border-color:#4E3B2F;color:#fff}.unlt-chips input:focus-visible+span{outline:2px solid #2271b1;outline-offset:1px}</style>';
});
