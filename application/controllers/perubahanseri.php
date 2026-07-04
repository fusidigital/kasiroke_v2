<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Perubahanseri extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Log_model','Perubahanseri_model'));
        $this->load->library('form_validation');
        cek_session();
    }

    public function index($act=null, $id=null)
    {
        if(cek_akses('ps')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'perubahanseri/search';
        $this->ajax_pagination->initialize($config);

        //get the posts data
        $data = array(
            'act'       => $act, //action
            'id_sct'    => $id, //
            'data'   => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
        );
        $this->load->view('template');
        $this->load->view('perubahanseri/trubahseri_list', $data);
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
        $param = array($field[0] => $value[0], $field[1] => $value[1]);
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
            $totalRec = $this->Perubahanseri_model->total_rows($q,$param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $py = $this->Perubahanseri_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'perubahanseri/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'data' => $py,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('perubahanseri/list_ajax', $data, FALSE);
    }


    public function carigd(){
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM msgud
            where GdLock='N' and GdNm like '%".$keyword."%' 
            or GdKd like '%".$keyword."%'
            or GdANo like '%".$keyword."%' limit 20");

        $arr['query'] = $keyword;
        foreach($data->result() as $row){
            $arr['suggestions'][] = array(
                'value' =>$row->GdKd.'-'.$row->GdNm,
                'id' =>$row->GdANo,
                'nama' =>$row->GdNm,
                'kode' => $row->GdKd,
            );
        }
        if ($data->num_rows()>0) {
            echo json_encode($arr);
        } else { // jika tidak ditemukan
            $arr['suggestions'][] = array(
                'value' =>"Produk tidak ditemukan",
                'id' =>"",
                'nama' =>"",
                'kode' => "",
            );
            echo json_encode($arr);
        }
    }

    public function cariseri($kode=null){
        $keyword = $this->input->get("query",TRUE);
        $data = $this->db->query("SELECT * FROM `trstok` 
            WHERE PdSeri like '%".$keyword."%' and
            PdANo='$kode'  
            GROUP BY `PdSeri` limit 20");

        $arr['query'] = $keyword;
        foreach($data->result() as $row){
            $arr['suggestions'][] = array(
                'value' =>$row->PdSeri,
                'id' =>$row->PdSeri,
            );
        }
        if ($data->num_rows()>0) {
            echo json_encode($arr);
        } else { // jika tidak ditemukan
            $arr['suggestions'][] = array(
                'value' =>"Seri tidak ditemukan",
                'id' =>"",
            );
            echo json_encode($arr);
        }
    }

    public function read()
    {
        $id = $this->input->post('UsANo');
        $row = $this->Perubahanseri_model->get_by_id($id);
        $kode = isset($row->PdANo) ?  $row->PdANo : "";
        $data = array(
            'button' => 'Update',
            'UsANo' => isset($row->UsANo) ? $row->UsANo : "",
            'PdANo' => isset($row->PdANo) ?  $row->PdANo : "",
            'qty' => isset($row->UsQty) ?  $row->UsQty : "",
            'PdSeri1' => isset($row->PdSeri1) ?  $row->PdSeri1 : "",
            'GdANo1' => isset($row->GdANo1) ?  $row->GdANo1 : "",
            'GdKd' => isset($row->GdKd) ?  $row->GdKd : "",
            'PdSeri2' => isset($row->PdSeri2) ?  $row->PdSeri2 : "",
            'GdANo2' => isset($row->GdANo2) ?  $row->GdANo2 : "",
            'GdKd2' => isset($row->GdKd2) ?  $row->GdKd2 : "",
            'UsLsUpd' => isset($row->UsLsUpd) ?  $row->UsLsUpd : "",
            'PdNm' => isset($row->PdNm) ?  $row->PdNm : "",
            'user' => isset($row->UsrNm) ? $row->UsrNm.' - '.last_tgl($row->UsLsUpd) : "",
            'stok' => $this->Perubahanseri_model->datastok($kode),
        );

        $this->load->view('perubahanseri/trubahseri_read', $data);
    }

    public function update() 
    {
        $row = $this->Perubahanseri_model->get_by_id($id);

        $data = array(
            'button' => 'Update',
            'action' => site_url('perubahanseri/aksi_simpan'),
            'UsANo' => set_value('UsANo', $row->UsANo),
            'PdANo' => set_value('PdANo', $row->PdANo),
            'qty' => set_value('UsQty', $row->UsQty),
            'PdSeri1' => set_value('PdSeri1', $row->PdSeri1),
            'GdANo1' => set_value('GdANo1', $row->GdANo1),
            'GdKd' => set_value('GdKd', $row->GdKd),
            'PdSeri2' => set_value('PdSeri2', $row->PdSeri2),
            'GdANo2' => set_value('GdANo2', $row->GdANo2),
            'GdKd2' => set_value('GdKd2', $row->GdKd2),
            'UsLsUpd' => set_value('UsLsUpd', $row->UsLsUpd),
            'PdNm' => set_value('PdNm', $row->PdNm),
            'user' => $row->UsrNm.' -> '.last_tgl($row->UsLsUpd),
        );

        $this->load->view('perubahanseri/trubahseri_form', $data);
    }

    public function create() 
    {
        $q = $this->db->query("select MAX(UsANo) as UsANo from trubahseri limit 1");
        $no=$q->row();

        $data = array(
            'button' => 'Simpan',
            'action' => site_url('perubahanseri/aksi_simpan'),
            'UsANo' => null,
            'PdANo' => null,
            'PdNm' => null,
            'qty' => null,
            'PdSeri1' => null,
            'GdANo1' => null,
            'GdNm1'  => null,
            'PdSeri2' => null,
            'GdANo2' => null,
            'GdNm2'  => null,
            'user' => null,
        );
        $this->load->view('perubahanseri/trubahseri_form', $data);
    }

    public function create_action() 
    {
       $this->db->trans_start();
       $q = $this->db->query("select MAX(UsANo) as UsANo from trubahseri limit 1");
       $no=$q->row();

       $UsANo = $this->input->post('UsANo');
       $ket = "i";
       if ($UsANo=="" || $UsANo==null) {
        $UsANo = $this->Perubahanseri_model->nourut($no->UsANo);
        $ket = "i";
    } else {
        $ket = "u";
    }

    $data = array(
        'UsANo' => $UsANo,
        'PdANo' => $this->input->post('produk'),
        'UsQty' => $this->input->post('qty'),
        'PdSeri1' => $this->input->post('PdSeri1'),
        'GdANo1' => $this->input->post('GdANo1'),
        'PdSeri2' => $this->input->post('PdSeri2'),
        'GdANo2' => $this->input->post('GdANo2'),
        'UsLsUpd' => date('ymdHi'),
        'UsLsUsr' => $this->session->userdata("user_id"),
    );

    $PdANo = $this->input->post('produk');
    $seri1 = trim($this->input->post('PdSeri1'));
    $gd1 = $this->input->post('GdANo1');
    $seri2 = trim($this->input->post('PdSeri2'));
    $gd2 = $this->input->post('GdANo2');
    $qty = $this->input->post('qty');
    $qtyup = (0 - $qty);

    $cek = $this->db->query("SELECT * from trstok where PdANo='$PdANo' and GdANo='$gd1' AND PdSeri='$seri1'")->row();
    if (count($cek) > 0) {
        $this->db->query("UPDATE trstok SET QtyUpdate=QtyUpdate-$qty
            WHERE GdANo='$gd1' AND PdSeri='$seri1' AND PdANo='$PdANo'");
    }else{
        $this->db->query("INSERT into trstok (PdANo,PdSeri,GdANo,QtyAwal,QtyUpdate) 
            values ('$PdANo','$seri1','$gd1','0','$qtyup')");
    }

    $cek2 = $this->db->query("SELECT * from trstok where PdANo='$PdANo' and GdANo='$gd2' AND PdSeri='$seri2'")->row();
    if (count($cek2) > 0) {
        $this->db->query("UPDATE trstok SET QtyUpdate=QtyUpdate+$qty
            WHERE GdANo='$gd2' AND PdSeri='$seri2' AND PdANo='$PdANo'");
    }else{
        $this->db->query("INSERT into trstok (PdANo,PdSeri,GdANo,QtyAwal,QtyUpdate) 
            values ('$PdANo','$seri2','$gd2','0','$qty')");
    }

    if ($ket=="i") {
        $this->Perubahanseri_model->insert($data);
        $this->Log_model->log("CREATE PERUBAHAN SERI ".$UsANo." PRODUK: ".$this->input->post('produk')." ");
        echo "simpan|".$UsANo;
    } elseif ($ket=="u") {
        $this->Perubahanseri_model->update($UsANo, $data);
        $this->Log_model->log("EDIT PERUBAHAN SERI ".$UsANo." PRODUK: ".$this->input->post('produk')." ");
        echo "edit|".$UsANo;
    }
    $this->db->trans_complete();
    if ($this->db->trans_status() === FALSE)
    {
        echo "ERROR: ".$this->db->_error_message();
    }
}

public function stok()
{
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $kode = $this->input->post('PdANo');
        $stok = $this->Perubahanseri_model->datastok($kode);
        echo'<table class="table table-hover" id="tbl_stok">
        <thead>
        <tr style="background: #1d2587; color:white; height:34px;">
        <th style="font-size:12px"> Seri </th>
        <th style="font-size:12px"> Total </th>
        <th style="font-size:12px"> Booking </th>';
        $gd = $this->db->query("select * from msgud where GdLock='N'")->result();
        foreach ($gd as $row) {
            echo '<th style="font-size:12px"> '.$row->GdKd.' </th>';
        }
        echo'</tr>
        </thead>';
        foreach ($stok as $stk){
            echo'<tr>
            <td style="font-size:12px">'.$stk['seri'].'</td>
            <td style="font-size:12px">'.$stk['total'].'</td>
            <td style="font-size:12px">'.$stk['booking'].'</td>';

            $gd = $this->db->query("select * from msgud where GdLock='N'")->result();
            foreach ($gd as $row) {
               echo '<td style="font-size:12px">'.$stk[$row->GdKd].'</td>';
           }
           echo'</tr>';
       }
       echo ' <tbody>
       </table>';

   }
}

public function total_stok() {
    if (!$this->input->is_ajax_request()) {
        exit('No direct script access allowed');
    } else {
        $stok = $this->Perubahanseri_model->totalstok($this->input->post('PdANo'));
        echo "$stok->totalstok";

    }
}

public function delete() 
{
    if ($_POST) {
        $id = $this->input->post("UsANo");
        $row = $this->Perubahanseri_model->get_by_id($id);
        if ($row) {
            $this->Perubahanseri_model->delete($id);
            $this->Log_model->log("HAPUS PERUBAHAN SERI ".$id." PRODUK: ".$row->PdANo." ");
            echo "OK";
        } else {
            echo "notfound";
        }
    } else {
        echo "notfound";
    }
}

}

