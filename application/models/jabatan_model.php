<?php
class Jabatan_model extends CI_Model {

    function __construct(){
        // Call the Model constructor
        parent::__construct();
    }
	
	public function daftar_jabatan($form_data){
	    $this->db->insert('jabatan', $form_data);
		if ($this->db->affected_rows() == '1'){
			return true;
		}
		return false;
	}
	
	function senarai_jabatan(){
	    $this->db->select('*');
		$this->db->from('jabatan');
		$query = $this->db->get();
		return $query->result();
	}

	function senarai_admin($id_user,$id_jabatan){
	    $this->db->select('*');
		$this->db->from('jabatan_users');
		$this->db->join('jabatan','jabatan.id = jabatan_users.id_jabatan');
		$this->db->where('jabatan_users.id',$id_user);
		$this->db->where('id_jabatan',$id_jabatan);
		 $query = $this -> db -> get();
		if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return false;
		}
	}

	function senarai_jabatan_drop(){
	    $this->db->select('*');
		$this->db->from('jabatan');
		$this->db->where('kat_jabatan <>', '2');
		$query = $this->db->get();
		return $query->result();
	}
	
	public function detail_jabatan($id){
	    $this->db->select('*');
        $query = $this->db->where('id', $id)->limit(1)->get('jabatan'); 
        if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return array();
		}
	}
	
	public function ubahsuai_jabatan($form_data,$id){
	    $this->db->where('id', $id);
	    $this->db->update('jabatan', $form_data); 
		if ($this->db->affected_rows() == '1'){
			return TRUE;
		}
		return FALSE;
	}
	
	public function buang_jabatan($id){
	    $this->db->delete('jabatan', array('id' => $id)); 
		return ($this->db->affected_rows() > 0) ? TRUE : FALSE;
	}
	
	function show_jabatan_only(){
		$this->db->select('*');
		$this->db->from('jabatan');
		$this->db->where("kat_jabatan !=", "1");
	    $query = $this->db->get();
        return $query->result();
	}

	function show_pbt_only(){
		$this->db->select('*');
		$this->db->from('jabatan');
		$this->db->where("kat_jabatan", "1");
	    $query = $this->db->get();
        return $query->result();
	}

	function show_pbt_only2(){
		$id_pbt = $this->session->userdata('id_pbt');
		$this->db->select('*');
		$this->db->from('jabatan');
		$this->db->where("id", $id_pbt);
	    $query = $this->db->get();
        return $query->result();
	}	

	function kat_hotel(){
		$this->db->select('*');
		$this->db->from('kategori_hotel');
		//$this->db->where("kat_jabatan", "1");
	    $query = $this->db->get();
        return $query->result();
	}



function tahun(){
		$this->db->select('*');
		$this->db->from('tahun');
		//$this->db->where("kat_jabatan", "1");
	    $query = $this->db->get();
        return $query->result();
	}



	public function tambah_berita($form_data){
	    $this->db->insert('tbl_berita', $form_data);
		if ($this->db->affected_rows() == '1'){
			return true;
		}
		return false;
	}
	
	public function ubahsuai_berita($form_data,$id){
	    $this->db->where('id', $id);
	    $this->db->update('tbl_berita', $form_data); 
		if ($this->db->affected_rows() == '1'){
			return TRUE;
		}
		return FALSE;
	}

	function get_jabatan_by_id($id_jab){
		$this->db->select('id');
		$this->db->from('jabatan');
		$this->db->where('kat_jabatan', 1);
		$this->db->where('id', $id_jab);
		$this->db->order_by('rank', 'asc');
		$query = $this->db->get();
		return $query->result();
	}

	function get_jabatan_by_kat_jabatan(){
		$this->db->select('id,nama_singkat');
		$this->db->from('jabatan');
		$this->db->where('kat_jabatan', 1);
		$this->db->order_by('rank', 'asc');
		$query = $this->db->get();
		return $query->result();
	}
}