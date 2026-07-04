<?php

if (!defined('BASEPATH'))
  exit('No direct script access allowed');

class Perubahanseri_model extends CI_Model
{

  public $table = 'trubahseri';
  public $id = 'UsANo';
  public $order = 'DESC';

  function __construct()
  {
    parent::__construct();
  }

// get data by id
  function get_by_id($id)
  {   $this->db->select('p.PdNm,s.*,g.GdKd,gd.GdKd as GdKd2,u.UsrNm');
  $this->db->where('s.UsANo', $id);
  $this->db->join('msuserid u','u.UsrANo=s.UsLsUsr','left');
  $this->db->join('msprod p','p.PdANo=s.PdANo','left');
  $this->db->join('msgud g','g.GdANo=s.GdANo1','left');
  $this->db->join('msgud gd','gd.GdANo=s.GdANo2','left');
  $this->db->group_by('s.UsANo');
  return $this->db->get('trubahseri s')->row();
}


function totalstok($idd){
  $query = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate)-IFNULL((SELECT SUM(QtyAwal+QtyUpdate) 
    FROM trstok WHERE GdANo='0000' AND PdANo='$idd'),0) AS totalstok
    FROM trstok WHERE PdANo='$idd' AND GdANo<>'0000'");
  return $query->row();
}

function datastok($idd){
  $gd = $this->db->query("select * from msgud where GdLock='N'")->result();

  $query = "SELECT DISTINCT PdSeri AS seri,GdANo AS gd,
  IFNULL((SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0)-IFNULL((SELECT QtyAwal+QtyUpdate FROM trstok WHERE GdANo='0000' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0)
  FROM trstok WHERE PdANo='$idd' AND GdANo<>'0000' AND PdSeri=seri GROUP BY PdSeri),0) AS total,
  IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0000' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS booking, ";
  foreach ($gd as $row) {
    $query .= "IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='$row->GdANo' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS $row->GdKd, ";
  }
  $query .= " 0 as tmp FROM trstok WHERE PdANo='$idd' GROUP BY PdSeri order by PdSeri";

  $query = $this->db->query($query);
  return $query->result_array();
}

// get total rows
function total_rows($key = NULL,$param = null) {
 $q =  $this->db->select('p.PdNm,s.*,g.GdKd,gd.GdKd as GdKd2')
 ->from('trubahseri s')
 ->join('msprod p','p.PdANo=s.PdANo')
 ->join('msmerk m','m.MrANo=p.MrANo','left')
 ->join('msgud g','g.GdANo=s.GdANo1')
 ->join('msgud gd','gd.GdANo=s.GdANo2');

 if (isset($param['kolom']) && $param['kolom']!="") {
  $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
}
if (isset($param['kode_field']) && $param['kode_field']!="") {
  if (isset($param['kode']) && $param['kode']!="") {
    $q = $q->where("(".$param['kode_field']." LIKE '%".$param['kode']."%')",NULL,FALSE);
  }
}

return $this->db->count_all_results();
}

// get data with limit and search
function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order="DESC") {
 $q =  $this->db->select('p.PdNm,s.*,g.GdKd,gd.GdKd as GdKd2')
 ->from('trubahseri s')
 ->join('msprod p','p.PdANo=s.PdANo')
 ->join('msmerk m','m.MrANo=p.MrANo','left')
 ->join('msgud g','g.GdANo=s.GdANo1','left')
 ->join('msgud gd','gd.GdANo=s.GdANo2','left')
 ->order_by('s.UsLsUpd', $order)
 ->order_by('s.UsANo', $order)
 ->limit($limit, $start);

 if (isset($param['kolom']) && $param['kolom']!="") {
  $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
}
if (isset($param['kode_field']) && $param['kode_field']!="") {
  if (isset($param['kode']) && $param['kode']!="") {
    $q = $q->where("(".$param['kode_field']." LIKE '%".$param['kode']."%')",NULL,FALSE);
  }
}
return $q->get()->result();
}

// insert data
function insert($data)
{
  $this->db->insert($this->table, $data);
}

// update data
function update($id, $data)
{
  $this->db->where($this->id, $id);
  $this->db->update($this->table, $data);
}

// delete data
function delete($id)
{
  $this->db->where($this->id, $id);
  $this->db->delete($this->table);
}
//mendapatkan nomor PO baru
function nourut($id)
{
  $autoId = (int) substr($id,3,10);
  $autoId++;
  $pre = getconfig("pre");
  $pre = ($pre!=""?$pre:"yk");
  $NewID = $pre.sprintf("%07s",$autoId);
  return $NewID;
}

}
