<?php
class User_model extends CI_Model {

    function __construct(){
        // Call the Model constructor
        parent::__construct();
    }
	
	function daftar_user($form_data){
	    $this->db->insert('jabatan_users', $form_data);
		if ($this->db->affected_rows() == '1'){
			return true;
		}
		return false;
	}
	
	function detail_user($id){
	     $this->db->select('*');
        $query = $this->db->where('id', $id)->limit(1)->get('jabatan_users'); 
        if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return array();
		}
	}
	
	function ubahsuai_user($form_data,$id){
	    $this->db->where('id', $id);
	    $this->db->update('jabatan_users', $form_data); 
		if ($this->db->affected_rows() == '1'){
			return TRUE;
		}
		return FALSE;
	}
	
	function check_old_psw($old_psw,$id){
	    $this->db->select('*');
	    $this->db->from('jabatan_users');
	    $this->db->where('id', $id);
	    $this->db->where('katalaluan', $old_psw);
	    $this->db->limit(1);
	    $query = $this->db->get();
		if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return false;
		}
	}
	
	function count_users(){
		$this->db->select('jabatan.nama_jabatan,jabatan_users.id,jabatan_users.nama,jabatan_users.noic,jabatan_users.aktif,jabatan.kat_jabatan');
		$this->db->from('jabatan_users');
		$this->db->join('jabatan','jabatan.id = jabatan_users.id_jabatan');
	    $query = $this->db->get();
		$rowcount = $query->num_rows();
        return $rowcount;
	}
	
	function paging_users($limit = NULL, $offset = NULL){
		$this->db->select('jabatan.nama_jabatan,jabatan_users.id,jabatan_users.nama,jabatan_users.noic,jabatan_users.aktif,jabatan.kat_jabatan');
		$this->db->from('jabatan_users');
		$this->db->join('jabatan','jabatan.id = jabatan_users.id_jabatan');
		$this->db->order_by("jabatan_users.id", "desc"); 
		$this->db->limit( $limit, $offset );
	    $query = $this->db->get();
        return $query->result();
    }
	
}
