<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $page_title = 'Reset Password'; $this->load->view('layouts/header', array('page_title' => $page_title)); ?>
	<p class="eyebrow">Keamanan akun</p>
	<h1>Buat password baru</h1>
	<p class="subtitle">Gunakan password minimal 6 karakter. Link reset berlaku selama satu jam.</p>
	<?php if (validation_errors()): ?><div class="form-error"><?= validation_errors() ?></div><?php endif; ?>
	<?= form_open('reset-password/' . rawurlencode($reset_token)) ?>
		<div class="field">
			<label for="password">Password baru</label>
			<input id="password" type="password" name="password" minlength="6" autocomplete="new-password" required>
		</div>
		<div class="field">
			<label for="passconf">Konfirmasi password</label>
			<input id="passconf" type="password" name="passconf" minlength="6" autocomplete="new-password" required>
		</div>
		<button class="full" type="submit">Simpan password baru</button>
	<?= form_close() ?>
<?php $this->load->view('layouts/footer'); ?>
