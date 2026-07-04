<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Cronjob extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model(array('Log_model'));

    }
    public function index()
    {
        date_default_timezone_set('Asia/Jakarta');
        $sekarang = time();
        $siki = date('Y-m-d H:i:s');
        $this->db->query("UPDATE trfeedback SET tgl='".$siki."'");
    }

    public function sinkron_stok()
    {
      $his = array(
        'waktu' => date('Y-m-d H:i:s'),
        'ket' => "HITUNG ULANG STOK",
    );
      $this->db->insert("his_cronjob", $his);

      $data = $this->db->query("SELECT e.MrANo,e.MrNm,a.GdANo, c.GdKd, c.GdNm, a.PdANo, d.PdNm, a.PdSeri, ROUND(ifnull(awal,0),2) awal, ROUND(ifnull(b.masuk,0),2) masuk, 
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
                    where ket='BK'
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
        LIMIT 100")->result();

foreach ($data as $row)
{
    $gdano = @$row->GdANo;
    $pdano = @$row->PdANo;
    $pdseri = @$row->PdSeri;
    $qtyup = ($row->stok_hitung-$row->stoksistem);

    if ($pdano!='' && $gdano!='' && $qtyup!='') {
        $up = $qtyup;
        $kondisi = array(
            'GdANo'     => $gdano,
            'PdANo'     => $pdano, 
            'PdSeri'    => $pdseri, 
        );
        $q = $this->db->where($kondisi)->get("trstok");
        if ($q->num_rows()==0) {
            $kondisi['QtyAwal'] = $up;
            $kondisi['QtyUpdate'] = 0;
            $this->db->insert("trstok",$kondisi);
        } else {
            $this->db->query("UPDATE trstok SET QtyAwal = QtyAwal + (".$up.") 
                WHERE GdANo='".$gdano."' AND PdANo='".$pdano."' AND PdSeri='".$pdseri."'");
        }
        $dthisstok = array(
            'noref' => date('YmdHis'), 
            'PdANo' => $pdano, 
            'PdSeri' => $pdseri, 
            'GdANo' => $gdano, 
            'in' => $up, 
            'out' => 0,
            'tanggal' => date('ymd'),
            'lastupdate' =>date('ymdHi'),
            'lastuser' => $this->session->userdata("user_id"),
            'ket' => "HITUNG ULANG STOK",
        );
        $this->Log_model->in_hisstok("HITUNG ULANG STOK",$dthisstok);
    }

}

}

public function _hitung_ulang_booking() {
    $this->db->query("UPDATE trbook z SET z.BoStsExp='[AUTO EXPIRED BY SYSTEM] ".date('Ymd')."'
        WHERE z.BoTglExp<DATE_FORMAT(NOW(),'%Y%m%d')
        AND z.BoStsExp not like '%AUTO EXPIRED%'");

    $this->db->query("UPDATE detbook z
        INNER JOIN 
        (
            SELECT DATE_FORMAT(NOW(),'%Y%m%d') aa, b.* FROM trbook a
            LEFT JOIN detbook b ON a.BoANo=b.BoANo
            WHERE a.BoTglExp<DATE_FORMAT(NOW(),'%Y%m%d')
            AND b.DBoQty!=b.DBoQtyLepas
            ) x
        ON z.BoAno=x.BoAno AND z.DBoSeq=x.DBoSeq
        SET z.DBoQtyLepas=x.DBoQty ");

    $this->db->query("UPDATE trstok s
        INNER JOIN 
        (SELECT  b.PdANo, b.PdSeri, '0000' GdANo, 0 QtyAwal, SUM(b.DBoQty-b.DBoQtyLepas) QtyUpdate, c.QtyUpdate stok FROM trbook a
            LEFT JOIN detbook b ON a.BoANo=b.BoANo
            LEFT JOIN trstok c ON c.PdANo=b.PdANo AND c.PdSeri=b.PdSeri AND c.GdANo='0000'
            GROUP BY b.PdANo, b.PdSeri
            HAVING QtyUpdate!=stok) a
        ON s.PdANo=a.PdANo AND s.PdSeri=a.PdSeri AND s.GdANo='0000'
        SET s.QtyUpdate=a.QtyUpdate");
    $his = array(
        'waktu' => date('Y-m-d H:i:s'),
        'ket' => "AUTO LEPAS BOOKING",
    );
    $this->db->insert("his_cronjob", $his);

}

function load_bm() 
{
    $dbold = $this->load->database('old', TRUE);
    $bm = $dbold->query("SELECT b.BMANo,a.GdANo,a.BMTgl,b.PdANo,b.PdSeri,b.DBMQty,b.DBMSeq from trbmrefpo a
        INNER JOIN detbmrefpo b on a.BMANo=b.BMANo
        where a.BMTgl>=20240401
        and b.sync_ref IS NULL
        GROUP BY a.BMANo,b.PdANo,b.DBMSeq,b.PdSeri")->result();

    foreach ($bm as $key) {
        $dthisstok = array(
            'noref' => $key->BMANo,
            'PdANo' => $key->PdANo,
            'PdSeri' => $key->PdSeri,
            'GdANo' =>$key->GdANo,
            'seq' => $key->DBMSeq,
            'in' => $key->DBMQty,
            'out' => 0,
            'tanggal' => $key->BMTgl, 
            'lastupdate' => date('Y-m-d-H:i'),
            'lastuser' => $this->session->userdata("user_id"),
            'ket' => "BM",
        );
        $jnstr = "BM SISTEM LAMA";
        $this->in_hisstok($jnstr,$dthisstok);
        $dbold->query("UPDATE detbmrefpo SET sync_ref='".$key->BMANo."' where BMANo='".$key->BMANo."'");
    }
    
    $his = array(
        'waktu' => date('Y-m-d H:i:s'),
        'ket' => "AUTO BM SISTEM LAMA",
    );
    $this->db->insert("his_cronjob", $his);
}

function load_bk() 
{
    $dbold = $this->load->database('old', TRUE);
    $bk = $dbold->query("SELECT b.DOANo,a.GdANo,a.DOTglBk,b.PdANo,b.PdSeri,b.DDOQty,b.DDOSeq from trdo a
        INNER JOIN detdo b on a.DOANo=b.DOANo
        where a.DOTglBk>=20240401
        and b.sync_ref IS NULL
        GROUP BY a.DOANo,b.PdANo,b.DDOSeq,b.PdSeri")->result();

    foreach ($bk as $key) {
        $dthisstok = array(
            'noref' => $key->DOANo,
            'PdANo' => $key->PdANo,
            'PdSeri' => $key->PdSeri,
            'GdANo' =>$key->GdANo,
            'seq' => $key->DDOSeq,
            'in' => 0,
            'out' => $key->DDOQty,
            'tanggal' => $key->DOTglBk, 
            'lastupdate' => date('Y-m-d H:i'),
            'lastuser' => $this->session->userdata("user_id"),
            'ket' => "BK",
        );
        $jnstr = "BK SISTEM LAMA";
        $this->in_hisstok_bk($jnstr,$dthisstok);
        $dbold->query("UPDATE detdo SET sync_ref='".$key->DOANo."'  where DOANo='".$key->DOANo."' ");
    }
    $his = array(
        'waktu' => date('Y-m-d H:i:s'),
        'ket' => "AUTO BK SISTEM LAMA",
    );
    $this->db->insert("his_cronjob", $his);
}
function in_hisstok($jnstr = "",$data)
{
    if ($data['in']!=0 || $data['out']!=0) {
        $data['jnstr'] = $jnstr;
        $this->db->replace("hisstok_sync",$data);
    }
}

function in_hisstok_bk($jnstr = "",$data)
{
    if ($data['in']!=0 || $data['out']!=0) {
        $data['jnstr'] = $jnstr;
        $this->db->replace("hisstok_bk",$data);
    }
}

}