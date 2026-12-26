<?php
/**
 * Rychlé přidání kousku: fotky se upraví v prohlížeči (odstranění pozadí, krémové pozadí e-shopu),
 * údaje se vyplní přes zaškrtávátka a produkt se založí jedním tlačítkem.
 */
defined('ABSPATH') || exit;

define('UNLT_MODEL_FILE', 'isnet-general-use.onnx');
define('UNLT_MODEL_SRC', 'https://github.com/danielgatis/rembg/releases/download/v0.0.0/isnet-general-use.onnx');
define('UNLT_MODEL_SHA', '60920e99c45464f2ba57bee2ad08c919a52bbf852739e96947fbb4358c0d964a');

function unlt_model_dir() { $u = wp_upload_dir(); return trailingslashit($u['basedir']) . 'unlimitage-tools/'; }
function unlt_model_path() { return unlt_model_dir() . UNLT_MODEL_FILE; }
function unlt_model_url() { $u = wp_upload_dir(); return set_url_scheme(trailingslashit($u['baseurl']) . 'unlimitage-tools/' . UNLT_MODEL_FILE); }
function unlt_model_ready() { return file_exists(unlt_model_path()) && filesize(unlt_model_path()) > 100 * MB_IN_BYTES; }

add_action('admin_menu', function () {
    add_submenu_page('edit.php?post_type=product', 'Přidat kousek', 'Přidat kousek', 'edit_products', 'unlt-add-piece', 'unlt_add_piece_page', 1);
});
add_action('admin_bar_menu', function ($bar) {
    if (!current_user_can('edit_products')) return;
    $bar->add_node(['id' => 'unlt-add-piece', 'title' => 'Přidat kousek', 'href' => admin_url('edit.php?post_type=product&page=unlt-add-piece')]);
}, 80);

add_action('admin_enqueue_scripts', function ($hook) {
    if (strpos((string) $hook, 'unlt-add-piece') === false) return;
    wp_enqueue_style('unlt-add', UNLT_URL . 'assets/add-piece.css', [], UNLT_VER);
    wp_enqueue_script('unlt-ort', UNLT_URL . 'assets/ort/ort.wasm.min.js', [], '1.31.1', true);
    wp_enqueue_script('unlt-cutout', UNLT_URL . 'assets/cutout.js', ['unlt-ort'], UNLT_VER, true);
    wp_enqueue_script('unlt-add', UNLT_URL . 'assets/add-piece.js', ['unlt-cutout'], UNLT_VER, true);
    $cats = [];
    foreach (['damska-moda', 'panska-moda'] as $slug) {
        $t = get_term_by('slug', $slug, 'product_cat');
        if (!$t) continue;
        $kids = get_terms(['taxonomy' => 'product_cat', 'parent' => $t->term_id, 'hide_empty' => false]);
        $cats[] = ['id' => (int) $t->term_id, 'name' => $t->name, 'kids' => array_map(function ($k) { return ['id' => (int) $k->term_id, 'name' => html_entity_decode($k->name, ENT_QUOTES, 'UTF-8')]; }, is_wp_error($kids) ? [] : $kids)];
    }
    wp_localize_script('unlt-add', 'UNLT', [
        'ajax' => admin_url('admin-ajax.php'),
        'nonce' => wp_create_nonce('unlt_add'),
        'ortPath' => UNLT_URL . 'assets/ort/',
        'modelUrl' => unlt_model_url(),
        'modelReady' => unlt_model_ready(),
        'canInstall' => current_user_can('manage_woocommerce'),
        'cats' => $cats,
        'canPublish' => current_user_can('publish_products'),
    ]);
});

function unlt_add_piece_page() {
    $parent = get_term_by('slug', 'znacky', 'product_cat');
    $brands = $parent ? get_terms(['taxonomy' => 'product_cat', 'parent' => $parent->term_id, 'hide_empty' => false, 'orderby' => 'name']) : [];
    if (is_wp_error($brands)) $brands = []; ?>
<div class="wrap unlt">
  <h1>Přidat kousek</h1>
  <p class="unlt-lead">Nahrajte fotky, zkontrolujte upravenou hlavní fotku a vyplňte údaje. Kousek se založí jako produkt se skladem 1 kus.</p>

  <div id="unlt-setup" class="notice notice-warning inline" hidden>
    <p><strong>Úprava fotek ještě není připravená.</strong> Jednorázově je potřeba stáhnout pomocný soubor (179 MB) na váš web. Fotky se pak upravují přímo ve vašem prohlížeči a nikam jinam se neposílají.</p>
    <p><button type="button" class="button button-primary" id="unlt-install">Připravit úpravu fotek</button> <span id="unlt-install-msg"></span></p>
    <p class="description">Pokud stažení nedoběhne, nahrajte soubor <code><?php echo esc_html(UNLT_MODEL_FILE); ?></code> přes FTP do složky <code><?php echo esc_html(str_replace(ABSPATH, '', unlt_model_dir())); ?></code>. Do té doby jde kousek přidat s fotkou bez úpravy.</p>
  </div>

  <form id="unlt-form" novalidate>
    <section class="unlt-card">
      <h2><i>1</i> Fotky</h2>
      <label class="unlt-drop" id="unlt-drop" for="unlt-files">
        <input type="file" id="unlt-files" accept="image/jpeg,image/png,image/webp" multiple>
        <strong>Přetáhněte sem fotky nebo klikněte pro výběr</strong>
        <span>První fotka bude hlavní. JPG, PNG nebo WebP.</span>
      </label>
      <div class="unlt-thumbs" id="unlt-thumbs"></div>

      <div class="unlt-preview" id="unlt-preview" hidden>
        <div class="unlt-pane"><span>Původní</span><div class="unlt-frame"><img id="unlt-before" alt="Původní fotka"></div></div>
        <div class="unlt-pane"><span>Upravená</span><div class="unlt-frame"><canvas id="unlt-after" width="1200" height="1320" aria-label="Upravená fotka"></canvas><div class="unlt-busy" id="unlt-busy"><b id="unlt-busy-text">Upravuji fotku…</b><div class="unlt-bar"><i id="unlt-bar"></i></div></div></div></div>
        <div class="unlt-choice">
          <p class="unlt-warn" id="unlt-warn" hidden></p>
          <label><input type="radio" name="use" value="processed" checked> Použít upravenou fotku</label>
          <label><input type="radio" name="use" value="original"> Použít původní fotku bez úprav</label>
          <label class="unlt-also"><input type="checkbox" id="unlt-keep" checked> Původní fotku přidat i do galerie</label>
          <p class="description">Upravuje se jen hlavní fotka. Ostatní se nahrají tak, jak jsou.</p>
        </div>
      </div>
    </section>

    <section class="unlt-card">
      <h2><i>2</i> Údaje</h2>
      <div class="unlt-grid">
        <p><label for="unlt-brand">Značka</label>
          <select id="unlt-brand" name="brand"><option value="">Vyberte značku</option><?php foreach ($brands as $b) : ?><option value="<?php echo (int) $b->term_id; ?>"><?php echo esc_html($b->name); ?></option><?php endforeach; ?><option value="new">Jiná značka…</option></select>
          <input type="text" id="unlt-brand-new" name="brand_new" placeholder="Název nové značky" hidden></p>
        <p><label for="unlt-model">Model a popis v názvu</label><input type="text" id="unlt-model" name="model" placeholder="např. Classic Flap Medium Caviar" required></p>
        <p><label>Pro koho</label><span class="unlt-chips" id="unlt-gender"></span></p>
        <p><label for="unlt-cat">Kategorie</label><select id="unlt-cat" name="cat"><option value="">Vyberte kategorii</option></select></p>
        <p><label for="unlt-price">Cena (Kč)</label><input type="text" inputmode="numeric" id="unlt-price" name="price" required></p>
        <p><label for="unlt-regular">Původní cena před slevou (Kč)</label><input type="text" inputmode="numeric" id="unlt-regular" name="regular" placeholder="nepovinné"></p>
      </div>
      <p><label>Stav</label><?php echo unlt_chips('stav', unlt_stav_options(), 'jako-nove', 'radio'); ?></p>
      <p><label>Součástí balení</label><?php echo unlt_chips('soucasti', unlt_soucasti_options(), []); ?></p>
      <p><label for="unlt-desc">Popis</label><textarea id="unlt-desc" name="desc" rows="4" placeholder="Rozměry, materiál, rok, případné vady. Nepovinné."></textarea></p>
      <p class="unlt-half"><label for="unlt-sku">Interní kód</label><input type="text" id="unlt-sku" name="sku" placeholder="nepovinné"></p>
      <p class="unlt-name">Název na webu: <strong id="unlt-name">–</strong></p>
    </section>

    <div class="unlt-actions">
      <button type="submit" class="button button-primary button-hero" data-status="publish" id="unlt-publish">Zveřejnit kousek</button>
      <button type="submit" class="button button-hero" data-status="draft">Uložit jako koncept</button>
      <span class="unlt-status" id="unlt-status" role="status" aria-live="polite"></span>
    </div>
  </form>

  <div id="unlt-done" class="unlt-card unlt-done" hidden>
    <h2>Kousek je uložený</h2>
    <p id="unlt-done-name"></p>
    <p><a class="button button-primary" id="unlt-done-view" target="_blank" rel="noopener">Zobrazit na webu</a> <a class="button" id="unlt-done-edit">Upravit produkt</a> <a class="button" href="<?php echo esc_url(admin_url('edit.php?post_type=product&page=unlt-add-piece')); ?>">Přidat další kousek</a></p>
  </div>
</div>
<?php }

/* Jednorázové stažení modelu pro odstranění pozadí. */
add_action('wp_ajax_unlt_model_install', function () {
    check_ajax_referer('unlt_add', 'nonce');
    if (!current_user_can('manage_woocommerce')) wp_send_json(['ok' => false, 'msg' => 'Na tuto akci nemáte oprávnění. Požádejte správce webu.']);
    if (unlt_model_ready()) wp_send_json(['ok' => true]);
    if (function_exists('set_time_limit')) @set_time_limit(0);
    require_once ABSPATH . 'wp-admin/includes/file.php';
    wp_mkdir_p(unlt_model_dir());
    $tmp = download_url(UNLT_MODEL_SRC, 900);
    if (is_wp_error($tmp)) wp_send_json(['ok' => false, 'msg' => 'Stažení se nepovedlo: ' . $tmp->get_error_message()]);
    if (hash_file('sha256', $tmp) !== UNLT_MODEL_SHA) { @unlink($tmp); wp_send_json(['ok' => false, 'msg' => 'Stažený soubor je poškozený. Zkuste to prosím znovu.']); }
    $ok = @rename($tmp, unlt_model_path()) || (@copy($tmp, unlt_model_path()) && @unlink($tmp));
    if (!$ok) wp_send_json(['ok' => false, 'msg' => 'Soubor se nepodařilo uložit do složky s médii.']);
    @chmod(unlt_model_path(), 0644);
    wp_send_json(['ok' => true]);
});

function unlt_num($v) { return (float) preg_replace('/[^\d.]/', '', str_replace(',', '.', (string) $v)); }

/* Založení produktu. */
add_action('wp_ajax_unlt_add_piece', function () {
    check_ajax_referer('unlt_add', 'nonce');
    if (!current_user_can('edit_products')) wp_send_json(['ok' => false, 'msg' => 'Na přidávání kousků nemáte oprávnění.']);
    $model = sanitize_text_field(wp_unslash($_POST['model'] ?? ''));
    $price = unlt_num(wp_unslash($_POST['price'] ?? ''));
    $regular = unlt_num(wp_unslash($_POST['regular'] ?? ''));
    $status = (($_POST['status'] ?? '') === 'publish' && current_user_can('publish_products')) ? 'publish' : 'draft';
    if ($model === '') wp_send_json(['ok' => false, 'msg' => 'Vyplňte prosím model.', 'field' => 'model']);
    if ($price <= 0) wp_send_json(['ok' => false, 'msg' => 'Vyplňte prosím cenu.', 'field' => 'price']);
    if (empty($_FILES['main']['tmp_name'])) wp_send_json(['ok' => false, 'msg' => 'Nahrajte prosím aspoň jednu fotku.']);

    /* Značka: existující, nebo nová pod kategorií Značky. */
    $parent = get_term_by('slug', 'znacky', 'product_cat');
    $brand = null;
    $brand_id = absint($_POST['brand'] ?? 0);
    $brand_new = sanitize_text_field(wp_unslash($_POST['brand_new'] ?? ''));
    if ($brand_id) {
        $t = get_term($brand_id, 'product_cat');
        if ($t && !is_wp_error($t) && $parent && (int) $t->parent === (int) $parent->term_id) $brand = $t;
    } elseif ($brand_new !== '') {
        if (!current_user_can('manage_product_terms')) wp_send_json(['ok' => false, 'msg' => 'Novou značku může přidat jen správce. Vyberte prosím značku ze seznamu.', 'field' => 'brand']);
        if (!$parent) { $r = wp_insert_term('Značky', 'product_cat', ['slug' => 'znacky']); if (!is_wp_error($r)) $parent = get_term($r['term_id'], 'product_cat'); }
        if ($parent) {
            $ex = get_terms(['taxonomy' => 'product_cat', 'parent' => $parent->term_id, 'name' => $brand_new, 'hide_empty' => false]);
            if (!is_wp_error($ex) && $ex) $brand = $ex[0];
            else { $r = wp_insert_term($brand_new, 'product_cat', ['parent' => $parent->term_id]); if (!is_wp_error($r)) $brand = get_term($r['term_id'], 'product_cat'); }
        }
    }
    if (!$brand) wp_send_json(['ok' => false, 'msg' => 'Vyberte prosím značku.', 'field' => 'brand']);

    $cat_ids = [(int) $brand->term_id];
    foreach (['gender', 'cat'] as $k) {
        $id = absint($_POST[$k] ?? 0);
        if ($id && term_exists($id, 'product_cat')) $cat_ids[] = $id;
    }
    $sku = sanitize_text_field(wp_unslash($_POST['sku'] ?? ''));
    if ($sku !== '' && wc_get_product_id_by_sku($sku)) wp_send_json(['ok' => false, 'msg' => 'Tento interní kód už má jiný kousek.', 'field' => 'sku']);

    require_once ABSPATH . 'wp-admin/includes/image.php';
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';

    $name = trim(mb_strtoupper($brand->name) . ' ' . $model);
    $p = new WC_Product_Simple();
    $p->set_name($name);
    $p->set_status('draft');
    if ($regular > $price) { $p->set_regular_price($regular); $p->set_sale_price($price); } else { $p->set_regular_price($price); }
    $p->set_manage_stock(true); $p->set_stock_quantity(1); $p->set_sold_individually(true);
    $p->set_category_ids(array_values(array_unique($cat_ids)));
    $desc = wp_kses_post(wp_unslash($_POST['desc'] ?? ''));
    if ($desc !== '') $p->set_short_description(wpautop($desc));
    if ($sku !== '') $p->set_sku($sku);
    $pid = $p->save();
    if (!$pid) wp_send_json(['ok' => false, 'msg' => 'Kousek se nepodařilo uložit.']);

    $stav = sanitize_key($_POST['stav'] ?? '');
    if (isset(unlt_stav_options()[$stav])) update_post_meta($pid, '_unl_stav', $stav);
    update_post_meta($pid, '_unl_soucasti', array_values(array_intersect(array_map('sanitize_key', (array) ($_POST['soucasti'] ?? [])), array_keys(unlt_soucasti_options()))));

    $slug = sanitize_title($name);
    $attach = function ($file, $suffix) use ($pid, $name, $slug) {
        $file['name'] = $slug . $suffix . '.jpg';
        $id = media_handle_sideload($file, $pid, $name);
        if (is_wp_error($id)) return $id;
        update_post_meta($id, '_wp_attachment_image_alt', $name);
        return $id;
    };
    $main = $attach($_FILES['main'], '');
    if (is_wp_error($main)) { wp_delete_post($pid, true); wp_send_json(['ok' => false, 'msg' => 'Hlavní fotku se nepodařilo nahrát: ' . $main->get_error_message()]); }
    if (!empty($_POST['processed'])) update_post_meta($main, '_unl_cutout', 1);
    $gallery = []; $failed = 0;
    if (!empty($_FILES['gallery']['tmp_name']) && is_array($_FILES['gallery']['tmp_name'])) {
        foreach ($_FILES['gallery']['tmp_name'] as $i => $tmp) {
            if (!$tmp || $i >= 20) continue;
            $f = ['name' => $_FILES['gallery']['name'][$i], 'type' => $_FILES['gallery']['type'][$i], 'tmp_name' => $tmp, 'error' => $_FILES['gallery']['error'][$i], 'size' => $_FILES['gallery']['size'][$i]];
            $g = $attach($f, '-' . ($i + 2));
            if (is_wp_error($g)) $failed++; else $gallery[] = $g;
        }
    }
    $p = wc_get_product($pid);
    $p->set_image_id($main);
    $p->set_gallery_image_ids($gallery);
    $p->set_status($status);
    $p->save();
    wp_send_json(['ok' => true, 'id' => $pid, 'name' => $name, 'status' => $status, 'view' => get_permalink($pid), 'edit' => get_edit_post_link($pid, 'raw'), 'failed' => $failed]);
});
