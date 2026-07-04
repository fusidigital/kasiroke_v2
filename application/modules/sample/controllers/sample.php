<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class Sample extends CI_Controller
{
    function __construct()
    {
        parent::__construct(); 
        $this->load->model(array('Log_model','Sample_model')); 
        cek_session();
    }
    private function clear_tempo()
    {
        $this->Sample_model->clear_tempo();
    }
    public function index($draft=0)
    {
        if(cek_akses('sq')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'sample/search';
        $this->ajax_pagination->initialize($config);
        $new_so_no = $this->Sample_model->get_new_soID("SQ");
        //get the posts data
        $data = array(
            'so_data'   => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
            'button'    => 'Simpan Transaksi',
            'action'    => site_url('sample/create_action/'),
            'SOANo'     => $new_so_no,
            'BSOANo'    => null,
            'SOTgl'     => null,
            'DSOstBL'   => null, 
            'SOKet'     => null,
            'SOValue'   => null,
            'SOTglFnlz' => null,
            'DSOstBL'   => null,
            'DSOstPromo'=> null,
            'SOKet'     => null,
            'SOKetFnlz' => null,
            'SaANo'     => null,
            'SaNm'      => null,
            'CsANo'     => null,
            'CsNm'      => null,
            'CsMbNo'    => null,
            'CsMbNm'    => null,
            'SOAlmt'    => null,
            'terkirim'  => null,
            'totalnilai'=> null,
            'tidakterkirim' => null,
            'CsLimit'   => null,
            'draft'     => $draft
        );
        $this->load->view('template');
        $this->load->view('sample/detsq_list', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }
    public function search($pg=0)
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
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
            $param = array($field[0] => $value[0]);
            for ($i=0; $i < count($field); $i++) { 
                $param[$field[$i]] = $value[$i];
            }
            $totalRec = 20;
            if ($this->input->post('limit')=="true") {
                $start = 0;
                if ($totalRec > $this->perPage) {
                    $totalRec = $this->perPage;
                }
            }else{
                $totalRec = $this->Sample_model->total_rows($q, $param);
            }
            $order = "ASC";
            if ($this->input->post('desc')=="true") {
                $order = "DESC";
            }
            $so = $this->Sample_model->get_limit_data($this->perPage, $start, $q, $param);
            //pagination configuration
            $config['target']      = '#tbl_data';
            $config['keyword']     = '#keyword';
            $config['num_links']   = 10;
            $config['base_url']    = base_url().'sq/search';
            $config['total_rows']  = $totalRec;
            $config['per_page']    = $this->perPage;
            $this->ajax_pagination->initialize($config);
            //get the posts data
            $data = array(
                'so_data' => $so,
                'q' => $q,
                'pagination' => $this->ajax_pagination->create_links(),
                'total_rows' => $config['total_rows'],
                'start' => $start,
            );
            $this->load->view('sample/ajax_list', $data, FALSE);
        }
    }
    public function read() 
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $id = $this->input->post('SOANo');
            $getid = $this->Sample_model->get_id_so(str_replace("_","/",$id));
            $row = $this->Sample_model->get_by_id(str_replace("_","/", isset($getid->SOANo) ?$getid->SOANo: ""));
            $data = array(
                'button' => 'read',
                'BSOANo' =>  '',
                'SOANo' => isset($row->SOANo) ? $row->SOANo : "",
                'RefSO' => isset($row->RefSO) ? $row->RefSO : "",
                'SOTgl' => isset($row->SOTgl) ? $row->SOTgl : "",
                'SOTipe' => isset($row->SOTipe) ? $row->SOTipe : "",
                'SOValue' => isset($row->SOValue) ? rp($row->SOValue) : "",
                'DSOstBL' => isset($row->DSOstBL) ? $row->DSOstBL : "",
                'DSOstPromo' => isset($row->DSOstPromo) ? $row->DSOstPromo : "",
                'SOKet' => isset($row->SOKet) ? $row->SOKet : "",
                'SOKetFnlz' => isset($row->SOKetFnlz) ? $row->SOKetFnlz : "",
                'SOTglFnlz' => isset($row->SOTglFnlz) ? $row->SOTglFnlz : "",
                'SaANo' => isset($row->SOSales) ? $row->SOSales : "",
                'SaNm' => isset($row->SaNm) ? $row->SaNm : "",
                'CsANo' => isset($row->CsANo) ? $row->CsANo : "",
                'CsNm' => isset($row->CsNm) ? $row->CsNm : "",
                'SOCsNm' => isset($row->SOCsNm) ? $row->SOCsNm : "",
                'CsMbNo' => isset($row->CsMbNo) ? $row->CsMbNo : "",
                'CsMbNm' => isset($row->CsMbNm) ? $row->CsMbNm : "",
                'SOAlmt' => isset($row->SOAlmt) ? $row->SOAlmt : "",
                'CsLimit'   => isset($row->CsLimit) ? $row->CsLimit : "",
                'user'     => $this->Log_model->lastuser("trso","SOLsUsr","SOANo",(isset($row->SOANo) ? $row->SOANo : "")),
                'tgl' =>    isset($row->SOLsUpd) ? last_tgl($row->SOLsUpd) : "",
                'SOTag' => isset($row->SOTag) ? $row->SOTag : "",
                'SOHK' => isset($row->SOHK) ? $row->SOHK : "",
                'SOFP' => isset($row->SOFP) ? $row->SOFP : "",
                'nohp' => isset($row->nohp) ? $row->nohp : "",
            );
            $this->load->view('sample/detsq_read', $data);
        }
    }
    public function create($draft=0) 
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            // var_dump($draft);die;
            $data = array(
                'button' => 'simpan',
                'action' => site_url('sq/create_action/'),
                'SOANo' => null,
                'BSOANo' => null,
                'SOTgl' => date("Ymd"),
                'DSOstBL' => null, 
                'SOKet' => null,
                'SOValue' => null,
                'SOTglFnlz' =>null,
                'DSOstBL'=> null,
                'DSOstPromo'=> null,
                'SOKet'=> null,
                'SOKetFnlz'=> null,
                'SaANo'=> null,
                'SaNm'=> null,
                'CsANo'=> null,
                'SOCsNm' => null,
                'CsNm'=> null,
                'CsMbNo' => null,
                'CsMbNm'=> null,
                'SOAlmt' => null,
                'CsLimit'   => null,
                'user'  => null,
                'tgl'   => null,
                'SOTag' => null,
                'SOTipe' => "",
                'nohp' => "",
                'SOHK' => "",
                'SOFP' => "N",
            );
            if($draft!='0') {
                $seq = base64_decode(strtr($draft, '-_', '+/'), false);
                $d = $this->db->select('d.*, c.CsNm, s.SaNm')
                ->join('mscust c', 'd.CsANo=c.CsANo')
                ->join('mssales s', 'd.SOSales=s.SaANo')
                ->where('SOUsr', $this->session->userdata("user_id"))
                ->where('ip', $this->session->userdata('deviceid'))
                ->where('seq', $seq)
                ->get('trdraftsq d')->result();
                $data['header'] = count($d)>0 ? $d[0] : null;
            }
            $this->load->view('sample/detsq_form', $data);
        }
    }
    public function create_action() {
        $this->db->trans_start();
        $SOANo = $this->input->post('SOANo');
        $user = $this->session->userdata("user_id");
        $ip = $this->session->userdata("deviceid");
        // $action = $this->input->post('action')=='simpan' ? 'inssq' : $this->input->post('action');
        $action = $this->input->post('action');
        $trso = array(
            'SOANo' => $SOANo,
            'SOTgl' => ($this->input->post('SOTgl')!=""?tgl_convert($this->input->post('SOTgl')):date('Ymd')),
            'SOJam' => date('H:i'),
            'CsANo' => $this->input->post('csno'),
            'SOCsNm' => $this->input->post('csnm'),
            'SOAlmt' => $this->input->post('so_alamat'),
            'SOKet' => $this->input->post('SOKet'),
            'SOTipe' => ($this->input->post('SOTipe')!=""?$this->input->post('SOTipe'):"K"),
            'SOPOS' => 'N',
            'SOSales' => $this->input->post('SaANo'),
            'SOLsUpd' => date('ymdHi'),
            'SOLsUsr' => $user,
            'SOTag' => $this->input->post('SOTag'),
            'SOTglFnlz' => '',
            'SOPrnFnlz' => '0',
            'SOValue' => convert_rupiah($this->input->post('SOValue')),
            'SOKetFnlz' => '',
            'SOUsr' => $user,
            'SOprmVou' => '0',
            'SOTotByr' => '0',
            'SOCsPoin' => '0',
            'SOprmLDw' => "0",
            'SOHK' => "N",
            'SOCop' => 'N',
            'SOFP' => $this->input->post('SOFP'),
            'nohp' => $this->input->post('nohp'),
        );
        if ($SOANo=="" || $SOANo==null) {
            $SOANo = $this->Sample_model->get_new_soID();
            $trso['SOANo'] = $SOANo;
            $ket = "i";
            $this->Sample_model->insert($trso);
        } else {
            $ket = "u";
            $this->Sample_model->update($SOANo,$trso);
        }
        if ($SOANo!="" && $SOANo!="0") { 
            $this->db->query("DELETE FROM detsq WHERE SOANo='$SOANo'"); 
        }
        $tempo = $this->db->query("SELECT * from tempo WHERE user='$user' and ip='$ip' and status='$action'");
        $seq=1;
        foreach ($tempo->result() as $row) {
            $grp = json_decode($row->pdsat, true);
            $det = array(
                'SOANo'     => $SOANo,
                'DSOSeq'    => $seq++,
                'PdANo'     => $row->pdano,
                'PdSeri'    => $row->seri,
                'DSOPs1'    => convert_rupiah($row->dis1),
                'DSOPs2'    => convert_rupiah($row->dis2),
                'DSOPs3'    => convert_rupiah($row->dis3),
                'DSORp'     => convert_rupiah($row->disrp),
                'DSOHrgSatNet' => convert_rupiah($grp['nett']),
                'DSOHjkMin' => convert_rupiah($row->hjkmin),
                'DSOQty'    => $row->qty,
                'DSOQtyKrm' => 0,
                'DSOQtyRJ' => 0,
                'waktu' => date('Y-m-d H:i:s'),
                'DSOHPP'    => convert_rupiah($row->hpp),
                'DSOstBL'   => 'N',
                'DSOstPromo'=> 'N',
                'status_group_gudang'=> 'N',
                'nilai_gudang'=> '',
                'DSOKirim'  => $row->indent,
                'pb'        => $row->pb,
                'app'       => 'OK',
                'DSOGdg'    => $row->gudang,
                'createAt'  => date('Y-m-d H:i:s'),
            );
            $this->db->insert("detsq", $det);
        }        
        if($ket=="i") {
            $this->Log_model->log("CREATE SQ ".$SOANo." Customer: ".$this->input->post('csnm')." tot :".$this->input->post('SOValue'));
            echo "simpan|".$SOANo;
        } else {
            $this->Log_model->log("EDIT SQ ".$SOANo." Customer: ".$this->input->post('csnm')." SALES: ".$this->input->post('SaANo'));
            echo "edit|".$SOANo;
        }
        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE) {
            echo "ERROR: ".$this->db->_error_message();
        } else {
            $this->db->query("DELETE FROM tempo WHERE user='$user' and ip='$ip' and status='$action'");
        }
    }
    public function create_action_bak() {
        var_dump($this->input->post());
        $this->db->trans_start();
        $SOANo = $this->input->post('SOANo');
        $user = $this->session->userdata("user_id");
        $ip = $this->session->userdata("deviceid");
        $action = 'inssq';
        $trso = array(
            'SOANo' => $SOANo,
            'SOTgl' => ($this->input->post('SOTgl')!=""?tgl_convert($this->input->post('SOTgl')):date('Ymd')),
            'SOJam' => date('H:i'),
            'CsANo' => $this->input->post('csno'),
            'SOCsNm' => $this->input->post('csnm'),
            'SOAlmt' => $this->input->post('so_alamat'),
            'SOKet' => $this->input->post('SOKet'),
            'SOTipe' => ($this->input->post('SOTipe')!=""?$this->input->post('SOTipe'):"K"),
            'SOPOS' => 'N',
            'SOSales' => $this->input->post('SaANo'),
            'SOLsUpd' => date('ymdHi'),
            'SOLsUsr' => $user,
            'SOTag' => $this->input->post('SOTag'),
            'SOTglFnlz' => '',
            'SOPrnFnlz' => '0',
            'SOValue' => convert_rupiah($this->input->post('SOValue')),
            'SOKetFnlz' => '',
            'SOUsr' => $user,
            'SOprmVou' => '0',
            'SOHK' => "N",
            'SOCop' => 'N',
            'SOFP' => $this->input->post('SOFP'),
        );
        if ($SOANo=="" || $SOANo==null) {
            $SOANo = $this->Sample_model->get_new_soID();
            $trso['SOANo'] = $SOANo;
            $ket = "i";
            $this->Sample_model->insert($trso);
        } else {
            $ket = "u";
            $this->Sample_model->update($SOANo,$trso);
        }
        if ($SOANo!="" && $SOANo!="0") { 
            $this->db->query("DELETE FROM detsq WHERE SOANo='$SOANo'"); 
        }
        $tempo = $this->db->query("SELECT * from tempo WHERE user='$user' and ip='$ip' and status='$action'");
        if ($ket=="i") {
            $seq=1;
            foreach ($tempo->result() as $row) {
                $grp = json_decode($row->pdsat, true);
                $det = array(
                    'SOANo'     => $SOANo,
                    'DSOSeq'    => $seq++,
                    'PdANo'     => $row->pdano,
                    'PdSeri'    => $row->seri,
                    'DSOPs1'    => convert_rupiah($row->dis1),
                    'DSOPs2'    => convert_rupiah($row->dis2),
                    'DSOPs3'    => convert_rupiah($row->dis3),
                    'DSORp'     => convert_rupiah($row->disrp),
                    'DSOHrgSatNet' => convert_rupiah($grp['nett']),
                    'DSOHjkMin' => convert_rupiah($row->hjkmin),
                    'DSOQty'    => $row->qty,
                    'DSOQtyKrm' => 0,
                    'DSOHPP'    => convert_rupiah($row->hpp),
                    'DSOstBL'   => 'N',
                    'DSOstPromo'=> 'N',
                    'DSOKirim'  => $row->indent,
                    'pb'        => $row->pb,
                    'app'       => 'OK',
                    'DSOGdg'    => $row->gudang,
                );
                $this->db->insert("detsq", $det);
            }        
            $this->Log_model->log("CREATE SQ ".$SOANo." Customer: ".$this->input->post('csnm')." tot :".$this->input->post('SOValue'));
            echo "simpan|".$SOANo;
        } elseif ($ket=="u") {
            $seq=1;
            foreach ($tempo->result() as $row) {
                $grp = json_decode($row->pdsat, true);
                $det = array(
                    'SOANo'     => $SOANo,
                    'DSOSeq'    => $seq++,
                    'PdANo'     => $row->pdano,
                    'PdSeri'    => $row->seri,
                    'DSOPs1'    => convert_rupiah($row->dis1),
                    'DSOPs2'    => convert_rupiah($row->dis2),
                    'DSOPs3'    => convert_rupiah($row->dis3),
                    'DSORp'     => convert_rupiah($row->disrp),
                    'DSOHrgSatNet' => convert_rupiah($grp['nett']),
                    'DSOHjkMin' => convert_rupiah($row->hjkmin),
                    'DSOQty'    => $row->qty,
                    'DSOQtyKrm' => 0,
                    'DSOHPP'    => convert_rupiah($row->hpp),
                    'DSOstBL'   => 'N',
                    'DSOstPromo'=> 'N',
                    'DSOKirim'  => $row->indent,
                    'pb'        => $row->pb,
                    'app'       => 'OK',
                    'DSOGdg'    => $row->gudang,
                );
                $this->db->insert("detsq", $det);
            }           
            $this->Log_model->log("EDIT SQ ".$SOANo." Customer: ".$this->input->post('csnm')." SALES: ".$this->input->post('SaANo'));
            echo "edit|".$SOANo;
        }
        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE) {
            echo "ERROR: ".$this->db->_error_message();
        } else {
            $this->db->query("DELETE FROM tempo WHERE user='$user' and ip='$ip' and status='$action'");
        }
    }
    public function insert_detail() {
        $btn = $this->input->post('btn');
        $seq = $this->input->post('seq');
        $grp = array(
            'satn'     => $this->input->post('pdsat'),
            'fml'      => $this->input->post('pdfml'),
            'nett'     => convert_rupiah($this->input->post('nett')),
            'hjknet'   => $this->input->post('hjknet'),
            'hpl'      => $this->input->post('hpl'),
            'qtykirim' => $this->input->post('qtykirim'),
            'qtyrj'    => $this->input->post('qtyrj'),
            'promo'    => $this->input->post('promo'),
            'GdANo'    => $this->input->post('GdANo'),
            'GdNm'     => $this->input->post('GdNm'),
            'kirim'    => $this->input->post('kirim')
        );
        $det = array(
            'pdano' => $this->input->post('pdano'),
            'pdnm'  => $this->input->post('pdnm'),
            'merk'  => $this->input->post('merk'),
            'pdsat' => json_encode($grp),
            'seri'  => $this->input->post('seri'),
            'dis1'  => $this->input->post('dis1'),
            'dis2'  => $this->input->post('dis2'),
            'dis3'  => $this->input->post('dis3'),
            'disrp' => $this->input->post('disrp'),
            'hjk'   => convert_rupiah($this->input->post('hjk')),
            'hjkmin'=> convert_rupiah($this->input->post('hjkmin')),
            'hpp'   => convert_rupiah($this->input->post('hpp')),
            'qty'   => $this->input->post('qty'),
            'indent'=> $this->input->post('bwl'),
            'pb'    => $this->input->post('pb'),
            'gudang'=> $this->input->post('gudang'),
            'total' => convert_rupiah($this->input->post('total')),
            'ip'    => $this->session->userdata('deviceid'),
            'user'  => $this->session->userdata("user_id"),
            'tgl'   => date('Ymd'),
            'status' => $btn,
        );
        if ($seq=="0") {
            $this->db->insert("tempo",$det);
            echo "simpan";
        }else{
            $this->db->where("seq", $seq);
            $this->db->update("tempo", $det);
            echo "edit";
        }
    }

    function get_sq_tempo($akses = NULL) {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $where = array(
                'ip' => $this->session->userdata('deviceid'),
                'user' => $this->session->userdata("user_id"),
                'status' => $akses,
            );
            $q = $this->db->get_where("tempo", $where);
            $i = 0; $seq=0;
            // echo"<pre>";var_dump($q->result());die;
            foreach ($q->result() as $row) {
                $i++;
                $grp = json_decode($row->pdsat, true);
                if($akses=='Update') {
                    switch($grp['kirim']) {
                        case 'I': $grp['kirim'] = "INDENT"; break;
                        case 'K': $grp['kirim'] = "KIRIM Gudang: ".$row->gudang; break;
                        case 'D': $grp['kirim'] = "DO AMBIL"." Gudang:"." ".$row->gudang." (".$row->pb.")"; break;
                        case 'P': $grp['kirim'] = "PO by SO"; break;
                        case 'B': $grp['kirim'] = "BWL : ".$row->gudang." ".$row->pb; break;
                    }
                }
                echo '<tr onclick="edit_pdSO($(this), '.$row->seq.')">';
                echo '<td class="text-center">'.$i.'</td>';
                echo '<td class="text-center">
                <a href="javascript:void(0);" title="Hapus Produk SO" onclick="hapus_produk($(this), '.$row->seq.')" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i> </a>
                </td>';
                echo '
                <td class="text-center">'.$row->gudang.'</td>
                <td class="text-center">'.$grp['fml'].'</td>
                <td class="text-center">'.$row->pdano.'</td>
                <td>'.$row->pdnm.'</td>
                <td>'.$row->merk.'</td>
                <td class="text-center">'.$grp['satn'].'</td>
                <td>'.$row->seri.'</td>
                <td class="text-center">'.$row->dis1.'</td>
                <td class="text-center">'.$row->dis2.'</td>
                <td class="text-center">'.$row->dis3.'</td>
                <td class="text-center">'.$row->disrp.'</td>
                <td class="text-right">
                <span class="nett">'.rp($grp['nett']).'</span>
                <span style="display:none" class="hjk">'.$row->hjk.'</span>
                <span style="display:none" class="hjkmin">'.$row->hjkmin.'</span>
                <span class="pl" style="display:none">'.$grp['hpl'].'</span>
                <span class="hbeli" style="display:none">'.$row->hpp.'</span>
                <span class="seq" style="display:none">'.$seq.'</span>
                <span class="qtykirim" style="display:none">'.$grp['qtykirim'].'</span>
                <span class="qtyrj" style="display:none">'.$grp['qtyrj'].'</span>
                <input type="hidden" class="GdNm" name="GdNm['.$i.']" value="'.$grp['GdNm'].'">
                <input type="hidden" class="GdANo" name="GdANo['.$i.']" value="'.$grp['GdANo'].'">
                <input type="hidden" class="inPdANo" name="PdANo['.$seq.']" value="'.$row->pdano.'">
                <input type="hidden" class="inPdSeri" name="PdSeri['.$seq.']" value="'.$row->seri.'">
                <input type="hidden" class="indis1" name="dis1['.$seq.']" value="'.$row->dis1.'">
                <input type="hidden" class="indis2" name="dis2['.$seq.']" value="'.$row->dis2.'">
                <input type="hidden" class="indis3" name="dis3['.$seq.']" value="'.$row->dis3.'">
                <input type="hidden" class="indisrp" name="disrp['.$seq.']" value="'.$row->disrp.'">
                <input type="hidden" class="innett" name="nett['.$seq.']" value="'.$grp['nett'].'">
                <input type="hidden" class="inhjkmin" name="hjkmin['.$seq.']" value="'.$row->hjkmin.'">
                <input type="hidden" class="inDSOQty" name="DSOQty['.$seq.']" value="'.$row->qty.'">
                <input type="hidden" class="inhpp" name="hpp['.$seq.']" value="'.$row->hpp.'">
                <input type="hidden" class="inqtykirim" name="qtykirim['.$seq.']" value="'.$grp['qtykirim'].'">
                <input type="hidden" class="inqtyrj" name="qtyrj['.$seq.']" value="'.$grp['qtyrj'].'">
                <input type="hidden" class="inseq" name="inseq['.$seq.']" value="'./*($inseq).*/'">
                <input type="hidden" class="inDSOKirim" name="inDSOKirim['.$i.']" value="'.$row->indent.'">
                <input type="hidden" class="inPB" name="inPB['.$i.']" value="'.$row->pb.'">
                <input type="hidden" class="inDSOGdg" name="inDSOGdg['.$i.']" value="'.$row->gudang.'">
                </td>
                <td class="text-right">'.$row->qty.'</span></td>';
                echo '<td class="text-right text-bold">'.rp($row->total).'</td>
                <td style="font-size:10px">'.$grp['kirim'].'</td>
                </tr>';
                $seq++; 
                // $hrg_total += ($row->DetQty*$hrg_sat);
                // $inseq++;
            }
        }
    }
    public function hapus_detail() {
        if($_POST) {
            $this->db->where("PdANo", $this->input->post('kode'));
            $this->db->where("ip", $this->session->userdata('deviceid'));
            $this->db->where("user", $this->session->userdata("user_id"));
            $this->db->where("seq", $this->input->post("seq"));
            $this->db->delete("tempo");
            echo "OK";
        } else {
            echo "notfound";
        }
    }
    public function get_formula() {
        $id        = $this->input->post("id");
        $harga     = $this->input->post("harga");
        $seq       = $this->input->post("seq");
        $inseq     = $this->input->post("inseq");
        $qty_paket = $this->input->post("qty");
        $GdKd      = $this->input->post("GdKd");
        $GdNm      = $this->input->post("GdNm");
        $GdANo     = $this->input->post("GdANo");
        $akses     = $this->input->post("akses");
        $pb        = $this->input->post("pb");
        $DSOKirim  = $this->input->post("DSOKirim");
        $akses     = $this->input->post("akses");
        $btn       = $this->input->post("btn");
        $PdFml     = $this->input->post("PdFml");
        $dtfml     = $this->db->select("a.DetQty, d.MrNm, a.PdANo fmlid, b.*, c.PdHrgJKNet, c.PdHrgBeliNet, c.PdHrgPL, c.PdHrgJKMinNet")
        ->from("mspdformula a")
        ->join("msprod b","a.DetPdANo=b.PdANo")
        ->join("mspdhrg c","b.PdANo=c.PdANo")
        ->join("msmerk d","b.MrANo=d.MrANo","left")
        ->where("a.PdANo",$id)
        ->get()->result();
        $kirim = $DSOKirim;
        if ($DSOKirim=="I") {
            $kirim = "INDENT";
        }elseif($DSOKirim=="K"){
            $kirim = "KIRIM Gudang: ".$GdKd;
        }elseif($DSOKirim=="D"){
            $kirim = "DO AMBIL"." Gudang:"." ".$GdKd." (".$pb.")";
        }elseif($DSOKirim=="P"){
            $kirim = "PO by SO";
        }elseif($DSOKirim=="B"){
            $kirim = "BWL : ".$GdKd." ".$pb;
        }
        $hrgfml = str_replace(',', '', $harga);
        //hitung sum harga asli
        $hrgasli = 0;
        // $hppasli = 0;
        foreach ($dtfml as $row) {
            $hrgasli += ($row->DetQty * $row->PdHrgJKNet);
        // $hppasli += ($row->DetQty * $row->PdHrgBeliNet);
        }
        $dis = ($hrgasli - $hrgfml) / $hrgasli * 100;
        $hrg_total = 0;
        $i = 0; $jml_dt = count($dtfml);
        $this->db->trans_start();
        foreach ($dtfml as $row) {
            $i++;
            if ($i == $jml_dt) {  
                $hrg_sat = ($hrgfml - $hrg_total) / $row->DetQty;
            } else {
                $hrg_sat = round($row->PdHrgJKNet - ($dis/100*$row->PdHrgJKNet), 2);
            }
            $grp = array(
                'satn'     => $row->PdSat,
                'fml'      => $PdFml,
                'nett'     => convert_rupiah(rp($hrg_sat)),
                'hjknet'   => $row->PdHrgJKNet,
                'hpl'      => $row->PdHrgPL,
                'qtykirim' => $this->input->post('qtykirim'),
                'qtyrj'    => $this->input->post('qtyrj'),
                'promo'    => '',
                'GdANo'    => $GdANo,
                'GdNm'     => $GdNm,
                'kirim'    => $DSOKirim
            );
            $det = array(
                'pdano' => $row->PdANo,
                'pdnm'  => $row->PdNm,
                'merk'  => $row->MrNm,
                'pdsat' => json_encode($grp),
                'seri'  => '',
                'dis1'  => $this->input->post('dis1'),
                'dis2'  => $this->input->post('dis2'),
                'dis3'  => $this->input->post('dis3'),
                'disrp' => $this->input->post('disrp'),
                'hjk'   => convert_rupiah($row->PdHrgJKNet),
                'hjkmin'=> convert_rupiah($row->PdHrgJKMinNet),
                'hpp'   => convert_rupiah($row->PdHrgBeliNet),
                'qty'   => ($qty_paket*$row->DetQty),
                'indent'=> $this->input->post('bwl'),
                'pb'    => $this->input->post('pb'),
                'gudang'=> $GdKd,
                'total' => convert_rupiah(rp(($qty_paket*$row->DetQty)*$hrg_sat)),
                'ip'    => $this->session->userdata('deviceid'),
                'user'  => $this->session->userdata("user_id"),
                'tgl'   => date('Ymd'),
                'status'=> $btn,
            );
            $this->db->insert("tempo", $det);
            $hrg_total += ($row->DetQty*$hrg_sat);
            $inseq++;
        }
        $this->db->trans_complete();
        if ($seq=="0") {
            echo "simpan";
        }else{
            $this->db->where("seq", $seq)->delete("tempo");
            echo "edit";
        }
    }
    public function update() {
        $id = $this->input->post('SOANo');
        $row = $this->Sample_model->get_by_id(str_replace("_","/",$id));
        $data = array(
            'button' => 'Update',
            'action' => site_url('sq/create_action'),
            'SOANo' => set_value('SOANo', $row->SOANo),
            'SOTotByr' => set_value('SOTotByr', $row->SOTotByr),
            'SOTgl' => set_value('SOTgl', $row->SOTgl),
            'SOTipe' => set_value('SOTipe', $row->SOTipe),
            'SOValue' => set_value('SOValue', rp($row->SOValue)),
            'DSOstBL' => set_value('DSOstBL', $row->DSOstBL),
            'DSOstPromo' => set_value('DSOstPromo', $row->DSOstPromo),
            'SOKet' => set_value('SOKet', $row->SOKet),
            'SOKetFnlz' => set_value('SOKetFnlz', $row->SOKetFnlz),
            'SOTglFnlz' => $row->SOTglFnlz,
            'SaANo' => set_value('SOSales', $row->SOSales),
            'SaNm' => set_value('SaNm', $row->SaNm),
            'CsANo' => set_value('CsANo', $row->CsANo),
            'CsNm' => set_value('CsNm', $row->CsNm),
            'SOCsNm' => set_value('CsNm', $row->SOCsNm),
            'CsMbNo' => set_value('CsMbNo', $row->CsMbNo),
            'CsMbNm' => set_value('CsMbNm', $row->CsMbNm),
            'SOAlmt' => set_value('SOAlmt', $row->SOAlmt),
            'CsLimit'   => set_value('CsLimit', $row->CsLimit),
            'user'     => $this->Log_model->lastuser("trso","SOLsUsr","SOANo",(isset($row->SOANo) ? $row->SOANo : "")),
            'tgl' =>    isset($row->SOLsUpd) ? last_tgl($row->SOLsUpd) : "",
            'SOTag' => set_value('SOTag', $row->SOTag),
            'SOHK' => isset($row->SOHK) ? $row->SOHK : "",
            'SOFP' => isset($row->SOFP) ? $row->SOFP : "",
            'nohp' => isset($row->nohp) ? $row->nohp : "",
        );
        $this->load->view('sample/detsq_form', $data);
    }
    public function delete() 
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else if ($_POST) {
            $id = $this->input->post("SOANo");
            if ($id!="" && $id!="0") {
                $row = $this->Sample_model->get_by_id($id);
                if ($row) {
                    $this->Sample_model->delete($id);
                    $this->Log_model->log("HAPUS SQ ".$id." ");
                    echo "OK";
                } else {
                    echo "notfound";
                }
            }
        } else {
            exit('No post data allowed');
        }
    }
    function cari_customer(){
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $keyword = $this->input->get("query",TRUE);
            $data = $this->db->query("SELECT * FROM mscust 
                where CsLock!='Y' and (CsNm like '%".$keyword."%' or CsMbNo like '%".$keyword."%' or CsANo like '%".$keyword."%') limit 20");
                $arr['query'] = $keyword;
                foreach($data->result() as $row){
                    $arr['suggestions'][] = array(
                        'value'     => $row->CsNm.' - '.$row->CsANo,
                        'id'        => $row->CsANo,
                        'nama'      => $row->CsNm,
                        'CsAlmt'      => $row->CsAlmt,
                        'CsMbNo'      => $row->CsMbNo,
                        'CsMbNm'      => $row->CsMbNm,
                        'CsLimit'     => $row->CsLimit,  
                    );
                }
                if ($data->num_rows()>0) {
                    echo json_encode($arr);
        } else { // jika tidak ditemukan
            $arr['suggestions'][] = array(
                'value'     => "Customer tidak ditemukan",
                'id'        => "",
                'nama'      => "",
                'CsMbNo'      => "",
                'CsMbNm'      => "",
                'CsAlmt'      => "",
                'CsLimit'     => "",
            );
            echo json_encode($arr);
        }
    }
}
function cari_member(){
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM mscust 
            where CsLock!='Y' and (CsMbNo like '%".$keyword."%' or CsANo like '%".$keyword."%') limit 20");
            $arr['query'] = $keyword;
            foreach($data->result() as $row){
                $arr['suggestions'][] = array(
                    'value'     => $row->CsMbNo."-".$row->CsANo,
                    'id'        => $row->CsANo,
                    'nama'      => $row->CsNm,
                    'CsAlmt'      => $row->CsAlmt,
                    'CsMbNo'      => $row->CsMbNo,
                    'CsMbNm'      => $row->CsMbNm,
                    'CsLimit'     => $row->CsLimit,  
                );
            }
            if ($data->num_rows()>0) {
                echo json_encode($arr);
        } else { // jika tidak ditemukan
            $arr['suggestions'][] = array(
                'value'     => "Member tidak ditemukan",
                'id'        => "",
                'nama'      => "",
                'CsMbNo'      => "",
                'CsMbNm'      => "",
                'CsAlmt'      => "",
                'CsLimit'     => "",
            );
            echo json_encode($arr);
        }
    }
}
function cekpromoA($no=NULL){
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $tgl1 = tgl_convert($this->input->post('SOTgl'));
        $MrANo = $this->input->post('merk');
        $data = $this->db->query("SELECT * FROM trdisc t 
            LEFT JOIN 
            (SELECT a.DcANo, a.PdANo FROM detdiscprod a
                UNION ALL
                SELECT a.DcANo, b.PdANo FROM detdiscmerk a
                LEFT JOIN msprod b ON a.MrANo=b.MrANo ) p ON t.DcANo=p.DcANo
            WHERE t.DcLock='N'
            and (t.DcAkum='A' or t.DcAkum='B')
            AND $tgl1 BETWEEN DcTgl1 AND DcTgl2
            and (p.PdANo='$no')
            order by DcJns desc, t.DcLsUpd desc");
        $arr = array(
        );
        $jns="";
        foreach($data->result() as $row){
            if ($row->DcAkum=="A") {
                $jns  = "Diskon Member";
            }
            $arr[] = array(
                'DcKet'  => 'Selamat Anda Dapat Promo '.$jns.' '.$row->DcKet,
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
                'DcInclHPP' => $row->DcInclHPP,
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
function cekpromo($no=NULL){
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $tgl1 = tgl_convert($this->input->post('SOTgl'));
        $MrANo = $this->input->post('merk');
        $data = $this->db->query("SELECT * FROM trdisc t 
            LEFT JOIN 
            (SELECT a.DcANo, a.PdANo FROM detdiscprod a
                UNION ALL
                SELECT a.DcANo, b.PdANo FROM detdiscmerk a
                LEFT JOIN msprod b ON a.MrANo=b.MrANo) p ON t.DcANo=p.DcANo
            WHERE t.DcLock='N'
            AND (t.DcAkum='U' or t.DcAkum='C')
            AND $tgl1 BETWEEN DcTgl1 AND DcTgl2
            and (p.PdANo='$no')
            order by DcJns desc, t.DcLsUpd desc");
        $arr = array(
        );
        foreach($data->result() as $row){
            $jns="";
            if ($row->DcAkum=="A") {
                $jns  = "Diskon Member";
            }
            $arr[] = array(
                'DcKet'  => 'Selamat Anda Dapat Promo '.$jns.' '.$row->DcKet,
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
                'DcInclHPP' => $row->DcInclHPP,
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
function cari(){
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM msprod p
            LEFT JOIN msmerk m ON m.MrANo=p.MrANo
            LEFT JOIN msjnsprod j ON j.JnsANo=p.JnsANo
            LEFT JOIN mssupp s ON s.SpANo=p.SpANo
            LEFT JOIN mspdhrg h ON h.PdANo=p.PdANo
            where p.PdLock!='Y' and (p.PdANo like '%".$keyword."%' or p.PdNm like '%".$keyword."%') limit 20");
            $arr['query'] = $keyword;
            foreach($data->result() as $row){
                $arr['suggestions'][] = array(
                    'value'     => $row->PdANo.' - '.$row->PdNm.' - '.$row->MrNm.' - '.$row->PdSat,
                    'id'        => $row->PdANo,
                    'nama'      => $row->PdNm,
                    'satuan'    => $row->PdSat,
                    'merk'      => $row->MrNm,
                    'pl'        => $row->PdHrgPL,
                    'fml'       => $row->PdFormula,
                    'hjk'       => $row->PdHrgJKNet,
                    'hjkmin'    => $row->PdHrgJKMinNet,
                    'hpp'       => $row->PdHrgBeliNet,
                    'qtykirim'  => 0,
                );
            }
            if ($data->num_rows()>0) {
                echo json_encode($arr);
        } else { // jika tidak ditemukan
            $arr['suggestions'][] = array(
                'value'     => "Produk tidak ditemukan",
                'id'        => "",
                'nama'      => "",
                'satuan'    => "",
                'merk'      => "",
                'pl'        => "0",
                'hjk'       => "0",
                'hjkmin'     => "0",
                'hpp'     => "0",
                'qtykirim'  => 0,
            );
            echo json_encode($arr);
        }
    }
}
function get_produk_so($akses = NULL) {
    if(!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $q = $this->Sample_model->get_produk_so($this->input->post("SOANo"),$akses);
        $i = 0;
        if($akses=="Update") {
            $this->db->trans_start();
            $w = [
                'ip'=>      $this->session->userdata('deviceid'),
                'user'=>    $this->session->userdata("user_id"),
                'status'=>  $akses
            ];
            $this->db->delete('tempo', $w);
            foreach ($q as $row) {
                $grp = array(
                    'satn'      => $row->PdSat,
                    'fml'       => '',
                    'nett'      => $row->DSOHrgSatNet,
                    'hjknet'    => $row->PdHrgJKNet,
                    'hpl'       => $row->PdHrgPL,
                    'qtykirim'  => $row->DSOQtyKrm,
                    'qtyrj'     => $row->DSOQtyRJ,
                    'promo'     => '',
                    'GdANo'     => $row->GdANo,
                    'GdNm'      => $row->GdKd.' - '.$row->GdNm,
                    'kirim'     => $row->DSOKirim
                );
                $det = array(
                    'pdano' => $row->PdANo,
                    'pdnm'  => $row->PdNm,
                    'merk'  => $row->MrNm,
                    'pdsat' => json_encode($grp),
                    'seri'  => $row->PdSeri,
                    'dis1'  => $row->DSOPs1,
                    'dis2'  => $row->DSOPs2,
                    'dis3'  => $row->DSOPs3,
                    'disrp' => $row->DSORp,
                    'hjk'   => convert_rupiah($row->PdHrgJKNet),
                    'hjkmin'=> convert_rupiah($row->PdHrgJKMinNet),
                    'hpp'   => convert_rupiah($row->DSOHPP),
                    'qty'   => $row->DSOQty,
                    'indent'=> $row->DSOKirim,
                    'pb'    => $row->pb,
                    'gudang'=> $row->DSOGdg,
                    'total' => ($row->DSOQty*$row->DSOHrgSatNet),
                    'ip'    => $this->session->userdata('deviceid'),
                    'user'  => $this->session->userdata("user_id"),
                    'tgl'   => date('Ymd'),
                    'status' => $akses,
                );
                $this->db->insert("tempo",$det);
            }
            $this->db->trans_complete();
        } else {
            foreach ($q as $row) {
                $i++;
                echo '<tr onclick="edit_pdSO($(this),'.$i.')">';
                echo '<td class="text-center">'.$i.'</td>';
                if ($akses!="read") {
                    echo '
                    <td class="text-center">
                    <a href="javascript:void(0);" title="Hapus Produk SO" onclick="hapus_produk($(this), '.$row->seq.')" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i> </a>
                    </td>';
                }
                $kirim = $row->DSOKirim;
                if ($row->DSOKirim=="I") {
                    $kirim = "INDENT";
                }elseif($row->DSOKirim=="K"){
                    $kirim = "KIRIM Gudang: ".$row->DSOGdg;
                }elseif($row->DSOKirim=="D"){
                    $kirim = "DO AMBIL"." Gudang:"." ".$row->DSOGdg." (".(isset($row->pb)?$row->pb:"").")";
                }elseif($row->DSOKirim=="P"){
                    $kirim = "PO by SO";
                }elseif($row->DSOKirim=="B"){
                    $kirim = "BWL : ".$row->DSOGdg." ".(isset($row->pb)?$row->pb:"");
                }
                echo '
                <td class="text-center" style="font-size:10px">'.$row->DSOGdg.'</td>
                <td class="text-center">'.$row->PdFormula.'</td>
                <td class="text-center">'.$row->PdANo.'</td>
                <td>'.$row->PdNm.'</td>
                <td>'.$row->MrNm.'</td>
                <td class="text-center">'.$row->PdSat.'</td>
                <td>'.$row->PdSeri.'</td>
                <td class="text-center">'.$row->DSOPs1.'</td>
                <td class="text-center">'.$row->DSOPs2.'</td>
                <td class="text-center">'.$row->DSOPs3.'</td>
                <td class="text-center">'.$row->DSORp.'</td>
                <td class="text-right">
                <span class="nett">'.rp($row->DSOHrgSatNet).'</span>
                <span style="display:none" class="hjk">'.$row->PdHrgJKNet.'</span>
                <span style="display:none" class="hjkmin">'.$row->PdHrgJKMinNet.'</span>
                <span class="pl" style="display:none">'.$row->PdHrgPL.'</span>
                <span class="hbeli" style="display:none">'.$row->PdHrgBeliNet.'</span>
                <span class="seq" style="display:none">'.$row->DSOSeq.'</span>
                <span class="qtykirim" style="display:none">'.$row->DSOQtyKrm.'</span>
                <span class="qtyrj" style="display:none">'.$row->DSOQtyRJ.'</span>
                <input type="hidden" class="GdANo" name="GdANo['.$i.']" value="'.$row->GdANo.'">
                <input type="hidden" class="GdNm" name="GdNm['.$i.']" value="'.$row->GdKd.' - '.$row->GdNm.'">
                <input type="hidden" class="inPdANo" name="PdANo['.$i.']" value="'.$row->PdANo.'">
                <input type="hidden" class="inPdSeri" name="PdSeri['.$i.']" value="'.$row->PdSeri.'">
                <input type="hidden" class="indis1" name="dis1['.$i.']" value="'.$row->DSOPs1.'">
                <input type="hidden" class="indis2" name="dis2['.$i.']" value="'.$row->DSOPs2.'">
                <input type="hidden" class="indis3" name="dis3['.$i.']" value="'.$row->DSOPs3.'">
                <input type="hidden" class="indisrp" name="disrp['.$i.']" value="'.$row->DSORp.'">
                <input type="hidden" class="innett" name="nett['.$i.']" value="'.$row->DSOHrgSatNet.'">
                <input type="hidden" class="inhjkmin" name="hjkmin['.$i.']" value="'.$row->DSOHjkMin.'">
                <input type="hidden" class="inDSOQty" name="DSOQty['.$i.']" value="'.$row->DSOQty.'">
                <input type="hidden" class="inhpp" name="hpp['.$i.']" value="'.$row->DSOHPP.'">
                <input type="hidden" class="inqtykirim" name="qtykirim['.$i.']" value="'.$row->DSOQtyKrm.'">
                <input type="hidden" class="inqtyrj" name="qtyrj['.$i.']" value="'.$row->DSOQtyRJ.'">
                <input type="hidden" class="inseq" name="inseq['.$i.']" value="'.$row->DSOSeq.'">
                <input type="hidden" class="inDSOKirim" name="inDSOKirim['.$i.']" value="'.$row->DSOKirim.'">
                <input type="hidden" class="inPB" name="inPB['.$i.']" value="'.$row->pb.'">
                <input type="hidden" class="inDSOGdg" name="inDSOGdg['.$i.']" value="'.$row->DSOGdg.'">
                </td>
                <td class="text-right">'.$row->DSOQty.'</span></td>';
                echo '<td class="text-right text-bold">'.rp($row->DSOQty*$row->DSOHrgSatNet).'</td>
                <td style="font-size:10px">'.$kirim.'</td>
                </tr>';
            }
        }
    }
}
function cek_diskonp($pdano){
    $this->db->query("SELECT p.PdNm,p.PdANo,t.DcTgl1,t.DcTgl2,t.DcPrs1,t.DcPrs2,t.DcPrs3,t.DcRp FROM msprod p 
        LEFT JOIN detdiscprod d ON d.PdANo=p.PdANo
        LEFT JOIN trdisc t ON t.DcANo=d.DcANo
        WHERE p.PdANo='$pdano' AND t.DcJns='P'")->row();
    return $q; 
}
function cek_diskonm($mrano){
    $this->db->query("SELECT p.MrANo,t.DcTgl1,t.DcTgl2,t.DcPrs1,t.DcPrs2,t.DcPrs3,t.DcRp FROM msprod p 
        LEFT JOIN detdiscmerk d ON d.MrANo=p.MrANo
        LEFT JOIN trdisc t ON t.DcANo=d.DcANo
        WHERE p.MrANo='$mrano' AND t.DcJns='M'")->row();
    return $q; 
}
function tblcari_produk(){
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $query = $this->db->query("SELECT PdSeri AS seri,GdANo AS gd,
            IFNULL((SELECT IFNULL(SUM(QtyAwal+QtyUpdate),0)-IFNULL((SELECT QtyAwal+QtyUpdate FROM trstok WHERE GdANo='0000' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0)
                FROM trstok WHERE PdANo='00111323' AND GdANo<>'0000' AND PdSeri=seri GROUP BY PdSeri),0) AS total,
            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0000' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS booking,
            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0001' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G01,
            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0002' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G02,
            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0003' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G03,
            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0004' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G04,
            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0005' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G05,
            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0006' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G06,
            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='0007' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G07,
            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk01' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G08,
            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk02' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G09,
            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk03' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G10,
            IFNULL((SELECT SUM(`QtyAwal`+`QtyUpdate`) FROM `trstok` WHERE `GdANo`='yk04' AND PdANo='00000032' AND PdSeri=seri GROUP BY PdSeri),0) AS G11,
            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk05' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G12,
            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk06' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G131,
            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk07' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G14,
            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk08' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G15,
            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk09' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G16,
            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk10' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G17,
            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk11' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G18,
            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk12' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G19,
            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk13' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G20,
            IFNULL((SELECT SUM(QtyAwal+QtyUpdate) FROM trstok WHERE GdANo='yk14' AND PdANo='00111323' AND PdSeri=seri GROUP BY PdSeri),0) AS G21
            FROM trstok WHERE PdANo='00111323' GROUP BY PdSeri")->result();
        foreach ($query as $stk){
            echo'<tr>
            <td style="font-size:12px">'.$stk->seri.'</td>
            <td style="font-size:12px">'.$stk->total.'</td>
            <td style="font-size:12px">'.$stk->booking.'</td>
            <td style="font-size:12px">'.$stk->G10.'</td>
            <td style="font-size:12px">'.$stk->G11.'</td>
            <td style="font-size:12px">'.$stk->G12.'</td>
            <td style="font-size:12px">'.$stk->G131.'</td>
            <td style="font-size:12px">'.$stk->G14.'</td>
            <td style="font-size:12px">'.$stk->G15.'</td>
            <td style="font-size:12px">'.$stk->G16.'</td>
            <td style="font-size:12px">'.$stk->G17.'</td>
            <td style="font-size:12px">'.$stk->G18.'</td>
            <td style="font-size:12px">'.$stk->G19.'</td>
            <td style="font-size:12px">'.$stk->G20.'</td>
            <td style="font-size:12px">'.$stk->G21.'</td>
            </tr>';
        }
    }
}
//Hapus detail so
function hapus_produk()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $so = $this->input->post("SOANo");
        if ($so!="" && $so!="0") {
            $kondisi = array(
                'SOANo' => $this->input->post("SOANo"),
                'PdANo' => $this->input->post("PdANo"),
                'DSOSeq'=> $this->input->post("seq")
            );
            $this->Sample_model->delete_detsq($kondisi); 
        }       
    }
}
#end of ajax
function pdf($id = NULL,$ket = NULL){
    if ($id!=NULL) {
        if ($ket=='cek') {
            $data = array(
                'SOdata' => $this->Sample_model->get_by_id(str_replace("_","/",$id)),
                'SO_pd'  => $this->Sample_model->get_produk_so(str_replace("_","/",$id)),
                'ket'    => $ket,
                'bayar'  => $this->Sample_model->get_bayar_so(str_replace("_","/",$id)),
            );
            $this->Sample_model->update_print(str_replace("-","/",$id));
            $this->load->view('sample/so_pdf', $data);
        } else {
            $this->Sample_model->update_print(str_replace("-","/",$id));
            $data = array(
                'SOdata' => $this->Sample_model->get_by_id(str_replace("_","/",$id)),
                'SO_pd'  => $this->Sample_model->get_produk_so(str_replace("_","/",$id)),
                'ket'    => $ket,
                'bayar'  => $this->Sample_model->get_bayar_so(str_replace("_","/",$id)),
            );
            $html = $this->load->view('sample/so_pdf', $data, TRUE);
            $this->load->library('pdf');
            $pdf = $this->pdf->load();
            $pdf->WriteHTML($html);
            $pdf->Output();
        }
    } else {
        redirect(site_url('so'));
    }
}
function faktur_pembayaran($id = NULL, $ket = null){
    if ($id!=NULL) {
        $data = array(
            'SOdata' => $this->Sample_model->get_by_id(str_replace("_","/",$id)),
            'SO_pd'  => $this->Sample_model->get_bayar_so(str_replace("_","/",$id)),
            'ket'    => $ket,
        );
        $this->load->view('sample/cetak_pembayaran', $data);
    } else {
        redirect(site_url('so'));
    }
}
function faktur_pajak($id = NULL){
    if ($id!=NULL) {
        $data = array(
            'SOdata' => $this->Sample_model->get_by_id(str_replace("_","/",$id)),
            'SO_pd'  => $this->Sample_model->get_produk_so(str_replace("_","/",$id)),
            'bayar'  => $this->Sample_model->get_bayar_so(str_replace("_","/",$id)),
            'ket'    => null,
        );
        $this->load->view('sample/faktur', $data);
    } else {
        redirect(site_url('so'));
    }
}
function faktur($id = NULL){
    if ($id!=NULL) {
        $data = array(
            'SOdata' => $this->Sample_model->get_by_id(str_replace("_","/",$id)),
            'SO_pd'  => $this->Sample_model->get_produk_so(str_replace("_","/",$id)),
            'bayar'  => $this->Sample_model->get_bayar_so(str_replace("_","/",$id)),
            'ket'    => null,
        );
        $this->load->view('sample/faktur', $data);
    } else {
        redirect(site_url('so'));
    }
}
function cetak_qr($so){
    $this->load->library('ciqrcode');
    header("Content-Type: image/png");
    $params['data'] = str_replace("_","/",$so);
    $params['level'] = 'H';
    $params['size'] = 3;
    $this->ciqrcode->generate($params);
}
function cetak_struk($id = NULL){
    if ($id!=NULL) {
        $data = array(
            'SOdata' => $this->Sample_model->get_by_id(str_replace("_","/",$id)),
            'SO_pd'  => $this->Sample_model->get_produk_so(str_replace("_","/",$id)),
        );
        $this->load->view('sample/cetak_struk', $data);
    } else {
        redirect(site_url('so'));
    }
}
function cetak_struk_m($id = NULL){
    if ($id!=NULL) {
        $data = array(
            'SOdata' => $this->Sample_model->get_by_id(str_replace("_","/",$id)),
            'SO_pd'  => $this->Sample_model->get_produk_so(str_replace("_","/",$id)),
            'data_byr'  => $this->Sample_model->get_bayar_so(str_replace("_","/",$id)),
            'tgl_bayar' => $this->Sample_model->get_bayar(str_replace("_","/",$id)),
        );
        $this->load->view('sample/cetak_struk_m', $data);
    } else {
        redirect(site_url('so'));
    }
}
function cetak()
{
    if (!$this->input->is_ajax_request()) {
       exit('No direct script access allowed');
   } else {
    $user = $this->db->query("select * from msuserid where UsrANo='".$this->session->userdata("user_id")."'")->row();
    echo'
    <div class="kiri">
    <h3 class="span1"><b>SALES ORDER (SO)</b></h3>
    <h5>'.$this->input->post("soano").'</h5>
    </div>
    <div class="right">
    <p class="span1">['.$user->UsrNm.', '.date('d/m/Y H:i').']</p>
    <h3 class="red span1 font14">PT BANGUNAN JAYA MANDIRI</h3>
    <h4 class="red span1">YOGYAKARTA</h4>
    </div>
    <table class="tabel">
    <thead>
    <tr class="garis-atas garis-bawah">
    <td><b>Kode</b></td>
    <td><b>Deskripsi</b></td>
    <td><b>KW </b></td>
    <td><b>Merk</b></td>
    <td><b>Harga</b></td>
    <td><b>Disc.</b></td>
    <td><b>Harga satuan</b></td>
    <td><b>Qty</b></td>
    <td><b>Satuan</b></td>
    <td><b>Total</b></td>
    </tr>
    </thead>
    <tbody>';
    $so = $this->db->query("SELECT * FROM trso t LEFT JOIN detsq d ON t.SOANo=d.SOANo
        LEFT JOIN msprod p ON p.PdANo=d.PdANo
        LEFT JOIN msmerk m ON m.MrANo=p.MrANo
        where t.SOANo='".$this->input->post("soano")."'");
    foreach ($so->result() as $data) {
        echo '
        <tr>
        <td>'.$data->PdANo.'</td>
        <td>'.$data->PdNm.'</td>
        <td>'.$data->PdKw.'</td>
        <td>'.$data->MrNm.'</td>
        <td>'.rp($data->DSOHrgSatNet).'</td>
        <td>'.rp($data->DSOHrgSatNet).'%</td>
        <td>'.$data->DSOQty.'</td>
        <td>'.$data->PdSat.'</td>
        <td>'.rp($data->DSOQty*$data->DSOHrgSatNet).'</td>
        </tr>';
    }
    echo '<tr class="garis-atas">
    <td colspan=8>Pembayaran</td>
    </tr>';
    echo '</tbody>
    </table>';
}
}
function ambil_total(){
    $row = $this->db->query("SELECT SUM(d.DSOHrgSatNet*d.DSOQty) AS total,SUM(d.DSOHrgSatNet*d.DSOQtyKrm) kirim,SUM(d.DSOHrgSatNet*(d.DSOQty-d.DSOQtyKrm)) blmkirim FROM trso t LEFT JOIN detsq d ON t.SOANo=d.SOANo
        WHERE d.SOANo='".$this->input->post("SOANo")."'")->row(); 
    // $row = $this->db->query("SELECT a.soano,SUM(totalso) totalso,SUM(total) totalkirim,SUM(totaldo) totaldo FROM 
    //     (SELECT a.SOANo, a.DSOQty*a.DSOHrgSatNet totalso, a.DSOQtyKrm*a.DSOHrgSatNet total, SUM(IFNULL(b.DDOQty,0))*a.DSOHrgSatNet totaldo FROM detsq a
    //     LEFT JOIN detdo b ON a.SOANo=LEFT(b.DOANo,15) AND a.DSOSeq=b.DDOSeq AND a.PdANo=b.PdANo
    //     WHERE a.SOANo='".$this->input->post("SOANo")."'
    //     GROUP BY a.PdANo, a.DSOSeq) a")->row(); 
    $arr[] = array(
        'kirim' => rp($row->kirim),
        'blmkirim' => rp($row->total - $row->kirim),
        'total' => rp($row->total),
    );
    echo  json_encode($arr);
}
function otorisasi_tdp(){
    $query = $this->db->select('u.*,a.UsrGrpAkses')
    ->where('u.UsrKd', $this->input->post('user'))
    ->where('u.UsrPswd', $this->input->post('pass'))
    ->where('a.UsrGrpAkses','aptdp')
    ->join('msuserakses a','a.UsrGrpANo=u.UsrGrpANo')
    ->get('msuserid u');
    if ($query->num_rows()==1){   
        $arr[] = array(
            'pesan' => 'Login Berhasil, Tekan OK data otomatis Akan Tersimpan',
            'akses' => $query->row()->UsrGrpAkses,
            'cek' => '1',
        );
        $this->Log_model->log("APROVAL SO ".$this->input->post('SOANo')." - ".$this->input->post('user')."");
        echo  json_encode($arr);
    }else{
        $arr[] = array(
            'pesan' => 'Login gagal, Akses ditolak',
            'akses' => '',
            'cek' => '0',
        );
        echo json_encode($arr);
    }
}
function otorisasi_hpp(){
    $query = $this->db->select('u.*,a.UsrGrpAkses')
    ->where('u.UsrKd', $this->input->post('user'))
    ->where('u.UsrPswd', $this->input->post('pass'))
    ->where('a.UsrGrpAkses','apso2')
    ->join('msuserakses a','a.UsrGrpANo=u.UsrGrpANo')
    ->get('msuserid u');
    if ($query->num_rows()==1){   
        $arr[] = array(
            'pesan' => 'Login Berhasil, Tekan OK data otomatis Akan Tersimpan',
            'akses' => $query->row()->UsrGrpAkses,
            'cek' => '1',
        );
        $this->Log_model->log("APROVAL SO ".$this->input->post('SOANo')." - ".$this->input->post('user')."");
        echo  json_encode($arr);
    }else{
        $arr[] = array(
            'pesan' => 'Login gagal',
            'akses' => '',
            'cek' => '0',
        );
        echo json_encode($arr);
    }
}
function otorisasi(){
    $query = $this->db->select('u.*,a.UsrGrpAkses')
    ->where('u.UsrKd', $this->input->post('user'))
    ->where('u.UsrPswd', $this->input->post('pass'))
    ->where('a.UsrGrpAkses','apso1')
    ->join('msuserakses a','a.UsrGrpANo=u.UsrGrpANo')
    ->get('msuserid u');
    if ($query->num_rows()==1){   
        $arr[] = array(
            'pesan' => 'Login Berhasil, Tekan OK data otomatis Akan Tersimpan',
            'akses' => $query->row()->UsrGrpAkses,
            'cek' => '1',
        );
        $this->Log_model->log("APROVAL SO ".$this->input->post('SOANo')." - ".$this->input->post('user')."");
        echo  json_encode($arr);
    }else{
        $arr[] = array(
            'pesan' => 'Login gagal',
            'akses' => '',
            'cek' => '0',
        );
        echo json_encode($arr);
    }
}
function otorisasihjk(){
    $query = $this->db->select('u.*,a.UsrGrpAkses')
    ->where('u.UsrKd', $this->input->post('user'))
    ->where('u.UsrPswd', $this->input->post('pass'))
    ->where('a.UsrGrpAkses','apso3')
    ->join('msuserakses a','a.UsrGrpANo=u.UsrGrpANo')
    ->get('msuserid u');
    if ($query->num_rows()==1){   
        $arr[] = array(
            'pesan' => 'Login Berhasil, Tekan OK data otomatis Akan Tersimpan',
            'akses' => $query->row()->UsrGrpAkses,
            'cek' => '1',
        );
        $this->Log_model->log("APROVAL SO ".$this->input->post('SOANo')." - ".$this->input->post('user')."");
        echo  json_encode($arr);
    }else{
        $arr[] = array(
            'pesan' => 'Login gagal',
            'akses' => '',
            'cek' => '0',
        );
        echo json_encode($arr);
    }
    die();
}
public function cek_faktur()
{
    $soano = $this->input->post("SOANo");
    $data = $this->db->query("SELECT NoFaktur FROM detdo 
        WHERE LEFT(doano,15)='$soano'
        AND (NoFaktur!='' OR NoFaktur IS NOT NULL)")->row();
    if (isset($data->NoFaktur)) {
        if ($data->NoFaktur==NULL || $data->NoFaktur=="") {
            echo "N";
        } else {
            echo "Y";
        }
    } else {
        echo "N";
    }
}
}