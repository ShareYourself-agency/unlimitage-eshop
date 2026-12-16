<?php
/** Objednávka. Přepisuje šablonu WooCommerce checkout/form-checkout.php. */
defined('ABSPATH') || exit;
do_action('woocommerce_before_checkout_form', $checkout);
if (!$checkout->is_registration_enabled() && $checkout->is_registration_required() && !is_user_logged_in()) {
    echo '<p class="empty">' . esc_html(apply_filters('woocommerce_checkout_must_be_logged_in_message', 'Pro dokončení objednávky se prosím přihlaste.')) . '</p>';
    return;
} ?>
<form name="checkout" method="post" class="checkout woocommerce-checkout ck" action="<?php echo esc_url(wc_get_checkout_url()); ?>" enctype="multipart/form-data" aria-label="Objednávka">
  <div class="ckl">
    <?php if ($checkout->get_checkout_fields()) : ?>
    <?php do_action('woocommerce_checkout_before_customer_details'); ?>
    <h2><i>01</i>Kontakt a doručení</h2>
    <div id="customer_details"><?php do_action('woocommerce_checkout_billing'); do_action('woocommerce_checkout_shipping'); ?></div>
    <?php do_action('woocommerce_checkout_after_customer_details'); ?>
    <?php endif; ?>
    <h2><i>02</i>Platba</h2>
    <?php woocommerce_checkout_payment(); ?>
  </div>
  <aside class="sm">
    <h3 id="order_review_heading">Váš košík</h3>
    <?php do_action('woocommerce_checkout_before_order_review'); ?>
    <div id="order_review" class="woocommerce-checkout-review-order"><?php do_action('woocommerce_checkout_order_review'); ?></div>
    <?php do_action('woocommerce_checkout_after_order_review'); ?>
  </aside>
</form>
<?php do_action('woocommerce_after_checkout_form', $checkout);
