<?php
require_once '../ticket_manager/cek_ticket_manager.php';
$canDelete = is_admin();
$backDash = htmlspecialchars(get_dashboard_url('../'), ENT_QUOTES, 'UTF-8');
$roleLabel = is_admin() ? 'ADMIN' : 'TICKET MANAGER';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Live Editing Excel-like - TICKETIN</title>
<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Outfit:wght@600;700;800&display=swap');
* { box-sizing: border-box; }
body {
    margin: 0;
    padding: 36px 5%;
    background: #080B16;
    color: #F8F9FF;
    font-family: 'DM Sans', Arial, sans-serif;
}
.wrap { max-width: 1240px; margin: 0 auto; }
.topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
    margin-bottom: 24px;
}
.logo { font-family: 'Outfit', sans-serif; font-size: 26px; font-weight: 800; letter-spacing: 1.5px; }
.logo span { color: #A78BFA; }
.role-pill {
    display: inline-block;
    margin-left: 10px;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    background: rgba(167,139,250,0.16);
    border: 1px solid rgba(167,139,250,0.45);
    color: #C4B5FD;
    vertical-align: middle;
}
h1 { font-family: 'Outfit', sans-serif; margin: 6px 0; font-size: 28px; color: #F8F9FF; }
.sub { color: #969DB4; font-size: 14px; margin: 0; }
.controls {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 12px;
    margin-bottom: 18px;
}
.tabs { display: flex; gap: 10px; flex-wrap: wrap; }
.tab-btn {
    min-height: 44px;
    padding: 0 20px;
    border-radius: 11px;
    border: 1px solid #343B5C;
    background: #111729;
    color: #969DB4;
    font-weight: 600;
    cursor: pointer;
    transition: .2s;
}
.tab-btn.active {
    background: linear-gradient(90deg, #6D4FE0, #3B6FE0);
    border-color: transparent;
    color: #fff;
}
.actions-bar { display: flex; gap: 10px; flex-wrap: wrap; }
.btn {
    min-height: 44px;
    padding: 0 16px;
    border-radius: 10px;
    border: 1px solid #343B5C;
    background: #111729;
    color: #F8F9FF;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: .2s;
}
.btn:hover { border-color: #A78BFA; }
.btn-primary {
    background: linear-gradient(90deg, #6D4FE0, #3B6FE0);
    border: 0;
}
.btn-mint {
    background: #244B48;
    border-color: rgba(112,230,189,0.5);
    color: #70E6BD;
}
.btn-danger {
    background: #572C3C;
    border-color: rgba(255,143,168,0.4);
    color: #FF8FA8;
}
.btn-sm { min-height: 36px; padding: 0 12px; font-size: 12px; border-radius: 8px; }
.btn:disabled { opacity: 0.55; cursor: not-allowed; }
.toast {
    display: none;
    padding: 12px 16px;
    border-radius: 11px;
    font-size: 13px;
    font-weight: 600;
    margin-bottom: 16px;
}
.toast.show { display: block; }
.toast.success { background: #244B48; color: #70E6BD; border: 1px solid rgba(112,230,189,0.4); }
.toast.error { background: #572C3C; color: #FF8FA8; border: 1px solid rgba(255,143,168,0.4); }
.card {
    background: #111729;
    border: 1px solid #343B5C;
    border-radius: 16px;
    padding: 20px;
    overflow-x: auto;
}
table { width: 100%; min-width: 720px; border-collapse: collapse; }
th, td { padding: 12px 14px; text-align: left; border-bottom: 1px solid #262E4D; font-size: 14px; }
th { color: #A78BFA; font-size: 12px; letter-spacing: 0.8px; text-transform: uppercase; background: #171F35; }
tbody tr { transition: background 0.15s; }
tbody tr:hover { background: rgba(167,139,250,0.06); }
tbody tr.is-editing { background: rgba(100,140,255,0.12); }
.editable-cell {
    cursor: pointer;
    border-radius: 6px;
    padding: 4px 6px;
    transition: background 0.15s;
}
.editable-cell:hover { background: rgba(167,139,250,0.14); }
.cell-input {
    width: 100%;
    padding: 8px 10px;
    border-radius: 8px;
    border: 1.5px solid #A78BFA;
    background: #080B16;
    color: #F8F9FF;
    font-size: 13px;
    outline: none;
}
.cell-input:focus { box-shadow: 0 0 0 3px rgba(167,139,250,0.22); }
.add-row { background: rgba(112,230,189,0.05); }
.spinner {
    display: inline-block;
    width: 13px;
    height: 13px;
    border: 2px solid rgba(255,255,255,0.3);
    border-top-color: #fff;
    border-radius: 50%;
    animation: spin .7s linear infinite;
}
@keyframes spin { to { transform: rotate(360deg); } }
</style>
<link rel="stylesheet" href="../assets/css/page-transition.css">
<script>if(!matchMedia('(prefers-reduced-motion:reduce)').matches&&!('onpageswap'in window))document.documentElement.classList.add('tt-pre-enter');</script>
<link rel="stylesheet" href="../assets/css/lily-bg.css">
</head>
<body>
<div class="wrap">
    <div class="topbar">
        <div>
            <div class="logo">TICKET<span>IN.</span> <span class="role-pill"><?= $roleLabel ?></span></div>
            <h1>Live Editing Excel-like</h1>
            <p class="sub">Klik langsung pada sel tabel untuk mengedit Event atau Tiket tanpa reload halaman.</p>
        </div>
        <div class="actions-bar">
            <a href="master_detail.php" class="btn">Master-Detail Event → Tiket</a>
            <a href="<?= $backDash ?>" class="btn">← Kembali ke Dashboard</a>
        </div>
    </div>

    <div id="toast" class="toast"></div>

    <div class="controls">
        <div class="tabs">
            <button type="button" class="tab-btn active" data-entity="event">Data Event</button>
            <button type="button" class="tab-btn" data-entity="tiket">Data Tiket</button>
        </div>
        <div class="actions-bar">
            <button type="button" class="btn" id="btnRefresh">↻ Refresh Tabel</button>
            <button type="button" class="btn btn-primary" id="btnAddRow">+ Tambah Baris</button>
        </div>
    </div>

    <div class="card">
        <table id="liveTable">
            <thead id="tableHead"></thead>
            <tbody id="tableBody">
                <tr><td colspan="6" style="text-align:center;color:#969DB4;">Memuat data...</td></tr>
            </tbody>
        </table>
    </div>
</div>

<script>
(() => {
    const CAN_DELETE = <?= $canDelete ? 'true' : 'false' ?>;
    const CSRF_TOKEN = <?= json_encode(csrf_token()) ?>;
    const API_URL = '../api/live_edit.php';

    let currentEntity = 'event';
    let rowsData = [];
    let eventsList = [];
    let editingId = null;
    let addingRow = false;

    const toastEl = document.getElementById('toast');
    const thead = document.getElementById('tableHead');
    const tbody = document.getElementById('tableBody');
    const btnRefresh = document.getElementById('btnRefresh');
    const btnAddRow = document.getElementById('btnAddRow');

    function showToast(msg, type = 'success') {
        toastEl.textContent = msg;
        toastEl.className = 'toast show ' + type;
        window.clearTimeout(toastEl._timer);
        toastEl._timer = window.setTimeout(() => toastEl.classList.remove('show'), 4000);
    }

    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    }

    async function apiCall(method, body = null, query = '') {
        const opts = { method, headers: { 'Accept': 'application/json' } };
        if (body) {
            opts.headers['Content-Type'] = 'application/json';
            opts.headers['X-CSRF-Token'] = CSRF_TOKEN;
            opts.body = JSON.stringify(body);
        }
        const res = await fetch(API_URL + query, opts);
        const data = await res.json().catch(() => ({ ok: false, message: 'Respon server tidak valid.' }));
        if (!res.ok || !data.ok) {
            throw new Error(data.message || ('HTTP ' + res.status));
        }
        return data;
    }

    async function loadData(showMsg = false) {
        btnRefresh.disabled = true;
        btnRefresh.innerHTML = '<span class="spinner"></span> Memuat...';
        try {
            const [resMain, resEvents] = await Promise.all([
                apiCall('GET', null, '?entity=' + currentEntity),
                currentEntity === 'tiket' ? apiCall('GET', null, '?entity=event') : Promise.resolve(null),
            ]);
            rowsData = resMain.data || [];
            eventsList = resEvents ? (resEvents.data || []) : rowsData;
            editingId = null;
            addingRow = false;
            renderTable();
            if (showMsg) showToast('Data tabel berhasil diperbarui.', 'success');
        } catch (err) {
            showToast('Gagal memuat data: ' + err.message, 'error');
        } finally {
            btnRefresh.disabled = false;
            btnRefresh.textContent = '↻ Refresh Tabel';
        }
    }

    function renderTable() {
        if (currentEntity === 'event') {
            thead.innerHTML = '<tr><th>ID</th><th>Nama Event</th><th>Tanggal Event</th><th>Total Tiket</th><th>Aksi</th></tr>';
            let html = '';
            if (addingRow) {
                html += `<tr class="add-row">
                    <td>Baru</td>
                    <td><input class="cell-input" id="new_nama_event" placeholder="Nama event baru..."></td>
                    <td><input class="cell-input" id="new_tanggal_event" type="date"></td>
                    <td>0</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-mint" id="saveNewBtn">Simpan</button>
                        <button type="button" class="btn btn-sm" id="cancelNewBtn">Batal</button>
                    </td>
                </tr>`;
            }
            if (!rowsData.length && !addingRow) {
                html += '<tr><td colspan="5" style="text-align:center;color:#969DB4;">Belum ada data event.</td></tr>';
            } else {
                rowsData.forEach(r => {
                    const isEd = editingId === r.id_event;
                    html += `<tr class="${isEd ? 'is-editing' : ''}" data-id="${r.id_event}">
                        <td>#${r.id_event}</td>
                        <td>${isEd
                            ? `<input class="cell-input" id="ed_nama_${r.id_event}" value="${esc(r.nama_event)}">`
                            : `<span class="editable-cell" data-edit="${r.id_event}">${esc(r.nama_event)}</span>`}</td>
                        <td>${isEd
                            ? `<input class="cell-input" type="date" id="ed_tgl_${r.id_event}" value="${esc(r.tanggal_event)}">`
                            : `<span class="editable-cell" data-edit="${r.id_event}">${esc(r.tanggal_event)}</span>`}</td>
                        <td>${r.total_tiket}</td>
                        <td>
                            ${isEd
                                ? `<button type="button" class="btn btn-sm btn-mint" data-save="${r.id_event}">Simpan</button>
                                   <button type="button" class="btn btn-sm" data-cancel="1">Batal</button>`
                                : `<button type="button" class="btn btn-sm" data-edit="${r.id_event}">Edit</button>
                                   ${CAN_DELETE ? `<button type="button" class="btn btn-sm btn-danger" data-del="${r.id_event}">Hapus</button>` : ''}`}
                        </td>
                    </tr>`;
                });
            }
            tbody.innerHTML = html;
        } else {
            thead.innerHTML = '<tr><th>ID</th><th>Event</th><th>Jenis Tiket</th><th>Harga (Rp)</th><th>Kuota</th><th>Aksi</th></tr>';
            let html = '';
            if (addingRow) {
                const opts = eventsList.map(e => `<option value="${e.id_event}">${esc(e.nama_event)}</option>`).join('');
                html += `<tr class="add-row">
                    <td>Baru</td>
                    <td><select class="cell-input" id="new_id_event">${opts}</select></td>
                    <td><input class="cell-input" id="new_nama_tiket" placeholder="Misal: VIP / Regular"></td>
                    <td><input class="cell-input" id="new_harga" type="number" min="0" value="100000"></td>
                    <td><input class="cell-input" id="new_kuota" type="number" min="0" value="50"></td>
                    <td>
                        <button type="button" class="btn btn-sm btn-mint" id="saveNewBtn">Simpan</button>
                        <button type="button" class="btn btn-sm" id="cancelNewBtn">Batal</button>
                    </td>
                </tr>`;
            }
            if (!rowsData.length && !addingRow) {
                html += '<tr><td colspan="6" style="text-align:center;color:#969DB4;">Belum ada data tiket.</td></tr>';
            } else {
                rowsData.forEach(r => {
                    const isEd = editingId === r.id_tiket;
                    html += `<tr class="${isEd ? 'is-editing' : ''}" data-id="${r.id_tiket}">
                        <td>#${r.id_tiket}</td>
                        <td>${esc(r.nama_event)}</td>
                        <td>${isEd
                            ? `<input class="cell-input" id="ed_tnama_${r.id_tiket}" value="${esc(r.nama_tiket)}">`
                            : `<span class="editable-cell" data-edit="${r.id_tiket}">${esc(r.nama_tiket)}</span>`}</td>
                        <td>${isEd
                            ? `<input class="cell-input" type="number" min="0" id="ed_tharga_${r.id_tiket}" value="${r.harga}">`
                            : `<span class="editable-cell" data-edit="${r.id_tiket}">Rp ${Number(r.harga).toLocaleString('id-ID')}</span>`}</td>
                        <td>${isEd
                            ? `<input class="cell-input" type="number" min="0" id="ed_tkuota_${r.id_tiket}" value="${r.kuota}">`
                            : `<span class="editable-cell" data-edit="${r.id_tiket}">${r.kuota}</span>`}</td>
                        <td>
                            ${isEd
                                ? `<button type="button" class="btn btn-sm btn-mint" data-save="${r.id_tiket}">Simpan</button>
                                   <button type="button" class="btn btn-sm" data-cancel="1">Batal</button>`
                                : `<button type="button" class="btn btn-sm" data-edit="${r.id_tiket}">Edit</button>
                                   ${CAN_DELETE ? `<button type="button" class="btn btn-sm btn-danger" data-del="${r.id_tiket}">Hapus</button>` : ''}`}
                        </td>
                    </tr>`;
                });
            }
            tbody.innerHTML = html;
        }
    }

    tbody.addEventListener('click', async (e) => {
        const editTarget = e.target.closest('[data-edit]');
        if (editTarget) {
            editingId = Number(editTarget.dataset.edit);
            addingRow = false;
            renderTable();
            return;
        }
        if (e.target.closest('[data-cancel]') || e.target.id === 'cancelNewBtn') {
            editingId = null;
            addingRow = false;
            renderTable();
            return;
        }
        const saveBtn = e.target.closest('[data-save]');
        if (saveBtn) {
            const id = Number(saveBtn.dataset.save);
            if (currentEntity === 'event') {
                const nama = document.getElementById('ed_nama_' + id).value.trim();
                const tgl = document.getElementById('ed_tgl_' + id).value;
                if (!nama || !tgl) return showToast('Nama dan tanggal event wajib diisi.', 'error');
                saveBtn.disabled = true;
                saveBtn.innerHTML = '<span class="spinner"></span>';
                try {
                    const res = await apiCall('POST', { action: 'update_event', id_event: id, nama_event: nama, tanggal_event: tgl });
                    showToast(res.message, 'success');
                    await loadData(false);
                } catch (err) {
                    showToast(err.message, 'error');
                    saveBtn.disabled = false;
                    saveBtn.textContent = 'Simpan';
                }
            } else {
                const nama = document.getElementById('ed_tnama_' + id).value.trim();
                const harga = Number(document.getElementById('ed_tharga_' + id).value);
                const kuota = Number(document.getElementById('ed_tkuota_' + id).value);
                if (!nama || Number.isNaN(harga) || harga < 0 || !Number.isInteger(kuota) || kuota < 0) {
                    return showToast('Periksa kembali nama, harga (>=0), dan kuota (bilangan bulat >=0).', 'error');
                }
                if (!confirm(`Simpan perubahan tiket "${nama}" (Rp ${harga.toLocaleString('id-ID')}, kuota ${kuota})?`)) return;
                saveBtn.disabled = true;
                saveBtn.innerHTML = '<span class="spinner"></span>';
                try {
                    const res = await apiCall('POST', { action: 'update_tiket', id_tiket: id, nama_tiket: nama, harga, kuota });
                    showToast(res.message, 'success');
                    await loadData(false);
                } catch (err) {
                    showToast(err.message, 'error');
                    saveBtn.disabled = false;
                    saveBtn.textContent = 'Simpan';
                }
            }
            return;
        }
        if (e.target.id === 'saveNewBtn') {
            const btn = e.target;
            btn.disabled = true;
            btn.innerHTML = '<span class="spinner"></span>';
            try {
                if (currentEntity === 'event') {
                    const nama = document.getElementById('new_nama_event').value.trim();
                    const tgl = document.getElementById('new_tanggal_event').value;
                    if (!nama || !tgl) throw new Error('Nama dan tanggal event wajib diisi.');
                    const res = await apiCall('POST', { action: 'create_event', nama_event: nama, tanggal_event: tgl });
                    showToast(res.message, 'success');
                } else {
                    const id_event = Number(document.getElementById('new_id_event').value);
                    const nama_tiket = document.getElementById('new_nama_tiket').value.trim();
                    const harga = Number(document.getElementById('new_harga').value);
                    const kuota = Number(document.getElementById('new_kuota').value);
                    if (!id_event || !nama_tiket || harga < 0 || !Number.isInteger(kuota) || kuota < 0) {
                        throw new Error('Data tiket baru belum valid.');
                    }
                    const res = await apiCall('POST', { action: 'create_tiket', id_event, nama_tiket, harga, kuota });
                    showToast(res.message, 'success');
                }
                await loadData(false);
            } catch (err) {
                showToast(err.message, 'error');
                btn.disabled = false;
                btn.textContent = 'Simpan';
            }
            return;
        }
        const delBtn = e.target.closest('[data-del]');
        if (delBtn) {
            const id = Number(delBtn.dataset.del);
            if (!confirm('Yakin ingin menghapus data ini secara permanen?')) return;
            delBtn.disabled = true;
            try {
                const payload = currentEntity === 'event'
                    ? { action: 'delete_event', id_event: id }
                    : { action: 'delete_tiket', id_tiket: id };
                const res = await apiCall('POST', payload);
                showToast(res.message, 'success');
                await loadData(false);
            } catch (err) {
                showToast(err.message, 'error');
                delBtn.disabled = false;
            }
        }
    });

    // Keyboard shortcuts: Escape cancels, Enter saves while editing
    tbody.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            editingId = null;
            addingRow = false;
            renderTable();
        } else if (e.key === 'Enter' && e.target.classList.contains('cell-input')) {
            e.preventDefault();
            const btn = tbody.querySelector('[data-save], #saveNewBtn');
            if (btn) btn.click();
        }
    });

    document.querySelectorAll('.tab-btn').forEach(tb => {
        tb.addEventListener('click', () => {
            document.querySelectorAll('.tab-btn').forEach(x => x.classList.remove('active'));
            tb.classList.add('active');
            currentEntity = tb.dataset.entity;
            loadData(false);
        });
    });

    btnRefresh.addEventListener('click', () => loadData(true));
    btnAddRow.addEventListener('click', () => {
        addingRow = true;
        editingId = null;
        renderTable();
    });

    loadData(false);
})();
</script>
<script src="../assets/js/page-transition.js" defer></script>
<script src="../assets/js/lily-bg.js" defer></script>
</body>
</html>
