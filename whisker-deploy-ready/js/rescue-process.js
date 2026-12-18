/* =========================================================
   WhiskerPlay — Interactive Animal Rescue Process Controller
   Synchronizes Left Description, Center Layered Animation,
   and Right Numbered Step Navigation via activeRescueStep.
   ========================================================= */

(function (global) {
  "use strict";

  const RESCUE_STEPS = [
    {
      step: 1,
      numberLabel: "01",
      title: "PHOTOGRAPH THE INJURED ANIMAL",
      navLabel: "Photograph the Injured Animal",
      stageBadge: "Step 01 · Capturing Photo",
      description:
        "Locate the injured animal and photograph it from a safe distance. Capture a clear image that can help document its condition and location.",
      safetyTitle: "Safety Reminder:",
      safetyNote:
        "Keep a calm distance and avoid touching or crowding the injured animal—sudden movement can cause further distress or injury."
    },
    {
      step: 2,
      numberLabel: "02",
      title: "FIND A NEARBY AVAILABLE VETERINARY CLINIC",
      navLabel: "Find a Nearby Available Veterinary Clinic",
      stageBadge: "Step 02 · Clinic Search (Demo)",
      description:
        "WhiskerPlay processes the submitted report and helps identify nearby veterinary clinics or rescue partners that are currently available to assist.",
      safetyTitle: "Demonstration Note:",
      safetyNote:
        "No live clinic backend is connected yet; the recommendation shown uses clearly labeled demonstration data."
    },
    {
      step: 3,
      numberLabel: "03",
      title: "SUBMIT THE PHOTOGRAPH TO WHISKERPLAY",
      navLabel: "Submit the Photograph to WhiskerPlay",
      stageBadge: "Step 03 · Submitting Report",
      description:
        "Submit the captured photograph through the WhiskerPlay website. Include the animal's location and any useful details so the system can help identify available rescue assistance.",
      safetyTitle: "Safety Reminder:",
      safetyNote:
        "Share visible landmarks and injury notes accurately without stepping into traffic or unsafe terrain."
    },
    {
      step: 4,
      numberLabel: "04",
      title: "VETERINARY RESCUER TRAVELS TO THE LOCATION",
      navLabel: "Veterinary Rescuer Travels to the Location",
      stageBadge: "Step 04 · Rescuer Dispatched",
      description:
        "After a rescue request is accepted, the veterinary rescuer travels to the reported location to assess the injured animal and provide appropriate assistance.",
      safetyTitle: "Safety Reminder:",
      safetyNote:
        "Remain visible from a safe distance so you can guide the arriving veterinary rescuer without startling the animal."
    }
  ];

  // Clearly labeled demonstration clinic data used when no live backend is connected
  const DEMO_CLINIC_DATA = {
    name: "Paws & Care Vet Clinic",
    distance: "1.2 km away",
    availability: "Available Now · Demo Data",
    badge: "DEMO DATA",
    isDemo: true
  };

  let activeRescueStep = 1;

  class RescueProcessController {
    constructor(options = {}) {
      this.sectionEl = document.getElementById("rescue-process");
      if (!this.sectionEl) return;

      this.stageEl = document.getElementById("rescue-stage");
      this.stageBadgeTextEl = document.getElementById("rescue-stage-badge-text");
      this.infoBodyEl = document.getElementById("rescue-info-body");
      this.stepPillEl = document.getElementById("rescue-step-pill");
      this.stepTitleEl = document.getElementById("rescue-step-title");
      this.stepDescEl = document.getElementById("rescue-step-desc");
      this.safetyTextEl = document.getElementById("rescue-safety-text");
      this.navProgressEl = document.getElementById("rescue-nav-progress");
      this.prevBtn = document.getElementById("rescue-prev-btn");
      this.nextBtn = document.getElementById("rescue-next-btn");
      this.replayBtn = document.getElementById("rescue-replay-btn");
      this.controlsStatusEl = document.getElementById("rescue-controls-status");
      this.heroRescueBtn = document.getElementById("hero-rescue-btn");
      this.stepButtons = Array.from(
        this.sectionEl.querySelectorAll(".rescue-step-btn[data-step]")
      );

      this.clinicData = options.clinicData || DEMO_CLINIC_DATA;
      this._infoSwapTimer = null;

      this.renderClinicCard();
      this.bindEvents();
      this.setRescueStep(activeRescueStep, { animateText: false });
    }

    getActiveStep() {
      return activeRescueStep;
    }

    setClinicData(clinicData) {
      if (!clinicData) return;
      this.clinicData = clinicData;
      this.renderClinicCard();
    }

    renderClinicCard() {
      const badgeEl = document.getElementById("rescue-clinic-demo-badge");
      const nameEl = document.getElementById("rescue-clinic-name");
      const metaEl = document.getElementById("rescue-clinic-meta");

      if (badgeEl) {
        badgeEl.textContent = this.clinicData.isDemo
          ? this.clinicData.badge || "DEMO DATA"
          : "LIVE CLINIC";
      }
      if (nameEl) {
        nameEl.textContent = this.clinicData.name;
      }
      if (metaEl) {
        metaEl.textContent = `${this.clinicData.distance} • ${this.clinicData.availability}`;
      }
    }

    bindEvents() {
      // Hero RESCUE button: smooth scroll to #rescue-process instead of page redirect
      if (this.heroRescueBtn) {
        this.heroRescueBtn.addEventListener("click", (event) => {
          event.preventDefault();
          this.scrollToRescueSection();
        });
      }

      // Right-side numbered step buttons
      this.stepButtons.forEach((btn, index) => {
        btn.addEventListener("click", () => {
          const stepNum = Number(btn.dataset.step);
          this.setRescueStep(stepNum);
        });

        btn.addEventListener("keydown", (event) => {
          if (event.key === "ArrowDown" || event.key === "ArrowRight") {
            event.preventDefault();
            const nextIdx = (index + 1) % this.stepButtons.length;
            this.stepButtons[nextIdx].focus();
            this.setRescueStep(Number(this.stepButtons[nextIdx].dataset.step));
          } else if (event.key === "ArrowUp" || event.key === "ArrowLeft") {
            event.preventDefault();
            const prevIdx = (index - 1 + this.stepButtons.length) % this.stepButtons.length;
            this.stepButtons[prevIdx].focus();
            this.setRescueStep(Number(this.stepButtons[prevIdx].dataset.step));
          }
        });
      });

      // Previous / Next buttons beneath the center stage
      if (this.prevBtn) {
        this.prevBtn.addEventListener("click", () => {
          if (activeRescueStep > 1) {
            this.setRescueStep(activeRescueStep - 1);
          }
        });
      }

      if (this.nextBtn) {
        this.nextBtn.addEventListener("click", () => {
          if (activeRescueStep < RESCUE_STEPS.length) {
            this.setRescueStep(activeRescueStep + 1);
          }
        });
      }

      // Replay current step animation cleanly without reloading
      if (this.replayBtn) {
        this.replayBtn.addEventListener("click", () => {
          this.restartStageAnimation();
        });
      }
    }

    scrollToRescueSection() {
      if (!this.sectionEl) return;

      const navbarWrap = document.querySelector(".navbar-wrap");
      const navOffset = navbarWrap ? navbarWrap.getBoundingClientRect().height + 24 : 96;
      const targetTop =
        window.scrollY + this.sectionEl.getBoundingClientRect().top - navOffset;

      window.scrollTo({
        top: Math.max(0, targetTop),
        behavior: "smooth"
      });

      // Ensure step 1 choreography plays freshly when visitor jumps from RESCUE button
      this.setRescueStep(1);
    }

    setRescueStep(stepNumber, options = { animateText: true }) {
      const clamped = Math.max(1, Math.min(RESCUE_STEPS.length, Number(stepNumber) || 1));
      const stepChanged = clamped !== activeRescueStep;
      activeRescueStep = clamped;

      const stepData = RESCUE_STEPS[clamped - 1];

      // 1. Synchronize Center Animation Stage
      if (this.stageEl) {
        this.stageEl.dataset.step = String(clamped);
        this.restartStageAnimation();
      }
      if (this.stageBadgeTextEl) {
        this.stageBadgeTextEl.textContent = stepData.stageBadge;
      }

      // 2. Synchronize Left Description Column
      this.updateLeftDescription(stepData, options.animateText && stepChanged);

      // 3. Synchronize Right Step Navigation & Connecting Progress Line
      this.stepButtons.forEach((btn) => {
        const btnStep = Number(btn.dataset.step);
        const isActive = btnStep === clamped;
        const isCompleted = btnStep < clamped;

        btn.classList.toggle("is-active", isActive);
        btn.classList.toggle("is-completed", isCompleted);

        if (isActive) {
          btn.setAttribute("aria-current", "step");
        } else {
          btn.removeAttribute("aria-current");
        }
      });

      if (this.navProgressEl) {
        const pct = ((clamped - 1) / (RESCUE_STEPS.length - 1)) * 100;
        this.navProgressEl.style.height = `${pct}%`;
      }

      // 4. Synchronize Previous / Next / Counter Controls
      if (this.prevBtn) {
        this.prevBtn.disabled = clamped <= 1;
      }
      if (this.nextBtn) {
        this.nextBtn.disabled = clamped >= RESCUE_STEPS.length;
      }
      if (this.controlsStatusEl) {
        this.controlsStatusEl.textContent = `Step ${clamped} of ${RESCUE_STEPS.length}`;
      }
    }

    updateLeftDescription(stepData, shouldAnimate) {
      const applyContent = () => {
        if (this.stepPillEl) {
          this.stepPillEl.textContent = `STEP ${stepData.numberLabel} OF 0${RESCUE_STEPS.length}`;
        }
        if (this.stepTitleEl) {
          this.stepTitleEl.innerHTML = `<span class="rescue-step-num">${stepData.numberLabel}</span> — ${stepData.title}`;
        }
        if (this.stepDescEl) {
          this.stepDescEl.textContent = stepData.description;
        }
        if (this.safetyTextEl) {
          this.safetyTextEl.innerHTML = `<strong>${stepData.safetyTitle}</strong> ${stepData.safetyNote}`;
        }
      };

      if (!shouldAnimate || !this.infoBodyEl) {
        applyContent();
        return;
      }

      clearTimeout(this._infoSwapTimer);
      this.infoBodyEl.classList.add("is-updating");
      this._infoSwapTimer = setTimeout(() => {
        applyContent();
        this.infoBodyEl.classList.remove("is-updating");
      }, 140);
    }

    restartStageAnimation() {
      if (!this.stageEl) return;
      this.stageEl.classList.remove("is-animating");
      // Trigger minimal layout read so CSS keyframes restart cleanly without page reload
      void this.stageEl.offsetWidth;
      this.stageEl.classList.add("is-animating");
    }
  }

  global.WhiskerRescueProcess = {
    RescueProcessController,
    RESCUE_STEPS,
    DEMO_CLINIC_DATA
  };
})(window);
