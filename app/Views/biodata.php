<!DOCTYPE html>
<html>
<head><title>Tambah Mahasiswa</title></head>
<body>
  <h2>Tambah Data Mahasiswa</h2>

  <?php if(session()->getFlashdata('error')): ?>
    <p style="color:red;"><?= session()->getFlashdata('error') ?></p>
  <?php endif; ?>

  <?php $errors = session('errors') ?? []; ?>

  <form method="post" action="<?= site_url('biodata/store') ?>">
    <?= csrf_field() ?>

    <p>
      NIM:
      <input type="text" name="nim" value="<?= old('nim') ?>">
      <?php if(isset($errors['nim'])): ?><br>
        <small style="color:red;"><?= esc($errors['nim']) ?></small>
      <?php endif; ?>
    </p>

    <p>
      Nama Lengkap:
      <input type="text" name="nama_lengkap" value="<?= old('nama_lengkap') ?>">
      <?php if(isset($errors['nama_lengkap'])): ?><br>
        <small style="color:red;"><?= esc($errors['nama_lengkap']) ?></small>
      <?php endif; ?>
    </p>

    <p>
  Jenis Kelamin: 
    <label>
        <input type="radio" name="jenis_kelamin" value="L" 
        <?= old('jenis_kelamin')=='L'?'checked':'' ?>>
        Laki-laki
    </label>
    <label>
        <input type="radio" name="jenis_kelamin" value="P" 
        <?= old('jenis_kelamin')=='P'?'checked':'' ?>>
        Perempuan
    </label>
    
    <?php if(isset($errors['jenis_kelamin'])): ?><br>
        <small style="color:red;"><?= esc($errors['jenis_kelamin']) ?></small>
    <?php endif; ?>
    </p>

    <p>
      Tanggal Lahir:
      <input type="date" name="tanggal_lahir" value="<?= old('tanggal_lahir') ?>">
      <?php if(isset($errors['tanggal_lahir'])): ?><br>
        <small style="color:red;"><?= esc($errors['tanggal_lahir']) ?></small>
      <?php endif; ?>
    </p>

    <button type="submit">Simpan</button>
  </form>

  <p><a href="<?= site_url('biodata') ?>">Kembali</a></p>
</body>
</html>
