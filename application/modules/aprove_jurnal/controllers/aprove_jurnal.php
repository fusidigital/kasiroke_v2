<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Aprove_jurnal extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('aprove_jurnal_model','Log_model'));
        $this->load->library('form_validation');
    }

    public function index($act = "", $id = "")
    {
        if(cek_akses('apj')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'aprove_jurnal/search';
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'jmdata'    => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );
        $this->load->view('template');
        $this->load->view('aprove_jurnal/detapj_list', $data);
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
        $param = array();
        for ($i=0; $i < count($field); $i++) { 
            $param[$field[$i]] = $value[$i];
        }
        
        //total rows count
        $totalRec = 20;
        if ($this->input->post('limit')=="true") {
            $start = 0;
            if ($totalRec > $this->perPage) {
                $totalRec = $this->perPage;
            }
        } else {
            $totalRec = $this->aprove_jurnal_model->total_rows($q, $param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $sj = $this->aprove_jurnal_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'aprove_jurnal/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'jmdata' => $sj,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('aprove_jurnal/list_ajax', $data, FALSE);
    }


    public function read() 
    {
        $id = $this->input->post("JmANo");
        $row = $this->aprove_jurnal_model->get_by_id(str_replace("_","/",$id));
        $data = array(
            'JmANo' => isset($row->JmANo) ? $row->JmANo : "",
            'JmTgl' => isset($row->JmTgl) ? $row->JmTgl : "",
            'JmJns' => isset($row->JmJns) ? $row->JmJns : "",
            'JmRef' => isset($row->JmRef) ? $row->JmRef : "",
            'JmVouc' => isset($row->JmVouc) ? $row->JmVouc : "",
            'JmTag' => isset($row->JmTag) ? $row->JmTag : "",
            'JmKet' => isset($row->JmKet) ? $row->JmKet : "",
            'd' => isset($row->JmLsUsr) ? $row->JmLsUsr : "",
            'k' => isset($row->JmTipe) ? $row->JmTipe : "",
            'JmApprTgl' => isset($row->JmApprTgl)&&$row->JmApprTgl!='00000000' ? last_tgl($row->JmApprTgl) : "BELUM APPROVE",
            'JmApprUsr' => 'Oleh user: '.(isset($row->JmApprUsrNm) ? $row->JmApprUsrNm : "")
        );
        $this->load->view('aprove_jurnal/detapj_read', $data);
    }

    function get_produk() {  
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $acc = $this->input->post("acc");
        $jm = $this->input->post("JmANo");
        $btn = $this->input->post("btn");
        $q = $this->aprove_jurnal_model->tampil_gm($jm,$acc,$btn);
        $i = 0;
        foreach ($q as $row) {
            $i++;
            echo'<tr>
            <td>'.$i.'</td>';
            echo '
            <td>'.$row->AcPKd.'</td>
            <td>'.$row->AcPNm.'</td>
            <td>'.$row->DpKd.'</td>
            <td>'.$row->DpNm.'</td>
            <td class="text-right">'.rp($row->DJmSaldoD).'</td>
            <td class="text-right">'.rp($row->DJmSaldoK).'</span></td>
            <td>
            <span class="dket">'.$row->DJmKet.'</span>
            <span class="seq" style="display:none">'.$i.'</span>
            <input type="hidden" class="inseq" name="inseq['.$i.']" value="'.$i.'">
            <input type="hidden" class="inAcPKd" name="AcPKd['.$i.']" value="'.$row->AcPKd.'">
            <input type="hidden" class="inDpKd" name="DpKd['.$i.']" value="'.$row->DpKd.'">
            <input type="hidden" class="inkredit" name="inkredit['.$i.']" value="'.rp($row->DJmSaldoK).'">
            <input type="hidden" class="indebet" name="indebet['.$i.']" value="'.rp($row->DJmSaldoD).'">
            <input type="hidden" class="inket" name="ket['.$i.']" value="'.$row->DJmKet.'">
            </td>
            </tr>';
        }
    }
}

    function approve()
    {
        if (!$this->input->is_ajax_request()) {
           exit('No direct script access allowed');
        } 

        $JmANo = $this->input->post("JmANo");
        $data = [
            'status'    => 'F', 
            'pesan'     => "Jurnal tidak  ditemukan",
            'user'      => NULL,
            'time'      => NULL,
        ];
        if (trim($JmANo)!="") {
            $cek = $this->aprove_jurnal_model->get_by_id(trim($JmANo));
            if (isset($cek->JmANo)) {
                $usr = $this->session->userdata("user_id");
                $lup = date('ymdHi');
                $this->db->query("UPDATE trjuman SET JmApprUsr='$usr', JmApprTgl='$lup' WHERE JmANo='".trim($JmANo)."'");
                $data = [
                    'status'    => 'S', 
                    'pesan'     => "Jurnal <b>$JmANo</b> berhasil di approve",
                    'user'      => $this->session->userdata("nama"),
                    'time'      => last_tgl($lup),
                ];
            } 
        } 
        echo json_encode($data);
    }

    function batchapv()
    {   
        if (!$this->input->is_ajax_request()) {
           exit('No direct script access allowed');
        } 

        $id = $this->input->post('id');
        $usr = $this->session->userdata("user_id");
        $lup = date('ymdHi');
        $jurnals = "";
        foreach ($id as $jmano) {
            $this->db->query("UPDATE trjuman SET JmApprUsr='$usr', JmApprTgl='$lup' WHERE JmANo='".trim($jmano)."'");
            $jurnals .= trim($jmano).", ";
        }
        $data = [
            'status'    => 'S', 
            'pesan'     => "Jurnal <b>".substr($jurnals,0,strlen($jurnals)-2)."</b> berhasil di approve",
            'user'      => $this->session->userdata("nama"),
            'time'      => last_tgl($lup),
        ];
        echo json_encode($data);
    }

}

