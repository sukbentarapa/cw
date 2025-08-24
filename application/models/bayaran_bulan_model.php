<?php
class Bayaran_bulan_model extends CI_Model {

    function __construct(){
        // Call the Model constructor
        parent::__construct();
    }
	
	function chk_kuncibil_byhotel($bulan,$tahun,$id_hotel){
		$this->db->select('*');
		$this->db->from('bayaran_bulan');
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);
		$this->db->where('id_hotel', $id_hotel);
		$this->db->limit(1);
		$query = $this->db->get();
        if( $query->num_rows() > 0 ) {
            return TRUE;
        } else {
            return FALSE;
		}
	}

	function add_bayaran($form_data){
	    $this->db->insert('bayaran_bulan', $form_data);
		if($this->db->affected_rows() == '1'){
			$id_last = $this->db->insert_id();
			return $id_last;
		}else{
			return 0;
		}
	}
	function add_new_bayaran($form_data){
	    $this->db->insert('bayaran_bulan', $form_data);
		if($this->db->affected_rows() == '1'){
			$id_last = $this->db->insert_id();
			return $id_last;
		}else{
			return 0;
		}
	}
	function add_bayaran_harian($form_data){
	    $this->db->insert('bayaran_harian', $form_data);
		if($this->db->affected_rows() == '1'){
			$id_last = $this->db->insert_id();
			return $id_last;
		}else{
			return 0;
		}
	}

	function update_bayaran($id,$id_user){		
		//update bayaran_bulan
		//$this->db->set('a.jumlah', $jumlah);
		//$this->db->set('a.jumlah_bilik', $jumlah_bilik);
		//$this->db->set('a.jum_disewa', $jum_disewa);
		//$this->db->set('a.house', $house);
		//$this->db->set('a.compli', $compli);
		$this->db->set('a.status_bayaran', 2);
		$this->db->set('a.kemaskini_oleh', $id_user);
		//update bayaran_resit - popmessage tidak appear coz buat update backend
		//$this->db->set('b.bayaran', '0');
		$this->db->set('b.status_resit', '2');	
		$this->db->set('b.kemaskini_oleh', $id_user);	
		
		$this->db->where('a.id', $id);
		//$this->db->where('b.status_bayar_ukt', null);
		//$this->db->where('b.no_ic', $no_ic);
		$this->db->where('a.id = b.id_bayaran_bulan');
		$this->db->update('bayaran_bulan as a, bayaran_resit as b');		
		if ($this->db->affected_rows() >= '1'){
			return TRUE;
			}
			return FALSE;
			}

	



	
	function detail_bayaran_bulan($id_bil){
		$this->db->select('*');
		$this->db->from('bayaran_bulan');
		$this->db->where('id', $id_bil);
		$this->db->limit(1);
		$query = $this->db->get();
        if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return array();
		}
	}
	
	// Untuk query return ap yang telah dikunci oleh pihak PBT.. Untuk memudahkan cetakan. 
	function detail_bayaran_bulan1($bulan,$tahun,$id_hotel){
		$this->db->select('*');
		$this->db->from('bayaran_bulan');
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);
		$this->db->where('id_hotel', $id_hotel);
		$this->db->where('status_bayaran <>', '2');
		$this->db->limit(1);
		$query = $this->db->get();
        if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}
	}
	//////////////////////////////////////////////////////////////model untuk panggi id bayaran untuk generate bil lepas tekan butang kunci////
	function kunci_detail($current_year,$current_month,$iduser){
		$this->db->select('*');
		$this->db->from('bayaran_bulan');
		$this->db->where('bulan', $current_month);
		$this->db->where('tahun', $current_year);
		$this->db->where('id_hotel', $iduser);
		$this->db->limit(1);
		$query = $this->db->get();
        if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}
	}
	////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////////

	function search_bayaran_bulan($id_hotel,$bulan,$tahun){
		$this->db->select('*');
		$this->db->from('bayaran_bulan');
		$this->db->where('id_hotel', $id_hotel);
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);
		$this->db->limit(1);
		$query = $this->db->get();
        if( $query->num_rows() > 0 ) {
            return TRUE;
        } else {
            return FALSE;
		}
	}
	
	function count_bayaran(){
		$iduser = $_SESSION['iduser'];
		$this->db->select('*');
		$this->db->from('bayaran_bulan');
		$this->db->where('id_hotel', $iduser);
	    $query = $this->db->get();
		$rowcount = $query->num_rows();
        return $rowcount;
	}
	
	function paging_bayaran($limit = NULL, $offset = NULL){
		$iduser = $_SESSION['iduser'];
		$this->db->select('id,jumlah,
		(select sum(bayaran) from bayaran_resit where id_bayaran_bulan=bayaran_bulan.id and status_resit <> "2") as bayaran,
		tarikh_kunci,id_hotel,YEAR(tarikh_kunci) as tahun1,bulan,tahun,jumlah_bilik');
		$this->db->from('bayaran_bulan');
		$this->db->where('id_hotel', $iduser);
		$this->db->where('status_bayaran <>','2');
		$this->db->group_by('bayaran_bulan.id'); 
		$this->db->order_by('bayaran_bulan.tahun desc, bayaran_bulan.bulan desc');
		$this->db->limit( $limit, $offset );
	    $query = $this->db->get();
        return $query->result();
    }
	
	function sum_bayaran_bulan($id_bayaran){
		$this->db->select('*');
		$this->db->from('bayaran_bulan');
		$this->db->where('id', $id_bayaran);
		$this->db->limit(1);
		$query = $this->db->get();
        if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}
	}
	
function sum_bayaran_bulan_all($id_bayaran){
		$query = $this->db->query('select * from bayaran_bulan
				where id = '.$id_bayaran.'
				limit 1
				'); 
	   if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}   		
	}



	function sum_pecahan($tahun,$bulan){
		$id_pbt = $_SESSION['id_pbt'];
		$query = $this->db->query('SELECT ROUND(SUM(bayaran_resit.bayaran), 2) as bayaran_kn FROM bayaran_resit 
		join bayaran_bulan on bayaran_resit.id_bayaran_bulan = bayaran_bulan.id 
		join hotels on hotels.id = bayaran_bulan.id_hotel 
		WHERE bayaran_bulan.tahun = '.$tahun.' 
		and bayaran_resit.status = "baru"
		and bayaran_resit.id_pbt = '.$id_pbt.'
		and bayaran_resit.status_resit = "4"
		and bayaran_resit.status_bayar_ukt = "0"
		and bayaran_bulan.bulan='.$bulan.' and hotels.id_pbt='.$id_pbt);
		if( $query->num_rows() > 0 ) {
         	 return $query->row();
      		} else {
            	return array();
		}
		}


		function sum_pecahan_rev($datefirst,$datelast){
		$id_pbt = $_SESSION['id_pbt'];
		$query = $this->db->query('SELECT ROUND(SUM(bayaran_resit.bayaran), 2) as bayaran_kn FROM bayaran_resit 
		join bayaran_bulan on bayaran_resit.id_bayaran_bulan = bayaran_bulan.id 
		join hotels on hotels.id = bayaran_bulan.id_hotel 
		WHERE bayaran_resit.id_pbt = '.$id_pbt.'
		and bayaran_resit.status_resit = "4"
		and bayaran_resit.status_bayar_ukt = "0"
		and bayaran_resit.tarikh_bayaran between "'.$datefirst.'" and "'.$datelast.'"'
		);
		if( $query->num_rows() > 0 ) {
            	return $query->row();
       		 } else {
            	return array();
		}

		}


	function senarai_hotel_kunci_pbt($tahun,$bulan){
		$id_pbt = $_SESSION['id_pbt'];
		$query = $this->db->query('SELECT ROUND(SUM(bayaran_resit.bayaran), 2) as bayaran_kn FROM bayaran_resit 
		join bayaran_bulan on bayaran_resit.id_bayaran_bulan = bayaran_bulan.id 
		join hotels on hotels.id = bayaran_bulan.id_hotel 
		WHERE bayaran_bulan.tahun = '.$tahun.' 
		and bayaran_resit.status = "baru"
		and bayaran_resit.id_pbt = '.$id_pbt.'
		and bayaran_resit.status_resit <> 2
		and bayaran_resit.status_bayar_ukt is NULL
		and bayaran_bulan.bulan='.$bulan.' and hotels.id_pbt='.$id_pbt);
		if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return array();
		}
	}
	
	// // Laporan PBT.. Laporan hotel. Telah digantikan dengan laporan individu hotel- 1-7-2014
	// function list_bayaran_pbt($current_year,$id_hotel){
		// $this->db->select('bulan,sum(jumlah) as jumlah');
		// $this->db->from('bayaran_bulan');
		// $this->db->where('id_hotel', $id_hotel);
		// $this->db->where('tahun', $current_year);
		// $this->db->group_by("bulan");  
	    // $query = $this->db->get();
        // return $query->result();
	// }
	// // Laporan PBT.. Laporan hotel. Pembayaran oleh pihak hotel
	// function list_bayaran_user($current_year, $id_hotel){
		// $this->db->select('bayaran_bulan.bulan,bayaran_resit.resit,bayaran_resit.bayaran,bayaran_resit.tarikh_bayaran');
		// $this->db->from('bayaran_bulan');
		// $this->db->join('bayaran_resit','bayaran_resit.id_bayaran_bulan = bayaran_bulan.id');
		// $this->db->where('bayaran_bulan.id_hotel', $id_hotel);
		// $this->db->where('bayaran_bulan.tahun', $current_year);
		// $this->db->order_by("bayaran_bulan.bulan", "asc"); 
	    // $query = $this->db->get();
        // return $query->result();
	// }
	
	// Laporan ringkasan PBT query table bayaran bulanan.. Perubahan ada bulan mula dan bulan akhir untuk carian
	function laporan_ringkas_bulan($bulan1,$bulan2,$tahun){
		$this->db->select('hotels.id_pbt,sum(bayaran_bulan.jumlah) as jumlah');
		$this->db->from('bayaran_bulan');
		$this->db->join('hotels','hotels.id = bayaran_bulan.id_hotel');
		//$this->db->where('hotels.status_hotel', 1);
		$this->db->where('bayaran_bulan.tahun', $tahun);
		$this->db->where('bayaran_bulan.bulan >=', $bulan1);
		$this->db->where('bayaran_bulan.bulan <=', $bulan2);
		$this->db->where('bayaran_bulan.status_bayaran <>', 2);
		$this->db->where('hotels.status_hotel <>', 3);
		$this->db->group_by("hotels.id_pbt"); 
		$query = $this->db->get();
        return $query->result();
	}
	
	// Laporan ringkasan PBT untuk query bayaran resit(jumlah bayaran).. 
	function laporan_ringkas_pbt($bulan1,$bulan2,$tahun){
		$this->db->select('hotels.id_pbt,sum(bayaran_resit.bayaran) as jumlah');
		$this->db->from('bayaran_bulan');
		$this->db->join('bayaran_resit','bayaran_resit.id_bayaran_bulan = bayaran_bulan.id');
		$this->db->join('hotels','hotels.id = bayaran_bulan.id_hotel');
		//$this->db->where('hotels.status_hotel', 1);
		$this->db->where('bayaran_bulan.tahun', $tahun);
		$this->db->where('bayaran_bulan.bulan >=', $bulan1);
		$this->db->where('bayaran_bulan.bulan <=', $bulan2);
		//$this->db->where('bayaran_bulan.status_bayaran <>', 2);
		//$this->db->where('bayaran_bulan.status_bayaran <>', 3);
		$this->db->where('bayaran_resit.status_resit <>', 2);
		$this->db->where('bayaran_resit.status_resit <>', 3);
		$this->db->group_by("hotels.id_pbt"); 
		$query = $this->db->get();
        return $query->result();
	}
		function laporan_ringkas_ukt(){
		$this->db->select('hotels.id_pbt,sum(bayaran_bulan.jumlah) as jumlah');
		$this->db->from('bayaran_bulan');
		$this->db->join('hotels','hotels.id = bayaran_bulan.id_hotel');
		$this->db->group_by("hotels.id_pbt"); 
		$query = $this->db->get();
        return $query->result();
	}
	
	// Laporan ringkasan PBT untuk query bayaran resit(jumlah bayaran).. 
	function laporan_ringkas_ukt1(){
		$this->db->select('hotels.id_pbt,sum(bayaran_resit.bayaran) as jumlah');
		$this->db->from('bayaran_bulan');
		$this->db->join('bayaran_resit','bayaran_resit.id_bayaran_bulan = bayaran_bulan.id');
		$this->db->join('hotels','hotels.id = bayaran_bulan.id_hotel');

		$this->db->group_by("hotels.id_pbt"); 
		$query = $this->db->get();
        return $query->result();
	}

	function senarai_kunci(){
		$this->db->select('*,sum(jumlah) as total,count(id_kn_pbt) as total1');
		$this->db->from('kn_bayaran_pbt');
		$this->db->join('jabatan','kn_bayaran_pbt.id_pbt = jabatan.id');
		$this->db->where('kn_bayaran_pbt.status_bayar','ok');
		$this->db->where('jumlah >','0');
		$this->db->group_by("id_kunci_kn"); 
		$this->db->order_by("tarikh_kunci desc"); 
	$query = $this->db->get();
        return $query->result();
	}

	function jum_kunci(){
		$this->db->select('count(id_kn_pbt) as total1');
		$this->db->from('kn_bayaran_pbt');
		$this->db->where('kn_bayaran_pbt.status_bayar','ok');
		$this->db->where('jumlah >','0');
 		$query = $this -> db -> get();
		if( $query->num_rows() > 0 ) {
            	return $query->row();
        	} else {
            	return false;
		}
	}


	





	function cari_no_bil($no_bil2,$id_pbt){
		$this->db->select('bayaran_bulan.tarikh_kunci,bayaran_bulan.bulan,bayaran_resit.jum_perlu_bayar,
		bayaran_resit.bayaran,hotels.nama_hotel,hotels.id,hotels.no_lesen,bayaran_bulan.id,bayaran_bulan.id_hotel,bayaran_resit.resit');
		$this->db->from('bayaran_bulan');
		$this->db->join('hotels','hotels.id = bayaran_bulan.id_hotel');
		$this->db->join('bayaran_resit','bayaran_resit.id_bayaran_bulan = bayaran_bulan.id');
		$this->db->where('bayaran_resit.id_pbt',$id_pbt);
		$this->db->where('bayaran_resit.resit',$no_bil2);
		//$this->db->group_by("hotels.id_pbt"); 
		$query = $this->db->get();
        return $query->result();
	}

	function cari_no_bil_all($id_pbt){
		$this->db->select('*');
		$this->db->from('bayaran_bulan');
		$this->db->join('bayaran_resit','bayaran_resit.id_bayaran_bulan = bayaran_bulan.id');
		$this->db->join('hotels','hotels.id = bayaran_bulan.id_hotel');
		$this->db->where('bayaran_resit.id_pbt',$id_pbt);
		//$this->db->group_by("hotels.id_pbt"); 
		$query = $this->db->get();
        return $query->result();
	}


	
	function cari_no_bil_all2(){
	$id_pbt = $_SESSION['id_pbt'];
		$this->db->select('bayaran_bulan.tarikh_kunci,bayaran_bulan.tahun as tahun_kunci,bayaran_bulan.bulan,YEAR(bayaran_bulan.tarikh_kunci) as tahun,bayaran_resit.jum_perlu_bayar,
		bayaran_resit.bayaran,hotels.nama_hotel,hotels.id,hotels.no_lesen,bayaran_resit.resit,bayaran_resit.status_resit,bayaran_resit.tarikh_bayaran,bayaran_resit.resit_pbt');
		$this->db->from('bayaran_bulan');
		$this->db->join('hotels','hotels.id = bayaran_bulan.id_hotel');
		$this->db->join('bayaran_resit','bayaran_resit.id_bayaran_bulan = bayaran_bulan.id');
		$this->db->where('bayaran_resit.id_pbt',$id_pbt);
		//$this->db->where('bayaran_resit.resit',$no_bil2);
		//$this->db->order_by("id", "desc"); 
		//$this->db->limit( $limit, $offset );
	    $query = $this->db->get();
        return $query->result();
	}

		
	function cari_no_bil2($no_bil2)
    {
		$id_pbt = $_SESSION['id_pbt'];
		$this->db->select('bayaran_bulan.tarikh_kunci,bayaran_bulan.tahun as tahun_kunci,bayaran_bulan.bulan,YEAR(bayaran_bulan.tarikh_kunci) as tahun,bayaran_resit.jum_perlu_bayar,
		bayaran_resit.bayaran,hotels.nama_hotel,hotels.id,hotels.no_lesen,bayaran_resit.resit,bayaran_resit.status_resit,bayaran_resit.tarikh_bayaran,bayaran_resit.resit_pbt');
		$this->db->from('bayaran_bulan');
		$this->db->join('hotels','hotels.id = bayaran_bulan.id_hotel');
		$this->db->join('bayaran_resit','bayaran_resit.id_bayaran_bulan = bayaran_bulan.id');
		$this->db->where('bayaran_resit.id_pbt',$id_pbt);
		$this->db->where('bayaran_resit.resit',$no_bil2);
		$this->db->or_where('bayaran_resit.resit_pbt',$no_bil2);
		//$this->db->order_by("id", "desc"); 
		//$this->db->limit( $limit, $offset );
	    $query = $this->db->get();
        return $query->result();
    }

	// Senarai laporan pembayaran pihak hotel dan pembayaran pihak PBT.. Laporan mengikut tahun..
	function list_sum_cajwarisan_pbt($tahun){
		$id_pbt = $_SESSION['id_pbt'];
		$query = $this->db->query('SELECT bb.bulan,bb.jumlah,br.resit,br.bayaran,br.status,br.resit_pbt,br.tarikh_bayaran,
				(select tarikh_hotel from takwin where tahun='.$tahun.' and bulan=bb.bulan) as takwin_hotel 
				FROM `bayaran_bulan` bb join bayaran_resit br 
				on br.id_bayaran_bulan = bb.id
				where bb.tahun='.$tahun.' and br.id_pbt='.$id_pbt);
		
        return $query->result();
	
		// $this->db->select('SUM(bayaran_bulan.jumlah) as terimaan,bayaran_bulan.bulan,bayaran_bulan.tahun');
		// $this->db->from('bayaran_bulan');
		// $this->db->join('hotels','hotels.id = bayaran_bulan.id_hotel');
		// $this->db->where('hotels.id_pbt', $id_pbt);
		// $this->db->where('bayaran_bulan.tahun', $tahun);
		// $this->db->group_by("bayaran_bulan.bulan"); 
	    // $query = $this->db->get();
        // return $query->result();
	}

	function list_sum_cajwarisan_total($tahun){
		$id_pbt = $_SESSION['id_pbt'];
		$query = $this->db->query('SELECT bb.bulan,bb.jumlah,br.resit,br.bayaran,br.status,br.resit_pbt,br.tarikh_bayaran,
				(select tarikh_hotel from takwin where tahun='.$tahun.' and bulan=bb.bulan) as takwin_hotel 
				FROM `bayaran_bulan` bb join bayaran_resit br 
				on br.id_bayaran_bulan = bb.id
				where bb.tahun='.$tahun.' and br.id_pbt='.$id_pbt.' group by bb.bulan
				');
		
        return $query->result();
	
		// $this->db->select('SUM(bayaran_bulan.jumlah) as terimaan,bayaran_bulan.bulan,bayaran_bulan.tahun');
		// $this->db->from('bayaran_bulan');
		// $this->db->join('hotels','hotels.id = bayaran_bulan.id_hotel');
		// $this->db->where('hotels.id_pbt', $id_pbt);
		// $this->db->where('bayaran_bulan.tahun', $tahun);
		// $this->db->group_by("bayaran_bulan.bulan"); 
	    // $query = $this->db->get();
        // return $query->result();
	}
	
	// Jumlah terimaan hasil dan bayaran kepada kerajaan negeri mengikut Pbt..
	function list_sum_cajwarisan_ukt($id_pbt,$tahun){
		$this->db->select('SUM(bayaran_resit.bayaran) as terimaan,bayaran_bulan.bulan,bayaran_bulan.tahun,bayaran_resit.status_resit');
		$this->db->from('bayaran_bulan');
		$this->db->join('bayaran_resit','bayaran_resit.id_bayaran_bulan = bayaran_bulan.id');
		$this->db->join('hotels','hotels.id = bayaran_bulan.id_hotel');
		$this->db->where('hotels.id_pbt', $id_pbt);
		$this->db->where('bayaran_bulan.tahun', $tahun);
		$this->db->where('bayaran_resit.status_resit <>', '2');
		$this->db->where('bayaran_resit.status_resit <>', '3');
		$this->db->where('bayaran_bulan.status_bayaran <>', '2');
		$this->db->group_by("bayaran_bulan.bulan"); 
	    $query = $this->db->get();
        return $query->result();
	}
	
	// Laporan ringkasan bayaran. UKT
	function laporan_ringkas_bil($bulan1,$bulan2,$tahun){
		$this->db->select('hotels.id_pbt,sum(bayaran_bulan.jumlah) as jumlah');
		$this->db->from('bayaran_bulan');
		$this->db->join('hotels','hotels.id = bayaran_bulan.id_hotel');
		$this->db->where('bayaran_bulan.tahun', $tahun);
		$this->db->where('bayaran_bulan.bulan >=', $bulan1);
		$this->db->where('bayaran_bulan.bulan <=', $bulan2);
		$this->db->group_by("hotels.id_pbt"); 
		$query = $this->db->get();
        return $query->result();
	}
	// -------------------
	
	// Untuk PBT sahaja.. 
	function laporan_individu_hotel($id_hotel,$tahun){
		$query = $this->db->query('SELECT bb.bulan,bb.jumlah,br.resit,br.bayaran,br.status,br.resit_pbt,br.tarikh_bayaran,br.status_resit,br.jum_perlu_bayar,
					br.kemaskini_oleh,br.kemaskini_oleh,br.catatan,br.id,br.tarikh_kemaskini,
				(select tarikh_hotel from takwin where tahun='.$tahun.' and bulan=bb.bulan) as takwin_hotel 
				FROM `bayaran_bulan` bb join bayaran_resit br 
				on br.id_bayaran_bulan = bb.id
				where bb.tahun='.$tahun.' and bb.id_hotel='.$id_hotel);
		
        return $query->result();
	}


	function laporan_senarai_enampuluh($id_bulan, $current_year, $id_pbt){
		$query = $this->db->query('SELECT * FROM bayaran_resit 
		join bayaran_bulan on bayaran_resit.id_bayaran_bulan = bayaran_bulan.id 
		join hotels on hotels.id = bayaran_bulan.id_hotel 
		WHERE bayaran_bulan.tahun = '.$current_year.' 
		and bayaran_resit.status = "baru"
		and bayaran_resit.id_pbt = '.$id_pbt.'
		and bayaran_resit.status_resit = "4"
		and bayaran_resit.status_bayar_ukt = "0"
		and bayaran_bulan.bulan = '.$id_bulan.'  and hotels.id_pbt='.$id_pbt);
		
        return $query->result();
	}

	function export_listenampuluh($bulan1,$tahun1,$id_pbt1){
		$query = $this->db->query('SELECT * FROM bayaran_resit 
		join bayaran_bulan on bayaran_resit.id_bayaran_bulan = bayaran_bulan.id 
		join hotels on hotels.id = bayaran_bulan.id_hotel 
		WHERE bayaran_bulan.tahun = '.$tahun1.' 
		and bayaran_resit.status = "baru"
		and bayaran_resit.id_pbt = '.$id_pbt1.'
		and bayaran_resit.status_resit = "4"
		and bayaran_resit.status_bayar_ukt = "0"
		and bayaran_bulan.bulan = '.$bulan1.'  and hotels.id_pbt='.$id_pbt1);
		
        return $query->result();
	}


function laporan_individu_hotel_ukt($id_pbt,$id_hotel,$tahun){
		$query = $this->db->query('SELECT bb.bulan,bb.jumlah,br.resit,br.bayaran,br.status,br.resit_pbt,br.tarikh_bayaran,br.status_resit,br.jum_perlu_bayar,
					br.kemaskini_oleh,bb.kemaskini_oleh,
				(select tarikh_hotel from takwin where tahun='.$tahun.' and bulan=bb.bulan) as takwin_hotel 
				FROM `bayaran_bulan` bb join bayaran_resit br 
				on br.id_bayaran_bulan = bb.id
				where bb.tahun='.$tahun.' and bb.id_hotel='.$id_hotel.' and br.status_resit <> 2');
		
        return $query->result();
	}


function laporan_jumlah_kunjungan($id_pbt,$tarikh_dari,$tarikh_hingga){
		$this->db->select('sum(bilik_disewa) as bilik,nama_jabatan as pbt,hotels.id,hotels.nama_hotel,sum(bayaran_harian.jum_pengunjung) as jum_kunjung,hotels.alamat_harta');
		$this->db->from('bayaran_harian');
		$this->db->join('hotels','hotels.id = bayaran_harian.id_hotel');
		$this->db->join('jabatan','hotels.id_pbt = jabatan.id');
		$this->db->where('bayaran_harian.tarikh_bayaran >=', $tarikh_dari);
		$this->db->where('bayaran_harian.tarikh_bayaran <=', $tarikh_hingga); 
		//$this->db->where('bayaran_harian.status_kunci', 'true');
		$this->db->where('id_pbt', $id_pbt); 
		$this->db->group_by("hotels.id"); 
		$query = $this->db->get();
		
        return $query->result();
	}



	function laporan_individu_hotel1($id_hotel,$tahun){
		$query = $this->db->query('SELECT bb.bulan,bb.jumlah,br.resit,br.bayaran,br.status,br.resit_pbt,br.tarikh_bayaran,br.status_resit,br.jum_perlu_bayar,
					br.kemaskini_oleh,bb.kemaskini_oleh,
				(select tarikh_hotel from takwin where tahun='.$tahun.' and bulan=bb.bulan) as takwin_hotel 
				FROM `bayaran_bulan` bb join bayaran_resit br 
				on br.id_bayaran_bulan = bb.id
				where bb.tahun='.$tahun.' and bb.id_hotel='.$id_hotel.'
				and br.status_resit <> 2'
				);
		
        return $query->result();
	}

	function hotel_details($id_hotel){
		$this->db->select('id,nama_hotel');
		$this->db->from('hotels');
		$this->db->where('id', $id_hotel); 
		$query = $this->db->get();
        return $query->result();
	}
	function nama_bulan(){
		$this->db->select('id_bulan,nama_bulan');
		$this->db->from('bulan');
		//$this->db->where('id', $id_hotel); 
		$query = $this->db->get();
        return $query->result();
	}
	function status_resit(){
		$this->db->select('id,nama_bil');
		$this->db->from('status_bil');
		//$this->db->where('id', $id_hotel); 
		$query = $this->db->get();
        return $query->result();
	}
	function status_resit_rev(){
		$this->db->select('id,nama_bil');
		$this->db->from('status_bil');
		$this->db->where('id <>', '1'); 
		$query = $this->db->get();
        return $query->result();
	}
	function kemaskini_resit(){
		$this->db->select('*');
		$this->db->from('jabatan_users');
		//$this->db->where('id', $id_hotel); 
		$query = $this->db->get();
        return $query->result();
	}
	function list_pbt(){
		$this->db->select('*');
		$this->db->from('jabatan'); 
		$query = $this->db->get();
        return $query->result();
	}

	function bulan_cari(){
		$this->db->select('id_bulan,nama_bulan');
		$this->db->from('bulan');
		//$this->db->where('id', $id_hotel); 
		$query = $this->db->get();
        return $query->result();
	}

		function tahun_cari(){
		$this->db->select('*');
		$this->db->from('tahun');
		//$this->db->where('id', $id_hotel); 
		$query = $this->db->get();
        return $query->result();
	}
	
	function pbt_cetak($bulan,$tahun,$no_lesen)
    {
		$id_pbt = $_SESSION['id_pbt'];
		$this->db->select('bayaran_bulan.tarikh_kunci,bayaran_bulan.bulan,YEAR(bayaran_bulan.tarikh_kunci) as tahun,bayaran_resit.jum_perlu_bayar,
		bayaran_resit.bayaran,hotels.nama_hotel,hotels.id,hotels.no_lesen,bayaran_bulan.id,bayaran_bulan.id_hotel,bayaran_bulan.tahun as tahun1');
		$this->db->from('bayaran_bulan');
		$this->db->join('hotels','hotels.id = bayaran_bulan.id_hotel');
		$this->db->join('bayaran_resit','bayaran_resit.id_bayaran_bulan = bayaran_bulan.id');
		$this->db->where('bayaran_bulan.status_bayaran <>','2');
		$this->db->where('bayaran_resit.status_resit <>','2');
		$this->db->where('bayaran_bulan.bulan',$bulan);
		$this->db->where('bayaran_bulan.tahun',$tahun);
		$this->db->where('hotels.no_lesen',$no_lesen);
		$this->db->where('bayaran_resit.id_pbt',$id_pbt);
		//$this->db->order_by("id", "desc"); 
		//$this->db->limit( $limit, $offset );
	    $query = $this->db->get();
        return $query->result();
    }
	function count_pbt_cetak($bulan,$tahun,$no_lesen)
    {
		$id_pbt = $_SESSION['id_pbt'];
		$this->db->select('count(bayaran_bulan.id) as cnt');
		$this->db->from('bayaran_bulan');
		$this->db->join('hotels','hotels.id = bayaran_bulan.id_hotel');
		$this->db->join('bayaran_resit','bayaran_resit.id_bayaran_bulan = bayaran_bulan.id');
		$this->db->where('bayaran_bulan.status_bayaran <>','2');
		$this->db->where('bayaran_resit.status_resit <>','2');
		$this->db->where('bayaran_bulan.bulan',$bulan);
		$this->db->where('bayaran_bulan.tahun',$tahun);
		$this->db->where('hotels.no_lesen',$no_lesen);
		$this->db->where('bayaran_resit.id_pbt',$id_pbt);
		$this->db->limit( 1 );
		$query = $this->db->get();
		if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return false;
		}
	}


	function kemaskini_bayaran($id_bayar){
		$query = $this->db->query('SELECT *,bayaran_bulan.id as b_id FROM bayaran_resit 
		join bayaran_bulan on bayaran_resit.id_bayaran_bulan = bayaran_bulan.id 
		join hotels on hotels.id = bayaran_bulan.id_hotel 
		WHERE bayaran_resit.id = '.$id_bayar.'');
		
        return $query->result();
	}

	function prev_bayaran($id_bayar){
		$query = $this->db->query('SELECT * FROM bayaran_resit 
		join bayaran_bulan on bayaran_resit.id_bayaran_bulan = bayaran_bulan.id 
		join hotels on hotels.id = bayaran_bulan.id_hotel 
		WHERE bayaran_resit.id = '.$id_bayar.'');
		
        return $query->result();
	}

	function add_bayaran_null($form_data){
	    $this->db->insert('bayaran_null', $form_data);
		if($this->db->affected_rows() == '1'){
			$id_last = $this->db->insert_id();
			return $id_last;
		}else{
			return 0;
		}
	}

	function b_null($id_hotel,$thn){
			$query = $this->db->query('SELECT * FROM bayaran_null 
		join jabatan_users on jabatan_users.noic = bayaran_null.kemaskini_oleh
		WHERE bayaran_null.id_hotel = '.$id_hotel.'
		and bayaran_null.tahun = '.$thn.'');
		
        return $query->result();
	}

	function get_sum_bayaran_by_tahun_pbt($tahun, $id_pbt){
		$this->db->select_sum('bayaran_bulan.jumlah');
		$this->db->from('bayaran_bulan');
		$this->db->join('hotels', 'hotels.id=bayaran_bulan.id_hotel');
		$this->db->where('bayaran_bulan.tahun', $tahun);
		$this->db->where('hotels.id_pbt', $id_pbt);
		$this->db->where('bayaran_bulan.status_bayaran <>', 2);
		$this->db->where('hotels.status_hotel <>', 3);
		$this->db->limit(1);
		$query = $this->db->get();
		if( $query->num_rows() > 0 ) {
			return $query->row();
		} else {
			return false;
		}
	}

	function get_sum_jumlah_by_pbt($id_pbt){
		$this->db->select_sum('jumlah');
		$this->db->from('hotels');
		$this->db->join('bayaran_bulan', 'hotels.id=bayaran_bulan.id_hotel');
		$this->db->where('hotels.status_hotel <>', 3);
		$this->db->where('hotels.id_pbt', $id_pbt);
		$this->db->where('bayaran_bulan.status_bayaran <>', 2);
		$query = $this->db->get();
		if( $query->num_rows() > 0 ) {
			return $query->row();
		} else {
			return false;
		}
	}

	function get_sum_jumlah_by_tahun_pbt_2($tahun, $id_pbt){
		$this->db->select_sum('bayaran_bulan.jumlah');
		$this->db->from('bayaran_bulan');
		$this->db->join('hotels', 'hotels.id=bayaran_bulan.id_hotel');
		$this->db->where('bayaran_bulan.tahun', $tahun);
		$this->db->where('hotels.id_pbt', $id_pbt);
		$this->db->where('bayaran_bulan.status_bayaran <>', 2);
		$this->db->limit(1);
		$query = $this->db->get();
		if( $query->num_rows() > 0 ) {
			return $query->row();
		} else {
			return false;
		}
	}
}	