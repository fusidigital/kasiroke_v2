<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class hitung_ulang_stok extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('hitung_ulang_model','Log_model'));
        cek_session();
    }

    function index()
    {
        if(cek_akses('lhu')!='1'){ redirect('home','refresh'); };
         $this->load->library('Ajax_pagination');
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'hitung_ulang_stok/search';
        $this->ajax_pagination->initialize($config);

        $data = array(
            'data'       => NULL,
            'q'             => NULL,
            'pagination'    => $this->ajax_pagination->create_script(),
            'start'         => NULL,
            'total_rows'    => NULL,
        );
        $this->load->view('template');
        $this->load->view('hitung_ulang_stok/hitung_stok', $data);
        $this->load->view('footer');
    }

    public function search($pg=0)
    {
        $this->load->library('Ajax_pagination');
        $this->perPage = 500;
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
        $totalRec = 500;
        if ($this->input->post('limit')=="true") {
            $start = 0;
            if ($totalRec > $this->perPage) {
                $totalRec = $this->perPage;
            }
        } 
        $tampil = "";
        if ($this->input->post('tampil')=="true") {
            $tampil = "tampil_yg_selisih";
        }
        $data = $this->hitung_ulang_model->get_limit_data($this->perPage, $start, $q, $param, $tampil);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'hitung_ulang_stok/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'data' => $data,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('hitung_ulang_stok/ajax_hitung', $data, FALSE);
    }

    function get_detail()
    {
        $pdano = $this->input->post("pdano");
        $gdano = $this->input->post("gdano");
        $pdseri = $this->input->post("pdseri");
        $data = $this->hitung_ulang_model->get_detail($pdano,$gdano,$pdseri);
        $html = '
        <table class="table table-bordered success" style="margin-bottom:0;">
        <thead>
        <tr>
          <th class="text-center">Tanggal</th>
          <th class="text-center">No Transaksi</th>
          <th class="text-center">Keterangan </th>
          <th class="text-center">Seri</th>
          <th class="text-center">Gudang</th>
          <th class="text-center">Masuk</th>
          <th class="text-center">Keluar</th>
          </tr>
          </thead>
          <tbody>';
        $msk = 0; $keluar = 0;
        foreach ($data as $row) {
            $html .= '
            <tr>
            <td class="text-center">'.tgl($row->tgl).'</td>
            <td nowrap>'.$row->no_trans.'</td>
            <td>'.substr($row->ket,0,100).'</td>
            <td>'.$row->PdSeri.'</td>
            <td class="text-center">'.$row->GdKd.'</td>
            <td class="text-right">'.$row->masuk.'</td>
            <td class="text-right">'.$row->keluar.'</td>
            </tr>';
            $msk += $row->masuk;
            $keluar += $row->keluar;
        }
        $html .= '
        </tbody>
        <tfoot>
        <tr>
          <td class="text-right" colspan=5><b>Total Stok ('.($msk-$keluar).')</b></td>
          <td class="text-right"><b>'.($msk).'</b></td>
          <td class="text-right"><b>'.($keluar).'</b></td>
          </tr>
        </tfoot></table>';
        echo $html;
    }

    function terapkan()
    {
        $pdano = $this->input->post("pdano");
        $gdano = $this->input->post("gdano");
        $pdseri = $this->input->post("pdseri");
        $qtyup = convert_rupiah($this->input->post("qtyup"));
        if ($pdano!='' && $gdano!='' && $qtyup!='') {
            $up = $qtyup;
            $kondisi = array(
                'GdANo'     => $gdano,
                'PdANo'     => $pdano, 
                'PdSeri'    => $pdseri, 
            );
            $q = $this->db->where($kondisi)->get("trstok");
            if ($q->num_rows()==0) {
                $kondisi['QtyAwal'] = $up;
                $kondisi['QtyUpdate'] = 0;
                $this->db->insert("trstok",$kondisi);
            } else {
                $this->db->query("UPDATE trstok SET QtyAwal = QtyAwal + (".$up.") 
                    WHERE GdANo='".$gdano."' AND PdANo='".$pdano."' AND PdSeri='".$pdseri."'");
            }
            //log hisstok
            $dthisstok = array(
                'noref' => 'HUS', 
                'PdANo' => $pdano, 
                'PdSeri' => $pdseri, 
                'GdANo' => $gdano, 
                'in' => $up, 
                'out' => 0,
                'tanggal' => date('ymd'),
                'lastupdate' =>date('ymdHi'),
                'lastuser' => $this->session->userdata("user_id"),
                'ket' => "HITUNG ULANG STOK",
            );
            $this->Log_model->in_hisstok("HITUNG ULANG STOK",$dthisstok);
            echo "OK";
        } else {
            echo "IV";
        }
    }

}

