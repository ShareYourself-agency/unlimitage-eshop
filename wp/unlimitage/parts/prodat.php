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
  <form class="fm rv" onsubmit="event.preventDefault();this.querySelector('button').textContent='Odesláno, ozveme se vám'">
    <div class="r"><div><label for="c">Co prodáváte</label><select id="c"><option>Kabelku</option><option>Hodinky</option><option>Šperk</option><option>Doplněk</option></select></div><div><label for="z">Značka a model</label><input id="z" placeholder="např. Hermès Kelly 28"></div></div>
    <label class="up" for="fo"><b>Nahrát fotky</b>Přetáhněte sem nebo vyberte z telefonu<input id="fo" type="file" multiple accept="image/*" style="display:none"></label>
    <div class="r"><div><label for="j">Jméno</label><input id="j" autocomplete="name"></div><div><label for="t">Telefon nebo e-mail</label><input id="t"></div></div>
    <button class="dsc fill" type="submit">Chci nabídku</button>
    <small>Nebo rovnou pošlete fotky na <a class="ul" href="https://ig.me/m/unlimitageprague" target="_blank" rel="noopener">Instagram</a> nebo <a class="ul" href="https://wa.me/420773155173" target="_blank" rel="noopener">WhatsApp</a></small>
  </form>
</section>

<section class="ct" style="padding-top:110px"><h2 class="rv">Tři způsoby prodeje</h2></section>
<section class="three">
  <div class="rv"><span class="k sn">Nejrychlejší</span><h3>Výkup</h3><p>Ocenění a vyplacení za férovou cenu do 5 dnů. Expresně vyplatíme na místě ve stejný den.</p></div>
  <div class="rv"><span class="k sn">Nejvyšší částka</span><h3>Komise</h3><p>Prodáme za vás, vyplácíme po prodeji.</p></div>
  <div class="rv"><span class="k sn">Rovnou na další kousek</span><h3>Trade-in</h3><p>Výměna za kredit na nákup u nás.</p></div>
</section>
