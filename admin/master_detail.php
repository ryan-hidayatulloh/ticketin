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
<title>Master-Detail Event &amp; Tiket - TICKETIN</title>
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
.wrap { max-width: 1280px; margin: 0 auto; }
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
h1, h2, h3 { font-family: 'Outfit', sans-serif; margin: 0 0 8px; }
.sub { color: #969DB4; font-size: 14px; margin: 0; }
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
}
.btn:hover { border-color: #A78BFA; }
.btn-primary { background: linear-gradient(90deg, #6D4FE0, #3B6FE0); border: 0; }
.btn-mint { background: #244B48; border-color: rgba(112,230,189,0.5); color: #70E6BD; }
.btn-danger { background: #572C3C; border-color: rgba(255,143,168,0.4); color: #FF8FA8; }
.btn-sm { min-height: 36px; padding: 0 12px; font-size: 12px; border-radius: 8px; }
.grid {
    display: grid;
    grid-template-columns: 380px 1fr;
    gap: 24px;
    align-items: start;
}
.panel {
    background: #111729;
    border: 1px solid #343B5C;
    border-radius: 16px;
    padding: 22px;
}
.event-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-top: 14px;
    max-height: 560px;
    overflow-y: auto;
}
.event-item {
    padding: 14px 16px;
    border-radius: 12px;
    background: #171F35;
    border: 1px solid #343B5C;
    cursor: pointer;
    transition: .2s;
}
.event-item:hover { border-color: #A78BFA; }
.event-item.active {
    background: linear-gradient(135deg, rgba(109,79,224,0.24), rgba(59,111,224,0.18));
    border-color: #A78BFA;
}
.event-item strong { display: block; font-size: 15px; margin-bottom: 4px; }
.event-item small { color: #969DB4; font-size: 12px; }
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
.form-inline {
    display: grid;
    grid-template-columns: 1.4fr 1fr 0.8fr auto;
    gap: 10px;
    margin: 16px 0 20px;
}
input {
    width: 100%;
    padding: 10px 12px;
    border-radius: 9px;
    border: 1px solid #343B5C;
    background: #080B16;
    color: #F8F9FF;
    font-size: 13px;
    outline: none;
}
input:focus { border-color: #A78BFA; }
.table-wrap { overflow-x: auto; }
table { width: 100%; min-width: 520px; border-collapse: collapse; }
th, td { padding: 12px 10px; text-align: left; border-bottom: 1px solid #262E4D; font-size: 13px; }
th { color: #A78BFA; background: #171F35; font-size: 12px; text-transform: uppercase; }
@media (max-width: 960px) {
    .grid { grid-template-columns: 1fr; }
    .form-inline { grid-template-columns: 1fr; }
}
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
            <h1>Master-Detail: Event &rarr; Tiket</h1>
            <p class="sub">Pilih Event di panel kiri (Master) untuk mengelola seluruh tiket terkait di panel kanan (Detail).</p>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <a href="live_edit.php" class="btn">Live Editing Excel-like</a>
            <a href="<?= $backDash ?>" class="btn">← Kembali ke Dashboard</a>
        </div>
    </div>

    <div id="toast" class="toast"></div>

    <div class="grid">
        <!-- MASTER: EVENT -->
        <section class="panel">
            <div style="display:flex;justify-content:space-between;align-items:center;">
                <h2 style="font-size:18px;color:#C4B5FD;margin:0;">Master: Daftar Event</h2>
                <button type="button" class="btn btn-sm" id="btnReloadMaster">↻</button>
            </div>
            <div id="eventList" class="event-list">
                <p style="color:#969DB4;font-size:13px;">Memuat daftar event...</p>
            </div>
        </section>

        <!-- DETAIL: TIKET -->
        <section class="panel">
            <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
                <div>
                    <h2 id="detailTitle" style="font-size:20px;margin:0;">Pilih Event</h2>
                    <p id="detailSub" class="sub">Klik salah satu event di sebelah kiri untuk melihat dan mengelola tiketnya.</p>
                </div>
            </div>

            <form id="addTicketForm" class="form-inline" style="display:none;">
                <input type="text" id="addNamaTiket" placeholder="Nama Tiket (misal: VIP)" required>
                <input type="number" id="addHargaTiket" min="0" placeholder="Harga (Rp)" required>
                <input type="number" id="addKuotaTiket" min="0" placeholder="Kuota" required>
                <button type="submit" class="btn btn-primary">+ Tambah Tiket</button>
            </form>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Jenis Tiket</th>
                            <th>Harga (Rp)</th>
                            <th>Kuota</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="detailBody">
                        <tr><td colspan="5" style="text-align:center;color:#969DB4;">Belum ada event dipilih.</td></tr>
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</div>

<script>
(() => {
    const CAN_DELETE = <?= $canDelete ? 'true' : 'false' ?>;
    const CSRF_TOKEN = <?= json_encode(csrf_token()) ?>;
    const MD_API = '../api/master_detail.php';
    const LE_API = '../api/live_edit.php';

    let selectedEventId = null;
    let editTiketId = null;
    let detailTickets = [];

    const toastEl = document.getElementById('toast');
    const eventListEl = document.getElementById('eventList');
    const detailTitleEl = document.getElementById('detailTitle');
    const detailSubEl = document.getElementById('detailSub');
    const addForm = document.getElementById('addTicketForm');
    const detailBody = document.getElementById('detailBody');

    function showToast(msg, type = 'success') {
        toastEl.textContent = msg;
        toastEl.className = 'toast show ' + type;
        window.clearTimeout(toastEl._t);
        toastEl._t = window.setTimeout(() => toastEl.classList.remove('show'), 4000);
    }

    function esc(s) {
        return String(s ?? '').replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
    }

    async function loadMaster(autoSelectFirst = true) {
        try {
            const res = await fetch(MD_API);
            const data = await res.json();
            if (!res.ok || !data.ok) throw new Error(data.message || 'Gagal memuat event');

            const events = data.events || [];
            if (!events.length) {
                eventListEl.innerHTML = '<p style="color:#969DB4;font-size:13px;">Belum ada event.</p>';
                return;
            }
            if (autoSelectFirst && !selectedEventId) {
                selectedEventId = events[0].id_event;
            }
            eventListEl.innerHTML = events.map(ev => `
                <div class="event-item ${ev.id_event === selectedEventId ? 'active' : ''}" data-ev="${ev.id_event}">
                    <strong>${esc(ev.nama_event)}</strong>
                    <small>${esc(ev.tanggal_event)} · ${ev.total_jenis} jenis tiket · ${ev.total_kuota} kuota</small>
                </div>
            `).join('');

            if (selectedEventId) await loadDetail(selectedEventId);
        } catch (err) {
            showToast(err.message, 'error');
        }
    }

    async function loadDetail(idEvent) {
        selectedEventId = Number(idEvent);
        editTiketId = null;
        document.querySelectorAll('.event-item').forEach(el => {
            el.classList.toggle('active', Number(el.dataset.ev) === selectedEventId);
        });
        detailBody.innerHTML = '<tr><td colspan="5" style="text-align:center;color:#969DB4;">Memuat tiket...</td></tr>';
        try {
            const res = await fetch(MD_API + '?id_event=' + selectedEventId);
            const data = await res.json();
            if (!res.ok || !data.ok) throw new Error(data.message || 'Gagal memuat detail');

            detailTitleEl.textContent = data.event.nama_event;
            detailSubEl.textContent = 'Tanggal Event: ' + data.event.tanggal_event + ' (FK id_event = ' + data.event.id_event + ')';
            addForm.style.display = 'grid';
            detailTickets = data.tickets || [];
            renderTickets();
        } catch (err) {
            showToast(err.message, 'error');
        }
    }

    function renderTickets() {
        if (!detailTickets.length) {
            detailBody.innerHTML = '<tr><td colspan="5" style="text-align:center;color:#969DB4;">Belum ada tiket untuk event ini.</td></tr>';
            return;
        }
        detailBody.innerHTML = detailTickets.map(t => {
            const isEd = editTiketId === t.id_tiket;
            return `<tr>
                <td>#${t.id_tiket}</td>
                <td>${isEd ? `<input id="md_n_${t.id_tiket}" value="${esc(t.nama_tiket)}">` : esc(t.nama_tiket)}</td>
                <td>${isEd ? `<input id="md_h_${t.id_tiket}" type="number" min="0" value="${t.harga}">` : 'Rp ' + Number(t.harga).toLocaleString('id-ID')}</td>
                <td>${isEd ? `<input id="md_k_${t.id_tiket}" type="number" min="0" value="${t.kuota}">` : t.kuota}</td>
                <td>
                    ${isEd
                        ? `<button type="button" class="btn btn-sm btn-mint" data-save="${t.id_tiket}">Simpan</button>
                           <button type="button" class="btn btn-sm" data-cancel="1">Batal</button>`
                        : `<button type="button" class="btn btn-sm" data-edit="${t.id_tiket}">Edit</button>
                           ${CAN_DELETE ? `<button type="button" class="btn btn-sm btn-danger" data-del="${t.id_tiket}">Hapus</button>` : ''}`}
                </td>
            </tr>`;
        }).join('');
    }

    eventListEl.addEventListener('click', (e) => {
        const item = e.target.closest('.event-item');
        if (item) loadDetail(item.dataset.ev);
    });

    addForm.addEventListener('submit', async (e) => {
        e.preventDefault();
        if (!selectedEventId) return;
        const nama_tiket = document.getElementById('addNamaTiket').value.trim();
        const harga = Number(document.getElementById('addHargaTiket').value);
        const kuota = Number(document.getElementById('addKuotaTiket').value);
        try {
            const res = await fetch(LE_API, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': CSRF_TOKEN },
                body: JSON.stringify({ action: 'create_tiket', id_event: selectedEventId, nama_tiket, harga, kuota }),
            });
            const data = await res.json();
            if (!res.ok || !data.ok) throw new Error(data.message || 'Gagal menambah tiket');
            addForm.reset();
            showToast(data.message, 'success');
            await loadMaster(false);
        } catch (err) {
            showToast(err.message, 'error');
        }
    });

    detailBody.addEventListener('click', async (e) => {
        const ed = e.target.closest('[data-edit]');
        if (ed) {
            editTiketId = Number(ed.dataset.edit);
            renderTickets();
            return;
        }
        if (e.target.closest('[data-cancel]')) {
            editTiketId = null;
            renderTickets();
            return;
        }
        const sv = e.target.closest('[data-save]');
        if (sv) {
            const id = Number(sv.dataset.save);
            const nama_tiket = document.getElementById('md_n_' + id).value.trim();
            const harga = Number(document.getElementById('md_h_' + id).value);
            const kuota = Number(document.getElementById('md_k_' + id).value);
            try {
                const res = await fetch(LE_API, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': CSRF_TOKEN },
                    body: JSON.stringify({ action: 'update_tiket', id_tiket: id, nama_tiket, harga, kuota }),
                });
                const data = await res.json();
                if (!res.ok || !data.ok) throw new Error(data.message || 'Gagal memperbarui tiket');
                showToast(data.message, 'success');
                await loadMaster(false);
            } catch (err) {
                showToast(err.message, 'error');
            }
            return;
        }
        const dl = e.target.closest('[data-del]');
        if (dl) {
            const id = Number(dl.dataset.del);
            if (!confirm('Hapus tiket ini?')) return;
            try {
                const res = await fetch(LE_API, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': CSRF_TOKEN },
                    body: JSON.stringify({ action: 'delete_tiket', id_tiket: id }),
                });
                const data = await res.json();
                if (!res.ok || !data.ok) throw new Error(data.message || 'Gagal menghapus tiket');
                showToast(data.message, 'success');
                await loadMaster(false);
            } catch (err) {
                showToast(err.message, 'error');
            }
        }
    });

    document.getElementById('btnReloadMaster').addEventListener('click', () => loadMaster(false));
    loadMaster(true);
})();
</script>
<script src="../assets/js/page-transition.js" defer></script>
<script src="../assets/js/lily-bg.js" defer></script>
</body>
</html>
