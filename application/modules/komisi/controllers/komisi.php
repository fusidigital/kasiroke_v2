<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Komisi extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('komisi_model','Log_model','so/So_model'));
        $this->load->library('form_validation');
    }

    public function index($act ='', $id ='') {
        if(cek_akses('kms')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'komisi/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'komisi_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );

        $this->load->view('template');
        $this->load->view('komisi/komisi_home', $data);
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
            $totalRec = $this->komisi_model->total_rows($q, $param);
        }
        $order = 'ASC';
        if ($this->input->post('desc')=='true') {
            $order = 'DESC';
        }
        $dat = $this->komisi_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'komisi/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        $data = array(
            'komisi_data' => $dat,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        $this->load->view('komisi/ajax', $data, FALSE);
    }

    private function modal_cari_so($url = '')
    {
        $this->load->library('Ajax_pagination');

        //pagination configuration
        $config['target']      = '#tbl_data_so';
        $config['keyword']     = '#keyword_so';
        $config['link_func']   = 'getData_so';
        $config['base_url']    = base_url().$url;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'so_data'      => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
        );
        return $data;
    }

    public function cari_so($pg=0)
    {
        $this->load->library('Ajax_pagination');
        $this->load->model('So_model');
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
        $param = array(
            $field[0] => $value[0], 
            $field[1] => $value[1], 
            $field[2] => $value[2], 
            $field[3] => $value[3], 
            $field[4] => $value[4],
            $field[5] => $value[5],
            $field[6] => $value[6],
        );

        for ($i=0; $i < count($field); $i++) { 
            $param[$field[$i]] = $value[$i];
        }
        
        //total rows count
        $totalRec = $this->So_model->mdl_total_rows($q, $param);
        $so = $this->So_model->mdl_get_limit_data($this->perPage, $start, $q, $param);
        
        //pagination configuration
        $config['target']      = '#tbl_data_so';
        $config['keyword']     = '#keyword_so';
        $config['link_func']   = 'getData_so';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'komisi/cari_so';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'so_data' => $so,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('modal/ajax_list_solunasbk', $data, FALSE);
    }
    public function create()
    {
        $data1 = $this->modal_cari_so('komisi/cari_so');
        $this->load->view('modal/modal_so_lunasbk',$data1);
        $data = array(
            'button' => 'Simpan',
            'action' => 'create_action',
            'BnKd'    => $this->komisi_model->nourut(),
            'SaANo' => set_value('SaANo'),
            'SOANo' => set_value('SOANo'),
            'PdANo' => set_value('PdANo'),
            'hjk' => set_value('hjk'),
            'hjkmin' => set_value('hjkmin'),
        );

        $this->load->view('komisi/komisi_form', $data);
    }

    public function create_action() {

        $data = array(
            "BnKd" => $this->input->post("BnKd"),
            'SaANo' => $this->input->post('SaANo',TRUE),
            'SOANo' => $this->input->post('SOANo',TRUE),
            'PdANo' => $this->input->post('PdANo',TRUE),
            'hjk' => $this->input->post('hjk',TRUE),
            'hjkmin' => $this->input->post('hjkmin',TRUE),
        );

        if ($this->input->post("btn")=="Simpan") {
            $this->komisi_model->insert($data);
            $this->Log_model->log("CREATE Komisi No. ".$this->input->post('BnKd',TRUE)." ");
            echo "simpan";
        } else {
            $this->komisi_model->update($this->input->post('BnKd', TRUE), $data);
            $this->Log_model->log("EDIT Komisi No. ".$this->input->post('BnKd',TRUE)." ");
            echo "edit";
        }

    }
    public function read() 
    {
        $id = $this->input->post("BnKd");
        $row = $this->komisi_model->get_by_id($id);

        $data = array(
            'button' => '',
            'action' => '',
            'BnKd' => isset($row->BnKd) ? $row->BnKd : "",
            'SaANo' => isset($row->SaANo) ? $row->SaANo : "",
            'SOANo' => isset($row->SOANo) ? $row->SOANo : "",
            'PdANo' => isset($row->PdANo) ? $row->PdANo : "",
            'hjk' => isset($row->hjk) ? $row->hjk : "",
            'hjkmin' => isset($row->hjkmin) ? $row->hjkmin : "",
        );
        $this->load->view('komisi/komisi_read', $data);
    }
    public function update() 
    {
        $id = $this->input->post("BnKd");
        $row = $this->komisi_model->get_by_id($id);

        $data = array(
            'button' => 'Update',
            'action' => 'update_action',
            'BnKd' => set_value('BnKd', $row->BnKd),
            'SaANo' => set_value('SaANo', $row->SaANo),
            'SOANo' => set_value('SOANo', $row->SOANo),
            'PdANo' => set_value('PdANo', $row->PdANo),
            'hjk' => set_value('hjk', $row->hjk),
            'hjkmin' => set_value('hjkmin', $row->hjkmin),
        );
        $this->load->view('komisi/komisi_form', $data);
    }

    public function update_action() 
    {
        $data = array(
            'SaANo' => $this->input->post('SaANo',TRUE),
            'SOANo' => $this->input->post('SOANo',TRUE),
            'PdANo' => $this->input->post('PdANo',TRUE),
            'hjk' => $this->input->post('hjk',TRUE),
            'hjkmin' => $this->input->post('hjkmin',TRUE),
        );

        $this->komisi_model->update($this->input->post('BnKd', TRUE), $data);
        $this->Log_model->log("EDIT Komisi No. ".$this->input->post('BnKd',TRUE)." ");
        echo "edit";
    }

    public function delete() 
    {
        $id = $this->input->post("BnKd");
        $row = $this->komisi_model->get_by_id($id);
        if (count($row)>0) {
            $this->komisi_model->delete($id);
            echo "OK";
        } else {
            echo "notfound";
        }
    }
    function get_produk($ket = NULL)
    {
      if (!$this->input->is_ajax_request()) {
       exit('No direct script access allowed');
   } else {
    $q = $this->komisi_model->tampil_produk($this->input->post("so"));
    $i = 0; 
    foreach ($q as $row) {
        if ($row->DSOHrgSatNet>$row->DSOHjkMin) {
         $hrg = "Harga Normal";
         $hpp = $row->DSOQty*$row->DSOHPP;
         $tot = $row->DSOQty*$row->DSOHrgSatNet;
     }else{
        $hrg = "Dibawah Minimal";
        $hpp = $row->DSOQty*$row->DSOHPP;
        $tot = $row->DSOQty*$row->DSOHrgSatNet;
    }
    $i++; $j = $i-1;
    echo '<tr>';
    echo '<td class="text-center">        
    <a href="javascript:void(0);" title="Hapus" onclick="hapus_produk($(this))" class="btn btn-danger btn-xs">'.$i.'</a>
    </td>
    <td class="text-center">'.$row->PdANo.'</td>                       
    <td>'.$row->PdNm.'</td>
    <td>'.$row->MrNm.'</td>
    <td class="text-center">'.$row->PdSat.'</td>';
    echo '<td>'.$row->PdSeri.'
    <input type="hidden" name="pdseri['.$j.']" value="'.$row->PdSeri.'">
    <input type="hidden" name="pdno['.$j.']" value="'.$row->PdANo.'">
    <input type="hidden" name="qtylama['.$j.']" value="'.(is_null($row->DDOQty)?0:$row->DDOQty).'">
    <input type="hidden" name="hpp['.$j.']" value="'.(is_null($row->DSOHPP)?0:$row->DSOHPP).'">
    <input type="hidden" name="hjk['.$j.']" value="'.rp($row->DSOHrgSatNet).'">
    <input type="hidden" name="seq['.$j.']" value="'.$row->DSOSeq.'">
    </td>
    <td class="text-center">'.$row->DSOQty.'</td>
    <td class="text-center">'.rp($row->DSOHrgSatNet).'</td>
    <td>'.rp($row->DSOHjkMin).'</td>
    <td class="text-red text-center">'.rp($tot).'</td>
    <td class="text-green text-center">'.rp($hpp).'</td>
    <td class="text-blue ">'.rp($tot-$hpp).'</td>
    <td>
    <input type="text" class="form-control" name="komisi['.$j.']" value="0">
    </td>
    <td class="text-red">'.$hrg.'</td>
    </tr>';
}
}
}
}

