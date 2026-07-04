<?php
if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Rb_model extends CI_Model
{

  public $table = 'detretb';
  public $id = 'RBANo';
  public $order = 'DESC';

  function __construct()
  {
    parent::__construct();
  }

    // get data by id
  function get_by_id($id)
  {
    return $this->get_q()
    ->where("a.RBANo",$id)
    ->get()->row();
  }

  private function get_q()
  {
    return $this->db->select("a.*, b.SpNm, c.SaANo, c.SaNm, IF(k.KBANo IS NULL,'', k.KBANo) sts_kb")
    ->from("trretb a")
    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")
    ->join("mssales c","a.RBUsr=c.SaANo","LEFT")
    ->join("detkb k","left(k.DKBRefNo,15)=a.RBANo","LEFT")
    ->order_by("a.RBANo","DESC");
  }
    // get total rows
  function total_rows($key = NULL, $konsy = "N", $param = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("a.*, b.SpNm, c.SaANo, c.SaNm")
    ->from("trretb a")
    ->join("detretb d ","d.RBANo=a.RBANo")
    ->join("msprod f","d.PdANo=f.PdANo","LEFT")
    ->join("msmerk g","f.MrANo=g.MrANo","LEFT")
    ->join("mssupp b","a.SpANo=b.SpANo","LEFT")
    ->where("a.id_cabang", $this->session->userdata('id_cabang'))
    ->where("a.RBKonsy", $konsy);

    if ($key!='') {
      $q = $q->where("".$param['kolom']." like '%".$key."%'");
    }
// suplier
    if (isset($param['input1']) && $param['input1']!="") {
      $q = $q->where("a.SpANo like '%".$param['input1']."%' or (b.SpNm LIKE '%".$param['input1']."%')");
    }
    // produk
    if (isset($param['input2']) && $param['input2']!="") {
      $q = $q->where("d.PdANo like '%".$param['input2']."%'");
    }

    if (isset($param['status']) && $param['status']!="") {
      $q = $q->where("IF((d.DRBQtyBK-d.DRBQty)='0','1','0')='".$param['status']."'");
    }

    return $this->db->count_all_results();
  }

    // get total rows
  function total_rows_produk($key = NULL, $param = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("*")
    ->from("msprod p")
    ->join('msmerk m','p.MrANo=m.MrANo','left')
    ->join('mspdhrg h','p.PdANo=h.PdANo','left')
    ->join('msjnsprod j','j.JnsANo=p.JnsANo','left')
    ->join('mssupp s','s.SpANo=p.SpANo','left');

    if ($key=='') {
    } else {
      $q = $q->where("".$param['kolom_sup']." LIKE '%".$key."%'",NULL,FALSE);
    }

    if (isset($param['input1']) && $param['input1']!="") {
      $q = $q->where("(s.SpNm like '%".$param['input1']."%' or p.SpANo like '%".$param['input1']."%')");
    }
    if (isset($param['f']) && $param['f']!="") {
      $q = $q->where("p.PdJasa = '".$param['f']."'");
    }

    if (isset($param['lunas']) && $param['lunas']!="") {
     $q = $q->where("p.PdFormula = '".$param['lunas']."'");
   }

   if (isset($param['kirim']) && $param['kirim']!="") {
    $q = $q->where("p.PdLock = '".$param['kirim']."'");

  }

  if (isset($param['tipe']) && $param['tipe']!="") {
    $q = $q->where("p.PdKonsy = '".$param['tipe']."'");
  }

  return $this->db->count_all_results();
}

    // get data with limit and search
function get_limit_data_produk($limit, $start = 0, $key = NULL, $param = null, $order=null) {
  $this->db->_protect_identifiers=false;
  $q = $this->db->select("*")
  ->from("msprod p")
  ->join('msmerk m','p.MrANo=m.MrANo','left')
  ->join('mspdhrg h','p.PdANo=h.PdANo','left')
  ->join('msjnsprod j','j.JnsANo=p.JnsANo','left')
  ->join('mssupp s','s.SpANo=p.SpANo','left')
  ->order_by('p.pdano', $order)
  ->limit($limit,$start);

  if ($key!='') {
    $q = $q->where("".$param['kolom_sup']." LIKE '%".$key."%'",NULL,FALSE);
  }

  if (isset($param['input1']) && $param['input1']!="") {
    $q = $q->where("(s.SpNm like '%".$param['input1']."%' or p.SpANo like '%".$param['input1']."%')");
  }
  if (isset($param['f']) && $param['f']!="") {
    $q = $q->where("p.PdJasa = '".$param['f']."'");
  }

  if (isset($param['lunas']) && $param['lunas']!="") {
   $q = $q->where("p.PdFormula = '".$param['lunas']."'");
 }

 if (isset($param['kirim']) && $param['kirim']!="") {
  $q = $q->where("p.PdLock = '".$param['kirim']."'");
}

if (isset($param['tipe']) && $param['tipe']!="") {
  $q = $q->where("p.PdKonsy = '".$param['tipe']."'");
}

return $q->get()->result();
}

// get data with limit and search
function get_limit_data($limit, $start = 0, $key = NULL, $param = null,  $konsy = "N", $order="DESC") {
  $this->db->_protect_identifiers=false;
  $q = $this->db->select("a.*, b.SpNm, c.SaANo, c.SaNm")
  ->from("trretb a")
  ->join("detretb d ","d.RBANo=a.RBANo","LEFT")
  ->join("mssupp b","a.SpANo=b.SpANo","LEFT")
  ->join("msprod f","d.PdANo=f.PdANo","LEFT")
  ->join("msmerk g","f.MrANo=g.MrANo","LEFT")
  ->join("mssales c","a.RBUsr=c.SaANo","LEFT")
  ->where("a.RBKonsy",$konsy)
  ->where("a.id_cabang", $this->session->userdata('id_cabang'))
  ->limit($limit,$start)
  ->group_by("a.RBANo")
  ->order_by("a.RBTgl", $order)
  ->order_by("".$param['kolom']."",  $order);

  if ($key!='') {
    $q = $q->where("".$param['kolom']." like '%".$key."%'");
  }
  if (isset($param['select1']) && $param['select1']!="") {
    $q = $q->where("IF((b.SpKonsy)='Y','Y','N')='".$param['select1']."'");
  }
  if (isset($param['input1']) && $param['input1']!="") {
    $q = $q->where("a.SpANo like '%".$param['input1']."%' or (b.SpNm LIKE '%".$param['input1']."%')");
  }
    // produk
  if (isset($param['input2']) && $param['input2']!="") {
    $q = $q->where("d.PdANo like '%".$param['input2']."%'");
  }
    if (isset($param['kode_field']) && $param['kode_field']!="") {
    if (isset($param['kode']) && $param['kode']!="") {
      $q = $q->where("(".$param['kode_field']." LIKE '%".$param['kode']."%')",NULL,FALSE);
    }
  }

  if (isset($param['status']) && $param['status']!="") {
    $q = $q->where("IF((d.DRBQtyBK-d.DRBQty)='0','1','0')='".$param['status']."'");
  }

  return $q->get()->result();
}

function isexist_rbid($id){
  $q = $this->db->where("RBANo",$id)
  ->get("trretb")
  ->num_rows();
  return ($q>0);
}
//mendapatkan nomor RB baru
function get_new_ID($p = "RB", $tgl = null)
{
  $pre = getconfig("pre");
  $pre = ($pre!=""?$pre:"yk").".".$p;
  if ($tgl==null) {
    $tgl = date('ym');
  }

  $q = $this->db->query("SELECT IFNULL(MAX(CAST(REPLACE(RIGHT(RBANo,6),'/','') AS signed)),1000)+1 new_id 
    FROM trretb a WHERE SUBSTR(RBANo,6,4) = '$tgl' and RBKonsy='N'")->row();
  $new_id = str_pad($q->new_id, 5, '0', STR_PAD_LEFT);
  if (substr($new_id, 2, 3)=="000") {
    $new_id = $pre.$tgl.substr($new_id, 0, 2)."/001";
  } else {
    $new_id = $pre.$tgl.substr($new_id, 0, 2)."/".substr($new_id, 2, 3);
  }

  return $new_id;
}

    // insert Nomor RB
function insert_rbid($id = null)
{
  if ($id!=null) {
    $user = $this->session->userdata('user_id');
    $data = array(
      'RBANo'   => $id,
      'RBLsUsr' => $user,
      'RBLsUpd' => idate('U')
    );
    $this->db->insert('trretb',$data);
    return true;
  } else {
    return false;
  }
}

    //get data produk RB
function get_produk($RBANo = null){
  $q = $this->db->select("b.*, c.PdKw, c.PdFormula, c.PdNm, c.PdSat, d.MrNm, h.*")
  ->from("trretb a")
  ->join('detretb b','a.RBANo=b.RBANo','INNER')
  ->join('msprod c','b.PdANo=c.PdANo','LEFT')
  ->join('msmerk d','d.MrANo=c.MrANo','LEFT')
  ->join('mspdhrg h','h.PdANo=b.PdANo','LEFT')
  ->where("a.RBANo",$RBANo)
  ->order_by("b.DRBSeq","ASC")
  ->get();
  return $q->result();
}

    //insert detail RB
function insert_detrb($ket=NULL)
{
  $q = $this->db->select("*")
  ->from("detretb a")
  ->where("a.RBANo",$this->input->post("RBANo"))
  ->where("a.PdANo",$this->input->post("PdANo"))
  ->get();
  if ($q->num_rows()==0) {
    $data = array('RBANo'       => $this->input->post("RBANo"),
     'DRBSeq'       => $this->input->post("DRBSeq"),
     'PdANo'        => $this->input->post("PdANo"),
     'PdSeri'       => $this->input->post("PdSeri"),
     'DRBPs1'       => $this->input->post("dis1"),
     'DRBPs2'       => $this->input->post("dis2"),
     'DRBPs3'       => $this->input->post("dis3"),
     'DRBRp'        => $this->input->post("disrp"),
     'DRBHrgSatNet' => str_replace(',', '', $this->input->post("PdHarga")),
     'DRBQty'       => $this->input->post("DRBQty"),
     'DPOQtyBM'     => $this->input->post("") 
   );
    $this->db->insert("detretb",$data);
  } else {
    $qty_lama = $q->row()->DRBQty;
    if ($ket=="edit") {
      $qty_lama = 0;
    }
    $seq_lama = $q->row()->DRBSeq;
    $this->db->where("RBANo",$this->input->post("RBANo"))
    ->where("PdANo",$this->input->post("PdANo"));
    $this->db->delete("detretb");
    $data = array('RBANo'       => $this->input->post("RBANo"),
     'DRBSeq'       => $seq_lama,
     'PdANo'        => $this->input->post("PdANo"),
     'PdSeri'       => $this->input->post("PdSeri"),
     'DRBPs1'       => $this->input->post("dis1"),
     'DRBPs2'       => $this->input->post("dis2"),
     'DRBPs3'       => $this->input->post("dis3"),
     'DRBRp'        => $this->input->post("disrp"),
     'DRBHrgSatNet' => str_replace(',', '', $this->input->post("PdHarga")),
     'DRBQty'       => $qty_lama + $this->input->post("DRBQty"),
                         // 'DPOQtyBM'     => $this->input->post("") 
   );
    $this->db->insert("detretb",$data);
  }
  return true;
}

    // insert data
function insert($data)
{
  $this->db->insert("trretb", $data);
}

    // update data
function update($id, $data)
{
  $this->db->where("RBANo", $id);
  $this->db->update("trretb", $data);
}

    // delete data
function delete($id)
{
  if ($id!="") {
    $this->db->where("RBANo", $id);
    $this->db->delete("detretb");
    $this->db->where("RBANo", $id);
    $this->db->delete("trretb");
  }

}

function delete_detrb($kondisi){
  $q = $this->db->where($kondisi)
  ->get("detretb")->row();
  $seq = $q->DRBSeq;
  $this->db->where($kondisi);
  $this->db->delete("detretb");
  $this->db->query("UPDATE detretb SET DRBSeq=DRBSeq-1 WHERE DRBSeq>$seq AND RBANo='".$kondisi['RBANo']."'");
}

function update_print($id){
  $this->db->query("UPDATE trretb SET RBPrint=RBPrint+1 WHERE RBANo='".$id."'");
}
}