<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Pi extends CI_Controller {
    function __construct() {
        parent::__construct();
        $this->load->model(array('Pi_model', 'Log_model'));
        cek_session();
    }

    public function index($act=null, $id=null) {
        if(cek_akses('pi')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'pi/search';
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'act'       => $act,
            'id_sct'    => $id,
            'pi_data'   => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL
        );
        $this->load->view('template');
        $this->load->view('pi/pi_list', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }

    public function search($pg=0) {
        $this->load->library('Ajax_pagination');
        $this->perPage = 20;
        $page = $this->input->post('page');
        $start = !$page ? $pg : $page;
        $q = $this->input->post('keyword');
        $field = $this->input->post('name');
        $value = $this->input->post('value');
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
            $totalRec = $this->Pi_model->total_rows($q, $param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $pi = $this->Pi_model->get_limit_data($this->perPage, $start, $q, $param, $order);

        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'pi/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'pi_data' => $pi,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        $this->load->view('pi/pi_list_ajax', $data, FALSE);
    }

    public function create() {
        $id = $this->input->post('id');
        $edit = $this->input->post('edit');
        $read = $this->input->post('read');

        $data = [
            'PIANo'         => NULL,
            'PITgl'         => $read=='true' ? '' : date('d/m/Y'),
            'PINoFP'        => '',
            'SpANo'         => '',
            'SpNm'          => '',
            'PIAlmt'        => '',
            'PIFP'          => '',
            'PIPPh'         => '',
            'PITarifPPh'    => '',
            'PIPPhE'        => '',
            'PITglFnlz'     => ''
        ];
        if($id!='0') {
            $q = $this->Pi_model->get_by_id($id);
            if(sizeof($q)>0) {
                $q = $q[0];
                $data = [
                    'PIANo'         => $id,
                    'PITgl'         => tgl($q->PITgl),
                    'PINoFP'        => $q->PINoFP,
                    'SpANo'         => $q->SpANo,
                    'SpNm'          => $q->SpNm,
                    'PIAlmt'        => $q->PIAlmt,
                    'PIFP'          => $q->PIFP,
                    'PIPPh'         => $q->PIPPh,
                    'PITarifPPh'    => $q->PITarifPPh,
                    'PIPPhE'        => $q->PIPPhE,
                    'PITglFnlz'     => tgl($q->PITglFnlz)
                ];

                if($edit=='true') {
                    $this->Pi_model->clear_tempo('updpi');
                    $det = $this->db->where('PIANo', $this->input->post('id'))->get('detpi')->result();
                    foreach($det as $k => $v) {
                        $d = [
                            'pdnm'  => $v->DPIDesc,
                            'total' => rp($v->DPINom),
                            'status'=> 'updpi'
                        ];
                        $this->Pi_model->tambah_tempo($d);
                    }
                }
            } else {
                $data['PIANo'] = '';
            }
        }
        $data['is_edit'] = $edit;
        $data['is_read'] = $read;
        $this->load->view('pi/pi_form', $data);
    }

    public function create_action() {
        $this->db->trans_start();
        $p = $this->input->post();
        $tipe = ' disimpan'; $PIANo = ''; $r = [];
        if(empty($p['PIANo'])) {
            $q = $this->db->where('status', 'inspi')
            ->where('user', $this->session->userdata('user_id'))
            ->where('ip', $this->input->ip_address())
            ->get('tempo')->result();
            
            if(sizeof($q)>0) {
                $tgl = substr(tgl_convert($this->input->post('PITgl',TRUE)),2,4);
                $PIANo = $this->Pi_model->get_new_piID("PI",$tgl);
                $d = [
                    'PIANo'         => $PIANo,
                    'PITgl'         => tgl_convert($p['PITgl']),
                    'PIFP'          => $p['PIFP'],
                    'PINoFP'        => $p['PINoFP'],
                    'PIPPh'         => $p['PIPPh'],
                    'PITarifPPh'    => $p['PIPPh']=='true' ? 2 : 15,
                    'PIPPhE'        => $p['PIPPhE'],
                    'SpANo'         => $p['SpANo'],
                    'PIAlmt'        => $p['PIAlmt'],
                    'PILsUsr'       => $this->session->userdata('user_id'),
                    'PILsUpd'       => date('ymdHi')
                ];
                $this->db->insert('trpi', $d);

                $n=1;
                foreach($q as $k => $v) {
                    $x = [
                        'PIANo'         => $PIANo,
                        'DPISeq'        => $n,
                        'DPIDesc'       => $v->pdnm,
                        'DPINom'        => intval(str_replace(',', '', $v->total))
                    ];
                    $this->db->insert('detpi', $x);
                    $n++;
                }
                $this->Pi_model->clear_tempo('inspi');
            } else {
                echo json_encode(['stat'=>0, 'info'=>'Mohon masukkan detail']);die;
            }
        } else {
            $tipe = ' diubah';
            $q = $this->db->where('status', 'updpi')
            ->where('user', $this->session->userdata('user_id'))
            ->where('ip', $this->input->ip_address())
            ->get('tempo')->result();
            
            if(sizeof($q)>0) {
                $PIANo = $p['PIANo'];
                $d = [
                    'PITgl'         => tgl_convert($p['PITgl']),
                    'PIFP'          => $p['PIFP'],
                    'PINoFP'        => $p['PINoFP'],
                    'PIPPh'         => $p['PIPPh'],
                    'PITarifPPh'    => $p['PIPPh']=='true' ? 2 : 15,
                    'PIPPhE'        => $p['PIPPhE'],
                    'SpANo'         => $p['SpANo'],
                    'PIAlmt'        => $p['PIAlmt'],
                    'PILsUsr'       => $this->session->userdata('user_id'),
                    'PILsUpd'       => date('ymdHi')
                ];
                $this->db->where('PIANo', $PIANo)->update('trpi', $d);

                $this->db->where('PIANo', $PIANo)->delete('detpi');
                $n=1;
                foreach($q as $k => $v) {
                    $x = [
                        'PIANo'         => $PIANo,
                        'DPISeq'        => $n,
                        'DPIDesc'       => $v->pdnm,
                        'DPINom'        => intval(str_replace(',', '', $v->total))
                    ];
                    $this->db->insert('detpi', $x);
                    $n++;
                }
                $this->Pi_model->clear_tempo('updpi');
            } else {
                echo json_encode(['stat'=>0, 'info'=>'Mohon masukkan detail']);die;
            }
        }
        $this->db->trans_complete();
        if($this->db->trans_status()===FALSE) {
            $stat = 0; $info = 'Data gagal '.$tipe.'. Mohon coba kembali.';
        } else {
            $stat = 1; $info = 'Data berhasil '.$tipe;
        }
        $r = ['stat'=>$stat, 'info'=>$info, 'piano'=>$PIANo];
        echo json_encode($r);
    }

    public function get_tempo() {
        $p = empty($this->input->post('p')) ? 'inspi' : 'updpi';
        $q = $this->db->where('status', $p)
        ->where('user', $this->session->userdata('user_id'))
        ->where('ip', $this->input->ip_address())
        ->get('tempo')->result();
        $tot=0; $tb='';
        if(sizeof($q)>0) {
            $n=1;
            foreach ($q as $k => $v) {
                $tb .= '<tr onclick="edit_detail($(this), '.$v->seq.')">
                <td class="text-center">'.$n.'</td>
                <td class="text-center">
                <a href="javascript:void(0);" title="Hapus Detail" onclick="hapus_detail('.$v->seq.')" class="btn btn-sm btn-danger"><i class="fa fa-trash-o"></i> </a>
                </td>
                <td>'.$v->pdnm.'</td>
                <td class="text-right">'.$v->total.'</td>
                </tr>
                ';
                $n++;
                $tot = $tot + intval(str_replace(',', '', $v->total));
            }
        } else {
            $tb = '<tr><td colspan="4" class="text-center">Belum ada data</td></tr>';
        }
        echo json_encode(['tb'=>$tb, 'tot'=>rp($tot)]);
    }

    public function get_detail() {
        $q = $this->db->where('PIANo', $this->input->post('id'))->get('detpi')->result();
        $tot=0; $tb='';
        if(sizeof($q)>0) {
            $n=1;
            foreach ($q as $k => $v) {
                $tb .= '<tr onclick="edit_detail($(this), '.$v->DPISeq.')">
                <td class="text-center">'.$n.'</td>
                <td>'.$v->DPIDesc.'</td>
                <td class="text-right">'.rp($v->DPINom).'</td>
                </tr>
                ';
                $n++;
                $tot = $tot + intval(str_replace(',', '', $v->DPINom));
            }
        } else {
            $tb = '<tr><td colspan="4" class="text-center">Belum ada data</td></tr>';
        }
        echo json_encode(['tb'=>$tb, 'tot'=>rp($tot)]);
    }

    public function tambah_detail() {
        $s = $this->input->post('s');
        $p = empty($this->input->post('p')) ? 'inspi' : 'updpi';
        $d = [
            'pdnm'  => $this->input->post('detdesc'),
            'total' => $this->input->post('detnom'),
            'status'=> $p
        ];
        echo $this->Pi_model->tambah_tempo($d, $s);
    }

    public function hapus_detail() {
        $this->db->trans_start();
        $this->db->where('seq', $this->input->post('s'))->delete('tempo', $d);
        $this->db->trans_complete();
    }

    public function hapus() {
        $this->db->trans_start();
        $this->db->where('PIANo', $this->input->post('id'))->delete('trpi', $d);
        $this->db->where('PIANo', $this->input->post('id'))->delete('detpi', $d);
        $this->db->trans_complete();
    }

    public function do_finalize() {
        $this->db->trans_start();
        $d = [
            'PITglFnlz'=> tgl_convert($this->input->post('tgl')),
            'PIKetFnlz'=> $this->input->post('ket')
        ];
        $this->db->where('PIANo', $this->input->post('id'))->update('trpi', $d);
        $this->db->trans_complete();
    }

    public function cek_finalize() {
        // 0=blm fnlz, 1=sudah
        $id = $this->input->post('PIANo');
        $pi = $this->db->where('PIANo', $id)->get("trpi")->result();
        if(sizeof($pi)>0) {
            if($pi[0]->PITglFnlz=='') { echo 0; die; }
        }
        echo 1;
    }
}
