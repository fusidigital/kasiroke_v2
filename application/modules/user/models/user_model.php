<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class User_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
    }

    // get all
    function get_all()
    {
        $this->db->order_by('UsrANo', 'asc');
        return $this->db->get('msuserid')->result();
    }

    // get data by id
    function get_by_id($id)
    {
        $this->db->where('a.UsrANo', $id)
        ->join('msusergroup b','a.UsrGrpANo=b.UsrGrpANo','LEFT');
        return $this->db->get('msuserid a')->row();
    }
    
    // get total rows
    function total_rows($q = NULL) {
        $this->db->from("msuserid a")
        ->join("msusergroup b","a.UsrGrpANo=b.UsrGrpANo","LEFT")
        ->like('a.UsrANo', $q)
        ->or_like('a.UsrGrpANo', $q)
        ->or_like('b.UsrGrpNm', $q)
        ->or_like('a.UsrKd', $q)
        ->or_like('a.UsrNm', $q)
        ->or_like('a.UsrLock', $q);
        return $this->db->count_all_results();
    }

    // get data with limit and search
    function get_limit_data($limit, $start = 0, $q = NULL, $lock = '') {
        $this->db->select("a.*,c.cabang,b.UsrGrpNm")
        ->from("msuserid a")
        ->join("msusergroup b","a.UsrGrpANo=b.UsrGrpANo","LEFT")
        ->join("cabang c","a.id_cabang=c.id","LEFT")
        ->where('(a.UsrANo LIKE "%'.$q.'%"
            OR a.UsrGrpANo LIKE "%'.$q.'%"
            OR b.UsrGrpNm LIKE "%'.$q.'%"
            OR a.UsrKd LIKE "%'.$q.'%"
            OR a.UsrNm LIKE "%'.$q.'%")')
        ->order_by('UsrANo', 'desc')
        ->limit($limit, $start);

        if ($lock!='') {
            $this->db->where('UsrLock',$lock);
        }
        return $this->db->get()->result();
    }

    // insert data
    function insert($data)
    {
        $this->db->insert('msuserid', $data);
    }

    // update data
    function update($id, $data)
    {
        $this->db->where('UsrANo', $id);
        $this->db->update('msuserid', $data);
    }

    // delete data
    function delete($id)
    {
        $this->db->where('UsrANo', $id);
        $this->db->delete('msuserid');
    }

    // lock
    function lock($id, $l='Y')
    {
        $data = array('UsrLock' => $l);
        $this->db->where('UsrANo', $id);
        $this->db->update('msuserid',$data);
    }

    //get new userano
    function getnewid()
    {
        $dt = $this->db->select("CAST(IFNULL(MAX(UsrANo),0) as SIGNED)+1 AS id",false)
        ->get('msuserid')->row();
        return $dt->id;
    }

    function nourut()
{
    $pre = getconfig("pre");
    $pre = ($pre != "" ? $pre : "LR");

    // Ambil hanya 4 digit terakhir
    $q = $this->db->query("
        SELECT COALESCE(MAX(CAST(RIGHT(UsrANo, 4) AS UNSIGNED)), 0) AS last_no
        FROM msuserid
    ");

    $last_no = (int)$q->row()->last_no;
    $next_no = $last_no + 1;

    // Hasil akhir: LF0001
    return $pre . sprintf('%04d', $next_no);
}


    function kode($id,$usr)
    {
        $autoId = (int) substr($id,3,6);
        $autoId++;
        $NewID = $usr.sprintf("%03s",$autoId);
        return $NewID;
    }
}
