<section class="panel mx-auto" style="max-width:560px">
<h2>Pengaturan akun</h2>
<?php $form('profile') ?>
<label>Foto profil · JPG/PNG hingga 1,5 MB<input type="file" accept="image/png,image/jpeg" name="image"></label>
<label>Nama<input name="name" value="<?= esc($user['name'],'attr') ?>" required maxlength="80"></label>
<label>Email<input name="email" type="email" value="<?= esc($user['email'],'attr') ?>" required></label>
<label>Kata sandi baru (opsional)<input name="password" type="password" minlength="8" autocomplete="new-password"></label>
<label>Kata sandi saat ini<input type="password" name="current" required autocomplete="current-password"></label>
<button class="btn primary">Simpan profil</button></form></section>