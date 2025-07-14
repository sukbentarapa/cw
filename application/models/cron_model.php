<?php

class Cron_model extends CI_Model {



    function __construct(){

        // Call the Model constructor

        parent::__construct();

    }


	    function emel_user($c_date){
		//$id_pbt = $_SESSION['id_pbt'];
        //echo $c_date;
		$query = $this->db->query('select hotels.emel,hotels.id,hotels.no_lesen,hotels.id_pbt from bayaran_resit
        left join bayaran_bulan on bayaran_bulan.id  = bayaran_resit.id_bayaran_bulan
        join hotels on hotels.id = bayaran_bulan.id_hotel
        where bayaran_resit.id_pbt = "1" and bayaran_resit.status_resit = "3" and bayaran_resit.jum_perlu_bayar > "0"
        and DATE(CONCAT_WS("-", bayaran_bulan.tahun, bayaran_bulan.bulan, "1")) <= "'.$c_date.'"
        group by hotels.id
        order by bayaran_bulan.tahun
        ');
		return $query->result();
		}

        function detail_notis_a($id_hotel,$c_date){
            //$id_pbt = $_SESSION['id_pbt'];
           // echo $id_hotel;
            //echo $c_date;
            $query = $this->db->query('select *,sum(bayaran_resit.jum_perlu_bayar) as t_bayar,
            GROUP_CONCAT(DISTINCT bayaran_bulan.tahun ORDER BY bayaran_bulan.tahun ASC SEPARATOR ",") as t_tahun,
            DATE(CONCAT_WS("-", bayaran_bulan.tahun, bayaran_bulan.bulan, "1")) as yearmonth,hotels.nama_hotel,hotels.alamat_lesen from bayaran_resit
            left join bayaran_bulan on bayaran_bulan.id  = bayaran_resit.id_bayaran_bulan
            join hotels on hotels.id = bayaran_bulan.id_hotel
            where bayaran_resit.id_pbt = "1"
            and bayaran_resit.status_resit = "3"
            and (bayaran_resit.jum_perlu_bayar > "0")
            and DATE(CONCAT_WS("-", bayaran_bulan.tahun, bayaran_bulan.bulan, "1")) <= "'.$c_date.'"
            and hotels.id = "'.$id_hotel.'"
            group by hotels.id
            order by bayaran_bulan.tahun');
            return $query->result();
            }

        function notis_msg_tunggak_pdf($id_hotel,$c_date){
            //$id_pbt = $_SESSION['id_pbt'];
            //echo $c_date;
            $query = $this->db->query('select *,sum(bayaran_resit.jum_perlu_bayar) as t_bayar,sum(bayaran_bulan.jumlah_bilik) as jum_bilik,
            GROUP_CONCAT(DISTINCT bayaran_bulan.tahun ORDER BY bayaran_bulan.tahun ASC SEPARATOR ","),
            DATE(CONCAT_WS("-", bayaran_bulan.tahun, bayaran_bulan.bulan, "1")) as yearmonth from bayaran_resit
            left join bayaran_bulan on bayaran_bulan.id  = bayaran_resit.id_bayaran_bulan
            join hotels on hotels.id = bayaran_bulan.id_hotel
            where bayaran_resit.id_pbt = "1"
            and bayaran_resit.status_resit = "3"
            and (bayaran_resit.jum_perlu_bayar > "0")
            and DATE(CONCAT_WS("-", bayaran_bulan.tahun, bayaran_bulan.bulan, "1")) <= "'.$c_date.'"
            and hotels.id = "'.$id_hotel.'"
            group by bayaran_bulan.tahun
            order by bayaran_bulan.tahun');
            return $query->result();
            }

            function cur_run_number2(){
                echo $id_pbt = $_SESSION['id_pbt'];
                $query = $this->db->query('select * from no_rujukan_notis
                            where id_pbt = "'.$id_pbt.'"
                            and jenis_notis = "tunggak"');
               if( $query->num_rows() > 0 ) {
                    return $query->row();
                } else {
                    return FALSE;
                }
            }

            function cur_run_number(){
                //echo $now2;
                //$id_pbt = $_SESSION['id_pbt'];
                $this->db->select('*');
                $this->db->from('no_rujukan_notis');
                $this->db->where('id_pbt', '1');
               $this->db->where('jenis_notis', 'tunggak');
                //$this->db->order_by("tarikh_hotel", "desc");
                $this->db->limit(1);
                $query = $this->db->get();
                if( $query->num_rows() > 0 ) {
                    return $query->row();
                } else {
                    return array();
                }
            }

            function update_numbering($run_num){
                $id_pbt = $_SESSION['id_pbt'];
                $this->db->set('running_number', $run_num);
                $this->db->where('id_pbt', '1');
                $this->db->where('jenis_notis', 'tunggak');
                $this->db->update('no_rujukan_notis');

                    if ($this->db->affected_rows() == '1'){
                    return TRUE;
                }
                return FALSE;
            }

            function takwin_now($now2){
            //echo $now2;
            $this->db->select('*');
            $this->db->from('takwin');
            $this->db->where('tarikh_hotel <', $now2);
            $this->db->order_by("tarikh_hotel", "desc");
            $this->db->limit(1);
            $query = $this->db->get();
            if( $query->num_rows() > 0 ) {
                return $query->row();
            } else {
                return array();
            }
        }

        function insert_notis($form_data){
            $this->db->insert('list_notis', $form_data);
            if($this->db->affected_rows() == '1'){
                $id_last = $this->db->insert_id();
                return $id_last;
            }else{
                return 0;
            }
        }
/////////////////////////notis semasa///////////////////////////////////////
    function emel_user_t_semasa($t_date,$tahun){
    //$id_pbt = $_SESSION['id_pbt'];
    //echo $c_date;
    $query = $this->db->query('select hotels.emel,hotels.id,hotels.no_lesen,hotels.id_pbt,hotels.nama_hotel,
    GROUP_CONCAT(DISTINCT takwin.nama_bulan ORDER BY takwin.nama_bulan ASC SEPARATOR " & ") as t_bulan
    from bayaran_resit
    left join bayaran_bulan on bayaran_bulan.id = bayaran_resit.id_bayaran_bulan
    join hotels on hotels.id = bayaran_bulan.id_hotel
    join takwin on takwin.bulan = bayaran_bulan.bulan
    where bayaran_resit.id_pbt = "1"
    and bayaran_resit.status_resit = "3"
    and takwin.tarikh_hotel = "'.$t_date.'"
	and bayaran_bulan.tahun = "'.$tahun.'"
    group by hotels.id
    order by takwin.tarikh_hotel asc
    ');
    return $query->result();
    }

    function cur_run_number_tsemasa(){
        //echo $now2;
        //$id_pbt = $_SESSION['id_pbt'];
        $this->db->select('*');
        $this->db->from('no_rujukan_notis');
        $this->db->where('id_pbt', '1');
       $this->db->where('jenis_notis', 'semasa');
        //$this->db->order_by("tarikh_hotel", "desc");
        $this->db->limit(1);
        $query = $this->db->get();
        if( $query->num_rows() > 0 ) {
            return $query->row();
        } else {
            return array();
        }
    }

    function update_numbering_tsemasa($run_num){
        $id_pbt = $_SESSION['id_pbt'];
        $this->db->set('running_number', $run_num);
        $this->db->where('id_pbt', '1');
        $this->db->where('jenis_notis', 'semasa');
        $this->db->update('no_rujukan_notis');

            if ($this->db->affected_rows() == '1'){
            return TRUE;
        }
        return FALSE;
    }
    function detail_notis_s($id_hotel,$t_date,$tahun){
        //$id_pbt = $_SESSION['id_pbt'];
       // echo $id_hotel;
        //echo $c_date;
        $query = $this->db->query('select hotels.emel,hotels.id,hotels.no_lesen,hotels.id_pbt,hotels.nama_hotel,
        GROUP_CONCAT(DISTINCT takwin.nama_bulan ORDER BY takwin.bulan DESC SEPARATOR " & ") as t_bulan
        from bayaran_resit
        left join bayaran_bulan on bayaran_bulan.id = bayaran_resit.id_bayaran_bulan
        join hotels on hotels.id = bayaran_bulan.id_hotel
        join takwin on takwin.bulan = bayaran_bulan.bulan
        where bayaran_resit.id_pbt = "1"
        and bayaran_resit.status_resit = "3"
        and takwin.tarikh_hotel = "'.$t_date.'"
        and bayaran_bulan.tahun = "'.$tahun.'"
        and (bayaran_resit.jum_perlu_bayar > "0" or bayaran_resit.jum_perlu_bayar = "")
        and hotels.id = "'.$id_hotel.'"
        group by hotels.id
        order by takwin.tarikh_hotel asc');
        return $query->result();
        }

        function count_notis(){
            $id_pbt = $_SESSION['id_pbt'];
            $this->db->select('*');
            $this->db->from('list_notis');
            $this->db->where('id_pbt', $id_pbt);
            if(!empty($_SESSION['nama_hotel'])){
            $this->db->where('id_hotel', $_SESSION['nama_hotel']);
            }
            if(!empty($_SESSION['tahun'])){
                $this->db->where('year(tarikh_jana)', $_SESSION['tahun']);
            }
            //$this->db->group_by("kn_bayaran_pbt.id_kunci_kn");
            $query = $this->db->get();
            $rowcount = $query->num_rows();
            return $rowcount;
        }

        function paging_cetak_notis($year,$nama_hotel){
            $id_pbt = $_SESSION['id_pbt'];
            //$tarikh_kunci = $_SESSION['tarikh_kunci'];
            $this->db->select('hotels.nama_hotel,count(list_notis.id),list_notis.tarikh_jana,list_notis.link,hotels.id');
            $this->db->from('list_notis');
            $this->db->join('hotels','list_notis.id_hotel = hotels.id','left');
            $this->db->where('hotels.id_pbt', $id_pbt);
            $this->db->where('year(list_notis.tarikh_jana)', $year);
            $this->db->where('hotels.id', $nama_hotel);
            $this->db->group_by("list_notis.id");
            //$this->db->where('tarikh_kunci',$tarikh_kunci);
            $this->db->order_by("hotels.nama_hotel", "asc");
            $this->db->order_by("list_notis.tarikh_jana", "asc");
               // if(!empty($_SESSION['tahun'])){
                //$this->db->where('year(list_notis.tarikh_jana)', $_SESSION['tahun']);
               // }
               // if(!empty($_SESSION['nama_hotel'])){
                //    $this->db->where('hotels.id_hotel', $_SESSION['nama_hotel']);
                //     }
                //
            //$this->db->limit( $limit, $offset );


            $query = $this->db->get();
            return $query->result();
        }

        function paging_cetak_notis_all(){
            $id_pbt = $_SESSION['id_pbt'];

            //$tarikh_kunci = $_SESSION['tarikh_kunci'];
            $this->db->select('hotels.nama_hotel,count(list_notis.id) as jum,list_notis.tarikh_jana,list_notis.link,hotels.id,
            list_notis.jenis_notis');
            $this->db->from('list_notis');
            $this->db->join('hotels','list_notis.id_hotel = hotels.id','left');
            $this->db->where('hotels.id_pbt', $id_pbt);
           // $this->db->where('year(list_notis.tarikh_jana)', $year);
            //$this->db->where('hotels.id', $nama_hotel);
            $this->db->group_by("list_notis.id");
            //$this->db->where('tarikh_kunci',$tarikh_kunci);
            $this->db->order_by("hotels.nama_hotel", "asc");
            $this->db->order_by("list_notis.tarikh_jana", "asc");
               // if(!empty($_SESSION['tahun'])){
                //$this->db->where('year(list_notis.tarikh_jana)', $_SESSION['tahun']);
               // }
               // if(!empty($_SESSION['nama_hotel'])){
                //    $this->db->where('hotels.id_hotel', $_SESSION['nama_hotel']);
                //     }
                //
            //$this->db->limit( $limit, $offset );


            $query = $this->db->get();
            return $query->result();
        }

        public function check_search($limit = NULL, $offset = NULL){
            unset($_SESSION['nama_hotel']);
            unset($_SESSION['tahun']);


            $nama_hotel = $this->input->post('nama_hotel', true );
            $tahun = $this->input->post('tahun');

            if(!empty($nama_hotel)){
                $_SESSION['nama_hotel'] = $nama_hotel;
            }

            if(!empty($tahun)){
                $_SESSION['tahun'] = $tahun;
            }



        }
        public function cbx_pengusaha_pbt($id_pbt,$year1){
            // $id_pbt = $_SESSION['iduser'];
            $this->db->select('*');
            $this->db->from('hotels');
            $this->db->where('id_pbt', $id_pbt);
            $this->db->where('status_hotel <>', 3);
            //$this->db->where("(hotels.tarikh_tamat = '0000-00-00' OR year(hotels.tarikh_tamat) >= $year1)");
            //$this->db->where("(hotels.tarikh_tamat = '0000-00-00' OR year(hotels.tarikh_tamat) >= $year1)");
            $this->db->order_by("nama_hotel", "asc");
            $query = $this->db->get();
            return $query->result();
        }

        public function cbx_tahuns(){
            $this->db->select('*');
            $this->db->from('tahun');
            $query = $this->db->get();
            return $query->result();
        }

        public function tetapan_surat($id_pbt2){
            $this->db->select('*');
            $this->db->from('tetapan_surat');
            $this->db->where('id_pbt', $id_pbt2);
            $this->db->limit(1);
            $query = $this->db->get();
            if( $query->num_rows() > 0 ) {
                return $query->row();
            } else {
                return FALSE;
            }
        }
}

