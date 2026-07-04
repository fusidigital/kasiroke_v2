<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Pemisah_porefso extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model(array('Pemisah_porefso_model','Log_model'));
        $this->load->library('user_agent');
        cek_session();
    }

    public function index($act=null, $id=null)
    {
        if(cek_akses('pshpo')!='1'){ redirect('home','refresh'); };
        $data2 = $this->modal_cari_ps('pemisah_porefso/cari_ps');
        $data = array(
            'button'        => 'Simpan',
            'POTgl'         => date('d/m/Y'),
            'so'            => "",
            'PSANo'         => null,
            'POBookTgl'     => NULL,
            'POAlmt'        => NULL,
            'POKet'         => NULL,
            'POKonsy'       => NULL,
            'POSopir'       => NULL,
            'POTag'         => NULL,
            'SpANo'         => NULL,
            'SpNm'          => NULL,
            'csno'          => NULL,
            'csnm'          => NULL,
            'POstPj'        => NULL,
            'POstMemo'      => NULL,
            'SaANo'         => NULL,
            'SaNm'          => NULL,
            'SOAlmt'        => NULL,
            'SOKet'         => NULL,
            'SOTgl'         => NULL,
            'SOJam'         => NULL,
            'status_bl'     => NULL,
        );
        $this->load->view('template');
        $this->load->view('pemisah_porefso/detporefso_list', $data);
        $this->load->view('modal/modal_cari_ps', $data2);
        $this->load->view('footer');
    }

    public function cari($sup=NULL, $so=null){
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $keyword = $this->input->get("query",TRUE);
            $so = str_replace("-", "/", $so);
            $data = $this->db->query("SELECT * FROM trporefso a
                LEFT JOIN mssupp b ON a.SpANo=b.SpANo
                WHERE PSANo LIKE '%$keyword%' limit 20");

            $arr['query'] = $keyword;
            foreach($data->result() as $row){
                $arr['suggestions'][] = array(
                    'value' => 'Konsy: '.$row->POKonsy.' - '.$row->PSANo.' ('.$row->SpNm.')',
                    'id' =>$row->PSANo,
                    'spano' =>$row->SpANo,
                    'spnm' =>$row->SpNm,
                    'konsy' =>$row->POKonsy,
                );
            }
            if ($data->num_rows()>0) {
                echo json_encode($arr);
            } else { 
                $arr['suggestions'][] = array(
                    'value' =>"PO Ref SO tidak ditemukan",
                    'id' =>"",
                    'spano' =>"",
                );
                echo json_encode($arr);
            }
        }
    }

    private function modal_cari_ps($url = '')
    {
        $this->load->library('Ajax_pagination');

        //pagination configuration
        $config['target']      = '#tbl_data_ps';
        $config['keyword']     = '#keyword_ps';
        $config['link_func']   = 'getData_ps';
        $config['base_url']    = base_url().$url;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'so_data'  => NULL,
            'q'         => NULL,
            'pagination'=> NULL,
            'total_rows'=> NULL,
            'start'     => NULL,
            'bl'        => 'N',
            'script' => $this->ajax_pagination->create_script(),
        );
        return $data;
    }

    public function cari_ps($pg=0)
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
        $so = $this->Pemisah_porefso_model->get_data_ps($this->perPage, $start, $q, $param);
        
        //pagination configuration
        $config['target']      = '#tbl_data_ps';
        $config['keyword']     = '#keyword_ps';
        $config['link_func']   = 'getData_ps';
        $config['num_links']   = 3;
        $config['base_url']    = base_url().'blrefpo/cari_ps';
        $config['total_rows']  = $totalRec;
        $config['per_page']    = $this->perPage;
        $this->ajax_pagination->initialize($config);
        
        //get the posts data
        $data = array(
            'ps_data' => $so,
            'q' => $q,
            'pagination' => $this->ajax_pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
        );

        //load the view
        $this->load->view('modal/ajax_list_ps', $data, FALSE);
    }


    function get_produk_po($akses = NULL)
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $q = $this->Pemisah_porefso_model->get_produk_poso($this->input->post("PSANo"));
            $no=0;
            foreach ($q as $row) {
                $no++; $i=$no-1;
                echo '<tr>
                <td class="text-center">'.$no.'</td>
                <td class="text-center">'.$row->PdKonsy.'</td>
                <td class="text-center">'.$row->PdANo.'</td>
                <td>'.$row->PdNm.'</td>
                <td class="text-center">'.$row->MrNm.'</td>
                <td class="text-center">'.$row->PdSat.'</td>
                <td class="text-center">'.$row->PdSeri.'</td>
                <td class="text-center">'.$row->DPOQty.'</td>
                <td class="text-center" style="width:100px;">
                <input type="number" width="100" min="0" max="'.$row->DPOQty.'" id="qtypobaru" name="qtypobaru['.$i.']" class="form-control qtypobaru"/>
                <input type="hidden" name="pdano['.$i.']" value="'.$row->PdANo.'"/>
                <input type="hidden" name="seq['.$i.']" value="'.$row->DPSSeq.'"/>
                </td>
                <td class="text-center">N</td>
                </tr>';
            }
        }
    }

    public function simpan()
    {
        $this->db->trans_start();
        $PSANo = $this->input->post("PSANo");
        $qtypobaru = $this->input->post("qtypobaru");
        $pdano = $this->input->post("pdano");
        $seq = $this->input->post("seq");

        //create PO baru
        $PSANo_baru = $this->Pemisah_porefso_model->get_new_porefso_id(substr($PSANo, 0,15));
        $data = $this->db->get_where("trporefso",array('PSANo' => $PSANo))->row_array();
        $data['PSANo'] = $PSANo_baru;
        $this->db->insert("trporefso",$data);

        for ($i=0; $i < count($pdano); $i++) { 
            $qty = is_numeric($qtypobaru[$i])?$qtypobaru[$i]:0;
            if ($qty>0) {
                //update PO Lama
                $this->db->query("UPDATE detporefso SET DPOQty = DPOQty - $qty WHERE PSANo='$PSANo' AND PdANo='".$pdano[$i]."' AND DPSSeq='".$seq[$i]."'");

                //create detail PO baru
                $data = $this->db->get_where("detporefso",array('PSANo' => $PSANo, 'PdANo' => $pdano[$i], 'DPSSeq' => $seq[$i]))->row_array();
                $data['PSANo'] = $PSANo_baru;
                $data['DPOQty'] = $qty;
                $this->db->insert("detporefso",$data);
            }
        }

        $this->db->trans_complete();
        if ($this->db->trans_status() === FALSE){
            echo "ERROR: ".$this->db->_error_message();
        } else {
            echo "SUKSES:".$PSANo_baru;
        }
    }

}

