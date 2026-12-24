// Menu op de telefoon
const knop=document.getElementById("menuknop"),nav=document.getElementById("navigatie");
const menu=open=>{nav.classList.toggle("open",open);knop.setAttribute("aria-expanded",open);knop.textContent=open?"Sluit":"Menu"};
knop.addEventListener("click",()=>menu(!nav.classList.contains("open")));
nav.addEventListener("click",e=>{if(e.target.closest("a"))menu(false)});
document.addEventListener("keydown",e=>{if(e.key==="Escape")menu(false)});

