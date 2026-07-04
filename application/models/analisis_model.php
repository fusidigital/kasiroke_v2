<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class analisis_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }

    function get_by_id($id)
    {
        $this->db->where('IdUmur', $id);
        return $this->db->get('trumur')->row();
    }
    function get_umur($id)
    {
        $this->db->join('msprod a','a.pdano=b.kode','left')
        ->join('msmerk c','a.mrano=c.mrano','left')
        ->where('b.IdUmur', $id);
        return $this->db->get('detumur b')->result();
    }
    
    function total_rows($key = NULL, $param=NULL) {
        $q = $this->db->select('*')
        ->from('trumur');
        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        return $this->db->count_all_results();
    }

    function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
        $q = $this->db->select('*')
        ->from('trumur')
        ->limit($limit, $start)
        ->order_by($param['kolom'] ,$order);
        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        return $this->db->get()->result();
    }

    function insert($data)
    {
        $this->db->insert('trumur', $data);
    }

    function update($id, $data)
    {
        $this->db->where('IdUmur', $id);
        $this->db->update('trumur', $data);
    }

    function delete($id)
    {
        $this->db->where('IdUmur', $id);
        $this->db->delete('trumur');
    }

    function nourut()
    {
        $pre = getconfig("pre");
        $pre = ($pre!=""?$pre:"yk");
        $no = $this->db->query("select MAX(RIGHT(IdUmur,5)) as IdUmur from trumur limit 1");
        $autoId = (int) $no->row()->IdUmur;
        $autoId++;
        $NewID = $pre."".sprintf("%05s",$autoId);
        return $NewID;
    }

}
