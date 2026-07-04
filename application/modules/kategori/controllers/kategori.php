<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Kategori extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('kategori_model','Log_model'));
        $this->load->library('form_validation');
    }

    public function index($act ='', $id ='') {
        if(cek_akses('mk')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'kategori/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'kategori_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );

        $this->load->view('template');
        $this->load->view('kategori/kategori_home', $data);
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
            $totalRec = $this->kategori_model->total_rows($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->kategori_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'kategori/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'kategori_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        $this->load->view('kategori/ajax', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post("KtgANo");
        $row = $this->kategori_model->get_by_id($id);
        $data = array(
            'button' => '',
            'action' => '',
            'Bonus' => isset($row->Bonus) ? $row->Bonus : "",
            'KtgANo' => isset($row->KtgANo) ? $row->KtgANo : "",
            'KtgNm' => isset($row->KtgNm) ? $row->KtgNm : "",
            'KtgLock' => isset($row->KtgLock) ? $row->KtgLock : "",
            'KtgLsUpd' => isset($row->KtgLsUpd) ? last_tgl($row->KtgLsUpd) : "",
            'user' => isset($row->KtgLsUsr) ? $this->Log_model->akses_terakhir($row->KtgLsUsr) : "",
        );
        $this->load->view('kategori/kategori_read', $data);
    }

    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'KtgANo' => null,
            'Bonus' => "0",
            'KtgNm' => set_value('KtgNm'),
            'KtgLock' => 'N',
            'KtgLsUpd' => set_value('KtgLsUpd'),
            'KtgLsUsr' => set_value('KtgLsUsr'),
        );
        $this->load->view('kategori/kategori_form', $data);
    }

    public function create_action() {
        $KtgANo = $this->input->post('KtgANo');
        $ket = "i";
        if ($KtgANo=="" || $KtgANo==null) {
            $KtgANo = $this->kategori_model->nourut();
            $ket = "i";
        } else {
            $ket = "u";
        }
        $data = array(
            "KtgANo" => $KtgANo,
            'Bonus' => $this->input->post('Bonus'),
            'KtgNm' => $this->input->post('KtgNm'),
            'KtgLock' => $this->input->post('KtgLock'),
            'KtgLsUpd' => date('ymdHi'),
            'KtgLsUsr' => $this->session->userdata('user_id'),
        );

        if ($ket=="i") {
            $this->kategori_model->insert($data);
            //update harga ke bbmi
            $db_bbmi = $this->load->database('bbmi', TRUE);
            $db_bbmi->insert('msktgprod', $data);
            $this->Log_model->log("CREATE KATEGORI ".$KtgANo." ");
            echo "simpan|".$KtgANo;
        } elseif ($ket=="u") {
            $this->kategori_model->update($KtgANo, $data);
            //update harga ke bbmi
            $db_bbmi = $this->load->database('bbmi', TRUE);
            $db_bbmi->where('KtgANo',$KtgANo);
            $db_bbmi->update('msktgprod', $data);
            $this->Log_model->log("EDIT KATEGORI ".$KtgANo." ");
            echo "edit|".$KtgANo;
        }
    }

    public function update() 
    {
        $id = $this->input->post("KtgANo");
        $row = $this->kategori_model->get_by_id($id);
        $data = array(
            'button' => 'Update',
            'action' => 'update_action',
            'Bonus' => set_value('Bonus', $row->Bonus),
            'KtgANo' => set_value('KtgANo', $row->KtgANo),
            'KtgNm' => set_value('KtgNm', $row->KtgNm),
            'KtgLock' => set_value('KtgLock', $row->KtgLock),
            'KtgLsUpd' => set_value('KtgLsUpd', $row->KtgLsUpd),
            'KtgLsUsr' => set_value('KtgLsUsr', $row->KtgLsUsr),
        );
        $this->load->view('kategori/kategori_form', $data);
    }

    public function update_action() 
    {
        $data = array(
            'KtgNm' => $this->input->post('KtgNm',TRUE),
            'KtgLock' => $this->input->post('KtgLock',TRUE),
            'KtgLsUpd' => $this->input->post('KtgLsUpd',TRUE),
            'KtgLsUsr' => $this->input->post('KtgLsUsr',TRUE),
        );

        $this->kategori_model->update($this->input->post('KtgANo', TRUE), $data);
        $this->Log_model->log("EDIT Kategori No. ".$this->input->post('KtgANo',TRUE)." ");
        echo "edit";
    }

    public function delete() 
    {
        $id = $this->input->post("KtgANo");
        $row = $this->kategori_model->get_by_id($id);
        if (count($row)>0) {
            $this->kategori_model->delete($id);
            echo "OK";
        } else {
            echo "notfound";
        }
    }
    public function lock() 
    {
        if ($_POST) {
            $id = $this->input->post("KtgANo");
            $row = $this->kategori_model->get_by_id($id);
            if ($row) {
                $lock = $this->kategori_model->lock($id);          
                $this->Log_model->log(strtoupper($lock)." KATEGORI ".$id);
                echo $lock;
            } else {
                echo "notfound";
            }
        } else {
            echo "notfound";
        }
    }

    function stcari_kategori()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $q = $this->input->post('q');
            $kolom = $this->input->post('kolom');
            $data = $this->kategori_model->get_filter_data(15, 0, $q, $kolom, 'DESC');
            foreach ($data as $user)
            {
                echo '
                <tr ondblclick="stpilih_kategori($(this))">
                <td class="text-center">'.$user->KtgANo.'</td>
                <td>'.$user->KtgNm.'</td>
                <td class="text-center">'.
                ($user->KtgLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
                    '<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'</td>
                </tr>';
            }
        }
    }
    function cari_kategori()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $q = $this->input->post('q');
            $kolom = $this->input->post('kolom');
            $data = $this->kategori_model->get_filter_data(15, 0, $q, $kolom, 'DESC');
            foreach ($data as $user)
            {
                echo '
                <tr ondblclick="pilih_kategori($(this))">
                <td class="text-center">'.$user->KtgANo.'</td>
                <td>'.$user->KtgNm.'</td>
                <td class="text-center">'.
                ($user->KtgLock=='Y'?'<span class="label label-danger"><i class="fa fa-lock"></i> Ya</span>':
                    '<span class="label label-success"><i class="fa fa-unlock"></i> Tidak</span>').'</td>
                </tr>';
            }
        }
    }
}

