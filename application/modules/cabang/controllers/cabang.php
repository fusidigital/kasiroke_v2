<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');
class Cabang extends MX_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('cabang_model','Log_model'));
        $this->load->library('form_validation');
        cek_session();
    }
    public function index($act ='', $id ='') {
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'cabang/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'blok_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );
        $this->load->view('template');
        $this->load->view('cabang/home', $data);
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
            $totalRec = $this->cabang_model->total_rows($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->cabang_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'cabang/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        $data = array(
            'blok_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );
        $this->load->view('cabang/ajax', $data, FALSE);
    }
    public function read() 
    {
        $id = $this->input->post("blano");
        $row = $this->cabang_model->get_by_id($id);
        $data = array(
            'button' => '',
            'action' => '',
            'id' => isset($row->id) ? $row->id : "",
            'cabang' => isset($row->cabang) ? $row->cabang : "",
            'id_cabang' => isset($row->id_cabang) ? $row->id_cabang : "",
            'prefix' => isset($row->prefix) ? $row->prefix : "",
            'nama_pt' => isset($row->nama_pt) ? $row->nama_pt : "",
            'alamat_cabang' => isset($row->alamat_cabang) ? $row->alamat_cabang : "",
            'logo' => isset($row->logo) ? $row->logo : "",
        );
        $this->load->view('cabang/read', $data);
    }
    public function create() 
    {
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'id_cabang' => set_value('id_cabang'),
            'cabang' => set_value('cabang'),
            'id' => set_value('id'),
            'prefix' => set_value('prefix'),
            'nama_pt' => set_value('nama_pt'),
            'alamat_cabang' => "",
        );
        $this->load->view('cabang/insert', $data);
    }
    public function create_action()
{
    $this->load->library('upload');

    // Config upload logo
    $config['upload_path']   = './uploads/';
    $config['allowed_types'] = 'jpg|jpeg|png';
    $config['max_size']      = 2048;
    $config['encrypt_name']  = TRUE;
    $this->upload->initialize($config);

    $logo = null;
    if (!empty($_FILES['logo']['name'])) {
        if ($this->upload->do_upload('logo')) {
            $uploadData = $this->upload->data();
            $logo = $uploadData['file_name'];
        }
    }

    $data = [
        'cabang'        => $this->input->post('cabang', TRUE),
        'nama_pt'       => $this->input->post('nama_pt', TRUE),
        'alamat_cabang' => $this->input->post('alamat_cabang', TRUE)
    ];

    if ($logo) {
        $data['logo'] = $logo;
    }

    // CREATE
    if ($this->input->post("btn") == "Simpan") {
        $data['created_at'] = date("Y-m-d H:i:s");
        $data['prefix'] = $this->input->post('prefix', TRUE);
        $this->cabang_model->insert($data);

        // Ambil ID cabang terakhir
        $id_cabang = $this->db->insert_id();

        // Insert ke mssetprog (kode prefix dan nama_pt)
        $set_data = [
            ['setano' => 'pre',  'setchar' => $this->input->post('prefix', TRUE)],
            ['setano' => 'nmpt', 'setchar' => $this->input->post('nama_pt', TRUE)],
        ];

        foreach ($set_data as $s) {
            $cek = $this->db->get_where('mssetprog', [
                'setano'    => $s['setano'],
                'id_cabang' => $id_cabang
            ])->num_rows();

            if ($cek == 0) {
                $this->db->insert('mssetprog', [
                    'id_cabang' => $id_cabang,
                    'setano'    => $s['setano'],
                    'setchar'   => $s['setchar'],
                    'created_at'=> date('Y-m-d H:i:s')
                ]);
            }
        }

        $this->Log_model->log("CREATE cabang No. " . $id_cabang);
        echo "simpan";

    // UPDATE
    } else {

        $id_cabang = $this->input->post('id_cabang', TRUE);
        $this->cabang_model->update($id_cabang, $data);

        $this->db->where('setano', 'nmpt');
        $this->db->where('id_cabang', $id_cabang);
        $this->db->update('mssetprog', [
            'setchar'    => $this->input->post('nama_pt', TRUE),
        ]);

        $this->Log_model->log("EDIT cabang No. " . $id_cabang);
        echo "edit";
    }
}


    public function update() 
    {
        $id = $this->input->post("blano");
        $row = $this->cabang_model->get_by_id($id);
        $data = array(
            'button' => 'Update',
            'action' => 'update_action',
            'id_cabang' => set_value('id_cabang', $row->id),
            'cabang' => set_value('cabang', $row->cabang),
            'prefix' => set_value('prefix', $row->prefix),
            'nama_pt' => set_value('nama_pt', $row->nama_pt),
            'alamat_cabang' => set_value('alamat_cabang', $row->alamat_cabang),
        );
        $this->load->view('cabang/insert', $data);
    }
    public function update_action() 
    {
        $data = array(
            'blok' => $this->input->post('blok',TRUE),
            'gudang' => $this->input->post('gudang',TRUE),
            'gdano' => $this->input->post('gdano',TRUE),
        );
        $this->cabang_model->update($this->input->post('blano', TRUE), $data);
        $this->Log_model->log("EDIT Blok No. ".$this->input->post('blano',TRUE)." ");
        echo "edit";
    }
    public function delete() 
    {
        $id = $this->input->post("blano");
        $row = $this->cabang_model->get_by_id($id);
        if (count($row)>0) {
            $this->cabang_model->delete($id);
            echo "OK";
        } else {
            echo "notfound";
        }
    }
}