<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $page_title = 'Daftar'; $this->load->view('layouts/header', array('page_title' => $page_title)); ?>
	<p class="eyebrow">Buat akun</p>
	<h1>Daftar akun baru</h1>
	<p class="subtitle">Isi data berikut untuk memulai.</p>
	<?php if (validation_errors()): ?><div class="form-error"><?= validation_errors() ?></div><?php endif; ?>
	<?= form_open('register') ?>
		<div class="field">
			<label for="name">Nama</label>
			<input id="name" type="text" name="name" value="<?= set_value('name') ?>" maxlength="100" autocomplete="name" required>
		</div>
		<div class="field">
			<label for="email">Email</label>
			<input id="email" type="email" name="email" value="<?= set_value('email') ?>" maxlength="100" autocomplete="email" required>
		</div>
		<div class="field">
			<label for="password">Password</label>
			<input id="password" type="password" name="password" minlength="6" autocomplete="new-password" required>
		</div>
		<div class="field">
			<label for="passconf">Konfirmasi password</label>
			<input id="passconf" type="password" name="passconf" minlength="6" autocomplete="new-password" required>
		</div>
		<button class="full" type="submit">Buat akun</button>
	<?= form_close() ?>
	<p class="form-footer">Sudah punya akun? <a href="<?= site_url('login') ?>">Login</a></p>
<?php $this->load->view('layouts/footer'); ?>
