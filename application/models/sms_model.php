<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Sms_model extends CI_Model
{


    function __construct()
    {
        parent::__construct();
    }

    // get all
    function get_all()
    {
        $this->db->order_by('CsANo', 'asc');
        return $this->db->get('mscust')->result();
    }

    // get data by id
    function get_by_id($id)
    {
        $this->db->where('CsANo', $id);
        return $this->db->get('mscust')->row();
    }
    
    // get total rows
    function total_rows($key = NULL, $param = null) {
        $this->db->_protect_identifiers=false;
        $q = $this->db->select("*")
        ->from("mscust a")
        ->where("a.CsCP !='' ")
        ->order_by("".$param['row']."", "asc");

            if ($key!='') {
            $q = $q->where("(a.CsNm LIKE '%".$key."%')",NULL,FALSE);
            }

            if (isset($param['select1']) && $param['select1']!="") {
            $q = $q->where("a.CsAgama = '".$param['select1']."'");
            }

            if (isset($param['select2']) && $param['select2']!="") {
            $q = $q->where("a.CsNm LIKE '%".$param['select2']."'");

            }

  return $this->db->count_all_results();
}

    // get data with limit and search
function get_limit_data($limit, $start = 0, $key = NULL, $param = null) {
    $this->db->_protect_identifiers=false;
    $q = $this->db->select("*")
    ->from("mscust a")
    ->limit($limit,$start)
    ->where("a.CsCP !='' ")
    ->order_by("".$param['row']."", "asc");

        if ($key!='') {
        $q = $q->where("(a.CsNm LIKE '%".$key."%')",NULL,FALSE);
        }

        if (isset($param['select1']) && $param['select1']!="") {
        $q = $q->where("a.CsAgama = '".$param['select1']."'");
        }

        if (isset($param['select2']) && $param['select2']!="") {
        $q = $q->where("a.CsNm LIKE '%".$param['select2']."'");

        }



return $q->get()->result();
}

    // insert data
function insert($data)
{
    $this->db->insert('mscust', $data);
}

    // update data
function update($id, $data)
{
    $this->db->where('CsANo', $id);
    $this->db->update('mscust', $data);
}

    // delete data
function delete($id)
{
    $this->db->where('CsANo', $id);
    $this->db->delete('mscust');
}

}
