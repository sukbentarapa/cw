<?php
class Kn_bayaran_model extends CI_Model {

    function __construct(){
        // Call the Model constructor
        parent::__construct();
    }
	
	function add_kunci_kn_bulan($tahun,$bulan,$jumlah,$id_kunci_kn,$id_pbt){
		$now = DATE("d-m-Y H:i:s",date_default_timezone_set("Asia/Kuala_Lumpur"));
		$now2 = date("Y-m-d");
		$form_data = array(
			'tahun'=>($tahun),
			'bulan'=>($bulan),
			'jumlah'=>($jumlah),
			'id_pbt'=>($id_pbt),
			'status_bayar'=>('ok'),
			'id_kunci_kn'=>($id_kunci_kn),
			'tarikh_kunci'=>($now2)
		);
		$this->db->insert('kn_bayaran', $form_data);
		if ($this->db->affected_rows() == '1'){
			return true;
		}
		return false;
	}


	function add_kunci_kn_bulan_pbt($tahun,$bulan,$jumlah,$id_pbt,$id_kunci_kn_pbt,$pbt_user,$pbt_ic,$pbt_iduser,$no_bil){
		$now = DATE("d-m-Y H:i:s",date_default_timezone_set("Asia/Kuala_Lumpur"));
		$now2 = date("Y-m-d");
		$form_data = array(
			'tahun'=>($tahun),
			'bulan'=>($bulan),
			'jumlah'=>($jumlah),
			'id_kunci_kn'=>($id_kunci_kn_pbt),
			'id_pbt'=>($id_pbt),
			'status_bayar'=>('ok'),
			'tarikh_kunci'=>($now2),
			'id_kunci_kn_ukt'=>'tiada',
			'lock_by_name'=>($pbt_user),
			'lock_by_ic'=>($pbt_ic),
			'lock_by_iduser'=>($pbt_iduser),
			'no_bil_kn'=>($no_bil),
			'laras_tambah'=>'tiada',
			'laras_tolak'=>'tiada',
			'total_laras'=>'tiada',
			'catatan_laras'=>'tiada',
			'semak_ukt_nama'=>'tiada',
			'semak_ukt_ic'=>'tiada',
			'semak_ukt_id'=>'tiada',
			'tarikh_ukt_kemaskini'=>'0000-00-00',
			'lampiran'=>'tiada',
			'catatan_admin'=>'tiada'	
			
		);
		$this->db->insert('kn_bayaran_pbt', $form_data);
		if ($this->db->affected_rows() == '1'){
			return true;
		}
		return false;
	}


		function add_kunci_kn_bulan_pbt_rev($tahun,$bulan,$jumlah,$id_pbt,$id_kunci_kn_pbt,$pbt_user,$pbt_ic,$pbt_iduser,$no_bil){
		$now = DATE("d-m-Y H:i:s",date_default_timezone_set("Asia/Kuala_Lumpur"));
		$now2 = date("Y-m-d");
		$form_data = array(
			'tahun'=>($tahun),
			'bulan'=>($bulan),
			'jumlah'=>($jumlah),
			'id_kunci_kn'=>($id_kunci_kn_pbt),
			'id_pbt'=>($id_pbt),
			'status_bayar'=>('ok'),
			'tarikh_kunci'=>($now2),
			'id_kunci_kn_ukt'=>'tiada',
			'lock_by_name'=>($pbt_user),
			'lock_by_ic'=>($pbt_ic),
			'lock_by_iduser'=>($pbt_iduser),
			'no_bil_kn'=>($no_bil),
			'laras_tambah'=>'tiada',
			'laras_tolak'=>'tiada',
			'total_laras'=>'tiada',
			'catatan_laras'=>'tiada',
			'semak_ukt_nama'=>'tiada',
			'semak_ukt_ic'=>'tiada',
			'semak_ukt_id'=>'tiada',
			'tarikh_ukt_kemaskini'=>'0000-00-00',
			'lampiran'=>'tiada',
			'catatan_admin'=>'tiada'	
			
		);
		$this->db->insert('kn_bayaran_pbt', $form_data);
		if ($this->db->affected_rows() == '1'){
			return true;
		}
		return false;
	}

	function update_kunci_kn_bulan_pbt($tahun,$bulan,$id_pbt,$id_kunci_kn_pbt){
		$now = DATE("d-m-Y H:i:s",date_default_timezone_set("Asia/Kuala_Lumpur"));
		$now2 = date("Y-m-d");
		$this->db->set('a.status_bayar_ukt', 'ok');
		$this->db->set('a.tarikh_kunci_pbt', $now2);
		$this->db->set('a.id_kunci_kn_pbt', $id_kunci_kn_pbt);
		$this->db->where('a.id_pbt', $id_pbt);
		$this->db->where('a.status_resit', '4');
		$this->db->where('b.bulan', $bulan);
		$this->db->where('b.tahun', $tahun);
		$this->db->where('a.id_bayaran_bulan = b.id');
		$this->db->where('a.status_bayar_ukt', '0');
		$this->db->where('a.status', 'baru');
		$this->db->update('bayaran_resit as a, bayaran_bulan as b');
	
			if ($this->db->affected_rows() == '1'){
			return TRUE;
		}
		return FALSE;
	}

		function update_kunci_kn_bulan_pbt_rev($tahun,$bulan,$id_pbt,$id_kunci_kn_pbt){
		$now = DATE("d-m-Y H:i:s",date_default_timezone_set("Asia/Kuala_Lumpur"));
		$now2 = date("Y-m-d");
		
		$lastday = date('t',strtotime($bulan));
		$dash = '-';
		
		$datelast = $tahun.$dash.$bulan.$dash.$lastday;
		$datefirst = $tahun.$dash.$bulan.$dash.'01';
		
		$this->db->set('a.status_bayar_ukt', 'ok');
		$this->db->set('a.tarikh_kunci_pbt', $now2);
		$this->db->set('a.id_kunci_kn_pbt', $id_kunci_kn_pbt);
		$this->db->where('a.id_pbt', $id_pbt);
		$this->db->where('a.status_resit', '4');
		$this->db->where('tarikh_bayaran >=', $datefirst);
		$this->db->where('tarikh_bayaran <=', $datelast);
		
		$this->db->where('a.id_bayaran_bulan = b.id');
		$this->db->where('a.status_bayar_ukt', '0');
		//$this->db->where('a.status', 'baru');
		$this->db->update('bayaran_resit as a, bayaran_bulan as b');
	
			if ($this->db->affected_rows() == '1'){
			return TRUE;
		}
		return FALSE;
	}



	function update_kunci_kn_bulan($tahun,$bulan,$id_pbt,$tarikh_kunci,$id_kunci_kn){
		$this->db->set('status_bayar', 'ukt_ok');
		$this->db->set('id_kunci_kn_ukt',$id_kunci_kn);
		$this->db->where('id_pbt', $id_pbt);
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);
		$this->db->where('tarikh_kunci', $tarikh_kunci);
		$this->db->update('kn_bayaran_pbt');
	
			if ($this->db->affected_rows() == '1'){
			return TRUE;
		}
		return FALSE;
	}
	
	
	function get_sum_jumlah_by_tahun_pbt($tahun, $id_pbt){
		$this->db->select_sum('jumlah');
		$this->db->from('kn_bayaran');
		$this->db->join('kunci_kn', 'kn_bayaran.id_kunci_kn = kunci_kn.id');
		$this->db->where('YEAR(kunci_kn.tarikh_bayar)', $tahun);
		$this->db->where('kunci_kn.id_pbt', $id_pbt);
		$query = $this->db->get();
		if( $query->num_rows() > 0 ) {
			return $query->row();
		} else {
			return false;
		}
	}

	function get_sum_jumlah_by_pbt($id_pbt){
		$this->db->select_sum('jumlah');
		$this->db->from('kn_bayaran');
		$this->db->join('kunci_kn', 'kn_bayaran.id_kunci_kn = kunci_kn.id');
		$this->db->where('kunci_kn.id_pbt', $id_pbt);
		$query = $this->db->get();
		if( $query->num_rows() > 0 ) {
			return $query->row();
		} else {
			return false;
		}
	}
}
