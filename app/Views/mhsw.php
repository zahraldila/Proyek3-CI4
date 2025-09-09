<?php
// koneksi database
$host = "localhost";
$user = "root";   
$pass = "";       
$db   = "mahasiswa";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// query ambil data mahasiswa
$sql = "SELECT * FROM biodata ORDER BY nim ASC";
$result = $conn->query($sql);
?>

<p style="text-align:center; margin:0 40px 10px 0;">
  <a href="<?= site_url('biodata/create') ?>">+ Tambah Mahasiswa</a>
</p>

<table>
    <tr>
        <th>Nim</th>
        <th>Nama Lengkap</th>
        <th>Jenis Kelamin</th>
        <th>Tanggal Lahir</th>
        <th>Aksi</th>
    </tr>
    <?php if ($result->num_rows > 0): ?>
        <?php while($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($row['nim']); ?></td>
                <td><?= htmlspecialchars($row['nama_lengkap']); ?></td>
                <td><?= htmlspecialchars($row['jenis_kelamin']); ?></td>
                <td><?= htmlspecialchars($row['tanggal_lahir']); ?></td>
                <td><a href="<?= site_url('detail/'.urlencode($row['nim'])) ?>">View Detail</a></td></td>
            </tr>
        <?php endwhile; ?>
    <?php else: ?>
        <tr>
            <td colspan="4">Data tidak ditemukan</td>
        </tr>
    <?php endif; ?>
</table>

<?php $conn->close(); ?>
