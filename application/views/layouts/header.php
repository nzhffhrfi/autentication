<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= html_escape(isset($page_title) ? $page_title : 'Autentikasi') ?> | CI3 Auth</title>
	<style>
		:root { color-scheme: light; font-family: Inter, "Segoe UI", Arial, sans-serif; color: #172033; background: #f3f6fb; }
		* { box-sizing: border-box; }
		body { margin: 0; min-height: 100vh; background: radial-gradient(circle at 12% 15%, #e0edff 0, transparent 30%), #f3f6fb; }
		a { color: #315ee8; text-decoration: none; }
		a:hover { text-decoration: underline; }
		.topbar { height: 68px; display: flex; align-items: center; justify-content: space-between; padding: 0 max(24px, calc((100% - 1040px) / 2)); background: rgba(255,255,255,.88); border-bottom: 1px solid #e7ebf2; }
		.brand { color: #172033; font-size: 17px; font-weight: 750; letter-spacing: -.3px; }
		.brand-mark { display: inline-grid; place-items: center; width: 30px; height: 30px; margin-right: 9px; border-radius: 9px; color: white; background: #315ee8; }
		.top-link { color: #58647b; font-size: 14px; font-weight: 600; }
		main { width: min(100% - 32px, 450px); margin: 64px auto; }
		main.wide { width: min(100% - 32px, 760px); }
		.card { padding: 38px; border: 1px solid #e7ebf2; border-radius: 18px; background: #fff; box-shadow: 0 16px 50px rgba(32, 54, 100, .08); }
		.eyebrow { margin: 0 0 9px; color: #315ee8; font-size: 12px; font-weight: 750; letter-spacing: 1.2px; text-transform: uppercase; }
		h1 { margin: 0 0 9px; font-size: 28px; letter-spacing: -.8px; }
		.subtitle { margin: 0 0 27px; color: #68748a; font-size: 14px; line-height: 1.6; }
		.field { margin: 0 0 17px; }
		label { display: block; margin-bottom: 7px; color: #364158; font-size: 13px; font-weight: 650; }
		input { width: 100%; height: 46px; padding: 0 13px; border: 1px solid #dce2ec; border-radius: 9px; color: #172033; font: inherit; outline: none; }
		input:focus { border-color: #6684f0; box-shadow: 0 0 0 3px rgba(49, 94, 232, .12); }
		button, .button { display: inline-flex; align-items: center; justify-content: center; min-height: 45px; padding: 0 18px; border: 0; border-radius: 9px; background: #315ee8; color: #fff; font: inherit; font-size: 14px; font-weight: 700; cursor: pointer; }
		button:hover, .button:hover { background: #254ed0; text-decoration: none; }
		.button.secondary { background: #edf1fa; color: #364158; }
		.button.danger { background: #d94355; }
		.button.danger:hover { background: #bb3041; }
		.full { width: 100%; }
		.form-error { margin: 0 0 18px; padding: 12px 14px; border: 1px solid #f3c7cc; border-radius: 9px; background: #fff3f4; color: #a52e3b; font-size: 13px; line-height: 1.5; }
		.form-success { margin: 0 0 18px; padding: 12px 14px; border: 1px solid #bce7d0; border-radius: 9px; background: #effbf4; color: #206b42; font-size: 13px; line-height: 1.5; }
		.form-error p { margin: 0; }
		.form-error p + p { margin-top: 4px; }
		.form-footer { margin: 20px 0 0; color: #68748a; font-size: 13px; text-align: center; }
		.form-footer + .form-footer { margin-top: 12px; }
		.reset-link { display: block; margin-top: 8px; overflow-wrap: anywhere; }
		.dashboard-heading { display: flex; align-items: flex-start; justify-content: space-between; gap: 20px; }
		.account { margin-top: 25px; padding: 20px; border-radius: 12px; background: #f6f8fc; }
		.account-label { margin: 0 0 5px; color: #778198; font-size: 12px; }
		.account-value { margin: 0 0 17px; font-size: 15px; font-weight: 650; overflow-wrap: anywhere; }
		.account-value:last-child { margin-bottom: 0; }
		@media (max-width: 520px) { main { margin: 32px auto; } .card { padding: 26px 22px; } .topbar { padding: 0 18px; } .dashboard-heading { flex-direction: column; } }
	</style>
</head>
<body>
<header class="topbar">
	<a class="brand" href="<?= site_url($this->session->userdata('is_logged_in') ? 'dashboard' : 'login') ?>"><span class="brand-mark">A</span>CI3 Auth</a>
	<?php if ($this->session->userdata('is_logged_in')): ?>
		<a class="top-link" href="<?= site_url('dashboard') ?>">Dashboard</a>
	<?php else: ?>
		<a class="top-link" href="<?= site_url('login') ?>">Masuk</a>
	<?php endif; ?>
</header>
<main<?= !empty($wide_layout) ? ' class="wide"' : '' ?>>
	<section class="card">
		<?php if ($this->session->flashdata('success')): ?>
			<div class="form-success"><?= html_escape($this->session->flashdata('success')) ?></div>
		<?php endif; ?>
		<?php if ($this->session->flashdata('error')): ?>
			<div class="form-error"><?= html_escape($this->session->flashdata('error')) ?></div>
		<?php endif; ?>
