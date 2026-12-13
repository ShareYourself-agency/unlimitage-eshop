<?php defined('ABSPATH') || exit; ?>
<section class="fh">
  <span class="k sn" data-favn>Oblíbené</span>
  <h1>Vaše oblíbené kousky</h1>
  <p>Kousky, které jste si uložili srdíčkem. Pamatujeme si je i bez přihlášení, takže je tu najdete i příště.</p>
</section>
<div class="sel" data-favgrid></div>
<div class="fe" data-favempty><svg viewBox="0 0 24 24"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg><p>Zatím tu nic nemáte. Kousek si uložíte srdíčkem v rohu fotky.</p><a class="dsc fill" href="<?php echo esc_url(unl_url('shop')); ?>">Prohlédnout nabídku</a></div>
<div class="fb" data-favfull><a class="dsc" href="<?php echo esc_url(unl_url('shop')); ?>">Pokračovat v nákupu</a><a class="dsc fill" href="https://ig.me/m/unlimitageprague" target="_blank" rel="noopener">Zeptat se na kousek</a></div>

<section class="ct" style="padding-top:110px"><h2 class="rv">Mohlo by se vám líbit</h2></section>
<div class="sel"><?php echo unl_products(['limit' => 4, 'orderby' => 'rand']); ?></div>
