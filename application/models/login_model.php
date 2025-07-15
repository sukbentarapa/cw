<?php
class Login_model extends CI_Model{

    function __construct(){
        parent::__construct();
    }
	
	public function login_user($no_lesen,$katalaluan){
	    $this->db->select('*');
	    $this->db->from('hotels');
	    $this->db->where('no_lesen = ' . "'" . $no_lesen. "'");
	    $this->db->where('katalaluan = ' . "'" . $katalaluan . "'");
	    $this->db->limit(1);
	    $query = $this->db->get();
		if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return false;
		}
	}
	
	public function login_user_lesen($no_lesen){
	    $this->db->select('*');
	    $this->db->from('hotels');
	    $this->db->where('no_lesen = ' . "'" . $no_lesen. "'");
	    $this->db->limit(1);
	    $query = $this->db->get();
		if( $query->num_rows() > 0 ) {
            return TRUE;
        } else {
            return FALSE;
		}
	}
	
	public function login_pbt($noic,$katalaluan){
	    $this->db->select('jabatan_users.nama,jabatan_users.id,jabatan_users.id_jabatan,jabatan.nama_jabatan');
	    $this->db->from('jabatan_users');
		$this->db->join('jabatan','jabatan.id = jabatan_users.id_jabatan');
	    $this->db->where('jabatan_users.noic',$noic);
	    $this->db->where('katalaluan' ,$katalaluan);
		$this->db->where('jabatan.kat_jabatan',1);
	    $this->db->limit(1);
	    $query = $this->db->get();
		if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return false;
		}
	}
	
	public function login_pbt_ic($noic){
	    $this->db->select('jabatan_users.nama,jabatan_users.id,jabatan_users.id_jabatan');
	    $this->db->from('jabatan_users');
		$this->db->join('jabatan','jabatan.id = jabatan_users.id_jabatan');
	    $this->db->where('jabatan_users.noic',$noic);
		$this->db->where('jabatan.kat_jabatan',1);
	    $this->db->limit(1);
	    $query = $this->db->get();
		if( $query->num_rows() > 0 ) {
            return TRUE;
        } else {
            return FALSE;
		}
	}
	
	public function login_ukt($noic,$katalaluan){
	   $this->db->select('jabatan_users.id,jabatan_users.id_jabatan,jabatan_users.nama');
	    $this->db->from('jabatan_users');
		$this->db->join('jabatan','jabatan.id = jabatan_users.id_jabatan');
	    $this->db->where('jabatan_users.noic',$noic);
	    $this->db->where('katalaluan' ,$katalaluan);
		$this->db->where('jabatan.kat_jabatan',2);
	    $this->db->limit(1);
	    $query = $this -> db -> get();
		if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return false;
		}
	}
	
	public function login_ukt_ic($noic){
	    $this->db->select('jabatan_users.id,jabatan_users.id_jabatan');
	    $this->db->from('jabatan_users');
		$this->db->join('jabatan','jabatan.id = jabatan_users.id_jabatan');
	    $this->db->where('jabatan_users.noic',$noic);
		$this->db->where('jabatan.kat_jabatan',2);
	    $this->db->limit(1);
	    $query = $this -> db -> get();
		if( $query->num_rows() > 0 ) {
            return TRUE;
        } else {
            return FALSE;
		}
	}
		
	
}
?>