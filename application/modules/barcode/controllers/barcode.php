<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Barcode extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('barcode_model','Log_model'));
        $this->load->library('form_validation');
    }

    public function index($act ='', $id ='') {
        if(cek_akses('sb')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'barcode/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'barcode_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );

        $this->load->view('template');
        $this->load->view('barcode/barcode_home', $data);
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
        $param = array($field[0] => $value[0]);
        for ($i=0; $i < count($field); $i++) { 
            $param[$field[$i]] = $value[$i];
        }
        
        $totalRec = 20;
        if ($this->input->post('limit')=='true') {
            $start = 0;
            if ($totalRec > $this->perPage) {
                $totalRec = $this->perPage;
            }
        } else {
            $totalRec = $this->barcode_model->total_rows($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->barcode_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'barcode/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'barcode_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        $this->load->view('barcode/ajax', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post("id");
        $row = $this->barcode_model->get_by_id($id);
        if ((isset($row->merk_pd)?$row->merk_pd:"")=="Merk") {
            $mrano = (isset($row->MrANo)?$row->MrANo:"");
            $merk = (isset($row->MrNm)?$row->MrNm:"");
            $pdano = "";
            $pdnm = "";
        } else {
            $mrano = "";
            $merk = "";
            $pdano = (isset($row->PdANo)?$row->PdANo:"");
            $pdnm = (isset($row->PdNm)?$row->PdNm:"");
        }
        $data = array(
            'button' => '',
            'action' => '',
            'id' => isset($row->id) ? $row->id : "",
            'versi' => isset($row->versi) ? $row->versi : "",
            'label' => isset($row->label) ? $row->label : "",
            'print_harga' => isset($row->print_harga) ? $row->print_harga : "",
            'jenis_harga' => isset($row->jenis_harga) ? $row->jenis_harga : "",
            'tgl_promosi' => isset($row->tgl_promosi) ? $row->tgl_promosi : "",
            'harga_member' => isset($row->harga_member) ? $row->harga_member : "",
            'merk_pd' => isset($row->merk_pd) ? $row->merk_pd : "",
            'jml_print' => isset($row->jml_print) ? $row->jml_print : "",
            'lastuser' => isset($row->lastuser) ? $row->lastuser : "",
            'lastupdate' => isset($row->lastupdate) ? $row->lastupdate : "",
            'cetakan' => isset($row->cetakan) ? $row->cetakan : "",
            'mrano' => $mrano,
            'merk' => $merk,
            'pdano' => $pdano,
            'pdnm' => $pdnm,
        );
        $this->load->view('barcode/barcode_read', $data);
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'id'    => $this->barcode_model->nourut(),
            'versi' => set_value('versi'),
            'label' => set_value('label'),
            'print_harga' => set_value('print_harga'),
            'jenis_harga' => set_value('jenis_harga'),
            'tgl_promosi' => set_value('tgl_promosi'),
            'harga_member' => set_value('harga_member'),
            'merk_pd' => set_value('merk_pd'),
            'jml_print' => set_value('jml_print'),
            'lastuser' => set_value('lastuser'),
            'lastupdate' => set_value('lastupdate'),
            'cetakan' => set_value('cetakan'),
        );

        $this->load->view('barcode/barcode_form', $data);
    }

    function addproduk()
    {
        $merk_pd = $this->input->post("merk_pd");
        $jenis_harga = $this->input->post("jenis_harga");
        $pdano = $this->input->post("pdano");
        $mrano = $this->input->post("mrano");
        $shano = $this->input->post("shano");

        $promo = FALSE;
        $kondisi = "";
        if ($merk_pd=="Merk") {
            $kondisi = "WHERE a.mrano='$mrano'";
        } elseif ($merk_pd=="Produk") {
            $kondisi = "WHERE a.pdano='$pdano'";
        } elseif($merk_pd=="Rencana Set Harga"){
            $kondisi = "WHERE a.shano='$shano'";
        }
        $harga = ""; $hrg = ""; $tgl1 = ""; $tgl2 = "";
        if ($jenis_harga=="Harga Saat Ini") {
            $harga = "c.pdhrgjknet as harga";
        } elseif ($jenis_harga=="Harga Pricelist") {
            $harga = "c.pdhrgpl as harga";
        } elseif ($jenis_harga=="Harga Promosi di Tanggal") {
            $harga = "c.pdhrgjknet as harga";
        } elseif ($jenis_harga=="Harga Promosi Saat Ini") {
            $harga = "c.pdhrgjknet as harga";
            $row = $this->db->query("SELECT * FROM trdisc a
                INNER JOIN 
                (SELECT a.DcANo, b.PdANo FROM detdiscmerk a
                    LEFT JOIN msprod b ON a.MrANo=b.MrANo WHERE b.PdANo = '$pdano'
                    UNION ALL 
                    SELECT a.DcANo, a.PdANo FROM detdiscprod a WHERE a.PdANo = '$pdano') b
                ON a.DcANo=b.DcANo
                INNER JOIN mspdhrg c ON c.PdANo=b.PdANo
                INNER JOIN msprod d ON b.PdANo=d.PdANo
                WHERE b.PdANo = '$pdano' AND IF(a.CkNoFml='Y',d.PdFormula='N',TRUE)
                and a.DcLock='N' AND (a.DcAkum='U' OR a.DcAkum='C')
                AND ((a.DcIncJam='N' AND ".date('Ymd')." BETWEEN a.DcTgl1 and a.DcTgl2) OR 
                    (a.DcIncJam='Y' AND ".date('Ymd')." BETWEEN a.DcTgl1 and a.DcTgl2 AND TIME(NOW()) BETWEEN TIME(a.DcJam1) AND TIME(DcJam2)))
                    order by a.DcAkum DESC, a.DcJns desc, a.DcLsUpd DESC
                    LIMIT 0,1")->row();
                if (isset($row->DcANo)) {
                    $promo = TRUE;
                    $tgl1 = $row->DcTgl1;
                    $tgl2 = $row->DcTgl2;
                    $hrg = $row->PdHrgPL - ($row->PdHrgPL*$row->DcPrs1/100);
                    $hrg = $hrg - ($hrg*$row->DcPrs2/100);
                    $hrg = $hrg - ($hrg*$row->DcPrs3/100);
                    $hrg = $hrg - $row->DcRp;
                }
            }

        // SELECT * FROM trdisc t 
        //     LEFT JOIN detdiscprod p ON t.DcANo=p.DcANo
        //     LEFT JOIN detdiscmerk m on m.DcANo=t.DcANo
        //     left join msmerk e on e.MrANo=m.MrANo
        //     WHERE t.DcLock='N'
        //     AND date_format(now(),'%Y%m%d') BETWEEN DcTgl1 AND DcTgl2
        //     and (p.PdANo='$no' or e.MrNm like '%$MrANo%')
            if ($merk_pd=="Merk" || $merk_pd=="Produk") {
                if ($harga!="" && $kondisi!="") {
                    $q = $this->db->query("SELECT *, $harga FROM msprod a
                        LEFT JOIN msmerk b ON a.MrANo=b.MrANo
                        LEFT JOIN mspdhrg c ON a.PdANo=c.PdANo
                        $kondisi
                        ");

                    $i=0;
                    foreach ($q->result() as $row) {
                        $i++;
                        echo "<tr>
                        <input type='hidden' class='inPdANo' name='inPdANo[".$i."]' value=".$row->PdANo.">
                        <input type='hidden' class='inPdHrg' name='inPdHrg[".$i."]' value=".($promo?$hrg:$row->harga).">
                        <input type='hidden' class='inTgl1' name='inTgl1[".$i."]' value=".($tgl1).">
                        <input type='hidden' class='inTgl2' name='inTgl2[".$i."]' value=".($tgl2).">
                        <td class='text-center'>".$i."</td>
                        <td>".$row->MrNm."</td>
                        <td class='text-center'>".$row->PdANo."</td>
                        <td>".$row->PdNm."</td>
                        <td>".$row->PdSat."</td>
                        <td class='text-right'>".rp($row->PdHrgJKNet)."</td>
                        <td class='text-right'>".rp($row->PdHrgPL)."</td>
                        <td class='text-right' style='background: #337ab7;color:#fff'>".rp($promo?$hrg:$row->harga)."</td>
                        <td class='text-center'>".$row->PdNoAlter."</td>
                        </tr>";
                    }
                }
            } elseif($merk_pd=="Rencana Set Harga") {
                $q = $this->db->query("SELECT a.*, c.*, d.*, e.*, $harga FROM trsethrg a
                    INNER JOIN detsethrg b ON a.SHANo=b.SHANo
                    INNER JOIN mspdhrg c ON b.PdANo=c.PdANo
                    INNER JOIN msprod d ON b.PdANo=d.PdANo
                    INNER JOIN msmerk e ON d.MrANo=e.MrANo
                    $kondisi
                    ");
                $i=0;
                foreach ($q->result() as $row) {
                    $i++;
                    echo "<tr>
                    <input type='hidden' class='inPdANo' name='inPdANo[".$i."]' value=".$row->PdANo.">
                    <input type='hidden' class='inPdHrg' name='inPdHrg[".$i."]' value=".$row->harga.">
                    <td class='text-center'>".$i."</td>
                    <td>".$row->MrNm."</td>
                    <td class='text-center'>".$row->PdANo."</td>
                    <td>".$row->PdNm."</td>
                    <td>".$row->PdSat."</td>
                    <td class='text-right'>".rp($row->PdHrgJKNet)."</td>
                    <td class='text-right'>".rp($row->PdHrgPL)."</td>
                    <td class='text-right' style='background: #337ab7;color:#fff'>".rp($row->harga)."</td>
                    <td class='text-center'>".$row->PdNoAlter."</td>
                    </tr>";
                }
            }
        }

        function getproduk()
        {
            $id = $this->input->post("id");
            $q = $this->db->query("SELECT * FROM detbarcode a 
                LEFT JOIN msprod b ON a.PdANo=b.PdANo
                LEFT JOIN msmerk c ON b.MrANo=c.MrANo
                LEFT JOIN mspdhrg f ON b.PdANo=f.PdANo
                WHERE a.id='$id'");
            $i=0;
            foreach ($q->result() as $row) {
                $i++;
                echo "<tr>
                <input type='hidden' class='inPdANo' name='inPdANo[".$i."]' value=".$row->PdANo.">
                <input type='hidden' class='inPdHrg' name='inPdHrg[".$i."]' value=".$row->PdHrg.">
                <td class='text-center'>".$i."</td>
                <td>".$row->MrNm."</td>
                <td class='text-center'>".$row->PdANo."</td>
                <td>".$row->PdNm."</td>
                <td>".$row->PdSat."</td>
                <td class='text-right'>".rp($row->PdHrgJKNet)."</td>
                <td class='text-right'>".rp($row->PdHrgPL)."</td>
                <td class='text-right' style='background: #337ab7;color:#fff'>".rp($row->PdHrg)."</td>
                <td class='text-center'>".$row->PdNoAlter."</td>
                </tr>";
            }
        }

        function cekpromo($no=NULL){
            if (!$this->input->is_ajax_request()) {
                exit('No direct script access allowed');
            } else {
                $tgl1 = tgl_convert($this->input->post('SOTgl'));
                $MrANo = $this->input->post('merk');
                if ($MrANo=="") {
                    $data = $this->db->query("SELECT * FROM trdisc t 
                        LEFT JOIN detdiscprod p ON t.DcANo=p.DcANo
                        WHERE t.DcLock='N'
                        AND $tgl1 BETWEEN DcTgl1 AND DcTgl2
                        and (p.PdANo='$no')");
                } else {
                    $data = $this->db->query("SELECT * FROM trdisc t 
                        LEFT JOIN detdiscmerk m on m.DcANo=t.DcANo
                        WHERE t.DcLock='N'
                        AND $tgl1 BETWEEN DcTgl1 AND DcTgl2
                        and (m.MrANo='$MrANo')");
                }
                $arr = array();
                foreach($data->result() as $row){
                    $arr[] = array(
                        $hrg  = 
                        'DcKet'  => 'Selamat Anda Dapat Promo '.$row->DcKet,
                        'DcKet_barcode'  => $row->DcKet,
                        'DcTgl2' => $row->DcTgl2,
                        'DcTgl1' => $row->DcTgl1,
                        'DcPrs1' =>$row->DcPrs1,
                        'DcPrs2' =>$row->DcPrs2,
                        'DcPrs3' =>$row->DcPrs3,
                        'DcRp'   =>$row->DcRp,
                        'DcHPP1' =>$row->DcHPP1,
                        'DcHPP2' =>$row->DcHPP2,
                        'DcHPP3' =>$row->DcHPP3,
                        'DcHPPRp' =>$row->DcHPPRp,
                    );
                }
                if ($data->num_rows()>0) {
                   echo json_encode($arr);
               }else{

                $arr[] = array(
                    'DcKet' => '',
                    'DcTgl2' => '',
                    'DcTgl1' => '',
                );
                echo json_encode($arr);
            }

        }
    }
    function cetak()
    {
        $id = $this->input->post("id");
        $merk_pd = $this->input->post("merk_pd");
        $jenis_harga = $this->input->post("jenis_harga");
        $harga_member = $this->input->post("harga_member");
        $print_harga = $this->input->post("print_harga");
        $label = $this->input->post("label");
        $versi = $this->input->post("versi");
        $tgl_promosi = $this->input->post("tgl_promosi");
        $jml_print = $this->input->post("jml_print");
        $pdano = $this->input->post("pdano");
        $mrano = $this->input->post("mrano");
        $inPdANo = $this->input->post("inPdANo");
        $inPdHrg = $this->input->post("inPdHrg");
        $inTgl1 = $this->input->post("inTgl1");
        $inTgl2 = $this->input->post("inTgl2");

        $data = array(
            'id' => $id,
            'versi' => $versi,
            'label' => $label,
            'print_harga' => $print_harga,
            'jenis_harga' => $jenis_harga,
            'tgl_promosi' => $tgl_promosi,
            'harga_member' => $harga_member,
            'jml_print' => $jml_print,
            'merk_pd' => $merk_pd,
            'lastuser' => $this->session->userdata("user_id"),
            'lastupdate' => date('ymdHi'),
        );
        $insql = $this->db->insert_string("trbarcode",$data);
        $insql = str_replace("INSERT", "REPLACE", $insql);
        $this->db->query($insql);
        $this->db->query("DELETE FROM detbarcode WHERE id='$id'");
        for ($i=1; $i <= count($inPdANo); $i++) { 
            $data = array(
                'id' => $id,
                'PdANo' => $inPdANo[$i],
                'PdHrg' => $inPdHrg[$i],
                'promo_tgl1' => $inTgl1[$i],
                'promo_tgl2' => $inTgl2[$i],
            );
            $this->db->insert("detbarcode",$data);
        }
        echo "OK|$id";
    }

    function cetak_barcode($id='')
    {
        if ($id!='') {
            $q = $this->db->query("SELECT * FROM detbarcode a 
                INNER JOIN msprod b ON a.pdano=b.pdano
                INNER JOIN msmerk c ON b.mrano=c.mrano
                left join mspdhrg d on d.PdANo=a.PdANo
                WHERE a.id='$id'
                ");
            $data['data'] = $q->result();
            $row = $this->db->get_where("trbarcode",array('id' => $id))->row();
            $this->db->query("UPDATE trbarcode SET cetakan=IFNULL(cetakan,0)+1 WHERE id='$id'");
            $data['tr'] = $row;

            if ($row->label=="Label Kecil / Barcode") {
                $this->load->view("barcode/pdf",$data);
            } else if($row->label=="Label Besar") {
                $this->load->view("barcode/pdf_besar",$data);
            } else if($row->label=="Label BJ Home"){
                $this->load->view("barcode/pdf_a4",$data);
            } else if($row->label=="qr kecil"){
                $this->load->view("barcode/cetak_qr",$data);
            } else if($row->label=="qr besar"){
                $this->load->view("barcode/cetak_qr_besar",$data);
            } else if($row->label=="Label Qhomemart"){
                $this->load->view("barcode/cetak_a4_qhome",$data);
            } else if($row->label=="Label Qhomeliving"){
                $this->load->view("barcode/cetak_a4_qhomeliving",$data);
            } else if($row->label=="qr kecil qhomeliving"){
                $this->load->view("barcode/cetak_qr_qhomeliving",$data);
            }
        }
    }

    function cetak_qr($kode,$url=false){
        $this->load->library('ciqrcode');
        header("Content-Type: image/png");
      
            $params['data'] = str_replace('_', "/", $kode); 

        $params['level'] = 'H';
        $params['size'] = 3;

        $this->ciqrcode->generate($params);
    }

    function cetakqr($kode,$url=false,$size){
        $this->load->library('ciqrcode');
        header("Content-Type: image/png");
        if ($url) {
            $params['data'] = str_replace('_', "/", $kode); 
        } else {
            $params['data'] = $kode;
        }
        $params['level'] = 'H';
        if ($size!="") {
            $params['size'] = (int)$size;
        }else{
            $params['size'] = 4;
        }

        $this->ciqrcode->generate($params);
    }

}

