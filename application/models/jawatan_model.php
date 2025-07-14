<?php
class Jawatan_model extends CI_Model {

    function __construct(){
        // Call the Model constructor
        parent::__construct();
    }
	
	public function daftar_jawatan($form_data){
	    $this->db->insert('jawatan', $form_data);
		if ($this->db->affected_rows() == '1'){
			return true;
		}
		return false;
	}
	
	function senarai_jawatan(){
	    $this->db->select('*');
		$this->db->from('jawatan');
		$query = $this->db->get();
		return $query->result();
	}
	
	public function detail_jawatan($id){
	    $this->db->select('*');
        $query = $this->db->where('id', $id)->limit(1)->get('jawatan'); 
        if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return array();
		}
	}
	
	public function ubahsuai_jawatan($form_data,$id){
	    $this->db->where('id', $id);
	    $this->db->update('jawatan', $form_data); 
		if ($this->db->affected_rows() == '1'){
			return TRUE;
		}
		return FALSE;
	}
	
	public function buang_jawatan($id){
	    $this->db->delete('jawatan', array('id' => $id)); 
		return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
	}
}