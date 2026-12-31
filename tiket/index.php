
<?php
require_once '../ticket_manager/cek_ticket_manager.php';
include '../koneksi.php';

$query = mysqli_query($conn, "
    SELECT t.*, e.nama_event
    FROM tiket t
    JOIN `event` e ON t.id_event = e.id_event
    ORDER BY t.id_tiket DESC
");

if (!$query) {
    die("Query gagal: " . mysqli_error($conn));
}

function h($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Tickets | TICKETIN</title>

<style>
* { box-sizing: border-box; font-family: Arial, sans-serif; }

body {
    background: #080b16;
    color: white;
    padding: 40px 7%;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    margin-bottom: 35px;
}

.logo {
    font-size: 28px;
    font-weight: bold;
    letter-spacing: 2px;
}

.logo span { color: #a78bfa; }

.subtitle {
    color: #969db4;
    margin-top: 10px;
}

.btn {
    padding: 11px 16px;
    background: linear-gradient(110deg,#8064e9,#4778ed);
    color: white;
    border: none;
    border-radius: 8px;
    text-decoration: none;
    cursor: pointer;
    font-size: 12px;
}

.btn-edit { background: #4778ed; }
.btn-delete { background: #dc465c; }
.btn-home { background: #252e46; }

.table-container {
    background: #131a2c;
    border: 1px solid #ffffff15;
    border-radius: 15px;
    padding: 25px;
    overflow-x: auto;
}

h2 { margin-bottom: 22px; }

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

th, td {
    padding: 17px;
    text-align: left;
    border-bottom: 1px solid #ffffff15;
}

th {
    color: #a78bfa;
    font-size: 13px;
}

td {
    font-size: 13px;
    color: #d5d9e8;
}

.actions {
    display: flex;
    gap: 8px;
}

.actions form { margin: 0; }

.price { color: #a78bfa; font-weight: bold; }

.empty {
    text-align: center;
    padding: 30px;
    color: #969db4;
}

.back { margin-top: 25px; }

@media(max-width:600px) {
    body { padding: 25px 5%; }
}

.btn-kuota {
    display: inline-block;
    padding: 8px 12px;
    background: linear-gradient(135deg, #7657e8, #3989e8);
    color: white;
    text-decoration: none;
    border-radius: 7px;
    font-size: 13px;
    font-weight: bold;
}

.btn-kuota:hover {
    opacity: 0.85;
}
</style>
<link rel="stylesheet" href="../assets/css/page-transition.css">
<script>if(!matchMedia('(prefers-reduced-motion:reduce)').matches&&!('onpageswap'in window))document.documentElement.classList.add('tt-pre-enter');</script>
<link rel="stylesheet" href="../assets/css/lily-bg.css">
</head>

<body>

<div class="header">
    <div>
        <div class="logo">TICKET<span>IN.</span></div>
        <p class="subtitle"><?= is_admin() ? 'Admin Dashboard' : 'Ticket Manager Dashboard' ?> / Ticket Management</p>
    </div>

    <a href="tambah.php" class="btn">+ Tambah Tiket</a>
</div>

<div class="table-container">

<h2>Daftar Tiket</h2>

<table>
<thead>
<tr>
    <th>ID</th>
    <th>Nama Event</th>
    <th>Jenis Tiket</th>
    <th>Harga</th>
    <th>Kuota</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php if (mysqli_num_rows($query) > 0): ?>

<?php while ($row = mysqli_fetch_assoc($query)): ?>

<tr>
    <td><?= h($row['id_tiket']) ?></td>
    <td><?= h($row['nama_event']) ?></td>
    <td><?= h($row['nama_tiket']) ?></td>
    <td class="price">
        Rp <?= number_format($row['harga'], 0, ',', '.') ?>
    </td>
    <td><?= h($row['kuota']) ?></td>

    <td>
        <div class="actions">

            <a class="btn btn-edit"
               href="edit.php?id=<?= (int)$row['id_tiket'] ?>">
               Edit
            </a>
<a href="tambah_kuota.php?id=<?= (int)$row['id_tiket'] ?>"
   class="btn-kuota">
    + Tambah Kuota
</a>
            <?php if (is_admin()): ?>
            <form action="hapus.php" method="POST"
                  onsubmit="return confirm('Yakin ingin menghapus tiket ini?')">
    <?= csrf_field() ?>

                <input type="hidden" name="id"
                       value="<?= (int)$row['id_tiket'] ?>">

                <button type="submit" class="btn btn-delete">
                    Hapus
                </button>
            </form>
            <?php endif; ?>

        </div>
    </td>
</tr>

<?php endwhile; ?>

<?php else: ?>

<tr>
    <td colspan="6" class="empty">Belum ada data tiket.</td>
</tr>

<?php endif; ?>

</tbody>
</table>
</div>

<div class="back">
    <a href="<?= htmlspecialchars(get_dashboard_url('../')) ?>" class="btn btn-home">← Kembali ke Dashboard</a>
</div>

<script src="../assets/js/page-transition.js" defer></script>
<script src="../assets/js/lily-bg.js" defer></script>
</body>
</html>
