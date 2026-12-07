<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate');
		$this->output->set_header('Pragma: no-cache');
		$this->output->set_header('Expires: 0');

		if (!$this->session->userdata('is_logged_in')) {
			redirect('login');
		}
	}

	public function index()
	{
		$this->load->view('dashboard', array(
			'nama' => $this->session->userdata('user_name'),
			'email' => $this->session->userdata('user_email')
		));
	}
}
