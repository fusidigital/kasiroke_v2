<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class final_model extends CI_Model
{

    function __construct()
    {
        parent::__construct();
        $this->db->_protect_identifiers=false;
    }
    function total_record($key = NULL, $param=NULL) {
        $kondisi = " AND ";
        if(isset($param['input1']) && $param['input1']!="") {
            $kondisi .= "a.SOTgl <= '".tgl_convert($param['input2'])."' AND ";
        }
        if(isset($param['select1']) && $param['select1']!="") {
            $kondisi .= "a.SOTipe='".$param['select1']."' AND ";
        }
        $kondisi .= " TRUE ";
        $sj="";
        if(isset($param['select2']) && $param['select2']!="") {
            if ($param['select2']=="YA") {
                $sj = "and sj!='BLM ADA SJ'";
            }else{
                $sj = "and sj='BLM ADA SJ'";
            }
        }
        $q = $this->db->query("SELECT a.*, MAX(b.bsotgl) tgllns FROM (
            SELECT a.SOValue,a.SOTotByr,a.SOTipe,a.SOANo,a.SOTgl,a.CsANo,a.SOCsNm, SUM(b.DSOQty) soqty, SUM(DSOQtyKrm) qtykrm, SUM(DDOQty) qtydo, MIN(e.DOTglBK) tglbk, IF(d.so_sj IS NULL,'BLM ADA SJ',d.sjano) sj
            FROM trso a
            LEFT JOIN detso b ON a.SOANo=b.SOANo
            LEFT JOIN mssales s ON s.SaANo=a.SOSales
            LEFT JOIN mscust c ON c.CsANo=a.CsANo
            LEFT JOIN (SELECT LEFT(a.DSJRefNo,15) so_sj, GROUP_CONCAT(DISTINCT CONCAT('<a target=\"_blank\" href=\"','".site_url('surat_jalan?q=')."',a.SJANo,'\">',a.SJANo,'</a>')) sjano
                FROM detsj a
                GROUP BY LEFT(a.DSJRefNo,15)) d ON d.so_sj=a.SOANo
                INNER JOIN trdo e ON a.SOANo=LEFT(e.DOANo,15) AND e.DOTglBK!='' AND e.DOTglBK between '".tgl_convert($param['input1'])."' and '".tgl_convert($param['input2'])."'
                INNER JOIN detdo f ON e.DOANo=f.DOANo AND b.DSOSeq=f.DDOSeq
                WHERE a.sotglfnlz='' AND a.SOValue<=a.SOTotByr
                $kondisi
                GROUP BY a.SOANo
                HAVING qtydo>=soqty) a
                INNER JOIN byrso b ON LEFT(b.bsoano,15)=a.soano
                GROUP BY a.SOANo
                HAVING tgllns<=tglbk
                $sj");

            return $q->num_rows();
        }
        function get_limit_data($limit, $start = 0, $key = NULL, $param=NULL, $order = "DESC") {
            $kondisi = " AND ";
            if(isset($param['input1']) && $param['input1']!="") {
                $kondisi .= "a.SOTgl <= '".tgl_convert($param['input2'])."' AND ";
            }
            if(isset($param['select1']) && $param['select1']!="") {
                $kondisi .= "a.SOTipe='".$param['select1']."' AND ";
            }
            $kondisi .= " TRUE ";
            $sj="";
            if(isset($param['select2']) && $param['select2']!="") {
                if ($param['select2']=="YA") {
                    $sj = "and sj!='BLM ADA SJ'";
                }else{
                    $sj = "and sj='BLM ADA SJ'";
                }
            }
            $query="SELECT a.*, MAX(b.bsotgl) tgllns FROM (
                SELECT a.SOValue,a.SOTotByr,a.SOTipe,a.SOANo,a.SOTgl,a.CsANo,a.SOCsNm, SUM(b.DSOQty) soqty, SUM(DSOQtyKrm) qtykrm, SUM(DDOQty) qtydo, MIN(e.DOTglBK) tglbk, IF(d.so_sj IS NULL,'BLM ADA SJ',d.sjano) sj
                FROM trso a
                LEFT JOIN detso b ON a.SOANo=b.SOANo
                LEFT JOIN mssales s ON s.SaANo=a.SOSales
                LEFT JOIN mscust c ON c.CsANo=a.CsANo
                LEFT JOIN (SELECT LEFT(a.DSJRefNo,15) so_sj, GROUP_CONCAT(DISTINCT CONCAT('<a target=\"_blank\" href=\"','".site_url('surat_jalan?q=')."',a.SJANo,'\">',a.SJANo,'</a>')) sjano
                    FROM detsj a
                    GROUP BY LEFT(a.DSJRefNo,15)) d ON d.so_sj=a.SOANo
                    INNER JOIN trdo e ON a.SOANo=LEFT(e.DOANo,15) AND e.DOTglBK!='' AND e.DOTglBK between '".tgl_convert($param['input1'])."' and '".tgl_convert($param['input2'])."'
                    INNER JOIN detdo f ON e.DOANo=f.DOANo AND b.DSOSeq=f.DDOSeq
                    WHERE a.sotglfnlz='' AND a.SOValue<=a.SOTotByr
                    $kondisi
                    GROUP BY a.SOANo
                    HAVING qtydo>=soqty) a
                    INNER JOIN byrso b ON LEFT(b.bsoano,15)=a.soano
                    GROUP BY a.SOANo
                    HAVING tgllns<=tglbk
                    $sj
                    ORDER BY a.SOANo DESC
                    limit $start, $limit";
                    $q = $this->db->query($query);

                    return $q->result();
                }

            }
