/* De klusbus rijdt één keer van rechts het beeld in, zodra de foto te zien is. */

/* ---- Dit kun je zelf aanpassen ---- */
const RIJ_TIJD = 4.2;  // seconden dat de bus onderweg is
/* ----------------------------------- */

(() => {
  const vak = document.getElementById("bus");
  const auto = vak.querySelector(".auto");
  const wielen = vak.querySelectorAll(".wiel");
  // wie "minder beweging" aan heeft staan, ziet de bus gewoon geparkeerd
  if (matchMedia("(prefers-reduced-motion: reduce)").matches) return;

  // De weg loopt in de foto iets schuin en dichtbij is de bus groter.
  const START = "translate(95%, 7.8%) scale(1.155)";
  // Afgelegde weg gedeeld door de omtrek van de band, zodat de wielen echt rollen.
  const RONDJES = 2.4;

  const rit = { duration: RIJ_TIJD * 1000, easing: "cubic-bezier(.3,.5,.4,1)", fill: "backwards" };
  const bewegingen = [auto.animate({ transform: [START, "none"] }, rit)];
  wielen.forEach(w => {
    const stand = getComputedStyle(w).getPropertyValue("--plat");
    const vast = `translate(-50%, -50%) scaleX(${stand}) `;
    // de bus rijdt naar links, dus de wielen draaien tegen de klok in
    bewegingen.push(w.animate({ transform: [vast + `rotate(${RONDJES * 360}deg)`, vast + "rotate(0deg)"] }, rit));
  });
  bewegingen.forEach(b => b.pause());

  const kijker = new IntersectionObserver(async ([e]) => {
    if (!e.isIntersecting) return;
    kijker.disconnect();
    await Promise.all([...vak.querySelectorAll("img")].map(i => i.decode().catch(() => {})));
    bewegingen.forEach(b => b.play());
  }, { threshold: 0.6 });
  kijker.observe(vak);
})();
