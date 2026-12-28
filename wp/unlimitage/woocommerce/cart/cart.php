<?php
/** Košík. Přepisuje šablonu WooCommerce cart/cart.php. */
defined('ABSPATH') || exit;
do_action('woocommerce_before_cart'); ?>
<form class="woocommerce-cart-form kp" action="<?php echo esc_url(wc_get_cart_url()); ?>" method="post">
  <?php do_action('woocommerce_before_cart_table'); ?>
  <div class="cl">
    <?php do_action('woocommerce_before_cart_contents');
    foreach (WC()->cart->get_cart() as $key => $item) :
        $p = apply_filters('woocommerce_cart_item_product', $item['data'], $item, $key);
        if (!$p || !$p->exists() || $item['quantity'] <= 0) continue;
        $brand = unl_brand($p->get_id()); ?>
    <div class="cr woocommerce-cart-form__cart-item">
      <a class="im" href="<?php echo esc_url($p->get_permalink()); ?>"><?php echo $p->get_image_id() ? wp_get_attachment_image($p->get_image_id(), unl_size($p->get_image_id(), 'unl-card'), false, ['alt' => '']) : wc_placeholder_img('unl-card'); ?></a>
      <div><b class="sn"><?php echo esc_html($brand ? $brand->name : ''); ?></b><span><?php echo esc_html(unl_model($p, $brand)); ?></span><small>Jediný kus · skladem v butiku</small>
        <a class="ul rm" href="<?php echo esc_url(wc_get_cart_remove_url($key)); ?>" aria-label="Odebrat z košíku">Odebrat</a></div>
      <em><?php echo apply_filters('woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal($p, $item['quantity']), $item, $key); ?></em>
    </div>
    <?php endforeach;
    do_action('woocommerce_cart_contents'); ?>
    <?php if (wc_coupons_enabled()) : ?>
    <div class="cp"><label for="coupon_code" class="screen-reader-text">Slevový kód</label><input type="text" name="coupon_code" id="coupon_code" placeholder="Slevový kód"><button type="submit" class="dsc" name="apply_coupon" value="1">Použít</button></div>
    <?php endif; ?>
    <?php do_action('woocommerce_cart_actions'); wp_nonce_field('woocommerce-cart', 'woocommerce-cart-nonce'); do_action('woocommerce_after_cart_contents'); ?>
  </div>
  <aside class="sm">
    <h3>Souhrn</h3>
    <div class="sum">
      <?php foreach (WC()->cart->get_coupons() as $code => $coupon) : ?><div><span class="sn">Sleva <?php echo esc_html($code); ?></span><span><?php wc_cart_totals_coupon_html($coupon); ?></span></div><?php endforeach; ?>
      <div><span class="sn">Doprava</span><span>Pojištěná, zdarma</span></div>
      <div class="t"><span class="sn">Celkem</span><span><?php wc_cart_totals_order_total_html(); ?></span></div>
      <a class="dsc fill checkout-button" href="<?php echo esc_url(wc_get_checkout_url()); ?>">Pokračovat k objednávce</a>
      <a class="dsc" href="<?php echo esc_url(unl_url('shop')); ?>">Pokračovat v nákupu</a>
      <p>Platit můžete bankovním převodem, kartou, Apple Pay, Google Pay nebo hotově.</p>
    </div>
  </aside>
  <?php do_action('woocommerce_after_cart_table'); ?>
</form>
<?php do_action('woocommerce_after_cart');
