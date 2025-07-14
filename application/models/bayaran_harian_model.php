<?php
class Bayaran_harian_model extends CI_Model {

    function __construct(){
        // Call the Model constructor
        parent::__construct();
    }
	
	function kunci_kutipan($form_data){
	    $this->db->insert('bayaran_harian', $form_data);
		if ($this->db->affected_rows() == '1'){
			return true;
		}
		return false;
	}
	
	// carian bil
	function carian_isytihar_bil($tahun,$bulan,$iduser){
		$this->db->select('*');
		$this->db->from('bayaran_harian');
		$this->db->where('MONTH(tarikh_bayaran)', $bulan);
		$this->db->where('YEAR(tarikh_bayaran)', $tahun);
		$this->db->where('id_hotel', $iduser);
	    $query = $this->db->get();
        return $query->result();
    }
	
	// Untuk check jika tarikh dan id hotel telah wujud dalam pengkalan data
	function check_kunci_kutipan($tarikh,$id_user){
		$this->db->select('*');
		$this->db->from('bayaran_harian');
		$this->db->where('tarikh_bayaran', $tarikh);
		$this->db->where('id_hotel', $id_user);
		$this->db->limit(1);
		$query = $this->db->get();
        if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}
	}
    	function bilik($tahun,$bulan,$iduser){
		$this->db->select('*');
		$this->db->from('hotels');
		//$this->db->where('MONTH(tarikh_bayaran)', $bulan);
		//$this->db->where('YEAR(tarikh_bayaran)', $tahun);
		$this->db->where('id', $iduser);
	    $query = $this->db->get();
        return $query->result();
    }	

	function ubahsuai_kunci_kutipan($form_data,$tarikh,$id_user){
	    $this->db->where('tarikh_bayaran', $tarikh);
		$this->db->where('id_hotel', $id_user);
	    $this->db->update('bayaran_harian', $form_data); 
		if ($this->db->affected_rows() == '1'){
			return TRUE;
		}
		return FALSE;
	}
	
	////////update table bayaran harian jika resit batal/////////
	function ubahsuai_harian_batal($form_data,$id_hotel,$bulan,$tahun){
		$this->db->where('id_hotel', $id_hotel);
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);
	    $this->db->update('bayaran_harian', $form_data); 
		if ($this->db->affected_rows() == '1'){
			return TRUE;
		}
		return FALSE;
	}
	function bayaran_harian_baru($form_data,$id_hotel,$bulan,$tahun,$last_day){
		$this->db->where('id_hotel', $id_hotel);
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);
		$this->db->where('tarikh_bayaran', $last_day);
	    $this->db->update('bayaran_harian', $form_data); 
		if ($this->db->affected_rows() == '1'){
			return TRUE;
		}
		return FALSE;
	}
	/////////////////////////////////////////////////////////////////
	
	// Untuk senarai bil mengikut id bayaran1. 2-2-2014
	// function query_bayaran_harian($id_bayaran){
		// $this->db->select('*');
		// $this->db->from('bayaran_harian');
		// $this->db->join('bayaran_bu','id = id_bil'); 
		// $this->db->where('id_bayaran', $id_bayaran);
	    // $query = $this->db->get();
        // return $query->result();
    // }

	function upd_bayaran_harian($current_year,$current_month,$iduser){
	    $this->db->set('status_kunci', 'true');
	    $this->db->where('tahun', $current_year);
	     $this->db->where('bulan', $current_month);
		$this->db->where('id_hotel', $iduser);
	    $this->db->update('bayaran_harian', $form_data); 
		if ($this->db->affected_rows() > '0'){
			return TRUE;
		}
		return FALSE;
	}



	
}	