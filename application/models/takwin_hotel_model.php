<?php
class Takwin_hotel_model extends CI_Model {

    function __construct(){
        // Call the Model constructor
        parent::__construct();
    }
	
	function cari_takwin_hotel($bulan){
		$this->db->select('takwin_hotel.tarikh,takwin_hotel_bulan.bulan');
		$this->db->from('takwin_hotel');
		$this->db->join('takwin_hotel_bulan','takwin_hotel_bulan.id_takwin = takwin_hotel.id');
		$this->db->where('takwin_hotel_bulan.bulan', $bulan);
		$this->db->limit(1);
		$query = $this->db->get();
        if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return FALSE;
		}
	}
}