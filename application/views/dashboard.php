<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* ---------- Sparkline Helper ---------- */
if (!function_exists('dash_spark')) {
    function dash_spark($vals, $color) {
        $w = 120; $h = 36; $n = count($vals);
        if ($n < 2) return '';
        $max = max($vals); $min = min($vals);
        $range = ($max - $min) ?: 1;
        $pts = [];
        foreach ($vals as $i => $v) {
            $x = round($i * ($w / ($n - 1)), 1);
            $y = round($h - 4 - (($v - $min) / $range) * ($h - 8), 1);
            $pts[] = "$x,$y";
        }
        $line = implode(' ', $pts);
        $area = "0,$h " . $line . " $w,$h";
        return '<svg class="spark" viewBox="0 0 ' . $w . ' ' . $h . '" preserveAspectRatio="none">'
             . '<polygon points="' . $area . '" fill="' . $color . '" fill-opacity=".15"/>'
             . '<polyline points="' . $line . '" fill="none" stroke="' . $color . '" stroke-width="2" stroke-linejoin="round" stroke-linecap="round"/></svg>';
    }
}

$rp = function ($n) { return 'Rp ' . number_format((float)$n, 0, ',', '.'); };

$revs = $trend_7d['revenues'] ?? [];
$ords = $trend_7d['orders'] ?? [];
$aovs = [];
foreach ($revs as $i => $r) {
    $aovs[] = ($ords[$i] ?? 0) > 0 ? $r / $ords[$i] : 0;
}

$totalOrders = (int)($summary['total_orders'] ?? 0);
$doneRate = $totalOrders > 0 ? round(($summary['status_completed'] ?? 0) / $totalOrders * 100, 1) : 0;

$totalPay = 0;
if (!empty($payment_methods)) {
    foreach ($payment_methods as $pm) { $totalPay += $pm->count; }
}
if ($totalPay == 0) $totalPay = 1;
?>

<style>
/* Dashboard KPI Cards Grid */
.kpi-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 18px;
  margin-bottom: 20px;
}

.kpi-card {
  padding: 18px 20px;
  background: var(--card-surface);
  border: 1px solid var(--line);
  border-radius: var(--radius-lg);
  border-top: 3px solid var(--accent-color, var(--blue));
  box-shadow: 0 4px 16px rgba(0, 0, 0, 0.35);
  transition: transform 0.2s, border-color 0.2s;
  display: flex;
  flex-direction: column;
}

.kpi-card:hover {
  transform: translateY(-2px);
  border-color: rgba(255, 255, 255, 0.16);
}

.kpi-top {
  display: flex;
  justify-content: space-between;
  align-items: flex-start;
}

.kpi-icon {
  width: 36px;
  height: 36px;
  border-radius: 10px;
  display: grid;
  place-items: center;
  background: rgba(255, 255, 255, 0.05);
  color: var(--accent-color, var(--blue));
  border: 1px solid rgba(255, 255, 255, 0.06);
}

.spark {
  width: 110px;
  height: 34px;
}

.kpi-label {
  color: var(--text-secondary);
  font-size: 12.5px;
  font-weight: 500;
  margin-top: 14px;
}

.kpi-val {
  font-size: 25px;
  font-weight: 700;
  color: var(--text-main);
  margin-top: 2px;
  letter-spacing: -0.02em;
}

.kpi-sub {
  font-size: 12px;
  color: var(--text-muted);
  margin-top: 6px;
}

.kpi-sub b {
  color: var(--text-secondary);
  font-weight: 600;
}

/* Row Layouts */
.dash-row {
  display: grid;
  gap: 20px;
  margin-bottom: 20px;
}

.dash-row.r-main {
  grid-template-columns: 2fr 1fr;
}

.dash-row.r-bottom {
  grid-template-columns: 1fr 1.6fr;
}

.dash-row.r-equal {
  grid-template-columns: 1fr 1fr;
}

/* Segment Button Group */
.seg-control {
  display: flex;
  background: rgba(0, 0, 0, 0.4);
  border: 1px solid var(--line);
  border-radius: 9px;
  padding: 3px;
  gap: 3px;
}

[data-theme="light"] .seg-control {
  background: #f1f5f9;
}

.seg-btn {
  border: 0;
  background: transparent;
  padding: 5px 12px;
  border-radius: 7px;
  font-family: 'JetBrains Mono', monospace;
  font-size: 11.5px;
  font-weight: 600;
  color: var(--text-muted);
  cursor: pointer;
  transition: all 0.15s;
}

.seg-btn:hover {
  color: var(--text-main);
}

.seg-btn.active {
  background: rgba(59, 130, 246, 0.25);
  border: 1px solid rgba(59, 130, 246, 0.4);
  color: #93c5fd;
}

[data-theme="light"] .seg-btn.active {
  background: #ffffff;
  border: 1px solid var(--line-strong);
  color: var(--blue);
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
}

.chart-container {
  position: relative;
  height: 300px;
  width: 100%;
}

/* Progress Big Ring & Summary */
.completion-box {
  padding: 6px 0 10px;
}

.big-rate {
  font-size: 38px;
  font-weight: 800;
  color: #34d399;
  letter-spacing: -0.03em;
  margin-bottom: 12px;
}

.stat-item {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 10px 0;
  border-top: 1px solid var(--line);
  font-size: 13px;
}

.stat-item span {
  color: var(--text-secondary);
  display: flex;
  align-items: center;
  gap: 8px;
}

.stat-dot {
  width: 7px;
  height: 7px;
  border-radius: 50%;
}

/* Activity Stream */
.act-item {
  display: flex;
  gap: 13px;
  align-items: center;
  padding: 12px 20px;
  border-bottom: 1px solid var(--line);
  transition: background 0.15s;
}

.act-item:hover {
  background: rgba(255, 255, 255, 0.02);
}

.act-item:last-child {
  border-bottom: 0;
}

.act-icon {
  width: 36px;
  height: 36px;
  border-radius: 50%;
  display: grid;
  place-items: center;
  background: rgba(255, 255, 255, 0.05);
  color: var(--act-color, var(--blue));
  border: 1px solid rgba(255, 255, 255, 0.07);
  flex-shrink: 0;
}

.act-info {
  flex: 1;
  min-width: 0;
}

.act-info b {
  display: block;
  font-size: 13.5px;
  color: var(--text-main);
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.act-info small {
  color: var(--text-secondary);
  font-size: 12px;
}

.act-meta {
  text-align: right;
  flex-shrink: 0;
}

.act-meta .amount {
  font-size: 13.5px;
  color: #34d399;
  font-weight: 700;
}

.act-meta small {
  display: block;
  color: var(--text-muted);
  font-size: 11.5px;
  font-family: 'JetBrains Mono', monospace;
}

/* Payment Bars */
.pm-bar-wrap {
  margin-bottom: 16px;
}

.pm-bar-wrap:last-child {
  margin-bottom: 0;
}

.pm-label-row {
  display: flex;
  justify-content: space-between;
  font-size: 13px;
  margin-bottom: 6px;
}

.pm-label-row b {
  color: var(--text-main);
}

.pm-label-row span {
  color: var(--text-secondary);
  font-family: 'JetBrains Mono', monospace;
  font-size: 12px;
}

.bar-track {
  height: 7px;
  background: rgba(100, 116, 139, 0.15);
  border-radius: 99px;
  overflow: hidden;
}

.bar-fill {
  height: 100%;
  border-radius: 99px;
  background: linear-gradient(90deg, #3b82f6 0%, #06b6d4 100%);
  transition: width 0.6s cubic-bezier(0.16, 1, 0.3, 1);
}

/* Leaderboard Top Templates */
.top-item {
  display: flex;
  align-items: center;
  gap: 13px;
  padding: 12px 20px;
  border-bottom: 1px solid var(--line);
  transition: background 0.15s;
}

.top-item:hover {
  background: rgba(100, 116, 139, 0.04);
}

.top-item:last-child {
  border-bottom: 0;
}

.top-rank {
  width: 28px;
  height: 28px;
  border-radius: 8px;
  background: rgba(59, 130, 246, 0.15);
  border: 1px solid rgba(59, 130, 246, 0.3);
  color: var(--blue);
  display: grid;
  place-items: center;
  font-weight: 700;
  font-size: 12px;
  font-family: 'JetBrains Mono', monospace;
}

.top-rank.rank-1 {
  background: rgba(245, 158, 11, 0.18);
  border-color: rgba(245, 158, 11, 0.35);
  color: var(--amber);
}

.top-title-col {
  flex: 1;
  min-width: 0;
}

.top-title-col b {
  display: block;
  color: var(--text-main);
  font-size: 13.5px;
}

.top-title-col small {
  color: var(--text-muted);
  text-transform: capitalize;
  font-size: 11.5px;
}

.top-metric {
  text-align: right;
  flex-shrink: 0;
}

.top-metric .rev {
  font-size: 13.5px;
  color: var(--text-main);
  font-weight: 700;
}
  font-weight: 700;
}

.top-metric small {
  display: block;
  color: var(--text-muted);
  font-size: 11.5px;
  font-family: 'JetBrains Mono', monospace;
}

/* Responsive */
@media (max-width: 1200px) {
  .kpi-grid { grid-template-columns: repeat(2, 1fr); }
  .dash-row.r-main, .dash-row.r-bottom, .dash-row.r-equal { grid-template-columns: 1fr; }
}

@media (max-width: 600px) {
  .kpi-grid { grid-template-columns: 1fr; }
}
</style>

<!-- Dashboard Header Section -->
<div class="head">
  <div>
    <h1>Studio Analytics &amp; Control</h1>
    <p>Pantau performa sesi booth, orderan cetak live, dan arus kas pendapatan studio secara real-time.</p>
  </div>
  <div class="actions">
    <a class="btn btn-secondary" href="<?= site_url('Admin/add_mock_order') ?>" title="Simulasi pesanan masuk untuk tes data grafik">
      <?= dash_icon('bolt') ?>
      <span>Simulasi Order</span>
    </a>
    <a class="btn btn-primary" href="<?= site_url('Admin/add') ?>">
      <?= dash_icon('plus') ?>
      <span>Tambah Template</span>
    </a>
  </div>
</div>

<!-- ==============================================
     1. FOUR KEY PERFORMANCE INDICATORS (KPIs)
     ============================================== -->
<section class="kpi-grid">
  <!-- KPI 1: Revenue -->
  <div class="kpi-card" style="--accent-color: var(--blue)">
    <div class="kpi-top">
      <div class="kpi-icon"><?= dash_icon('trend') ?></div>
      <?= dash_spark($revs, '#3b82f6') ?>
    </div>
    <div class="kpi-label">Total Omset Studio</div>
    <div class="kpi-val num"><?= $rp($summary['total_revenue'] ?? 0) ?></div>
    <div class="kpi-sub">Bulan ini <b><?= $rp($summary['month_revenue'] ?? 0) ?></b></div>
  </div>

  <!-- KPI 2: Total Orders -->
  <div class="kpi-card" style="--accent-color: var(--amber)">
    <div class="kpi-top">
      <div class="kpi-icon"><?= dash_icon('box') ?></div>
      <?= dash_spark($ords, '#f59e0b') ?>
    </div>
    <div class="kpi-label">Orderan Sesi Masuk</div>
    <div class="kpi-val num"><?= $totalOrders ?></div>
    <div class="kpi-sub">Hari ini <b><?= (int)($summary['today_orders'] ?? 0) ?> pesanan</b> &middot; <?= (int)($summary['status_completed'] ?? 0) ?> selesai</div>
  </div>

  <!-- KPI 3: Average Order Value -->
  <div class="kpi-card" style="--accent-color: var(--teal)">
    <div class="kpi-top">
      <div class="kpi-icon"><?= dash_icon('bolt') ?></div>
      <?= dash_spark($aovs, '#14b8a6') ?>
    </div>
    <div class="kpi-label">Rata-rata Order (AOV)</div>
    <div class="kpi-val num"><?= $rp($summary['average_order_val'] ?? 0) ?></div>
    <div class="kpi-sub">Omset hari ini <b><?= $rp($summary['today_revenue'] ?? 0) ?></b></div>
  </div>

  <!-- KPI 4: Active Templates -->
  <div class="kpi-card" style="--accent-color: var(--purple)">
    <div class="kpi-top">
      <div class="kpi-icon"><?= dash_icon('image') ?></div>
      <a href="<?= site_url('Admin/templates') ?>" class="badge badge-cyan" style="font-size:10px">Kelola &rarr;</a>
    </div>
    <div class="kpi-label">Katalog Template</div>
    <div class="kpi-val num"><?= (int)$total ?></div>
    <div class="kpi-sub">
      <b><?= (int)$active ?></b> aktif &middot; <b><?= (int)$inactive ?></b> draft
    </div>
  </div>
</section>

<!-- ==============================================
     2. REVENUE TREND CHART + ORDER SUCCESS RATE
     ============================================== -->
<section class="dash-row r-main">
  <!-- Chart Card -->
  <div class="card flush">
    <div class="card-h">
      <div>
        <h2>Penghasilan vs Jumlah Order</h2>
        <small class="card-subtitle">Tren harian berdasarkan rentang waktu analitik</small>
      </div>
      <div class="seg-control">
        <button type="button" class="seg-btn active" id="btn7" onclick="setRange(7)">7 HARI</button>
        <button type="button" class="seg-btn" id="btn14" onclick="setRange(14)">14 HARI</button>
      </div>
    </div>
    <div class="card-b">
      <div class="chart-container">
        <canvas id="trendChart"></canvas>
      </div>
    </div>
  </div>

  <!-- Summary Card -->
  <div class="card">
    <div class="card-h" style="padding: 0 0 14px 0; margin-bottom: 14px;">
      <div>
        <h2>Tingkat Penyelesaian</h2>
        <small class="card-subtitle">Rasio pesanan berhasil</small>
      </div>
      <span class="badge badge-green">LIVE STATS</span>
    </div>
    <div class="completion-box">
      <div class="big-rate num"><?= $doneRate ?>%</div>
      
      <div class="stat-item">
        <span><i class="stat-dot" style="background:#10b981"></i> Pesanan Selesai</span>
        <b class="num" style="color:#34d399"><?= (int)($summary['status_completed'] ?? 0) ?></b>
      </div>
      <div class="stat-item">
        <span><i class="stat-dot" style="background:#3b82f6"></i> Sedang Diproses</span>
        <b class="num" style="color:#93c5fd"><?= (int)($summary['status_processing'] ?? 0) ?></b>
      </div>
      <div class="stat-item">
        <span><i class="stat-dot" style="background:#f59e0b"></i> Menunggu / Pending</span>
        <b class="num" style="color:#fcd34d"><?= (int)($summary['status_pending'] ?? 0) ?></b>
      </div>
      <div class="stat-item">
        <span><i class="stat-dot" style="background:#06b6d4"></i> Order Terverifikasi Lunas</span>
        <b class="num" style="color:#ffffff"><?= (int)($summary['paid_orders_count'] ?? 0) ?></b>
      </div>
    </div>
  </div>
</section>

<!-- ==============================================
     3. RECENT ACTIVITY FEED + LATEST TRANSACTIONS
     ============================================== -->
<section class="dash-row r-bottom">
  <!-- Recent Activity -->
  <div class="card flush">
    <div class="card-h">
      <h2>Aktivitas Terbaru</h2>
      <a class="badge badge-gray" href="<?= site_url('Admin/orders') ?>">Lihat Semua &rarr;</a>
    </div>
    <div>
      <?php if (!empty($recent_orders)): ?>
        <?php foreach (array_slice($recent_orders, 0, 6) as $o):
            $isDone = ($o->order_status === 'completed');
            $actColor = $isDone ? 'var(--emerald)' : ($o->order_status === 'processing' ? 'var(--blue)' : 'var(--amber)');
        ?>
          <div class="act-item" style="--act-color: <?= $actColor ?>">
            <div class="act-icon">
              <?= dash_icon($isDone ? 'check' : 'receipt') ?>
            </div>
            <div class="act-info">
              <b><?= htmlspecialchars($o->customer_name ?: 'Customer Booth') ?></b>
              <small><?= htmlspecialchars($o->template_name ?: 'Custom Template') ?> &middot; <?= htmlspecialchars($o->payment_method) ?></small>
            </div>
            <div class="act-meta">
              <span class="amount num">+<?= $rp($o->total_amount) ?></span>
              <small><?= date('d M, H:i', strtotime($o->created_at)) ?></small>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="empty">Belum ada aktivitas transaksi.</div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Latest Transactions Table -->
  <div class="card flush">
    <div class="card-h">
      <h2>Transaksi Terakhir</h2>
      <a class="badge badge-gray" href="<?= site_url('Admin/orders') ?>">Ke Log Order &rarr;</a>
    </div>
    <div class="tbl-wrap">
      <table>
        <thead>
          <tr>
            <th>Kode</th>
            <th>Pelanggan</th>
            <th>Template</th>
            <th>Total</th>
            <th>Status</th>
            <th style="text-align:right">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($recent_orders)): ?>
            <?php foreach ($recent_orders as $o): ?>
              <tr>
                <td><b class="num" style="font-size:12px;color:#93c5fd"><?= htmlspecialchars($o->order_code) ?></b></td>
                <td>
                  <b><?= htmlspecialchars($o->customer_name ?: 'Pelanggan') ?></b>
                  <small style="display:block;color:var(--text-muted);font-size:11.5px"><?= htmlspecialchars($o->customer_phone ?: '-') ?></small>
                </td>
                <td>
                  <?= htmlspecialchars($o->template_name ?: 'Custom') ?>
                  <small style="display:block;color:var(--text-muted);font-size:11.5px"><?= htmlspecialchars($o->package_name ?: '-') ?> (<?= (int)$o->copies ?> cetak)</small>
                </td>
                <td class="num" style="font-size:13.5px;color:#ffffff"><?= $rp($o->total_amount) ?></td>
                <td>
                  <?php if ($o->order_status === 'completed'): ?>
                    <span class="tag done"><i class="badge-dot"></i> Selesai</span>
                  <?php elseif ($o->order_status === 'processing'): ?>
                    <span class="tag proc"><i class="badge-dot"></i> Diproses</span>
                  <?php else: ?>
                    <span class="tag pend"><i class="badge-dot"></i> Pending</span>
                  <?php endif; ?>
                </td>
                <td style="text-align:right">
                  <?php if ($o->order_status !== 'completed'): ?>
                    <a class="btn btn-sm btn-success" href="<?= site_url('Admin/update_order_status/' . $o->id_order) . '?status=completed&redirect=Admin/dashboard' ?>">
                      Tandai Selesai
                    </a>
                  <?php else: ?>
                    <span style="color:var(--text-dim);font-size:11.5px">Tuntas</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php else: ?>
            <tr><td colspan="6" class="empty">Belum ada orderan masuk.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</section>

<!-- ==============================================
     4. PAYMENT METHODS + TOP SELLING TEMPLATES
     ============================================== -->
<section class="dash-row r-equal">
  <!-- Payment Method Breakdown -->
  <div class="card">
    <div class="card-h" style="padding:0 0 16px 0;margin-bottom:16px">
      <div>
        <h2>Metode Pembayaran</h2>
        <small class="card-subtitle">Preferensi pembayaran pengunjung booth</small>
      </div>
      <span class="badge badge-gray"><?= count($payment_methods ?? []) ?> Saluran</span>
    </div>
    <div class="card-b" style="padding:0">
      <?php if (!empty($payment_methods)): ?>
        <?php foreach ($payment_methods as $pm): 
            $pct = round($pm->count / $totalPay * 100);
        ?>
          <div class="pm-bar-wrap">
            <div class="pm-label-row">
              <b><?= htmlspecialchars($pm->payment_method) ?></b>
              <span><?= (int)$pm->count ?> order (<?= $pct ?>%) &middot; <?= $rp($pm->revenue) ?></span>
            </div>
            <div class="bar-track">
              <div class="bar-fill" style="width: <?= $pct ?>%"></div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="empty">Belum ada data pembayaran.</div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Top Selling Templates -->
  <div class="card flush">
    <div class="card-h">
      <div>
        <h2>Template Terlaris</h2>
        <small class="card-subtitle">Paling diminati pengunjung photobooth</small>
      </div>
      <a class="badge badge-gray" href="<?= site_url('Admin/templates') ?>">Kelola &rarr;</a>
    </div>
    <div>
      <?php if (!empty($top_templates)): ?>
        <?php $rank = 1; foreach ($top_templates as $tt): ?>
          <div class="top-item">
            <div class="top-rank <?= $rank === 1 ? 'rank-1' : '' ?>"><?= $rank++ ?></div>
            <div class="top-title-col">
              <b><?= htmlspecialchars($tt->name) ?></b>
              <small><?= htmlspecialchars($tt->category) ?></small>
            </div>
            <div class="top-metric">
              <span class="rev num"><?= $rp($tt->total_generated ?? 0) ?></span>
              <small><?= (int)($tt->total_sold ?? 0) ?>x sesi foto</small>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="empty">Belum ada template terjual.</div>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- ==============================================
     5. CHART.JS INTERACTIVE DATA SCRIPT
     ============================================== -->
<script>
const t7  = <?= json_encode($trend_7d) ?>;
const t14 = <?= json_encode($trend_14d) ?>;

Chart.defaults.font.family = 'Inter, sans-serif';
Chart.defaults.color = '#8292ab';

const ctx = document.getElementById('trendChart').getContext('2d');

// Create smooth luminous gradients for the chart
const gradRevenue = ctx.createLinearGradient(0, 0, 0, 300);
gradRevenue.addColorStop(0, 'rgba(59, 130, 246, 0.35)');
gradRevenue.addColorStop(1, 'rgba(59, 130, 246, 0.00)');

const gradOrders = ctx.createLinearGradient(0, 0, 0, 300);
gradOrders.addColorStop(0, 'rgba(245, 158, 11, 0.35)');
gradOrders.addColorStop(1, 'rgba(245, 158, 11, 0.00)');

const chart = new Chart(ctx, {
  type: 'line',
  data: {
    labels: t7.labels,
    datasets: [
      {
        label: 'Omset Pendapatan',
        data: t7.revenues,
        yAxisID: 'y',
        borderColor: '#3b82f6',
        backgroundColor: gradRevenue,
        fill: true,
        tension: 0.38,
        borderWidth: 2.5,
        pointBackgroundColor: '#3b82f6',
        pointBorderColor: '#ffffff',
        pointBorderWidth: 1.5,
        pointRadius: 0,
        pointHoverRadius: 5
      },
      {
        label: 'Jumlah Order',
        data: t7.orders,
        yAxisID: 'y1',
        borderColor: '#f59e0b',
        backgroundColor: gradOrders,
        fill: true,
        tension: 0.38,
        borderWidth: 2,
        pointBackgroundColor: '#f59e0b',
        pointBorderColor: '#ffffff',
        pointBorderWidth: 1.5,
        pointRadius: 0,
        pointHoverRadius: 5
      }
    ]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    interaction: { mode: 'index', intersect: false },
    plugins: {
      legend: {
        position: 'top',
        align: 'end',
        labels: {
          usePointStyle: true,
          boxWidth: 8,
          boxHeight: 8,
          color: '#cbd5e1',
          font: { size: 12, weight: '600' }
        }
      },
      tooltip: {
        backgroundColor: '#0a101f',
        borderColor: 'rgba(255, 255, 255, 0.12)',
        borderWidth: 1,
        titleColor: '#ffffff',
        titleFont: { weight: '700', size: 12 },
        bodyColor: '#cbd5e1',
        padding: 12,
        cornerRadius: 9,
        callbacks: {
          label: c => c.dataset.yAxisID === 'y'
            ? '  Omset: Rp ' + Number(c.parsed.y).toLocaleString('id-ID')
            : '  Order: ' + c.parsed.y + ' pesanan'
        }
      }
    },
    scales: {
      x: {
        grid: { color: 'rgba(255, 255, 255, 0.04)' },
        border: { display: false },
        ticks: { color: '#64748b', font: { family: "'JetBrains Mono', monospace", size: 11 } }
      },
      y: {
        beginAtZero: true,
        border: { display: false },
        grid: { color: 'rgba(255, 255, 255, 0.05)', tickBorderDash: [4, 4] },
        ticks: {
          color: '#64748b',
          font: { family: "'JetBrains Mono', monospace", size: 11 },
          callback: v => v >= 1e6 ? (v / 1e6).toFixed(1) + 'jt' : v >= 1e3 ? (v / 1e3) + 'rb' : v
        }
      },
      y1: {
        beginAtZero: true,
        position: 'right',
        border: { display: false },
        grid: { drawOnChartArea: false },
        ticks: {
          color: '#f59e0b',
          font: { family: "'JetBrains Mono', monospace", size: 11 },
          stepSize: 1,
          precision: 0
        }
      }
    }
  }
});

function setRange(d) {
  document.getElementById('btn7').classList.toggle('active', d === 7);
  document.getElementById('btn14').classList.toggle('active', d === 14);
  const s = d === 7 ? t7 : t14;
  chart.data.labels = s.labels;
  chart.data.datasets[0].data = s.revenues;
  chart.data.datasets[1].data = s.orders;
  chart.update();
}

// Adapt Chart colors on Dark / Light Theme Toggle
function applyChartTheme(isLight) {
  chart.options.scales.x.grid.color = isLight ? 'rgba(0, 0, 0, 0.06)' : 'rgba(255, 255, 255, 0.04)';
  chart.options.scales.y.grid.color = isLight ? 'rgba(0, 0, 0, 0.06)' : 'rgba(255, 255, 255, 0.05)';
  chart.options.plugins.legend.labels.color = isLight ? '#334155' : '#cbd5e1';
  chart.options.plugins.tooltip.backgroundColor = isLight ? '#0f172a' : '#0a101f';
  chart.update();
}

window.addEventListener('studio-theme-change', function(e) {
  applyChartTheme(e.detail.theme === 'light');
});

if (document.documentElement.getAttribute('data-theme') === 'light') {
  applyChartTheme(true);
}
</script>
