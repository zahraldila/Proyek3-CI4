<h3>Detail Mahasiswa</h3>
<p><b>NIM:</b> <?= esc($row['nim']) ?></p>
<p><b>Nama Lengkap:</b> <?= esc($row['nama_lengkap']) ?></p>
<p><b>Jenis Kelamin:</b> <?= esc($row['jenis_kelamin']) ?></p>
<p><b>Tanggal Lahir:</b> <?= esc($row['tanggal_lahir']) ?></p>

<p><a href="<?= site_url('mhsw') ?>">Kembali</a></p>
