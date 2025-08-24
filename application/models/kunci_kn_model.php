<?php
class Kunci_kn_model extends CI_Model {

    function __construct(){
        // Call the Model constructor
        parent::__construct();
    }
	
	function add_kunci_kn($form_data){
	    $this->db->insert('kunci_kn', $form_data);
		if($this->db->affected_rows() == '1'){
			$id_last = $this->db->insert_id();
			return $id_last;
		}else{
			return 0;
		}
	}
	
		function add_kunci_kn_pbt($form_data){
	    $this->db->insert('kunci_kn_pbt', $form_data);
		if($this->db->affected_rows() == '1'){
			$id_last = $this->db->insert_id();
			return $id_last;
		}else{
			return 0;
		}
	}
	

	function list_ukt(){
	   $this->db->select('*');
		$this->db->from('jabatan_users');
		$this->db->where('id_jabatan', '2');
		$this->db->where('aktif', 'Ya');
		 $query = $this->db->get();
        return $query->result();  		
	}
	
		function list_pbt($id_pbt){
	   $this->db->select('*');
		$this->db->from('jabatan');
		$this->db->where('id', $id_pbt);
		$query = $this->db->get();
           if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}   		
	}



	function count_pembayaran_kn_backup(){
		$this->db->select('jabatan.nama_jabatan,kunci_kn.id,kunci_kn.no_resit_kn,kunci_kn.tarikh_bayar,
		sum(kn_bayaran.jumlah) as jumlah,kunci_kn.status');
		$this->db->from('kunci_kn');
		$this->db->join('jabatan','jabatan.id = kunci_kn.id_pbt');
		$this->db->join('kn_bayaran','kn_bayaran.id_kunci_kn = kunci_kn.id', 'left');
		if($this->session->userdata('id_pbt')){
			$id_pbt = $this->session->userdata('id_pbt');
			$this->db->where('kunci_kn.id_pbt', $id_pbt);
		}
	    $query = $this->db->get();
		$rowcount = $query->num_rows();
        return $rowcount;
	}
	
	function paging_kunci_kn_backup($limit = NULL, $offset = NULL){
		$this->db->select('jabatan.nama_jabatan,kunci_kn.id,kunci_kn.no_resit_kn,kunci_kn.tarikh_bayar,
		sum(kn_bayaran.jumlah) as jumlah,kunci_kn.status');
		$this->db->from('kunci_kn');
		$this->db->join('jabatan','jabatan.id = kunci_kn.id_pbt');
		$this->db->join('kn_bayaran','kn_bayaran.id_kunci_kn = kunci_kn.id', 'left');
		if($this->session->userdata('id_pbt')){
			$id_pbt = $this->session->userdata('id_pbt');
			$this->db->where('kunci_kn.id_pbt', $id_pbt);
		}
		$this->db->order_by("kunci_kn.id", "desc"); 
		$this->db->limit( $limit, $offset );
	    $query = $this->db->get();
        return $query->result();
    }
	
function count_pembayaran_kn(){
		$this->db->select('jabatan.nama_jabatan,kunci_kn.id,kn_bayaran.bulan,kn_bayaran.tahun,kunci_kn.no_resit_kn,kunci_kn.tarikh_bayar,kunci_kn.tarikh_bayar,kunci_kn.status,kn_bayaran.jumlah');
		$this->db->from('kunci_kn');
		$this->db->join('jabatan','jabatan.id = kunci_kn.id_pbt');
		$this->db->join('kn_bayaran','kn_bayaran.id_kunci_kn = kunci_kn.id', 'left');
		
		$this->db->order_by("kunci_kn.id", "desc"); 

		if(!empty($this->session->userdata('pbt'))){
			$this->db->like('jabatan.id', $this->session->userdata('pbt'));
		}

		if(!empty($this->session->userdata('tahun'))){
			$this->db->like('year(kunci_kn.tarikh_bayar)',$this->session->userdata('tahun'));
		}

	    	$query = $this->db->get();
		$rowcount = $query->num_rows();
       		return $rowcount;
	}

		function count_list_hotel(){
		$this->db->select('*');
		$this->db->from('hotels');
		$this->db->join('status','status.id_status = hotels.status_hotel');
		$this->db->join('jabatan','jabatan.id = hotels.id_pbt');
		if(!empty($this->session->userdata('pbt'))){
			$this->db->where('jabatan.id', $this->session->userdata('pbt'));
		}
		$this->db->where('hotels.status_hotel <>', 3);
	   	$query = $this->db->get();
		$rowcount = $query->num_rows();
       		return $rowcount;
		}





	
	function paging_kunci_kn($limit = NULL, $offset = NULL){
		
		$this->db->select('jabatan.nama_jabatan,kunci_kn.catatan,kunci_kn.id,kn_bayaran.bulan,kn_bayaran.tahun,kunci_kn.no_resit_kn,kunci_kn.tarikh_bayar,kunci_kn.tarikh_bayar,kunci_kn.status,kn_bayaran.jumlah,kunci_kn.lock_ukt_nama,kunci_kn.lock_ukt_ic');
		$this->db->from('kunci_kn');
		$this->db->join('jabatan','jabatan.id = kunci_kn.id_pbt');
		$this->db->join('kn_bayaran','kn_bayaran.id_kunci_kn = kunci_kn.id', 'left');
		
		$this->db->order_by("kunci_kn.id", "desc"); 
		if(!empty($this->session->userdata('pbt'))){
		$this->db->like('jabatan.id', $this->session->userdata('pbt'));
		}

		if(!empty($this->session->userdata('tahun'))){
	 
		$this->db->like('year(kunci_kn.tarikh_bayar)',$this->session->userdata('tahun'));
		}
		
		$this->db->limit( $limit, $offset );
	    $query = $this->db->get();
        return $query->result();
    }





	// Untuk list laporan bayaran hotel kepada pbt.. View di ukt
	function count_bayaran_pbt(){
		$pbt = $this->session->userdata('pbt');
		$bulan = $this->session->userdata('bulan');
		$tahun = $this->session->userdata('tahun');
		
		$this->db->select('kunci_kn.no_resit,kunci_kn.tarikh_bayar,kunci_kn.jumlah,jabatan.nama_jabatan');
		$this->db->from('kunci_kn');
		$this->db->join('jabatan','jabatan.id = kunci_kn.id_pbt');
		if(!empty($pbt)){
			$this->db->where('kunci_kn.id_pbt', $pbt);
		}
		if(!empty($bulan)){
			$this->db->like('MONTH(kunci_kn.tarikh_bayar)', $bulan);
		}
		if(!empty($tahun)){
			$this->db->like('YEAR(kunci_kn.tarikh_bayar)', $tahun);
		}
	    $query = $this->db->get();
		$rowcount = $query->num_rows();
        return $rowcount;
	}
	
	// Check bayaran diUKT berjaya atau tidak
	function check_kunci_kn($tahun,$bulan,$id_pbt){		
		$this->db->select('*');
		$this->db->from('kunci_kn');
		$this->db->join('kn_bayaran','kn_bayaran.id_kunci_kn = kunci_kn.id');
		if(!empty($pbt)){
			$this->db->where('kunci_kn.id_pbt', $id_pbt);
		}
		if(!empty($bulan)){
			$this->db->where('kn_bayaran.bulan', $bulan);
		}
		if(!empty($tahun)){
			$this->db->where('kn_bayaran.tahun', $tahun);
		}
	    $query = $this->db->get();
		$rowcount = $query->num_rows();
        return $rowcount;
	}
	
	function paging_bayaran_pbt($limit = NULL, $offset = NULL){
		$pbt = $this->session->userdata('pbt');
		$bulan = $this->session->userdata('bulan');
		$tahun = $this->session->userdata('tahun');
		
		$this->db->select('kunci_kn.no_resit,kunci_kn.tarikh_bayar,kunci_kn.jumlah,jabatan.nama_jabatan');
		$this->db->from('kunci_kn');
		$this->db->join('jabatan','jabatan.id = kunci_kn.id_pbt');
		if(!empty($pbt)){
			$this->db->where('kunci_kn.id_pbt', $pbt);
		}
		if(!empty($bulan)){
			$this->db->like('MONTH(kunci_kn.tarikh_bayar)', $bulan);
		}
		if(!empty($tahun)){
			$this->db->like('YEAR(kunci_kn.tarikh_bayar)', $tahun);
		}
		// $this->db->order_by("kunci_pbt.id", "desc"); 
		$this->db->limit( $limit, $offset );
	    $query = $this->db->get();
        return $query->result();
    }


	function list_all_hotel(){
		
		$this->db->select('*');
		$this->db->from('hotels');
		$this->db->join('jabatan','jabatan.id = hotels.id_pbt');
		$this->db->join('status','status.id_status = hotels.status_hotel');
	    //$this->db->where('jabatan.id', $pbt);
		$this->db->where('hotels.status_hotel <>', 3);
		///offset guna untuk papar paging ikut nombor per row kita set
		$this->db->order_by("jabatan.nama_singkat", "asc"); 
	    $query = $this->db->get();
        return $query->result();
	}


	function list_hotel($limit = NULL, $offset = NULL){	

		$this->db->select('*');
		$this->db->from('hotels');
		$this->db->join('jabatan','jabatan.id = hotels.id_pbt');
		$this->db->join('status','status.id_status = hotels.status_hotel','left');
		$this->db->join('kategori_hotel','kategori_hotel.id_kat = hotels.kat_hotel','left');
		$this->db->where('hotels.status_hotel <>', 3);
		$this->db->order_by("hotels.nama_hotel", "asc");
		if(!empty($this->session->userdata('pbt'))){
		$this->db->like('jabatan.id', $this->session->userdata('pbt'));
		}
		if(!empty($this->session->userdata('status_hotel'))){
		 $this->db->like('status.id_status', $this->session->userdata('status_hotel'));
		}
		 
		//$this->db->limit( $limit, $offset );
	    $query = $this->db->get();
      		return $query->result();


		    }





	function senarai_hotel($id_pbt,$status_hotel){
		
		$this->db->select('*');
		$this->db->from('hotels');
		$this->db->join('jabatan','jabatan.id = hotels.id_pbt');
		$this->db->join('status','status.id_status = hotels.status_hotel');
	    	$this->db->like('jabatan.id', $id_pbt);
		$this->db->like('hotels.status_hotel', $status_hotel);
		$this->db->where('hotels.status_hotel <>', 3);
		///offset guna untuk papar paging ikut nombor per row kita set
		$this->db->order_by("hotels.nama_hotel", "asc"); 
		
	    $query = $this->db->get();
        return $query->result();
	}


	function senarai_hotel_all(){
		
		$this->db->select('*');
		$this->db->from('hotels');
		$this->db->join('jabatan','jabatan.id = hotels.id_pbt');
		$this->db->join('status','status.id_status = hotels.status_hotel');
	   // $this->db->where('jabatan.id', $id_pbt);
		$this->db->where('hotels.status_hotel <>', 3);
		///offset guna untuk papar paging ikut nombor per row kita set
		$this->db->order_by("jabatan.nama_singkat", "asc"); 
		
	    $query = $this->db->get();
        return $query->result();
	}
	
	function update_kn($id_kunci_kn,$jumlah){
		$form_data = array(
			'jumlah'=>($jumlah),
		);
		$this->db->where('id', $id_kunci_kn);
	    $this->db->update('kunci_kn', $form_data); 
		if ($this->db->affected_rows() == '1'){
			return TRUE;
		}
		return FALSE;
	}
	
	function list_resit_kn($tahun){
		$id_pbt = $this->session->userdata('id_pbt');
		$this->db->select('sum(kn_bayaran.jumlah) as bayaran,kunci_kn.no_resit_kn,kunci_kn.tarikh_bayar,kn_bayaran.bulan');
		$this->db->from('kunci_kn');
		$this->db->join('kn_bayaran','kn_bayaran.id_kunci_kn = kunci_kn.id', 'left');
		$this->db->where('kunci_kn.id_pbt', $id_pbt);
		$this->db->where('kn_bayaran.tahun', $tahun);
		$this->db->group_by("kn_bayaran.bulan"); 
	    $query = $this->db->get();
        return $query->result();
	}
	
	function list_resit_kn_ukt($id_pbt,$tahun){
		$this->db->select('sum(kn_bayaran.jumlah) as bayaran,kunci_kn.no_resit_kn,kunci_kn.tarikh_bayar,kn_bayaran.bulan');
		$this->db->from('kunci_kn');
		$this->db->join('kn_bayaran','kn_bayaran.id_kunci_kn = kunci_kn.id', 'left');
		$this->db->where('kunci_kn.id_pbt', $id_pbt);
		$this->db->where('kn_bayaran.tahun', $tahun);
		$this->db->group_by("kn_bayaran.bulan"); 
	    $query = $this->db->get();
        return $query->result();
	}

	function detail_kunci_pbt($id_pbt,$id_kunci_kn){
		$this->db->select('*');
		$this->db->from('kn_bayaran_pbt');
		$this->db->where('kn_bayaran_pbt.id_pbt', $id_pbt);
		$this->db->where('kn_bayaran_pbt.id_kunci_kn', $id_kunci_kn);
	    $query = $this->db->get();
        return $query->result();
	}

	function detail_senarai_kunci_pbt($id_pbt,$id_kunci_kn){
		$this->db->select('*');
		$this->db->from('bayaran_resit');
		$this->db->join('bayaran_bulan','bayaran_bulan.id = bayaran_resit.id_bayaran_bulan', 'left');
		$this->db->join('hotels','bayaran_bulan.id_hotel = hotels.id', 'left');
		$this->db->where('bayaran_resit.id_pbt', $id_pbt);
		$this->db->where('bayaran_resit.id_kunci_kn_pbt', $id_kunci_kn);
		$this->db->where('bayaran_resit.status_resit <>', '2');
	    $query = $this->db->get();
        return $query->result();
	}
	
	function detail_senarai_kunci_ukt($id_pbt,$id_kunci_kn){
		$this->db->select('*');
		$this->db->from('bayaran_resit');
		$this->db->join('bayaran_bulan','bayaran_bulan.id = bayaran_resit.id_bayaran_bulan', 'left');
		$this->db->join('hotels','bayaran_bulan.id_hotel = hotels.id', 'left');
		$this->db->where('bayaran_resit.id_pbt', $id_pbt);
		$this->db->where('bayaran_resit.id_kunci_kn_pbt', $id_kunci_kn);
	    $query = $this->db->get();
        return $query->result();
	}

	// Untuk query kunci kn.. Listkan bayaran yang telah dibuat
	function laporan_ringkas_kn($tahun){
		$this->db->select('kunci_kn.id_pbt,sum(kn_bayaran.jumlah) as jumlah');
		$this->db->from('kunci_kn');
		$this->db->join('kn_bayaran','kn_bayaran.id_kunci_kn = kunci_kn.id');
		$this->db->where('YEAR(kunci_kn.tarikh_bayar)', $tahun);
		$this->db->group_by("kunci_kn.id_pbt"); 
		$query = $this->db->get();
        return $query->result();
	}
	
		// Untuk query kunci kn.. Listkan bayaran yang telah dibuat
	function laporan_ringkas_kn_edit($bulan1,$bulan2,$tahun){
		$this->db->select('kunci_kn.id_pbt,sum(kn_bayaran.jumlah) as jumlah');
		$this->db->from('kunci_kn');
		$this->db->join('kn_bayaran','kn_bayaran.id_kunci_kn = kunci_kn.id');
		$this->db->where('kn_bayaran.tahun', $tahun);
		$this->db->where('kn_bayaran.bulan >=', $bulan1);
		$this->db->where('kn_bayaran.bulan <=', $bulan2);
		$this->db->group_by("kunci_kn.id_pbt"); 
		$query = $this->db->get();
        return $query->result();
	}
	function laporan_ringkas_kn_export($bulan1,$bulan2,$tahun){
		$this->db->select('kunci_kn.id_pbt,sum(kn_bayaran.jumlah) as jumlah');
		$this->db->from('kunci_kn');
		$this->db->join('kn_bayaran','kn_bayaran.id_kunci_kn = kunci_kn.id');
		$this->db->where('kn_bayaran.tahun', $tahun);
		$this->db->where('kn_bayaran.bulan >=', $bulan1);
		$this->db->where('kn_bayaran.bulan <=', $bulan2);
		$this->db->group_by("kunci_kn.id_pbt"); 
		$query = $this->db->get();
        return $query->result();
	}
	function laporan_ringkas_kn_excel($bulan1,$bulan2,$tahun){
		$this->db->select('kunci_kn.id_pbt,sum(kn_bayaran.jumlah) as jumlah');
		$this->db->from('kunci_kn');
		$this->db->join('kn_bayaran','kn_bayaran.id_kunci_kn = kunci_kn.id');
		$this->db->where('kn_bayaran.tahun', $tahun);
		$this->db->where('kn_bayaran.bulan >=', $bulan1);
		$this->db->where('kn_bayaran.bulan <=', $bulan2);
		$this->db->group_by("kunci_kn.id_pbt"); 
		$query = $this->db->get();
        return $query->result();
	}


	function laporan_ringkas_kn_edit_ukt($tahun){
		$this->db->select('kunci_kn.id_pbt,sum(kn_bayaran.jumlah) as jumlah');
		$this->db->from('kunci_kn');
		$this->db->join('kn_bayaran','kn_bayaran.id_kunci_kn = kunci_kn.id');
		$this->db->where('YEAR(kunci_kn.tarikh_bayar)', $tahun);
		$this->db->group_by("kunci_kn.id_pbt"); 
		$query = $this->db->get();
        return $query->result();
	}

	public function check_search($limit = NULL, $offset = NULL){	
		$this->session->unset_userdata('pbt');
		$this->session->unset_userdata('tahun');

		$pbt = $this->input->post('pbt', true );
		$tahun = $this->input->post('tahun', true );
	
		if(!empty($pbt)){
			$this->session->set_userdata('pbt', $pbt);
		}

		if(!empty($tahun)){
			$this->session->set_userdata('tahun', $tahun);
		}

	}

	public function check_search_hotel($limit = NULL, $offset = NULL){	
		$this->session->unset_userdata('pbt');
		$this->session->unset_userdata('status_hotel');




		$pbt = $this->input->post('pbt', true );
		$status_hotel = $this->input->post('status_hotel', true );
		
		if(!empty($pbt)){
			$this->session->set_userdata('pbt', $pbt);
		}

		if(!empty($status_hotel)){
			$this->session->set_userdata('status_hotel', $status_hotel);
		}

		
	}

	function get_kunci_kn_by_tahun(){
		$this->db->select('*');
		$this->db->from('kunci_kn');
		$this->db->join('kn_bayaran', 'kn_bayaran.id_kunci_kn = kunci_kn.id');
		$this->db->group_by('kn_bayaran.tahun');
		$this->db->order_by('kn_bayaran.tahun');
		$query = $this->db->get();
		return $query->result();
	}

	function get_kunci_kn_group_by_tahun(){
		$this->db->select('*');
		$this->db->from('kunci_kn');
		$this->db->group_by('year(tarikh_bayar)');
		$query = $this->db->get();
		return $query->result();
	}
}
