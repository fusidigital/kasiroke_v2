<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Pajangan_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
    }

    function count_pj_pajangan($q = '', $param = NULL)
    {
        $kondisi = "";
        if (isset($param['select1']) && isset($param['select2'])) {
            $kondisi = "AND LEFT(a.SOTgl,6) = '".$param['select2'].$param['select1']."'";
        }
        if (isset($param['select3']) && $param['select3']=='ya') {
            $dt = $this->db->query("SELECT count(*) jml FROM admin_aa.trso a WHERE a.SOTglFnlz!='' $kondisi AND (a.SOANo LIKE '%$q%' OR a.ref LIKE '%$q%')")->row();
        } else {
            $dt = $this->db->query("SELECT count(*) jml FROM admin_kasirbj.trso a WHERE a.SOTglFnlz!='' $kondisi AND a.SOANo LIKE '%$q%'")->row();
        }
        return $dt->jml;
    }

    function limit_pj_pajangan($limit, $start = 0, $q = '', $param = NULL){
        $kondisi = ""; 
        if (isset($param['select1']) && isset($param['select2'])) {
            $kondisi = "AND LEFT(a.SOTgl,6) = '".$param['select2'].$param['select1']."'";
        }
        if (isset($param['select3']) && $param['select3']!='all') {
            $kondisi .= "AND IF(ISNULL(b.SOANo),'tidak','ya')='".$param['select3']."'";
        }
        return $this->db->query("
        	SELECT e.UsrNm,IF(ISNULL(b.SOANo),'N','Y') sts_pajangan,a.SOANo, a.SOTgl, a.SOKet,
			a.SOTglFnlz, a.SOPOS, a.SOTipe, a.CsANo, d.CsNm, a.SOSales, c.SaNm, a.SOValue, a.SOTotByr, b.SOANo so_pjk
			FROM admin_kasirbj.trso a
			LEFT JOIN admin_aa.trso b ON a.SOANo=b.ref
			LEFT JOIN admin_kasirbj.mssales c ON c.SaANo=a.SOSales
			LEFT JOIN admin_kasirbj.mscust d ON d.CsANo=a.CsANo
			LEFT JOIN admin_aa.msuserid e ON b.SOLsUsr=e.UsrANo
			WHERE a.SOTglFnlz!='' $kondisi  AND (a.SOANo LIKE '%$q%' OR b.ref LIKE '%$q%')
			ORDER BY a.SOANo DESC 
            LIMIT $start, $limit
        ")->result();
    }

    function prosentasi_pajangan($periode)
    {
        return $this->db->query("
            SELECT c.AcPKd, c.AcPNm, e.AcSDK, ROUND(SUM(IFNULL(a.BSORp,0)),2) total, ROUND(SUM(IFNULL(g.BSORp,0)),2) pajak,
            ROUND(SUM(IFNULL(g.BSORp,0))/SUM(IFNULL(a.BSORp,0))*100,2) persen
            FROM admin_kasirbj.byrso a
            INNER JOIN admin_kasirbj.mstpbyr b ON a.TBANo=b.TBANo
            INNER JOIN admin_kasirbj.msaccper c ON b.AcPKd=c.AcPKd
            INNER JOIN admin_kasirbj.trso d ON LEFT(a.BSOANo,15)=d.SOANo
            INNER JOIN admin_kasirbj.msaccsub e ON e.AcSKd=LEFT(c.AcPKd,5)
            LEFT JOIN admin_aa.trso f ON d.SOANo=f.ref
            LEFT JOIN admin_aa.byrso g ON LEFT(g.BSOANo,15)=f.SOANo
            WHERE LEFT(d.SOTgl,6)='$periode'
            GROUP BY c.AcPKd
            ")->result();
    }
}