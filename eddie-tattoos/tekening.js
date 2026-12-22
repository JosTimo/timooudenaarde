// Tekent de adelaar lijn voor lijn met de lijnen uit lijnen.js.
// Elke lijn "veegt" een stukje van de inkttekening tevoorschijn. Daarna loopt de verf eronder.
{
  const DUUR = 6500;        // hoe lang het tekenen duurt, in milliseconden
  const VERF_NA = 0.62;     // op welk moment de verf begint (0 = begin, 1 = einde)

  const html = document.documentElement;
  const doek = document.getElementById("doek");
  const inkt = document.getElementById("inkt");
  const verf = document.querySelector(".verf");
  const klaar = () => html.classList.remove("teken");

  const teken = () => {
    const ctx = doek.getContext("2d");
    ctx.strokeStyle = ctx.createPattern(inkt, "no-repeat");
    ctx.lineCap = ctx.lineJoin = "round";
    const lijnen = LIJNEN.l.map(([dikte, ...p]) => {
      let lengte = 0;
      for (let i = 2; i < p.length; i += 2) lengte += Math.hypot(p[i] - p[i - 2], p[i + 1] - p[i - 1]);
      return { dikte, p, lengte };
    });
    const totaal = lijnen.reduce((t, l) => t + l.lengte, 0);
    let nr = 0, punt = 2, gedaan = 0, start = 0;

    const stap = nu => {
      start ||= nu;
      const t = Math.min((nu - start) / DUUR, 1);
      // Rustig beginnen, dan steeds sneller, zoals bij het invullen van een schets
      const doel = totaal * Math.pow(t, 1.7);
      while (nr < lijnen.length && gedaan <= doel) {
        const { p, dikte } = lijnen[nr];
        if (punt < p.length) {
          ctx.lineWidth = dikte;
          ctx.beginPath();
          ctx.moveTo(p[punt - 2], p[punt - 1]);
          ctx.lineTo(p[punt], p[punt + 1]);
          ctx.stroke();
          gedaan += Math.hypot(p[punt] - p[punt - 2], p[punt + 1] - p[punt - 1]);
          punt += 2;
        } else { nr++; punt = 2; }
      }
      if (t > VERF_NA) verf.classList.add("nat");
      if (t < 1) return requestAnimationFrame(stap);
      inkt.style.transition = "opacity .5s";
      inkt.style.opacity = 1;
      setTimeout(klaar, 2500);
    };
    requestAnimationFrame(stap);
  };

  if (html.classList.contains("teken")) {
    if (inkt.complete && inkt.naturalWidth) teken();
    else { inkt.addEventListener("load", teken); inkt.addEventListener("error", klaar); }
  }
}
