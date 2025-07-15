<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Main extends CI_Controller {
	
	function __construct(){
 		parent::__construct();
		$this->load->library('form_validation');
		$this->load->model('Login_model');
		$this->load->model('Jabatan_model');
		$this->load->model('Hotel_model');
	}
	
	public function index(){
		session_start();
        session_destroy();
		$data['nav'] = 1;
		$data['viewpost'] = "main/main_page1";
		$this->load->view('main/layout1', $data);
	}
	
	public function login_user(){
		$data['message'] = '';
		$data['nav'] = 1;
		$this->load->helper(array('form'));
		$this->form_validation->set_error_delimiters('<span class="alert alert-error">', '</span>');
		$this->form_validation->set_rules('no_lesen','no lesen', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('katalaluan','katalaluan', 'trim|required', 'xss_clean');
		if($this->form_validation->run() == FALSE){
		}else{
			$no_lesen = mysql_real_escape_string($this->input->post('no_lesen', TRUE));
			$katalaluan = mysql_real_escape_string($this->input->post('katalaluan', TRUE));
			$katalaluan = sha1($katalaluan);
			if($this->Login_model->login_user_lesen($no_lesen) == FALSE){
				$data['message'] = '<div class="alert alert-error">No lesen tiada dalam rekod</div>';
			}else if($this->Login_model->login_user($no_lesen,$katalaluan) == FALSE){
				$data['message'] = '<div class="alert alert-error">Sila pastikan no lesen dan katalaluan tepat</div>';
			}else{
				session_start();
				$result = $this->Login_model->login_user($no_lesen,$katalaluan);
				$_SESSION['nolesen'] = $no_lesen;
				$_SESSION['nama_hotel'] = $result->nama_hotel;
				$_SESSION['nama_user'] = $result->nama_pemegang;
				$_SESSION['iduser'] = $result->id;
				$_SESSION['psw_change'] = $result->psw_change; 
				$_SESSION['id_pbt_user'] = $result->id_pbt;
				$_SESSION['jenis'] = 'w4r1s4n';
				redirect('hotel');
			}
		}
		$data['viewpost'] = "main/login_user";
		$this->load->view('main/layout1', $data);
	}
	
	public function daftar_user(){
		$data['nav'] = 1;
		$data['message'] = '';
		$this->load->helper(array('form'));
		// $this->form_validation->set_error_delimiters('<span class="alert alert-error">', '</span>');
		$this->form_validation->set_rules('no_lesen','no lesen', 'trim|required|is_unique[hotels.no_lesen]', 'xss_clean');
		$this->form_validation->set_rules('jabatan','jabatan', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('no_ic','no ic / no syarikat', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('nama_pemegang_hotel','nama pemegang hotel', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('nama_hotel','nama hotel', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('alamat_lesen','alamat pemegang lesen', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('alamat_harta','alamat harta', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('no_telefon','no telefon', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('emel','emel', 'trim|required', 'xss_clean');
	
		$data['deparments'] = $this->Jabatan_model->show_pbt_only2();
		if ($this->form_validation->run() == FALSE ){
		}else{
			$katalaluan = $this->random_password(8);
			$password = sha1($katalaluan);
			$email = $this->input->post('emel', TRUE);
			$form_data = array(
				'no_lesen'=>$this->input->post('no_lesen', TRUE),
				'id_pbt'=>$this->input->post('jabatan', TRUE),
				'noic_nosyarikat'=>$this->input->post('no_ic', TRUE),
				'nama_pemegang'=>$this->input->post('nama_pemegang_hotel', TRUE),
				'nama_hotel'=>$this->input->post('nama_hotel', TRUE),
				'alamat_lesen'=>$this->input->post('alamat_lesen', TRUE),
				'alamat_harta'=>$this->input->post('alamat_harta', TRUE),
				'no_telefon'=>$this->input->post('no_telefon', TRUE),
				'katalaluan'=>($password),
				'emel'=>($email)
			);
			if($this->Hotel_model->daftar_pengusaha($form_data) == TRUE){
				if($this->send_mail($email,$katalaluan) == TRUE){
					$data['message'] = '<div class="alert alert-success">Pendaftaran telah berjaya. Sila semak email anda</div>';
				}else{
					$data['message'] = '<div class="alert alert-warning">Pengusaha hotel berjaya didaftar tetapi email tidak dapat dihantar. Sila pastikan email adalah betul.</div>';
				}				
			}else{
				$data['message'] = '<div class="alert alert-error">Pengusaha hotel tidak berjaya didaftar</div>';
			}
		}
		$data['viewpost'] = "users/daftar_user";
		$this->load->view('main/layout1', $data);
	}
	
	public function katalaluan_user(){
		$data['nav'] = 1;
		$this->load->helper(array('form'));
		$this->form_validation->set_rules('email','email', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('no_lesen','no lesen', 'trim|required', 'xss_clean');
		if($this->input->post('mysubmit')){
			if ($this->form_validation->run() == FALSE ){
				$data['message'] = '<div class="alert alert-error">Sila penuhkan maklumat email dan no lesen</div>';
			}else{
				$no_lesen = $this->input->post('no_lesen', TRUE);
				$email = $this->input->post('email', TRUE);
				if($this->Hotel_model->search_forget_psw($no_lesen,$email) == TRUE){
					$katalaluan = $this->random_password(8);
					$password = sha1($katalaluan);
					$form_data = array(
						'katalaluan'=>($password)
					);
					if($this->Hotel_model->ubahsuai_pengusaha1($form_data,$no_lesen) == TRUE){
						if($this->send_mail($email,$katalaluan,$no_lesen) == TRUE){
							$data['form1_errors'] = '<div class="alert alert-success">Katalaluan berjaya diubahsuai. Pengusaha akan menerima email katalaluan baru</div>';
						}else{
							$data['form1_errors'] = '<div class="alert alert-warning">Katalaluan berjaya diubahsuai tetapi email tidak dapat dihantar. Sila pastikan email adalah betul.</div>';
						}
					}else{
						$data['message'] = '<div class="alert alert-error">Katalaluan tidak berjaya dikemaskini</div>';
					}	
				}else{
					$data['form1_errors'] = '<div class="alert alert-error">Email dan No Lesen tidak sama</div>';
				}
			}
		}
		// $data['item'] = $this->Hotel_model->detail_pengusaha($iduser);
		$data['viewpost'] = "main/terlupa_katalaluan_user";
		$this->load->view('main/layout1', $data);
	}
	
	function random_password( $length = 8 ) {
		// $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_-=+;:,.?";
		$chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*";
		$password = substr( str_shuffle( $chars ), 0, $length );
		return $password;
	}
	
	function send_mail($email,$psw,$no_lesen) {
		$config = Array(
			'protocol' => 'smtp',
			'smtp_host' => 'smtp.melaka.gov.my',
			'smtp_user' => 'cajwarisan_admin@melaka.gov.my',
			'smtp_pass' => 'C4jabcd###12',
			'smtp_port' => '587',
			'smtp_crypto'=>'tls',
			'mailtype' => 'html',		);
		 
		//load email library
		$this->load->library('email', $config);
		$this->email->set_newline("\r\n");
		 
		//set email information and content
		$this->email->from('cajwarisan_admin@melaka.gov.my');
		$this->email->to($email);
		$this->email->cc('nurainsaid@melaka.gov.my');
		 
		$this->email->subject('Akaun baru sistem caj warisan');
		// $this->email->message('Terima kasih');
		$data['psw'] = $psw;
		$data['username'] = $no_lesen;
		$data['email'] = $email;
		$this->email->message($this->load->view('main/reset_pass.php', $data, TRUE));
		 
		if($this->email->send()){
			return TRUE;
		}else{
			return FALSE;
			// show_error($this->email->print_debugger());
		}
	}
	
	function send_mail_forget_user($email,$psw) {
		$config = Array(
			'protocol' => 'smtp',
			'smtp_host' => '172.16.254.99',
			'smtp_port' => 25,
			'mailtype' => 'html',
		);
		 
		//load email library
		$this->load->library('email', $config);
		$this->email->set_newline("\r\n");
		 
		$this->email->from('azahar.jantan@melaka.gov.my', 'Azahar Jantan');
		$this->email->to($email);
		 
		$this->email->subject('Katalaluan baru sistem caj warisan');
		$data['psw'] = $psw;
		
		$this->email->message($this->load->view('main/email_forget_user.php', $data, TRUE));
		 
		if($this->email->send()){
			return TRUE;
		}else{
			return FALSE;
		}
	}
	
	public function login_pbt(){
		$data['nav'] = 1;
		$data['message'] = '';
		$this->load->helper(array('form'));
		$this->form_validation->set_error_delimiters('<span class="alert alert-error">', '</span>');
		$this->form_validation->set_rules('no_ic','no ic', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('katalaluan','katalaluan', 'trim|required', 'xss_clean');
		if($this->form_validation->run() == FALSE){
		}else{
			$no_ic = mysql_real_escape_string($this->input->post('no_ic', TRUE));
			$katalaluan = mysql_real_escape_string($this->input->post('katalaluan', TRUE));
			$katalaluan = sha1($katalaluan);
			if($this->Login_model->login_pbt_ic($no_ic) == FALSE){
				$data['message'] = '<div class="alert alert-error">No kad pengenalan tiada dalam rekod</div>';
			}else if($this->Login_model->login_pbt($no_ic,$katalaluan) == FALSE){
				$data['message'] = '<div class="alert alert-error">Sila pastikan no ic dan katalaluan tepat</div>';
			}else{
				session_start();
				$result = $this->Login_model->login_pbt($no_ic,$katalaluan);
				$_SESSION['nama_user'] = $result->nama;
				$_SESSION['noic'] = $no_ic;
				$_SESSION['iduser'] = $result->id;
				$_SESSION['id_pbt'] = $result->id_jabatan;
				$_SESSION['nama_jabatan'] = $result->nama_jabatan;
				$_SESSION['jenis'] = 'w4r1s4n';
				redirect('pbt');
			}
		}
		$data['viewpost'] = "main/login_pbt";
		$this->load->view('main/layout1', $data);
	}
	
	public function terlupa_katalaluan_pbt(){
	}
	
	public function login_ukt(){
		$data['nav'] = 1;
		$data['message'] = '';
		$this->load->helper(array('form'));
		$this->form_validation->set_error_delimiters('<span class="alert alert-error">', '</span>');
		$this->form_validation->set_rules('no_ic','no ic', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('katalaluan','katalaluan', 'trim|required', 'xss_clean');
		if($this->form_validation->run() == FALSE){
		}else{
			$no_ic = mysql_real_escape_string($this->input->post('no_ic', TRUE));
			$katalaluan = mysql_real_escape_string($this->input->post('katalaluan', TRUE));
			$katalaluan = sha1($katalaluan);
			if($this->Login_model->login_ukt_ic($no_ic) == FALSE){
				$data['message'] = '<div class="alert alert-error">No kad pengenalan tiada dalam rekod</div>';
			}else if($this->Login_model->login_ukt($no_ic,$katalaluan) == FALSE){
				$data['message'] = '<div class="alert alert-error">Sila pastikan no ic dan katalaluan tepat</div>';
			}else{
				session_start();
				$result = $this->Login_model->login_ukt($no_ic,$katalaluan);
				$_SESSION['noic'] = $no_ic;
				$_SESSION['iduser'] = $result->id;
				$_SESSION['nama_user'] = $result->nama;
				$_SESSION['id_jabatan'] = $result->id_jabatan;
				$_SESSION['jenis'] = 'w4r1s4n';
				redirect('ukt');
			}
		}
		$data['viewpost'] = "main/login_ukt";
		$this->load->view('main/layout1', $data);
	}
	
	public function terlupa_katalaluan_ukt(){
	}
	
	public function logout(){
		session_start();
        session_destroy();
		redirect('main');
	}
	
	public function tentang(){
		$data['nav'] = 2;
		$data['viewpost'] = "main/tentang";
		$this->load->view('main/layout1', $data);
	}
	
	public function hubungi(){
		$data['nav'] = 3;
		$data['viewpost'] = "main/hubungi_kami";
		$this->load->view('main/layout1', $data);
	}

	public function muat_turun(){
		$this->load->helper('download');
		$data = file_get_contents("upload/manual_sistem_hotel_2025.pdf"); // Read the file's contents tambah baharu 06012025 manual hotel 2025
		//$data = file_get_contents("upload/manual_sistem_hotel1.pdf"); // Read the file's contents
		force_download('manual_sistem_hotel_2025.pdf', $data);    //tambah baharu 06012025 manual hotel 2025
		//force_download('manual_sistem_hotel1.pdf', $data);
	}

	public function muat_turun_ebayar(){
		$this->load->helper('download');
		$data = file_get_contents("upload/PANDUAN_PEMBAYARAN_CAJ_WARISAN.pdf"); // Read the file's contents
		force_download('PANDUAN_PEMBAYARAN_CAJ_WARISAN.pdf', $data);
	}


	public function muat_turun2(){
		$this->load->helper('download');
		$data = file_get_contents("upload/uuk_hotel.pdf"); // Read the file's contents
		force_download('uuk_hotel.pdf', $data);
	}
	public function muat_turun4(){
		$this->load->helper('download');
		$data = file_get_contents("upload/uuk_hotel_pindaan2012.pdf"); // Read the file's contents
		force_download('uuk_hotel.pdf', $data);
	}
	public function muat_turun5(){
		$this->load->helper('download');
		$data = file_get_contents("upload/uuk_hotel_pindaan2017.pdf"); // Read the file's contents
		force_download('uuk_hotel.pdf', $data);
	}
	public function muat_turun3(){
		$this->load->helper('download');
		$data = file_get_contents("upload/takwin1.pdf"); // Read the file's contents
		force_download('takwin1.pdf', $data);
	}

	public function callerapi() {
$curl = curl_init();

curl_setopt_array($curl, array(
    CURLOPT_URL => 'https://stg.windowmalaysia.my/warisan-public/api/warisan',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_ENCODING => '',
    CURLOPT_MAXREDIRS => 10,
    CURLOPT_TIMEOUT => 0,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
    CURLOPT_POST => TRUE,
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
        'Content-Type: application/json',
    ),
    CURLOPT_SSL_VERIFYHOST => 0,
    CURLOPT_SSL_VERIFYPEER => 0,
));

$response = curl_exec($curl);

curl_close($curl);
echo $response;
	}
}