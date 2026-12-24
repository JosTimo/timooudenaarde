const $=id=>document.getElementById(id);
// Menu op de telefoon
const nav=$("navigatie"),knop=$("menuknop");
const menu=open=>{nav.classList.toggle("open",open);knop.setAttribute("aria-expanded",open);knop.textContent=open?"Sluiten":"Menu"};
knop.addEventListener("click",()=>menu(!nav.classList.contains("open")));
nav.addEventListener("click",e=>{if(e.target.closest("a"))menu(false)});
document.addEventListener("keydown",e=>{if(e.key==="Escape")menu(false)});

// Het borduurwerk: een kindje dat vanzelf groeit, in kruissteken
const fasen=[
  [8,"..SSSS../.SHHHHS./SHHHHHHS/SHHHHWHS/SHHHHHS./SHHSSS../SHHHSS../.SHHHHS./.SSHHSS./...SSS.."],
  [12,"....SSSSS..../..SSHHHHHSS../.SHHHHHHHHHS./.SHHHHHHHHHS./SHHHHHHHHHHHS/SHHHHHHWHHWHS/SHHHHHHHWWHS./.SHHHHHHHHHS./.SSHHHHHSSS../SHHSSSSS...../SHHHSHHHSSS../SHHHHSSHHHS../SHHHHSHSSHHS./.SHHSHHHHHHS./.SSHSHHHSHHS./..SSHSSSSHHS./....SSS..SSS."],
  [20,".........SSSSSS.../.......SSHHHHHHS../.......SHHHHHHHHS./......SHHHHHHHHHS./......SHHHHHHHHHHS/......SHHSSHHHHHHS/......SHHSHHHHHHHS/....SSSHHHSHHWHWS./..SSHHHSHHHHHHWHS./.SHHHHHHSHHHKKHHS./.SHHHHHHHSSSHHHS../.SHHHHSSS...SSS.../.SHHHSHHS........./.SHHHSHHHS...SSS../.SHHHSSHHHSSSHSS../SHHSSHHSHHHHSSS.../SHSHHHHHSHSSHHS.../.SSHHHHHHSHHHS..../.SSHHHHHHHHHS...../...SSSSHHHHS....../....SSSSHHS......./.......SHHS......./.......SSHS......./.........SS......."],
  [30,".............SSSS....../...........SSHHHHSSS.../..........SHHHHHHHHHS../.........SHHHHHHHHHHHS./.........SHHHHHHHHHHHS./........SHHHHHHHHHHHHS./........SHHHHSHHHHHHHHS/........SHHHSHSHHHHHHHS/.......SSHHHSHHHHHHHHHS/.....SSHHSHHHSHHWHHWHS./...SSHHHHSHHHHHHHWWHHS./..SHHHHHHHSHHHHHKKKHS../.SHHHHHHHHHSHHHHKKKHSS./.SHHHHHHHHHHSSSHHHHS.../.SHHHHHHSSSS...SSSS..../.SHHHHHSHHHS.........../SHHHHHHSHHHS.......SS../SHHHHHHSHHHHS....SSHS../SHHHHHHHSHHHHS.SSHHHS../SHHHHHHHSSHHHHSHHHHSS../SHHHSSSSHHSHHHHHHSSS.../SHHSHHHHHHHSHHHSSHHS.../SHSHHHHHHHHSSSSHHHHS.../SHSHHHHHHHHHHHHHHHSS.../.SSHHHHHHHHHHHHHHS...../..SSHHHHHHHHHHHHS....../...SSSSSSHHHHHHS......./....SHHHHSHHHHS......../.....SSSSSHHHS........./.........SHHHHS......../..........SSHHHS......./............SSSS......."],
  [40,"................SSSSSSS...../..............SSHHHHHHHSS.../.............SHHHHHHHHHHHS../............SHHHHHHHHHHHHHS./............SHHHHHHHHHHHHHS./...........SHHHHHHHHHHHHHHHS/...........SHHHHHHHHHHHHHHHS/...........SHHHHHSHHHHHHHHHS/..........SSHHHHSHSHHHHHHHHS/........SSHSHHHHSHHHHHHHHHHS/......SSHHHSHHHHHSHHHWHHWHHS/....SSHHHHHHSHHHHHHHHHWWHHS./...SHHHHHHHHSHHHHHHHHHHHHHS./..SHHHHHHHHHHSHHHHHHKKKHHHS./..SHHHHHHHHHHHSSHHHHKKKHHSS./.SHHHHHHHHHHHHHHSSSHHHHHS.../.SHHHHHHHHSSSSHS...SSSSS..../.SHHHHHHHHSHHHSS............/.SHHHHHHHSHHHHHS............/SHHHHHHHHHSHHHHS.......SSS../SHHHHHHHHHSHHHHHS....SSHHHS./SHHHHHHHHHHSHHHHS..SSHHHHHS./SHHHHHHHHHHHSHHHHSSHHHHHSS../SHHHHHSSSSSSHSHHHHHHHHSSS.../SHHHHSHHHHHHHSHHHHHHSSHHS.../SHHHSHHHHHHHHHSHHHSSHHHHS.../SHHHSHHHHHHHHHHSSSHHHHHHS.../SHHHSHHHHHHHHHHHHHHHHHHHS.../SHHHSHHHHHHHHHHHHHHHHHSS..../.SHHSHHHHHHHHHHHHHHHHS....../..SHHSHHHHHHSHHHHHHHS......./...SHHSSSSSSHSHHHHHS......../....SSHHHHHHSHHHHHS........./......SHHHHHSHHHHS........../.......SSSSSSHHHHS........../............SHHHHHS........./.............SSHHHHS......../...............SSSSS........"]
];
const cijfer={
  0:".XX./X..X/X..X/X..X/X..X/X..X/.XX.",
  1:".X./XX./.X./.X./.X./.X./XXX",
  2:".XX./X..X/...X/..X./.X../X.../XXXX",
  3:"XXX./...X/...X/.XX./...X/...X/XXX.",
  4:"..X./.XX./X.X./X.X./XXXX/..X./..X.",
  8:".XX./X..X/X..X/.XX./X..X/X..X/.XX."
};
const woord="...........X............./...........X............./X...X..XX..X..X..XX..XXX./X.X.X.X..X.X.X..X..X.X..X/X.X.X.XXXX.XX...XXXX.X..X/XXXXX.X....X.X..X....X..X/.X.X...XXX.X..X..XXX.X..X";
const takje="..R.R../.RRRRR./..RYR../.RRRRR./..R.R../...G.../...G.../.GGG.../GG.G.../...GGG./...G.GG/...G.../.B.G.../BYBG.../.B.GG../...G.R./...GRYR/...G.R./...G.../...G...";
const garen={S:["#CC8172","#DA9484"],H:["#F3C6AF","#F8D5C3"],K:["#EE9C9C","#F2AEAE"],R:["#B9606F","#CF7D8A"],G:["#75906F","#8FA888"],Y:["#D9A441","#E8BC62"],B:["#45B3B0","#74C9C6"],W:["#6B3444","#874A5B"]};

// Borduur een patroon in kruissteken: eerst de ene richting, daarna de andere erbovenop
function borduur(patroon,x,y,kleur){
  const p={};
  patroon.split("/").forEach((rij,j)=>[...rij].forEach((c,i)=>{
    if(c==="."||c===" ")return;
    const k=kleur||c,a=x+i+.16,b=y+j+.16;
    p[k]??=["",""];
    p[k][0]+=`M${a} ${b}l.68 .68`;p[k][1]+=`M${a} ${b+.68}l.68-.68`;
  }));
  return Object.entries(p).map(([k,[o,b]])=>`<path d="${o}" stroke="${garen[k][0]}"/><path d="${b}" stroke="${garen[k][1]}"/>`).join("");
}
const spiegel=p=>p.split("/").map(r=>[...r].reverse().join("")).join("/");
const breedte=p=>Math.max(...p.split("/").map(r=>r.length));
const tel=(w)=>{
  const delen=[...String(w)].map(c=>cijfer[c]),b=delen.reduce((t,d)=>t+breedte(d)+1,3)+breedte(woord);
  let x=Math.round((72-b)/2),uit="";
  delen.forEach(d=>{uit+=borduur(d,x,53,"W");x+=breedte(d)+1});
  return uit+borduur(woord,x+3,53,"W");
};
const kindje=([w,p])=>`<g class="fase">${borduur(p,Math.round(36-breedte(p)/2),Math.round(30-p.split("/").length/2))}${tel(w)}</g>`;
$("lap").innerHTML=`<g fill="none" stroke-width=".36" stroke-linecap="round">${borduur(takje,8,24)}${borduur(spiegel(takje),57,24)}${fasen.map(kindje).join("")}</g>`;
const beelden=[...document.querySelectorAll(".fase")];
let nu=0;
const toon=n=>{nu=n;beelden.forEach((b,i)=>b.classList.toggle("aan",i===n))};
if(matchMedia("(prefers-reduced-motion:reduce)").matches)toon(2);
else{
  toon(0);
  const verder=()=>{toon((nu+1)%beelden.length);setTimeout(verder,nu===beelden.length-1?6000:3600)};
  setTimeout(verder,3000);
}

// Een gekozen echo komt vast in het formulier
// Op de telefoon staat het formulier onder de adresgegevens, dus dan meteen naar het formulier zelf
const kies=naam=>{$("welke").value=naam;$(matchMedia("(max-width:820px)").matches?"formulier":"afspraak").scrollIntoView();$("welke").focus({preventScroll:true})};
document.querySelectorAll("button[data-echo]").forEach(b=>b.addEventListener("click",()=>kies(b.dataset.echo)));

// Het formulier verstuurt niets: dit is een voorbeeld
$("formulier").addEventListener("submit",e=>{e.preventDefault();$("melding").textContent="Dit is een voorbeeld, er is niets verstuurd. Op de echte site komt je aanvraag bij Aad en Angela binnen."});
