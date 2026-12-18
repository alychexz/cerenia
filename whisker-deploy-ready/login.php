<?php
session_start();

$error = '';
$success = '';
$email = '';
$remember = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $remember = isset($_POST['remember']);

    if ($email === '' || $password === '') {
        $error = 'Please enter both your email and password.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        // TODO: Verify credentials against your database here.
        $success = 'Form validated. Connect your database authentication logic in login.php.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login — Cerenia</title>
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

    /* Shared decorative background blobs + floating paws */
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

    .login-layout {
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
       LEFT SIDE — Tagline Beside Animated Dog
       ========================================================= */
    .visual-panel {
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100%;
      min-height: 0;
    }

    .visual-stage {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: clamp(14px, 2.4vw, 34px);
      width: 100%;
      max-width: 720px;
    }

    .hero-tagline-wrap {
      flex: 1;
      min-width: 190px;
      max-width: 300px;
    }

    .hero-tagline {
      margin: 0;
      font-family: 'Fraunces', Georgia, serif;
      font-size: clamp(2rem, 3.8vw, 3.4rem);
      font-weight: 700;
      line-height: 1.07;
      letter-spacing: -0.02em;
      color: #ffffff;
      text-shadow: 0 10px 28px rgba(11, 44, 122, 0.36);
    }

    .dog-stage {
      position: relative;
      flex: 0 0 auto;
      width: min(360px, 28vw, 48vh);
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: flex-end;
    }

    .dog-animated {
      width: 100%;
      height: auto;
      max-height: 62vh;
      object-fit: contain;
      display: block;
      transform-origin: 55% 96%;
      filter: drop-shadow(0 22px 28px rgba(11, 44, 122, 0.4));
      animation: dogPlayJump 2.8s cubic-bezier(0.36, 0.07, 0.19, 0.97) infinite;
      user-select: none;
      -webkit-user-drag: none;
    }

    .dog-shadow {
      width: 62%;
      height: 16px;
      margin-top: -8px;
      border-radius: 50%;
      background: radial-gradient(ellipse at center, rgba(11, 44, 122, 0.48) 0%, rgba(11, 44, 122, 0) 72%);
      animation: dogShadowPulse 2.8s cubic-bezier(0.36, 0.07, 0.19, 0.97) infinite;
    }

    @keyframes dogPlayJump {
      0%, 100% {
        transform: translateY(0px) rotate(0deg) scale(1);
      }
      20% {
        transform: translateY(4px) rotate(-1.5deg) scale(1.02, 0.97);
      }
      48% {
        transform: translateY(-18px) rotate(2.4deg) scale(0.99, 1.03);
      }
      72% {
        transform: translateY(2px) rotate(-0.8deg) scale(1.01, 0.985);
      }
    }

    @keyframes dogShadowPulse {
      0%, 100% { transform: scaleX(1); opacity: 0.72; }
      20% { transform: scaleX(1.08); opacity: 0.85; }
      48% { transform: scaleX(0.76); opacity: 0.36; }
      72% { transform: scaleX(1.04); opacity: 0.78; }
    }

    @keyframes orbDrift {
      0% { transform: translate(0, 0) scale(1); }
      100% { transform: translate(18px, -20px) scale(1.08); }
    }

    @keyframes pawFloat {
      0%, 100% { transform: translateY(0) rotate(-14deg); }
      50% { transform: translateY(-12px) rotate(-6deg); }
    }

    /* =========================================================
       RIGHT SIDE — Claymorphism Form Card (Unified Blue Scene)
       ========================================================= */
    .form-panel {
      display: flex;
      align-items: center;
      justify-content: center;
      width: 100%;
    }

    .login-card {
      width: 100%;
      max-width: 430px;
      padding: clamp(22px, 3vh, 32px) clamp(22px, 2.6vw, 32px);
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
      margin-bottom: clamp(14px, 2vh, 20px);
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

    .login-form {
      display: flex;
      flex-direction: column;
      gap: clamp(10px, 1.5vh, 14px);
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
      height: clamp(42px, 5.8vh, 46px);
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

    .forgot-link {
      font-size: 0.83rem;
      font-weight: 700;
      color: var(--blue-mid);
      text-decoration: none;
      transition: color 0.18s ease;
    }

    .forgot-link:hover {
      color: var(--blue-deep);
      text-decoration: underline;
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

    .signup-row {
      margin: clamp(12px, 1.8vh, 18px) 0 0;
      text-align: center;
      font-size: 0.85rem;
      color: var(--muted);
      font-weight: 500;
    }

    .signup-link {
      color: var(--blue-mid);
      font-weight: 700;
      text-decoration: none;
      margin-left: 4px;
    }

    .signup-link:hover {
      text-decoration: underline;
    }

    /* Compact single-screen layout on smaller screens */
    @media (max-width: 900px) {
      html, body {
        overflow-y: auto;
        height: auto;
        min-height: 100vh;
      }

      .login-layout {
        height: auto;
        min-height: 100vh;
        grid-template-columns: 1fr;
        padding: 72px 20px 28px;
        gap: 20px;
      }

      .visual-stage {
        gap: 14px;
      }

      .hero-tagline {
        font-size: clamp(1.65rem, 6vw, 2.3rem);
      }

      .dog-stage {
        width: clamp(140px, 34vw, 210px);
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

  <a href="index.php" class="back-home-link">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
      <path d="M19 12H5M12 19l-7-7 7-7" />
    </svg>
    <span>Back to Home</span>
  </a>

  <main class="login-layout">
    <!-- Left Side: Tagline Beside Animated Dog -->
    <section class="visual-panel" aria-label="Cerenia welcome banner">
      <div class="visual-stage">
        <div class="hero-tagline-wrap">
          <h1 class="hero-tagline">Your Pet.<br />Our Priority.</h1>
        </div>

        <div class="dog-stage">
          <img class="dog-animated" src="data:image/webp;base64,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" alt="Happy golden retriever dog jumping playfully" />
          <div class="dog-shadow" aria-hidden="true"></div>
        </div>
      </div>
    </section>

    <!-- Right Side: Claymorphism Credentials Form Card -->
    <section class="form-panel" aria-label="Login form">
      <div class="login-card">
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
          <p class="brand-subtitle">Login your account to make your pet happy.</p>
        </header>

        <?php if ($error !== ''): ?>
          <div class="alert-box alert-error" role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div>
        <?php elseif ($success !== ''): ?>
          <div class="alert-box alert-success" role="status"><?= htmlspecialchars($success, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form class="login-form" method="POST" action="login.php" novalidate>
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
              <input class="field-input" type="password" id="password" name="password" placeholder="Enter your password"
                autocomplete="current-password" required />
              <button type="button" class="toggle-password-btn" id="toggle-password" aria-label="Show password">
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
            <a href="forgot-password.php" class="forgot-link">Forgot Password?</a>
          </div>

          <button type="submit" class="submit-btn">Log In</button>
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

        <p class="signup-row">
          Don't have an account?<a href="signup.php" class="signup-link">Sign up</a>
        </p>
      </div>
    </section>
  </main>

  <script>
    (function () {
      const toggleBtn = document.getElementById('toggle-password');
      const pwdInput = document.getElementById('password');
      if (!toggleBtn || !pwdInput) return;

      toggleBtn.addEventListener('click', function () {
        const isHidden = pwdInput.type === 'password';
        pwdInput.type = isHidden ? 'text' : 'password';
        toggleBtn.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
      });
    })();
  </script>
</body>

</html>