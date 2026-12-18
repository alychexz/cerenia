/* =========================================================
   WhiskerPlay — Interactive Character Switcher
   Smoothly switches between Siamese & British Shorthair
   without refreshing the page.
   ========================================================= */

(function (global) {
  "use strict";

  class CharacterSwitcher {
    constructor(engine) {
      this.engine = engine;
      this.activeId = "british";
      this.isTransitioning = false;

      this.switchBtns = Array.from(document.querySelectorAll("[data-select-cat]"));
      this.cards = Array.from(document.querySelectorAll(".character-card[data-select-cat]"));
      this.activeNameEl = document.getElementById("active-cat-name");
      this.activeBadgeEl = document.getElementById("stage-cat-badge");
      this.activeDotEl = document.getElementById("active-cat-dot");
      this.activeDescEl = document.getElementById("hero-cat-desc");
      this.rigEl = document.getElementById("cat-rig");

      this.bindEvents();
      this.updateUI(this.activeId);
    }

    bindEvents() {
      this.switchBtns.forEach((btn) => {
        btn.addEventListener("click", () => {
          const catId = btn.getAttribute("data-select-cat");
          this.switchTo(catId);
        });
      });
    }

    switchTo(catId) {
      if (!catId || catId === this.activeId || this.isTransitioning) return;
      if (!global.CAT_CONFIGS || !global.CAT_CONFIGS[catId]) return;

      this.isTransitioning = true;
      this.activeId = catId;
      this.updateUI(catId);

      // Smooth fade/scale out, swap calibrated layers, fade back in
      if (this.rigEl) {
        this.rigEl.classList.add("is-switching");
      }

      window.setTimeout(() => {
        this.engine.loadCharacter(catId);
        if (this.rigEl) {
          this.rigEl.classList.remove("is-switching");
        }
        // Trigger a welcoming blink & ear twitch on arrival
        window.setTimeout(() => {
          this.engine.triggerBlink();
          this.engine.triggerEarTwitch();
          this.isTransitioning = false;
        }, 260);
      }, 280);
    }

    updateUI(catId) {
      const cfg = global.CAT_CONFIGS[catId];
      if (!cfg) return;

      // Update main pill buttons
      document.querySelectorAll(".switch-btn[data-select-cat]").forEach((btn) => {
        const selected = btn.getAttribute("data-select-cat") === catId;
        btn.classList.toggle("is-active", selected);
        btn.setAttribute("aria-pressed", String(selected));
      });

      // Update character selection cards
      this.cards.forEach((card) => {
        const selected = card.getAttribute("data-select-cat") === catId;
        card.classList.toggle("is-selected", selected);
        card.setAttribute("aria-pressed", String(selected));
        const badge = card.querySelector(".card-badge");
        if (badge) {
          badge.textContent = selected ? "Active" : "Select";
        }
      });

      // Update visible labels & dot color
      if (this.activeNameEl) {
        this.activeNameEl.textContent = cfg.name;
      }
      if (this.activeBadgeEl) {
        this.activeBadgeEl.textContent = `${cfg.name} · ${cfg.badge}`;
      }
      if (this.activeDotEl) {
        this.activeDotEl.classList.toggle("amber", cfg.dotClass === "amber");
      }
      if (this.activeDescEl) {
        this.activeDescEl.textContent = cfg.description;
      }
    }
  }

  global.CharacterSwitcher = CharacterSwitcher;
})(window);
