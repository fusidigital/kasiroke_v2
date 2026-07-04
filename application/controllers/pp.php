<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Pp extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Pp_model','Log_model'));
        cek_session();
    }

    public function index($act=null, $id=null)
    {
        if(cek_akses('pp')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');

        $config['target']      = '#tbl_data';
        $config['link_func']   = 'getData';
        $config['keyword']     = '#keyword';
        $config['base_url']    = base_url().'pp/search';
        $this->ajax_pagination->initialize($config);

        $data = array(
            'act'               => $act,
            'id_sct'            => $id, 
            'pp_data'           => NULL,
            'q'                 => NULL,
            'pagination'        => NULL,
            'total_rows'        => NULL,
            'start'             => NULL,
            'pp_script'         => $this->ajax_pagination->create_script(),
        );

        $this->load->view('template');
        $this->load->view('pp/detpp_list', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }

    public function search($pg=0)
    {
        $this->load->library('Ajax_pagination');
        $this->perPage = 20;
        $page = $this->input->post('page');

        if(!$page){
            $start = $pg;
        }else{
            $start = $page;
        }
        $q = $this->input->post('keyword');
        $field = $this->input->post('name');
        $value = $this->input->post('value');
        $param = array($field[0] => $value[0], $field[1] => $value[1]);

        for ($i=0; $i < count($field); $i++) { 
            $param[$field[$i]] = $value[$i];
        }

        $totalRec = 20;
        if ($this->input->post('limit')=="true") {
            $start = 0;
            if ($totalRec>$this->perPage) {
                $totalRec = $this->perPage;
            }
        } else {
            $totalRec = $this->Pp_model->total_rows($q,$param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $po = $this->Pp_model->get_limit_data($this->perPage, $start, $q, $param, $order);

        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'pp/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);

        $data = array(
            'pp_data' => $po,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        $this->load->view('pp/detpp_list_ajax', $data, FALSE);
    }

    private function modal_cari_produk($url = '')
    {
        $this->load->library('Ajax_pagination');

        $config['target']      = '#tbl_data_produk';
        $config['keyword']     = '#keyword_p';
        $config['link_func']   = 'getData_produk';
        $config['base_url']    = base_url().$url;
        $this->ajax_pagination->initialize($config);

        $data = array(
            'data'      => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
            'script' => $this->ajax_pagination->create_script(),
        );
        return $data;
    }

    public function cari_produk($pg=0)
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

        $totalRec = $this->Rb_model->total_rows_produk($q, $param);
        $prod = $this->Rb_model->get_limit_data_produk($this->perPage, $start, $q, $param);

        $config['target']      = '#tbl_data_produk';
        $config['keyword']     = '#keyword_p';
        $config['link_func']   = 'getData_produk';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'rb/cari_produk';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);

        $data = array(
            'data' => $prod,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
            'script' => $this->ajax_pagination->create_script(),
        );

        $this->load->view('modal/ajax_produk', $data, FALSE);
    }

    public function read()
    {
        $id = $this->input->post("PPANo");
        $row = $this->Pp_model->get_by_id($id);
        $data = array(
            'button'        => 'Read',
            'action'        => "",
            'PPTgl'         => isset($row->PPTgl) ? tgl($row->PPTgl) : "",
            'PPANo'         => isset($row->PPANo) ? $row->PPANo : "",
            'PPKet'         => isset($row->PPKet) ? $row->PPKet : "",
            'PPLock'        => isset($row->PPLock) ? $row->PPLock : "",
            'PPUsr'         => isset($row->PPUsr) ? $row->PPUsr : "",
            'PPUsrNm'       => isset($row->PPUsrNm) ? $row->PPUsrNm : "",
            'SaANo'         => isset($row->SaANo) ? $row->SaANo : "",
            'SaNm'          => isset($row->SaNm) ? $row->SaNm : "",
            'ppapptime'     => isset($row->PPAppTime) ? $row->PPAppTime : "",
            'ppappusr'      => isset($row->PPAppUsrNm) ? $row->PPAppUsrNm : "",
            'PPLsUsrNm'     => isset($row->PPLsUsrNm) ? $row->PPLsUsrNm : "",
            'PPLsUpd'       => isset($row->PPLsUpd) ? $row->PPLsUpd : "",
            'PPAppKet'      => isset($row->PPAppKet) ? $row->PPAppKet : "",
        );

        $this->load->view('pp/detpp_read', $data);
    }

    public function create() 
    {
        $data1 = $this->modal_cari_produk('rb/cari_produk');
        $data = array(
            'button'        => 'Simpan',
            'action'        => site_url('pp/create_action'),
            'PPTgl'         => NULL,
            'PPANo'         => NULL,
            'PPKet'         => NULL,
            'PPLock'        => NULL,
            'PPUsr'         => NULL,
            'PPUsrNm'       => NULL,
            'SaANo'         => NULL,
            'SaNm'          => NULL,
            'ppapptime'     => NULL,
            'ppappusr'      => NULL,
            'PPLsUsrNm'     => NULL,
            'PPLsUpd'       => NULL,
            'PPAppKet'      => NULL,
        );

        $this->load->view('pp/detpp_form', $data);
        $this->load->view('modal/modal_cari_produk', $data1);
    }

    public function create_action()
    {
        $this->db->trans_start();
        $tgl = substr(tgl_convert($this->input->post('pp_tgl',TRUE)),2,4);
        $PPANo = $this->input->post('POANo');
        $ket = "i";
        if ($PPANo=="" || $PPANo==null) {
            $PPANo = $this->Pp_model->get_new_ppID("PP",$tgl);
            $ket = "i";
        } else {
            $ket = "u";
        }

        $dat = array(
            'PPANo'        => $PPANo,
            'PPTgl'        => tgl_convert($this->input->post('pp_tgl')),
            'PPKet'        => $this->input->post('pp_ket'),
            'PPUsr'        => $this->session->userdata("user_id"),
            'PPSales'      => $this->input->post('SaANo'),
            'PPPrint'      => 0,
            'PPLsUpd'      => date("ymdHi"),
            'PPLsUsr'      => $this->session->userdata("user_id"),
            'PPLock'       => 'N',
            'PPAppUsr'     => '',
            'PPAppTime'    => '',
            'PPAppKet'     => '',
        );

        if ($PPANo!="" && $PPANo!="0" && strlen($PPANo)==15) {
            $this->db->query("DELETE FROM detpp WHERE PPANo='$PPANo'");
        }
        $produks = $this->input->post("PdANo");
        $pdseri = $this->input->post("PdSeri");
        $dis1 = $this->input->post("dis1");
        $dis2 = $this->input->post("dis2");
        $dis3 = $this->input->post("dis3");
        $disrp = $this->input->post("disrp");
        $nett = $this->input->post("nett");
        $hrgawal = $this->input->post("hrgawal");
        $ppket = $this->input->post("inket");
        $inseq = $this->input->post("inseq");
        for ($i=1; $i <= count($produks); $i++) {
            $bm = isset($qtybm[$i])?$qtybm[$i]:0;
            $detpp = array(
                'PPANo' => $PPANo,
                'DPPSeq' => $inseq[$i],
                'PdANo' => $produks[$i],
                'PdSeri' => $pdseri[$i],
                'DPPKet' => $ppket[$i],
                'DPPHrgAwal' => convert_rupiah($hrgawal[$i]),
                'DPPHrgNett' => convert_rupiah($nett[$i]),
            );
            $this->db->insert('detpengajuanpromo', $detpp);
        }

        if ($ket=="i") {
            $this->Pp_model->insert($dat);
            $this->Log_model->log("CREATE PENGAJUAN PROMO ".$PPANo." SALES: ".$this->input->post('SaANo')." ".$this->input->post('sanm'));
            echo "simpan|".$PPANo;
        } elseif ($ket=="u") {
            $this->Pp_model->update($PPANo, $dat);
            $this->Log_model->log("EDIT PENGAJUAN PROMO ".$PPANo." SALES: ".$this->input->post('SaANo')." ".$this->input->post('sanm'));
            echo "edit|".$PPANo;
        }
        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE)
        {
            echo "ERROR: ".$this->db->_error_message();
        }
    }

    public function update() 
    {
        $id = $this->input->post("poano");
        $row = $this->Pp_model->get_by_id($id);
        $data1 = $this->modal_cari_produk('rb/cari_produk');
        if ($row) {
            $data = array(
                'button'        => 'Update',
                'action'        => site_url('pp/create_action'),
                'PPTgl'         => isset($row->PPTgl) ? tgl($row->PPTgl) : "",
                'PPANo'         => isset($row->PPANo) ? $row->PPANo : "",
                'PPKet'         => isset($row->PPKet) ? $row->PPKet : "",
                'PPLock'        => isset($row->PPLock) ? $row->PPLock : "",
                'PPUsr'         => isset($row->PPUsr) ? $row->PPUsr : "",
                'PPUsrNm'       => isset($row->PPUsrNm) ? $row->PPUsrNm : "",
                'SaANo'         => isset($row->SaANo) ? $row->SaANo : "",
                'SaNm'          => isset($row->SaNm) ? $row->SaNm : "",
                'ppapptime'     => isset($row->PPAppTime) ? $row->PPAppTime : "",
                'ppappusr'      => isset($row->PPAppUsrNm) ? $row->PPAppUsrNm : "",
                'PPLsUsrNm'     => isset($row->PPLsUsrNm) ? $row->PPLsUsrNm : "",
                'PPLsUpd'       => isset($row->PPLsUpd) ? $row->PPLsUpd : "",
                'PPAppKet'      => isset($row->PPAppKet) ? $row->PPAppKet : "",
            );

            $this->load->view('pp/detpp_form', $data);
            $this->load->view('modal/modal_cari_produk', $data1);
        } else {
            echo "notfound";
        }
    }

    public function delete() 
    {
        if ($_POST) {
            $id = $this->input->post("poano");
            $row = $this->Pp_model->get_by_id($id);
            if ($row) {
                if ($row->POLock=="Y") {
                    echo "lock";
                } else {
                    $this->Pp_model->delete($id);
                    $this->Log_model->log("HAPUS PENGAJUAN PROMO ".$id." SALES: ".$row->SaANo." ".$row->SaNm);
                    echo "OK";
                }
            } else {
                echo "notfound";
            }
        } else {
            echo "notfound";
        }
    }

    public function lock() 
    {
        if ($_POST) {
            $id = $this->input->post("PPANo");
            $row = $this->Pp_model->get_by_id($id);
            if ($row) {
                $lock = $this->Pp_model->lock($id);
                $this->Log_model->log(strtoupper($lock)." PENGAJUAN PROMO ".$id." SALES : ".$row->SaANo." ".$row->SaNm);
                echo $lock;
            } else {
                echo "notfound";
            }
        } else {
            echo "notfound";
        } 
    }

    public function approve() 
    {
        if ($_POST) {
            $id = $this->input->post("poano");
            $row = $this->Pp_model->get_by_id($id);
            if ($row) {
                $apv = $this->Pp_model->approve($id);
                $this->Log_model->log(strtoupper($apv['status'])." PENGAJUAN PROMO ".$id." SALES : ".$row->SaANo." ".$row->SaNm);
                echo json_encode($apv);
            } else {
                echo json_encode(['status' => "nf"]);
            }
        } else {
            echo json_encode(['status' => "nf"]);
        } 
    }

    function pdf($id = NULL,$tipe = 'html',$ket = 'setengah')
    {
        if ($id!=NULL) {
            if ($tipe=='pdf') {
                $data = array(
                    'ppdata' => $this->Pp_model->get_by_id(str_replace("_","/",$id)),
                    'pp_pd'  => $this->Pp_model->get_produk_pp(str_replace("_","/",$id)),
                    'ket'    => $ket
                );
                $html = $this->load->view('pp/pp_pdf', $data, TRUE);
                $this->load->library('pdf');
                $pdf = $this->pdf->load();
                $pdf->WriteHTML($html);
                $pdf->Output();
            } else {
                $data = array(
                    'ppdata' => $this->Pp_model->get_by_id(str_replace("_","/",$id)),
                    'pp_pd'  => $this->Pp_model->get_produk_pp(str_replace("_","/",$id)),
                    'ket'    => $ket
                );
                $this->load->view('pp/pp_pdf', $data);
            }
        } else {
            echo "notfound";
        }
    }

    public function get_formula()
    {
        $id = $this->input->post("id");
        $harga = $this->input->post("harga");
        $seq = $this->input->post("seq");
        $inseq = $this->input->post("inseq");
        $qty_paket = $this->input->post("qty");
        $akses = $this->input->post("akses");
        $dtfml = $this->db->select("a.DetQty, d.MrNm, a.PdANo fmlid, b.*, c.PdHrgJKNet, c.PdHrgBeliNet, c.PdHrgPL, c.PdHrgJKMinNet")
        ->from("mspdformula a")
        ->join("msprod b","a.DetPdANo=b.PdANo")
        ->join("mspdhrg c","b.PdANo=c.PdANo")
        ->join("msmerk d","b.MrANo=d.MrANo","left")
        ->where("a.PdANo",$id)
        ->get()->result();

        $hrgfml = str_replace(',', '', $harga);

        $hrgasli = 0;
        foreach ($dtfml as $row) {
            $hrgasli += ($row->DetQty * $row->PdHrgBeliNet);
        }
        $dis = ($hrgasli - $hrgfml) / $hrgasli * 100;

        $hrg_total = 0;
        $i = 0; $jml_dt = count($dtfml);
        foreach ($dtfml as $row) {
            $i++;
            if ($i == $jml_dt) {  
                $hrg_sat = ($hrgfml - $hrg_total) / $row->DetQty;
            } else {
                $hrg_sat = round($row->PdHrgBeliNet - ($dis/100*$row->PdHrgBeliNet), 2);
            }

            echo '<tr onclick="edit_pdpp($(this),'.$seq.')">';
            echo '<td class="text-center">'.$seq.'</td>';
            echo '<td class="text-center">
            <a href="javascript:void(0);" title="Hapus Produk" onclick="hapus_produk($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i> </a>
            </td>';
            echo '
            <td class="text-center">Y</td>
            <td class="text-center">'.$row->PdANo.'</td>
            <td>'.$row->PdNm.'</td>
            <td>'.$row->MrNm.'</td>
            <td class="text-center">'.$row->PdSat.'</td>
            <td></td>
            <td class="text-right">
            <span class="nett">'.rp($hrg_sat).'</span>
            <span style="display:none" class="hjk">'.$row->PdHrgJKNet.'</span>
            <span class="pl" style="display:none">'.$row->PdHrgPL.'</span>
            <span class="hbeli" style="display:none">'.$row->PdHrgBeliNet.'</span>
            <span class="seq" style="display:none">'.$seq.'</span>
            <input type="hidden" class="inPdANo" name="PdANo['.$seq.']" value="'.$row->PdANo.'">
            <input type="hidden" class="inPdSeri" name="PdSeri['.$seq.']" value="">
            <input type="hidden" class="innett" name="nett['.$seq.']" value="'.$hrg_sat.'">
            <input type="hidden" class="inDPOQty" name="DPOQty['.$seq.']" value="'.($qty_paket*$row->DetQty).'">
            <input type="hidden" class="inhpp" name="hpp['.$seq.']" value="'.$row->PdHrgBeliNet.'">
            <input type="hidden" class="inseq" name="inseq['.$seq.']" value="'.($inseq).'">
            <input type="hidden" class="inqtybm" name="qtybm['.$row->DPPSeq.']" value="0">
            </td>
            <td class="text-right">'.($qty_paket*$row->DetQty).'</span></td>
            <td class="text-right">0</td>';
            echo '<td class="text-right text-bold">'.rp(($qty_paket*$row->DetQty)*$hrg_sat).'</td>
            <td class="text-right"></td>
            </tr>';
            $seq++; 
            $hrg_total += ($row->DetQty*$hrg_sat);
            $inseq++;
        }
    }

    function get_produk_pp($akses = NULL)
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $q = $this->Pp_model->get_produk_pp($this->input->post("POANo"));
            $no=0;
            foreach ($q as $row) {
                $no++; $i=$no;
                echo '<tr onclick="edit_pdpo($(this),'.$row->DPPSeq.')">
                <td class="text-center">'.$no.'</td>';
                if ($akses!="read") {
                    echo '
                    <td class="text-center">
                    <a href="javascript:void(0);" title="Hapus Produk PO" onclick="hapus_produk($(this))" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i></a>
                    </td>';
                }else{
                    echo '
                    <td style="display:none"></td>';
                }
                echo '
                <td class="text-center">'.$row->PdFormula.'</td>
                <td class="text-center">'.$row->PdANo.'</td>
                <td>'.$row->PdNm.'</td>
                <td>'.$row->MrNm.'</td>
                <td class="text-center">'.$row->PdSat.'</td>
                <td>'.$row->PdSeri.'</td>';
                echo'
                <td class="text-right">
                <span class="nett">'.number_format($row->DPPHrgSatNet,2,'.',',').'</span>
                <span class="pl" style="display:none">'.rp($row->PdHrgPL).'</span>
                <span class="hbeli" style="display:none">'.$row->PdHrgBeliNet.'</span>
                <span class="hdpp" style="display:none">'.rp($row->DPPDPP).'</span>
                <span class="seq" style="display:none">'.$row->DPPSeq.'</span>
                <input type="hidden" class="inPdANo" name="PdANo['.$i.']" value="'.$row->PdANo.'">
                <input type="hidden" class="inPdSeri" name="PdSeri['.$i.']" value="'.$row->PdSeri.'">
                <input type="hidden" class="innett" name="nett['.$i.']" value="'.$row->DPPHrgSatNet.'">
                <input type="hidden" class="inDPOQty" name="DPOQty['.$i.']" value="'.$row->DPPQty.'">
                <input type="hidden" class="indpp" name="dpp['.$i.']" value="'.$row->DPPDPP.'">
                <input type="hidden" class="inhpp" name="hpp['.$i.']" value="'.$row->PdHrgBeliNet.'">
                <input type="hidden" class="inseq" name="inseq['.$i.']" value="'.$row->DPPSeq.'">
                </td>';
                echo'<td class="text-right">'.$row->DPPQty.'</span></td>
                <td class="text-right">'.$row->DPPQtyBM.'</td>';
                if (cek_akses('hpp')){
                    echo'<td class="text-right">'.number_format($row->DPPQty*$row->DPPHrgSatNet,2,'.',',').'</td>';
                }
                echo'<td class="text-center">N</td>
                </tr>';
            }
        }
    }

}

