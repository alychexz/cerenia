/* =========================================================
   WhiskerPlay — Reusable Multi-Layer Cat Animation Engine
   Level 1: Independent eye (iris + pupil) tracking
   Level 2: Anatomical head rotation & ear follow/twitch
   Level 3: Subtle stationary body breathing & idle motion
   ========================================================= */

(function (global) {
  "use strict";

  const siameseConfig = {
    id: "siamese",
    name: "Siamese Cat",
    badge: "Blue-Eyed Classic",
    dotClass: "",
    irisClass: "iris-siamese",
    aspectRatio: "590 / 850",
    description:
      "Warm cream coat with dark chocolate points, sleek pointed ears, and bright sapphire-blue eyes that follow every move.",
    assets: {
      full: "assets/images/siamese-cat.webp",
      body: "assets/images/layers/siamese-body.webp",
      head: "assets/images/layers/siamese-head.webp",
      earLeft: "assets/images/layers/siamese-ear-left.webp",
      earRight: "assets/images/layers/siamese-ear-right.webp",
    },
    pivots: {
      headX: "41.864%",
      headY: "41.412%",
      earLeftX: "22.034%",
      earLeftY: "15.882%",
      earRightX: "61.525%",
      earRightY: "15.882%",
    },
    eyes: [
      {
        side: "left",
        cx: 30.0,
        cy: 27.588,
        rx: 5.339,
        ry: 3.294,
        topColor: "#674d3b",
        midColor: "#725745",
        bottomColor: "#7c6a5b",
      },
      {
        side: "right",
        cx: 53.814,
        cy: 27.588,
        rx: 5.339,
        ry: 3.294,
        topColor: "#654c3b",
        midColor: "#6e5443",
        bottomColor: "#7c6f60",
      },
    ],
    limits: {
      eyeMaxX: 0.24,       // fraction of eye socket width
      eyeMaxY: 0.20,       // fraction of eye socket height
      eyeSensitivity: 380, // px distance to reach full look angle
      headMaxRotateDeg: 5.8,
      headMaxShiftX: 7.5,
      headMaxShiftY: 5.5,
      headFollowLerp: 0.085,
      eyeFollowLerp: 0.16,
      blinkMinMs: 2800,
      blinkMaxMs: 6200,
      earMinMs: 4200,
      earMaxMs: 8500,
      breatheSpeed: 0.0022,
      breatheAmp: 0.011,
    },
  };

  const britishShorthairConfig = {
    id: "british",
    name: "British Shorthair",
    badge: "Amber-Eyed Plush",
    dotClass: "amber",
    irisClass: "iris-british",
    aspectRatio: "594 / 840",
    description:
      "Velvety blue-gray and white fur, round plush cheeks, cozy short ears, and glowing amber-orange eyes.",
    assets: {
      full: "assets/images/british-shorthair.webp",
      body: "assets/images/layers/british-body.webp",
      head: "assets/images/layers/british-head.webp",
      earLeft: "assets/images/layers/british-ear-left.webp",
      earRight: "assets/images/layers/british-ear-right.webp",
    },
    pivots: {
      headX: "50.0%",
      headY: "41.786%",
      earLeftX: "30.303%",
      earLeftY: "14.643%",
      earRightX: "69.865%",
      earRightY: "14.643%",
    },
    eyes: [
      {
        side: "left",
        cx: 37.626,
        cy: 25.893,
        rx: 5.64,
        ry: 3.571,
        topColor: "#828388",
        midColor: "#909096",
        bottomColor: "#9d9a9e",
      },
      {
        side: "right",
        cx: 62.458,
        cy: 25.893,
        rx: 5.64,
        ry: 3.571,
        topColor: "#717378",
        midColor: "#898a8f",
        bottomColor: "#b2b3b3",
      },
    ],
    limits: {
      eyeMaxX: 0.22,
      eyeMaxY: 0.19,
      eyeSensitivity: 400,
      headMaxRotateDeg: 4.8,
      headMaxShiftX: 6.2,
      headMaxShiftY: 4.6,
      headFollowLerp: 0.072,
      eyeFollowLerp: 0.145,
      blinkMinMs: 3200,
      blinkMaxMs: 6800,
      earMinMs: 4800,
      earMaxMs: 9200,
      breatheSpeed: 0.0018,
      breatheAmp: 0.013,
    },
  };

  const CAT_CONFIGS = {
    siamese: siameseConfig,
    british: britishShorthairConfig,
  };

  function clamp(val, min, max) {
    return Math.max(min, Math.min(max, val));
  }

  function lerp(current, target, factor) {
    return current + (target - current) * factor;
  }

  class CatAnimationEngine {
    constructor(rigElement, stageElement) {
      this.rig = rigElement;
      this.stage = stageElement;
      this.config = britishShorthairConfig;

      // Pointer & idle state
      this.pointerX = window.innerWidth * 0.6;
      this.pointerY = window.innerHeight * 0.42;
      this.hasMovedPointer = false;
      this.lastPointerMoveTime = 0;

      // Smoothed animation state
      this.headRot = 0;
      this.headX = 0;
      this.headY = 0;
      this.eyeOffsets = [
        { x: 0, y: 0 },
        { x: 0, y: 0 },
      ];

      // Blinking state (0 = open, 1 = closed)
      this.blinkProgress = 0;
      this.blinkPhase = "idle"; // idle | closing | holding | opening
      this.blinkPhaseStart = 0;
      this.nextBlinkAt = performance.now() + 2600;
      this.nextEarTwitchAt = performance.now() + 3800;

      this.rafId = null;
      this.boundOnPointerMove = this.onPointerMove.bind(this);
      this.boundOnTouchMove = this.onTouchMove.bind(this);
      this.boundOnPointerLeave = this.onPointerLeave.bind(this);
      this.boundLoop = this.loop.bind(this);

      this.buildDOM(this.config);
      this.bindEvents();
      this.start();
    }

    buildDOM(cfg) {
      this.config = cfg;
      this.rig.style.aspectRatio = cfg.aspectRatio;
      this.rig.style.setProperty("--head-pivot-x", cfg.pivots.headX);
      this.rig.style.setProperty("--head-pivot-y", cfg.pivots.headY);
      this.rig.style.setProperty("--ear-l-x", cfg.pivots.earLeftX);
      this.rig.style.setProperty("--ear-l-y", cfg.pivots.earLeftY);
      this.rig.style.setProperty("--ear-r-x", cfg.pivots.earRightX);
      this.rig.style.setProperty("--ear-r-y", cfg.pivots.earRightY);

      const eyesHtml = cfg.eyes
        .map((eye, idx) => {
          const widthPct = (eye.rx * 2).toFixed(3);
          const heightPct = (eye.ry * 2).toFixed(3);
          return `
            <div
              class="cat-eye"
              data-eye-index="${idx}"
              style="
                left: ${eye.cx}%;
                top: ${eye.cy}%;
                width: ${widthPct}%;
                height: ${heightPct}%;
                --lid-top: ${eye.topColor};
                --lid-mid: ${eye.midColor};
                --lid-bottom: ${eye.bottomColor};
              "
            >
              <div class="eye-iris ${cfg.irisClass}" data-iris-index="${idx}">
                <div class="eye-pupil">
                  <span class="eye-catchlight-main"></span>
                  <span class="eye-catchlight-sub"></span>
                </div>
              </div>
              <div class="eyelid eyelid-upper" data-lid-upper="${idx}"></div>
              <div class="eyelid eyelid-lower" data-lid-lower="${idx}"></div>
              <div class="eye-rim"></div>
            </div>
          `;
        })
        .join("");

      this.rig.innerHTML = `
        <div class="cat-layer layer-body" data-layer="body">
          <img class="cat-layer-img" src="${cfg.assets.body}" alt="${cfg.name} body" draggable="false" />
        </div>
        <div class="cat-layer layer-head-group" data-layer="head-group">
          <div class="cat-layer layer-ear layer-ear-left" data-layer="ear-left">
            <img class="cat-layer-img" src="${cfg.assets.earLeft}" alt="" aria-hidden="true" draggable="false" />
          </div>
          <div class="cat-layer layer-ear layer-ear-right" data-layer="ear-right">
            <img class="cat-layer-img" src="${cfg.assets.earRight}" alt="" aria-hidden="true" draggable="false" />
          </div>
          <img class="cat-layer-img layer-head-img" src="${cfg.assets.head}" alt="${cfg.name} head" draggable="false" />
          <div class="eyes-overlay">${eyesHtml}</div>
        </div>
      `;

      // Cache element references to avoid DOM lookups inside rAF loop
      this.bodyLayer = this.rig.querySelector('[data-layer="body"]');
      this.headGroup = this.rig.querySelector('[data-layer="head-group"]');
      this.earLeft = this.rig.querySelector('[data-layer="ear-left"]');
      this.earRight = this.rig.querySelector('[data-layer="ear-right"]');
      this.eyeEls = Array.from(this.rig.querySelectorAll(".cat-eye"));
      this.irisEls = Array.from(this.rig.querySelectorAll("[data-iris-index]"));
      this.upperLidEls = Array.from(this.rig.querySelectorAll("[data-lid-upper]"));
      this.lowerLidEls = Array.from(this.rig.querySelectorAll("[data-lid-lower]"));

      // Reset timers cleanly for newly loaded cat
      const now = performance.now();
      this.nextBlinkAt = now + 1800;
      this.nextEarTwitchAt = now + 3200;
    }

    loadCharacter(catId) {
      const nextCfg = CAT_CONFIGS[catId];
      if (!nextCfg) return;
      this.buildDOM(nextCfg);
      if (this.stage) {
        this.stage.setAttribute("data-active-cat", nextCfg.id);
      }
    }

    bindEvents() {
      window.addEventListener("pointermove", this.boundOnPointerMove, { passive: true });
      window.addEventListener("touchmove", this.boundOnTouchMove, { passive: true });
      document.addEventListener("mouseleave", this.boundOnPointerLeave);
    }

    destroy() {
      if (this.rafId !== null) {
        cancelAnimationFrame(this.rafId);
        this.rafId = null;
      }
      window.removeEventListener("pointermove", this.boundOnPointerMove);
      window.removeEventListener("touchmove", this.boundOnTouchMove);
      document.removeEventListener("mouseleave", this.boundOnPointerLeave);
    }

    onPointerMove(event) {
      this.pointerX = event.clientX;
      this.pointerY = event.clientY;
      this.hasMovedPointer = true;
      this.lastPointerMoveTime = performance.now();
    }

    onTouchMove(event) {
      if (event.touches && event.touches.length > 0) {
        this.pointerX = event.touches[0].clientX;
        this.pointerY = event.touches[0].clientY;
        this.hasMovedPointer = true;
        this.lastPointerMoveTime = performance.now();
      }
    }

    onPointerLeave() {
      this.lastPointerMoveTime = performance.now() - 4500;
    }

    triggerBlink(now = performance.now()) {
      if (this.blinkPhase === "idle") {
        this.blinkPhase = "closing";
        this.blinkPhaseStart = now;
      }
    }

    triggerEarTwitch(side) {
      const el =
        side === "left"
          ? this.earLeft
          : side === "right"
          ? this.earRight
          : Math.random() < 0.5
          ? this.earLeft
          : this.earRight;
      if (!el) return;
      el.classList.remove("is-twitching");
      void el.offsetWidth;
      el.classList.add("is-twitching");
    }

    updateBlink(now) {
      const cfg = this.config.limits;
      if (this.blinkPhase === "idle" && now >= this.nextBlinkAt) {
        this.blinkPhase = "closing";
        this.blinkPhaseStart = now;
      }

      if (this.blinkPhase === "closing") {
        const t = (now - this.blinkPhaseStart) / 90;
        this.blinkProgress = clamp(t, 0, 1);
        if (t >= 1) {
          this.blinkPhase = "holding";
          this.blinkPhaseStart = now;
        }
      } else if (this.blinkPhase === "holding") {
        this.blinkProgress = 1;
        if (now - this.blinkPhaseStart >= 45) {
          this.blinkPhase = "opening";
          this.blinkPhaseStart = now;
        }
      } else if (this.blinkPhase === "opening") {
        const t = (now - this.blinkPhaseStart) / 135;
        this.blinkProgress = 1 - clamp(t, 0, 1);
        if (t >= 1) {
          this.blinkProgress = 0;
          this.blinkPhase = "idle";
          const delay =
            cfg.blinkMinMs + Math.random() * (cfg.blinkMaxMs - cfg.blinkMinMs);
          this.nextBlinkAt = now + delay;
        }
      }

      // Smooth cubic easing for eyelids
      const eased = 1 - Math.pow(1 - this.blinkProgress, 2.2);
      const upperY = -102 + eased * 102;
      const lowerY = 102 - eased * 100;

      for (let i = 0; i < this.upperLidEls.length; i++) {
        this.upperLidEls[i].style.transform = `translateY(${upperY.toFixed(1)}%)`;
        this.lowerLidEls[i].style.transform = `translateY(${lowerY.toFixed(1)}%)`;
      }
    }

    start() {
      if (this.rafId !== null) cancelAnimationFrame(this.rafId);
      this.rafId = requestAnimationFrame(this.boundLoop);
    }

    loop(now) {
      const cfg = this.config.limits;
      const rigRect = this.rig.getBoundingClientRect();

      // Determine target look point (active pointer or gentle idle gaze)
      let targetClientX = this.pointerX;
      let targetClientY = this.pointerY;
      const idleElapsed = now - this.lastPointerMoveTime;

      if (!this.hasMovedPointer || idleElapsed > 4200) {
        const faceCenterX = rigRect.left + rigRect.width * 0.5;
        const faceCenterY = rigRect.top + rigRect.height * 0.28;
        targetClientX = faceCenterX + Math.sin(now * 0.00085) * 165;
        targetClientY = faceCenterY + Math.cos(now * 0.0006) * 65 - 10;
      }

      // ---- Level 3: Subtle stationary body breathing ----
      if (this.bodyLayer) {
        const breath = Math.sin(now * cfg.breatheSpeed);
        const scaleY = 1 + breath * cfg.breatheAmp;
        const scaleX = 1 - breath * (cfg.breatheAmp * 0.45);
        this.bodyLayer.style.transform = `scale(${scaleX.toFixed(4)}, ${scaleY.toFixed(4)})`;
      }

      // ---- Level 2: Coordinated head rotation & subtle translation ----
      const headCenterX = rigRect.left + rigRect.width * 0.5;
      const headCenterY = rigRect.top + rigRect.height * 0.29;
      const dxHead = targetClientX - headCenterX;
      const dyHead = targetClientY - headCenterY;
      const normX = clamp(dxHead / 420, -1, 1);
      const normY = clamp(dyHead / 340, -1, 1);

      const targetRot = normX * cfg.headMaxRotateDeg;
      const targetHX = normX * cfg.headMaxShiftX;
      const targetHY = normY * cfg.headMaxShiftY + Math.sin(now * cfg.breatheSpeed) * 2.2;

      this.headRot = lerp(this.headRot, targetRot, cfg.headFollowLerp);
      this.headX = lerp(this.headX, targetHX, cfg.headFollowLerp);
      this.headY = lerp(this.headY, targetHY, cfg.headFollowLerp);

      if (this.headGroup) {
        this.headGroup.style.transform =
          `translate3d(${this.headX.toFixed(2)}px, ${this.headY.toFixed(2)}px, 0) ` +
          `rotate(${this.headRot.toFixed(2)}deg)`;
      }

      // Occasional natural ear twitch
      if (now >= this.nextEarTwitchAt) {
        this.triggerEarTwitch();
        const earDelay = cfg.earMinMs + Math.random() * (cfg.earMaxMs - cfg.earMinMs);
        this.nextEarTwitchAt = now + earDelay;
      }

      // ---- Level 1: Independent eye tracking inside each socket ----
      for (let i = 0; i < this.eyeEls.length; i++) {
        const eyeEl = this.eyeEls[i];
        const irisEl = this.irisEls[i];
        if (!eyeEl || !irisEl) continue;

        const rect = eyeEl.getBoundingClientRect();
        const ecx = rect.left + rect.width * 0.5;
        const ecy = rect.top + rect.height * 0.5;

        const vx = targetClientX - ecx;
        const vy = targetClientY - ecy;
        const dist = Math.hypot(vx, vy) || 1;
        const strength = clamp(dist / cfg.eyeSensitivity, 0, 1);

        const maxPxX = rect.width * cfg.eyeMaxX;
        const maxPxY = rect.height * cfg.eyeMaxY;

        const rawTargetX = (vx / dist) * maxPxX * strength;
        const rawTargetY = (vy / dist) * maxPxY * strength;

        // Clamp strictly within elliptical socket boundary
        const eRatio =
          Math.pow(rawTargetX / (maxPxX || 1), 2) +
          Math.pow(rawTargetY / (maxPxY || 1), 2);
        const finalX = eRatio > 1 ? rawTargetX / Math.sqrt(eRatio) : rawTargetX;
        const finalY = eRatio > 1 ? rawTargetY / Math.sqrt(eRatio) : rawTargetY;

        this.eyeOffsets[i].x = lerp(this.eyeOffsets[i].x, finalX, cfg.eyeFollowLerp);
        this.eyeOffsets[i].y = lerp(this.eyeOffsets[i].y, finalY, cfg.eyeFollowLerp);

        irisEl.style.transform =
          `translate(calc(-50% + ${this.eyeOffsets[i].x.toFixed(2)}px), ` +
          `calc(-50% + ${this.eyeOffsets[i].y.toFixed(2)}px))`;
      }

      // ---- Blinking eyelids ----
      this.updateBlink(now);

      this.rafId = requestAnimationFrame(this.boundLoop);
    }
  }

  global.CAT_CONFIGS = CAT_CONFIGS;
  global.CatAnimationEngine = CatAnimationEngine;
})(window);
