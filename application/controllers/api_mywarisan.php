<?php

if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Api_mywarisan extends CI_Controller {

	

	function __construct(){

 		parent::__construct();

		$this->load->library('form_validation');

		$this->load->model('Api_model');
		
		
	}

	

	public function index(){

		session_start();

        	session_destroy();

		$data['nav'] = 1;

		$data['viewpost'] = "main/main_page1";

		$this->load->view('main/layout1', $data);

	}

	
//public function mywarisan_insert_api($tarikh,$e,$iduser,$m,$indicator){

	//$cari_lesen = $this->Api_model->cari_nolesen($iduser);
	//$no_lesen = $cari_lesen->no_lesen;
	
	//echo $tarikh;
	//echo "total bilik".$e;
	//echo "lesen".$no_lesen;
	//echo $m;
	//echo $indicator;

	////note: kalau ada error..invalid []...bla...kena tgk dkt body yg ada nama field tu. dia sensitif sikit, kalau problem copy balik body dari postman dan paste dkt sini////


	///$curl = curl_init();

	//curl_setopt_array($curl, array(
    	//CURLOPT_URL => 'https://warisanmelaka.my/api/warisan',
    	//CURLOPT_RETURNTRANSFER => true,
    	//CURLOPT_ENCODING => '',
    	//CURLOPT_MAXREDIRS => 10,
    	//CURLOPT_TIMEOUT => 0,
    	//CURLOPT_FOLLOWLOCATION => true,
    	///CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    	//CURLOPT_POST => 1,
    	//CURLOPT_POSTFIELDS => '{ 
    	//"request": { 
       // "header": { 
           // "clientId": "warisanmelaka", 
           // "function": "wm.hotel.addcheckin", 
          //  "signature": "c4jw4r154n" 
       	// }, 
       //  "body": {
         //   "checkInDate": "'.$tarikh.'",
         //   "totalRoom": "'.$e.'", 
         //   "licenseNo": "'.$no_lesen.'",
         //   "totalGuest": "'.$m.'", 
          //  "totalNight": 0,
          //  "indicator": "'.$indicator.'"         	 
	//} 
    	//} 
	//}',
    	//CURLOPT_HTTPHEADER => array(
       // 'Accept-Encoding: application/json',
       // 'Content-Type: application/json'

    	//),
	//));

	//$response = curl_exec($curl);

	//curl_close($curl);
	//echo $response;
//}




public function mywarisan_insert_api_new($tarikh,$e,$iduser,$m,$indicator){

	$cari_lesen = $this->Api_model->cari_nolesen($iduser);
	$no_lesen = $cari_lesen->no_lesen;
	
	echo $tarikh;
	echo "total bilik".$e;
	echo "lesen".$no_lesen;
	echo $m;
	echo $indicator;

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
  CURLOPT_POSTFIELDS =>'{
    "request": {
        "header": {
            "clientId": "warisanmelaka",
            "function": "wm.hotel.addcheckin",
            "signature": "c4jw4r154n"
        },
        "body": {
            "checkInDate": "'.$tarikh.'",
            "totalRoom": "'.$e.'", 
            "licenseNo": "'.$no_lesen.'",
            "totalGuest": "'.$m.'", 
            "totalNight": 0,
            "indicator": "'.$indicator.'"        
}
    }
}',
  CURLOPT_HTTPHEADER => array(
    'Content-Type: application/json',
     ),
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;



	
}






}

