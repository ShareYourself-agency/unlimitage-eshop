<?php
defined('ABSPATH') || exit;

/* ---------- Okamžitý převod (QR platba) ---------- */
add_action('plugins_loaded', function () {
    if (!class_exists('WC_Gateway_BACS')) return;
    /** Stejný bankovní účet jako u běžného převodu, jen nabízený jako okamžitá platba přes QR kód. */
    class UNL_Gateway_Instant extends WC_Gateway_BACS {
        public function __construct() {
            parent::__construct();
            $this->id = 'unl_instant';
            $this->method_title = 'Okamžitý převod (QR platba)';
            $this->method_description = 'Zákazník zaplatí QR kódem z bankovní aplikace. Používá účet nastavený u platby Bankovní převod.';
            $this->init_form_fields();
            $this->init_settings();
            $this->title = $this->get_option('title', 'Okamžitý převod');
            $this->description = $this->get_option('description', 'QR kód dostanete hned po odeslání objednávky. Platba dorazí během pár vteřin a kousek je váš.');
            $this->instructions = $this->get_option('instructions', '');
            $this->account_details = get_option('woocommerce_bacs_accounts', []);
            add_action('woocommerce_update_options_payment_gateways_' . $this->id, [$this, 'process_admin_options']);
        }
        public function init_form_fields() {
            $this->form_fields = [
                'enabled' => ['title' => 'Zapnout', 'type' => 'checkbox', 'label' => 'Nabízet okamžitý převod', 'default' => 'no'],
                'title' => ['title' => 'Název', 'type' => 'text', 'default' => 'Okamžitý převod'],
                'description' => ['title' => 'Popis', 'type' => 'textarea', 'default' => 'QR kód dostanete hned po odeslání objednávky. Platba dorazí během pár vteřin a kousek je váš.'],
                'instructions' => ['title' => 'Pokyny v e-mailu', 'type' => 'textarea', 'default' => 'Zaplaťte prosím QR kódem nebo převodem na účet níže. Jako variabilní symbol uveďte číslo objednávky.'],
            ];
        }
    }
    add_filter('woocommerce_payment_gateways', function ($g) { array_unshift($g, 'UNL_Gateway_Instant'); return $g; });
});
/* Okamžitý převod je první a předvybraný. */
add_filter('woocommerce_available_payment_gateways', function ($g) {
    if (isset($g['unl_instant'])) { $i = $g['unl_instant']; unset($g['unl_instant']); $g = ['unl_instant' => $i] + $g; }
    return $g;
}, 99);

/** Účet pro měnu objednávky: podle kódu měny v názvu účtu (např. „Unlimitage EUR“), jinak první v seznamu. */
function unlt_pick_account($accounts, $currency) {
    $accounts = array_values(array_filter($accounts, 'is_array'));
    if (!$accounts) return null;
    foreach ($accounts as $a) {
        if ($currency && stripos((string) ($a['account_name'] ?? ''), $currency) !== false) return $a;
    }
    return $accounts[0];
}
/** IBAN z českého čísla účtu ve tvaru [předčíslí-]číslo/kód banky. Vrací '' pokud číslo nejde přečíst. */
function unlt_cz_iban($number, $code = '') {
    $number = preg_replace('/\s+/', '', $number);
    if (strpos($number, '/') !== false) list($number, $code) = explode('/', $number, 2);
    $code = preg_replace('/\D/', '', $code);
    $prefix = '';
    if (strpos($number, '-') !== false) list($prefix, $number) = explode('-', $number, 2);
    if (!preg_match('/^\d{4}$/', $code) || !preg_match('/^\d{2,10}$/', $number) || !preg_match('/^\d{0,6}$/', $prefix)) return '';
    $bban = $code . str_pad($prefix, 6, '0', STR_PAD_LEFT) . str_pad($number, 10, '0', STR_PAD_LEFT);
    $rest = 0;
    foreach (str_split($bban . '123500') as $d) $rest = ($rest * 10 + (int) $d) % 97; // CZ = 12 35, kontrolní číslice 00
    return 'CZ' . str_pad((string) (98 - $rest), 2, '0', STR_PAD_LEFT) . $bban;
}

/** Údaje pro QR platbu (formát SPD) k objednávce placené převodem. Vrací null, pokud chybí IBAN. */
function unlt_qr_payment($order) {
    if (!$order || !in_array($order->get_payment_method(), ['bacs', 'unl_instant'], true) || $order->is_paid()) return null;
    $acc = unlt_pick_account((array) get_option('woocommerce_bacs_accounts', []), $order->get_currency());
    $iban = $acc ? strtoupper(preg_replace('/\s+/', '', (string) ($acc['iban'] ?? ''))) : '';
    if (!$iban && $acc) $iban = unlt_cz_iban((string) ($acc['account_number'] ?? ''), (string) ($acc['sort_code'] ?? ''));
    if (!$iban) return null;
    $vs = preg_replace('/\D/', '', (string) $order->get_order_number());
    $spd = 'SPD*1.0*ACC:' . $iban . '*AM:' . number_format((float) $order->get_total(), 2, '.', '') . '*CC:' . $order->get_currency() . ($vs ? '*X-VS:' . substr($vs, 0, 10) : '') . '*MSG:UNLIMITAGE ' . $order->get_order_number();
    return ['spd' => $spd, 'iban' => $iban, 'vs' => $vs, 'account' => trim(($acc['account_number'] ?? '') . (!empty($acc['sort_code']) ? '/' . $acc['sort_code'] : '')), 'name' => $acc['account_name'] ?? '', 'amount' => $order->get_formatted_order_total()];
}

/* Platební údaje v potvrzovacím e-mailu (u okamžitého převodu je WooCommerce samo nepřidá). */
add_action('woocommerce_email_before_order_table', function ($order, $sent_to_admin, $plain_text = false) {
    if ($sent_to_admin || !$order || $order->get_payment_method() !== 'unl_instant' || !$order->has_status('on-hold')) return;
    $qr = unlt_qr_payment($order);
    if (!$qr) return;
    $rows = ['Částka' => wp_strip_all_tags($qr['amount']), 'Číslo účtu' => $qr['account'], 'IBAN' => $qr['iban'], 'Variabilní symbol' => $qr['vs']];
    if ($plain_text) {
        echo "\nZaplaťte prosím převodem:\n";
        foreach ($rows as $k => $v) if ($v) echo $k . ': ' . $v . "\n";
        echo "\n";
        return;
    }
    echo '<h2>Platba převodem</h2><p>QR kód pro platbu najdete na stránce s potvrzením objednávky. Platbu můžete zadat i ručně:</p><ul>';
    foreach ($rows as $k => $v) if ($v) echo '<li>' . esc_html($k) . ': <strong>' . esc_html($v) . '</strong></li>';
    echo '</ul>';
}, 10, 3);
