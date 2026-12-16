<?php
/**
 * Plugin Name: Unlimitage Tools
 * Description: Funkce e-shopu UNLIMITAGE Prague: okamžitý převod s QR platbou, hlídání slevy, rychlé přidání kousku a úprava fotek.
 * Author: Share Yourself
 * Version: 0.1.0
 * Requires Plugins: woocommerce
 */
defined('ABSPATH') || exit;
define('UNLT_VER', '0.1.0');
define('UNLT_DIR', plugin_dir_path(__FILE__));
define('UNLT_URL', plugin_dir_url(__FILE__));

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
                'enabled' => ['title' => 'Zapnout', 'type' => 'checkbox', 'label' => 'Nabízet okamžitý převod', 'default' => 'yes'],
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

/** Údaje pro QR platbu (formát SPD) k objednávce placené převodem. Vrací null, pokud chybí IBAN. */
function unlt_qr_payment($order) {
    if (!$order || !in_array($order->get_payment_method(), ['bacs', 'unl_instant'], true) || $order->is_paid()) return null;
    $accounts = (array) get_option('woocommerce_bacs_accounts', []);
    $acc = $accounts ? reset($accounts) : null;
    $iban = $acc ? strtoupper(preg_replace('/\s+/', '', (string) ($acc['iban'] ?? ''))) : '';
    if (!$iban) return null;
    $vs = preg_replace('/\D/', '', (string) $order->get_order_number());
    $spd = 'SPD*1.0*ACC:' . $iban . '*AM:' . number_format((float) $order->get_total(), 2, '.', '') . '*CC:' . $order->get_currency() . ($vs ? '*X-VS:' . substr($vs, 0, 10) : '') . '*MSG:UNLIMITAGE ' . $order->get_order_number();
    return ['spd' => $spd, 'iban' => $iban, 'vs' => $vs, 'account' => trim(($acc['account_number'] ?? '') . (!empty($acc['sort_code']) ? '/' . $acc['sort_code'] : '')), 'name' => $acc['account_name'] ?? '', 'amount' => $order->get_formatted_order_total()];
}
