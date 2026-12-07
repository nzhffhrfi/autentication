<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $page_title = 'Lupa Password'; $this->load->view('layouts/header', array('page_title' => $page_title)); ?>
	<p class="eyebrow">Pemulihan akun</p>
	<h1>Lupa password?</h1>
	<p class="subtitle">Masukkan email akun Anda untuk membuat link reset password.</p>
	<?php if (validation_errors()): ?><div class="form-error"><?= validation_errors() ?></div><?php endif; ?>
	<?= form_open('forgot-password') ?>
		<div class="field">
			<label for="email">Email</label>
			<input id="email" type="email" name="email" value="<?= set_value('email') ?>" maxlength="100" autocomplete="email" required>
		</div>
		<button class="full" type="submit">Buat link reset</button>
	<?= form_close() ?>
	<?php $reset_link = $this->session->flashdata('reset_link'); ?>
	<?php if ($reset_link): ?>
		<div class="form-success" style="margin-top: 18px">
			Link reset berlaku selama satu jam:
			<a class="reset-link" href="<?= html_escape($reset_link) ?>"><?= html_escape($reset_link) ?></a>
		</div>
	<?php endif; ?>
	<p class="form-footer"><a href="<?= site_url('login') ?>">Kembali ke login</a></p>
<?php $this->load->view('layouts/footer'); ?>
