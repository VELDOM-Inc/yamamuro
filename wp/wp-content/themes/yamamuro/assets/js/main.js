import "../sass/style.scss";

import { accordion } from "./_accordion";
import { animation } from "./_animation";
import { common } from "./_common";
import { contact } from "./_contact";
import { drawer } from "./_drawer";
// import { lenis } from "./_lenis";
import { scrollTable } from "./_scrollTable";
import { slide } from "./_slide";
// import { tab } from "./_tab";

document.addEventListener("DOMContentLoaded", () => {
  accordion();
  animation();
  common();
  contact();
  drawer();
  // lenis();
  scrollTable();
  slide();
  // tab();
});
