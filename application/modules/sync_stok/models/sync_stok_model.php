<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class sync_stok_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }

    function get_limit_data($limit, $start = 0, $key = NULL, $param="", $tampil="") {
        $kondisi = "AND (data='SISTEM LAMA' or data='BM' or data='DO' or data='RJ' or data='RJTR' or data='BM v1' or data='BK v1'
        or data='BK' or data='MU' or data='POS' or data='PS' or data='PY') AND ";

        if($param['input1']!="") {
            $kondisi .= "GdKd='".$param["input1"]."' AND ";
        }
         if($key!="") {
            $kondisi .= "a.PdANo like '%".$key."%' AND ";
        }
        $kondisi .= " TRUE ";

        $q = $this->db->query("SELECT * FROM 
           (SELECT 'SISTEM LAMA' data, '20240331' tgl,'STOK AWAL' no_trans, 'DARI SISTEM LAMA' ket, a.GdANo, a.PdANo, a.PdSeri, (a.QtyAwal+a.QtyUpdate) masuk, 0 keluar 
               FROM trstok_awal a
               WHERE a.GdANo!='0000'
               AND (a.QtyAwal+a.QtyUpdate)!=0
               UNION ALL
               SELECT 'BM' data, b.BMTgl, b.BMANo, CONCAT('BM, Supplier : ',c.SpANo,' - ',d.SpNm) ket, b.GdANo, a.PdANo, a.PdSeri, a.DBMQty masuk, 0 keluar 
               FROM detbmrefpo a
               INNER JOIN trbmrefpo b ON a.BMANo=b.BMANo
               INNER JOIN trpo c ON LEFT(b.BMANo,15)=c.POANo
               LEFT JOIN mssupp d ON c.SpANo=d.SpANo
               UNION ALL
               SELECT 'BM v1' data,a.tanggal,a.noref,'BM SISTEM V1',a.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri, a.in masuk, 0 keluar FROM hisstok_sync a
               where ket='BM'
               UNION ALL
               SELECT 'BK v1' data,a.tanggal,a.noref,'BK SISTEM V1',a.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri, 0 masuk, a.out keluar FROM hisstok_bk a
               where ket='BK'
               UNION ALL
               SELECT 'BK v1' data,a.tanggal,a.noref,'BK ref RB SISTEM V1',a.GdANo, a.PdANo, IFNULL(a.PdSeri,'') PdSeri, 0 masuk, a.out keluar FROM hisstok_bk a
               where ket='BK ref RB'
               UNION ALL
               SELECT 'RJ' data, b.RJTglBM, b.RJANo, CONCAT('RJ, Customer : ',c.SOCsNm) ket, b.GdANo, a.PdANo, a.PdSeri, a.DRJQty masuk, 0 keluar FROM detretj a
               INNER JOIN trretj b ON a.RJANo=b.RJANo
               INNER JOIN trso c ON LEFT(b.RJANo,15)=c.SOANo
               WHERE b.RJTglBM!=''
               UNION ALL
               SELECT 'RJTR' data, b.RJTglBM, b.RJANo, CONCAT('RJ Tanpa Referensi : ',b.RJKet) ket, b.GdANo, a.PdANo, a.PdSeri, a.DRJQty masuk, 0 keluar FROM detrjtr a
               INNER JOIN trrjtr b ON a.RJANo=b.RJANo
               WHERE b.RJTglBM!=''
               UNION ALL
               SELECT 'DO' data, b.DOTglBK, b.DOANo, CONCAT('DO-BK Cust : ',c.SOCsNm) ket, b.GdANo, a.PdANo, a.PdSeri, 0 masuk, a.DDOQty keluar FROM detdo a
               INNER JOIN trdo b ON a.DOANo=b.DOANo
               INNER JOIN trso c ON LEFT(b.DOANo,15)=c.SOANo
               WHERE b.DOTglBK!=''
               UNION ALL
               SELECT 'BK' data, b.BKTgl, b.BKANo, CONCAT('BK-RB Supplier : ',c.SpANo,' - ',d.SpNm) ket, b.GdANo, a.PdANo, a.PdSeri, 0 masuk, a.DBKQty keluar FROM detbkrefrb a
               INNER JOIN trbkrefrb b ON a.BKANo=b.BKANo
               INNER JOIN trretb c ON LEFT(a.BKANo,15)=c.RBANo
               LEFT JOIN mssupp d ON c.SpANo=d.SpANo
               WHERE b.BKTgl!=''
               UNION ALL
               SELECT 'MU' data, b.MuKonfTgl, b.MuANo, CONCAT('MUTASI DARI GUDANG : ',c.GdKd) ket, b.GdANo1, a.PdANo, a.PdSeri, 0 masuk, a.DMuQty keluar FROM detmutasi a
               INNER JOIN trmutasi b ON a.MuANo=b.MuANo
               LEFT JOIN msgud c ON b.GdANo1=c.GdANo
               WHERE b.MuKonfTgl!=''
               UNION ALL
               SELECT 'MU' data, b.MuKonfTgl, b.MuANo, CONCAT('MUTASI KE GUDANG : ',c.GdKd) ket, b.GdANo2, a.PdANo, a.PdSeri, a.DMuQty masuk,0 keluar FROM detmutasi a
               INNER JOIN trmutasi b ON a.MuANo=b.MuANo
               LEFT JOIN msgud c ON b.GdANo2=c.GdANo
               WHERE b.MuKonfTgl!=''
               UNION ALL
               SELECT 'POS' data, b.SOTglFnlz, b.SOANo, CONCAT('BK-POS Customer : ',b.SOCsNm) ket, 'yk06' GdANo, a.PdANo, a.PdSeri, 0 masuk, a.DSOQtyKrm keluar FROM detso a
               INNER JOIN trso b ON a.SOANo=b.SOANo
               WHERE b.SOPOS='Y' AND b.SOTglFnlz!=''
               UNION ALL
               SELECT 'PY' data, b.PyTgl, b.PyANo, CONCAT('PS KELUAR : ',b.PyKet) ket, b.GdANo, a.PdANo, a.PdSeri, 0 masuk, -1*a.DPyQty keluar FROM detpenystok a
               INNER JOIN trpenystok b ON a.PyANo=b.PyANo
               WHERE a.DPyQty<0
               UNION ALL
               SELECT 'PY' data, b.PyTgl, b.PyANo, CONCAT('PS MASUK : ',b.PyKet) ket, b.GdANo, a.PdANo, a.PdSeri, a.DPyQty masuk, 0 keluar FROM detpenystok a
               INNER JOIN trpenystok b ON a.PyANo=b.PyANo
               WHERE a.DPyQty>0
               UNION ALL
               SELECT 'PS' data, CONCAT('20',LEFT(a.UsLsUpd,6)) tgl, a.UsANo, CONCAT('UBAH SERI DARI : ',a.PdSeri1) ket, a.GdANo1, a.PdANo, a.PdSeri1, 0 masuk, a.UsQty keluar FROM trubahseri a
               UNION ALL
               SELECT 'PS' data, CONCAT('20',LEFT(a.UsLsUpd,6)) tgl, a.UsANo, CONCAT('UBAH SERI KE : ',a.PdSeri2) ket, a.GdANo2, a.PdANo, a.PdSeri2, a.UsQty masuk, 0 keluar FROM trubahseri a
               ) a
LEFT JOIN msgud b ON a.GdANo=b.GdANo
left join msprod c on c.PdANo=a.PdANo
left join mssupp d on c.SpANo=d.SpANo
WHERE a.PdANo='$key'
$kondisi
ORDER BY tgl ASC, data ASC, no_trans ASC, ket ASC limit 100");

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
        -- ref sistem lama BM
        SELECT a.tanggal,a.noref,'BM SISTEM LAMA' ket,a.GdANo, a.PdANo, a.PdSeri, a.in masuk, 0 keluar FROM hisstok_sync a
        where ket='BM'
        UNION ALL
        -- ref sistem lama BK
        SELECT a.tanggal,a.noref,'BK SISTEM LAMA' ket,a.GdANo, a.PdANo, a.PdSeri, 0 masuk, a.out keluar FROM hisstok_sync a
        where ket='BK'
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
        -- dobk
        SELECT b.DOTglBK, b.DOANo, CONCAT('DO-BK Cust : ',c.SOCsNm) ket, b.GdANo, a.PdANo, a.PdSeri, 0 masuk, a.DDOQty keluar FROM detdo a
        INNER JOIN trdo b ON a.DOANo=b.DOANo
        INNER JOIN trso c ON LEFT(b.DOANo,15)=c.SOANo
        WHERE b.DOTglBK!=''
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
        SELECT b.SOTglFnlz, b.SOANo, CONCAT('BK-POS Customer : ',b.SOCsNm) ket, 'yk06' GdANo, a.PdANo, a.PdSeri, 0 masuk, a.DSOQtyKrm keluar FROM detso a
        INNER JOIN trso b ON a.SOANo=b.SOANo
        WHERE b.SOPOS='Y' AND b.SOTglFnlz!=''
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
