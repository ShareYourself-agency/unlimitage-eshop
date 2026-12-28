<?php defined('ABSPATH') || exit; ?>
<section class="hero">
  <img src="<?php echo UNL_IMG; ?>e-three.webp" alt="Hermès Birkin a Louis Vuitton Keepall">
  <canvas id="dust"></canvas>
  <div class="cap"><span class="k sn">Výkup · Komise · Trade-in</span><h1><span><b style="animation-delay:0.35s">Váš</b></span> <span><b style="animation-delay:0.47s">luxus</b></span> <span><b style="animation-delay:0.59s">má</b></span> <span><b style="animation-delay:0.71s">hodnotu</b></span></h1><p>Kabelky, hodinky, šperky i doplňky. Férové ocenění a vyplacení do 5 dnů.</p><a class="dsc lt" href="#nabidka">Získat nabídku</a></div>
  <span class="sc" aria-hidden="true"></span>
</section>

<section class="of" id="nabidka">
  <div>
    <h2 class="rv">Získejte nabídku</h2>
    <p class="lead rv">Ocenění je zdarma a nezávazné. Stačí pár fotek z telefonu.</p>
    <div class="st ln"><b>1</b><div><h3>Pošlete fotky</h3><p>Celek, logo, vnitřek a detaily.</p></div></div>
    <div class="st ln"><b>2</b><div><h3>Férové ocenění</h3><p>Konkrétní částka pro výkup, komisi i výměnu.</p></div></div>
    <div class="st ln"><b>3</b><div><h3>Peníze nebo kredit</h3><p>Pojištěný svoz z celé ČR, nebo osobně v butiku.</p></div></div>
    <div class="ln" style="height:1px"></div>
  </div>
  <form class="fm rv" data-sell novalidate>
    <div class="r"><div><label for="sc">Co prodáváte</label><select id="sc" name="typ"><option>Kabelku</option><option>Hodinky</option><option>Šperk</option><option>Doplněk</option></select></div><div><label for="sz">Značka a model</label><input id="sz" name="model" placeholder="např. Hermès Kelly 28"></div></div>
    <label class="up" for="sf"><b>Nahrát fotky</b><span data-up>Přetáhněte sem nebo vyberte z telefonu</span><input id="sf" name="fotky" type="file" multiple accept="image/*" style="display:none"></label>
    <div class="r"><div><label for="sj">Jméno</label><input id="sj" name="jmeno" autocomplete="name"></div><div><label for="st">Telefon nebo e-mail</label><input id="st" name="kontakt" required></div></div>
    <input type="text" name="web" value="" tabindex="-1" autocomplete="off" aria-hidden="true" style="position:absolute;left:-9999px;width:1px;height:1px;opacity:0">
    <button class="dsc fill" type="submit">Chci nabídku</button>
    <p class="fmsg" role="status" aria-live="polite"></p>
    <small>Nebo rovnou pošlete fotky na <a class="ul" href="https://ig.me/m/unlimitageprague" target="_blank" rel="noopener">Instagram</a> nebo <a class="ul" href="https://wa.me/420773155173" target="_blank" rel="noopener">WhatsApp</a></small>
  </form>
</section>

<section class="ct" style="padding-top:110px"><h2 class="rv">Tři způsoby prodeje</h2></section>
<section class="three">
  <div class="rv"><span class="k sn">Nejrychlejší</span><h3>Výkup</h3><p>Ocenění a vyplacení za férovou cenu do 5 dnů. Expresně vyplatíme na místě ve stejný den.</p></div>
  <div class="rv"><span class="k sn">Nejvyšší částka</span><h3>Komise</h3><p>O prodej se postaráme, abyste za svůj kousek dostali co nejvíce. Vyplácíme po prodeji.</p></div>
  <div class="rv"><span class="k sn">Rovnou na další kousek</span><h3>Výměna</h3><p>Svůj kousek vyměníte za jiný. Výkupní cenu odečteme z ceny vybraného kousku.</p></div>
</section>
