<?php
if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class Hotel extends CI_Controller {
	
	function __construct(){
 		parent::__construct();
		$this->load->library('form_validation');
		$this->load->library('pagination');
		$this->load->model('Jabatan_model');
		$this->load->model('Hotel_model');
		$this->load->helper('security');

		// Baru buat model..
		$this->load->model('Bayaran_harian_model');	
		$this->load->model('Bayaran_bulan_model');
		$this->load->model('Bayaran_resit_model');
		$this->load->model('Takwin_model');
		$this->check_session();
	}
	
	function check_session(){
		if(!$this->session->userdata('jenis')){
		   redirect('main');
		}else{
			if($this->session->userdata('jenis') != 'w4r1s4n'){
				redirect('main');
			}
		}
	}
	
	public function index(){
		$data['nav'] = 1;
		$data['item'] = $this->Hotel_model->detail_berita();
		$data['viewpost'] = "users/main_page";
		$this->load->view('users/layout', $data);
	}

	// Baru tambah.. Untuk kunci bil mengikut hari2..
	public function kunci_kutipan_baru(){

		/////untuk load controller lain///////////////////////////
		$this->load->library('../controllers/api_mywarisan');

		////code untuk buang 0 kat depan bulan. contoh 01,02,03//////////////
		///Use j instead of d and n instead of m://///////

		//////////////$today_mem = date("j.n"); /////////////////
		$data['nav'] = 2;
		$p_year = $this->input->post('tahun', TRUE);
		if(!$p_year) $p_year = date('Y');  //////////tambah 06012025 untuk papar default kadar caj hotel terkini
		$p_bulan = $this->input->post('bulan', TRUE);
		if(!$p_bulan) $p_bulan = 1;  ///////////tambah 06012025 untuk papar default kadar caj hotel terkini
		if($p_bulan == '11' || $p_bulan == '12'){
		$tarikh_caj_semasa = $p_year.'-'.$p_bulan.'-'.'01';   
		}else{
		$tarikh_caj_semasa = $p_year.'-'.$p_bulan.'-'.'01';  //betulkan sikit dari asal 06012025 untuk papar default kadar caj hotel terkini
		}
		
		$current_year = date("Y");
		$current_month = date("m");
		
		////ni kalau tak ada 0 kat depan $current_month = date("n");////////////////////////

		if($p_year != ''){
			$current_year = $p_year;
		}
		if($p_bulan != ''){
			$current_month = $p_bulan;
		}
		
		$iduser = $this->session->userdata('iduser');
		$data['bilik'] = $this->Bayaran_harian_model->bilik($current_year,$current_month,$iduser);
		$data['tahuns'] = $this->Hotel_model->cbx_tahuns();
		$data['p_year'] = $current_year;
		
		$data['tarikh_caj'] = $this->Hotel_model->tarikh_caj();
		$data['tarikh_caj_semasa'] = $tarikh_caj_semasa;
		$t_caj = $this->Hotel_model->tarikh_caj();
		$t_caj_f = $t_caj->tarikh_kuatkuasa;
	
		echo $k_caj = $this->Hotel_model->kadar_caj_hotel($iduser);
		
		//print_r ($t_caj);
		//echo $tarikh_caj_semasa;  //echo tarikh caj semasa
		if($tarikh_caj_semasa >= $t_caj_f){
			$f_caj=$k_caj->kadar_caj;
			$data['kadar_caj'] = $f_caj;
		}else{
			$f_caj="2.00";
			$data['kadar_caj'] = "2.00";
		}


		if($this->input->post('btn_export_csv')){
			$data['bulan'] = $current_month;
			$data['tahun'] = $current_year;
			$num = cal_days_in_month(CAL_GREGORIAN, $current_month, $current_year);
			$data['days'] = $num;
			$data['items'] = $this->Bayaran_harian_model->carian_isytihar_bil($current_year,$current_month,$iduser);
			$this->load->view('users/export_kunci_bil', $data);
		}else{
			if($this->input->post('btn_cari')){
				$p_year = $this->input->post('tahun', TRUE);
				$p_bulan = $this->input->post('bulan', TRUE);
				if($p_year != ''){
					$current_year = $p_year;
				}
				if($p_bulan != ''){
					$current_month = $p_bulan;
				}
			}
			
			if($this->input->post('btn_simpan')){
				
				$p_year1 = $this->input->post('tahun1', TRUE);
				$p_bulan1 = $this->input->post('bulan1', TRUE);
				
				$current_year = $p_year1;
				$current_month = $p_bulan1;
				
				$error = 0;
				$a = $this->input->post('a', TRUE); // bilik
				$b = $this->input->post('b', TRUE); // bilik disewa
				$tarikh = $this->input->post('tarikh', TRUE); // bilik disewa
				$c = $this->input->post('c', TRUE); // in house
				$d = $this->input->post('d', TRUE); // compli
				$e = $this->input->post('e', TRUE); // jumlah bilik disewa
				$g = $this->input->post('g', TRUE); // jumlah caj warisan
				$m = $this->input->post('m', TRUE); // jumlah caj warisan
				$bil = $this->input->post('bil', TRUE); // bilik
				$n_A = count($a);
				
				if($this->Bayaran_bulan_model->chk_kuncibil_byhotel($current_month,$current_year,$iduser) == TRUE){
					$data['form1_errors'] = '<div class="alert alert-warning">Tarikh bil pernah dikunci. Bil tidak boleh diubahsuai atau pun disimpan</div>';
				}else{
					$insert = array(); 
					$dt_array = array();
					for($i=0; $i < $n_A; $i++){
						if ($a[$i] == '' or $b[$i] == '' or $c[$i] == '' or $d[$i] == '' or $m[$i] == '') {
							$dt_array[] = $tarikh[$i];
						} else {
							
							$now = date("y-m-d");
							$id_bil1 = $this->Bayaran_harian_model->check_kunci_kutipan($tarikh[$i],$iduser);
							$dt_array[] = $tarikh[$i];
							if($this->Bayaran_harian_model->check_kunci_kutipan($tarikh[$i],$iduser) == FALSE){
								// Belum insert data
								$jumlah = 0;
								$jumlah = ($b[$i] - $c[$i] - $d[$i]) * $f_caj; 
								$form_data = array(
									'id_hotel'=>($iduser),
									'bilik'=>($a[$i]),
									'bilik_disewa'=>($b[$i]),
									'tarikh_bayaran'=>($tarikh[$i]),
									'in_house'=>($c[$i]),
									'compli'=>($d[$i]),
									'tarikh_bil'=>($now),
									'jumlah'=>($jumlah),
									'jum_pengunjung'=>($m[$i]),
									'bulan'=>($current_month),
									'tahun'=>($current_year)
								);
								
								if($this->Bayaran_harian_model->kunci_kutipan($form_data) == TRUE){
									$insert[] = 1;
									$data['form1_errors'] = '<div class="alert alert-success">Bil berjaya disimpan</div>';
								}else{
									$insert[] = 2;
									// $data['form1_errors'] = '<div class="alert alert-error">Maklumat tidak dapat disimpan</div>';
								}
							} else{
								// Telah ad rekod
								$jumlah = 0;
								$jumlah = ($b[$i] - $c[$i] - $d[$i]) * $f_caj; 
								$form_data1 = array(
									'bilik'=>($a[$i]),
									'bilik_disewa'=>($b[$i]),
									'tarikh_bayaran'=>($tarikh[$i]),
									'in_house'=>($c[$i]),
									'compli'=>($d[$i]),
									'tarikh_bil'=>($now),
									'jumlah'=>($jumlah),
									'jum_pengunjung'=>($m[$i]),
									'bulan'=>($current_month),
									'tahun'=>($current_year)
								);
									
								if($this->Bayaran_harian_model->ubahsuai_kunci_kutipan($form_data1,$tarikh[$i],$iduser) == TRUE){
									$insert[] = 3;									
								}else{
									//echo json_encode('Isytihar caj warisan tidak berjaya'); // Update tidak berjaya
									$insert[] = 4;
								}

								//echo json_encode('Isytihar caj warisan berjaya'); // update bil berjaya
									



							}

						}

						


					}
					
					// $data['dt_array'] = $dt_array; // Buat testing untuk keluar error
					foreach($insert as $in):
						if($in == 2){
							$error = 1;
						}

					endforeach;
					if($error == 1){
						$data['form1_errors'] = '<div class="alert alert-error">Maklumat tidak dapat disimpan</div>';
					}else{
						$data['form1_errors'] = '<div class="alert alert-success">Bil berjaya disimpan</div>';
						///////CODE UNTUK POST API MYWARIAN////////////////////////////
									$tarikh = $this->input->post('tarikh', TRUE); // bilik disewa
									$e = $this->input->post('e', TRUE); // jumlah bilik disewa
									$m = $this->input->post('m', TRUE); // jumlah caj warisan
									$indicator = 'Save';
			
									//echo $n_api = count(array_filter($e));
	
									$n_api = count($e);

									//for($i=0; $i < $n_api; $i++){
									//$this->api_mywarisan->mywarisan_insert_api($tarikh[$i],$e[$i],$iduser,$m[$i],$indicator);
									//}
									///////tutup CODE UNTUK POST API MYWARIAN////////////////////////////



					}
				}
			}
			
			if($this->input->post('btn_kunci')){

				$bil = $this->input->post('bil', TRUE); // bilik
				$n_bil = count($bil);
				$error1 = 0;
				for($i=0; $i < $n_bil; $i++){
					if($bil[$i] == 0){
						$error1 = 1;
					}
				}
				
				$p_year1 = $this->input->post('tahun1', TRUE);
				$p_bulan1 = $this->input->post('bulan1', TRUE);
				
				$current_year = $p_year1;
				$current_month = $p_bulan1;
				
				if($this->Bayaran_bulan_model->chk_kuncibil_byhotel($current_month,$current_year,$iduser) == TRUE){
					$data['form1_errors'] = '<div class="alert alert-warning">Tarikh bil pernah dikunci. Bil tidak boleh diubahsuai atau pun disimpan</div>';
				}else{
					if($error1 == 1){
						$data['form1_errors'] = '<div class="alert alert-error">Maklumat kunci tidak lengkap. Sila masukkan maklumat dan simpan.</div>';
					}else{
						$jum_disewa = 0;
						$jum_house = 0;
						$jum_compli = 0;
						$jumlah_besar = 0;
						$jumlah_bilik = 0;
						$jumlah_pengunjung = 0;
						for($i=0; $i < $n_bil; $i++){
							// if($this->Bil_model->check_bil_bayaran($bil[$i]) == TRUE){
								// $p = 1;
								// break;
							// }else{
							$b = $this->input->post('b', TRUE); // bilik disewa
							$c = $this->input->post('c', TRUE); // in house
							$d = $this->input->post('d', TRUE); // compli
							$e = $this->input->post('e', TRUE); // jumlah bilik disewa
							$g = $this->input->post('g', TRUE); // jumlah caj warisan
							//$h = $this->input->post('h', TRUE); // jumlah caj warisan
							$m = $this->input->post('m', TRUE); // jumlah caj warisan
							
							$w = 0;
							$jum_disewa = $jum_disewa + $b[$i];
							$jum_house = $jum_house + $c[$i];
							$jum_compli = $jum_compli + $d[$i];
							$jumlah_bilik = $jumlah_bilik + $e[$i];
							$jumlah_besar = $jumlah_besar + $g[$i];
							$jumlah_pengunjung = $jumlah_pengunjung + $m[$i];
							$tarikh = date("y-m-d");
							// }
						}
						
						$form_data = array(
							'jum_disewa'=>($jum_disewa),
							'house'=>($jum_house),
							'compli'=>($jum_compli),
							'jumlah_bilik'=>($jumlah_bilik),
							'tarikh_kunci'=>($tarikh),
							'tahun'=>($current_year),
							'bulan'=>($current_month),
							'id_hotel'=>($iduser),
							'jumlah'=>($jumlah_besar),
							'jum_pengunjung'=>($jumlah_pengunjung),
							'status_bayaran'=>'0',
							'kemaskini_oleh'=>'tiada'
						);	
						
						$id_bayaran = $this->Bayaran_bulan_model->add_bayaran($form_data);
						if($id_bayaran != 0){
							$data['form1_errors'] = '<div class="alert alert-success">Kunci berjaya</div>';
							//$data['kunci'] = $this->Bayaran_bulan_model->kunci_detail($current_year,$current_month,$iduser);
							//////update bayaran harian jika kunci///////////////////////////////////////////////////////////
							$this->Bayaran_harian_model->upd_bayaran_harian($current_year,$current_month,$iduser);
							$kunci = $this->Bayaran_bulan_model->kunci_detail($current_year,$current_month,$iduser);
							$kunci->id;
							////////controller untuk run generate bil/////////////////////
							$this->cetak_kunci($kunci->id);



							///////CODE UNTUK POST API MYWARIAN////////////////////////////
									$tarikh = $this->input->post('tarikh', TRUE); // bilik disewa
									$e = $this->input->post('e', TRUE); // jumlah bilik disewa
									$m = $this->input->post('m', TRUE); // jumlah caj warisan
									$indicator = 'Finalised';

									//echo $n_api = count(array_filter($e));
	
									$n_api = count($e);

									//for($i=0; $i < $n_api; $i++){
									//$this->api_mywarisan->mywarisan_insert_api($tarikh[$i],$e[$i],$iduser,$m[$i],$indicator);
									//}
							///////tutup CODE UNTUK POST API MYWARIAN////////////////////////////

							
						}else{
							$data['form1_errors'] = '<div class="alert alert-warning">Tambah bayaran tidak berjaya</div>';
						}
					}
				}
			}
			$data['user'] = $this->Hotel_model->detail_pengusaha($iduser);
			$data['bulan'] = $current_month;
			$data['tahun'] = $current_year;
		
			$num = cal_days_in_month(CAL_GREGORIAN, $current_month, $current_year); // 31
			// $data['items'] = $this->Bil_model->senarai_bil2($current_year,$current_month,$iduser); // $current_year,$current_month,$iduser
			$data['items'] = $this->Bayaran_harian_model->carian_isytihar_bil($current_year,$current_month,$iduser);
			$data['days'] = $num; // untuk kunci berapa hari dalam sebulan
			$data['viewpost'] = "users/kunci_kutipan_baru";
			$this->load->view('users/layout', $data);

		}
	}
	
	public function download_excel(){
		$data['items'] = $this->Hadir_model->carian_excel();
		$this->load->view('export_kunci_bil', $data);
	}
	
	public function laporan_bilik(){ // baru gak tambah 29-1-2014
		$current_year = date("Y");
		$current_month = date("m");
		if($this->input->post('btn_carian')){
			$current_year = $this->input->post('tahun', TRUE);
			$current_month = $this->input->post('bulan', TRUE);
		}
		$data['bulan'] = $current_month;
		$data['tahun'] = $current_year;
		$data['items'] = $this->Bil_model->senarai_bil2($current_year,$current_month);
		$data['viewpost'] = "users/laporan_bilik";
		$this->load->view('users/layout', $data);
	}
	
	// untuk kunci bil yang baru.. untuk kunci bil
	public function senarai_bil1(){
		// $current_year = date("Y");
		// $current_month = date("m");
		$data['nav'] = 3;
		$iduser = $this->session->userdata('iduser');
		if($this->input->post('btn_carian')){
			$mula = $this->input->post('dari', TRUE);
			$hingga = $this->input->post('hingga', TRUE);
			$data['mula'] = $mula;
			$data['hingga'] = $hingga;
			$data['items'] = $this->Bil_model->senarai_bil3($mula,$hingga,$iduser);
			// $current_year = $this->input->post('tahun', TRUE);
			// $current_month = $this->input->post('bulan', TRUE);
		}
		// $data['bulan'] = $current_month;
		// $data['tahun'] = $current_year;
		// $data['items'] = $this->Bil_model->senarai_bil3($current_year,$current_month);
		$data['viewpost'] = "users/senarai_bil1";
		$this->load->view('users/layout', $data);
	}
	
	// Untuk cetak bil.. Bil akan di print pada masa ini..
	// Baru je buat.. 30-1-2014
	public function senarai_kunci_bil($offset = 0){
		$data['nav'] = 4;
		// $data['url_link'] = 3;
		$per_page = 12;
		// $total = $this->Bayaran_model->count_bayaran();
		// $data['items'] = $this->Bayaran_model->paging_bayaran($per_page, $this->uri->segment(3));
		$total = $this->Bayaran_bulan_model->count_bayaran();
		$data['items'] = $this->Bayaran_bulan_model->paging_bayaran($per_page, $this->uri->segment(3));
		$base_url = site_url('hotel/senarai_kunci_bil/');
		$config['base_url'] = $base_url;
		$config['total_rows'] = $total;
		$config['per_page'] = $per_page;
		$config['uri_segment'] = '3';
		$this->pagination->initialize($config);
		
		$data['viewpost'] = "users/senarai_kunci_bil";
		$this->load->view('users/layout', $data);
	}
	
	public function cetak_bil1($id_bayaran){ // Baru 29-1-2014
		$data['nav'] = 4;
		$id_pbt = $this->session->userdata('id_pbt_user');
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
		/////////////////////////////////////////////////////////////////////////////////////////////////
		$j1_sum = $this->Bayaran_resit_model->sum_all_bayaran($id_bayaran);
		$j2_sum = $this->Bayaran_bulan_model->sum_bayaran_bulan_all($id_bayaran);
		$jtotal = $j2_sum->jumlah - $j1_sum->bayaran; 
		////////////////////////////////////////////////////////////////////////////////////////////////
		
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
				if($resit->status != 'baru'){
					$no_t = 0;
					if($this->Bayaran_resit_model->resit_bayaran_resit($id_pbt) == FALSE){
						$no_t = $tahun.$bulan1;
						$r1 = $r1.$no_t;
					}else{
							//echo $r1;
							//echo $bil_resit +1;
							//echo $tahun;
							//echo $bulan;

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
		
		$iduser = $this->session->userdata('iduser');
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
		$data['pbt'] = $this->Hotel_model->detail_pengusaha_pbt($iduser);
		$bayaran = $this->Bayaran_bulan_model->detail_bayaran_bulan($id_bayaran);
		$data['item'] = $this->Bayaran_bulan_model->detail_bayaran_bulan($id_bayaran);
		$data['bils'] = $this->Bayaran_harian_model->carian_isytihar_bil($bayaran->tahun,$bayaran->bulan,$iduser);
		$data['takwim'] = $this->Takwin_model->query_takwin_tahun1($bayaran->tahun,$bayaran->bulan);
		$data['viewpost'] = "users/cetak_bil1";
		$this->load->view('users/layout', $data);
	}
	////////////////////////////////cetak kunci untuk hotel//////////////////////////
	public function cetak_kunci($id_bayaran){ // Baru 29-1-2014
		$data['nav'] = 4;
		$id_pbt = $this->session->userdata('id_pbt_user');
		$results = $this->Bayaran_resit_model->count_bulantahun_resit($id_pbt,$id_bayaran);
		$tahun = $results->tahun;
		$bulan = $results->bulan;
		$resit_count = $this->Bayaran_resit_model->count_bilresit($id_pbt,$bulan,$tahun);
		$bil_resit = $resit_count->bil_resit;
		/////////////////////////////////////////////////////////////////////////////
		$j1_sum = $this->Bayaran_resit_model->sum_all_bayaran($id_bayaran);
		$j2_sum = $this->Bayaran_bulan_model->sum_bayaran_bulan_all($id_bayaran);
		$jtotal = $j2_sum->jumlah - $j1_sum->bayaran; 
		/////////////////////////////////////////////////////////////////////////////
		
		$bil_resit +1;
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
				'id_pbt'=>($id_pbt),
				'resit_pbt'=>'',
				'tarikh_bayaran'=> '0000-00-00',
				'status_bayaran'=>'0',
				'status_bayar_ukt'=>'0',
				'kemaskini_oleh'=>'0',
				'tarikh_kunci_pbt'=> '0000-00-00',
				'tarikh_kemaskini'=> '0000-00-00 00:00:00',
				'catatan'=>'tiada',
				'id_kunci_kn_pbt'=>'0'

				
			);
			$this->Bayaran_resit_model->add_bayaran_resit($form_data);
		}else{
			$jumlah = $this->Bayaran_bulan_model->sum_bayaran_bulan($id_bayaran);
			$jumlah1 = $this->Bayaran_resit_model->sum_bayaran_resit($id_bayaran);
			$resit = $this->Bayaran_resit_model->last_bayaran_resit($id_bayaran);
			
			if($jumlah1->bayaran < $jumlah->jumlah){
				if($resit->status != 'baru'){
					$no_t = 0;
					if($this->Bayaran_resit_model->resit_bayaran_resit($id_pbt) == FALSE){
						$no_t = $tahun.$bulan1;
						$r1 = $r1.$no_t;
					}else{
							//echo $r1;
							//echo $bil_resit +1;
							//echo $tahun;
							//echo $bulan;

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
						'id_pbt'=>($id_pbt),
						'resit_pbt'=>'',
						'tarikh_bayaran'=> '0000-00-00',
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
		
		$iduser = $this->session->userdata('iduser');
		$data['j1'] = $this->Bayaran_resit_model->sum_bayaran_resit($id_bayaran);
		$data['j2'] = $this->Bayaran_bulan_model->sum_bayaran_bulan($id_bayaran);
		$data['resit'] = $this->Bayaran_resit_model->last_bayaran_resit($id_bayaran);
		$data['pbt'] = $this->Hotel_model->detail_pengusaha_pbt($iduser);
		$bayaran = $this->Bayaran_bulan_model->detail_bayaran_bulan($id_bayaran);
		$data['item'] = $this->Bayaran_bulan_model->detail_bayaran_bulan($id_bayaran);
		$data['bils'] = $this->Bayaran_harian_model->carian_isytihar_bil($bayaran->tahun,$bayaran->bulan,$iduser);
		$data['takwim'] = $this->Takwin_model->query_takwin_tahun1($bayaran->tahun,$bayaran->bulan);
		//$data['viewpost'] = "users/cetak_bil1";
		//$this->load->view('users/layout', $data);
	}

	//////////////////////////////////////////////////////////////////////////////////////
	// setel 30-1-2014
	public function check_bil($tahun,$bulan){
		if($this->input->is_ajax_request()){
			$bil_val = $this->input->post('bil', TRUE);
			$nBil = count($bil_val);
			$p = 0;
			for($i=0; $i < $nBil; $i++){
				if($bil_val[$i] != ''){
					if($this->Bil_model->check_bil_bayaran($bil_val[$i]) == TRUE){
						$p = 1;
						// echo json_encode('Rekod tarikh telah dipilih');
					}
				}
			}
			
			if($p == 1){
				echo json_encode('Rekod tarikh telah dikunci');
			}else{
				$w = 0;
				$jumlah_besar = $this->input->post('jumlah_besar', TRUE);
				// $no_bil = 'MBMB' + date("Y") + '0001';
				$tarikh = date("y-m-d");
				$iduser = $this->session->userdata('iduser');
				
				$form_data = array(
					'jumlah_bilik'=>($this->input->post('jumlah_bilik', TRUE)),
					'tarikh_kunci'=>($tarikh),
					'tahun'=>($tahun),
					'bulan'=>($bulan),
					'id_hotel'=>($iduser),
					'jumlah'=>($jumlah_besar)
				);	
					
				$id_bayaran = $this->Bayaran_model->add_bayaran1($form_data);
				
				if($id_bayaran != 0){
					for($i=0; $i < $nBil; $i++){
						if($bil_val[$i] != ''){
							if($this->Bil_model->insert_bil_bayaran($id_bayaran,$bil_val[$i]) == FALSE){
								$w = 1;
							}
						}
					}
					if($w == 1){
						echo json_encode('Masalah query bayaran. Sila rujuk kepada admin');
					}else{
						echo json_encode('Berjaya kunci isytihar bil.');
					}
				}else{
					echo json_encode('Tiada id bayaran. Sila rujuk kepada admin');
				}
			}
		}else{
			echo json_encode('Sila pastikan url yang betul');
		}
		// echo json_encode('Sila pastikan url yang betul');
	}
	
	public function senarai_pembayaran(){
		// $data['url_link'] = 1;
		$current_year = date("Y");
		if($this->input->post('btn_cari')){
			$current_year = $this->input->post('tahun', TRUE);
		}
		$data['tahun'] = $current_year;
		$data['bils'] = $this->Bil_model->list_bayaran_user($current_year);
		$data['items'] = $this->Bayaran_model->list_bayaran_user($current_year);
		$data['viewpost'] = "users/senarai_pembayaran";
		$this->load->view('users/layout', $data);
	}

	// untuk show dan edit profail
	public function profile(){
		$data['nav'] = 5;
		// $data['url_link'] = 5;
		$data['message'] = '';
		$iduser = $this->session->userdata('iduser');
		$this->load->helper(array('form'));
		$this->form_validation->set_rules('no_lesen','no lesen', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('jabatan','jabatan', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('no_ic','no ic / no syarikat', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('nama_pemegang_hotel','nama pemegang hotel', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('nama_hotel','nama hotel', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('alamat_lesen','alamat pemegang lesen', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('alamat_harta','alamat harta', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('no_telefon','no telefon', 'trim|required', 'xss_clean');
		$this->form_validation->set_rules('emel','emel', 'trim|required', 'xss_clean');
		if($this->input->post('mysubmit')){
			if ($this->form_validation->run() == FALSE ){
			}else{
				$form_data = array(
					'no_lesen'=>$this->input->post('no_lesen', TRUE),
					'id_pbt'=>$this->input->post('jabatan', TRUE),
					'noic_nosyarikat'=>$this->input->post('no_ic', TRUE),
					'nama_pemegang'=>$this->input->post('nama_pemegang_hotel', TRUE),
					'nama_hotel'=>$this->input->post('nama_hotel', TRUE),
					'alamat_lesen'=>$this->input->post('alamat_lesen', TRUE),
					'alamat_harta'=>$this->input->post('alamat_harta', TRUE),
					'no_telefon'=>$this->input->post('no_telefon', TRUE),
					'emel'=>$this->input->post('emel', TRUE)
				);
				$form_data = $this->security->xss_clean($form_data);
				if ($this->Hotel_model->ubahsuai_pengusaha($form_data,$iduser) == TRUE){
					$data['message'] = '<div class="alert alert-success">Pengusaha hotel berjaya diubahsuai</div>';	
				}else{
					$data['message'] = '<div class="alert alert-error">Pengusaha hotel tidak berjaya diubahsuai</div>';
				}
			}
		}
		$data['deparments'] = $this->Jabatan_model->senarai_jabatan();
		$data['item'] = $this->Hotel_model->detail_pengusaha($iduser);
		$data['viewpost'] = "users/profile";
		$this->load->view('users/layout', $data);
	}
	
	public function logout(){
		$this->session->sess_destroy();
		redirect('main');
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
							'katalaluan'=>($psw),
							'psw_change'=>(2)
						);
						if($this->Hotel_model->ubahsuai_pengusaha($form_data,$id_user) == TRUE){	
							$data['form1_errors'] = '<div class="alert alert-success"></div>';
							 echo '<script>
								alert("Katalaluan berjaya diubahsuai. Sila Login Semula Menggunakan Katalaluan Baru");
								location.href = "logout";
								</script>';
								//redirect(main/logout);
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
		$data['viewpost'] = "users/ubahsuai_katalaluan";
		$this->load->view('users/layout', $data);
	}



	
}