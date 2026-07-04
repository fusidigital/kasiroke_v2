<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Sethrg_model extends CI_Model
{

    public $table = 'trsethrg';
    public $id = 'SHANo';
    public $order = 'DESC';
    function __construct()
    {
        parent::__construct();
    }
    // get data by id
    function get_by_id($id)
    {
        $this->db->select('*');
        $this->db->join('detsethrg d', 'd.SHANo=s.SHANo');
        $this->db->join('msprod p', 'p.PdANo=d.PdANo');
        $this->db->where('s.SHANo', $id);
        return $this->db->get('trsethrg s')->row();
    }
    function cek_id($id)
    {
        $this->db->where('s.SHANo', $id);
        return $this->db->get('trsethrg s')->row();
    }
    function get_harga($id)
    {
        $this->db->where('s.PdANo', $id);
        return $this->db->get('mspdhrg s')->row();
    }
    function ambil_brg($idd)
    {
        $sql="SELECT *, u.UsrNm as SHLsUsrNm FROM trsethrg t
        left join detsethrg d on d.SHANo=t.SHANo
        LEFT JOIN msprod p ON d.PdANo=p.PdANo
        LEFT JOIN msmerk m ON m.MrANo=p.MrANo
        LEFT JOIN mspdhrg h ON h.PdANo=p.PdANo
        LEFT JOIN msuserid u ON t.SHLsUsr=u.usrano
        where t.SHANo='$idd'";
        $query = $this->db->query($sql);
        return $query->row();
    }
    
    function get_produk_detail($kondisi)
    {
        $sql="SELECT * FROM detsethrg d
        where d.SHANo='$kondisi'";
        $query = $this->db->query($sql);
        return $query;
    }
    // get total rows
    function total_rows($key = NULL, $param = null) {
        $this->db->_protect_identifiers=false;
        $q = $this->db->select('*') 
        ->from('trsethrg a')
        ->join("detsethrg b","a.SHANo=b.SHANo")
        ->join("exesethrg c","c.SHANo=a.SHANo","left")
        ->join('msprod p','b.PdANo=p.PdANo');

        if ($key!='') {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }

        if (isset($param['kode']) && $param['kode']!="") {
            $q = $q->where("(p.PdANo LIKE '%".$param['kode']."%') or (p.PdNm LIKE '%".$param['kode']."%') or (p.MrANo like '%".$param['kode']."%')");
        }
        return $this->db->count_all_results();
    }

    // get data with limit and search
    function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order="DESC") {
        $this->db->_protect_identifiers=false;
        $q = $this->db->select('a.*,c.ESHLsUpd') 
        ->from('trsethrg a')
        ->join("detsethrg b","a.SHANo=b.SHANo")
        ->join('msprod p','b.PdANo=p.PdANo','left')
        ->join("exesethrg c","c.SHANo=a.SHANo","left")
        ->order_by("a.SHTgl","DESC")
        ->order_by($param['kolom'], $order)
        ->group_by("a.SHANo")
        ->limit($limit, $start);

        if ($key!='') {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }

        if (isset($param['kode']) && $param['kode']!="") {
            $q = $q->where("(p.PdANo LIKE '%".$param['kode']."%') or (p.PdNm LIKE '%".$param['kode']."%') or (p.MrANo like '%".$param['kode']."%')");
        }
        if (isset($param['select1']) && $param['select1']!="") {
            $q = $q->where("IF(c.ESHLsUpd is null,'N','Y') = '".$param['select1']."'",NULL,false);
        }
        if (isset($param['locked']) && $param['locked']!="") {
            $q = $q->where("a.SHLock = '".$param['locked']."'",NULL,false);
        }

        return $this->db->get()->result();
    }

    // insert data
    function insert($data)
    {
        $this->db->insert('trsethrg', $data);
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

    function delete_detail($kondisi){
        $this->db->where($kondisi);
        $this->db->delete("detsethrg");
    }

//insert detail PO
    function insert_detailhrg()
    {
        $q = $this->db->select("*")
        ->from("detsethrg a")
        ->where("a.SHANo",$this->input->post("SHANo"))
        ->where("a.PdANo",$this->input->post("PdANo"))
        ->get();

        if ($q->num_rows()==0) {    

            $data=array(
                'SHANo' => $this->input->post('SHANo'),
                'PdANo'    => $this->input->post('PdANo'),
                'DSHPL' => convert_rupiah($this->input->post("pl")), 
                'DSHJKNet' => $this->input->post("hjk"), 
                'DSHJKPs1' => $this->input->post("hjkd1"), 
                'DSHJKPs2' => $this->input->post("hjkd2"), 
                'DSHJKPs3' => $this->input->post("hjkd3"), 

                'DSHJKMinNet' => convert_rupiah($this->input->post("hjkmin")), 
                'DSHJKMinPs1' => $this->input->post("dis1"), 
                'DSHJKMinPs2' => $this->input->post("dis2"), 
                'DSHJKMinPs3' => $this->input->post("dis3"), 

                'DSHBeliNet' => convert_rupiah($this->input->post("hpp")), 
                'DSHBeliPs1' => $this->input->post("hpp1"), 
                'DSHBeliPs2' => $this->input->post("hpp2"),  
                'DSHBeliPs3' => $this->input->post("hpp3"), 

                'DSHJDNet' => convert_rupiah($this->input->post("hd")), 
                'DSHJDPs1' => $this->input->post("hd1"), 
                'DSHJDPs2' => $this->input->post("hd2"), 
                'DSHJDPs3' => $this->input->post("hd3"),

                'DSHJDMinNet' => convert_rupiah($this->input->post("hdmin")), 
                'DSHJDMinPs1' => $this->input->post("hdmin1"),  
                'DSHJDMinPs2' => $this->input->post("hdmin2"), 
                'DSHJDMinPs3' => $this->input->post("hdmin3")    
            );
            $this->db->insert("detsethrg",$data);
        } else {
            $this->db->where("SHANo",$this->input->post("SHANo"))
            ->where("PdANo",$this->input->post("PdANo"));
            $data=array(
                'SHANo' => $this->input->post('SHANo'),
                'PdANo'    => $this->input->post('PdANo'),
                'DSHPL' => convert_rupiah($this->input->post("pl")), 
                'DSHJKNet' => convert_rupiah($this->input->post("hjk")), 
                'DSHJKPs1' => $this->input->post("hjkd1"), 
                'DSHJKPs2' => $this->input->post("hjkd2"), 
                'DSHJKPs3' => $this->input->post("hjkd3"), 

                'DSHJKMinNet' => convert_rupiah($this->input->post("hjkmin")), 
                'DSHJKMinPs1' => $this->input->post("dis1"), 
                'DSHJKMinPs2' => $this->input->post("dis2"), 
                'DSHJKMinPs3' => $this->input->post("dis3"), 

                'DSHBeliNet' => convert_rupiah($this->input->post("hpp")), 
                'DSHBeliPs1' => $this->input->post("hpp1"), 
                'DSHBeliPs2' => $this->input->post("hpp2"),  
                'DSHBeliPs3' => $this->input->post("hpp3"), 

                'DSHJDNet' => convert_rupiah($this->input->post("hd")), 
                'DSHJDPs1' => $this->input->post("hd1"), 
                'DSHJDPs2' => $this->input->post("hd2"), 
                'DSHJDPs3' => $this->input->post("hd3"),

                'DSHJDMinNet' => convert_rupiah($this->input->post("hdmin")), 
                'DSHJDMinPs1' => $this->input->post("hdmin1"),  
                'DSHJDMinPs2' => $this->input->post("hdmin2"), 
                'DSHJDMinPs3' => $this->input->post("hdmin3")    
            );      
            $this->db->where("SHANo",$this->input->post("SHANo"))
            ->where("PdANo",$this->input->post("PdANo"));
            $this->db->update('detsethrg', $data);
        }
        return true;
    }

    function insert_no_sethrg($id = null)
    {
        $user = $this->session->userdata('user_id');
        $q = $this->db->select("*")
        ->from("trsethrg")
        ->where("SHANo", $id)
        ->where("SHLsUsr", $user)
        ->get();

        if ($q->num_rows()==0) { 
            $data = array('SHANo'   => $id,
              'SHLsUsr' => $user
          );
            $this->db->insert('trsethrg',$data);
            return true;
        } else {
            return false;
        }
    }

    // ajax
    function tampil_produk($no=null) {
        $q = $this->db->select("p.*,d.*,m.MrNm")
        ->from("detsethrg d")
        ->join('msprod p','p.PdANo=d.PdANo')
        ->join('msmerk m','m.MrANo=p.MrANo')
        ->where("d.SHANo",$no)
        ->order_by("d.PdANo","ASC")
        ->get();
        return $q->result();
    }

    function nourut()
    {
        $no = $this->db->query("select MAX(RIGHT(SHANo,4))+1 as SHANo from trsethrg limit 1");
        $user = $this->db->query("select SHANo from trsethrg 
            where SHLsUpd='' and SHANo='".$no->row()->SHANo."' limit 1");

        if ($user->num_rows()==0) { 
            $autoId = (int) ($no->row()->SHANo);
            $pre = getconfig("pre");
            $pre = ($pre!=""?$pre:"yk");
            $NewID = $pre.sprintf("%04s",$autoId);
        }else{
            $NewID = $no->row()->SHANo;
        } 
        return $NewID;
    }
    function lock($id = "")
    {
      if ($id!="") {
        $cek = $this->db->where("SHANo",$id)
        ->get("trsethrg")->row();
        if ($cek->SHLock=="Y") {
          $l = "N";
      } else {
          $l = "Y";
      }
      $data = array(
        'SHLock'  => $l,
        'SHLsUpd' => date('ymdhi'),
        'SHLsUsr' => $this->session->userdata('user_id')
    );
      $this->db->update("trsethrg",$data, array('SHANo' => $id));
      return ($l=="N"?"unlock":"lock");
  }
}



}
