<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Notes_form_model extends CI_Model {
    function __construct() {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }

    function get_by_id($id) {
        $m = $this->db->select('a.*, b.SpNm, b.SpTOP, c.TTNM tta, d.TTNM ttb, e.TTNM ttc, f.TTNM ttd')
        ->where('a.NFANo', $id)
        ->join('mssupp b', 'a.SpANo=b.SpANo', 'left')
        ->join('msnftt c', 'a.NFTTA=c.TTANo', 'left')
        ->join('msnftt d', 'a.NFTTB=d.TTANo', 'left')
        ->join('msnftt e', 'a.NFTTC=e.TTANo', 'left')
        ->join('msnftt f', 'a.NFTTD=f.TTANo', 'left')
        ->get('trnf a')->result();

        if(sizeof($m)>0) {
            $m   = $m[0];
            $m->det = $this->db->where('NFANo', $id)->where('DNFCek', 1)
            ->order_by('DNFSeq', 'asc')->get('detnf')->result();
            return $m;
        } else {
            return false;
        }
    }
    
    function total_rows($key=NULL, $param=NULL) {
        $q = $this->db->select('*')->from('trnf o');
        if(isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        if(isset($param['select2']) && $param['select2']!="") {
            $q = $q->where("o.NFVia", $param['select2']);
        }

        return $this->db->count_all_results();
    }

    function get_limit_data($limit, $start=0, $key=NULL, $param=NULL, $order="DESC") {
        $q = $this->db->select('o.*, s.SpNm, ROUND(SUM(p.DNFInv)) total')
        ->from('trnf o')
        ->join('mssupp s', 'o.SpANo=s.SpANo', 'left')
        ->join('detnf p', 'o.NFANo=p.NFANo', 'left')
        ->where('p.DNFCek', 1)
        ->limit($limit, $start)
        ->group_by('o.NFANo');

        if(isset($param['kolom']) && $param['kolom']!="") {
            $q = $q->where("(".$param['kolom']." LIKE '%".$key."%')",NULL,FALSE);
        }
        if(isset($param['select2']) && $param['select2']!="") {
            $q = $q->where("o.NFVia", $param['select2']);
        }

        if(isset($param['kolom_order']) && !empty($param['kolom_order'])) {
            $q = $q->order_by($param['kolom_order'], $order);
        } else {
            $q = $q->order_by('o.NFANo', $order);  
        }

        return $this->db->get()->result();
    }


    function insert($data) {
        $this->db->insert('trnf', $data);
        return $this->db->insert_id();
    }

    function update($id, $data) {
        $this->db->where('NFANo', $id)->update('trnf', $data);
    }

    function insert_detail($data, $id) {
        $this->db->where('NFANo', $id)->delete('detnf');
        $n=1;
        foreach($data as $k => $v) {
            $v['NFANo']  = $id;
            $v['DNFSeq'] = $n++;
            $this->db->insert('detnf', $v);
        }
    }

    function delete($id) {
        $this->db->where('NFANo', $id)->delete('trnf');
        $this->db->where('NFANo', $id)->delete('detnf');
    }

    function get_set_tt($tt) {
        $g = $this->db->where('TTNm', $tt)->get('msnftt')->result();
        if(sizeof($g)>0) {
            return $g[0]->TTANo;
        } else {
            $this->db->insert('msnftt', ['TTNm'=>$tt]);
            return $this->db->insert_id();
        }
    }

    function get_bl($spano, $start, $end) {
        //cek konsy
        $qcek = $this->db->select('spano, spkonsy')->get_where('mssupp',['spano'=>$spano])->row();
        if ($qcek->spkonsy=='N') {
            $q = $this->db->select('a.BLANo, a.BLTgl, a.BLInvoice, 
                GROUP_CONCAT(DISTINCT b.DBLFaktur) DBLFaktur, SUM(b.DBLTotNet) inv')
            ->join('detbl b', 'a.BLANo=b.BLANo', 'left')
            ->where('a.SpANo', $spano)
            ->group_by('a.BLANo')
            ->order_by('a.BLTgl', 'asc');

            if($start!='0' || $end!='0') {
                $q = $q->where('a.BLTgl >=', $start);
                $q = $q->where('a.BLTgl <=', $end);
            }

            $q = $q->get('trbl a')->result();
        } else {
            $q = $this->db->select('a.BiANo BLANo, a.BiTgl BLTgl, a.BiInvoice BLInvoice, 
                GROUP_CONCAT(DISTINCT b.DBiFaktur) DBLFaktur, SUM(b.DBiTotNet) inv')
            ->join('detblkonsy b', 'a.BiANo=b.BiANo', 'left')
            ->where('a.SpANo', $spano)
            ->group_by('a.BiANo')
            ->order_by('a.BiTgl', 'asc');

            if($start!='0' || $end!='0') {
                $q = $q->where('a.BiTgl >=', $start);
                $q = $q->where('a.BiTgl <=', $end);
            }

            $q = $q->get('trblkonsy a')->result();
        }
        return $q;
    }

    function get_bl_upd($id) {
        $q = $this->db->where('NFANo', $id)->get('detnf')->result();
        return $q;
    }

    function get_new_ttID($tgl=null) {
        $tgl = is_null($tgl) ? date('ymd') : $tgl;
        $q   = $this->db->query("SELECT IFNULL(MAX(CAST(REPLACE(RIGHT(TTANo,4),'/','') AS signed)), 0)+1 new_id 
            FROM trnf a WHERE SUBSTR(TTANo,1,6) = '$tgl'")->row();
        $new_id = str_pad($q->new_id, 3, '0', STR_PAD_LEFT);
        $new_id = $tgl."/".$new_id;

        return $new_id;
    }
}
