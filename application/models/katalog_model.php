<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Katalog_model extends CI_Model
{

    public $table = 'trstok';
    public $id = 'PdANo';
    public $order = 'DESC';

    function __construct()
    {
        parent::__construct();
    }

function count_allstok($q = '', $param = NULL)
{
    $kondisi = "";
    if ($param!=NULL) {
        if (isset($param['input1']) && $param['input1']=="Y") {
            $kondisi .= "AND IF(IFNULL((SELECT SUM(e.QtyAwal+e.qtyupdate) FROM trstok e WHERE e.pdano=a.PdANo),0) > 0,'Y','N') = '".$param['input1']."'";
        }
        if (isset($param['input2']) && $param['input2']=="Y") {
            $kondisi .= " AND (d.PdFoto1<>'' AND d.PdFoto1 IS NOT NULL)";
        }
    }
    $ex = explode(' ', $q);
    $match = "";
    $search = "AND (";
    for ($i=0; $i < count($ex); $i++) { 
        $search .= "CONCAT(a.PdANo,' ',a.PdNm,' ',b.MrNm,' ',f.JnsNm) LIKE '%".trim($ex[$i])."%' ";
        $match .= "((CONCAT(a.PdANo,' ',a.PdNm,' ',b.MrNm,' ',f.JnsNm) LIKE '%".trim($ex[$i])."%')+".(count($ex)-($i)).")";
        if ($i+1 < count($ex)) {
            $search .= "OR ";
            $match .= "+";
        }
    }
    if ($match=="0)") {
        $match = "0";
    }
    if ($search == "AND (") {
        $search = "AND TRUE";
    } else {
        $search .= ")";
    }
    $kondisi_m = "";
    if (isset($param['merk'])) {
        $merks = $param['merk'];
        $kondisi_m = "AND (";
        for ($i=0; $i < count($merks); $i++) { 
            $kondisi_m .= "b.MrNm LIKE '%".$merks[$i]."%'";
            if (($i+1)<count($merks)) {
                $kondisi_m .= " OR ";
            }
        }
        $kondisi_m .= ")";
        if ($kondisi_m=="AND ()") {
            $kondisi_m = "";
        }
    }
    $kondisi_k = "";
    if (isset($param['jns'])) {
        $jnss = $param['jns'];
        $kondisi_k = "AND (";
        for ($i=0; $i < count($jnss); $i++) { 
            $kondisi_k .= "f.JnsNm LIKE '%".$jnss[$i]."%'";
            if (($i+1)<count($jnss)) {
                $kondisi_k .= " OR ";
            }
        }
        $kondisi_k .= ")";
        if ($kondisi_k=="AND ()") {
            $kondisi_k = "";
        }
    }

    return $this->db->query("SELECT a.PdANo
        FROM msprod a
        LEFT JOIN msmerk b ON a.MrANo=b.MrANo
        LEFT JOIN msjnsprod f ON a.JnsANo=f.JnsANo
        LEFT JOIN msfoto_kat d ON a.PdANo=d.PdANo
        WHERE a.PdLock!='Y' AND a.PdJasa='N' $kondisi
        $kondisi_m
        $kondisi_k
        $search
        GROUP BY a.PdANo")->num_rows();
}

function limit_allstok($limit, $start = 0, $q = '', $param = NULL){
    $kondisi = "";
    if ($param!=NULL) {
        if (isset($param['input1']) && $param['input1']=="Y") {
            $kondisi .= "AND IF(IFNULL((SELECT SUM(e.QtyAwal+e.qtyupdate) FROM trstok e WHERE e.pdano=a.PdANo),0) > 0,'Y','N') = '".$param['input1']."'";
        }
        if (isset($param['input2']) && $param['input2']=="Y") {
            $kondisi .= " AND (d.PdFoto1<>'' AND d.PdFoto1 IS NOT NULL)";
        }
    }
    $ex = explode(' ', $q);
    $match = "";
    $search = "AND (";
    for ($i=0; $i < count($ex); $i++) { 
        $search .= "CONCAT(a.PdANo,' ',a.PdNm,' ',b.MrNm,' ',f.JnsNm) LIKE '%".trim($ex[$i])."%' ";
        $match .= "((CONCAT(a.PdANo,' ',a.PdNm,' ',b.MrNm,' ',f.JnsNm) LIKE '%".trim($ex[$i])."%')+".(count($ex)-($i)).")";
        if ($i+1 < count($ex)) {
            $search .= "OR ";
            $match .= "+";
        }
    }
    if ($match=="0)") {
        $match = "0";
    }
    if ($search == "AND (") {
        $search = "AND TRUE";
    } else {
        $search .= ")";
    }
    $kondisi_m = "";
    if (isset($param['merk'])) {
        $merks = $param['merk'];
        $kondisi_m = "AND (";
        for ($i=0; $i < count($merks); $i++) { 
            $kondisi_m .= "b.MrNm LIKE '%".$merks[$i]."%'";
            if (($i+1)<count($merks)) {
                $kondisi_m .= " OR ";
            }
        }
        $kondisi_m .= ")";
        if ($kondisi_m=="AND ()") {
            $kondisi_m = "";
        }
    }
    $kondisi_k = "";
    if (isset($param['jns'])) {
        $jnss = $param['jns'];
        $kondisi_k = "AND (";
        for ($i=0; $i < count($jnss); $i++) { 
            $kondisi_k .= "f.JnsNm LIKE '%".$jnss[$i]."%'";
            if (($i+1)<count($jnss)) {
                $kondisi_k .= " OR ";
            }
        }
        $kondisi_k .= ")";
        if ($kondisi_k=="AND ()") {
            $kondisi_k = "";
        }
    }

    switch (isset($param['order'])?$param['order']:"") {
        case 'new':
            $order = "ORDER BY a.pdano DESC, m DESC,ratio DESC";
            break;
        case 'stok':
            $order = "ORDER BY stok_tdkbooking DESC, m DESC,ratio DESC";
            break;
        case 'alpa':
            $order = "ORDER BY a.PdNm ASC, m DESC,ratio DESC";
            break;
        case 'murah':
            $order = "ORDER BY harga ASC, m DESC,ratio DESC";
            break;
        case 'mahal':
            $order = "ORDER BY harga DESC, m DESC,ratio DESC";
            break;
        default:
            $order = "ORDER BY m DESC,ratio DESC";
            break;
    }
    return $this->db->query("SELECT $match as m, LEVENSHTEIN_RATIO(CONCAT(a.PdANo,' ',a.PdNm,' ',b.MrNm,' ',f.JnsNm),'$q') ratio,a.PdANo, d.PdFoto1 foto, a.PdNm, a.PdSat, b.MrNm, a.PdMinStk,a.PdKw, a.PdIsi, a.PdUkrn, f.JnsANo, f.JnsNm,c.PdHrgPL harga_pl, c.PdHrgJKNet harga, c.PdHrgJKMinNet harga_min, b.MrANo,
        IFNULL((SELECT SUM(c.QtyAwal+c.qtyupdate) FROM trstok c WHERE c.pdano=a.PdANo AND c.gdano!='0000'),0) total,
        IFNULL((SELECT SUM(d.QtyAwal+d.qtyupdate) FROM trstok d WHERE d.pdano=a.PdANo AND d.gdano='0000'),0) booking,
        (IFNULL((SELECT SUM(c.QtyAwal+c.qtyupdate) FROM trstok c WHERE c.pdano=a.PdANo AND c.gdano!='0000'),0) - IFNULL((SELECT SUM(d.QtyAwal+d.qtyupdate) FROM trstok d WHERE d.pdano=a.PdANo AND d.gdano='0000'),0)) stok_tdkbooking,
        IF(a.PdMinStk>=(IFNULL((SELECT SUM(c.QtyAwal+c.qtyupdate) FROM trstok c WHERE c.pdano=a.PdANo AND c.gdano!='0000'),0) - IFNULL((SELECT SUM(d.QtyAwal+d.qtyupdate) FROM trstok d WHERE d.pdano=a.PdANo AND d.gdano='0000'),0)),'LIMIT','CUKUP') AS status
        FROM msprod a
        LEFT JOIN msmerk b ON a.MrANo=b.MrANo
        LEFT JOIN msjnsprod f ON a.JnsANo=f.JnsANo
        LEFT JOIN mspdhrg c ON c.PdANo=a.PdANo
        LEFT JOIN msfoto_kat d ON d.PdANo=a.PdANo
        WHERE a.PdLock!='Y' AND a.PdJasa='N' $kondisi
        $kondisi_m
        $kondisi_k
        $search
        GROUP BY a.PdANo
        $order
        LIMIT $start, $limit")->result();
}

    function get_kategori()
    {
        $q = $this->db->query("SELECT a.KtgANo, a.KtgNm, b.JnsANo, b.JnsNm, ROUND(SUM(d.QtyAwal+d.QtyUpdate)) stok FROM msktgprod a
INNER JOIN msjnsprod b ON a.KtgANo=b.KtgANo
INNER JOIN msprod c ON c.JnsANo=b.JnsANo
INNER JOIN trstok d ON d.PdANo=c.PdANo
WHERE d.GdANo<>'0000' AND c.PdJasa='N' AND a.KtgLock='N' AND b.JnsLock='N'
GROUP BY a.KtgANo, b.JnsANo
HAVING stok>0");
        return $q->result();
    }

function get_merk()
    {
        $q = $this->db->query("SELECT a.MrANo, a.MrNm, ROUND(SUM(c.QtyAwal+c.QtyUpdate)) stok FROM msmerk a
INNER JOIN msprod b ON a.MrANo=b.MrANo
INNER JOIN trstok c ON c.PdANo=b.PdANo
WHERE c.GdANo<>'0000' AND b.PdJasa='N' AND a.MrLock='N'
GROUP BY a.MrANo
HAVING stok>0");
        return $q->result();
    }
}
