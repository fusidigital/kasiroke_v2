<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Pajangan extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Pajangan_model');
        $this->load->library('form_validation');
        cek_session();
    }

    public function index()
    {
        $this->load->library('Ajax_pagination');
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'pajangan/search';
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'data'      => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
        );
        $this->load->view('template');
        $this->load->view('pajangan/pajangan_list', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }

    public function search($pg=0)
    {
        $this->load->library('Ajax_pagination');
        $this->perPage = 10;
        $page = $this->input->post('page');

        if(!$page){
            $start = $pg;
        }else{
            $start = $page;
        }
        $q = $this->input->post('keyword');
        $field = $this->input->post('name');
        $value = $this->input->post('value');
        $param = array($field[0] => $value[0], $field[1] => $value[1], $field[2] => $value[2]);
        
        //total rows count
        $totalRec = $this->Pajangan_model->count_pj_pajangan($q,$param);
        $stok = $this->Pajangan_model->limit_pj_pajangan($this->perPage, $start, $q, $param);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'pajangan/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'data' => $stok,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('pajangan/pajangan_list_ajax', $data, FALSE);
    }

    function set_pajangan()
    {
        $sts = $this->input->post('sts');
        $soano = $this->input->post('SOANo');
        if ($sts=='no') {
            //insert into trso
            $pre = substr($soano, 0, 9);
            $new_id = $this->db->query("SELECT IFNULL(MAX(CAST(RIGHT(REPLACE(SOANo,'/',''),5) AS SIGNED)),0)+1 id FROM admin_aa.trso
                WHERE LEFT(SOANo,9)='$pre'")->row();
            $id = str_pad($new_id->id+($new_id->id==1?1000:0), 5, '0', STR_PAD_LEFT);
            $id = substr($id, 0, 2).'/'.substr($id, 2);
            $new_soano = $pre.$id;
            $q = $this->db->query("INSERT IGNORE INTO admin_aa.trso ( SOANo, SOTgl, SOJam, SOSales, CsANo, CsABT, SOCsNm, SOAlmt, SOKet, SOTipe, SOPOS, SOCekInt, SOPrint, SOLsUpd, SOLsUsr, SOTag, SOTglFnlz, SOPrnFnlz, GdANo, SOValue, SOTotByr, SOCsPoin, SOKetFnlz, SOUsr, SOCop, SOHK, SOprmVou, SOprmLDw)
                SELECT * FROM admin_kasirbj.trso b
                WHERE b.SOANo = '$soano'");
            $usr = $this->session->userdata('user_id');
            $quser = $this->db->select("UsrNm")->from("msuserid")->where("UsrANo",$usr)->get()->row();
            $q = $this->db->query("UPDATE admin_aa.trso a
                SET a.SOLsUsr='$usr', a.ref='$soano', a.SOANo='$new_soano'
                WHERE a.SOANo = '$soano'");
            //insert into detso
            $this->db->query("INSERT IGNORE INTO admin_aa.detso
                SELECT '$new_soano', DSOSeq, PdANo, PdSeri, DSOPs1, DSOPs2, DSOPs3, DSORp, DSOHrgSatNet, DSOQty, DSOQtyKrm, DSOQtyRJ, DSOHPP, DSOstBL, DSOstPromo, DSOSales 
                FROM admin_kasirbj.detso a
                WHERE a.SOANo='$soano'");
            //insert into byrso
            $this->db->query("INSERT IGNORE INTO admin_aa.byrso
                SELECT CONCAT('$new_soano',RIGHT(BSOANo,5)),BSOTgl,TBANo,BSORefNo,BSOBank,BSOKet,BSORp,BSOKbl,BSOBiaya,BSOLsUpd,BSOLsUsr FROM admin_kasirbj.byrso a
                WHERE LEFT(a.BSOANo,15)='$soano'");

            echo $new_soano."|".$quser->UsrNm;
        } elseif($sts=='yes') {
            $this->db->query("DELETE FROM admin_aa.trso WHERE SOANo = '$soano'");
            $this->db->query("DELETE FROM admin_aa.detso WHERE SOANo = '$soano'");
            $this->db->query("DELETE FROM admin_aa.byrso WHERE LEFT(BSOANo,15) = '$soano'");
            $this->db->query("DELETE FROM admin_aa.trjuoto WHERE JoANo LIKE '%$soano%'");
            $this->db->query("DELETE FROM admin_aa.detjuoto WHERE JoANo LIKE '%$soano%'");
            $this->db->query("DELETE FROM admin_aa.trdo WHERE DOANo LIKE '%$soano%'");
            $this->db->query("DELETE FROM admin_aa.detdo WHERE DOANo LIKE '%$soano%'");
            $this->db->query("DELETE FROM admin_aa.detsj WHERE DSJRefNo LIKE '%$soano%'");
            $this->db->query("DELETE FROM admin_aa.trsj WHERE SJANo NOT IN (SELECT SJANo FROM detsj)");
            echo "no";
        }
    }

    function export()
    {
        $dt1 = $this->db->query("INSERT IGNORE INTO admin_aa.trjuoto SELECT * FROM admin_kasirbj.trjuoto a
            WHERE SUBSTR(a.JoANo,7,15) IN (SELECT SOANo FROM admin_aa.trso)");
        $dt2 = $this->db->query("INSERT IGNORE INTO admin_aa.detjuoto SELECT * FROM admin_kasirbj.detjuoto a
            WHERE SUBSTR(a.JoANo,7,15) IN (SELECT SOANo FROM admin_aa.trso)");
        $dt3 = $this->db->query("INSERT IGNORE INTO admin_aa.trdo SELECT * FROM admin_kasirbj.trdo a
            WHERE SUBSTR(a.DOANo,1,15) IN (SELECT SOANo FROM admin_aa.trso)");
        $dt4 = $this->db->query("INSERT IGNORE INTO admin_aa.detdo SELECT * FROM admin_kasirbj.detdo a
            WHERE SUBSTR(a.DOANo,1,15) IN (SELECT SOANo FROM admin_aa.trso)");
        $dt5 = $this->db->query("INSERT IGNORE INTO admin_aa.detsj SELECT * FROM admin_kasirbj.detsj a
            WHERE a.DSJRefNo IN (SELECT DOANo FROM admin_aa.trdo)");
        $dt6 = $this->db->query("INSERT IGNORE INTO admin_aa.trsj SELECT * FROM admin_kasirbj.trsj a
            WHERE a.SJANo IN (SELECT SJANo FROM admin_aa.detsj)");
        if ($dt1 && $dt2 && $dt3 && $dt4 && $dt5 && $dt6) {
            echo "y";
        } else {
            echo "n";
        }
    }

    function persen()
    {
        $thn = $this->input->post('tahun');
        $data = $this->Pajangan_model->prosentasi_pajangan($thn);
        echo "
        <table class='table table-bordered table-condensed'><tr>
                <th class='text-center'>Keterangan</th>
                <th class='text-center'>Accounting</th>
                <th class='text-center'>Pajak</th>
                <th class='text-center'>Perbandingan</th>
            </tr>";
        foreach ($data as $row) {
            echo "<tr>
                <td>".$row->AcPNm."</td>
                <td class='text-right'>".rp($row->total)."</td>
                <td class='text-right'>".rp($row->pajak)."</td>
                <td class='text-right'>".rp($row->persen)."%</td>
            </tr>";
        }
        echo "</table>";
    }

    function get_detail()
    {
        $soano = $this->input->post('SOANo');
        $this->load->model('so_model');
        $detail = $this->so_model->get_produk_so($soano);
        $i=0; $total = 0;
        foreach ($detail as $row) {
            $i++; $total+= ($row->DSOHrgSatNet*$row->DSOQty);
            echo "
                <tr>
                    <td class='text-center'>".$i."</td>
                    <td class='text-center'>".$row->PdFormula."</td>
                    <td class='text-center'>".$row->SOANo."</td>
                    <td class='text-left'>".$row->PdNm."</td>
                    <td class='text-left'>".$row->MrNm."</td>
                    <td class='text-left'>".$row->PdSat."</td>
                    <td class='text-left'>".$row->PdSeri."</td>
                    <td class='text-right'>".rp($row->DSOHrgSatNet)."</td>
                    <td class='text-right'>".rp($row->DSOQty)."</td>
                    <td class='text-right'>".rp(($row->DSOHrgSatNet*$row->DSOQty))."</td>
                </tr>";
        }
        if (count($detail)<=0) {
            echo "<tr>
                <td class='text-center danger' colspan='10'><strong>BELUM ADA DATA PRODUK</strong></td>
            </tr>";
        }
            echo "<tr>
                <td class='text-right' colspan='9'><strong>TOTAL</strong></td>
                <td class='text-right'><strong>".rp($total)."</strong></td>
            </tr>";
    }

    function get_pembayaran()
    {
        $soano = $this->input->post('SOANo');
        $this->load->model('so_model');
        $detail = $this->so_model->get_bayar_so($soano);
        $i=0; $total = 0;
        foreach ($detail as $row) {
            $i++; $prsn = ($row->BSOBiaya/$row->BSORp)*100;
            $total += ($row->BSORp+$row->BSOBiaya);
            echo "
                <tr>
                    <td class='text-left'>".$row->TBKd."</td>
                    <td class='text-left'>".$row->BSOKet."</td>
                    <td class='text-right'>".rp($row->BSORp)."</td>
                    <td class='text-right'>".rp($row->BSOKbl)."</td>
                    <td class='text-right'>".rp($prsn)."</td>
                    <td class='text-right'>".rp($row->BSOBiaya)."</td>
                    <td class='text-right'>".rp($row->BSORp+$row->BSOBiaya)."</td>
                </tr>";
        }
        if (count($detail)<=0) {
        echo "<tr>
                <td class='text-center danger' colspan='7'><strong>BELUM ADA DATA PEMBAYARAN</strong></td>
            </tr>";
        }
        echo "<tr>
                <td class='text-right' colspan='6'><strong>TOTAL DIBAYARKAN</strong></td>
                <td class='text-right'><strong>".rp($total)."</strong></td>
            </tr>";
    }

}

