<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Perawatan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('perawatan_model','Log_model'));
        $this->load->library('form_validation');
    }

    public function index($act ='', $id ='') {
        if(cek_akses('lps')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'perawatan/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'perawatan_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );

        $this->load->view('template');
        $this->load->view('perawatan/perawatan_home', $data);
        $this->load->view('footer');
    }

    public function hitung_ulang_gm() {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $data = $this->db->query("SELECT * FROM (
                (SELECT round(SUM(penggunaan)) penggunaan,gino,GiUsed FROM
                (SELECT SUM(a.BSORp) penggunaan,b.GiNo,b.GiUsed FROM byrso a 
                INNER JOIN trgiro b ON a.BSORefNo=b.GiNo
                WHERE a.TBANo='0006'
                and b.GiJns='M'
                GROUP BY GiNo
                UNION ALL
                SELECT SUM(a.DJmSaldoD) penggunaan,g.gino,g.GiUsed FROM trjuman b 
                LEFT JOIN detjuman a ON a.JmANo=b.JmANo
                INNER JOIN trgiro g ON b.JmRef=g.GiNo
                and g.GiJns='M'
                GROUP BY a.JmANo) a
                GROUP BY GiNo)
                ) a
                WHERE penggunaan<>GiUsed");
            foreach ($data->result() as $row) {
                if ($row->gino!="") {
                    $tr = array(
                        'GiUsed' => $row->penggunaan,
                    );
                    $q = $this->db->where('GiNo', $row->gino);
                    $q = $this->db->update("trgiro", $tr);
                }
            }
        }
    }
    public function hitung_ulang_gk() {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $data = $this->db->query("SELECT * FROM (
                (SELECT round(SUM(penggunaan)) penggunaan,gino,GiUsed,GiRp FROM
                (SELECT SUM(a.BKBRp) penggunaan,b.GiNo,b.GiUsed,b.GiRp FROM byrkb a
                INNER JOIN trgiro b ON a.BKBRefNo=b.GiNo
                WHERE b.GiJns='K'
                GROUP BY a.BKBRefNo
                UNION ALL
                SELECT SUM(a.DJmSaldoD) penggunaan,g.GiNo,g.GiUsed,g.GiRp FROM trjuman b 
                LEFT JOIN detjuman a ON a.JmANo=b.JmANo
                INNER JOIN trgiro g ON b.JmRef=g.GiNo
                and g.GiJns='K'
                GROUP BY a.JmANo) a
                GROUP BY GiNo)
                ) a
                WHERE (penggunaan<>GiUsed OR GiUsed<>GiRp)");
            foreach ($data->result() as $row) {
                if ($row->gino!="") {
                    $tr = array(
                        'GiUsed' => $row->penggunaan,
                        'GiRp' => $row->penggunaan,
                    );
                    $this->db->where('GiNo', $row->gino);
                    $this->db->update("trgiro", $tr);
                }
            }
        }
    }
    public function hitung_ulang_tm() {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {

            $data = $this->db->query("SELECT * FROM (
                (SELECT round(SUM(penggunaan)) penggunaan,TfANo,TfUsed FROM
                (SELECT SUM(a.BSORp) penggunaan,b.TfANo,b.TfUsed FROM byrso a 
                INNER JOIN trtransfer  b ON a.BSORefNo=b.TfANo
                WHERE b.TfJns='M'
                GROUP BY TfANo
                UNION ALL
                SELECT SUM(a.DJmSaldoD) penggunaan,g.TfANo,g.TfUsed FROM trjuman b 
                LEFT JOIN detjuman a ON a.JmANo=b.JmANo
                INNER JOIN trtransfer  g ON b.JmRef=g.TfANo
                and g.TfJns='M'
                GROUP BY a.JmANo) a
                GROUP BY TfANo)
                ) a
                WHERE penggunaan<>TfUsed");
            foreach ($data->result() as $row) {
                $tr = array(
                    'TfUsed'    => $row->penggunaan,
                );
                if ($row->TfANo!="") {
                    $this->db->where('TfANo', $row->TfANo);
                    $this->db->update("trtransfer", $tr);
                }
            }
        }
    }

    function trim_seri()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } 
        $cek = $this->db->query("UPDATE detbkrefrb SET PdSeri='' WHERE PdSeri IS NULL;
            UPDATE detbmrefpo SET PdSeri='' WHERE PdSeri IS NULL;
            UPDATE detbook SET PdSeri='' WHERE PdSeri IS NULL;
            UPDATE detdo SET PdSeri='' WHERE PdSeri IS NULL;
            UPDATE detmutasi SET PdSeri='' WHERE PdSeri IS NULL;
            UPDATE detpenystok SET PdSeri='' WHERE PdSeri IS NULL;
            UPDATE detpo SET PdSeri='' WHERE PdSeri IS NULL;
            UPDATE detporefso SET PdSeri='' WHERE PdSeri IS NULL;
            UPDATE detretb SET PdSeri='' WHERE PdSeri IS NULL;
            UPDATE detretj SET PdSeri='' WHERE PdSeri IS NULL;
            UPDATE detrjtr SET PdSeri='' WHERE PdSeri IS NULL;
            UPDATE detsj SET PdSeri='' WHERE PdSeri IS NULL;
            UPDATE detso SET PdSeri='' WHERE PdSeri IS NULL;
            UPDATE detsq SET PdSeri='' WHERE PdSeri IS NULL;
            UPDATE trstok SET PdSeri='' WHERE PdSeri IS NULL;
            UPDATE trubahseri SET PdSeri1='' WHERE PdSeri1 IS NULL;
            UPDATE trubahseri SET PdSeri2='' WHERE PdSeri2 IS NULL;

            UPDATE detbkrefrb SET PdSeri=TRIM(CHAR(9) FROM TRIM(PdSeri));
            UPDATE detbmrefpo SET PdSeri=TRIM(CHAR(9) FROM TRIM(PdSeri));
            UPDATE detbook SET PdSeri=TRIM(CHAR(9) FROM TRIM(PdSeri));
            UPDATE detdo SET PdSeri=TRIM(CHAR(9) FROM TRIM(PdSeri));
            UPDATE detmutasi SET PdSeri=TRIM(CHAR(9) FROM TRIM(PdSeri));
            UPDATE detpenystok SET PdSeri=TRIM(CHAR(9) FROM TRIM(PdSeri));
            UPDATE detpo SET PdSeri=TRIM(CHAR(9) FROM TRIM(PdSeri));
            UPDATE detporefso SET PdSeri=TRIM(CHAR(9) FROM TRIM(PdSeri));
            UPDATE detretb SET PdSeri=TRIM(CHAR(9) FROM TRIM(PdSeri));
            UPDATE detretj SET PdSeri=TRIM(CHAR(9) FROM TRIM(PdSeri));
            UPDATE detrjtr SET PdSeri=TRIM(CHAR(9) FROM TRIM(PdSeri));
            UPDATE detsj SET PdSeri=TRIM(CHAR(9) FROM TRIM(PdSeri));
            UPDATE detso SET PdSeri=TRIM(CHAR(9) FROM TRIM(PdSeri));
            UPDATE detsq SET PdSeri=TRIM(CHAR(9) FROM TRIM(PdSeri));
            UPDATE trubahseri SET PdSeri1=TRIM(CHAR(9) FROM TRIM(PdSeri1));
            UPDATE trubahseri SET PdSeri2=TRIM(CHAR(9) FROM TRIM(PdSeri2));
            UPDATE trstok_2018 SET PdSeri=TRIM(CHAR(9) FROM TRIM(PdSeri));");
    }

    public function hitung_ulang_tk() {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {

            $data = $this->db->query("SELECT * FROM (
                (SELECT round(SUM(penggunaan)) penggunaan,tfano,TfRp FROM
                (SELECT SUM(a.BKBRp) penggunaan,b.TfANo,b.TfRp FROM byrkb a 
                INNER JOIN trtransfer b ON a.BKBRefNo=b.TfANo
                WHERE b.TfJns='K'
                GROUP BY tfano
                UNION ALL
                SELECT SUM(a.DJmSaldoD) penggunaan,g.TfANo,g.TfRp FROM trjuman b 
                LEFT JOIN detjuman a ON a.JmANo=b.JmANo
                INNER JOIN trtransfer g ON b.JmRef=g.TfANo
                and g.TfJns='K'
                GROUP BY a.JmANo) a
                GROUP BY TfANo)
                ) a
                WHERE penggunaan<>TfRp");
            foreach ($data->result() as $row) {
                $tr = array(
                    'TfUsed'    => $row->penggunaan,
                );
                if ($row->TfANo!="") {
                    $this->db->where('TfANo', $row->TfANo);
                    $this->db->update("trtransfer", $tr);
                }
            }
        }
    }
    // qty retur beli
    public function hitung_ulang_rb() {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $this->db->query("UPDATE detretb a 
                LEFT JOIN (SELECT DBKSeq,LEFT(BKANo,15) BKANo,SUM(DBKQty) DBKQty,PdANo FROM detbkrefrb GROUP BY LEFT(BKANo,15),PdANo,DBKSeq) b 
                ON a.RBANo=b.BKANo AND a.PdANo=b.PdANo AND a.DRBSeq=b.DBKSeq
                SET a.DRBQtyBK=b.DBKQty
                WHERE a.DRBQtyBK>a.DRBQty");
        }
    }
    // qty so
    public function hitung_ulang_so() {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $this->db->query("UPDATE detso a
                LEFT JOIN (SELECT * FROM (
    SELECT LEFT(DOANo,15) DOANo,SUM(DDOQty) DDOQty,PdANo,DDOSeq FROM detdo GROUP BY LEFT(DOANo,15),PdANo,DDOSeq
    UNION ALL
    SELECT LEFT(psano,15) DOANo,SUM(dpoqty) DDOQty,PdANo,DpSSeq FROM detporefso GROUP BY LEFT(DOANo,15),PdANo,DpSSeq
) a GROUP BY DOANo,PdANo,DDOSeq) b 
                ON b.DOANo=a.SOANo AND a.PdANo=b.PdANo AND a.DSOSeq=b.DDOSeq
                SET a.DSOQtyKrm=b.DDOQty
                WHERE a.DSOQtyKrm>b.DDOQty");
        }
    }
    // qty po
    public function hitung_ulang_po() {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $this->db->query("UPDATE detpo a LEFT JOIN 
                (SELECT LEFT(BMANo,15) BMANo,SUM(DBMQty) DBMQty,PdANo,DBMSeq FROM detbmrefpo GROUP BY LEFT(BMANo,15),PdANo,DBMSeq) b 
                ON b.BMANo=a.POANo AND a.PdANo=b.PdANo AND a.DPOSeq=b.DBMSeq
                SET a.DPOQtyBM=b.DBMQty
                WHERE b.DBMQty<>a.DPOQtyBm and a.DPOQty>=b.DBMQty");
        }
    }
        // pembayaran SO
    public function hitung_ulang_byrso() {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $this->db->query("UPDATE trso a
                LEFT JOIN (SELECT LEFT(BSOANo,15) BSOANo,ROUND(SUM(BSORp)-SUM(BSOKbl),2) BSORp FROM byrso GROUP BY LEFT(BSOANo,15)) b ON a.SOANo=b.BSOANo
                SET a.SOTotByr=b.BSORp
                WHERE a.SOTotByr<>b.BSORp");
        }
    }
    public function hitung_ulang_booking() {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            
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
        }
    }
    public function hitung_ulang_seqso(){
        $cek = $this->db->query("SELECT a.*, b.PdANo FROM 
            (SELECT a.SOANo, count(*) seq, a.DSOSeq FROM detso a
            LEFT JOIN trso b ON a.SOANo=b.SOANo
            GROUP BY a.SOANo, a.DSOSeq
            having seq>1) a
            LEFT JOIN detso b ON a.SOANo=b.SOANo AND a.DSOSeq=b.DSOSeq
            ORDER BY a.SOANo, a.DSOSeq");
        $tmp = ""; $i=0;
        foreach ($cek->result() as $row) {
            if ($tmp!=$row->DSOSeq) {
                $i=0;
                $tmp = $row->DSOSeq;
            }
            $i++;
            if ($i>1) {
                $qmax = "SELECT IFNULL(MAX(DSOSeq),0)+1 seq FROM detso WHERE SOANo='".$row->SOANo."'";
                $rmax = $this->db->query($qmax)->row();
                $upseq = "UPDATE detso SET DSOSeq='".$rmax->seq."' 
                WHERE SOANo='".$row->SOANo."' 
                AND PdANo='".$row->PdANo."'
                AND DSOSeq='".$row->DSOSeq."'";
                $this->db->query($upseq);
                $updo = "UPDATE detdo SET DDOSeq='".$rmax->seq."' 
                WHERE LEFT(DOANo,15)='".$row->SOANo."' 
                AND PdANo='".$row->PdANo."'
                AND DDOSeq='".$row->DSOSeq."'";
                $this->db->query($updo);
                $upposo = "UPDATE detporefso SET DPSSeq='".$rmax->seq."' 
                WHERE LEFT(PSANo,15)='".$row->SOANo."' 
                AND PdANo='".$row->PdANo."'
                AND DPSSeq='".$row->DSOSeq."'";
                $this->db->query($upposo);
            }
        }
    }
    public function hitung_stok() {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $this->db->query("UPDATE trstok s
                INNER JOIN 
                (SELECT  b.PdANo, b.PdSeri, '0000' GdANo, 0 QtyAwal, SUM(b.DBoQty-b.DBoQtyLepas) QtyUpdate, c.QtyUpdate stok FROM trbook a
                LEFT JOIN detbook b ON a.BoANo=b.BoANo
                LEFT JOIN trstok c ON c.PdANo=b.PdANo AND c.PdSeri=b.PdSeri AND c.GdANo='0000'
                GROUP BY b.PdANo, b.PdSeri
                HAVING QtyUpdate!=stok) a
                ON s.PdANo=a.PdANo AND s.PdSeri=a.PdSeri AND s.GdANo='0000'
                SET s.QtyUpdate=a.QtyUpdate");
        }
    }

    public function hitung_ulang() {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $tipe = $this->input->post("tipe");
            if ($tipe=="TM") {
                $this->hitung_ulang_tm();
            }elseif ($tipe=="TK") {
                $this->hitung_ulang_tk();
            }elseif ($tipe=="GM") {
                $this->hitung_ulang_gm();
            }elseif ($tipe=="GK") {
                $this->hitung_ulang_gk();
            }elseif ($tipe=="RB") {
                $this->hitung_ulang_rb();
            }elseif ($tipe=="SO") {
                $this->hitung_ulang_so();
            }elseif ($tipe=="PO") {
                $this->hitung_ulang_po();
            }elseif ($tipe=="BYRSO") {
                $this->hitung_ulang_byrso();
            }elseif ($tipe=="BO") {
                $this->hitung_ulang_booking();
            }elseif ($tipe=="SEQ"){
                $this->hitung_ulang_seqso();
            }elseif ($tipe=="STOK"){
                $this->hitung_stok();
            }elseif ($tipe=="SERI"){
                $this->trim_seri();
            }
        }
    }


}

