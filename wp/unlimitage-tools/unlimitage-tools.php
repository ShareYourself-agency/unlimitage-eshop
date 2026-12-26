<?php
/**
 * Plugin Name: Unlimitage Tools
 * Description: Funkce e-shopu UNLIMITAGE Prague: okamžitý převod s QR platbou, hlídání slevy, rychlé přidání kousku s úpravou fotek a přihlášení k newsletteru (Ecomail).
 * Author: Share Yourself
 * Version: 1.0.0
 * Requires Plugins: woocommerce
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 */
defined('ABSPATH') || exit;
define('UNLT_VER', '1.0.0');
define('UNLT_DIR', plugin_dir_path(__FILE__));
define('UNLT_URL', plugin_dir_url(__FILE__));

/** Stav kousku (pole _unl_stav). */
function unlt_stav_options() {
    return ['nove' => 'Nové, nenošené', 'jako-nove' => 'Jako nové', 'velmi-dobry' => 'Velmi dobrý', 'dobry' => 'Dobrý'];
}
/** Co je součástí balení (pole _unl_soucasti). */
function unlt_soucasti_options() {
    return ['dustbag' => 'Prachový sáček', 'krabice' => 'Krabice', 'certifikat' => 'Certifikát pravosti', 'uctenka' => 'Účtenka', 'popruh' => 'Popruh', 'zamek' => 'Zámek a klíčky'];
}

require_once UNLT_DIR . 'inc/gateway.php';
require_once UNLT_DIR . 'inc/watch.php';
require_once UNLT_DIR . 'inc/newsletter.php';
require_once UNLT_DIR . 'inc/product-fields.php';
require_once UNLT_DIR . 'inc/add-piece.php';
