<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Tagihan_model extends CI_Model {
    public $table = 'trtagihan';
    function __construct() {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }

    function get_by_id($id) {
        /* $q = $this->db->select('b.*,a.*, c.GdKd, c.GdNm, d.SaNm, e.SpNm, IF(SUM(f.DPOQty)-SUM(f.DPOQtyBM) = 0,"SUDAH BM","BELUM BM") AS status, ROUND(SUM(f.DPOQty*f.DPOHrgSatNet),2) total')
        ->join('trpo b','b.POANo=LEFT(a.POANo,15)','LEFT')
        ->join('msgud c','c.GdANo=b.GdANo','LEFT')
        ->join('mssales d','d.SaANo=b.POUsr','LEFT')
        ->join('mssupp e','e.SpANo=b.SpANo','LEFT')
        ->join('detpo f', 'LEFT(a.POANo,15) = f.POANo','LEFT')
        ->where('a.POANo', $id)
        ->group_by('a.POANo')
        ->get('trtagihan a'); */
        $q = $this->db->select('a.*,ta.TtAppStsFin,ta.TtAppUsrFin,k.UsrNm')
        ->join('trtagihan_apv ta','ta.POANo=a.POANo','LEFT')
        ->join("msuserid k","k.UsrANo=ta.TtAppUsrFin","LEFT")
        ->where('a.POANo', $id)
        ->group_by('a.POANo')
        ->get('trtagihan a');
        if ($q->num_rows()>0) {
         //   echo $this->db->last_query();die();
          return $q->row();
        }

       // die('tes');
        return $this->get_by_id_poso($id);
    }

    function get_by_id_poso($id) {
        $this->db->select('b.*,a.*, "" AS GdKd, "" AS GdNm, d.SaNm, e.SpNm, IF(SUM(f.DPOQty)-SUM(f.DPOQtyBM) = 0,"SUDAH BM","BELUM BM") AS status, ROUND(SUM(f.DPOQty*f.DPOHrgSatNet),2) total')
        ->join('trporefso b','b.PSANo=LEFT(a.POANo,20)','LEFT')
        ->join('mssales d','d.SaANo=b.POUsr','LEFT')
        ->join('mssupp e','e.SpANo=b.SpANo','LEFT')
        ->join('detporefso f', 'LEFT(a.POANo,20) = f.PSANo','LEFT')
        ->where('a.POANo', $id)
        ->group_by('a.POANo');
        return $this->db->get('trtagihan a')->row();
    }
    
    function get_filter_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
        $q = $this->db->select('*')
        ->from('trtagihan a')
        ->limit($limit, $start)
        ->order_by($param, $order);
        
        if (isset($param) && $param!="") {
            $q = $q->where("(".$param." LIKE '%".$key."%')", NULL, FALSE);
        }
        if ($this->session->userdata('group')=="yk02") {
            $q = $q->where('SpANo',$this->session->userdata('username'));
        }

        return $this->db->get()->result();
    }

    function total_rows($key = NULL, $param=NULL) {
        $q = $this->db->select('a.POANo')
        ->from('trtagihan a')
        ->join('trtagihan_apv b','a.POANo=b.POANo','LEFT')
        // ->join('trpo tp','LEFT(a.POANo,15) = RIGHT(tp.POANo,15)','LEFT')
        ->join('mssupp c','a.SpANo=c.SpANo','LEFT');
        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')", NULL, FALSE);
        }
        if (isset($param['select1']) && $param['select1']!="") {
            if ($param['select1']=="A") {
                $q = $q->where('CONCAT(IFNULL(LEFT(b.TtAppStsMD,2),""),
                   IFNULL(LEFT(b.TtAppStsACC,2),""),
                   IFNULL(LEFT(b.TtAppStsCC,2),""),
                   IFNULL(LEFT(b.TtAppStsMK,2),""),
                   IFNULL(LEFT(b.TtAppStsFin,2),""),
                   IFNULL(LEFT(b.TtAppStsDir,2),"")) NOT LIKE "%0%" AND CONCAT(IFNULL(LEFT(b.TtAppStsMD,2),""),
                   IFNULL(LEFT(b.TtAppStsACC,2),""),
                   IFNULL(LEFT(b.TtAppStsCC,2),""),
                   IFNULL(LEFT(b.TtAppStsMK,2),""),
                   IFNULL(LEFT(b.TtAppStsFin,2),""),
                   IFNULL(LEFT(b.TtAppStsDir,2),"")) != ""', NULL, FALSE);
            }
            if ($param['select1']=="R") {
                $q = $q->where('CONCAT(IFNULL(LEFT(b.TtAppStsMD,2),""),
                   IFNULL(LEFT(b.TtAppStsACC,2),""),
                   IFNULL(LEFT(b.TtAppStsCC,2),""),
                   IFNULL(LEFT(b.TtAppStsMK,2),""),
                   IFNULL(LEFT(b.TtAppStsFin,2),""),
                   IFNULL(LEFT(b.TtAppStsDir,2),"")) LIKE "%0%"', NULL, FALSE);
            }

            if ($param['select1']=="P") {
                $q = $q->where('CONCAT(IFNULL(LEFT(b.TtAppStsMD,2),""),
                   IFNULL(LEFT(b.TtAppStsACC,2),""),
                   IFNULL(LEFT(b.TtAppStsCC,2),""),
                   IFNULL(LEFT(b.TtAppStsMK,2),""),
                   IFNULL(LEFT(b.TtAppStsFin,2),""),
                   IFNULL(LEFT(b.TtAppStsDir,2),"")) = ""', NULL, FALSE);
            }
        }

            if(isset($param['tipe']) && $param['tipe']!=""){
                $q = $q->join('trpo tp','LEFT(a.POANo,15) = RIGHT(tp.POANo,15)','LEFT')->where("tp.POKonsy",$param['tipe']);
            }

            
            return $this->db->count_all_results();
        }

        function cekAprovePosition($poaNo,$akses){
			$this->db->select(''.$akses.'');
			$this->db->where('POANo',$poaNo);
			$this->db->from('trtagihan_apv');
			return $this->db->get()->row();
		}
		

        function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
            $q = $this->db->select('b.*,a.*, c.SpNm, IF(b.POANo="","N","Y") sts, c.SpTOP')
            ->from('trtagihan a')
            ->join('trtagihan_apv b','a.POANo=b.POANo','LEFT')
            ->join('mssupp c','a.SpANo=c.SpANo','LEFT')
            // ->join('trpo tp','LEFT(a.POANo,15) = RIGHT(tp.POANo,15)','LEFT')
            ->limit($limit, $start)
            ->order_by($param['kolom'] ,$order);

            if (isset($param['kolom']) && $param['kolom']!="") {
                $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')", NULL, FALSE);
            }
            if (isset($param['select1']) && $param['select1']!="") {
                if ($param['select1']=="A") {
                    $q = $q->where('CONCAT(IFNULL(LEFT(b.TtAppStsMD,2),""),
                       IFNULL(LEFT(b.TtAppStsACC,2),""),
                       IFNULL(LEFT(b.TtAppStsCC,2),""),
                       IFNULL(LEFT(b.TtAppStsMK,2),""),
                       IFNULL(LEFT(b.TtAppStsFin,2),""),
                       IFNULL(LEFT(b.TtAppStsDir,2),"")) NOT LIKE "%0%" AND CONCAT(IFNULL(LEFT(b.TtAppStsMD,2),""),
                       IFNULL(LEFT(b.TtAppStsACC,2),""),
                       IFNULL(LEFT(b.TtAppStsCC,2),""),
                       IFNULL(LEFT(b.TtAppStsMK,2),""),
                       IFNULL(LEFT(b.TtAppStsFin,2),""),
                       IFNULL(LEFT(b.TtAppStsDir,2),"")) != ""', NULL, FALSE);
                }
                if ($param['select1']=="R") {
                    $q = $q->where('CONCAT(IFNULL(LEFT(b.TtAppStsMD,2),""),
                       IFNULL(LEFT(b.TtAppStsACC,2),""),
                       IFNULL(LEFT(b.TtAppStsCC,2),""),
                       IFNULL(LEFT(b.TtAppStsMK,2),""),
                       IFNULL(LEFT(b.TtAppStsFin,2),""),
                       IFNULL(LEFT(b.TtAppStsDir,2),"")) LIKE "%0%"', NULL, FALSE);
                }

                if ($param['select1']=="P") {
                    $q = $q->where('CONCAT(IFNULL(LEFT(b.TtAppStsMD,2),""),
                       IFNULL(LEFT(b.TtAppStsACC,2),""),
                       IFNULL(LEFT(b.TtAppStsCC,2),""),
                       IFNULL(LEFT(b.TtAppStsMK,2),""),
                       IFNULL(LEFT(b.TtAppStsFin,2),""),
                       IFNULL(LEFT(b.TtAppStsDir,2),"")) = ""', NULL, FALSE);
                }
            }

            if(isset($param['tipe']) && $param['tipe']!=""){
                $q = $q->join('trpo tp','LEFT(a.POANo,15) = RIGHT(tp.POANo,15)','LEFT')->where("tp.POKonsy",$param['tipe']);
            }

            
            return $this->db->get()->result();
        }

        function insert($data) {
            $this->db->insert($this->table, $data);
        }

        function update($po, $data) {
            $this->db->where('POANo', $po)
            ->update($this->table, $data);
        }

        function get_detail_po($POANo='')
        {
          if (strlen($POANo)>20) {
              return $this->get_detail_poso($POANo);
          }
          $q = $this->db->select("b.*, c.PdPPN, c.PdKw, c.PdFormula, c.PdNm, c.PdSat, d.MrNm, h.PdHrgPL, h.PdHrgBeliNet")
          ->from("trpo a")
          ->join('detpo b','a.POANo=b.POANo','LEFT')
          ->join('msprod c','b.PdANo=c.PdANo','LEFT')
          ->join('msmerk d','d.MrANo=c.MrANo','LEFT')
          ->join('mspdhrg h','h.PdANo=b.PdANo','LEFT')
          ->where("a.POANo",substr($POANo,0,15))
          ->order_by("b.DPOSeq","ASC")
          ->get();
          return $q->result();
        }

        function get_detail_poso($POANo='')
        {
            $q = $this->db->select("b.*, c.PdPPN, c.PdKw, c.PdFormula, c.PdNm, c.PdSat, d.MrNm, h.PdHrgPL, h.PdHrgBeliNet")
            ->from("trporefso a")
            ->join('detporefso b','a.PSANo=b.PSANo','LEFT')
            ->join('msprod c','b.PdANo=c.PdANo','LEFT')
            ->join('msmerk d','d.MrANo=c.MrANo','LEFT')
            ->join('mspdhrg h','h.PdANo=b.PdANo','LEFT')
            ->where("a.PSANo",substr($POANo,0,20))
            ->order_by("b.DPSSeq","ASC")
            ->get();
            return $q->result();
        }

        function is_exist($POANo='')
        {
            $q = $this->db->where('POANo',$POANo)
            ->get('trtagihan_apv')
            ->num_rows();
            return $q>0;
        }
    }
