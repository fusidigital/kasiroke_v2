<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class Bkrefmutasi extends CI_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->load->model( array('Bkrefmutasi_model','Log_model'));
        $this->load->library('form_validation');
        cek_session();
    }

    public function index()
    {
        $data = array(
            'data'          => NULL,
            'q'             => NULL,
            'pagination'    => NULL,
            'start'         => 0,
            );
        $this->load->view('template');
        $this->load->view('bkrefmutasi/list', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }

    public function search()
    {
        $q = urldecode($this->input->get('q', TRUE));
        $start = intval($this->input->get('start'));
        
        if ($q <> '') {
            $config['base_url'] = base_url() . 'bkrefmutasi/search?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'bkrefmutasi/search?q=' . urlencode($q);
        } else {
            $config['base_url'] = base_url() . 'bkrefmutasi/search/?q=' . urlencode($q);
            $config['first_url'] = base_url() . 'bkrefmutasi/search/?q=' . urlencode($q);
        }

        $config['per_page'] = 10;
        $config['page_query_string'] = TRUE;
        $config['total_rows'] = $this->Bkrefmutasi_model->total_rows($q);
        $config['num_tag_open'] = '<li>';
        $config['num_tag_close'] = '</li>';
        $config['full_tag_close'] = '<li class="active"><a>Total Record: '.$config['total_rows'].'</a></li></ul>';
        $bkrefrb = $this->Bkrefmutasi_model->get_limit_data($config['per_page'], $start, $q);

        $this->load->library('pagination');
        $this->pagination->initialize($config);

        $data = array(
            'data' => $bkrefrb,
            'q' => $q,
            'pagination' => $this->pagination->create_links(),
            'total_rows' => $config['total_rows'],
            'start' => $start,
            );
        $this->load->view('template');
        $this->load->view('bkrefmutasi/list', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }

    public function read($id) 
    {
        $row = $this->Bkrefmutasi_model->get_by_id(str_replace_first("-","/",$id));
        if (count($row)>0) {
            $data = array(
                'button'    => 'Read',
                'MuANo'     => $row->MuANo,
                'MKANo'     => $row->MKANo,
                'MKKet'     => $row->MKKet,
                'GdKd'      => $row->GdKd,
                'GdANo'     => $row->GdANo,
                'GdNm'      => $row->GdNm,
                'MKTgl'     => tgl($row->MKTgl),
                'MuKet'     => $row->MuKet,
                'MuTgl'     => tgl($row->MuTgl),
                'GdKd1'     => $row->GdKd1,
                'GdKd2'     => $row->GdKd2,
                'GdNm1'     => $row->GdNm1,
                'GdNm2'     => $row->GdNm2,
                );

            $this->load->view('template');
            $this->load->view('bkrefmutasi/read', $data);
            $this->load->view('footer');
            $this->session->unset_userdata('message');
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('bkrefmutasi'));
        }
    }

    public function create() 
    {
        $data = array(
            'button'    => 'Simpan',
            'MuANo'     => NULL,
            'MKANo'     => NULL,
            'MKKet'     => NULL,
            'GdKd'      => NULL,
            'GdANo'     => NULL,
            'GdNm'      => NULL,
            'MKTgl'     => date('d/m/Y'),
            'MuKet'     => NULL,
            'MuTgl'     => NULL,
            'GdKd1'     => NULL,
            'GdKd2'     => NULL,
            'GdNm1'     => NULL,
            'GdNm2'     => NULL,
            );

        $this->Bkrefmutasi_model->clearTmp();
        $this->load->view('template');
        $this->load->view('bkrefmutasi/form', $data);
        $this->load->view('footer');
        $this->session->unset_userdata('message');
    }
    
    public function update($id) 
    {
        $row = $this->Bkrefmutasi_model->get_by_id(str_replace_first("-","/",$id));
        if ($row) {
            $data = array(
                'button'    => 'Update',
                'MuANo'     => $row->MuANo,
                'MKANo'     => $row->MKANo,
                'MKKet'     => $row->MKKet,
                'GdKd'      => $row->GdKd,
                'GdANo'     => $row->GdANo,
                'GdNm'      => $row->GdNm,
                'MKTgl'     => tgl($row->MKTgl),
                'MuKet'     => $row->MuKet,
                'MuTgl'     => tgl($row->MuTgl),
                'GdKd1'     => $row->GdKd1,
                'GdKd2'     => $row->GdKd2,
                'GdNm1'     => $row->GdNm1,
                'GdNm2'     => $row->GdNm2,
                );

            $this->load->view('template');
            $this->load->view('bkrefmutasi/form', $data);
            $this->load->view('footer');
            $this->session->unset_userdata('message');
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('bkrefmutasi'));
        }
    }
    
    public function create_action()
    {
        $user = $this->session->userdata("user_id");
        $data = array(
            'MKTgl' => tgl_convert($this->input->post("tgl")),
            'MKKet' => $this->input->post('MKKet',TRUE),
            'GdANo' => $this->input->post('GdANo',TRUE),
            'MKLsUpd' => date('ymdHi'),
            'MKLsUsr' => $user,
            );

        $pdno = $this->input->post('pd');
        $pdseri = $this->input->post('pdseri_mk');
        $qtymk_lama = $this->input->post('qtymk_lama');
        $dmuqty = $this->input->post('dmuqty');
        $qtymk = $this->input->post('qtymk');
        $MKANo = $this->input->post('MKANo');
        $MuANo = $this->input->post('MuANo');
        $gdano = $this->input->post('GdANo');

        $this->Bkrefmutasi_model->update($MKANo,$data);
        $this->db->delete("detmutasibk",array('MKANo' => $MKANo, 'QtyKeluar' => 0));
        for ($i=0; $i < count($pdno); $i++) { 
            if ($qtymk[$i]!=$qtymk_lama[$i]) {
                $this->db->delete("detmutasibk",array('MKANo' => $MKANo, 'PdANo' => $pdno[$i]));
                //insert detbk
                if ($qtymk[$i]>0) {
                    $data = array(
                        'MKANo'     => $MKANo,  
                        'PdANo'     => $pdno[$i], 
                        'PdSeri'    => $pdseri[$i], 
                        'QtyMutasi'    => $dmuqty[$i],  
                        'QtyKeluar'    => $qtymk[$i],  
                        );
                    $this->db->insert("detmutasibk",$data);
                }
                //update qtymutasi tabel detmutasi
                $upqty = $qtymk[$i] - $qtymk_lama[$i];
                $this->db->query("UPDATE detmutasi SET DMuQtyKirim = DMuQtyKirim + (".$upqty.") 
                    WHERE MuANo='".$MuANo."' AND PdANo='".$pdno[$i]."'");
                //update trstok
                $kondisi = array(
                    'GdANo'     => $gdano, 
                    'PdANo'     => $pdno[$i], 
                    'PdSeri'    => $pdseri[$i], 
                    );
                $q = $this->db->where($kondisi)->get("trstok");
                if ($q->num_rows()>0) {
                    $this->db->query("UPDATE trstok SET QtyAwal = QtyAwal - (".$upqty.") 
                        WHERE GdANo='".$gdano."' AND PdANo='".$pdno[$i]."' AND PdSeri='".$pdseri[$i]."'");
                }
            }
        }

        if ($this->input->post("btn")=="Simpan") {
            $this->session->set_userdata('message', 'BK REF MUTASI <strong>'.$MKANo.'</strong> berhasil disimpan');
            $this->Log_model->log("CREATE BK REF MUTASI ".$MKANo." DARI GUDANG: ".$this->input->post('GdKd1')." KE ".$this->input->post('GdKd2'));
        } else {
            $this->session->set_userdata('message', 'BK REF MUTASI <strong>'.$MKANo.'</strong> berhasil di-update');
            $this->Log_model->log("EDIT BK REF MUTASI ".$MKANo." DARI GUDANG: ".$this->input->post('GdKd1')." KE ".$this->input->post('GdKd2'));
        }
        //redirect(site_url('bkrefmutasi/search?q='.urlencode($MKANo)));
        redirect(site_url('bkrefmutasi/read/'.str_replace("/","-",$MKANo)));
    }

    public function delete() 
    {
        if ($_POST) {
            $id = $this->input->post("hapus");
            $row = $this->Bkrefmutasi_model->get_by_id($id);
            if (count($row)>0) {
                $q = $this->db->select("b.*, a.GdANo")
                ->from("trmutasibk a")
                ->join("detmutasibk b","a.MKANo=b.MKANo","INNER")
                ->where("a.MKANo",$id)
                ->get()->result();
                foreach ($q as $data) {
                    //update qtybk tabel detpo
                    $ex = explode("-", $id);
                    $muano = $ex[0];
                    $qty = $data->QtyKeluar;
                    $this->db->query("UPDATE detmutasi SET DMuQtyKirim = DMuQtyKirim - (".$qty.") 
                        WHERE MuANo='".$muano."' AND PdANo='".$data->PdANo."'");
                    //update trstok
                    $this->db->query("UPDATE trstok SET QtyAwal = QtyAwal + (".$qty.") 
                        WHERE GdANo='".$data->GdANo."' AND PdANo='".$data->PdANo."' 
                        AND PdSeri='".$data->PdSeri."'");
                }
                $this->Bkrefmutasi_model->delete($id);
                $this->session->set_userdata('message', 'BK REF. MUTASI <strong>'.$id.'</strong> berhasil dihapus');
                $this->Log_model->log("HAPUS BK REF. MUTASI ".$id." GUDANG: ".$row->GdKd." ".$row->GdNm);
                redirect(site_url('bkrefmutasi'));
            } else {
                $this->session->set_userdata('message', 'BK REF. MUTASI <strong>'.$id.'</strong> tidak ditemukan');
                redirect(site_url('bkrefmutasi'));
            }
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('bkrefmutasi'));
        }
    }

    function pdf($id = NULL,$ket = NULL)
    {
        if ($id!=NULL) {
            if ($ket=='cek') {
                $data = array(
                    'data' => $this->Bkrefmutasi_model->get_by_id(str_replace_first("-","/",$id)),
                    'pd'  => $this->Bkrefmutasi_model->get_produk(str_replace_first("-","/",$id)),
                    'ket'    => $ket
                    );
                $this->load->view('bkrefmutasi/pdf', $data);
            } else {
                $this->Bkrefmutasi_model->update_print(str_replace_first("-","/",$id));
                $data = array(
                    'data' => $this->Bkrefmutasi_model->get_by_id(str_replace_first("-","/",$id)),
                    'pd'  => $this->Bkrefmutasi_model->get_produk(str_replace_first("-","/",$id)),
                    'ket'    => $ket
                    );
                $html = $this->load->view('bkrefmutasi/pdf', $data, TRUE);
                $this->load->library('pdf');
                $pdf = $this->pdf->load();
                $pdf->WriteHTML($html);
                $pdf->Output();
            }
        } else {
            $this->session->set_userdata('message', 'Record Not Found');
            redirect(site_url('bkrefmutasi'));
        }
    }

    #ajax
    public function cari_ref($gd=NULL)
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $keyword = $this->input->get("query",TRUE);
            $data = $this->Bkrefmutasi_model->cari_ref($gd,$keyword);
            $arr['query'] = $keyword;
            foreach ($data->result() as $row) {
                $arr['suggestions'][] = array(
                    'value'     =>$row->MuANo.' - Dari '.$row->GdKd1.' Ke '.$row->GdKd2,
                    'id'        =>$row->MuANo,
                    'tglmu'     =>tgl($row->MuTgl),
                    'muket'     =>$row->MuKet,
                    'GdKd1'     =>$row->GdKd1,
                    'GdNm1'     =>$row->GdNm1,
                    'GdKd2'     =>$row->GdKd2,
                    'GdNm2'     =>$row->GdNm2,
                    );
            }
            if ($data->num_rows()>0) {
                echo json_encode($arr);
            } else { // jika tidak ditemukan
                $arr['suggestions'][] = array(
                    'value'     =>"Nomor Mutasi tidak ditemukan",
                    'id'        =>'',
                    'tglmu'     =>'',
                    'muket'     =>'',
                    'GdKd1'     =>'',
                    'GdNm1'     =>'',
                    'GdKd2'     =>'',
                    'GdNm2'     =>'',
                    );
                echo json_encode($arr);
            }
        }
    }

    public function get_bkrefmutasi_id()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $muano = $this->input->post("muano");
            if ($muano!="") {
                $id = $this->Bkrefmutasi_model->get_new_id($muano);
                echo $id;
            } else {
                echo "";
            }
        }
    }

    public function get_produk($akses = NULL)
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        } else {
            $mk = $this->input->post("MKANo");
            $data = $this->Bkrefmutasi_model->get_detail($mk);
            foreach ($data as $row) {
                echo '<tr '.($row->QtyKeluar!=NULL?'class=""':'').'>';
                echo '
                <td class="text-center">'.$row->PdANo.'</td>
                <td>'.$row->PdNm.'</td>
                <td class="text-center">'.$row->MrNm.'</td>
                <td class="text-center">'.$row->PdSat.'</td>';
                if ($akses!='read') {
                    echo '<td class="text-center" style="width:200px">
                    <input type="text" name="pdseri_mk[]" class="form-control input-sm text-center" value="'.$row->PdSeri.'">
                </td>';
            } else {
                echo '<td class="text-center">'.$row->PdSeri.'</td>';
            }
            echo '<td class="text-center">'.$row->DMuQty.'</td>
            <td class="text-center bg-danger">'.$row->DMuQtyKirim.'</td>
            <td class="text-center bg-success">'.$row->DMuQtyTerima.'</td>';
            if ($akses!='read') {
                $dis = "";
                if ($row->DMuQty==$row->DMuQtyTerima) {
                    $dis = "readonly";
                }
                echo '<td class="text-center" style="width:100px">
                <input type="hidden" name="pd[]" value="'.$row->PdANo.'">
                <input type="hidden" name="dmuqty[]" value="'.$row->DMuQty.'">
                <input type="hidden" name="qtymk_lama[]" value="'.($row->QtyKeluar==NULL?0:$row->QtyKeluar).'">
                <input type="number" '.$dis.' min="0" class="form-control input-sm" name="qtymk[]" value="'.($row->QtyKeluar==NULL?0:$row->QtyKeluar).'">
            </td>';
        } else {
            echo '<td class="text-center success">'.($row->QtyKeluar==NULL?0:$row->QtyKeluar).'</td>';
        }
        echo '</tr>';
                //NB : Sdh Kirim BLM
    }
}
}
    #end of ajax

}

