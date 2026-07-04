<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Blrefbm_model extends CI_Model
{

    public $table = 'trbl';
    public $id = 'BLANo';
    public $order = 'DESC';

    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers = false;
    }

    // get data by id
    function get_by_id($id)
    {
        $q = $this->db->select("a.*, e.POANo, e.POTgl, e.POKet, e.POKonsy,d.SpPKP,d.SpANo,d.SpNm,d.SpAlmt,d.SpTelp,d.SpKota,d.SpFax,f.GdANo,f.GdKd,f.GdNm, c.BMANo,c.BMTgl,c.BMKet, IF(k.KBANo IS NULL,'', k.KBANo) sts_kb")
            ->from("trbl a")
            ->join("trbmrefpo c", "c.BMANo=a.BLANo", "LEFT")
            ->join("trpo e", "e.POANo=left(c.BMANo,15)", "LEFT")
            ->join("mssupp d", "e.SpANo=d.SpANo", "LEFT")
            ->join("msgud f", "f.GdANo=c.GdANo", "LEFT")
            ->join("detkb k", "k.DKBRefNo=a.BLANo", "LEFT")
            ->where("a.BLJnsRef", "B")
            ->where('a.BLANo', $id);
        return $q->get()->row();
    }

    function getblrefbm_id($id)
    {
        $q = $this->db->select("e.POANo, e.POTgl, e.POKet, e.POKonsy,d.SpANo,d.SpNm,d.SpAlmt,d.SpTelp,d.SpKota,d.SpFax,f.GdANo,f.GdKd,f.GdNm, c.BMANo,c.BMTgl,c.BMKet")
            ->from("trbmrefpo c")
            ->join("trpo e", "e.POANo=left(c.BMANo,15)", "LEFT")
            ->join("mssupp d", "e.SpANo=d.SpANo", "LEFT")
            ->join("msgud f", "f.GdANo=c.GdANo", "LEFT")
            ->where('c.BMANo', $id);
        return $q->get()->row();
    }

    function get_databm($limit, $start = 0, $key = NULL, $param = NULL, $order = "ASC")
    {
        $q = $this->db->select("a.*,b.GdKd, b.GdNm, d.*,c.POANo, c.POKet, c.POTgl, c.POKonsy, IF(e.BLANo IS NULL,'BELUM BL','SUDAH BL') sts")
            ->from("trbmrefpo a")
            ->join("trpo c", "LEFT(a.BMANo,15)=c.POANo", "LEFT")
            ->join("msgud b", "a.GdANo=b.GdANo", "LEFT")
            ->join("mssupp d", "d.SpANo=c.SpANo", "LEFT")
            ->join("trbl e", "a.BMANo=e.BLANo", "LEFT")
            ->order_by($param['kolom'], $order)
            ->where('a.BMTgl != ""');
        if ($limit > 0) {
            $this->db->limit($limit, $start);
        }


        if (isset($param['kolom']) && $param['kolom'] != "") {
            $q = $q->where("(" . $param['kolom'] . " LIKE '%" . $key . "%')", NULL, FALSE);
        }
        if (isset($param['input2']) && $param['input2'] != "") {
            $q = $q->where("c.POANo like '%" . $param['input2'] . "%'");
        }
        if (isset($param['konsy']) && $param['konsy'] != "") {
            $q = $q->where("c.POKonsy", $param['konsy']);
        }
        if (isset($param['input1']) && $param['input1'] != "") {
            $q = $q->where("(d.SpANo like '%" . $param['input1'] . "%' or d.spnm like '%" . $param['input1'] . "%')", null, false);
        }
        if (isset($param['bl']) && $param['bl'] != "") {
            $q = $q->where("IF(e.BLANo IS NULL,'BELUM BL','SUDAH BL') = '" . $param['bl'] . "'", NULL, false);
        }

        return $q->get()->result();
    }

    // get total rows
    function total_rows($key = NULL, $param = NULL)
    {
        $q = $this->db->select("COUNT(DISTINCT a.BLANo) AS numrows")
            ->from("trbl a")
            ->join("detbl b", "a.BLANo=b.BLANo", "LEFT")
            ->join("trbmrefpo c", "c.BMANo=a.BLANo")
            ->join("trpo p", "LEFT(c.BMANo,15)=p.POANo", "LEFT")
            ->join("mssupp d", "p.SpANo=d.SpANo", "LEFT")
            ->join("detkb k", "k.DKBRefNo=a.BLANo", "LEFT")
            ->where("a.id_cabang", $this->session->userdata('id_cabang'))
            ->where("a.BLJnsRef", "B");

        if (isset($param['kolom']) && $param['kolom'] != "") {
            $q = $q->where("(" . $param['kolom'] . " LIKE '%" . $key . "%')", NULL, FALSE);
        }
        if (isset($param['input2']) && $param['input2'] != "") {
            $q = $q->where("(b.PdANo like '%" . $param['input2'] . "%') or (e.PdNm like '%" . $param['input2'] . "%')");
        }
        if (isset($param['input1']) && $param['input1'] != "") {
            $q = $q->where("(d.SpANo like '%" . $param['input1'] . "%' or d.spnm like '%" . $param['input1'] . "%')", null, false);
        }

        if (isset($param['kb']) && $param['kb'] != "") {
            switch ($param['kb']) {
                case "BELUM KB":
                    $q = $q->where("k.KBANo IS NULL", NULL, false);
                    break;
                case "SUDAH KB":
                    $q = $q->where("k.KBANo IS NOT NULL", NULL, false);
                    break;
                case "BELUM KB 30":
                    $q = $q->where("k.KBANo IS NULL", NULL, false)
                        ->where("DATEDIFF(NOW(),DATE(a.BLTgl))>=30", NULL, false);
                    break;
                case "BELUM KB <30":
                    $q = $q->where("k.KBANo IS NULL", NULL, false)
                        ->where("DATEDIFF(NOW(),DATE(a.BLTgl))<30", NULL, false);
                    break;
            }
        }
        return $this->db->get()->row()->numrows;
    }

    // get data with limit and search
    function get_limit_data($limit, $start = 0, $key = NULL, $param = NULL, $order = "DESC")
    {
        $q = $this->db->select("a.*,SUM(b.DBLTotNet) BLTotal, b.DBLFaktur, d.SpANo, d.SpNm, f.*, IF(k.KBANo IS NULL,'BELUM KB','SUDAH KB') stskb, DATEDIFF(NOW(),DATE(a.BLTgl)) hari")
            ->from("trbl a")
            ->join("detbl b", "a.BLANo=b.BLANo", "LEFT")
            ->join("trbmrefpo c", "c.BMANo=a.BLANo")
            ->join("trpo p", "LEFT(c.BMANo,15)=p.POANo", "LEFT")
            ->join("msprod e", "e.PdANo=b.PdANo", "LEFT")
            ->join("mssupp d", "d.SpANo=a.SpANo", "LEFT")
            ->join("detkb k", "k.DKBRefNo=a.BLANo and k.DKBJnsRef='B'", "LEFT")
            ->join("detfp f", "f.DBLFaktur=b.DBLFaktur", "LEFT")
            ->where("a.BLJnsRef", "B")
            ->where("a.id_cabang", $this->session->userdata('id_cabang'))
            ->limit($limit, $start)
            ->group_by("a.BLANo")
            ->order_by($param['kolom_order'], $order);

        if (isset($param['kolom']) && $param['kolom'] != "") {
            if ($key != "") {
                $q = $q->where("(" . $param['kolom'] . " LIKE '%" . $key . "%')", NULL, FALSE);
            }
        }
        if (isset($param['input2']) && $param['input2'] != "") {
            $q = $q->where("(b.PdANo like '%" . $param['input2'] . "%') or (e.PdNm like '%" . $param['input2'] . "%')");
        }
        if (isset($param['input1']) && $param['input1'] != "") {
            $q = $q->where("(d.SpANo like '%" . $param['input1'] . "%' or d.spnm like '%" . $param['input1'] . "%')", null, false);
        }
        if (isset($param['kb']) && $param['kb'] != "") {
            switch ($param['kb']) {
                case "BELUM KB":
                    $q = $q->where("k.KBANo IS NULL", NULL, false);
                    break;
                case "SUDAH KB":
                    $q = $q->where("k.KBANo IS NOT NULL", NULL, false);
                    break;
                case "BELUM KB 30":
                    $q = $q->where("k.KBANo IS NULL", NULL, false)
                        ->where("DATEDIFF(NOW(),DATE(a.BLTgl))>=30", NULL, false);
                    break;
                case "BELUM KB <30":
                    $q = $q->where("k.KBANo IS NULL", NULL, false)
                        ->where("DATEDIFF(NOW(),DATE(a.BLTgl))<30", NULL, false);
                    break;
            }
        }
        return $q->get()->result();
    }

    function cari_ref_bm($key = "")
    {
        $q = $this->db->select("a.BMANo, a.BMTgl, b.POANo, b.POTgl, b.POKonsy, c.GdANo, c.GdKd, c.GdNm, d.SpANo, d.SpNm")
            ->from("trbmrefpo a")
            ->join("trpo b", "LEFT(a.BMANo,15)=b.POANo", "LEFT")
            ->join("msgud c", "c.GdANo=a.GdANo", "LEFT")
            ->join("mssupp d", "d.SpANo=b.SpANo", "LEFT")
            ->join("trbl e", "e.BLANo=a.BMANo", "LEFT")
            ->where("e.BLANo", NULL, FALSE)
            ->where("(a.BMANo LIKE '%$key%' OR c.GdKd LIKE '%$key%' OR c.GdNm LIKE '%$key%')", NULL, FALSE)
            ->order_by("a.BMANo", "DESC")
            ->get("", 20);
        return $q;
    }

    function cari_ref_po($key = "")
    {
        $q = $this->db->select("a.*, b.SpNm, c.BLANo")
            ->from("trporefso a")
            ->join("mssupp b", "a.SpANo=b.SpANo", "LEFT")
            ->join("trbl c", "a.PSANo=c.BLANo", "LEFT")
            ->where("c.BLANo", NULL, FALSE)
            ->where("(a.PSANo LIKE '%$key%' OR b.SpANo LIKE '%$key%' OR b.SpNm LIKE '%$key%')", NULL, FALSE)
            ->order_by("a.PSANo", "DESC")
            ->get("", 20);
        return $q;
    }

    function get_produk_new($bm = NULL)
    {
        $q = $this->db->select("b.*,d.PdNm,b.PdSeri,d.PdSat,f.MrNm, e.POANo, e.POTgl, e.POKet, e.POKonsy,
            h.DBMQty,g.DBLTotNet,g.DBLTotAdj,g.DBLQty,g.DBLFaktur,
            (100/(100-b.DPOPs1)*(100/(100-b.DPOPs2)*(100/(100-b.DPOPs3)*(b.DPOHrgSatNet+b.DPORp)))) hrg_asli")
            ->from("trbmrefpo c")
            ->join("detbmrefpo h", "h.BMANo=c.BMANo", "LEFT")
            ->join("trpo e", "e.POANo=left(c.BMANo,15)", "LEFT")
            ->join("detpo b", "e.POANo=b.POANo and b.PdANo=h.PdANo AND b.DPOSeq=h.DBMSeq", "LEFT")
            ->join("msprod d", "h.PdANo=d.PdANo", "LEFT")
            ->join("msmerk f", "f.MrANo=d.MrANo", "LEFT")
            ->join("detbl g", "g.BLANo=h.BMANo AND g.PdANo=h.PdANo AND g.DBLSeq=h.DBMSeq", "LEFT")
            ->where('c.BMANo', $bm)
            ->get();
        return $q->result();
    }

    function get_detbl($bm = NULL)
    {
        $q = $this->db->select("a.*,b.*,d.PdNm,d.PdPPN,b.PdSeri,d.PdSat,d.PdKw,f.MrNm, e.POANo, e.POTgl, e.POKet, e.POKonsy,
            h.DBMQty,g.DBLTotNet,g.DBLTotAdj,g.DBLQty,g.DBLFaktur,g.DBLDPP,g.DBLHarga")
            ->from("trbl a")
            ->join("detbl g", "a.BLANo=g.BLANo")
            ->join("trbmrefpo c", "c.BMANo=a.BLANo")
            ->join("detbmrefpo h", "h.BMANo=c.BMANo and h.PdANo=g.PdANo AND h.DBMSeq=g.DBLSeq","left")
            ->join("trpo e", "e.POANo=left(c.BMANo,15)")
            ->join("detpo b", "e.POANo=b.POANo and b.PdANo=g.PdANo AND b.DPOSeq=h.DBMSeq","left")
            ->join("msprod d", "g.PdANo=d.PdANo", "LEFT")
            ->join("msmerk f", "f.MrANo=d.MrANo", "LEFT")
            ->where("a.BLJnsRef", "B")
            ->where('a.BLANo', $bm)
            ->order_by('g.PdANo')
            ->get();

        return $q->result();
    }

    function delete($id)
    {
        if ($id != "") {
            $this->db->where("BLANo", $id);
            $this->db->delete("detbl");

            $this->db->where("BLANo", $id);
            $this->db->delete("trbl");
        }
    }

    function update_print($id)
    {
        $this->db->query("UPDATE trbl SET BLPrint=BLPrint+1 WHERE BLANo='" . $id . "'");
    }
}
