<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Produk_model extends CI_Model
{

    public $table = 'msprod';
    public $id = 'PdANo';
    public $order = 'DESC';

    function __construct()
    {
        parent::__construct();
    }
    // get data by id
    function get_by_id($id)
    {
        $this->db->select('a.*,CONCAT(IFNULL(e.KtgNm,""), " > ", IFNULL(d.KtgNm,""), " > ", c.KtgNm," > ", b.KtgNm) ktgnm_new')
        ->join('mskategori b', 'a.ktgano_new=b.KtgANo','left')
        ->join('mskategori c', 'b.KtgParent=c.KtgANo','left')
        ->join('mskategori d', 'c.KtgParent=d.KtgANo','left')
        ->join('mskategori e', 'd.KtgParent=e.KtgANo','left')
        ->where($this->id, $id);
        return $this->db->get($this->table." a")->row();
    }

    function his_hrg($idd)
    {
        $this->db->select('*');
        $this->db->from('mshispdhrg');
        $this->db->order_by('PdHrgLsUpd','desc');
        $this->db->where('PdANo', $idd); 
        return $this->db->get()->result_array();
    }

    function stok($idd)
    {
        $this->db->select('trstok.*,msgud.GdANo,msgud.GdKd,sum(trstok.QtyUpdate)+sum(trstok.QtyAwal) as QtyUpdate');
        $this->db->from('trstok');
        $this->db->join('msgud', 'msgud.GdANo=trstok.GdANo');
        $this->db->group_by('msgud.GdANo');
        $this->db->where('PdANo', $idd); 
        return $this->db->get()->result_array();
    }
    function totalstok($idd){
        if (cek_akses('aksgh')) {
            $where = "";
        }else{
            $where = "AND msgud.GdHide='N' ";
        }
        $query = $this->db->query("SELECT SUM(QtyAwal+QtyUpdate)-IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0000' AND PdANo='$idd'),0) - IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='GVT' AND PdANo='$idd'),0) AS totalstok
            FROM trstok LEFT JOIN msgud ON trstok.GdANo=msgud.GdANo WHERE PdANo='$idd' AND trstok.GdANo<>'0000' and trstok.GdANo<>'GVT' $where");
        return $query->row();
    }
    function promo($idd){
        $query = $this->db->query("SELECT * FROM trstok WHERE PdANo='$idd' AND GdANo<>'0000'");
        return $query->result();
    }

    function datastok($idd){
        if (cek_akses('aksgh')) {
            $where = "";
        }else{
            $where = "AND msgud.GdHide='N' ";
        }
        $gd = $this->db->query("select * from msgud where GdLock='N'")->result();

        $query = "SELECT PdSeri AS seri,GdANo AS gd,
            IFNULL((SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0)-IFNULL((SELECT QtyAwal+QtyUpdate FROM trstok WHERE GdANo='0000' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0)
            FROM trstok 
            LEFT JOIN msgud ON trstok.GdANo=msgud.GdANo WHERE PdANo='$idd' AND trstok.GdANo<>'0000' $where AND PdSeri=seri GROUP BY PdSeri),0) AS total,
            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0000' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS booking, ";
            foreach ($gd as $row) {
                $query .= "IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='$row->GdANo' AND PdANo='$idd' AND PdSeri=seri GROUP BY PdSeri),0) AS $row->GdKd, ";
            }

        $query .= " 0 as tmp FROM trstok WHERE PdANo='$idd' GROUP BY PdSeri";
        
        $query = $this->db->query($query);
        return $query->result_array();
    }

    function total_stok($idd) {

    }

    function ambil_brg($idd)
    {
        $sql="SELECT p.*, m.MrNm, k.KtgNm, k.KtgANo, j.JnsNm, s.SpNm, h.*, CONCAT(IFNULL(e.KtgNm,''), ' > ', IFNULL(d.KtgNm,''), ' > ', c.KtgNm,' > ', b.KtgNm) ktgnm_new FROM msprod p 
        INNER JOIN msmerk m ON m.MrANo=p.MrANo
        INNER JOIN mssupp s ON s.SpANo=p.SpANo
        INNER JOIN mspdhrg h ON h.PdANo=p.PdANo
        LEFT JOIN msjnsprod j ON j.JnsANo=p.JnsANo
        LEFT JOIN mskategori b ON p.ktgano_new=b.KtgANo
        LEFT JOIN mskategori c ON b.KtgParent=c.KtgANo
        LEFT JOIN mskategori d ON c.KtgParent=d.KtgANo
        LEFT JOIN mskategori e ON d.KtgParent=e.KtgANo
        LEFT JOIN msktgprod k ON k.KtgANo=j.KtgANo
        where p.PdANo='$idd'";
        $query = $this->db->query($sql);
        return $query->row();
    }

    function cek_id($id)
    {
        $q = $this->db->get_where("msprod",array('PdANo' => $id))->num_rows();
        return ($q>0);
    }

    function get_filter_data($limit, $start = 0, $key = NULL, $param = null, $order=null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("*")
    ->from("msprod p")
    ->join('msmerk m','p.MrANo=m.MrANo','left')
    ->join('msjnsprod j','j.JnsANo=p.JnsANo','left')
    ->join('mssupp s','s.SpANo=p.SpANo','left')
    ->order_by('p.pdano', $order)
    ->limit($limit,$start);
    if ($key!='') {
        $q = $q->where("".$param." LIKE '%".$key."%'",NULL,FALSE);
    }
    return $q->get()->result();
    }


    // get total rows
    function total_rows($key = NULL, $param = null) {
        $this->db->_protect_identifiers=false;
    $q = $this->db->select("p.PdANo")
    ->from("msprod p")
    ->join('msmerk m','p.MrANo=m.MrANo','INNER')
    ->join('msjnsprod j','j.JnsANo=p.JnsANo','left')
    ->join('msktgprod k','j.KtgANo=k.KtgANo','left')
    ->join('mssupp s','s.SpANo=p.SpANo','left')
    ->join('mskategori n','p.ktgano_new=n.KtgANo','left');

    if ($key=='') {
        
    } else {
        $q = $q->where("".$param['kolom']." LIKE '%".$key."%'",NULL,FALSE);
    }

    if (isset($param['kode']) && $param['kode']!="") {
      $q = $q->where("s.SpNm like '%".$param['kode']."%'");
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

    if (isset($param['input2']) && $param['input2']!="") {
      $q = $q->where($param['kode_field']." LIKE '%".$param['input2']."%'");
    }

    if (isset($param['select1']) && $param['select1']!="") {
        if ($param['select1']=="N") {
            $q = $q->where("n.ktgano IS NULL");
        } else {
            $q = $q->where("n.ktgano IS NOT NULL");
        }
    }

    //akses produk onliner
    if (cek_akses('pol')==0) {
      $q = $q->where("p.PdOL = 'N'");
    }

        return $this->db->count_all_results();
    }

    // get data with limit and search
    function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order=null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select('p.*, m.MrNm, j.JnsNm, k.KtgANo, k.KtgNm, s.SpNm, b.KtgNm as KtgNmBaru,CONCAT(IFNULL(e.KtgNm,""), " > ", IFNULL(d.KtgNm,""), " > ", c.KtgNm," > ", b.KtgNm) ktgnm_new')
    ->from("msprod p")
    ->join('msmerk m','p.MrANo=m.MrANo','INNER')
    ->join('mssupp s','s.SpANo=p.SpANo','INNER')
    ->join('msjnsprod j','j.JnsANo=p.JnsANo','left')
    ->join('msktgprod k','j.KtgANo=k.KtgANo','left')
    ->join('mskategori b', 'p.ktgano_new=b.KtgANo','left')
    ->join('mskategori c', 'b.KtgParent=c.KtgANo','left')
    ->join('mskategori d', 'c.KtgParent=d.KtgANo','left')
    ->join('mskategori e', 'd.KtgParent=e.KtgANo','left')
    ->limit($limit,$start);

    if ($key=='') {
        
    } else {
        $q = $q->where("".$param['kolom']." LIKE '%".$key."%'",NULL,FALSE);
    }

    if (isset($param['kode']) && $param['kode']!="") {
      $q = $q->where("(s.SpNm like '%".$param['kode']."%' or s.SpANo like '%".$param['kode']."%')");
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

    if (isset($param['input2']) && $param['input2']!="") {
      $q = $q->where($param['kode_field']." LIKE '%".$param['input2']."%'");
    }

    if (isset($param['select1']) && $param['select1']!="") {
        if ($param['select1']=="N") {
            $q = $q->where("b.ktgano IS NULL");
        } else {
            $q = $q->where("b.ktgano IS NOT NULL");
        }
    }

    //akses produk onliner
    if (cek_akses('pol')==0) {
      $q = $q->where("p.PdOL = 'N'");
    }

    if(!empty($param['kolom_order'])) {
      $q->order_by($param['kolom_order'], $order);
    } else {
      $q->order_by('p.pdano', $order);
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
    function update_harga($id, $data)
    {
        $this->db->where($this->id, $id);
        $this->db->update('mspdhrg', $data);
    }


function nourut()
{
    $query = $this->db->query("SELECT PdANo FROM msprod");
    $rows = $query->result();

    $max = 0;

    foreach ($rows as $row) {
        $pdano = $row->PdANo;

        // Cek: hanya angka (regex: mulai sampai akhir hanya digit)
        if (preg_match('/^\d+$/', $pdano)) {
            $value = (int) $pdano;
            if ($value > $max) {
                $max = $value;
            }
        }
    }

    $next = $max + 1;
    $newId = sprintf("%08d", $next);
    return $newId;
}

// lock data
    function lock($id = "", $alsn = "")
    {
      if ($id!="") {
        $cek = $this->db->where("PdANo",$id)
                    ->get("msprod")->row();
        if ($cek->PdLock=="Y") {
          $l = "N";
        } else {
          $l = "Y";
        }
        $data = array(
          'PdLock'  => $l,
          'PdLsUpd' => date('ymdhi'),
          'PdLsUsr' => $this->session->userdata('user_id'),
          'AlsnPdLock' => $alsn
          );
        $this->db->update("msprod",$data, array('PdANo' => $id));
        return ($l=="N"?"unlock":"lock");
      }
    }
}