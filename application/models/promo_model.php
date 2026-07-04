<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class Promo_model extends CI_Model
{
    public $table = 'trdisc';
    public $id = 'DcANo';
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
        $this->db->select('a.*, b.UsrNm DcLsUsrNm')
                ->join('msuserid b','a.DcLsUsr=b.UsrANo','left')
                ->where($this->id, $id);
        return $this->db->get($this->table." a")->row();
    }

    function total_rows($key = NULL, $param=NULL) {
        $q = $this->db->select('*')
        ->from('trdisc d')
        ->join('detdiscprod p','d.DcANo=p.DcANo','left')
        ->join('detdiscmerk c','d.DcANo=c.DcANo','left')
        ->join('msprod m','p.PdANo=m.PdANo','left')
        ->join('msmerk g','g.MrANo=m.MrANo','left');

        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->like($param['kolom'],$key);
        }
        if (isset($param['select1']) && $param['select1']!="") {
            $q = $q->where("d.DcAkum",$param['select1']);
        }
        if (isset($param['locked']) && $param['locked']!="") {
            $q = $q->where("d.DcLock",$param['locked']);
        }
        if (isset($param['kode_field']) && $param['kode_field']!="") {
            if (isset($param['kode']) && $param['kode']!="") {
                $q = $q->like($param['kode_field'],$param['kode']);
            }
        }
        if (isset($param['input1']) && $param['input1']!="") {
            $q = $q->like("m.SpANo",$param['input1']);
        }
        return $this->db->count_all_results();
    }

    function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
        $q = $this->db->select('d.*,m.PdNm,m.SpANo')
        ->from('trdisc d')
        ->join('detdiscprod p','d.DcANo=p.DcANo','left')
        ->join('detdiscmerk c','d.DcANo=c.DcANo','left')
        ->join('msprod m','p.PdANo=m.PdANo','left')
        ->join('msmerk g','g.MrANo=m.MrANo','left')
        ->limit($limit, $start)
        ->group_by('d.DcANo')
        ->order_by("d.DcLsUpd","DESC")
        ->order_by($param['kolom'] ,$order);

        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->like($param['kolom'],$key);
        }    
        if (isset($param['select1']) && $param['select1']!="") {
            $q = $q->where("d.DcAkum",$param['select1']);
        }
        if (isset($param['locked']) && $param['locked']!="") {
            $q = $q->where("d.DcLock",$param['locked']);
        }
        if (isset($param['kode_field']) && $param['kode_field']!="") {
            if (isset($param['kode']) && $param['kode']!="") {
                $q = $q->like($param['kode_field'],$param['kode']);
            }
        }
        if (isset($param['input1']) && $param['input1']!="") {
            $q = $q->like("m.SpANo",$param['input1']);
        }
        return $this->db->get()->result();
    }

    function insert($data)
    {
        $this->db->insert($this->table, $data);
    }

    function update($id, $data)
    {
        $this->db->where($this->id, $id);
        $this->db->update($this->table, $data);
    }

    function delete($id)
    {
        $this->db->where($this->id, $id);
        $this->db->delete($this->table);
    }

    function get_produk($DcANo = null){
        $q = $this->db->select("*")
        ->from("trdisc a")
        ->join("detdiscprod d","a.DcANo=d.DcANo","left")
        ->join("detdiscmerk e","e.DcANo=a.DcANo","left")
        ->join('msprod p','d.PdANo=p.PdANo','left')
        ->join('msmerk m','m.MrANo=e.MrANo','left')
        ->join('mspdhrg h','h.PdANo=p.PdANo','left')
        ->where("a.DcANo",$DcANo)
        ->get();
        return $q->result();
    }

    function get_merk($DcANo = null){
        $q = $this->db->select("*")
        ->from("detdiscmerk d")
        ->join('trdisc t','d.DcANo=t.DcANo')
        ->join('msmerk p','d.MrANo=p.MrANo')
        ->where("d.DcANo",$DcANo)
        ->get();
        return $q->result();
    }

    function delete_detpo($kondisi){
        $q = $this->db->where($kondisi)
        ->get("detdiscprod")->row();
        $this->db->where($kondisi);
        $this->db->delete("detdiscprod");
    }

    function delete_merk($kondisi){
        $q = $this->db->where($kondisi)
        ->get("detdiscmerk")->row();
        $this->db->where($kondisi);
        $this->db->delete("detdiscmerk");
    }

    function insert_trMerk($id = null)
    {
        $user = $this->session->userdata('user_id');
        $jenis = 'M';
        $q = $this->db->select("*")
        ->from("trdisc")
        ->where("DcANo", $id)
        ->where("DcLsUsr", $user)
        ->get();

        if ($q->num_rows()==0) { 
            $data = array('DcANo'   => $id,
                'DcLsUsr' => $user,
                'DcJns'   => $jenis,
            );
            $this->db->insert('trdisc',$data);
            return true;
        } else {
            return false;
        }
    }
    
    function nourut()
    {
        $pre = getconfig("pre");
        $pre = ($pre!=""?$pre:"yk");
        $no = $this->db->query("select MAX(RIGHT(DcANo,7)) as DcANo from trdisc limit 1");
        $autoId = (int) $no->row()->DcANo;
        $autoId++;
        $NewID = $pre.".".sprintf("%07s",$autoId);
        return $NewID;
    }

    function lock($id = "")
    {
        if ($id!="") {
            $cek = $this->db->where("DcANo",$id)
            ->get("trdisc")->row();
            if ($cek->DcLock=="Y") {
                $l = "N";
            } else {
                $l = "Y";
            }
            $data = array(
                'DcLock'  => $l,
                'DcLsUpd' => date('ymdhi'),
                'DcLsUsr' => $this->session->userdata('user_id')
            );
            $this->db->update("trdisc",$data, array('DcANo' => $id));
            return ($l=="N"?"unlock":"lock");
        }
    }
}
