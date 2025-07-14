<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Utama extends CI_Controller {
	
	function __construct(){
 		parent::__construct();
		$this->load->library('form_validation');
		$this->load->model('Login_model');
		$this->load->model('Jabatan_model');
		$this->load->model('Pengusaha_model');
	}
	
	public function index(){
		session_start();
        session_destroy();
		$data['nav'] = 1;
		$data['viewpost'] = "main/main_page";
		$this->load->view('main/layout', $data);
	}
	
}