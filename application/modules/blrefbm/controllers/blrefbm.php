<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class Blrefbm extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Blrefbm_model', 'Log_model'));
        $this->load->library('form_validation');
        cek_session();
    }

    public function save_item_detbl()
    {
        $BLANo   = $this->input->post('BLANo');
        $last = $this->db->select('MAX(DBLSeq) as seq')
        ->where('BLANo', $BLANo)
        ->get('detbl')
        ->row();

        $seq = ($last && $last->seq) ? $last->seq + 1 : 1;
        $this->db->trans_start();
        $data = [
            'BLANo'     => $BLANo,
            'DBLSeq'    => $seq,
            'PdANo'     => $this->input->post('PdANo'),
            'PdSeri'    => $this->input->post('PdSeri'),
            'DBLQty'    => $this->input->post('DBLQty'),
            'DBLHarga'  => $this->input->post('DBLHarga'),
            'DBLTotNet' => $this->input->post('DBLTotNet'),
            'DBLFaktur' => $this->input->post('DBLFaktur'),
            'DBLTotAdj' => 0,
            'DBLDPP'    => $this->input->post('DBLHarga'),
        ];
        $this->db->insert('detbl', $data);

        $this->db->insert('detbmrefpo', [
           'BMANo'     => $BLANo,
           'DBMSeq'    => $seq,
           'PdANo'     => $this->input->post('PdANo'),
           'PdSeri'    => $this->input->post('PdSeri'),
           'DBMQty'    => $this->input->post('DBLQty'),
       ]);

        $detpo = array(
            'POANo' => $this->input->post('POANo'),
            'DPOSeq' => $seq,
            'PdANo'     => $this->input->post('PdANo'),
            'PdSeri'    => $this->input->post('PdSeri'),
            'DPOPs1' => "0",
            'DPOPs2' => "0",
            'DPOPs3' =>  "0",
            'DPORp' =>  "0",
            'DPOHrgSatNet' => convert_rupiah($this->input->post('DBLHarga')),
            'DPODPP' => convert_rupiah($this->input->post('DBLHarga')),
            'DPOQty' => $this->input->post('DBLQty'),
            'DPOQtyBM' => $this->input->post('DBLQty'),
        );
        $this->db->insert('detpo', $detpo);


        $this->db->trans_complete();
        $status = $this->db->trans_status();
        echo json_encode(['status' => $status]);
    }

    public function get_produk_detail() {
        $PdANo = $this->input->post('PdANo');
        $BLANo = $this->input->post('BLANo');
        $DBLSeq = $this->input->post('DBLSeq');

        $row = $this->db->select('d.PdANo, d.DBLHarga,d.DBLQty,d.DBLSeq')
        ->from('detbl d')
        ->where('d.PdANo', $PdANo)
        ->where('d.BLANo', $BLANo)
        ->where('d.DBLSeq', $DBLSeq)
        ->get()->row();
        if($row){
            echo json_encode(['status'=>true,'data'=>$row]);
        } else {
            echo json_encode(['status'=>false]);
        }
    }

    public function update_item_bl()
    {
        $poano = $this->input->post('poano');
        $blano = $this->input->post('blano');
        $GdANo = $this->input->post('GdANo');
        $PdANo   = $this->input->post('PdANo');
        $DBLQty   = $this->input->post('DBLQty');
        $DBLQty_old   = $this->input->post('DBLQty_old');
        $DBLSeq   = $this->input->post('DBLSeq');
        $pdseri   = $this->input->post('seri');

        $this->db->trans_start();

        $this->db->set('QtyUpdate', 'QtyUpdate - ' . (int)$DBLQty_old, false);
        $this->db->where('PdANo', $PdANo);
        $this->db->where('GDANo', $GdANo);
        $this->db->where('PdSeri', $pdseri);
        $this->db->update('trstok');

        $this->db->set('QtyUpdate', 'QtyUpdate + ' . (int)$DBLQty, false);
        $this->db->where('PdANo', $PdANo);
        $this->db->where('GDANo', $GdANo);
        $this->db->where('PdSeri', $pdseri);
        $this->db->update('trstok');

        $this->db->where('POANo', $poano);
        $this->db->where('PdANo', $PdANo);
        $this->db->where('DPOSeq', $DBLSeq);

        $this->db->update('detpo', [
            'DPOQty' => $DBLQty,
            'DPOQtyBM' => $DBLQty,
        ]);

        $this->db->where('PdANo', $PdANo);
        $this->db->where('BLANo', $blano);
        $this->db->where('DBLSeq', $DBLSeq);
        $this->db->update('detbl', [
            'DBLQty' => $DBLQty,
        ]);

        $this->db->where('PdANo', $PdANo);
        $this->db->where('BMANo', $blano);
        $this->db->where('DBMSeq', $DBLSeq);
        $update2 = $this->db->update('detbmrefpo', [
            'DBMQty' => $DBLQty,
        ]);

        $this->db->trans_complete();
        $status = $this->db->trans_status();
        echo json_encode(['status' => $status]);

    }

    public function update_harga_po()
    {
        $poano = $this->input->post('poano');
        $blano = $this->input->post('blano');
        $harga = $this->input->post('harga');
        $PdANo   = $this->input->post('PdANo');
        $DBLQty   = $this->input->post('DBLQty');
        $DBLSeq   = $this->input->post('DBLSeq');

    // update tabel detpo
        $this->db->where('POANo', $poano);
        $this->db->where('PdANo', $PdANo);
        $this->db->where('DPOSeq', $DBLSeq);
        $update1 = $this->db->update('detpo', [
            'DPOHrgSatNet' => str_replace(",", "", $harga),
        ]);

    // update tabel detbl
        $this->db->where('PdANo', $PdANo);
        $this->db->where('BLANo', $blano);
        $this->db->where('DBLSeq', $DBLSeq);
        $update2 = $this->db->update('detbl', [
            'DBLHarga' => str_replace(",", "", $harga),
            'DBLDPP' => str_replace(",", "", $harga),
            'DBLTotNet' => str_replace(",", "",($harga*$DBLQty)),
        ]);

        $status = $update1 && $update2;
        echo json_encode(['status' => $status]);
    }


    public function index($act = null, $id = null)
    {
        if (cek_akses('bl') != '1') {
            redirect('home', 'refresh');
        };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url() . 'blrefbm/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'           => $act, //action
            'id_sct'        => $id, //
            'bl_data'       => NULL,
            'q'             => NULL,
            'pagination'    => $this->ajax_pagination->create_script(),
            'start'         => NULL,
            'total_rows'    => NULL,
        );

        $this->load->view('template');
        $this->load->view('blrefbm/trbl_list', $data);
        $this->load->view('footer');
    }

    public function search($pg = 0)
    {
        $this->load->library('Ajax_pagination');
        $this->perPage = 20;
        $page = $this->input->post('page');

        if (!$page) {
            $start = $pg;
        } else {
            $start = $page;
        }

        $q = $this->input->post('keyword');
        $field = $this->input->post('name');
        $value = $this->input->post('value');
        $param = array($field[0] => $value[0]);

        for ($i = 0; $i < count($field); $i++) {
            $param[$field[$i]] = $value[$i];
        }

        //total rows count
        $totalRec = 20;

        if ($this->input->post('limit') == "true") {
            $start = 0;
            if ($totalRec > $this->perPage) {
                $totalRec = $this->perPage;
            }
        } else {
            $totalRec = $this->Blrefbm_model->total_rows($q, $param);
        }

        $order = "ASC";
        if ($this->input->post('desc') == "true") {
            $order = "DESC";
        }

        $sj = $this->Blrefbm_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        //echo $this->db->last_query();
        //pagination configuration

        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url() . 'blrefbm/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);

        //get the posts data
        $data = array(
            'bl_data' => $sj,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('blrefbm/ajax', $data, FALSE);
    }

    // Controller mengambil data dari tabel trjuoto dan detjuoto
    public function getDataJurnal()
    {
        $kode = $this->input->post("blano");
        $data = $this->db->query("SELECT AcPNm as Akun, 
            DJoSaldoD as Debit, 
            DJoSaldoK as Kredit 
            FROM trjuoto a
            JOIN detjuoto b ON a.JoANo = b.JoANo
            JOIN msaccper c ON b.AcPKd = c.AcPKd
            where a.JoANo='$kode'")->result();

        // Mengirim data sebagai respons JSON
        echo json_encode($data);
    }

    public function expired()
    {
        $this->index('expired');
    }

    // po ref so

    private function modal_cari_bm($url = '')
    {
        $this->load->library('Ajax_pagination');
        //pagination configuration
        $config['target']      = '#tbl_data_bm';
        $config['keyword']     = '#keyword_bm';
        $config['link_func']   = 'getData_bm';
        $config['base_url']    = base_url() . $url;
        $this->ajax_pagination->initialize($config);
        //get the posts data
        $data = array(
            'data'  => NULL,
            'q'         => NULL,
            'pagination' => NULL,
            'total_rows' => NULL,
            'start'     => NULL,
            'script' => $this->ajax_pagination->create_script(),
        );
        return $data;
    }
    public function cari_bm($pg = 0)
    {
        $this->load->library('Ajax_pagination');
        $this->perPage = 10;
        $page = $this->input->post('page');
        if (!$page) {
            $start = $pg;
        } else {
            $start = $page;
        }
        $q = $this->input->post('keyword');
        $field = $this->input->post('name');
        $value = $this->input->post('value');
        $param = array($field[0] => $value[0]);
        for ($i = 0; $i < count($field); $i++) {
            $param[$field[$i]] = $value[$i];
        }
        //total rows count
        $totalRec = 10;
        $bm = $this->Blrefbm_model->get_databm($this->perPage, $start, $q, $param);
        //pagination configuration
        $config['target']      = '#tbl_data_bm';
        $config['keyword']     = '#keyword_bm';
        $config['link_func']   = 'getData_bm';
        $config['num_links']   = 3;
        $config['base_url']    = base_url() . 'blrefbm/cari_bm';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        //get the posts data
        $data = array(
            'data' => $bm,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );
        //load the view
        $this->load->view('modal/ajax_bm', $data, FALSE);
    }
    public function create($po = NULL)
    {
        if ($po != "" && !$this->input->is_ajax_request()) {
            $this->index("create", $po);
        } else {
            $POANo = $po != NULL ? str_replace_first("_", "/", $po) : NULL;
            $data2 = $this->modal_cari_bm('blrefbm/cari_bm');
            $data = array(
                'button' => 'Simpan',
                'action' => site_url('blrefbm/create_action'),
                'BLANo' => $POANo,
                'BLJnsRef' => NULL,
                'BLTgl' => date('d/m/Y'),
                'BLKet' => NULL,
                'BLInvoice' => NULL,
                'sts_kb' => NULL,
                'POTgl' => NULL,
                'POKonsi' => NULL,
                'POKet' => null,
                'POANo' => $POANo,
                'BMTgl' => NULL,
                'BMANo' => NULL,
                'BMKet' => NULL,
                'spano' => NULL,
                'spnm' => NULL,
                'GdKd' => NULL,
                'GdNm' => NULL,
                'GdANo' => NULL,
            );
            $this->load->view('blrefbm/trbl_form', $data);
            $this->load->view('modal/modal_cari_bm', $data2);
        }
    }

    function hitung_saldo($tgl)
    {

        $this->db->query("DELETE from posaccper where periode='$tgl'");
        $this->db->query("DELETE from posaccgrp where periode='$tgl'");
        $this->db->query("DELETE from posaccsub where periode='$tgl'");
        $this->db->query("INSERT INTO posaccper (SELECT a.AcPKd,a.AcPNm,b.DJoSeq,'N',IFNULL(SUM(d),0) d,IFNULL(SUM(k),0) k, '$tgl' periode FROM msaccper a
            left join
            (SELECT a.AcPKd,a.DJoSeq,f.AcPNm, a.DJoSaldoD d, a.DJoSaldoK k FROM detjuoto a
                LEFT JOIN trjuoto b ON a.JoANo=b.JoANo
                LEFT JOIN msaccsub d ON d.AcSKd=LEFT(a.AcPKd,5)
                LEFT JOIN msaccgrp e ON e.AcGKd=LEFT(a.AcPKd,2)
                LEFT JOIN msaccper f ON f.AcPKd=a.AcPKd
                WHERE left(b.JoTgl,6)='$tgl'
                UNION ALL
                SELECT a.AcPKd,a.DJmSeq,f.AcPNm, a.DJmSaldoD, a.DJmSaldoK FROM detjuman a
                LEFT JOIN trjuman b ON a.JmANo=b.JmANo
                LEFT JOIN msaccsub d ON d.AcSKd=LEFT(a.AcPKd,5)
                LEFT JOIN msaccgrp e ON e.AcGKd=LEFT(a.AcPKd,2)
                LEFT JOIN msaccper f ON f.AcPKd=a.AcPKd
                WHERE left(b.JmTgl,6)='$tgl'
                ) b on a.AcPKd=b.AcPKd
            GROUP BY a.AcPKd)");
        $this->db->query("INSERT INTO posaccgrp (
            SELECT AcGKd, AcGNm, AcGSeq, AcGNL, AcGDK, AcGLock, '$tgl' periode FROM msaccgrp)");

        $this->db->query("INSERT INTO posaccsub (
            SELECT AcSKd, AcSNm, AcSSeq, AcSDK, AcSLock, '$tgl' periode FROM msaccsub)");
    }

    public function posting_jurnal($BLANo)
    {
        $ppn = '1.11';
        $this->db->query("REPLACE INTO TrJuOto (SELECT a.BLANo joano, a.BLTgl jotgl, CONCAT('Pembelian Putus : ',a.BLANo) joket FROM trbl a
            INNER JOIN detbl b ON a.BLANo=b.BLANo
            WHERE a.BLANo='$BLANo'
            GROUP BY joano
            ORDER BY a.BLANo ASC, a.BLTgl ASC)");

        //insert acp bl putus (D)
        $this->db->query("REPLACE INTO DetJuOto (SELECT a.BLANo joano,
            1 djoseq, '" . get_accjuoto("PD1") . "' accpkd, IF(d.SpPKP='Y', SUM(b.DBLQty*b.DBLHarga)/IF(f.PdPPN='Y',1," . $ppn . "), SUM(b.DBLQty*b.DBLHarga)) djosaldod, 0 djosaldok FROM trbl a
            INNER JOIN detbl b ON a.BLANo=b.BLANo
            INNER JOIN mssupp d ON a.SpANo=d.SpANo
            INNER JOIN msprod f ON f.PdANo=b.PdANo
            WHERE a.BLANo='" . $BLANo . "'
            GROUP BY joano
            ORDER BY a.BLANo ASC, a.BLTgl ASC)");

        //insert acp bl putus PPN MASUKAN (D)
        $this->db->query("REPLACE INTO DetJuOto (SELECT a.BLANo joano,
            2 djoseq, '" . get_accjuoto("PD3") . "' accpkd, SUM(b.DBLQty*b.DBLHarga)-(SUM(b.DBLQty*b.DBLHarga)/IF(f.PdPPN='Y',1," . $ppn . ")) djosaldod, 0 djosaldok FROM trbl a
            INNER JOIN detbl b ON a.BLANo=b.BLANo
            INNER JOIN mssupp d ON a.SpANo=d.SpANo
            INNER JOIN msprod f ON f.PdANo=b.PdANo
            WHERE a.BLANo='" . $BLANo . "' AND d.SpPKP='Y'
            GROUP BY joano
            ORDER BY a.BLANo ASC, a.BLTgl ASC)");

        //insert acp bl putus (K)
        $this->db->query("REPLACE INTO DetJuOto (SELECT a.BLANo joano,
            3 djoseq, '" . get_accjuoto("PK1") . "' accpkd, 0 djosaldod, SUM(b.DBLTotNet) djosaldok FROM trbl a
            INNER JOIN detbl b ON a.BLANo=b.BLANo
            WHERE a.BLANo='" . $BLANo . "'
            GROUP BY joano
            ORDER BY a.BLANo ASC, a.BLTgl ASC)");
    }
    public function create_action()
    {
        $user = $this->session->userdata("user_id");
        $blano = $this->input->post('BLANo');
        $data_bl = array(
            'BLANo'       => $blano,
            'BLJnsRef'    => "B",
            'BLTgl'       => tgl_convert($this->input->post('bl_tgl')),
            'BLKet'       => $this->input->post('BLKet'),
            'BLInvoice'   => $this->input->post('invoice'),
            'SpANo'   => $this->input->post('spano'),
        );
        if ($this->input->post("btn") != "update_faktur") {
            $data['BLLsUpd'] = date("ymdHi");
            $data['BLLsUsr'] = $user;
        }
        $sq = $this->input->post("seq");
        $pd = $this->input->post("pd");
        $qty = $this->input->post("qty");
        $peny = $this->input->post("peny");
        $net = $this->input->post("tot");
        $dpp = $this->input->post("dpp");
        $faktur = $this->input->post('no_faktur');
        if ($blano != "" && $blano != "0") {
            $this->db->query("DELETE FROM detbl WHERE BLANo='$blano'");
        }
        for ($i = 0; $i < count($pd); $i++) {
            $data = array(
                'BLANo'     => $blano,
                'DBLSeq'    => $sq[$i],
                'PdANo'     => $pd[$i],
                'DBLQty'    => $qty[$i],
                'DBLTotAdj' => str_replace(",", "", $peny[$i]),
                'DBLTotNet' => $net[$i],
                'DBLFaktur'  => (isset($faktur[$i]) ? $faktur[$i] : ""),
                'DBLDPP'    => str_replace(",", "", $dpp[$i]),
            );
            $this->db->insert("detbl", $data);
        }
        if ($this->input->post("btn") == "Simpan") {
            $this->db->insert("trbl", $data_bl);
            $this->Log_model->log("CREATE BL REF. PO " . $blano);
            echo "simpan";
        } else {
            $this->db->where('BLANo', $blano);
            $this->db->update("trbl", $data_bl);
            $this->Log_model->log("EDIT BL REF. PO " . $blano);
            echo "edit";
        }
    }

    public function create_fp_action()
    {
        // Ambil data dari AJAX POST
        $BLANo = $this->input->post('BLANo');
        $dblfaktur = $this->input->post('dblfaktur');
        $dpp = $this->input->post('dpp');
        $ppn = $this->input->post('ppn');
        $masa = $this->input->post('masa');
        $tahun_penerbitan = $this->input->post('tahun_penerbitan');
        $masa_pakai = $this->input->post('masa_pakai');
        $tahun_pakai = $this->input->post('tahun_pakai');

        // Validasi
        // Ubah format $BLANo dari yk-PO230901-003-BM01 menjadi yk.PO230901-003-BM01
        $BLANo = preg_replace('/-/', '.', $BLANo, 1); // Mengganti '-' pertama dengan '.'
        $BLANo = preg_replace('/-/', '/', $BLANo, 1); // Mengganti '-' kedua dengan '/'

        // Lakukan pembaruan nilai DBLFaktur di tabel detbl
        $this->db->where('BLANo', $BLANo);
        $this->db->update('detbl', array('DBLFaktur' => $dblfaktur));

        $data_fp = array(
            'DBLFaktur' => $dblfaktur,
            'DPP' => $dpp,
            'PPN' => $ppn,
            'Masa' => $masa,
            'TahunPenerbitan' => $tahun_penerbitan,
            'MasaPakai' => $masa_pakai,
            'TahunPakai' => $tahun_pakai
        );

        // Simpan data ke dalam tabel pajak
        $this->db->insert('detfp', $data_fp);

        // Setelah data berhasil disimpan, Anda bisa mengirim respons ke client
        echo "simpan";
    }

    public function read()
    {
        $id = $this->input->post("BLANo");
        $row = $this->Blrefbm_model->get_by_id($id); //Ref PO
        $data = array(
            'button' => 'Read',
            'BLANo' => isset($row->BLANo) ? $row->BLANo : "",
            'BLJnsRef' => isset($row->BLJnsRef) ? $row->BLJnsRef : "",
            'BLTgl' => isset($row->BLTgl) ? tgl($row->BLTgl) : "",
            'BLKet' => isset($row->BLKet) ? $row->BLKet : "",
            'BLInvoice' => isset($row->BLInvoice) ? $row->BLInvoice : "",
            'sts_kb' => isset($row->sts_kb) ? $row->sts_kb : "",
            'POANo' => isset($row->POANo) ? $row->POANo : "",
            'POTgl' => isset($row->POTgl) ? tgl($row->POTgl) : "",
            'POKonsi' => isset($row->POKonsy) ? $row->POKonsy : "",
            'POKet' => isset($row->POKet) ? $row->POKet : "",
            'spano' => isset($row->SpANo) ? $row->SpANo : "",
            'spnm' => isset($row->SpNm) ? $row->SpNm : "",
            'GdNm' => isset($row->GdNm) ? $row->GdNm : "",
            'GdKd' => isset($row->GdKd) ? $row->GdKd : "",
            'GdANo' => isset($row->GdANo) ? $row->GdANo : "",
            'BMKet' => isset($row->BMKet) ? $row->BMKet : "",
            'BMANo' => isset($row->BMANo) ? $row->BMANo : "",
            'BMTgl' => isset($row->BMTgl) ? $row->BMTgl : "",
        );
        // $this->posting_jurnal($id);
        // $this->hitung_saldo(substr(@$row->BLTgl, 0, 6));
        $this->load->view('blrefbm/trbl_read', $data);
    }
    public function update_faktur($id = "")
    {
        $id = $this->input->post("BLANo");
        $row = $this->Blrefbm_model->get_by_id($id);
        $data = array(
            'button' => 'update_faktur',
            'BLANo' => $row->BLANo,
            'BLJnsRef' => $row->BLJnsRef,
            'BLTgl' => tgl($row->BLTgl),
            'BLKet' => $row->BLKet,
            'BLInvoice' => $row->BLInvoice,
            'sts_kb' => NULL,
            'POANo' => $row->POANo,
            'POTgl' => tgl($row->POTgl),
            'POKonsi' => $row->POKonsy,
            'POKet' => $row->POKet,
            'spano' => $row->SpANo,
            'spnm' => $row->SpNm,
            'BMTgl' => $row->BMTgl,
            'BMANo' => $row->BMANo,
            'BMKet' => $row->BMKet,
            'GdKd' => $row->GdKd,
            'GdNm' => $row->GdNm,
            'GdANo' => $row->GdANo,
        );
        $this->load->view('blrefbm/trbl_faktur', $data);
    }
    public function update($id = "")
    {
        $id = $this->input->post("BLANo");
        $row = $this->Blrefbm_model->get_by_id($id);
        $data = array(
            'button' => 'Update',
            'BLANo' => $row->BLANo,
            'BLJnsRef' => $row->BLJnsRef,
            'BLTgl' => tgl($row->BLTgl),
            'BLKet' => $row->BLKet,
            'BLInvoice' => $row->BLInvoice,
            'sts_kb' => NULL,
            'POANo' => $row->POANo,
            'POTgl' => tgl($row->POTgl),
            'POKonsi' => $row->POKonsy,
            'POKet' => $row->POKet,
            'spano' => $row->SpANo,
            'spnm' => $row->SpNm,
            'BMTgl' => $row->BMTgl,
            'BMANo' => $row->BMANo,
            'BMKet' => $row->BMKet,
            'GdKd' => $row->GdKd,
            'GdNm' => $row->GdNm,
            'GdANo' => $row->GdANo,
        );
        $this->load->view('blrefbm/trbl_form', $data);
    }
    public function delete()
    {
        $id = $this->input->post("BLANo");
        $row1 = $this->Blrefbm_model->get_by_id($id);
        if (count($row1) > 0) {
            $this->Blrefbm_model->delete($id);
            $this->Log_model->log("HAPUS BL Ref BM " . $id . "");
            echo "OK";
        } else {
            echo "notfound";
        }
    }
    function pdf($id = NULL, $ket = NULL)
    {
        if ($id != NULL) {
            // $this->Blrefbm_model->update_print(str_replace_first("-","/",$id));
            if ($ket == 'cek') {
                $data = array(
                    'data' => $this->Blrefbm_model->get_by_id(str_replace_first("_", "/", $id)),
                    'pd'     => $this->Blrefbm_model->get_detbl(str_replace_first("_", "/", $id)),
                    'ket'    => $ket
                );
                $this->load->view('blrefbm/trbl_pdf', $data);
            } else {
                $data = array(
                    'data' => $this->Blrefbm_model->get_by_id(str_replace_first("_", "/", $id)),
                    'pd'     => $this->Blrefbm_model->get_detbl(str_replace_first("_", "/", $id)),
                    'ket'    => $ket
                );
                $html = $this->load->view('blrefbm/trbl_pdf', $data, TRUE);
                $this->load->library('pdf');
                $pdf = $this->pdf->load();
                $pdf->WriteHTML($html);
                $pdf->Output();
            }
        } else {
            redirect(site_url('blrefbm'));
        }
    }
    # Ajax
    public function cari_refpo()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $keyword = $this->input->get("query", TRUE);
            $data = $this->Blrefbm_model->cari_ref_po($keyword);
            $arr['query'] = $keyword;
            foreach ($data->result() as $row) {
                $arr['suggestions'][] = array(
                    'value'   => $row->POANo . " - Supplier : " . $row->SpANo . " " . $row->SpNm,
                    'id'      => $row->POANo,
                    'spano'   => $row->SpANo,
                    'spnm'    => $row->SpNm,
                    'pokonsi' => $row->POKonsy,
                    'tglpo'   => tgl($row->POTgl),
                    'POANo'   => $row->POANo,
                    'poket'   => $row->POKet,
                );
            }
            if ($data->num_rows() > 0) {
                echo json_encode($arr);
            } else { // jika tidak ditemukan
                $arr['suggestions'][] = array(
                    'value'   => "Referensi PO tidak ditemukan",
                    'id'      => "",
                    'spano'   => "",
                    'spnm'    => "",
                    'pokonsi' => "",
                    'tglpo'   => "",
                    'POANo'   => "",
                    'poket'   => "",
                );
                echo json_encode($arr);
            }
        }
    }
    public function getblrefbm_id()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $id = $this->input->post("bm");
            if ($id != "") {
                $data_po = $this->Blrefbm_model->getblrefbm_id($id);
                $arr['BMANo'] = $data_po->BMANo;
                $arr['spano'] = $data_po->SpANo;
                $arr['spnm'] = $data_po->SpNm;
                $arr['pokonsi'] = $data_po->POKonsy;
                $arr['tglpo'] = $data_po->POTgl;
                $arr['POKet'] = $data_po->POKet;
                $arr['POANo'] = $data_po->POANo;
                $arr['BMTgl'] = $data_po->BMTgl;
                $arr['GdKd'] = $data_po->GdKd;
                $arr['GdNm'] = $data_po->GdNm;
                $arr['BMKet'] = $data_po->BMKet;
                echo json_encode($arr);
            } else {
                echo "";
            }
        }
    }
    function get_produk_new($btn = "Simpan")
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $BM = $this->input->post("BM");
            $data = $this->Blrefbm_model->get_produk_new($BM); //REF PO
            $no = 0;
            foreach ($data as $row) {
                $no++;
                $i = $no - 1;
                $hrg = "@ <strong>" . rp($row->hrg_asli) . "</strong>";
                if ($row->DPOPs1 != 0) {
                    $hrg .= " - " . $row->DPOPs1;
                }
                if ($row->DPOPs2 != 0) {
                    $hrg .= "-" . $row->DPOPs2;
                }
                if ($row->DPOPs3 != 0) {
                    $hrg .= "-" . $row->DPOPs3;
                }
                if ($row->DPOPs1 != 0 || $row->DPOPs2 != 0 || $row->DPOPs3 != 0) {
                    $hrg .= "%";
                }
                if ($row->DPORp != 0) {
                    $hrg .= " - Rp " . rp($row->DPORp);
                }
                if ($row->DPODPP > 0) {
                    $dpp = ($row->DPOHrgSatNet - $row->DPODPP);
                } else {
                    $dpp = "0";
                }
                echo '<tr>
                <td class="text-center">' . $row->PdANo . '</td>
                <td>' . $row->PdNm . '</td>
                <td class="text-center">' . $row->MrNm . '</td>
                <td class="text-center">' . $row->PdSat . '</td>
                <td class="text-center">' . $row->PdSeri . '</td>
                <td class="text-center">' . $row->DPOQty . '</td>
                <td class="text-right">' . $row->DBMQty . '</td>
                <td class="text-left">' . $hrg . '</td>
                <td class="text-right">' . rp($row->DBMQty * $row->DPOHrgSatNet) . '</td>';
                echo '<td class="text-center">
                <input type="hidden" name="no_faktur[' . $i . ']" value="' . $row->DBLFaktur . '">
                <input type="hidden" class="indpp" name="dpp[' . $i . ']" value="' . $dpp . '">
                <input type="hidden" class="pd" name="pd[' . $i . ']" value="' . $row->PdANo . '">
                <input type="hidden" class="qty" name="qty[' . $i . ']" value="' . ($row->DBMQty == NULL ? 0 : $row->DBMQty) . '">';
                echo '<input type="hidden" class="tot" name="tot[' . $i . ']" value="' . ($row->DBLTotNet == NULL ? $row->DBMQty * $row->DPOHrgSatNet : $row->DBLTotNet) . '">';
                echo '<input type="text" name="peny[' . $i . ']" value="' . rp($row->DBLTotAdj == NULL ? 0 : $row->DBLTotAdj) . '" onchange="sesuaikan($(this))" onkeyup="sesuaikan(event,$(this))" class="form-control input-sm text-right">
                <input type="hidden" class="seq" name="seq[' . $i . ']" value="' . $row->DPOSeq . '">
                </td>';
                echo '<td class="text-right tot"><strong>' . rp($row->DBLTotNet == NULL ? $row->DBMQty * $row->DPOHrgSatNet : $row->DBLTotNet) . '</strong></td>';
                echo '</tr>';
                //NB : Sdh Kirim BLM
            }
        }
    }
    function get_produk($akses = NULL)
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $id_bl = $this->input->post("BLANo");
            $data = $this->Blrefbm_model->get_detbl($id_bl, "B");
            // echo $this->db->last_query();
            $i = 0;
            foreach ($data as $row) {
                $i++;
                $j = $i - 1;
                $hrg = "<strong>" . rp($row->DBLHarga) . "</strong>";
                if ($row->DPOPs1 != 0) {
                    $hrg .= " - " . $row->DPOPs1;
                }
                if ($row->DPOPs2 != 0) {
                    $hrg .= "-" . $row->DPOPs2;
                }
                if ($row->DPOPs3 != 0) {
                    $hrg .= "-" . $row->DPOPs3;
                }
                if ($row->DPOPs1 != 0 || $row->DPOPs2 != 0 || $row->DPOPs3 != 0) {
                    $hrg .= "%";
                }
                if ($row->DPORp != 0) {
                    $hrg .= " - Rp " . rp($row->DPORp);
                }
                echo '<tr>';
                if ($akses == "read" && cek_akses('blbm-2')) {
                    echo '<td class="faktur">' . $row->DBLFaktur . '
                    <button type="button" data-pdano="' . $row->PdANo.'" data-seq="'.$row->DPOSeq.'" data-pdnm="'.$row->PdNm.'" class="btn btn-xs btn-primary" onclick="edit_harga($(this))"><i class="fa fa-pencil"></i> Edit Harga</button>
                    <button type="button" data-seri="' . $row->PdSeri.'" data-pdano="' . $row->PdANo.'" data-seq="'.$row->DPOSeq.'" data-pdnm="'.$row->PdNm.'" class="btn btn-xs btn-warning" onclick="edit_qty($(this))"><i class="fa fa-pencil"></i> Edit Item</button>
                    </td>';
                } elseif ($akses == "update_faktur") {
                    echo '<td class="text-center faktur">
                    <div class="input-group">
                    <input type="text" style="width:200px;" class="form-control input-sm no_faktur" name="no_faktur[' . $j . ']" value="' . $row->DBLFaktur . '">
                    <div class="input-group-btn">
                    <button type="button" class="btn btn-sm btn-warning" onclick="copy_faktur($(this))" title="Copy Faktur"><i class="fa fa-copy"></i></button>
                    </div>
                    </div>
                    </td>';
                }else{
                    echo '<td></td>';
                }
                echo '<td class="text-center">' . $row->PdANo . '</td>
                <td>' . $row->PdNm . '</td>
                <td class="text-center">' . $row->MrNm . '</td>
                <td class="text-center">' . $row->PdSat . '</td>
                <td class="text-center">' . $row->PdSeri . '</td>
                <td class="text-center">' . $row->DPOQty . '</td>
                <td class="text-right">' . $row->DBMQty . '</td>
                <td class="text-right">' . rp($row->DBLHarga) . '</td>

                <input type="hidden" class="indpp" name="dpp[' . $j . ']" value="' . $row->DBLDPP . '">
                <input type="hidden" class="pd" name="pd[' . $j . ']" value="' . $row->PdANo . '">
                <input type="hidden" class="qty" name="qty[' . $j . ']" value="' . ($row->DBMQty == NULL ? 0 : $row->DBMQty) . '">
                <input type="hidden" class="tot" name="tot[' . $j . ']" value="' . ($row->DBLTotNet) . '">
                <input type="hidden" class="seq" name="seq[' . $j . ']" value="' . $row->DPOSeq . '">';
                
                echo '<td class="text-right tot"><strong>' . rp($row->DBLTotNet) . '</strong></td>';
                echo '</tr>';
                //NB : Sdh Kirim BLM
            }
        }
    }

    function approve()
    {
        $blano = $this->input->post('BLANo');
        $tgl = date('ymdHi');
        $j = $this->db->where('BLANo', $blano)->get("trjuman")->result();

        if (sizeof($j) > 0) {
            $j = $j[0];
            if ($j->JmApprTgl == '00000000') {
                $d = ['JmApprTgl' => $tgl, 'JmApprUsr' => $this->session->userdata("user_id")];
                $r = ['stat' => 1, 'info' => last_tgl($tgl)];
            } else {
                $d = ['JmApprTgl' => '00000000', 'JmApprUsr' => '00000'];
                $r = ['stat' => 2];
            }

            $this->db->where('BLANo', $blano)->update('trjuman', $d);
        } else {
            $r = ['stat' => 0, 'info' => "Jurnal " . $blano . " tidak ditemukan"];
        }

        echo json_encode($r);
    }


    function cek_approve()
    {
        // 0=blm approve, 1=sudah
        $blano = $this->input->post('BLANo');
        $j = $this->db->where('BLANo', $blano)->get("trjuman")->result();

        if (sizeof($j) > 0) {
            if ($j[0]->JmApprTgl == '00000000') {
                echo 0;
                die;
            }
        }
        echo 1;
    }
}
