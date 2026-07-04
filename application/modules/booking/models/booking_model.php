<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Booking_model extends CI_Model
{

    public $table = 'detbook';
    public $id = 'BoANo';
    public $order = 'DESC';

    function __construct()
    {
        parent::__construct();
    }

    function get_all()
    {
        $this->db->order_by($this->id, $this->order);
        return $this->db->get($this->table)->result();
    }

    function get_by_id($id)
    {
        $this->db->select('a.*, b.SOTipe, b.SOTgl, b.SOCsNm')
            ->join('trso b','a.soano=b.soano','left')
            ->where($this->id, $id);
        return $this->db->get('trbook a')->row();
    }

    function total_rows($key = NULL, $param = null) {
        $this->db->_protect_identifiers=false;
        $q = $this->db->select("*")
        ->from("trbook t")
        ->join("detbook e","t.BoANo=e.BoANo")
        ->join('msprod p','p.PdANo=e.PdANo','left')
        ->join('msmerk m','m.MrANo=p.MrANo','left')
        ->where("t.BoTgl != '' ")
        ->group_by("t.BoANo");

        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        if (isset($param['kode_field']) && $param['kode_field']!="") {
            if (isset($param['input1']) && $param['input1']!="") {
                $q = $q->where("(".$param['kode_field']." LIKE '%".$param['input1']."%')",NULL,FALSE);
            }
        }

        if (isset($param['input2']) && $param['input2']!="") {
            $q = $q->where("t.BoTglExp like '%".$param['input2']."%'");
        }

        if (isset($param['select1']) && $param['select1']!="") {
            $q = $q->where("IF((e.DBoQty - e.DBoQtyLepas)=0, 'Y','N') = '".$param['select1']."'");
        }
        return $q->get()->num_rows();
    }


    function get_limit_data($limit, $start = 0, $key = NULL, $param = null, $order="DESC") {
        $this->db->_protect_identifiers=false;
        $q = $this->db->select("*")
        ->from("trbook t")
        ->join("detbook e","t.BoANo=e.BoANo")
        ->join('msprod p','p.PdANo=e.PdANo','left')
        ->join('msmerk m','m.MrANo=p.MrANo','left')
        ->where("t.BoTgl != '' ")
        ->limit($limit,$start)
        ->group_by("t.BoANo");

        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        if (isset($param['kode_field']) && $param['kode_field']!="") {
            if (isset($param['input1']) && $param['input1']!="") {
                $q = $q->where("(".$param['kode_field']." LIKE '%".$param['input1']."%')",NULL,FALSE);
            }
        }

        if (isset($param['input2']) && $param['input2']!="") {
            $q = $q->where("t.BoTglExp like '%".$param['input2']."%'");
        }

        if (isset($param['select1']) && $param['select1']!="") {
            $q = $q->where("IF((e.DBoQty - e.DBoQtyLepas)=0, 'Y','N') = '".$param['select1']."'");
        }

        if(!empty($param['kolom_order'])) {
            $q->order_by($param['kolom_order'], $order);
        } else {
            $q->order_by('t.BoANo', $order);            
        }
        $q->order_by($param['kolom'], $order);

        return $q->get()->result();
    }

    function tampil_produk($no=null) {
        $q = $this->db->select("p.*,d.*,m.MrNm")
        ->from("detbook d")
        ->join('msprod p','p.PdANo=d.PdANo')
        ->join('msmerk m','m.MrANo=p.MrANo')
        ->where("d.BoANo",$no)
        ->order_by("d.DBoSeq","ASC")
        ->get();
        return $q->result();
    }

    function produk_so($no=null) {
        $q = $this->db->select("p.*,d.*,m.MrNm,(d.DSOQty-d.DSOQtyKrm) - SUM(IFNULL(db.DBoQty-db.DBoQtyLepas,0)) qty")
        ->from("detso d")
        ->join('msprod p','p.PdANo=d.PdANo')
        ->join('msmerk m','m.MrANo=p.MrANo')
        ->join('trbook b','d.soano=b.soano','LEFT')
        ->join('detbook db','db.boano=b.boano AND d.PdANo=db.PdANo AND d.DSOSeq=db.DBoSeq','LEFT')
        ->where("d.SOANo",$no)
        ->where("p.PdJasa",'N')
        ->order_by("d.DSOSeq","ASC")
        ->group_by("d.PdANo")
        ->group_by("d.DSOSeq")
        ->get();
        return $q->result();
    }

    
    function insert_detbo()
    {
        $q = $this->db->select("*")
        ->from("detbook a")
        ->where("a.BoANo",$this->input->post("BoANo"))
        ->where("a.PdANo",$this->input->post("PdANo"))
        ->get();

        if ($q->num_rows()==0) {    

            $data=array(
                'BoANo' => $this->input->post('BoANo'),
                'PdANo'    => $this->input->post('PdANo'),
                'DBoQty'    => $this->input->post('DBoQty'),
                'PdSeri'    => $this->input->post('PdSeri')        
            );
            $this->db->insert("detbook",$data);
        } else {
            $data=array(
                'BoANo' => $this->input->post('BoANo'),
                'PdANo'    => $this->input->post('PdANo'),
                'DBoQty'    => $this->input->post('DBoQty'),
                'PdSeri'    => $this->input->post('PdSeri')          
            );      
            $this->db->where("BoANo",$this->input->post("BoANo"))
            ->where("PdANo",$this->input->post("PdANo"));
            $this->db->update('detbook', $data);
        }
        return true;
    }


    function insert_no_bo($id = null)
    {
        $user = $this->session->userdata('user_id');
        $q = $this->db->select("*")
        ->from("trbook")
        ->where("BoANo", $id)
        ->where("BoLsUsr", $user)
        ->get();

        if ($q->num_rows()==0) { 
            $data = array('BoANo'   => $id,
                'BoLsUsr' => $user
            );
            $this->db->insert('trbook',$data);
            return true;
        } else {
            return false;
        }
    }



    function update_stok($kondisi, $data)
    {   
        $this->db->where($kondisi);
        $this->db->update('trstok', $data);
    }
    function insert($data)
    {
        $this->db->insert('trbook', $data);
    }

    function update($id, $data)
    {
        $this->db->where($this->id, $id);
        $this->db->update('trbook', $data);
    }


    function delete($id)
    {
        if ($id!="") {
            $this->db->where($this->id, $id);
            $this->db->delete('trbook');

            $this->db->where($this->id, $id);
            $this->db->delete('detbook');
        }

    }

    function delete_detbo($kondisi){
        $this->db->where($kondisi);
        $this->db->delete("detbook");
    }

    function isexist_bo_no($bono){
        $q = $this->db->where("BoANo",$bono)
        ->get("trbook")
        ->num_rows();
        return ($q>0);
    }

    function isexist_so_no($no){
        $q = $this->db->select("*")
        ->from("detso d")
        ->where("d.SOANo",$no)
        ->get();

        return $q->result();
    }

function nourut($p = "BO") 
{
    $ID = "";
    $pre = getconfig("pre");
    $pre = ($pre!=""?$pre:"yk").".".$p;
    $user = $this->session->userdata('user_id');

    $q = $this->db->select("IFNULL(MAX(CAST(RIGHT(a.BoANo,3) AS SIGNED)),0)+1 AS newid",FALSE)
    ->from('trbook a')
    ->where("a.BoANo LIKE CONCAT('".$pre."',DATE_FORMAT(NOW(),'%y%m%d'),'%')",'',FALSE)
    ->get()->row();
    $ID = $pre.date('ymd').'/'.str_pad($q->newid, 3, '0', STR_PAD_LEFT);

    return $ID;
}

}
