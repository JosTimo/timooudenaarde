/* Tegelwand voor de hoofdfoto.
   De tegels komen rij voor rij van onderaf omhoog, de foto wisselt achter de
   dichte wand, en daarna vallen de tegels rij voor rij weer naar beneden.
   Een paar tegels aan de rand blijven zitten. */

/* ---- Dit kun je zelf aanpassen ---- */
const FOTO_TIJD   = 7;    // seconden dat een foto te zien is
const WISSEL_TIJD = 4;    // seconden voor de hele wissel: omhoog, dicht en weer omlaag
const DICHT_TIJD  = 0.4;  // hoe lang de wand daarvan helemaal dicht is

// blijft: welke tegels bij deze foto blijven zitten, als [kolom, rij].
// 0 is links of boven, -1 is rechts of onder, -2 is de op een na laatste.
const FOTOS = [
  { src: "img/badkamer-1.webp", alt: "Lichte badkamer met beige tegels, ligbad en wastafelmeubel", blijft: [[1, 0], [2, 0], [-1, -3], [0, -1]] },
  { src: "img/badkamer-2.webp", alt: "Badkamer met beige tegels, een douche met zwart frame en een hangend toilet", blijft: [[0, 0], [-1, 1], [-1, -1], [-2, -1]] },
  { src: "img/badkamer-3.webp", alt: "Douche met witte tegels met reliëf en een glazen deur", blijft: [[-1, 0], [-2, 0], [0, -2]] },
  { src: "img/badkamer-4.webp", alt: "Badkamer met ligbad onder een raam, lichte wandtegels en een donkere vloer", blijft: [[0, 1], [-1, 0], [0, -1], [1, -1]] },
];
/* ----------------------------------- */

(() => {
  const vak = document.getElementById("tegelfoto");
  const knop = document.getElementById("pauze");
  const img = vak.querySelector("img");
  const rustig = matchMedia("(prefers-reduced-motion: reduce)");
  const TINTEN = ["#e9ddc9", "#e4d7c1", "#eee4d3", "#e7dac5"];
  const VLUCHT = [0.6, 0.95]; // kortste en langste tijd dat één tegel onderweg is
  const DRAAI = 16;           // hoeveel graden een tegel hooguit scheef hangt onderweg
  const tussen = (a, b) => a + Math.random() * (b - a);
  let kol, rij, tegels = [], nu = 0, gepauzeerd = false, inBeeld = true, bezig = false;

  const maten = () => {
    const s = getComputedStyle(document.documentElement);
    return [+s.getPropertyValue("--kol"), +s.getPropertyValue("--rij")];
  };
  const blijvers = () => new Set(FOTOS[nu].blijft.map(([c, r]) => (c < 0 ? kol + c : c) + "," + (r < 0 ? rij + r : r)));

  function bouw(dicht) {
    [kol, rij] = maten();
    tegels.forEach(t => t.el.remove());
    const vast = blijvers();
    tegels = [];
    for (let r = 0; r < rij; r++) for (let c = 0; c < kol; c++) {
      const el = document.createElement("i");
      el.className = "tegel" + (dicht || vast.has(c + "," + r) ? " op" : "");
      el.style.cssText = `--c:${c};--r:${r};--k:${TINTEN[(c + r * 3 + (r >> 1)) % 4]}`;
      vak.append(el);
      tegels.push({ el, c, r });
    }
  }
  // na een andere schermgrootte klopt het aantal tegels niet meer
  function pasAan() {
    const [k, r] = maten();
    if (!bezig && (k !== kol || r !== rij)) bouw(false);
  }

  const wacht = s => new Promise(ok => setTimeout(ok, s * 1000));

  // telt alleen door zolang de foto in beeld is en er niet gepauzeerd is
  async function toon(seconden) {
    for (let t = 0; t < seconden;) {
      await wacht(0.25);
      if (!gepauzeerd && inBeeld && !document.hidden && !rustig.matches) t += 0.25;
    }
  }

  // laat tegels vallen tot onder de rand van het scherm, of omgekeerd terugkomen
  async function beweeg(lijst, omlaag) {
    const duur = (WISSEL_TIJD - DICHT_TIJD) / 2;
    // elke rij heeft een eigen beurt; binnen die beurt begint elke tegel op een willekeurig moment
    const rijen = [...new Set(lijst.map(t => t.r))];
    const beurt = Math.max(duur - VLUCHT[1], 0) / (rijen.length + 0.5);
    const maat = vak.getBoundingClientRect();
    const hoogte = maat.height / rij;
    await Promise.all(lijst.map(async ({ el, r }) => {
      const weg = `translateY(${Math.max(innerHeight - maat.top - r * hoogte, hoogte * (rij - r)) + hoogte * 0.3}px) rotate(${tussen(-DRAAI, DRAAI)}deg)`;
      const a = el.animate({ transform: omlaag ? ["none", weg] : [weg, "none"] }, {
        duration: tussen(...VLUCHT) * 1000, delay: (rijen.indexOf(r) + tussen(0, 1.5)) * beurt * 1000, fill: "both",
        easing: omlaag ? "cubic-bezier(.5,0,.9,.6)" : "cubic-bezier(.1,.4,.5,1)",
      });
      el.classList.add("op");
      if (gepauzeerd) a.pause();
      await a.finished;
      el.classList.toggle("op", !omlaag);
      a.cancel();
    }));
  }
  // omhoog: bovenste rij eerst, zodat elke tegel vrije ruimte heeft
  const omhoog = () => beweeg(tegels.filter(t => !t.el.classList.contains("op")), false);
  // omlaag: onderste rij eerst
  const omlaag = () => {
    const vast = blijvers();
    return beweeg(tegels.filter(t => !vast.has(t.c + "," + t.r)).reverse(), true);
  };

  async function laad(i) {
    const nieuw = new Image();
    nieuw.src = FOTOS[i].src;
    await nieuw.decode();
  }

  addEventListener("resize", pasAan);
  new IntersectionObserver(([e]) => { inBeeld = e.isIntersecting; }, { threshold: 0.25 }).observe(vak);

  knop.addEventListener("click", () => {
    gepauzeerd = !gepauzeerd;
    knop.textContent = gepauzeerd ? "Speel af" : "Pauzeer";
    tegels.forEach(t => t.el.getAnimations().forEach(a => gepauzeerd ? a.pause() : a.play()));
  });

  async function start() {
    // wie op het apparaat "minder beweging" aan heeft staan, ziet één foto die stilstaat
    if (rustig.matches) { bouw(false); return; }
    bezig = true;
    bouw(true);
    knop.hidden = false;
    await laad(0).catch(() => {});
    await wacht(0.8);
    await omlaag();
    for (;;) {
      bezig = false;
      pasAan();
      await toon(FOTO_TIJD);
      const volgende = (nu + 1) % FOTOS.length;
      try { await laad(volgende); } catch { continue; }
      bezig = true;
      await omhoog();
      nu = volgende;
      img.src = FOTOS[nu].src;
      img.alt = FOTOS[nu].alt;
      await wacht(DICHT_TIJD);
      await omlaag();
    }
  }
  start();

  // het formulier is een voorbeeld en verstuurt niets
  document.getElementById("verstuur").addEventListener("click", () => {
    document.getElementById("melding").textContent = "Dit is een voorbeeld. Er is niets verstuurd.";
  });
})();
