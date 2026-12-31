
<?php
require_once '../ticket_manager/cek_ticket_manager.php';
include '../koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM `event` ORDER BY id_event DESC");

if (!$query) {
    die("Gagal mengambil data: " . mysqli_error($conn));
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
<title>Manage Events | TICKETIN</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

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

.logo span {
    color: #a78bfa;
}

.subtitle {
    color: #969db4;
    margin-top: 10px;
}

.btn {
    padding: 12px 20px;
    background: linear-gradient(110deg, #8064e9, #4778ed);
    color: white;
    border: none;
    border-radius: 9px;
    text-decoration: none;
    cursor: pointer;
    display: inline-block;
    font-size: 13px;
}

.btn:hover {
    opacity: .8;
}

.btn-edit {
    background: #4778ed;
}

.btn-delete {
    background: #dc465c;
}

.btn-home {
    background: #252e46;
}

.table-container {
    background: #131a2c;
    border: 1px solid #ffffff15;
    border-radius: 15px;
    padding: 25px;
    overflow-x: auto;
}

h2 {
    margin-bottom: 22px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 550px;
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

.actions .btn {
    padding: 9px 12px;
}

.empty {
    text-align: center;
    padding: 30px;
    color: #969db4;
}

.back {
    margin-top: 25px;
}

@media(max-width:600px) {
    body {
        padding: 25px 5%;
    }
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
        <p class="subtitle"><?= is_admin() ? 'Admin Dashboard' : 'Ticket Manager Dashboard' ?> / Event Management</p>
    </div>

    <div>
        <a href="tambah.php" class="btn">+ Tambah Event</a>
    </div>
</div>

<div class="table-container">

    <h2>Daftar Event</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Event</th>
                <th>Tanggal Event</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>

        <?php if (mysqli_num_rows($query) > 0): ?>

            <?php while ($row = mysqli_fetch_assoc($query)): ?>

                <tr>
                    <td><?= h($row['id_event']) ?></td>

                    <td><?= h($row['nama_event']) ?></td>

                    <td><?= h($row['tanggal_event']) ?></td>

                    <td>
                        <div class="actions">
                            <a class="btn btn-edit"
                               href="edit.php?id=<?= (int)$row['id_event'] ?>">
                                Edit
                            </a>

                            <?php if (is_admin()): ?>
                            <form action="hapus.php" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus event ini?')">
    <?= csrf_field() ?>
                                <input type="hidden" name="id"
                                       value="<?= (int)$row['id_event'] ?>">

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
                <td colspan="4" class="empty">
                    Belum ada data event.
                </td>
            </tr>

        <?php endif; ?>

        </tbody>
    </table>

</div>

<div class="back">
    <a href="<?= htmlspecialchars(get_dashboard_url('../')) ?>" class="btn btn-home">
        ← Kembali ke Dashboard
    </a>
</div>

<script src="../assets/js/page-transition.js" defer></script>
<script src="../assets/js/lily-bg.js" defer></script>
</body>
</html>
