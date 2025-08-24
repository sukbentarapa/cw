<?php
class Hotel_model extends CI_Model {

    function __construct(){
        // Call the Model constructor
        parent::__construct();
    }
	
	function daftar_pengusaha($form_data){
	    $this->db->insert('hotels', $form_data);
		if ($this->db->affected_rows() == '1'){
			return true;
		}
		return false;
	}
	
	function detail_pengusaha($id){
	    $this->db->select('*');
        $query = $this->db->where('id', $id)->limit(1)->get('hotels'); 
        if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return array();
		}
	}

	public function check_search($limit = NULL, $offset = NULL){	
		$this->session->unset_userdata('nama_hotel');
		$this->session->unset_userdata('tarikh_kunci');
		$this->session->unset_userdata('pbt');
		$this->session->unset_userdata('nolesen');
		
		$nama_hotel = $this->input->post('nama_hotel', true );
		$tarikh_kunci = $this->input->post('tarikh_kunci');
		$pbt = $this->input->post('pbt');
		$nolesen = $this->input->post('nolesen');
		
		if(!empty($nama_hotel)){
			$this->session->set_userdata('nama_hotel', $nama_hotel);
		}

		if(!empty($tarikh_kunci)){
			$this->session->set_userdata('tarikh_kunci', $tarikh_kunci);
		}
		
		if(!empty($pbt)){
			$this->session->set_userdata('pbt', $pbt);
		}

		
		if(!empty($nolesen)){
			$this->session->set_userdata('nolesen', $nolesen);
		}

	}		

function detail_hotel(){
	   	$this->db->select('*');
		$this->db->from('hotels');
		//$this->db->order_by("property_types.property_ranking", "asc");
		$query = $this->db->get();
		return $query->result();
	}


function detail_berita(){
	   	$this->db->select('*');
		$this->db->from('tbl_berita');
		$this->db->order_by("tarikh", "asc"); 
		$this->db->where('status',1);
		$query = $this->db->get();
		return $query->result();
	}	

function detail_berita2($id){
	   	$this->db->select('*');
		$this->db->from('tbl_berita');
		$this->db->where('id = ' . "'" . $id. "'");
		//$this->db->order_by("property_types.property_ranking", "asc");
		$query = $this->db->get();
		return $query->result();
	}
	
function check_hotel($no_lesen){
	   	$this->db->select('*');
		$this->db->from('hotels');
		$this->db->where('no_lesen = ' . "'" . $no_lesen. "'");
		//$this->db->order_by("property_types.property_ranking", "asc");
		$query = $this->db->get();
		return $query->result();
	}
	
	function ubahsuai_pengusaha($form_data,$id){
	    $this->db->where('id', $id);
	    $this->db->update('hotels', $form_data); 
		if ($this->db->affected_rows() == '1'){
			return TRUE;
		}
		return FALSE;
	}
	function ubahsuai_password($form_data,$id){

	    $this->db->where('id', $id);
	    $this->db->update('hotels', $form_data); 
		if ($this->db->affected_rows() == '1'){
			return TRUE;
		}
		return FALSE;
	}
	// Untuk terlupa katalaluan
	function ubahsuai_pengusaha1($form_data,$no_lesen){
	    $this->db->where('no_lesen', $no_lesen);
	    $this->db->update('hotels', $form_data); 
		if ($this->db->affected_rows() == '1'){
			return TRUE;
		}
		return FALSE;
	}
	
	function check_old_psw($old_psw,$id){
	    $this->db->select('*');
	    $this->db->from('hotels');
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
	
	function count_pengusaha(){
		$id_pbt = $this->session->userdata('id_pbt');
		$this->db->select('*');
		$this->db->from('hotels');
		$this->db->where('id_pbt', $id_pbt);
		$this->db->where('status_hotel <>', 3);
	    $query = $this->db->get();
		$rowcount = $query->num_rows();
        return $rowcount;
	}	

		function count_pengusaha_aktif(){
		$id_pbt = $this->session->userdata('id_pbt');
		$this->db->select('*');
		$this->db->from('hotels');
		$this->db->where('id_pbt', $id_pbt);
		$this->db->where('status_hotel', 1);
	    $query = $this->db->get();
		$rowcount = $query->num_rows();
        return $rowcount;
	}
	function count_pengusaha_takaktif(){
		$id_pbt = $this->session->userdata('id_pbt');
		$this->db->select('*');
		$this->db->from('hotels');
		$this->db->where('id_pbt', $id_pbt);
		$this->db->where('status_hotel', 2);
	    $query = $this->db->get();
		$rowcount = $query->num_rows();
        return $rowcount;
	}

	function count_penyata(){
		$id_pbt = $this->session->userdata('id_pbt');
		$this->db->select('*');
		$this->db->from('kn_bayaran_pbt');
		$this->db->where('id_pbt', $id_pbt);
		if(!empty($this->session->userdata('tarikh_kunci'))){
		$this->db->where('tarikh_kunci', $this->session->userdata('tarikh_kunci'));
		}
		$this->db->group_by("kn_bayaran_pbt.id_kunci_kn");
	$query = $this->db->get();
	$rowcount = $query->num_rows();
        return $rowcount;
	}

	function count_penyata_ukt(){
		$this->db->select('*');
		$this->db->from('kn_bayaran_pbt');
		$this->db->join('jabatan','jabatan.id = kn_bayaran_pbt.id_pbt');
		$this->db->where('status_bayar', 'ok');
		$this->db->group_by("kn_bayaran_pbt.id_kunci_kn");
		$this->db->order_by("tarikh_kunci", "desc"); 
		if(!empty($this->session->userdata('tarikh_kunci'))){
		$this->db->like('tarikh_kunci', $this->session->userdata('tarikh_kunci'));
		}
		if(!empty($this->session->userdata('pbt'))){
		$this->db->like('jabatan.id', $this->session->userdata('pbt'));
		}
		
	$query = $this->db->get();
	$rowcount = $query->num_rows();
        return $rowcount;
	}


	function status_hotel(){
	   	$this->db->select('*');
		$this->db->from('status');
		//$this->db->order_by("property_types.property_ranking", "asc");
		$query = $this->db->get();
		return $query->result();
	}
	
	function kat_hotel(){
	   	$this->db->select('*');
		$this->db->from('kategori_hotel');
		//$this->db->order_by("property_types.property_ranking", "asc");
		$query = $this->db->get();
		return $query->result();
	}


	function paging_pengusaha_pbt($limit = NULL, $offset = NULL){
		$id_pbt = $this->session->userdata('id_pbt');
		$this->db->select('*');
		$this->db->from('hotels');
		$this->db->join('status','hotels.status_hotel = status.id_status');
		$this->db->where('id_pbt', $id_pbt);
		$this->db->where('status_hotel <>', 3);
		$this->db->order_by("nama_hotel", "asc"); 

        if(!empty($this->session->userdata('nama_hotel'))){
			$this->db->like('hotels.nama_hotel', $this->session->userdata('nama_hotel'));
		}

		if(!empty($this->session->userdata('nolesen'))){
			$this->db->like('hotels.no_lesen', $this->session->userdata('nolesen'));
		}

		$this->db->limit( $limit, $offset );
	
		
		$query = $this->db->get();
		return $query->result();
	}


		function paging_pengusaha_pbt_aktif($limit = NULL, $offset = NULL){
		$id_pbt = $this->session->userdata('id_pbt');
		$this->db->select('*');
		$this->db->from('hotels');
		$this->db->join('status','hotels.status_hotel = status.id_status');
		$this->db->where('id_pbt', $id_pbt);
		$this->db->where('status_hotel', 1);
		$this->db->order_by("nama_hotel", "asc"); 

		 if(!empty($this->session->userdata('nama_hotel'))){
			$this->db->like('hotels.nama_hotel', $this->session->userdata('nama_hotel'));
		}

		if(!empty($this->session->userdata('nolesen'))){
			$this->db->like('hotels.no_lesen', $this->session->userdata('nolesen'));
		}

		$this->db->limit( $limit, $offset );
	
		
		$query = $this->db->get();
		return $query->result();
	}

	function paging_pengusaha_pbt_takaktif($limit = NULL, $offset = NULL){
		$id_pbt = $this->session->userdata('id_pbt');
		$this->db->select('*');
		$this->db->from('hotels');
		$this->db->join('status','hotels.status_hotel = status.id_status');
		$this->db->where('id_pbt', $id_pbt);
		$this->db->where('status_hotel', 2);
		$this->db->order_by("nama_hotel", "asc"); 

		 if(!empty($this->session->userdata('nama_hotel'))){
			$this->db->like('hotels.nama_hotel', $this->session->userdata('nama_hotel'));
		}

		if(!empty($this->session->userdata('nolesen'))){
			$this->db->like('hotels.no_lesen', $this->session->userdata('nolesen'));
		}

		$this->db->limit( $limit, $offset );
	
		
		$query = $this->db->get();
		return $query->result();
	}

	function paging_pengusaha_pbt2(){
		$id_pbt = $this->session->userdata('id_pbt');
		$this->db->select('*');
		$this->db->from('hotels');
		$this->db->join('status','hotels.status_hotel = status.id_status');
		$this->db->join('jabatan','jabatan.id = hotels.id_pbt');
		$this->db->join('kategori_hotel','kategori_hotel.id_kat = hotels.kat_hotel','left');
		$this->db->where('id_pbt', $id_pbt);
		$this->db->where('status_hotel <>', 3);
		$this->db->order_by("nama_hotel", "asc"); 
		$query = $this->db->get();
		return $query->result();
	}
	function paging_pengusaha_pbt_aktif2(){
		$id_pbt = $this->session->userdata('id_pbt');
		$this->db->select('*');
		$this->db->from('hotels');
		$this->db->join('status','hotels.status_hotel = status.id_status');
		$this->db->join('jabatan','jabatan.id = hotels.id_pbt');
		$this->db->join('kategori_hotel','kategori_hotel.id_kat = hotels.kat_hotel','left');
		$this->db->where('id_pbt', $id_pbt);
		$this->db->where('status_hotel', 1);
		$this->db->order_by("nama_hotel", "asc"); 
		$query = $this->db->get();
		return $query->result();
	}
	function paging_pengusaha_pbt_takaktif2(){
		$id_pbt = $this->session->userdata('id_pbt');
		$this->db->select('*');
		$this->db->from('hotels');
		$this->db->join('status','hotels.status_hotel = status.id_status');
		$this->db->join('jabatan','jabatan.id = hotels.id_pbt');
		$this->db->join('kategori_hotel','kategori_hotel.id_kat = hotels.kat_hotel','left');
		$this->db->where('id_pbt', $id_pbt);
		$this->db->where('status_hotel', 2);
		$this->db->order_by("nama_hotel", "asc"); 
		$query = $this->db->get();
		return $query->result();
	}

	function senarai_pbt(){
		$id_pbt = $this->session->userdata('id_pbt');
		$this->db->select('*');
		$this->db->from('jabatan');
		$this->db->where('id', $id_pbt); 
		$query = $this->db->get();
       if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return array();
		}
	}

	function paging_cetak_penyata($limit = NULL, $offset = NULL){
		$id_pbt = $this->session->userdata('id_pbt');
		//$tarikh_kunci = $this->session->userdata('tarikh_kunci');
		$this->db->select('*, sum(jumlah) as total');
		$this->db->from('kn_bayaran_pbt');
		$this->db->where('id_pbt', $id_pbt);
		$this->db->group_by("kn_bayaran_pbt.id_kunci_kn");
		//$this->db->where('tarikh_kunci',$tarikh_kunci);
		$this->db->order_by("tarikh_kunci", "desc"); 
		if(!empty($this->session->userdata('tarikh_kunci'))){
			$this->db->where('tarikh_kunci', $this->session->userdata('tarikh_kunci'));
		}

		$this->db->limit( $limit, $offset );
	
		
		$query = $this->db->get();
		return $query->result();
	}

	function paging_cetak_penyata_ukt($limit = NULL, $offset = NULL){
		//$id_pbt = $_SESSION['id_pbt'];
		//$tarikh_kunci = $_SESSION['tarikh_kunci'];
		$this->db->select('*, sum(jumlah) as total');
		$this->db->from('kn_bayaran_pbt');
		$this->db->join('jabatan','jabatan.id = kn_bayaran_pbt.id_pbt');
		$this->db->where('status_bayar', 'ok');
		$this->db->where('jumlah >','0');
		$this->db->group_by("kn_bayaran_pbt.id_kunci_kn");
		//$this->db->where('tarikh_kunci',$tarikh_kunci);
		$this->db->order_by("tarikh_kunci", "desc"); 
		if(!empty($this->session->userdata('tarikh_kunci'))){
			$this->db->like('tarikh_kunci', $this->session->userdata('tarikh_kunci'));
		}
			if(!empty($this->session->userdata('pbt'))){
		$this->db->like('jabatan.id', $this->session->userdata('pbt'));
		}
		//$this->db->limit( $limit, $offset );
	
		
		$query = $this->db->get();
		return $query->result();
	}	
	function cbx_pengusaha_pbt($id_pbt,$year){
		// $id_pbt = $_SESSION['iduser'];
		$this->db->select('*');
		$this->db->from('hotels');
		$this->db->where('id_pbt', $id_pbt);
		$this->db->where('status_hotel <>', 3);
		$this->db->where("(hotels.tarikh_tamat = '0000-00-00' OR year(hotels.tarikh_tamat) >= $year)");
		$this->db->order_by("nama_hotel", "asc"); 
	    $query = $this->db->get();
        return $query->result();
    }

function cbx_tahuns(){
		$this->db->select('*');
		$this->db->from('tahun');
	    $query = $this->db->get();
        return $query->result();
    }


	function cbx_pengusaha_ukt($id_pbt){
		// $id_pbt = $_SESSION['iduser'];
		$this->db->select('*');
		$this->db->from('hotels');
		$this->db->where('id_pbt', $id_pbt);
		$this->db->where('status_hotel <>', 3);
		$this->db->order_by("nama_hotel", "asc"); 
	    $query = $this->db->get();
        return $query->result();
    }

function cbx_bulan(){
		// $id_pbt = $_SESSION['iduser'];
		$this->db->select('*');
		$this->db->from('bulan');
		//$this->db->where('id_pbt', $id_pbt);
		//$this->db->where('status_hotel', 1);
		$this->db->order_by("id_bulan", "asc"); 
	    $query = $this->db->get();
        return $query->result();
    }

function cbx_tahun(){
		$this->db->select('*');
		$this->db->from('tahun');
		$this->db->order_by("tahun", "asc"); 
	    $query = $this->db->get();
        return $query->result();
    }

	function list_pengusaha(){
		$id_pbt = $this->session->userdata('id_pbt');
		$this->db->select('*');
		$this->db->from('hotels');
		$this->db->where('id_pbt', $id_pbt);
		$this->db->order_by("id", "desc"); 
	    $query = $this->db->get();
        return $query->result();
	}


	function ubahsuai_kunci_kn($form_data,$id_kunci_kn){
	    $this->db->where('id_kunci_kn', $id_kunci_kn);
	    $this->db->update('kn_bayaran_pbt', $form_data); 
		///guna >1 sebab dia affect byk row
		if ($this->db->affected_rows() > '1'){
			return TRUE;
		}
		return FALSE;
	}

	function list_kunci_kn($id_pbt,$id_kunci_kn){
		
		$this->db->select('*, sum(jumlah) as total');
		$this->db->from('kn_bayaran_pbt');
		$this->db->join('jabatan','jabatan.id = kn_bayaran_pbt.id_pbt');
		$this->db->where('jabatan.id', $id_pbt);
		$this->db->where('kn_bayaran_pbt.id_kunci_kn', $id_kunci_kn);
		$this->db->order_by("id_kn_pbt", "desc"); 
	    $this->db->limit(1);
		$query = $this->db->get();
       if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return array();
		}
	}

	
	function search_hotel_pbt(){
		$hotel = $this->input->post('hotel', TRUE);

		$this->db->select('*');
		$this->db->from('hotels');
		$this->db->join('status','hotels.status_hotel = status.id_status');
		if($hotel != ''){
			$this->db->where('id', $hotel);
		}
		$this->db->limit(1);
		$query = $this->db->get();
       if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return array();
		}
	}
	
	function senarai_hotel_by_pbt($id_pbt){
		$this->db->select('id,nama_hotel');
		$this->db->from('hotels');
		$this->db->where('id_pbt', $id_pbt);
		$this->db->where('status_hotel <>', 3);
		$this->db->order_by("id", "desc"); 
	    $query = $this->db->get();
        return $query->result();
	}
	
	function detail_pengusaha_pbt($id){
		$iduser = $this->session->userdata('iduser');
	    $this->db->select('hotels.nama_hotel,hotels.no_fail,hotels.nama_pemegang,hotels.alamat_harta,hotels.no_lesen,hotels.no_telefon,
		hotels.noic_nosyarikat,jabatan.nama_jabatan,jabatan.alamat,jabatan.gambar_jabatan,
		jabatan.kod_hasil_jabatan,jabatan.kod_amanah_jabatan,jabatan.kod_hasil,jabatan.kod_amanah,hotels.status_hotel,hotels.bil_bilik');
		$this->db->from('jabatan');
		$this->db->join('hotels','hotels.id_pbt = jabatan.id');
		$this->db->where('hotels.id', $iduser);
		$this->db->limit(1);
		$query = $this->db->get();
        if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return array();
		}
	}
	
	function detail_pengusaha_pbt1($id){
	    $this->db->select('hotels.nama_hotel,hotels.no_fail,hotels.nama_pemegang,hotels.alamat_harta,hotels.no_lesen,hotels.no_telefon,
		hotels.noic_nosyarikat,jabatan.nama_jabatan,jabatan.alamat,jabatan.gambar_jabatan,jabatan.kod_hasil_jabatan,
		jabatan.kod_amanah_jabatan,jabatan.kod_hasil,jabatan.kod_amanah,kategori_hotel.kadar_caj');
		$this->db->from('jabatan');
		$this->db->join('hotels','hotels.id_pbt = jabatan.id');
		$this->db->join('kategori_hotel','kategori_hotel.id_kat = hotels.kat_hotel','left');
		$this->db->where('hotels.id', $id);
		$this->db->limit(1);
		$query = $this->db->get();
        if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return array();
		}
	}
	
	function carian_pengusaha($no_lesen){
		$id_pbt = $this->session->userdata('id_pbt');
		$this->db->select('hotels.*,kategori_hotel.kadar_caj');
	    $this->db->from('hotels');
		$this->db->join('kategori_hotel','kategori_hotel.id_kat = hotels.kat_hotel','left');
	    $this->db->where('no_lesen', $no_lesen);
		$this->db->where('id_pbt', $id_pbt);
	    $this->db->limit(1);
	    $query = $this->db->get();
		if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}
	}

function carian_jumbilik(){
		$this->db->select('*');
		$this->db->from('hotels');
	    $query = $this->db->get();
        return $query->result();
	}

	
	function search_forget_psw($no_lesen,$email){
	    $this->db->select('*');
	    $this->db->from('hotels');
	    $this->db->where('no_lesen', $no_lesen);
		$this->db->where('emel', $email);
	    $this->db->limit(1);
	    $query = $this->db->get();
		if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}
	}


	public function ajaxkadar_caj($kat_hotel){

	    $this->db->select('*');
	    $this->db->from('kategori_hotel');
		$this->db->where('id_kat', $kat_hotel);
	    $query = $this->db->get();
       if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return array();
		}

	}
	
	function kadar_caj_hotel($iduser){
		
	    $this->db->select('kategori_hotel.kadar_caj');
	    $this->db->from('hotels');
		$this->db->join('kategori_hotel','kategori_hotel.id_kat = hotels.kat_hotel','left');
	    $this->db->where('hotels.id', $iduser);
	    $this->db->limit(1);
	    $query = $this->db->get();
		if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}
	}

	function tarikh_caj(){
		
	    $this->db->select('tetapan_sistem.tarikh_kuatkuasa');
	    $this->db->from('tetapan_sistem');
	    $this->db->limit(1);
	    $query = $this->db->get();
		if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}
	}

}