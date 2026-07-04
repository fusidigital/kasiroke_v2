<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Ongkir extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('ongkir_model','Log_model'));
        $this->load->library('form_validation');
    }

    public function index($act ='', $id ='') {
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'ongkir/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'         => $act,
            'id_sct'      => $id, 
            'ongkir_data' => NULL,
            'q'           => NULL,
            'pagination'  => $this->ajax_pagination->create_script(),
            'total_rows'  => NULL,
            'start'       => NULL,
        );

        $this->load->view('template');
        $this->load->view('ongkir/ongkir_home', $data);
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
            $totalRec = $this->ongkir_model->total_rows($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->ongkir_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'ongkir/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'ongkir_data' => $dat,
            'q'           => $q,
            'pagination'  => $this->ajax_pagination->create_links(),
            'total_rows'  => $config['total_rows'],
            'start'       => $start,
        );

        $this->load->view('ongkir/ajax', $data, FALSE);
    }

    public function read() 
    {
        $id   = $this->input->post("OnANo");
        $ro   = $this->ongkir_model->get_by_id($id);
        $row  = count($ro)>0 ? $ro[0] : $ro;
        $data = [
            'button'    => '',
            'action'    => '',
            'type'      => 'read',
            'save'      => isset($row->OnANo) ? $this->getnm($row->OnANo) : "",
            'idsave'    => isset($row->OnANo) ? $row->OnANo : "",
            'grup'      => isset($row->OgNm) ? $row->OgNm : "",
            'OnHrg'     => isset($row->OnHrg) ? rp($row->OnHrg) : "",
            'OnLsUpd'   => isset($row->OnLsUpd) ? $row->OnLsUpd : "",
            'OnLsUsrNm' => isset($row->OnLsUsrNm) ? $row->OnLsUsrNm : "",

            'prov'      => "",
            'idprov'    => "",
            'kota'      => "",
            'idkota'    => "",
            'keca'      => "",
            'idkeca'    => "",
            'kelu'      => "",
            'idkelu'    => "",
        ];

        $data = count($ro)>0 ? $this->get_nduwure($id, $data) : $data;
        $this->load->view('ongkir/ongkir_form', $data);
    }

    public function create() 
    {
        $data = array(
            'button'    => 'i',
            'action'    => '',
            'type'      => 'new',
            'OnANo'     => "",
            'wilnm'     => "",
            'grup'      => "",
            'OgANo'     => "",
            'OnHrg'     => "",
            'OnLsUpd'   => "",
            'OnLsUsrNm' => "",
            
            'prov'      => "",
            'idprov'    => "",
            'kota'      => "",
            'idkota'    => "",
            'keca'      => "",
            'idkeca'    => "",
            'kelu'      => "",
            'idkelu'    => "",
            'save'      => "",
            'idsave'    => "",
        );

        $this->load->view('ongkir/ongkir_form', $data);
    }

    public function create_action()
    {
        $p    = $this->input->post();
        $grup = $this->ongkir_model->get_set_grup(trim($p['grup']));
        $data = array(
            "OnANo"   => $p['idsave'],
            "OnHrg"   => convert_rupiah($p['OnHrg']),
            "OgANo"   => $grup,
            "OnLsUpd" => date('ymdHi'),
            "OnLsUsr" => $this->session->userdata('user_id')
        );

        if ($this->input->post("btn")=="i") {
            $row = $this->ongkir_model->get_by_id($p['idsave']);
            if(sizeof($row)<1) {
                $this->ongkir_model->insert($data);
                $this->Log_model->log("CREATE Ongkir No. ".$this->input->post('idsave', TRUE)." ");
            } else {
                $this->ongkir_model->update($p['idsave'], $data);
                $this->Log_model->log("EDIT Ongkir No. ".$this->input->post('idsave', TRUE)." ");
            }
            echo "simpan";
        } else {
            $this->ongkir_model->update($p['idsave'], $data);
            $this->Log_model->log("EDIT Ongkir No. ".$this->input->post('idsave', TRUE)." ");
            echo "edit";
        }
    }

    public function update() 
    {
        $id   = $this->input->post("OnANo");
        $row  = $this->ongkir_model->get_by_id($id);
        $row  = $row[0];
        $data = [
            'button'    => 'u',
            'action'    => '',
            'type'      => 'update',
            'save'      => isset($row->OnANo) ? $this->getnm($row->OnANo) : "",
            'idsave'    => isset($row->OnANo) ? $row->OnANo : "",
            'grup'      => isset($row->OgNm) ? $row->OgNm : "",
            'OnHrg'     => isset($row->OnHrg) ? rp($row->OnHrg) : "",
            'OnLsUpd'   => isset($row->OnLsUpd) ? $row->OnLsUpd : "",
            'OnLsUsrNm' => isset($row->OnLsUsrNm) ? $row->OnLsUsrNm : "",

            'prov'      => "",
            'idprov'    => "",
            'kota'      => "",
            'idkota'    => "",
            'keca'      => "",
            'idkeca'    => "",
            'kelu'      => "",
            'idkelu'    => "",
        ];

        $data = $this->get_nduwure($id, $data);
        $this->load->view('ongkir/ongkir_form', $data);
    }

    private function get_nduwure($id, $data) {
        switch (strlen($id)) {
            case 13: 
            $data['idkelu'] = $id;
            $data['kelu']   = $this->getnm($id);
            $id = substr($id,0,8); 
            break;
            case 8: 
            $data['idkeca'] = $id;
            $data['keca']   = $this->getnm($id);
            $id = substr($id,0,5); 
            break;
            case 5: 
            $data['idkota'] = $id;
            $data['kota']   = $this->getnm($id);
            $id = substr($id,0,2); 
            break;
            case 2: 
            $data['idprov'] = $id;
            $data['prov']   = $this->getnm($id);
            return $data; die;
            break;
        }
        return $this->get_nduwure($id, $data);
    }

    public function delete() 
    {
        $id  = $this->input->post("OnANo");
        $row = $this->ongkir_model->get_by_id($id);
        if(count($row)>0) {
            $this->ongkir_model->delete($id);
            echo "OK";
        } else {
            echo "notfound";
        }
    }

    function cari_grup()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $keyword      = $this->input->get("query",TRUE);
            $data         = $this->db->query("SELECT * FROM msonggrup where OgNm LIKE '%$keyword%' limit 10");
            $arr['query'] = $keyword;
            foreach($data->result() as $row){
                $arr['suggestions'][] = array(
                    'value'=> $row->OgNm
                );
            }
            if ($data->num_rows()<1) {
                $arr['suggestions'][] = array(
                    'value' => "Grup tidak ditemukan, lanjutkan mengetik untuk menambahkan",
                );
            }
            echo json_encode($arr);
        }
    }

    function cari_wila()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $keyword = $this->input->get("query",TRUE);
            $parent  = $this->input->get("parent",TRUE);
            $a=2;
            switch (strlen($parent)) {
                case 2: $a=5; break;
                case 5: $a=8; break;
                case 8: $a=13; break;
            }
            $this->db->where("CHAR_LENGTH(kode)", $a)->where('nama LIKE', "%$keyword%");
            if(strlen($parent) > 0) {
                $this->db->where("LEFT(kode, ".strlen($parent).")=", $parent);
            }
            $wil = $this->db->get('ms_wilayah')->result();

            $arr['query'] = $keyword;
            foreach($wil as $row){
                $arr['suggestions'][] = array(
                    'value'=> $row->nama,
                    'id'   => $row->kode,
                );
            }
            if(count($wil)<1) {
                $arr['suggestions'][] = array(
                    'value' => "Tidak ditemukan",
                    'id'    => "",
                );
            }
            echo json_encode($arr);
        }
    }

    // function cari_wil()
    // {
    //     if (!$this->input->is_ajax_request()) {
    //         exit('No direct script access allowed');
    //     } else {
    //         $keyword      = $this->input->get("query",TRUE);
    //         $data         = $this->db->query("SELECT * FROM ms_wilayah where nama LIKE '%$keyword%' limit 20");
    //         $arr['query'] = $keyword;
    //         foreach($data->result() as $row){
    //             $tipe = 'Provinsi';
    //             switch (strlen($row->kode)) {
    //                 case 13: $tipe = 'Kelurahan'; break;
    //                 case  8: $tipe = 'Kecamatan'; break;
    //                 case  5: $tipe = 'Kota'; break;
    //             }
    //             $arr['suggestions'][] = array(
    //                 'value'=> $this->get_nduwure($row->kode, $row->nama),
    //                 'id'   => $row->kode,
    //                 'nama' => $this->get_nduwure($row->kode, $row->nama),
    //                 'tipe' => $tipe
    //             );
    //         }
    //         if($data->num_rows()<1) {
    //             $arr['suggestions'][] = array(
    //                 'value' => "Wilayah tidak ditemukan",
    //                 'id'    => "",
    //                 'nama'  => "",
    //                 'tipe'  => "",
    //             );
    //         }
    //         echo json_encode($arr);
    //     }
    // }

    // private function get_nduwure($id, $nm) {
    //     switch (strlen($id)) {
    //         case 13: $id = substr($id,0,8); break;
    //         case  8: $id = substr($id,0,5); break;
    //         case  5: $id = substr($id,0,2); break;
    //         default: return $nm; break; die;
    //     }
    //     return $this->get_nduwure($id, $this->getnm($id).' > '.$nm);
    // }

    function getnm($kd) {
        $q = $this->db->query("SELECT * FROM ms_wilayah where kode = '$kd'")->result();
        return $q[0]->nama;
    }
}

