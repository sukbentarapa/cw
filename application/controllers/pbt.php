<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Pbt extends CI_Controller {
	
	function __construct(){
 		parent::__construct();
		$this->load->library('form_validation');
		$this->load->library('pagination');
		$this->load->model('Login_model');
		$this->load->model('Hotel_model');
		// $this->load->model('Bil_model');
		// $this->load->model('Bayaran_model');
		$this->load->model('Kunci_kn_model');
		$this->load->model('Takwin_hotel_model');
		$this->load->model('User_model');
		$this->load->model('Jabatan_model');
		$this->load->model('Takwin_model');
		// Model baru
		$this->load->model('Bayaran_harian_model');	
		$this->load->model('Bayaran_bulan_model');
		$this->load->model('Bayaran_resit_model');
		$this->load->model('Kn_bayaran_model');
		$this->load->model('Cron_model');
		$this->check_session();
		
	}
	
	function check_session(){
		if(!$this->session->userdata('jenis')){
		   redirect('main');
		}else{
			if($this->session->userdata('jenis') != 'w4r1s4n'){
				redirect('main');
			}
			if(!$this->session->userdata('id_pbt')){
				redirect('main');
			}
		}
	}
	
	public function index(){
		$data['nav'] = 1;
		$data['viewpost'] = "pbt/main_page";
		$this->load->view('pbt/layout', $data);
	}
	
	public function senarai_hotel($offset = 0){
		if($offset == 0){
		$this->Hotel_model->check_search();
		   // $_SESSION['total'] = $this->Hotel_model->count_posts();
		}
		$data['nav'] = 2;
		$per_page = 10;
		$total = $this->Hotel_model->count_pengusaha();
		$data['items'] = $this->Hotel_model->paging_pengusaha_pbt($per_page, $this->uri->segment(3));
		$base_url = site_url('pbt/senarai_hotel/');
		$config['base_url'] = $base_url;
		$config['total_rows'] = $total;
		$config['per_page'] = $per_page;
		$config['uri_segment'] = '3';
		$this->pagination->initialize($config);
		
		$data['viewpost'] = "pbt/senarai_hotel";
		$this->load->view('pbt/layout', $data);
	}


		public function senarai_hotel_aktif($offset = 0){
		if($offset == 0){
		$this->Hotel_model->check_search();
		   // $_SESSION['total'] = $this->Hotel_model->count_posts();
		}
		$data['nav'] = 2;
		$per_page = 10;
		$total = $this->Hotel_model->count_pengusaha_aktif();
		$data['items'] = $this->Hotel_model->paging_pengusaha_pbt_aktif($per_page, $this->uri->segment(3));
		$data['t_hotel'] = $total;
		$base_url = site_url('pbt/senarai_hotel_aktif/');
		$config['base_url'] = $base_url;
		$config['total_rows'] = $total;
		$config['per_page'] = $per_page;
		$config['uri_segment'] = '3';
		$this->pagination->initialize($config);
		
		$data['viewpost'] = "pbt/senarai_hotel_aktif";
		$this->load->view('pbt/layout', $data);
	}


		public function senarai_hotel_takaktif($offset = 0){
		if($offset == 0){
		$this->Hotel_model->check_search();
		   // $_SESSION['total'] = $this->Hotel_model->count_posts();
		}
		$data['nav'] = 2;
		$per_page = 10;
		$total = $this->Hotel_model->count_pengusaha_takaktif();
		$data['items'] = $this->Hotel_model->paging_pengusaha_pbt_takaktif($per_page, $this->uri->segment(3));
		$data['t_hotel'] = $total;
		$base_url = site_url('pbt/senarai_hotel_takaktif/');
		$config['base_url'] = $base_url;
		$config['total_rows'] = $total;
		$config['per_page'] = $per_page;
		$config['uri_segment'] = '3';
		$this->pagination->initialize($config);
		
		$data['viewpost'] = "pbt/senarai_hotel_takaktif";
		$this->load->view('pbt/layout', $data);
	}

	public function senarai_cetak_penyata($offset = 0){
		if($offset == 0){
		    $this->Hotel_model->check_search();
		   // $_SESSION['total'] = $this->Hotel_model->count_posts();
		}
		$data['nav'] = 2;
		$per_page = 20;
		$total = $this->Hotel_model->count_penyata($per_page, $this->uri->segment(3));
		$data['items'] = $this->Hotel_model->paging_cetak_penyata($per_page, $this->uri->segment(3));
		$base_url = site_url('pbt/senarai_cetak_penyata/');
		$config['base_url'] = $base_url;
		$config['total_rows'] = $total;
		$config['per_page'] = $per_page;
		$config['uri_segment'] = '3';
		$this->pagination->initialize($config);
		
		$data['viewpost'] = "pbt/senarai_cetak_penyata";
		$this->load->view('pbt/layout', $data);
	}

	public function cetak_kn_pbt_pdf($id_pbt,$id_kunci_kn){		
		$this->load->library('pdf');
		$this->pdf->AddPage('P', 'A4');
		$this->pdf->SetMargins(10, 10, 10);
		$this->pdf->SetHeaderMargin(10);
		$this->pdf->SetFooterMargin(7);
		$this->pdf->SetTitle('KUNCI BIL');
	
		$num = 1;
		
			$id_pbt = $this->session->userdata('id_pbt');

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
			$html = $this->load->view("pbt/cetak_kn_pbt_pdf",$query,TRUE);
			//$html = "";
			//$pbt = $this->Jabatan_model->detail_jabatan($id_pbt);
			
			//$kunci = $this->Kunci_kn_model->detail_kunci_pbt($id_pbt,$id_kunci_kn);

			////////////////////////guna code ni jika nak papar result dari controller/////////////////////

		//pada table guna <tr nobr="true"> untuk break page dari 1 ke page 2 dan table dia cantik tidak terputus//
				$this->pdf->SetFont('times', '', 11);
		//$this->pdf->Cell(-3,-3,"Laporan Individu Hotel Tahun $tahun",'R',1,'C');
		//$this->pdf->writeHTML('<div id="mydiv"><p>
								//<table style="width:100%;margin-top:1000px;">
								//<tr>
								//<td style="width: 14%;"><img src="./assets/img/'.$pbt->gambar_jabatan.'" height="60" width="60"></td> 
								//<td style="width: 50%"><br><br><font size="10">'.$pbt->nama_jabatan.'<br>'.$pbt->alamat.'</font></td>
								//</tr>
								//</table> 
								//</p>
								//</div>		
								//', 2);		
		
		$this->pdf->writeHTML($html , true, false, false, false, '');
		//$this->pdf->writeHTML($tbl , true, false, false, false, '');

		$this->pdf->Output('cetak_kn_pbt_pdf.pdf', 'I');
	}
	


public function view_senarai_hotel($id_pbt,$id_kunci_kn){		
		$this->load->library('pdf');
		$this->pdf->AddPage('P', 'A4');
		$this->pdf->SetMargins(10, 10, 10);
		$this->pdf->SetHeaderMargin(10);
		$this->pdf->SetFooterMargin(7);
		$this->pdf->SetTitle('KUNCI BIL');
	
		$num = 1;
		
			$id_pbt = $this->session->userdata('id_pbt');
			$query['pbt'] = $this->Jabatan_model->detail_jabatan($id_pbt);
			$query['kunci'] = $this->Kunci_kn_model->detail_senarai_kunci_pbt($id_pbt,$id_kunci_kn);
			$html = $this->load->view("pbt/view_senarai_hotel",$query,TRUE);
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

		$this->pdf->Output('view_senarai_hotel.pdf', 'I');
	}




	
	public function kemaskini_hotel($id_hotel = null){
		$data['nav'] = 2;
		if($id_hotel == null){
			echo 'Tiada nilai';
		}else{
			$hotel = $this->Hotel_model->detail_pengusaha($id_hotel);
			$data['item'] = $this->Hotel_model->detail_pengusaha($id_hotel);
			$data['hotel'] = $this->Hotel_model->detail_hotel();
			$data['status'] = $this->Hotel_model->status_hotel();
			$data['kat_hotel'] = $this->Hotel_model->kat_hotel();

			$now = DATE("d-m-Y H:i:s",date_default_timezone_set("Asia/Kuala_Lumpur"));
			$now2 = date("Y-m-d H-i-s");

			$data['message'] = '';
			$this->load->helper(array('form'));
			// $this->form_validation->set_error_delimiters('<span class="alert alert-error">', '</span>');
			$this->form_validation->set_rules('no_lesen','no. lesen', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('nama_hotel','nama hotel', 'trim|required', 'xss_clean');
			if($this->input->post('btn_submit')){
				if ($this->form_validation->run() == FALSE ){
				}else{
					// $password = sha1($this->input->post('psw', TRUE));
					$form_data = array(
						'no_lesen'=>$this->input->post('no_lesen', TRUE),
						'noic_nosyarikat'=>$this->input->post('no_ic', TRUE),
						'nama_pemegang'=>$this->input->post('nama_owner', TRUE),
						'nama_hotel'=>$this->input->post('nama_hotel', TRUE),
						'alamat_lesen'=>$this->input->post('alamat_lesen', TRUE),
						'alamat_harta'=>$this->input->post('alamat_harta', TRUE),
						'no_telefon'=>$this->input->post('no_telefon', TRUE),
						'no_fail'=>$this->input->post('no_fail', TRUE),
						'status_hotel'=>$this->input->post('status_hotel', TRUE),
						'bil_bilik'=>$this->input->post('bil_bilik', TRUE),
						'emel'=>$this->input->post('emel', TRUE),
						'tarikh_daftar'=>$this->input->post('tarikh_daftar', TRUE),
						'kat_hotel'=>$this->input->post('kat_hotel', TRUE),
						'tarikh_kemaskini'=>($now2),
						'tarikh_tamat'=>$this->input->post('tarikh_tamat', TRUE)

					);
					if($this->Hotel_model->ubahsuai_pengusaha($form_data,$id_hotel) == TRUE){
						$data['message'] = '<script>$("#msg").ready(function () {
						setTimeout(function () {
						$("#msg").hide();
						window.history.go(-1);
						}, 1000);
						});</script><div class="alert alert-success">Pengusaha hotel berjaya dikemaskini</div>
 						';
						//redirect(base_url('index.php/pbt/senarai_hotel'));						
						// $this->send_mail($hotel->emel);


					}else{
						$data['message'] = '<div class="alert alert-error">Pengusaha hotel tidak berjaya dikemaskini</div>';
					}
				}
			}
			$data['viewpost'] = "pbt/kemaskini_hotel";
			$this->load->view('pbt/layout', $data);
		}
	}
	

public function kemaskini_password($id_hotel = null){
		$data['nav'] = 2;
		if($id_hotel == null){
			echo 'Tiada nilai';
		}else{
			$data['item'] = $this->Hotel_model->detail_pengusaha($id_hotel);
			$data['message'] = '';
			$this->load->helper(array('form'));
			// $this->form_validation->set_error_delimiters('<span class="alert alert-error">', '</span>');
			//$this->form_validation->set_rules('no_lesen','no. lesen', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('katalaluan','katalaluan', 'trim|required', 'xss_clean');
			$katalaluan = $this->db->escape_str($this->input->post('katalaluan', TRUE));
			$password = sha1($katalaluan);
			if($this->input->post('btn_submit')){
				if ($this->form_validation->run() == FALSE ){
				}else{
					
					$form_data = array(
						'katalaluan'=>$password,
						
					);
					if($this->Hotel_model->ubahsuai_password($form_data,$id_hotel) == TRUE){
						$data['message'] = '<script>$("#msg").ready(function () {
						setTimeout(function () {
						$("#msg").hide();
						window.history.go(-1);
						}, 1000);
						});</script><div class="alert alert-success">Katalaluan hotel berjaya dikemaskini</div>
 						';
						//redirect(base_url('index.php/pbt/senarai_hotel'));						
						// $this->send_mail($hotel->emel);


					}else{
						$data['message'] = '<div class="alert alert-error">Katalaluan hotel tidak berjaya dikemaskini</div>';
					}
				}
			}
			$data['viewpost'] = "pbt/kemaskini_password";
			$this->load->view('pbt/layout', $data);
		}
	}



	// Hotel boleh isytihar bil untuk pihak hotel.. Dan sekali gus kunci bil..
	public function isytihar_bil(){
		$data['nav'] = 7;
		if($this->input->post('btn_cari')){
			$this->load->helper(array('form'));
			$this->form_validation->set_rules('no_lesen','no lesen', 'trim|required', 'xss_clean');
			if ($this->form_validation->run()){
				$no_lesen = $this->input->post('no_lesen', TRUE);
				if($this->Hotel_model->carian_pengusaha($no_lesen) == FALSE){
					$data['form1_errors'] = '<div class="alert alert-warning">Tiada rekod pengusaha hotel</div>';
				}else{
					$data['hotel'] = $this->Hotel_model->carian_pengusaha($no_lesen);
				}
			}else{
				$data['form1_errors'] = '<div class="alert alert-warning">Sila masukkan no lesen</div>';
			}
		}
		
		if($this->input->post('btn_submit')){
			$this->load->helper(array('form'));
			$this->form_validation->set_rules('no_lesen','no lesen', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('nama_hotel','nama hotel', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('nama_lesen','nama lesen', 'trim|required', 'xss_clean');
			// $this->form_validation->set_rules('no_syarikat','no. syarikat', 'trim|required', 'xss_clean');
			
			$this->form_validation->set_rules('tahun','tahun', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('bulan','bulan', 'trim|required', 'xss_clean');
			
			$this->form_validation->set_rules('tahun1','tahun', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('bulan1','bulan', 'trim|required', 'xss_clean');			

			$this->form_validation->set_rules('bil_disewa','bil disewa', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('house','house', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('compli','compli', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('jum_bilik','jum_bilik', 'trim|required', 'xss_clean');
			if ($this->form_validation->run()){
				$no_lesen = $this->input->post('no_lesen', TRUE);
				$id_hotel = $this->input->post('id_hotel', TRUE);
				$tahun = $this->input->post('tahun1', TRUE);
				$bulan = $this->input->post('bulan1', TRUE);
				$jumlah_bilik = $this->input->post('jum_bilik', TRUE);

				$kadar_caj = $this->input->post('kadar_caj', TRUE);

				$bilik = $this->input->post('bilik');

				$jumlah_bayaran = $jumlah_bilik * $kadar_caj;

				/////////////////////function untuk post last day pada bayaran harian table//////////
				$year = $tahun;
				$month = $bulan;

				$date1 = $year.'-'.$month; 
				$d = date_create_from_format('Y-m',$date1); 
				$last_day = date_format($d, 't');
				//echo $year.'-'.$month.'-'.$last_day;
				$pay_day = $year.'-'.$month.'-'.$last_day;
				///////////////////////////////////////////////////////////////////////////////////

				
				if($this->Bayaran_bulan_model->search_bayaran_bulan($id_hotel,$bulan,$tahun) == TRUE){
					$data['form1_errors'] = '<div class="alert alert-warning">Tarikh bil pernah dikunci. Bil tidak boleh diubahsuai atau pun disimpan</div>';
				}else{
					$tarikh = date("y-m-d");
					$form_data = array(
						'id_hotel'=>($id_hotel),
						'tahun'=>($tahun),
						'bulan'=>($bulan),
						'jum_disewa'=>$this->input->post('bil_disewa', TRUE),
						'house'=>$this->input->post('house', TRUE),
						'compli'=>$this->input->post('compli', TRUE),
						'tarikh_kunci'=>($tarikh),
						'jumlah'=>($jumlah_bayaran),
						'jumlah_bilik'=>($jumlah_bilik),
						'status_bayaran'=>'0',
						'kemaskini_oleh'=>'tiada'
					);
					if($this->Bayaran_bulan_model->add_bayaran($form_data) == TRUE){
						$data['form1_errors'] = '<div class="alert alert-success">Bil berjaya disimpan</div>';
						
					///////////////////////////////code bayaran harian jika hotel lupa kunci pbt boleh kuncikan///////////////////
						$tarikh = date("y-m-d");
						$form_data = array(
						'tarikh_bayaran' => ($pay_day),
						'tarikh_bil'=>($tarikh),
						'bilik'=> ($bilik),
						'bilik_disewa'=>$this->input->post('bil_disewa', TRUE),
						'in_house'=>$this->input->post('house', TRUE),
						'compli'=>$this->input->post('compli', TRUE),
						'jumlah'=>($jumlah_bayaran),
						'tahun'=>($tahun),
						'bulan'=>($bulan),
						'id_hotel'=>($id_hotel),
					);
					$this->Bayaran_bulan_model->add_bayaran_harian($form_data);
					////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////
					}else{
						$data['form1_errors'] = '<div class="alert alert-error">Maklumat tidak dapat disimpan</div>';
					}
				}
				$data['tahun'] = $tahun;
				$data['bulan'] = $bulan;
				$data['hotel'] = $this->Hotel_model->carian_pengusaha($no_lesen);
$data['tahuns'] = $this->Hotel_model->cbx_tahuns();
				$data['bayaran'] = $this->Bayaran_bulan_model->detail_bayaran_bulan1($bulan,$tahun,$id_hotel);
			}else{
				$data['form1_errors'] = '<div class="alert alert-warning">Sila lengkapkan maklumat</div>';
			}
		}
		
		if($this->input->post('btn_cari_bayaran')){
			$this->load->helper(array('form'));
			$this->form_validation->set_rules('no_lesen','no lesen', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('nama_hotel','nama hotel', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('nama_lesen','nama lesen', 'trim|required', 'xss_clean');
			// $this->form_validation->set_rules('no_syarikat','no. syarikat', 'trim|required', 'xss_clean');
			
			$this->form_validation->set_rules('tahun','tahun', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('bulan','bulan', 'trim|required', 'xss_clean');
		

			if ($this->form_validation->run()){
				$no_lesen = $this->input->post('no_lesen', TRUE);
				$id_hotel = $this->input->post('id_hotel', TRUE);
				$tahun = $this->input->post('tahun', TRUE);
				$bulan = $this->input->post('bulan', TRUE);
				if ($this->Bayaran_bulan_model->search_bayaran_bulan($id_hotel,$bulan,$tahun) == TRUE) {
					if($this->Bayaran_bulan_model->detail_bayaran_bulan1($bulan,$tahun,$id_hotel) == FALSE){
						$data['form1_errors'] = '<div class="alert alert-success">Maklumat bayaran tidak dapat dicapai.</div>';
					}else{
						$data['bayaran'] = $this->Bayaran_bulan_model->detail_bayaran_bulan1($bulan,$tahun,$id_hotel);
					}
				} else {
					$data['form1_errors'] = '<div class="alert alert-success">Tahun dan bulan belum dikunci</div>';
				}

				$data['tahun'] = $tahun;
				$data['bulan'] = $bulan;
				$data['hotel'] = $this->Hotel_model->carian_pengusaha($no_lesen);

				$data['tahuns'] = $this->Hotel_model->cbx_tahuns();
			} else {
				$data['form1_errors'] = '<div class="alert alert-warning">Sila lengkapkan maklumat</div>';
			}
		}
		
		if($this->input->post('btn_cetak')){
			
		}
		$data['tahuns'] = $this->Hotel_model->cbx_tahuns();
		$data['viewpost'] = "pbt/kunci_bil_hotel";
		$this->load->view('pbt/layout', $data);
	}

public function kemaskini_bil(){
		$data['nav'] = 7;
		$id_user = $this->session->userdata('noic');
		
		if($this->input->post('btn_cari')){
			$this->load->helper(array('form'));
			$this->form_validation->set_rules('no_lesen','no lesen', 'trim|required', 'xss_clean');
			if ($this->form_validation->run()){
				$no_lesen = $this->input->post('no_lesen', TRUE);
				if($this->Hotel_model->carian_pengusaha($no_lesen) == FALSE){
					$data['form1_errors'] = '<div class="alert alert-warning">Tiada rekod pengusaha hotel</div>';
				}else{
					$data['hotel'] = $this->Hotel_model->carian_pengusaha($no_lesen);
				}
			}else{
				$data['form1_errors'] = '<div class="alert alert-warning">Sila masukkan no lesen</div>';
			}
		}
		
		if($this->input->post('btn_submit')){
			$this->load->helper(array('form'));
			$this->form_validation->set_rules('no_lesen','no lesen', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('nama_hotel','nama hotel', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('nama_lesen','nama lesen', 'trim|required', 'xss_clean');
			// $this->form_validation->set_rules('no_syarikat','no. syarikat', 'trim|required', 'xss_clean');
			
			$this->form_validation->set_rules('tahun','tahun', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('bulan','bulan', 'trim|required', 'xss_clean');
			
			$this->form_validation->set_rules('bil_disewa','bil disewa', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('house','house', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('compli','compli', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('jum_bilik','jum_bilik', 'trim|required', 'xss_clean');
			if ($this->form_validation->run()){
				$no_lesen = $this->input->post('no_lesen', TRUE);
				$bilik = $this->input->post('bilik', TRUE);
				$id_hotel = $this->input->post('id_hotel', TRUE);
				$tahun = $this->input->post('tahun1', TRUE);
				$bulan = $this->input->post('bulan1', TRUE);
				$jumlah_bilik = $this->input->post('jum_bilik', TRUE);
				$id = $this->input->post('id', TRUE);
				$jum_disewa= $this->input->post('bil_disewa', TRUE);
				$house= $this->input->post('house', TRUE);
				$compli= $this->input->post('compli', TRUE);
				
				$kadar_caj = $this->input->post('kadar_caj', TRUE);
				
				$jumlah_bayaran = $jumlah_bilik * $kadar_caj;
				
					$tarikh = date("y-m-d");
					$form_data = array(						
						'status_bayaran'=>('2'),
						'house'=>$this->input->post('house', TRUE),
						'compli'=>$this->input->post('compli', TRUE),
						'jumlah'=>($jumlah_bayaran),						
						'jumlah_bilik'=>($jumlah_bilik)
					);
					if($this->Bayaran_bulan_model->update_bayaran($id,$id_user) == true){
						$data['form1_errors'] = '<div class="alert alert-success">Bil berjaya dikemaskini</div>';
						///////////////////////////////////code untuk update table harian jika resit batal////////////////
						$tarikh = date("y-m-d");
						$form_data = array(	
						'tarikh_bil' =>($tarikh),
						'bilik'=> '0',
						'bilik_disewa'=> '0',
						'in_house'=>'0',
						'compli'=>'0',
						'jumlah'=>'0'						
					);
						$this->Bayaran_harian_model->ubahsuai_harian_batal($form_data,$id_hotel,$bulan,$tahun);
						///////////////////////////////////code untuk update table harian jika resit batal////////////////

						/////////////////////function untuk post last day pada bayaran harian table//////////
						$year = $tahun;
						$month = $bulan;

						$date1 = $year.'-'.$month; 
						$d = date_create_from_format('Y-m',$date1); 
						$last_day = date_format($d, 't');
						//echo $year.'-'.$month.'-'.$last_day;
						$last_day = $year.'-'.$month.'-'.$last_day;
						///////////////////////////////////////////////////////////////////////////////////
						$tarikh = date("y-m-d");
						$form_data = array(
						'tarikh_bil'=>($tarikh),
						'bilik'=> ($bilik),
						'bilik_disewa'=>($jum_disewa),
						'in_house'=>($house),
						'compli'=>($compli),
						'jumlah'=>($jumlah_bayaran)
						);
						$this->Bayaran_harian_model->bayaran_harian_baru($form_data,$id_hotel,$bulan,$tahun,$last_day);
						/////////////////code untuk insert data pada table bayaran harian. Tapi last date of month je/////

						/////code insert data pada table bayaran bulan//////////////////////////////////////////////
						$jumlah_bilik_sum = ($jum_disewa - $house - $compli);			

						$tarikh = date("y-m-d");
						$form_data = array(
						'jumlah' => ($jumlah_bayaran),
						'bulan'=> ($bulan),
						'tahun'=> ($tahun),
						'jumlah_bilik'=>($jumlah_bilik_sum),
						'jum_disewa'=>($jum_disewa),
						'house'=>($house),
						'compli'=>($compli),
						'tarikh_kunci'=>($tarikh),
						'id_hotel'=>($id_hotel),
						'status_bayaran'=>'0',
						'kemaskini_oleh'=>'tiada'
						);
						$this->Bayaran_bulan_model->add_new_bayaran($form_data);
						////////////////////////tutup insert data by bulan/////////////////////

						
					}else{
						$data['form1_errors'] = '<div class="alert alert-error">Maklumat tidak dapat disimpan. Sila Tekan Cetak Bil semula untuk Jana bil baru.</div>';
					}
				
				$data['tahun'] = $tahun;
				$data['bulan'] = $bulan;
				$data['hotel'] = $this->Hotel_model->carian_pengusaha($no_lesen);
				$data['bayaran'] = $this->Bayaran_bulan_model->detail_bayaran_bulan1($bulan,$tahun,$id_hotel);
			}else{
				$data['form1_errors'] = '<div class="alert alert-warning">Sila lengkapkan maklumat</div>';
			}
		}
		
		if($this->input->post('btn_cari_bayaran')){
			$this->load->helper(array('form'));
			$this->form_validation->set_rules('no_lesen','no lesen', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('nama_hotel','nama hotel', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('nama_lesen','nama lesen', 'trim|required', 'xss_clean');
			// $this->form_validation->set_rules('no_syarikat','no. syarikat', 'trim|required', 'xss_clean');
			
			$this->form_validation->set_rules('tahun','tahun', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('bulan','bulan', 'trim|required', 'xss_clean');
			if ($this->form_validation->run()){
				$no_lesen = $this->input->post('no_lesen', TRUE);
				$id_hotel = $this->input->post('id_hotel', TRUE);
				$tahun = $this->input->post('tahun', TRUE);
				$bulan = $this->input->post('bulan', TRUE);
				if ($this->Bayaran_bulan_model->search_bayaran_bulan($id_hotel,$bulan,$tahun) == TRUE) {
					if($this->Bayaran_bulan_model->detail_bayaran_bulan1($bulan,$tahun,$id_hotel) == FALSE){
						$data['form1_errors'] = '<div class="alert alert-success">Maklumat bayaran tidak dapat dicapai.</div>';
					}else{
						$data['bayaran'] = $this->Bayaran_bulan_model->detail_bayaran_bulan1($bulan,$tahun,$id_hotel);
					}
				} else {
					$data['form1_errors'] = '<div class="alert alert-success">Tahun dan bulan belum dikunci</div>';
				}

				$data['tahun'] = $tahun;
				$data['bulan'] = $bulan;
				$data['hotel'] = $this->Hotel_model->carian_pengusaha($no_lesen);
			} else {
				$data['form1_errors'] = '<div class="alert alert-warning">Sila lengkapkan maklumat</div>';
			}
		}
		
		if($this->input->post('btn_cetak')){
			
		}

		$data['tahuns'] = $this->Hotel_model->cbx_tahuns();
		$data['viewpost'] = "pbt/kemaskini_bil_bypbt";
		$this->load->view('pbt/layout', $data);
	}
	
	public function cetak_bil($id_bayaran,$iduser){ // Baru 29-1-2014
		$data['nav'] = 7;
		$id_pbt = $this->session->userdata('id_pbt');
		$results = $this->Bayaran_resit_model->count_bulantahun_resit($id_pbt,$id_bayaran);
		$tahun = $results->tahun;
		$bulan = $results->bulan;
		$resit_count = $this->Bayaran_resit_model->count_bilresit($id_pbt,$bulan,$tahun);
		$bil_resit = $resit_count->bil_resit;
		$j1_sum = $this->Bayaran_resit_model->sum_all_bayaran($id_bayaran);
		$j2_sum = $this->Bayaran_bulan_model->sum_bayaran_bulan_all($id_bayaran);
		$jtotal = $j2_sum->jumlah - $j1_sum->bayaran; 						
		//echo $bil_resit +1;
		//echo $tahun;
		//echo $bulan;

		if($bulan == 1){
			$bulan1 = '01';
		}else if($bulan == 2){
			$bulan1 = '02';
		}else if($bulan == 3){
			$bulan1 = '03';
		}else if($bulan == 4){
			$bulan1 = '04';
		}else if($bulan == 5){
			$bulan1 = '05';
		}else if($bulan == 6){
			$bulan1 = '06';
		}else if($bulan == 7){
			$bulan1 = '07';
		}else if($bulan == 8){
			$bulan1 = '08';
		}else if($bulan == 9){
			$bulan1 = '09';
		}else{
			$bulan1 = $bulan;	
		}



		$r1 = '';
		if($id_pbt == 1){
			$r1 = 'CWMBMB';
		}else if($id_pbt == 4){
			$r1 = 'CWMPJ';
		}else if($id_pbt == 6){
			$r1 = 'CWMPHTJ';
		}else{
			$r1 = 'CWMPG';
		}
		
		if($this->Bayaran_resit_model->check_bayaran_resit($id_bayaran) == FALSE){
			$no_t = 0;
			if($this->Bayaran_resit_model->resit_bayaran_resit($id_pbt) == FALSE){
				$count_resit = $bil_resit +1;
				$no_t = $tahun.$bulan1.$count_resit;
				$r1 = $r1.$no_t;

			}else{
				$count_resit = $bil_resit +1;
				$no_t = $tahun.$bulan1.$count_resit;
				$r1 = $r1.$no_t;
			}

			$form_data = array(
				'id_bayaran_bulan'=>($id_bayaran),
				'no_resit'=>($no_t),
				'resit'=>($r1),
				'bayaran'=>(0),
				'status'=>('baru'),
				'status_resit'=>('3'),
				'jum_perlu_bayar'=>($jtotal),
				//'tahun'=>('2013'),
						//'bulan'=>$this->input->post('bulan'),
				'id_pbt'=>($id_pbt),
				'resit_pbt'=>'',
				'tarikh_bayaran'=>'0000-00-00',
				'status_bayaran'=>'0',
				'status_bayar_ukt'=>'0',
				'kemaskini_oleh'=>'0',
				'tarikh_kunci_pbt'=>'0000-00-00',
				'catatan'=>'tiada',
				'id_kunci_kn_pbt'=>'0'




			);
			$this->Bayaran_resit_model->add_bayaran_resit($form_data);
		}else{
			$jumlah = $this->Bayaran_bulan_model->sum_bayaran_bulan($id_bayaran);
			$jumlah1 = $this->Bayaran_resit_model->sum_bayaran_resit($id_bayaran);
			$resit = $this->Bayaran_resit_model->last_bayaran_resit($id_bayaran);
			
			if($jumlah1->bayaran < $jumlah->jumlah){
				if($resit->status != 'ok'){
					$no_t = 0;
					if($this->Bayaran_resit_model->resit_bayaran_resit($id_pbt) == FALSE){
						$no_t = $tahun.$bulan1;
						$r1 = $r1.$no_t;
					}else{
						$count_resit = $bil_resit +1;
						$no_t = $tahun.$bulan1.$count_resit;
						$r1 = $r1.$no_t;
					}
					
					$form_data = array(
						'id_bayaran_bulan'=>($id_bayaran),
						'no_resit'=>($no_t),
						'resit'=>($r1),
						'status'=>('baru'),
						'status_resit'=>('3'),
						'jum_perlu_bayar'=>($jtotal),
						//'tahun'=>('2013'),
						//'bulan'=>$this->input->post('bulan'),
						'id_pbt'=>($id_pbt),
						'resit_pbt'=>'',
						'tarikh_bayaran'=>'0000-00-00',
						'status_bayaran'=>'0',
						'status_bayar_ukt'=>'0',
						'kemaskini_oleh'=>'0',
						'tarikh_kunci_pbt'=>'0000-00-00',
						'catatan'=>'tiada',
						'id_kunci_kn_pbt'=>'0'

					);
					$this->Bayaran_resit_model->add_bayaran_resit($form_data);
				}
			}
		}
		$data['j1'] = $this->Bayaran_resit_model->sum_bayaran_resit($id_bayaran);
		$data['j2'] = $this->Bayaran_bulan_model->sum_bayaran_bulan($id_bayaran);
		
		$data['resit'] = $this->Bayaran_resit_model->last_bayaran_resit($id_bayaran);
		$bayaran = $this->Bayaran_bulan_model->detail_bayaran_bulan($id_bayaran);
		$data['pbt'] = $this->Hotel_model->detail_pengusaha_pbt1($iduser);
		$data['item'] = $this->Bayaran_bulan_model->detail_bayaran_bulan($id_bayaran);
		$data['takwim'] = $this->Takwin_model->query_takwin_tahun1($bayaran->tahun,$bayaran->bulan);
		$data['bils'] = $this->Bayaran_harian_model->carian_isytihar_bil($bayaran->tahun,$bayaran->bulan,$iduser);

		$data['viewpost'] = "pbt/cetak_bil";
		$this->load->view('pbt/layout', $data);
	}
	
	// Tidak menjadi lagi... Ok.. status dah ok..
	function send_mail($email) {
		$config = Array(
			'protocol' => 'smtp',
			'smtp_host' => '172.16.254.99',
			'smtp_port' => 25,
			'mailtype' => 'html',
		);
		 
		//load email library
		$this->load->library('email', $config);
		$this->email->set_newline("\r\n");
		 
		//set email information and content
		$this->email->from('azahar.jantan@melaka.gov.my', 'Azahar Jantan');
		$this->email->to($email);
		 
		$this->email->subject('Tukar Katalaluan');
		// $this->email->message('Anda mempunyai tugasan baru. Sila pergi ke tugasan.melaka.gov.my');
		// $data['psw'] = 'abcde';
		
		$this->email->message($this->load->view('users/email_tugasan.html', '', TRUE));
		 
		if($this->email->send()){
			return TRUE;
		}else{
			return FALSE;
			// show_error($this->email->print_debugger());
		}
		
	}
		function pbt_cetak() {
		$data['nav'] = 10;
		$data['tahun'] = $this->Bayaran_bulan_model->tahun_cari();
		$data['bulan'] = $this->Bayaran_bulan_model->bulan_cari();
		$tahun = $this->input->post('tahun', TRUE);
		$bulan = $this->input->post('bulan', TRUE);
		$no_lesen = $this->input->post('no_lesen', TRUE);
		
		$data['count_bil'] = $this->Bayaran_bulan_model->count_pbt_cetak($bulan,$tahun,$no_lesen);
		$data['bil'] = $this->Bayaran_bulan_model->pbt_cetak($bulan,$tahun,$no_lesen);
		$data['viewpost'] = "pbt/pbt_cetak";
		$this->load->view('pbt/layout', $data);
		
	}

		function cari_bil() {
		$data['nav'] = 4;
		if($this->input->post('no_bil')){
		$no_bil2 = $this->input->post('no_bil', TRUE);
		$id_pbt = $this->session->userdata('id_pbt');
		$data['no_bil'] = $this->Bayaran_bulan_model->cari_no_bil($no_bil2,$id_pbt);
		$data['no_bil_all'] = $this->Bayaran_bulan_model->cari_no_bil_all($id_pbt);
		}
		$data['viewpost'] = "pbt/cari_bil";
		$this->load->view('pbt/layout', $data);
		
	}		


		function cari_bil_rev() {
		///////sebelum ni ada problem bila search blank page...dah sisasat mase quary takboleh select * kena declare field apa nak////////////////////
		$data['nav'] = 4;
		$no_bil2 = $this->input->post('no_bil', TRUE);
		$id_pbt = $this->session->userdata('id_pbt');

		$data['no_bil'] = $this->Bayaran_bulan_model->cari_no_bil2($no_bil2);
		$data['no_bil_all'] = $this->Bayaran_bulan_model->cari_no_bil_all2();

		$data['viewpost'] = "pbt/cari_bil_rev";
		$this->load->view('pbt/layout', $data);
		
	}

		


		function cari_bil1() {
		$data['nav'] = 4;
		if($this->input->post('no_bil')){
		$no_bil2 = $this->input->post('no_bil', TRUE);
		$id_pbt = $this->session->userdata('id_pbt');
		$data['no_bil'] = $this->Bayaran_bulan_model->cari_no_bil($no_bil2,$id_pbt);
		$data['no_bil_all'] = $this->Bayaran_bulan_model->cari_no_bil_all($id_pbt);
		}
		$data['viewpost'] = "pbt/cari_bil1";
		$this->load->view('pbt/layout', $data);
		
	}



		public function pbt_cetak1($id_bayaran,$iduser){ // Baru 29-1-2014
		$data['nav'] = 7;
		$id_pbt = $this->session->userdata('id_pbt');
		$results = $this->Bayaran_resit_model->count_bulantahun_resit($id_pbt,$id_bayaran);
		$tahun = $results->tahun;
		$bulan = $results->bulan;

		if($bulan == '11' || $bulan == '12'){
		$tarikh_caj_semasa = $tahun.'-'.$bulan.'-'.'01';
		}else{
		$tarikh_caj_semasa = $tahun.'-'.'0'.$bulan.'-'.'01';
		}


		
		$resit_count = $this->Bayaran_resit_model->count_bilresit($id_pbt,$bulan,$tahun);
		$bil_resit = $resit_count->bil_resit;
		$j1_sum = $this->Bayaran_resit_model->sum_all_bayaran($id_bayaran);
		$j2_sum = $this->Bayaran_bulan_model->sum_bayaran_bulan_all($id_bayaran);
		$jtotal = $j2_sum->jumlah - $j1_sum->bayaran; 						
		//echo $bil_resit +1;
		//echo $tahu
		//////semak caj untuk tahun lepas atau caj terbaru////////////////
		$t_caj = $this->Hotel_model->tarikh_caj();
		$t_caj_f = $t_caj->tarikh_kuatkuasa;
	
		$k_caj = $this->Hotel_model->kadar_caj_hotel($iduser);
		

		if($tarikh_caj_semasa >= $t_caj_f){
			$f_caj=$k_caj->kadar_caj;
			$data['kadar_caj'] = $f_caj;
		}else{
			$f_caj="2.00";
			$data['kadar_caj'] = "2.00";
		}

		//////////////////////////////////////////////////////////////////
		$data['j1'] = $this->Bayaran_resit_model->sum_bayaran_resit($id_bayaran);
		$data['j2'] = $this->Bayaran_bulan_model->sum_bayaran_bulan($id_bayaran);
		
		$data['resit'] = $this->Bayaran_resit_model->last_bayaran_resit($id_bayaran);
		$bayaran = $this->Bayaran_bulan_model->detail_bayaran_bulan($id_bayaran);
		$data['pbt'] = $this->Hotel_model->detail_pengusaha_pbt1($iduser);
		$data['item'] = $this->Bayaran_bulan_model->detail_bayaran_bulan($id_bayaran);
		$data['takwim'] = $this->Takwin_model->query_takwin_tahun1($bayaran->tahun,$bayaran->bulan);
		$data['bils'] = $this->Bayaran_harian_model->carian_isytihar_bil($bayaran->tahun,$bayaran->bulan,$iduser);

		$data['viewpost'] = "pbt/cetak_bil";
		$this->load->view('pbt/layout', $data);
	}

	public function muatnaik(){	
		$data['nav'] = 3;
		if($this->input->post('btn_upload')){
			$config['upload_path'] = './upload/';
			$config['allowed_types'] = 'csv';
			$config['max_size']	= '100';
			$config['overwrite'] = FALSE;

			$this->load->library('upload', $config);

			if ( ! $this->upload->do_upload()){
				// Error
				// $error = array('error' => $this->upload->display_errors());
				// $this->load->view('upload_form', $error);
				$data['status'] =  '<div class="alert alert-error">'.$this->upload->display_errors().'</div>';
			}else{
				// Berjaya
				$upload_data = $this->upload->data();
				$this->load->library('csvreader');
				$file_nama = $upload_data['file_name'];
				$results = $this->csvreader->parse_file('./upload/'.$file_nama);
				
				$error = array(); 
				foreach($results as $result){
			
				/////code convert apa2 date dalam csv ke format ymd//////
				$source = ($result['tarikh']);
			        //echo $source;
				$date = $source;
				//$date2 = strtotime(str_replace('.','/',$date));
				$date2 = strtotime(str_replace('/','-',$date));
				$date3 = date('Y-m-d',$date2);
				//echo $date3;				
				/////////////////////////////////////////////////////////////////
					if($this->Bayaran_resit_model->search_bayaran_resit($result['no_bil']) != FALSE){
						$bayaran1 = $this->Bayaran_resit_model->search_bayaran_resit($result['no_bil']);
						if($bayaran1->id != ''){
							if($bayaran1->resit_pbt != ''){
								$error[] = '<div class="alert alert-warning">No bil '.$result['no_bil'].' telah dimuatnaik.</div>';
								// $data['form1_errors'] = '<div class="alert alert-warning">Katalaluan baru tidak sama</div>';
							}else{
								
								///try buat tambah 40peratus lagi untuk pbt////////////////////////////////////////
								$topup = $this->Bayaran_resit_model->topup_bayaran_resit($result['no_bil']);
								$declare_hotel = $topup->jumlah;
								$bayaran_60 = ($result['jumlah']);
								$bayaran_40 = $declare_hotel*40/100;
								$total_100 = $bayaran_60 + $bayaran_40;
								/////////////////////////////TRY BUAT NO RESIT BANYAK KALI BUAT boleh bayar////////////////////
								//////////formula untuk upload jika data bayaran adalah 60% dari pbt//////////////////////////
								//$declare_100 = ($result['jumlah'])/60*100;
								//$sum_40 = $declare_100*40/100;
								//$sum_60 = ($result['jumlah']);
								//$sum_100 = $sum_40 + $sum_60;
								/////////////////////////////////////////////////////////////////////////////////////////////
								$bayaran_total = ($result['jumlah']);
								/////////////////////////////////////////////////////////////////////////////////////////
								$bil = $this->Bayaran_bulan_model->detail_bayaran_bulan($bayaran1->id_bayaran_bulan);
								// $data['status'] = $bil->id;/////////////////////////////////////////////////////////
								////////////////////////////////sum byaran yang telah dibuat/////////////////////////////
								$total = $this->Bayaran_resit_model->jumlah_telah_bayar($bayaran1->id_bayaran_bulan);
								$total1 =  $total->total;
								//$byr_total = $total1 + $sum_100;
								////////////////////////////////////////////////////////////////////////////////////////
								if($this->Takwin_model->check_bayaran($bil->bulan,$bil->tahun) == FALSE){
									
										$form_data = array(
										'tarikh_bayaran'=>$date3,
										'bayaran'=>$bayaran_total,
										'status_bayaran'=>('semasa'),
										'resit_pbt'=>($result['no_resit_pbt']),
										'status'=>('baru'),
										'status_resit'=>('4')
										
									);
									$this->Bayaran_resit_model->update_bayaran_resit($form_data,$result['no_bil']);
								}else{
									$takwin = $this->Takwin_model->check_bayaran($bil->bulan,$bil->tahun);
									if($takwin->tarikh_hotel >=$date3){
										$form_data = array(
											'tarikh_bayaran'=>$date3,
											'bayaran'=>$bayaran_total,
											'status_bayaran'=>('semasa'),
											'resit_pbt'=>($result['no_resit_pbt']),
											'status'=>('baru'),
											'status_resit'=>('4')
											
										);
										$this->Bayaran_resit_model->update_bayaran_resit($form_data,$result['no_bil']);
									}else{

									
									//////////////////////////////////////////////////////////////////////

										$form_data = array(
											'tarikh_bayaran'=>$date3,
											'bayaran'=>$bayaran_total,
											'status_bayaran'=>('tunggak'),
											'resit_pbt'=>($result['no_resit_pbt']),
											'status'=>('baru'),
											'status_resit'=>('4')
										
										);
										$this->Bayaran_resit_model->update_bayaran_resit($form_data,$result['no_bil']);
									}
								}
							}
						}
					}
				}
				$count = count($error);
				if($count > 0){
					$data['error'] = $error;
				}
				$data['status'] = '<div class="alert alert-success">Muat naik berjaya</div>';
			}
		}
		$data['viewpost'] = "pbt/upload_file";
		$this->load->view('pbt/layout', $data);
	}

	private function set_upload_options(){   
		$config = array();
		$config['upload_path'] = './upload/';
		$config['allowed_types'] = 'csv';
		$config['max_size']      = '0';
		$config['overwrite']     = FALSE;
		return $config;
	}
	
	public function senarai_pembayaran_negeri(){
		$data['nav'] = 6;
		$current_year = date("Y");
		if($this->input->post('btn_cari')){
			$current_year = $this->input->post('tahun', TRUE);
		}
		$data['tahun'] = $current_year;
		$data['items'] = $this->Bayaran_bulan_model->list_sum_cajwarisan_pbt($current_year);
		$data['sum_terimaan'] = $this->Bayaran_bulan_model->list_sum_cajwarisan_total($current_year);
		// $data['hasils'] = $this->Kunci_kn_model->list_resit_kn($current_year);
		
		// $items = $this->Bayaran_bulan_model->laporan_individu_hotel($id_hotel, $tahun);
		$data['viewpost'] = "pbt/senarai_pembayaran_negeri";
		$this->load->view('pbt/layout', $data);
	}
	
	// Profile user.. untun tukar katalaluan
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
				if($this->User_model->check_old_psw($old_psw,$id_user) == FALSE){
					$data['form1_errors'] = '<div class="alert alert-warning">Katalaluan lama tidak sama</div>';
				}else{
					$cpsw = $this->input->post('psw', TRUE);
					$cpsw1 = $this->input->post('psw1', TRUE);
					if($cpsw == $cpsw1){
						$psw = sha1($this->input->post('psw', TRUE));
						$form_data = array(
							'katalaluan'=>($psw)
						);
						if($this->User_model->ubahsuai_user($form_data,$id_user) == TRUE){	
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
		$data['viewpost'] = "pbt/ubahsuai_katalaluan";
		$this->load->view('pbt/layout', $data);
	}

	public function cetak_kunci_kn(){
		$data['nav'] = 5;
		$id_pbt = $this->session->userdata('id_pbt');
		
		//////untuk create no bil bila pbt kunci ke kerajaan negeri///////////////////////////
			$senarai_pbt = $this->Kunci_kn_model->list_pbt($id_pbt);
			$nama_pbt = $senarai_pbt->nama_jabatan;
			$nama_singkat = $senarai_pbt->nama_singkat;
			$year = date("Y");
			$month = date("m");
			$count_resit = $this->Bayaran_resit_model->count_bil_kn_bayaran_pbt($id_pbt);
			$bil_resit = $count_resit->total;
			$run_num = $bil_resit+1;
			$no_bil = $nama_singkat.$year.$month.$run_num;
			////////////////////////////////////////////////////////////////////////////////////
			$data['bil'] = $no_bil;
		$data['tahuns'] = $this->Hotel_model->cbx_tahuns();
		$data['pbt'] = $this->Jabatan_model->detail_jabatan($id_pbt);
		$data['viewpost'] = "pbt/kunci_resit_kerajaan_negeri";
		$this->load->view('pbt/layout', $data);
	}

		public function cetak_kunci_kn_rev(){
		$data['nav'] = 20;
		$id_pbt = $this->session->userdata('id_pbt');
		
		//////untuk create no bil bila pbt kunci ke kerajaan negeri///////////////////////////
			$senarai_pbt = $this->Kunci_kn_model->list_pbt($id_pbt);
			$nama_pbt = $senarai_pbt->nama_jabatan;
			$nama_singkat = $senarai_pbt->nama_singkat;
			$year = date("Y");
			$month = date("m");
			$count_resit = $this->Bayaran_resit_model->count_bil_kn_bayaran_pbt($id_pbt);
			$bil_resit = $count_resit->total;
			$run_num = $bil_resit+1;
			$no_bil = $nama_singkat.$year.$month.$run_num;
			////////////////////////////////////////////////////////////////////////////////////
			$data['bil'] = $no_bil;
		$data['tahuns'] = $this->Hotel_model->cbx_tahuns();
		$data['pbt'] = $this->Jabatan_model->detail_jabatan($id_pbt);
		$data['viewpost'] = "pbt/kunci_resit_kerajaan_negeri_rev";
		$this->load->view('pbt/layout', $data);
	}



	// Untuk keluarkan value jumlah 
	
	function sum_pecahan_kn_rev($tahun,$bulan){
		$lastday = date('t',strtotime($bulan));
		$dash = '-';
		
		$datelast = $tahun.$dash.$bulan.$dash.$lastday;
		$datefirst = $tahun.$dash.$bulan.$dash.'01';
		
		if($this->input->is_ajax_request()){
			echo json_encode($this->Bayaran_bulan_model->sum_pecahan_rev($datefirst,$datelast));
		}	}
	

		// Untuk keluarkan value jumlah 
	function sum_pecahan_kn($tahun,$bulan){
		if($this->input->is_ajax_request()){
			echo json_encode($this->Bayaran_bulan_model->sum_pecahan($tahun,$bulan));
		}
	}



	function add_kunci_kn(){
		if($this->input->is_ajax_request()){
			$jumlah = 0;
			$tahun_val = $this->input->post('tahun_val', TRUE);
			$bulan_val = $this->input->post('bulan_val', TRUE);
			$bayar_val = $this->input->post('resit_bulanan', TRUE);
			$bayaran_bulanan_val = $this->input->post('bayaran_bulanan', TRUE);
			// $jumlah = $this->input->post('jum_bayaran_total', TRUE);
			$nTahun = count($tahun_val);
			// for($i=0; $i < $nTahun; $i++){
				// $jumlah = $jumlah + $bayar_val[$i];
			// }
			$pbt_user = $this->session->userdata('nama_user');
			$pbt_ic = $this->session->userdata('noic');
			$pbt_iduser = $this->session->userdata('iduser');
			$id_pbt = $this->session->userdata('id_pbt');
			$now = DATE("d-m-Y H:i:s",date_default_timezone_set("Asia/Kuala_Lumpur"));
			$now2 = date("Y-m-d");
			$now3 = date("d-m-Y");

			//////untuk create no bil bila pbt kunci ke kerajaan negeri///////////////////////////
			$senarai_pbt = $this->Kunci_kn_model->list_pbt($id_pbt);
			$nama_pbt = $senarai_pbt->nama_jabatan;
			$nama_singkat = $senarai_pbt->nama_singkat;
			$year = date("Y");
			$month = date("m");
			$count_resit = $this->Bayaran_resit_model->count_bil_kn_bayaran_pbt($id_pbt);
			$bil_resit = $count_resit->total;
			$run_num = $bil_resit+1;
			$no_bil = $nama_singkat.$year.$month.$run_num;
			////////////////////////////////////////////////////////////////////////////////////
			

			$jumlah_60 = $this->input->post('jum_bayaran_total');
			$form_data = array(
				'tahun'=>$this->input->post('tahun_vals', TRUE),
				'tarikh_kunci'=>$now2,
				'status'=>('baru'),
				'id_pbt'=>($id_pbt),
				'jumlah_60'=>$this->input->post('jum_bayaran_total', TRUE),
				
			);
			$id_kunci_kn_pbt = $this->Kunci_kn_model->add_kunci_kn_pbt($form_data);
			$jumlah = 0;
				for($i=0; $i < $nTahun; $i++){
						if($bulan_val[$i] != ''){
							// $jumlah = $jumlah + $bayaran_bulanan_val[$i];
					$status_kn = $this->Kn_bayaran_model->add_kunci_kn_bulan_pbt($tahun_val[$i],$bulan_val[$i],$bayar_val[$i],$id_pbt,$id_kunci_kn_pbt,$pbt_user,$pbt_ic,$pbt_iduser,$no_bil);
						$this->Kn_bayaran_model->update_kunci_kn_bulan_pbt($tahun_val[$i],$bulan_val[$i],$id_pbt,$id_kunci_kn_pbt);
						
						}
						
					}
					
			if($status_kn == 0){
				echo json_encode('Kunci resit kerajaan negeri tidak berjaya');
			}else{
				echo json_encode('Kunci resit kerajaan negeri berjaya');
				
				$senarai_ukt = $this->Kunci_kn_model->list_ukt();
				$senarai_pbt = $this->Kunci_kn_model->list_pbt($id_pbt);
				$nama_pbt = $senarai_pbt->nama_jabatan;
				$nama_singkat = $senarai_pbt->nama_singkat;
												
				foreach($senarai_ukt as $ukt){

				$nama = $ukt->nama;
				$emel = $ukt->emel;			
				$this->send_mail2($nama_pbt,$now3,$jumlah_60,$nama,$emel,$nama_singkat);
				}			


			}
		}else{
			echo json_encode('Sila pastikan url yang betul');
		}
	}


	function add_kunci_kn_rev(){
		if($this->input->is_ajax_request()){
			$jumlah = 0;
			$tahun_val = $this->input->post('tahun_val', TRUE);
			$bulan_val = $this->input->post('bulan_val', TRUE);
			$bayar_val = $this->input->post('resit_bulanan', TRUE);
			$bayaran_bulanan_val = $this->input->post('bayaran_bulanan', TRUE);
			// $jumlah = $this->input->post('jum_bayaran_total', TRUE);
			$nTahun = count($tahun_val);
			// for($i=0; $i < $nTahun; $i++){
				// $jumlah = $jumlah + $bayar_val[$i];
			// }
			$pbt_user = $this->session->userdata('nama_user');
			$pbt_ic = $this->session->userdata('noic');
			$pbt_iduser = $this->session->userdata('iduser');
			$id_pbt = $this->session->userdata('id_pbt');
			$now = DATE("d-m-Y H:i:s",date_default_timezone_set("Asia/Kuala_Lumpur"));
			$now2 = date("Y-m-d");
			$now3 = date("d-m-Y");

			//////untuk create no bil bila pbt kunci ke kerajaan negeri///////////////////////////
			$senarai_pbt = $this->Kunci_kn_model->list_pbt($id_pbt);
			$nama_pbt = $senarai_pbt->nama_jabatan;
			$nama_singkat = $senarai_pbt->nama_singkat;
			$year = date("Y");
			$month = date("m");
			$count_resit = $this->Bayaran_resit_model->count_bil_kn_bayaran_pbt($id_pbt);
			$bil_resit = $count_resit->total;
			$run_num = $bil_resit+1;
			$no_bil = $nama_singkat.$year.$month.$run_num;
			////////////////////////////////////////////////////////////////////////////////////
			

			$jumlah_60 = $this->input->post('jum_bayaran_total');
			$form_data = array(
				'tahun'=>$this->input->post('tahun_vals', TRUE),
				'tarikh_kunci'=>$now2,
				'status'=>('baru'),
				'id_pbt'=>($id_pbt),
				'jumlah_60'=>$this->input->post('jum_bayaran_total', TRUE),
				
			);
			$id_kunci_kn_pbt = $this->Kunci_kn_model->add_kunci_kn_pbt($form_data);
			$jumlah = 0;
				for($i=0; $i < $nTahun; $i++){
						if($bulan_val[$i] != ''){
							// $jumlah = $jumlah + $bayaran_bulanan_val[$i];
					//$status_kn = $this->Kn_bayaran_model->add_kunci_kn_bulan_pbt($tahun_val[$i],$bulan_val[$i],$bayar_val[$i],$id_pbt,$id_kunci_kn_pbt,$pbt_user,$pbt_ic,$pbt_iduser,$no_bil);
						$this->Kn_bayaran_model->update_kunci_kn_bulan_pbt_rev($tahun_val[$i],$bulan_val[$i],$id_pbt,$id_kunci_kn_pbt);
						
						}
						
					}

			$count_kunci = $this->Bayaran_resit_model->count_bil_kn_lock($id_kunci_kn_pbt);
			echo $count_kunci_f = count($count_kunci->id);
			
			foreach($count_kunci as $cnt){
				echo $cnt->tahun;
				$tahun=$cnt->tahun;
				$bulan=$cnt->bulan;
				$jumlah=$cnt->jumlah;
				$status_kn = $this->Kn_bayaran_model->add_kunci_kn_bulan_pbt_rev($tahun,$bulan,$jumlah,$id_pbt,$id_kunci_kn_pbt,$pbt_user,$pbt_ic,$pbt_iduser,$no_bil);
				//if($this->Kn_bayaran_model->add_kunci_kn_bulan_pbt($tahun,$bulan,$jumlah,$id_pbt,$id_kunci_kn_pbt,$pbt_user,$pbt_ic,$pbt_iduser,$no_bil) == true){
					//echo 'hai';
				//echo json_encode('Kunci resit kerajaan negeri tidak berjaya');	
				//}else{
				//echo json_encode('Kunci resit kerajaan negeri berjaya');	
				//}
			}		
			





					
			if($status_kn >= 1){
				$senarai_ukt = $this->Kunci_kn_model->list_ukt();
				$senarai_pbt = $this->Kunci_kn_model->list_pbt($id_pbt);
				$nama_pbt = $senarai_pbt->nama_jabatan;
				$nama_singkat = $senarai_pbt->nama_singkat;
												
				foreach($senarai_ukt as $ukt){

				$nama = $ukt->nama;
				$emel = $ukt->emel;			
				$this->send_mail2($nama_pbt,$now3,$jumlah_60,$nama,$emel,$nama_singkat);
				}			
			}



		}else{
			echo json_encode('Sila pastikan url yang betul');
		}
	}


	function send_mail2($nama_pbt,$now3,$jumlah_60,$nama,$emel,$nama_singkat) {
		
	$config = Array(
			
	'protocol' => 'smtp',
			
	'smtp_host' => 'smtp.melaka.gov.my',
			
	'smtp_user' => 'cajwarisan_admin@melaka.gov.my',
				
	'smtp_pass' => 'C4jabcd###12',
				
	'smtp_port' => '587',
	'smtp_crypto'=>'tls',
				
	'mailtype' => 'html',
		);
		 
		//load email library
		$this->load->library('email', $config);
		
	$this->email->set_newline("\r\n");
		 
		//set email information and content
		$this->email->from('cajwarisan_admin@melaka.gov.my');
		$this->email->to($emel);
		 
		$this->email->subject('Maklumat Kunci 60 Peratus');
		// $this->email->message('Terima kasih');
		$data['nama_pbt'] = $nama_pbt;
		$data['nama_ukt'] = $nama;
		$data['tarikh'] = $now3;
		$data['jumlah_60'] = $jumlah_60;
		$data['nama_singkat'] = $nama_singkat;
		$this->email->message($this->load->view('main/notifikasi_kunci.php', $data, TRUE));
		 
		if($this->email->send()){
			return TRUE;
		}else{
			return FALSE;
			// show_error($this->email->print_debugger());
		}
	}	





	// Laporan 
	public function laporan_hotel(){
		$data['nav'] = 4;
		$id_pbt = $this->session->userdata('id_pbt');
		$current_year = date("Y");
		$year1 = $this->input->post('tahun', TRUE);
		if(empty($year1)){
		$year = $current_year;
		}else{
		$year = $this->input->post('tahun', TRUE);
		}
		
		$thn = $this->input->post('tahun', TRUE);
		$data['hotels'] = $this->Hotel_model->cbx_pengusaha_pbt($id_pbt,$year);
		$data['tahuns'] = $this->Hotel_model->cbx_tahuns();

		$year = $this->input->post('tahun', TRUE);
		if($this->input->post('btn_carian')){
			$this->load->helper(array('form'));
			$this->form_validation->set_error_delimiters('<span class="alert alert-error">', '</span>');
			$this->form_validation->set_rules('hotel','hotel', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('tahun','tahun', 'trim|required', 'xss_clean');
			if ($this->form_validation->run()){
				$current_year = $this->input->post('tahun', TRUE);
				$id_hotel = $this->input->post('hotel', TRUE);
				$data['id_hotel'] = $id_hotel;

				$data['detail_hotel'] = $this->Hotel_model->search_hotel_pbt();
				// $data['bils'] = $this->Bayaran_bulan_model->list_bayaran_pbt($current_year,$id_hotel);
				// $data['items'] = $this->Bayaran_bulan_model->list_bayaran_user($current_year, $id_hotel);
				$data['items'] = $this->Bayaran_bulan_model->laporan_individu_hotel($id_hotel, $current_year);
				$data['b_null'] = $this->Bayaran_bulan_model->b_null($id_hotel, $thn);
				$data['status'] = $this->Bayaran_bulan_model->status_resit();
				$data['kemaskini'] = $this->Bayaran_bulan_model->kemaskini_resit();
			}else{
				$data['form1_errors'] = validation_errors();
			}
		}
		// $data['takwins'] = $this->Takwin_model->query_takwin_tahun($current_year);
		$data['tahun'] = $year;
		$data['viewpost'] = "pbt/laporan_hotel";
		$this->load->view('pbt/layout', $data);
	}


	public function senarai_enampuluh(){
		$data['nav'] = 4;
		$id_pbt = $this->session->userdata('id_pbt');
		$current_year = date("Y");
		$data['bulan'] = $this->Hotel_model->cbx_bulan();
		$data['tahuns'] = $this->Hotel_model->cbx_tahun();		
		
		if($this->input->post('btn_carian')){
			$this->load->helper(array('form'));
			$this->form_validation->set_error_delimiters('<span class="alert alert-error">', '</span>');
			$this->form_validation->set_rules('bulan','bulan', 'trim|required', 'xss_clean');
			$this->form_validation->set_rules('tahun','tahun', 'trim|required', 'xss_clean');
			if ($this->form_validation->run()){
				$current_year = $this->input->post('tahun', TRUE);
				$id_hotel = $this->input->post('hotel', TRUE);
				$id_bulan = $this->input->post('bulan', TRUE);
				$id_tahun = $this->input->post('tahun', TRUE);
				$data['bulan1'] = $this->input->post('bulan', TRUE);
				$data['tahun1'] = $this->input->post('tahun', TRUE);
				$data['id_pbt1'] = $id_pbt;
				$data['id_hotel'] = $id_hotel;
				$data['detail_hotel'] = $this->Hotel_model->search_hotel_pbt();
				// $data['bils'] = $this->Bayaran_bulan_model->list_bayaran_pbt($current_year,$id_hotel);
				// $data['items'] = $this->Bayaran_bulan_model->list_bayaran_user($current_year, $id_hotel);
				$data['items'] = $this->Bayaran_bulan_model->laporan_senarai_enampuluh($id_bulan, $current_year, $id_pbt);
				//$data['status'] = $this->Bayaran_bulan_model->status_resit();
				//$data['kemaskini'] = $this->Bayaran_bulan_model->kemaskini_resit();
			}else{
				$data['form1_errors'] = validation_errors();
			}
		}
		// $data['takwins'] = $this->Takwin_model->query_takwin_tahun($current_year);
		//$data['tahun'] = $current_year;
		$data['viewpost'] = "pbt/senarai_enampuluh";
		$this->load->view('pbt/layout', $data);
	}


	public function export_listenampuluh($bulan1,$tahun1,$id_pbt1){
				//$current_year = $this->input->post('tahun', TRUE);
				$data['bulan1'] = $this->input->post('bulan', TRUE);
				$data['tahun1'] = $this->input->post('tahun', TRUE);
				$data['id_pbt1'] = $id_pbt1;
				$data['pbt'] = $this->Jabatan_model->detail_jabatan($id_pbt1);
				$data['items'] = $this->Bayaran_bulan_model->export_listenampuluh($bulan1,$tahun1,$id_pbt1);
		$this->load->view('pbt/excel_listenampuluh', $data);
	}

	

	public function laporan_isytihar_hotel(){
		$data['nav'] = 4;
		if($this->input->post('btn_carian')){
			$id_pbt = $this->session->userdata('id_pbt');
			$tahun = $this->input->post('tahun', TRUE);
			$data['tahun'] = $tahun;

			$data['items'] = $this->Bayaran_resit_model->laporan_isytihar_hotel_by_pbt($id_pbt,$tahun);
		}

		$data['tahuns'] = $this->Hotel_model->cbx_tahuns();
		$data['viewpost'] = "pbt/laporan_isytihar_hotel";
		$this->load->view('pbt/layout', $data);
	}

	public function laporan_tunggakan_hotel(){
		$data['nav'] = 4;
		if($this->input->post('btn_carian')){
			$id_pbt = $this->session->userdata('id_pbt');
			$tahun = $this->input->post('tahun', TRUE);
			$data['tahun'] = $tahun;
			$data['items'] = $this->Bayaran_resit_model->laporan_tunggakan_hotel($id_pbt,$tahun);
			
		}
		$data['tahuns'] = $this->Hotel_model->cbx_tahuns();
		$data['viewpost'] = "pbt/laporan_tunggakan_hotel";
		$this->load->view('pbt/layout', $data);
	}

	public function export_pdf_laporan_hotel($id_hotel,$tahun){		
		$this->load->library('pdf');
		
		$this->pdf->AddPage('L', 'A4');
		$this->pdf->SetMargins(10, 10, 10);
		$this->pdf->SetHeaderMargin(10);
		$this->pdf->SetFooterMargin(7);
		
		$num = 1;
		$id_pbt = $this->session->userdata('id_pbt');
		$current_year = date("Y");
		$query['hotels'] = $this->Hotel_model->cbx_pengusaha_pbt($id_pbt,$tahun);

		$items = $this->Bayaran_bulan_model->laporan_individu_hotel($id_hotel, $tahun);

		$hotel_details = $this->Bayaran_bulan_model->hotel_details($id_hotel);
			$query['data1'] = $this->Bayaran_bulan_model->hotel_details($id_hotel);
			$query['detail_tahun'] = $tahun;
			$query['hotel'] = $id_hotel;
			$query['items'] = $this->Bayaran_bulan_model->laporan_individu_hotel($id_hotel, $tahun);
			$query['status'] = $this->Bayaran_bulan_model->status_resit();
			$query['kemaskini'] = $this->Bayaran_bulan_model->kemaskini_resit();

			$html = $this->load->view("pbt/export_pdf_view",$query,TRUE);
			

			
		$this->pdf->SetFont('times', '', 12);
			
		
		$this->pdf->writeHTML($html, true, false, false, false, '');
		

		$this->pdf->Output('laporan_individu_hotel.pdf', 'I');
	}




	public function export_excel_laporan_hotel($id_hotel,$tahun){
			$query['data1'] = $this->Bayaran_bulan_model->hotel_details($id_hotel);
			$query['detail_tahun'] = $tahun;
			$query['hotel'] = $id_hotel;
			$query['items'] = $this->Bayaran_bulan_model->laporan_individu_hotel($id_hotel, $tahun);
			$query['status'] = $this->Bayaran_bulan_model->status_resit();
			$query['kemaskini'] = $this->Bayaran_bulan_model->kemaskini_resit();

		$this->load->view('pbt/excel_laporan_hotel', $query);
	}


	public function export_excel_laporan_tunggakan($tahun){
			$id_pbt = $this->session->userdata('id_pbt');
			$query['tahun'] = $tahun;
			$query['items'] = $this->Bayaran_resit_model->laporan_tunggakan_hotel($id_pbt,$tahun);
			$this->load->view('pbt/laporan_tunggakan_hotel_excel', $query);
	}



	public function export_pdf_laporan_tunggakan($tahun){		
		$this->load->library('pdf');
		
		$this->pdf->AddPage('L', 'A4');
		$this->pdf->SetMargins(10, 10, 10);
		$this->pdf->SetHeaderMargin(15);
		$this->pdf->SetFooterMargin(20);
		
		$id_pbt = $this->session->userdata('id_pbt');
			$query['tahun'] = $tahun;
			$query['items'] = $this->Bayaran_resit_model->laporan_tunggakan_hotel($id_pbt,$tahun);
			//$this->load->view('pbt/laporan_tunggakan_hotel_excel', $query);

      $path = __DIR__ ."assets/img/melakalogo.png";
      
      
      
			$html = $this->load->view("pbt/laporan_tunggakan_hotel_pdf",$query,TRUE);
			

			
		$this->pdf->SetFont('times', '', 12);
			
		
		$this->pdf->writeHTML($html, true, false, false, false, '');
		

		$this->pdf->Output('laporan_individu_hotel.pdf', 'I');
	}


	public function export_excel_senarai_hotel(){
	$id_pbt = $this->Hotel_model->senarai_pbt();
	$nama_pbt = $id_pbt->nama_jabatan;
	$query['nama_pbt'] = $nama_pbt;
	$query['date'] = date("d-m-Y");
	$query['items'] = $this->Hotel_model->paging_pengusaha_pbt2();
	$this->load->view('pbt/export_excel_senarai_hotel', $query);
	}

	public function export_excel_senarai_hotel_aktif(){
	$id_pbt = $this->Hotel_model->senarai_pbt();
	$nama_pbt = $id_pbt->nama_jabatan;
	$query['nama_pbt'] = $nama_pbt;
	$query['date'] = date("d-m-Y");
	$query['items'] = $this->Hotel_model->paging_pengusaha_pbt_aktif2();
	$this->load->view('pbt/export_excel_senarai_hotel', $query);
	}
	
	public function export_excel_senarai_hotel_takaktif(){
	$id_pbt = $this->Hotel_model->senarai_pbt();
	$nama_pbt = $id_pbt->nama_jabatan;
	$query['nama_pbt'] = $nama_pbt;
	$query['date'] = date("d-m-Y");
	$query['items'] = $this->Hotel_model->paging_pengusaha_pbt_takaktif2();
	$this->load->view('pbt/export_excel_senarai_hotel', $query);
	}

	public function export_pdf_senarai_hotel(){		
		$this->load->library('pdf');
		
		$this->pdf->AddPage('L', 'A4');
		$this->pdf->SetMargins(5, 5, 5);
		$this->pdf->SetHeaderMargin(10);
		$this->pdf->SetFooterMargin(7);

		$id_pbt = $this->Hotel_model->senarai_pbt();
		$nama_pbt = $id_pbt->nama_jabatan;
		$query['nama_pbt'] = $nama_pbt;
		$query['date'] = date("d-m-Y");
		$query['items'] = $this->Hotel_model->paging_pengusaha_pbt2();
			
		$html = $this->load->view("pbt/export_pdf_senarai_hotel",$query,TRUE);
			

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

		$this->pdf->Output('laporan_senarai_hotel.pdf', 'I');
	}

	public function export_pdf_senarai_hotel_aktif(){		
		$this->load->library('pdf');
		
		$this->pdf->AddPage('L', 'A4');
		$this->pdf->SetMargins(5, 5, 5);
		$this->pdf->SetHeaderMargin(10);
		$this->pdf->SetFooterMargin(7);

		$id_pbt = $this->Hotel_model->senarai_pbt();
		$nama_pbt = $id_pbt->nama_jabatan;
		$query['nama_pbt'] = $nama_pbt;
		$query['date'] = date("d-m-Y");
		$query['items'] = $this->Hotel_model->paging_pengusaha_pbt_aktif2();
			
		$html = $this->load->view("pbt/export_pdf_senarai_hotel_aktif",$query,TRUE);
			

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

		$this->pdf->Output('laporan_senarai_hotel.pdf', 'I');
	}

	public function export_pdf_senarai_hotel_takaktif(){		
		$this->load->library('pdf');
		
		$this->pdf->AddPage('L', 'A4');
		$this->pdf->SetMargins(5, 5, 5);
		$this->pdf->SetHeaderMargin(10);
		$this->pdf->SetFooterMargin(7);

		$id_pbt = $this->Hotel_model->senarai_pbt();
		$nama_pbt = $id_pbt->nama_jabatan;
		$query['nama_pbt'] = $nama_pbt;
		$query['date'] = date("d-m-Y");
		$query['items'] = $this->Hotel_model->paging_pengusaha_pbt_takaktif2();
			
		$html = $this->load->view("pbt/export_pdf_senarai_hotel_takaktif",$query,TRUE);
			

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

		$this->pdf->Output('laporan_senarai_hotel.pdf', 'I');
	}

	public function export_excel_view_senarai_hotel($id_pbt,$id_kunci_kn){
			$id_pbt = $this->session->userdata('id_pbt');
			$query['pbt'] = $this->Jabatan_model->detail_jabatan($id_pbt);
			$query['kunci'] = $this->Kunci_kn_model->detail_senarai_kunci_pbt($id_pbt,$id_kunci_kn);
		$this->load->view('pbt/excel_view_senarai_hotel', $query);
	}
	
	public function laporan_bayaran_hotel(){
		$data['nav'] = 4;
		if($this->input->post('btn_carian')){
			$id_pbt = $this->session->userdata('id_pbt');
			$tahun = $this->input->post('tahun', TRUE);
			$data['tahun'] = $tahun;
			$data['items'] = $this->Bayaran_resit_model->laporan_bil_hotel_by_pbt($id_pbt,$tahun);
		}
		$data['tahuns'] = $this->Hotel_model->cbx_tahuns();
		$data['viewpost'] = "pbt/laporan_bayaran_hotel";
		$this->load->view('pbt/layout', $data);
	}
	public function export_pdf_laporan_bayaran($tahun){
		$id_pbt = $this->session->userdata('id_pbt');
		$items = $this->Bayaran_resit_model->laporan_bil_hotel_by_pbt($id_pbt,$tahun);
		$query['items'] = $this->Bayaran_resit_model->laporan_bil_hotel_by_pbt($id_pbt,$tahun);
		$query['tajuk'] = "Laporan Prestasi Bayaran Hotel Bagi Tahun";
		$query['detail_tahun'] = $tahun;
		$html = $this->load->view("pbt/export_pdf_bayaran",$query,TRUE);

		$this->load->library('pdf');
		$this->pdf->AddPage('L', 'A4');
		//$this->pdf->SetMargins(5, 5, 5);
		$this->pdf->SetHeaderMargin(10);
		$this->pdf->SetFooterMargin(7);
		$tbl = '';
		$tbl .= '<table style="width: 755px;" cellspacing="0">
				<thead>
				<tr nobr="true">
					<th style="border: 1px solid #000000; width: 28px;">Bil</th>
					<th style="border: 1px solid #000000; width: 70px;">Hotel</th>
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
			$tbl .= '<tr nobr="true" >
					<td style="border: 1px solid #000000; width: 28px;">'.$bil.'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.$item->nama_hotel.'</td>
					<td style="border: 1px solid #000000; width: 60px;">'.$item->no_lesen.'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->jan,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->feb,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->mac,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->apr,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->mei,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->jun,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->jul,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->ogo,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->sep,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->okt,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->nov,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->dis,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($jum, 2).'</td>
				</tr>';
			$bil++;
		endforeach;
		
		$total = $j1 + $j2 + $j3 + $j4 + $j5 + $j6 + $j7 + $j8 + $j9 + $j10 + $j11 + $j12;
		$tbl .= '<tr nobr="true">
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
					<td style="border: 1px solid #000000; width: 50px;">ddddwerewr'.number_format($total, 2).'</td>
				</tr>';
		
		$tbl .= '</tbody></table>';
		$this->pdf->SetFont('times', '', 12);
		//$this->pdf->Cell(0,0,"Laporan Bayaran Hotel ",'R',1,'C');
		$this->pdf->writeHTML($html, true, false, false, false, '');
		//$this->pdf->writeHTML($tbl, true, false, false, false, '');
		$this->pdf->Output('laporan_bayaran_hotel.pdf', 'I');
	}
public function export_pdf_laporan_isytihar($tahun){
		$id_pbt = $this->session->userdata('id_pbt');
		$items = $this->Bayaran_resit_model->laporan_isytihar_hotel_by_pbt($id_pbt,$tahun);
		$query['items'] = $this->Bayaran_resit_model->laporan_isytihar_hotel_by_pbt($id_pbt,$tahun);
		$query['tajuk'] = "Laporan Isytihar Bayaran Hotel Bagi Tahun";
		$query['detail_tahun'] = $tahun;
		$html = $this->load->view("pbt/export_pdf_isytihar",$query,TRUE);

		$this->load->library('pdf');
		$this->pdf->AddPage('L', 'A4');
		$this->pdf->SetMargins(5, 5, 5);
		$this->pdf->SetHeaderMargin(10);
		$this->pdf->SetFooterMargin(7);
		$tbl = '';
		$tbl .= '<table style="width: 755px;" cellspacing="0">
				<thead>
				<tr nobr="true">
					<th style="border: 1px solid #000000; width: 28px;">Bil</th>
					<th style="border: 1px solid #000000; width: 70px;">Hotel</th>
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
			$tbl .= '<tr nobr="true" >
					<td style="border: 1px solid #000000; width: 28px;">'.$bil.'</td>
					<td style="border: 1px solid #000000; width: 70px;">'.$item->nama_hotel.'</td>
					<td style="border: 1px solid #000000; width: 60px;">'.$item->no_lesen.'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->jan,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->feb,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->mac,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->apr,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->mei,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->jun,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->jul,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->ogo,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->sep,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->okt,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->nov,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($item->dis,2).'</td>
					<td style="border: 1px solid #000000; width: 50px;">'.number_format($jum, 2).'</td>
				</tr>';
			$bil++;
		endforeach;
		
		$total = $j1 + $j2 + $j3 + $j4 + $j5 + $j6 + $j7 + $j8 + $j9 + $j10 + $j11 + $j12;
		$tbl .= '<tr nobr="true">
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
		//$this->pdf->Cell(0,0,"Laporan Bayaran Hotel ",'R',1,'C');
		$this->pdf->writeHTML($html, true, false, false, false, '');
		//$this->pdf->writeHTML($tbl, true, false, false, false, '');
		$this->pdf->Output('laporan_bayaran_hotel.pdf', 'I');
	}

	public function export_excel_laporan_bayaran($tahun){
		$data['tahun'] = $tahun;
		$id_pbt = $this->session->userdata('id_pbt');
		$data['tajuk'] = "Laporan Prestasi Bayaran Hotel Bagi Tahun";
		$data['items'] = $this->Bayaran_resit_model->laporan_bil_hotel_by_pbt($id_pbt,$tahun);
		$this->load->view('pbt/excel_laporan_bayaran_hotel', $data);
	}
	public function export_excel_laporan_isytihar($tahun){
		$data['tahun'] = $tahun;
		$id_pbt = $this->session->userdata('id_pbt');
		$data['tajuk'] = "Laporan Isytihar Bayaran Hotel Bagi Tahun";
		$data['items'] = $this->Bayaran_resit_model->laporan_isytihar_hotel_by_pbt($id_pbt,$tahun);
		$this->load->view('pbt/excel_laporan_bayaran_hotel', $data);
	}
	
	public function laporan_ringkasan(){
		$id_pbt = $this->session->userdata('id_pbt');
		$data['nav'] = 4;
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
		$data['id_pbt'] = $id_pbt;
		$data['bils'] = $this->Bayaran_bulan_model->laporan_ringkas_bulan($month1,$month2,$current_year);
		$data['pbts'] = $this->Bayaran_bulan_model->laporan_ringkas_pbt($month1,$month2,$current_year);
		$data['kns'] = $this->Kunci_kn_model->laporan_ringkas_kn_edit($month1,$month2,$current_year);
		//$data['kns'] = $this->Kunci_kn_model->laporan_ringkas_kn($current_year);

		$data['tahuns'] = $this->Hotel_model->cbx_tahuns();
		$data['viewpost'] = "pbt/laporan_ringkasan";
		$this->load->view('pbt/layout', $data);
	}
	public function laporan_ringkasan_total(){
		$data['nav'] = 4;
		if($this->input->post('btn_carian')){
			$id_pbt = $this->session->userdata('id_pbt');
			$tahun = $this->input->post('tahun', TRUE);
			$month1 = $this->input->post('bulan1', TRUE);
			$month2 = $this->input->post('bulan2', TRUE);
			$data['tahun'] = $tahun;
			$data['items'] = $this->Bayaran_resit_model->laporan_bil_hotel_pbt_total($id_pbt,$tahun,$month1,$month2);
		}
		$data['viewpost'] = "pbt/laporan_ringkasan_total";
		$this->load->view('pbt/layout', $data);

	}


	public function export_pdf_laporan_ringkasan($tahun,$bulan1,$bulan2){
		$id_pbt = $this->session->userdata('id_pbt');
		$bils = $this->Bayaran_bulan_model->laporan_ringkas_bulan($bulan1,$bulan2,$tahun);
		$pbts = $this->Bayaran_bulan_model->laporan_ringkas_pbt($bulan1,$bulan2,$tahun);
		//$data['kns'] = $this->Kunci_kn_model->laporan_ringkas_kn_edit($month1,$month2,$current_year);
		$kns = $this->Kunci_kn_model->laporan_ringkas_kn_export($bulan1,$bulan2,$tahun);
		$data['nama_bulan'] = $this->Bayaran_bulan_model->nama_bulan();
		$data['tahun'] = $tahun;
		$data['bulan1'] = $bulan1;
		$data['bulan2'] = $bulan2;
		$html = $this->load->view("pbt/export_pdf_ringkasan",$data,TRUE);
		//$kns = $this->Kunci_kn_model->laporan_ringkas_kn($tahun);
		
		$pbt = '';
		if($id_pbt == 1){
			$pbt = 'MBMB';
		}else if($id_pbt == 4){
			$pbt = 'MPJ';
		}else if($id_pbt == 5){
			$pbt = 'MPAG';
		}else{
			$pbt = 'MPHTJ';
		}
		
		$this->load->library('pdf');
		$this->pdf->AddPage('L', 'A4');
		$this->pdf->SetMargins(5, 5, 5);
		$this->pdf->SetHeaderMargin(10);
		$this->pdf->SetFooterMargin(7);
		$tbl = '';
		$tbl .= '<table style="width: 550px;" cellspacing="0">
				<thead>
				<tr nobr="true" >
					<th style="border: 1px solid #000000; width: 400px;"></th>
					<th style="border: 1px solid #000000; width: 150px;">'.$pbt.'</th>
				</tr></thead><tbody>';
		
		$total_bil = 0;
		$mbmb_bil = 0;
		foreach($bils as $bil):
			if($bil->id_pbt == $id_pbt){
				$total_bil = $bil->jumlah;
				$mbmb_bil = $bil->jumlah;
			}
		endforeach;
		
		$total_pbt = 0;
		$mbmb_pbt = 0;
		$total60 = 0;
		$mbmb_hasil = 0;
		
		$total40 = 0;
		foreach($pbts as $pbt):
			if($pbt->id_pbt == $id_pbt){
				$total_pbt = $pbt->jumlah;
				$mbmb_pbt = $pbt->jumlah;
				
				$total60 = $pbt->jumlah * 60/100;
				$mbmb_hasil = $total60;
				
				$total40 = $pbt->jumlah * 40/100;
			}
		endforeach;
		
		$total_kn = 0;
		$mbmb_kn = 0;
		foreach($kns as $kn):
			if($kn->id_pbt == $id_pbt){
				$total_kn = $kn->jumlah;
				$mbmb_kn = $kn->jumlah;
			}
		endforeach;
		
		for($i = 1; $i <= 11; $i++){
	
			switch ($i) {
				case 1:
					$tbl .= '<tr nobr="true" >
						<td style="border: 1px solid #000000; width: 400px;">Jumlah Perlu Dibayar Oleh Hotel</td>
						<td style="border: 1px solid #000000; width: 150px;">'.number_format($total_bil,2).'</td>
					</tr>';
					break;
				case 2:
					$tbl .= '<tr nobr="true" >
						<td style="border: 1px solid #000000; width: 400px;">Jumlah Telah Diterima Oleh PBT</td>
						<td style="border: 1px solid #000000; width: 150px;">'.number_format($total_pbt,2).'</td>
					</tr>';
					break;
				case 3:
					$tbl .= '<tr nobr="true" >
						<td style="border: 1px solid #000000; width: 400px;">Baki Belum Diterima Oleh PBT</td>
						<td style="border: 1px solid #000000; width: 150px;">'.number_format($total_bil - $total_pbt, 2).'</td>
					</tr>';
					break;
				case 4:
					$tbl .= '<tr nobr="true" >
						<td style="border: 1px solid #000000; width: 400px;"></td>
						<td style="border: 1px solid #000000; width: 150px;"></td>
					</tr>';
					break;
				case 5:
					$tbl .= '<tr nobr="true" >
						<td style="border: 1px solid #000000; width: 400px;">Jumlah Telah Diterima Oleh PBT</td>
						<td style="border: 1px solid #000000; width: 150px;">'.number_format($total_pbt,2).'</td>
					</tr>';
					break;
				case 6:
					$tbl .= '<tr nobr="true" >
						<td style="border: 1px solid #000000; width: 400px;">60% Akuan Amanah</td>
						<td style="border: 1px solid #000000; width: 150px;">'.number_format($total60, 2).'</td>
					</tr>';
					break;
				case 7:
					$tbl .= '<tr nobr="true" >
						<td style="border: 1px solid #000000; width: 400px;">40% Hasil PBT</td>
						<td style="border: 1px solid #000000; width: 150px;">'.number_format($total40, 2).'</td>
					</tr>';
					break;
				case 8:
					$tbl .= '<tr nobr="true" >
						<td style="border: 1px solid #000000; width: 400px;"></td>
						<td style="border: 1px solid #000000; width: 150px;"></td>
					</tr>';
					break;
				case 9:
					$tbl .= '<tr nobr="true" >
						<td style="border: 1px solid #000000; width: 400px;">60% Akuan Amanah</td>
						<td style="border: 1px solid #000000; width: 150px;">'.number_format($total60, 2).'</td>
					</tr>';
					break;
				case 10:
					$tbl .= '<tr nobr="true" >
						<td style="border: 1px solid #000000; width: 400px;">Bayaran Yang Telah Dibuat Oleh PBT</td>
						<td style="border: 1px solid #000000; width: 150px;">'.number_format($total_kn,2).'</td>
					</tr>';
					break;
				case 11:
					$tbl .= '<tr nobr="true" >
						<td style="border: 1px solid #000000; width: 400px;">Baki Belum Terima Oleh Kerajaan Negeri</td>
						<td style="border: 1px solid #000000; width: 150px;">'.number_format($mbmb_hasil - $mbmb_kn, 2).'</td>
					</tr>';
					break;
			}
		}
		$tbl .= '</tbody></table>';
		$this->pdf->SetFont('times', '', 12);
		//$this->pdf->Cell(0,0,"Laporan Ringkasan",'R',1,'C');
		$this->pdf->writeHTML($html, true, false, false, false, '');
		$this->pdf->writeHTML($tbl, true, false, false, false, '');
		$this->pdf->Output('laporan_ringkasan.pdf', 'I');
	}
	public function export_excel_laporan_ringkasan($tahun,$bulan1,$bulan2){
		$data['id_pbt'] = $this->session->userdata('id_pbt');
		$data['bils'] = $this->Bayaran_bulan_model->laporan_ringkas_bulan($bulan1,$bulan2,$tahun);
		$data['pbts'] = $this->Bayaran_bulan_model->laporan_ringkas_pbt($bulan1,$bulan2,$tahun);
		$data['nama_bulan'] = $this->Bayaran_bulan_model->nama_bulan();
		$data['tahun'] = $tahun;
		$data['bulan1'] = $bulan1;
		$data['bulan2'] = $bulan2;
		//$kns = $this->Kunci_kn_model->laporan_ringkas_kn_export($bulan1,$bulan2,$tahun);		
		$data['kns'] = $this->Kunci_kn_model->laporan_ringkas_kn_excel($bulan1,$bulan2,$tahun);
		$this->load->view('pbt/excel_laporan_ringkasan', $data);
	}
	
public function laporan_ringkasan_ukt(){
		$data['nav'] = 4;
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
		$data['viewpost'] = "pbt/laporan_ringkasan_ukt_terbaru";
		$this->load->view('pbt/layout', $data);
	}









	public function laporan_ringkasan_pbt(){
		$data['nav'] = 4;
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
		$data['result'] = $this->Bayaran_resit_model->get_laporan_ringkasan_pbt_tahunan();
		$id_jab = $this->session->userdata('id_pbt');
		$data['resultK'] = $this->Jabatan_model->get_jabatan_by_id($id_jab);
		$data['resultK1'] = $this->Jabatan_model->get_jabatan_by_id($id_jab);

		$result1 = array();
		foreach($data['result'] as $row){
			foreach($data['resultK1'] as $rowK1){
				$result1[$row->tahun][$rowK1->id] = $this->Bayaran_bulan_model->get_sum_bayaran_by_tahun_pbt($row->tahun, $rowK1->id);
			}
		}
		$data['result1'] = $result1;

		$resultK2 = array();
		foreach($data['resultK'] as $rowK2){
			$resultK2[$rowK2->id] = $this->Bayaran_bulan_model->get_sum_jumlah_by_pbt($rowK2->id);
		}
		$data['resultK2'] = $resultK2;
		$data['result_kn'] = $this->Kunci_kn_model->get_kunci_kn_by_tahun();
		$data['resultT'] = $this->Bayaran_resit_model->get_bayaran_resit_semasa();

		$result1_v2 = array();
		foreach($data['resultT'] as $rowT){
			foreach($data['resultK1'] as $rowK1){
				$tahun = date("Y", strtotime($rowT->tarikh_bayaran));
				$result1_v2[$tahun][$rowK1->id] = $this->Bayaran_resit_model->get_sum_bayaran_by_tahun_pbt($tahun, $rowK1->id);
			}
		}
		$data['result1_v2'] = $result1_v2;

		$resultK2_v2 = array();
		foreach($data['resultK'] as $rowK2){
			$resultK2_v2[$rowK2->id] = $this->Bayaran_resit_model->get_sum_bayaran_by_pbt($rowK2->id);
		}
		$data['resultK2_v2'] = $resultK2_v2;

		$resultK3 = array();
		foreach($data['resultK'] as $rowK3){
			$resultK3[$rowK3->id] = $this->Bayaran_bulan_model->get_sum_jumlah_by_pbt($rowK3->id);
			$resultK3[$rowK3->id]->bayaran = $this->Bayaran_resit_model->get_sum_bayaran_by_pbt_2($rowK3->id)->bayaran;
		}
		$data['resultK3'] = $resultK3;

		$resultK2_v3 = array();
		foreach($data['resultK'] as $rowK2){
			$resultK2_v3[$rowK2->id] = $this->Bayaran_resit_model->get_sum_bayaran_by_pbt_3($rowK2->id);
		}
		$data['resultK2_v3'] = $resultK2_v3;

		$result1_v3 = array();
		foreach($data['result'] as $row){
			foreach($data['resultK1'] as $rowK1){
				$result1_v3[$row->tahun][$rowK1->id] = $this->Bayaran_resit_model->get_sum_bayaran_by_tahun_pbt_3($row->tahun, $rowK1->id);
			}
		}
		$data['result1_v3'] = $result1_v3;
		$data['result_kn_by_tahun'] = $this->Kunci_kn_model->get_kunci_kn_by_tahun();
		$data['resultT_v2'] = $this->Kunci_kn_model->get_kunci_kn_group_by_tahun();

		$result1_v4 = array();
		foreach($data['resultT_v2'] as $rowT){
			foreach($data['resultK1'] as $rowK1){
				$tahun = date("Y", strtotime($rowT->tarikh_bayar));
				$result1_v4[$tahun][$rowK1->id] = $this->Kn_bayaran_model->get_sum_jumlah_by_tahun_pbt($tahun, $rowK1->id);
			}
		}
		$data['result1_v4'] = $result1_v4;

		$resultK2_v4 = array();
		foreach($data['resultK'] as $rowK2){
			$resultK2_v4[$rowK2->id] = $this->Kn_bayaran_model->get_sum_jumlah_by_pbt($rowK2->id);
		}
		$data['resultK2_v4'] = $resultK2_v4;

		$result1_v5 = array();
		foreach($data['result'] as $row){
			foreach($data['resultK1'] as $rowK1){
				$result1_v5[$row->tahun][$rowK1->id] = $this->Bayaran_bulan_model->get_sum_jumlah_by_tahun_pbt_2($row->tahun, $rowK1->id);
			}
		}
		$data['result1_v5'] = $result1_v5;
		///$data['kns'] = $this->Kunci_kn_model->laporan_ringkas_kn_edit_ukt($month1,$month2,$current_year);
		$data['viewpost'] = "pbt/laporan_ringkasan_pbt";
		$this->load->view('pbt/layout', $data);
	}




	// Pendaftaran hotel 19-3-2014
	public function daftar_user(){
		$data['nav'] = 8;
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
		$this->form_validation->set_rules('emel','emel', 'trim|required|valid_email|xss_clean');
		$this->form_validation->set_rules('kat_hotel','Kategori Hotel','trim|required', 'xss_clean');
		$this->form_validation->set_rules('tarikh_daftar','Tarikh Daftar','trim|required', 'xss_clean');
		$data['deparments'] = $this->Jabatan_model->show_pbt_only2();
		$data['kat_hotel'] = $this->Jabatan_model->kat_hotel();
		$now = DATE("d-m-Y H:i:s",date_default_timezone_set("Asia/Kuala_Lumpur"));
		$now2 = date("Y-m-d");


		if ($this->form_validation->run() == FALSE ){
		}else{
			$katalaluan = $this->random_password(8);
			$password = sha1($katalaluan);
			$email = $this->input->post('emel', TRUE);
			$no_lesen = $this->input->post('no_lesen', TRUE);
			$form_data = array(
				'no_lesen'=>$this->input->post('no_lesen', TRUE),
				'id_pbt'=>$this->input->post('jabatan', TRUE),
				'noic_nosyarikat'=>$this->input->post('no_ic', TRUE),
				'nama_pemegang'=>$this->input->post('nama_pemegang_hotel', TRUE),
				'nama_hotel'=>$this->input->post('nama_hotel', TRUE),
				'alamat_lesen'=>$this->input->post('alamat_lesen', TRUE),
				'alamat_harta'=>$this->input->post('alamat_harta', TRUE),
				'no_telefon'=>$this->input->post('no_telefon', TRUE),
				'kat_hotel'=>$this->input->post('kat_hotel', TRUE),
				'tarikh_daftar_sistem'=>($now2),
				'katalaluan'=>($password),
				'status_hotel'=>(1),
				'emel'=>($email),
				'no_fail'=>'tiada',
				'id_kat_hotel'=>'0',
				'tarikh_tamat'=>'0000-00-00',
				'tarikh_kemaskini'=>'0000-00-00',
				'psw_change'=>'0',
				'bil_bilik'=>'0',
				'tarikh_daftar'=>$this->input->post('tarikh_daftar', TRUE)
			);
			if($this->Hotel_model->daftar_pengusaha($form_data) == TRUE){
				if($this->send_mail1($email,$katalaluan,$no_lesen) == TRUE){
					$data['message'] = '<div class="alert alert-success">Pendaftaran telah berjaya. Sila semak email anda</div>';
				}else{
					$data['message'] = '<div class="alert alert-warning">Pengusaha hotel berjaya didaftar tetapi email tidak dapat dihantar. Sila pastikan email adalah betul.</div>';
				}				
			}else{
				$data['message'] = '<div class="alert alert-error">Pengusaha hotel tidak berjaya didaftar</div>';
			}
		}
		$data['viewpost'] = "pbt/daftar_user";
		$this->load->view('pbt/layout', $data);
	}

	function random_password( $length = 8 ) {
		// $chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*()_-=+;:,.?";
		$chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789!@#$%^&*";
		$password = substr( str_shuffle( $chars ), 0, $length );
		return $password;
	}


function send_mail1($email,$psw,$no_lesen) {
		$config = Array(
			'protocol' => 'smtp',
			'smtp_host' => 'smtp.melaka.gov.my',
			'smtp_user' => 'cajwarisan_admin@melaka.gov.my',
			'smtp_pass' => 'C4jabcd###12',
			'smtp_port' => '587',
			'smtp_crypto'=>'tls',
			'mailtype' => 'html',
		);
		 
		//load email library
		$this->load->library('email', $config);
		$this->email->set_newline("\r\n");
		 
		//set email information and content
		$this->email->from('cajwarisan_admin@melaka.gov.my');
		$this->email->to($email);
		 
		$this->email->subject('Akaun baru sistem caj warisan');
		// $this->email->message('Terima kasih');
		$data['psw'] = $psw;
		$data['username'] = $no_lesen;
		
		$this->email->message($this->load->view('main/email_akaunbaru.php', $data, TRUE));
		 
		if($this->email->send()){
			return TRUE;
		}else{
			return FALSE;
			// show_error($this->email->print_debugger());
		}
	}


function kemaskini_bayaran($id_bayar){
	
		
		$data['message'] = '';
		$data['id_bayar'] = $id_bayar;
		$data['status'] = $this->Bayaran_bulan_model->status_resit_rev();
		$data['bils'] = $this->Bayaran_bulan_model->kemaskini_bayaran($id_bayar);
		$data['prev_bill'] = $this->Bayaran_bulan_model->prev_bayaran($id_bayar);
		///ni kalau tak nak bawak layout////
		$this->load->view('pbt/kemaskini_bayaran', $data);
		//$data['viewpost'] = "pbt/kemaskini_bayaran";
		//$this->load->view('pbt/layout', $data);
	
	}

public function kemaskini_byr($id_bayar){

		//$val1 =preg_replace('/%20/', ' ', $val); 
		echo $status_resit = $this->input->post('status_resit');
		$tahun = $this->input->post('tahun');
		$id_hotel = $this->input->post('id_hotel');
		$id = $this->input->post('b_id');
		$status_bayaran = $this->input->post('status_bayaran');
		$id_user = $this->session->userdata('noic');
		
	
		
		
		
       			$now2 = date("Y-m-d H:i:s");
				$form_data = array(
							'resit'=>$this->input->post('resit'),
							'resit_pbt'=>$this->input->post('resit_pbt'),
							'jum_perlu_bayar'=>$this->input->post('jum_perlu_bayar'),
							'bayaran'=>$this->input->post('bayaran'),
							'tarikh_bayaran' => $this->input->post('tarikh_bayaran'),
							'status_resit' => $this->input->post('status_resit'),
							'catatan' => $this->input->post('catatan'),
							'tarikh_kemaskini'=>($now2),
							'kemaskini_oleh'=>($id_user),
					);	
		$this->Bayaran_resit_model->update_resit($form_data,$id_bayar);

		
		/////jika user batalkan resit////////////////
		if($status_resit == '2'){
			$form_data2 = array(
							'status_bayaran' => $status_resit,
							'kemaskini_oleh'=>($id_user),
							'tarikh_kemaskini'=>($now2),
					);	
		$cnt_row = $this->Bayaran_resit_model->cnt_row_resit($bulan,$tahun,$id_hotel);
		$t_row = $cnt_row->t_row;
		
		

		if($t_row <= '1'){
		$this->Bayaran_resit_model->update_resit_batal2($form_data2,$bulan,$tahun,$id_hotel,$id);

		}else{
		$this->Bayaran_resit_model->update_resit_batal($form_data2,$bulan,$tahun,$id_hotel,$id);	
		
		}

			
		}

	
		/////////////////////////////////////////////////
		
		
		}




function add_bayaran_null($tahun,$id_hotel){
	
		
		$data['message'] = '';
		$data['id_hotel'] = $id_hotel;
		$data['tahun'] = $tahun;
		//$data['bils'] = $this->Bayaran_bulan_model->kemaskini_bayaran($id_bayar);
		//$data['prev_bill'] = $this->Bayaran_bulan_model->prev_bayaran($id_bayar);
		$this->load->view('pbt/add_bayaran_null', $data);
	
	
	}


public function add_byr_null(){



			$config['upload_path'] = './lampiran_bayaran_null/';
			$config['allowed_types'] = 'csv|CSV|xls|XLS|docx|doc|DOC|DOCX|gif|jpg|png|pdf';
			$config['max_size']	= '1000000';
			$config['overwrite'] = FALSE;

			$this->load->library('upload', $config);

			$this->upload->do_upload();
			$upload_data = $this->upload->data();
				
				
		//$val1 =preg_replace('/%20/', ' ', $val); 
		$catatan = $this->input->post('catatan');
		$tahun = $this->input->post('tahun');
		$id_hotel = $this->input->post('id_hotel');
		$file_nama = $upload_data['file_name'];
		$id_user = $this->session->userdata('noic');
		
		if (!$this->upload->do_upload()){
				$file_nama = $this->input->post('no_upload', TRUE);
				}else{
				$file_nama = $upload_data['file_name'];
				}
		//echo $id_bayar;
		
		
       			$now2 = date("Y-m-d H:i:s");
				$form_data = array(
							'catatan'=>$catatan,
							'tahun'=>$tahun,
							'id_hotel'=>$id_hotel,
							'lampiran'=>$file_nama,
							'tarikh_kemaskini' => $now2,
							'kemaskini_oleh' => $id_user,
					);	
		$this->Bayaran_bulan_model->add_bayaran_null($form_data);
	
		//$this->session->set_flashdata('success','Action Completed');
			
		//redirect("pbt/laporan_hotel", "refresh");
		//redirect("pbt/laporan_hotel");
		
	
		/////////////////////////////////////////////////
		
		
		}
	

		//////////////////////////////////////laporan notis tunggakan//////////////////////////////////////////////
		public function senarai_jana_notis($offset = 0){
            if($offset == 0){
                $this->Cron_model->check_search();
               // $_SESSION['total'] = $this->Hotel_model->count_posts();
            }

            $id_pbt = $this->session->userdata('id_pbt');
		    $year = $this->input->post('tahun');
            $nama_hotel = $this->input->post('nama_hotel');


            $data['hotels'] = $this->Cron_model->cbx_pengusaha_pbt($id_pbt,$year1);
		    $data['tahuns'] = $this->Cron_model->cbx_tahuns();
            $data['nav'] = 4;
            //$per_page = 20;
            //$total = $this->Cron_model->count_notis($per_page, $this->uri->segment(3));
            $data['items'] = $this->Cron_model->paging_cetak_notis($year,$nama_hotel);
            $data['items_all'] = $this->Cron_model->paging_cetak_notis_all();
            //$base_url = site_url('cron/senarai_jana_notis/');
            //$config['base_url'] = $base_url;
            //$config['total_rows'] = $total;
            //$config['per_page'] = $per_page;
            //$config['uri_segment'] = '3';
            //$this->pagination->initialize($config);

            $data['viewpost'] = "notis/senarai_jana_notis";
            $this->load->view('pbt/layout', $data);
            //$this->load->view('notis/senarai_cetak_penyata');
        }


		public function ajaxkadar_caj($kat_hotel)
			{
				echo $kadar;
		//$this->User_model->ajaxstok_sedia($perihal_stoajaxstok_kuantitilulusk);
		$data = $this->Hotel_model->ajaxkadar_caj($kat_hotel);
		//echo json_encode($data);
		echo json_encode($data, JSON_PRETTY_PRINT);
		//echo  $data;
				
		}


}