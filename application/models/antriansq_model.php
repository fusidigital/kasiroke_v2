<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class antriansq_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }

    function get_by_id($id)
    {
        $this->db->where('SOANo', $id);
        return $this->db->get('detsq')->row();
    }
    
    function total_rows($key = NULL, $param=NULL) {
        $q = $this->db->select('*')
        ->join('msprod c','a.PdANo=c.PdANo', 'left')
        ->join('mssales b','b.SaANo=a.DSOSales', 'left')
        ->join('trsq d','a.SOANo=d.SOANo', 'left')
        ->from('detsq a');

        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        if (isset($param['select1']) && $param['select1']!="") {
            $q = $q->where("a.DSOGdg",$param['select1']);
        }
        return $this->db->count_all_results();
    }

    function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
        $q = $this->db->select('*')
        ->from('detsq a')
        ->limit($limit, $start)
        ->order_by($param['kolom'] ,$order)
        ->join('trsq d','a.SOANo=d.SOANo', 'left')
        ->join('mssales b','b.SaANo=a.DSOSales', 'left')
        ->join('msprod c','a.PdANo=c.PdANo', 'left');

        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        if (isset($param['select1']) && $param['select1']!="") {
            $q = $q->where("a.DSOGdg",$param['select1']);
        }
        if (isset($param['select2']) && $param['select2']!="") {
            if ($param['select2']=="Y") {
                $q = $q->where("d.SOTgl",date('Ymd'));
            }
        }
        if (isset($param['select3']) && $param['select3']!="") {
            if ($param['select3']=="T") {
                $q = $q->where("d.RefSO=''",null,false);
            } elseif($param['select3']=="Y") {
                $q = $q->where("d.RefSO<>''",null,false);
            }
        }
        return $this->db->get()->result();
    }


    function insert($data)
    {
        $this->db->insert('detsq', $data);
    }

    function update($id, $data)
    {
        $this->db->where('SOANo', $id);
        $this->db->update('detsq', $data);
    }

    function delete($id)
    {
        $this->db->where('SOANo', $id);
        $this->db->delete('detsq');
    }

    function nourut()
    {
        $pre = getconfig("pre");
        $pre = ($pre!=""?$pre:"yk");
        $no = $this->db->query("select MAX(RIGHT(SOANo,3)) as SOANo from detsq limit 1");
        $autoId = (int) $no->row()->SOANo;
        $autoId++;
        $NewID = $pre."".sprintf("%03s",$autoId);
        return $NewID;
    }

}
