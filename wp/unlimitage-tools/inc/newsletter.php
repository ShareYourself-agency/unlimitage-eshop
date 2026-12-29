<?php
/**
 * Newsletter přes Ecomail. Klíč API a seznam se zadávají v administraci (Nastavení → Unlimitage),
 * formulář v patičce šablony se zobrazí až po jejich vyplnění.
 */
defined('ABSPATH') || exit;

function unlt_ecomail() {
    $o = get_option('unlt_ecomail', []);
    return ['key' => trim((string) ($o['key'] ?? '')), 'list' => absint($o['list'] ?? 0)];
}
function unlt_ecomail_ready() { $e = unlt_ecomail(); return $e['key'] !== '' && $e['list'] > 0; }

add_action('admin_menu', function () {
    add_options_page('Unlimitage', 'Unlimitage', 'manage_options', 'unlimitage', 'unlt_settings_page');
});
add_action('admin_init', function () {
    register_setting('unlt_settings', 'unlt_ecomail', ['type' => 'array', 'sanitize_callback' => function ($in) {
        $old = unlt_ecomail();
        $key = isset($in['key']) ? trim(sanitize_text_field($in['key'])) : '';
        /* Prázdné pole klíč nemaže, aby ho nešlo omylem smazat uložením formuláře. */
        return ['key' => $key !== '' ? $key : $old['key'], 'list' => absint($in['list'] ?? 0)];
    }]);
});
/* Hodnocení na Google: čísla se zadávají ručně, web je jen zobrazuje s odkazem na recenze. */
function unlt_reviews() {
    $o = (array) get_option('unlt_reviews', []);
    return ['rating' => min(5, max(0, (float) ($o['rating'] ?? 0))), 'count' => absint($o['count'] ?? 0), 'url' => (string) ($o['url'] ?? '')];
}
add_action('admin_init', function () {
    register_setting('unlt_settings', 'unlt_reviews', ['type' => 'array', 'sanitize_callback' => function ($in) {
        $in = (array) $in;
        return ['rating' => min(5, max(0, round((float) str_replace(',', '.', (string) ($in['rating'] ?? '')), 1))), 'count' => absint($in['count'] ?? 0), 'url' => esc_url_raw(trim((string) ($in['url'] ?? '')))];
    }]);
});
function unlt_settings_page() {
    $e = unlt_ecomail(); $rv = unlt_reviews(); ?>
    <div class="wrap"><h1>Unlimitage</h1>
    <form method="post" action="options.php"><?php settings_fields('unlt_settings'); ?>
      <h2>Newsletter (Ecomail)</h2>
      <p>Po vyplnění se v patičce webu zobrazí pole pro přihlášení k odběru novinek. Klíč API najdete v Ecomailu v sekci Správa účtu → Pro vývojáře, ID seznamu v adrese seznamu kontaktů.</p>
      <table class="form-table" role="presentation">
        <tr><th scope="row"><label for="unlt_key">Klíč API</label></th><td><input type="password" id="unlt_key" name="unlt_ecomail[key]" value="" class="regular-text" autocomplete="new-password" placeholder="<?php echo $e['key'] !== '' ? 'Klíč je uložený. Vyplňte jen při změně.' : ''; ?>"></td></tr>
        <tr><th scope="row"><label for="unlt_list">ID seznamu kontaktů</label></th><td><input type="number" min="1" id="unlt_list" name="unlt_ecomail[list]" value="<?php echo $e['list'] ? (int) $e['list'] : ''; ?>" class="small-text"></td></tr>
      </table>
      <p><strong>Stav:</strong> <?php echo unlt_ecomail_ready() ? 'formulář se na webu zobrazuje.' : 'formulář je skrytý, dokud nevyplníte klíč i seznam.'; ?></p>
      <h2>Hodnocení na Google</h2>
      <p>V dolní části patičky se zobrazí hvězdičky, průměr a počet recenzí s odkazem na Google. Čísla se sama neaktualizují, upravte je tu čas od času podle profilu firmy na Googlu. Prázdný odkaz nebo nulový počet widget skryje.</p>
      <table class="form-table" role="presentation">
        <tr><th scope="row"><label for="unlt_rv_rating">Průměrné hodnocení</label></th><td><input type="text" inputmode="decimal" id="unlt_rv_rating" name="unlt_reviews[rating]" value="<?php echo $rv['rating'] ? esc_attr(number_format($rv['rating'], 1, ',', '')) : ''; ?>" class="small-text" placeholder="4,9"></td></tr>
        <tr><th scope="row"><label for="unlt_rv_count">Počet recenzí</label></th><td><input type="number" min="0" id="unlt_rv_count" name="unlt_reviews[count]" value="<?php echo $rv['count'] ? (int) $rv['count'] : ''; ?>" class="small-text"></td></tr>
        <tr><th scope="row"><label for="unlt_rv_url">Odkaz na recenze</label></th><td><input type="url" id="unlt_rv_url" name="unlt_reviews[url]" value="<?php echo esc_attr($rv['url']); ?>" class="regular-text code"></td></tr>
      </table>
      <h2>Platba převodem a QR kód</h2>
      <p>Číslo účtu a IBAN pro QR platbu se berou z nastavení <a href="<?php echo esc_url(admin_url('admin.php?page=wc-settings&tab=checkout&section=bacs')); ?>">WooCommerce → Platby → Bankovní převod</a>. Okamžitý převod se zapíná <a href="<?php echo esc_url(admin_url('admin.php?page=wc-settings&tab=checkout&section=unl_instant')); ?>">tamtéž</a>.</p>
      <?php submit_button('Uložit'); ?>
    </form></div>
<?php }

/* Formulář v patičce (šablona volá akci unl_newsletter_form, jen pokud je něco připojeno). */
add_action('init', function () {
    if (!unlt_ecomail_ready()) return;
    add_action('unl_newsletter_form', function () { ?>
        <form class="unl-news" novalidate>
          <label class="screen-reader-text" for="unl-news-email">Váš e-mail</label>
          <input type="email" id="unl-news-email" name="email" required placeholder="Váš e-mail" autocomplete="email">
          <input type="text" name="web" value="" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0">
          <button type="submit" class="sn">Odebírat</button>
        </form>
        <p class="unl-news-msg" role="status" aria-live="polite"></p>
        <p class="unl-news-note">Odesláním souhlasíte se zasíláním novinek. Odhlásit se můžete kdykoli odkazem v e-mailu.</p>
    <?php });
});
add_action('wp_footer', function () {
    if (!unlt_ecomail_ready()) return; ?>
    <script>
    (function(){var f=document.querySelector('form.unl-news');if(!f)return;var m=document.querySelector('.unl-news-msg');
    f.addEventListener('submit',function(e){e.preventDefault();var d=new FormData(f);d.append('action','unlt_newsletter');d.append('nonce','<?php echo esc_js(wp_create_nonce('unlt_news')); ?>');
      var b=f.querySelector('button');b.disabled=true;m.textContent='';
      fetch('<?php echo esc_url(admin_url('admin-ajax.php')); ?>',{method:'POST',body:d,credentials:'same-origin'}).then(function(r){return r.json()}).then(function(r){
        m.textContent=r.msg||'';if(r.ok){f.reset();f.style.display='none'}b.disabled=false}).catch(function(){m.textContent='Přihlášení se nepovedlo, zkuste to prosím znovu.';b.disabled=false})});})();
    </script>
<?php }, 30);

function unlt_newsletter_ajax() {
    if (!check_ajax_referer('unlt_news', 'nonce', false)) wp_send_json(['ok' => false, 'msg' => 'Platnost stránky vypršela, načtěte ji prosím znovu.']);
    if (!empty($_POST['web'])) wp_send_json(['ok' => true, 'msg' => 'Děkujeme, jste přihlášeni.']); /* past na roboty */
    $email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    if (!is_email($email)) wp_send_json(['ok' => false, 'msg' => 'Zkontrolujte prosím e-mailovou adresu.']);
    $ip = isset($_SERVER['REMOTE_ADDR']) ? md5($_SERVER['REMOTE_ADDR']) : 'x';
    $n = (int) get_transient('unlt_news_' . $ip);
    if ($n >= 5) wp_send_json(['ok' => false, 'msg' => 'Příliš mnoho pokusů, zkuste to prosím za chvíli.']);
    set_transient('unlt_news_' . $ip, $n + 1, 10 * MINUTE_IN_SECONDS);
    $e = unlt_ecomail();
    if (!unlt_ecomail_ready()) wp_send_json(['ok' => false, 'msg' => 'Přihlášení teď není dostupné.']);
    $res = wp_remote_post('https://api2.ecomailapp.cz/lists/' . $e['list'] . '/subscribe', [
        'timeout' => 12,
        'headers' => ['key' => $e['key'], 'Content-Type' => 'application/json'],
        'body' => wp_json_encode(['subscriber_data' => ['email' => $email, 'source' => 'web-unlimitage'], 'trigger_autoresponders' => true, 'update_existing' => true, 'resubscribe' => false]),
    ]);
    $code = is_wp_error($res) ? 0 : (int) wp_remote_retrieve_response_code($res);
    if ($code >= 200 && $code < 300) wp_send_json(['ok' => true, 'msg' => 'Děkujeme, jste přihlášeni k odběru novinek.']);
    error_log('Unlimitage Tools: Ecomail vrátil ' . ($code ?: (is_wp_error($res) ? $res->get_error_message() : 'chybu')));
    wp_send_json(['ok' => false, 'msg' => 'Přihlášení se nepovedlo, zkuste to prosím znovu.']);
}
add_action('wp_ajax_unlt_newsletter', 'unlt_newsletter_ajax');
add_action('wp_ajax_nopriv_unlt_newsletter', 'unlt_newsletter_ajax');
