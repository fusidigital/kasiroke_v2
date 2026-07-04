<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Rj_model extends CI_Model
{

    public $table = 'detretj';
    public $id = 'RJANo';
    public $order = 'DESC';

    function __construct()
    {
        parent::__construct();
    }

    function get_so_data($limit, $start = 0, $key = NULL, $param = null) {
        $this->db->_protect_identifiers=false;
        $q = $this->db->select("*")
        ->from("trso a")
        ->join("detso e","a.SOANo=e.SOANo")
        ->join("msprod f","e.PdANo=f.PdANo","LEFT")
        ->join("mssales s","s.SaANo=a.SOSales","LEFT")
        ->join("mscust c","c.CsANo=a.CsANo","LEFT")
        ->where('a.SOTgl != ""')
        ->limit($limit,$start)
        ->order_by("a.SOANo", "desc")
        ->group_by("a.SOANo");

        if ($key!="") {
            $q = $q->where("(".$param['kolom1']." LIKE '%".$key."%')",NULL,FALSE);
        }else{
            $q = $q->where("(".$param['kolom1']." LIKE '%".$key."%')",NULL,FALSE);
        }

        if (isset($param['f']) && $param['f']!="") {
          $q = $q->where("IF((a.SOTglFnlz)='', '0','1') ='".$param['f']."'");
      }

      $detso = false;
      if (isset($param['lunas']) && $param['lunas']!="") {
          $detso = true;
          $q = $q->where("IF(a.SOValue <= a.SOTotByr, 'L','B') = '".$param['lunas']."'");
      }

      if (isset($param['kirim']) && $param['kirim']!="") {
          if ($key=='') {
            $q = $q->having("IF(SUM(e.DSOQty) - SUM(e.DSOQtyKrm) > 0, '0','1') = '".$param['kirim']."'");
        }$q = $q->having("IF(SUM(e.DSOQty) - SUM(e.DSOQtyKrm) > 0, '0','1') = '".$param['kirim']."'");

    }
    if (isset($param['pos']) && $param['pos']!="") {
      $q = $q->where("a.SOPOS", $param['pos']);
  }

  if (isset($param['tipe']) && $param['tipe']!="") {
      $q = $q->where("a.SOTipe", $param['tipe']);
  }
  if (isset($param['kode']) && $param['kode']!="" ) {
      $q = $q->where("(e.PdANo LIKE '%".$param['kode']."%' OR f.PdNm LIKE '%".$param['kode']."')", null,  false);
  }

  return $q->get()->result();
}

    // get data by id
function get_id($id)
{
    $q=$this->db->where('t.RJANo', $id)
    ->join('detretj d','t.RJANo=d.RJANo','left');
    return $q->get('trretj t')->row();
}

function get_detsj($id)
{
    $q = $this->db->where('t.RJANo', $id);

    return $q->get('detretj t')->result();
}

public function update_total_retur()
{
    $this->db->query("
        UPDATE trretj t
        JOIN (
            SELECT 
            RJANo,
            SUM(DRJQty * DRJHrgSatNet) AS total_retur
            FROM detretj
            GROUP BY RJANo
            ) d ON t.RJANo = d.RJANo
        SET t.TotalRetur = d.total_retur
        WHERE d.total_retur > 0
        AND (t.TotalRetur IS NULL OR t.TotalRetur = 0)
        ");
}

function get_by_id($id)
{
    $q=$this->db->select("so.*,t.*,s.SaNm,f.GdANo,f.GdKd,f.GdNm,u.UsrNm")
    ->from('trretj t')
    ->join('detretj d','t.RJANo=d.RJANo','left')
    ->join('msuserid u','u.UsrANo=t.RJLsUsr','left')
    ->join("msgud f","t.GdANo=f.GdANo",'left')
    ->join('trso so','so.SOANo=left(t.RJANo,15)','left')
    ->join("mssales s","s.SaANo=so.SOSales","left")
    ->where('t.RJANo', $id);
    return $q->get()->row();
}

function get_rj($id)
{
    $q = $this->db->select("*")
    ->from("trretj t")
    ->join('trso so','so.SOANo=SUBSTR(t.RJANo,0,15)')
    ->join("msgud f","t.GdANo=f.GdKd")
    ->join("mssales s","s.SaANo=so.SOSales")
    ->where('t.RJANo', $id);
    return $q->get()->row();
}
    // get total rows
function total_rows($key = NULL, $param = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("*")
    ->from("trretj t")
    ->join('trso so','so.SOANo=SUBSTR(t.RJANo,1,15)')
    ->join("msgud f","t.GdANo=f.GdKd","LEFT")
    ->join("mssales s","s.SaANo=so.SOSales");


    if ($key!='') {
        $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    } else {

    }

    if (isset($param['row']) && $param['row']!="" && $key!='') {
        if ($param['row']=="SUM(e.DRJHrgSatNet)") {
            $q = $q->having("$param[row] LIKE '%".$key."%'",NULL,FALSE);
        }else{
           $q = $q->where("".$param['row']." like '%".$key."%'");
       }
   }

   if (isset($param['sales']) && $param['sales']!="") {
      $q = $q->where("so.SOSales like '%".$param['sales']."%' or (s.SaNm LIKE '%".$param['sales']."%')");
  }

  if (isset($param['kode']) && $param['kode']!="") {
    $q = $q->where("e.PdANo like '%".$param['kode']."%'");
}

if (isset($param['status']) && $param['status']!="") {
        //
    if ($param['status']==0) {
        $q = $q->where("IF(t.RJTglBM='','0','4')='".$param['status']."'");
    }
    if ($param['status']==1) {
        $q = $q->where("t.RJRefBSO","");
        $q = $q->where("t.RJTglBM!=''",'',FALSE);
    }
    if($param['status']==2){
        $q = $q->where("t.RJRefBSO!=''",'',FALSE);
        $q = $q->where("t.RJTglBM!=''",'',FALSE);
    }
}
return $this->db->count_all_results();
}

    // get data with limit and search
function get_limit_data($limit, $start = 0, $key = NULL, $param = null , $order = null) {
    $this->db->_protect_identifiers=false;

    $q = $this->db->select("*,f.GdNm,f.GdKd,SUM(e.DRJHrgSatNet*e.DRJQty) AS total")
    ->from("trretj t")
    ->join('trso so','so.SOANo=SUBSTR(t.RJANo,1,15)')
    ->join("msgud f","t.GdANo=f.GdANo","LEFT")
    ->join("mssales s","s.SaANo=so.SOSales","left")
    ->join("detretj e","t.RJANo=e.RJANo","left")
    ->join("msprod g","g.PdANo=e.PdANo")
    ->join("msmerk h","g.MrANo=h.MrANo")
    ->limit($limit,$start)
    ->order_by("".$param['kolom']."", $order)
    ->group_by("t.RJANo");

    if ($key!='') {
        $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
    }

    if (isset($param['row']) && $param['row']!="" && $key!='') {
        if ($param['row']=="SUM(e.DRJHrgSatNet)") {
            $q = $q->having("$param[row] LIKE '%".$key."%'",NULL,FALSE);
        }else{
           $q = $q->where("".$param['row']." like '%".$key."%'");
       }
   }

   if (isset($param['sales']) && $param['sales']!="") {
      $q = $q->where("so.SOSales like '%".$param['sales']."%' or (s.SaNm LIKE '%".$param['sales']."%')");
  }

  if (isset($param['kode_field']) && $param['kode_field']!="") {
    if (isset($param['kode']) && $param['kode']!="") {
        $q = $q->where("(".$param['kode_field']." LIKE '%".$param['kode']."%')",NULL,FALSE);
    }
}

if (isset($param['status']) && $param['status']!="") {
        //
    if ($param['status']==0) {
        $q = $q->where("IF(t.RJTglBM='','0','4')='".$param['status']."'");
    }
    if ($param['status']==1) {
        $q = $q->where("t.RJRefBSO","");
        $q = $q->where("t.RJTglBM!=''",'',FALSE);
    }
    if($param['status']==2){
        $q = $q->where("t.RJRefBSO!=''",'',FALSE);
        $q = $q->where("t.RJTglBM!=''",'',FALSE);
    }
}
return $q->get()->result();
}

    // insert data
function insert($data)
{
    $this->db->insert('trretj', $data);
}

    // update data
function update($id, $data)
{
    $this->db->where($this->id, $id);
    $this->db->update('trretj', $data);
}

    // delete data
function delete($id)
{
    if ($id!="" && $id!=null) {
     $this->db->where('RJANo', $id);
     $this->db->delete('detretj');

     $this->db->where('RJANo', $id);
     $this->db->delete('trretj');
 }

}

function delete_det($id)
{
    $this->db->where('RJANo', $id);
    $this->db->delete('detretj');
}

// ajax
function clearTmp()
{
    $user = $this->session->userdata("user_id");
    $data = array(
        'RJTgl'     => "",
        'RJLsUsr'   => $user,
    );
    $this->db->where($data);
    $this->db->delete("trretj");
    $this->db->query("DELETE a FROM detretj a
        LEFT JOIN trretj b ON a.RJANo=b.RJANo
        WHERE ISNULL(b.RJANo)");
}

function get_tempo_detail($SOANo=null) {
    $q = $this->db->query("SELECT s.DSOstBL,s.PdANo,s.DSOSeq,s.PdSeri,s.DSOstBL,s.DSOHPP,s.DSOHrgSatNet,s.DSOQty,s.DSOQtyKrm,s.DSOQtyRJ,p.PdNm,p.PdSat,m.MrNm 
        FROM detso s
        LEFT JOIN msprod p ON p.PdANo=s.PdANo
        LEFT JOIN msmerk m ON m.MrANo=p.MrANo
        WHERE s.SOANo='$SOANo'");
    return $q->result();
}

function tampil_produk_rj($RJANo=null) {
    $q = $this->db->query("SELECT a.RJANo,t.PdSeri,t.PdANo,t.DRJstBL, IFNULL(t.DRJQty, 0) AS DRJQty,s.DSOSeq,s.DSOHPP,s.DSOHrgSatNet,s.DSOQty,s.DSOQtyKrm,s.DSOQtyRJ,p.PdNm,p.PdSat,m.MrNm 
        FROM trretj a
        LEFT JOIN detretj t ON t.RJANo=a.RJANo
        LEFT JOIN detso s ON LEFT(t.RJANo,15)=s.SOANo AND (s.PdANo=t.PdANo) AND (s.DSOSeq=t.DRJSeq)
        LEFT JOIN msprod p ON p.PdANo=s.PdANo
        LEFT JOIN msmerk m ON m.MrANo=p.MrANo
        WHERE t.RJANo='$RJANo'");
    return $q->result();
}

function tampil_produk_rj_pdf($no=null) {
    $q = $this->db->query("SELECT * FROM detretj t 
        LEFT JOIN msprod p ON p.PdANo=t.PdANo
        LEFT JOIN mspdhrg h ON h.PdANo=p.PdANo
        LEFT JOIN msmerk m ON m.MrANo=p.MrANo
        WHERE t.RJANo='$no' and t.DRJQty<>'' group by t.PdANo,t.DRJSeq");
    return $q->result();
}


function get_new_rjid($so = ''){
    if ($so!='') {
        $usr = $this->session->userdata("user_id");
        $q = $this->db->query("SELECT * FROM trretj a WHERE a.RJANo LIKE '$so%' 
           AND (ISNULL(a.RJTgl) OR a.RJTgl='') AND RJLsUsr='$usr'");
        if ($q->num_rows()==0) {
            $q = $this->db->select("IFNULL(MAX(CAST(RIGHT(a.RJANo,2) AS SIGNED)),0)+1 AS newid",FALSE)
            ->from("trretj a")
            ->where("LEFT(a.RJANo,15) = '$so'",NULL,FALSE)
            ->get()->row();
            $user = $this->session->userdata("user_id");
            $id = $so."-RJ".str_pad($q->newid, 2, '0', STR_PAD_LEFT);
            return $id;
        } else {
            return $q->row()->RJANo;
        }
    }
}

function update_print($id){
    $this->db->query("UPDATE trretj SET RJPrint=RJPrint+1 WHERE RJANo='".$id."'");
}

function get_detrj($RJANo='')
{
    if ($RJANo!='') {
        $q = $this->db->select("a.GdANo, b.*,c.*")
        ->from("trretj a")
        ->join("detretj b","a.RJANo=b.RJANo")
        ->join("msprod c","b.PdANo=c.PdANo")
        ->where("a.RJANo",$RJANo)
        ->get();
        return $q->result();
    }
}
function insert_trstok($data)
{
    $this->db->insert('trstok', $data);
}

}