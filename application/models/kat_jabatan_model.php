<?php
class Kat_jabatan_model extends CI_Model {

    function __construct(){
        // Call the Model constructor
        parent::__construct();
    }

	public function daftar_kat_jabatan($form_data){
	    $this->db->insert('kat_jabatan', $form_data);
		if ($this->db->affected_rows() == '1'){
			return true;
		}
		return false;
	}
	
	function senarai_kat_jabatan(){
	    $this->db->select('*');
		$this->db->from('kat_jabatan');
		$query = $this->db->get();
		return $query->result();
	}
	
	public function detail_kat_jabatan($id){
	     $this->db->select('*');
        $query = $this->db->where('id', $id)->limit(1)->get('kat_jabatan'); 
        if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return array();
		}
	}
	public function ubahsuai_kat_jabatan($form_data,$id){
	    $this->db->where('id', $id);
	    $this->db->update('kat_jabatan', $form_data); 
		if ($this->db->affected_rows() == '1'){
			return TRUE;
		}
		return FALSE;
	}
	
	public function buang_kat_jabatan($id){
	    $this->db->delete('kat_jabatan', array('id' => $id)); 
		return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
	}
	
}