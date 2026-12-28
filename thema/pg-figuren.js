/* ---------- Speltakfiguren: willekeurig gekozen, op veilige plekken, klikbaar ---------- */
(function(){
  var BANK={};
  [].forEach.call(document.querySelectorAll('#fg-bank template'),function(t){BANK[t.getAttribute('data-fg')]=t;});
  var NAAM={baloe:'Baloe',hathi:'Hathi',chil:'Chil',tabaqui:'Tabaqui',chikai:'Chikai',sherekhan:'Shere Khan',bagheera:'Bagheera',malchi:'Malchi',raksha:'Raksha',leela:'Leela',
    'scout-knoop':'de scout met het touw','scout-pad':'de scout met het kompas','explorer-klim':'de klimmende explorer','explorer-hike':'de explorer op hike',
    'stam-vuur':'het stamlid bij het kampvuur','stam-spel':'het stamlid met de dobbelsteen',
    'jf-baloe':'Baloe','jf-hathi':'Hathi','jf-chil':'Chil','jf-tabaqui':'Tabaqui','jf-chikai':'Chikai','jf-sherekhan':'Shere Khan','jf-bagheera':'Bagheera','jf-malchi':'Malchi','jf-raksha':'Raksha','jf-leela':'Leela',
    'kar-stuiter':'Stuiter','kar-fleur':'Fleur','kar-noa':'Noa','kar-steven':'Steven','kar-keet':'Keet','kar-rebbel':'Rebbel'};
  var SETS={
    bevers:{pool:['kar-stuiter','kar-fleur','kar-noa','kar-steven','kar-keet','kar-rebbel']},
    welpenjongens:{pool:['jf-baloe','jf-hathi','jf-chil','jf-tabaqui','jf-chikai']},
    welpenmeiden:{pool:['jf-sherekhan','jf-bagheera','jf-malchi','jf-raksha','jf-leela']},
    scouts:{vast:['scout-knoop','scout-pad']},
    explorers:{vast:['explorer-klim','explorer-hike']},
    stam:{vast:['stam-vuur','stam-spel']}
  };
  /* Junglefiguren van Scouting Nederland (afbeeldingen in de mediabibliotheek) */
  var JF={"jf-bagheera":"/wp-content/uploads/2026/12/welpen-bagheera.webp","jf-baloe":"/wp-content/uploads/2026/12/welpen-baloe.webp","jf-chikai":"/wp-content/uploads/2026/12/welpen-chikai.webp","jf-chil":"/wp-content/uploads/2026/12/welpen-chil.webp","jf-hathi":"/wp-content/uploads/2026/12/welpen-hathi.webp","jf-leela":"/wp-content/uploads/2026/12/welpen-leela-v3.webp","jf-malchi":"/wp-content/uploads/2026/12/welpen-malchi.webp","jf-raksha":"/wp-content/uploads/2026/12/welpen-raksha.webp","jf-sherekhan":"/wp-content/uploads/2026/12/welpen-sherekhan.webp","jf-tabaqui":"/wp-content/uploads/2026/12/welpen-tabaqui.webp"};
  var VERHOUDING={'jf-bagheera':1.543,'jf-baloe':0.723,'jf-chikai':0.815,'jf-chil':0.852,'jf-hathi':1.145,'jf-leela':0.906,'jf-malchi':1.02,'jf-raksha':0.669,'jf-sherekhan':1.088,'jf-tabaqui':0.581,'kar-stuiter':.7,'kar-fleur':.347,'kar-noa':.417,'kar-steven':.38,'kar-keet':.387,'kar-rebbel':.423};
  var GROOT={'explorer-klim':1.22,'chil':1.08,'malchi':1.05,'jf-bagheera':.78,'jf-hathi':.92,'jf-malchi':.9,'jf-sherekhan':.95};
  var BEW=document.documentElement.classList.contains('beweeg');
  var NIET='.diashow,.sb-plek,.lk-rij,[data-wet],.bf-rij,.lied-blad,.wet-fig';

  function schud(a){a=a.slice();for(var i=a.length-1;i>0;i--){var j=Math.floor(Math.random()*(i+1));var x=a[i];a[i]=a[j];a[j]=x;}return a;}
  function verhouding(naam){
    if(VERHOUDING[naam]) return VERHOUDING[naam];
    var t=BANK[naam]; if(!t) return .8;
    var vb=(t.getAttribute('data-vb')||'0 0 1 1').split(/\s+/).map(Number);
    return vb[2]/vb[3];
  }
  function maak(naam){
    var b=document.createElement('button');
    b.type='button';
    b.className='fg fg-'+naam+(naam.indexOf('kar-')===0?' fg-bever fg-'+naam.slice(4):'')+(naam.indexOf('jf-')===0?' fg-jf':'');
    b.setAttribute('aria-label','Klik op '+(NAAM[naam]||naam));
    b.style.setProperty('--vd',(-Math.random()*5).toFixed(2)+'s');
    if(naam.indexOf('jf-')===0){
      var ij=document.createElement('img'); ij.alt=''; ij.src=JF[naam]||''; b.appendChild(ij);
      b.tabIndex=-1; b.setAttribute('aria-hidden','true'); b.removeAttribute('aria-label'); return b;
    } else if(naam.indexOf('kar-')===0){
      var im=document.createElement('img'); im.alt=''; im.src=(window.FOTOS&&FOTOS[naam])||''; b.appendChild(im);
    } else if(BANK[naam]){
      b.appendChild(BANK[naam].content.firstElementChild.cloneNode(true));
    }
    b.addEventListener('click',function(){
      b.classList.remove('doe'); void b.offsetWidth; b.classList.add('doe');
      clearTimeout(b._t); b._t=setTimeout(function(){b.classList.remove('doe');},1900);
    });
    return b;
  }

  var io='IntersectionObserver' in window?new IntersectionObserver(function(es){es.forEach(function(e){if(e.isIntersecting){e.target.classList.add('zicht');io.unobserve(e.target);}});},{threshold:.3}):null;
  function zichtbaar(el){el.classList.add('fg-in'); if(io&&BEW) io.observe(el); else el.classList.add('zicht');}

  function leegmaken(p){
    [].forEach.call(p.querySelectorAll('.fg-plek,.fg-zij,.fg-kop,.fg-lied'),function(e){e.remove();});
    [].forEach.call(p.querySelectorAll('.heeft-fg'),function(s){s.classList.remove('heeft-fg');s.style.removeProperty('--fg-h');s.style.paddingRight='';});
    [].forEach.call(p.querySelectorAll('[data-fg-goot]'),function(s){s.removeAttribute('data-fg-goot');});
    [].forEach.call(p.querySelectorAll('.lied'),function(l){l.classList.add('zonder-fig');});
  }

  function zetPlek(p,plek,naam){
    var el=maak(naam), r=verhouding(naam), h, w, box, gr=GROOT[naam]||1;
    if(plek==='kop'){
      h=Math.round(190*gr); w=Math.round(h*r);
      box=document.createElement('div'); box.className='fg-kop'; box.style.width=w+'px'; box.style.height=h+'px';
      box.appendChild(el); p.querySelector('.paginakop').appendChild(box);
    } else if(plek==='zij'){
      h=Math.round(160*gr); w=Math.round(h*r);
      box=document.createElement('div'); box.className='fg-zij'; box.style.width=w+'px'; box.style.setProperty('--fg-h',h+'px');
      box.appendChild(el); p.querySelector('.zijkant').appendChild(box);
    } else if(plek==='lied'){
      h=230; w=Math.round(h*r);
      var l=p.querySelector('.lied'); l.classList.remove('zonder-fig');
      box=document.createElement('div'); box.className='fg-lied'; box.style.width=w+'px'; box.style.height=h+'px';
      box.appendChild(el); l.querySelector('.lied-schrijver').appendChild(box);
    } else {
      var sec=plek.sec||plek, onder=plek.onder;
      h=Math.round(172*gr); w=Math.round(h*r);
      box=document.createElement('div'); box.className='fg-plek'+(onder?' onder':''); box.style.width=w+'px'; box.style.height=h+'px';
      box.appendChild(el); sec.classList.add('heeft-fg');
      var oud=parseInt(sec.style.getPropertyValue('--fg-h'))||0;
      sec.style.setProperty('--fg-h',Math.max(oud,onder?2*h+40:h+8)+'px');
      sec.appendChild(box);
    }
    zichtbaar(box);
  }

  /* Past de figuur naast de tekst (in de lege ruimte voor de zijkolom)? Anders maken we ruimte binnen het blok. */
  function tekstRechts(el){
    if(!el) return 0; var rg=document.createRange(); rg.selectNodeContents(el);
    var m=0; [].forEach.call(rg.getClientRects(),function(q){m=Math.max(m,q.right);}); return m;
  }
  function schik(p){
    var aside=p.querySelector('.zijkant');
    var kop=p.querySelector('.fg-kop');
    if(kop){
      kop.style.visibility='';
      var pk=p.querySelector('.paginakop'), em=pk.querySelector('.embleem');
      if(em&&em.offsetWidth) kop.style.right=Math.max(0,Math.round(pk.getBoundingClientRect().right-em.getBoundingClientRect().left+18))+'px';
      var tr=Math.max(tekstRechts(pk.querySelector('h1')),tekstRechts(pk.querySelector('.onder')),tekstRechts(pk.querySelector('.feiten')));
      if(kop.getBoundingClientRect().left<tr+12) kop.style.visibility='hidden';
    }
    [].forEach.call(p.querySelectorAll('.heeft-fg'),function(sec){
      var boxen=[].slice.call(sec.querySelectorAll(':scope > .fg-plek')); if(!boxen.length) return;
      var box=boxen[0];
      sec.style.paddingRight=''; boxen.forEach(function(b){b.classList.remove('buiten');b.style.visibility='';});
      if(window.innerWidth<960) return;
      var art=sec.closest('.tekst'); var w=Math.max.apply(null,boxen.map(function(b){return b.offsetWidth;}));
      var vrij=aside?aside.getBoundingClientRect().left-art.getBoundingClientRect().right-28:0;
      if(vrij>=w) boxen.forEach(function(b){b.classList.add('buiten');});
      else if(sec.hasAttribute('data-fg-goot')) boxen.forEach(function(b){b.style.visibility='hidden';});
      else sec.style.paddingRight=(w+18)+'px';
    });
  }

  function zetParade(p,naam){
    var art=p.querySelector('.tekst'); if(!art) return;
    var par=art.querySelector(':scope > .fg-parade');
    if(!par){ par=document.createElement('div'); par.className='fg-parade'; art.appendChild(par); }
    var el=maak(naam), r=verhouding(naam), h=Math.round(150*(GROOT[naam]||1));
    var box=document.createElement('div'); box.className='fg-pp'; box.style.width=Math.round(h*r)+'px'; box.style.height=h+'px';
    box.appendChild(el); par.appendChild(box); zichtbaar(box);
  }

  /* Vaste plekken (door Timo zelf neergezet met ?plaats op de pagina). a = blok (kop of sN), cx = afstand van het midden, y = van boven, h = hoogte */
  var VAST={welpenjongens:{"jf-chikai":{"a":"s0","cx":424,"y":-203,"h":172,"z":3,"bij":".paginakop .embleem","ybij":".paginakop","bx":-169,"by":-117},"jf-chil":{"a":"s0","cx":292,"y":85,"h":172,"d":13,"sp":1},"jf-baloe":{"a":"s2","cx":353,"y":130,"h":172},"jf-tabaqui":{"a":"s4","cx":257,"y":218,"h":172},"jf-hathi":{"a":"s6","cx":145,"y":207,"h":228,"z":2}},welpenmeiden:{"jf-bagheera":{"a":"s0","cx":329,"y":-172,"h":164,"z":3,"d":19,"bij":".paginakop .embleem","ybij":".paginakop","bx":-264,"by":-86},"jf-sherekhan":{"a":"s1","cx":226,"y":-40,"h":163,"sp":1},"jf-malchi":{"a":"s2","cx":-51,"y":166,"h":155,"sp":1,"bij":".watdoen .diashow","bx":-56,"by":-125,"staart":26},"jf-raksha":{"a":"s4","cx":225,"y":215,"h":172},"jf-leela":{"a":"s5","cx":-81,"y":277,"h":170,"z":-1}}};
  var PLAATS=/[?&]plaats\b/.test(location.search);
  function ankers(p){ var l=[]; [].forEach.call(p.querySelectorAll('.tekst > section'),function(s,i){l.push({id:'s'+i,el:s});}); return l.filter(function(a){return a.el;}); }
  function anker(p,a){ var l=ankers(p); for(var i=0;i<l.length;i++) if(l[i].id===a) return l[i].el; return null; }
  function zetVast(p,naam,v){
    var an=anker(p,v.a); if(!an) return false;
    var el=maak(naam), r=verhouding(naam), h=v.h, w=Math.round(h*r);
    var box=document.createElement('div'); box.className='fg-vast'; box.dataset.naam=naam; box.dataset.a=v.a;
    box.style.width=w+'px'; box.style.height=h+'px'; box.style.top=v.y+'px'; if(!v.bij) box.dataset.cx=v.cx;
    box.dataset.z=v.z||1; box.dataset.d=v.d||0; box.dataset.sp=v.sp?1:0; stijl(box);
    if(v.bij){ var bij=p.querySelector(v.bij), ybij=v.ybij?p.querySelector(v.ybij):bij; if(bij&&ybij){
      box.appendChild(el); var lagen=[box];
      if(v.staart){ bij.style.position='relative'; bij.style.zIndex=(LAAG[box.dataset.z]||2)+1;
        var voor=box.cloneNode(true); voor.classList.add('fg-voorkant'); voor.style.zIndex=(LAAG[box.dataset.z]||2)+2; var m='linear-gradient(to bottom,transparent '+v.staart+'%,#000 '+v.staart+'%)'; voor.style.webkitMaskImage=m; voor.style.maskImage=m; voor.style.pointerEvents='none'; lagen.push(voor); }
      var zet=function(){ var ar=an.getBoundingClientRect(), br=bij.getBoundingClientRect(), yr=ybij.getBoundingClientRect(); var l=br.left-ar.left+v.bx, t=yr.bottom-ar.top+v.by; lagen.forEach(function(x){x.style.left=l+'px'; x.style.top=t+'px';}); };
      lagen.forEach(function(x){an.appendChild(x);}); zet(); window.addEventListener('resize',zet); lagen.forEach(zichtbaar); return true; } }
    box.appendChild(el); an.appendChild(box); stijl(box); if(box.dataset.cx) zetX(box); zichtbaar(box); return true;
  }
  var LAAG={'-1':-1,'1':2,'2':6,'3':45};
  /* Timo zette de figuren neer op een breed scherm (tekstkolom 764px). Op smallere schermen blijft een figuur aan dezelfde kant van de kolom en schuift het weg van de zijkolom. */
  var BASIS=764;
  function zetX(b){
    var cx=+b.dataset.cx, w=parseFloat(b.style.width)||b.offsetWidth, an=b.parentNode, W=an&&an.offsetWidth||BASIS;
    var l=(cx+w/2<0)?BASIS/2+cx:W-BASIS/2+cx;
    if(PLAATS){ b.style.left='calc(50% + '+cx+'px)'; return; }
    b.style.left=l+'px';
    var z=document.querySelector('[data-pagina]:not([hidden]) .zijkant')||document.querySelector('.zijkant');
    var tk=document.querySelector('[data-pagina]:not([hidden]) .tekst');
    var ar=an&&an.getBoundingClientRect();
    if(z&&ar&&tk){ var zr=z.getBoundingClientRect(), tr=tk.getBoundingClientRect(), bot=ar.top+b.offsetTop+b.offsetHeight;
      var zl=zr.left-ar.left, mag=Math.max(0,BASIS/2+cx+w-(BASIS+50)); if(zr.left>tr.right-10 && bot>tr.top+20 && l+w>zl-6+mag) l=Math.max(-40,zl-6+mag-w); }
    if(ar){ var maxl=document.documentElement.clientWidth-ar.left-w-6; if(l>maxl) l=maxl; }
    b.style.left=l+'px';
  }
  window.addEventListener('resize',function(){ [].forEach.call(document.querySelectorAll('.fg-vast[data-cx]'),zetX); });
  function stijl(b){ var z=b.dataset.z||1; b.style.zIndex=LAAG[z]||2; if(b.parentNode&&b.parentNode.classList) b.parentNode.classList.toggle('fg-iso',!!b.parentNode.querySelector('.fg-vast[data-z="-1"]')); var d=+b.dataset.d||0, sp=b.dataset.sp==='1'; b.style.transform=(d||sp)?'rotate('+d+'deg) scaleX('+(sp?-1:1)+')':''; }
  function plaats(p,id){
    if(!p) return;
    var set=SETS[id]; if(!set) return;
    leegmaken(p);
    [].forEach.call(p.querySelectorAll('.fg-vast'),function(e){e.remove();});
    var vast=VAST[id]||{};
    if(PLAATS){ try{ var o=JSON.parse(localStorage.getItem('pg-vast-'+id)||'null'); if(o) vast=o; }catch(e){} }
    var rest=[];
    (set.vast?set.vast:set.pool).forEach(function(n){ if(!(vast[n]&&zetVast(p,n,vast[n]))) rest.push(n); });
    if(!rest.length){ if(PLAATS) plaatsModus(p,id); return; }
    set={pool:rest};
    [].forEach.call(p.querySelectorAll('.fg-parade'),function(e){e.remove();});
    var namen=schud(set.vast?set.vast:set.pool);
    var art=p.querySelector('.tekst'), aside=p.querySelector('.zijkant');
    var goot=(aside&&art&&window.innerWidth>=960)?aside.getBoundingClientRect().left-art.getBoundingClientRect().right-28:0;
    var plekken=['kop'];
    [].forEach.call(p.querySelectorAll('.tekst > section'),function(s){
      if(s.matches('.lied')) return;
      if(!s.querySelector(NIET)&&!s.matches(NIET)){ plekken.push(s); if(s.offsetHeight>=2*172+40) plekken.push({sec:s,onder:true}); }
      else if(goot>=180){ s.setAttribute('data-fg-goot',''); plekken.push(s); }
    });
    if(p.querySelector('.lied .lied-schrijver')) plekken.push('lied');
    if(aside&&aside.offsetHeight+200<window.innerHeight-110) plekken.push('zij');
    plekken=schud(plekken);
    namen.forEach(function(n,i){ if(plekken[i]) zetPlek(p,plekken[i],n); else zetParade(p,n); });
    schik(p);
    if(PLAATS) plaatsModus(p,id);
  }

  /* Plaatsmodus: figuren slepen en groter/kleiner maken, daarna de plekken kopieren */
  function plaatsModus(p,id){
    if(window.innerWidth<960) return;
    [].forEach.call(p.querySelectorAll('.fg-voorkant'),function(e){e.remove();});
    var boxen=[].slice.call(p.querySelectorAll('.fg-plek,.fg-kop,.fg-zij,.fg-lied,.fg-pp,.fg-vast'));
    boxen.forEach(function(b){ var f=b.querySelector('.fg'); if(!f) return; var n=(f.className.match(/fg-((?:jf|kar)-[a-z]+|[a-z]+-[a-z]+)/)||[])[1]; if(!b.dataset.naam) b.dataset.naam=n; herankeer(p,b); });
    [].forEach.call(p.querySelectorAll('.fg-parade'),function(e){ if(!e.querySelector('.fg-pp')) e.remove(); });
    p.querySelectorAll('.heeft-fg').forEach(function(s){s.style.paddingRight='';s.style.minHeight='';});
    var pan=document.getElementById('fg-paneel');
    if(!pan){ pan=document.createElement('div'); pan.id='fg-paneel';
      pan.innerHTML='<b>Figuren neerzetten</b><span class="fg-pn"></span><label>Grootte <input type="range" data-s="h" min="60" max="420" step="2"></label><label>Draaien <input type="range" data-s="d" min="-180" max="180" step="1"></label><div><button type="button" data-k="voor">Naar voren</button> <button type="button" data-k="achter">Naar achteren</button> <button type="button" data-k="sp">Spiegelen</button></div><span class="fg-pl"></span><div><button type="button" data-k="kop">Kopieer de plekken</button> <button type="button" data-k="wis">Alles terug</button></div><span class="fg-pm" role="status"></span>';
      document.body.appendChild(pan); }
    var sel=null, sl=pan.querySelector('[data-s=h]'), sd=pan.querySelector('[data-s=d]');
    function laag(){ if(!sel) return; var z=+sel.dataset.z; pan.querySelector('.fg-pl').textContent={'-1':'Staat achter de tekst','1':'Staat voor de tekst','2':'Staat voor de andere dieren','3':'Staat overal voor, ook voor de das'}[z]; }
    sd.oninput=function(){ if(!sel) return; sel.dataset.d=sd.value; stijl(sel); bewaar(); };
    function kies(b){ [].forEach.call(p.querySelectorAll('.fg-vast.fg-kies'),function(x){x.classList.remove('fg-kies');}); sel=b; if(b){b.classList.add('fg-kies'); sl.value=b.offsetHeight; sd.value=b.dataset.d||0; pan.querySelector('.fg-pn').textContent=NAAM[b.dataset.naam]||b.dataset.naam; laag();} }
    function bewaar(){ var o={}; [].forEach.call(p.querySelectorAll('.fg-vast'),function(b){ o[b.dataset.naam]=lees(b); }); try{localStorage.setItem('pg-vast-'+id,JSON.stringify(o));}catch(e){} return o; }
    sl.oninput=function(){ if(!sel) return; var r=verhouding(sel.dataset.naam), h=+sl.value, bot=sel.offsetTop+sel.offsetHeight; sel.style.height=h+'px'; sel.style.width=Math.round(h*r)+'px'; sel.style.top=(bot-h)+'px'; bewaar(); };
    pan.onclick=function(e){ var k=e.target.getAttribute('data-k'); if(!k) return; var m=pan.querySelector('.fg-pm');
      if(k==='kop'){ var t='Figuren '+id+'\n'+JSON.stringify(bewaar()); (navigator.clipboard?navigator.clipboard.writeText(t):Promise.reject()).then(function(){m.textContent='Gekopieerd. Plak het in de chat.';},function(){window.prompt('Kopieer deze tekst:',t);}); }
      if(sel&&(k==='voor'||k==='achter')){ var z=+sel.dataset.z||1; z=k==='voor'?(z<0?1:Math.min(3,z+1)):(z<=1?-1:z-1); sel.dataset.z=z; stijl(sel); laag(); bewaar(); }
      if(sel&&k==='sp'){ sel.dataset.sp=sel.dataset.sp==='1'?0:1; stijl(sel); bewaar(); }
      if(k==='wis'){ try{localStorage.removeItem('pg-vast-'+id);}catch(x){} location.reload(); } };
    var sleep=null;
    p.addEventListener('pointerdown',function(e){ var b=e.target.closest('.fg-vast'); if(!b) return; e.preventDefault(); kies(b); sleep={b:b,x:e.clientX,y:e.clientY,l:b.offsetLeft,t:b.offsetTop}; b.setPointerCapture(e.pointerId); });
    p.addEventListener('pointermove',function(e){ if(!sleep) return; var b=sleep.b; b.style.left=(sleep.l+e.clientX-sleep.x)+'px'; b.style.top=(sleep.t+e.clientY-sleep.y)+'px'; });
    function los(){ if(!sleep) return; herankeer(p,sleep.b); sleep=null; bewaar(); }
    p.addEventListener('pointerup',los); p.addEventListener('pointercancel',los);
    bewaar();
  }
  function lees(b){ var an=b.parentNode.getBoundingClientRect(), r=b.getBoundingClientRect(); var o={a:b.dataset.a,cx:Math.round(b.offsetLeft-an.width/2),y:Math.round(b.offsetTop),h:Math.round(b.offsetHeight)}; if(+b.dataset.z!==1)o.z=+b.dataset.z; if(+b.dataset.d)o.d=+b.dataset.d; if(b.dataset.sp==='1')o.sp=1; if(b.dataset.onder)o.onder=b.dataset.onder; return o; }
  function herankeer(p,b){
    var r=b.getBoundingClientRect(), cy=r.top+r.height/2, best=null, bd=1e9;
    ankers(p).forEach(function(a){ var q=a.el.getBoundingClientRect(); if(!q.height) return; var d=cy<q.top?q.top-cy:(cy>q.bottom?cy-q.bottom:0); if(d<bd){bd=d;best=a;} });
    if(!best) return; var q=best.el.getBoundingClientRect();
    var w=b.offsetWidth,h=b.offsetHeight,cx=r.left+r.width/2-q.left,cy2=r.top+r.height/2-q.top; b.className='fg-vast'; b.removeAttribute('style'); b.style.width=w+'px'; b.style.height=h+'px';
    if(b.dataset.z==null)b.dataset.z=1; b.dataset.a=best.id; b.style.left='calc(50% + '+Math.round(cx-w/2-q.width/2)+'px)'; b.style.top=Math.round(cy2-h/2)+'px';
    var oudA=b.parentNode; best.el.appendChild(b); stijl(b); if(oudA&&oudA.classList) oudA.classList.toggle('fg-iso',!!oudA.querySelector('.fg-vast[data-z="-1"]'));
  }

  /* De welp bij de welpenwet: klikbaar */
  [].forEach.call(document.querySelectorAll('.wet-fig .fg-welpgroet'),function(b){
    b.addEventListener('click',function(){ b.classList.remove('doe'); void b.offsetWidth; b.classList.add('doe'); clearTimeout(b._t); b._t=setTimeout(function(){b.classList.remove('doe');},1900); });
  });

  /* Leidingkaartjes van de Welpen: de getekende dieren */
  [].forEach.call(document.querySelectorAll('.lk-dier[data-fg]'),function(sp){
    var n=(sp.getAttribute('data-fg')||'').toLowerCase().replace(/[^a-z]/g,''), u=JF['jf-'+n];
    if(u){ var im=document.createElement('img'); im.alt=''; im.src=u; sp.classList.add('lk-foto'); sp.appendChild(im); return; }
    var t=BANK[sp.getAttribute('data-fg')]; if(t) sp.appendChild(t.content.firstElementChild.cloneNode(true));
  });

  var oud=window.naPaginaWissel;
  window.naPaginaWissel=function(p,id){ if(oud) oud(p,id); plaats(p,id); };
  var nu=document.querySelector('[data-pagina]:not([hidden])');
  if(nu) plaats(nu,nu.getAttribute('data-pagina'));
  var rt; window.addEventListener('resize',function(){clearTimeout(rt);rt=setTimeout(function(){var q=document.querySelector('[data-pagina]:not([hidden])'); if(q) schik(q);},150);});
})();

