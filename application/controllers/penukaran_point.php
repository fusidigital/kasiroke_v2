<?php
if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Penukaran_point extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Penukaran_point_model','Log_model'));
        cek_session();
    }

    public function index($act=null, $id=null)
    {
        if(cek_akses('pn')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
//pagination configuration
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'penukaran_point/search';
        $this->ajax_pagination->initialize($config);

//get the posts data
        $data = array(
            'act'       => $act, 
            'id_sct'    => $id,
            'data'   => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
        );
        $this->load->view('template');
        $this->load->view('penukaran_point/trpoin_list', $data);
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
    //total rows count
        $totalRec = 20;
        if ($this->input->post('limit')=="true") {
            $start = 0;
            if ($totalRec>$this->perPage) {
                $totalRec = $this->perPage;
            }
        } else {
            $totalRec = $this->Penukaran_point_model->total_rows($q,$param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $po = $this->Penukaran_point_model->get_limit_data($this->perPage, $start, $q, $param, $order);

    //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'po/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);

    //get the posts data
        $data = array(
            'data' => $po,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

    //load the view
        $this->load->view('penukaran_point/list_ajax', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post("PnANo");
        $row = $this->Penukaran_point_model->get_by_id($id);    
        $data = array(
            'PnANo'    => isset($row->PnANo) ? $row->PnANo : "",
            'CsNm' => isset($row->CsNm) ? $row->CsNm : "",
            'PnTgl' => isset($row->PnTgl) ? ($row->PnTgl) : "",
            'CsANo' => isset($row->CsANo) ? $row->CsANo : "",
            'PnKet' => isset($row->PnKet) ? $row->PnKet : "",
            'PnPoin' => isset($row->PnPoin) ? $row->PnPoin : "",
            'CsMbNo' => isset($row->CsMbNo) ? $row->CsMbNo : "",
            'CsMbNm' => isset($row->CsMbNm) ? $row->CsMbNm : "",
            'CsPoinAwal' => isset($row->CsPoinAwal) ? $row->CsPoinAwal : "",
            'point_akhir' => isset($row->CsPoinAwal) ? $row->CsPoinAwal-$row->PnPoin : "",
        );

        $this->load->view('penukaran_point/trpoin_read', $data);
    }

    public function create() 
    {
        $q = $this->db->query("select MAX(PnANo) as PnANo from trpoin where PnJns='T' limit 1");
        $no=$q->row();
        $data = array(
            'action' => 'simpan',
            'PnANo' => null,
            'CsNm' => null,
            'PnTgl' => null,
            'CsANo' => null,
            'PnKet' => null,
            'PnPoin' => null,
            'CsMbNo' => null,
            'CsMbNm' =>null,
            'CsPoinAwal' => null,
            'point_akhir' => null,
        );
        $this->load->view('penukaran_point/trpoin_form', $data);
    }

    public function create_action() 
    {
        $PnANo = $this->input->post('PnANo');
        $user = $this->session->userdata("user_id");
        $ket = "i";
        if ($PnANo=="" || $PnANo==null) {
            $PnANo = $this->Penukaran_point_model->nourut();
            $ket = "i";
        } else {
            $ket = "u";
        }

        $data = array(
            'PnANo' => $PnANo,
            'PnJns' => 'T',
            'PnTgl' => tgl_convert($this->input->post('PnTgl')),
            'CsANo' => $this->input->post('CsANo'),
            'PnKet' => $this->input->post('PnKet'),
            'PnPoin' => $this->input->post('PnPoin'),
            'PnPrint' => '0',
            'PnLsUpd' => date('ymdHi'),
            'PnLsUsr' =>  $user,
        );
        if ($ket=="i") {
            $this->Penukaran_point_model->insert($data);
            $this->Log_model->log("CREATE PENUKARAN POIN ".$PnANo." - ".$this->input->post('PnPoin')." ");
            $this->db->query("UPDATE mscust SET CsPoinAwal=".$this->input->post('point_akhir')." WHERE CsANo='".$this->input->post('CsANo')."' ");
            echo "simpan|".$PnANo;
        } elseif ($ket=="u") {
            $this->Penukaran_point_model->update($PnANo, $data);
            $this->db->query("UPDATE mscust SET CsPoinAwal=".$this->input->post('point_akhir')." WHERE CsANo='".$this->input->post('CsANo')."' ");
            $this->Log_model->log("EDIT PENUKARAN POIN  ".$PnANo." -".$this->input->post('PnPoin')." ");
            echo "edit|".$PnANo;
        }
    }

    public function update() 
    {
        $id = $this->input->post("PnANo");
        $row = $this->Penukaran_point_model->get_by_id($id);    
        $data = array(
            'action' => 'update',
            'PnANo' => $row->PnANo,
            'CsNm' => $row->CsNm,
            'PnTgl' => tgl($row->PnTgl),
            'CsANo' => $row->CsANo,
            'PnKet' => $row->PnKet,
            'PnPoin' => $row->PnPoin,
            'CsMbNo' => $row->CsMbNo,
            'CsMbNm' => $row->CsMbNm,
            'CsPoinAwal' => $row->CsPoinAwal+$row->PnPoin,
            'point_akhir' => ($row->CsPoinAwal+$row->PnPoin)-$row->PnPoin,
        );
        $this->load->view('penukaran_point/trpoin_form', $data);
    }

    public function update_action() 
    {

        $user = $this->session->userdata("user_id");
        $data = array(
          'PnTgl' => date('Ymd'),
          'CsANo' => $this->input->post('CsANo'),
          'PnKet' => $this->input->post('PnKet'),
          'PnPoin' => $this->input->post('PnPoin'),
          'PnPrint' => '0',
          'PnLsUpd' => date('ymdHi'),
          'PnLsUsr' =>  $user,
      );

        $this->Penukaran_point_model->update($this->input->post('PnANo'), $data);
        $this->session->set_userdata('message', 'Update Record Success');
        redirect(site_url('penukaran_point'));
    }

    public function delete($id) 
    {
        if ($_POST) {
            $id = $this->input->post("hapus");
            $row = $this->db->where('PnANo', $id);
            $row = $this->db->get('trpoin')->row();

            if ($row) {
                $this->Penukaran_point_model->delete($id);
                $this->session->set_userdata('message', 'penukaran point <strong>'.$id.'</strong> berhasil dihapus');
                $this->Log_model->log("HAPUS penukaran point ".$id."");
                redirect(site_url('penukaran_point'));
            } else {
                $this->session->set_userdata('message', 'penukaran point <strong>'.$id.'</strong> tidak ditemukan');
                redirect(site_url('penukaran_point'));
            }
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('penukaran_point'));
        }
    }

// ajax
    function cari_customer(){
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $keyword = $this->input->get("query",TRUE);
            $data = $this->db->query("SELECT * FROM mscust 
                where CsLock!='Y' and (CsNm like '%".$keyword."%' or CsMbNo like '%".$keyword."%' or CsANo like '%".$keyword."%') limit 20");
            $arr['query'] = $keyword;
            foreach($data->result() as $row){
                $arr['suggestions'][] = array(
                    'value'     => $row->CsNm.' -'.$row->CsMbNo,
                    'id'        => $row->CsANo,
                    'nama'      => $row->CsNm,
                    'CsAlmt'      => $row->CsAlmt,
                    'CsMbNo'      => $row->CsMbNo,
                    'CsMbNm'      => $row->CsMbNm,
                    'CsPoinAwal'  => $row->CsPoinAwal,
                );
            }
            if ($data->num_rows()>0) {
                echo json_encode($arr);
    } else { // jika tidak ditemukan
        $arr['suggestions'][] = array(
            'value'     => "Customer tidak ditemukan",
            'id'        => "",
            'nama'      => "",
            'CsMbNo'      => "",
            'CsMbNm'      => "",
            'CsAlmt'      => "",
            'CsPoinAwal'  => ","
        );
        echo json_encode($arr);
    }
}
}

function pdf($id = NULL,$ket = NULL)
{
    if ($id!=NULL) {
        if ($ket=='cek') {
            $data = array(
                'data' => $this->Penukaran_point_model->get_by_id($id),
            );
            $this->load->view('penukaran_point/pdf', $data);
        }
    } else {
        redirect(site_url('penukaran_point'));
    }
}

}

