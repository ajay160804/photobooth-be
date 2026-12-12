<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?><!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Studio Operator Access | Photobooth Studio 3D</title>
<link rel="icon" type="image/svg+xml" href="<?= base_url('assets/images/camera-icon.svg') ?>">
<link rel="icon" type="image/png" href="<?= base_url('assets/images/camera-icon.png') ?>">
<link rel="shortcut icon" href="<?= base_url('favicon.ico') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
:root {
  --bg-deep: #050811;
  --surface-glass: rgba(10, 15, 28, 0.78);
  --surface-glass-card: rgba(12, 18, 34, 0.88);
  --surface-border: rgba(255, 255, 255, 0.1);
  --surface-border-bright: rgba(255, 255, 255, 0.2);
  --primary: #3b82f6;
  --primary-hover: #2563eb;
  --primary-glow: rgba(59, 130, 246, 0.35);
  --accent-cyan: #06b6d4;
  --accent-amber: #f59e0b;
  --accent-emerald: #10b981;
  --text-main: #f8fafc;
  --text-muted: #94a3b8;
  --text-dim: #64748b;
  --danger-bg: rgba(239, 68, 68, 0.12);
  --danger-border: rgba(239, 68, 68, 0.35);
  --danger-text: #fca5a5;
}

* { box-sizing: border-box; margin: 0; padding: 0; }

body {
  min-height: 100vh;
  background-color: var(--bg-deep);
  color: var(--text-main);
  font-family: 'Inter', system-ui, -apple-system, sans-serif;
  font-size: 14px;
  line-height: 1.5;
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  overflow-x: hidden;
  padding: 24px;
}

/* ========================================================
   FULLSCREEN 3D WEBGL STUDIO BACKGROUND (60 FPS OPTIMIZED)
   ======================================================== */
#webgl-canvas {
  position: fixed;
  inset: 0;
  width: 100vw;
  height: 100vh;
  z-index: 0;
  pointer-events: auto;
  contain: strict;
}

/* Ambient Studio Radial Glow & Vignette (Pure CSS, 0ms GPU cost) */
.darkroom-ambient-glow {
  position: fixed;
  inset: 0;
  pointer-events: none;
  z-index: 1;
  background:
    radial-gradient(circle at 25% 35%, rgba(59, 130, 246, 0.09) 0%, transparent 45%),
    radial-gradient(circle at 75% 65%, rgba(245, 158, 11, 0.06) 0%, transparent 40%),
    radial-gradient(circle at 50% 50%, transparent 45%, rgba(5, 8, 17, 0.82) 100%);
}

/* ========================================================
   STUDIO CONSOLE WRAPPER (NO EXPENSIVE BACKDROP-FILTER!)
   ======================================================== */
.auth-wrapper {
  position: relative;
  z-index: 10;
  width: 100%;
  max-width: 1160px;
  min-height: 640px;
  display: grid;
  grid-template-columns: 1.15fr 0.95fr;
  background: linear-gradient(135deg, rgba(12, 17, 32, 0.82) 0%, rgba(7, 10, 20, 0.9) 100%);
  border: 1px solid var(--surface-border);
  border-radius: 26px;
  box-shadow:
    0 35px 80px rgba(0, 0, 0, 0.75),
    inset 0 1px 0 rgba(255, 255, 255, 0.12),
    0 0 35px rgba(59, 130, 246, 0.08);
  overflow: hidden;
  contain: paint;
  transition: border-color 0.25s ease;
}

.auth-wrapper:hover {
  border-color: rgba(255, 255, 255, 0.18);
}

/* ========================================================
   LEFT: 3D STUDIO SHOWCASE & TELEMETRY
   ======================================================== */
.showcase-pane {
  padding: 38px 42px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  border-right: 1px solid rgba(255, 255, 255, 0.08);
  position: relative;
  background: linear-gradient(135deg, rgba(255, 255, 255, 0.03) 0%, rgba(0, 0, 0, 0.2) 100%);
  user-select: none;
}

/* Top Telemetry Header */
.showcase-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  flex-wrap: wrap;
}

.telemetry-tag {
  font-family: 'JetBrains Mono', monospace;
  font-size: 11px;
  font-weight: 600;
  color: var(--text-muted);
  letter-spacing: 0.08em;
  text-transform: uppercase;
  display: flex;
  align-items: center;
  gap: 8px;
  background: rgba(0, 0, 0, 0.4);
  padding: 5px 12px;
  border-radius: 8px;
  border: 1px solid rgba(255, 255, 255, 0.06);
}

.telemetry-tag .live-dot {
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: var(--accent-emerald);
  box-shadow: 0 0 8px var(--accent-emerald);
  animation: pulse-dot 1.8s infinite;
}

@keyframes pulse-dot {
  0%, 100% { opacity: 1; transform: scale(1); }
  50% { opacity: 0.4; transform: scale(1.25); }
}

.status-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 5px 12px;
  border-radius: 8px;
  background: rgba(59, 130, 246, 0.12);
  border: 1px solid rgba(59, 130, 246, 0.25);
  font-size: 11px;
  font-weight: 600;
  color: #93c5fd;
  letter-spacing: 0.04em;
  font-family: 'JetBrains Mono', monospace;
}

/* Middle: Stage Viewport Overlay */
.showcase-stage-viewport {
  margin: 20px 0;
  position: relative;
  min-height: 290px;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
  pointer-events: none;
}

/* View Angle Switcher HUD Pills */
.stage-controls-hud {
  display: flex;
  align-items: center;
  gap: 6px;
  pointer-events: auto;
  align-self: flex-start;
  background: rgba(5, 8, 16, 0.75);
  border: 1px solid rgba(255, 255, 255, 0.1);
  padding: 4px;
  border-radius: 9px;
}

.view-btn {
  background: transparent;
  border: none;
  color: var(--text-muted);
  font-family: 'JetBrains Mono', monospace;
  font-size: 10.5px;
  font-weight: 600;
  padding: 5px 11px;
  border-radius: 7px;
  cursor: pointer;
  transition: all 0.15s ease;
  display: inline-flex;
  align-items: center;
  gap: 5px;
}

.view-btn:hover {
  color: #fff;
  background: rgba(255, 255, 255, 0.08);
}

.view-btn.active {
  background: rgba(59, 130, 246, 0.25);
  border: 1px solid rgba(59, 130, 246, 0.45);
  color: #93c5fd;
  box-shadow: 0 0 10px rgba(59, 130, 246, 0.25);
}

.stage-specs-float {
  align-self: flex-end;
  background: rgba(5, 8, 16, 0.75);
  border: 1px solid rgba(255, 255, 255, 0.1);
  padding: 6px 13px;
  border-radius: 9px;
  font-family: 'JetBrains Mono', monospace;
  font-size: 10.5px;
  color: #fcd34d;
  letter-spacing: 0.04em;
  display: flex;
  align-items: center;
  gap: 8px;
}

.stage-specs-float .lens-dot {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: #fcd34d;
  box-shadow: 0 0 6px #fcd34d;
}

/* Bottom Showcase Headline & Pills */
.showcase-footer h2 {
  font-size: 25px;
  font-weight: 800;
  letter-spacing: -0.025em;
  color: #ffffff;
  line-height: 1.25;
  margin-bottom: 8px;
}

.showcase-footer p {
  color: var(--text-muted);
  font-size: 13.5px;
  line-height: 1.6;
  max-width: 440px;
}

.feature-pills {
  display: flex;
  gap: 8px;
  flex-wrap: wrap;
  margin-top: 16px;
}

.pill-item {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  font-size: 11px;
  font-weight: 600;
  color: #cbd5e1;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.08);
  padding: 5px 11px;
  border-radius: 8px;
  font-family: 'JetBrains Mono', monospace;
  transition: background 0.15s, border-color 0.15s;
}

.pill-item:hover {
  background: rgba(59, 130, 246, 0.15);
  border-color: rgba(59, 130, 246, 0.35);
  color: #93c5fd;
}

.pill-item svg {
  width: 13px;
  height: 13px;
  color: var(--primary);
}

/* ========================================================
   RIGHT: TACTILE CARD FORM
   ======================================================== */
.form-pane {
  padding: 42px 42px;
  display: flex;
  flex-direction: column;
  justify-content: center;
  position: relative;
  background: var(--surface-glass-card);
  border-left: 1px solid rgba(255, 255, 255, 0.05);
}

/* 3D Tactile Card */
.login-card-3d {
  position: relative;
  border-radius: 18px;
  padding: 4px;
  will-change: transform;
  transition: transform 0.12s ease-out;
}

/* Fast CSS Sheen */
.card-sheen {
  position: absolute;
  inset: -15px;
  border-radius: 20px;
  pointer-events: none;
  opacity: 0;
  transition: opacity 0.25s;
  background: radial-gradient(550px circle at var(--mouse-x, 50%) var(--mouse-y, 50%), rgba(255, 255, 255, 0.07), transparent 45%);
}

.form-pane:hover .card-sheen {
  opacity: 1;
}

.form-brand {
  display: flex;
  align-items: center;
  gap: 13px;
  margin-bottom: 22px;
}

.brand-icon-box {
  width: 44px;
  height: 44px;
  border-radius: 12px;
  background: linear-gradient(135deg, #3b82f6 0%, #1d4fd8 100%);
  display: grid;
  place-items: center;
  color: #fff;
  box-shadow: 0 8px 20px rgba(37, 99, 235, 0.38);
  flex-shrink: 0;
  border: 1px solid rgba(255, 255, 255, 0.2);
}

.brand-icon-box svg {
  width: 22px;
  height: 22px;
}

.brand-text b {
  display: block;
  font-size: 16.5px;
  font-weight: 800;
  color: #fff;
  letter-spacing: -0.015em;
}

.brand-text small {
  font-size: 11.5px;
  color: var(--text-muted);
  font-family: 'JetBrains Mono', monospace;
  letter-spacing: 0.05em;
}

.form-title {
  font-size: 23px;
  font-weight: 800;
  letter-spacing: -0.025em;
  color: #ffffff;
  margin-bottom: 6px;
}

.form-subtitle {
  color: var(--text-muted);
  font-size: 13.5px;
  margin-bottom: 22px;
}

/* Error Alert */
.alert-error {
  background: var(--danger-bg);
  border: 1px solid var(--danger-border);
  color: var(--danger-text);
  border-radius: 11px;
  padding: 12px 14px;
  margin-bottom: 20px;
  font-size: 13px;
  font-weight: 500;
  display: flex;
  align-items: center;
  gap: 10px;
  animation: shake 0.45s cubic-bezier(0.36, 0.07, 0.19, 0.97) both;
}

.alert-error svg {
  width: 17px;
  height: 17px;
  flex-shrink: 0;
  color: #ef4444;
}

@keyframes shake {
  10%, 90% { transform: translate3d(-1.5px, 0, 0); }
  20%, 80% { transform: translate3d(2.5px, 0, 0); }
  30%, 50%, 70% { transform: translate3d(-3.5px, 0, 0); }
  40%, 60% { transform: translate3d(3.5px, 0, 0); }
}

/* Form Fields */
.form-group {
  margin-bottom: 18px;
  position: relative;
}

.form-label {
  display: flex;
  align-items: center;
  justify-content: space-between;
  font-size: 11.5px;
  font-weight: 600;
  letter-spacing: 0.06em;
  color: #cbd5e1;
  margin-bottom: 8px;
  text-transform: uppercase;
  font-family: 'JetBrains Mono', monospace;
}

.caps-warning {
  display: none;
  font-size: 11px;
  color: var(--accent-amber);
  font-weight: 600;
  text-transform: none;
  font-family: 'Inter', sans-serif;
  align-items: center;
  gap: 4px;
}

.caps-warning.visible {
  display: inline-flex;
}

.input-container {
  position: relative;
  display: flex;
  align-items: center;
}

.input-icon {
  position: absolute;
  left: 14px;
  width: 18px;
  height: 18px;
  color: var(--text-dim);
  pointer-events: none;
  transition: color 0.2s;
}

.form-input {
  width: 100%;
  height: 48px;
  padding: 0 44px 0 44px;
  background: rgba(14, 20, 34, 0.85);
  border: 1px solid var(--surface-border);
  border-radius: 11px;
  color: #fff;
  font-family: inherit;
  font-size: 14px;
  outline: none;
  transition: border-color 0.15s, box-shadow 0.15s;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.25) inset;
}

.form-input::placeholder {
  color: var(--text-dim);
  font-size: 13.5px;
}

.form-input:hover {
  border-color: rgba(255, 255, 255, 0.18);
}

.form-input:focus {
  border-color: var(--primary);
  background: rgba(14, 20, 34, 0.98);
  box-shadow: 0 0 0 3px var(--primary-glow);
}

.form-input:focus + .input-icon,
.input-container:focus-within .input-icon {
  color: var(--primary);
}

/* Password Eye Toggle */
.btn-toggle-pw {
  position: absolute;
  right: 12px;
  background: transparent;
  border: none;
  color: var(--text-muted);
  cursor: pointer;
  padding: 6px;
  border-radius: 6px;
  display: grid;
  place-items: center;
  transition: color 0.15s, background 0.15s;
}

.btn-toggle-pw:hover {
  color: #fff;
  background: rgba(255, 255, 255, 0.08);
}

.btn-toggle-pw svg {
  width: 18px;
  height: 18px;
}

/* Submit Button */
.btn-submit {
  width: 100%;
  height: 50px;
  margin-top: 10px;
  background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
  border: 1px solid rgba(255, 255, 255, 0.2);
  border-radius: 11px;
  color: #ffffff;
  font-family: inherit;
  font-size: 14.5px;
  font-weight: 700;
  letter-spacing: 0.02em;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  box-shadow: 0 6px 18px rgba(37, 99, 235, 0.4);
  transition: all 0.18s ease;
  position: relative;
  overflow: hidden;
}

.btn-submit:hover {
  background: linear-gradient(135deg, #4f90f8 0%, #1d4fd8 100%);
  transform: translateY(-1.5px);
  box-shadow: 0 8px 24px rgba(37, 99, 235, 0.55);
}

.btn-submit:active {
  transform: translateY(1px);
  box-shadow: 0 3px 10px rgba(37, 99, 235, 0.3);
}

.btn-submit:disabled {
  opacity: 0.65;
  cursor: not-allowed;
  transform: none !important;
}

.btn-submit svg {
  width: 17px;
  height: 17px;
  transition: transform 0.2s;
}

.btn-submit:hover svg {
  transform: translateX(4px);
}

.btn-spinner {
  display: none;
  width: 18px;
  height: 18px;
  border: 2px solid rgba(255, 255, 255, 0.3);
  border-top-color: #fff;
  border-radius: 50%;
  animation: spin 0.65s linear infinite;
}

@keyframes spin {
  to { transform: rotate(360deg); }
}

.is-loading .btn-text,
.is-loading .btn-icon {
  display: none;
}
.is-loading .btn-spinner {
  display: inline-block;
}

/* Footer Links & Notes */
.form-footer {
  margin-top: 24px;
  padding-top: 18px;
  border-top: 1px solid var(--surface-border);
  display: flex;
  align-items: center;
  justify-content: space-between;
  flex-wrap: wrap;
  gap: 12px;
}

.link-kiosk {
  color: var(--text-muted);
  text-decoration: none;
  font-size: 12.5px;
  font-weight: 500;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  transition: color 0.15s;
}

.link-kiosk:hover {
  color: #fff;
}

.link-kiosk svg {
  width: 15px;
  height: 15px;
}

.security-badge {
  font-size: 11px;
  color: var(--text-dim);
  font-family: 'JetBrains Mono', monospace;
  letter-spacing: 0.05em;
  display: inline-flex;
  align-items: center;
  gap: 5px;
}

/* ========================================================
   RESPONSIVE BREAKPOINTS
   ======================================================== */
@media (max-width: 990px) {
  .auth-wrapper {
    grid-template-columns: 1fr;
    max-width: 480px;
    min-height: auto;
  }
  .showcase-pane {
    display: none;
  }
  .form-pane {
    padding: 38px 26px;
    border-left: none;
  }
}

@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after {
    animation-duration: 0.01ms !important;
    transition-duration: 0.01ms !important;
  }
}
</style>
</head>
<body>

  <!-- Fullscreen 3D Three.js WebGL Canvas -->
  <canvas id="webgl-canvas"></canvas>
  <div class="darkroom-ambient-glow" aria-hidden="true"></div>

  <!-- Main Studio Console Container -->
  <div class="auth-wrapper" id="authWrapper">

    <!-- ==============================================
         LEFT: 3D STUDIO SHOWCASE & TELEMETRY STAGE
         ============================================== -->
    <div class="showcase-pane">
      <div class="showcase-header">
        <div class="telemetry-tag">
          <span class="live-dot"></span>
          <span>STUDIO OS · v2.5</span>
        </div>
        <div class="status-pill">
          <span>60 FPS HARDWARE ACCELERATED</span>
        </div>
      </div>

      <!-- 3D Viewport with Camera Angle Switcher -->
      <div class="showcase-stage-viewport">
        <div class="stage-controls-hud">
          <button type="button" class="view-btn active" data-view="hero" id="btnViewHero">
            <span>🎥</span> Hero Studio
          </button>
          <button type="button" class="view-btn" data-view="macro" id="btnViewMacro">
            <span>🔍</span> Macro Lens
          </button>
          <button type="button" class="view-btn" data-view="top" id="btnViewTop">
            <span>📐</span> Top Stage
          </button>
        </div>

        <div class="stage-specs-float">
          <span class="lens-dot"></span>
          <span id="lensTelemetryText">50MM F/1.4 GM · NANO AR II</span>
        </div>
      </div>

      <!-- Bottom Headline & Feature Tags -->
      <div class="showcase-footer">
        <h2>The Creative Control Center.</h2>
        <p>Akses instrumen studio: konfigurasi template cetak, render Boomerang GIF motion, sinkronisasi kiosk booth, hingga rekonsiliasi order QRIS.</p>
        
        <div class="feature-pills">
          <span class="pill-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polygon points="10 8 16 12 10 16 10 8"/></svg>
            Boomerang GIF
          </span>
          <span class="pill-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
            Multi-Slot Engine
          </span>
          <span class="pill-item">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
            QRIS Auto-Verify
          </span>
        </div>
      </div>
    </div>


    <!-- ==============================================
         RIGHT: OPERATOR LOGIN FORM
         ============================================== -->
    <div class="form-pane" id="formPane">
      <div class="login-card-3d" id="loginCard">
        <div class="card-sheen" aria-hidden="true"></div>

        <div class="form-brand">
          <div class="brand-icon-box">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
              <circle cx="12" cy="13" r="4"/>
            </svg>
          </div>
          <div class="brand-text">
            <b>Photobooth Studio</b>
            <small>ADMINISTRATOR ACCESS</small>
          </div>
        </div>

        <h1 class="form-title">Operator Login</h1>
        <p class="form-subtitle">Masukkan kredensial otorisasi untuk membuka instrumen studio.</p>

        <?php if (!empty($error)): ?>
          <div class="alert-error" role="alert">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <span><?= htmlspecialchars($error) ?></span>
          </div>
        <?php endif; ?>

        <form method="post" id="loginForm" autocomplete="on">
          <?php if ($this->security->get_csrf_token_name()): ?>
            <input type="hidden" name="<?= $this->security->get_csrf_token_name() ?>" value="<?= $this->security->get_csrf_hash() ?>">
          <?php endif; ?>

          <!-- Username Field -->
          <div class="form-group">
            <label class="form-label" for="username">Operator Username</label>
            <div class="input-container">
              <input type="text"
                     name="username"
                     id="username"
                     class="form-input"
                     placeholder="Masukkan username (cth: admin)"
                     autocomplete="username"
                     autofocus
                     required>
              <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
              </svg>
            </div>
          </div>

          <!-- Password Field with CapsLock detection & Eye Toggle -->
          <div class="form-group">
            <div class="form-label">
              <label for="password">Security Password</label>
              <span class="caps-warning" id="capsWarning">
                <svg style="width:12px;height:12px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                  <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
                  <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                </svg>
                Caps Lock aktif
              </span>
            </div>

            <div class="input-container">
              <input type="password"
                     name="password"
                     id="password"
                     class="form-input"
                     placeholder="Masukkan password"
                     autocomplete="current-password"
                     required>
              <svg class="input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
              </svg>
              <button type="button" class="btn-toggle-pw" id="btnTogglePw" title="Lihat password" aria-label="Lihat password">
                <svg id="eyeOpen" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8z"/><circle cx="12" cy="12" r="3"/>
                </svg>
                <svg id="eyeClosed" style="display:none" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/>
                  <line x1="1" y1="1" x2="23" y2="23"/>
                </svg>
              </button>
            </div>
          </div>

          <!-- Submit Button -->
          <button type="submit" class="btn-submit" id="btnSubmit">
            <span class="btn-text">Masuk ke Dashboard</span>
            <svg class="btn-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
              <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
            </svg>
            <span class="btn-spinner" aria-hidden="true"></span>
          </button>
        </form>

        <!-- Bottom Footer -->
        <div class="form-footer">
          <a href="<?= base_url('../photobooth/') ?>" class="link-kiosk">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
            </svg>
            Buka Layar Kiosk Booth
          </a>
          <span class="security-badge">
            <svg style="width:13px;height:13px;color:#10b981" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5">
              <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
            </svg>
            ENCRYPTED CONSOLE
          </span>
        </div>
      </div>
    </div>

  </div>

  <!-- Three.js (Local build with CDN fallback) -->
  <script src="<?= base_url('assets/js/three.min.js') ?>"></script>
  <script>
  if (typeof THREE === 'undefined') {
    document.write('<script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/r128/three.min.js"><\/script>');
  }
  </script>

  <!-- High-Performance 60 FPS 3D WebGL Engine Script -->
  <script>
  (function() {
    // ========================================================
    // 1. UI HELPERS (Password, Caps, Loading)
    // ========================================================
    const pwInput = document.getElementById('password');
    const uInput = document.getElementById('username');
    const toggleBtn = document.getElementById('btnTogglePw');
    const eyeOpen = document.getElementById('eyeOpen');
    const eyeClosed = document.getElementById('eyeClosed');
    const capsWarning = document.getElementById('capsWarning');
    const form = document.getElementById('loginForm');
    const submitBtn = document.getElementById('btnSubmit');

    if (toggleBtn && pwInput) {
      toggleBtn.addEventListener('click', function(e) {
        e.preventDefault();
        const isPassword = pwInput.getAttribute('type') === 'password';
        pwInput.setAttribute('type', isPassword ? 'text' : 'password');
        eyeOpen.style.display = isPassword ? 'none' : 'block';
        eyeClosed.style.display = isPassword ? 'block' : 'none';
        toggleBtn.setAttribute('title', isPassword ? 'Sembunyikan password' : 'Lihat password');
      });
    }

    function checkCapsLock(e) {
      if (typeof e.getModifierState === 'function') {
        const isCaps = e.getModifierState('CapsLock');
        if (isCaps) {
          capsWarning.classList.add('visible');
        } else {
          capsWarning.classList.remove('visible');
        }
      }
    }
    if (pwInput) {
      pwInput.addEventListener('keydown', checkCapsLock);
      pwInput.addEventListener('keyup', checkCapsLock);
    }

    if (form && submitBtn) {
      form.addEventListener('submit', function() {
        submitBtn.classList.add('is-loading');
        submitBtn.disabled = true;
      });
    }

    // ========================================================
    // 2. LIGHTWEIGHT 3D TACTILE CARD TILT
    // ========================================================
    const card = document.getElementById('loginCard');
    const formPane = document.getElementById('formPane');
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (card && formPane && !reduceMotion) {
      let isCardHovered = false;
      formPane.addEventListener('mouseenter', () => { isCardHovered = true; });
      formPane.addEventListener('mousemove', function(e) {
        if (!isCardHovered) return;
        const rect = formPane.getBoundingClientRect();
        const x = (e.clientX - rect.left) / rect.width;
        const y = (e.clientY - rect.top) / rect.height;

        const tiltX = (y - 0.5) * -8;
        const tiltY = (x - 0.5) * 8;

        card.style.transform = `perspective(800px) rotateX(${tiltX.toFixed(2)}deg) rotateY(${tiltY.toFixed(2)}deg)`;
        card.style.setProperty('--mouse-x', `${(x * 100).toFixed(0)}%`);
        card.style.setProperty('--mouse-y', `${(y * 100).toFixed(0)}%`);
      });

      formPane.addEventListener('mouseleave', function() {
        isCardHovered = false;
        card.style.transform = 'perspective(800px) rotateX(0deg) rotateY(0deg)';
      });
    }

    // ========================================================
    // 3. ULTRA-FAST THREE.JS 3D ENGINE (OPTIMIZED)
    // ========================================================
    if (typeof THREE === 'undefined') return;

    const canvas = document.getElementById('webgl-canvas');
    if (!canvas) return;

    // Fast Renderer Setup:
    // - Cap pixel ratio to 1.25 (prevents 4K fill-rate lag on high-DPI screens)
    // - Disable shadows & transmission render-targets
    // - ACESFilmicToneMapping for rich photographic contrast
    const renderer = new THREE.WebGLRenderer({
      canvas: canvas,
      antialias: true,
      alpha: true,
      powerPreference: 'high-performance'
    });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.25));
    renderer.setSize(window.innerWidth, window.innerHeight);
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.15;

    const scene = new THREE.Scene();
    scene.fog = new THREE.FogExp2(0x050811, 0.038);

    const camera = new THREE.PerspectiveCamera(42, window.innerWidth / window.innerHeight, 0.1, 80);

    // Camera view presets
    const viewPresets = {
      hero:  { camPos: new THREE.Vector3(0, 0.2, 13.5),  target: new THREE.Vector3(0, 0, 0), text: '50MM F/1.4 GM · NANO AR II' },
      macro: { camPos: new THREE.Vector3(-2.8, 0.1, 5.2), target: new THREE.Vector3(-3.2, 0.05, 0.8), text: 'OPTICAL MACRO · APERTURE f/1.4' },
      top:   { camPos: new THREE.Vector3(0.5, 7.5, 11),  target: new THREE.Vector3(-1.0, -1.0, 0), text: 'STUDIO 3D STAGE · PERSPECTIVE' }
    };

    let currentCamTarget = viewPresets.hero.target.clone();
    let targetCamPos = viewPresets.hero.camPos.clone();
    camera.position.copy(targetCamPos);

    // ========================================================
    // 4. STREAMLINED STUDIO LIGHTING RIG (0 LAG)
    // ========================================================
    const ambientLight = new THREE.AmbientLight(0x0c152a, 2.0);
    scene.add(ambientLight);

    // Main Studio Spot / Key Light (tracks cursor)
    const keyLight = new THREE.PointLight(0xfffaea, 3.5, 26);
    keyLight.position.set(-3.5, 4.5, 8.5);
    scene.add(keyLight);

    // Studio Electric Rim Light
    const rimLight = new THREE.DirectionalLight(0x38bdf8, 2.4);
    rimLight.position.set(7, -4, -6);
    scene.add(rimLight);

    // Warm Studio Floor Bounce
    const floorBounce = new THREE.PointLight(0xf59e0b, 1.6, 20);
    floorBounce.position.set(-7, -4, 4);
    scene.add(floorBounce);

    // Master Group for 3D Assets
    const studioGroup = new THREE.Group();
    scene.add(studioGroup);

    // ========================================================
    // 5. STUDIO FLOOR GRID
    // ========================================================
    const gridHelper = new THREE.GridHelper(50, 36, 0x3b82f6, 0x1e293b);
    gridHelper.position.set(0, -3.2, 0);
    gridHelper.material.opacity = 0.42;
    gridHelper.material.transparent = true;
    gridHelper.material.depthWrite = false;
    studioGroup.add(gridHelper);

    // Glowing Circular Stage Ring
    const stageRingGeo = new THREE.RingGeometry(2.5, 2.58, 48);
    const stageRingMat = new THREE.MeshBasicMaterial({ color: 0x3b82f6, transparent: true, opacity: 0.35, side: THREE.DoubleSide });
    const stageRing = new THREE.Mesh(stageRingGeo, stageRingMat);
    stageRing.rotation.x = Math.PI / 2;
    stageRing.position.set(-3.4, -3.19, 0);
    studioGroup.add(stageRing);

    // ========================================================
    // 6. STUDIO OCTAGONAL SOFTBOX (BACKGROUND)
    // ========================================================
    const softboxGroup = new THREE.Group();
    softboxGroup.position.set(5.5, 2.8, -4.5);
    softboxGroup.rotation.set(0.3, -0.6, 0.2);
    studioGroup.add(softboxGroup);

    const softboxGeo = new THREE.CylinderGeometry(1.5, 1.8, 0.3, 8);
    const softboxMatFace = new THREE.MeshBasicMaterial({ color: 0xffffff });
    const softboxMatBack = new THREE.MeshStandardMaterial({ color: 0x0f172a, roughness: 0.8, metalness: 0.2 });
    const softbox = new THREE.Mesh(softboxGeo, [softboxMatBack, softboxMatFace, softboxMatBack]);
    softbox.rotation.x = Math.PI / 2;
    softboxGroup.add(softbox);

    const poleGeo = new THREE.CylinderGeometry(0.06, 0.06, 5, 8);
    const poleMat = new THREE.MeshStandardMaterial({ color: 0x334155, metalness: 0.8, roughness: 0.3 });
    const pole = new THREE.Mesh(poleGeo, poleMat);
    pole.position.set(0, -2.5, -0.2);
    softboxGroup.add(pole);

    // ========================================================
    // 7. HERO 3D STUDIO CAMERA & CINEMA LENS (OPTIMIZED)
    // ========================================================
    const cameraRig = new THREE.Group();
    cameraRig.position.set(-3.4, 0.15, 0);
    studioGroup.add(cameraRig);

    // A. Camera Body
    const bodyGeo = new THREE.BoxGeometry(2.8, 1.8, 1.05);
    const bodyMat = new THREE.MeshStandardMaterial({
      color: 0x111622,
      roughness: 0.35,
      metalness: 0.82
    });
    const camBody = new THREE.Mesh(bodyGeo, bodyMat);
    cameraRig.add(camBody);

    // Grip Bump
    const gripGeo = new THREE.BoxGeometry(0.65, 1.65, 0.42);
    const gripMat = new THREE.MeshStandardMaterial({ color: 0x0a0d14, roughness: 0.8, metalness: 0.15 });
    const camGrip = new THREE.Mesh(gripGeo, gripMat);
    camGrip.position.set(1.1, -0.05, 0.6);
    cameraRig.add(camGrip);

    // Viewfinder Prism
    const prismGeo = new THREE.CylinderGeometry(0.65, 0.95, 0.5, 4);
    const prismMat = new THREE.MeshStandardMaterial({ color: 0x111622, metalness: 0.85, roughness: 0.25 });
    const prism = new THREE.Mesh(prismGeo, prismMat);
    prism.rotation.y = Math.PI / 4;
    prism.position.set(-0.15, 1.12, 0);
    cameraRig.add(prism);

    // Dial & Shutter Button
    const dial1Geo = new THREE.CylinderGeometry(0.32, 0.32, 0.22, 16);
    const dialMat = new THREE.MeshStandardMaterial({ color: 0x1e293b, metalness: 0.9, roughness: 0.3 });
    const dial1 = new THREE.Mesh(dial1Geo, dialMat);
    dial1.position.set(-0.95, 0.98, 0);
    cameraRig.add(dial1);

    const shutterGeo = new THREE.CylinderGeometry(0.2, 0.22, 0.18, 16);
    const shutterMat = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, metalness: 0.95, roughness: 0.15 });
    const shutterBtn = new THREE.Mesh(shutterGeo, shutterMat);
    shutterBtn.position.set(1.05, 0.98, 0.25);
    cameraRig.add(shutterBtn);

    // Front Red Tally LED
    const tallyGeo = new THREE.SphereGeometry(0.08, 12, 12);
    const tallyMat = new THREE.MeshBasicMaterial({ color: 0xef4444 });
    const tallyLED = new THREE.Mesh(tallyGeo, tallyMat);
    tallyLED.position.set(0.68, 0.65, 0.56);
    cameraRig.add(tallyLED);

    // B. Cinema Prime Lens Assembly
    const lensAssembly = new THREE.Group();
    lensAssembly.position.set(-0.15, 0.05, 0.55);
    cameraRig.add(lensAssembly);

    // 1. Mount Flange
    const mountFlangeGeo = new THREE.CylinderGeometry(1.26, 1.26, 0.16, 24);
    const mountFlangeMat = new THREE.MeshStandardMaterial({ color: 0x94a3b8, metalness: 0.96, roughness: 0.18 });
    const mountFlange = new THREE.Mesh(mountFlangeGeo, mountFlangeMat);
    mountFlange.rotation.x = Math.PI / 2;
    mountFlange.position.z = 0.08;
    lensAssembly.add(mountFlange);

    // 2. Base Anodized Barrel
    const barrelBaseGeo = new THREE.CylinderGeometry(1.22, 1.24, 0.65, 24);
    const barrelMat = new THREE.MeshStandardMaterial({ color: 0x111624, metalness: 0.88, roughness: 0.28 });
    const barrelBase = new THREE.Mesh(barrelBaseGeo, barrelMat);
    barrelBase.rotation.x = Math.PI / 2;
    barrelBase.position.z = 0.45;
    lensAssembly.add(barrelBase);

    // 3. Focus Ring
    const focusRingGeo = new THREE.CylinderGeometry(1.26, 1.26, 0.5, 32);
    const focusRingMat = new THREE.MeshStandardMaterial({ color: 0x0a0d14, metalness: 0.95, roughness: 0.42 });
    const focusRing = new THREE.Mesh(focusRingGeo, focusRingMat);
    focusRing.rotation.x = Math.PI / 2;
    focusRing.position.z = 0.98;
    lensAssembly.add(focusRing);

    // 4. Front Stepped Bezel
    const frontBezelGeo = new THREE.CylinderGeometry(1.3, 1.25, 0.7, 32);
    const frontBezel = new THREE.Mesh(frontBezelGeo, barrelMat);
    frontBezel.rotation.x = Math.PI / 2;
    frontBezel.position.z = 1.55;
    lensAssembly.add(frontBezel);

    // 5. Front Bezel Face Ring with Marking Texture
    function createLensFaceTexture() {
      const c = document.createElement('canvas');
      c.width = 256; c.height = 256;
      const ctx = c.getContext('2d');

      ctx.fillStyle = '#0a0d14';
      ctx.fillRect(0, 0, 256, 256);

      ctx.strokeStyle = '#1e293b';
      ctx.lineWidth = 3;
      ctx.beginPath();
      ctx.arc(128, 128, 110, 0, Math.PI * 2);
      ctx.stroke();

      ctx.fillStyle = '#cbd5e1';
      ctx.font = 'bold 12px "JetBrains Mono", monospace';
      ctx.textAlign = 'center';
      ctx.textBaseline = 'middle';

      ctx.save();
      ctx.translate(128, 128);
      ctx.fillText('PHOTOBOOTH STUDIO · 50MM F/1.4', 0, -102);
      ctx.fillText('NANO AR COATING II · Ø 72MM', 0, 102);
      ctx.restore();

      return new THREE.CanvasTexture(c);
    }

    const faceRingGeo = new THREE.RingGeometry(0.85, 1.28, 32);
    const faceRingMat = new THREE.MeshStandardMaterial({
      map: createLensFaceTexture(),
      roughness: 0.35,
      metalness: 0.8,
      side: THREE.DoubleSide
    });
    const faceRing = new THREE.Mesh(faceRingGeo, faceRingMat);
    faceRing.position.z = 1.91;
    lensAssembly.add(faceRing);

    // 6. Internal Iris
    const irisGeo = new THREE.RingGeometry(0.45, 0.85, 8);
    const irisMat = new THREE.MeshStandardMaterial({ color: 0x05070d, roughness: 0.6, metalness: 0.5, side: THREE.DoubleSide });
    const iris = new THREE.Mesh(irisGeo, irisMat);
    iris.position.z = 1.25;
    lensAssembly.add(iris);

    // 7. HIGH-PERFORMANCE OPTICAL GLASS (Zero Transmission Lag!)
    // Using glossy MeshStandardMaterial with high specular sheen instead of heavy physical transmission
    const glassGeo = new THREE.SphereGeometry(1.0, 24, 14, 0, Math.PI * 2, 0, Math.PI * 0.35);
    const glassMat = new THREE.MeshStandardMaterial({
      color: 0x2563eb,
      roughness: 0.08,
      metalness: 0.85,
      opacity: 0.7,
      transparent: true,
      side: THREE.DoubleSide
    });
    const glass = new THREE.Mesh(glassGeo, glassMat);
    glass.rotation.x = Math.PI / 2;
    glass.position.z = 1.48;
    lensAssembly.add(glass);

    // ========================================================
    // 8. 3D FLOATING PHOTOBOOTH FILM STRIPS (OPTIMIZED)
    // ========================================================
    function createFilmStripTexture(titleText, frameNum) {
      const c = document.createElement('canvas');
      c.width = 256;
      c.height = 512;
      const ctx = c.getContext('2d');

      ctx.fillStyle = '#ffffff';
      ctx.fillRect(0, 0, 256, 512);

      // Sprocket Perforations
      ctx.fillStyle = '#0a0d14';
      for (let y = 14; y < 500; y += 28) {
        ctx.fillRect(8, y, 9, 15);
        ctx.fillRect(239, y, 9, 15);
      }

      // 3 Frames
      const frames = [
        { y: 26, c1: '#1e3a8a', c2: '#0f172a', label: 'FRAME #01' },
        { y: 175, c1: '#2563eb', c2: '#1d4ed8', label: 'BURST MOTION' },
        { y: 324, c1: '#f59e0b', c2: '#b45309', label: 'BOOMERANG' }
      ];

      frames.forEach((f, i) => {
        ctx.fillStyle = '#0f172a';
        ctx.fillRect(24, f.y, 208, 130);

        const grad = ctx.createLinearGradient(26, f.y, 230, f.y + 130);
        grad.addColorStop(0, f.c1);
        grad.addColorStop(1, f.c2);
        ctx.fillStyle = grad;
        ctx.fillRect(26, f.y + 2, 204, 126);

        ctx.fillStyle = 'rgba(255, 255, 255, 0.9)';
        ctx.font = 'bold 13px "JetBrains Mono", monospace';
        ctx.fillText(f.label, 36, f.y + 36);

        ctx.fillStyle = 'rgba(255, 255, 255, 0.45)';
        ctx.font = '11px "JetBrains Mono", monospace';
        ctx.fillText(`ISO 400 · 0${i + 1}`, 36, f.y + 58);
      });

      // Bottom Branding
      ctx.fillStyle = '#475569';
      ctx.font = 'bold 12px "JetBrains Mono", monospace';
      ctx.textAlign = 'center';
      ctx.fillText(`PHOTOBOOTH · ${titleText}`, 128, 480);
      ctx.fillText(`NO. ${frameNum} / ARCHIVE`, 128, 498);

      return new THREE.CanvasTexture(c);
    }

    const filmConfigs = [
      { x: -0.6, y: 1.2, z: 2.2, rotX: -0.18, rotY: 0.38, rotZ: 0.14, title: 'SESSION LIVE', num: '24' },
      { x: 5.2,  y: -0.8, z: -1.5, rotX: 0.16, rotY: -0.45, rotZ: -0.15, title: 'KODAK PORTRA', num: '16' },
      { x: -6.2, y: -1.8, z: 0.8,  rotX: 0.22, rotY: 0.52,  rotZ: 0.22, title: 'STRIP BURST', num: '08' }
    ];

    const strips = [];
    filmConfigs.forEach((cfg) => {
      const tex = createFilmStripTexture(cfg.title, cfg.num);
      tex.anisotropy = 2;
      // Lightweight 6x6 geometry (fast!)
      const stripGeo = new THREE.PlaneGeometry(2.2, 4.4, 6, 6);

      const pos = stripGeo.attributes.position;
      for (let i = 0; i < pos.count; i++) {
        const py = pos.getY(i);
        pos.setZ(i, Math.sin(py * 0.8) * 0.2);
      }
      stripGeo.computeVertexNormals();

      const stripMat = new THREE.MeshStandardMaterial({
        map: tex,
        roughness: 0.35,
        metalness: 0.05,
        side: THREE.DoubleSide
      });

      const mesh = new THREE.Mesh(stripGeo, stripMat);
      mesh.position.set(cfg.x, cfg.y, cfg.z);
      mesh.rotation.set(cfg.rotX, cfg.rotY, cfg.rotZ);
      studioGroup.add(mesh);

      strips.push({
        mesh,
        baseY: cfg.y,
        baseRotY: cfg.rotY,
        baseRotX: cfg.rotX,
        floatSpeed: 0.8 + Math.random() * 0.4
      });
    });

    // ========================================================
    // 9. LIGHTWEIGHT BOKEH PARTICLES (60 COUNT)
    // ========================================================
    const particleCount = 60;
    const particleGeo = new THREE.BufferGeometry();
    const particlePos = new Float32Array(particleCount * 3);

    for (let i = 0; i < particleCount; i++) {
      particlePos[i * 3]     = (Math.random() - 0.5) * 26;
      particlePos[i * 3 + 1] = (Math.random() - 0.5) * 18;
      particlePos[i * 3 + 2] = (Math.random() - 0.5) * 14;
    }

    particleGeo.setAttribute('position', new THREE.BufferAttribute(particlePos, 3));

    const bCanvas = document.createElement('canvas');
    bCanvas.width = 32; bCanvas.height = 32;
    const bCtx = bCanvas.getContext('2d');
    const bGrad = bCtx.createRadialGradient(16, 16, 0, 16, 16, 16);
    bGrad.addColorStop(0, 'rgba(255, 255, 255, 0.9)');
    bGrad.addColorStop(0.4, 'rgba(147, 197, 253, 0.5)');
    bGrad.addColorStop(1, 'rgba(59, 130, 246, 0)');
    bCtx.fillStyle = bGrad;
    bCtx.fillRect(0, 0, 32, 32);
    const bokehTex = new THREE.CanvasTexture(bCanvas);

    const particleMat = new THREE.PointsMaterial({
      size: 0.3,
      map: bokehTex,
      transparent: true,
      opacity: 0.5,
      blending: THREE.AdditiveBlending,
      depthWrite: false
    });

    const particles = new THREE.Points(particleGeo, particleMat);
    scene.add(particles);

    // ========================================================
    // 10. MOUSE PARALLAX & CAMERA INTERPOLATION
    // ========================================================
    let mouseX = 0, mouseY = 0;
    let targetParallaxX = 0, targetParallaxY = 0;

    window.addEventListener('mousemove', function(e) {
      mouseX = (e.clientX / window.innerWidth) * 2 - 1;
      mouseY = -(e.clientY / window.innerHeight) * 2 + 1;

      targetParallaxX = mouseX * 1.2;
      targetParallaxY = mouseY * 0.7;

      keyLight.position.x = -3.5 + mouseX * 4.0;
      keyLight.position.y = 4.5 + mouseY * 3.0;
    }, { passive: true });

    // View Switcher Buttons
    const viewBtns = document.querySelectorAll('.view-btn');
    const telemetryText = document.getElementById('lensTelemetryText');

    viewBtns.forEach(btn => {
      btn.addEventListener('click', function() {
        const viewName = this.getAttribute('data-view');
        if (!viewPresets[viewName]) return;

        viewBtns.forEach(b => b.classList.remove('active'));
        this.classList.add('active');

        targetCamPos.copy(viewPresets[viewName].camPos);
        currentCamTarget.copy(viewPresets[viewName].target);
        if (telemetryText) telemetryText.textContent = viewPresets[viewName].text;
      });
    });

    // Interactive Shutter Hover
    if (submitBtn) {
      submitBtn.addEventListener('mouseenter', function() {
        shutterBtn.position.y = 0.88;
        tallyMat.color.setHex(0x22c55e);
      });

      submitBtn.addEventListener('mouseleave', function() {
        shutterBtn.position.y = 0.98;
        tallyMat.color.setHex(0xef4444);
      });
    }

    // Input Typing Rack-Focus
    function onInputTyping() {
      focusRing.rotation.z += 0.2;
    }
    if (uInput) uInput.addEventListener('input', onInputTyping, { passive: true });
    if (pwInput) pwInput.addEventListener('input', onInputTyping, { passive: true });

    // Resize Handler
    window.addEventListener('resize', function() {
      camera.aspect = window.innerWidth / window.innerHeight;
      camera.updateProjectionMatrix();
      renderer.setSize(window.innerWidth, window.innerHeight);
    });

    // ========================================================
    // 11. LOCKED 60 FPS RENDER LOOP
    // ========================================================
    const clock = new THREE.Clock();

    function animate() {
      requestAnimationFrame(animate);

      const elapsedTime = clock.getElapsedTime();

      // Smooth Camera Lerp
      camera.position.x += (targetCamPos.x + targetParallaxX - camera.position.x) * 0.05;
      camera.position.y += (targetCamPos.y + targetParallaxY - camera.position.y) * 0.05;
      camera.position.z += (targetCamPos.z - camera.position.z) * 0.05;
      camera.lookAt(currentCamTarget);

      // Camera Idle Animation
      if (!reduceMotion) {
        cameraRig.rotation.y = 0.22 + Math.sin(elapsedTime * 0.7) * 0.05 + mouseX * 0.2;
        cameraRig.rotation.x = -0.08 + Math.cos(elapsedTime * 0.5) * 0.03 - mouseY * 0.15;
        cameraRig.position.y = 0.15 + Math.sin(elapsedTime * 1.1) * 0.06;

        // Film Strips Float
        for (let i = 0; i < strips.length; i++) {
          const item = strips[i];
          item.mesh.position.y = item.baseY + Math.sin(elapsedTime * item.floatSpeed + i) * 0.18;
          item.mesh.rotation.y = item.baseRotY + Math.sin(elapsedTime * 0.5 + i) * 0.06 + mouseX * 0.1;
        }

        // Drift Bokeh Particles
        particles.rotation.y = elapsedTime * 0.015;
      }

      renderer.render(scene, camera);
    }

    animate();
  })();
  </script>
</body>
</html>
