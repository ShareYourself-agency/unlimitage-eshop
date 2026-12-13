<?php defined('ABSPATH') || exit; ?>
<section class="hero">
  <img src="<?php echo UNL_IMG; ?>e-birkin.webp" alt="Hermès Birkin s hedvábným šátkem">
  <canvas id="dust"></canvas>
  <div class="cap"><span class="k sn">Ověřený luxury second hand · Praha</span><h1><span><b style="animation-delay:0.35s">Ikony</b></span> <span><b style="animation-delay:0.47s">s</b></span> <span><b style="animation-delay:0.59s">příběhem</b></span></h1><p>Hermès, Chanel, Dior a Louis Vuitton. Každý kousek ověřený a připravený na další kapitolu.</p><a class="dsc lt" href="#vyber">Objevit kolekci</a></div>
  <span class="sc" aria-hidden="true"></span>
</section>

<section class="ct" id="vyber" style="padding-top:96px"><h2 class="rv">Nově naskladněno</h2><p class="rv">Čerstvé přírůstky z butiku. Každý kousek je jen jeden, s garancí originality a popisem stavu, který odpovídá skutečnosti.</p></section>
<div class="sel"><?php echo unl_products(['limit' => 8]); ?></div>
<div class="more rv"><a class="dsc" href="<?php echo esc_url(unl_url('shop')); ?>">Zobrazit všechny novinky</a></div>

<section class="story" id="story"><div class="pin">
  <div class="stt" id="stt"><span class="k sn">Co děláme</span><h2 id="stm">Vybíráme, ověřujeme a předáváme dál ikony luxusní módy. Kabelky, hodinky a šperky, které si zaslouží další kapitolu.</h2></div>
  <div class="cds">
    <a class="cd" href="<?php echo esc_url(unl_url('shop')); ?>"><div class="ph"><img src="<?php echo UNL_IMG; ?>e-birkin.webp" alt="Hermès Birkin se šátkem" style="object-position:center 42%"></div><i class="sn">01 · Nákup</i><h3>Ověřené kousky</h3><p>Každý se zárukou originality.</p><span class="go"><span>Nakupovat</span><b>→</b></span></a>
    <a class="cd" href="<?php echo esc_url(unl_url('prodat')); ?>"><div class="ph"><img src="<?php echo UNL_IMG; ?>e-three.webp" alt="Kabelky Hermès a Louis Vuitton" style="object-position:55% center"></div><i class="sn">02 · Prodej</i><h3>Výkup, komise, výměna</h3><p>Výkup vyplatíme do 5 dnů, expresně i ve stejný den.</p><span class="go"><span>Prodat s námi</span><b>→</b></span></a>
    <a class="cd" href="<?php echo esc_url(unl_url('zakazka')); ?>"><div class="ph"><img src="<?php echo UNL_IMG; ?>e-kelly.webp" alt="Kabelky Hermès Kelly" style="object-position:center 45%"></div><i class="sn">03 · Na zakázku</i><h3>Najdeme, co hledáte</h3><p>Konkrétní Birkin, Kelly nebo Rolex seženeme a ověříme.</p><span class="go"><span>Co umíme sehnat</span><b>→</b></span></a>
  </div>
</div></section>

<section class="ct" style="padding-top:70px"><h2 class="rv">Nakupujte podle značky</h2></section>
<div class="brw rv"><button type="button" class="ar l" aria-label="Předchozí značky" onclick="var s=document.getElementById('brs');s.scrollBy({left:-(s.firstElementChild.offsetWidth+28),behavior:'smooth'})">←</button><button type="button" class="ar r" aria-label="Další značky" onclick="var s=document.getElementById('brs');s.scrollBy({left:s.firstElementChild.offsetWidth+28,behavior:'smooth'})">→</button>
<div class="brs" id="brs">
  <a class="br" href="<?php echo esc_url(unl_cat_url('hermes')); ?>"><div class="ph"><img src="<?php echo UNL_IMG; ?>c-7567.webp" alt="Hermès Birkin 35"></div><h3>Hermès</h3><span class="ul">Objevit</span></a>
  <a class="br" href="<?php echo esc_url(unl_cat_url('chanel')); ?>"><div class="ph"><img src="<?php echo UNL_IMG; ?>c-4172.webp" alt="Chanel Chevron Flap"></div><h3>Chanel</h3><span class="ul">Objevit</span></a>
  <a class="br" href="<?php echo esc_url(unl_cat_url('christian-dior')); ?>"><div class="ph"><img src="<?php echo UNL_IMG; ?>c-5330.webp" alt="Mini Lady Dior"></div><h3>Dior</h3><span class="ul">Objevit</span></a>
  <a class="br" href="<?php echo esc_url(unl_cat_url('louis-vuitton')); ?>"><div class="ph"><img src="<?php echo UNL_IMG; ?>c-6490.webp" alt="Louis Vuitton Alma"></div><h3>Louis Vuitton</h3><span class="ul">Objevit</span></a>
  <a class="br" href="<?php echo esc_url(unl_cat_url('rolex')); ?>"><div class="ph f"><img src="<?php echo UNL_IMG; ?>k-6815.webp" alt="Rolex Datejust"></div><h3>Rolex</h3><span class="ul">Objevit</span></a>
  <a class="br" href="<?php echo esc_url(unl_cat_url('cartier')); ?>"><div class="ph f"><img src="<?php echo UNL_IMG; ?>k-0196.webp" alt="Cartier Love"></div><h3>Cartier</h3><span class="ul">Objevit</span></a>
  <a class="br" href="<?php echo esc_url(unl_cat_url('gucci')); ?>"><div class="ph"><img src="<?php echo UNL_IMG; ?>c-4031.webp" alt="Gucci GG Marmont"></div><h3>Gucci</h3><span class="ul">Objevit</span></a>
  <a class="br" href="<?php echo esc_url(unl_cat_url('celine')); ?>"><div class="ph"><img src="<?php echo UNL_IMG; ?>c-4484.webp" alt="Celine Classic Box"></div><h3>Celine</h3><span class="ul">Objevit</span></a>
</div></div>

<section id="sluzby">
  <div class="numw" id="numw"><div class="pin">
    <video autoplay muted loop playsinline preload="metadata"><source src="https://videos.pexels.com/video-files/7677321/7677321-hd_1920_1080_25fps.mp4" type="video/mp4"></video>
    <div class="nin">
      <div class="nl2"><i class="bar2" id="nbar"></i><span class="k sn">Proč nakupovat u nás</span><a>Záruka originality</a><a>Rychlé vyplacení</a><a>Garance odkupu</a></div>
      <div class="nst">
        <div class="sl" data-v="100" data-d="0"><b><span>100</span><small>%</small></b><h3>Záruka originality</h3><p>Na každý kousek dáváme záruku originality. Pokud by se ukázal opak, vrátíme vám peníze.</p></div>
        <div class="sl" data-v="5" data-d="0"><b><span>5</span><small>dní</small></b><h3>Vyplacení výkupu</h3><p>Váš kousek oceníme a férovou cenu vyplatíme do 5 dnů. Expresně i na místě ve stejný den.</p></div>
        <div class="sl" data-v="12" data-d="0"><b><span>12</span><small>měsíců</small></b><h3>Garance zpětného odkupu</h3><p>Vybrané kousky od vás odkoupíme zpět za předem danou cenu.</p></div>
      </div>
    </div>
    <span class="ncnt sn" id="ncnt">01 / 03</span>
  </div></div>
  <div class="srv">
    <a class="sr ln" href="<?php echo esc_url(unl_url('prodat')); ?>"><i class="sn">01</i><h3>Výkup a komise</h3><p>Férová cena vyplacená do 5 dnů, nebo vyšší částka v komisním prodeji.</p><em>→</em></a>
    <a class="sr ln" href="<?php echo esc_url(unl_url('prodat')); ?>"><i class="sn">02</i><h3>Trade-in</h3><p>Vyměňte svůj kousek za kredit na další nákup u nás.</p><em>→</em></a>
    <a class="sr ln" href="#"><i class="sn">03</i><h3>Garance odkupu</h3><p>Vybrané kousky odkoupíme zpět za předem danou cenu.</p><em>→</em></a>
    <a class="sr ln" href="<?php echo esc_url(unl_url('zakazka')); ?>"><i class="sn">04</i><h3>Na zakázku</h3><p>Sháníme konkrétní Birkin, Kelly i Rolex.</p><em>→</em></a>
    <a class="sr ln" href="#"><i class="sn">05</i><h3>Kontrola autenticity</h3><p>Ověříme i kabelku, kterou jste koupili jinde.</p><em>→</em></a>
    <div class="last ln"></div>
  </div>
</section>

<div class="btw" id="butik"><section class="bt">
  <div class="ph rv"><div class="m"><img src="<?php echo UNL_IMG; ?>e-butik.webp" alt="Butik Unlimitage Na Příkopě" style="object-position:center 45%"></div><div class="s"><img src="<?php echo UNL_IMG; ?>e-founder.webp" alt="David Jablonski, zakladatel Unlimitage" style="object-position:center 20%"></div></div>
  <div>
    <span class="k sn rv">Butik v centru Prahy</span>
    <h2 class="rv">Přijďte si vše vyzkoušet naživo</h2>
    <p class="lead rv">Stovky kousků na jednom místě. Každý si můžete vzít do ruky, prohlédnout zblízka a porovnat s ostatními.</p>
    <dl><div class="ln"><dt>Adresa</dt><dd>Na Příkopě 23, Pánská pasáž</dd></div><div class="ln"><dt>Otevřeno</dt><dd>Pondělí až sobota, 10:30–17:30</dd></div><div class="ln"><dt>Telefon</dt><dd>+420 773 155 173</dd></div><div class="ln" style="padding:0"></div></dl>
    <div class="b rv"><a class="dsc fill" href="https://unlimitage.reservio.com" target="_blank" rel="noopener">Rezervovat schůzku</a><a class="dsc" href="<?php echo esc_url(unl_url('butik')); ?>">Více o butiku</a></div>
  </div>
</section></div>
