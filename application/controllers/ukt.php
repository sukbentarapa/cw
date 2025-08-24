<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Ukt extends CI_Controller {
	
	function __construct(){
 		parent::__construct();
		$this->load->library('form_validation');
		$this->load->library('pagination');
		$this->load->model('Kat_jabatan_model');
		$this->load->model('Jabatan_model');
		$this->load->model('Kunci_kn_model');
		$this->load->model('User_model');
		$this->load->model('Jawatan_model');
		// $this->load->model('Bayaran_model');
		// $this->load->model('Bil_model');
		$this->load->model('Hotel_model');
		$this->load->model('Takwin_model');
		// Model baru
		$this->load->model('Bayaran_bulan_model');
		$this->load->model('Bayaran_resit_model');
		$this->load->model('Kn_bayaran_model');
		$this->check_session();
	}
	
	function check_session(){
		if(!$this->session->userdata('jenis')){
		   redirect('main');
		}else{
			if($this->session->userdata('jenis') != 'w4r1s4n'){
				redirect('main');
			}
			if(!$this->session->userdata('id_jabatan')){
				redirect('main');
			}
		}
	}
	
	public function index(){
		$data['nav'] = 1;
		$id_user = $this->session->userdata('iduser');
		$id_jabatan = $this->session->userdata('id_jabatan');
		$user = $this->Jabatan_model->senarai_admin($id_user,$id_jabatan);
		$count = $this->Bayaran_bulan_model->jum_kunci();
		
		$data['kunci'] = $this->Bayaran_bulan_model->senarai_kunci();
		
		$data['nama'] = $user->nama;
		$data['nama_jabatan'] = $user->nama_jabatan;
		$data['semak'] = $count->total1;
		$data['viewpost'] = "ukt/main_page";
		$this->load->view('ukt/layout', $data);	
}
	
	// Module Pengguna UKT
	public function daftar_pengguna_ukt(){
		$data['nav'] = 2;
		$data['message'] = '';
		$this->load->helper(array('form'));
		$this->form_validation->set_error_delimiters('<span class="alert alert-error">', '</span>');
		$this->form_validation->set_rules('noic','no ic', 'trim|required|is_unique[jabatan_users.noic]', 'xss_clean');
		$this->form_validation->set_rules('nama','nama pengguna', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('status','status', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('jabatan','jabatan', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('jawatan','jawatan', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('no_pejabat','no. telefon pejabat', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('no_bimbit','no. telefon bimbit', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('emel','email', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('psw','katalaluan', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('psw1','pengesahan katalaluan', 'trim|required', 'required|matches[psw]', 'xss_clean');
		$data['deparments'] = $this->Jabatan_model->show_jabatan_only();
		
		if ($this->form_validation->run() == FALSE ){
		}else{
			$password = $this->input->post('psw', TRUE);
			$password = sha1($password);
			$form_data = array(
				'noic'=>$this->input->post('noic', TRUE),
				'nama'=>$this->input->post('nama', TRUE),
				'status'=>$this->input->post('status', TRUE),
				'id_jabatan'=>$this->input->post('jabatan', TRUE),
				'id_jawatan'=>$this->input->post('jawatan', TRUE),
				'no_pejabat'=>$this->input->post('no_pejabat', TRUE),
				'no_bimbit'=>$this->input->post('no_bimbit', TRUE),
				'emel'=>$this->input->post('emel', TRUE),
				'katalaluan'=>($password),
				'jenis'=>('jabatan'),
				'aktif'=>('Ya')
			);
			if ($this->User_model->daftar_user($form_data) == TRUE){
				$data['message'] = '<div class="alert alert-success">Pengguna berjaya didaftar</div>';	
			}else{
				$data['message'] = '<div class="alert alert-error">Pengguna tidak berjaya didaftar</div>';
			}
		}
		
		$data['viewpost'] = "ukt/daftar_pengguna_ukt";
		$this->load->view('ukt/layout', $data);
	}
	// Module Pengguna PBT
	public function daftar_pengguna_pbt(){
		$data['nav'] = 2;
		$data['message'] = '';
		$this->load->helper(array('form'));
		$this->form_validation->set_error_delimiters('<span class="alert alert-error">', '</span>');
		$this->form_validation->set_rules('noic','no ic', 'trim|required|is_unique[jabatan_users.noic]', 'xss_clean');
		$this->form_validation->set_rules('status','status', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('nama','nama pengguna', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('jabatan','jabatan', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('jawatan','jawatan', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('no_pejabat','no. telefon pejabat', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('no_bimbit','no. telefon bimbit', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('emel','email', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('psw','katalaluan', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('psw1','pengesahan katalaluan', 'trim|required', 'required|matches[psw]', 'xss_clean');
	
		$data['deparments'] = $this->Jabatan_model->show_pbt_only();
		
		if ($this->form_validation->run() == FALSE ){
		}else{
			$password = $this->input->post('psw', TRUE);
			$password = sha1($password);
			$form_data = array(
				'noic'=>$this->input->post('noic', TRUE),
				'nama'=>$this->input->post('nama', TRUE),
				'status'=>$this->input->post('status', TRUE),
				'id_jabatan'=>$this->input->post('jabatan', TRUE),
				'id_jawatan'=>$this->input->post('jawatan', TRUE),
				'no_pejabat'=>$this->input->post('no_pejabat', TRUE),
				'no_bimbit'=>$this->input->post('no_bimbit', TRUE),
				'emel'=>$this->input->post('emel', TRUE),
				'katalaluan'=>($password),
				'jenis'=>'pbt',
				'aktif'=>'Ya'
			);
			if ($this->User_model->daftar_user($form_data) == TRUE){
				$data['message'] = '<div class="alert alert-success">Pengguna PBT berjaya didaftar</div>';	
			}else{
				$data['message'] = '<div class="alert alert-error">Pengguna PBT tidak berjaya didaftar</div>';
			}
		}
		$data['viewpost'] = "ukt/daftar_pengguna_pbt";
		$this->load->view('ukt/layout', $data);
	}
	public function senarai_pengguna($offset = 0){
		$data['nav'] = 2;
		$per_page = 10;
		$total = $this->User_model->count_users();
		$data['items'] = $this->User_model->paging_users($per_page, $this->uri->segment(3));
		$base_url = site_url('ukt/senarai_pengguna/');
		$config['base_url'] = $base_url;
		$config['total_rows'] = $total;
		$config['per_page'] = $per_page;
		$config['uri_segment'] = '3';
		$this->pagination->initialize($config);
		
		$data['viewpost'] = "ukt/senarai_pengguna";
		$this->load->view('ukt/layout', $data);
	}
	public function ubahsuai_pengguna($id_pengguna){
		$data['nav'] = 2;
		$data['message'] = '';
		$this->load->helper(array('form'));
		$this->form_validation->set_error_delimiters('<span class="alert alert-error">', '</span>');
		$this->form_validation->set_rules('noic','no ic', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('nama','nama pengguna', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('jabatan','jabatan', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('jawatan','jawatan', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('no_pejabat','no. telefon pejabat', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('no_bimbit','no. telefon bimbit', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('emel','email', 'trim|required', 'xss_clean');
		$data['jawatan'] = $this->Jawatan_model->senarai_jawatan();
		$data['deparments'] = $this->Jabatan_model->show_jabatan_only();
		$data['pbts'] = $this->Jabatan_model->show_pbt_only();
		if($this->input->post('mysubmit')){
			if ($this->form_validation->run() == FALSE ){
			}else{
				$form_data = array(
					'noic'=>$this->input->post('noic', TRUE),
					'nama'=>$this->input->post('nama', TRUE),
					'status'=>$this->input->post('status', TRUE),
					'id_jabatan'=>$this->input->post('jabatan', TRUE),
					'id_jawatan'=>$this->input->post('jawatan', TRUE),
					'no_pejabat'=>$this->input->post('no_pejabat', TRUE),
					'no_bimbit'=>$this->input->post('no_bimbit', TRUE),
					'emel'=>$this->input->post('emel', TRUE),
					'aktif'=>$this->input->post('aktif', TRUE)
				);
				if ($this->User_model->ubahsuai_user($form_data,$id_pengguna) == TRUE){
					$data['message'] = '<div class="alert alert-success">Pengguna berjaya diubahsuai</div>';	
				}else{
					$data['message'] = '<div class="alert alert-error">Pengguna tidak berjaya diubahsuai</div>';
				}
			}
		}
		$data['item'] = $this->User_model->detail_user($id_pengguna);
		$data['viewpost'] = "ukt/ubahsuai_pengguna";
		$this->load->view('ukt/layout', $data);
	}

	public function ubahsuai_pelarasan($id_pbt,$id_kunci_kn){
		$data['nav'] = 5;
		$data['message'] = '';
		$this->load->helper(array('form'));
		$this->form_validation->set_error_delimiters('<span class="alert alert-error">', '</span>');
		//$this->form_validation->set_rules('noic','no ic', 'trim|required', 'xss_clean');
		//$this->form_validation->set_rules('nama','nama pengguna', 'trim|required', 'xss_clean');
		//$this->form_validation->set_rules('jabatan','jabatan', 'trim|required', 'xss_clean');
		//$this->form_validation->set_rules('jawatan','jawatan', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('laras_tambah','Pelarasan Tambah');
		$this->form_validation->set_rules('laras_tolak','Pelarasan Tolak');
		$this->form_validation->set_rules('catatan_laras','Catatan');
			$pbt_user = $this->session->userdata('nama_user');
			$pbt_ic = $this->session->userdata('noic');
			$pbt_iduser = $this->session->userdata('iduser');

			$now = DATE("d-m-Y H:i:s",date_default_timezone_set("Asia/Kuala_Lumpur"));
			$now2 = date("Y-m-d");
			//$now3 = date("d-m-Y");
			
			$config['upload_path'] = './lampiran/';
			 $config['allowed_types'] = 'csv|CSV|xls|XLS|docx|doc|DOC|DOCX|gif|jpg|png';
			$config['max_size']	= '1000000';
			$config['overwrite'] = FALSE;

			$this->load->library('upload', $config);


		if($this->input->post('mysubmit')){
			if ($this->form_validation->run() == FALSE ){
			}else{
				//if ( ! $this->upload->do_upload()){
				// Error
				// $error = array('error' => $this->upload->display_errors());
				// $this->load->view('upload_form', $error);
				//$data['status'] =  '<div class="alert alert-error">'.$this->upload->display_errors().'</div>';
			//}else{
				// Berjaya
				$this->upload->do_upload();
				$upload_data = $this->upload->data();
				//$this->load->library('csvreader');
				//$file_nama = $upload_data['file_name'];
				//$results = $this->csvreader->parse_file('./lampiran/'.$file_nama);
				
				if (!$this->upload->do_upload()){
				$file_nama = $this->input->post('no_upload', TRUE);
				}else{
				$file_nama = $upload_data['file_name'];
				}

				$error = array(); 
				
				
				$form_data = array(
					'laras_tambah'=>$this->input->post('laras_tambah', TRUE),
						'laras_tolak'=>$this->input->post('laras_tolak', TRUE),
						'catatan_laras'=>$this->input->post('catatan_laras', TRUE),
						'total_laras'=>$this->input->post('total_laras', TRUE),
						'semak_ukt_nama'=>$pbt_user,
						'semak_ukt_ic'=>$pbt_ic,
						'semak_ukt_id'=>$pbt_iduser,
						'tarikh_ukt_kemaskini'=>$now2,
						'lampiran'=>$file_nama,
				);
				if ($this->Hotel_model->ubahsuai_kunci_kn($form_data,$id_kunci_kn) == TRUE){
					$data['message'] = '<div class="alert alert-success">Maklumat Berjaya Diubahsuai</div>';	
				}else{
					$data['message'] = '<div class="alert alert-error">Maklumat Tidak Berjaya Diubahsuai</div>';
				}
			//}
		}
		}
		$data['item'] = $this->Hotel_model->list_kunci_kn($id_pbt,$id_kunci_kn);
		$data['viewpost'] = "ukt/ubahsuai_pelarasan";
		$this->load->view('ukt/layout', $data);
	}





	
	public function upload_csv(){
		$data['nav'] = 3;
		if($this->input->post('btn_upload')){
			$this->load->library('upload');
			$files = $_FILES;
			$cpt = count($_FILES['userfile']['name']);
			for($i=0; $i<$cpt; $i++){
			// // 0 bersamaan dgn mbmb, 1 = mphtj, 2 = mpj, 3 = mpag. untuk rujukan
				if(!empty($files['userfile']['name'][$i])){
					$_FILES['userfile']['name']= $files['userfile']['name'][$i];
					$_FILES['userfile']['type']= $files['userfile']['type'][$i];
					$_FILES['userfile']['tmp_name']= $files['userfile']['tmp_name'][$i];
					$_FILES['userfile']['error']= $files['userfile']['error'][$i];
					$_FILES['userfile']['size']= $files['userfile']['size'][$i];    
					
					$this->upload->initialize($this->set_upload_options());

					if ($this->upload->do_upload()){
						$upload_data = $this->upload->data();
						$this->load->library('csvreader');
						$file_nama = $upload_data['file_name'];
						$results = $this->csvreader->parse_file('./upload/'.$file_nama);
						foreach($results as $result){
							// $now = date("y-m-d");
							// $form_data = array(
								// 'tarikh_bayaran'=>($result['tarikh']),
								// 'bayaran'=>($result['jumlah']),
								// 'status'=>('ok')
							// );
							// $this->Bayaran_model->update_bayaran1_resit($form_data,$result['resit']);
							
							$bayaran1 = $this->Bayaran_resit_model->search_bayaran_resit($result['resit']);
							if($bayaran1->id != ''){
								$bil = $this->Bayaran_bulan_model->detail_bayaran_bulan($bayaran1->id);
								$takwin = $this->Takwin_model->check_bayaran($bil->bulan,$bil->tahun);
								if($takwin->tarikh_hotel <= $result['tarikh']){
									$form_data = array(
										'tarikh_bayaran'=>($result['tarikh']),
										'bayaran'=>($result['jumlah']),
										'status_bayaran'=>('tunggak'),
										'resit_pbt'=>($result['resit_pbt']),
										'status'=>('ok')
									);
									$this->Bayaran_resit_model->update_bayaran_resit($form_data,$result['resit']);
								}else{
									
									$form_data = array(
										'tarikh_bayaran'=>($result['tarikh']),
										'bayaran'=>($result['jumlah']),
										'status_bayaran'=>('semasa'),
										'resit_pbt'=>($result['resit_pbt']),
										'status'=>('ok')
									);
									$this->Bayaran_resit_model->update_bayaran_resit($form_data,$result['resit']);
								}
							}
							
						}
				
						$data['csvData'] =  $results;
						$data['status'] = '<div class="alert alert-success">Muat naik berjaya</div>';	
					}else{
						$data['status'] =  '<div class="alert alert-error">'.$this->upload->display_errors().'</div>';
					}
				}
			}
		}
		$data['viewpost'] = "ukt/upload_file";
		$this->load->view('ukt/layout', $data);
	}
	
	private function set_upload_options(){   
		$config = array();
		$config['upload_path'] = './upload/';
		$config['allowed_types'] = 'csv';
		$config['max_size']      = '0';
		$config['overwrite']     = FALSE;
		return $config;
	}
	
	// Senarai resit pbt kepada ukt
		public function senarai_resit($offset = 0){
		if($offset == 0){
		    $this->Kunci_kn_model->check_search();
		   // $_SESSION['total'] = $this->Hotel_model->count_posts();
		}
		$data['nav'] = 4;
		$per_page = 20;
		$total = $this->Kunci_kn_model->count_pembayaran_kn();
		
		$data['items'] = $this->Kunci_kn_model->paging_kunci_kn($per_page, $this->uri->segment(3));
		$base_url = site_url('ukt/senarai_resit/');
		$config['base_url'] = $base_url;
		$config['total_rows'] = $total;
		$config['per_page'] = $per_page;
		$config['uri_segment'] = '3';
		$this->pagination->initialize($config);
		
		$data['pbts'] = $this->Jabatan_model->show_pbt_only();
		$data['tahun'] = $this->Jabatan_model->tahun();
		
		$data['viewpost'] = "ukt/senarai_resit";
		$this->load->view('ukt/layout', $data);
	}


		public function senarai_hotel_ukt($offset = 0){
		if($offset == 0){
		   $this->Kunci_kn_model->check_search_hotel();
		   // $_SESSION['total'] = $this->Hotel_model->count_posts();
		}
		$data['nav'] = 9;
		$per_page = 10;
		$pbt = $this->input->post('pbt', TRUE);
		$status_hotel = $this->input->post('status_hotel', TRUE);
		
		$data['date'] = date("d-m-Y");
		$data['id_pbt'] = $pbt;
		$data['status_hotel'] = $status_hotel;
		$data['id_pbt1'] = $this->Bayaran_bulan_model->list_pbt();
		$total = $this->Kunci_kn_model->count_list_hotel();
		$data['list_all'] = $this->Kunci_kn_model->list_all_hotel();
		
		$data['items'] = $this->Kunci_kn_model->list_hotel($per_page, $this->uri->segment(3));
		$base_url = site_url('ukt/senarai_hotel_ukt/');
		$config['base_url'] = $base_url;
		$config['total_rows'] = $total;
		$config['per_page'] = $per_page;
		$config['uri_segment'] = '3';
		$this->pagination->initialize($config);
		$data['pbts'] = $this->Jabatan_model->show_pbt_only();
		$data['status'] = $this->Hotel_model->status_hotel();
	
		
		
		$data['viewpost'] = "ukt/senarai_hotel_ukt";
		$this->load->view('ukt/layout', $data);
	}





	
	// Laporan 
	public function laporan_hotel(){
		$data['nav'] = 5;
		$data['pbts'] = $this->Jabatan_model->show_pbt_only();
		$current_year = date("Y");
		if($this->input->post('btn_carian')){
			$this->load->helper(array('form'));
			$this->form_validation->set_error_delimiters('<span class="alert alert-error">', '</span>');
			$this->form_validation->set_rules('jabatan','jabatan', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('hotel','hotel', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('tahun','tahun', 'trim|required', 'xss_clean');
			if ($this->form_validation->run()){
				$current_year = $this->input->post('tahun', TRUE);
				$id_hotel = $this->input->post('hotel', TRUE);
				$data['id_pbt'] = $this->input->post('jabatan', TRUE);
				$data['id_hotel'] = $id_hotel;
				
				$data['detail_hotel'] = $this->Hotel_model->search_hotel_pbt();
				// $data['bils'] = $this->Bayaran_bulan_model->list_bayaran_pbt($current_year,$id_hotel);
				// $data['items'] = $this->Bayaran_bulan_model->list_bayaran_user($current_year, $id_hotel);
				
				$data['items'] = $this->Bayaran_bulan_model->laporan_individu_hotel1($id_hotel, $current_year);
			}else{
				$data['form1_errors'] = validation_errors();
			}
		}
		$data['tahun'] = $current_year;
		$data['viewpost'] = "ukt/laporan_hotel";
		$this->load->view('ukt/layout', $data);
	}


	public function laporan_hotel_ukt(){
		$data['nav'] = 5;
		$id_pbt = $this->input->post('jabatan', TRUE);
		//$id_pbt = $_SESSION['id_pbt'];
		$current_year = date("Y");
		$data['id_pbt'] = $this->input->post('jabatan', TRUE);
		$data['hotels'] = $this->Hotel_model->cbx_pengusaha_ukt($id_pbt);
		$data['pbts'] = $this->Jabatan_model->show_pbt_only();
		if($this->input->post('btn_carian')){
			$this->load->helper(array('form'));
			$this->form_validation->set_error_delimiters('<span class="alert alert-error">', '</span>');
			$this->form_validation->set_rules('hotel','hotel', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('tahun','tahun', 'trim|required', 'xss_clean');
			if ($this->form_validation->run()){
				$current_year = $this->input->post('tahun', TRUE);
				$id_hotel = $this->input->post('hotel', TRUE);
				$id_pbt = $this->input->post('jabatan', TRUE);
				$data['id_hotel'] = $id_hotel;
				$data['detail_hotel'] = $this->Hotel_model->search_hotel_pbt();
				// $data['bils'] = $this->Bayaran_bulan_model->list_bayaran_pbt($current_year,$id_hotel);
				// $data['items'] = $this->Bayaran_bulan_model->list_bayaran_user($current_year, $id_hotel);
				$data['items'] = $this->Bayaran_bulan_model->laporan_individu_hotel_ukt($id_pbt,$id_hotel, $current_year);
				$data['status'] = $this->Bayaran_bulan_model->status_resit();
				$data['kemaskini'] = $this->Bayaran_bulan_model->kemaskini_resit();
			}else{
				$data['form1_errors'] = validation_errors();
			}
		}
		// $data['takwins'] = $this->Takwin_model->query_takwin_tahun($current_year);
		$data['tahun'] = $current_year;
		$data['tahuns'] = $this->Hotel_model->cbx_tahuns();
		$data['viewpost'] = "ukt/laporan_hotel_ukt";
		$this->load->view('ukt/layout', $data);
	}

public function laporan_jumlah_kunjungan(){
		$data['nav'] = 5;
		$data['pbts'] = $this->Jabatan_model->show_pbt_only();
		$tarikh_hingga = $this->input->post('tarikh_hingga');
		$tarikh_dari = $this->input->post('tarikh_dari');
		$id_pbt = $this->input->post('pbt');		
			
		$data['items'] = $this->Bayaran_bulan_model->laporan_jumlah_kunjungan($id_pbt,$tarikh_dari,$tarikh_hingga);
				///$data['kns'] = $this->Kunci_kn_model->laporan_ringkas_kn_edit_ukt($month1,$month2,$current_year);
		$data['viewpost'] = "ukt/laporan_jumlah_kunjungan";
		$this->load->view('ukt/layout', $data);
	}



public function laporan_ringkasan_ukt2(){
		$data['nav'] = 5;
		$current_year = date("Y");
		$month2 = date("m");
		$month1 = 1;
		$data['bulan2'] = $month2;
		$data['bulan1'] = $month1;
		$data['tahun'] = $current_year;
		if($this->input->post('btn_carian')){
			$tahun = $this->input->post('tahun', TRUE);
			
			$month1 = $this->input->post('bulan1', TRUE);
			$month2 = $this->input->post('bulan2', TRUE);
			$data['bulan2'] = $month2;
			$data['bulan1'] = $month1;
			
			$current_year = $tahun;
			$data['tahun'] = $tahun;
		}	
		$data['bils'] = $this->Bayaran_bulan_model->laporan_ringkas_ukt($month1,$month2,$current_year);
		$data['pbts'] = $this->Bayaran_bulan_model->laporan_ringkas_ukt1($month1,$month2,$current_year);
		$data['kns'] = $this->Kunci_kn_model->laporan_ringkas_kn_edit_ukt($current_year);
		///$data['kns'] = $this->Kunci_kn_model->laporan_ringkas_kn_edit_ukt($month1,$month2,$current_year);
		$data['viewpost'] = "ukt/laporan_ringkasan_ukt2";
		$this->load->view('ukt/layout', $data);
	}

public function senarai_cetak_penyata_ukt(){
		//if($offset == 0){
		  $this->Hotel_model->check_search();
		  $_SESSION['total'] = $this->Hotel_model->count_penyata_ukt();
		//}
		$data['nav'] = 5;
		$per_page = 15;
		$total = $this->Hotel_model->count_penyata_ukt($per_page, $this->uri->segment(3));
		$data['items'] = $this->Hotel_model->paging_cetak_penyata_ukt($per_page, $this->uri->segment(3));
		$data['pbt'] = $this->Jabatan_model->senarai_jabatan_drop();
		$base_url = site_url('ukt/senarai_cetak_penyata_ukt/');
		$config['base_url'] = $base_url;
		$config['total_rows'] = $total;
		$config['per_page'] = $per_page;
		$config['uri_segment'] = '3';
		$this->pagination->initialize($config);
		
		$data['viewpost'] = "ukt/senarai_cetak_penyata_ukt";
		$this->load->view('ukt/layout', $data);
	}
public function cetak_kn_ukt_pdf($id_pbt,$id_kunci_kn){		
		$this->load->library('pdf');
		$this->pdf->AddPage('P', 'A4');
		$this->pdf->SetMargins(10, 10, 10);
		$this->pdf->SetHeaderMargin(10);
		$this->pdf->SetFooterMargin(7);
		$this->pdf->SetTitle('KUNCI BIL');
	
		$num = 1;
		
			//$id_pbt = $_SESSION['id_pbt'];

			//////untuk create no bil bila pbt kunci ke kerajaan negeri///////////////////////////
			$senarai_pbt = $this->Kunci_kn_model->list_pbt($id_pbt);
			$nama_pbt = $senarai_pbt->nama_jabatan;
			$nama_singkat = $senarai_pbt->nama_singkat;
			$year = date("Y");
			$month = date("m");
			$count_resit = $this->Bayaran_resit_model->cari_bil_kn_bayaran_pbt($id_pbt,$id_kunci_kn);
			$no_resit = $count_resit->no_bil_kn;

			////////////////////////////////////////////////////////////////////////////////////
			$query['bil'] = $no_resit;
			
			$query['pbt'] = $this->Jabatan_model->detail_jabatan($id_pbt);
			$query['kunci'] = $this->Kunci_kn_model->detail_kunci_pbt($id_pbt,$id_kunci_kn);
			$html = $this->load->view("ukt/cetak_kn_ukt_pdf",$query,TRUE);
			//$html = "";
			//$pbt = $this->Jabatan_model->detail_jabatan($id_pbt);
			//$kunci = $this->Kunci_kn_model->detail_kunci_pbt($id_pbt,$id_kunci_kn);

			////////////////////////guna code ni jika nak papar result dari controller/////////////////////

		//pada table guna <tr nobr="true"> untuk break page dari 1 ke page 2 dan table dia cantik tidak terputus//
				$this->pdf->SetFont('times', '', 11);
		//$this->pdf->Cell(-3,-3,"Laporan Individu Hotel Tahun $tahun",'R',1,'C');
		//$this->pdf->writeHTML('<div id="mydiv"><p>
					//			<table style="width:100%;margin-top:1000px;">
						//		<tr>
							//	<td style="width: 14%;"><img src="./assets/img/'.$pbt->gambar_jabatan.'" height="60" width="60"></td> 
							//	<td style="width: 50%"><br><br><font size="10">'.$pbt->nama_jabatan.'<br>'.$pbt->alamat.'</font></td>
							//	</tr>
							//	</table> 
							//	</p>
								//</div>		
								//', 2);		
		
		$this->pdf->writeHTML($html , true, false, false, false, '');
		//$this->pdf->writeHTML($tbl , true, false, false, false, '');

		$this->pdf->Output('cetak_kn_ukt_pdf.pdf', 'I');
	}

public function view_ukt_senarai_hotel($id_pbt,$id_kunci_kn){		
		$this->load->library('pdf');
		$this->pdf->AddPage('P', 'A4');
		$this->pdf->SetMargins(10, 10, 10);
		$this->pdf->SetHeaderMargin(10);
		$this->pdf->SetFooterMargin(7);
		$this->pdf->SetTitle('KUNCI BIL');
	
		$num = 1;
		
			//$id_pbt = $_SESSION['id_pbt'];
			$query['pbt'] = $this->Jabatan_model->detail_jabatan($id_pbt);
			$query['kunci'] = $this->Kunci_kn_model->detail_senarai_kunci_ukt($id_pbt,$id_kunci_kn);
			$html = $this->load->view("ukt/view_ukt_senarai_hotel",$query,TRUE);
			//$html = "";
			//$pbt = $this->Jabatan_model->detail_jabatan($id_pbt);
			//$kunci = $this->Kunci_kn_model->detail_kunci_pbt($id_pbt,$id_kunci_kn);

			////////////////////////guna code ni jika nak papar result dari controller/////////////////////

		//pada table guna <tr nobr="true"> untuk break page dari 1 ke page 2 dan table dia cantik tidak terputus//
				$this->pdf->SetFont('times', '', 11);
		//$this->pdf->Cell(-3,-3,"Laporan Individu Hotel Tahun $tahun",'R',1,'C');
		//$this->pdf->writeHTML('<div id="mydiv"><p>
					//			<table style="width:100%;margin-top:1000px;">
						//		<tr>
							//	<td style="width: 14%;"><img src="./assets/img/'.$pbt->gambar_jabatan.'" height="60" width="60"></td> 
							//	<td style="width: 50%"><br><br><font size="10">'.$pbt->nama_jabatan.'<br>'.$pbt->alamat.'</font></td>
							//	</tr>
							//	</table> 
							//	</p>
								//</div>		
								//', 2);		
		
		$this->pdf->writeHTML($html , true, false, false, false, '');
		//$this->pdf->writeHTML($tbl , true, false, false, false, '');

		$this->pdf->Output('view_ukt_senarai_hotel.pdf', 'I');
	}



public function export_pdf_laporan_hotel_2($id_pbt,$id_hotel,$tahun){		
		$this->load->library('pdf');
		
		$this->pdf->AddPage('L', 'A4');
		$this->pdf->SetMargins(10, 10, 10);
		$this->pdf->SetHeaderMargin(10);
		$this->pdf->SetFooterMargin(7);
		
		$num = 1;
		$id_pbt1 = $id_pbt;
		$current_year = date("Y");
		$query['hotels'] = $this->Hotel_model->cbx_pengusaha_pbt($id_pbt);

		$items = $this->Bayaran_bulan_model->laporan_individu_hotel_ukt($id_pbt1,$id_hotel, $tahun);

		//$hotel_details = $this->Bayaran_bulan_model->hotel_details($id_hotel);
			$query['data1'] = $this->Bayaran_bulan_model->hotel_details($id_hotel);
			$query['detail_tahun'] = $tahun;
			$query['hotel'] = $id_hotel;
			$query['items'] = $this->Bayaran_bulan_model->laporan_individu_hotel_ukt($id_pbt1,$id_hotel, $tahun);
			$query['status'] = $this->Bayaran_bulan_model->status_resit();
			$query['kemaskini'] = $this->Bayaran_bulan_model->kemaskini_resit();

			$html = $this->load->view("pbt/export_pdf_view",$query,TRUE);
			

			////////////////////////guna code ni jika nak papar result dari controller/////////////////////

		//pada table guna <tr nobr="true"> untuk break page dari 1 ke page 2 dan table dia cantik tidak terputus//
				$this->pdf->SetFont('times', '', 12);
		//$this->pdf->Cell(-3,-3,"Laporan Individu Hotel Tahun $tahun",'R',1,'C');
		//$this->pdf->writeHTML('<div id="mydiv"><p>
								//<table style="width:100%">
								//<tr>
								//<td style="width: 12%"><img src="./assets/img/melaka_logo.jpg" alt="some_text" height="50" width="60"></td> 
								//<td style="width: 88%"><br><br><font size="15">Laporan Individu Hotel Tahun '.$tahun.'</font></td>
								//</tr>
								//</table> 
								//</p></div>', 2);		
		
		$this->pdf->writeHTML($html , true, false, false, false, '');
		//$this->pdf->writeHTML($tbl , true, false, false, false, '');

		$this->pdf->Output('laporan_individu_hotel.pdf', 'I');
	}


public function export_excel_laporan_hotel_2($id_pbt,$id_hotel,$tahun){
			$id_pbt1 = $id_pbt;
			$query['data1'] = $this->Bayaran_bulan_model->hotel_details($id_hotel);
			$query['detail_tahun'] = $tahun;
			$query['hotel'] = $id_hotel;
			$query['items'] = $this->Bayaran_bulan_model->laporan_individu_hotel_ukt($id_pbt,$id_hotel, $tahun);
			$query['status'] = $this->Bayaran_bulan_model->status_resit();
			$query['kemaskini'] = $this->Bayaran_bulan_model->kemaskini_resit();

		$this->load->view('ukt/excel_laporan_hotel2', $query);
	}


public function export_excel_view_senarai_hotel($id_pbt,$id_kunci_kn){
			//$id_pbt = $_SESSION['id_pbt'];
			$query['pbt'] = $this->Jabatan_model->detail_jabatan($id_pbt);
			$query['kunci'] = $this->Kunci_kn_model->detail_senarai_kunci_pbt($id_pbt,$id_kunci_kn);
		$this->load->view('ukt/excel_ukt_view_senarai_hotel', $query);
	}




	public function export_pdf_laporan_hotel($id_hotel,$tahun){
		$this->load->library('pdf');
	
		$this->pdf->AddPage('L', 'A4');
		$num = 1;
		$items = $this->Bayaran_bulan_model->laporan_individu_hotel1($id_hotel, $tahun);
		$query['hotel'] = $id_hotel;
		$query['detail_tahun'] = $tahun;
		$query['data1'] = $this->Bayaran_bulan_model->hotel_details($id_hotel);
		$html = $this->load->view("ukt/export_pdf_laporan_hotel",$query,TRUE);
		$tbl = '';
		$tbl .= '<table style="width: 980px;" cellspacing="0">
				<thead>
				<tr>
					<th style="border: 1px solid #000000; width: 40px;">Bulan</th>
					<th style="border: 1px solid #000000; width: 40px;">Tahun</th>
					<th style="border: 1px solid #000000; width: 70px;">Tarikh Akhir Bayaran</th>
					<th style="border: 1px solid #000000; width: 130px;">No. Bil</th>
					<th style="border: 1px solid #000000; width: 110px;">Jumlah Perlu Bayaran</th>
					<th style="border: 1px solid #000000; width: 110px;">Jumlah Bayaran Dibuat</th>
					<th style="border: 1px solid #000000; width: 90px;">Tarikh Bayaran</th>
					<th style="border: 1px solid #000000; width: 70px;">No. Resit PBT</th>
					<th style="border: 1px solid #000000; width: 120px;">Baki Perlu Dibayar</th>
				</tr>
				</thead><tbody>';
				
		for($i = 1; $i <= 12; $i++){
			$bulan = '';
			switch ($i) {
				case 1:
					$bulan = "Jan";
					break;
				case 2:
					$bulan = "Feb";
					break;
				case 3:
					$bulan = "Mac";
					break;
				case 4:
					$bulan = "Apr";
					break;
				case 5:
					$bulan = "Mei";
					break;
				case 6:
					$bulan = "Jun";
					break;
				case 7:
					$bulan = "Julai";
					break;
				case 8:
					$bulan = "Ogos";
					break;
				case 9:
					$bulan = "Sept";
					break;
				case 10:
					$bulan = "Okt";
					break;
				case 11:
					$bulan = "Nov";
					break;
				case 12:
					$bulan = "Dis";
					break;
			}
		
			$takwin_tarikh = '';
			$jumlah_terimaan = 0;
			$jumlah_bayaran = 0;
			$bayaran = '';
			$resit = '';
			$tarikh = '';
			$resit_pbt = '';

			foreach($items as $item):
				if(($item->bulan == $i)&&($item->tarikh_bayaran == null)){
							///////ech date pada format ddmmyyyy/////
							//echo date('d-m-Y',strtotime($item->takwin_hotel));
							$msg = "Tiada";
							//echo $msg.'<br>';
							///////////////////////////////////////
							$takwin_tarikh = $msg.'<br>';
						}
				if(($item->bulan == $i)&&($item->tarikh_bayaran <> null)){
							///////ech date pada format ddmmyyyy/////
							//echo date('d-m-Y',strtotime($item->takwin_hotel));
							//$msg = "Tiada";
							//echo $msg.'<br>';
							///////////////////////////////////////
							$tarikh = $tarikh.$item->tarikh_bayaran.'<br>';

						}

			endforeach;









			foreach($items as $item):
				if(($item->bulan == $i)&&($item->takwin_hotel == null)){
							///////ech date pada format ddmmyyyy/////
							//echo date('d-m-Y',strtotime($item->takwin_hotel));
							$msg = "Tiada";
							//echo $msg.'<br>';
							///////////////////////////////////////
							$takwin_tarikh = $msg.'<br>';
						}
				if(($item->bulan == $i)&&($item->takwin_hotel <> null)){
							///////ech date pada format ddmmyyyy/////
							//echo date('d-m-Y',strtotime($item->takwin_hotel));
							//$msg = "Tiada";
							//echo $msg.'<br>';
							///////////////////////////////////////
							$takwin_tarikh = $item->takwin_hotel.'<br>';
						}

			endforeach;

			foreach($items as $item):
				if($item->bulan == $i){
					//$takwin_tarikh = $item->takwin_hotel;
					$jumlah_terimaan = $item->jumlah;
				}
			endforeach;
			
			foreach($items as $item):
				if($item->bulan == $i){
					$jumlah_bayaran = $jumlah_bayaran + $item->bayaran;
					$resit = $resit.$item->resit.'<br>';
					$bayaran = $bayaran.$item->bayaran.'<br>';
					//$tarikh = $tarikh.$item->tarikh_bayaran.'<br>';
					$resit_pbt = $resit_pbt.$item->resit_pbt.'<br>';
				}
			endforeach;
			$dt_now = date("Y-m-d");
			$semasa = 0;
			//if(($jumlah_terimaan - $jumlah_bayaran) > 0){
				//if($dt_now <= $takwin_tarikh){
					$semasa = $jumlah_terimaan - $jumlah_bayaran;
				//}
			//}
			
			//$tunggakan = 0;
			//if(($jumlah_terimaan - $jumlah_bayaran) > 0){
				//if($dt_now > $takwin_tarikh){
				//	$tunggakan = $jumlah_terimaan - $jumlah_bayaran;
				//}
			//}
			
			$tbl .= '<tr nobr="true">
				<td style="border: 1px solid #000000; width: 40px;">'.$bulan.'</td>
				<td style="border: 1px solid #000000; width: 40px;">'.$tahun.'</td>
				<td style="border: 1px solid #000000; width: 70px;">'.$takwin_tarikh.'</td>
				<td style="border: 1px solid #000000; width: 130px;">'.$resit.'</td>
				<td style="border: 1px solid #000000; width: 110px;">'.$jumlah_terimaan.'</td>
				<td style="border: 1px solid #000000; width: 110px;">'.$bayaran.'</td>
				<td style="border: 1px solid #000000; width: 90px;">'.$tarikh.'</td>
				<td style="border: 1px solid #000000; width: 70px;">'.$resit_pbt.'</td>
				<td style="border: 1px solid #000000; width: 120px;">'.$semasa.'</td>
				</tr>';
			
		}
		
		$tbl .= '</tbody></table>';
		$this->pdf->SetFont('times', '', 12);
		//$this->pdf->Cell(0,0,"Laporan Individu Hotel",'R',1,'C');
		$this->pdf->writeHTML($html, true, false, false, false, '');
		$this->pdf->writeHTML($tbl, true, false, false, false, '');
		
		$this->pdf->Output('laporan_individu_hotel.pdf', 'I');
	}
	public function export_excel_laporan_hotel($id_hotel,$tahun){
		$data['tahun'] = $tahun;
		$data['items'] = $this->Bayaran_bulan_model->laporan_individu_hotel($id_hotel,$tahun);
		$this->load->view('ukt/excel_laporan_hotel', $data);
	}
	
	// Senarai bayaran hotel kepada pbt.. mengikut pbt
	public function laporan_bayaran_hotel(){
		$data['nav'] = 5;
		$data['pbts'] = $this->Jabatan_model->show_pbt_only();
		if($this->input->post('btn_carian')){
			$pbt = $this->input->post('pbt', TRUE);
			// $bulan = $this->input->post('bulan', TRUE);
			$tahun = $this->input->post('tahun', TRUE);
			$data['id_pbt'] = $this->input->post('pbt', TRUE);
			$data['tahun'] = $tahun;
			$data['items'] = $this->Bayaran_resit_model->laporan_bil_hotel_by_pbt($pbt,$tahun);
		}
		$data['tahuns'] = $this->Hotel_model->cbx_tahuns();
		$data['viewpost'] = "ukt/laporan_bayaran_hotel";
		$this->load->view('ukt/layout', $data);
	}

	public function laporan_isytihar_hotel(){
		$data['nav'] = 5;
		$data['pbts'] = $this->Jabatan_model->show_pbt_only();
		if($this->input->post('btn_carian')){
			$pbt = $this->input->post('pbt', TRUE);
			// $bulan = $this->input->post('bulan', TRUE);
			$tahun = $this->input->post('tahun', TRUE);
			$data['id_pbt'] = $this->input->post('pbt', TRUE);
			$data['tahun'] = $tahun;
			$data['items'] = $this->Bayaran_resit_model->laporan_isytihar_hotel_by_pbt($pbt,$tahun);
		}
		$tahun = $this->input->post('tahun', TRUE);

		$data['tahuns'] = $this->Hotel_model->cbx_tahuns();
		$data['viewpost'] = "ukt/laporan_isytihar_hotel";
		$this->load->view('ukt/layout', $data);
	}



	public function export_pdf_laporan_bayaran($tahun,$id_pbt){
		$items = $this->Bayaran_resit_model->laporan_bil_hotel_by_pbt($id_pbt,$tahun);
		$this->load->library('pdf');
		$this->pdf->AddPage('L', 'A4');
		$tbl = '';
		$tbl .= '<table style="width: 755px;" cellspacing="0">
				<thead>
				<tr>
					<th style="border: 1px solid #000000; width: 15px;">Bil</th>
					<th style="border: 1px solid #000000; width: 80px;">Hotel</th>
					<th style="border: 1px solid #000000; width: 60px;">No Lesen</th>
					<th style="border: 1px solid #000000; width: 50px;">Jan</th>
					<th style="border: 1px solid #000000; width: 50px;">Feb</th>
					<th style="border: 1px solid #000000; width: 50px;">Mac</th>
					<th style="border: 1px solid #000000; width: 50px;">April</th>
					<th style="border: 1px solid #000000; width: 50px;">Mei</th>
					<th style="border: 1px solid #000000; width: 50px;">Jun</th>
					<th style="border: 1px solid #000000; width: 50px;">Julai</th>
					<th style="border: 1px solid #000000; width: 50px;">Ogos</th>
					<th style="border: 1px solid #000000; width: 50px;">Sept</th>
					<th style="border: 1px solid #000000; width: 50px;">Okt</th>
					<th style="border: 1px solid #000000; width: 50px;">Nov</th>
					<th style="border: 1px solid #000000; width: 50px;">Dis</th>
					<th style="border: 1px solid #000000; width: 50px;">Jumlah</th>
				</tr></thead><tbody>';
		
		$bil = 1;
		$j1 = 0;
		$j2 = 0;
		$j3 = 0;
		$j4 = 0;
		$j5 = 0;
		$j6 = 0;
		$j7 = 0;
		$j8 = 0;
		$j9 = 0;
		$j10 = 0;
		$j11 = 0;
		$j12 = 0;
		
		foreach($items as $item):
			$j1 = $j1 + $item->jan;
			$j2 = $j2 + $item->feb;
			$j3 = $j3 + $item->mac;
			$j4 = $j4 + $item->apr;
			$j5 = $j5 + $item->mei;
			$j6 = $j6 + $item->jun;
			$j7 = $j7 + $item->jul;
			$j8 = $j8 + $item->ogo;
			$j9 = $j9 + $item->sep;
			$j10 = $j10 + $item->okt;
			$j11 = $j11 + $item->nov;
			$j12 = $j12 + $item->dis;
			$jum = $item->dis + $item->nov + $item->okt + $item->sep + $item->ogo + $item->jul + $item->jun + $item->mei + $item->apr + $item->mac + $item->feb + $item->jan;
			$tbl .= '<tr>
					<td style="border: 1px solid #000000; width: 15px;">'.$bil.'</td>
					<td style="border: 1px solid #000000; width: 80px;">'.$item->nama_hotel.'</td>
					<td style="border: 1px solid #000000; width: 60px;">'.$item->no_lesen.'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.$item->jan.'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.$item->feb.'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.$item->mac.'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.$item->apr.'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.$item->mei.'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.$item->jun.'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.$item->jul.'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.$item->ogo.'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.$item->sep.'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.$item->okt.'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.$item->nov.'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.$item->dis.'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($jum, 2).'</td>
				</tr>';
			$bil++;
		endforeach;
		
		$total = $j1 + $j2 + $j3 + $j4 + $j5 + $j6 + $j7 + $j8 + $j9 + $j10 + $j11 + $j12;
		$tbl .= '<tr>
					<td colspan="2" style="border: 1px solid #000000;">Jumlah</td>
					<td style="border: 1px solid #000000; width: 60px;"></td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($j1, 2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($j2, 2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($j3, 2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($j4, 2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($j5, 2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($j6, 2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($j7, 2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($j8, 2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($j9, 2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($j10, 2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($j11, 2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($j12, 2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($total, 2).'</td>
				</tr>';
		
		$tbl .= '</tbody></table>';
		$this->pdf->SetFont('times', '', 12);
		$this->pdf->Cell(0,0,"Laporan Bayaran Hotel",'R',1,'C');
		$this->pdf->writeHTML($tbl, true, false, false, false, '');
		$this->pdf->Output('laporan_bayaran_hotel.pdf', 'I');
	}
	public function export_excel_laporan_bayaran($tahun,$id_pbt){
		$data['tahun'] = $tahun;
		$data['items'] = $this->Bayaran_resit_model->laporan_bil_hotel_by_pbt($id_pbt,$tahun);
		$this->load->view('ukt/excel_laporan_bayaran_hotel', $data);
	}
	
	// Same dengan senarai resit.. Check balik same ad boleh x digabungkan dengan senarai resit...
	public function laporan_bayaran_pbt(){
		$data['nav'] = 5;
		$data['pbts'] = $this->Jabatan_model->show_pbt_only();
		$per_page = 10;
		$keys = 1;
		if($this->input->post('btn_carian')){
			$pbt = $this->input->post('pbt', TRUE);
			$current_year = $this->input->post('tahun', TRUE);
			
			$data['id_pbt'] = $this->input->post('pbt', TRUE);
			$data['tahun'] = $current_year;
			$data['takwins'] = $this->Takwin_model->query_takwin_tahun($current_year);
			$data['bayarans'] = $this->Bayaran_bulan_model->list_sum_cajwarisan_ukt($pbt,$current_year);
			$data['hasils'] = $this->Kunci_kn_model->list_resit_kn_ukt($pbt,$current_year);
		}
		
		
		$data['tahuns'] = $this->Hotel_model->cbx_tahuns();
		$data['viewpost'] = "ukt/laporan_bayaran_pbt";
		$this->load->view('ukt/layout', $data);
	}
	public function export_pdf_bayaran_pbt($id_pbt,$tahun){
		$this->load->library('pdf');
	
		$this->pdf->AddPage('L', 'A4');
		$num = 1;

		$query['pbt'] = $id_pbt;
		$query['data1'] = $this->Bayaran_bulan_model->list_pbt();
		$query['tahun'] = $tahun;
		$html = $this->load->view("ukt/export_pdf_bayaran_pbt",$query,TRUE);

		$takwins = $this->Takwin_model->query_takwin_tahun($tahun);
		$bayarans = $this->Bayaran_bulan_model->list_sum_cajwarisan_ukt($id_pbt,$tahun);
		$hasils = $this->Kunci_kn_model->list_resit_kn_ukt($id_pbt,$tahun);
		
		
		$tbl = '';
		$tbl .= '<table style="width: 890px;" cellspacing="0" >
				<thead>
				<tr>
					<th style="border: 1px solid #000000; width: 80px;">Bulan</th>
					<th style="border: 1px solid #000000; width: 50px;">Tahun</th>
					<th style="border: 1px solid #000000; width: 70px;">Tarikh Akhir Bayaran</th>
					<th style="border: 1px solid #000000; width: 90px;">Jumlah Terimaan</th>
					<th style="border: 1px solid #000000; width: 80px;">60% Akuan Amanah</th>
					<th style="border: 1px solid #000000; width: 80px;">40% Hasil PBT</th>
					<th style="border: 1px solid #000000; width: 90px;">Jumlah Telah Dibayar</th>
					<th style="border: 1px solid #000000; width: 90px;">Baki Perlu Dibayar</th>
					<th style="border: 1px solid #000000; width: 80px;">Tarikh Bayaran</th>
					<th style="border: 1px solid #000000; width: 80px;">No. Resit Rasmi</th>
				</tr></thead><tbody>';
		
		for($i = 1; $i <= 12; $i++){
			$bulan = '';
			switch ($i) {
				case 1:
					$bulan = "Januari";
					break;
				case 2:
					$bulan = "Febuari";
					break;
				case 3:
					$bulan = "Mac";
					break;
				case 4:
					$bulan = "April";
					break;
				case 5:
					$bulan = "Mei";
					break;
				case 6:
					$bulan = "Jun";
					break;
				case 7:
					$bulan = "Julai";
					break;
				case 8:
					$bulan = "Ogos";
					break;
				case 9:
					$bulan = "September";
					break;
				case 10:
					$bulan = "Oktober";
					break;
				case 11:
					$bulan = "November";
					break;
				case 12:
					$bulan = "Disember";
					break;
			}
			
			$pembayaran = 0;
			$resit = '';
			$hasil_60 = 0;
			$hasil_40 = 0;
			$jumlah = 0;
			$tarikh = '';
			$tarikh1 = '';
			foreach($bayarans as $bayaran):
				if($bayaran->bulan == $i){
					$jumlah = $bayaran->terimaan;
				}
			endforeach;
			
			foreach($hasils as $hasil):
				if($hasil->bulan == $i){
					$pembayaran = $hasil->bayaran;
					$tarikh = $hasil->tarikh_bayar;
					$resit = $hasil->no_resit_kn;
				}
			endforeach;
			
			foreach($takwins as $takwin):
				if($takwin->bulan == $i){
					$tarikh1 = $takwin->tarikh_hotel;
				}
			endforeach;
			
			$hasil_60 = $jumlah * 60/100;
			$hasil_40 = $jumlah * 40/100;
			$baki = $hasil_60 - $pembayaran;
			$tbl .= '<tr>
				<td style="border: 1px solid #000000; width: 80px;">'.$bulan.'</td>
				<td style="border: 1px solid #000000; width: 50px;">'.$tahun.'</td>
				<td style="border: 1px solid #000000; width: 70px;">'.$tarikh1.'</td>
				<td style="border: 1px solid #000000; width: 90px;">'.$jumlah.'</td>
				<td style="border: 1px solid #000000; width: 80px;">'.number_format($hasil_60, 2).'</td>
				<td style="border: 1px solid #000000; width: 80px;">'.number_format($hasil_40, 2).'</td>
				<td style="border: 1px solid #000000; width: 90px;">'.$pembayaran.'</td>
				<td style="border: 1px solid #000000; width: 90px;">'.number_format($baki, 2).'</td>
				<td style="border: 1px solid #000000; width: 80px;">'.$tarikh.'</td>
				<td style="border: 1px solid #000000; width: 80px;">'.$resit.'</td>
			</tr>';
		}
		
		$tbl .= '</tbody></table>';
		$this->pdf->SetFont('times', '', 12);
		//$this->pdf->Cell(0,0,"Laporan Bayaran PBT",'R',1,'C');
		$this->pdf->writeHTML($html, true, false, false, false, '');
		$this->pdf->writeHTML($tbl, true, false, false, false, '');
		$this->pdf->Output('laporan_bayaran_pbt.pdf', 'I');
	}
	public function export_excel_bayaran_pbt($id_pbt,$tahun){
		$data['pbt'] = $id_pbt;
		$data['id_pbt'] = $this->Bayaran_bulan_model->list_pbt();
		$data['tahun'] = $tahun;
		$data['takwins'] = $this->Takwin_model->query_takwin_tahun($tahun);
		$data['bayarans'] = $this->Bayaran_bulan_model->list_sum_cajwarisan_ukt($id_pbt,$tahun);
		$data['hasils'] = $this->Kunci_kn_model->list_resit_kn_ukt($id_pbt,$tahun);
		
		$this->load->view('ukt/excel_laporan_bayaran_pbt', $data);
	}

	public function export_excel_senarai_hotel($id_pbt,$status_hotel){
		$data['pbt'] = $id_pbt;
		$data['date'] = date("d-m-Y");
		$data['items'] = $this->Kunci_kn_model->senarai_hotel($id_pbt,$status_hotel);
		$data['id_pbt'] = $this->Bayaran_bulan_model->list_pbt();
		//$data['tahun'] = $tahun;
		//$data['takwins'] = $this->Takwin_model->query_takwin_tahun($tahun);
		///$data['bayarans'] = $this->Bayaran_bulan_model->list_sum_cajwarisan_ukt($id_pbt,$tahun);
		//$data['hasils'] = $this->Kunci_kn_model->list_resit_kn_ukt($id_pbt,$tahun);
		
		$this->load->view('ukt/excel_laporan_senarai_hotel', $data);
	}
	

	public function export_excel_senarai_hotel_all(){
		//$data['pbt'] = $id_pbt;
		$data['date'] = date("d-m-Y");
		$data['items'] = $this->Kunci_kn_model->senarai_hotel_all();
		$data['id_pbt'] = $this->Bayaran_bulan_model->list_pbt();
		//$data['tahun'] = $tahun;
		//$data['takwins'] = $this->Takwin_model->query_takwin_tahun($tahun);
		///$data['bayarans'] = $this->Bayaran_bulan_model->list_sum_cajwarisan_ukt($id_pbt,$tahun);
		//$data['hasils'] = $this->Kunci_kn_model->list_resit_kn_ukt($id_pbt,$tahun);
		
		$this->load->view('ukt/excel_laporan_senarai_hotel', $data);
	}












	public function laporan_ringkasan(){
		$data['nav'] = 5;
		$current_year = date("Y");
		$month2 = date("m");
		$month1 = 1;
		$data['bulan2'] = $month2;
		$data['bulan1'] = $month1;
		$data['tahun'] = $current_year;
		if($this->input->post('btn_carian')){
			$tahun = $this->input->post('tahun', TRUE);
			
			$month1 = $this->input->post('bulan1', TRUE);
			$month2 = $this->input->post('bulan2', TRUE);
			$data['bulan2'] = $month2;
			$data['bulan1'] = $month1;
			
			$current_year = $tahun;
			$data['tahun'] = $tahun;
		}	
		$data['bils'] = $this->Bayaran_bulan_model->laporan_ringkas_bil($month1,$month2,$current_year);
		$data['pbts'] = $this->Bayaran_bulan_model->laporan_ringkas_pbt($month1,$month2,$current_year);
		$data['kns'] = $this->Kunci_kn_model->laporan_ringkas_kn_edit($month1,$month2,$current_year);
		$data['viewpost'] = "ukt/laporan_ringkasan";
		$this->load->view('ukt/layout', $data);
	}
	public function laporan_ringkasan_ukt(){
		$data['nav'] = 5;
		$current_year = date("Y");
		$month2 = date("m");
		$month1 = 1;
		$data['bulan2'] = $month2;
		$data['bulan1'] = $month1;
		$data['tahun'] = $current_year;
		if($this->input->post('btn_carian')){
			$tahun = $this->input->post('tahun', TRUE);
			
			$month1 = $this->input->post('bulan1', TRUE);
			$month2 = $this->input->post('bulan2', TRUE);
			$data['bulan2'] = $month2;
			$data['bulan1'] = $month1;
			
			$current_year = $tahun;
			$data['tahun'] = $tahun;
		}	
		$data['bils'] = $this->Bayaran_bulan_model->laporan_ringkas_ukt($month1,$month2,$current_year);
		$data['pbts'] = $this->Bayaran_bulan_model->laporan_ringkas_ukt1($month1,$month2,$current_year);
		$data['kns'] = $this->Kunci_kn_model->laporan_ringkas_kn_edit_ukt($current_year);
		///$data['kns'] = $this->Kunci_kn_model->laporan_ringkas_kn_edit_ukt($month1,$month2,$current_year);
		$data['viewpost'] = "ukt/laporan_ringkasan_ukt";
		$this->load->view('ukt/layout', $data);
	}

	public function export_pdf_laporan_ringkasan($bulan1,$bulan2,$tahun){
		$bils = $this->Bayaran_bulan_model->laporan_ringkas_bil($bulan1,$bulan2,$tahun);
		$pbts = $this->Bayaran_bulan_model->laporan_ringkas_pbt($bulan1,$bulan2,$tahun);
		$kns = $this->Kunci_kn_model->laporan_ringkas_kn($tahun);
		$total_bil = 0;
		$mbmb_bil = 0;
		$mpag_bil = 0;
		$mpj_bil = 0;
		$mphtj_bil = 0;
		foreach($bils as $bil):
			$total_bil = $total_bil + $bil->jumlah;
			if($bil->id_pbt == 1){
				$mbmb_bil = $bil->jumlah;
			}else if($bil->id_pbt == 4){
				$mpj_bil = $bil->jumlah;
			}else if($bil->id_pbt == 5){
				$mpag_bil = $bil->jumlah;
			}else{
				$mphtj_bil = $bil->jumlah;
			}
		endforeach;
		
		$total_pbt = 0;
		$mbmb_pbt = 0;
		$mpag_pbt = 0;
		$mpj_pbt = 0;
		$mphtj_pbt = 0;
		
		$total60 = 0;
		$mbmb_hasil = 0;
		$mpag_hasil = 0;
		$mpj_hasil = 0;
		$mphtj_hasil = 0;
		
		$total40 = 0;
		$mbmb40 = 0;
		$mpag40 = 0;
		$mpj40 = 0;
		$mphtj40 = 0;
		foreach($pbts as $pbt):
			$total_pbt = $total_pbt + $pbt->jumlah;
			if($pbt->id_pbt == 1){
				$mbmb_pbt = $pbt->jumlah;
				$mbmb_hasil = $pbt->jumlah * 60/100;
				$mbmb40 = $pbt->jumlah * 40/100;
			}else if($pbt->id_pbt == 4){
				$mpj_pbt = $pbt->jumlah;
				$mpj_hasil = $pbt->jumlah * 60/100;
				$mpj40 = $pbt->jumlah * 40/100;
			}else if($pbt->id_pbt == 5){
				$mpag_pbt = $pbt->jumlah;
				$mpag_hasil = $pbt->jumlah * 60/100;
				$mpag40 = $pbt->jumlah * 40/100;
			}else{
				$mphtj_pbt = $pbt->jumlah;
				$mphtj_hasil = $pbt->jumlah * 60/100;
				$mphtj40 = $pbt->jumlah * 40/100;
			}
		endforeach;
		$total60 = $mbmb_hasil + $mpag_hasil + $mpj_hasil + $mphtj_hasil;
		$total40 = $mbmb40 + $mpag40 + $mpj40 + $mphtj40;
		
		$total_kn = 0;
		$mbmb_kn = 0;
		$mpag_kn = 0;
		$mpj_kn = 0;
		$mphtj_kn = 0;
		foreach($kns as $kn):
			if($kn->id_pbt == 1){
				$mbmb_kn = $kn->jumlah;
			}
			if($kn->id_pbt == 5){
				$mpag_kn = $kn->jumlah;
			}
			if($kn->id_pbt == 4){
				$mpj_kn = $kn->jumlah;
			}
			if($kn->id_pbt == 6){
				$mphtj_kn = $kn->jumlah;
			}
		endforeach;
		$total_kn = $mbmb_kn + $mpag_kn + $mpj_kn + $mphtj_kn;
		
		$this->load->library('pdf');
		$this->pdf->AddPage('L', 'A4');
		$tbl = '';
		$tbl .= '<table style="width: 500px;" cellspacing="0">
				<thead>
				<tr>
					<th style="border: 1px solid #000000; width: 150px;"></th>
					<th style="border: 1px solid #000000; width: 70px;">MBMB</th>
					<th style="border: 1px solid #000000; width: 70px;">MPAG</th>
					<th style="border: 1px solid #000000; width: 70px;">MPJ</th>
					<th style="border: 1px solid #000000; width: 70px;">MPHTJ</th>
					<th style="border: 1px solid #000000; width: 70px;">Jumlah</th>
				</tr></thead><tbody>';
		$tbl .= '<tr>
					<td style="border: 1px solid #000000; width: 150px;">Jumlah Perlu Dibayar Oleh Hotel</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mbmb_bil, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mpag_bil, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mpj_bil, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mphtj_bil, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($total_bil, 2).'</td>
				</tr>';
		$tbl .= '<tr>
					<td style="border: 1px solid #000000; width: 150px;">Jumlah Telah Diterima Oleh PBT</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mbmb_pbt, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mpag_pbt, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mpj_pbt, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mphtj_pbt, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($total_pbt, 2).'</td>
				</tr>';
		$baki_mbmb = 0;
		$baki_mpag = 0;
		$baki_mpj = 0;
		$baki_mphtj = 0;
		$baki1 = 0;
		
		$baki_mbmb = $mbmb_bil - $mbmb_pbt;
		$baki_mpag = $mpag_bil - $mpag_pbt;
		$baki_mpj = $mpj_bil - $mpj_pbt;
		$baki_mphtj = $mphtj_bil - $mphtj_pbt;
		$baki1 = $total_bil - $total_pbt;
		$tbl .= '<tr>
					<td style="border: 1px solid #000000; width: 150px;">Baki Belum Diterima Oleh PBT</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($baki_mbmb, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($baki_mpag, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($baki_mpj, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($baki_mphtj, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($baki1, 2).'</td>
				</tr>
				<tr>
					<td style="border: 1px solid #000000; width: 150px;"></td>
					<td style="border: 1px solid #000000; width: 70px;"></td>
					<td style="border: 1px solid #000000; width: 70px;"></td>
					<td style="border: 1px solid #000000; width: 70px;"></td>
					<td style="border: 1px solid #000000; width: 70px;"></td>
					<td style="border: 1px solid #000000; width: 70px;"></td>
				</tr>';
		$tbl .= '<tr>
					<td style="border: 1px solid #000000; width: 150px;">Jumlah Telah Diterima Oleh PBT</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mbmb_pbt, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mpag_pbt, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mpj_pbt, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mphtj_pbt, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($total_pbt, 2).'</td>
				</tr>';
		$tbl .= '<tr>
					<td style="border: 1px solid #000000; width: 150px;">60% Akuan Amanah</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mbmb_hasil, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mpag_hasil, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mpj_hasil, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mphtj_hasil, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($total60, 2).'</td>
				</tr>';
		$tbl .= '<tr>
					<td style="border: 1px solid #000000; width: 150px;">40% Hasil PBT</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mbmb40, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mpag40, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mpj40, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mphtj40, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($total40, 2).'</td>
				</tr>
				<tr>
					<td style="border: 1px solid #000000; width: 150px;"></td>
					<td style="border: 1px solid #000000; width: 70px;"></td>
					<td style="border: 1px solid #000000; width: 70px;"></td>
					<td style="border: 1px solid #000000; width: 70px;"></td>
					<td style="border: 1px solid #000000; width: 70px;"></td>
					<td style="border: 1px solid #000000; width: 70px;"></td>
				</tr>';
		$tbl .= '<tr>
					<td style="border: 1px solid #000000; width: 150px;">60% Akuan Amanah</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mbmb_hasil, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mpag_hasil, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mpj_hasil, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mphtj_hasil, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($total60, 2).'</td>
				</tr>';
		$tbl .= '<tr>
					<td style="border: 1px solid #000000; width: 150px;">Bayaran Yang Telah Dibuat Oleh PBT</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mbmb_kn, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mpag_kn, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mpj_kn, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($mphtj_kn, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($total_kn, 2).'</td>
				</tr>';
		$baki_mbmb = $mbmb_hasil - $mbmb_kn;
		$baki_mpag = $mpag_hasil - $mpag_kn;
		$baki_mpj = $mpj_hasil - $mpj_kn;
		$baki_mphtj = $mphtj_hasil - $mphtj_kn;
		$baki_total = $total60 - $total_kn;
		$tbl .= '<tr>
					<td style="border: 1px solid #000000; width: 150px;">Baki Belum Terima Oleh Kerajaan Negeri</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($baki_mbmb, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($baki_mpag, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($baki_mpj, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($baki_mphtj, 2).'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.number_format($baki_total, 2).'</td>
				</tr>';
				
		$tbl .= '</tbody></table>';
		$this->pdf->SetFont('times', '', 12);
		$this->pdf->Cell(0,0,"Laporan Ringkasan",'R',1,'C');
		$this->pdf->writeHTML($tbl, true, false, false, false, '');
		$this->pdf->Output('laporan_ringkasan.pdf', 'I');
	}
	
	// Modul Jabatan 
	public function daftar_jabatan(){
		$data['nav'] = 6;
		$data['message'] = '';
		$this->load->helper(array('form'));
		$this->form_validation->set_error_delimiters('<span class="alert alert-error">', '</span>');
		$this->form_validation->set_rules('kat_jabatan','kategori jabatan', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('nama_jabatan','nama jabatan', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('kod_jabatan1','kod jabatan hasil', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('kod_jabatan2','kod jabatan amanah', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('kod_hasil','kod hasil', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('kod_amanah','kod amanah', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('alamat','alamat', 'trim|required', 'xss_clean');
		
		$data['cats'] = $this->Kat_jabatan_model->senarai_kat_jabatan();
		
		if ($this->form_validation->run() == FALSE ){
		}else{
			$form_data = array(
				'kat_jabatan'=>$this->input->post('kat_jabatan', TRUE),
				'kod_hasil_jabatan'=>$this->input->post('kod_jabatan1', TRUE),
				'kod_amanah_jabatan'=>$this->input->post('kod_jabatan2', TRUE),
				'nama_jabatan'=>$this->input->post('nama_jabatan', TRUE),
				'kod_hasil'=>$this->input->post('kod_hasil', TRUE),
				'kod_amanah'=>$this->input->post('kod_amanah', TRUE),
				'alamat'=>$this->input->post('alamat', TRUE)
			);
			if ($this->Jabatan_model->daftar_jabatan($form_data) == TRUE){
				$data['message'] = '<div class="alert alert-success">Jabatan berjaya didaftar</div>';	
			}else{
				$data['message'] = '<div class="alert alert-error">Jabatan tidak berjaya didaftar</div>';
			}
		}
		$data['viewpost'] = "ukt/daftar_jabatan";
		$this->load->view('ukt/layout',$data);
	}
	public function senarai_jabatan(){
		$data['nav'] = 6;
		$data['items'] = $this->Jabatan_model->senarai_jabatan();
		$data['viewpost'] = "ukt/senarai_jabatan";
		$this->load->view('ukt/layout', $data);
	}
	public function ubahsuai_jabatan($id = null){
		$data['nav'] = 6;
		if($id == null){
			echo 'Tiada nilai';
		}else{
			$data['message'] = '';
			$jabatan = $this->Jabatan_model->detail_jabatan($id);
			
			$this->load->helper(array('form'));
			if($jabatan->kat_jabatan == 1){
				$this->form_validation->set_error_delimiters('<span class="alert alert-error">', '</span>');
				$this->form_validation->set_rules('kat_jabatan','kategori jabatan', 'trim|required', 'xss_clean');
				$this->form_validation->set_rules('nama_jabatan','nama jabatan', 'trim|required', 'xss_clean');
				$this->form_validation->set_rules('kod_jabatan1','kod jabatan hasil', 'trim|required', 'xss_clean');
				$this->form_validation->set_rules('kod_jabatan2','kod jabatan amanah', 'trim|required', 'xss_clean');
				$this->form_validation->set_rules('kod_hasil','kod hasil', 'trim|required', 'xss_clean');
				$this->form_validation->set_rules('kod_amanah','kod amanah', 'trim|required', 'xss_clean');
				$this->form_validation->set_rules('alamat','alamat', 'trim|required', 'xss_clean');
			}else{
				$this->form_validation->set_error_delimiters('<span class="alert alert-error">', '</span>');
				$this->form_validation->set_rules('kat_jabatan','kategori jabatan', 'trim|required', 'xss_clean');
				$this->form_validation->set_rules('nama_jabatan','nama jabatan', 'trim|required', 'xss_clean');
				// $this->form_validation->set_rules('kod_jabatan1','kod jabatan hasil', 'trim|required', 'xss_clean');
				// $this->form_validation->set_rules('kod_jabatan2','kod jabatan amanah', 'trim|required', 'xss_clean');
				// $this->form_validation->set_rules('kod_hasil','kod hasil', 'trim|required', 'xss_clean');
				// $this->form_validation->set_rules('kod_amanah','kod amanah', 'trim|required', 'xss_clean');
				$this->form_validation->set_rules('alamat','alamat', 'trim|required', 'xss_clean');
			}
			
			
			
			$data['cats'] = $this->Kat_jabatan_model->senarai_kat_jabatan();
			
			if ($this->form_validation->run() == FALSE ){
			}else{
				if($jabatan->kat_jabatan == 1){
					$form_data = array(
						'kat_jabatan'=>$this->input->post('kat_jabatan', TRUE),
						'nama_jabatan'=>$this->input->post('nama_jabatan', TRUE),
						'kod_hasil_jabatan'=>$this->input->post('kod_jabatan1', TRUE),
						'kod_amanah_jabatan'=>$this->input->post('kod_jabatan2', TRUE),
						'kod_hasil'=>$this->input->post('kod_hasil', TRUE),
						'kod_amanah'=>$this->input->post('kod_amanah', TRUE),
						'alamat'=>$this->input->post('alamat', TRUE)
					);
				}else{
					$form_data = array(
						'kat_jabatan'=>$this->input->post('kat_jabatan', TRUE),
						'nama_jabatan'=>$this->input->post('nama_jabatan', TRUE),
						'alamat'=>$this->input->post('alamat', TRUE)
					);
				}
				
				if ($this->Jabatan_model->ubahsuai_jabatan($form_data,$id) == TRUE){
					$data['message'] = '<div class="alert alert-success">Ubahsuai jabatan berjaya</div>';	
				}else{
					$data['message'] = '<div class="alert alert-error">Ubahsuai jabatan tidak berjaya</div>';
				}
			}
			$data['item'] = $this->Jabatan_model->detail_jabatan($id);
			$data['viewpost'] = "ukt/ubahsuai_jabatan";
			$this->load->view('ukt/layout',$data);
		}
	}
	function buang_jabatan($id){
		if($this->input->is_ajax_request()){
			// echo json_encode($this->Jabatan_model->buang_jabatan($id) == TRUE);
			if($this->Jabatan_model->buang_jabatan($id) == TRUE){
				echo json_encode('Jabatan berjaya dibuang');
			}else{
				echo json_encode('Jabatan tidak berjaya dibuang');
			}
		}else{
			echo json_encode('Jabatan tidak berjaya dibuang');
		}
	}
	
	// Modul Kategori Jabatan
	public function daftar_kat_jabatan(){
		$data['nav'] = 6;
		$data['message'] = '';
		$this->load->helper(array('form'));
		$this->form_validation->set_error_delimiters('<span class="alert alert-error">', '</span>');
		$this->form_validation->set_rules('kat_jabatan','kategori jabatan', 'trim|required', 'xss_clean');
		
		if ($this->form_validation->run() == FALSE ){
		}else{
			$form_data = array(
				'n_kat_jabatan'=>$this->input->post('kat_jabatan', TRUE)
			);
			if ($this->Kat_jabatan_model->daftar_kat_jabatan($form_data) == TRUE){
				$data['message'] = '<div class="alert alert-success">Kategori jabatan berjaya didaftar</div>';	
			}else{
				$data['message'] = '<div class="alert alert-error">Kategori jabatan tidak berjaya didaftar</div>';
			}
		}
		// $data['deparments'] = $this->Jawatan_model->daftar_jawatan();
		$data['viewpost'] = "ukt/daftar_kat_jabatan";
		$this->load->view('ukt/layout',$data);
	}
	public function senarai_kat_jabatan(){
		$data['nav'] = 6;
		$data['items'] = $this->Kat_jabatan_model->senarai_kat_jabatan();
		$data['viewpost'] = "ukt/senarai_kat_jabatan";
		$this->load->view('ukt/layout', $data);
	}
	public function ubahsuai_kat_jabatan($id = null){
		$data['nav'] = 6;
		if($id == null){
			echo 'Tiada nilai';
		}else{
			$data['message'] = '';
			$this->load->helper(array('form'));
			$this->form_validation->set_error_delimiters('<span class="alert alert-error">', '</span>');
			$this->form_validation->set_rules('kat_jabatan','kategori jabatan', 'trim|required', 'xss_clean');
			if($this->input->post('mysubmit')){
				if ($this->form_validation->run() == FALSE){
				}else{
					$form_data = array(
						'n_kat_jabatan'=>$this->input->post('kat_jabatan', TRUE)
					);
					if ($this->Kat_jabatan_model->ubahsuai_kat_jabatan($form_data,$id) == TRUE){
						$data['message'] = '<div class="alert alert-success">Ubahsuai kategori jabatan berjaya</div>';	
					}else{
						$data['message'] = '<div class="alert alert-error">Ubahsuai kategori jabatan tidak berjaya</div>';
					}
				}
			}
			$data['item'] = $this->Kat_jabatan_model->detail_kat_jabatan($id);
			$data['viewpost'] = "ukt/ubahsuai_kat_jabatan";
			$this->load->view('ukt/layout',$data);
		}
	}
	function buang_kat_jabatan($id){
		if($this->input->is_ajax_request()){
			echo json_encode($this->Kat_jabatan_model->buang_kat_jabatan($id) == TRUE);
		}else{
			echo json_encode('Kategori jabatan tidak berjaya dibuang');
		}
	}
		
	// ajax untuk senarai hotel by pbt
	public function senarai_hotel_by_pbt($id_pbt){	
		if($this->input->is_ajax_request()){
			echo json_encode($this->Hotel_model->senarai_hotel_by_pbt($id_pbt));
		}
	}

	public function ubahsuai_katalaluan(){
		$data['nav'] = 1;
		$id_user = $this->session->userdata('iduser');
		if($this->input->post('btn_submit')){
			$this->load->helper(array('form'));
			$this->form_validation->set_rules('old_psw','katalaluan lama', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('psw','katalaluan baru', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('psw1','taip katalaluan baru', 'trim|required', 'xss_clean');
			if ($this->form_validation->run()){
				$old_psw = sha1($this->input->post('old_psw', TRUE));
				if($this->Hotel_model->check_old_psw($old_psw,$id_user) == FALSE){
					$data['form1_errors'] = '<div class="alert alert-warning">Katalaluan lama tidak sama</div>';
				}else{
					$cpsw = $this->input->post('psw', TRUE);
					$cpsw1 = $this->input->post('psw1', TRUE);
					if($cpsw == $cpsw1){
						$psw = sha1($this->input->post('psw', TRUE));
						$form_data = array(
							'katalaluan'=>($psw)
						);
						if($this->Hotel_model->ubahsuai_pengusaha($form_data,$id_user) == TRUE){	
							$data['form1_errors'] = '<div class="alert alert-success">Katalaluan berjaya diubahsuai</div>';
						}else{
							$data['form1_errors'] = '<div class="alert alert-warning">Katalaluan tidak berjaya diubahsuai</div>';
						}
					}else{
						$data['form1_errors'] = '<div class="alert alert-warning">Katalaluan baru tidak sama</div>';
					}
					
				}
			}else{
				$data['form1_errors'] = '<div class="alert alert-warning">Sila lengkapkan maklumat</div>';
			}
		}
		$data['viewpost'] = "ukt/ubahsuai_katalaluan";
		$this->load->view('ukt/layout', $data);
	}
	
	// Untuk kunci resit bagi pihak pbt.. pbt akan keluarkan resit dan ukt akan kunci resit kerajaan negeri
	public function kunci_resit_kerajaan_negeri(){
		$data['nav'] = 7;
		$data['pbts'] = $this->Jabatan_model->show_pbt_only();
		$data['tahuns'] = $this->Hotel_model->cbx_tahuns();
		$data['viewpost'] = "ukt/kunci_resit_kerajaan_negeri";
		$this->load->view('ukt/layout', $data);
	}

	// Untuk keluarkan value jumlah 
	function sum_pecahan_kn1($tahun,$bulan,$id_pbt){
		if($this->input->is_ajax_request()){
			echo json_encode($this->Bayaran_resit_model->sum_pecahan1($tahun,$bulan,$id_pbt));
		}
	}
	//untuk keluarkan id bayaran resit
		function sum_pecahan_kn2($tarikh_kunci,$id_pbt,$tahun,$bulan){
		if($this->input->is_ajax_request()){
			echo json_encode($this->Bayaran_resit_model->sum_pecahan2($tarikh_kunci,$id_pbt,$tahun,$bulan));
		}
	}
	
	function add_kunci_kn(){ // untuk kunci resit pembayaran pbt kepada pihak kerajaan negeri..
		if($this->input->is_ajax_request()){
			$jumlah = 0;
			$tahun_val = $this->input->post('tahun_val', TRUE);
			$bulan_val = $this->input->post('bulan_val', TRUE);
			$bayar_val = $this->input->post('j_ukt', TRUE);
			$id_val = $this->input->post('id', TRUE);
			$id_kunci_kn = $this->input->post('id_kunci_kn', TRUE);
			$tarikh_kunci = $this->input->post('tarikh_kunci', TRUE);
			
			$ukt_user = $this->session->userdata('nama_user');
			$ukt_ic = $this->session->userdata('noic');
						
			// $bayaran_bulanan_val = $this->input->post('bayaran_bulanan', TRUE);
			$id_pbt = $this->input->post('pbt1', TRUE);

			$nTahun = count($tahun_val);
			
			//orignal coding tak boleh kunci jika pernah kunci
			//$error1 = 0;
			//for($i=0; $i < $nTahun; $i++){
			//	if($bulan_val[$i] != ''){
				//	if($this->Kunci_kn_model->check_kunci_kn($tahun_val[$i],$bulan_val[$i],$id_pbt) != 0){
						//$error1 = 1;
					//}
				//}
			//}
			
			//if($error1 == 1){
			//	echo json_encode('Kunci rekod telah wujud. Sila pilih tarikh dan tahun yang berbeza.');
			
			
			//coding kunci jika telah kunci banyak kali cuma tak ada popup mesej cakap dah pernah kunci. 
			
			$error1 = 0;
			for($i=0; $i < $nTahun; $i++){
				if($bulan_val[$i] != ''){
					if($this->Kunci_kn_model->check_kunci_kn($tahun_val[$i],$bulan_val[$i],$id_pbt) != 0){
						$error1 = 0;
					}
				}
			}
			
			if($error1 == 1){
				echo json_encode('Kunci rekod telah wujud. Sila pilih tarikh dan tahun yang berbeza.');
			
			}else{
			
				$form_data = array(
					'no_resit_kn'=>$this->input->post('no_resit', TRUE),
					'tarikh_bayar'=>$this->input->post('tarikh_pembayaran', TRUE),
					'catatan'=>$this->input->post('catatan', TRUE),
					'status'=>('baru'),
					'id_pbt'=>($id_pbt),
					'lock_ukt_nama'=>($ukt_user),
					'lock_ukt_ic'=>($ukt_ic)
					
					//'id_kn_bayaran'=>$id_kunci_kn
				);
				//$this->Kunci_kn_model->add_kunci_kn($form_data);
				//$id_kunci_kn = $id_kunci_kn;
				$id_kunci_kn = $this->Kunci_kn_model->add_kunci_kn($form_data);
				if($id_kunci_kn == 0){
					echo json_encode('Kunci resit kerajaan negeri tidak berjaya');
				}else{
					for($i=0; $i < $nTahun; $i++){
						if($bulan_val[$i] != ''){
							// $jumlah = $jumlah + $bayaran_bulanan_val[$i];
						$this->Kn_bayaran_model->add_kunci_kn_bulan($tahun_val[$i],$bulan_val[$i],$bayar_val[$i],$id_kunci_kn,$id_pbt);
						$this->Kn_bayaran_model->update_kunci_kn_bulan($tahun_val[$i],$bulan_val[$i],$id_pbt,$tarikh_kunci,$id_kunci_kn);
						
						}
						
					}
					echo json_encode('Kunci resit kerajaan negeri berjaya');
				}
			}
		
		}else{
			echo json_encode('Sila pastikan url yang betul');
		}
	}
function update_bayaran_resit($id){
        $form_data = array(		
			
			'status' => (4),

				);	    
		
		$this->db->where('ans_id', $Id);
		$this->db->update('property_answer', $form_data);
		
		if ($this->db->affected_rows() == '1'){
			return TRUE;
		}
		return FALSE;
	}

	
	// Tambah Takwin
	function tambah_takwim(){
		$data['nav'] = 8;
		$this->load->helper(array('form'));
		if($this->input->post('btn_simpan')){
		
			$bulan_val = $this->input->post('bulan_val', TRUE);
			$tahun = $this->input->post('tahun', TRUE);
			$hotel = $this->input->post('date_hotel', TRUE);
			$pbt = $this->input->post('date_pbt', TRUE);
			$nBil = count($bulan_val);
			$insert = array(); 
			
			$t = 0;
			for($i=0; $i < $nBil; $i++){
				if($bulan_val[$i] != ''){
					if($this->Takwin_model->check_bayaran1($bulan_val[$i],$tahun[$i]) == TRUE){
						$t = 1;
					}
				}
			}
			
			if($t == 1){
				$data['form1_errors'] = '<div class="alert alert-error">Tarikh telah wujud dalam sistem</div>';
			}else{
				for($i=0; $i < $nBil; $i++){
					if($bulan_val[$i] != ''){
						$form_data = array(
							'bulan'=>($bulan_val[$i]),
							'tahun'=>($tahun[$i]),
							'tarikh_hotel'=>($hotel[$i]),
							'tarikh_pbt'=>($pbt[$i])
						);
						if ($this->Takwin_model->add_takwin($form_data) == TRUE){
							$insert[] = 1;		
						}else{
							$insert[] = 2;
						}
					}
				}
				$error = 0;
				foreach($insert as $in):
					if($in == 2){
						$error = 1;
					}
				endforeach;
				if($error == 1){
					$data['form1_errors'] = '<div class="alert alert-error">Takwin tidak dapat disimpan</div>';
				}else{
					$data['form1_errors'] = '<div class="alert alert-success">Takwin berjaya disimpan</div>';
				}
			}
		}
		$data['viewpost'] = "ukt/tambah_takwin";
		$this->load->view('ukt/layout', $data);
	}
	function senarai_takwim(){
		$data['nav'] = 8;
		$current_year = date("Y");
		$year = $this->input->post('tahun', TRUE);
		if($year != ''){
			$current_year = $year;
		}
		if($this->input->post('btn_carian')){
			$current_year = $this->input->post('tahun', TRUE);
		}
		$data['tahun'] = $current_year;
		$data['items'] = $this->Takwin_model->query_takwin_tahun($current_year);
		$data['viewpost'] = "ukt/senarai_takwin";
		$this->load->view('ukt/layout', $data);
	}
	
	function ubahsuai_takwim($id){
		$data['nav'] = 8;
		$this->load->helper(array('form'));
		$this->form_validation->set_error_delimiters('<span class="alert alert-error">', '</span>');
		$this->form_validation->set_rules('tahun','tahun', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('bulan','bulan', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('tarikh_hotel','tarikh hotel', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('tarikh_pbt','tarikh pbt', 'trim|required', 'xss_clean');
		if($this->input->post('mysubmit')){
			if ($this->form_validation->run() == FALSE ){
			}else{
				$form_data = array(
					'tahun'=>$this->input->post('tahun', TRUE),
					'bulan'=>$this->input->post('bulan', TRUE),
					'tarikh_hotel'=>$this->input->post('tarikh_hotel', TRUE),
					'tarikh_pbt'=>$this->input->post('tarikh_pbt', TRUE)
				);
				if ($this->Takwin_model->ubahsuai_takwim($form_data,$id) == TRUE){
					$data['form1_errors'] = '<div class="alert alert-success">Takwim berjaya diubahsuai</div>';	
				}else{
					$data['form1_errors'] = '<div class="alert alert-error">Takwim tidak berjaya diubahsuai</div>';
				}
			}
		}
		$data['item'] = $this->Takwin_model->detail_takwim_id($id);
		$data['viewpost'] = "ukt/ubahsuai_takwin";
		$this->load->view('ukt/layout', $data);
	}


	public function tambah_berita(){
		$data['nav'] = 6;
		$data['message'] = '';
		$data['item'] = $this->Hotel_model->detail_berita();
		$id_user = $this->session->userdata('noic');
		$this->load->helper(array('form'));
		
		$this->form_validation->set_rules('catatan','catatan', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('status','status', 'trim|required', 'xss_clean');
		
		$now = DATE("d-m-Y H:i:s",date_default_timezone_set("Asia/Kuala_Lumpur"));
             $now = date("Y-m-d H:i:s"); 
		
		if ($this->form_validation->run() == FALSE ){
		}else{
			$form_data = array(
				'berita'=>$this->input->post('catatan', TRUE),
				'status'=>$this->input->post('status', TRUE),
				'tarikh'=>$now,
				'dikemaskini'=>$id_user
			);
			if ($this->Jabatan_model->tambah_berita($form_data) == TRUE){
				echo "<script>";
				echo " alert('Berita berjaya direkod');      
				window.location.href='".site_url('ukt/tambah_berita')."'; //redirect by controller	
				</script>"; 
			}else{
				$data['message'] = '<div class="alert alert-error">Berita tidak berjaya direkod</div>';
			}
		}
		$data['viewpost'] = "ukt/tambah_berita";
		$this->load->view('ukt/layout',$data);
	}
	
	function ubahsuai_berita($id){
		$data['nav'] = 6;
		$data['message'] = '';
		$data['id'] = $id;
		$this->load->helper(array('form'));
		
		if($this->input->post('mysubmit')){
				$form_data = array(
					'berita'=>$this->input->post('catatan', TRUE),
					'status'=>$this->input->post('status', TRUE),
					
				);
				if ($this->Jabatan_model->ubahsuai_berita($form_data,$id) == TRUE){
					$data['message'] = '<div class="alert alert-success">Pengumuman berjaya diubahsuai</div>';	
				}else{
					$data['message'] = '<div class="alert alert-error">Pengumuman tidak berjaya diubahsuai</div>';
				}
			
		}
		$data['item'] = $this->Hotel_model->detail_berita2($id);
		$data['viewpost'] = "ukt/ubahsuai_berita";
		$this->load->view('ukt/layout', $data);
	}
	
}
