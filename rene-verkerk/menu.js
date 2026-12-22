/* Het menu op de telefoon: openen en sluiten met de menuknop. */
(() => {
  const menu = document.querySelector(".menu");
  const knop = document.getElementById("menuknop");
  const zet = open => {
    menu.classList.toggle("open", open);
    knop.setAttribute("aria-expanded", open);
    knop.querySelector("span").textContent = open ? "Sluit" : "Menu";
  };
  knop.addEventListener("click", () => zet(!menu.classList.contains("open")));
  // na het kiezen van een onderdeel klapt het menu weer in
  menu.querySelectorAll("a").forEach(a => a.addEventListener("click", () => zet(false)));
  addEventListener("keydown", e => {
    if (e.key === "Escape" && menu.classList.contains("open")) { zet(false); knop.focus(); }
  });
})();
