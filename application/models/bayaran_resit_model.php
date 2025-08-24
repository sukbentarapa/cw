<?php
class Bayaran_resit_model extends CI_Model {

    function __construct(){
        // Call the Model constructor
        parent::__construct();
    }
	
	function add_bayaran_resit($form_data){
	    $this->db->insert('bayaran_resit', $form_data);
		if ($this->db->affected_rows() == '1'){
			return true;
		}
		return false;
	}
	


	function check_bayaran_resit($id_bayaran){
		$this->db->select('*');
		$this->db->from('bayaran_resit');
		$this->db->where('id_bayaran_bulan', $id_bayaran);
		$this->db->limit(1);
		$query = $this->db->get();
        if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}
	}
	
	function resit_bayaran_resit($id_pbt){
		$query = $this->db->query('SELECT * FROM `bayaran_resit` where id_pbt = '.$id_pbt.' order by id desc limit 1'); 
	   if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}   		
	}

	function count_bilresit($id_pbt,$bulan,$tahun){
		$query = $this->db->query('SELECT count(resit) as bil_resit FROM `bayaran_resit`
					join bayaran_bulan on bayaran_bulan.id = bayaran_resit.id_bayaran_bulan
					where id_pbt = '.$id_pbt.' 
					and bayaran_bulan.bulan = '.$bulan.'
					and bayaran_bulan.tahun = '.$tahun.''); 
	   if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}   		
	}


	function count_bil_kn_bayaran_pbt($id_pbt){
		$query = $this->db->query('select count(id_kunci_kn) as total from (select * from kn_bayaran_pbt where id_pbt = '.$id_pbt.'
									group by id_kunci_kn) as x'); 
	   if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}   		
	}

	function cari_bil_kn_bayaran_pbt($id_pbt,$id_kunci_kn){
		$this->db->select('no_bil_kn');
		$this->db->from('kn_bayaran_pbt');
		$this->db->where('id_pbt', $id_pbt);
		$this->db->where('id_kunci_kn', $id_kunci_kn);
		$this->db->group_by('id_kunci_kn'); 
		$this->db->limit(1);
		$query = $this->db->get();
        if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}
	}



	function count_bulantahun_resit($id_pbt,$id_bayaran){
		$query = $this->db->query('SELECT * FROM `bayaran_bulan`
				join hotels on hotels.id = bayaran_bulan.id_hotel
				where hotels.id_pbt = '.$id_pbt.'
				and bayaran_bulan.id = '.$id_bayaran.'
				'); 
	   if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}   		
	}

	function sum_all_bayaran($id_bayaran){
		$query = $this->db->query('select sum(bayaran) as bayaran
				from bayaran_resit
				where id_bayaran_bulan = '.$id_bayaran.'
				limit 1
				'); 
	   if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}   		
	}
	function sum_bayaran_resit($id_bayaran){
		$this->db->select('sum(bayaran) as bayaran');
		$this->db->from('bayaran_resit');
		$this->db->where('id_bayaran_bulan', $id_bayaran);
		$this->db->where('status_resit <>', '2');
		$this->db->group_by("id_bayaran_bulan"); 
		$this->db->limit(1);
		$query = $this->db->get();
        if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}
	}
	
	function last_bayaran_resit($id_bayaran){
		$this->db->select('*');
		$this->db->from('bayaran_resit');
		$this->db->where('id_bayaran_bulan', $id_bayaran);
		$this->db->where('status_resit <>', '2');
		$this->db->order_by("id", "asc"); 
		$this->db->limit(1);
		$query = $this->db->get();
        if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}
	}
	
	function search_bayaran_resit($resit){
		$this->db->select('*');
		$this->db->from('bayaran_resit');
	    $this->db->where('resit', $resit);
		$this->db->limit(1);
		$query = $this->db->get();
        if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}
	}

	function jumlah_telah_bayar($resit){
		$this->db->select('sum(bayaran) as total');
		$this->db->from('bayaran_resit');
	    $this->db->where('id_bayaran_bulan', $resit);
		$this->db->limit(1);
		$query = $this->db->get();
        if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}
	}



	function topup_bayaran_resit($resit){
		$this->db->select('*');
		$this->db->from('bayaran_resit');
		$this->db->join('bayaran_bulan','bayaran_resit.id_bayaran_bulan = bayaran_bulan.id');
	    	$this->db->where('resit', $resit);
		$this->db->limit(1);
		$query = $this->db->get();
        if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}
	}
	
	function update_bayaran_resit($form_data,$resit){
		$this->db->where('resit', $resit);
	    	$this->db->update('bayaran_resit', $form_data); 
		if ($this->db->affected_rows() == '1'){
			return TRUE;
		}
		return FALSE;
	}
	
	// Laporan pembayaran by hotel mengikut PBT.. View by tahun.. Semua hotel mengikut PBT
	function laporan_bil_hotel_by_pbt($id_pbt,$tahun){
		$this->db->select('hotels.nama_hotel,hotels.no_lesen,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=1 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 3 and bayaran_resit.status_resit <> 2 limit 1) as jan,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=2 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 3 and bayaran_resit.status_resit <> 2 limit 1) as feb,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=3 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 3 and bayaran_resit.status_resit <> 2 limit 1) as mac,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=4 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 3 and bayaran_resit.status_resit <> 2 limit 1) as apr,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=5 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 3 and bayaran_resit.status_resit <> 2 limit 1) as mei,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=6 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 3 and bayaran_resit.status_resit <> 2 limit 1) as jun,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=7 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 3 and bayaran_resit.status_resit <> 2 limit 1) as jul,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=8 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 3 and bayaran_resit.status_resit <> 2 limit 1) as ogo,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=9 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 3 and bayaran_resit.status_resit <> 2 limit 1) as sep,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=10 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 3 and bayaran_resit.status_resit <> 2 limit 1) as okt,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=11 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 3 and bayaran_resit.status_resit <> 2 limit 1) as nov,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=12 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 3 and bayaran_resit.status_resit <> 2 limit 1) as dis,');
		$this->db->from('hotels');
		$this->db->where('hotels.id_pbt', $id_pbt);
		$this->db->where('hotels.status_hotel <>', '3');
		$this->db->where("(hotels.tarikh_tamat = '0000-00-00' OR year(hotels.tarikh_tamat) >= $tahun)");
		//$this->db->where('hotels.status_hotel', 1);
		$this->db->order_by("hotels.nama_hotel", "asc");	
	    $query = $this->db->get();
        return $query->result();
	}

	function laporan_isytihar_hotel_by_pbt($id_pbt,$tahun){
			$this->db->select('hotels.nama_hotel,hotels.no_lesen,
			(select sum(bayaran_bulan.jumlah) as jumlah from bayaran_bulan where bayaran_bulan.bulan=1 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_bulan.status_bayaran <> 2 limit 1) as jan,
			(select sum(bayaran_bulan.jumlah) as jumlah from bayaran_bulan where bayaran_bulan.bulan=2 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_bulan.status_bayaran <> 2 limit 1) as feb,
			(select sum(bayaran_bulan.jumlah) as jumlah from bayaran_bulan where bayaran_bulan.bulan=3 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_bulan.status_bayaran <> 2 limit 1) as mac,
			(select sum(bayaran_bulan.jumlah) as jumlah from bayaran_bulan where bayaran_bulan.bulan=4 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_bulan.status_bayaran <> 2 limit 1) as apr,
			(select sum(bayaran_bulan.jumlah) as jumlah from bayaran_bulan where bayaran_bulan.bulan=5 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_bulan.status_bayaran <> 2 limit 1) as mei,
			(select sum(bayaran_bulan.jumlah) as jumlah from bayaran_bulan where bayaran_bulan.bulan=6 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_bulan.status_bayaran <> 2 limit 1) as jun,
			(select sum(bayaran_bulan.jumlah) as jumlah from bayaran_bulan where bayaran_bulan.bulan=7 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_bulan.status_bayaran <> 2 limit 1) as jul,
			(select sum(bayaran_bulan.jumlah) as jumlah from bayaran_bulan where bayaran_bulan.bulan=8 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_bulan.status_bayaran <> 2 limit 1) as ogo,
			(select sum(bayaran_bulan.jumlah) as jumlah from bayaran_bulan where bayaran_bulan.bulan=9 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_bulan.status_bayaran <> 2 limit 1) as sep,
			(select sum(bayaran_bulan.jumlah) as jumlah from bayaran_bulan where bayaran_bulan.bulan=10 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_bulan.status_bayaran <> 2 limit 1) as okt,
			(select sum(bayaran_bulan.jumlah) as jumlah from bayaran_bulan where bayaran_bulan.bulan=11 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_bulan.status_bayaran <> 2 limit 1) as nov,
			(select sum(bayaran_bulan.jumlah) as jumlah from bayaran_bulan where bayaran_bulan.bulan=12 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_bulan.status_bayaran <> 2 limit 1) as dis,');
			$this->db->from('hotels');
			$this->db->where('hotels.id_pbt', $id_pbt);
			$this->db->where('hotels.status_hotel <>', '3');
			$this->db->where("(hotels.tarikh_tamat = '0000-00-00' OR year(hotels.tarikh_tamat) >= $tahun)");
			//$this->db->where('hotels.status_hotel', 1);
			$this->db->order_by("hotels.nama_hotel", "asc");	
			$query = $this->db->get();
			return $query->result();
		}



	function laporan_bil_hotel_pbt_total($id_pbt,$tahun,$month1,$month2){
	
		$this->db->select('hotels.nama_hotel,hotels.no_lesen,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=1 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 2 limit 1) as jan,
		(select bayaran_bulan.jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=1 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 2 limit 1) as jan_jum,
		(select bayaran_bulan.jumlah_bilik from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=1 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 2 limit 1) as jum_bilik,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=2 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 2 limit 1) as feb,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=3 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 2 limit 1) as mac,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=4 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 2 limit 1) as apr,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=5 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 2 limit 1) as mei,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=6 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 2 limit 1) as jun,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=7 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 2 limit 1) as jul,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=8 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 2 limit 1) as ogo,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=9 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 2 limit 1) as sep,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=10 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 2 limit 1) as okt,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=11 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 2 limit 1) as nov,
		(select sum(bayaran_resit.bayaran) as jumlah from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan=bayaran_bulan.id where bayaran_bulan.bulan=12 and bayaran_bulan.tahun='.$tahun.' and bayaran_bulan.id_hotel=hotels.id and bayaran_resit.status_resit <> 2 limit 1) as dis,');
		$this->db->from('hotels');
		//$this->db->join('bayaran_bulan','hotels.id = bayaran_bulan.id_hotel','left');
		//$this->db->group_by("bayaran_bulanproperties.id");
		$this->db->where('hotels.id_pbt', $id_pbt);
		//$this->db->where('hotels.status_hotel', 1);
		$this->db->order_by("hotels.nama_hotel", "asc");	
	    $query = $this->db->get();
        return $query->result();
		}


	function sum_pecahan1_copy($tahun,$bulan,$id_pbt){
		$query = $this->db->query('SELECT ROUND(SUM(bayaran_resit.bayaran), 2) as bayaran_kn FROM bayaran_resit 
		join bayaran_bulan on bayaran_resit.id_bayaran_bulan = bayaran_bulan.id 
		join hotels on hotels.id = bayaran_bulan.id_hotel WHERE bayaran_bulan.tahun = '.$tahun.' and bayaran_resit.status = "baru"
		and bayaran_bulan.bulan='.$bulan.' and hotels.id_pbt='.$id_pbt);
		if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return array();
		}
	}
	
	function sum_pecahan2($tarikh_kunci,$id_pbt,$tahun,$bulan){
		$query = $this->db->query('SELECT ROUND(SUM(jumlah), 2) as bayaran_kn,tahun,bulan,tarikh_kunci,id_pbt,id_kunci_kn FROM kn_bayaran_pbt 
		WHERE tahun = '.$tahun.' 
		and bulan='.$bulan.'
		and status_bayar = "ok"
		and tarikh_kunci= "'.$tarikh_kunci.'" 
		and id_pbt='.$id_pbt);
		if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return array();
		}
	}


	function sum_pecahan1($tahun,$bulan,$id_pbt){
		$query = $this->db->query('SELECT ROUND(SUM(bayaran_resit.bayaran), 2) as bayaran_kn FROM bayaran_resit 
		join bayaran_bulan on bayaran_resit.id_bayaran_bulan = bayaran_bulan.id 
		join hotels on hotels.id = bayaran_bulan.id_hotel 
		WHERE bayaran_bulan.tahun = '.$tahun.' 
		and bayaran_resit.status = "baru"
		and bayaran_resit.id_pbt = '.$id_pbt.'
		and bayaran_resit.status_bayar_ukt is NULL
		and bayaran_bulan.bulan='.$bulan.' and hotels.id_pbt='.$id_pbt);
		
		//sql untuk keluarkan semua id
		//select bayaran_resit.id, bayaran_resit.id_pbt,bayaran_bulan.tahun, bayaran_bulan.bulan, (select ROUND(SUM(bayaran_resit.bayaran), 2) as bayaran_kn 
		//from bayaran_bulan join bayaran_resit on bayaran_resit.id_bayaran_bulan = bayaran_bulan.id 
		//join hotels on hotels.id = bayaran_bulan.id_hotel 
		//left join kn_bayaran on bayaran_resit.id = kn_bayaran.id_resit)as bayaran_kn from bayaran_bulan 
		//join (select ROUND(SUM(bayaran_resit.bayaran), 2) as bayaran_kn 
		//from bayaran_bulan 
		//join bayaran_resit on bayaran_resit.id_bayaran_bulan = bayaran_bulan.id 
		//join hotels on hotels.id = bayaran_bulan.id_hotel left join kn_bayaran on bayaran_resit.id = kn_bayaran.id_resit )as test 
		//join bayaran_resit on bayaran_resit.id_bayaran_bulan = bayaran_bulan.id 
		//join hotels on hotels.id = bayaran_bulan.id_hotel 
		//left join kn_bayaran on bayaran_resit.id = kn_bayaran.id_resit 
		//WHERE bayaran_bulan.tahun = '.$tahun.' 
		//and bayaran_resit.status = "baru" 
		//and bayaran_resit.status_bayar_ukt is empty
		//and bayaran_bulan.bulan='.$bulan.' and hotels.id_pbt='.$id_pbt); 
		if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return array();
		}
	}
	
function laporan_tunggakan_hotel($id_pbt,$tahun){

		$query = $this->db->query('SELECT bayaran_bulan.tahun,hotels.nama_hotel,bayaran_resit.no_resit,sum(bayaran_bulan.jumlah) as j_p_b,
					sum(bayaran_resit.bayaran) as t_bayar, (sum(bayaran_bulan.jumlah)-sum(bayaran_resit.bayaran)) tunggakan  
					FROM bayaran_resit					
					left join bayaran_bulan on bayaran_bulan.id = bayaran_resit.id_bayaran_bulan
					join hotels on bayaran_bulan.id_hotel = hotels.id
					where bayaran_resit.id_pbt = '.$id_pbt.' 
					and bayaran_bulan.tahun = "'.$tahun.'"
					and bayaran_bulan.status_bayaran <> "2"
					and bayaran_resit.status_resit <> "2"
					group by hotels.id
					order by hotels.nama_hotel'); 
	   	  return $query->result();   		
		}


function update_resit($form_data,$id_bayar){
echo $id_bayar;
	   	$this->db->where('id', $id_bayar);
		$this->db->update('bayaran_resit', $form_data);
		
		if ($this->db->affected_rows() >= '1'){
			return TRUE;
		}
		return FALSE;
	}


function update_resit_batal($form_data2,$bulan,$tahun,$id_hotel,$id){
		
	   	$this->db->where('tahun', $tahun);
		$this->db->where('bulan', $bulan);
		$this->db->where('id_hotel', $id_hotel);
		$this->db->where('id <>', $id);
		$this->db->where('status_bayaran <>', '2');
		$this->db->update('bayaran_bulan', $form_data2);
		
		if ($this->db->affected_rows() >= '1'){
			return TRUE;
		}
		return FALSE;
	}

function update_resit_batal2($form_data2,$bulan,$tahun,$id_hotel,$id){
		
	   	$this->db->where('tahun', '2023');
		$this->db->where('bulan', '4');
		$this->db->where('id_hotel', '330');
		$this->db->where('id', $id);
		$this->db->where('status_bayaran <>', '2');
		$this->db->update('bayaran_bulan', $form_data2);
		
		if ($this->db->affected_rows() >= '1'){
			return TRUE;
		}
		return FALSE;
	}


function count_bil_kn_lock($id_kunci_kn_pbt){
		$query = $this->db->query('select bayaran_bulan.id,bayaran_bulan.tahun,bayaran_bulan.bulan,sum(bayaran_resit.bayaran) as jumlah from bayaran_resit
		left join bayaran_bulan on bayaran_bulan.id=bayaran_resit.id_bayaran_bulan
		where bayaran_resit.id_kunci_kn_pbt='.$id_kunci_kn_pbt.'
		GROUP BY bayaran_bulan.tahun,bayaran_bulan.bulan
		order by bayaran_bulan.tahun,bayaran_bulan.bulan'); 
	 	return $query->result();
	   		
	}


	


function cnt_row_resit($bulan,$tahun,$id_hotel){
		$this->db->select('count(id) as t_row');
		$this->db->from('bayaran_bulan');
		$this->db->where('bayaran_bulan.tahun', $tahun);
		$this->db->where('bayaran_bulan.bulan', $bulan);
		$this->db->where('bayaran_bulan.id_hotel', $id_hotel);
    	        $query = $this->db->get();
        return $query->result();
	}

	function get_laporan_ringkasan_pbt_tahunan(){
		$this->db->select('*');
		$this->db->from('bayaran_resit');
		$this->db->join('bayaran_bulan', 'bayaran_resit.id_bayaran_bulan=bayaran_bulan.id');
		$this->db->group_by('bayaran_bulan.tahun');
		$this->db->order_by('bayaran_bulan.tahun');
		$query = $this->db->get();
		return $query->result();
	}

	function get_bayaran_resit_semasa(){
		$this->db->select('*');
		$this->db->from('bayaran_resit');
		$this->db->where('status_bayaran', 'semasa');
		$this->db->group_by('year(tarikh_bayaran)');
		$query = $this->db->get();
		return $query->result();
	}

	function get_sum_bayaran_by_tahun_pbt($tahun, $id_pbt){
		$this->db->select_sum('bayaran');
		$this->db->from('bayaran_resit');
		$this->db->where('YEAR(bayaran_resit.tarikh_bayaran)', $tahun);
		$this->db->where('bayaran_resit.id_pbt', $id_pbt);
		$this->db->where('bayaran_resit.status_resit <>', '2');
		$this->db->where('bayaran_resit.status_resit <>', '3');
		$query = $this->db->get();
		if( $query->num_rows() > 0 ) {
			return $query->row();
		} else {
			return false;
		}
	}

	function get_sum_bayaran_by_pbt($id_pbt){
		$this->db->select_sum('bayaran');
		$this->db->from('bayaran_resit');
		$this->db->join('bayaran_bulan', 'bayaran_resit.id_bayaran_bulan=bayaran_bulan.id');
		$this->db->where('bayaran_resit.id_pbt', $id_pbt);
		$this->db->where('bayaran_resit.status_resit <>', '2');
		$this->db->where('bayaran_resit.status_resit <>', '3');
		$query = $this->db->get();
		if( $query->num_rows() > 0 ) {
			return $query->row();
		} else {
			return false;
		}
	}

	function get_sum_bayaran_by_pbt_2($id_pbt){
		$this->db->select_sum('bayaran');
		$this->db->from('bayaran_resit');
		$this->db->join('bayaran_bulan', 'bayaran_resit.id_bayaran_bulan=bayaran_bulan.id');
		$this->db->where('bayaran_resit.id_pbt', $id_pbt);
		$this->db->where('bayaran_resit.status_resit <>', 2);
		$query = $this->db->get();
		if( $query->num_rows() > 0 ) {
			return $query->row();
		} else {
			return false;
		}
	}

	function get_laporan_ringkasan_ukt_tahunan(){
		$this->db->select('*');
		$this->db->from('bayaran_resit');
		$this->db->join('bayaran_bulan', 'bayaran_resit.id_bayaran_bulan=bayaran_bulan.id');
		$this->db->where('bayaran_resit.status_resit <>', 2);
		$this->db->group_by('bayaran_bulan.tahun');
		$this->db->order_by('bayaran_bulan.tahun');
		$query = $this->db->get();
		return $query->result();
	}

	function get_sum_bayaran_by_tahun_pbt_3($tahun, $id_pbt){
		$this->db->select_sum('bayaran');
		$this->db->from('bayaran_resit');
		$this->db->join('bayaran_bulan', 'bayaran_resit.id_bayaran_bulan=bayaran_bulan.id');
		$this->db->join('hotels', 'bayaran_bulan.id_hotel=hotels.id', 'left');
		$this->db->where('bayaran_bulan.tahun', $tahun);
		$this->db->where('bayaran_resit.id_pbt', $id_pbt);
		$this->db->where('bayaran_resit.status_resit <>', 2);
		$this->db->where('bayaran_bulan.status_bayaran <>', 2);
		$this->db->where('hotels.status_hotel <>', 3);
		$query = $this->db->get();
		if( $query->num_rows() > 0 ) {
			return $query->row();
		} else {
			return false;
		}
	}

	function get_sum_bayaran_by_pbt_3($id_pbt){
		$this->db->select_sum('bayaran');
		$this->db->from('bayaran_resit');
		$this->db->join('bayaran_bulan', 'bayaran_resit.id_bayaran_bulan=bayaran_bulan.id');
		$this->db->join('hotels', 'bayaran_bulan.id_hotel=hotels.id', 'left');
		$this->db->where('bayaran_resit.id_pbt', $id_pbt);
		$this->db->where('bayaran_resit.status_resit <>', 2);
		$this->db->where('bayaran_resit.status_resit <>', 3);
		$this->db->where('bayaran_bulan.status_bayaran <>', 2);
		$this->db->where('hotels.status_hotel <>', 3);
		$query = $this->db->get();
		if( $query->num_rows() > 0 ) {
			return $query->row();
		} else {
			return false;
		}
	}
}
