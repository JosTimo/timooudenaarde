const $=id=>document.getElementById(id);
// Menu op de telefoon
const nav=$("navigatie"),knop=$("menuknop");
const menu=open=>{nav.classList.toggle("open",open);knop.setAttribute("aria-expanded",open);knop.textContent=open?"Sluit":"Menu"};
knop.addEventListener("click",()=>menu(!nav.classList.contains("open")));
nav.addEventListener("click",e=>{if(e.target.closest("a"))menu(false)});
document.addEventListener("keydown",e=>{if(e.key==="Escape")menu(false)});

// Een gekozen les komt vast in het formulier
document.querySelectorAll("[data-kies]").forEach(k=>k.addEventListener("click",e=>{
  e.preventDefault();$("welke").value=k.dataset.kies;$("contact").scrollIntoView();$("welke").focus({preventScroll:true});
}));

// Het woord "Dansen": letters worden breder en smaller, samen vullen ze altijd precies de regel
const woord=$("woord"),letters=[...woord.children],rust=letters.map(l=>+getComputedStyle(l).getPropertyValue("--b"));
const stil=matchMedia("(prefers-reduced-motion:reduce)").matches;
let maten,breed;
woord.offsetLeft0=0;
const meet=()=>{
  woord.style.marginLeft=0;woord.offsetLeft0=woord.offsetLeft;
  const f=parseFloat(getComputedStyle(woord).fontSize);
  maten=letters.map(()=>[]);
  [62,100,125].forEach((w,i)=>{letters.forEach(l=>l.style.fontStretch=w+"%");letters.forEach((l,j)=>maten[j][i]=l.getBoundingClientRect().width)});
  breed=woord.parentElement.clientWidth-2*woord.offsetLeft0+f*.165;
};
const maat=(m,w)=>w<100?m[0]+(m[1]-m[0])*(w-62)/38:m[1]+(m[2]-m[1])*(w-100)/25;
const klem=w=>Math.min(125,Math.max(62,w));
function zet(wens){ // schuif alle breedtes samen op tot de regel vol is
  let laag=-70,hoog=70;
  for(let i=0;i<16;i++){const s=(laag+hoog)/2;letters.reduce((t,l,j)=>t+maat(maten[j],klem(wens[j]+s)),0)<breed?laag=s:hoog=s}
  letters.forEach((l,j)=>l.style.fontStretch=klem(wens[j]+laag).toFixed(2)+"%");
  woord.style.marginLeft=-(.07+(klem(wens[0]+laag)-62)*.0007).toFixed(4)+"em"; // de D blijft in lijn met de tekst eronder
}
let nu=[...rust],doel=[...rust],loopt=false;
function stap(){
  let klaar=true;
  nu=nu.map((n,i)=>{const v=doel[i]-n;if(Math.abs(v)>.15)klaar=false;return n+v*.09});
  zet(nu);
  if(klaar)loopt=false;else requestAnimationFrame(stap);
}
const naar=d=>{doel=d;if(!loopt){loopt=true;requestAnimationFrame(stap)}};
const bij=p=>letters.map((_,i)=>68+62*Math.exp(-((i-p)**2)/1.1));
document.fonts.ready.then(()=>{
  meet();zet(rust);
  addEventListener("resize",()=>{meet();zet(nu)});
  if(stil)return;
  // De spot gaat langs drie dansers, het woord beweegt mee, dan gaat het licht aan
  [[500,1],[2000,2],[3400,5]].forEach(([t,p])=>setTimeout(()=>naar(bij(p)),t));
  setTimeout(()=>naar(rust),4300);
  const toneel=$("toneel");
  toneel.addEventListener("pointermove",e=>{
    if(e.pointerType!=="mouse"||performance.now()<5200)return;
    const r=toneel.getBoundingClientRect(),x=(e.clientX-r.left)/r.width;
    toneel.style.cssText=`animation:none;--x:${x*100}%;--y:${(e.clientY-r.top)/r.height*100}%;--r:16%;--zwart:.72`;
    naar(bij(x*6-.5));
  });
  toneel.addEventListener("pointerleave",()=>{toneel.style.cssText="animation:none";naar(rust)});
  // De rij danseressen loopt met het scrollen mee
  const langs=$("langs");
  const loop=()=>{const r=langs.getBoundingClientRect();langs.style.setProperty("--p",Math.min(1,Math.max(0,1-(r.bottom)/(innerHeight+r.height))).toFixed(4))};
  addEventListener("scroll",loop,{passive:true});loop();
});

// Het formulier verstuurt niets: dit is een voorbeeld
$("formulier").addEventListener("submit",e=>{e.preventDefault();$("melding").textContent="Dit is een voorbeeld, er is niets verstuurd. Op de echte site komt je bericht bij Marion binnen."});
