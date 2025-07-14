<?php

if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Api extends CI_Controller {

	

	function __construct(){

 		parent::__construct();

		$this->load->library('form_validation');

		$this->load->model('Api_model');
		
		$this->load->model('Bayaran_resit_model');
		$this->load->model('Bayaran_bulan_model');
		$this->load->model('Takwin_model');
		$this->load->model('Bayaran_resit_model');

		$valid_passwords = array ("cajwarisan" => "pentadbircw86");
		$valid_users = array_keys($valid_passwords);

		$user = $_SERVER['PHP_AUTH_USER'];
		$pass = $_SERVER['PHP_AUTH_PW'];

		$validated = (in_array($user, $valid_users)) && ($pass == $valid_passwords[$user]);

		if (!$validated) {
  			header('WWW-Authenticate: Basic realm="My Realm"');
  			header('HTTP/1.0 401 Unauthorized');
  			die ("Not authorized");
		}

	}

	

	public function index(){

		session_start();

        	session_destroy();

		$data['nav'] = 1;

		$data['viewpost'] = "main/main_page1";

		$this->load->view('main/layout1', $data);

	}

	public function bil(){

		$bils = $this->Api_model->declare_pay();

		$data['response'] = $bils;

		$this->load->view('api/api', $data);

	}

	public function find_bill($id_pbt,$no_bil){

		$bils = $this->Api_model->find_bill($id_pbt,$no_bil);

		$data['response'] = $bils;

		$this->load->view('api/api', $data);

	}

		//public function update_pay($no_bil,$pay){

		//$bils = $this->Api_model->update_pay($no_bil,$pay);

		//$data['response'] = $bils;

		//$this->load->view('api/api', $data);

	///}


public function update_pay($no_bil,$pay,$resit_ebayar){
		//echo $no_bil;
		$bayaran1 = $this->Bayaran_resit_model->search_bayaran_resit($no_bil);
		$bil = $this->Bayaran_bulan_model->detail_bayaran_bulan($bayaran1->id_bayaran_bulan);
		$now = DATE("d-m-Y H:i:s",date_default_timezone_set("Asia/Kuala_Lumpur"));
		$now2 = date("Y-m-d H:i:s");
		
		if($this->Takwin_model->check_bayaran($bil->bulan,$bil->tahun) == FALSE){
										$form_data = array(
										'tarikh_bayaran'=>$now2,
										'bayaran'=>$pay,
										'status_bayaran'=>('semasa'),
										'resit_pbt'=>$resit_ebayar,
										'status'=>('baru'),
										'status_resit'=>('4')
										
									);
									
									$bils = $this->Api_model->update_pay($no_bil,$form_data);
									print_r($bils);
								}else{
									$takwin = $this->Takwin_model->check_bayaran($bil->bulan,$bil->tahun);
									if($takwin->tarikh_hotel >=$now2){
										$form_data = array(
											'tarikh_bayaran'=>$now2,
											'bayaran'=>$pay,
											'status_bayaran'=>('semasa'),
											'resit_pbt'=>$resit_ebayar,
											'status'=>('baru'),
											'status_resit'=>('4')
											
										);
										$bils=$this->Api_model->update_pay($no_bil,$form_data);
									}else{

									
									//////////////////////////////////////////////////////////////////////

										$form_data = array(
											'tarikh_bayaran'=>$now2,
											'bayaran'=>$pay,
											'status_bayaran'=>('tunggak'),
											'resit_pbt'=>$resit_ebayar,
											'status'=>('baru'),
											'status_resit'=>('4')
										
										);
										$bils=$this->Api_model->update_pay($no_bil,$form_data);
									}
			
								}
		//$bils = $this->Api_model->update_pay($no_bil,$pay,$form_data);

		$data['response'] = $bils;

		echo json_encoded($data['response']);

		//--$this->load->view('api/api', $data);

	}



		public function find_pbt(){

		$bils = $this->Api_model->find_pbt();

		$data['response'] = $bils;

		//$this->load->view('api/api', $data);

	}

	public function try_pull(){
	$id_pbt = $this->input->post('id_pbt');
	$no_bil = $this->input->post('no_bil');

	$login = 'cajwarisan';
	$pass = 'pentadbircw86';

		
	$ch = curl_init();                    // Initiate cURL
    	$url = "https://cw.melaka.gov.my/index.php/api/find_bill/".$id_pbt."/".$no_bil.""; // Where you want to post data
	curl_setopt($ch, CURLOPT_USERPWD, "$login:$pass");
   	curl_setopt($ch, CURLOPT_URL,$url);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    	curl_setopt($ch, CURLOPT_POST, true);  // Tell cURL you want to post something
    	curl_setopt($ch, CURLOPT_POSTFIELDS, "var1=value1&var2=value2&var_n=value_n"); // Define what you want to post
    	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return the output in string format
    	$curl_response = curl_exec($ch);
    	curl_close ($ch); // Close cURL handle

	$data['response'] = json_decode($curl_response);
	$this->load->view('api/try',$data);

	}


	public function try_pull_pbt(){
	$id_pbt = $this->input->post('id_pbt');

	$login = 'cajwarisan';
	$pass = 'pentadbircw86';

		
	$ch = curl_init();                    // Initiate cURL
    	$url = "https://cw.melaka.gov.my/index.php/api/bil"; // Where you want to post data
	curl_setopt($ch, CURLOPT_USERPWD, "$login:$pass");
   	curl_setopt($ch, CURLOPT_URL,$url);
	curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    	curl_setopt($ch, CURLOPT_POST, true);  // Tell cURL you want to post something
    	curl_setopt($ch, CURLOPT_POSTFIELDS, "var1=value1&var2=value2&var_n=value_n"); // Define what you want to post
    	curl_setopt($ch, CURLOPT_RETURNTRANSFER, true); // Return the output in string format
	$curl_response = curl_exec($ch);

    	curl_close ($ch); // Close cURL handle
 
	$data['response'] = json_decode($curl_response);
				
	$this->load->view('api/try_pbt',$data);

	}


	public function mywarisan_insert_api(){
	$curl = curl_init();

	curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://stg.windowmalaysia.my/warisan-public/api/warisan',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_POST => 1,
    CURLOPT_POSTFIELDS => '{ 
    "request": { 
        "header": { 
            "clientId": "warisanmelaka", 
            "function": "wm.hotel.addcheckin", 
            "signature": "c4jw4r154n" 
        }, 
        "body": { 
            "checkInDate": "2021-08-05", 
            "totalRoom": 1, 
            "licenseNo": "test123", 
            "totalGuest": 4, 
            "totalNight": 2 
        } 
    } 
} \'',
    CURLOPT_HTTPHEADER => array(
        'Accept-Encoding: application/json',
        'Content-Type: application/json'

    ),
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;

	

}

	

}







