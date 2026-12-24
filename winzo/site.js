// Menu op de telefoon
{
  const knop = document.getElementById("menuknop"), nav = document.getElementById("navigatie");
  const zet = open => { knop.setAttribute("aria-expanded", open); nav.classList.toggle("open", open); };
  knop.onclick = () => zet(!nav.classList.contains("open"));
  nav.onclick = () => zet(false);
  addEventListener("keydown", e => { if (e.key === "Escape") zet(false); });
}

// Aftellen naar medio maart
{
  const nu = new Date(), maart = new Date(nu.getFullYear() + (nu.getMonth() > 8 ? 1 : 0), 2, 15);
  const weken = Math.round((maart - nu) / 6048e5);
  if (weken > 1) document.getElementById("weken").textContent = `Nog ongeveer ${weken} weken. `;
}

// Smaken uitklappen: de allergenen verschijnen onder de rij van de gekozen smaak
{
  const knoppen = [...document.querySelectorAll(".vitrine button")];
  const vak = document.createElement("li");
  vak.className = "open"; vak.id = "allergenen"; vak.setAttribute("aria-live", "polite");
  let nu = null;

  const maak = (soort, tekst) => { const e = document.createElement(soort); e.textContent = tekst; return e; };
  const plaats = () => {
    if (!nu) return vak.remove();
    const rij = knoppen.filter(k => k.offsetTop === nu.offsetTop && k.getBoundingClientRect().top === nu.getBoundingClientRect().top);
    const laatste = rij.at(-1).parentNode;
    if (laatste.nextElementSibling !== vak) laatste.after(vak);
  };
  const kies = knop => {
    nu = nu === knop ? null : knop;
    knoppen.forEach(k => k.setAttribute("aria-expanded", k === nu));
    if (nu) {
      const regel = document.createElement("div"), lijst = nu.dataset.allergenen;
      regel.append(maak("b", nu.textContent.trim()));
      if (lijst) regel.append(maak("span", "bevat"), ...lijst.split(", ").map(a => maak("em", a)), maak("small", "Voorbeeld, niet de echte allergenen"));
      else regel.append(maak("span", "Vraag ons in de zaak naar de allergenen."));
      vak.replaceChildren(regel, ...(lijst ? [maak("p", "Heb je een allergie? Vraag het ons altijd even in de zaak.")] : []));
    }
    plaats();
  };
  knoppen.forEach(k => { k.setAttribute("aria-controls", "allergenen"); k.onclick = () => kies(k); });
  addEventListener("resize", plaats);
}
