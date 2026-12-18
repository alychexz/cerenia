<?php
session_start();

$error = '';
$success = '';
$email = '';
$remember = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';
    $remember = isset($_POST['remember']);

    if ($email === '' || $password === '' || $confirm_password === '') {
        $error = 'Please fill in email, password, and confirm password.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (
        strlen($password) < 8 ||
        !preg_match('/[a-z]/', $password) ||
        !preg_match('/[A-Z]/', $password) ||
        !preg_match('/[0-9]/', $password) ||
        !preg_match('/[@#!_?]/', $password)
    ) {
        $error = 'Password must meet all requirements in the checklist.';
    } elseif ($password !== $confirm_password) {
        $error = 'Passwords do not match.';
    } else {
        // TODO: Hash password with password_hash() and insert user into your database here.
        $success = 'Account details validated. Connect your database registration logic in signup.php.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Sign Up — Cerenia</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,600;9..144,700;9..144,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    /* Custom Biscuit Cursor */
    html, body, *, *::before, *::after {
      cursor: url("data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSIzNiIgaGVpZ2h0PSIzNiIgdmlld0JveD0iMCAwIDY0IDY0Ij4KICA8ZGVmcz4KICAgIDxsaW5lYXJHcmFkaWVudCBpZD0iYkdyYWQiIHgxPSIwIiB5MT0iMCIgeDI9IjAiIHkyPSIxIj4KICAgICAgPHN0b3Agb2Zmc2V0PSIwJSIgc3RvcC1jb2xvcj0iI2VhYjMwOCIvPgogICAgICA8c3RvcCBvZmZzZXQ9IjU1JSIgc3RvcC1jb2xvcj0iI2NhOGEwNCIvPgogICAgICA8c3RvcCBvZmZzZXQ9IjEwMCUiIHN0b3AtY29sb3I9IiM5MjYwMGEiLz4KICAgIDwvbGluZWFyR3JhZGllbnQ+CiAgICA8ZmlsdGVyIGlkPSJkcm9wIiB4PSItMTUlIiB5PSItMTUlIiB3aWR0aD0iMTMwJSIgaGVpZ2h0PSIxMzAlIj4KICAgICAgPGZlRHJvcFNoYWRvdyBkeD0iMSIgZHk9IjIiIHN0ZERldmlhdGlvbj0iMS41IiBmbG9vZC1jb2xvcj0iIzQyMjAwNiIgZmxvb2Qtb3BhY2l0eT0iMC4zOCIvPgogICAgPC9maWx0ZXI+CiAgPC9kZWZzPgogIDxnIHRyYW5zZm9ybT0icm90YXRlKC0zOCAzMiAzMikiIGZpbHRlcj0idXJsKCNkcm9wKSI+CiAgICA8cGF0aCBkPSJNMTYgMjAKICAgICAgQzEwIDIwIDYgMjQgNiAyOQogICAgICBDNiAzMS4zIDcuMSAzMy40IDguOCAzNC44CiAgICAgIEM3LjEgMzYuMiA2IDM4LjMgNiA0MC42CiAgICAgIEM2IDQ1LjYgMTAgNDkuNiAxNiA0OS42CiAgICAgIEMyMC40IDQ5LjYgMjQgNDYuOCAyNS4xIDQyLjgKICAgICAgTDM4LjkgNDIuOAogICAgICBDNDAgNDYuOCA0My42IDQ5LjYgNDggNDkuNgogICAgICBDNTQgNDkuNiA1OCA0NS42IDU4IDQwLjYKICAgICAgQzU4IDM4LjMgNTYuOSAzNi4yIDU1LjIgMzQuOAogICAgICBDNTYuOSAzMy40IDU4IDMxLjMgNTggMjkKICAgICAgQzU4IDI0IDU0IDIwIDQ4IDIwCiAgICAgIEM0My42IDIwIDQwIDIyLjggMzguOSAyNi44CiAgICAgIEwyNS4xIDI2LjgKICAgICAgQzI0IDIyLjggMjAuNCAyMCAxNiAyMCBaIgogICAgICBmaWxsPSJ1cmwoI2JHcmFkKSIgc3Ryb2tlPSIjNzE0YjA2IiBzdHJva2Utd2lkdGg9IjIuNCIgc3Ryb2tlLWxpbmVqb2luPSJyb3VuZCIvPgogICAgPCEtLSBCYWtlZCBiaXNjdWl0IGhpZ2hsaWdodCAmIGRvdHMgLS0+CiAgICA8bGluZSB4MT0iMjUiIHkxPSIzMC41IiB4Mj0iMzkiIHkyPSIzMC41IiBzdHJva2U9IiNmZGUwNDciIHN0cm9rZS13aWR0aD0iMiIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBvcGFjaXR5PSIwLjU1Ii8+CiAgICA8Y2lyY2xlIGN4PSIxNSIgY3k9IjI5IiByPSIxLjQiIGZpbGw9IiM3MTRiMDYiIG9wYWNpdHk9IjAuNDUiLz4KICAgIDxjaXJjbGUgY3g9IjE2LjUiIGN5PSI0MCIgcj0iMS4zIiBmaWxsPSIjNzE0YjA2IiBvcGFjaXR5PSIwLjQ1Ii8+CiAgICA8Y2lyY2xlIGN4PSIzMCIgY3k9IjM2LjUiIHI9IjEuNCIgZmlsbD0iIzcxNGIwNiIgb3BhY2l0eT0iMC40NSIvPgogICAgPGNpcmNsZSBjeD0iMzYiIGN5PSIzNC4yIiByPSIxLjIiIGZpbGw9IiM3MTRiMDYiIG9wYWNpdHk9IjAuNDUiLz4KICAgIDxjaXJjbGUgY3g9IjQ4IiBjeT0iMjkuNSIgcj0iMS40IiBmaWxsPSIjNzE0YjA2IiBvcGFjaXR5PSIwLjQ1Ii8+CiAgICA8Y2lyY2xlIGN4PSI0NyIgY3k9IjQwLjUiIHI9IjEuMyIgZmlsbD0iIzcxNGIwNiIgb3BhY2l0eT0iMC40NSIvPgogIDwvZz4KPC9zdmc+Cg==") 4 4, auto !important;
    }

    *, *::before, *::after {
      box-sizing: border-box;
    }

    :root {
      --blue-deep: #0d3a9e;
      --blue-mid: #2563eb;
      --blue-bright: #0284c7;
      --blue-sky: #38bdf8;
      --ink: #0f2147;
      --muted: #4b6187;
      --clay-card: #edf4ff;
      --clay-input: #e5effd;
    }

    html, body {
      margin: 0;
      padding: 0;
      height: 100vh;
      height: 100dvh;
      overflow: hidden;
      font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
      color: var(--ink);
      background:
        radial-gradient(circle at 18% 22%, rgba(96, 165, 250, 0.55) 0%, rgba(96, 165, 250, 0) 48%),
        radial-gradient(circle at 82% 80%, rgba(56, 189, 248, 0.45) 0%, rgba(56, 189, 248, 0) 52%),
        linear-gradient(145deg, var(--blue-deep) 0%, var(--blue-mid) 55%, var(--blue-bright) 100%);
    }

    /* Decorative background blobs + floating paws (same as login.php) */
    .bg-decor {
      position: fixed;
      inset: 0;
      pointer-events: none;
      overflow: hidden;
      z-index: 0;
    }

    .bg-orb {
      position: absolute;
      border-radius: 50%;
      opacity: 0.24;
      animation: orbDrift 11s ease-in-out infinite alternate;
    }

    .bg-orb-1 {
      width: 300px;
      height: 300px;
      top: -80px;
      right: -50px;
      background: radial-gradient(circle at 30% 30%, #e0f2fe, #60a5fa);
    }

    .bg-orb-2 {
      width: 240px;
      height: 240px;
      bottom: -60px;
      left: -50px;
      background: radial-gradient(circle at 30% 30%, #dbeafe, #38bdf8);
      animation-delay: -4s;
    }

    .bg-orb-3 {
      width: 150px;
      height: 150px;
      bottom: 12%;
      right: 42%;
      background: radial-gradient(circle at 30% 30%, #bae6fd, #3b82f6);
      opacity: 0.16;
      animation-delay: -7s;
    }

    .bg-paw {
      position: absolute;
      color: rgba(255, 255, 255, 0.08);
      animation: pawFloat 7s ease-in-out infinite;
    }

    .bg-paw-1 { top: 13%; left: 7%; width: 52px; transform: rotate(-18deg); }
    .bg-paw-2 { bottom: 14%; left: 39%; width: 58px; transform: rotate(22deg); animation-delay: -2.5s; }
    .bg-paw-3 { top: 16%; right: 6%; width: 42px; transform: rotate(12deg); animation-delay: -4.2s; }

    @keyframes orbDrift {
      0% { transform: translate(0, 0) scale(1); }
      100% { transform: translate(18px, -20px) scale(1.08); }
    }

    @keyframes pawFloat {
      0%, 100% { transform: translateY(0) rotate(-14deg); }
      50% { transform: translateY(-12px) rotate(-6deg); }
    }

    .back-home-link {
      position: fixed;
      top: clamp(14px, 2.2vh, 22px);
      left: clamp(16px, 2.5vw, 28px);
      z-index: 10;
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 8px 16px;
      border-radius: 999px;
      color: #ffffff;
      text-decoration: none;
      font-size: 0.85rem;
      font-weight: 600;
      background: rgba(255, 255, 255, 0.16);
      box-shadow:
        0 8px 18px rgba(10, 34, 96, 0.24),
        inset 0 2px 4px rgba(255, 255, 255, 0.34),
        inset 0 -3px 6px rgba(10, 34, 96, 0.18);
      backdrop-filter: blur(10px);
      -webkit-backdrop-filter: blur(10px);
      transition: transform 0.2s ease, background-color 0.2s ease;
    }

    .back-home-link:hover {
      background: rgba(255, 255, 255, 0.24);
      transform: translateX(-2px);
    }

    .signup-layout {
      position: relative;
      z-index: 2;
      height: 100vh;
      height: 100dvh;
      width: 100%;
      max-width: 1320px;
      margin: 0 auto;
      padding: clamp(16px, 2.5vh, 32px) clamp(20px, 4vw, 52px);
      display: grid;
      grid-template-columns: minmax(0, 1.12fr) minmax(360px, 440px);
      align-items: center;
      gap: clamp(20px, 3.5vw, 48px);
    }

    /* =========================================================
       LEFT SIDE — Interactive Animated Cat + Draggable Care Tools
       ========================================================= */
    .visual-panel {
      position: relative;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      height: 100%;
      min-height: 0;
      padding-top: 28px;
      padding-bottom: 12px;
      gap: clamp(8px, 1.8vh, 18px);
    }

    .cat-stage-wrap {
      position: relative;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      width: 100%;
      max-width: 440px;
    }

    .cat-hint {
      margin: 0 0 6px;
      font-size: 0.84rem;
      font-weight: 600;
      color: rgba(255, 255, 255, 0.9);
      text-align: center;
      letter-spacing: 0.01em;
      text-shadow: 0 4px 12px rgba(11, 44, 122, 0.35);
    }

    .cat-speech {
      position: relative;
      min-height: 36px;
      margin-bottom: 4px;
      padding: 7px 16px;
      border-radius: 999px;
      background: linear-gradient(155deg, #ffffff 0%, #e4eeff 100%);
      color: var(--ink);
      font-family: 'Fraunces', Georgia, serif;
      font-size: 1rem;
      font-weight: 700;
      box-shadow:
        0 10px 22px rgba(8, 30, 92, 0.28),
        inset 0 3px 6px rgba(255, 255, 255, 0.96),
        inset 0 -4px 8px rgba(147, 184, 245, 0.42);
      opacity: 0;
      transform: translateY(8px) scale(0.82);
      transition: opacity 0.25s ease, transform 0.28s cubic-bezier(0.22, 1.28, 0.36, 1);
      pointer-events: none;
    }

    .cat-speech.is-visible {
      opacity: 1;
      transform: translateY(0) scale(1);
    }

    .hero-center#cat-stage-card {
      position: relative;
      width: min(330px, 34vw, 44vh);
      aspect-ratio: 1 / 1;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      user-select: none;
      -webkit-user-select: none;
    }

    .hero-center#cat-stage-card.is-drop-hover {
      transform: scale(1.045);
      transition: transform 0.18s ease;
    }

    .cat-rig {
      position: relative;
      width: 100%;
      height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      filter: drop-shadow(0 22px 30px rgba(8, 30, 92, 0.36));
    }

    .cat-photo-wrap {
      position: relative;
      height: 100%;
      aspect-ratio: 368 / 560;
      max-width: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    /* Multi-layer cat puppet rig */
    .cat-layer {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      object-fit: contain;
      display: block;
      pointer-events: none;
      user-select: none;
      -webkit-user-drag: none;
    }

    .cat-layer-body { z-index: 1; transform-origin: 50% 90%; }
    .cat-layer-head { z-index: 2; transform-origin: 50% 42%; }
    .cat-ear-overlay { z-index: 3; }
    .cat-eye-socket { z-index: 4; }

    .cat-img {
      width: 100%;
      height: 100%;
      object-fit: contain;
      display: block;
      transform-origin: 50% 88%;
      user-select: none;
      -webkit-user-drag: none;
      pointer-events: none;
    }

    /* Animated Ear Overlays (exact feathered cutouts from the same cat image) */
    .cat-ear-overlay {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
      user-select: none;
      -webkit-user-drag: none;
      transition: transform 0.22s cubic-bezier(0.22, 1.28, 0.36, 1);
    }

    .cat-ear-overlay.ear-left {
      transform-origin: 24% 12.2%;
      animation: earIdleLeft 5.6s ease-in-out infinite;
    }

    .cat-ear-overlay.ear-right {
      transform-origin: 76% 12.2%;
      animation: earIdleRight 6.4s ease-in-out infinite;
    }

    .cat-stage-twitch .cat-ear-overlay.ear-left {
      animation: none;
      transform: rotate(-11deg);
    }

    .cat-stage-twitch .cat-ear-overlay.ear-right {
      animation: none;
      transform: rotate(11deg);
    }

    @keyframes earIdleLeft {
      0%, 82%, 100% { transform: rotate(0deg); }
      87% { transform: rotate(-6deg); }
      92% { transform: rotate(1.5deg); }
      96% { transform: rotate(-3deg); }
    }

    @keyframes earIdleRight {
      0%, 74%, 100% { transform: rotate(0deg); }
      79% { transform: rotate(6.5deg); }
      84% { transform: rotate(-1.5deg); }
      89% { transform: rotate(2.5deg); }
    }

    /* Animated Eye Overlays (pointer-tracking pupils + blinking eyelids) */
    .cat-eye-socket {
      position: absolute;
      top: 23.75%;
      width: 13.0%;
      height: 7.5%;
      transform: translate(-50%, -50%);
      border-radius: 50%;
      overflow: hidden;
      pointer-events: none;
    }

    .cat-eye-socket.eye-left {
      left: 35.87%;
    }

    .cat-eye-socket.eye-right {
      left: 64.40%;
      width: 12.5%;
    }

    .cat-eye-pupil {
      position: absolute;
      left: 50%;
      top: 50%;
      width: 66%;
      height: 66%;
      transform: translate(-50%, -50%);
      border-radius: 50%;
      background: radial-gradient(circle at 42% 38%, #1e2430 0%, #090c12 72%);
      transition: transform 0.08s ease-out;
    }

    .cat-eye-pupil::after {
      content: '';
      position: absolute;
      top: 15%;
      left: 18%;
      width: 30%;
      height: 30%;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.92);
    }

    .cat-eye-lid {
      position: absolute;
      inset: -2%;
      background: linear-gradient(180deg, #9aa4b2 0%, #86909e 100%);
      transform: translateY(-104%);
      transition: transform 0.11s ease-in-out;
      border-bottom: 2px solid rgba(58, 66, 78, 0.55);
    }

    .cat-stage-blinking .cat-eye-lid {
      transform: translateY(0%);
    }

    /* State: Eating (head chomps independently over body layer) */
    .is-eating .cat-layer-head,
    .is-eating .cat-ear-overlay,
    .is-eating .cat-eye-socket {
      animation: catChomp 0.42s ease-in-out infinite;
    }

    /* State: Burping */
    .is-burping .cat-photo-wrap {
      animation: catBurp 0.75s cubic-bezier(0.22, 1.35, 0.36, 1) forwards;
    }

    /* State: Scared */
    .is-scared .cat-photo-wrap {
      animation: catShiver 0.14s linear infinite;
      filter: contrast(1.06) brightness(1.05);
    }

    /* State: Fresh from Shower */
    .is-showered .cat-photo-wrap {
      animation: catHappyShake 0.65s ease-in-out 2;
      filter: brightness(1.1) saturate(1.08) drop-shadow(0 0 18px rgba(125, 211, 252, 0.65));
    }

    @keyframes catBlinkBounce {
      0%, 100% { transform: scaleY(1); }
      45% { transform: scaleY(0.92) scaleX(1.04); }
    }

    @keyframes catIdleBreath {
      0%, 100% { transform: scaleY(1) translateY(0); }
      50% { transform: scaleY(1.022) translateY(-2px); }
    }

    @keyframes catTailWag {
      0%, 100% { transform: rotate(-6deg); }
      50% { transform: rotate(10deg); }
    }

    @keyframes catChomp {
      0%, 100% { transform: translateY(0) scaleY(1); }
      50% { transform: translateY(5px) scale(1.03, 0.96); }
    }

    @keyframes catBurp {
      0% { transform: scale(1); }
      30% { transform: scale(1.08, 0.94) translateY(4px); }
      55% { transform: scale(0.96, 1.07) translateY(-10px); }
      100% { transform: scale(1) translateY(0); }
    }

    @keyframes catShiver {
      0% { transform: translate(-4px, -2px) rotate(-1.5deg); }
      50% { transform: translate(4px, 2px) rotate(1.5deg); }
      100% { transform: translate(-3px, 1px) rotate(-1deg); }
    }

    @keyframes catHappyShake {
      0%, 100% { transform: rotate(0deg) translateY(0); }
      25% { transform: rotate(-6deg) translateY(-5px); }
      50% { transform: rotate(6deg) translateY(-2px); }
      75% { transform: rotate(-4deg) translateY(-4px); }
    }

    /* Particle effects layer inside cat stage */
    .cat-fx-layer {
      position: absolute;
      inset: -16px;
      pointer-events: none;
      overflow: visible;
      z-index: 6;
    }

    .fx-particle {
      position: absolute;
      font-size: 1.25rem;
      pointer-events: none;
      animation: fxRise 1.05s ease-out forwards;
    }

    @keyframes fxRise {
      0% { opacity: 0; transform: translate(0, 0) scale(0.5); }
      20% { opacity: 1; transform: translate(var(--dx, 0px), -14px) scale(1.08); }
      100% { opacity: 0; transform: translate(calc(var(--dx, 0px) * 1.6), -68px) scale(0.9); }
    }

    /* Screen Scratch Overlay (when scissors hit the cat!) */
    .scratch-overlay {
      position: fixed;
      inset: 0;
      z-index: 90;
      pointer-events: none;
      opacity: 0;
    }

    .scratch-overlay.is-active {
      opacity: 1;
    }

    .scratch-svg {
      width: 100%;
      height: 100%;
    }

    .scratch-line {
      stroke-dasharray: 420;
      stroke-dashoffset: 420;
    }

    .scratch-overlay.is-active .scratch-line {
      animation: scratchSlash 0.42s cubic-bezier(0.22, 1, 0.36, 1) forwards;
    }

    .scratch-overlay.is-active .scratch-line:nth-child(2) { animation-delay: 0.07s; }
    .scratch-overlay.is-active .scratch-line:nth-child(3) { animation-delay: 0.14s; }

    @keyframes scratchSlash {
      0% { stroke-dashoffset: 420; opacity: 1; }
      65% { stroke-dashoffset: 0; opacity: 1; }
      100% { stroke-dashoffset: 0; opacity: 0; }
    }

    body.screen-shake {
      animation: screenShake 0.38s ease-in-out;
    }

    @keyframes screenShake {
      0%, 100% { transform: translate(0, 0); }
      20% { transform: translate(-6px, 4px); }
      40% { transform: translate(6px, -4px); }
      60% { transform: translate(-5px, -3px); }
      80% { transform: translate(5px, 3px); }
    }

    /* Draggable Claymorphism Care Dock (Bottom Left) */
    .care-dock {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 14px;
      padding: 12px 18px;
      border-radius: 26px;
      background: linear-gradient(155deg, rgba(244, 248, 255, 0.92) 0%, rgba(224, 236, 255, 0.88) 100%);
      border: 1.5px solid rgba(255, 255, 255, 0.88);
      box-shadow:
        0 18px 34px rgba(8, 30, 92, 0.28),
        inset 0 4px 8px rgba(255, 255, 255, 0.96),
        inset 0 -5px 10px rgba(147, 184, 245, 0.42);
    }

    .care-tool-btn {
      appearance: none;
      border: 1.5px solid rgba(255, 255, 255, 0.92);
      border-radius: 20px;
      width: 68px;
      height: 68px;
      padding: 6px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 3px;
      cursor: grab;
      touch-action: none;
      background: linear-gradient(155deg, #ffffff 0%, #e4eeff 100%);
      color: var(--ink);
      font-family: inherit;
      font-size: 0.68rem;
      font-weight: 700;
      box-shadow:
        0 10px 18px rgba(29, 78, 216, 0.16),
        inset 0 3px 6px rgba(255, 255, 255, 0.98),
        inset 0 -4px 8px rgba(155, 184, 230, 0.42);
      transition: transform 0.2s ease, box-shadow 0.2s ease;
      animation: toolBob 3.4s ease-in-out infinite;
    }

    .care-tool-btn:nth-child(2) { animation-delay: -1.1s; }
    .care-tool-btn:nth-child(3) { animation-delay: -2.2s; }

    .care-tool-btn:hover {
      transform: translateY(-4px) scale(1.06);
      box-shadow:
        0 14px 24px rgba(29, 78, 216, 0.24),
        inset 0 3px 6px rgba(255, 255, 255, 1),
        inset 0 -4px 8px rgba(155, 184, 230, 0.46);
    }

    .care-tool-btn.is-dragging {
      cursor: grabbing;
      animation: none;
      z-index: 100;
      transform: scale(1.16) rotate(-6deg);
      box-shadow:
        0 20px 34px rgba(8, 30, 92, 0.34),
        inset 0 3px 6px rgba(255, 255, 255, 1);
    }

    .care-tool-btn svg {
      width: 28px;
      height: 28px;
      pointer-events: none;
    }

    .care-tool-btn span {
      pointer-events: none;
      line-height: 1;
    }

    @keyframes toolBob {
      0%, 100% { transform: translateY(0); }
      50% { transform: translateY(-4px); }
    }

    /* =========================================================
       RIGHT SIDE — Claymorphism Form Card (Matches login.php)
       ========================================================= */
    .form-panel {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 100%;
    }

    .signup-card {
      width: 100%;
      max-width: 430px;
      padding: clamp(18px, 2.4vh, 26px) clamp(22px, 2.6vw, 30px);
      border-radius: 32px;
      background: linear-gradient(155deg, #f4f8ff 0%, #e4eeff 100%);
      border: 1.5px solid rgba(255, 255, 255, 0.85);
      box-shadow:
        0 26px 52px rgba(8, 30, 92, 0.34),
        0 10px 22px rgba(15, 58, 158, 0.22),
        inset 0 6px 12px rgba(255, 255, 255, 0.95),
        inset 0 -8px 16px rgba(147, 184, 245, 0.48);
    }

    .brand-header {
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      margin-bottom: clamp(10px, 1.5vh, 14px);
    }

    .brand-row {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      margin-bottom: 6px;
    }

    .brand-logo {
      width: 42px;
      height: 42px;
      border-radius: 15px;
      display: grid;
      place-items: center;
      color: #ffffff;
      background: linear-gradient(145deg, #3b82f6, #1d4ed8);
      box-shadow:
        0 10px 20px rgba(29, 78, 216, 0.36),
        inset 0 3px 6px rgba(191, 219, 254, 0.65),
        inset 0 -5px 8px rgba(15, 42, 130, 0.45);
    }

    .brand-name {
      margin: 0;
      font-family: 'Fraunces', Georgia, serif;
      font-size: clamp(1.55rem, 2.5vh, 1.82rem);
      font-weight: 800;
      letter-spacing: -0.02em;
      color: var(--ink);
    }

    .brand-subtitle {
      margin: 0;
      font-size: clamp(0.82rem, 1.45vh, 0.9rem);
      line-height: 1.4;
      color: var(--muted);
    }

    .alert-box {
      padding: 8px 13px;
      border-radius: 14px;
      font-size: 0.82rem;
      font-weight: 600;
      margin-bottom: 12px;
      box-shadow:
        inset 0 2px 4px rgba(255, 255, 255, 0.8),
        inset 0 -2px 5px rgba(15, 23, 42, 0.08);
    }

    .alert-error {
      background: #fee2e2;
      color: #b91c1c;
    }

    .alert-success {
      background: #dbeafe;
      color: #1d4ed8;
    }

    .signup-form {
      display: flex;
      flex-direction: column;
      gap: clamp(8px, 1.2vh, 11px);
    }

    .field-group {
      display: flex;
      flex-direction: column;
      gap: 5px;
    }

    .field-label {
      font-size: 0.82rem;
      font-weight: 700;
      color: #1e3a6e;
      padding-left: 4px;
    }

    .input-wrap {
      position: relative;
      display: flex;
      align-items: center;
    }

    .input-icon {
      position: absolute;
      left: 14px;
      color: #6482b3;
      pointer-events: none;
      display: flex;
    }

    .field-input {
      width: 100%;
      height: clamp(38px, 5.2vh, 43px);
      padding: 0 42px 0 42px;
      border-radius: 16px;
      border: 1.5px solid rgba(255, 255, 255, 0.8);
      background: var(--clay-input);
      font-family: inherit;
      font-size: 0.9rem;
      color: var(--ink);
      outline: none;
      box-shadow:
        inset 4px 4px 9px rgba(155, 184, 230, 0.48),
        inset -4px -4px 9px rgba(255, 255, 255, 0.92);
      transition: background-color 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
    }

    .field-input:focus {
      background: #f5f9ff;
      border-color: #60a5fa;
      box-shadow:
        inset 3px 3px 7px rgba(147, 184, 245, 0.36),
        inset -3px -3px 7px rgba(255, 255, 255, 0.95),
        0 0 0 3px rgba(37, 99, 235, 0.16);
    }

    .field-input::placeholder {
      color: #7c93b8;
    }

    .toggle-password-btn {
      position: absolute;
      right: 10px;
      border: none;
      background: none;
      padding: 6px;
      cursor: pointer;
      color: #5b76a3;
      display: flex;
      align-items: center;
      border-radius: 10px;
      transition: color 0.18s ease, background-color 0.18s ease;
    }

    .toggle-password-btn:hover {
      color: var(--ink);
      background: rgba(37, 99, 235, 0.08);
    }

    .form-options {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 10px;
      padding: 0 2px;
    }

    .remember-label {
      display: inline-flex;
      align-items: center;
      gap: 7px;
      font-size: 0.83rem;
      color: #2b4470;
      font-weight: 600;
      cursor: pointer;
      user-select: none;
    }

    .remember-label input[type="checkbox"] {
      width: 15px;
      height: 15px;
      accent-color: var(--blue-mid);
      cursor: pointer;
    }

    .submit-btn {
      height: clamp(44px, 6vh, 48px);
      border: none;
      border-radius: 18px;
      background: linear-gradient(145deg, #3b82f6 0%, #1d4ed8 100%);
      color: #ffffff;
      font-family: inherit;
      font-size: 0.95rem;
      font-weight: 700;
      letter-spacing: 0.01em;
      cursor: pointer;
      box-shadow:
        0 12px 24px rgba(29, 78, 216, 0.36),
        inset 0 4px 7px rgba(191, 219, 254, 0.52),
        inset 0 -5px 10px rgba(15, 42, 130, 0.45);
      transition: transform 0.18s ease, box-shadow 0.18s ease, filter 0.18s ease;
      margin-top: 2px;
    }

    .submit-btn:hover {
      transform: translateY(-2px);
      box-shadow:
        0 16px 28px rgba(29, 78, 216, 0.42),
        inset 0 4px 7px rgba(191, 219, 254, 0.6),
        inset 0 -5px 10px rgba(15, 42, 130, 0.45);
      filter: brightness(1.04);
    }

    .submit-btn:active {
      transform: translateY(1px);
      box-shadow:
        0 6px 14px rgba(29, 78, 216, 0.3),
        inset 0 4px 8px rgba(15, 42, 130, 0.35),
        inset 0 -2px 5px rgba(191, 219, 254, 0.35);
    }

    .divider {
      display: flex;
      align-items: center;
      gap: 10px;
      margin: clamp(12px, 1.8vh, 16px) 0 clamp(10px, 1.4vh, 14px);
      color: #6b84ab;
      font-size: 0.78rem;
      font-weight: 600;
    }

    .divider::before,
    .divider::after {
      content: '';
      flex: 1;
      height: 1px;
      background: rgba(148, 179, 224, 0.5);
    }

    .social-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 11px;
    }

    .social-btn {
      height: clamp(40px, 5.4vh, 44px);
      border-radius: 16px;
      border: 1.5px solid rgba(255, 255, 255, 0.9);
      background: linear-gradient(155deg, #f8fbff 0%, #e7f0ff 100%);
      color: var(--ink);
      font-family: inherit;
      font-size: 0.84rem;
      font-weight: 700;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      cursor: pointer;
      box-shadow:
        0 8px 16px rgba(29, 78, 216, 0.12),
        inset 0 3px 6px rgba(255, 255, 255, 0.96),
        inset 0 -4px 8px rgba(155, 184, 230, 0.38);
      transition: transform 0.18s ease, box-shadow 0.18s ease;
    }

    .social-btn:hover {
      transform: translateY(-2px);
      box-shadow:
        0 12px 20px rgba(29, 78, 216, 0.18),
        inset 0 3px 6px rgba(255, 255, 255, 1),
        inset 0 -4px 8px rgba(155, 184, 230, 0.42);
    }

    .social-btn:active {
      transform: translateY(0);
    }

    .login-row {
      margin: clamp(12px, 1.8vh, 18px) 0 0;
      text-align: center;
      font-size: 0.85rem;
      color: var(--muted);
      font-weight: 500;
    }

    .login-link {
      color: var(--blue-mid);
      font-weight: 700;
      text-decoration: none;
      margin-left: 4px;
    }

    .login-link:hover {
      text-decoration: underline;
    }

    /* Real-time Password Checklist (appears when Password is clicked/focused) */
    .pwd-checklist {
      overflow: hidden;
      max-height: 0;
      opacity: 0;
      margin-top: 0;
      padding: 0 12px;
      border-radius: 14px;
      background: linear-gradient(155deg, #eef5ff 0%, #e1edff 100%);
      border: 1px solid rgba(255, 255, 255, 0.85);
      box-shadow:
        inset 3px 3px 7px rgba(155, 184, 230, 0.34),
        inset -3px -3px 7px rgba(255, 255, 255, 0.92);
      transition: max-height 0.28s ease, opacity 0.24s ease, margin-top 0.24s ease, padding 0.24s ease;
    }

    .pwd-checklist.is-open {
      max-height: 120px;
      opacity: 1;
      margin-top: 6px;
      padding: 8px 12px;
    }

    .pwd-checklist-title {
      font-size: 0.72rem;
      font-weight: 700;
      color: #1e3a6e;
      margin: 0 0 5px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .pwd-strength-badge {
      font-size: 0.68rem;
      font-weight: 700;
      color: #64748b;
    }

    .pwd-strength-badge.is-strong {
      color: #15803d;
    }

    .pwd-rule-list {
      list-style: none;
      margin: 0;
      padding: 0;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 4px 10px;
    }

    .pwd-rule-item {
      display: flex;
      align-items: center;
      gap: 6px;
      font-size: 0.71rem;
      font-weight: 600;
      color: #5b7299;
      line-height: 1.25;
      transition: color 0.18s ease;
    }

    .pwd-rule-icon {
      flex: 0 0 auto;
      width: 14px;
      height: 14px;
      border-radius: 50%;
      display: inline-grid;
      place-items: center;
      font-size: 0.62rem;
      font-weight: 800;
      background: #cbd5e1;
      color: #ffffff;
      transition: background-color 0.2s ease, transform 0.2s ease;
    }

    .pwd-rule-item.is-valid {
      color: #15803d;
    }

    .pwd-rule-item.is-valid .pwd-rule-icon {
      background: #16a34a;
      transform: scale(1.08);
    }

    @media (max-width: 900px) {
      html, body {
        overflow-y: auto;
        height: auto;
        min-height: 100vh;
      }

      .signup-layout {
        height: auto;
        min-height: 100vh;
        grid-template-columns: 1fr;
        padding: 72px 20px 28px;
        gap: 20px;
      }

      .hero-center#cat-stage-card {
        width: clamp(210px, 56vw, 270px);
      }
    }

    @media (max-width: 440px) {
      .social-grid {
        grid-template-columns: 1fr;
      }
    }
  </style>
</head>

<body>
  <!-- Decorative background orbs & paws -->
  <div class="bg-decor" aria-hidden="true">
    <div class="bg-orb bg-orb-1"></div>
    <div class="bg-orb bg-orb-2"></div>
    <div class="bg-orb bg-orb-3"></div>
    <svg class="bg-paw bg-paw-1" viewBox="0 0 24 24" fill="currentColor">
      <circle cx="7" cy="9" r="2.2" />
      <circle cx="11.5" cy="6.2" r="2.2" />
      <circle cx="16.2" cy="8.2" r="2.2" />
      <circle cx="18.2" cy="12.6" r="2" />
      <path d="M12.2 11.4c-3 0-5.4 2.2-5.4 4.8 0 1.9 1.5 3.1 3.3 3.1 1 0 1.5-.4 2.1-.4s1.1.4 2.1.4c1.8 0 3.3-1.2 3.3-3.1 0-2.6-2.4-4.8-5.4-4.8z" />
    </svg>
    <svg class="bg-paw bg-paw-2" viewBox="0 0 24 24" fill="currentColor">
      <circle cx="7" cy="9" r="2.2" />
      <circle cx="11.5" cy="6.2" r="2.2" />
      <circle cx="16.2" cy="8.2" r="2.2" />
      <circle cx="18.2" cy="12.6" r="2" />
      <path d="M12.2 11.4c-3 0-5.4 2.2-5.4 4.8 0 1.9 1.5 3.1 3.3 3.1 1 0 1.5-.4 2.1-.4s1.1.4 2.1.4c1.8 0 3.3-1.2 3.3-3.1 0-2.6-2.4-4.8-5.4-4.8z" />
    </svg>
    <svg class="bg-paw bg-paw-3" viewBox="0 0 24 24" fill="currentColor">
      <circle cx="7" cy="9" r="2.2" />
      <circle cx="11.5" cy="6.2" r="2.2" />
      <circle cx="16.2" cy="8.2" r="2.2" />
      <circle cx="18.2" cy="12.6" r="2" />
      <path d="M12.2 11.4c-3 0-5.4 2.2-5.4 4.8 0 1.9 1.5 3.1 3.3 3.1 1 0 1.5-.4 2.1-.4s1.1.4 2.1.4c1.8 0 3.3-1.2 3.3-3.1 0-2.6-2.4-4.8-5.4-4.8z" />
    </svg>
  </div>

  <!-- Screen Scratch Overlay for Scissors Reaction -->
  <div class="scratch-overlay" id="scratch-overlay" aria-hidden="true">
    <svg class="scratch-svg" viewBox="0 0 800 600" preserveAspectRatio="none">
      <path class="scratch-line" d="M110 90 L430 490" stroke="rgba(255,255,255,0.92)" stroke-width="10" stroke-linecap="round" />
      <path class="scratch-line" d="M175 65 L495 465" stroke="rgba(255,255,255,0.88)" stroke-width="8" stroke-linecap="round" />
      <path class="scratch-line" d="M240 100 L560 500" stroke="rgba(255,255,255,0.82)" stroke-width="7" stroke-linecap="round" />
    </svg>
  </div>

  <a href="index.php" class="back-home-link">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <path d="M19 12H5M12 19l-7-7 7-7" />
    </svg>
    <span>Back to Home</span>
  </a>

  <main class="signup-layout">
    <!-- Left Side: Interactive Animated British Shorthair Cat + Draggable Tools -->
    <section class="visual-panel" aria-label="Interactive animated cat">
      <div class="cat-stage-wrap">
        <div class="cat-speech" id="cat-speech" aria-live="polite"></div>

        <!-- Same container ID/class as index.php About section -->
        <div class="hero-center" id="cat-stage-card" data-active-cat="british" title="Click to blink & twitch ears, or drag a tool onto the cat!">
          <div class="cat-fx-layer" id="cat-fx-layer" aria-hidden="true"></div>
          <div class="cat-rig" id="cat-rig" aria-live="polite">
            <div class="cat-photo-wrap" id="cat-photo-wrap" data-rig="layered-british">
              <!-- Layer 1: Body & Paws -->
              <img class="cat-layer cat-layer-body" data-layer="body" src="data:image/webp;base64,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" alt="" aria-hidden="true" />
              <!-- Layer 2: Head & Whiskers -->
              <img class="cat-layer cat-layer-head" data-layer="head" src="data:image/webp;base64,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" alt="Interactive British Shorthair cat" />
              <!-- Layer 3: Independent Ears -->
              <img class="cat-layer cat-ear-overlay ear-left" data-layer="ear-left" src="data:image/webp;base64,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" alt="" aria-hidden="true" />
              <img class="cat-layer cat-ear-overlay ear-right" data-layer="ear-right" src="data:image/webp;base64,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" alt="" aria-hidden="true" />
              <!-- Layer 4: Eye Sockets (Pupils + Eyelids) -->
              <div class="cat-eye-socket eye-left" data-layer="eye-left" aria-hidden="true">
                <div class="cat-eye-pupil" data-layer="pupil-left" id="pupil-left"></div>
                <div class="cat-eye-lid" data-layer="eyelid-left"></div>
              </div>
              <div class="cat-eye-socket eye-right" data-layer="eye-right" aria-hidden="true">
                <div class="cat-eye-pupil" data-layer="pupil-right" id="pupil-right"></div>
                <div class="cat-eye-lid" data-layer="eyelid-right"></div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Draggable Care Tools (Cat Food, Scissors, Shower) -->
      <p class="cat-hint">Drag and hold any icon onto the cat!</p>
      <div class="care-dock" role="toolbar" aria-label="Interactive cat care tools">
        <!-- Cat Food -->
        <button type="button" class="care-tool-btn" data-tool="food" aria-label="Drag Cat Food onto the cat">
          <svg viewBox="0 0 24 24" fill="none" stroke="#ea580c" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
            <path d="M4 13h16l-1.5 6a2 2 0 0 1-2 1.5H7.5a2 2 0 0 1-2-1.5L4 13Z" fill="#fdba74" />
            <circle cx="9" cy="10" r="1.5" fill="#92400e" stroke="none" />
            <circle cx="12.5" cy="9" r="1.5" fill="#b45309" stroke="none" />
            <circle cx="15.5" cy="10.5" r="1.4" fill="#92400e" stroke="none" />
          </svg>
          <span>Food</span>
        </button>

        <!-- Scissors -->
        <button type="button" class="care-tool-btn" data-tool="scissors" aria-label="Drag Scissors onto the cat">
          <svg viewBox="0 0 24 24" fill="none" stroke="#dc2626" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="6" cy="6" r="3" fill="#fca5a5" />
            <circle cx="6" cy="18" r="3" fill="#fca5a5" />
            <line x1="20" y1="4" x2="8.12" y2="15.88" />
            <line x1="14.47" y1="14.48" x2="20" y2="20" />
            <line x1="8.12" y1="8.12" x2="12" y2="12" />
          </svg>
          <span>Scissors</span>
        </button>

        <!-- Shower -->
        <button type="button" class="care-tool-btn" data-tool="shower" aria-label="Drag Shower onto the cat">
          <svg viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <path d="M5 10a7 7 0 0 1 14 0H5Z" fill="#7dd3fc" />
            <path d="M12 3v0" />
            <line x1="8" y1="14" x2="7.2" y2="16.5" />
            <line x1="12" y1="14.5" x2="12" y2="17.5" />
            <line x1="16" y1="14" x2="16.8" y2="16.5" />
            <line x1="10" y1="19" x2="9.5" y2="21" />
            <line x1="14" y1="19" x2="14.5" y2="21" />
          </svg>
          <span>Shower</span>
        </button>
      </div>
    </section>

    <!-- Right Side: Claymorphism Form Card (Consistent with login.php) -->
    <section class="form-panel" aria-label="Sign up form">
      <div class="signup-card">
        <header class="brand-header">
          <div class="brand-row">
            <div class="brand-logo" aria-hidden="true">
              <svg width="23" height="23" viewBox="0 0 24 24" fill="currentColor">
                <circle cx="6.8" cy="9.2" r="2.1" />
                <circle cx="11.2" cy="6.2" r="2.2" />
                <circle cx="16.1" cy="7.9" r="2.1" />
                <circle cx="18.3" cy="12.2" r="1.9" />
                <path d="M12 11.4c-3.1 0-5.5 2.2-5.5 4.8 0 1.9 1.5 3.1 3.4 3.1 1 0 1.5-.4 2.1-.4s1.1.4 2.1.4c1.9 0 3.4-1.2 3.4-3.1 0-2.6-2.4-4.8-5.5-4.8z" />
              </svg>
            </div>
            <h2 class="brand-name">Cerenia</h2>
          </div>
          <p class="brand-subtitle">Sign up to make your pet happy.</p>
        </header>

        <?php if ($error !== ''): ?>
          <div class="alert-box alert-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php elseif ($success !== ''): ?>
          <div class="alert-box alert-success" role="status"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form class="signup-form" method="POST" action="signup.php" novalidate>
          <div class="field-group">
            <label class="field-label" for="email">Email</label>
            <div class="input-wrap">
              <span class="input-icon" aria-hidden="true">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="2" y="4" width="20" height="16" rx="3" />
                  <path d="m22 7-10 6L2 7" />
                </svg>
              </span>
              <input class="field-input" type="email" id="email" name="email" placeholder="you@example.com"
                value="<?= htmlspecialchars($email, ENT_QUOTES, 'UTF-8') ?>" autocomplete="email" required />
            </div>
          </div>

          <div class="field-group">
            <label class="field-label" for="password">Password</label>
            <div class="input-wrap">
              <span class="input-icon" aria-hidden="true">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="11" width="18" height="11" rx="2" />
                  <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                </svg>
              </span>
              <input class="field-input" type="password" id="password" name="password" placeholder="Create a password"
                autocomplete="new-password" required />
              <button type="button" class="toggle-password-btn" id="toggle-password" aria-label="Show password">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                  <circle cx="12" cy="12" r="3" />
                </svg>
              </button>
            </div>
            <div class="pwd-checklist" id="pwd-checklist" aria-live="polite">
              <div class="pwd-checklist-title">
                <span>Password requirements</span>
                <span class="pwd-strength-badge" id="pwd-strength-badge">Weak</span>
              </div>
              <ul class="pwd-rule-list">
                <li class="pwd-rule-item" id="rule-length">
                  <span class="pwd-rule-icon" aria-hidden="true">×</span>
                  <span>Min. 8 characters</span>
                </li>
                <li class="pwd-rule-item" id="rule-case">
                  <span class="pwd-rule-icon" aria-hidden="true">×</span>
                  <span>Small &amp; big letter</span>
                </li>
                <li class="pwd-rule-item" id="rule-number">
                  <span class="pwd-rule-icon" aria-hidden="true">×</span>
                  <span>Contains number</span>
                </li>
                <li class="pwd-rule-item" id="rule-special">
                  <span class="pwd-rule-icon" aria-hidden="true">×</span>
                  <span>Special (@ # ! _ ?)</span>
                </li>
              </ul>
            </div>
          </div>

          <div class="field-group">
            <label class="field-label" for="confirm_password">Confirm Password</label>
            <div class="input-wrap">
              <span class="input-icon" aria-hidden="true">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
                  <rect x="3" y="11" width="18" height="11" rx="2" />
                  <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                </svg>
              </span>
              <input class="field-input" type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password"
                autocomplete="new-password" required />
              <button type="button" class="toggle-password-btn" id="toggle-confirm-password" aria-label="Show confirm password">
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                  <circle cx="12" cy="12" r="3" />
                </svg>
              </button>
            </div>
          </div>

          <div class="form-options">
            <label class="remember-label">
              <input type="checkbox" name="remember" <?= $remember ? 'checked' : '' ?> />
              <span>Remember me</span>
            </label>
          </div>

          <button type="submit" class="submit-btn">Sign Up</button>
        </form>

        <div class="divider">or continue with</div>

        <div class="social-grid">
          <button type="button" class="social-btn" onclick="alert('Connect Google OAuth handler here.');">
            <svg width="17" height="17" viewBox="0 0 24 24" aria-hidden="true">
              <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" />
              <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" />
              <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l3.66-2.84z" />
              <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" />
            </svg>
            <span>Google Login</span>
          </button>

          <button type="button" class="social-btn" onclick="alert('Connect Facebook OAuth handler here.');">
            <svg width="17" height="17" viewBox="0 0 24 24" aria-hidden="true">
              <path fill="#1877F2" d="M24 12.07C24 5.4 18.63 0 12 0S0 5.4 0 12.07c0 6.02 4.39 11.01 10.13 11.93v-8.44H7.08v-3.49h3.05V9.41c0-3.02 1.79-4.69 4.53-4.69 1.31 0 2.68.24 2.68.24v2.97h-1.51c-1.49 0-1.95.93-1.95 1.88v2.26h3.33l-.53 3.49h-2.8V24C19.61 23.08 24 18.09 24 12.07z" />
            </svg>
            <span>Facebook Login</span>
          </button>
        </div>

        <p class="login-row">
          Already have an account?<a href="login.php" class="login-link">Log In</a>
        </p>
      </div>
    </section>
  </main>

  <script>
    // Password show/hide toggle
    (function () {
      function bindToggle(btnId, inputId, labelShow, labelHide) {
        const btn = document.getElementById(btnId);
        const input = document.getElementById(inputId);
        if (!btn || !input) return;
        btn.addEventListener('click', function () {
          const isHidden = input.type === 'password';
          input.type = isHidden ? 'text' : 'password';
          btn.setAttribute('aria-label', isHidden ? labelHide : labelShow);
        });
      }
      bindToggle('toggle-password', 'password', 'Show password', 'Hide password');
      bindToggle('toggle-confirm-password', 'confirm_password', 'Show confirm password', 'Hide confirm password');

      // Real-time password strength checklist (opens on click/focus)
      const pwdField = document.getElementById('password');
      const checklist = document.getElementById('pwd-checklist');
      const badge = document.getElementById('pwd-strength-badge');
      const rules = [
        { el: document.getElementById('rule-length'), test: (v) => v.length >= 8 },
        { el: document.getElementById('rule-case'), test: (v) => /[a-z]/.test(v) && /[A-Z]/.test(v) },
        { el: document.getElementById('rule-number'), test: (v) => /[0-9]/.test(v) },
        { el: document.getElementById('rule-special'), test: (v) => /[@#!_?]/.test(v) }
      ];

      function updateChecklist() {
        const val = pwdField.value;
        let passed = 0;
        rules.forEach((rule) => {
          const ok = rule.test(val);
          rule.el.classList.toggle('is-valid', ok);
          const icon = rule.el.querySelector('.pwd-rule-icon');
          if (icon) icon.textContent = ok ? '✓' : '×';
          if (ok) passed++;
        });
        if (badge) {
          if (passed === 4) {
            badge.textContent = 'Strong';
            badge.classList.add('is-strong');
          } else if (passed >= 2) {
            badge.textContent = 'Medium';
            badge.classList.remove('is-strong');
          } else {
            badge.textContent = 'Weak';
            badge.classList.remove('is-strong');
          }
        }
      }

      if (pwdField && checklist) {
        pwdField.addEventListener('focus', () => checklist.classList.add('is-open'));
        pwdField.addEventListener('click', () => checklist.classList.add('is-open'));
        pwdField.addEventListener('input', () => {
          checklist.classList.add('is-open');
          updateChecklist();
        });
        pwdField.addEventListener('blur', () => {
          if (pwdField.value === '') {
            checklist.classList.remove('is-open');
          }
        });
        updateChecklist();
      }
    })();

    // Interactive Animated Cat + Pointer Tracking + Drag-and-Hold Tools
    (function () {
      const catStage = document.getElementById('cat-stage-card');
      const pupilLeft = document.getElementById('pupil-left');
      const pupilRight = document.getElementById('pupil-right');
      const speech = document.getElementById('cat-speech');
      const fxLayer = document.getElementById('cat-fx-layer');
      const scratchOverlay = document.getElementById('scratch-overlay');
      const tools = Array.from(document.querySelectorAll('.care-tool-btn'));

      if (!catStage) return;

      let stateTimer = null;
      let speechTimer = null;
      let activeTool = null;

      function clearCatStates() {
        catStage.classList.remove('is-eating', 'is-burping', 'is-scared', 'is-showered');
      }

      function showSpeech(text, duration) {
        speech.textContent = text;
        speech.classList.add('is-visible');
        clearTimeout(speechTimer);
        speechTimer = setTimeout(() => speech.classList.remove('is-visible'), duration || 1800);
      }

      function spawnParticles(emojis, count) {
        for (let i = 0; i < count; i++) {
          const el = document.createElement('span');
          el.className = 'fx-particle';
          el.textContent = emojis[i % emojis.length];
          el.style.left = (25 + Math.random() * 50) + '%';
          el.style.top = (25 + Math.random() * 35) + '%';
          el.style.setProperty('--dx', ((Math.random() - 0.5) * 80).toFixed(0) + 'px');
          el.style.animationDelay = (i * 0.08) + 's';
          fxLayer.appendChild(el);
          setTimeout(() => el.remove(), 1250);
        }
      }

      // Pointer eye tracking ONLY (body stays still, just like index.php)
      document.addEventListener('pointermove', (e) => {
        const rect = catStage.getBoundingClientRect();
        const cx = rect.left + rect.width / 2;
        const cy = rect.top + rect.height * 0.24;
        const angle = Math.atan2(e.clientY - cy, e.clientX - cx);
        const dist = Math.min(16, Math.hypot(e.clientX - cx, e.clientY - cy) / 22);
        const tx = Math.cos(angle) * dist;
        const ty = Math.sin(angle) * dist;
        const tf = `translate(calc(-50% + ${tx.toFixed(1)}%), calc(-50% + ${ty.toFixed(1)}%))`;
        if (pupilLeft) pupilLeft.style.transform = tf;
        if (pupilRight) pupilRight.style.transform = tf;
      });

      // Click cat to blink & twitch ears
      catStage.addEventListener('click', () => {
        catStage.classList.add('cat-stage-blinking', 'cat-stage-twitch');
        setTimeout(() => catStage.classList.remove('cat-stage-blinking'), 160);
        setTimeout(() => catStage.classList.remove('cat-stage-twitch'), 340);
      });

      // Periodic idle blink
      setInterval(() => {
        if (!catStage.classList.contains('is-showered') && !catStage.classList.contains('is-scared')) {
          catStage.classList.add('cat-stage-blinking');
          setTimeout(() => catStage.classList.remove('cat-stage-blinking'), 150);
        }
      }, 4200);

      // Reaction trigger when holding a dragged tool over the cat
      function triggerReaction(toolName) {
        clearTimeout(stateTimer);
        clearCatStates();

        if (toolName === 'food') {
          catStage.classList.add('is-eating');
          showSpeech('Nom nom nom!', 1450);
          spawnParticles(['🐟', '🍖', '✨'], 6);
          stateTimer = setTimeout(() => {
            catStage.classList.remove('is-eating');
            catStage.classList.add('is-burping');
            showSpeech('BURP! Excuse me~', 1900);
            spawnParticles(['💨', '😌'], 5);
            stateTimer = setTimeout(() => clearCatStates(), 1300);
          }, 1450);
        } else if (toolName === 'scissors') {
          catStage.classList.add('is-scared');
          showSpeech('HISS! No scissors!', 1700);
          spawnParticles(['❗', '💢'], 4);
          stateTimer = setTimeout(() => {
            scratchOverlay.classList.remove('is-active');
            void scratchOverlay.offsetWidth;
            scratchOverlay.classList.add('is-active');
            document.body.classList.remove('screen-shake');
            void document.body.offsetWidth;
            document.body.classList.add('screen-shake');
            setTimeout(() => {
              scratchOverlay.classList.remove('is-active');
              document.body.classList.remove('screen-shake');
            }, 680);
            stateTimer = setTimeout(() => clearCatStates(), 900);
          }, 520);
        } else if (toolName === 'shower') {
          catStage.classList.add('is-showered');
          showSpeech('So fresh & clean!', 2200);
          spawnParticles(['💧', '🫧', '✨', '🧼'], 9);
          stateTimer = setTimeout(() => clearCatStates(), 2100);
        }
      }

      // Smooth pointer drag-and-hold for all 3 tools (mouse + touch)
      tools.forEach((btn) => {
        let dragging = false;
        let hasTriggered = false;
        let startX = 0;
        let startY = 0;

        btn.addEventListener('pointerdown', (e) => {
          dragging = true;
          hasTriggered = false;
          activeTool = btn.dataset.tool;
          startX = e.clientX;
          startY = e.clientY;
          btn.setPointerCapture(e.pointerId);
          btn.classList.add('is-dragging');
          btn.style.transition = 'none';
        });

        btn.addEventListener('pointermove', (e) => {
          if (!dragging) return;
          const dx = e.clientX - startX;
          const dy = e.clientY - startY;
          btn.style.transform = `translate(${dx}px, ${dy}px) scale(1.16) rotate(-6deg)`;

          const catRect = catStage.getBoundingClientRect();
          const overCat =
            e.clientX >= catRect.left &&
            e.clientX <= catRect.right &&
            e.clientY >= catRect.top &&
            e.clientY <= catRect.bottom;

          catStage.classList.toggle('is-drop-hover', overCat);
          if (overCat && !hasTriggered) {
            hasTriggered = true;
            triggerReaction(activeTool);
          }
        });

        function endDrag() {
          if (!dragging) return;
          dragging = false;
          activeTool = null;
          btn.classList.remove('is-dragging');
          catStage.classList.remove('is-drop-hover');
          btn.style.transition = 'transform 0.28s cubic-bezier(0.22, 1.28, 0.36, 1)';
          btn.style.transform = '';
          setTimeout(() => { btn.style.transition = ''; }, 300);
        }

        btn.addEventListener('pointerup', endDrag);
        btn.addEventListener('pointercancel', endDrag);
      });
    })();
  </script>
</body>

</html>