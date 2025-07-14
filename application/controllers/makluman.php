



<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');







class Makluman extends CI_Controller {





		function __construct(){



 		parent::__construct();



		

		/////nanti bukak balik

		//$this->log();		



		//require 'mail/PHPMailerAutoload.php';

		



	}

	 



	public function index()

	{

		$this->load->view('ukt/maklumanv');

	}	

	







}











/* End of file welcome.php */



/* Location: ./application/controllers/welcome.php */



