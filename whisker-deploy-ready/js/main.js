/* =========================================================
   WhiskerPlay — Application Entry Point
   ========================================================= */

(function () {
  "use strict";

  document.addEventListener("DOMContentLoaded", () => {
    // 1. Initialize Light / Dark theme system
    if (window.WhiskerTheme && typeof window.WhiskerTheme.initTheme === "function") {
      window.WhiskerTheme.initTheme();
    }

    // 2. Initialize multi-layer Cat Animation Engine
    const rigEl = document.getElementById("cat-rig");
    const stageEl = document.getElementById("cat-stage-card");
    if (rigEl && window.CatAnimationEngine) {
      const engine = new window.CatAnimationEngine(rigEl, stageEl);

      // 3. Initialize Character Switcher
      if (window.CharacterSwitcher) {
        new window.CharacterSwitcher(engine);
      }

      // Playful tap/click interactions on stage
      const blinkBtn = document.getElementById("stage-blink-btn");
      if (blinkBtn) {
        blinkBtn.addEventListener("click", (event) => {
          event.stopPropagation();
          engine.triggerBlink();
          engine.triggerEarTwitch();
        });
      }

      if (stageEl) {
        stageEl.addEventListener("click", () => {
          engine.triggerBlink();
          engine.triggerEarTwitch();
        });
      }
    }

    // 4. Mobile Navigation Menu Toggle
    const menuBtn = document.getElementById("mobile-menu-btn");
    const navLinks = document.getElementById("nav-links");
    if (menuBtn && navLinks) {
      menuBtn.addEventListener("click", () => {
        const isOpen = navLinks.classList.toggle("is-open");
        menuBtn.setAttribute("aria-expanded", String(isOpen));
      });

      navLinks.querySelectorAll("a").forEach((link) => {
        link.addEventListener("click", () => {
          navLinks.classList.remove("is-open");
          menuBtn.setAttribute("aria-expanded", "false");
        });
      });
    }
    // 5. Interactive Animal Rescue Process Controller
    if (
      window.WhiskerRescueProcess &&
      typeof window.WhiskerRescueProcess.RescueProcessController === "function"
    ) {
      window.rescueProcessController =
        new window.WhiskerRescueProcess.RescueProcessController();
    }
  });
})();
