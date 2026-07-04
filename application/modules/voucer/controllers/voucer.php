<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Voucer extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('voucer_model','Log_model'));
        $this->load->library('form_validation');
    }

    public function index($act ='', $id ='') {
        if(cek_akses('av')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'voucer/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'voucer_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );

        $this->load->view('template');
        $this->load->view('voucer/voucer_home', $data);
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
            $totalRec = $this->voucer_model->total_rows($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->voucer_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'voucer/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'voucer_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        $this->load->view('voucer/ajax', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post("VoNo");
        $row = $this->voucer_model->get_by_id($id);

        $data = array(
            'button' => '',
            'action' => '',
            'VoNo' => isset($row->VoNo) ? $row->VoNo : "",
            'VoTglTrans' => isset($row->VoTglTrans) ? tgl($row->VoTglTrans) : "",
            'VoTglExp' => isset($row->VoTglExp) ? tgl($row->VoTglExp) : "",
            'VoKet' => isset($row->VoKet) ? $row->VoKet : "",
            'BSOANo' => isset($row->BSOANo) ? $row->BSOANo : "",
            'VoRp' => isset($row->VoRp) ? $row->VoRp : "",
            'VoCekInt' => isset($row->VoCekInt) ? $row->VoCekInt : "",
            'VoPrint' => isset($row->VoPrint) ? $row->VoPrint : "",
            'VoLock' => isset($row->VoLock) ? $row->VoLock : "",
            'VoLsUpd' => isset($row->VoLsUpd) ? $row->VoLsUpd : "",
            'VoLsUsr' => isset($row->VoLsUsr) ? $row->VoLsUsr : "",
        );
        $this->load->view('voucer/voucer_read', $data);
    }

    public function create() 
    {
        $this->load->view('voucer/generate');
    }

    public function create_action() {
        $VoNo = $this->input->post("voucer");
        for ($i=1; $i <= count($VoNo); $i++) {
            $data = array(
                'VoNo'     => $VoNo[$i],
                'VoTglTrans' => tgl_convert($this->input->post('VoTglTrans',TRUE)),
                'VoTglExp' => tgl_convert($this->input->post('VoTglExp',TRUE)),
                'VoKet' => $this->input->post('ket'),
                'BSOANo' => '',
                'VoRp' => $this->input->post('nominal'),
                'VoLock' => 'N',
                'VoLsUpd' => date("ymdHi"),
                'VoLsUsr' => $this->session->userdata("user_id"),
            );
            $this->db->insert("trvoucher",$data);
            $this->Log_model->log("CREATE Voucer No. ".$this->input->post('VoNo')." Nominal: ".$this->input->post('nominal')." ");
        }
        echo "OK";
    }

    public function update() 
    {
        $id = $this->input->post("VoNo");
        $row = $this->voucer_model->get_by_id($id);

        $data = array(
            'button' => 'Update',
            'action' => 'update_action',
            'VoNo' => set_value('VoNo', $row->VoNo),
            'VoTglTrans' => set_value('VoTglTrans', tgl($row->VoTglTrans)),
            'VoTglExp' => set_value('VoTglExp', tgl($row->VoTglExp)),
            'VoKet' => set_value('VoKet', $row->VoKet),
            'BSOANo' => set_value('BSOANo', $row->BSOANo),
            'VoRp' => set_value('VoRp', $row->VoRp),
            'VoCekInt' => set_value('VoCekInt', $row->VoCekInt),
            'VoPrint' => set_value('VoPrint', $row->VoPrint),
            'VoLock' => set_value('VoLock', $row->VoLock),
            'VoLsUpd' => set_value('VoLsUpd', $row->VoLsUpd),
            'VoLsUsr' => set_value('VoLsUsr', $row->VoLsUsr),
        );
        $this->load->view('voucer/voucer_form', $data);
    }

    public function update_action() 
    {
        $data = array(
            'VoTglTrans' => tgl_convert($this->input->post('VoTglTrans',TRUE)),
            'VoTglExp' => tgl_convert($this->input->post('VoTglExp',TRUE)),
            'VoKet' => $this->input->post('VoKet',TRUE),
            'BSOANo' => '',
            'VoRp' => $this->input->post('VoRp',TRUE),
            'VoLsUpd' => date("ymdHi"),
            'VoLsUsr' => $this->session->userdata("user_id"),
        );
        $this->voucer_model->update($this->input->post('VoNo', TRUE), $data);
        $this->Log_model->log("EDIT Voucer No. ".$this->input->post('VoNo',TRUE)." ");
    }

    public function delete() 
    {
        $id = $this->input->post("VoNo");
        $row = $this->voucer_model->get_by_id($id);
        if (count($row)>0) {
            $this->voucer_model->delete($id);
            echo "OK";
        } else {
            echo "notfound";
        }
    }
// ajax
    function create_voucer() { 
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $user = $this->session->userdata("user_id");
            $data = $this->db->query("select * from setvoucher where user='$user'");
            foreach($data->result() as $row){
                $data=array(
                    'VoNo' => $row->nomor,    
                    'VoTglTrans' => tgl_convert($this->input->post('tgl')), 
                    'VoTglExp' => tgl_convert($this->input->post('tgl1')), 
                    'VoKet' =>  $this->input->post('ket'), 
                    'VoRp'  => $this->input->post('nominal'), 
                    'VoLsUsr' => $user,
                    'VoLock' => 'N',
                    'VoLsUpd' => date('ymd'), 
                );
                $q = $this->db->query("select * from trvoucher where VoNo='".$row->nomor."'");
                if ($q->num_rows()==0) {
                   $this->db->insert("trvoucher",$data);
               }
           }
       }
   }

   function simpan_bukugiro() {     
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $user = $this->session->userdata("user_id");
        $data=array(
            'nomor' => $this->input->post('nomor').''.$this->input->post('voucer'),    
            'user' => $user,   
        );
        $this->db->insert("setvoucher",$data);
    }
}

function hapus_bukugiro() {  
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
       $user = $this->session->userdata("user_id");
       $this->db->query("delete from setvoucher where user='$user'");
   }
}

function ambil_voucher() {
    if (!$this->input->is_ajax_request()) {
       exit('No direct script access allowed');
   } else {
    $user = $this->session->userdata("user_id");
    $data = $this->db->query("select * from setvoucher where user='$user' order by nomor");
    $no=0;
    foreach($data->result() as $row){
        $no++;
        echo '<tr>
        <td width="20px" style="background: #f39c12;">'.$no.'</td>
        <td>'.$row->nomor.'</td>
        </tr>';
    }
}
}

public function lock() 
{
    if ($_POST) {
        $id = $this->input->post("VoNo");
        $row = $this->voucer_model->get_by_id($id);
        if ($row) {
            $lock = $this->voucer_model->lock($id);          
            $this->Log_model->log(strtoupper($lock)." VOUCHER ".$id);
            echo $lock;
        } else {
            echo "notfound";
        }
    } else {
        echo "notfound";
    }
}

}

