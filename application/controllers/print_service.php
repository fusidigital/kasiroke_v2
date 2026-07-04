<?php

if (!defined('BASEPATH'))
    exit('No direct script access allowed');

class print_service extends CI_Controller
{
	function __construct()
    {
        parent::__construct();
        $this->load->model(array('Log_model','Sq_model')); 
    }

    function index()
    {	
    	redirect(base_url());
    }

    function get_queue()
    {
        if ($this->session->userdata('print_service')) {
            $deviceid = $this->input->post('deviceid');
            $cek = $this->db->query("SELECT * FROM mscomp WHERE id_comp='".$deviceid."'")->num_rows();
            if ($cek>0) {
                $this->db->query("UPDATE mscomp SET last_online=NOW() WHERE id_comp='".$deviceid."'");
                $q = $this->db->query("SELECT a.SOANo FROM trsq a WHERE dstprint='$deviceid'
                    AND lsprint='' AND sotgl=DATE_FORMAT(NOW(),'%Y%m%d')
                    ORDER BY a.SOANo ASC LIMIT 0,1")->row();
                if(isset($q->SOANo)){
                    $this->db->query("UPDATE mscomp SET last_print=NOW() WHERE id_comp='".$deviceid."'");
                    echo site_url('print_service/cetak_struk/'.$q->SOANo);
                }
                else 
                    echo "";
            } else {
                $this->session->set_userdata('print_service',FALSE);
            }
        } else {
            echo "";
        }
    }

    function cetak_struk($id = NULL){
        if ($id!=NULL) {
            $data = array(
                'SOdata' => $this->Sq_model->get_by_id(str_replace("_","/",$id)),
                'SO_pd'  => $this->Sq_model->get_produk_so(str_replace("_","/",$id)),
            );
            $this->db->query("UPDATE trsq SET lsprint='".date('ymdHi')."' WHERE SOANo='".str_replace("_","/",$id)."'");
            $this->load->view('sq/cetak_struk', $data);
        }
    }

    function add_devices()
    {
        $deviceid = $this->input->post('deviceid');
        $comp_name = $this->input->post('comp_name');
        $data = [
            'id_comp' => $deviceid, 
            'ip' => $this->input->ip_address(), 
            'comp_name' => trim($comp_name), 
        ];
        $q = $this->db->get_where('mscomp',[
            'comp_name' => trim($comp_name) 
            ]);
        if ($q->num_rows()>0) {
            echo 'Komputer '.$comp_name.' sudah ada';
            die;
        }
        $cek = $this->db->insert('mscomp',$data);
        if ($cek) {
            $this->session->set_userdata('print_service',TRUE);
            echo 'Komputer '.$comp_name.' berhasil ditambahkan ke printer konter';
        } else {
            echo 'Komputer '.$comp_name.' gagal ditambahkan ke printer konter';
        }
    }

    function remove_devices()
    {
        $deviceid = $this->input->post('deviceid');
        $cek = $this->db->query("DELETE FROM mscomp WHERE id_comp='".$deviceid."'");
        if ($cek) {
            $this->session->set_userdata('print_service',FALSE);
            echo 'Komputer ini berhasil dihapus dari ke printer konter list';
        } else {
            echo 'Komputer ini gagal dihapus dari ke printer konter list';
        }
    }

    function check_devices()
    {
        $deviceid = $this->input->post('deviceid');
        $cek = $this->db->query("SELECT * FROM mscomp WHERE id_comp='".$deviceid."'")->num_rows();
        echo $cek>0?"Y":"N";
    }
}