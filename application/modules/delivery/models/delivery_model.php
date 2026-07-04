<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Delivery_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }

    function get_select()
    {
        return $this->db->select("a.*, c.SOTglFnlz,c.SOAlmt,c.SOCsNm,b.GdAlmt, b.GdKd, b.GdNm, b.GdTelp, b.GdFax, b.GdCP, b.GdKota, c.SOANo, c.SOTipe, IF(a.DOTglBK!='','SUDAH BK','BELUM BK') bk, 
            IF(c.SOValue <= c.SOTotByr, 'LUNAS','BELUM LUNAS') lunas,c.SOSales, c.SOJam, z.SaNm, y.CsTelp, c.SOTotByr,c.inv")
        ->from("trdo a")
        ->join("msgud b","a.GdANo=b.GdANo","LEFT")
        ->join("trso c","c.SOANo=LEFT(a.DOANo,15)","INNER")
        ->join("mssales z","c.SOSales=z.SaANo","LEFT")
        ->join("mscust y","c.CsANo=y.CsANo","LEFT");
    }

    // get data by id
    function get_by_id($id)
    {
        $d = $this->get_select()
        ->select("c.SOCsNm, c.SOAlmt, c.SOTglFnlz, c.SOTgl, c.SOKet, c.CsANo")
            //->join("mssales d","d.SaANo=c.SOSales")
        ->where("a.DOANo",$id)
        ->get()->result();
        return sizeof($d)>0 ? $d[0] : false;
    }
    
    // get total rows
    function total_rows($key = NULL, $param=NULL) {
        $q = $this->db->select("COUNT(a.DOANo) jml")
        ->from("trdo a")
        ->where('a.DOTgl != ""')
        ->join("msgud b","a.GdANo=b.GdANo","LEFT")
        ->join("trso c","c.SOANo=LEFT(a.DOANo,15)","LEFT");

        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        if (isset($param['bk']) && $param['bk']) {
            $q = $q->where("IF(a.DOTglBK!='','SUDAH BK','BELUM BK')='".$param['bk']."'",NULL, FALSE);
        }
        if (isset($param['input1']) && $param['input1']) {
            $q = $q->where("(c.SOANo LIKE '%".$param['input1']."%')",NULL,FALSE);
        }
        $detdo = false;
        if (isset($param['select2']) && $param['select2']) {
            if (isset($param['select2']) && $param['select2']!="") {
                $detdo = true;
                $q = $q->join("detdo d","a.DOANo=d.DOANo","LEFT")
                ->join("msprod e","d.PdANo=e.PdANo","LEFT")
                ->where("e.PdKonsy='".$param['select2']."'",NULL,FALSE);
            }
        }
        if (isset($param['kode_field']) && $param['kode_field']!="") {
            if (isset($param['kode']) && $param['kode']!="") {
                if (!$detdo) {
                    $q = $q->join("detdo d","a.DOANo=d.DOANo","LEFT")
                ->join("msprod e","d.PdANo=e.PdANo","LEFT");
                }
                $q = $q->join("msmerk f","e.MrANo=f.MrANo","LEFT")
                ->where("(".$param['kode_field']." LIKE '%".$param['kode']."%')",NULL,FALSE);
            }
        }
        return $q->get()->row()->jml;
    }

    // get data with limit and search
    function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
        $q = $this->get_select()
        ->where('a.DOTgl != ""')
        ->group_by("a.DOANo")
        ->limit($limit,$start);
        
        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->join("detdo d","a.DOANo=d.DOANo","LEFT")
            ->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        if (isset($param['bk']) && $param['bk']) {
            $q = $q->where("IF(a.DOTglBK!='','SUDAH BK','BELUM BK')='".$param['bk']."'",NULL, FALSE);
        }
        if (isset($param['input1']) && $param['input1']) {
            $q = $q->where("(c.SOANo LIKE '%".$param['input1']."%')",NULL,FALSE);
        }
        $detdo = false;
        if (isset($param['select2']) && $param['select2']) {
            if (isset($param['select2']) && $param['select2']!="") {
                $detdo = true;
                $q = $q->join("msprod e","d.PdANo=e.PdANo","LEFT")
                ->where("e.PdKonsy='".$param['select2']."'",NULL,FALSE);
            }
        }
        if (isset($param['kode_field']) && $param['kode_field']!="") {
            if (isset($param['kode']) && $param['kode']!="") {
                if (!$detdo) {
                    $q = $q->join("msprod e","d.PdANo=e.PdANo","LEFT");
                }
                $q = $q->join("msmerk f","e.MrANo=f.MrANo","LEFT")
                ->where("(".$param['kode_field']." LIKE '%".$param['kode']."%')",NULL,FALSE);
            }
        }
        if(!empty($param['kolom_order'])) {
            $q->order_by($param['kolom_order'], $order);
        }
        $q->order_by($param['kolom'], $order);

        return $q->get()->result();
    }


    // get data with limit and search
    function msj_get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
        $q = $this->get_select()
        ->order_by($param['kolom_do'],$order)
        ->where('a.DOTgl != ""')
        ->limit($limit,$start);
        
        if (isset($param['kolom_do']) && $param['kolom_do']!="") {
            $q = $q->where("(".$param['kolom_do']." LIKE '%".$key."%')",NULL,FALSE);
        }
        if (isset($param['bk']) && $param['bk']) {
            $q = $q->where("IF(a.DOTglBK!='','SUDAH BK','BELUM BK')='".$param['bk']."'",NULL, FALSE);
        }
        if (isset($param['input1']) && $param['input1']) {
            $q = $q->where("(c.SOANo LIKE '%".$param['input1']."%')",NULL,FALSE);
        }
        if (isset($param['kode_field']) && $param['kode_field']!="") {
            if (isset($param['kode']) && $param['kode']!="") {
                $q = $q->join("detdo d","a.DOANo=d.DOANo","LEFT")
                ->join("msprod e","d.PdANo=e.PdANo","LEFT")
                ->join("msmerk f","e.MrANo=f.MrANo","LEFT")
                ->where("(".$param['kode_field']." LIKE '%".$param['kode']."%')",NULL,FALSE);
            }
        }
        return $q->get()->result();
    }

    // insert data
    function insert($data)
    {
        $this->db->insert('trdo', $data);
    }

    // update data
    function update($id, $data)
    {
        $this->db->where('DOANo', $id)
        ->update('trdo', $data);
    }

    // delete data
    function delete($id)
    {
        $this->db->where('DOANo', $id);
        $this->db->delete('detdo');
        $this->db->where('DOANo', $id);
        $this->db->delete('trdo');
    }

    function get_detdo($do='')
    {
        if ($do!='') {
            $q = $this->db->select("a.GdANo, a.DOKet, b.*,c.*,d.MrNm, e.DSOHrgSatNet, e.DSOPs2, e.DSOPs1, e.DSOPs3, e.DSORp, f.PdHrgPL")
            ->from("trdo a")
            ->join("detdo b","a.DOANo=b.DOANo")
            ->join("msprod c","b.PdANo=c.PdANo")
            ->join("msmerk d","d.MrANo=c.MrANo",'LEFT')
            ->join("detso e","e.SOANo=LEFT(b.DOANo,15) AND e.PdANo=b.PdANo AND e.DSOSeq=b.DDOSeq",'LEFT')
            ->join("mspdhrg f","f.PdANo=c.PdANo",'LEFT')
            ->where("a.DOANo",$do)
            ->where("b.DDOQty > 0",null,false)
            ->get();
            return $q->result();
        }
    }

    // ajax
    function tampil_produk($so=null, $do =NULL) {
        $q = $this->db->select("c.DOANo, b.PdANo, IFNULL(c.PdSeri,b.PdSeri) PdSeri, c.DDOstBL, b.DSOHPP, b.DSOHrgSatNet, 
            b.DSOQty, b.DSOQtyKrm, b.DSOQtyRJ, b.DSOstBL, b.DSOstPromo,b.DSOSeq,b.DSOGdg,
            d.PdNm, d.MrANo,e.MrNm, d.PdSat,d.PdKonsy,d.PdJasa, f.SpANo, f.SpKonsy, c.DDOQty, c.DDOSeq, IF(g.SJANo IS NULL,'TIDAK','YA') sj,g.SJANo, c.NoFaktur")
        ->from("trso a")
        ->join("detso b","b.SOANo=a.SOANo","LEFT")
        ->join("detdo c","c.DOANo='".$do."' AND c.PdANo=b.PdANo and c.DDOSeq=b.DSOSeq","LEFT")
        ->join("msprod d","d.PdANo=b.PdANo","LEFT")
        ->join("msmerk e","e.MrANo=d.MrANo","LEFT")
        ->join("mssupp f","f.SpANo=d.SpANo","LEFT")
        ->join("detsj g","c.DOANo=g.DSJRefNo AND g.PdANo=c.PdANo","LEFT")
        ->where("a.SOANo",$so)
        ->order_by("b.DSOSeq", "ASC")
        ->group_by("b.PdANo")
        ->group_by("b.DSOSeq")
        ->get();
        return $q->result();
    }

    function is_sudah_do($so='')
    {
        if ($so!='') {
            $q = $this->db->query("SELECT a.SOANo, SUM(b.DSOQty) sqty, SUM(b.DSOQtyKrm) sqtykrm FROM trso a
                LEFT JOIN detso b ON a.SOANo=b.SOANo
                WHERE a.SOANo = '$so'")->result();
            return ($q[0]->sqty <= $q[0]->sqtykrm);
        } else {
            return FALSE;
        }
    }


    function insert_no_bo($id = null)
    {
        $user = $this->session->userdata('user_id');
        $q = $this->db->select("*")
        ->from("trdo")
        ->where("DOANo", $id)
        ->where("DOLsUsr", $user)
        ->get();

        if ($q->num_rows()==0) { 
            $data = array('DOANo'   => $id,
              'DOLsUsr' => $user
          );
            $this->db->insert('trdo',$data);
            return true;
        } else {
            return false;
        }
    }
    //get new doano 
    function get_new_doid($so = ''){
        if ($so!='') {
            $usr = $this->session->userdata("user_id");
            $q = $this->db->query("SELECT * FROM trdo a WHERE a.DOANo LIKE '$so%' 
               AND (ISNULL(a.DOTgl) OR a.DOTgl='') AND DOLsUsr='$usr'");
            if ($q->num_rows()==0) {
                $q = $this->db->select("IFNULL(MAX(CAST(RIGHT(a.DOANo,2) AS SIGNED)),0)+1 AS newid",FALSE)
                ->from("trdo a")
                ->where("LEFT(a.DOANo,15) = '$so'",NULL,FALSE)
                ->get()->row();
                $user = $this->session->userdata("user_id");
                $id = $so."-DO".str_pad($q->newid, 2, '0', STR_PAD_LEFT);
                return $id;
            } else {
                return $q->row()->DOANo;
            }
        }
    }
    function clearTmp()
    {
        $user = $this->session->userdata("user_id");
        $data = array(
            'DOTgl'     => "",
            'DOLsUsr'   => $user,
        );
        $this->db->where($data);
        $this->db->delete("trdo");
        $this->db->query("DELETE a FROM detdo a
            LEFT JOIN trdo b ON a.DOANo=b.DOANo
            WHERE ISNULL(b.DOANo)");
    }

    function update_print($id){
        $this->db->query("UPDATE trdo SET DOPrint=DOPrint+1 WHERE DOANo='".$id."'");
    }
    function update_faktur($id){
        $this->db->query("UPDATE trdo SET DOPrintFaktur=DOPrintFaktur+1 WHERE DOANo='".$id."'");
    }
    // end

}
