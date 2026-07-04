<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Transfer_keluar extends CI_Controller
{ 
    function __construct()
    { 
        parent::__construct();
        $this->load->model(array('Log_model','Transfer_keluar_model'));
        $this->load->library('form_validation');
        cek_session();
    }

    public function index($act = "", $id = "")
    {
        if(cek_akses('tk')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'transfer_keluar/search';
        $this->ajax_pagination->initialize($config);
        $data = array(
         'act'       => $act,
         'id_sct'    => $id, 
         'transfer_keluar_data' => NULL,
         'q'         => NULL,
         'pagination'=> $this->ajax_pagination->create_script(),
         'total_rows'=> NULL,
         'start'     => NULL,
         'TfANo' =>  NULL,
         'TfJns' => null,
         'TfNmBank' => null,
         'BnANo' => null,
         'TfTgl' => null,
         'TfKet' => null,
         'TfRp' => null,
         'TfUsed' => null,
         'TfCekInt' => null,
         'TfLock' => null,
     );
        $this->load->view('template');
        $this->load->view('transfer_keluar/trtransfer_list', $data);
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
        $param = array($field[0] => $value[0], $field[1] => $value[1], $field[2] => $value[2]);
        
        //total rows count
        $totalRec = 20;
        if ($this->input->post('limit')=="true") {
            $start = 0;
            if ($totalRec > $this->perPage) {
                $totalRec = $this->perPage;
            }
        } else {
            $totalRec = $this->Transfer_keluar_model->total_rows($q, $param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $tm = $this->Transfer_keluar_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'transfer_keluar/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'transfer_keluar_data' => $tm,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('transfer_keluar/ajax_list', $data, FALSE);
    }

    public function read() 
    {
        $id = $this->input->post("TfANo");
        $row = $this->Transfer_keluar_model->get_by_id(str_replace("_","/",$id));
        $data = array(
          'TfANo' => isset($row->TfANo) ? $row->TfANo : "",
          'TfJns' => isset($row->TfJns) ? $row->TfJns : "",
          'TfNmBank' => isset($row->TfNmBank) ? $row->TfNmBank : "", 
          'BnANo' => isset($row->BnANo) ? $row->BnANo : "",
          'BnNm' => isset($row->BnNm) ? $row->BnNm : "",
          'TfTgl' => isset($row->TfTgl) ? $row->TfTgl : "",
          'TfKet' => isset($row->TfKet) ? $row->TfKet : "",
          'TfRp' => isset($row->TfRp) ? $row->TfRp : "0",
          'TfUsed' => isset($row->TfUsed) ? $row->TfUsed : "0",
          'TfCekInt' => isset($row->TfCekInt) ? $row->TfCekInt : "",
          'TfLock' => isset($row->TfLock) ? $row->TfLock : "",
      );

        $this->load->view('transfer_keluar/trtransfer_read', $data);
    }

    public function create() 
    {
        $data = array(
            'action' =>'create_action',
            'button' => 'Simpan',
            'TfANo' =>  "",
            'TfJns' => null,
            'TfNmBank' => null,
            'BnANo' => null,
            'TfTgl' => null,
            'TfKet' => null,
            'TfRp' => 0,
            'TfUsed' => 0,
            'TfCekInt' => null,
            'TfLock' => null,
            'BnNm' => null,
        );

        $this->load->view('transfer_keluar/trtransfer_form', $data);
        
    }
    
    public function create_action() 
    {
        $tgl = substr(tgl_convert($this->input->post('TfTgl',TRUE)),2,4);
        $notrf = $this->Transfer_keluar_model->nourut("TK",$tgl);
        $user = $this->session->userdata('user_id');
        $data = array(
            'TfANo' => $notrf,
            'TfJns' => 'K',
            'TfNmBank' => $this->input->post('TfNmBank',TRUE),
            'BnANo' => $this->input->post('BnANo',TRUE),
            'TfTgl' => tgl_convert($this->input->post('TfTgl',TRUE)),
            'TfKet' => $this->input->post('TfKet',TRUE),
            'TfRp' => convert_rupiah($this->input->post('TfRp',TRUE)),
            'TfUsed' => convert_rupiah($this->input->post('TfUsed',TRUE)),
            'TfLock' => 'N',
            'TfLsUpd' => date('ymdHis'),
            'TfLsUsr' =>  $user,
        );
        $aksi = $this->Transfer_keluar_model->insert($data);
        if ($aksi) {
            echo "simpan|".$notrf;
        } else {
            echo "Transfer Keluar gagal disimpan";
        }
    }
    
    public function update() 
    {
        $id = $this->input->post("TfANo");
        $row = $this->Transfer_keluar_model->get_by_id(str_replace("_","/",$id));

        $data = array(
            'button' => 'Update',
            'action' => 'update_action',
            'TfANo' => set_value('TfANo', $row->TfANo),
            'TfJns' => set_value('TfJns', $row->TfJns),
            'TfNmBank' => set_value('TfNmBank', $row->TfNmBank),
            'BnANo' => set_value('BnANo', $row->BnANo),
            'BnNm' => set_value('BnNm', $row->BnNm),
            'TfTgl' => set_value('TfTgl', tgl($row->TfTgl)),
            'TfKet' => set_value('TfKet', $row->TfKet),
            'TfRp' => set_value('TfRp', rp($row->TfRp)),
            'TfUsed' => set_value('TfUsed', rp($row->TfUsed)),
            'TfCekInt' => set_value('TfCekInt', $row->TfCekInt),
            'TfLock' => set_value('TfLock', $row->TfLock),
            'TfLsUpd' => set_value('TfLsUpd', $row->TfLsUpd),
            'TfLsUsr' => set_value('TfLsUsr', $row->TfLsUsr),
            'TfPrint' => set_value('TfPrint', $row->TfPrint),
        );

        $this->load->view('transfer_keluar/trtransfer_form', $data);
    }
    
    public function update_action() 
    {
        $id = $this->input->post('TfANo');
        $data = array(
          'TfNmBank' => $this->input->post('TfNmBank',TRUE),
          'BnANo' => $this->input->post('BnANo',TRUE),
          'TfTgl' => tgl_convert($this->input->post('TfTgl',TRUE)),
          'TfKet' => $this->input->post('TfKet',TRUE),
          'TfRp' => convert_rupiah($this->input->post('TfRp',TRUE)),
          'TfUsed' => convert_rupiah($this->input->post('TfUsed',TRUE)),
          'TfLock' => 'N',
          'TfLsUpd' => date('ymdHis'),
          'TfLsUsr' =>  $this->session->userdata('user_id'),
      );

        $aksi = $this->Transfer_keluar_model->update($this->input->post('TfANo', TRUE), $data);
        if ($aksi=true) {
            echo "edit|".$id;
        } else{
            echo "Transfer Keluar ".$id." gagal diedit";
        }
    }
    
    public function delete() 
    {
        $id = $this->input->post('TfANo');
        if ($id!="") {
            $this->Transfer_keluar_model->delete($id);
            $this->Log_model->log("HAPUS TRANSFER KELUAR ".$id);
            echo "OK";
        }else{
            echo "notfound";
        }
    }

    public function _rules() 
    {

     $this->form_validation->set_rules('TfANo', 'TfANo', 'trim');
     $this->form_validation->set_error_delimiters('<span class="text-danger">', '</span>');
 }

// ajax
 public function cari_bank(){
    $keyword = $this->input->get("query",TRUE);
    $data = $this->db->query("SELECT * FROM msbank
        where BnKd like '%".$keyword."%' 
        or BnNm like '%".$keyword."%'
        order by BnKd limit 30");

    $arr['query'] = $keyword;
    foreach($data->result() as $row){
        $arr['suggestions'][] = array(
            'value' =>$row->BnANo.'-'.$row->BnNm.'-'.$row->BnRek,
            'id' =>$row->BnANo,
            'nama' =>$row->BnKd.'-'.$row->BnNm,
            'BnNm' =>$row->BnNm,
        );
    }
    if ($data->num_rows()>0) {
        echo json_encode($arr);
        } else { // jika tidak ditemukan
            $arr['suggestions'][] = array(
                'value' =>"Akun tidak ditemukan",
                'id' =>"",
                'nama' =>"",
                'BnNm' => "",
            );
            echo json_encode($arr);
        }
    }

    function ambil_bayarso() { 
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $q = $this->db->query("SELECT SUBSTR(b.BKBANo,4,2) AS tipe,b.BKBANo,b.BKBTgl,b.BKBRp,t.TfANo,concat(b.TBANo,'-',b.BKBBank,'-',b.BKBKet) ket FROM trtransfer t 
                LEFT JOIN byrkb b ON b.BKBRefNo=t.TfANo
                WHERE t.TfANo='".$this->input->post("TfANo")."'
                AND b.BKBANo IS NOT NULL")->result();
            if (count($q)>0) {
                foreach ($q as $row) {
                    echo '<tr>
                    <td>'.$row->tipe.'</td>
                    <td>'.tgl($row->BKBTgl).'</td>
                    <td>'.$row->BKBANo.'</td>
                    <td>'.$row->ket.'</td>
                    <td>'.rp($row->BKBRp).'</td>
                    <td>
                    <a target="_blank" href="'.base_url('kontrabon').'?q='.str_replace("/","_",substr($row->BKBANo,0,15)).'" title="Link SO" class="btn btn-sm btn-danger"><i class="fa fa-link"></i> </a></td>
                    </tr>';
                }
            }
            // jurnal manual
            $g = $this->db->query("SELECT b.*,SUM(a.DJmSaldoD) total FROM trjuman b 
                LEFT JOIN detjuman a ON a.JmANo=b.JmANo
                LEFT JOIN trtransfer g ON b.JmRef=g.TfANo
                WHERE g.TfANo='".$this->input->post("TfANo")."'
                group by a.JmANo")->result();

            if (count($g)>0) {
                foreach ($g as $row1) {
                    echo '<tr>
                    <td>FM</td>
                    <td>'.tgl($row1->JmTgl).'</td>
                    <td><a href="'.base_url('jm_transfer_keluar?q=').$row1->JmANo.'" target="_blank">'.$row1->JmANo.'</a></td>
                    <td>-</td>
                    <td>'.rp($row1->total).'</td>
                    <td>
                    <a target="_blank" href="'.base_url('jm_transfer_keluar?q=').str_replace("/","_",substr($row1->JmANo,0,15)).'" title="Link Transfer" class="btn btn-sm btn-danger"><i class="fa fa-link"></i> </a>
                    </td>
                    </tr>';
                }
            }
        }
    }

    function pdf($id = NULL,$ket = NULL)
    {
        if ($id!=NULL) {
            $q = $this->db->query("SELECT g.*,b.*,SUBSTR(so.SOANo,4,2) AS tipe,so.`CsANo`,so.`SOCsNm` 
                FROM byrso b LEFT JOIN trtransfer g ON b.`BSORefNo`=g.`TfANo`
                LEFT JOIN trso so ON SUBSTR(b.BSOANo,1,15)=so.`SOANo`
                WHERE b.`TBANo`='0005'
                and g.TfANo='".str_replace("_","/",$id)."'")->result();

            if ($ket=='cek') {
                $data = array(
                    'data' => $this->Transfer_keluar_model->get_by_id(str_replace("_","/",$id)),
                    'det'   => $q,
                );
                $this->load->view('transfer_keluar/cetak_struk', $data);
            } else {
                $data = array(
                    'data' => $this->Transfer_keluar_model->get_by_id(str_replace("_","/",$id)),
                    'det'   => $q,
                );
                $html = $this->load->view('transfer_keluar/cetak_struk', $data, TRUE);
                $this->load->library('pdf');
                $pdf = $this->pdf->load();
                $pdf->WriteHTML($html);
                $pdf->Output();
                $pdf =$this->SetHeaderMargin(5);
                $pdf =$this->SetFooterMargin(18);
                $pdf =$this->setMargins(10, 40, 10);
                $pdf =$this->SetAutoPageBreak(true, PDF_MARGIN_BOTTOM);
            }
            $this->Transfer_keluar_model->update_print(str_replace("_","/",$id));
        } else {
            redirect(site_url('transfer_keluar'));
        }
    }

    public function lock() 
    {
        if ($_POST) {
            $id = $this->input->post("TfANo");
            $row = $this->Transfer_keluar_model->get_by_id($id);
            if ($row) {
                $lock = $this->Transfer_keluar_model->lock($id);          
                $this->Log_model->log(strtoupper($lock)." TRANSFER ".$id);
                echo $lock;
            } else {
                echo "notfound";
            }
        } else {
            echo "notfound";
        }
    }


}

