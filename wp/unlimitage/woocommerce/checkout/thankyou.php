<?php
/** Potvrzení objednávky. Přepisuje šablonu WooCommerce checkout/thankyou.php. */
defined('ABSPATH') || exit;
if (!$order) { echo '<section class="th"><h1>Děkujeme za objednávku</h1><p>Potvrzení jsme vám poslali na e-mail.</p></section>'; return; }
if ($order->has_status('failed')) : ?>
<section class="th"><span class="ok no">!</span><h1>Platba se nepovedla</h1><p>Objednávku máme uloženou, jen se nepodařilo dokončit platbu. Zkuste to prosím znovu.</p>
  <div class="tb2"><a class="dsc fill" href="<?php echo esc_url($order->get_checkout_payment_url()); ?>">Zaplatit znovu</a></div></section>
<?php return; endif;
$qr = function_exists('unlt_qr_payment') ? unlt_qr_payment($order) : null; ?>
<section class="th">
  <span class="ok">✓</span>
  <h1>Děkujeme za objednávku</h1>
  <p>Potvrzení jsme vám poslali na <?php echo esc_html($order->get_billing_email()); ?>. Kousek máme pro vás odložený.</p>
  <p class="no sn">Objednávka č. <?php echo esc_html($order->get_order_number()); ?></p>
</section>
<?php if ($qr) : ?>
<div class="py">
  <div class="qr" id="unl-qr" data-spd="<?php echo esc_attr($qr['spd']); ?>" role="img" aria-label="QR kód pro platbu"></div>
  <div><h3>Zaplaťte převodem</h3><p>Naskenujte QR kód v bankovní aplikaci, nebo zadejte platbu ručně.</p>
    <dl><dt>Částka</dt><dd><?php echo wp_kses_post($qr['amount']); ?></dd><?php if ($qr['account']) : ?><dt>Účet</dt><dd><?php echo esc_html($qr['account']); ?></dd><?php endif; ?><dt>IBAN</dt><dd><?php echo esc_html($qr['iban']); ?></dd><?php if ($qr['vs']) : ?><dt>Var. symbol</dt><dd><?php echo esc_html($qr['vs']); ?></dd><?php endif; ?></dl></div>
</div>
<?php endif; ?>
<div class="nx">
  <div><i class="sn">01</i><h4>Platba</h4><p><?php echo $order->is_paid() ? 'Platbu jsme přijali.' : 'Jakmile platbu uvidíme, pošleme vám potvrzení.'; ?></p></div>
  <div><i class="sn">02</i><h4>Příprava</h4><p>Kousek ještě jednou zkontrolujeme a zabalíme.</p></div>
  <div><i class="sn">03</i><h4>Převzetí</h4><p>Vyzvednete si ho v butiku, nebo ho do 24 hodin odešleme.</p></div>
</div>
<div class="ord"><?php do_action('woocommerce_thankyou_' . $order->get_payment_method(), $order->get_id()); do_action('woocommerce_thankyou', $order->get_id()); ?></div>
<div class="tb2"><a class="dsc fill" href="<?php echo esc_url(home_url('/')); ?>">Zpět na úvod</a><a class="dsc" href="<?php echo esc_url(UNL_IG); ?>" target="_blank" rel="noopener">Máte dotaz? Napište nám</a></div>
