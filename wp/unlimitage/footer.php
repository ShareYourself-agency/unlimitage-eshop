<?php defined('ABSPATH') || exit; ?>
<section class="nl">
  <span class="k sn rv">Přednostní novinky</span>
  <h2 class="rv">Buďte u nových kousků první</h2>
  <p class="rv">Nové kousky ukazujeme nejdřív v našich skupinkách. Na Instagram a web se dostanou později.</p>
  <div class="ch">
    <a class="rv" href="https://www.instagram.com/unlimitageprague" target="_blank" rel="noopener"><svg viewBox="0 0 24 24"><rect x="3.5" y="3.500" width="17" height="17" rx="4.500"/><circle cx="12" cy="12" r="4"/><circle cx="17" cy="7" r=".6"/></svg><b>Instagram</b><span>@unlimitageprague</span><em>Sledovat →</em></a>
    <a class="rv" href="https://chat.whatsapp.com/ByLZ8kzGGeaHOZUGvyNnOV" target="_blank" rel="noopener"><svg viewBox="0 0 24 24"><path d="M4 20l1.300-4.200A8 8 0 1 1 8.400 19L4 20z"/><path d="M9.300 8.800c0 3 2.600 5.600 5.600 5.600l1-1.500-2-.9-.8.800c-.9-.4-1.700-1.200-2.100-2.100l.8-.8-.9-2-1.600.9z"/></svg><b>WhatsApp</b><span>Skupina s novinkami</span><em>Přidat se →</em></a>
    <a class="rv" href="https://t.me/unlimitage" target="_blank" rel="noopener"><svg viewBox="0 0 24 24"><path d="M20.500 4.500L3.500 11l5.200 1.900 1.900 5.600 3-3.700 4.300 3.200 2.600-13.500z"/><path d="M8.700 12.900l8.300-5.400-6.400 6.700"/></svg><b>Telegram</b><span>Kanál s novinkami</span><em>Přidat se →</em></a>
  </div>
  <?php if (has_action('unl_newsletter_form')) : ?>
  <p class="or sn">Nebo vám novinky pošleme e-mailem</p>
  <?php do_action('unl_newsletter_form'); ?>
  <?php endif; ?>
</section>
<footer>
  <div class="ft"><div class="c">
    <div><h4>Zákazník</h4><a href="<?php echo esc_url(unl_url('butik')); ?>">Kontakt</a><a href="<?php echo esc_url(UNL_IG); ?>" target="_blank" rel="noopener">Napsat na Instagram</a><a href="tel:+420773155173">+420&nbsp;773&nbsp;155&nbsp;173</a><a href="<?php echo esc_url(unl_page_url(['doprava-a-platba'])); ?>">Doprava a platba</a><a href="<?php echo esc_url(unl_url('ucet')); ?>">Můj účet</a></div>
    <div><h4>Unlimitage</h4><a href="<?php echo esc_url(unl_url('onas')); ?>">O nás</a><a href="<?php echo esc_url(unl_url('butik')); ?>">Butik Na Příkopě 23</a><a href="<?php echo esc_url(unl_url('zakazka')); ?>">Seženeme na přání</a><a href="<?php echo esc_url(unl_url('prodat')); ?>">Prodejte s námi</a><a href="<?php echo esc_url(unl_url('autenticita')); ?>">Kontrola autenticity</a></div>
    <div><h4>Právní informace</h4><a href="<?php echo esc_url(unl_page_url(['obchodni-podminky'])); ?>">Obchodní podmínky</a><?php if (function_exists('get_privacy_policy_url') && get_privacy_policy_url()) : ?><a href="<?php echo esc_url(get_privacy_policy_url()); ?>">Ochrana osobních údajů</a><?php endif; ?><a href="<?php echo esc_url(unl_page_url(['reklamace'])); ?>">Reklamace</a></div>
    <div><h4>Připojte se</h4><a href="https://www.instagram.com/unlimitageprague" target="_blank" rel="noopener">Instagram</a><a href="https://chat.whatsapp.com/ByLZ8kzGGeaHOZUGvyNnOV" target="_blank" rel="noopener">WhatsApp skupina</a><a href="https://t.me/unlimitage" target="_blank" rel="noopener">Telegram</a><a href="https://www.facebook.com/profile.php?id=100070354183798" target="_blank" rel="noopener">Facebook</a><span>Po–So 10:30–17:30</span></div>
  </div></div>
  <div class="trust"><div><span>Pravost ověřujeme přes</span><img src="<?php echo UNL_IMG; ?>entrupy-dark.png" alt="Entrupy" width="294" height="78" loading="lazy"><img src="<?php echo UNL_IMG; ?>legitapp-dark.png" alt="Legit App" width="506" height="99" loading="lazy"></div><?php $unl_rv = function_exists('unlt_reviews') ? unlt_reviews() : null;
  if ($unl_rv && $unl_rv['url'] && $unl_rv['count'] && $unl_rv['rating']) :
    $unl_n = $unl_rv['count']; $unl_w = $unl_n === 1 ? 'recenze' : ($unl_n >= 2 && $unl_n <= 4 ? 'recenze' : 'recenzí'); ?><a class="grev" href="<?php echo esc_url($unl_rv['url']); ?>" target="_blank" rel="noopener" aria-label="Hodnocení <?php echo esc_attr(number_format($unl_rv['rating'], 1, ',', '')); ?> z 5 na Google, <?php echo (int) $unl_n . ' ' . $unl_w; ?>"><span class="st" aria-hidden="true"><i style="width:<?php echo esc_attr(round($unl_rv['rating'] / 5 * 100, 1)); ?>%"></i></span><b><?php echo esc_html(number_format($unl_rv['rating'], 1, ',', '')); ?></b><span><?php echo esc_html(number_format_i18n($unl_n) . ' ' . $unl_w); ?> na Google</span></a><?php endif; ?><div class="pay"><span>Platba</span><img src="<?php echo UNL_IMG; ?>pay-applepay.png" alt="Apple Pay" width="389" height="160" loading="lazy"><img src="<?php echo UNL_IMG; ?>pay-mastercard.png" alt="Mastercard" width="300" height="233" loading="lazy"></div></div>
  <div class="end"><?php echo unl_switch(); ?><span><b>© <?php echo esc_html(date('Y')); ?> Unlimitage Prague</b></span></div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
