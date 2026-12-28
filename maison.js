(function(){
/* id, značka, model, cena, stav nové (nenošené), d/p/u, původní cena před slevou; d = dámské / p = pánské / u = unisex */
var P=[['3824','Chanel','Classic Medium Double Flap',160000,0,'d'],['4096','Christian Dior','Lady Dior Python',95000,0,'d'],['4484','Celine','Classic Box Lizard',57500,1,'d'],['6767','Louis Vuitton','Pochette Voyage MM',19000,1,'p'],['7567','Hermès','Birkin 35 Blue Electric',329000,0,'u'],['5330','Christian Dior','Mini Lady Dior Embroidery',85000,1,'d'],['4172','Chanel','Chevron Quilted Flap Red',72000,0,'d'],['3843','Chanel','Wallet on Chain',39900,0,'d'],['6755','Fendi','Mini Peekaboo',31500,0,'d',37000],['4031','Gucci','GG Marmont Chevron',32500,0,'d'],['4061','Gucci','GG Marmont',28500,0,'d'],['6490','Louis Vuitton','Alma GM Multicolore',24500,0,'d'],['6990','Louis Vuitton','Mini Pochette',12500,0,'u']];
var RATE=24.32,cur='CZK',cart=[],fav=[];
try{cur=localStorage.getItem('cur')||'CZK';fav=JSON.parse(localStorage.getItem('fav')||'[]');cart=JSON.parse(sessionStorage.getItem('cart')||'[]')}catch(e){}
var HEART='<svg class="i" viewBox="0 0 24 24"><path d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1-1.1a5.5 5.5 0 0 0-7.8 7.8l1 1.1L12 21l7.8-7.5 1-1.1a5.5 5.5 0 0 0 0-7.8z"/></svg>';
function byId(i){return P.filter(function(p){return p[0]===i})[0]}
function sp(n){return String(n).replace(/\B(?=(\d{3})+(?!\d))/g,' ')}
function money(n,c){return (c||cur)==='EUR'?sp(Math.round(n/RATE/10)*10)+' €':sp(n)+' Kč'}
function prices(){document.querySelectorAll('[data-czk]').forEach(function(e){e.textContent=money(+e.dataset.czk)});
  document.querySelectorAll('[data-alt]').forEach(function(e){e.textContent='≈ '+money(+e.dataset.alt,cur==='EUR'?'CZK':'EUR')});
  document.querySelectorAll('[data-cur]').forEach(function(a){a.classList.toggle('on',a.dataset.cur===cur)})}
function pr(p){return p[6]?'<s data-czk="'+p[6]+'"></s><span class="sale" data-czk="'+p[3]+'"></span>':'<span data-czk="'+p[3]+'"></span>'}
function card(p){return '<a class="pc rv" href="maison-produkt.html" data-g="'+p[5]+'" data-price="'+p[3]+'" data-ix="'+P.indexOf(p)+'"><div class="ph">'+'<span class="tgs">'+(p[6]?'<span class="tag sl sn">−'+Math.round((1-p[3]/p[6])*100)+' %</span>':'')+(p[4]?'<span class="tag sn">Nové</span>':'')+'</span><button type="button" class="hrt" data-fav="'+p[0]+'" aria-label="Přidat do oblíbených">'+HEART+'</button><img src="img/c-'+p[0]+'.webp" alt="'+p[1]+' '+p[2]+'"><span class="go sn">Zobrazit detail</span></div><h3>'+p[1]+'</h3><span class="n">'+p[2]+'</span><em>'+pr(p)+'</em></a>'}
document.querySelectorAll('[data-products]').forEach(function(el){
  var n=+el.dataset.products,skip=el.dataset.skip||'',ids=el.dataset.ids?el.dataset.ids.split(','):null,list=ids?ids.map(byId):P.filter(function(p){return p[0]!==skip}).slice(0,n);
  el.innerHTML=list.map(card).join('');
});
var fg=document.querySelector('[data-favgrid]');
function fgrid(first){if(!fg)return;var l=fav.map(byId).filter(Boolean);fg.innerHTML=l.map(card).join('');if(!first)fg.querySelectorAll('.rv').forEach(function(x){x.classList.add('in')});
  document.querySelectorAll('[data-favempty]').forEach(function(e){e.style.display=l.length?'none':''});document.querySelectorAll('[data-favfull]').forEach(function(e){e.style.display=l.length?'':'none'});
  var n=document.querySelector('[data-favn]');if(n)n.textContent=l.length+(l.length===1?' kousek':l.length>1&&l.length<5?' kousky':' kousků');prices()}
fgrid(1);

/* menu, hledání, košík, oblíbené, hlídání ceny */
var X='<button type="button" class="x" data-close aria-label="Zavřít">×</button>';
var ui=document.createElement('div');
ui.innerHTML='<div class="ov" data-close></div>'+
'<aside class="dw l" id="p-menu" aria-label="Menu"><div class="h sn"><span>Menu</span>'+X+'</div><div class="mn">'+
'<button type="button" class="ms" data-open="search"><svg class="i" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.500-3.500"/></svg>Hledat značku nebo model</button>'+
'<h5>Nakupovat</h5><a href="maison-kategorie.html">Nově naskladněno</a><a href="maison-kategorie.html?g=d">Dámské</a><a href="maison-kategorie.html?g=p">Pánské</a><a href="maison-kategorie.html">Hodinky a šperky</a><a href="maison-zakazka.html">Seženeme na přání</a>'+
'<h5>Značky</h5><div class="tg"><a href="maison-kategorie.html">Hermès</a><a href="maison-kategorie.html">Chanel</a><a href="maison-kategorie.html">Louis Vuitton</a><a href="maison-kategorie.html">Dior</a><a href="maison-kategorie.html">Rolex</a><a href="maison-kategorie.html">Cartier</a><a href="maison-kategorie.html">Prada</a><a href="maison-kategorie.html">Saint Laurent</a><a href="maison-kategorie.html">Všechny značky</a></div>'+
'<h5>Unlimitage</h5><a href="maison-oblibene.html">Oblíbené</a><a href="maison-prodat.html">Prodejte s námi</a><a href="maison-autenticita.html">Kontrola autenticity</a><a href="#">O nás</a><a href="maison-butik.html">Butik Na Příkopě</a><a href="maison-butik.html#kontakt">Kontakty</a>'+
'<h5>Jazyk a měna</h5><div class="sw sn"><a class="on" data-lang="cs">Česky</a><a data-lang="en">English</a><a data-lang="pl">Polski</a><i></i><a data-cur="CZK">CZK</a><a data-cur="EUR">EUR</a></div>'+
'</div></aside>'+
'<div class="sp" id="p-search"><div class="in"><div class="h sn"><span>Hledání</span>'+X+'</div><input id="q" type="search" placeholder="Hledat značku nebo model" autocomplete="off" aria-label="Hledat"><div class="tg" id="qt"><a>Birkin</a><a>Kelly</a><a>Classic Flap</a><a>Lady Dior</a><a>Louis Vuitton</a><a>Gucci</a></div><div class="rs" id="qr"></div></div></div>'+
'<aside class="dw r" id="p-cart" aria-label="Košík"><div class="h sn"><span>Košík</span>'+X+'</div><div class="ci" id="ci"></div></aside>'+
'<aside class="dw r" id="p-fav" aria-label="Oblíbené"><div class="h sn"><span>Oblíbené</span>'+X+'</div><div class="ci" id="fi"></div></aside>'+
'<div class="md" id="p-watch" role="dialog" aria-label="Hlídat slevu"><div class="h sn"><span>Hlídat slevu</span>'+X+'</div><form id="wf"><div id="wp"></div><p>Dáme vám vědět e-mailem, jakmile cena tohoto kousku klesne.</p><label class="rd"><input type="radio" name="w" checked><span>Při jakékoli slevě</span></label><label class="rd"><input type="radio" name="w"><span>Až cena klesne pod</span><input type="text" inputmode="numeric" id="wl" aria-label="Cílová cena"><span>Kč</span></label><label class="f sn" for="we">Váš e-mail</label><input id="we" type="email" required placeholder="jmeno@email.cz"><button class="dsc fill" type="submit">Zapnout hlídání</button><small>Hlídání můžete kdykoli zrušit odkazem v e-mailu.</small></form><div class="ok"><b class="sn">Hlídání je zapnuté</b><p>Jakmile cena klesne, napíšeme vám.</p><button type="button" class="dsc" data-close>Zavřít</button></div></div>';
document.body.appendChild(ui);
var ov=ui.querySelector('.ov');
function shut(){ui.querySelectorAll('.on').forEach(function(e){if(e.id||e===ov)e.classList.remove('on')});document.documentElement.style.overflow=''}
function show(n,arg){shut();var p=document.getElementById('p-'+n);if(!p)return;p.classList.add('on');ov.classList.add('on');document.documentElement.style.overflow='hidden';
  if(n==='search'){find('');setTimeout(function(){document.getElementById('q').focus()},350)}
  if(n==='cart')draw();if(n==='fav')favs();
  if(n==='watch'){var pr=byId(arg);p.classList.remove('done');document.getElementById('wp').innerHTML=row(pr);document.getElementById('wl').value=sp(Math.round(pr[3]*.9/1000)*1000);prices()}}
function norm(s){return s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g,'')}
function row(p,rm,add){return '<div class="it"><a href="maison-produkt.html" class="im"><img src="img/c-'+p[0]+'.webp" alt=""></a><div><b class="sn">'+p[1]+'</b><span>'+p[2]+'</span><em>'+pr(p)+'</em>'+(add?'<a href="#" class="ul" data-add="'+p[0]+'">Přidat do košíku</a>':'')+'</div>'+(rm?'<button type="button" data-'+rm+'="'+p[0]+'" aria-label="Odebrat">×</button>':'')+'</div>'}
function find(q){var r=document.getElementById('qr'),n=norm(q),l=n?P.filter(function(p){return norm(p[1]+' '+p[2]).indexOf(n)>-1}):P.slice(0,4);
  r.innerHTML='<p class="sn">'+(n?(l.length?'Nalezeno: '+l.length:'Nic jsme nenašli. Napište nám, kousek vám seženeme.'):'Nově naskladněno')+'</p>'+l.slice(0,6).map(function(p){return row(p)}).join('');prices()}
function save(){try{sessionStorage.setItem('cart',JSON.stringify(cart));localStorage.setItem('fav',JSON.stringify(fav))}catch(e){}}
function count(){document.querySelectorAll('[data-cc]').forEach(function(e){e.textContent=cart.length||''});document.querySelectorAll('[data-fc]').forEach(function(e){e.textContent=fav.length||''});
  document.querySelectorAll('[data-fav]').forEach(function(b){var on=fav.indexOf(b.dataset.fav)>-1;b.classList.toggle('on',on);var s=b.querySelector('span');if(s)s.textContent=on?'V oblíbených':'Do oblíbených'})}
function total(l,btn){var t=l.reduce(function(s,p){return s+p[3]},0);return '<div class="sum"><div><span class="sn">Doprava</span><span>Pojištěná, zdarma</span></div><div class="t"><span class="sn">Celkem</span><span data-czk="'+t+'"></span></div>'+btn+'<p>Platba okamžitým převodem, bankovním převodem nebo kartou online.</p></div>'}
function draw(){var c=document.getElementById('ci'),l=cart.map(byId).filter(Boolean);
  c.innerHTML=l.length?l.map(function(p){return row(p,'rm')}).join('')+total(l,'<a class="dsc fill" href="maison-kosik.html">Zobrazit košík</a><button type="button" class="dsc" data-close>Pokračovat v nákupu</button>'):'<div class="em"><p>Košík je zatím prázdný.</p><a class="dsc" href="maison-kategorie.html">Nově naskladněno</a></div>';
  var s=document.querySelector('[data-summary]');if(s){var sl=l.length?l:[P[1]];s.innerHTML=sl.map(function(p){return row(p)}).join('')+total(sl,'<button class="dsc fill" type="submit">Odeslat objednávku</button>')}
  var cp=document.querySelector('[data-cartpage]');if(cp){cp.innerHTML=l.length?'<div class="cl">'+l.map(function(p){return '<div class="cr"><a class="im" href="maison-produkt.html"><img src="img/c-'+p[0]+'.webp" alt=""></a><div><b class="sn">'+p[1]+'</b><span>'+p[2]+'</span><small>Jediný kus · skladem v butiku</small><button type="button" class="ul" data-rm="'+p[0]+'">Odebrat</button></div><em data-czk="'+p[3]+'"></em></div>'}).join('')+'</div><aside class="sm"><h3>Souhrn</h3>'+total(l,'<a class="dsc fill" href="maison-pokladna.html">Pokračovat k objednávce</a><a class="dsc" href="maison-kategorie.html">Pokračovat v nákupu</a>')+'</aside>':'<div class="fe"><p>Košík je zatím prázdný.</p><a class="dsc fill" href="maison-kategorie.html">Prohlédnout nabídku</a></div>'}
  prices();count()}
function favs(){var c=document.getElementById('fi'),l=fav.map(byId).filter(Boolean);
  c.innerHTML=l.length?l.map(function(p){return row(p,'unfav',1)}).join('')+'<p class="nt">Oblíbené kousky si pamatujeme v tomto prohlížeči, i bez přihlášení.</p>':'<div class="em"><p>Zatím tu nic není. Kousek si uložíte srdíčkem.</p><a class="dsc" href="maison-kategorie.html">Prohlédnout novinky</a></div>';prices();count()}
document.addEventListener('click',function(e){var t=e.target.closest('[data-open],[data-close],[data-cur],[data-lang],[data-add],[data-rm],[data-fav],[data-unfav],[data-watch],#qt a');if(!t)return;
  if(t.dataset.fav){e.preventDefault();var i=fav.indexOf(t.dataset.fav);if(i<0)fav.push(t.dataset.fav);else fav.splice(i,1);save();fgrid();count()}
  else if(t.dataset.unfav){fav=fav.filter(function(i){return i!==t.dataset.unfav});save();favs()}
  else if(t.dataset.watch){show('watch',t.dataset.watch)}
  else if(t.dataset.open){e.preventDefault();show(t.dataset.open)}
  else if(t.hasAttribute('data-close')){shut()}
  else if(t.dataset.cur){cur=t.dataset.cur;try{localStorage.setItem('cur',cur)}catch(x){}prices()}
  else if(t.dataset.lang){document.querySelectorAll('[data-lang]').forEach(function(a){a.classList.toggle('on',a.dataset.lang===t.dataset.lang)})}
  else if(t.dataset.add){e.preventDefault();if(cart.indexOf(t.dataset.add)<0)cart.push(t.dataset.add);save();show('cart')}
  else if(t.dataset.rm){cart=cart.filter(function(i){return i!==t.dataset.rm});save();draw()}
  else{var q=document.getElementById('q');q.value=t.textContent;find(q.value)}});
document.getElementById('q').addEventListener('input',function(){find(this.value)});
document.getElementById('wf').addEventListener('submit',function(e){e.preventDefault();document.getElementById('p-watch').classList.add('done')});
addEventListener('keydown',function(e){if(e.key==='Escape')shut()});
draw();

var bar=document.getElementById('bar');
if(bar){var th=+bar.dataset.at||140;var sc=function(){bar.classList.toggle('on',scrollY>th)};addEventListener('scroll',sc,{passive:true});sc()}
var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}})},{threshold:.01,rootMargin:'0px 0px 12% 0px'});
document.querySelectorAll('.rv,.ln').forEach(function(el){
  var sib=[].slice.call(el.parentNode.children).filter(function(c){return c.classList.contains('rv')||c.classList.contains('ln')});
  el.style.transitionDelay=(sib.indexOf(el)%6)*(el.classList.contains('ln')?220:110)+'ms';io.observe(el)});
document.querySelectorAll('.acc button').forEach(function(b){b.addEventListener('click',function(){var a=b.parentNode,o=a.classList.toggle('on');a.querySelector('.bd').style.maxHeight=o?a.querySelector('.bd').scrollHeight+'px':'0'})});
document.querySelectorAll('.acc.on .bd').forEach(function(b){b.style.maxHeight=b.scrollHeight+'px'});
var c=document.getElementById('dust');if(c&&!matchMedia('(prefers-reduced-motion:reduce)').matches){var x=c.getContext('2d'),D=[],w,h;function rs(){w=c.width=c.offsetWidth;h=c.height=c.offsetHeight}rs();addEventListener('resize',rs);for(var k=0;k<40;k++)D.push({x:Math.random(),y:Math.random(),r:.6+Math.random()*2,s:.00025+Math.random()*.0006,d:(Math.random()-.5)*.0003,a:.12+Math.random()*.4});(function f(){if(scrollY<innerHeight){x.clearRect(0,0,w,h);D.forEach(function(p){p.y-=p.s;p.x+=p.d;if(p.y<-.02){p.y=1.02;p.x=Math.random()}x.beginPath();x.arc(p.x*w,p.y*h,p.r,0,6.3);x.fillStyle='rgba(255,236,205,'+p.a+')';x.fill()})}requestAnimationFrame(f)})()}
})();

/* Formulář na prodej (v prototypu jen ukázka odeslání) */
[].forEach.call(document.querySelectorAll('form[data-sell]'),function(f){
  var up=f.querySelector('[data-up]'),inp=f.querySelector('input[type=file]');
  if(inp)inp.addEventListener('change',function(){if(up)up.textContent=inp.files.length?('Vybráno fotek: '+inp.files.length):'Přetáhněte sem nebo vyberte z telefonu'});
  f.addEventListener('submit',function(e){e.preventDefault();var m=f.querySelector('.fmsg');if(!f.kontakt.value.trim()){m.className='fmsg bad';m.textContent='Vyplňte prosím telefon nebo e-mail.';f.kontakt.focus();return}m.className='fmsg';m.textContent='Děkujeme, ozveme se vám s nabídkou.';f.querySelector('button').disabled=true});
});
