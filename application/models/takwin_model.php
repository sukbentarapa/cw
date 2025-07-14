<?php
class Takwin_model extends CI_Model {

    function __construct(){
        parent::__construct();
    }
	
	function add_takwin($form_data){
	    $this->db->insert('takwin', $form_data);
		if ($this->db->affected_rows() == '1'){
			return true;
		}
		return false;
	}
	
	function senarai_takwin($tahun){
		$this->db->select('*');
		$this->db->from('takwin');
	    $query = $this->db->get();
        return $query->result();
    }
	
	function ubahsuai_takwim($form_data,$id){
	    $this->db->where('id', $id);
	    $this->db->update('takwin', $form_data); 
		if ($this->db->affected_rows() == '1'){
			return TRUE;
		}
		return FALSE;
	}
	
	function detail_takwim_id($id){
		$query = $this->db->query('select * from takwin where id= '.$id.' limit 1');
		if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}
	}
	
	function check_bayaran($bulan,$tahun){
		$query = $this->db->query('select * from takwin where tahun= '.$tahun.' and bulan='.$bulan.' limit 1');
		if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}
	}
	
	function check_bayaran1($bulan,$tahun){
		$query = $this->db->query('select * from takwin where tahun= '.$tahun.' and bulan='.$bulan.' limit 1');
		if( $query->num_rows() > 0 ) {
            return TRUE;
        } else {
            return FALSE;
		}
	}
	
	function query_takwin_tahun($tahun){
		$this->db->select('*');
		$this->db->from('takwin');
		$this->db->where('tahun', $tahun);
	    $query = $this->db->get();
		// $rowcount = $query->num_rows();
        return $query->result();
	}
	
	function query_takwin_tahun1($tahun,$bulan){
		$query = $this->db->query('select * from takwin where tahun= '.$tahun.' and bulan='.$bulan.' limit 1');
		if($query->num_rows() > 0) {
            return $query->row();
        }else{
            return FALSE;
		}
		
	}
	
}