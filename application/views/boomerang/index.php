<style>
/* =====================================
   GALERI BOOMERANG & MENTAHAN
===================================== */
.boom-tools {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    padding: 16px 20px;
    border-bottom: 1px solid var(--line);
    background: #fff;
    border-radius: 12px 12px 0 0;
}

.boom-tabs {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: #f1f5f9;
    padding: 4px;
    border-radius: 10px;
}

.boom-tab {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 16px;
    border-radius: 8px;
    border: none;
    background: transparent;
    color: #475569;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    transition: all .2s;
}

.boom-tab:hover {
    color: #0f172a;
}

.boom-tab.active {
    background: #fff;
    color: #2563eb;
    box-shadow: 0 2px 6px rgba(15,23,42,.08);
}

.boom-tab .badge {
    background: #e2e8f0;
    color: #334155;
    padding: 1px 7px;
    border-radius: 99px;
    font-size: 11px;
    font-weight: 700;
}

.boom-tab.active .badge {
    background: #dbeafe;
    color: #1d4fd8;
}

.boom-search {
    height: 36px;
    border: 1px solid var(--line);
    border-radius: 8px;
    padding: 0 12px;
    font-size: 13px;
    background: #fff;
    color: var(--text);
    min-width: 200px;
}

/* =====================================
   TAB 1: GRID TEMPLATE BOOMERANG
===================================== */
.boom-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 18px;
    padding: 20px;
}

.boom-card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 12px;
    overflow: hidden;
    transition: all .25s ease;
    display: flex;
    flex-direction: column;
}

.boom-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px rgba(15,23,42,.1);
}

.boom-preview {
    position: relative;
    width: 100%;
    aspect-ratio: 9 / 14;
    background: #0f172a;
    cursor: pointer;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: center;
}

.boom-preview img {
    width: 100%;
    height: 100%;
    object-fit: contain;
    display: block;
    transition: transform .3s;
}

.boom-preview:hover img {
    transform: scale(1.03);
}

.boom-badge-loop {
    position: absolute;
    top: 10px;
    left: 10px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    background: rgba(15,23,42,.75);
    backdrop-filter: blur(4px);
    color: #fff;
    font-size: 10px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 99px;
    letter-spacing: .05em;
}

.boom-badge-loop span {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: #ec4899;
    animation: boomPulse 1.2s infinite;
}

@keyframes boomPulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: .4; transform: scale(1.3); }
}

.boom-info {
    padding: 14px;
    flex: 1;
    display: flex;
    flex-direction: column;
}

.boom-name {
    font-size: 13.5px;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 4px;
}

.boom-meta {
    font-size: 12px;
    color: var(--muted);
    margin-bottom: 12px;
    display: flex;
    flex-direction: column;
    gap: 3px;
}

.boom-actions {
    margin-top: auto;
    display: flex;
    gap: 7px;
}

.boom-btn {
    flex: 1;
    height: 34px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    border-radius: 8px;
    border: 1px solid;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    transition: all .15s;
}

.boom-btn-view {
    color: #2563eb;
    background: #eff6ff;
    border-color: #dbeafe;
}

.boom-btn-view:hover {
    background: #dbeafe;
}

.boom-btn-dl {
    color: #059669;
    background: #ecfdf5;
    border-color: #a7f3d0;
}

.boom-btn-dl:hover {
    background: #d1fae5;
}

.boom-btn-del {
    color: #dc2626;
    background: #fef2f2;
    border-color: #fecaca;
    flex: 0 0 34px;
    padding: 0;
}

.boom-btn-del:hover {
    background: #fee2e2;
}

/* =====================================
   TAB 2: LIST MENTAHAN BOOMERANG
===================================== */
.raw-session-list {
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 20px;
}

.raw-card {
    background: #fff;
    border: 1px solid var(--line);
    border-radius: 14px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(15,23,42,.04);
}

.raw-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    padding: 16px 20px;
    background: #f8fafc;
    border-bottom: 1px solid var(--line);
}

.raw-title-group h3 {
    font-size: 15px;
    font-weight: 700;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
}

.raw-title-group p {
    font-size: 12px;
    color: var(--muted);
    margin-top: 3px;
}

.raw-header-actions {
    display: flex;
    align-items: center;
    gap: 8px;
}

.raw-slots-container {
    padding: 20px;
    display: flex;
    flex-direction: column;
    gap: 18px;
}

.raw-slot-row {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 14px 16px;
}

.raw-slot-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 12px;
}

.raw-slot-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 700;
    color: #1e40af;
    background: #dbeafe;
    padding: 3px 10px;
    border-radius: 6px;
}

.raw-play-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 6px;
    border: 1px solid #cbd5e1;
    background: #fff;
    color: #334155;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all .15s;
}

.raw-play-btn:hover {
    background: #f1f5f9;
    color: #0f172a;
    border-color: #94a3b8;
}

.raw-frames-strip {
    display: flex;
    gap: 10px;
    overflow-x: auto;
    padding-bottom: 6px;
    scrollbar-width: thin;
}

.raw-frame-thumb {
    flex: 0 0 110px;
    height: 75px;
    border-radius: 8px;
    overflow: hidden;
    position: relative;
    border: 1px solid #cbd5e1;
    background: #0f172a;
    cursor: zoom-in;
    transition: transform .15s;
}

.raw-frame-thumb:hover {
    transform: scale(1.05);
    border-color: #3b82f6;
    box-shadow: 0 4px 12px rgba(15,23,42,.12);
}

.raw-frame-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.raw-frame-num {
    position: absolute;
    bottom: 3px;
    right: 4px;
    background: rgba(0,0,0,.7);
    color: #fff;
    font-size: 9px;
    font-weight: 700;
    padding: 1px 4px;
    border-radius: 4px;
}

/* =====================================
   MODAL PLAYER
===================================== */
#boomModal {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 9999;
    background: rgba(8,15,30,.88);
    backdrop-filter: blur(4px);
    align-items: center;
    justify-content: center;
    padding: 20px;
}

.boom-modal-box {
    position: relative;
    max-width: min(92vw, 550px);
    max-height: 94vh;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 14px;
}

.boom-modal-close {
    position: absolute;
    top: -14px;
    right: -14px;
    width: 36px;
    height: 36px;
    border: 0;
    border-radius: 50%;
    background: #fff;
    color: #111;
    font-size: 18px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(0,0,0,.3);
    z-index: 10;
}

#boomModalImg {
    max-width: 100%;
    max-height: 75vh;
    object-fit: contain;
    border-radius: 14px;
    background: #000;
    box-shadow: 0 15px 50px rgba(0,0,0,.5);
}

.boom-modal-bar {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;
    background: rgba(15,23,42,.85);
    padding: 8px 18px;
    border-radius: 99px;
    color: #fff;
    font-size: 13px;
    backdrop-filter: blur(6px);
}

/* =====================================
   EMPTY STATE
===================================== */
.boom-empty {
    padding: 60px 20px;
    text-align: center;
    color: var(--muted);
}

.boom-empty svg {
    width: 48px;
    height: 48px;
    margin-bottom: 12px;
    color: #94a3b8;
}
</style>

<!-- TOPBAR -->
<div class="topbar">
    <div class="page-header">
        <h1>Galeri Boomerang &amp; Mentahan</h1>
        <p>Kelola hasil animasi template Boomerang beserta rekaman frame mentahannya.</p>
    </div>
</div>

<div class="card flush">
    <!-- TOOLS / TABS BAR -->
    <div class="boom-tools">
        <div class="boom-tabs">
            <button type="button" class="boom-tab active" id="tabTemplateBtn" onclick="switchBoomTab('template')">
                <svg style="width:16px;height:16px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <rect x="2" y="2" width="20" height="20" rx="2.18" ry="2.18"/>
                    <line x1="7" y1="2" x2="7" y2="22"/>
                    <line x1="17" y1="2" x2="17" y2="22"/>
                    <line x1="2" y1="12" x2="22" y2="12"/>
                </svg>
                Template Boomerang (Hasil Jadi)
                <span class="badge"><?= count($boomerangs) ?></span>
            </button>
            <button type="button" class="boom-tab" id="tabRawBtn" onclick="switchBoomTab('raw')">
                <svg style="width:16px;height:16px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/>
                    <circle cx="12" cy="13" r="4"/>
                </svg>
                Mentahan Boomerang (Raw Frames)
                <span class="badge"><?= count($boomerangs) ?></span>
            </button>
        </div>

        <div>
            <input type="text" id="boomSearchInput" class="boom-search" placeholder="Cari template / customer..." oninput="handleBoomSearch(this.value)">
        </div>
    </div>

    <!-- =====================================
         TAB 1: TEMPLATE BOOMERANG (HASIL JADI)
    ===================================== -->
    <div id="panelTemplate">
        <?php if (empty($boomerangs)): ?>
            <div class="boom-empty">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                    <rect x="2" y="2" width="20" height="20" rx="2.18"/>
                    <line x1="7" y1="2" x2="7" y2="22"/>
                    <line x1="17" y1="2" x2="17" y2="22"/>
                    <line x1="2" y1="12" x2="22" y2="12"/>
                </svg>
                <p style="font-size:14px;font-weight:600;color:#334155">Belum ada hasil Boomerang.</p>
                <p style="font-size:12px;margin-top:4px">Hasil Boomerang akan muncul di sini otomatis setelah pengunjung mengambil sesi foto dengan fitur Boomerang.</p>
            </div>
        <?php else: ?>
            <div class="boom-grid" id="boomGrid">
                <?php foreach ($boomerangs as $b): ?>
                    <?php
                        $hasFile = !empty($b->boomerang_file) && file_exists(FCPATH . 'uploads/boomerangs/' . $b->boomerang_file);
                        $fileUrl = $hasFile ? base_url('uploads/boomerangs/' . rawurlencode($b->boomerang_file)) : '';
                        $custName = !empty($b->customer_name) ? htmlspecialchars($b->customer_name) : 'Pengunjung';
                        $tplName = htmlspecialchars($b->template_slug);
                        $dateStr = date('d M Y, H:i', strtotime($b->created_at));
                    ?>
                    <div class="boom-card js-boom-item" data-search="<?= strtolower($custName . ' ' . $tplName) ?>">
                        <div class="boom-preview" onclick="openBoomModal('<?= $fileUrl ?>', '<?= $custName ?> - <?= $tplName ?>')">
                            <?php if ($hasFile): ?>
                                <img src="<?= $fileUrl ?>" alt="<?= $tplName ?>" loading="lazy">
                                <div class="boom-badge-loop">
                                    <span></span> BOOMERANG
                                </div>
                            <?php else: ?>
                                <div style="color:#94a3b8;font-size:12px;text-align:center;padding:20px">
                                    File template GIF belum diunggah
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="boom-info">
                            <div class="boom-name"><?= $tplName ?></div>
                            <div class="boom-meta">
                                <span>👤 <?= $custName ?></span>
                                <span>🕒 <?= $dateStr ?></span>
                            </div>

                            <div class="boom-actions">
                                <?php if ($hasFile): ?>
                                    <button type="button" class="boom-btn boom-btn-view" onclick="openBoomModal('<?= $fileUrl ?>', '<?= $custName ?> - <?= $tplName ?>')">
                                        <svg style="width:14px;height:14px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <polygon points="5 3 19 12 5 21 5 3"/>
                                        </svg>
                                        Putar
                                    </button>
                                    <a href="<?= $fileUrl ?>" download="<?= $b->boomerang_file ?>" class="boom-btn boom-btn-dl" title="Unduh File GIF">
                                        <svg style="width:14px;height:14px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                            <polyline points="7 10 12 15 17 10"/>
                                            <line x1="12" y1="15" x2="12" y2="3"/>
                                        </svg>
                                        Unduh
                                    </a>
                                <?php endif; ?>
                                <button type="button" class="boom-btn boom-btn-del" onclick="confirmDeleteBoom(<?= $b->id ?>)" title="Hapus Boomerang">
                                    <svg style="width:14px;height:14px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6"/>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <!-- =====================================
         TAB 2: MENTAHAN BOOMERANG (RAW BURSTS)
    ===================================== -->
    <div id="panelRaw" style="display:none">
        <?php if (empty($boomerangs)): ?>
            <div class="boom-empty">
                <p>Belum ada data rekaman mentahan Boomerang.</p>
            </div>
        <?php else: ?>
            <div class="raw-session-list" id="rawSessionList">
                <?php foreach ($boomerangs as $b): ?>
                    <?php
                        $custName = !empty($b->customer_name) ? htmlspecialchars($b->customer_name) : 'Pengunjung';
                        $tplName = htmlspecialchars($b->template_slug);
                        $dateStr = date('d M Y, H:i', strtotime($b->created_at));
                        $rawSlots = !empty($b->raw_frames) ? json_decode($b->raw_frames, true) : [];
                        $totalFrames = 0;
                        if (is_array($rawSlots)) {
                            foreach ($rawSlots as $s) {
                                if (is_array($s)) $totalFrames += count($s);
                            }
                        }
                    ?>
                    <div class="raw-card js-boom-item" data-search="<?= strtolower($custName . ' ' . $tplName) ?>">
                        <div class="raw-header">
                            <div class="raw-title-group">
                                <h3>
                                    <span>Template: <?= $tplName ?></span>
                                    <span style="font-size:12px;font-weight:500;color:#64748b">(Customer: <?= $custName ?>)</span>
                                </h3>
                                <p>Sesi Foto: <?= $dateStr ?> &bull; Total <?= $totalFrames ?> frame rekaman mentahan</p>
                            </div>

                            <div class="raw-header-actions">
                                <?php if ($totalFrames > 0): ?>
                                    <a href="<?= site_url('Admin_boomerang/download_raw_zip/' . $b->id) ?>" class="raw-play-btn" style="background:#eff6ff;color:#1d4fd8;border-color:#bfdbfe">
                                        <svg style="width:14px;height:14px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                                            <polyline points="7 10 12 15 17 10"/>
                                            <line x1="12" y1="15" x2="12" y2="3"/>
                                        </svg>
                                        Unduh Semua (.ZIP)
                                    </a>
                                <?php endif; ?>
                                <button type="button" class="raw-play-btn" style="color:#dc2626;border-color:#fecaca" onclick="confirmDeleteBoom(<?= $b->id ?>)">
                                    <svg style="width:14px;height:14px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <polyline points="3 6 5 6 21 6"/>
                                        <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/>
                                    </svg>
                                    Hapus
                                </button>
                            </div>
                        </div>

                        <div class="raw-slots-container">
                            <?php if (!is_array($rawSlots) || empty($rawSlots)): ?>
                                <p style="font-size:13px;color:#94a3b8">Tidak ada file frame mentahan untuk sesi ini.</p>
                            <?php else: ?>
                                <?php foreach ($rawSlots as $sIdx => $slotFrames): ?>
                                    <?php
                                        $slotUrls = [];
                                        if (is_array($slotFrames)) {
                                            foreach ($slotFrames as $fn) {
                                                $slotUrls[] = base_url('uploads/boomerangs_raw/' . rawurlencode($fn));
                                            }
                                        }
                                        $slotJson = htmlspecialchars(json_encode($slotUrls), ENT_QUOTES, 'UTF-8');
                                    ?>
                                    <div class="raw-slot-row">
                                        <div class="raw-slot-header">
                                            <span class="raw-slot-badge">📸 Pose Slot <?= $sIdx + 1 ?> (<?= count($slotUrls) ?> Frame)</span>
                                            <?php if (count($slotUrls) > 1): ?>
                                                <button type="button" class="raw-play-btn" onclick="playRawBurst(<?= $slotJson ?>, 'Pose Slot <?= $sIdx + 1 ?> - <?= $tplName ?>')">
                                                    <svg style="width:13px;height:13px" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                        <polygon points="5 3 19 12 5 21 5 3"/>
                                                    </svg>
                                                    Putar Gerakan Boomerang
                                                </button>
                                            <?php endif; ?>
                                        </div>

                                        <div class="raw-frames-strip">
                                            <?php foreach ($slotUrls as $fIdx => $fUrl): ?>
                                                <div class="raw-frame-thumb" onclick="openSingleImage('<?= $fUrl ?>', 'Frame <?= $fIdx + 1 ?> - Slot <?= $sIdx + 1 ?>')">
                                                    <img src="<?= $fUrl ?>" alt="Frame <?= $fIdx + 1 ?>" loading="lazy">
                                                    <span class="raw-frame-num">#<?= $fIdx + 1 ?></span>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- =====================================
     PREVIEW MODAL
===================================== -->
<div id="boomModal" onclick="closeBoomModal(event)">
    <div class="boom-modal-box" onclick="event.stopPropagation()">
        <button type="button" class="boom-modal-close" onclick="closeBoomModal()">&times;</button>
        <img id="boomModalImg" src="" alt="Preview">
        <div class="boom-modal-bar">
            <span id="boomModalTitle">Preview Boomerang</span>
        </div>
    </div>
</div>

<script>
let currentLoopTimer = null;

function switchBoomTab(tab) {
    const tabTpl = document.getElementById('tabTemplateBtn');
    const tabRaw = document.getElementById('tabRawBtn');
    const panelTpl = document.getElementById('panelTemplate');
    const panelRaw = document.getElementById('panelRaw');

    if (tab === 'template') {
        tabTpl.classList.add('active');
        tabRaw.classList.remove('active');
        panelTpl.style.display = 'block';
        panelRaw.style.display = 'none';
    } else {
        tabRaw.classList.add('active');
        tabTpl.classList.remove('active');
        panelTpl.style.display = 'none';
        panelRaw.style.display = 'block';
    }
}

function handleBoomSearch(keyword) {
    const q = keyword.trim().toLowerCase();
    const items = document.querySelectorAll('.js-boom-item');
    items.forEach(el => {
        const text = el.getAttribute('data-search') || '';
        el.style.display = text.includes(q) ? '' : 'none';
    });
}

function openBoomModal(src, title) {
    stopCurrentLoop();
    if (!src) return;
    const modal = document.getElementById('boomModal');
    const img = document.getElementById('boomModalImg');
    const t = document.getElementById('boomModalTitle');

    img.src = src;
    t.innerText = title || 'Preview Boomerang';
    modal.style.display = 'flex';
}

function openSingleImage(src, title) {
    openBoomModal(src, title);
}

function playRawBurst(frameUrls, title) {
    stopCurrentLoop();
    if (!Array.isArray(frameUrls) || frameUrls.length === 0) return;

    // Buat bounce sequence forward then backward: [0, 1, 2, 3, 2, 1]
    const bounced = [...frameUrls];
    for (let i = frameUrls.length - 2; i > 0; i--) {
        bounced.push(frameUrls[i]);
    }

    const modal = document.getElementById('boomModal');
    const img = document.getElementById('boomModalImg');
    const t = document.getElementById('boomModalTitle');

    modal.style.display = 'flex';
    let idx = 0;
    img.src = bounced[idx];
    t.innerText = (title || 'Putar Mentahan') + ' (Looping...)';

    currentLoopTimer = setInterval(() => {
        idx = (idx + 1) % bounced.length;
        img.src = bounced[idx];
    }, 90); // ~11 fps loop
}

function stopCurrentLoop() {
    if (currentLoopTimer) {
        clearInterval(currentLoopTimer);
        currentLoopTimer = null;
    }
}

function closeBoomModal(e) {
    stopCurrentLoop();
    const modal = document.getElementById('boomModal');
    modal.style.display = 'none';
    document.getElementById('boomModalImg').src = '';
}

function confirmDeleteBoom(id) {
    if (confirm('Yakin ingin menghapus sesi Boomerang ini beserta semua frame mentahannya?')) {
        window.location.href = '<?= site_url("Admin_boomerang/delete/") ?>' + id;
    }
}

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeBoomModal();
});
</script>
