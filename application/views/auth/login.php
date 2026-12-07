<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $page_title = 'Login'; $this->load->view('layouts/header', array('page_title' => $page_title)); ?>
	<p class="eyebrow">Selamat datang kembali</p>
	<h1>Login ke akun Anda</h1>
	<p class="subtitle">Masuk untuk melanjutkan ke dashboard.</p>
	<?php if (validation_errors()): ?><div class="form-error"><?= validation_errors() ?></div><?php endif; ?>
	<?= form_open('login') ?>
		<div class="field">
			<label for="email">Email</label>
			<input id="email" type="email" name="email" value="<?= set_value('email') ?>" maxlength="100" autocomplete="email" required>
		</div>
		<div class="field">
			<label for="password">Password</label>
			<input id="password" type="password" name="password" autocomplete="current-password" required>
		</div>
		<button class="full" type="submit">Masuk</button>
	<?= form_close() ?>
	<p class="form-footer"><a href="<?= site_url('forgot-password') ?>">Lupa password?</a></p>
	<p class="form-footer">Belum punya akun? <a href="<?= site_url('register') ?>">Daftar sekarang</a></p>
<?php $this->load->view('layouts/footer'); ?>
