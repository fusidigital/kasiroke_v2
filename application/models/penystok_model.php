<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Penystok_model extends CI_Model
{
    public $table = 'trpenystok';
    public $id = 'PyANo';
    public $order = 'DESC';

    function __construct()
    {
        parent::__construct();
    }

    // get data by id
    function getid_py($id)
    {
        $q=$this->db->query("select * from trpenystok t left join detpenystok d on d.PyANo=t.PyANo left join msprod p on p.PdANo=d.PdANo
            left join msmerk m on m.MrANo=p.MrANo
            left join msgud g on g.GdANo=t.GdANo
            left join msuserid u on u.UsrANo=t.PyLsUsr
            where t.PyANo='".$id."'
            GROUP BY t.`PyANo`")->row();
        return $q;
    }
    function get_by_id($id)
    {
        $q=$this->db->query("select * from trpenystok t
            left join msuserid u on u.UsrANo=t.PyLsUsr
            left join msgud g on g.GdANo=t.GdANo
            where t.PyANo='".$id."'
            GROUP BY t.`PyANo`")->row();
        return $q;
    }

    function get_produk_py($id = null){
     $q=$this->db->query("select * from trpenystok t 
        left join detpenystok d on d.PyANo=t.PyANo 
        left join msprod p on p.PdANo=d.PdANo
        left join msmerk m on m.MrANo=p.MrANo
        left join msgud g on g.GdANo=t.GdANo
        left join mspdhrg h on h.PdANo=p.PdANo
        where t.PyANo='".$id."'")->result();
     return $q;
 }

    // get total rows
 function total_rows($key = NULL,$param = null) {
    $q = $this->db->select("a.*, c.GdKd, c.GdNm, d.UsrANo, d.UsrKd, d.UsrNm")
    ->from("trpenystok a")
    ->join("detpenystok t","a.PyANo=t.PyANo","LEFT")
    ->join("msprod f","f.PdANo=t.PdANo","LEFT")
    ->join("msmerk g","g.MrANo=f.MrANo","LEFT")
    ->join("msgud c","a.GdANo=c.GdANo","LEFT")
    ->join("msuserid d","a.PyLsUsr=d.UsrANo","LEFT");
    
    if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
  }
  if (isset($param['kode_field']) && $param['kode_field']!="") {
      if (isset($param['input2']) && $param['input2']!="") {
        $q = $q->where("(".$param['kode_field']." LIKE '%".$param['input2']."%')",NULL,FALSE);
    }
}

return $q->get()->num_rows();
}

    // get data with limit and search
function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order="DESC") {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("a.*, c.GdKd, c.GdNm, d.UsrANo, d.UsrKd, d.UsrNm")
    ->from("trpenystok a")
    ->join("detpenystok t","a.PyANo=t.PyANo","LEFT")
    ->join("msprod f","f.PdANo=t.PdANo","LEFT")
    ->join("msmerk g","g.MrANo=f.MrANo","LEFT")
    ->join("msgud c","a.GdANo=c.GdANo","LEFT")
    ->join("msuserid d","a.PyLsUsr=d.UsrANo","LEFT")
    ->order_by($param['kolom_order'], $order)
    ->group_by("a.PyANo")
    ->limit($limit,$start);

    if (isset($param['select1']) && $param['select1']!="") {
      $q = $q->where("f.PdKonsy",$param['select1']);
  } if (isset($param['kolom']) && $param['kolom']!="") {
      $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
  }
  if (isset($param['kode_field']) && $param['kode_field']!="") {
      if (isset($param['input2']) && $param['input2']!="") {
        $q = $q->where("(".$param['kode_field']." LIKE '%".$param['input2']."%')",NULL,FALSE);
    }
}

return $q->get()->result();
}

function tampil_produk($no=null) {
    $q = $this->db->select("p.*,d.*,m.MrNm,h.PdHrgBeliNet")
    ->from("detpenystok d")
    ->join('msprod p','p.PdANo=d.PdANo')
    ->join('mspdhrg h','h.PdANo=d.PdANo')
    ->join('msmerk m','m.MrANo=p.MrANo')
    ->where("d.PyANo",$no)
    ->order_by("d.DPySeq","ASC")
    ->get();
    return $q->result();
}

    // insert data
    //insert detail PO
function insert_detbo()
{
    $q = $this->db->select("*")
    ->from("detpenystok a")
    ->where("a.PyANo",$this->input->post("PyANo"))
    ->where("a.PdANo",$this->input->post("PdANo"))
    ->get();

    if ($q->num_rows()==0) {    
        $data=array(
            'PyANo' => $this->input->post('PyANo'),
            'PdANo'    => $this->input->post('PdANo'),
            'DPyQty'    => $this->input->post('DPyQty'),
            'PdSeri'    => $this->input->post('PdSeri')        
        );
        $this->db->insert("detpenystok",$data);
    } else {
        $this->db->where("PyANo",$this->input->post("PyANo"))
        ->where("PdANo",$this->input->post("PdANo"));
        $data=array(
            'PyANo' => $this->input->post('PyANo'),
            'PdANo'    => $this->input->post('PdANo'),
            'DPyQty'    => $this->input->post('DPyQty'),
            'PdSeri'    => $this->input->post('PdSeri')          
        );      
        $this->db->where("PyANo",$this->input->post("PyANo"))
        ->where("PdANo",$this->input->post("PdANo"));
        $this->db->update('detpenystok', $data);
    }
    return true;
}

    // update data
function update($id, $data)
{
    $this->db->where($this->id, $id);
    $this->db->update($this->table, $data);
}
function insert($data)
{
    $this->db->insert('trpenystok', $data);
}
    // delete data
function delete($id)
{
    if ($id!="") {
        $this->db->where('PyANo', $id);
        $this->db->delete('trpenystok');

        $this->db->where('PyANo', $id);
        $this->db->delete("detpenystok");
    }

}

function hapus_produk($kondisi){
    $this->db->where($kondisi);
    $this->db->delete("detpenystok");
}


function get_new_pyID($p = "PY", $tgl = null)
{
    $pre = getconfig("pre");
    $pre = ($pre!=""?$pre:"yk").".".$p;
    if ($tgl==null) {
      $tgl = date('ym');
  }

  $q = $this->db->query("SELECT IFNULL(MAX(CAST(REPLACE(RIGHT(PyANo,6),'/','') AS signed)),1000)+1 new_id 
      FROM trpenystok a WHERE SUBSTR(PyANo,6,4) = '$tgl'")->row();
  $new_id = str_pad($q->new_id, 5, '0', STR_PAD_LEFT);
  if (substr($new_id, 2, 3)=="000") {
      $new_id = $pre.$tgl.substr($new_id, 0, 2)."/001";
  } else {
      $new_id = $pre.$tgl.substr($new_id, 0, 2)."/".substr($new_id, 2, 3);
  }

  return $new_id;
}

function update_print($id){
    $this->db->query("UPDATE trpenystok SET PyPrint=PyPrint+1 WHERE PyANo='".$id."'");
}


}
