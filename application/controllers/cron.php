<?php

if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Cron extends CI_Controller {



	function __construct(){

 		parent::__construct();

		$this->load->library('form_validation');

		$this->load->model('Cron_model');

		$this->load->model('Bayaran_resit_model');
		$this->load->model('Bayaran_bulan_model');
		$this->load->model('Takwin_model');
		$this->load->model('Bayaran_resit_model');
        $this->load->model('Kunci_kn_model');
        $this->load->library('pagination');
       // $this->check_session();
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


	}

	public function cron_notis_tunggak(){
        $now = DATE("d-m-Y H:i:s",date_default_timezone_set("Asia/Kuala_Lumpur"));
		$now2 = date("Y-m-d");
        $now3 = date("Y-m-d H-i-s");
        $id_pbt = $this->session->userdata('id_pbt');
       //echo $now2;
        $takwin = $this->Cron_model->takwin_now($now2);
        $t_date=$takwin->tarikh_hotel;
        $tarikh='1';
        $bulan = date('m', strtotime($t_date));
        $tahun =date('Y', strtotime($t_date));
        $c_date =  $tahun.'-'.$bulan.'-'.$tarikh;
		$emel_user = $this->Cron_model->emel_user($c_date);

		///if('2024-01-28' == $t_date){
        if($now2 == $t_date){
		/////////jika tarikh sekrang sama dengan tarikh last takwin, run cron looping///////////////////////
		foreach($emel_user as $emel2){


            /////model ni kena buang where id_pbt jika semua pbt nak guna notis/////
            $ruj = $this->Cron_model->cur_run_number();
            $t_ruj = $ruj->running_number;
            $id_hotel = $emel2->id;
            $no_lesen = $emel2->no_lesen;
            $id_pbt2 = $emel2->id_pbt;
            $link = "MBMB_JLP_PEL.00443_";
            $f_link = $link.$no_lesen.'_'.$t_ruj.'.pdf';
            $emel = $emel2->emel;
            //echo $emel;
            //echo count($emel_user);
            $form_data = array(
            'link'=>$f_link,
            'tarikh_jana'=>$now3,
            'id_hotel'=>$id_hotel,
            'id_pbt'=>$id_pbt2,
            'jenis_notis'=>'tunggak'
             );
           $run_num = $t_ruj+1;
            /////model ni kena buang where id_pbt jika semua pbt nak guna notis/////
           $this->Cron_model->update_numbering($run_num);
           $this->Cron_model->insert_notis($form_data);


           //$this->generate_pdf_mail($emel,$id_hotel,$c_date,$f_link,$id_pbt2);
            $this->generate_notis($emel,$id_hotel,$c_date,$f_link,$id_pbt2);


            if(filter_var($emel, FILTER_VALIDATE_EMAIL)){
                //echo $emel;
                $this->send_mail_notis_tunggakan($emel,$id_hotel,$c_date,$f_link,$id_pbt2);
            }


            }


		/////////jika tarikh sekrang sama dengan tarikh last takwin, run cron looping///////////////////////
		}

	}

    public function generate_pdf_mail($emel,$id_hotel,$c_date,$f_link,$id_pbt2){

		$this->generate_notis($emel,$id_hotel,$c_date,$f_link,$id_pbt2);
        $this->send_mail_notis_tunggakan($emel,$id_hotel,$c_date,$f_link,$id_pbt2);

	}

    public function generate_notis($emel,$id_hotel,$c_date,$f_link,$id_pbt2){
        $data['notis_a'] = $this->Cron_model->detail_notis_a($id_hotel,$c_date);
        $data['tetapan_surat'] = $this->Cron_model->tetapan_surat($id_pbt2);
        $data['id_pbt'] = $id_pbt2;
        // $t = $this->Cron_model->detail_notis_a('28','2023-08-1');
        //echo $t->t_tahun;
        // echo $t->t_bayar;
        $data['notis'] = $this->Cron_model->notis_msg_tunggak_pdf($id_hotel,$c_date);
        //$data['notis'] = 'test';
        $html = $this->load->view("notis/surat_notis_tunggak", $data, TRUE);
		$this->load->library('mpdf53/mpdf');
		$this->mpdf=new mPDF('',    // mode - default ''
						'',    // format - A4, for example, default ''
						'10',     // font size - default 0
						'',    // default font family
						18,    // margin_left
						18,    // margin right
						12,     // margin top
						12,    // margin bottom
						9,     // margin header
						9,     // margin footer
						'L');  // L - landscape, P - portrait );
	    $this->mpdf->SetTitle('Sistem Caj Warisan');
	    //$this->mpdf->pagenumPrefix = 'Page ';
        //$this->mpdf->pagenumSuffix = '  ';
        //$this->mpdf->nbpgPrefix ='/';
        //$this->mpdf->nbpgSuffix = ' pages';

    //$this->mpdf->SetFooter('{PAGENO}{nbpg}');
	$this->mpdf->WriteHTML('');

	//$this->mpdf->WriteHTML('<div id="mydiv"><p>
							//	<table style="width:100%">
								//<tr>
							//	<td style="width: 12%"><img src="./assets/img/melaka_logo.jpg" alt="some_text" height="70" width="80"></td>
							//	<td style="width: 88%" style="text-align:justify;text-justify: inter-word;font-family: Arial;"><font size="2">JABATAN KETUA MENTERI MELAKA(JKMM)<br>Kompleks Seri Negeri<br>Hang Tuah Jaya<br>75450 Ayer Keroh<br>Melaka</font><br></td>
							//	</tr>
							//	</table>
							//	</p></div>', 2);

	//$this->mpdf->WriteHTML('TARIKH MOHON : '.$date1.' hingga '.$date2,0,1);
	//$this->mpdf->WriteHTML('test');
	$this->mpdf->WriteHTML($html,2);

		//$this->pdf->Output('laporan_individu_hotel.pdf', 'I');
	$this->mpdf->Output($this->config->item('file_path')."notis/notis_tunggakan/$f_link",'F');

	}


	function send_mail_notis_tunggakan($emel,$id_hotel,$c_date,$f_link,$id_pbt2) {
        echo $emel.'<br>';


        $config = Array(

        'protocol' => 'smtp',

        'smtp_host' => 'smtp.melaka.gov.my',

        'smtp_user' => 'cajwarisan_admin@melaka.gov.my',

        'smtp_pass' => 'C4jabcd###12',

        'smtp_port' => '587',
        'smtp_crypto'=>'tls',

        'mailtype' => 'html',
            );

            $data['tetapan_surat'] = $this->Cron_model->tetapan_surat($id_pbt2);
            //load email library
            $this->load->library('email', $config);

            $this->email->set_newline("\r\n");

            //set email information and content
            $this->email->from('cajwarisan_admin@melaka.gov.my');
            //$this->email->to($emel);
            $this->email->to($emel);
            $this->email->cc('nurainsaid@melaka.gov.my');
            $this->email->subject('Notis Tunggakan');
            // $this->email->message('Terima kasih');
            $data['notis_a'] = $this->Cron_model->detail_notis_a($id_hotel,$c_date);
            $this->email->message($this->load->view('notis/notifikasi_tunggak.php', $data, TRUE));

		    $this->email->attach('./notis/notis_tunggakan/'.$f_link);  /* Enables you to send an attachment */

            if($this->email->send()){
                //////// return TRUE;
                 ///clear ni kalau attachment tu hantar attachment semua yg looping, bukan attachent dia
                 $this->email->clear(TRUE);
                }else{
                 return FALSE;
                //show_error($this->email->print_debugger());
                 }
        }
		//public function update_pay($no_bil,$pay){

		//$bils = $this->Api_model->update_pay($no_bil,$pay);

		//$data['response'] = $bils;

		//$this->load->view('api/api', $data);

	///}




    public function cron_notis_semasa(){

        $now = DATE("d-m-Y H:i:s",date_default_timezone_set("Asia/Kuala_Lumpur"));
		$now2 = date("Y-m-d");
        $now3 = date("Y-m-d H-i-s");
        $id_pbt = $this->session->userdata('id_pbt');
       // echo $now2;
        $takwin = $this->Cron_model->takwin_now($now2);
        $t_date=$takwin->tarikh_hotel;
        //$t_date='2023-09-28';
        $tarikh='1';
        $bulan = date('m', strtotime($t_date));
        $tahun = $takwin->tahun;//date('Y', strtotime($takwin->tahun));//date('Y', strtotime($t_date));
        //$c_date =  $tahun.'-'.$bulan.'-'.$tarikh;
		$emel_user = $this->Cron_model->emel_user_t_semasa($t_date,$tahun);

        //if('2024-02-01' == $t_date){

		if($now2 == $t_date){

            
		/////////jika tarikh sekrang sama dengan tarikh last takwin, run cron looping///////////////////////
		foreach($emel_user as $emel2){

            //echo 'hello';

            /////model ni kena buang where id_pbt jika semua pbt nak guna notis/////
            $ruj = $this->Cron_model->cur_run_number_tsemasa();
            $t_ruj = $ruj->running_number;
            $id_hotel = $emel2->id;
            $no_lesen = $emel2->no_lesen;
            $id_pbt2 = $emel2->id_pbt;
            $link = "MBMB_JLP.PEL.00443_JLD7";
            $f_link = $link.'_'.$t_ruj.'.pdf';
            $emel = $emel2->emel;
            $emel;

            //echo count($emel_user);
            $form_data = array(
            'link'=>$f_link,
            'tarikh_jana'=>$now3,
            'id_hotel'=>$id_hotel,
            'id_pbt'=>$id_pbt2,
            'jenis_notis'=>'semasa'
             );
            $run_num = $t_ruj+1;
            /////model ni kena buang where id_pbt jika semua pbt nak guna notis/////
           $this->Cron_model->update_numbering_tsemasa($run_num);
           $this->Cron_model->insert_notis($form_data);

           $this->generate_notis_tsemasa($emel,$id_hotel,$t_date,$f_link,$id_pbt2,$tahun);



           if(filter_var($emel, FILTER_VALIDATE_EMAIL)){
            //echo $emel;
            $this->send_mail_notis_tsemasa($emel,$id_hotel,$t_date,$f_link,$tahun,$id_pbt2);
            }

           // Validate email


           //$this->generate_pdf_mail($emel,$id_hotel,$c_date,$f_link,$id_pbt2);

            //$this->generate_notis_tsemasa($emel,$id_hotel,$t_date,$f_link,$id_pbt2);
            // if($emel <> '0'){
             // $this->send_mail_notis_tsemasa($emel,$id_hotel,$t_date,$f_link);
             //}

            }


		/////////jika tarikh sekrang sama dengan tarikh last takwin, run cron looping///////////////////////
		}

	}


    public function generate_notis_tsemasa($emel,$id_hotel,$t_date,$f_link,$id_pbt2,$tahun){
        /////////////////////uncommnet ni kalau nak tgk error pdf tak jana////////////////
       // error_reporting(E_ALL);
        //ini_set('display_errors', 1);
        //////////////////////////////////////////////////////////////////////////////////
        $data['tetapan_surat'] = $this->Cron_model->tetapan_surat($id_pbt2);
        $data['notis_s'] = $this->Cron_model->detail_notis_s($id_hotel,$t_date,$tahun);
        $data['id_pbt'] = $id_pbt2;
        // $t = $this->Cron_model->detail_notis_a('28','2023-08-1');
        //echo $t->t_tahun;
        // echo $t->t_bayar;
        //$data['notis'] = $this->Cron_model->notis_msg_tunggak_pdf($id_hotel,$c_date);

        $data['date_b'] = $t_date;
        $html = $this->load->view("notis/surat_notis_semasa", $data, TRUE);
		$this->load->library('mpdf53/mpdf');
		$this->mpdf=new mPDF('',    // mode - default ''
						'',    // format - A4, for example, default ''
						'10',     // font size - default 0
						'',    // default font family
						18,    // margin_left
						18,    // margin right
						12,     // margin top
						12,    // margin bottom
						9,     // margin header
						9,     // margin footer
						'L');  // L - landscape, P - portrait );
	    $this->mpdf->SetTitle('Sistem Caj Warisan');
	    //$this->mpdf->pagenumPrefix = 'Page ';
        //$this->mpdf->pagenumSuffix = '  ';
        //$this->mpdf->nbpgPrefix ='/';
        //$this->mpdf->nbpgSuffix = ' pages';

    //$this->mpdf->SetFooter('{PAGENO}{nbpg}');
	    $this->mpdf->WriteHTML('');

	//$this->mpdf->WriteHTML('<div id="mydiv"><p>
							//	<table style="width:100%">
								//<tr>
							//	<td style="width: 12%"><img src="./assets/img/melaka_logo.jpg" alt="some_text" height="70" width="80"></td>
							//	<td style="width: 88%" style="text-align:justify;text-justify: inter-word;font-family: Arial;"><font size="2">JABATAN KETUA MENTERI MELAKA(JKMM)<br>Kompleks Seri Negeri<br>Hang Tuah Jaya<br>75450 Ayer Keroh<br>Melaka</font><br></td>
							//	</tr>
							//	</table>
							//	</p></div>', 2);

	//$this->mpdf->WriteHTML('TARIKH MOHON : '.$date1.' hingga '.$date2,0,1);
	//$this->mpdf->WriteHTML('test');
	$this->mpdf->WriteHTML($html,2);

		//$this->pdf->Output('laporan_individu_hotel.pdf', 'I');
	$this->mpdf->Output($this->config->item('file_path')."notis/notis_semasa/$f_link",'F');

	}

    function send_mail_notis_tsemasa($emel,$id_hotel,$t_date,$f_link,$tahun,$id_pbt2) {
        //echo $emel.'<br>';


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
            //$this->email->to($emel);
            $this->email->to($emel);
            $this->email->cc('nurainsaid@melaka.gov.my');
            $this->email->subject('Notis Pemberitahuan Bayaran Caj Warisan Mengikut Takwim Bayaran ');
            // $this->email->message('Terima kasih');
            $data['tetapan_surat'] = $this->Cron_model->tetapan_surat($id_pbt2);
            $data['notis_s'] = $this->Cron_model->detail_notis_s($id_hotel,$t_date,$tahun);
            $data['id_pbt'] = $id_pbt2;


            $data['date_b'] = $t_date;
            $this->email->message($this->load->view('notis/notifikasi_semasa.php', $data, TRUE));

		    $this->email->attach('./notis/notis_semasa/'.$f_link);  /* Enables you to send an attachment */

           if($this->email->send()){
           //////// return TRUE;
            ///clear ni kalau attachment tu hantar attachment semua yg looping, bukan attachent dia
            $this->email->clear(TRUE);
           }else{
            return FALSE;
           //show_error($this->email->print_debugger());
            }




        }
		//public function update_pay($no_bil,$pay){

		//$bils = $this->Api_model->update_pay($no_bil,$pay);

		//$data['response'] = $bils;

		//$this->load->view('api/api', $data);

	///}

    function send_mail_test() {
        //echo $emel.'<br>';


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
            //$this->email->to($emel);
            $this->email->to('nurainsaid@melaka.gov.my');

            $this->email->subject('TIS IS TEST MAIL ');
            // $this->email->message('Terima kasih');
            //$data['notis_s'] = $this->Cron_model->detail_notis_s($id_hotel,$t_date);
           // $data['id_pbt'] = $id_pbt2;


            //$data['date_b'] = $t_date;
            //$this->email->message($this->load->view('notis/notifikasi_semasa.php', $data, TRUE));

		    //$this->email->attach('./notis/notis_semasa/'.$f_link);  /* Enables you to send an attachment */

           if($this->email->send()){
           //////// return TRUE;
            ///clear ni kalau attachment tu hantar attachment semua yg looping, bukan attachent dia
            //$this->email->clear(TRUE);
           }else{
            //return FALSE;
           show_error($this->email->print_debugger());
            }




        }

        function muat_turun_notis($link,$jenis_notis){


            $this->load->helper('download');
            if($jenis_notis == 'tunggak'){
                $path = 'notis_tunggakan';
            }else if($jenis_notis == 'semasa'){
                $path = 'notis_semasa';
            }

		    $data = file_get_contents("notis/$path/$link"); // Read the file's contents
		    force_download($link, $data);



            //$data = file_get_contents("'.$path.'/'.$link.'"); // Read the file's contents
            //echo $data;
            //force_download($link, $data);

        }

        function convert_hijri(){

            $this->load->view("convert_hijri");
            

        }
}







