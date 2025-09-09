<h3>Login</h3>
<?php if(session('error')): ?><p style="color:red;"><?= esc(session('error')) ?></p><?php endif; ?>
<form method="post" action="<?= site_url('login') ?>">
  <?= csrf_field() ?>
  <p>Username: <input name="username" value="<?= esc(old('username')) ?>" required></p>
  <p>Password: <input type="password" name="password" required></p>
  <button type="submit">Masuk</button>
</form>
