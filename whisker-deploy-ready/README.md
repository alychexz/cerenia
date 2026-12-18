# WhiskerPlay — Animated Cat Interactive Homepage

An interactive Claymorphism homepage featuring two switchable, multi-layer animated cat characters (**Siamese Cat** and **British Shorthair**) whose eyes, pupils, heads, ears, and eyelids respond naturally to the pointer.

## Folder Structure

```text
animated_homepage/
├── index.html
├── css/
│   ├── style.css          # Claymorphism UI system, light/dark themes, layout
│   ├── animations.css     # Ear twitch, pulse, reveal, and reduced-motion keyframes
│   └── responsive.css     # Desktop, tablet, and mobile breakpoints
├── js/
│   ├── main.js            # App entry point & event wiring
│   ├── cat-animation.js   # Reusable 3-level layer animation engine & character configs
│   ├── character-switcher.js # Seamless character switching without reload
│   └── theme.js           # Light/Dark mode toggle with localStorage persistence
├── assets/
│   ├── images/
│   │   ├── siamese-cat.webp
│   │   ├── british-shorthair.webp
│   │   └── layers/
│   │       ├── siamese-body.webp
│   │       ├── siamese-head.webp
│   │       ├── siamese-ear-left.webp
│   │       ├── siamese-ear-right.webp
│   │       ├── british-body.webp
│   │       ├── british-head.webp
│   │       ├── british-ear-left.webp
│   │       └── british-ear-right.webp
│   └── icons/
│       └── paw-icon.svg
└── README.md
```

## Features

- **3-Level Multi-Layer Animation**
  - **Level 1 (Eyes):** Independent left/right iris and pupil tracking clamped inside each socket with glossy catchlights.
  - **Level 2 (Head & Ears):** Smooth anatomical head rotation/translation anchored at the neck, paired with independent left/right ear layers that twitch occasionally.
  - **Level 3 (Body & Idle):** Stationary torso with subtle breathing, color-matched upper/lower eyelid blinking, touch tracking on mobile, and gentle idle gaze when the pointer stops.
- **Character Switching:** Toggle instantly between `Siamese Cat` and `British Shorthair` via the hero pill switcher or character cards.
- **Claymorphism Themes:** Complete Light Mode and Dark Mode palettes saved to `localStorage`.
- **Zero External Dependencies:** Pure HTML5, CSS3, and vanilla JavaScript.

## Running Locally

Open `index.html` directly in any modern browser, or serve the folder with any static HTTP server:

```bash
python3 -m http.server 8000
```
