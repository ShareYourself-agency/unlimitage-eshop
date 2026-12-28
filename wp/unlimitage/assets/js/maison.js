/* Unlimitage – společné chování: menu, hledání, košík, oblíbené, hlídání slevy, animace. */
(function(){
var U=window.UNL||{urls:{},brands:[],count:0},fav=[];
try{fav=JSON.parse(localStorage.getItem('unl_fav')||'[]').map(String)}catch(e){}
function $(s,c){return (c||document).querySelector(s)}
function $$(s,c){return [].slice.call((c||document).querySelectorAll(s))}
function esc(s){return String(s).replace(/[&<>"]/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]})}
function api(action,data,post){
  var q='action='+action;Object.keys(data||{}).forEach(function(k){q+='&'+encodeURIComponent(k)+'='+encodeURIComponent(data[k])});
  return fetch(post?U.ajax:U.ajax+'?'+q,post?{method:'POST',credentials:'same-origin',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:q+'&nonce='+encodeURIComponent(U.nonce)}:{credentials:'same-origin'}).then(function(r){return r.json()});
}

/* ---------- panely ---------- */
var X='<button type="button" class="x" data-close aria-label="Zavřít">×</button>',u=U.urls;
var ui=document.createElement('div');
ui.innerHTML='<div class="ov" data-close></div>'+
'<aside class="dw l" id="p-menu" aria-label="Menu"><div class="h sn"><span>Menu</span>'+X+'</div><div class="mn">'+
'<button type="button" class="ms" data-open="search"><svg class="i" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.500-3.500"/></svg>Hledat značku nebo model</button>'+
'<h5>Nakupovat</h5><a href="'+u.shop+'">Nově naskladněno</a><a href="'+u.damske+'">Dámské</a><a href="'+u.panske+'">Pánské</a><a href="'+u.zakazka+'">Seženeme na přání</a>'+
'<h5>Značky</h5><div class="tg">'+(U.brands||[]).map(function(b){return '<a href="'+b.u+'">'+esc(b.n)+'</a>'}).join('')+'<a href="'+u.znacky+'">Všechny značky</a></div>'+
'<h5>Unlimitage</h5><a href="'+u.oblibene+'">Oblíbené</a><a href="'+u.prodat+'">Prodejte s námi</a><a href="'+u.autenticita+'">Kontrola autenticity</a><a href="'+u.onas+'">O nás</a><a href="'+u.butik+'">Butik Na Příkopě</a><a href="'+u.butik+'#kontakt">Kontakty</a><a href="'+u.ucet+'">Můj účet</a>'+
'<h5>Jazyk a měna</h5><div id="msw"></div>'+
'</div></aside>'+
'<div class="sp" id="p-search"><div class="in"><div class="h sn"><span>Hledání</span>'+X+'</div><form action="'+u.home+'" method="get"><input id="q" name="s" type="search" placeholder="Hledat značku nebo model" autocomplete="off" aria-label="Hledat"><input type="hidden" name="post_type" value="product"></form><div class="tg" id="qt"><a>Birkin</a><a>Kelly</a><a>Classic Flap</a><a>Lady Dior</a><a>Rolex</a><a>Cartier</a></div><div class="rs" id="qr"></div></div></div>'+
'<aside class="dw r" id="p-cart" aria-label="Košík"><div class="h sn"><span>Košík</span>'+X+'</div><div class="ci" id="ci"></div></aside>'+
'<div class="md" id="p-watch" role="dialog" aria-label="Hlídat slevu"><div class="h sn"><span>Hlídat slevu</span>'+X+'</div><form id="wf"><p>Dáme vám vědět e-mailem, jakmile cena tohoto kousku klesne.</p><label class="rd"><input type="radio" name="w" value="any" checked><span>Při jakékoli slevě</span></label><label class="rd"><input type="radio" name="w" value="below"><span>Až cena klesne pod</span><input type="text" inputmode="numeric" id="wl" aria-label="Cílová cena"><span>Kč</span></label><label class="f sn" for="we">Váš e-mail</label><input id="we" type="email" required placeholder="jmeno@email.cz"><button class="dsc fill" type="submit">Zapnout hlídání</button><small>Pošleme vám jeden e-mail, až cena klesne. K ničemu jinému ho nepoužijeme.</small></form><div class="ok"><b class="sn">Hlídání je zapnuté</b><p>Jakmile cena klesne, napíšeme vám.</p><button type="button" class="dsc" data-close>Zavřít</button></div></div>';
document.body.appendChild(ui);
var sw=$('.hd .sw');if(sw)$('#msw').appendChild(sw.cloneNode(true));
var ov=$('.ov',ui),watchId=0;
function shut(){$$('.on',ui).forEach(function(e){if(e.id||e===ov)e.classList.remove('on')});document.documentElement.style.overflow=''}
function show(n){shut();var p=document.getElementById('p-'+n);if(!p)return;p.classList.add('on');ov.classList.add('on');document.documentElement.style.overflow='hidden';
  if(n==='search'){find('');setTimeout(function(){$('#q').focus()},350)}
  if(n==='cart')cart();
  if(n==='watch')p.classList.remove('done')}

/* ---------- hledání ---------- */
var ft;
function find(q){clearTimeout(ft);ft=setTimeout(function(){api('unl_search',{q:q}).then(function(r){$('#qr').innerHTML=r.html})},q?220:0)}
$('#q').addEventListener('input',function(){find(this.value.trim())});

/* ---------- košík ---------- */
function count(n){U.count=+(n!==undefined?n:U.count)||0;$$('[data-cc]').forEach(function(e){e.textContent=U.count||''})}
function paint(r){$('#ci').innerHTML=r.html;count(r.count)}
function cart(){$('#ci').innerHTML='<div class="em"><p>Načítáme košík…</p></div>';api('unl_cart').then(paint)}

/* ---------- oblíbené ---------- */
function saveFav(){try{localStorage.setItem('unl_fav',JSON.stringify(fav))}catch(e){}}
function marks(){$$('[data-fc]').forEach(function(e){e.textContent=fav.length||''});
  $$('[data-fav]').forEach(function(b){var on=fav.indexOf(String(b.dataset.fav))>-1;b.classList.toggle('on',on);b.setAttribute('aria-pressed',on);var s=$('span',b);if(s)s.textContent=on?'V oblíbených':'Do oblíbených'})}
var fg=$('[data-favgrid]');
function favGrid(){if(!fg)return;
  var done=function(html,ids){fg.innerHTML=html;$$('[data-favempty]').forEach(function(e){e.style.display=ids.length?'none':''});$$('[data-favfull]').forEach(function(e){e.style.display=ids.length?'':'none'});
    var n=$('[data-favn]');if(n)n.textContent=ids.length?ids.length+(ids.length===1?' kousek':ids.length<5?' kousky':' kousků'):'Oblíbené';marks()};
  if(!fav.length)return done('',[]);
  api('unl_cards',{ids:fav.join(',')}).then(function(r){var ids=r.ids.map(String);if(ids.length!==fav.length){fav=ids;saveFav()}done(r.html,ids)})}

/* ---------- kliknutí ---------- */
document.addEventListener('click',function(e){var t=e.target.closest('[data-open],[data-close],[data-lang],[data-add],[data-rm],[data-fav],[data-watch],#qt a');if(!t)return;
  if(t.dataset.fav){e.preventDefault();var id=String(t.dataset.fav),i=fav.indexOf(id);if(i<0)fav.push(id);else fav.splice(i,1);saveFav();marks();if(fg&&i>-1)favGrid()}
  else if(t.dataset.watch){watchId=t.dataset.watch;var w=$('#wl');if(w&&t.dataset.price)w.value=Math.round(t.dataset.price*.9/1000)*1000;show('watch')}
  else if(t.dataset.open){e.preventDefault();show(t.dataset.open)}
  else if(t.hasAttribute('data-close')){shut()}
  else if(t.dataset.lang){if(typeof window.doGTranslate==='function'){window.doGTranslate('cs|'+t.dataset.lang)}$$('[data-lang]').forEach(function(a){a.classList.toggle('on',a.dataset.lang===t.dataset.lang)})}
  else if(t.dataset.add){e.preventDefault();t.classList.add('busy');api('unl_add',{id:t.dataset.add},1).then(function(r){t.classList.remove('busy');show('cart');paint(r);if(r.msg)$('#ci').insertAdjacentHTML('afterbegin','<p class="nt">'+esc(r.msg)+'</p>')})}
  else if(t.dataset.rm){api('unl_remove',{key:t.dataset.rm},1).then(paint)}
  else{var q=$('#q');q.value=t.textContent;find(q.value)}});
$('#wf').addEventListener('submit',function(e){e.preventDefault();var below=$('[name=w]:checked',this).value==='below'?String($('#wl').value).replace(/\D/g,''):0;
  api('unl_watch',{id:watchId,email:$('#we').value,below:below},1).then(function(r){if(r.ok)$('#p-watch').classList.add('done')})});
addEventListener('keydown',function(e){if(e.key==='Escape')shut()});
count();marks();favGrid();

/* ---------- lišta, animace, akordeon ---------- */
var bar=document.getElementById('bar');
if(bar){var th=+bar.dataset.at||140;var sc=function(){bar.classList.toggle('on',scrollY>th)};addEventListener('scroll',sc,{passive:true});sc()}
var io=new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('in');io.unobserve(e.target)}})},{threshold:.01,rootMargin:'0px 0px 12% 0px'});
$$('.rv,.ln').forEach(function(el){
  var sib=[].slice.call(el.parentNode.children).filter(function(c){return c.classList.contains('rv')||c.classList.contains('ln')});
  el.style.transitionDelay=(sib.indexOf(el)%6)*(el.classList.contains('ln')?220:110)+'ms';io.observe(el)});
$$('.acc button').forEach(function(b){b.addEventListener('click',function(){var a=b.parentNode,o=a.classList.toggle('on'),d=$('.bd',a);d.style.maxHeight=o?d.scrollHeight+'px':'0'})});
$$('.acc.on .bd').forEach(function(b){b.style.maxHeight=b.scrollHeight+'px'});
var c=document.getElementById('dust');if(c&&!matchMedia('(prefers-reduced-motion:reduce)').matches){var x=c.getContext('2d'),D=[],w,h;var rs=function(){w=c.width=c.offsetWidth;h=c.height=c.offsetHeight};rs();addEventListener('resize',rs);for(var k=0;k<40;k++)D.push({x:Math.random(),y:Math.random(),r:.6+Math.random()*2,s:.00025+Math.random()*.0006,d:(Math.random()-.5)*.0003,a:.12+Math.random()*.4});(function f(){if(scrollY<innerHeight){x.clearRect(0,0,w,h);D.forEach(function(p){p.y-=p.s;p.x+=p.d;if(p.y<-.02){p.y=1.02;p.x=Math.random()}x.beginPath();x.arc(p.x*w,p.y*h,p.r,0,6.3);x.fillStyle='rgba(255,236,205,'+p.a+')';x.fill()})}requestAnimationFrame(f)})()}
})();

/* Formulář na prodej: fotky se před odesláním zmenší, poptávka odejde e-mailem do butiku. */
[].forEach.call(document.querySelectorAll('form[data-sell]'),function(f){
  var up=f.querySelector('[data-up]'),inp=f.querySelector('input[type=file]'),msg=f.querySelector('.fmsg'),btn=f.querySelector('button[type=submit]');
  function say(t,bad){msg.className='fmsg'+(bad?' bad':'');msg.textContent=t}
  if(inp)inp.addEventListener('change',function(){if(up)up.textContent=inp.files.length?('Vybráno fotek: '+Math.min(inp.files.length,8)):'Přetáhněte sem nebo vyberte z telefonu'});
  function shrink(file){return new Promise(function(ok){
    if(!/^image\//.test(file.type)||typeof createImageBitmap!=='function'){ok(file);return}
    createImageBitmap(file,{imageOrientation:'from-image'}).then(function(b){var s=Math.min(1,1800/Math.max(b.width,b.height)),c=document.createElement('canvas');c.width=Math.round(b.width*s);c.height=Math.round(b.height*s);c.getContext('2d').drawImage(b,0,0,c.width,c.height);c.toBlob(function(x){ok(x||file)},'image/jpeg',.85)}).catch(function(){ok(file)})})}
  f.addEventListener('submit',function(e){e.preventDefault();
    if(!f.kontakt.value.trim()){say('Vyplňte prosím telefon nebo e-mail.',true);f.kontakt.focus();return}
    btn.disabled=true;say('Odesílám…');
    var files=inp?[].slice.call(inp.files,0,8):[];
    Promise.all(files.map(shrink)).then(function(blobs){
      var d=new FormData();d.append('action','unl_sell');['typ','model','jmeno','kontakt','web'].forEach(function(k){d.append(k,f[k]?f[k].value:'')});
      blobs.forEach(function(b,i){d.append('fotky[]',b,'fotka-'+(i+1)+'.jpg')});
      return fetch(UNL.ajax,{method:'POST',body:d,credentials:'same-origin'})}).then(function(r){return r.json()}).then(function(r){
        say(r.msg||'',!r.ok);if(r.ok){f.reset();if(up)up.textContent='Přetáhněte sem nebo vyberte z telefonu'}btn.disabled=false
      }).catch(function(){say('Odeslání se nepovedlo. Zkuste to prosím znovu, nebo nám napište na WhatsApp.',true);btn.disabled=false})});
});
