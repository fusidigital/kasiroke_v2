<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class cabang_model extends CI_Model
{
    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }
    function get_by_id($id)
    {
        $this->db->where('id', $id);
        return $this->db->get('cabang')->row();
    }
    function total_rows($key = NULL, $param=NULL) {
        $q = $this->db->select('*')
        ->join("mssetprog b","a.id=b.id_cabang and setano='pre'")
                  ->from('cabang a');
    if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
          }
    return $this->db->count_all_results();
    }
    function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
        $q = $this->db->select('*')
        ->join("mssetprog b","a.id=b.id_cabang and setano='pre'")
                  ->from('cabang a')
                  ->limit($limit, $start)
                  ->group_by("a.id")
                  ->order_by($param['kolom'] ,$order);

    if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
          }
    return $this->db->get()->result();
    }
    function insert($data)
    {
        $this->db->insert('cabang', $data);
    }
    function update($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update('cabang', $data);
    }
    function delete($id)
    {
        $this->db->where('id', $id);
        $this->db->delete('cabang');
    }
    function nourut()
    {
        $pre = getconfig("pre");
        $pre = ($pre!=""?$pre:"yk");
        $no = $this->db->query("select MAX(RIGHT(id,3)) as id from cabang limit 1");
        $autoId = (int) $no->row()->id;
        $autoId++;
        $NewID = $pre."".sprintf("%03s",$autoId);
        return $NewID;
    }
}