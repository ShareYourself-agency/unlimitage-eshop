(function(){
var B=[
['Hermès',{Velikost:['25','30','35','40'],Kůže:['Togo','Epsom','Clemence','Swift'],Barva:['Na přání']},[['k-7996','f','Birkin 30','Nejžádanější velikost Birkinu. Kůži, barvu i kování seženeme podle vašeho zadání.'],['k-7567','f','Birkin 35','Větší Birkin v klasických i sezonních barvách.'],['k-7447','f','Kelly 28','Sellier i Retourne, se zlatým nebo palladiovým kováním.'],['k-7483','f','Kelly 35','Větší Kelly na každý den.'],['k-7366','f','Kelly To Go','Peněženka na řetízku, kterou unosíte i jako malou kabelku.']]],
['Rolex',{Velikost:['31 mm','36 mm','41 mm'],Materiál:['Ocel','Ocel a zlato','Zlato'],Číselník:['Na přání']},[['k-6815','f','Datejust 41','Klasika s rýhovanou lunetou a náramkem Jubilee nebo Oyster.'],['k-1055','f','Oyster Perpetual','Barevné číselníky v několika velikostech pouzdra.'],['k-0116','f','GMT-Master II','Druhé časové pásmo a luneta v barvách podle vašeho výběru.'],['k-6614','f','Land-Dweller','Nová modelová řada s integrovaným náramkem.'],['k-4306','f','Datejust 36','Menší průměr a velký výběr číselníků.']]],
['Cartier',{Zlato:['Žluté','Růžové','Bílé'],Provedení:['Bez diamantů','S diamanty'],Velikost:['Na přání']},[['k-0196','f','Love Bracelet','Náramek se šroubky, klasický i úzký, ve všech velikostech.'],['k-2999','f','Juste un Clou','Náramek, prsten i náušnice ve tvaru hřebu.'],['k-6035','f','Trinity','Tři barvy zlata v jednom prstenu.'],['k-5623','f','Panthère de Cartier','Hodinky v oceli, zlatě i v kombinaci obou.'],['k-7219','f','Love Ring','Prsten k náramku Love, úzký i široký.']]],
['Chanel',{Velikost:['Small','Medium','Jumbo'],Kůže:['Caviar','Lambskin'],Kování:['Zlaté','Stříbrné']},[['k-3824','f','Classic Flap','Nejhledanější Chanel. Sháníme všechny velikosti i ročníky.'],['k-4457','f','Boy','Hranatější linie a masivní zapínání.'],['k-3511','f','Kelly Flap','Vintage model s horním uchem.'],['k-3880','f','Grand Shopping Tote','Prostorná taška na každý den.'],['k-3843','f','Wallet on Chain','Malá crossbody na řetízku.']]],
['Louis Vuitton',{Velikost:['Na přání'],Canvas:['Monogram','Damier','Eclipse'],Edice:['Klasická','Limitovaná']},[['k-5457','f','Keepall','Cestovní taška ve velikostech 45, 50 a 55.'],['k-4661','f','Nano Speedy','Nejmenší Speedy s popruhem přes rameno.'],['k-6490','f','Alma','Včetně sběratelské edice Multicolore.'],['k-6875','f','Boîte Chapeau','Kulatá crossbody z limitovaných kolekcí.'],['k-6767','f','Pochette Voyage','Pánské pouzdro na dokumenty a tablet.']]]];
var X={'Hermès':['Constance','Picotin','Evelyne','Garden Party','Lindy','Bolide','Herbag'],'Rolex':['Submariner','Daytona','Day-Date','Explorer','Sea-Dweller','Yacht-Master','Sky-Dweller','Lady-Datejust'],'Cartier':['Tank','Santos','Ballon Bleu','Clash','Panthère Ring'],'Chanel':['Chanel 19','Chanel 22','Coco Handle','Gabrielle','Deauville','2.55 Reissue'],'Louis Vuitton':['Speedy','Neverfull','Capucines','OnTheGo','Pochette Métis','Twist'],'Dior':['Lady Dior','Saddle','Book Tote','30 Montaigne','Bobby'],'Gucci':['Jackie 1961','GG Marmont','Dionysus','Horsebit 1955'],'Prada':['Galleria','Re-Edition 2005','Cleo'],'Saint Laurent':['Kate','Loulou','Sac de Jour','Le 5 à 7'],'Bottega Veneta':['Jodie','Cassette','Andiamo'],'Fendi':['Baguette','Peekaboo'],'Celine':['Triomphe','Classic Box','Luggage'],'Audemars Piguet':['Royal Oak'],'Patek Philippe':['Nautilus','Aquanaut'],'Omega':['Speedmaster','Seamaster'],'Van Cleef & Arpels':['Alhambra'],'Bvlgari':['Serpenti','B.zero1']};
var GEN={Velikost:['Na přání'],Barva:['Na přání'],Materiál:['Na přání']};
var cb,mi=0,$=function(i){return document.getElementById(i)},zf=$('zf');
function p2(n){return (n<10?'0':'')+n}
function norm(s){return s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g,'')}
function bx(n){for(var i=0;i<B.length;i++)if(B[i][0]===n)return i;return -1}
$('zb').innerHTML=B.map(function(b,i){return '<button type="button" data-b="'+i+'">'+b[0]+'</button>'}).join('');
function brand(name,extra){var i=bx(name),src=i>-1?B[i]:[name,GEN,[]];cb=[src[0],src[1],src[2].slice()];
  if(extra)cb[2].unshift(['','t',extra,'Fotku tohoto modelu tu zatím nemáme. Napište nám a seženeme ho stejně.']);
  $('zb').querySelectorAll('button').forEach(function(x,k){x.classList.toggle('on',k===i)});
  zf.innerHTML='<div class="trk">'+cb[2].map(function(m){return m[1]==='t'?'<div class="tx"><small>'+(cb[0]||'Na přání')+'</small><b>'+m[2]+'</b><span>Seženeme podle vašeho zadání</span></div>':'<img src="'+UNL.img+m[0]+'.webp" alt="'+cb[0]+' '+m[2]+'">'}).join('')+'</div>';
  $('zm').innerHTML=cb[2].map(function(m,k){return '<button type="button" data-m="'+k+'"><b>'+m[2]+'</b><span>'+m[3]+'</span></button>'}).join('');
  $('zg').innerHTML=Object.keys(cb[1]).map(function(k){return '<em>'+k+'</em><div class="tg">'+cb[1][k].map(function(v){return '<a data-o="'+k+'"'+(cb[1][k].length===1?' class="on"':'')+'>'+v+'</a>'}).join('')+'</div>'}).join('');
  model(0,1)}
function model(k,jump){var n=cb[2].length,t=zf.firstChild;mi=(k+n)%n;
  if(jump){t.classList.add('drag');t.style.transform='translateX(0)';void t.offsetWidth;t.classList.remove('drag')}else t.style.transform='translateX('+(-mi*100)+'%)';
  $('zm').querySelectorAll('button').forEach(function(x,i){x.classList.toggle('on',i===mi)});
  $('zk').textContent=(cb[0]?cb[0]+' · ':'')+cb[2][mi][2];$('zc').textContent=p2(mi+1)+' / '+p2(n);link()}
function link(){var t='Dobrý den, mám zájem o '+(cb[0]?cb[0]+' ':'')+cb[2][mi][2];$('zg').querySelectorAll('a.on').forEach(function(a){t+=', '+a.dataset.o.toLowerCase()+': '+a.textContent.toLowerCase()});
  $('za').href='https://wa.me/420773155173?text='+encodeURIComponent(t+'.')}
$('zb').addEventListener('click',function(e){var x=e.target.closest('button');if(x)brand(B[+x.dataset.b][0])});
$('zm').addEventListener('click',function(e){var x=e.target.closest('button');if(x)model(+x.dataset.m)});
$('zg').addEventListener('click',function(e){var a=e.target.closest('a[data-o]');if(!a)return;var on=a.classList.contains('on');a.parentNode.querySelectorAll('a').forEach(function(x){x.classList.remove('on')});if(!on)a.classList.add('on');link()});
$('zl').onclick=function(){model(mi-1)};$('zr').onclick=function(){model(mi+1)};
var sx=null,dx=0;
zf.addEventListener('pointerdown',function(e){sx=e.clientX;dx=0;zf.firstChild.classList.add('drag');zf.setPointerCapture(e.pointerId)});
zf.addEventListener('pointermove',function(e){if(sx===null)return;dx=e.clientX-sx;zf.firstChild.style.transform='translateX(calc('+(-mi*100)+'% + '+dx+'px))'});
function end(){if(sx===null)return;sx=null;zf.firstChild.classList.remove('drag');var n=cb[2].length;if(dx<-50&&mi<n-1)model(mi+1);else if(dx>50&&mi>0)model(mi-1);else model(mi)}
zf.addEventListener('pointerup',end);zf.addEventListener('pointercancel',end);
/* hledání modelu napříč značkami */
var ALL=[];B.forEach(function(b){b[2].forEach(function(m,k){ALL.push([b[0],m[2],m[0],k])})});Object.keys(X).forEach(function(n){X[n].forEach(function(m){ALL.push([n,m,'',-1])})});
var zi=$('zi'),zd=$('zd'),res=[];
function sug(){var q=norm(zi.value.trim());if(!q){zd.classList.remove('on');return}
  res=ALL.filter(function(a){return norm(a[0]+' '+a[1]).indexOf(q)>-1}).slice(0,7);
  zd.innerHTML=res.map(function(a,i){return '<button type="button" data-r="'+i+'"><i'+(a[2]?' style="background-image:url('+UNL.img+a[2]+'.webp)"':'')+'></i><div><b>'+a[0]+'</b><span>'+a[1]+'</span></div><em>'+(a[2]?'':'Na poptávku')+'</em></button>'}).join('')+'<button type="button" data-r="-1"><i></i><div><b>Jiný model</b><span>Poptat „'+zi.value.trim().replace(/[<>&]/g,'')+'“</span></div><em>Na poptávku</em></button>';
  zd.classList.add('on')}
function pick(i){var a=res[i];zd.classList.remove('on');
  if(!a){var t=zi.value.trim().replace(/[<>&]/g,'');if(!t)return;brand('',t)}
  else if(a[3]>-1){brand(a[0]);model(a[3])}
  else brand(a[0],a[1]);
  zi.value=a?a[0]+' '+a[1]:zi.value;zi.blur();
  var r=document.querySelector('.zw').getBoundingClientRect();if(r.top>innerHeight*.55)scrollTo({top:scrollY+r.top-140,behavior:'smooth'})}
zi.addEventListener('input',sug);zi.addEventListener('focus',sug);
zi.addEventListener('keydown',function(e){if(e.key==='Enter'){e.preventDefault();if(zi.value.trim()){sug();pick(res.length?0:-1)}}if(e.key==='Escape')zd.classList.remove('on')});
zd.addEventListener('click',function(e){var x=e.target.closest('button');if(x)pick(+x.dataset.r)});
document.addEventListener('click',function(e){if(!e.target.closest('.zq'))zd.classList.remove('on')});
brand(B[0][0]);
})();
