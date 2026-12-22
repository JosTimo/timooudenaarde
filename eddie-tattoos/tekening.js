// De adelaar staat er al bijna. De arm maakt rustig de rechtervleugel af, met de lijnen uit lijnen.js.
// De paarse lijntjes zijn de stencil: die gaan bij een echte tattoo ook eerst op de huid.
// Elke lijn "veegt" een stukje van de inkttekening tevoorschijn. Daarna loopt de verf eronder.
{
  const DUUR = 3800;        // hoe lang de arm bezig is, in milliseconden (lager is sneller)
  const PUNT = [0.4597, 0.3368];  // waar de naald zit in arm.webp, van links en van boven

  const BEGIN = 9;          // vanaf dit punt van de route werkt de arm (9 = onderkant rechtervleugel)

  // De route over de adelaar: linkervleugel, staart, kop, rechtervleugel
  const ROUTE = [[175, 20], [105, 340], [180, 640], [265, 900], [180, 1160], [330, 1220], [430, 1000], [530, 1000], [480, 780], [440, 560], [480, 300], [470, 80]];

  const html = document.documentElement;
  const doek = document.getElementById("doek");
  const inkt = document.getElementById("inkt");
  const arm = document.getElementById("arm");
  const verf = document.querySelector(".verf");
  const klaar = () => html.classList.remove("teken");

  // Hoe ver langs de route ligt dit punt?
  const langs = (x, y) => {
    let beste = Infinity, plek = 0, af = 0;
    for (let i = 1; i < ROUTE.length; i++) {
      const [ax, ay] = ROUTE[i - 1], dx = ROUTE[i][0] - ax, dy = ROUTE[i][1] - ay, l = Math.hypot(dx, dy);
      const t = Math.max(0, Math.min(1, ((x - ax) * dx + (y - ay) * dy) / (l * l)));
      const d = Math.hypot(x - ax - t * dx, y - ay - t * dy);
      if (d < beste) { beste = d; plek = af + t * l; }
      af += l;
    }
    return plek;
  };

  // Lange lijnen in stukjes knippen en op volgorde van de route zetten
  const maakStukjes = () => {
    const uit = [];
    for (const [dikte, ...p] of LIJNEN.l) {
      let stuk = [p[0], p[1]], lengte = 0, heel = 0;
      for (let i = 2; i < p.length; i += 2) heel += Math.hypot(p[i] - p[i - 2], p[i + 1] - p[i - 1]);
      const bewaar = () => {
        const m = 2 * Math.floor(stuk.length / 4);
        uit.push({ dikte, p: stuk, lengte, lijn: heel, plek: langs(stuk[m], stuk[m + 1]) });
      };
      for (let i = 2; i < p.length; i += 2) {
        stuk.push(p[i], p[i + 1]);
        lengte += Math.hypot(p[i] - p[i - 2], p[i + 1] - p[i - 1]);
        if (lengte > 60 && i < p.length - 2) { bewaar(); stuk = [p[i], p[i + 1]]; lengte = 0; }
      }
      bewaar();
    }
    return uit.sort((a, b) => a.plek - b.plek);
  };

  const teken = () => {
    const ctx = doek.getContext("2d");
    ctx.lineCap = ctx.lineJoin = "round";
    const stukjes = maakStukjes();
    const lijn = p => {
      ctx.beginPath();
      ctx.moveTo(p[0], p[1]);
      for (let i = 2; i < p.length; i += 2) ctx.lineTo(p[i], p[i + 1]);
      ctx.stroke();
    };

    // Alles voor het beginpunt staat er meteen al
    const grens = langs(...ROUTE[BEGIN]);
    const over = stukjes.filter(s => s.plek > grens);
    ctx.strokeStyle = "rgba(92,72,176,.75)";
    ctx.lineWidth = 2;
    for (const s of over) if (s.lijn > 45) lijn(s.p);
    ctx.strokeStyle = ctx.createPattern(inkt, "no-repeat");
    for (const s of stukjes) if (s.plek <= grens) { ctx.lineWidth = s.dikte; lijn(s.p); }

    const totaal = over.reduce((t, s) => t + s.lengte, 0);
    let nr = 0, gedaan = 0, start = 0, vorige = 0;
    let [doelX, doelY] = ROUTE[BEGIN], x = 950, y = 700;   // de arm komt van rechts

    const zetArm = (nu, trilling) => {
      const s = doek.clientWidth / LIJNEN.b;
      const px = (x + trilling * Math.sin(nu / 31) * 2.5) * s - PUNT[0] * arm.clientWidth;
      const py = (y + trilling * Math.sin(nu / 23) * 3.5) * s - PUNT[1] * arm.clientHeight;
      arm.style.transform = `translate(${px}px,${py}px) rotate(${(x - 300) / 60}deg)`;
    };

    const stap = nu => {
      start ||= vorige = nu;
      const dt = Math.min(nu - vorige, 50);
      vorige = nu;
      const t = (nu - start - 900) / DUUR;      // eerst komt de arm in beeld
      if (t > 0 && nr < over.length) {
        const doel = totaal * Math.min(t, 1);
        let sx = 0, sy = 0, n = 0;
        while (nr < over.length && gedaan <= doel) {
          const { p, dikte, lengte } = over[nr++];
          ctx.lineWidth = dikte;
          lijn(p);
          gedaan += lengte;
          sx += p[0]; sy += p[1]; n++;
        }
        if (n) { doelX = sx / n; doelY = sy / n; }
      }
      const af = nr >= over.length;
      if (af) { doelX = 1500; doelY = 600; verf.classList.add("nat"); inkt.classList.add("af"); }
      const volg = 1 - Math.exp(-dt / (af ? 380 : 220));
      x += (doelX - x) * volg;
      y += (doelY - y) * volg;
      arm.style.opacity = af ? Math.max(0, Math.min(1, (1250 - x) / 350)) : Math.min(1, (nu - start) / 200);
      zetArm(nu, t > 0 && !af ? 1 : 0);
      if (af && x > 1300) return setTimeout(klaar, 2500);
      requestAnimationFrame(stap);
    };
    requestAnimationFrame(stap);
  };

  if (html.classList.contains("teken")) {
    Promise.all([inkt.decode(), arm.decode()]).then(teken, klaar);
  }
}
