<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<div class="topbar">
  <div class="page-header">
    <h1>Mode Event &amp; Wedding Rental</h1>
    <p>Konfigurasi white-label untuk sewa photobooth di acara pernikahan, ulang tahun, gathering, atau wisuda.</p>
  </div>
  <div class="topbar-actions">
    <a href="<?= base_url('../photobooth/') ?>" target="_blank" class="btn btn-secondary">
      <span>👁️ Pratinjau Layar Booth</span>
    </a>
  </div>
</div>

<?php if ($this->session->flashdata('success')): ?>
  <div class="badge badge-green" style="display:flex;align-items:center;padding:12px 16px;border-radius:10px;margin-bottom:20px;font-size:13px;width:100%">
    <span>✓ <?= htmlspecialchars($this->session->flashdata('success')) ?></span>
  </div>
<?php endif; ?>

<div style="display:grid;grid-template-columns:1.2fr 0.8fr;gap:24px;align-items:start">
  
  <!-- Left Column: Form Settings -->
  <div class="card">
    <div class="card-h">
      <div>
        <h2>Pengaturan Sewa Acara</h2>
        <small class="card-subtitle">Aktifkan untuk menerapkan branding khusus pada bilik photobooth</small>
      </div>
      <span class="badge <?= $settings->is_active ? 'badge-green' : 'badge-gray' ?>">
        <?= $settings->is_active ? '● EVENT AKTIF' : '○ NON-AKTIF' ?>
      </span>
    </div>

    <form action="<?= site_url('Admin_event/save') ?>" method="post" style="padding:20px 0 0 0">
      
      <!-- Master Switch -->
      <div style="padding:16px;background:rgba(255,255,255,0.03);border:1px solid var(--line);border-radius:12px;margin-bottom:20px;display:flex;justify-content:space-between;align-items:center">
        <div>
          <b style="font-size:14px;display:block">Aktifkan Mode Event / Wedding</b>
          <small style="color:var(--text-muted);font-size:12px">Saat aktif, kiosk booth akan menampilkan tema dan banner khusus acara.</small>
        </div>
        <label style="margin:0;cursor:pointer">
          <input type="checkbox" name="is_active" value="1" <?= $settings->is_active ? 'checked' : '' ?> style="width:20px;height:20px;accent-color:var(--blue)">
        </label>
      </div>

      <!-- Bypass Payment Switch -->
      <div style="padding:16px;background:rgba(255,255,255,0.03);border:1px solid var(--line);border-radius:12px;margin-bottom:20px;display:flex;justify-content:space-between;align-items:center">
        <div>
          <b style="font-size:14px;display:block">Bypass Pembayaran QRIS (Free Guest Sessions)</b>
          <small style="color:var(--text-muted);font-size:12px">Tamu undangan tidak perlu membayar QRIS, langsung mulai foto sepuasnya.</small>
        </div>
        <label style="margin:0;cursor:pointer">
          <input type="checkbox" name="bypass_payment" value="1" <?= $settings->bypass_payment ? 'checked' : '' ?> style="width:20px;height:20px;accent-color:var(--emerald)">
        </label>
      </div>

      <!-- Event Title -->
      <div class="form-group">
        <label for="event_title">
          <span>Judul / Nama Acara</span>
          <span class="label-hint">Tampil di layar utama kiosk booth</span>
        </label>
        <input type="text"
               name="event_title"
               id="event_title"
               value="<?= htmlspecialchars($settings->event_title) ?>"
               placeholder="Contoh: The Wedding of Sarah & Kevin"
               required>
      </div>

      <!-- Event Subtitle / Date -->
      <div class="form-group">
        <label for="event_subtitle">
          <span>Tanggal &amp; Lokasi Acara</span>
          <span class="label-hint">Keterangan tambahan untuk tamu</span>
        </label>
        <input type="text"
               name="event_subtitle"
               id="event_subtitle"
               value="<?= htmlspecialchars($settings->event_subtitle) ?>"
               placeholder="Contoh: 26 November 2026 · Grand Ballroom Hotel Mulia">
      </div>

      <!-- Watermark / Footer Text -->
      <div class="form-group">
        <label for="watermark_text">
          <span>Teks Watermark Bawah Foto</span>
          <span class="label-hint">Dicetak di strip foto customer</span>
        </label>
        <input type="text"
               name="watermark_text"
               id="watermark_text"
               value="<?= htmlspecialchars($settings->watermark_text) ?>"
               placeholder="Contoh: Sarah & Kevin Wedding ❤️ 2026">
      </div>

      <div style="margin-top:24px;display:flex;gap:12px;justify-content:flex-end">
        <button type="submit" class="btn btn-primary" style="padding:10px 24px;font-size:13.5px">
          <span>Simpan Perubahan Event</span>
        </button>
      </div>
    </form>
  </div>

  <!-- Right Column: Live Mockup Preview -->
  <div class="card">
    <div class="card-h">
      <h2>Pratinjau Layar Kiosk Tamu</h2>
      <span class="badge badge-cyan">MOCKUP LIVE</span>
    </div>
    <div style="padding:20px 0">
      <div style="background:linear-gradient(135deg, #090e1c 0%, #060913 100%);border:2px dashed var(--line);border-radius:16px;padding:24px 20px;text-align:center">
        
        <div style="display:inline-flex;align-items:center;gap:6px;padding:4px 12px;border-radius:99px;background:rgba(245,158,11,0.15);border:1px solid rgba(245,158,11,0.3);color:#fcd34d;font-size:11px;font-family:'JetBrains Mono',monospace;margin-bottom:14px">
          <span>🎟️ EVENT SPESIAL ACARA</span>
        </div>

        <h3 id="prevTitle" style="font-size:19px;font-weight:800;color:#ffffff;margin-bottom:6px">
          <?= htmlspecialchars($settings->event_title ?: 'The Wedding of Sarah & Kevin') ?>
        </h3>
        
        <p id="prevSubtitle" style="font-size:12.5px;color:var(--text-secondary);margin-bottom:18px">
          <?= htmlspecialchars($settings->event_subtitle ?: '26 November 2026 · Grand Ballroom') ?>
        </p>

        <div style="background:rgba(16,185,129,0.12);border:1px solid rgba(16,185,129,0.25);border-radius:10px;padding:10px;font-size:12px;color:#34d399;font-weight:600;margin-bottom:18px">
          ✨ Sesi Foto Tamu Undangan Gratis (Bypass Bayar)
        </div>

        <!-- Photo Strip Watermark Simulation -->
        <div style="background:#ffffff;color:#0f172a;border-radius:8px;padding:12px;box-shadow:0 10px 25px rgba(0,0,0,0.4);max-width:200px;margin:0 auto">
          <div style="background:#e2e8f0;height:70px;border-radius:4px;margin-bottom:6px;display:grid;place-items:center;color:#64748b;font-size:11px">Foto 1</div>
          <div style="background:#e2e8f0;height:70px;border-radius:4px;margin-bottom:8px;display:grid;place-items:center;color:#64748b;font-size:11px">Foto 2</div>
          <div id="prevWatermark" style="font-size:10px;font-family:'JetBrains Mono',monospace;font-weight:700;color:#0f172a;border-top:1px dashed #cbd5e1;padding-top:6px">
            <?= htmlspecialchars($settings->watermark_text ?: 'Sarah & Kevin Wedding ❤️') ?>
          </div>
        </div>

      </div>
    </div>
  </div>

</div>

<script>
// Realtime preview sync while operator types
const inpTitle = document.getElementById('event_title');
const inpSub = document.getElementById('event_subtitle');
const inpWm = document.getElementById('watermark_text');

const prevTitle = document.getElementById('prevTitle');
const prevSub = document.getElementById('prevSubtitle');
const prevWm = document.getElementById('prevWatermark');

if (inpTitle && prevTitle) {
  inpTitle.addEventListener('input', () => { prevTitle.textContent = inpTitle.value || 'Nama Acara'; });
}
if (inpSub && prevSub) {
  inpSub.addEventListener('input', () => { prevSub.textContent = inpSub.value || 'Tanggal & Lokasi'; });
}
if (inpWm && prevWm) {
  inpWm.addEventListener('input', () => { prevWm.textContent = inpWm.value || 'Teks Watermark Bawah'; });
}
</script>
