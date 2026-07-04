<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class PostDash extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
    }

    //load dashboard data
    public function loadDashboardData()
    {
        $a = $this->db->query("SELECT COUNT(*) jml FROM trso WHERE SOTgl=DATE_FORMAT(NOW(),'%Y%m%d')")->row();
        $b = $this->db->query("SELECT IFNULL(SUM(BSORp-BSOKbl),0) jmlhrini FROM byrso WHERE BSOTgl=DATE_FORMAT(NOW(),'%Y%m%d')")->row();
        $c = $this->db->query("SELECT IFNULL(SUM(BSORp-BSOKbl),0) jmlkmrin FROM byrso WHERE BSOTgl=DATE_FORMAT(DATE_SUB(NOW(), INTERVAL 1 DAY),'%Y%m%d')")->row();
        $d = $this->db->query("SELECT c.PdNm,COUNT(b.PdANo) jml FROM trso a
            LEFT JOIN detso b on a.SOANo=b.SOANo
            LEFT JOIN msprod c on c.PdANo=b.PdANo
            WHERE a.SOTgl=DATE_FORMAT(NOW(),'%Y%m%d')
            and c.PdJasa='N'
            GROUP BY a.SOANo
            ORDER BY jml DESC
            LIMIT 1")->row();
        $e = $this->db->query("SELECT c.PdNm,COUNT(b.PdANo) jml FROM trso a
            LEFT JOIN detso b on a.SOANo=b.SOANo
            LEFT JOIN msprod c on c.PdANo=b.PdANo
            WHERE a.SOTgl=DATE_FORMAT(DATE_SUB(NOW(), INTERVAL 1 DAY),'%Y%m%d')
            and c.PdJasa='N'
            GROUP BY a.SOANo
            ORDER BY jml DESC
            LIMIT 1")->row();
        $f = $this->db->query("SELECT a.SOANo,COUNT(a.CsANo) jml FROM trso a
            WHERE a.SOTgl=DATE_FORMAT(NOW(),'%Y%m%d')
            AND a.CsANo!='0000437'")->row();
        $g = $this->db->query("SELECT a.SOANo,COUNT(a.CsANo) jml FROM trso a
            WHERE a.SOTgl=DATE_FORMAT(NOW(),'%Y%m%d')
            AND a.CsANo='0000437'")->row();
        $h = $this->db->query("SELECT COUNT(*) jml FROM mscust WHERE CsTglJoinMb = DATE_FORMAT(NOW(),'%Y%m%d')")->row();
        $data = array(
            'totbyr_kemarin' => isset($c->jmlkmrin)? $c->jmlkmrin:"", 
            'totbyr_hariini' => isset($b->jmlhrini)? $b->jmlhrini:"", 
            'jmltr'          => isset($a->jml)? $a->jml:"", 
            'larisjml'       => isset($d->jml)? $d->jml:"", 
            'laris'          => isset($d->PdNm)? $d->PdNm:"", 
            'larisjmlkmrn'   => isset($e->jml)? $e->jml:"", 
            'lariskmrn'      => isset($e->PdNm)? $e->PdNm:"", 
            'umum'           => isset($g->jml)? $g->jml:"", 
            'member'         => isset($f->jml)? $f->jml:"", 
            'newmember'      => isset($h->jml)? $h->jml:"", 
            'ktg'            => $this->db->query("SELECT KtgANo, KtgNm FROM msktgprod WHERE KtgLock!='Y' ORDER BY KtgANo ASC")->result()
        );
        $this->curlPostRequest($data);
        
        //var_dump($data);
    }

    //put data api to deploy on mobile dashboard_qhomepro apps
    public function curlPostRequest($loadData)
    {
        $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => 'https://supplier.qhomemart.com/apisupplier/update_data_dashboard/1',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => '',
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 0,
          CURLOPT_FOLLOWLOCATION => true,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => $loadData,
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        echo $response;
    }

}