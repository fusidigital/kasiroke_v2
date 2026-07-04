<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Jenis extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('jenis_model','Log_model'));
        $this->load->library('form_validation');
    }

    public function index($act ='', $id ='') {
        if(cek_akses('mj')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'jenis/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'jenis_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );

        $this->load->view('template');
        $this->load->view('jenis/jenis_home', $data);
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
            $totalRec = $this->jenis_model->total_rows($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->jenis_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'jenis/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'jenis_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        $this->load->view('jenis/ajax', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post("JnsANo");
        $row = $this->jenis_model->get_by_id($id);

        $data = array(
            'button' => '',
            'action' => '',
            'JnsANo' => isset($row->JnsANo) ? $row->JnsANo : "",
            'KtgANo' => isset($row->KtgANo) ? $row->KtgANo : "",
            'JnsNm' => isset($row->JnsNm) ? $row->JnsNm : "",
            'JnsLock' => isset($row->JnsLock) ? $row->JnsLock : "",
            'JnsLsUpd' => isset($row->JnsLsUpd) ? $row->JnsLsUpd : "",
            'KtgNm' => isset($row->KtgNm) ? $row->KtgNm : "",
        );
        $this->load->view('jenis/jenis_read', $data);
    }
    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'JnsANo'    => null,
            'KtgANo' => set_value('KtgANo'),
            'JnsNm' => set_value('JnsNm'),
            'JnsLock' => set_value('JnsLock'),
            'KtgNm' => set_value('KtgNm'),
        );
        $this->load->view('jenis/jenis_form', $data);
    }
    public function create_action() {
        $JnsANo = $this->input->post('JnsANo');
        $ket = "i";
        if ($JnsANo=="" || $JnsANo==null) {
            $JnsANo = $this->jenis_model->nourut();
            $ket = "i";
        } else {
            $ket = "u";
        }
        $data = array(
            "JnsANo" => $JnsANo,
            'KtgANo' => $this->input->post('KtgANo'),
            'JnsNm' => $this->input->post('JnsNm'),
            'JnsLock' => $this->input->post('JnsLock'),
            'JnsLsUpd' => date('ymdHi'),
            'JnsLsUsr' => $this->session->userdata('user_id'),
        );
        if ($ket=="i") {
            $this->jenis_model->insert($data);
            //update harga ke bbmi
            $db_bbmi = $this->load->database('bbmi', TRUE);
            $db_bbmi->insert('msjnsprod', $data);
            $this->Log_model->log("CREATE JENIS NO. ".$JnsANo." ");
            echo "simpan|".$JnsANo;
        } elseif ($ket=="u") {
            $this->jenis_model->update($JnsANo, $data);
            //update harga ke bbmi
            $db_bbmi = $this->load->database('bbmi', TRUE);
            $db_bbmi->where('JnsANo',$JnsANo);
            $db_bbmi->update('msjnsprod', $data);
            $this->Log_model->log("EDIT JENIS NO. ".$JnsANo." ");
            echo "edit|".$JnsANo;
        }

    }

    public function update() 
    {
        $id = $this->input->post("JnsANo");
        $row = $this->jenis_model->get_by_id($id);

        $data = array(
            'button' => 'Update',
            'action' => 'update_action',
            'JnsANo' => set_value('JnsANo', $row->JnsANo),
            'KtgANo' => set_value('KtgANo', $row->KtgANo),
            'JnsNm' => set_value('JnsNm', $row->JnsNm),
            'JnsLock' => set_value('JnsLock', $row->JnsLock),
            'JnsLsUpd' => set_value('JnsLsUpd', $row->JnsLsUpd),
            'KtgNm' => set_value('KtgNm', $row->KtgNm),
        );
        $this->load->view('jenis/jenis_form', $data);
    }

    public function update_action() 
    {
        $data = array(
            'KtgANo' => $this->input->post('KtgANo',TRUE),
            'JnsNm' => $this->input->post('JnsNm',TRUE),
            'JnsLock' => $this->input->post('JnsLock',TRUE),
            'JnsLsUpd' => $this->input->post('JnsLsUpd',TRUE),
            'JnsLsUsr' => $this->input->post('JnsLsUsr',TRUE),
        );

        $this->jenis_model->update($this->input->post('JnsANo', TRUE), $data);
        //update harga ke bbmi
            $db_bbmi = $this->load->database('bbmi', TRUE);
            $db_bbmi->where('JnsANo',$JnsANo);
            $db_bbmi->update('msjnsprod', $data);
        $this->Log_model->log("EDIT Jenis No. ".$this->input->post('JnsANo',TRUE)." ");
        echo "edit";
    }

    public function delete() 
    {
        $id = $this->input->post("JnsANo");
        $row = $this->jenis_model->get_by_id($id);
        if (count($row)>0) {
            $this->jenis_model->delete($id);
            echo "OK";
        } else {
            echo "notfound";
        }
    }

    function cari(){
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $keyword = $this->input->get("query",TRUE);
            $data = $this->db->query("SELECT * from msktgprod
                where KtgANo like '%".$keyword."%' or KtgNm like '%".$keyword."%' limit 20");
            $arr['query'] = $keyword;
            foreach($data->result() as $row){
                $arr['suggestions'][] = array(
                    'value'     => $row->KtgANo.'-'.$row->KtgNm,
                    'id'        => $row->KtgANo,
                    'nama'      => $row->KtgNm,
                );
            }
            if ($data->num_rows()>0) {
                echo json_encode($arr);
        } else { // jika tidak ditemukan
            $arr['suggestions'][] = array(
                'value'     => "Jenis tidak ditemukan",
                'id'        => "",
                'nama'      => "",
            );
            echo json_encode($arr);
        }
    }
}

public function lock() 
{
    if ($_POST) {
        $id = $this->input->post("JnsANo");
        $row = $this->jenis_model->get_by_id($id);
        if ($row) {
            $lock = $this->jenis_model->lock($id);          
            $this->Log_model->log(strtoupper($lock)." JENIS ".$id);
            echo $lock;
        } else {
            echo "notfound";
        }
    } else {
        echo "notfound";
    }
}
function stcari_jenis()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $q = $this->input->post('q');
        $kolom = $this->input->post('kolom');
        $data = $this->jenis_model->get_filter_data(15, 0, $q, $kolom, 'DESC');
        foreach ($data as $row)
        {
            echo '
            <tr ondblclick="stpilih_jenis($(this))">
            <td class="text-center">'.$row->JnsANo.'</td>
            <td>'.$row->JnsNm.'</td>
            <td class="text-center">'.
            ($row->JnsLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
                '<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'</td>
            </tr>';
        }
    }
}
function cari_jenis()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $q = $this->input->post('q');
        $kolom = $this->input->post('kolom');
        $data = $this->jenis_model->get_filter_data(15, 0, $q, $kolom, 'DESC');
        foreach ($data as $row)
        {
            echo '
            <tr ondblclick="pilih_jenis($(this))">
            <td class="text-center">'.$row->JnsANo.'</td>
            <td>'.$row->JnsNm.'</td>
            <td class="text-center">'.
            ($row->JnsLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
                '<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'</td>
            </tr>';
        }
    }
}


}

