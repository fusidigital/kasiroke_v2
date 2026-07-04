<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Merek extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model('Merek_model');
        $this->load->model('Log_model');
        $this->load->library('form_validation');
        cek_session();
    }

    public function index($act = "", $id = "")
    {
        if(cek_akses('mm')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'merek/search';
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'merek_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );

        $this->load->view('template');
        $this->load->view('merek/msmerk_list', $data);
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
        $param = array($field[0] => $value[0], $field[1] => $value[1]);
        //total rows count
        $totalRec = 10;
        if ($this->input->post('limit')=="true") {
            $start = 0;
            if ($totalRec > $this->perPage) {
                $totalRec = $this->perPage;
            }
        } else {
            $totalRec = $this->Merek_model->total_rows($q, $param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $m = $this->Merek_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'merek/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        //get the posts data
        $data = array(
            'merek_data' => $m,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );
        //load the view
        $this->load->view('merek/ajax_list', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post("MrANo");
        $row = $this->Merek_model->get_by_id($id);
        $data = array(
          'action' =>'',
          'MrANo' => isset($row->MrANo) ? $row->MrANo : "",
          'MrNm' => isset($row->MrNm) ? $row->MrNm : "",
          'MrLock' => isset($row->MrLock) ? $row->MrLock : "",
          'user' => isset($row->UsrNm) ? $row->UsrNm : "",
          'lastgl'  => isset($row->MrLsUpd) ? $row->MrLsUpd : "",
          'MrBnsPs' => isset($row->MrBnsPs) ? $row->MrBnsPs : "",
          'MrBnsRp' => isset($row->MrBnsRp) ? $row->MrBnsRp : "",
      );
        $this->load->view('merek/msmerk_read', $data);
    }
    public function create()
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'MrANo' => NULL,
            'MrNm' => set_value('MrNm'),
            'MrLock' => 'N',
            'MrLsUpd' => set_value('MrLsUpd'),
            'MrLsUsr' => set_value('MrLsUsr'),
            'MrBnsPs' => set_value('MrBnsPs'),
            'MrBnsRp' => set_value('MrBnsRp'),
        );
        $this->load->view('merek/msmerk_form', $data);
    }
    
    public function create_action() 
    {
        $MrANo = $this->input->post('MrANo');
        $ket = "i";
        if ($MrANo=="" || $MrANo==null) {
            $MrANo = $this->Merek_model->nourut();
            $ket = "i";
        } else {
            $ket = "u";
        }

        $data = array(
          'MrANo' => $MrANo,
          'MrNm' => $this->input->post('MrNm'),
          'MrLock' => 'N',
          'MrLsUpd' => date('ymdHi'),
          'MrLsUsr' => $this->session->userdata('user_id'),
          'MrBnsPs' => $this->input->post('MrBnsPs'),
          'MrBnsRp' => $this->input->post('MrBnsRp'),
      );
        if ($ket=="i") {
            $this->Merek_model->insert($data);
            //update harga ke bbmi
            $db_bbmi = $this->load->database('bbmi', TRUE);
            $db_bbmi->insert('msmerk', $data);
            $this->Log_model->log("CREATE Suplier No. ".$MrANo." ");
            echo "simpan|".$MrANo;
        } elseif ($ket=="u") {
            $this->Merek_model->update($MrANo, $data);
            //update harga ke bbmi
            $db_bbmi = $this->load->database('bbmi', TRUE);
            $db_bbmi->where('MrANo',$MrANo);
            $db_bbmi->update('msmerk', $data);
            $this->Log_model->log("EDIT Suplier No. ".$MrANo." ");
            echo "edit|".$MrANo;
        }
    }

    public function update() 
    {
        $id = $this->input->post("MrANo");
        $row = $this->Merek_model->get_by_id($id);
        $data = array(
            'button' => 'Update',
            'action' =>'update_action',
            'MrANo' => isset($row->MrANo) ? $row->MrANo : "",
            'MrNm' => isset($row->MrNm) ? $row->MrNm : "",
            'MrLock' => isset($row->MrLock) ? $row->MrLock : "",
            'MrBnsPs' => isset($row->MrBnsPs) ? $row->MrBnsPs : "",
            'MrBnsRp' => isset($row->MrBnsRp) ? $row->MrBnsRp : "",
            'user' => isset($row->UsrNm) ? $row->UsrNm : "",
            'lastgl'  => isset($row->MrLsUpd) ? $row->MrLsUpd : "",
        );

        $this->load->view('merek/msmerk_form', $data);
    }

    public function update_action() 
    {
        $data1 = array(
            'MrNm' => $this->input->post('MrNm',TRUE),
            'MrLock' => 'N',
            'MrLsUpd' => date('ymdHi'),
            'MrLsUsr' => $this->session->userdata('user_id'),
            'MrBnsPs' => $this->input->post('MrBnsPs',TRUE),
            'MrBnsRp' => $this->input->post('MrBnsRp',TRUE),
        );
        $this->Merek_model->update($this->input->post('MrANo', TRUE), $data1);
    }

    public function delete() 
    {
        $id = $this->input->post("MrANo");
        $row = $this->Merek_model->get_by_id($id);

        if ($row) {
            $this->Merek_model->delete($id);
            echo "OK";
        } else {
           echo "notfound";
       }
   }

   public function lock() 
   {
    if ($_POST) {
        $id = $this->input->post("MrANo");
        $row = $this->Merek_model->get_by_id($id);
        if ($row) {
            $lock = $this->Merek_model->lock($id);          
            $this->Log_model->log(strtoupper($lock)." MERK ".$id);
            echo $lock;
        } else {
            echo "notfound";
        }
    } else {
        echo "notfound";
    }
}

function stcari_merk()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $q = $this->input->post('q');
        $kolom = $this->input->post('kolom');
        $data = $this->Merek_model->get_filter_data(15, 0, $q, $kolom, 'DESC');
        foreach ($data as $user)
        {
            echo '
            <tr ondblclick="stpilih_merk($(this))">
            <td class="text-center">'.$user->MrANo.'</td>
            <td>'.$user->MrNm.'</td>
            <td class="text-center">'.
            ($user->MrLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
                '<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'</td>
            </tr>';
        }
    }
}
function lncari_merk()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $q = $this->input->post('q');
        $kolom = $this->input->post('kolom');
        $data = $this->Merek_model->get_filter_data(15, 0, $q, $kolom, 'DESC');
        foreach ($data as $user)
        {
            echo '
            <tr ondblclick="lnpilih_merk($(this))">
            <td class="text-center">'.$user->MrANo.'</td>
            <td>'.$user->MrNm.'</td>
            <td class="text-center">'.
            ($user->MrLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
                '<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'</td>
            </tr>';
        }
    }
}
function cari_merk()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $q = $this->input->post('q');
        $kolom = $this->input->post('kolom');
        $data = $this->Merek_model->get_filter_data(15, 0, $q, $kolom, 'DESC');
        foreach ($data as $user)
        {
            echo '
            <tr ondblclick="pilih_merk($(this))">
            <td class="text-center">'.$user->MrANo.'</td>
            <td>'.$user->MrNm.'</td>
            <td class="text-center">'.
            ($user->MrLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
                '<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'</td>
            </tr>';
        }
    }
}

}

