(function(){
var P=[['7567','Hermès','Birkin 35 Blue Electric',329000],['3824','Chanel','Classic Medium Double Flap',160000],['4096','Christian Dior','Lady Dior Python',95000],['5330','Christian Dior','Mini Lady Dior Embroidery',85000],['4172','Chanel','Chevron Quilted Flap Red',72000],['4484','Celine','Classic Box Lizard',57500],['3843','Chanel','Wallet on Chain',39900],['6755','Fendi','Mini Peekaboo',37000],['4031','Gucci','GG Marmont Chevron',32500],['4061','Gucci','GG Marmont',28500],['6490','Louis Vuitton','Alma GM Multicolore',24500],['6767','Louis Vuitton','Pochette Voyage MM',19000],['6990','Louis Vuitton','Mini Pochette',12500]];
var RATE=24.3,cur='CZK',cart=[];
try{cur=localStorage.getItem('cur')||'CZK';cart=JSON.parse(sessionStorage.getItem('cart')||'[]')}catch(e){}
function byId(i){return P.filter(function(p){return p[0]===i})[0]}
function sp(n){return String(n).replace(/\B(?=(\d{3})+(?!\d))/g,' ')}
function money(n,c){return (c||cur)==='EUR'?sp(Math.round(n/RATE/10)*10)+' €':sp(n)+' Kč'}
function prices(){document.querySelectorAll('[data-czk]').forEach(function(e){e.textContent=money(+e.dataset.czk)});
  document.querySelectorAll('[data-alt]').forEach(function(e){e.textContent='≈ '+money(+e.dataset.alt,cur==='EUR'?'CZK':'EUR')});
  document.querySelectorAll('[data-cur]').forEach(function(a){a.classList.toggle('on',a.dataset.cur===cur)})}
function card(p){return '<a class="pc rv" href="maison-produkt.html"><div class="ph"><img src="img/c-'+p[0]+'.webp" alt="'+p[1]+' '+p[2]+'"><span class="go sn">Zobrazit detail</span></div><h3>'+p[1]+'</h3><span class="n">'+p[2]+'</span><em data-czk="'+p[3]+'"></em></a>'}
document.querySelectorAll('[data-products]').forEach(function(el){
  var n=+el.dataset.products,skip=el.dataset.skip||'',ids=el.dataset.ids?el.dataset.ids.split(','):null,list=ids?ids.map(byId):P.filter(function(p){return p[0]!==skip}).slice(0,n);
  el.innerHTML=list.map(card).join('');
});

/* menu, hledání, košík */
var X='<button type="button" class="x" data-close aria-label="Zavřít">×</button>';
var ui=document.createElement('div');
ui.innerHTML='<div class="ov" data-close></div>'+
'<aside class="dw l" id="p-menu" aria-label="Menu"><div class="h sn"><span>Menu</span>'+X+'</div><div class="mn">'+
'<button type="button" class="ms" data-open="search"><svg class="i" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.500-3.500"/></svg>Hledat značku nebo model</button>'+
'<h5>Nakupovat</h5><a href="maison-kategorie.html">Nově naskladněno</a><a href="maison-kategorie.html">Dámská sekce</a><a href="maison-kategorie.html">Pánská sekce</a><a href="maison-kategorie.html">Hodinky a šperky</a><a href="maison-zakazka.html">Na zakázku</a>'+
'<h5>Značky</h5><div class="tg"><a href="maison-kategorie.html">Hermès</a><a href="maison-kategorie.html">Chanel</a><a href="maison-kategorie.html">Louis Vuitton</a><a href="maison-kategorie.html">Dior</a><a href="maison-kategorie.html">Rolex</a><a href="maison-kategorie.html">Cartier</a><a href="maison-kategorie.html">Prada</a><a href="maison-kategorie.html">Saint Laurent</a><a href="maison-kategorie.html">Všechny značky</a></div>'+
'<h5>Unlimitage</h5><a href="maison-prodat.html">Prodat s námi</a><a href="#">Kontrola autenticity</a><a href="#">O nás</a><a href="#">Magazín</a><a href="maison-butik.html">Butik a kontakt</a>'+
'<h5>Jazyk a měna</h5><div class="sw sn"><a class="on" data-lang="cs">Česky</a><a data-lang="en">English</a><a data-lang="pl">Polski</a><i></i><a data-cur="CZK">CZK</a><a data-cur="EUR">EUR</a></div>'+
'</div></aside>'+
'<div class="sp" id="p-search"><div class="in"><div class="h sn"><span>Hledání</span>'+X+'</div><input id="q" type="search" placeholder="Hledat značku nebo model" autocomplete="off" aria-label="Hledat"><div class="tg" id="qt"><a>Birkin</a><a>Kelly</a><a>Classic Flap</a><a>Lady Dior</a><a>Louis Vuitton</a><a>Gucci</a></div><div class="rs" id="qr"></div></div></div>'+
'<aside class="dw r" id="p-cart" aria-label="Košík"><div class="h sn"><span>Košík</span>'+X+'</div><div class="ci" id="ci"></div></aside>';
document.body.appendChild(ui);
var ov=ui.querySelector('.ov');
function shut(){ui.querySelectorAll('.on').forEach(function(e){if(e.id||e===ov)e.classList.remove('on')});document.documentElement.style.overflow=''}
function show(n){shut();var p=document.getElementById('p-'+n);if(!p)return;p.classList.add('on');ov.classList.add('on');document.documentElement.style.overflow='hidden';if(n==='search'){find('');setTimeout(function(){document.getElementById('q').focus()},350)}if(n==='cart')draw()}
function norm(s){return s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g,'')}
function row(p,rm){return '<div class="it"><a href="maison-produkt.html" class="im"><img src="img/c-'+p[0]+'.webp" alt=""></a><div><b class="sn">'+p[1]+'</b><span>'+p[2]+'</span><em data-czk="'+p[3]+'"></em></div>'+(rm?'<button type="button" data-rm="'+p[0]+'" aria-label="Odebrat">×</button>':'')+'</div>'}
function find(q){var r=document.getElementById('qr'),n=norm(q),l=n?P.filter(function(p){return norm(p[1]+' '+p[2]).indexOf(n)>-1}):P.slice(0,4);
  r.innerHTML='<p class="sn">'+(n?(l.length?'Nalezeno: '+l.length:'Nic jsme nenašli. Napište nám, kousek vám seženeme.'):'Nově naskladněno')+'</p>'+l.slice(0,6).map(function(p){return row(p)}).join('');prices()}
function save(){try{sessionStorage.setItem('cart',JSON.stringify(cart))}catch(e){}}
function count(){document.querySelectorAll('[data-cc]').forEach(function(e){e.textContent=cart.length||''})}
function draw(){var c=document.getElementById('ci'),l=cart.map(byId).filter(Boolean),t=l.reduce(function(s,p){return s+p[3]},0);
  c.innerHTML=l.length?l.map(function(p){return row(p,1)}).join('')+'<div class="sum"><div><span class="sn">Doprava</span><span>Pojištěná, zdarma</span></div><div class="t"><span class="sn">Celkem</span><span data-czk="'+t+'"></span></div><a class="dsc fill" href="#">Pokračovat k objednávce</a><button type="button" class="dsc" data-close>Pokračovat v nákupu</button><p>Každý kousek je jen jeden. V košíku ho pro vás držíme 30 minut.</p></div>':'<div class="em"><p>Košík je zatím prázdný.</p><a class="dsc" href="maison-kategorie.html">Nově naskladněno</a></div>';
  prices();count()}
document.addEventListener('click',function(e){var t=e.target.closest('[data-open],[data-close],[data-cur],[data-lang],[data-add],[data-rm],#qt a');if(!t)return;
  if(t.dataset.open){e.preventDefault();show(t.dataset.open)}
  else if(t.hasAttribute('data-close')){shut()}
  else if(t.dataset.cur){cur=t.dataset.cur;try{localStorage.setItem('cur',cur)}catch(x){}prices()}
  else if(t.dataset.lang){document.querySelectorAll('[data-lang]').forEach(function(a){a.classList.toggle('on',a.dataset.lang===t.dataset.lang)})}
  else if(t.dataset.add){e.preventDefault();if(cart.indexOf(t.dataset.add)<0)cart.push(t.dataset.add);save();show('cart')}
  else if(t.dataset.rm){cart=cart.filter(function(i){return i!==t.dataset.rm});save();draw()}
  else{var q=document.getElementById('q');q.value=t.textContent;find(q.value)}});
document.getElementById('q').addEventListener('input',function(){find(this.value)});
addEventListener('keydown',function(e){if(e.key==='Escape')shut()});
prices();count();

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
