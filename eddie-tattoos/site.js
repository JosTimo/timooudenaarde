const $ = id => document.getElementById(id);

// Menu op de telefoon
{
  const knop = $("menuknop"), nav = $("navigatie");
  const zet = open => { nav.classList.toggle("open", open); knop.setAttribute("aria-expanded", open); };
  knop.addEventListener("click", () => zet(!nav.classList.contains("open")));
  nav.addEventListener("click", e => { if (e.target.closest("a")) zet(false); });
  document.addEventListener("keydown", e => { if (e.key === "Escape") zet(false); });
}

// Filters boven de foto's
const fotos = [...document.querySelectorAll("#muur button")];
{
  const knoppen = document.querySelectorAll(".filters button");
  knoppen.forEach(k => k.addEventListener("click", () => {
    const f = k.dataset.f;
    knoppen.forEach(x => x.setAttribute("aria-pressed", x === k));
    $("muur").classList.toggle("gekozen", !!f);
    fotos.forEach(b => { b.hidden = !!f && !b.dataset.s.split(" ").includes(f); });
    document.querySelector("#muur .leeg").hidden = !!f;
  }));
}

// Foto groot bekijken
{
  const kijker = $("kijker");
  let nu;
  const toon = b => {
    nu = b;
    const i = b.querySelector("img");
    $("kijkfoto").src = i.src;
    $("kijkfoto").alt = i.alt;
    $("kijktekst").textContent = i.alt;
  };
  const blader = n => {
    const zichtbaar = fotos.filter(b => !b.hidden);
    toon(zichtbaar[(zichtbaar.indexOf(nu) + n + zichtbaar.length) % zichtbaar.length]);
  };
  fotos.forEach(b => b.addEventListener("click", () => { toon(b); kijker.showModal(); }));
  $("dicht").addEventListener("click", () => kijker.close());
  $("vorige").addEventListener("click", () => blader(-1));
  $("volgende").addEventListener("click", () => blader(1));
  kijker.addEventListener("click", e => { if (e.target === kijker) kijker.close(); });
  kijker.addEventListener("keydown", e => {
    if (e.key === "ArrowLeft") blader(-1);
    if (e.key === "ArrowRight") blader(1);
  });
}

// Schuiven tussen tekening en tattoo
{
  const schuif = $("schuif");
  schuif.querySelector("input").addEventListener("input", e => schuif.style.setProperty("--p", e.target.value + "%"));
}

// Het formulier verstuurt niets, want dit is een voorbeeld
$("verstuur").addEventListener("click", () => {
  $("melding").textContent = "Dit is een voorbeeld, er is niets verstuurd. Eddie, op de echte site komt dit bericht bij jou binnen.";
});
