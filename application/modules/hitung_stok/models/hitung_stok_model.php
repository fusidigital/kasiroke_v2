<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class hitung_stok_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }


    function get_limit_data($limit, $start = 0, $q = NULL, $param="") {
        $kondisi = "";
        if (isset($param['kolom']) && $param['kolom']!="") {
            $kondisi = " AND (".$param['kolom']." LIKE '%".$q."%') ";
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
                    -- ref sistem lama BM
                    SELECT a.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri, 0, a.in masuk, 0 keluar FROM hisstok_sync a
                    where ket='BM'
                    UNION ALL
                    -- ref sistem lama BK
                    SELECT a.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri, 0, 0 masuk, a.out keluar FROM hisstok_bk a
                    where (ket='BK' or ket='BK ref RB')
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
                    -- dobk
                    SELECT b.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri,0, 0 masuk, a.DDOQty keluar FROM detdo a
                    INNER JOIN trdo b ON a.DOANo=b.DOANo
                    WHERE b.DOTglBK!=''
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
                    SELECT 'yk06' GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri,0, 0 masuk, a.DSOQtyKrm keluar FROM detso a
                    INNER JOIN trso b ON a.SOANo=b.SOANo
                    WHERE b.SOPOS='Y' AND b.SOTglFnlz!=''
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
            WHERE a.GdANo!='0000' and a.GdANo!='GVT'
            AND d.PdJasa='N'
            AND ROUND((a.QtyAwal+a.QtyUpdate),2)!=ROUND(ifnull(awal,0)+(ifnull(b.masuk,0)-IFNULL(b.keluar,0)),2)
            ORDER BY ABS(stoksistem-stok_hitung) DESC, a.GdANo ASC, a.PdANo DESC
            LIMIT $start, $limit");

return $q->result();
}

}
