<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class hitung_ulang_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }

    
    function total_rows($key = NULL, $param=NULL) {
        $kondisi = "";
        if (isset($param['kolom']) && $param['kolom']!="") {
            $kondisi = " AND (".$param['kolom']." LIKE '%".$q."%') ";
        }
        $q = $this->db->query("SELECT a.GdANo, c.GdKd, c.GdNm, a.PdANo, d.PdNm, a.PdSeri, awal, ifnull(b.masuk,0) masuk, 
            ifnull(b.keluar,0) keluar, awal+(IFNULL(b.masuk,0)-IFNULL(b.keluar,0)) stok_hitung,
            (a.QtyAwal+a.QtyUpdate) stoksistem FROM trstok a 
            LEFT JOIN (
                SELECT a.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri, awal, SUM(ifnull(a.masuk,0)) masuk, SUM(ifnull(a.keluar,0)) keluar FROM (
                    SELECT a.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri, IFNULL(a.QtyAwal+a.QtyUpdate,0) awal, 0 masuk, 0 keluar 
                    FROM trstok_awal a 
                    UNION ALL
                    -- bmrefpo
                    SELECT b.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri, 0, a.DBMQty masuk, 0 keluar FROM detbmrefpo a
                    INNER JOIN trbmrefpo b ON a.BMANo=b.BMANo
                    UNION ALL
                    -- retjual
                    SELECT b.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri, 0, a.DRJQty masuk, 0 keluar FROM detretj a
                    INNER JOIN trretj b ON a.RJANo=b.RJANo
                    WHERE b.RJTglBM!=''
                    UNION ALL
                    -- retjual tanpa ref
                    SELECT b.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri,0, a.DRJQty masuk, 0 keluar FROM detrjtr a
                    INNER JOIN trrjtr b ON a.RJANo=b.RJANo
                    WHERE b.RJTglBM!=''
                    UNION ALL
                    -- bkref retur beli
                    SELECT b.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri,0, 0 masuk, a.DBKQty keluar FROM detbkrefrb a
                    INNER JOIN trbkrefrb b ON a.BKANo=b.BKANo
                    WHERE b.BKTgl!=''
                    UNION ALL
                    -- mutasi keluar
                    SELECT b.GdANo1, a.PdANo, IFNULL(a.PdSeri,'') PdSeri,0, 0 masuk, a.DMuQty keluar FROM detmutasi a
                    INNER JOIN trmutasi b ON a.MuANo=b.MuANo
                    WHERE b.MuKonfTgl!=''
                    UNION ALL
                    -- mutasi masuk
                    SELECT b.GdANo2, a.PdANo, IFNULL(a.PdSeri,'') PdSeri,0, a.DMuQty masuk,0 keluar FROM detmutasi a
                    INNER JOIN trmutasi b ON a.MuANo=b.MuANo
                    WHERE b.MuKonfTgl!=''
                    UNION ALL
                    -- POS
                    SELECT a.DSOGdg, a.PdANo, IFNULL(a.PdSeri,'') PdSeri,0, 0 masuk, a.DSOQty keluar FROM detso a
                    INNER JOIN trso b ON a.SOANo=b.SOANo
                    UNION ALL
                    -- Penyesuaian Stok
                    SELECT b.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri,0, a.DPyQty masuk, 0 keluar FROM detpenystok a
                    INNER JOIN trpenystok b ON a.PyANo=b.PyANo
                    where a.DPyQty>0
                    UNION ALL
                    -- Penyesuaian Stok
                    SELECT b.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri,0, 0 masuk, (a.DPyQty*-1) keluar FROM detpenystok a
                    INNER JOIN trpenystok b ON a.PyANo=b.PyANo
                    where a.DPyQty<0
                    UNION ALL
                    -- perubahan seri
                    SELECT a.GdANo1, a.PdANo, IFNULL(a.PdSeri1,'') PdSeri,0, 0 masuk, a.UsQty keluar FROM trubahseri a
                    UNION ALL
                    SELECT a.GdANo2, a.PdANo, IFNULL(a.PdSeri2,'') PdSeri,0, a.UsQty masuk, 0 keluar FROM trubahseri a
                    ) a GROUP BY a.GdANo, a.PdANo, a.PdSeri
                ) b
            ON a.GdANo=b.GdANo AND a.PdANo=b.PdANo AND a.PdSeri=b.PdSeri
            LEFT JOIN msgud c ON a.GdANo=c.GdANo
            LEFT JOIN msprod d ON a.PdANo=d.PdANo
            WHERE a.GdANo!='0000'
            $kondisi
            AND (a.QtyAwal+a.QtyUpdate)!=awal+(ifnull(b.masuk,0)-IFNULL(b.keluar,0))");

return $q->num_rows();
}

function get_limit_data($limit, $start = 0, $q = NULL, $param="", $tampil="") {
    $kondisi = "";
    if (isset($param['kolom']) && $param['kolom']!="") {
        $kondisi = " AND (".$param['kolom']." LIKE '%".$q."%') ";
    }
    if ($tampil=="tampil_yg_selisih") {
        $kondisi .= "AND ROUND((a.QtyAwal+a.QtyUpdate),2)!=ROUND(ifnull(awal,0)+(ifnull(b.masuk,0)-IFNULL(b.keluar,0)),2)";
    }
    $q = $this->db->query("SELECT e.MrANo,e.MrNm,a.GdANo, c.GdKd, c.GdNm, a.PdANo, d.PdNm, a.PdSeri, ROUND(ifnull(awal,0),2) awal, ROUND(ifnull(b.masuk,0),2) masuk, 
        ROUND(ifnull(b.keluar,0),2) keluar, ROUND(ifnull(awal,0)+(IFNULL(b.masuk,0)-IFNULL(b.keluar,0)),2) stok_hitung,
        ROUND((a.QtyAwal+a.QtyUpdate),2) stoksistem FROM trstok a 
        LEFT JOIN (
            SELECT a.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri, awal, SUM(ifnull(a.masuk,0)) masuk, SUM(ifnull(a.keluar,0)) keluar FROM (
                SELECT a.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri, IFNULL(a.QtyAwal+a.QtyUpdate,0) awal, 0 masuk, 0 keluar 
                FROM trstok_awal a 
                UNION ALL
                    -- bmrefpo
                    SELECT b.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri, 0, a.DBMQty masuk, 0 keluar FROM detbmrefpo a
                    INNER JOIN trbmrefpo b ON a.BMANo=b.BMANo
                    UNION ALL
                    -- retjual
                    SELECT b.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri, 0, a.DRJQty masuk, 0 keluar FROM detretj a
                    INNER JOIN trretj b ON a.RJANo=b.RJANo
                    WHERE b.RJTglBM!=''
                    UNION ALL
                    -- retjual tanpa ref
                    SELECT b.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri,0, a.DRJQty masuk, 0 keluar FROM detrjtr a
                    INNER JOIN trrjtr b ON a.RJANo=b.RJANo
                    WHERE b.RJTglBM!=''
                    UNION ALL
                    -- bkref retur beli
                    SELECT b.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri,0, 0 masuk, a.DBKQty keluar FROM detbkrefrb a
                    INNER JOIN trbkrefrb b ON a.BKANo=b.BKANo
                    WHERE b.BKTgl!=''
                    UNION ALL
                    -- mutasi keluar
                    SELECT b.GdANo1, a.PdANo, IFNULL(a.PdSeri,'') PdSeri,0, 0 masuk, a.DMuQty keluar FROM detmutasi a
                    INNER JOIN trmutasi b ON a.MuANo=b.MuANo
                    WHERE b.MuKonfTgl!=''
                    UNION ALL
                    -- mutasi masuk
                    SELECT b.GdANo2, a.PdANo, IFNULL(a.PdSeri,'') PdSeri,0, a.DMuQty masuk,0 keluar FROM detmutasi a
                    INNER JOIN trmutasi b ON a.MuANo=b.MuANo
                    WHERE b.MuKonfTgl!=''
                    UNION ALL
                    -- POS
                    SELECT a.DSOGdg, a.PdANo, IFNULL(a.PdSeri,'') PdSeri,0, 0 masuk, a.DSOQty keluar FROM detso a
                    INNER JOIN trso b ON a.SOANo=b.SOANo
                    UNION ALL
                    -- Penyesuaian Stok
                    SELECT b.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri,0, a.DPyQty masuk, 0 keluar FROM detpenystok a
                    INNER JOIN trpenystok b ON a.PyANo=b.PyANo
                    where a.DPyQty>0
                    UNION ALL
                    -- Penyesuaian Stok
                    SELECT b.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri,0, 0 masuk, (a.DPyQty*-1) keluar FROM detpenystok a
                    INNER JOIN trpenystok b ON a.PyANo=b.PyANo
                    where a.DPyQty<0
                    UNION ALL
                    -- perubahan seri
                    SELECT a.GdANo1, a.PdANo, IFNULL(a.PdSeri1,'') PdSeri,0, 0 masuk, a.UsQty keluar FROM trubahseri a
                    UNION ALL
                    SELECT a.GdANo2, a.PdANo, IFNULL(a.PdSeri2,'') PdSeri,0, a.UsQty masuk, 0 keluar FROM trubahseri a
                    ) a GROUP BY a.GdANo, a.PdANo, a.PdSeri
            ) b
        ON a.GdANo=b.GdANo AND a.PdANo=b.PdANo AND a.PdSeri=b.PdSeri
        LEFT JOIN msgud c ON a.GdANo=c.GdANo
        inner JOIN msprod d ON a.PdANo=d.PdANo
        inner JOIN msmerk e on e.MrANo=d.MrANo
        WHERE a.GdANo!='0000'
        AND d.PdJasa='N'
        $kondisi
        ORDER BY ABS(stoksistem-stok_hitung) DESC, a.GdANo ASC, a.PdANo DESC
        LIMIT $start, $limit");

return $q->result();
}

function get_detail($pdano='',$gdano='',$pdseri='')
{
    $q = $this->db->query("SELECT * FROM 
        (SELECT '20240331' tgl,'STOK AWAL' no_trans, 'DARI SISTEM LAMA' ket, a.GdANo, a.PdANo, a.PdSeri, (a.QtyAwal+a.QtyUpdate) masuk, 0 keluar 
            FROM trstok_awal a
            WHERE a.GdANo!='0000'
            UNION ALL
        -- bmrefpo
        SELECT b.BMTgl, b.BMANo, CONCAT('BM, Supplier : ',c.SpANo,' - ',d.SpNm) ket, b.GdANo, a.PdANo, a.PdSeri, a.DBMQty masuk, 0 keluar 
        FROM detbmrefpo a
        INNER JOIN trbmrefpo b ON a.BMANo=b.BMANo
        INNER JOIN trpo c ON LEFT(b.BMANo,15)=c.POANo
        LEFT JOIN mssupp d ON c.SpANo=d.SpANo
        UNION ALL
        -- retjual
        SELECT b.RJTglBM, b.RJANo, CONCAT('RJ, Customer : ',c.SOCsNm) ket, b.GdANo, a.PdANo, a.PdSeri, a.DRJQty masuk, 0 keluar FROM detretj a
        INNER JOIN trretj b ON a.RJANo=b.RJANo
        INNER JOIN trso c ON LEFT(b.RJANo,15)=c.SOANo
        WHERE b.RJTglBM!=''
        UNION ALL
        -- retjual tanpa ref
        SELECT b.RJTglBM, b.RJANo, CONCAT('RJ Tanpa Referensi : ',b.RJKet) ket, b.GdANo, a.PdANo, a.PdSeri, a.DRJQty masuk, 0 keluar FROM detrjtr a
        INNER JOIN trrjtr b ON a.RJANo=b.RJANo
        WHERE b.RJTglBM!=''
        UNION ALL
        -- bkref retur beli
        SELECT b.BKTgl, b.BKANo, CONCAT('BK-RB Supplier : ',c.SpANo,' - ',d.SpNm) ket, b.GdANo, a.PdANo, a.PdSeri, 0 masuk, a.DBKQty keluar FROM detbkrefrb a
        INNER JOIN trbkrefrb b ON a.BKANo=b.BKANo
        INNER JOIN trretb c ON LEFT(a.BKANo,15)=c.RBANo
        LEFT JOIN mssupp d ON c.SpANo=d.SpANo
        WHERE b.BKTgl!=''
        UNION ALL
        -- mutasi keluar
        SELECT b.MuKonfTgl, b.MuANo, CONCAT('MUTASI DARI GUDANG : ',c.GdKd,' KE ',d.GdKd) ket, b.GdANo1, a.PdANo, a.PdSeri, 0 masuk, a.DMuQty keluar FROM detmutasi a
        INNER JOIN trmutasi b ON a.MuANo=b.MuANo
        LEFT JOIN msgud c ON b.GdANo1=c.GdANo
        LEFT JOIN msgud d ON b.GdANo2=d.GdANo
        WHERE b.MuKonfTgl!=''
        UNION ALL
        -- mutasi masuk
        SELECT b.MuKonfTgl, b.MuANo, CONCAT('MUTASI DARI GUDANG : ',c.GdKd,' KE ',d.GdKd) ket, b.GdANo2, a.PdANo, a.PdSeri, a.DMuQty masuk,0 keluar FROM detmutasi a
        INNER JOIN trmutasi b ON a.MuANo=b.MuANo
        LEFT JOIN msgud c ON b.GdANo1=c.GdANo
        LEFT JOIN msgud d ON b.GdANo2=d.GdANo
        WHERE b.MuKonfTgl!=''
        UNION ALL
        -- POS
        SELECT b.SOTglFnlz, b.SOANo, CONCAT('Penjualan : ',b.SOCsNm) ket,a.DSOGdg, a.PdANo, a.PdSeri, 0 masuk, a.DSOQty keluar FROM detso a
        INNER JOIN trso b ON a.SOANo=b.SOANo
        UNION ALL
        -- Penyesuaian Stok
        SELECT b.PyTgl, b.PyANo, CONCAT('PS : ',b.PyKet) ket, b.GdANo, a.PdANo, a.PdSeri, a.DPyQty masuk, 0 keluar FROM detpenystok a
        INNER JOIN trpenystok b ON a.PyANo=b.PyANo
        WHERE a.DPyQty>0
        UNION ALL
        -- Penyesuaian Stok
        SELECT b.PyTgl, b.PyANo, CONCAT('PS : ',b.PyKet) ket, b.GdANo, a.PdANo, a.PdSeri, 0 masuk, (a.DPyQty*-1) keluar FROM detpenystok a
        INNER JOIN trpenystok b ON a.PyANo=b.PyANo
        WHERE a.DPyQty<0
        UNION ALL
        -- perubahan seri
        SELECT LEFT(CONCAT('20',a.UsLsUpd),8) tgl, a.UsANo, CONCAT('UBAH SERI DARI : ',a.PdSeri1,' KE ',a.PdSeri2) ket, a.GdANo1, a.PdANo, a.PdSeri1, 0 masuk, a.UsQty keluar FROM trubahseri a
        UNION ALL
        SELECT LEFT(CONCAT('20',a.UsLsUpd),8) tgl, a.UsANo, CONCAT('UBAH SERI DARI : ',a.PdSeri1,' KE ',a.PdSeri2) ket, a.GdANo2, a.PdANo, a.PdSeri2, a.UsQty masuk, 0 keluar FROM trubahseri a
        ) a
LEFT JOIN msgud b ON a.GdANo=b.GdANo
WHERE a.PdANo='$pdano' AND a.GdANo='$gdano' AND a.PdSeri='$pdseri'
ORDER BY tgl ASC, no_trans ASC");

return $q->result();
}

}
