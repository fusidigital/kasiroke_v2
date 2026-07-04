<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Sales extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('sales_model','Log_model'));
        $this->load->library('form_validation');
    }

    public function index($act ='', $id ='') {
        if(cek_akses('sl')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'sales/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'sales_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );

        $this->load->view('template');
        $this->load->view('sales/sales_home', $data);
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
            $totalRec = $this->sales_model->total_rows($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->sales_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'sales/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'sales_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        $this->load->view('sales/ajax', $data, FALSE);
    }

    public function read($id = NULL) 
    {
        if (!$this->input->is_ajax_request()) {
            if ($id!=NULL) {
                $this->index("read",$id);
            } else {
                exit('No direct script access allowed');
            }
        } else {
            $id = $this->input->post("SaANo");
            $row = $this->sales_model->get_by_id($id);

            $data = array(
                'button' => '',
                'action' => '',
                'SaANo' => isset($row->SaANo) ? $row->SaANo : "",
                'SaNm' => isset($row->SaNm) ? $row->SaNm : "",
                'SaNIK' => isset($row->SaNIK) ? $row->SaNIK : "",
                'SaAlmt' => isset($row->SaAlmt) ? $row->SaAlmt : "",
                'SaLock' => isset($row->SaLock) ? $row->SaLock : "",
                'SaLsUpd' => isset($row->SaLsUpd) ? $row->SaLsUpd : "",
                'SaLsUsr' => isset($row->SaLsUsr) ? $row->SaLsUsr : "",
                'SaLsUsrNm' => isset($row->UsrNm) ? $row->UsrNm : "",
            );
            $this->load->view('sales/sales_read', $data);
        }
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'SaANo'    => $this->sales_model->nourut(),
            'SaNm' => set_value('SaNm'),
            'SaNIK' => set_value('SaNIK'),
            'SaAlmt' => set_value('SaAlmt'),
            'SaLock' => set_value('SaLock'),
            'SaLsUpd' => set_value('SaLsUpd'),
            'SaLsUsr' => set_value('SaLsUsr'),
        );

        $this->load->view('sales/sales_form', $data);
    }

    public function create_action() {

        $data = array(
            "SaANo" => $this->input->post("SaANo"),
            'SaNm' => $this->input->post('SaNm',TRUE),
            'SaNIK' => $this->input->post('SaNIK',TRUE),
            'SaAlmt' => $this->input->post('SaAlmt',TRUE),
            'SaLock' => 'N',
            'SaLsUpd' => date("ymdHi"),
            'SaLsUsr' => $this->session->userdata("user_id"),
        );

        if ($this->input->post("btn")=="Simpan") {
            $this->sales_model->insert($data);
            $this->Log_model->log("CREATE Sales No. ".$this->input->post('SaANo',TRUE)." ");
            echo "simpan";
        } else {
            $this->sales_model->update($this->input->post('SaANo', TRUE), $data);
            $this->Log_model->log("EDIT Sales No. ".$this->input->post('SaANo',TRUE)." ");
            echo "edit";
        }

    }

    public function update() 
    {
        $id = $this->input->post("SaANo");
        $row = $this->sales_model->get_by_id($id);

        $data = array(
            'button' => 'Update',
            'action' => 'update_action',
            'SaANo' => set_value('SaANo', $row->SaANo),
            'SaNm' => set_value('SaNm', $row->SaNm),
            'SaNIK' => set_value('SaNIK', $row->SaNIK),
            'SaAlmt' => set_value('SaAlmt', $row->SaAlmt),
            'SaLock' => set_value('SaLock', $row->SaLock),
            'SaLsUpd' => set_value('SaLsUpd', $row->SaLsUpd),
            'SaLsUsr' => set_value('SaLsUsr', $row->SaLsUsr),
        );
        $this->load->view('sales/sales_form', $data);
    }

    public function update_action() 
    {
        $data = array(
            'SaNm' => $this->input->post('SaNm',TRUE),
            'SaNIK' => $this->input->post('SaNIK',TRUE),
            'SaAlmt' => $this->input->post('SaAlmt',TRUE),
            'SaLock' => 'N',
            'SaLsUpd' => date("ymdHi"),
            'SaLsUsr' => $this->session->userdata("user_id"),
        );

        $this->sales_model->update($this->input->post('SaANo', TRUE), $data);
        $this->Log_model->log("EDIT Sales No. ".$this->input->post('SaANo',TRUE)." ");
        echo "edit";
    }


    function cari(){
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $keyword = $this->input->get("query",TRUE);
            $data = $this->db->query("SELECT * FROM mssales 
                where SaLock='N' AND (SaNm like '%".$keyword."%' or SaANo like '%".$keyword."%') limit 20");
            $arr['query'] = $keyword;
            foreach($data->result() as $row){
                $arr['suggestions'][] = array(
                    'value'     => $row->SaANo.' -- '.$row->SaNm,
                    'id'        => $row->SaANo,
                    'nama'      => $row->SaNm,
                );
            }
            if ($data->num_rows()>0) {
                echo json_encode($arr);
        } else { // jika tidak ditemukan
            $arr['suggestions'][] = array(
                'value'     => "Sales tidak ditemukan",
                'id'        => "",
                'nama'      => "",
            );
            echo json_encode($arr);
        }
    }
}

function cari_sales(){
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM mssales 
            where SaLock='N' AND (SaNm like '%".$keyword."%' or SaANo like '%".$keyword."%') limit 20");
        $arr['query'] = $keyword;
        foreach($data->result() as $row){
            $arr['suggestions'][] = array(
                'value'     => $row->SaANo.' -- '.$row->SaNm,
                'id'        => $row->SaANo,
                'nama'      => $row->SaNm,
            );
        }
        if ($data->num_rows()>0) {
            echo json_encode($arr);
        } else { // jika tidak ditemukan
            $arr['suggestions'][] = array(
                'value'     => "Sales tidak ditemukan",
                'id'        => "",
                'nama'      => "",
            );
            echo json_encode($arr);
        }
    }
}

public function delete() 
{
    $id = $this->input->post("SaANo");
    $row = $this->sales_model->get_by_id($id);
    if (count($row)>0) {
        $this->sales_model->delete($id);
        echo "OK";
    } else {
        echo "notfound";
    }
}
public function lock() 
{
    if ($_POST) {
        $id = $this->input->post("SaANo");
        $row = $this->sales_model->get_by_id($id);
        if ($row) {
            $lock = $this->sales_model->lock($id);          
            $this->Log_model->log(strtoupper($lock)." SALES ".$id);
            echo $lock;
        } else {
            echo "notfound";
        }
    } else {
        echo "notfound";
    }
}
// laporan tab stok
function stcari_filtersales()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $q = $this->input->post('q');
        $lock = $this->input->post('lock');
        $sales_data = $this->sales_model->get_filter_data(15, 0, $q, $lock);
        foreach ($sales_data as $user)
        {
            echo '
            <tr ondblclick="stpilih_sales($(this))">
            <td class="text-center">'.$user->SaANo.'</td>
            <td>'.$user->SaNm.'</td>
            <td>'.$user->SaAlmt.'</td>
            <td class="text-center"><span class="usrid" style="display:none;">'.$user->SaANo.'</span>'.
            ($user->SaLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
                '<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'</td>
            </tr>
            ';
        }
    }
}
function cari_filtersales()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $q = $this->input->post('q');
        $lock = $this->input->post('lock');
        $sales_data = $this->sales_model->get_filter_data(15, 0, $q, $lock);
        foreach ($sales_data as $user)
        {
            echo '
            <tr ondblclick="pilih_sales($(this))">
            <td class="text-center">'.$user->SaANo.'</td>
            <td>'.$user->SaNm.'</td>
            <td>'.$user->SaAlmt.'</td>
            <td class="text-center"><span class="usrid" style="display:none;">'.$user->SaANo.'</span>'.
            ($user->SaLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
                '<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'</td>
            </tr>
            ';
        }
    }
}
function cari_filtersales_f()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $q = $this->input->post('q');
        $lock = $this->input->post('lock');
        $sales_data = $this->sales_model->get_filter_data(15, 0, $q, $lock);
        foreach ($sales_data as $user)
        {
            echo '
            <tr ondblclick="pilih_sales_f($(this))">
            <td class="text-center">'.$user->SaANo.'</td>
            <td>'.$user->SaNm.'</td>
            <td>'.$user->SaAlmt.'</td>
            <td class="text-center"><span class="usrid" style="display:none;">'.$user->SaANo.'</span>'.
            ($user->SaLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
                '<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'</td>
            </tr>
            ';
        }
    }
}


}

