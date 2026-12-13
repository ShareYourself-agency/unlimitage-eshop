(function(){
var story=document.getElementById('story'),stt=document.getElementById('stt'),st=document.getElementById('stm'),ws=st.textContent.split(' ');st.innerHTML=ws.map(function(w){return '<span>'+w+'</span>'}).join(' ');var sp=[].slice.call(st.children),cd=[].slice.call(story.querySelectorAll('.cd'));
function cl(v){return v<0?0:v>1?1:v}function ez(v){return 1-Math.pow(1-v,3)}
function run(){if(innerWidth<=900||matchMedia('(prefers-reduced-motion:reduce)').matches){sp.forEach(function(x){x.classList.add('on')});return}
  var r=story.getBoundingClientRect(),vh=innerHeight,p=cl(-r.top/(r.height-vh)),pre=cl((vh-r.top)/vh);
  var n=Math.round(cl((pre-.35)/.65*.6+p/.16*.4)*sp.length);sp.forEach(function(x,i){x.classList.toggle('on',i<n)});
  var e=ez(cl((p-.1)/.26)),dy=-(vh/2-(48+vh*.045))*e;
  stt.style.transform='translateY(calc('+(-50*(1-e))+'% + '+dy+'px)) scale('+(1-.38*e)+')';
  cd.forEach(function(c,i){var t=ez(cl((p-.16-i*.1)/.3));c.style.opacity=t;c.style.transform='translateY('+((1-t)*vh*.35)+'px)'})}
addEventListener('scroll',run,{passive:true});addEventListener('resize',run);run();
var nw=document.getElementById('numw'),sl=[].slice.call(nw.querySelectorAll('.sl')),nv=[].slice.call(nw.querySelectorAll('.nl2 a')),nb=document.getElementById('nbar'),nc=document.getElementById('ncnt'),N=sl.length;
function fmt(el,k){var v=parseFloat(el.dataset.v)*k,d=+el.dataset.d;el.querySelector('span').textContent=(el.dataset.pre||'')+v.toFixed(d).replace('.',',')}
function num(){if(innerWidth<=900||matchMedia('(prefers-reduced-motion:reduce)').matches){sl.forEach(function(e){fmt(e,1)});return}
  var r=nw.getBoundingClientRect(),vh=innerHeight,p=cl(-r.top/(r.height-vh)),f=Math.min(N-.0001,p*N),a=Math.floor(f),l=f-a;
  if(r.top>0){a=0;l=cl(1-r.top/(vh*.6))*.25}
  sl.forEach(function(e,i){var o=0,y=0;
    if(i===a){var fin=cl(l/.22),fout=(i===N-1)?0:cl((l-.84)/.16);o=fin*(1-fout);y=(1-ez(fin))*70-fout*70;fmt(e,ez(cl(l/.6)))}
    else{y=i<a?-70:70;}
    e.style.opacity=o;e.style.transform='translateY(calc(-50% + '+y+'px))'});
  nv.forEach(function(x,i){x.classList.toggle('on',i===a)});nb.style.transform='scaleY('+p+')';nc.textContent='0'+(a+1)+' / 0'+N}
addEventListener('scroll',num,{passive:true});addEventListener('resize',num);num();
})();
