<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Notes_form extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('notes_form_model','Log_model'));
        $this->load->library('form_validation');
    }

    public function index($act ='', $id ='')
    {
        if(cek_akses('nf')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'notes_form/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'        => $act,
            'id_sct'     => $id, 
            'nf_data'    => NULL,
            'q'          => NULL,
            'pagination' => $this->ajax_pagination->create_script(),
            'total_rows' => NULL,
            'start'      => NULL,
        );

        $this->load->view('template');
        $this->load->view('notes_form/nf_list', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }

    public function search($pg=0)
    {
        $this->load->library('Ajax_pagination');
        $this->perPage = 20;
        $page = $this->input->post('page');

        if(!$page) {
            $start = $pg;
        }else{
            $start = $page;
        }
        $q     = $this->input->post('keyword');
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
            $totalRec = $this->notes_form_model->total_rows($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->notes_form_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'notes_form/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'nf_data'    => $dat,
            'q'          => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start'      => $start,
        );

        $this->load->view('notes_form/ajax', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post('NFANo');
        $tinv = $tdpp = $tppn = 0;
        $setPpn = getconfig("ppn");
        if(empty($id)) {
            $data        = new \stdClass();
            $data->NFANo = '';
            $data->SpNm  = '';
            $data->SpANo = '';
            $data->NFVia = '';
            $data->NFTgl = '';
            $data->tdpp  = '';
            $data->tppn  = '';
            $data->tinv  = '';
            $data->tta   = '';
            $data->ttb   = '';
            $data->ttc   = '';
            $data->ttd   = '';
            $data->SpTOP = '';
        } else {
            $data = $this->notes_form_model->get_by_id($id);
            if(!$data) {  echo 'notfound';die; }
            foreach($data->det as $k => $v) {
                $inv = round((float) $v->DNFInv);
                if($v->DNFTipe=='dt') {   
                    $dpp = round($inv/$setPpn);
                    $ppn = round($inv-$dpp);

                    $data->det[$k]->invrp = rp($inv);
                    $data->det[$k]->dpprp = rp($dpp);
                    $data->det[$k]->ppnrp = rp($ppn);
                    $tdpp = $tdpp+$dpp;
                    $tppn = $tppn+$ppn;
                } else {
                    $data->det[$k]->invrp = '-'.rp($inv*-1);
                    $data->det[$k]->dpprp = '';
                    $data->det[$k]->ppnrp = '-';
                }
                $tinv = $tinv+$inv;
            }
        }
        $data->tinv   = rp($tinv);
        $data->tdpp   = rp($tdpp);
        $data->tppn   = rp($tppn);
        $data->button = 'i';
        $data->type   = 'read';

        $this->load->view('notes_form/nf_form', $data);
    }

    public function read_tt() 
    {
        $id = $this->input->post('NFANo');
        $tinv = $tdpp = $tppn = 0;
        if(empty($id)) {
            $data        = new \stdClass();
            $data->NFANo = '';
            $data->SpNm  = '';
            $data->NFVia = '';
            $data->NFTgl = '';
            $data->TTANo = '';
            $data->tinv  = '';
            $data->SpTOP = '';
        } else {
            $data = $this->notes_form_model->get_by_id($id);
            if(!$data) {  echo 'notfound';die; }
            foreach($data->det as $k => $v) {
                if($v->DNFTipe=='dt') {   
                    $inv = round((float) $v->DNFInv);
                    $data->det[$k]->invrp = rp($inv);
                    $tinv = $tinv+$inv;
                } else {
                    unset($data->det[$k]);
                }
            }
        }
        $data->tinv   = rp($tinv);
        $data->button = 'i';
        $data->type   = 'read';

        $this->load->view('notes_form/nf_form_tt', $data);
    }

    public function create() 
    {
        $data = [
            'button' => 'i',
            'NFANo'  => '',
            'type'   => 'new',
            'SpNm'   => "",
            'SpANo'  => "",
            'NFVia'  => "",
            'NFTgl'  => date('d/m/Y'),
            'tdpp'   => "",
            'tppn'   => "",
            'tinv'   => "",
            'tta'    => "",
            'ttb'    => "",
            'ttc'    => "",
            'ttd'    => "",
            'SpTOP'  => ""
        ];
        $this->load->view('notes_form/nf_form', $data);
    }

    public function create_action()
    {
        $p = $this->input->post();
        $data = array(
            "SpANo"   => $p['spano'],
            "NFVia"   => $p['via'],
            "NFTgl"   => $p['tgl'],
            "NFTTA"   => $this->notes_form_model->get_set_tt($p['tta']),
            "NFTTB"   => $this->notes_form_model->get_set_tt($p['ttb']),
            "NFTTC"   => $this->notes_form_model->get_set_tt($p['ttc']),
            "NFTTD"   => $this->notes_form_model->get_set_tt($p['ttd']),
            "NFLsUpd" => date('ymdHi'),
            "NFLsUsr" => $this->session->userdata('user_id')
        );
        $this->db->trans_start();
        if($p['btn']=='i' && $p['nfano']=='') {
            $data['TTANo'] = $this->notes_form_model->get_new_ttID();
            $id = $this->notes_form_model->insert($data);
            $this->notes_form_model->insert_detail($p['det'], $id);
            $this->Log_model->log("CREATE Notes Form No. $id ");
            echo json_encode(['id'=>$id, 'stat'=>'simpan']);
        } else {
            $this->notes_form_model->update($p['nfano'], $data);
            $this->notes_form_model->insert_detail($p['det'], $p['nfano']);
            $this->Log_model->log("EDIT Notes Form No. ".$p['nfano']." ");
            echo json_encode(['id'=>$p['nfano'], 'stat'=>'edit']);
        }
        $this->db->trans_complete();
    }

    public function update() 
    {
        $id = $this->input->post('NFANo');
        if(empty($id)) {
            $data         = new \stdClass();
            $data->NFANo  = '';
            $data->SpNm   = '';
            $data->SpANo  = '';
            $data->NFVia  = '';
            $data->NFTgl  = '';
            $data->tdpp   = '';
            $data->tppn   = '';
            $data->tinv   = '';
            $data->tta    = '';
            $data->ttb    = '';
            $data->ttc    = '';
            $data->ttd    = '';
            $data->button = 'u';
            $data->type   = 'update';
        } else {
            $data = $this->notes_form_model->get_by_id($id);
            if(!$data) {
                $data = 'notfound';
            } else {
                $data->button = 'u';
                $data->type   = 'update';
            }
        }
        $this->load->view('notes_form/nf_form', $data);
    }

    public function delete() 
    {
        $id  = $this->input->post("NFANo");
        $row = $this->notes_form_model->get_by_id($id);
        if(!$row) {
            echo "notfound";
        } else {
            $this->db->trans_start();
            $this->notes_form_model->delete($id);
            $this->Log_model->log("DELETE Notes Form No. $id");
            $this->db->trans_complete();
            echo "OK";
        }
    }

    public function cetak($id=NULL){
        if ($id!=NULL) {
            $tinv = $tdpp = $tppn = 0;
            $data = $this->notes_form_model->get_by_id($id);
            $setPpn = getconfig("ppn");
            foreach($data->det as $k => $v) {
                $inv = round((float) $v->DNFInv);
                if($v->DNFTipe=='dt') {   
                    $dpp = round($inv/$setPpn);
                    $ppn = round($inv-$dpp);

                    $data->det[$k]->invrp = $this->rp_dot($inv);
                    $data->det[$k]->dpprp = $this->rp_dot($dpp);
                    $data->det[$k]->ppnrp = $this->rp_dot($ppn);
                    $tinv = $tinv+$inv;
                    $tdpp = $tdpp+$dpp;
                    $tppn = $tppn+$ppn;
                } else {
                    $data->det[$k]->invrp = $this->rp_dot($inv);
                    $data->det[$k]->dpprp = '';
                    $data->det[$k]->ppnrp = '-';
                    $tinv = $tinv+$inv;
                }
            }

            $data->tinv   = $this->rp_dot($tinv);
            $data->tdpp   = $this->rp_dot($tdpp);
            $data->tppn   = $this->rp_dot($tppn);
            $this->load->view('notes_form/nf_print', $data);
        } else {
            redirect(site_url('notes_form'));
        }
    }

    public function cetak_tt($id=NULL){
        if ($id!=NULL) {
            $tinv = 0;
            $data = $this->notes_form_model->get_by_id($id);
            foreach($data->det as $k => $v) {
                if($v->DNFTipe=='dt') {   
                    $inv = round((float) $v->DNFInv);
                    $data->det[$k]->invrp = $this->rp_dot($inv);
                    $tinv = $tinv+$inv;
                } else {
                    unset($data->det[$k]);
                }
            }
            $data->tinv   = $this->rp_dot($tinv);
            $this->load->view('notes_form/nf_print_tt', $data);
        } else {
            redirect(site_url('notes_form'));
        }
    }

    public function cari_supp()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $keyword      = $this->input->get("query", TRUE);
            $data         = $this->db->query("SELECT * FROM mssupp where SpNm LIKE '%$keyword%' limit 10");
            $arr['query'] = $keyword;
            foreach($data->result() as $row){
                $arr['suggestions'][] = array(
                    'value' => $row->SpNm.($row->SpKonsy=="Y"?" .":""),
                    'id'    => $row->SpANo,
                    'top'   => $row->SpTOP
                );
            }
            if ($data->num_rows()<1) {
                $arr['suggestions'][] = array(
                    'value' => "Data tidak ditemukan",
                    'id'    => "",
                    'top'   => ""
                );
            }
            echo json_encode($arr);
        }
    }

    public function cari_tt()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $keyword      = $this->input->get("query", TRUE);
            $data         = $this->db->query("SELECT * FROM msnftt where TTNm LIKE '%$keyword%' limit 10");
            $arr['query'] = $keyword;
            foreach($data->result() as $row){
                $arr['suggestions'][] = array(
                    'value' => $row->TTNm
                );
            }
            if ($data->num_rows()<1) {
                $arr['suggestions'][] = array(
                    'value' => "(tidak ditemukan)",
                );
            }
            echo json_encode($arr);
        }
    }

    public function get_bl()
    {
        $id    = $this->input->post("spano");
        $start = $this->input->post("start");
        $end   = $this->input->post("end");
        $upd   = $this->input->post("isupd")=='1' ? true : false;
        $row   = $upd ? $this->notes_form_model->get_bl_upd($id) : $this->notes_form_model->get_bl($id, $start, $end);
        $setPpn = getconfig("ppn");
        foreach ($row as $k => $v) {
            $row[$k]->DNFTipe = isset($v->DNFTipe) ? $v->DNFTipe : 'dt';

            $inv = (float) ($upd ? $v->DNFInv : $v->inv);
            $inv = $row[$k]->DNFTipe=='cn' ? $inv*-1 : $inv;
            $dpp = $inv/$setPpn;
            $ppn = $inv-$dpp;

            $row[$k]->inv     = $inv;
            $row[$k]->dpp     = $dpp;
            $row[$k]->ppn     = $ppn;
            $row[$k]->invrp   = rp($inv);
            $row[$k]->dpprp   = rp($dpp);
            $row[$k]->ppnrp   = rp($ppn);
            
            $row[$k]->BLTgl   = $upd ? $v->DNFTgl : tgl_indo_short($v->BLTgl);
            $row[$k]->iscek   = $upd ? ($v->DNFCek==1?'checked':'') : '';
            if($upd) {
                $row[$k]->BLInvoice = $v->DNFNoInv;
                $row[$k]->DBLFaktur = $v->DNFNoFP;
                $row[$k]->BLANo     = $v->DNFBLAno;
            } else {
                $row[$k]->DBLFaktur = substr(str_replace(',', '', $v->DBLFaktur), 0, 19);
                $row[$k]->DBLFaktur = !$row[$k]->DBLFaktur ? '' : $row[$k]->DBLFaktur;
            }
        }
        echo json_encode($row);
    }

    private function rp_dot($value)
    {
        return $value==null ? 0 : number_format($value, 0, ",", ".");
    }
}

