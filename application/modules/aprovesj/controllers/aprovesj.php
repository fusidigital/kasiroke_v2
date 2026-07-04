<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Aprovesj extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('aprovesj_model','Log_model'));
        $this->load->library('form_validation');
    }

    public function index($act = "", $id = "")
    {
        if(cek_akses('asj')!='1'){ redirect('home','refresh'); };
        $this->load->library('Ajax_pagination');
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['base_url']    = base_url().'aprovesj/search';
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'act'       => $act,
            'id_sct'    => $id, 
            'surat_jalan_data' => NULL,
            'q'         => NULL,
            'pagination'=> $this->ajax_pagination->create_script(),
            'total_rows'=> NULL,
            'start'     => NULL,
        );
        $this->load->view('template');
        $this->load->view('aprovesj/detsj_list', $data);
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
        $param = array($field[0] => $value[0], $field[1] => $value[1], $field[2] => $value[2], $field[3] => $value[3]);
        for ($i=0; $i < count($field); $i++) { 
            $param[$field[$i]] = $value[$i];
        }
        
        //total rows count
        $totalRec = 20;
        if ($this->input->post('limit')=="true") {
            $start = 0;
            if ($totalRec > $this->perPage) {
                $totalRec = $this->perPage;
            }
        } else {
            $totalRec = $this->aprovesj_model->total_rows($q, $param);
        }
        $order = "ASC";
        if ($this->input->post('desc')=="true") {
            $order = "DESC";
        }
        $sj = $this->aprovesj_model->get_limit_data($this->perPage, $start, $q, $param, $order);
        
        //pagination configuration
        $config['target']      = '#tbl_data';
        $config['keyword']     = '#keyword';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'aprovesj/search';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'surat_jalan_data' => $sj,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('aprovesj/list_ajax', $data, FALSE);
    }


    public function read() 
    {
        $id = $this->input->post("SJANo");
        $row = $this->aprovesj_model->get_by_id(str_replace("_","/",$id));
        $cekfinal = $this->aprovesj_model->cek_final_sj($id);
        $data = array(
          'SJANo' => isset($row->SJANo) ? $row->SJANo : "",
          'SJTgl' => isset($row->SJANo) ? ($row->SJTgl) : "",
          'SJMobil' => isset($row->SJANo) ? $row->SJMobil : "",
          'SJSopir' => isset($row->SJANo) ? $row->SJSopir : "",
          'SJKpd' => isset($row->SJANo) ? $row->SJKpd : "",
          'SJAlmt' => isset($row->SJANo) ? $row->SJAlmt : "",
          'SJKet' => isset($row->SJANo) ? $row->SJKet : "",
          'AppUsr' => isset($row->SJANo) ? $row->AppUsr : "",
          'SJAppTime' => isset($row->SJANo) ? $row->SJAppTime : "",
          'SJLsUpd' => isset($row->SJLsUpd) ? last_tgl($row->SJLsUpd) : "",
          'SJLsUsr' =>  isset($row->SJLsUsr) ? $this->Log_model->akses_terakhir($row->SJLsUsr) : "",
          'final' =>  isset($cekfinal->SOTglFnlz) ? $cekfinal->SOTglFnlz : "",
          'user'     => $this->Log_model->lastuser("trsj","SJLsUsr","SJANo",(isset($row->SJANo) ? $row->SJANo : "")),
          'tgl' =>    isset($row->SJLsUpd) ? last_tgl($row->SJLsUpd) : "",

      );
        $this->load->view('aprovesj/detsj_read', $data);
    }

    function get_produk($akses = NULL)
    {
        if (!$this->input->is_ajax_request()) {
           exit('No direct script access allowed');
       } else {
        $q = $this->aprovesj_model->get_produk($this->input->post("SJANo"));
        $seq=0;
        foreach ($q as $row) {
            $seq++;
            echo '<tr>';
            if ($akses!="read") {
                echo '
                <td class="text-center">
                <a href="javascript:void(0);" title="Hapus Produk" onclick="hapus_pd($(this))" class="btn btn-xs btn-danger"><i class="fa fa-trash-o"></i></a>
                </td>';
            }
            echo '
            <td class="text-center">'.$row->DSJRefJns.'</td>
            <td class="text-center"><a href="'.base_url("delivery?q=").$row->DSJRefNo.'" target="_blank">'.$row->DSJRefNo.'</a></td>
            <td class="text-center">'.$row->PdANo.'</td>
            <td>'.$row->PdNm.'</td>
            <td>'.$row->MrNm.'</td>
            <td class="text-center">'.$row->PdSat.'</td>
            <td>'.$row->PdSeri.'</td>
            <td class="text-center">'.$row->DSJQty.'</span></td>
            <td class="text-center">'.$row->SaNm.'</td>
            <td class="text-center">
            <span class="lns">'.$row->lunas.'</span>
            <input type="hidden" class="inPdANo" name="PdANo['.$seq.']" value="'.$row->PdANo.'">
            <input type="hidden" class="inrefno" name="refno['.$seq.']" value="'.$row->DSJRefNo.'">
            <input type="hidden" class="inrefseq" name="refseq['.$seq.']" value="'.$row->DSJSeq.'">
            <input type="hidden" class="inqty" name="qty['.$seq.']" value="'.$row->DSJQty.'">
            <input type="hidden" class="inPdSeri" name="PdSeri['.$seq.']" value="'.$row->PdSeri.'">
            <input type="hidden" class="injns" name="jns['.$seq.']" value="'.$row->DSJRefJns.'">
            </td>
            </tr>';
            }
        }
    }

    function approve()
    {
        if (!$this->input->is_ajax_request()) {
           exit('No direct script access allowed');
       } else {
            $sjano = $this->input->post("sjano");
            if (trim($sjano)!="") {
                $cek = $this->aprovesj_model->get_by_id(trim($sjano));
                if (isset($cek->SJANo)) {
                    $usr = $this->session->userdata("user_id");
                    $lup = date('ymdHi');
                    $this->db->query("UPDATE trsj SET SJAppUsr='$usr', SJAppTime='$lup' WHERE SJANo='".trim($sjano)."'");
                    echo "S|SJ $sjano berhasil di approve";
                } else {
                    echo "F|Nomor SJ tidak  ditemukan";
                }
            } else {
                echo "F|Nomor SJ tidak  ditemukan";
            }
       }
    }

}

