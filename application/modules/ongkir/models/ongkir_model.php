<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ongkir_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }

    function get_by_id($id)
    {
        $this->db->select('o.*, w.nama, g.OgNm, d.UsrNm OnLsUsrNm')
        ->where('o.OnANo', $id)
        ->join('ms_wilayah w', 'o.OnANo=w.kode')
        ->join('msonggrup g', 'o.OgANo=g.OgANo', 'left')
        ->join('msuserid d', 'd.UsrANo=o.OnLsUsr', 'left')
        ->group_by('o.OnANo');
        // $x = $this->db->get('msongkir o')->result();
        // echo"<pre>";var_dump($this->db->last_query());
        // var_dump($x);die;
        return $this->db->get('msongkir o')->result();
    }
    
    function total_rows($key=NULL, $param=NULL) {
        $q = $this->db->select('*')->from('msongkir o')
        ->join('ms_wilayah w', 'o.OnANo=w.kode', 'left');
        if (isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')", NULL, FALSE);
        }
        return $this->db->count_all_results();
    }

    function get_limit_data($limit, $start=0, $key=NULL, $param=NULL, $order="DESC") {
        $q = $this->db->select('o.*, w.nama wil, g.*')
        ->from('msongkir o')
        ->join('ms_wilayah w', 'o.OnANo=w.kode', 'left')
        ->join('msonggrup g', 'o.OgANo=g.OgANo', 'left')
        ->limit($limit, $start);
        if(isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        if(isset($param['tipe']) && $param['tipe']!="") {
            $q = $q->where("(CHAR_LENGTH(o.OnANo)=".$param['tipe'].")",NULL,FALSE);
        }
        if(isset($param['select2']) && $param['select2']!="") {
            $q = $q->where("(LEFT(o.OnANo, 2)".$param['select2']."'34')",NULL,FALSE);
        }

        if(isset($param['kolom_order']) && !empty($param['kolom_order'])) {
            $q = $q->order_by($param['kolom_order'], $order);
        }

        return $this->db->get()->result();
    }


    function insert($data)
    {
        $this->db->insert('msongkir', $data);
    }

    function update($id, $data)
    {
        $this->db->where('OnANo', $id)->update('msongkir', $data);
    }

    function delete($id)
    {
        $this->db->where('OnANo', $id)->delete('msongkir');
    }

    function get_set_grup($grup)
    {
        $g = $this->db->where('OgNm', $grup)->get('msonggrup')->result();
        if(sizeof($g)>0) {
            return $g[0]->OgANo;
        } else {
            $this->db->insert('msonggrup', ['OgNm'=>$grup]);
            return $this->db->insert_id();
        }
    }
}
