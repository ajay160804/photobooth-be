
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* ---------- icon helper ---------- */
if (!function_exists('dash_icon')) {
    function dash_icon($name) {
        $p = [
            'grid'     => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
            'image'    => '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/>',
            'card'     => '<rect x="2" y="5" width="20" height="14" rx="2"/><path d="M2 10h20"/>',
            'folder'   => '<path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
            'receipt'  => '<path d="M6 2h12v20l-3-2-3 2-3-2-3 2z"/><path d="M9 7h6M9 11h6"/>',
            'plus'     => '<path d="M12 5v14M5 12h14"/>',
            'trend'    => '<path d="M3 17l6-6 4 4 8-8"/><path d="M15 7h6v6"/>',
            'box'      => '<path d="M21 8l-9-5-9 5v8l9 5 9-5z"/><path d="M3 8l9 5 9-5M12 13v8"/>',
            'bolt'     => '<path d="M13 2L4 14h7l-1 8 9-12h-7z"/>',
            'logout'   => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/>',
            'check'    => '<path d="M20 6L9 17l-5-5"/>',
            'sticker'  => '<circle cx="12" cy="12" r="9"/><path d="M8 14s1.5 2 4 2 4-2 4-2"/><path d="M9 9h.01M15 9h.01"/>',
            'effects'  => '<path d="m12 3 1.9 5.8L20 11l-6.1 2.2L12 19l-1.9-5.8L4 11l6.1-2.2L12 3Z"/><path d="m19 14 1.2 2.8L23 18l-2.8 1.2L19 22l-1.2-2.8L15 18l2.8-1.2L19 14Z"/>',
            'film'     => '<rect x="2" y="2" width="20" height="20" rx="2.18" ry="2.18"/><line x1="7" y1="2" x2="7" y2="22"/><line x1="17" y1="2" x2="17" y2="22"/><line x1="2" y1="12" x2="22" y2="12"/><line x1="2" y1="7" x2="7" y2="7"/><line x1="2" y1="17" x2="7" y2="17"/><line x1="17" y1="17" x2="22" y2="17"/><line x1="17" y1="7" x2="22" y2="7"/>',
            'ticket'   => '<path d="M2 9a3 3 0 0 1 0 6v2a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2v-2a3 3 0 0 1 0-6V7a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2z"/><line x1="13" y1="5" x2="13" y2="19" stroke-dasharray="2 2"/>',
            'external' => '<path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/>',
            'sun'      => '<circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>',
            'moon'     => '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>'
        ];
        return '<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">' . ($p[$name] ?? '') . '</svg>';
    }
}

$adminName = $this->session->userdata('admin_username') ?: 'Admin';

/* Auto Detect Active Menu */
if (!isset($nav_active)) {
    $uri = strtolower(uri_string());
    if (preg_match('#admin/dashboard#', $uri))                      $nav_active = 'dashboard';
    elseif (preg_match('#admin/orders|update_order_status#', $uri)) $nav_active = 'orders';
    elseif (strpos($uri, 'adminpayments') !== false)                $nav_active = 'payments';
    elseif (strpos($uri, 'adminstickers') !== false)                $nav_active = 'stickers';
    elseif (strpos($uri, 'admin_boomerang') !== false)             $nav_active = 'boomerang';
    elseif (strpos($uri, 'admin_event') !== false)                 $nav_active = 'event';
    elseif (strpos($uri, 'photos') !== false)                       $nav_active = 'gallery';
    elseif (strpos($uri, 'admin_effects') !== false)                $nav_active = 'effects';
    elseif (preg_match('#admin/add($|/)#', $uri))                   $nav_active = 'add';
    elseif (preg_match('#admin/(templates|edit)#', $uri))           $nav_active = 'templates';
    else                                                            $nav_active = 'dashboard';
}

/* Template Count */
$navTotal = null;
if (isset($this->Templates_model) && method_exists($this->Templates_model, 'getAll')) {
    $navTotal = count($this->Templates_model->getAll());
}
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= isset($page_title) ? htmlspecialchars($page_title) . ' | Photobooth Studio' : 'Console | Photobooth Studio' ?></title>
<link rel="icon" type="image/svg+xml" href="<?= base_url('assets/images/camera-icon.svg') ?>">
<link rel="icon" href="<?= base_url('favicon.ico') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
<!-- Fonts for template editor -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&family=Playfair+Display:wght@400;700&family=Dancing+Script:wght@600;700&family=Bebas+Neue&family=Oswald:wght@400;600&family=Pacifico&family=Montserrat:wght@400;600;800&family=Caveat:wght@600;700&family=Roboto+Mono:wght@500&family=Great+Vibes&display=swap" rel="stylesheet">
<!-- Chart.js for Analytics -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<!-- Immediate Theme Bootstrap (Prevents White/Dark Flash) -->
<script>
(function() {
  const savedTheme = localStorage.getItem('studio_theme') || 'dark';
  document.documentElement.setAttribute('data-theme', savedTheme);
})();
</script>

<style>
/* ========================================================
   THEME DESIGN SYSTEM (DARK & LIGHT TOKENS)
   ======================================================== */
:root {
  /* DARK THEME (DEFAULT) */
  --bg-deep: #070913;
  --bg-canvas: #090e1c;
  --sidebar-bg: #0b1122;
  --sidebar-border: rgba(255, 255, 255, 0.07);
  --card-surface: #0e1629;
  --card-hover: #121c33;
  --line: rgba(255, 255, 255, 0.08);
  --line-strong: rgba(255, 255, 255, 0.14);

  /* Typography */
  --text-main: #f8fafc;
  --text-secondary: #94a3b8;
  --text-muted: #64748b;
  --text-dim: #475569;

  /* Accents */
  --blue: #3b82f6;
  --blue-hover: #2563eb;
  --blue-glow: rgba(59, 130, 246, 0.25);
  --cyan: #06b6d4;
  --cyan-glow: rgba(6, 182, 212, 0.25);
  --amber: #f59e0b;
  --amber-glow: rgba(245, 158, 11, 0.22);
  --emerald: #10b981;
  --emerald-glow: rgba(16, 185, 129, 0.22);
  --rose: #ef4444;
  --purple: #8b5cf6;

  /* Legacy Aliases */
  --bg: var(--bg-deep);
  --card: var(--card-surface);
  --card-bg: var(--card-surface);
  --card-border: var(--line);
  --text: var(--text-main);
  --muted: var(--text-muted);
  --primary: var(--blue);
  --primary-light: #60a5fa;
  --primary-dark: #1d4fd8;
  --cyan-light: var(--cyan);
  --gradient-primary: linear-gradient(135deg, #3b82f6 0%, #1d4fd8 100%);
  --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.4);
  --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.45);
  --shadow-lg: 0 12px 32px rgba(0, 0, 0, 0.6);
  --radius-sm: 6px;
  --radius-md: 8px;
  --radius-lg: 12px;
  --radius-xl: 16px;
}

/* ========================================================
   LIGHT THEME OVERRIDES (CRISP & CLEAN STUDIO LIGHT)
   ======================================================== */
[data-theme="light"] {
  --bg-deep: #f1f5f9;
  --bg-canvas: #ffffff;
  --sidebar-bg: #ffffff;
  --sidebar-border: #e2e8f0;
  --card-surface: #ffffff;
  --card-hover: #f8fafc;
  --line: #e2e8f0;
  --line-strong: #cbd5e1;

  /* Typography */
  --text-main: #0f172a;
  --text-secondary: #475569;
  --text-muted: #64748b;
  --text-dim: #94a3b8;

  /* Accents */
  --blue: #2563eb;
  --blue-hover: #1d4fd8;
  --blue-glow: rgba(37, 99, 235, 0.15);
  --cyan: #0891b2;
  --amber: #d97706;
  --emerald: #059669;
  --rose: #dc2626;
  --purple: #7c3aed;

  /* Legacy Aliases */
  --bg: var(--bg-deep);
  --card: var(--card-surface);
  --card-bg: var(--card-surface);
  --card-border: var(--line);
  --text: var(--text-main);
  --muted: var(--text-muted);
  --primary: var(--blue);
  --primary-light: #3b82f6;
  --primary-dark: #1e40af;
  --cyan-light: var(--cyan);
  --gradient-primary: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
  --shadow-sm: 0 1px 2px rgba(0, 0, 0, 0.05);
  --shadow-md: 0 4px 12px rgba(0, 0, 0, 0.05);
  --shadow-lg: 0 10px 28px rgba(0, 0, 0, 0.08);
}

* { box-sizing: border-box; margin: 0; padding: 0; }
html, body { min-height: 100vh; }
body {
  background: var(--bg-deep);
  color: var(--text-main);
  font-family: 'Inter', system-ui, -apple-system, sans-serif;
  font-size: 13.5px;
  line-height: 1.5;
  -webkit-font-smoothing: antialiased;
  transition: background-color 0.2s ease, color 0.2s ease;
}

a { color: inherit; text-decoration: none; }
.ic { width: 17px; height: 17px; flex-shrink: 0; }
.num { font-family: 'JetBrains Mono', monospace; font-weight: 600; letter-spacing: -0.015em; }

/* Custom Scrollbar */
::-webkit-scrollbar { width: 7px; height: 7px; }
::-webkit-scrollbar-track { background: var(--bg-deep); }
::-webkit-scrollbar-thumb { background: rgba(100, 116, 139, 0.25); border-radius: 99px; }
::-webkit-scrollbar-thumb:hover { background: rgba(100, 116, 139, 0.45); }

/* ========================================================
   MASTER STUDIO SIDEBAR
   ======================================================== */
.sidebar {
  position: fixed;
  inset: 0 auto 0 0;
  width: 260px;
  background: var(--sidebar-bg);
  border-right: 1px solid var(--sidebar-border);
  color: var(--text-secondary);
  display: flex;
  flex-direction: column;
  padding: 20px 14px;
  overflow-y: auto;
  z-index: 50;
  box-shadow: 4px 0 24px rgba(0, 0, 0, 0.05);
  transition: background 0.2s, border-color 0.2s;
}

/* Brand Box */
.brand {
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 4px 6px 18px;
  border-bottom: 1px solid var(--line);
  margin-bottom: 12px;
}

.brand-mark {
  width: 38px;
  height: 38px;
  border-radius: 11px;
  background: linear-gradient(135deg, #3b82f6 0%, #1d4fd8 100%);
  display: grid;
  place-items: center;
  color: #fff;
  box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
  border: 1px solid rgba(255, 255, 255, 0.2);
  flex-shrink: 0;
}

.brand-mark svg { width: 20px; height: 20px; }

.brand-text b {
  display: block;
  color: var(--text-main);
  font-size: 15px;
  font-weight: 700;
  letter-spacing: -0.015em;
  line-height: 1.2;
}

.brand-text small {
  font-size: 10px;
  color: var(--text-muted);
  font-family: 'JetBrains Mono', monospace;
  letter-spacing: 0.06em;
  text-transform: uppercase;
}

/* Live Studio Telemetry Pill */
.booth-status-banner {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 6px 10px;
  margin: 0 4px 14px;
  background: rgba(16, 185, 129, 0.08);
  border: 1px solid rgba(16, 185, 129, 0.22);
  border-radius: 8px;
  font-size: 11px;
  font-family: 'JetBrains Mono', monospace;
  color: var(--emerald);
}

.status-dot-pulse {
  width: 6px;
  height: 6px;
  border-radius: 50%;
  background: var(--emerald);
  box-shadow: 0 0 8px var(--emerald);
  display: inline-block;
  animation: pulse-dot 1.8s infinite;
}

@keyframes pulse-dot {
  0%, 100% { opacity: 1; transform: scale(1); }
  50% { opacity: 0.4; transform: scale(1.25); }
}

/* Nav Menu Categories */
.nav-group-title {
  font-size: 10px;
  font-weight: 700;
  color: var(--text-dim);
  padding: 12px 10px 4px;
  letter-spacing: 0.08em;
  text-transform: uppercase;
  font-family: 'JetBrains Mono', monospace;
}

.nav a {
  display: flex;
  align-items: center;
  gap: 11px;
  padding: 8px 11px;
  margin: 2px 0;
  border-radius: 8px;
  font-weight: 500;
  font-size: 13px;
  color: var(--text-secondary);
  transition: all 0.15s ease;
  position: relative;
}

.nav a:hover {
  background: rgba(100, 116, 139, 0.08);
  color: var(--text-main);
}

.nav a.active {
  background: rgba(59, 130, 246, 0.12);
  color: var(--blue);
  font-weight: 600;
  border: 1px solid rgba(59, 130, 246, 0.25);
}

.nav a.active svg {
  color: var(--blue);
}

.nav .pill {
  margin-left: auto;
  font-size: 10.5px;
  font-weight: 700;
  font-family: 'JetBrains Mono', monospace;
  background: rgba(100, 116, 139, 0.12);
  color: var(--text-secondary);
  padding: 1px 7px;
  border-radius: 99px;
  border: 1px solid var(--line);
}

.nav a.active .pill {
  background: rgba(59, 130, 246, 0.2);
  color: var(--blue);
  border-color: rgba(59, 130, 246, 0.3);
}

.nav .pill.pill-cyan {
  background: rgba(6, 182, 212, 0.15);
  color: var(--cyan);
  border-color: rgba(6, 182, 212, 0.3);
}

/* Quick Kiosk Launch Button */
.kiosk-quick-btn {
  margin: 16px 4px 8px;
  padding: 9px 12px;
  background: linear-gradient(135deg, rgba(59, 130, 246, 0.12) 0%, rgba(37, 99, 235, 0.18) 100%);
  border: 1px solid rgba(59, 130, 246, 0.3);
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  color: var(--blue);
  font-size: 12px;
  font-weight: 600;
  transition: all 0.2s;
}

.kiosk-quick-btn:hover {
  background: linear-gradient(135deg, rgba(59, 130, 246, 0.22) 0%, rgba(37, 99, 235, 0.3) 100%);
  border-color: rgba(59, 130, 246, 0.5);
  transform: translateY(-1px);
  box-shadow: 0 4px 14px rgba(59, 130, 246, 0.2);
}

/* Theme Switcher Row in Sidebar */
.theme-switch-box {
  margin: 8px 4px 12px;
  padding: 8px 12px;
  border-radius: 10px;
  background: rgba(100, 116, 139, 0.07);
  border: 1px solid var(--line);
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.theme-mode-text {
  display: flex;
  align-items: center;
  gap: 8px;
  font-size: 12px;
  font-weight: 600;
  color: var(--text-secondary);
}

.theme-icon-slot {
  display: grid;
  place-items: center;
  color: var(--amber);
}

.theme-toggle-switch {
  width: 44px;
  height: 24px;
  border-radius: 99px;
  background: rgba(100, 116, 139, 0.25);
  border: 1px solid var(--line-strong);
  position: relative;
  cursor: pointer;
  outline: none;
  transition: background 0.2s;
}

.theme-toggle-switch .toggle-thumb {
  position: absolute;
  top: 2px;
  left: 2px;
  width: 18px;
  height: 18px;
  border-radius: 50%;
  background: #ffffff;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.3);
  transition: transform 0.25s cubic-bezier(0.16, 1, 0.3, 1), background 0.2s;
}

.theme-toggle-switch.is-light {
  background: var(--blue);
  border-color: var(--blue);
}

.theme-toggle-switch.is-light .toggle-thumb {
  transform: translateX(20px);
}

/* Sidebar User Footer */
.side-user {
  margin-top: auto;
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 14px 6px 0;
  border-top: 1px solid var(--line);
}

.avatar {
  width: 34px;
  height: 34px;
  border-radius: 10px;
  background: linear-gradient(135deg, #3b82f6 0%, #1d4fd8 100%);
  color: #fff;
  display: grid;
  place-items: center;
  font-weight: 700;
  font-size: 13px;
  box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25);
  border: 1px solid rgba(255, 255, 255, 0.2);
  flex-shrink: 0;
}

.side-user-info b {
  display: block;
  color: var(--text-main);
  font-size: 13px;
  line-height: 1.2;
}

.side-user-info small {
  font-size: 11px;
  color: var(--text-muted);
  font-family: 'JetBrains Mono', monospace;
}

.side-user .out {
  margin-left: auto;
  color: var(--text-muted);
  padding: 7px;
  border-radius: 8px;
  display: grid;
  place-items: center;
  transition: all 0.15s;
}

.side-user .out:hover {
  background: rgba(239, 68, 68, 0.15);
  color: var(--rose);
}

/* ========================================================
   MASTER MAIN CONTENT CONTAINER
   ======================================================== */
.main {
  margin-left: 260px;
  padding: 28px 36px 48px;
  min-height: 100vh;
  background: var(--bg-deep);
  transition: background 0.2s ease;
}

/* Topbar Header */
.topbar, .head {
  display: flex;
  align-items: flex-end;
  justify-content: space-between;
  gap: 16px;
  flex-wrap: wrap;
  margin-bottom: 24px;
  padding-bottom: 18px;
  border-bottom: 1px solid var(--line);
}

.page-header h1, .head h1 {
  font-size: 23px;
  font-weight: 800;
  letter-spacing: -0.025em;
  color: var(--text-main);
  display: flex;
  align-items: center;
  gap: 10px;
}

.page-header p, .head p {
  color: var(--text-secondary);
  margin-top: 4px;
  font-size: 13px;
}

.topbar-actions, .actions {
  display: flex;
  align-items: center;
  gap: 10px;
}

/* ========================================================
   BUTTONS
   ======================================================== */
.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 7px;
  padding: 8px 15px;
  border-radius: 9px;
  font-weight: 600;
  font-size: 13px;
  font-family: inherit;
  border: 1px solid var(--line-strong);
  background: var(--card-surface);
  color: var(--text-main);
  cursor: pointer;
  line-height: 1.4;
  transition: all 0.15s ease;
}

.btn:hover {
  background: var(--card-hover);
  border-color: rgba(100, 116, 139, 0.3);
  transform: translateY(-1px);
}

.btn.primary, .btn-primary {
  background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
  border-color: rgba(255, 255, 255, 0.18);
  color: #ffffff;
  box-shadow: 0 4px 14px rgba(37, 99, 235, 0.35);
}

.btn.primary:hover, .btn-primary:hover {
  background: linear-gradient(135deg, #4f90f8 0%, #1d4fd8 100%);
  box-shadow: 0 6px 18px rgba(37, 99, 235, 0.5);
  color: #fff;
}

.btn-secondary {
  background: var(--card-surface);
  border-color: var(--line-strong);
  color: var(--text-main);
}

.btn.sm, .btn-sm {
  padding: 5px 10px;
  font-size: 11.5px;
  border-radius: 7px;
}

.btn-success {
  background: rgba(16, 185, 129, 0.12);
  border-color: rgba(16, 185, 129, 0.3);
  color: var(--emerald);
}

.btn-success:hover {
  background: #059669;
  border-color: #059669;
  color: #fff;
}

.btn-warning {
  background: rgba(245, 158, 11, 0.12);
  border-color: rgba(245, 158, 11, 0.3);
  color: var(--amber);
}

.btn-warning:hover {
  background: #d97706;
  border-color: #d97706;
  color: #fff;
}

.btn-danger, .btn-delete {
  background: rgba(239, 68, 68, 0.12);
  border-color: rgba(239, 68, 68, 0.3);
  color: var(--rose);
}

.btn-danger:hover, .btn-delete:hover {
  background: #dc2626;
  border-color: #dc2626;
  color: #fff;
}

.btn-edit {
  background: var(--card-surface);
  border-color: var(--line-strong);
  color: var(--text-main);
}

/* ========================================================
   CARDS & CONTAINERS
   ======================================================== */
.card {
  background: var(--card-surface);
  border: 1px solid var(--line);
  border-radius: 13px;
  padding: 20px;
  box-shadow: var(--shadow-sm);
  transition: background 0.2s, border-color 0.2s;
}

.card.flush { padding: 0; overflow: hidden; }
.card-header, .card-h {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 16px 20px;
  border-bottom: 1px solid var(--line);
}

.card-title, .card-h h2 {
  font-size: 15px;
  font-weight: 700;
  color: var(--text-main);
}

.card-subtitle {
  font-size: 12px;
  color: var(--text-muted);
}

.card-b { padding: 18px 20px; }
.desc { color: var(--text-secondary); margin-bottom: 16px; }
.empty { color: var(--text-muted); text-align: center; padding: 32px 20px; }

/* ========================================================
   BADGES & TAGS
   ======================================================== */
.badge, .tag {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 3px 10px;
  border-radius: 99px;
  font-size: 11.5px;
  font-weight: 600;
  font-family: 'JetBrains Mono', monospace;
}

.badge-dot { width: 5px; height: 5px; border-radius: 50%; background: currentColor; }

.badge-green, .badge-active, .tag.done {
  background: rgba(16, 185, 129, 0.12);
  color: var(--emerald);
  border: 1px solid rgba(16, 185, 129, 0.25);
}

.badge-amber, .tag.pend {
  background: rgba(245, 158, 11, 0.12);
  color: var(--amber);
  border: 1px solid rgba(245, 158, 11, 0.25);
}

.badge-cyan, .tag.proc {
  background: rgba(59, 130, 246, 0.12);
  color: var(--blue);
  border: 1px solid rgba(59, 130, 246, 0.25);
}

.badge-purple {
  background: rgba(139, 92, 246, 0.12);
  color: var(--purple);
  border: 1px solid rgba(139, 92, 246, 0.25);
}

.badge-red {
  background: rgba(239, 68, 68, 0.12);
  color: var(--rose);
  border: 1px solid rgba(239, 68, 68, 0.25);
}

.badge-gray {
  background: rgba(100, 116, 139, 0.08);
  color: var(--text-secondary);
  border: 1px solid var(--line);
}

/* ========================================================
   TABLES
   ======================================================== */
.table-responsive, .tbl-wrap { width: 100%; overflow-x: auto; }
table { width: 100%; border-collapse: collapse; text-align: left; }
th {
  font-size: 11.5px;
  font-weight: 600;
  color: var(--text-muted);
  padding: 12px 18px;
  background: rgba(100, 116, 139, 0.04);
  border-bottom: 1px solid var(--line);
  white-space: nowrap;
  letter-spacing: 0.04em;
  text-transform: uppercase;
  font-family: 'JetBrains Mono', monospace;
}

td {
  padding: 13px 18px;
  font-size: 13px;
  color: var(--text-secondary);
  border-bottom: 1px solid var(--line);
  vertical-align: middle;
}

td b { color: var(--text-main); }
tbody tr:hover td { background: rgba(100, 116, 139, 0.04); }
tbody tr:last-child td { border-bottom: 0; }

/* ========================================================
   FORM INPUTS
   ======================================================== */
:where(.form-group) { margin-bottom: 18px; }
:where(label) {
  display: flex;
  align-items: center;
  justify-content: space-between;
  font-size: 12.5px;
  font-weight: 600;
  color: var(--text-main);
  margin-bottom: 6px;
}

:where(label .label-hint) { font-size: 11px; color: var(--text-muted); font-weight: 400; }

:where(input[type="text"], input[type="number"], input[type="email"], input[type="password"], select, textarea) {
  width: 100%;
  background: var(--card-surface);
  border: 1px solid var(--line-strong);
  border-radius: 9px;
  padding: 10px 13px;
  color: var(--text-main);
  font-family: inherit;
  font-size: 13.5px;
  outline: none;
  transition: border-color 0.15s, box-shadow 0.15s;
}

:where(input[type="text"], input[type="number"], input[type="email"], input[type="password"], select, textarea):focus {
  border-color: var(--blue);
  box-shadow: 0 0 0 3px var(--blue-glow);
}

:where(textarea) { min-height: 100px; line-height: 1.6; resize: vertical; }
:where(input[type="file"]) { font-family: inherit; font-size: 13px; color: var(--text-muted); }
.code-textarea {
  font-family: 'JetBrains Mono', monospace;
  font-size: 12px;
  background: #090d16;
  color: #7dd3fc;
  border-color: var(--line);
  tab-size: 2;
}

/* ========================================================
   RESPONSIVE
   ======================================================== */
@media (max-width: 860px) {
  .sidebar { display: none; }
  .main { margin-left: 0; padding: 20px; }
}
</style>
</head>
<body>

<!-- Master Studio Pro Sidebar -->
<aside class="sidebar">
  <a class="brand" href="<?= site_url('Admin/dashboard') ?>">
    <span class="brand-mark"><?= dash_icon('image') ?></span>
    <div class="brand-text">
      <b>Photobooth</b>
      <small>Studio Admin Console</small>
    </div>
  </a>

  <!-- Live Booth Status Pill -->
  <div class="booth-status-banner">
    <div style="display:flex;align-items:center;gap:6px">
      <span class="status-dot-pulse"></span>
      <span>KIOSK BOOTH LIVE</span>
    </div>
    <span style="font-size:10px;opacity:0.7">PORT 5173</span>
  </div>

  <nav class="nav">
    <div class="nav-group-title">Console &amp; Analisis</div>
    <a class="<?= $nav_active === 'dashboard' ? 'active' : '' ?>" href="<?= site_url('Admin/dashboard') ?>">
      <?= dash_icon('grid') ?>
      <span>Dashboard &amp; Analisis</span>
    </a>
    <a class="<?= $nav_active === 'orders' ? 'active' : '' ?>" href="<?= site_url('Admin/orders') ?>">
      <?= dash_icon('receipt') ?>
      <span>Orderan Masuk</span>
      <span class="pill">Live</span>
    </a>

    <div class="nav-group-title">Creative &amp; Media</div>
    <a class="<?= $nav_active === 'templates' ? 'active' : '' ?>" href="<?= site_url('Admin/templates') ?>">
      <?= dash_icon('image') ?>
      <span>Kelola Template</span>
      <?php if ($navTotal !== null): ?><span class="pill"><?= $navTotal ?></span><?php endif; ?>
    </a>
    <a class="<?= $nav_active === 'gallery' ? 'active' : '' ?>" href="<?= site_url('Photos/gallery') ?>">
      <?= dash_icon('folder') ?>
      <span>Galeri Foto</span>
    </a>
    <a class="<?= $nav_active === 'boomerang' ? 'active' : '' ?>" href="<?= site_url('Admin_boomerang') ?>">
      <?= dash_icon('film') ?>
      <span>Galeri Boomerang</span>
      <span class="pill pill-cyan">GIF ✨</span>
    </a>
    <a class="<?= $nav_active === 'stickers' ? 'active' : '' ?>" href="<?= site_url('AdminStickers') ?>">
      <?= dash_icon('sticker') ?>
      <span>Stiker Booth</span>
    </a>
    <a class="<?= $nav_active === 'effects' ? 'active' : '' ?>" href="<?= site_url('Admin_effects') ?>">
      <?= dash_icon('effects') ?>
      <span>Face Effects</span>
    </a>

    <div class="nav-group-title">Finance &amp; Tools</div>
    <a class="<?= $nav_active === 'event' ? 'active' : '' ?>" href="<?= site_url('Admin_event') ?>">
      <?= dash_icon('ticket') ?>
      <span>Mode Event &amp; Wedding</span>
      <span class="pill pill-cyan">Rental</span>
    </a>
    <a class="<?= $nav_active === 'payments' ? 'active' : '' ?>" href="<?= site_url('AdminPayments') ?>">
      <?= dash_icon('card') ?>
      <span>Pembayaran QRIS</span>
    </a>
    <a class="<?= $nav_active === 'add' ? 'active' : '' ?>" href="<?= site_url('Admin/add') ?>">
      <?= dash_icon('plus') ?>
      <span>Tambah Template</span>
    </a>
  </nav>

  <!-- Quick Launch Booth Card -->
  <a href="<?= base_url('../photobooth/') ?>" target="_blank" class="kiosk-quick-btn" title="Buka layar Kiosk Photobooth customer">
    <div style="display:flex;align-items:center;gap:8px">
      <span>📸</span>
      <span>Buka Kiosk Booth</span>
    </div>
    <?= dash_icon('external') ?>
  </a>

  <!-- Dark / Light Theme Mode Switcher Box -->
  <div class="theme-switch-box">
    <div class="theme-mode-text">
      <span class="theme-icon-slot" id="themeIconSlot"><?= dash_icon('moon') ?></span>
      <span id="themeModeLabel">Mode Gelap</span>
    </div>
    <button type="button" class="theme-toggle-switch" id="btnThemeToggle" title="Ganti Mode Gelap / Terang" aria-label="Ganti Mode">
      <span class="toggle-thumb"></span>
    </button>
  </div>

  <!-- User Profile Footer -->
  <div class="side-user">
    <div class="avatar"><?= strtoupper(substr($adminName, 0, 1)) ?></div>
    <div class="side-user-info">
      <b><?= htmlspecialchars($adminName) ?></b>
      <small>SUPER OPERATOR</small>
    </div>
    <a class="out" href="<?= site_url('Login/logout') ?>" title="Keluar / Logout" onclick="return confirm('Apakah Anda yakin ingin logout dari konsol studio?')">
      <?= dash_icon('logout') ?>
    </a>
  </div>
</aside>

<!-- Content Wrapper -->
<main class="main">

<!-- Global Theme Controller Script -->
<script>
(function() {
  function applyThemeUI(theme) {
    const isLight = theme === 'light';
    const label = document.getElementById('themeModeLabel');
    const icon = document.getElementById('themeIconSlot');
    const btn = document.getElementById('btnThemeToggle');

    if (label) label.textContent = isLight ? 'Mode Terang' : 'Mode Gelap';
    if (btn) btn.classList.toggle('is-light', isLight);
    if (icon) {
      icon.innerHTML = isLight
        ? `<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/></svg>`
        : `<svg class="ic" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/></svg>`;
    }
  }

  document.addEventListener('DOMContentLoaded', function() {
    const root = document.documentElement;
    const currentTheme = root.getAttribute('data-theme') || 'dark';
    applyThemeUI(currentTheme);

    const toggleBtn = document.getElementById('btnThemeToggle');
    if (toggleBtn) {
      toggleBtn.addEventListener('click', function() {
        const active = root.getAttribute('data-theme') || 'dark';
        const next = (active === 'dark') ? 'light' : 'dark';
        root.setAttribute('data-theme', next);
        localStorage.setItem('studio_theme', next);
        applyThemeUI(next);

        // Notify charts and sub-components
        window.dispatchEvent(new CustomEvent('studio-theme-change', { detail: { theme: next } }));
      });
    }
  });
})();
</script>
