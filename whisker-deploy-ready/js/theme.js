/* =========================================================
   WhiskerPlay — Light / Dark Theme Manager
   Persists preference safely via localStorage.
   ========================================================= */

(function (global) {
  "use strict";

  const STORAGE_KEY = "whiskerplay-theme";

  function readSavedTheme() {
    try {
      const saved = window.localStorage.getItem(STORAGE_KEY);
      if (saved === "light" || saved === "dark") return saved;
    } catch (_err) {
      // Storage unavailable (sandboxed or private mode)
    }
    if (
      window.matchMedia &&
      window.matchMedia("(prefers-color-scheme: dark)").matches
    ) {
      return "dark";
    }
    return "light";
  }

  function saveTheme(theme) {
    try {
      window.localStorage.setItem(STORAGE_KEY, theme);
    } catch (_err) {
      // Ignore storage write errors
    }
  }

  function applyTheme(theme) {
    document.documentElement.setAttribute("data-theme", theme);
    const toggleBtn = document.getElementById("theme-toggle-btn");
    const labelEl = document.getElementById("theme-toggle-label");
    if (toggleBtn) {
      toggleBtn.setAttribute(
        "aria-label",
        theme === "dark" ? "Switch to light mode" : "Switch to dark mode"
      );
      toggleBtn.setAttribute("aria-pressed", String(theme === "dark"));
    }
    if (labelEl) {
      labelEl.textContent = theme === "dark" ? "Light Mode" : "Dark Mode";
    }
  }

  function initTheme() {
    const initial = readSavedTheme();
    applyTheme(initial);

    const toggleBtn = document.getElementById("theme-toggle-btn");
    if (toggleBtn) {
      toggleBtn.addEventListener("click", () => {
        const current = document.documentElement.getAttribute("data-theme") || "light";
        const next = current === "dark" ? "light" : "dark";
        applyTheme(next);
        saveTheme(next);
      });
    }
  }

  global.WhiskerTheme = { initTheme, applyTheme };
})(window);
