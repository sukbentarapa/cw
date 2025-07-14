<?php

class Api_model extends CI_Model {



    function __construct(){

        // Call the Model constructor

        parent::__construct();

    }

	

	function declare_pay(){

	$this->db->select('bayaran_resit.resit,bayaran_resit.id_bayaran_bulan,bayaran_resit.id_pbt,

						bayaran_bulan.bulan,bayaran_bulan.tahun,hotels.no_lesen,hotels.nama_hotel,bayaran_resit.jum_perlu_bayar');

		$this->db->from('bayaran_resit');

		$this->db->join('bayaran_bulan','bayaran_resit.id_bayaran_bulan = bayaran_bulan.id','right');

		$this->db->join('hotels','hotels.id = bayaran_bulan.id_hotel','right');

	    $query = $this->db->get();

        return $query->result();

}

	function find_bill($id_pbt,$no_bil){

	$this->db->select('bayaran_resit.resit,bayaran_resit.id_bayaran_bulan,bayaran_resit.id_pbt,

		bayaran_bulan.bulan,bayaran_bulan.tahun,hotels.no_lesen,hotels.nama_hotel,bayaran_resit.jum_perlu_bayar,bayaran_resit.status_resit');

		$this->db->from('bayaran_resit');

		$this->db->join('bayaran_bulan','bayaran_resit.id_bayaran_bulan = bayaran_bulan.id','right');

		$this->db->join('hotels','hotels.id = bayaran_bulan.id_hotel','right');

		$this->db->where('hotels.id_pbt', $id_pbt); 

		$this->db->where('bayaran_resit.resit', $no_bil); 

	         $query = $this->db->get();
		if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return false;
		}

}

	//function update_pay($no_bil,$pay){

		//$pay = number_format($pay,2);

		//$now = DATE("d-m-Y H:i:s",date_default_timezone_set("Asia/Kuala_Lumpur"));

		//$now2 = date("Y-m-d H:i:s");

		//$form_data = array(

			//	'status_resit'=>'4',

			//	'bayaran'=>$pay,

			//	'tarikh_bayaran'=>$now2,

			//);

			//$this->db->where('bayaran_resit.resit', $no_bil);

	    	//$this->db->update('bayaran_resit', $form_data); 

		//if ($this->db->affected_rows() == '1'){

			//return array("BERJAYA"=>"true"); 

			

		//}

		//return array("BERJAYA"=>"false"); 

	//}

	function update_pay($no_bil,$form_data){

			$this->db->where('bayaran_resit.resit', $no_bil);

	    	 	$this->db->update('bayaran_resit', $form_data); 

		 if ($this->db->affected_rows() > 0){
			return array("BERJAYA"=>"true"); 	
		}else{

			return array("BERJAYA"=>"false"); 
		} 
	
	}




	function find_pbt(){

	$this->db->select('nama_jabatan,id');

		$this->db->from('jabatan');

		$this->db->where('jabatan.kat_jabatan', '1'); 

	    $query = $this->db->get();

        return $query->result();

}



public function cari_nolesen($iduser){
		$this->db->select('*');
		$this->db->from('hotels');
		$this->db->where('id', $iduser);
		$this->db->limit( 1 );
	   $query = $this->db->get();
		if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return false;
		}
	}



}

