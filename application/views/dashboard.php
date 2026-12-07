<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $page_title = 'Dashboard'; $this->load->view('layouts/header', array('page_title' => $page_title, 'wide_layout' => TRUE)); ?>
	<div class="dashboard-heading">
		<div>
			<p class="eyebrow">Area anggota</p>
			<h1>Dashboard</h1>
			<p class="subtitle" style="margin-bottom: 0">Anda berhasil masuk ke aplikasi.</p>
		</div>
		<?= form_open('logout') ?>
			<button class="danger" type="submit">Logout</button>
		<?= form_close() ?>
	</div>
	<div class="account">
		<p class="account-label">Nama</p>
		<p class="account-value"><?= html_escape($nama) ?></p>
		<p class="account-label">Email</p>
		<p class="account-value"><?= html_escape($email) ?></p>
	</div>
<?php $this->load->view('layouts/footer'); ?>
